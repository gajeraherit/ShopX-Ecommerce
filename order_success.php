<?php

/**
 * ShopX E-Commerce - Order Success Page
 * Display order confirmation
 */

require_once 'config/config.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect(SITE_URL . '/user/login.php');
}

$order_id = intval($_GET['order_id'] ?? 0);

if (!$order_id) {
    redirect(SITE_URL . '/index.php');
}

// Fetch order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect(SITE_URL . '/index.php');
}

$page_title = 'Order Confirmation';

include 'includes/header.php';
?>

<style>
    .success-page {
        margin-top: 90px;
        padding: var(--spacing-2xl) 0;
        min-height: 70vh;
        text-align: center;
    }

    .success-animation {
        animation: scaleIn 0.6s ease-out;
    }

    .success-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto var(--spacing-lg);
        background: linear-gradient(135deg, var(--success), #059669);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 50px;
        color: var(--white);
        animation: bounce 1s ease-in-out;
    }

    .order-details {
        max-width: 600px;
        margin: var(--spacing-xl) auto;
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: var(--spacing-xl);
        box-shadow: var(--shadow-lg);
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: var(--spacing-sm) 0;
        border-bottom: 1px solid var(--light-dark);
    }

    .detail-row:last-child {
        border-bottom: none;
    }
</style>

<section class="success-page">
    <div class="container">
        <div class="success-animation">
            <div class="success-icon">✓</div>
            <h1>Order Placed Successfully!</h1>
            <p style="font-size: var(--font-size-lg); color: var(--gray); margin: var(--spacing-md) 0;">
                Thank you for your order. We'll send you a confirmation email shortly.
            </p>
        </div>

        <div class="order-details">
            <h3 style="margin-bottom: var(--spacing-md);">Order Details</h3>

            <div class="detail-row">
                <span style="color: var(--gray);">Order Number:</span>
                <span style="font-weight: 700;">#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></span>
            </div>

            <div class="detail-row">
                <span style="color: var(--gray);">Order Date:</span>
                <span style="font-weight: 600;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></span>
            </div>

            <div class="detail-row">
                <span style="color: var(--gray);">Total Amount:</span>
                <span style="font-weight: 700; color: var(--primary);"><?php echo format_price($order['total_amount']); ?></span>
            </div>

            <div class="detail-row">
                <span style="color: var(--gray);">Status:</span>
                <span style="font-weight: 600; color: var(--warning); text-transform: capitalize;">
                    <?php echo $order['status']; ?>
                </span>
            </div>

            <div class="detail-row">
                <span style="color: var(--gray);">Shipping To:</span>
                <span style="font-weight: 600;"><?php echo htmlspecialchars($order['shipping_name']); ?></span>
            </div>

            <div style="margin-top: var(--spacing-lg); padding-top: var(--spacing-lg); border-top: 2px solid var(--light-dark);">
                <p style="color: var(--gray); margin-bottom: var(--spacing-md);">
                    📦 Estimated delivery: 3-5 business days
                </p>

                <div style="display: flex; gap: var(--spacing-sm); justify-content: center;">
                    <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-primary">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>