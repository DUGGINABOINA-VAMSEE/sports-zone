
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

if (!isset($_GET['id'])) {
    die("Product ID missing.");
}

$id = (int) $_GET['id'];

// Get product image
$stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}

// Delete product from database
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$id]);

// Delete product image from images folder
if (!empty($product['image'])) {

    $imagePath = __DIR__ . '/../images/' .
                 basename($product['image']);

    if (is_file($imagePath)) {
        unlink($imagePath);
    }
}

header("Location: manage_products.php");
exit();
?>
