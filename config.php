<?php
// config.php - Database configuration

$host = 'localhost';        // XAMPP default
$dbname = 'careplus_hospital';
$username = 'root';          // XAMPP default
$password = '';              // XAMPP default (empty)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>