<?php
require_once 'config/db.php';
$page_title = 'Shop - CartX';
include 'includes/header.php';

// Handle search
$search = '';
$where = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = htmlspecialchars($_GET['search']);
    $where = "WHERE name LIKE ?";
}

// Fetch products
if ($where) {
    $stmt = $pdo->prepare("SELECT * FROM products $where ORDER BY name ASC");
    $stmt->execute(['%' . $search . '%']);
} else {
    $stmt = $pdo->prepare("SELECT * FROM products ORDER BY name ASC");
    $stmt->execute();
}

$products = $stmt->fetchAll();
?>

<div class="page-container">
    <h1 class="section-title">Shop All</h1>
    
    <!-- SEARCH SECTION -->
    <form method="GET" class="search-section">
        <input 
            type="text" 
            name="search" 
            class="search-input" 
            placeholder="Search sneakers..."
            value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
        >
        <button type="submit" class="search-button">Search</button>
        <?php if ($search): ?>
            <a href="/cartx/products.php" style="padding: 1rem 2rem; background: #f0f0f0; text-decoration: none; color: black; font-weight: 600; display: flex; align-items: center;">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (!empty($products)): ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <a href="/cartx/product.php?id=<?php echo $product['id']; ?>">
    <div class="product-image">
        <img src="/cartx/assets/images/<?php echo htmlspecialchars($product['image']); ?>" 
             alt="<?php echo htmlspecialchars($product['name']); ?>">
    </div>
</a>
                    <div class="product-info">
                        <a href="/cartx/product.php?id=<?php echo $product['id']; ?>" style="text-decoration: none; color: black;">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                        </a>
                        <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                        <p class="product-description">
                            <?php 
                            $desc = htmlspecialchars($product['description']); 
                            echo strlen($desc) > 60 ? substr($desc, 0, 60) . '...' : $desc; 
                            ?>
                        </p>
                        <button 
                            class="add-to-cart-btn" 
                            data-product-id="<?php echo $product['id']; ?>" 
                            data-quantity="1"
                        >
                            Add to Cart
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <h2>No products found</h2>
            <p>
                <?php 
                if ($search) {
                    echo "No results for \"" . htmlspecialchars($search) . "\". Try a different search.";
                } else {
                    echo "No products available at the moment.";
                }
                ?>
            </p>
            <a href="/cartx/products.php" class="cta-button" style="margin-top: 2rem;">View All Products</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
