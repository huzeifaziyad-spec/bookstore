<?php
header('Content-Type: application/json');
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET['book_id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Missing book_id']);
        exit;
    }

    $book_id = $_GET['book_id'];

    try {
        $stmt = $pdo->prepare("SELECT id, user_name, rating, comment, created_at FROM reviews WHERE book_id = ? ORDER BY created_at DESC");
        $stmt->execute([$book_id]);
        $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($reviews);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Failed to fetch reviews: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
}
?>
