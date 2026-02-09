<?php
header('Content-Type: application/json');
require_once __DIR__ . '/admin_required.php';
require_once __DIR__ . '/../config/db.php';

try {
    $stmt = $pdo->query("SELECT b.id, b.title, b.author, b.price, b.image, b.quantity, b.isbn, b.description, b.rating, b.is_featured, b.is_newarrival, b.is_bestseller, c.id AS category_id, c.name AS category FROM books b LEFT JOIN categories c ON b.category_id = c.id ORDER BY b.id DESC");
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($books);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch books']);
}
?>
