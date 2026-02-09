<?php
header('Content-Type: application/json');
require_once __DIR__ . '/admin_required.php';
require_once __DIR__ . '/../config/db.php';

try {
    $stmt = $pdo->query('SELECT p.id, p.order_id, p.amount, p.method, p.status, p.created_at, o.user_id FROM payments p LEFT JOIN orders o ON p.order_id = o.id ORDER BY p.created_at DESC');
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch payments']);
}
?>
