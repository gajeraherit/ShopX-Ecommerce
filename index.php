<?php

/**
 * ShopX E-Commerce - Homepage
 * Animated product listing with hero section
 */

require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'Home';

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();

// Include header
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Welcome to ShopX</h1>
        <p>Discover premium products at unbeatable prices</p>
        <a href="#products" class="btn btn-white">Shop Now</a>
    </div>
</section>

<!-- Products Section -->
<section class="section" id="products">
    <div class="container">
        <h2 class="text-center mb-3">Featured Products</h2>

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">📦</div>
                <h3>No Products Available</h3>
                <p>Check back soon for amazing products!</p>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <a href="product.php?id=<?php echo $product['id']; ?>">
                            <img
                                src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($product['image']); ?>"
                                alt="<?php echo htmlspecialchars($product['name']); ?>"
                                class="product-image">
                        </a>
                        <div class="product-info">
                            <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                            <h3 class="product-name">
                                <a href="product.php?id=<?php echo $product['id']; ?>">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </a>
                            </h3>
                            <p class="product-description">
                                <?php echo truncate_text(htmlspecialchars($product['description']), 80); ?>
                            </p>
                            <div class="product-footer">
                                <div>
                                    <div class="product-price"><?php echo format_price($product['price']); ?></div>
                                    <?php if ($product['stock'] > 0): ?>
                                        <div class="product-stock <?php echo $product['stock'] < 10 ? 'low' : ''; ?>">
                                            <?php echo $product['stock']; ?> in stock
                                        </div>
                                    <?php else: ?>
                                        <div class="product-stock out">Out of stock</div>
                                    <?php endif; ?>
                                </div>
                                <?php if ($product['stock'] > 0): ?>
                                    <button
                                        class="btn btn-primary"
                                        onclick="addToCart(
                                            <?php echo $product['id']; ?>, 
                                            '<?php echo addslashes($product['name']); ?>', 
                                            <?php echo $product['price']; ?>, 
                                            '<?php echo addslashes($product['image']); ?>',
                                            event
                                        )">
                                        Add to Cart
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-outline" disabled>Out of Stock</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>