<?php
header('Content-Type: application/json');
require_once __DIR__ . '/admin_required.php';
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || empty($data['id']) || empty($data['status'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Order id and status required']);
    exit;
}

$id = (int)$data['id'];
$status = $data['status'];

try {
    $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
    $stmt->execute([$status, $id]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Update failed']);
}
?>
