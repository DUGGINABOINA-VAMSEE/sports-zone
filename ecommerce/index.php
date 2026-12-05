<?php
session_start();

require_once __DIR__ . '/includes/db.php';

// Search products
$search = trim($_GET['search'] ?? '');

if (!empty($search)) {
    $stmt = $conn->prepare(
        "SELECT * FROM products WHERE name LIKE :search"
    );

    $stmt->execute([
        ':search' => '%' . $search . '%'
    ]);
} else {
    $stmt = $conn->query("SELECT * FROM products");
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports Zone</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        /* Special Sports Quote Banner */
        .hero-quote {
            text-align: center;
            padding: 80px 20px;
            background: linear-gradient(135deg, #111111, #292929);
            color: white;
        }

        .hero-quote h1 {
            font-size: 42px;
            font-weight: bold;
            margin: 0;
            letter-spacing: 2px;
        }

        .hero-quote h2 {
            color: #ff8a30;
            font-size: 48px;
            margin: 15px 0;
            font-weight: bold;
        }

        .hero-quote p {
            font-size: 18px;
            color: #dddddd;
            margin-top: 15px;
        }

        .hero-quote .shop-button {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 30px;
            background: #ff8a30;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }

        .hero-quote .shop-button:hover {
            background: #e66f15;
        }

        @media (max-width: 600px) {
            .hero-quote h1 {
                font-size: 28px;
            }

            .hero-quote h2 {
                font-size: 34px;
            }

            .hero-quote p {
                font-size: 15px;
            }
        }

        /* Product Search */
        .search-container {
            width: 90%;
            max-width: 600px;
            margin: 25px auto 35px;
        }

        .search-container form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-container input {
            flex: 1;
            min-width: 0;
            padding: 14px;
            border: 2px solid #ff8a30;
            border-radius: 6px;
            font-size: 16px;
            outline: none;
        }

        .search-container input:focus {
            border-color: #2c3e50;
        }

        .search-container button {
            padding: 14px 25px;
            background: #ff8a30;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .search-container button:hover {
            background: #2c3e50;
        }

        .clear-search {
            color: #ff8a30;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 480px) {
            .search-container form {
                flex-wrap: wrap;
            }

            .search-container input {
                width: 100%;
                flex-basis: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header>
        <div class="header-container">
            <h1>Welcome to Sports Zone</h1>

            <nav>
                <a href="pages/login.php">Login</a>
                <a href="pages/register.php">Register</a>

                <a href="pages/cart.php" class="cart-link">
                    <img
                        src="images/cart-icon.png"
                        alt="Cart"
                        class="cart-icon"
                    >
                    Cart
                </a>

                <form method="POST" style="display: inline;">
                    <button
                        type="submit"
                        name="logout"
                        class="logout-button"
                    >
                        Logout
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <!-- Special Sports Quote Banner -->
    <section class="hero-quote">
        <div class="hero-content">

            <!-- Virat Kohli - Left Side -->
            <div class="hero-player left-player">
                <img src="images/virat.jpg" alt="Virat Kohli">
            </div>

            <!-- Quote - Middle -->
            <div class="hero-text">
                <h1>DON'T JUST WEAR</h1>
                <h2>THE GAME.</h2>
                <h1 class="highlight-text">LIVE THE GAME.</h1>

                <p>
                    Discover Your Style.<br>
                    Elevate Your Performance.
                </p>

                <a href="#products" class="shop-button">SHOP NOW</a>
            </div>

            <!-- Ronaldo - Right Side -->
            <div class="hero-player right-player">
                <img src="images/ronaldo.jpg" alt="Cristiano Ronaldo">
            </div>

        </div>
    </section>

    <!-- Main Products Section -->
    <div class="main-container">
        <main>
            <h2 id="products">Our Sports Collection</h2>

            <!-- Product Search -->
            <div class="search-container">
                <form method="GET" action="index.php">
                    <input
                        type="text"
                        name="search"
                        placeholder="Search sports products..."
                        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>"
                    >

                    <button type="submit">Search</button>

                    <?php if (!empty($search)) : ?>
                        <a href="index.php" class="clear-search">Clear</a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Product List -->
            <div class="product-list">
                <?php if (empty($products)) : ?>
                    <p>
                        <?= !empty($search)
                            ? 'No matching products found.'
                            : 'No products available.'; ?>
                    </p>
                <?php else : ?>
                    <?php foreach ($products as $product) : ?>
                        <div class="product">
                            <h3>
                                <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>
                            </h3>

                            <p>
                                Price: ₹<?= number_format($product['price'], 2); ?>
                            </p>

                            <p>
                                <?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <?php if (!empty($product['image'])) : ?>
                                <img
                                    src="images/<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>"
                                    class="product-image"
                                >
                            <?php endif; ?>

                            <!-- Add to Cart -->
                            <form method="POST" action="pages/cart.php">
                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?= htmlspecialchars((string) $product['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                >

                                <button
                                    type="submit"
                                    name="add_to_cart"
                                    class="add-to-cart-button"
                                >
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer>
        <p>
            &copy; <?= date('Y'); ?> Sports Zone.
            All rights reserved.
        </p>

        <p>PLAY WITH PASSION. NEVER STOP WINNING.</p>
    </footer>

</body>
</html>
