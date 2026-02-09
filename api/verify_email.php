<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['email']) || !isset($data['code'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Email and verification code required']);
        exit;
    }

    $email = trim($data['email']);
    $code = trim($data['code']);

    try {
        $stmt = $pdo->prepare("SELECT id, verification_code, code_expires_at FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && $user['verification_code'] === $code) {
            // Check expiration
            $now = new DateTime();
            $expires = new DateTime($user['code_expires_at']);

            if ($now > $expires) {
                http_response_code(400);
                echo json_encode(['error' => 'Verification code has expired. Please request a new one.']);
                exit;
            }

            // Start session to store verification status
            session_start();
            $_SESSION['pending_registration_email'] = $email;
            $_SESSION['email_verified'] = true;

            echo json_encode([
                'success' => true,
                'message' => 'Email verified successfully. Please complete your profile.'
            ]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid verification code']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Verification failed']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>
