<?php
// One-time admin creation script.
// Usage: visit this file in a browser with the correct token and run=1 parameter, then delete the file.

require_once __DIR__ . '/../config/db.php';

$expectedToken = 'create-admin-token-20260202'; // change after use
$email = 'huzeifaziyad@gmail.com';
$passwordPlain = 'huzeifaziyad123';
$name = 'Admin';

header('Content-Type: text/plain');

if (!isset($_GET['token']) || $_GET['token'] !== $expectedToken) {
    echo "Create admin helper\n\n";
    echo "To create the admin user, open this URL in your browser:\n";
    echo "http://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}?token={$expectedToken}&run=1\n\n";
    echo "After creating the admin, DELETE this file for security.\n";
    exit;
}

if (!isset($_GET['run']) || $_GET['run'] != '1') {
    echo "Add &run=1 to execute the creation.\n";
    exit;
}

try {
    // Hash password
    $hash = password_hash($passwordPlain, PASSWORD_DEFAULT);

    // Insert or update admin
    $sql = "INSERT INTO users (name, email, password, role, created_at) VALUES (:name, :email, :password, 'admin', NOW()) ON DUPLICATE KEY UPDATE password = :password, role = 'admin'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name' => $name, ':email' => $email, ':password' => $hash]);

    echo "Admin user created/updated successfully for email: {$email}\n";
    echo "Please DELETE this file now for security.\n";
} catch (Exception $e) {
    http_response_code(500);
    echo "Failed to create admin: " . $e->getMessage();
}

?>
