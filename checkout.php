<?php
require_once 'config/db.php';
include 'includes/header.php';

$success_message = '';
$error_message = '';

// Handle checkout submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
    $email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '';
    $address = isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '';
    $city = isset($_POST['city']) ? htmlspecialchars($_POST['city']) : '';
    $zip = isset($_POST['zip']) ? htmlspecialchars($_POST['zip']) : '';
    
    // Validate inputs
    if (!empty($name) && !empty($email) && !empty($address) && !empty($city) && !empty($zip) && !empty($_SESSION['cart'])) {
        try {
            // Calculate total
            $total = 0;
            foreach ($_SESSION['cart'] as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            
            // Create order
            $stmt = $pdo->prepare("
            INSERT INTO orders (user_name, user_email, user_address, total, status, created_at)
            VALUES (?, ?, ?, ?, 'pending', NOW())
            ");
            $stmt->execute([$name, $email, $address, $total]);
            
            $order_id = $pdo->lastInsertId();
            
            // Insert order items
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            
            foreach ($_SESSION['cart'] as $product_id => $item) {
                $stmt->execute([$order_id, $product_id, $item['quantity'], $item['price']]);
            }
            
            // Clear cart
            $_SESSION['cart'] = [];
            
            // Redirect to thank you page
            header("Location: /cartx/thankyou.php?order_id=" . $order_id);
            exit;
            
        } catch (Exception $e) {
            $error_message = $e->getMessage();
        }
    } else {
        $error_message = 'Please fill in all fields and ensure your cart has items.';
    }
}

$page_title = 'Checkout - CartX';
?>

<div class="page-container">
    <h1 class="section-title">Checkout</h1>
    
    <?php if ($error_message): ?>
        <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>
    
    <?php if (!empty($_SESSION['cart'])): ?>
        <div class="checkout-container">
            <!-- ORDER FORM -->
            <form method="POST" class="checkout-form">
                <h2>Shipping Information</h2>
                
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                
                <div class="form-group">
                    <label for="address">Street Address *</label>
                    <input type="text" id="address" name="address" required>
                </div>
                
                <div class="form-group">
                    <label for="city">City *</label>
                    <input type="text" id="city" name="city" required>
                </div>
                
                <div class="form-group">
                    <label for="zip">ZIP Code *</label>
                    <input type="text" id="zip" name="zip" required>
                </div>
                
                <button type="submit" class="submit-button">Complete Order</button>
            </form>
            
            <!-- CART SUMMARY -->
            <div class="cart-summary">
                <h2>Order Summary</h2>
                
                <?php 
                $subtotal = 0;
                foreach ($_SESSION['cart'] as $product_id => $item): 
                    $item_total = $item['price'] * $item['quantity'];
                    $subtotal += $item_total;
                ?>
                    <div class="cart-item">
                        <div>
                            <div class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div style="font-size: 0.9rem; color: #999;">Qty: <?php echo $item['quantity']; ?></div>
                        </div>
                        <div class="cart-item-price">$<?php echo number_format($item_total, 2); ?></div>
                    </div>
                <?php endforeach; ?>
                
                <div class="cart-total">
                    Total: $<?php echo number_format($subtotal, 2); ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <h2>Your cart is empty</h2>
            <p>Add some items before checking out</p>
            <a href="/cartx/products.php" class="cta-button" style="margin-top: 2rem;">Continue Shopping</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
