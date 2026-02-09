<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/db.php';
require_once 'mail_helper.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['email'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Email is required']);
        exit;
    }

    $email = trim($data['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid email format']);
        exit;
    }

    try {
        // Check if email exists and is already verified
        $stmt = $pdo->prepare("SELECT id, is_verified FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && $user['is_verified'] == 1) {
            http_response_code(409);
            echo json_encode(['error' => 'Email already registered and verified. Please log in.']);
            exit;
        }

        // Generate 6-digit code
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $expires_at = date('Y-m-d H:i:s', strtotime('+15 minutes'));

        if ($user) {
            // Update existing unverified user
            $stmt = $pdo->prepare("UPDATE users SET verification_code = ?, code_expires_at = ? WHERE id = ?");
            $stmt->execute([$code, $expires_at, $user['id']]);
        } else {
            // Create new unverified user record
            $stmt = $pdo->prepare("INSERT INTO users (email, verification_code, code_expires_at, is_verified) VALUES (?, ?, ?, 0)");
            $stmt->execute([$email, $code, $expires_at]);
        }

        // Send Email
        $mailHelper = new MailHelper();
        $emailSent = $mailHelper->sendVerificationCode($email, $code);

        echo json_encode([
            'success' => true,
            'message' => 'Verification code sent to your email.'
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to initialize registration: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>
