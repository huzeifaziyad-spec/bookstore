<?php
header('Content-Type: application/json');
require_once __DIR__ . '/admin_required.php';
require_once __DIR__ . '/../config/db.php';

try {
    $totals = [];
    $totals['total_books'] = (int)$pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();
    $totals['total_users'] = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $totals['total_orders'] = (int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    $totals['total_sales'] = (float)$pdo->query('SELECT IFNULL(SUM(total),0) FROM orders WHERE status IN ("approved","shipped","delivered")')->fetchColumn();
    $totals['low_stock'] = $pdo->query('SELECT id, title, quantity FROM books WHERE quantity <= 5 ORDER BY quantity ASC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($totals);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to compute summary']);
}
?>
