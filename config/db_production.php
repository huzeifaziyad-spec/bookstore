<?php
// Database Configuration for InfinityFree
// REPLACE THESE VALUES WITH YOUR REAL INFINITYFREE DETAILS

$host = "sql313.infinityfree.com"; // Example: sql123.infinityfree.com (Find in Control Panel)
$db   = "if0_38289931_bookstore";  // Example: if0_12345678_bookstore (Find in Control Panel)
$user = "if0_38289931";            // Example: if0_12345678 (Find in Control Panel)
$pass = "YOUR_VYZKEY_PASSWORD";    // Your InfinityFree vPanel password

$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>
