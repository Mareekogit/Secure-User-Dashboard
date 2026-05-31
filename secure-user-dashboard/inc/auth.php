<?php

$config = require __DIR__ . '/config.php';

session_name($config['session_name']);
session_start();

function is_logged_in() {
    if (isset($_SESSION['user_id'])) {
        return true;
    } else {
        return false;
    }
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: index.php');
        exit;
    }
}

function is_admin() {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        return true;
    } else {
        return false;
    }
}

function require_admin() {
    require_login();

    if (!is_admin()) {
        header('Location: user_dashboard.php');
        exit;
    }
}

function current_user_id() {
    if (isset($_SESSION['user_id'])) {
        return (int)$_SESSION['user_id'];
    } else {
        return 0;
    }
}