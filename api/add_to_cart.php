<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/db.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['book_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Book ID required']);
        exit;
    }

    $rawBookId = $data['book_id'];
    $quantity = isset($data['quantity']) ? (int)$data['quantity'] : 1;

    // Allow calling with either numeric id or book title
    if (is_numeric($rawBookId)) {
        $bookId = (int)$rawBookId;
    } else {
        $titleSearch = trim($rawBookId);
        // Try exact title match first
        $stmt = $pdo->prepare("SELECT id, title, price, image FROM books WHERE title = ? LIMIT 1");
        $stmt->execute([$titleSearch]);
        $book = $stmt->fetch();
        if ($book) {
            $bookId = (int)$book['id'];
        } else {
            // try case-insensitive match 
            $stmt = $pdo->prepare("SELECT id, title, price, image FROM books WHERE LOWER(title) = LOWER(?) LIMIT 1");
            $stmt->execute([$titleSearch]);
            $book = $stmt->fetch();
            if ($book) {
                $bookId = (int)$book['id'];
            } else {
                // try partial match
                $stmt = $pdo->prepare("SELECT id, title, price, image FROM books WHERE title LIKE ? LIMIT 1");
                $stmt->execute(["%" . $titleSearch . "%"]);
                $book = $stmt->fetch();
                if ($book) {
                    $bookId = (int)$book['id'];
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Book not found']);
                    exit;
                }
            }
        }
    }
    $userId = $_SESSION['user_id'] ?? null;
    $sessionId = session_id();

    try {
        // Check if book exists (final verification)
        $stmt = $pdo->prepare("SELECT id, title, price, image FROM books WHERE id = ?");
        $stmt->execute([$bookId]);
        $book = $stmt->fetch();

        if (!$book) {
            http_response_code(404);
            echo json_encode(['error' => 'Book not found']);
            exit;
        }

        // Check if item already in cart
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE book_id = ? AND ((user_id = ?) OR (user_id IS NULL AND session_id = ?))");
        $stmt->execute([$bookId, $userId, $sessionId]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Update quantity
            $newQuantity = $existing['quantity'] + $quantity;
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->execute([$newQuantity, $existing['id']]);
        } else {
            // Add new item
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, session_id, book_id, quantity) VALUES (?, ?, ?, ?)");
            $stmt->execute([$userId, $sessionId, $bookId, $quantity]);
        }

        echo json_encode([
            'success' => true,
            'message' => 'Book added to cart',
            'book' => $book
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to add to cart']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>