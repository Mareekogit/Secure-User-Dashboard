<?php
require __DIR__ . '/../inc/db.php';
require __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/csrf.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_post();

    $current = isset($_POST['current_password']) ? $_POST['current_password'] : '';
    $new = isset($_POST['new_password']) ? $_POST['new_password'] : '';

    if (strlen($new) < 8) {
        http_response_code(400);
        echo 'Password must be at least 8 characters.';
        exit;
    }

    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->execute([current_user_id()]);
    $row = $stmt->fetch();

    if ($row) {
        if (password_verify($current, $row['password_hash'])) {
            $hash = password_hash($new, PASSWORD_DEFAULT);

            $upd = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $upd->execute([$hash, current_user_id()]);

            echo 'OK';
            exit;
        } else {
            http_response_code(400);
            echo 'Current password is incorrect.';
            exit;
        }
    } else {
        http_response_code(400);
        echo 'User not found.';
        exit;
    }
} else {
    http_response_code(405);
    echo 'Method not allowed.';
    exit;
}