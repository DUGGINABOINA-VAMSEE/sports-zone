
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT products.name, products.price, cart.quantity
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
");

$stmt->execute([$user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;

foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}

if (empty($items)) {
    die("Your cart is empty. Please add products first.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout - Sports Store</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    color: #333;
}

.header {
    background: #222;
    color: white;
    padding: 20px 40px;
    font-size: 24px;
    font-weight: bold;
}

.container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
}

h2 {
    margin-bottom: 25px;
    color: #222;
}

.checkout-layout {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 25px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.card h3 {
    margin-bottom: 20px;
    color: #222;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 14px 10px;
    border-bottom: 1px solid #eee;
    text-align: left;
}

th {
    background: #f8f8f8;
}

.total {
    display: flex;
    justify-content: space-between;
    font-size: 21px;
    font-weight: bold;
    margin-top: 25px;
    padding-top: 15px;
    border-top: 2px solid #eee;
}

.place-order {
    display: block;
    width: 100%;
    background: #28a745;
    color: white;
    padding: 15px;
    border: none;
    border-radius: 6px;
    font-size: 17px;
    font-weight: bold;
    margin-top: 25px;
    cursor: pointer;
}

.place-order:hover {
    background: #218838;
}

.back {
    display: inline-block;
    margin-top: 20px;
    color: #007bff;
    text-decoration: none;
}

@media (max-width: 768px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }

    .header {
        padding: 18px;
    }

    .container {
        margin: 15px auto;
    }

    .card {
        padding: 15px;
        overflow-x: auto;
    }
}
</style>
</head>

<body>

<div class="header">
    SPORTS STORE
</div>

<div class="container">

    <h2>Checkout</h2>

    <div class="checkout-layout">

        <div class="card">
            <h3>Order Summary</h3>

            <table>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>

                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td>₹<?= number_format($item['price'], 2) ?></td>
                    <td><?= (int)$item['quantity'] ?></td>
                    <td>
                        ₹<?= number_format(
                            $item['price'] * $item['quantity'], 2
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>

            <div class="total">
                <span>Total Amount</span>
                <span>₹<?= number_format($total, 2) ?></span>
            </div>
        </div>

        <div class="card">
            <h3>Payment Information</h3>

            <p>Review your order total before placing your order.</p>

            <div class="total">
                <span>Grand Total</span>
                <span>₹<?= number_format($total, 2) ?></span>
            </div>

            <button class="place-order" type="button"
                onclick="alert('Order placement is not connected yet.');">
                Place Order
            </button>

            <a href="cart.php" class="back">
                ← Back to Cart
            </a>
        </div>

    </div>

</div>

</body>
</html>
