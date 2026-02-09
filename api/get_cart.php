<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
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
        $cartItems = $stmt->fetchAll();

        echo json_encode($cartItems);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch cart']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>