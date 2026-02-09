<?php
// Simulate POST request to register_init.php
$_SERVER['REQUEST_METHOD'] = 'POST';
$input = json_encode(['email' => 'test_flow@example.com']);
$tmpInput = tempnam(sys_get_temp_dir(), 'php_input');
file_put_contents($tmpInput, $input);

// Custom function to mock file_get_contents('php://input')
// We can't easily mock php://input without a real server or wrapper
// But we can modify register_init.php slightly to accept a test input or use a global

// Alternative: Just require the file and let it fail on php://input, 
// OR just run the logic directly here.

require_once 'config/db.php';
require_once 'api/mail_helper.php';

$email = 'test_flow@example.com';
$code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
$expires_at = date('Y-m-d H:i:s', strtotime('+15 minutes'));

try {
    $stmt = $pdo->prepare("SELECT id, is_verified FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $stmt = $pdo->prepare("UPDATE users SET verification_code = ?, code_expires_at = ? WHERE id = ?");
        $stmt->execute([$code, $expires_at, $user['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (email, verification_code, code_expires_at, is_verified) VALUES (?, ?, ?, 0)");
        $stmt->execute([$email, $code, $expires_at]);
    }

    echo "SUCCESS: Code $code generated for $email expires at $expires_at\n";
    
    // Check DB and get row
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify Code
    $now = new DateTime();
    $expires = new DateTime($row['code_expires_at']);
    if ($now <= $expires && $row['verification_code'] === $code) {
        echo "SUCCESS: Code verified internally.\n";
        
        // Complete Profile
        $name = "Test User Flow";
        $password = "password123";
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("UPDATE users SET name = ?, password = ?, is_verified = 1, verification_code = NULL, code_expires_at = NULL WHERE email = ?");
        $stmt->execute([$name, $hashedPassword, $email]);
        
        echo "SUCCESS: Profile completed for $email.\n";
        
        // Final check
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $finalRow = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "FINAL DB STATE:\n";
        print_r($finalRow);
    } else {
        echo "ERROR: Verification failed (Expired or mismatched code).\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
