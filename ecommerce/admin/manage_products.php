<?php
session_start();

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
require_once '../includes/db.php';

// Fetch all products
try {
    $stmt = $conn->query("SELECT * FROM products ORDER BY id DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error fetching products: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Products</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fa;
        }

        .container {
            width: 80%;
            margin: 50px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #28a745;
            color: white;
        }

        td img {
            width: 50px;
            height: auto;
        }

        .actions a {
            margin: 0 5px;
            padding: 5px 10px;
            color: #007bff;
            text-decoration: none;
            border: 1px solid #007bff;
            border-radius: 4px;
        }

        .actions a:hover {
            background-color: #007bff;
            color: white;
        }

        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .empty {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Manage Products</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Description</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>

        <?php if (!empty($products)): ?>

            <?php foreach ($products as $product): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($product['id']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($product['name']); ?>
                    </td>

                    <td>
                        $<?= number_format($product['price'], 2); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($product['description']); ?>
                    </td>

                    <td>
                        <img
                            src="../images/<?= htmlspecialchars($product['image']); ?>"
                            alt="Product Image"
                        >
                    </td>

                    <td class="actions">

                        <a href="edit_product.php?id=<?= $product['id']; ?>">
                            Edit
                        </a>

                        <a href="delete_product.php?id=<?= $product['id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this product?');">
                            Delete
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="6" class="empty">
                    No products available.
                </td>
            </tr>

        <?php endif; ?>

    </table>

    <a href="dashboard.php" class="btn-back">
        Back to Dashboard
    </a>

</div>

</body>
</html>5