<?php
// Test script to see what get_cart.php returns
require_once 'config/db.php';
session_start();
$userId = $_SESSION['user_id'] ?? null;
$sessionId = session_id();

try {
    $query = "
        SELECT c.quantity, b.id, b.title, b.author, b.price, b.image
        FROM cart c
        JOIN books b ON c.book_id = b.id
        WHERE (c.user_id = ? OR (c.user_id IS NULL AND c.session_id = ?))
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$userId, $sessionId]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "JSON Output:\n";
    echo json_encode($cartItems) . "\n\n";

    echo "Types in PHP:\n";
    foreach ($cartItems as $index => $item) {
        echo "Item $index quantity type: " . gettype($item['quantity']) . " value: " . $item['quantity'] . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
