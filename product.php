<?php

/**
 * ShopX E-Commerce - Product Detail Page
 * Display individual product information
 */

require_once 'config/config.php';
require_once 'includes/functions.php';

// Get product ID
$product_id = intval($_GET['id'] ?? 0);

if (!$product_id) {
    redirect(SITE_URL . '/index.php');
}

// Fetch product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    redirect(SITE_URL . '/index.php');
}

$page_title = $product['name'];

// Fetch related products from same category
$stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$stmt->execute([$product['category'], $product_id]);
$related_products = $stmt->fetchAll();

include 'includes/header.php';
?>

<style>
    .product-detail {
        margin-top: 90px;
        padding: var(--spacing-2xl) 0;
    }

    .product-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: var(--spacing-2xl);
        margin-bottom: var(--spacing-2xl);
    }

    .product-detail-image {
        width: 100%;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-xl);
    }

    .product-detail-info h1 {
        margin-bottom: var(--spacing-sm);
    }

    .product-detail-price {
        font-size: var(--font-size-3xl);
        color: var(--primary);
        font-weight: 700;
        margin: var(--spacing-md) 0;
    }

    .product-detail-description {
        color: var(--gray);
        line-height: 1.8;
        margin-bottom: var(--spacing-lg);
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        gap: var(--spacing-sm);
        margin: var(--spacing-lg) 0;
    }

    .qty-btn {
        width: 40px;
        height: 40px;
        border: 2px solid var(--gray-light);
        border-radius: var(--radius-md);
        background: var(--white);
        font-size: var(--font-size-lg);
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition-base);
    }

    .qty-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .qty-input {
        width: 80px;
        height: 40px;
        text-align: center;
        border: 2px solid var(--gray-light);
        border-radius: var(--radius-md);
        font-size: var(--font-size-lg);
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .product-detail-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="product-detail">
    <div class="container">
        <div class="product-detail-grid">
            <div>
                <img
                    src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($product['image']); ?>"
                    alt="<?php echo htmlspecialchars($product['name']); ?>"
                    class="product-detail-image">
            </div>

            <div class="product-detail-info">
                <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>

                <div class="product-detail-price"><?php echo format_price($product['price']); ?></div>

                <?php if ($product['stock'] > 0): ?>
                    <div class="product-stock <?php echo $product['stock'] < 10 ? 'low' : ''; ?>">
                        ✓ <?php echo $product['stock']; ?> in stock
                    </div>
                <?php else: ?>
                    <div class="product-stock out">✕ Out of stock</div>
                <?php endif; ?>

                <p class="product-detail-description">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </p>

                <?php if ($product['stock'] > 0): ?>
                    <div class="quantity-selector">
                        <button class="qty-btn qty-minus">−</button>
                        <input type="number" class="qty-input" value="1" min="1" max="<?php echo $product['stock']; ?>" id="product-quantity">
                        <button class="qty-btn qty-plus">+</button>
                    </div>

                    <button
                        class="btn btn-primary btn-lg"
                        onclick="addToCartWithQuantity()">
                        🛒 Add to Cart
                    </button>
                <?php else: ?>
                    <button class="btn btn-outline btn-lg" disabled>Out of Stock</button>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($related_products)): ?>
            <div class="mt-3">
                <h2 class="text-center mb-2">Related Products</h2>
                <div class="products-grid">
                    <?php foreach ($related_products as $related): ?>
                        <div class="product-card reveal">
                            <a href="product.php?id=<?php echo $related['id']; ?>">
                                <img
                                    src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($related['image']); ?>"
                                    alt="<?php echo htmlspecialchars($related['name']); ?>"
                                    class="product-image">
                            </a>
                            <div class="product-info">
                                <div class="product-category"><?php echo htmlspecialchars($related['category']); ?></div>
                                <h3 class="product-name">
                                    <a href="product.php?id=<?php echo $related['id']; ?>">
                                        <?php echo htmlspecialchars($related['name']); ?>
                                    </a>
                                </h3>
                                <div class="product-footer">
                                    <div class="product-price"><?php echo format_price($related['price']); ?></div>
                                    <?php if ($related['stock'] > 0): ?>
                                        <button
                                            class="btn btn-primary"
                                            onclick="addToCart(
                                                <?php echo $related['id']; ?>, 
                                                '<?php echo addslashes($related['name']); ?>', 
                                                <?php echo $related['price']; ?>, 
                                                '<?php echo addslashes($related['image']); ?>',
                                                event
                                            )">
                                            Add to Cart
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
    function addToCartWithQuantity() {
        const quantity = parseInt(document.getElementById('product-quantity').value);
        const productId = <?php echo $product['id']; ?>;
        const productName = '<?php echo addslashes($product['name']); ?>';
        const productPrice = <?php echo $product['price']; ?>;
        const productImage = '<?php echo addslashes($product['image']); ?>';

        console.log('Adding to cart with quantity:', quantity);

        // Add to cart multiple times based on quantity
        let completed = 0;
        for (let i = 0; i < quantity; i++) {
            fetch('cart_handler.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `action=add&product_id=${productId}&name=${encodeURIComponent(productName)}&price=${productPrice}&image=${encodeURIComponent(productImage)}`
                })
                .then(response => response.json())
                .then(data => {
                    completed++;
                    // Only show toast and update count after last item
                    if (completed === quantity) {
                        if (data.success) {
                            updateCartCount(data.cart_count);
                            showToast('success', 'Added to Cart', `${quantity} × ${productName} added to your cart`);
                        } else {
                            showToast('error', 'Error', data.message || 'Failed to add items to cart');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    if (completed === 0) {
                        showToast('error', 'Error', 'An error occurred. Please try again.');
                    }
                });
        }
    }

    // Quantity selector
    document.querySelector('.qty-minus').addEventListener('click', () => {
        const input = document.getElementById('product-quantity');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    });

    document.querySelector('.qty-plus').addEventListener('click', () => {
        const input = document.getElementById('product-quantity');
        const max = parseInt(input.max);
        if (parseInt(input.value) < max) {
            input.value = parseInt(input.value) + 1;
        }
    });
</script>

<?php include 'includes/footer.php'; ?>