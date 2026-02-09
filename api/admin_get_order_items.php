<?php
header('Content-Type: application/json');
require_once __DIR__ . '/admin_required.php';
require_once __DIR__ . '/../config/db.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$order_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Order id required']);
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT oi.id, oi.book_id, oi.quantity, oi.price, b.title, b.image FROM order_items oi LEFT JOIN books b ON oi.book_id = b.id WHERE oi.order_id = ?');
    $stmt->execute([$order_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch items']);
}
?>
