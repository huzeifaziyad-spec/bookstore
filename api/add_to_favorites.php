<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['book_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Book ID required']);
    exit;
}

$bookId = (int)$data['book_id'];
$quantity = 1;
$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$sessionId = session_id();

try {
    // ensure favorites table exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS favorites (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        session_id VARCHAR(255) NULL,
        book_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_fav (user_id, session_id, book_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // verify book exists
    $stmt = $pdo->prepare("SELECT id, title FROM books WHERE id = ?");
    $stmt->execute([$bookId]);
    $book = $stmt->fetch();
    if (!$book) {
        http_response_code(404);
        echo json_encode(['error' => 'Book not found']);
        exit;
    }

    // check existing favorite
    $stmt = $pdo->prepare("SELECT id FROM favorites WHERE book_id = ? AND ((user_id = ?) OR (user_id IS NULL AND session_id = ?))");
    $stmt->execute([$bookId, $userId, $sessionId]);
    $existing = $stmt->fetch();

    if ($existing) {
        // remove favorite
        $stmt = $pdo->prepare("DELETE FROM favorites WHERE id = ?");
        $stmt->execute([$existing['id']]);
        echo json_encode(['success' => true, 'removed' => true, 'book' => $book]);
        exit;
    } else {
        // insert favorite
        $stmt = $pdo->prepare("INSERT INTO favorites (user_id, session_id, book_id) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $sessionId, $bookId]);
        echo json_encode(['success' => true, 'removed' => false, 'book' => $book]);
        exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to toggle favorite']);
    exit;
}

?>
