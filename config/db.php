<?php
// Database configuration
$host = 'localhost';
$dbname = 'mcdms_db';
$username = 'root'; // Default XAMPP MySQL user
$password = ''; // Default XAMPP MySQL password

// Base URL configuration
define('BASE_URL', '/MCDMS/');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>