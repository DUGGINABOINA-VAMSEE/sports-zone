<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product ID");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found");
}

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $image = $product['image'];

    if (!empty($_FILES['image']['name'])) {

        $allowed = ['image/jpeg', 'image/png', 'image/webp'];

        $fileType = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($fileType, $allowed)) {
            die("Only JPG, PNG and WEBP images are allowed.");
        }

        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            die("Image must be smaller than 5 MB.");
        }

        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        $newImage = uniqid('product_', true) . '.' . $extension;

        $uploadPath = '../images/' . $newImage;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {

            $oldImage = '../images/' . basename($product['image']);

            if (is_file($oldImage)) {
                unlink($oldImage);
            }

            $image = $newImage;

        } else {
            die("Image upload failed.");
        }
    }

    $stmt = $conn->prepare(
        "UPDATE products SET name=?, price=?, description=?, image=? WHERE id=?"
    );

    $stmt->execute([$name, $price, $description, $image, $id]);

    header("Location: manage_products.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Product Name</label><br>
    <input type="text" name="name"
    value="<?= htmlspecialchars($product['name']) ?>" required><br><br>

    <label>Price</label><br>
    <input type="number" step="0.01" name="price"
    value="<?= htmlspecialchars($product['price']) ?>" required><br><br>

    <label>Description</label><br>
    <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea><br><br>

    <label>Current Image</label><br>

    <img src="../images/<?= htmlspecialchars(basename($product['image'])) ?>"
         width="120"><br><br>

    <label>Upload New Image</label><br>
    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"><br><br>

    <button type="submit" name="update">Update Product</button>

</form>

<br>

<a href="manage_products.php">Back to Products</a>

</body>
</html>