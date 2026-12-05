<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../includes/db.php';

$user_id = $_SESSION['user_id'];

// Update cart quantity
if (isset($_POST['update_quantity'])) {

    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    if ($quantity > 0) {
        $stmt = $conn->prepare(
            "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?"
        );

        $stmt->execute([$quantity, $user_id, $product_id]);
    }

    header("Location: cart.php");
    exit();
}

// Remove product from cart
if (isset($_POST['remove_from_cart'])) {

    $product_id = (int)$_POST['product_id'];

    $stmt = $conn->prepare(
        "DELETE FROM cart WHERE user_id = ? AND product_id = ?"
    );

    $stmt->execute([$user_id, $product_id]);

    header("Location: cart.php");
    exit();
}

// Fetch cart products
$stmt = $conn->prepare("
    SELECT products.id, products.name, products.price,
           products.image, cart.quantity
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
");

$stmt->execute([$user_id]);

$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_cost = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shopping Cart - Sports Store</title>

<style>

/* GENERAL */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    color: #333;
}

/* HEADER */

.header {
    background: #111;
    color: white;
    padding: 20px 40px;
    font-size: 25px;
    font-weight: bold;
    letter-spacing: 2px;
}

/* PLAY WITH PASSION BANNER */

.cart-banner {
    width: 100%;
    min-height: 230px;
    background: linear-gradient(120deg, #111111, #333333, #111111);
    color: white;
    text-align: center;
    padding: 55px 20px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    border-bottom: 5px solid #ff6600;
}

.cart-banner h1 {
    font-size: 45px;
    font-weight: bold;
    letter-spacing: 4px;
    color: #ffffff;
    margin-bottom: 15px;
}

.cart-banner p {
    font-size: 19px;
    color: #eeeeee;
    letter-spacing: 1px;
}

.banner-line {
    width: 90px;
    height: 4px;
    background: #ff6600;
    margin-top: 20px;
}

/* MAIN CONTAINER */

.container {
    width: 90%;
    max-width: 1200px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

h2 {
    text-align: center;
    font-size: 28px;
    margin-bottom: 30px;
    color: #222;
}

/* CART ITEMS */

.cart-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid #eeeeee;
    border-radius: 10px;
    background: #fff;
}

.cart-item img {
    width: 110px;
    height: 110px;
    object-fit: contain;
}

.item-details {
    flex: 1;
}

.item-name {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 10px;
    color: #222;
}

.item-price {
    font-size: 16px;
    color: #555;
    margin-bottom: 7px;
}

/* ACTIONS */

.item-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.item-actions form {
    display: flex;
    align-items: center;
    gap: 8px;
}

.quantity {
    width: 65px;
    padding: 9px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.item-actions button {
    padding: 10px 14px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.item-actions button:hover {
    background: #0056b3;
}

.remove-btn {
    background: #dc3545 !important;
}

.remove-btn:hover {
    background: #bd2130 !important;
}

/* TOTAL */

.total-cost {
    text-align: right;
    font-size: 26px;
    font-weight: bold;
    margin-top: 30px;
    padding: 20px;
    border-top: 2px solid #eeeeee;
    color: #222;
}

/* EMPTY CART */

.empty-cart {
    text-align: center;
    padding: 40px;
    font-size: 20px;
    color: #777;
}

/* BOTTOM BUTTONS */

.cart-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 25px;
    gap: 15px;
}

.cart-actions a {
    display: inline-block;
    padding: 14px 22px;
    background: #222;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 16px;
}

.cart-actions a:hover {
    background: #444;
}

.checkout-btn {
    background: #28a745 !important;
}

.checkout-btn:hover {
    background: #218838 !important;
}

/* FOOTER */

.footer {
    background: #111;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: 40px;
}

/* MOBILE RESPONSIVE */

@media (max-width: 768px) {

    .cart-banner {
        min-height: 180px;
        padding: 35px 15px;
    }

    .cart-banner h1 {
        font-size: 28px;
        letter-spacing: 2px;
    }

    .cart-banner p {
        font-size: 14px;
    }

    .container {
        width: 95%;
        padding: 15px;
    }

    .cart-item {
        flex-direction: column;
        text-align: center;
    }

    .item-actions {
        flex-wrap: wrap;
        justify-content: center;
    }

    .cart-actions {
        flex-direction: column;
    }

    .cart-actions a {
        text-align: center;
    }

    .total-cost {
        text-align: center;
        font-size: 21px;
    }
}

</style>

</head>

<body>

<!-- HEADER -->

<div class="header">
    SPORTS STORE
</div>

<!-- PLAY WITH PASSION BANNER -->

<div class="cart-banner">

    <h1>PLAY WITH PASSION.</h1>

    <p>Every Champion Starts with the Right Gear.</p>

    <div class="banner-line"></div>

</div>

<!-- CART CONTAINER -->

<div class="container">

    <h2>🛒 Your Shopping Cart</h2>

    <?php if (empty($cart_items)): ?>

        <p class="empty-cart">
            Your cart is empty. Start shopping now!
        </p>

    <?php else: ?>

        <?php foreach ($cart_items as $product): ?>

            <?php
            $quantity = (int)$product['quantity'];

            $subtotal = $product['price'] * $quantity;

            $total_cost += $subtotal;
            ?>

            <div class="cart-item">

                <img
                    src="../images/<?php echo htmlspecialchars(basename($product['image'] ?? '')); ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>"
                >

                <div class="item-details">

                    <div class="item-name">
                        <?php echo htmlspecialchars($product['name']); ?>
                    </div>

                    <div class="item-price">
                        Price: ₹<?php echo number_format($product['price'], 2); ?>
                    </div>

                    <div class="item-price">
                        Quantity: <?php echo $quantity; ?>
                    </div>

                    <div class="item-price">
                        Subtotal: ₹<?php echo number_format($subtotal, 2); ?>
                    </div>

                </div>

                <div class="item-actions">

                    <form method="POST">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?php echo (int)$product['id']; ?>"
                        >

                        <input
                            type="number"
                            name="quantity"
                            value="<?php echo $quantity; ?>"
                            min="1"
                            class="quantity"
                            required
                        >

                        <button type="submit" name="update_quantity">
                            Update
                        </button>

                    </form>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?php echo (int)$product['id']; ?>"
                        >

                        <button
                            type="submit"
                            name="remove_from_cart"
                            class="remove-btn"
                        >
                            Remove
                        </button>

                    </form>

                </div>

            </div>

        <?php endforeach; ?>

        <!-- TOTAL -->

        <div class="total-cost">

            Total Amount:
            ₹<?php echo number_format($total_cost, 2); ?>

        </div>

    <?php endif; ?>

    <!-- NAVIGATION -->

    <div class="cart-actions">

        <a href="../index.php">
            ← Continue Shopping
        </a>

        <?php if (!empty($cart_items)): ?>

            <a href="checkout.php" class="checkout-btn">
                Proceed to Checkout →
            </a>

        <?php endif; ?>

    </div>

</div>

<!-- FOOTER -->

<div class="footer">
    © 2026 Sports Store | Play With Passion.
</div>

</body>
</html>