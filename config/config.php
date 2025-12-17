<?php
$DB_HOST = '127.0.0.1';
$DB_PORT = '3306';
$DB_NAME = 'notes_db';
$DB_USER = 'root';
$DB_PASS = '';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        $options
    );

} catch (PDOException $e) {

    exit('Database connection failed: ' . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE)
    session_start();
function flash($key, $value = null)
{
    if ($value === null) {
        if (isset($_SESSION['flash'][$key])) {
            $v = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $v;
        }
        return null;
    }
    $_SESSION['flash'][$key] = $value;
}