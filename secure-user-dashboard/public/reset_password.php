<?php
require __DIR__ . '/../inc/db.php';
require __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/csrf.php';

$error = '';
$success = '';

$token = '';
if (isset($_GET['token'])) {
    $token = $_GET['token'];
} else if (isset($_POST['token'])) {
    $token = $_POST['token'];
} else {
    $token = '';
}

if ($token === '') {
    $error = 'Reset token is missing.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $token !== '') {
    require_csrf_post();

    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else if ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $pdo->prepare(
            "SELECT id FROM users
             WHERE reset_token = ?
             AND reset_token_expires > NOW()
             AND status = 'active'
             LIMIT 1"
        );
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if ($user) {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "UPDATE users
                 SET password_hash = ?,
                     reset_token = NULL,
                     reset_token_expires = NULL
                 WHERE id = ?"
            );
            $stmt->execute([$hash, $user['id']]);

            $success = 'Password reset successful. You can now log in.';
            $token = '';
        } else {
            $error = 'Invalid or expired reset token.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="center">
  <main class="card">
    <h1>Reset Password</h1>

    <?php if ($error !== ''): ?>
      <div class="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
      <div class="alert"><?php echo htmlspecialchars($success); ?></div>
      <p class="muted"><a href="index.php">Go to login</a></p>
    <?php endif; ?>

    <?php if ($token !== '' && $success === ''): ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

        <label>New password
          <input name="password" type="password" minlength="8" required>
        </label>

        <label>Confirm new password
          <input name="confirm_password" type="password" minlength="8" required>
        </label>

        <button class="btn" type="submit">Reset password</button>
      </form>
    <?php endif; ?>

    <p class="muted">
      <a href="index.php">Back to login</a>
    </p>
  </main>
</body>
</html>