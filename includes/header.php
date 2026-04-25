<?php
session_start();

// Initialize cart in session if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Count cart items
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_count += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'CartX - Premium Sneaker Store'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/cartx/assets/css/style.css">
</head>
<body>
<header class="navbar">
    <div class="navbar-container">
        <div class="navbar-left">
            <a href="/cartx/index.php" class="logo">CARTX</a>
        </div>
        <nav class="navbar-center">
            <a href="/cartx/index.php">Home</a>
            <a href="/cartx/products.php">Shop</a>
            <a href="/cartx/contact.php">Contact</a>
        </nav>
        <div class="navbar-right">
            <a href="/cartx/checkout.php" class="cart-icon">
                <span class="cart-icon-svg">🛒</span>
                <?php if ($cart_count > 0): ?>
                    <span class="cart-badge"><?php echo $cart_count; ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>
</header>
