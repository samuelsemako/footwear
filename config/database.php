<?php
// config/database.php

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'klassichighdee_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_PERSISTENT         => true,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // In production, log error and show a generic message.
    // For development/debugging, we can output the error details securely.
    error_log($e->getMessage());
    die("Database connection failed. Please check your MySQL database configuration and ensure 'klassichighdee_db' exists.");
}
