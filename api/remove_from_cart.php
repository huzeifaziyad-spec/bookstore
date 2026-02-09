<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: DELETE, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'DELETE' || $_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['book_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Book ID required']);
        exit;
    }

    $bookId = (int)$data['book_id'];
    $userId = $_SESSION['user_id'] ?? null;
    $sessionId = session_id();

    try {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE book_id = ? AND ((user_id = ?) OR (user_id IS NULL AND session_id = ?))");
        $stmt->execute([$bookId, $userId, $sessionId]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Item not found in cart']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to remove from cart']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>