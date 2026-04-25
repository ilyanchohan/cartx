<?php
require_once 'config/db.php';
include 'includes/header.php';

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$order = null;
$order_items = [];

if ($order_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();
    
    if ($order) {
        $stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt->execute([$order_id]);
        $order_items = $stmt->fetchAll();
    }
}

$page_title = 'Order Confirmed - CartX';
?>

<div class="page-container" style="text-align: center; padding: 4rem 2rem;">
    <?php if ($order): ?>
        <div style="max-width: 600px; margin: 0 auto;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">✓</div>
            <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Order Confirmed</h1>
            <p style="font-size: 1.1rem; color: #666; margin-bottom: 2rem;">Thank you for your purchase!</p>
            
            <div style="background-color: var(--color-light-gray); padding: 2rem; margin-bottom: 2rem; text-align: left;">
                <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem;">Order Details</h2>
                
                <div style="display: grid; gap: 1rem; margin-bottom: 2rem;">
                    <div>
                        <strong>Order ID:</strong> #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?>
                    </div>
                    <div>
                        <strong>Name:</strong> <?php echo htmlspecialchars($order['user_name']); ?>
                    </div>
                    <div>
                        <strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?>
                    </div>
                    <div>
                        <strong>Address:</strong> <?php echo htmlspecialchars($order['user_address']); ?>
                    </div>
                    <div>
                        <strong>Status:</strong> <span style="text-transform: uppercase; background: #ffc107; padding: 0.25rem 0.75rem;">Pending</span>
                    </div>
                </div>
                
                <h3 style="margin-bottom: 1rem; border-top: 1px solid #ddd; padding-top: 1rem;">Items Ordered</h3>
                <?php foreach ($order_items as $item): ?>
                    <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #ddd;">
                        <div>
                            <div><strong><?php echo htmlspecialchars($item['name']); ?></strong></div>
                            <div style="font-size: 0.9rem; color: #666;">Qty: <?php echo $item['quantity']; ?></div>
                        </div>
                        <div style="color: var(--color-yellow); font-weight: 700;">
                            $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div style="display: flex; justify-content: space-between; margin-top: 1.5rem; padding-top: 1rem; border-top: 2px solid var(--color-yellow); font-size: 1.25rem;">
                    <strong>Total:</strong>
                    <strong style="color: var(--color-yellow);">$<?php echo number_format($order['total'], 2); ?></strong>
                </div>
            </div>
            
            <p style="color: #666; margin-bottom: 2rem;">
                A confirmation email has been sent to <strong><?php echo htmlspecialchars($order['user_email']); ?></strong>
            </p>
            
            <a href="/cartx/index.php" class="cta-button" style="margin-right: 1rem;">Back to Home</a>
            <a href="/cartx/products.php" class="cta-button" style="background-color: white; color: black; border-color: black;">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div style="max-width: 600px; margin: 0 auto;">
            <h1 style="font-size: 2.5rem; margin-bottom: 2rem;">Order Not Found</h1>
            <p style="color: #666; margin-bottom: 2rem;">We couldn't find this order.</p>
            <a href="/cartx/index.php" class="cta-button">Return Home</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>