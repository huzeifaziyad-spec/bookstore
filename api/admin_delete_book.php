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
try {
    // get image path to unlink
    $stmt = $pdo->prepare('SELECT image FROM books WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['image'])) {
        $imgPath = __DIR__ . '/../' . $row['image'];
        if (file_exists($imgPath)) @unlink($imgPath);
    }

    $stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Delete failed']);
}
?>
