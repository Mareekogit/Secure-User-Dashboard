<?php
function csrf_token() {
    if (!isset($_SESSION['csrf']) || $_SESSION['csrf'] === '') {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    } else {

    }
    
    return $_SESSION['csrf'];
}

function require_csrf_post() {
    $token = '';

    if (isset($_POST['csrf'])) {
        $token = $_POST['csrf'];
    } else {
        $token = '';
    }
    if ($token === '') {
        http_response_code(403);
        echo 'CSRF token missing.';
        exit;
    } else {

    }
    if (!isset($_SESSION['csrf'])) {
        http_response_code(403);
        echo 'CSRF session missing.';
        exit;
    } else {

    }

    if (hash_equals($_SESSION['csrf'], $token)) {

    } else {
        http_response_code(403);
        echo 'CSRF validation failed.';
        exit;
    }
}

function require_csrf_header() {
    $token = '';

    if (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'];
    } else {
        $token = '';
    }

    if ($token === '') {
        http_response_code(403);
        echo json_encode(['error' => 'CSRF token missing']);
        exit;
    }

    if (!isset($_SESSION['csrf'])) {
        http_response_code(403);
        echo json_encode(['error' => 'CSRF session missing']);
        exit;
    }

    if (hash_equals($_SESSION['csrf'], $token)) {

    } else {
        http_response_code(403);
        echo json_encode(['error' => 'CSRF validation failed']);
        exit;
    }
}
