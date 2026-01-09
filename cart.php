<?php

/**
 * ShopX E-Commerce - Shopping Cart Page
 * Display cart items and checkout options
 */

require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'Shopping Cart';

// Get cart items
$cart_items = $_SESSION['cart'] ?? [];
$cart_total = get_cart_total();
$tax = $cart_total * 0.1; // 10% tax
$grand_total = $cart_total + $tax;

include 'includes/header.php';
?>

<style>
    .cart-page {
        margin-top: 90px;
        padding: var(--spacing-2xl) 0;
        min-height: 60vh;
    }

    .cart-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: var(--spacing-lg);
    }

    .cart-item {
        display: flex;
        gap: var(--spacing-md);
        padding: var(--spacing-md);
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        margin-bottom: var(--spacing-md);
    }

    .cart-item-image {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: var(--radius-md);
    }

    .cart-item-info {
        flex: 1;
    }

    .cart-item-name {
        font-size: var(--font-size-lg);
        font-weight: 600;
        margin-bottom: var(--spacing-xs);
    }

    .cart-item-price {
        color: var(--primary);
        font-weight: 600;
        margin-bottom: var(--spacing-sm);
    }

    .cart-item-actions {
        display: flex;
        align-items: center;
        gap: var(--spacing-md);
    }

    .remove-item-btn {
        color: var(--danger);
        cursor: pointer;
        font-size: var(--font-size-sm);
        transition: var(--transition-fast);
    }

    .remove-item-btn:hover {
        text-decoration: underline;
    }

    .cart-summary {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: var(--spacing-lg);
        box-shadow: var(--shadow-md);
        height: fit-content;
        position: sticky;
        top: 90px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: var(--spacing-sm);
    }

    .summary-row.total {
        font-size: var(--font-size-xl);
        font-weight: 700;
        padding-top: var(--spacing-md);
        border-top: 2px solid var(--light-dark);
        margin-top: var(--spacing-md);
    }

    @media (max-width: 768px) {
        .cart-grid {
            grid-template-columns: 1fr;
        }

        .cart-item {
            flex-direction: column;
        }

        .cart-item-image {
            width: 100%;
            height: 200px;
        }
    }
</style>

<section class="cart-page">
    <div class="container">
        <h1 class="text-center mb-3">Shopping Cart</h1>

        <?php if (empty($cart_items)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">🛒</div>
                <h3>Your cart is empty</h3>
                <p>Add some products to get started!</p>
                <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-primary mt-2">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-grid">
                <div class="cart-items-container">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item" data-item-id="<?php echo $item['id']; ?>" data-item-name="<?php echo htmlspecialchars($item['name']); ?>">
                            <img
                                src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($item['image']); ?>"
                                alt="<?php echo htmlspecialchars($item['name']); ?>"
                                class="cart-item-image">
                            <div class="cart-item-info">
                                <div class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                <div class="cart-item-price"><?php echo format_price($item['price']); ?></div>

                                <div class="cart-item-actions">
                                    <div class="quantity-selector">
                                        <button class="qty-btn qty-minus">−</button>
                                        <input
                                            type="number"
                                            class="qty-input"
                                            value="<?php echo $item['quantity']; ?>"
                                            min="1"
                                            max="99">
                                        <button class="qty-btn qty-plus">+</button>
                                    </div>

                                    <span class="item-subtotal">
                                        <?php echo format_price($item['price'] * $item['quantity']); ?>
                                    </span>

                                    <button class="remove-item-btn">Remove</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <h3>Order Summary</h3>

                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span class="cart-subtotal"><?php echo format_price($cart_total); ?></span>
                    </div>

                    <div class="summary-row">
                        <span>Tax (10%):</span>
                        <span class="cart-tax"><?php echo format_price($tax); ?></span>
                    </div>

                    <div class="summary-row total">
                        <span>Total:</span>
                        <span class="cart-grand-total"><?php echo format_price($grand_total); ?></span>
                    </div>

                    <?php if (is_logged_in()): ?>
                        <a href="<?php echo SITE_URL; ?>/checkout.php" class="btn btn-primary" style="width: 100%; margin-top: var(--spacing-md);">
                            Proceed to Checkout
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/user/login.php?redirect=checkout" class="btn btn-primary" style="width: 100%; margin-top: var(--spacing-md);">
                            Login to Checkout
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-outline" style="width: 100%; margin-top: var(--spacing-sm);">
                        Continue Shopping
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>