<?php
// config.php
session_start();

// Adjust these values to your environment
$db_host = '127.0.0.1';
$db_name = 'blog';
$db_user = 'root';
$db_pass = ''; // set your MySQL root password if any

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // In production, log this instead of echoing
    exit('Database connection failed: ' . $e->getMessage());
}

// helper: check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// helper: escape output
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
