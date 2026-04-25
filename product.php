<?php
require_once 'config/db.php';
include 'includes/header.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$product_id) {
    header('Location: /cartx/products.php');
    exit;
}

// Fetch product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: /cartx/products.php');
    exit;
}

$page_title = htmlspecialchars($product['name']) . ' - CartX';
?>

<div class="product-detail">
    <div class="product-detail-image">
        <img src="/cartx/assets/images/<?php echo htmlspecialchars($product['image']); ?>" 
             alt="<?php echo htmlspecialchars($product['name']); ?>">
    </div>
    
    <div class="product-detail-info">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        
        <div class="product-detail-price">$<?php echo number_format($product['price'], 2); ?></div>
        
        <?php if ($product['stock'] > 0): ?>
            <div class="stock-badge" style="background-color: #28a745;">In Stock (<?php echo $product['stock']; ?>)</div>
        <?php else: ?>
            <div class="stock-badge low">Out of Stock</div>
        <?php endif; ?>
        
        <p class="product-detail-description"><?php echo htmlspecialchars($product['description']); ?></p>
        
        <?php if ($product['stock'] > 0): ?>
            <form method="POST" action="/cartx/cart_action.php" style="display: flex; flex-direction: column; gap: 1rem;">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                
                <div class="quantity-selector">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="<?php echo $product['stock']; ?>" value="1">
                </div>
                
                <button 
                    type="button" 
                    class="cta-button" 
                    onclick="addProductToCart(<?php echo $product['id']; ?>)"
                >
                    Add to Cart
                </button>
            </form>
        <?php else: ?>
            <button class="cta-button" disabled style="opacity: 0.5; cursor: not-allowed;">Out of Stock</button>
        <?php endif; ?>
        
        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e0e0e0;">
            <h3 style="margin-bottom: 1rem;">Product Details</h3>
            <ul style="list-style: none;">
                <li style="padding: 0.5rem 0;"><strong>SKU:</strong> #<?php echo str_pad($product['id'], 4, '0', STR_PAD_LEFT); ?></li>
                <li style="padding: 0.5rem 0;"><strong>Availability:</strong> <?php echo $product['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?></li>
                <li style="padding: 0.5rem 0;"><strong>Shipping:</strong> Free for orders over $100</li>
                <li style="padding: 0.5rem 0;"><strong>Returns:</strong> 30-day easy returns</li>
            </ul>
        </div>
    </div>
</div>

<script>
function addProductToCart(productId) {
    const quantity = document.getElementById('quantity').value;
    
    fetch('/cartx/cart_action.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'add',
            product_id: productId,
            quantity: parseInt(quantity)
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Product added to cart!');
            document.getElementById('quantity').value = 1;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error adding to cart', 'error');
    });
}
</script>

<?php include 'includes/footer.php'; ?>
