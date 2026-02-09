
<?php
require_once "../config/db.php";

$type = isset($_GET['type']) ? $_GET['type'] : 'all';
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 0;

try {
	$sql = "SELECT b.*, c.name AS category FROM books b LEFT JOIN categories c ON b.category_id = c.id";
	$where = [];
	$params = [];

	if ($type === 'featured') {
		$where[] = 'b.is_featured = 1';
	} elseif ($type === 'newarrival') {
		$where[] = 'b.is_newarrival = 1';
	} elseif ($type === 'bestseller') {
		$where[] = 'b.is_bestseller = 1';
	}

	if (!empty($where)) {
		$sql .= ' WHERE ' . implode(' AND ', $where);
	}

	$sql .= ' ORDER BY b.created_at DESC';
	if ($limit > 0) {
		$sql .= ' LIMIT ' . $limit;
	}

	$stmt = $pdo->query($sql);
	$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
	echo json_encode($books);
} catch (Exception $e) {
	// For debugging return the exception message (remove or sanitize in production)
	http_response_code(500);
	echo json_encode(['error' => 'Failed to fetch books', 'detail' => $e->getMessage()]);
}
?>
