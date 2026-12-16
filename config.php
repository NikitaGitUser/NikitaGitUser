<?php
// config.php
error_reporting(E_ALL);
ini_set('display_errors', '0');

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// Настройки базы данных (Beget)
define('DB_HOST', 'localhost');
define('DB_USER', 'g95074s7_noteboo');
define('DB_PASS', 'g&6Bs4fCVvui');
define('DB_NAME', 'g95074s7_noteboo');

date_default_timezone_set('Europe/Moscow');

$pdo = null;
$db_error = null;

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (Throwable $e) {
    $db_error = $e->getMessage();
    $pdo = null;
}

function escape($data) {
    return htmlspecialchars((string) $data, ENT_QUOTES, 'UTF-8');
}
