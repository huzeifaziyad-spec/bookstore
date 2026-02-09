<?php
header('Content-Type: application/json');
require_once '../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['book_id']) || !isset($data['rating']) || !isset($data['comment'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Missing data']);
        exit;
    }

    $book_id = $data['book_id'];
    $rating = (int)$data['rating'];
    $comment = trim($data['comment']);
    $user_id = $_SESSION['user_id'] ?? null;
    $user_name = $data['user_name'] ?? ($_SESSION['user_name'] ?? 'Guest User');

    try {
        $stmt = $pdo->prepare("INSERT INTO reviews (book_id, user_id, user_name, rating, comment) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$book_id, $user_id, $user_name, $rating, $comment]);

        echo json_encode(['success' => true, 'message' => 'Review added']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Failed to add review: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
}
?>
