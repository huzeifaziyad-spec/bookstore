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
if (!$data || empty($data['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'User id required']);
    exit;
}

$id = (int)$data['id'];
$fields = [];
$values = [];
if (isset($data['role'])) { $fields[] = 'role = ?'; $values[] = $data['role']; }
if (isset($data['is_blocked'])) { $fields[] = 'is_blocked = ?'; $values[] = (int)$data['is_blocked']; }

if (empty($fields)) { echo json_encode(['success'=>true,'message'=>'Nothing to update']); exit; }

$values[] = $id;
$sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = ?';
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($values);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Update failed']);
}
?>
