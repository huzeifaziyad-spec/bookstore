<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['name']) || !isset($data['password'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Name and password required']);
        exit;
    }

    // Check if email is verified in session
    if (!isset($_SESSION['email_verified']) || !$_SESSION['email_verified'] || !isset($_SESSION['pending_registration_email'])) {
        http_response_code(403);
        echo json_encode(['error' => 'Email verification required first']);
        exit;
    }

    $email = $_SESSION['pending_registration_email'];
    $name = trim($data['name']);
    $password = $data['password'];

    if (strlen($password) < 6) {
        http_response_code(400);
        echo json_encode(['error' => 'Password must be at least 6 characters']);
        exit;
    }

    try {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Update user record: set name, password, is_verified=1 and clear code/expiry
        $stmt = $pdo->prepare("UPDATE users SET name = ?, password = ?, is_verified = 1, verification_code = NULL, code_expires_at = NULL WHERE email = ?");
        $stmt->execute([$name, $hashedPassword, $email]);

        // Auto-login the user
        $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        if (isset($user['role']) && $user['role'] === 'admin') {
            $_SESSION['is_admin'] = true;
        }

        // Clear pending session data
        unset($_SESSION['pending_registration_email']);
        unset($_SESSION['email_verified']);

        echo json_encode([
            'success' => true,
            'message' => 'Registration completed successfully.',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'] ?? 'customer'
            ]
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to complete registration: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>
