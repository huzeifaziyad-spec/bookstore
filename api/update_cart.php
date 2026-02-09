<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['book_id']) || !isset($data['quantity'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Book ID and quantity required']);
        exit;
    }

    $bookId = (int)$data['book_id'];
    $quantity = (int)$data['quantity'];
    $userId = $_SESSION['user_id'] ?? null;
    $sessionId = session_id();

    if ($quantity < 1) {
        http_response_code(400);
        echo json_encode(['error' => 'Quantity must be at least 1']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE book_id = ? AND ((user_id = ?) OR (user_id IS NULL AND session_id = ?))");
        $stmt->execute([$quantity, $bookId, $userId, $sessionId]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Cart updated']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Item not found in cart']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update cart']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>