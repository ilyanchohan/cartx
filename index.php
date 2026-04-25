<?php
require_once 'config/db.php';
$page_title = 'CartX - Premium Sneaker Store';
include 'includes/header.php';

// Fetch featured products (latest 6)
$stmt = $pdo->prepare("SELECT * FROM products ORDER BY id DESC LIMIT 6");
$stmt->execute();
$featured_products = $stmt->fetchAll();
?>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-content">
        <h1>NEXT LEVEL KICKS</h1>
        <p>Curated premium sneakers for those who demand excellence</p>
        <a href="/cartx/products.php" class="cta-button">Shop Now</a>
    </div>
</section>

<!-- MARQUEE SECTION -->
<section class="marquee-section">
    <div class="marquee">
        <span>FREE SHIPPING ON ORDERS OVER $100</span>
        <span>30-DAY RETURNS</span>
        <span>100% AUTHENTIC GUARANTEE</span>
        <span>FREE SHIPPING ON ORDERS OVER $100</span>
        <span>30-DAY RETURNS</span>
        <span>100% AUTHENTIC GUARANTEE</span>
    </div>
</section>

<!-- FEATURED PRODUCTS SECTION -->
<section class="products-section">
    <h2 class="section-title">Featured Drops</h2>
    
    <?php if (!empty($featured_products)): ?>
        <div class="products-grid">
            <?php foreach ($featured_products as $product): ?>
                <div class="product-card">
    <a href="/cartx/product.php?id=<?php echo $product['id']; ?>">
    <div class="product-image">
        <img src="/cartx/assets/images/<?php echo htmlspecialchars($product['image']); ?>" 
             alt="<?php echo htmlspecialchars($product['name']); ?>">
    </div>
    </a>
    <div class="product-info">
        <h3 class="product-name">
            <a href="/cartx/product.php?id=<?php echo $product['id']; ?>" style="text-decoration:none; color:inherit;">
                <?php echo htmlspecialchars($product['name']); ?>
            </a>
        </h3>
                        <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                        <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 80)) . '...'; ?></p>
                        <button class="add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>" data-quantity="1">
                            Add to Cart
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <h2>No products available</h2>
            <p>Check back soon for new releases</p>
        </div>
    <?php endif; ?>
</section>

<!-- FEATURES SECTION -->
<section class="features-section">
    <div class="features-grid">
        <div class="feature-item">
            <div class="feature-icon">🚚</div>
            <h3>Free Shipping</h3>
            <p>On orders over $100 worldwide</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">↩️</div>
            <h3>Easy Returns</h3>
            <p>30-day no questions asked returns</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">🔒</div>
            <h3>Secure Payment</h3>
            <p>SSL encrypted checkout</p>
        </div>
        <div class="feature-item">
            <div class="feature-icon">✓</div>
            <h3>100% Authentic</h3>
            <p>Every product verified and guaranteed</p>
        </div>
    </div>
</section>

<!-- CTA BANNER -->
<section style="background: linear-gradient(135deg, var(--color-black) 0%, var(--color-dark-gray) 100%); color: white; padding: 4rem 2rem; text-align: center;">
    <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Join Our Community</h2>
    <p style="font-size: 1.1rem; margin-bottom: 2rem; color: #ccc;">Get exclusive drops, early access, and special offers</p>
    <a href="/cartx/contact.php" class="cta-button">Get in Touch</a>
</section>

<?php include 'includes/footer.php'; ?>
