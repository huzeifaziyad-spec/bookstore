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
    echo json_encode(['error' => 'Book id required']);
    exit;
}

$id = (int)$data['id'];
$fields = [];
$values = [];
$allowed = ['title','author','price','quantity','isbn','description','category_id','image','is_featured','is_newarrival','is_bestseller','rating'];
foreach ($allowed as $k) {
    if (isset($data[$k])) {
        $fields[] = "$k = ?";
        $values[] = $data[$k];
    }
}

if (empty($fields)) {
    echo json_encode(['success' => true, 'message' => 'Nothing to update']);
    exit;
}

$values[] = $id;
$sql = 'UPDATE books SET ' . implode(', ', $fields) . ' WHERE id = ?';
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($values);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Update failed']);
}
?>
