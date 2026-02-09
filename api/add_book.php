
<?php
header('Content-Type: application/json');
require_once "../config/db.php";
// Require admin session
require_once __DIR__ . '/admin_required.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['title']) || empty($_POST['author']) || empty($_POST['price'])) {
        echo json_encode(['success' => false, 'error' => 'All fields are required']);
        exit;
    }

    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $category = !empty($_POST['category']) ? $_POST['category'] : null;
    $description = !empty($_POST['description']) ? $_POST['description'] : null;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
    $isbn = !empty($_POST['isbn']) ? $_POST['isbn'] : null;
    $is_featured = !empty($_POST['is_featured']) ? 1 : 0;
    $is_newarrival = !empty($_POST['is_newarrival']) ? 1 : 0;
    $is_bestseller = !empty($_POST['is_bestseller']) ? 1 : 0;
    $rating = isset($_POST['rating']) && $_POST['rating'] !== '' ? (float)$_POST['rating'] : null;

    $imageName = "";
    if (!empty($_FILES['image']['name'])) {
        // Save uploads into assets/ to match existing site layout
        $uploadsDir = __DIR__ . '/../assets/';
        if (!is_dir($uploadsDir)) {
            mkdir($uploadsDir, 0755, true);
        }
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadsDir . $imageName);
        // Store relative path as used elsewhere
        $imageName = 'assets/' . $imageName;
    }

    // Resolve category id if name provided
    $category_id = null;
    if ($category) {
        // Try to find existing category by name
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE name = ? LIMIT 1");
        $stmt->execute([$category]);
        $c = $stmt->fetch();
        if ($c) {
            $category_id = $c['id'];
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$category]);
            $category_id = $pdo->lastInsertId();
        }
    }

    $stmt = $pdo->prepare("INSERT INTO books (title, author, price, image, category_id, quantity, isbn, is_featured, is_newarrival, is_bestseller, description, rating) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $author, $price, $imageName, $category_id, $quantity, $isbn, $is_featured, $is_newarrival, $is_bestseller, $description, $rating]);

    echo json_encode(['success' => true, 'message' => 'Book added successfully']);
}
?>
