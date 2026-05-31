<?php

$config = require __DIR__ . '/config.php';

$host = $config['db_host'];
$name = $config['db_name'];
$user = $config['db_user'];
$pass = $config['db_pass'];
$charset = $config['db_charset'];

$dsn = 'mysql:host=' . $host . ';dbname=' . $name . ';charset=' . $charset;

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}