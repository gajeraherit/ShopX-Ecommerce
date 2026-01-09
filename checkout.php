<?php

/**
 * ShopX E-Commerce - Checkout Page
 * Process order and collect shipping information
 */

require_once 'config/config.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect(SITE_URL . '/user/login.php?redirect=checkout');
}

// Check if cart is empty
$cart_items = $_SESSION['cart'] ?? [];
if (empty($cart_items)) {
    redirect(SITE_URL . '/cart.php');
}

$page_title = 'Checkout';
$cart_total = get_cart_total();
$tax = $cart_total * 0.1;
$grand_total = $cart_total + $tax;

// Get user data
$user = get_user_by_id($pdo, $_SESSION['user_id']);

include 'includes/header.php';
?>

<style>
    .checkout-page {
        margin-top: 90px;
        padding: var(--spacing-2xl) 0;
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: var(--spacing-xl);
    }

    .checkout-section {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: var(--spacing-lg);
        box-shadow: var(--shadow-md);
        margin-bottom: var(--spacing-lg);
    }

    .checkout-section h3 {
        margin-bottom: var(--spacing-md);
        padding-bottom: var(--spacing-sm);
        border-bottom: 2px solid var(--light-dark);
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        padding: var(--spacing-sm) 0;
        border-bottom: 1px solid var(--light-dark);
    }

    .order-item:last-child {
        border-bottom: none;
    }

    @media (max-width: 768px) {
        .checkout-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="checkout-page">
    <div class="container">
        <h1 class="text-center mb-3">Checkout</h1>

        <!-- Progress Bar -->
        <div class="checkout-progress">
            <div class="progress-step completed">
                <div class="progress-step-circle">✓</div>
                <div class="progress-step-label">Cart</div>
            </div>
            <div class="progress-step active">
                <div class="progress-step-circle">2</div>
                <div class="progress-step-label">Shipping</div>
            </div>
            <div class="progress-step">
                <div class="progress-step-circle">3</div>
                <div class="progress-step-label">Payment</div>
            </div>
            <div class="progress-step">
                <div class="progress-step-circle">4</div>
                <div class="progress-step-label">Confirm</div>
            </div>
        </div>

        <div class="checkout-grid">
            <div>
                <!-- Shipping Information -->
                <div class="checkout-section">
                    <h3>Shipping Information</h3>
                    <form method="POST" action="place_order.php" data-validate>
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input
                                type="text"
                                name="shipping_name"
                                class="form-input"
                                value="<?php echo htmlspecialchars($user['name']); ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input
                                type="tel"
                                name="shipping_phone"
                                class="form-input"
                                value="<?php echo htmlspecialchars($user['phone']); ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Shipping Address</label>
                            <textarea
                                name="shipping_address"
                                class="form-input"
                                rows="4"
                                required
                                placeholder="Street address, City, State, ZIP Code"></textarea>
                        </div>

                        <!-- Payment Method (Placeholder) -->
                        <div class="checkout-section" style="margin-top: var(--spacing-lg);">
                            <h3>Payment Method</h3>
                            <div class="form-group">
                                <label style="display: flex; align-items: center; gap: var(--spacing-sm);">
                                    <input type="radio" name="payment_method" value="cod" checked>
                                    <span>Cash on Delivery</span>
                                </label>
                            </div>
                            <p style="color: var(--gray); font-size: var(--font-size-sm); margin-top: var(--spacing-sm);">
                                💳 Online payment gateway integration coming soon!
                            </p>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: var(--spacing-lg);">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div>
                <div class="checkout-section">
                    <h3>Order Summary</h3>

                    <?php foreach ($cart_items as $item): ?>
                        <div class="order-item">
                            <div>
                                <div style="font-weight: 600;"><?php echo htmlspecialchars($item['name']); ?></div>
                                <div style="color: var(--gray); font-size: var(--font-size-sm);">
                                    Qty: <?php echo $item['quantity']; ?>
                                </div>
                            </div>
                            <div style="font-weight: 600;">
                                <?php echo format_price($item['price'] * $item['quantity']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div style="margin-top: var(--spacing-md); padding-top: var(--spacing-md); border-top: 2px solid var(--light-dark);">
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span><?php echo format_price($cart_total); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Tax (10%):</span>
                            <span><?php echo format_price($tax); ?></span>
                        </div>
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span><?php echo format_price($grand_total); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>