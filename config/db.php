
<?php
// Database Configuration
// FOR LOCAL (XAMPP):
$host = "localhost";
$db   = "bookstore";
$user = "root";
$pass = "";

/* 
// FOR INFINITYFREE (Uncomment and fill this when deploying):
$host = "sqlxxx.infinityfree.com"; // Get this from InfinityFree Control Panel
$db   = "if0_xxxxxxx_bookstore";   // Your InfinityFree database name
$user = "if0_xxxxxxx";             // Your InfinityFree username
$pass = "your_password";           // Your InfinityFree account password
*/
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // return a generic message to callers
    die("Database Connection Failed: " . $e->getMessage());
}
?>
