<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/db.php';
session_start();

$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$sessionId = session_id();

try {
    $stmt = $pdo->prepare("SELECT book_id FROM favorites WHERE (user_id = ?) OR (user_id IS NULL AND session_id = ?)");
    $stmt->execute([$userId, $sessionId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $ids = array_map(function($r){ return (int)$r['book_id']; }, $rows);
    echo json_encode($ids);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([]);
}

?>
