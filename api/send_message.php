<?php
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'error' => 'Invalid data']);
    exit;
}

$name = $input['name'] ?? '';
$email = $input['email'] ?? '';
$subject = $input['subject'] ?? '';
$message = $input['message'] ?? '';

if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(['success' => false, 'error' => 'Please fill in all required fields']);
    exit;
}

// In a real application, you would mail() this or save to DB.
// For now, we simulate success.

echo json_encode([
    'success' => true, 
    'message' => "Thank you, $name! Your message has been received."
]);
