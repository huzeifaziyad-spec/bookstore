<?php
session_start();
if (empty($_SESSION['user_id']) || empty($_SESSION['is_admin'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Admin authentication required']);
    exit;
}
?>
