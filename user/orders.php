<?php

/**
 * ShopX E-Commerce - User Orders Page
 * Display user's order history
 */

require_once '../config/config.php';
require_once '../includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect(SITE_URL . '/user/login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch user's orders
$stmt = $pdo->prepare("
    SELECT * FROM orders 
    WHERE user_id = ? 
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

// Fetch order items for each order
$order_items = [];
if (!empty($orders)) {
    $order_ids = array_column($orders, 'id');
    $placeholders = implode(',', array_fill(0, count($order_ids), '?'));
    $stmt = $pdo->prepare("
        SELECT oi.*, p.name as product_name, p.image as product_image 
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id IN ($placeholders)
    ");
    $stmt->execute($order_ids);
    $items = $stmt->fetchAll();

    foreach ($items as $item) {
        $order_items[$item['order_id']][] = $item;
    }
}

$page_title = 'My Orders';
include '../includes/header.php';
?>

<style>
    .orders-page {
        margin-top: 90px;
        padding: var(--spacing-2xl) 0;
        min-height: 60vh;
    }

    .orders-header {
        text-align: center;
        margin-bottom: var(--spacing-2xl);
    }

    .orders-header h1 {
        margin-bottom: var(--spacing-sm);
    }

    .order-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        padding: var(--spacing-lg);
        margin-bottom: var(--spacing-lg);
        transition: var(--transition-base);
    }

    .order-card:hover {
        box-shadow: var(--shadow-xl);
        transform: translateY(-2px);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: var(--spacing-md);
        border-bottom: 2px solid var(--light-dark);
        margin-bottom: var(--spacing-md);
    }

    .order-id {
        font-size: var(--font-size-lg);
        font-weight: 700;
        color: var(--primary);
    }

    .order-date {
        color: var(--gray);
        font-size: var(--font-size-sm);
    }

    .order-status {
        display: inline-block;
        padding: 6px 16px;
        border-radius: var(--radius-full);
        font-size: var(--font-size-sm);
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-processing {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-shipped {
        background: #d1fae5;
        color: #065f46;
    }

    .status-delivered {
        background: #d1fae5;
        color: #065f46;
    }

    .status-cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    .order-items {
        margin: var(--spacing-md) 0;
    }

    .order-item {
        display: flex;
        gap: var(--spacing-md);
        padding: var(--spacing-sm) 0;
        border-bottom: 1px solid var(--light-dark);
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .order-item-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: var(--radius-md);
    }

    .order-item-details {
        flex: 1;
    }

    .order-item-name {
        font-weight: 600;
        margin-bottom: 4px;
    }

    .order-item-qty {
        color: var(--gray);
        font-size: var(--font-size-sm);
    }

    .order-item-price {
        font-weight: 700;
        color: var(--primary);
    }

    .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: var(--spacing-md);
        border-top: 2px solid var(--light-dark);
        margin-top: var(--spacing-md);
    }

    .order-total {
        font-size: var(--font-size-xl);
        font-weight: 700;
        color: var(--dark);
    }

    .order-address {
        background: var(--light);
        padding: var(--spacing-sm);
        border-radius: var(--radius-md);
        margin: var(--spacing-sm) 0;
        font-size: var(--font-size-sm);
    }

    .empty-orders {
        text-align: center;
        padding: var(--spacing-3xl) 0;
    }

    .empty-orders-icon {
        font-size: 80px;
        margin-bottom: var(--spacing-md);
    }

    @media (max-width: 768px) {
        .order-header {
            flex-direction: column;
            align-items: flex-start;
            gap: var(--spacing-sm);
        }

        .order-footer {
            flex-direction: column;
            align-items: flex-start;
            gap: var(--spacing-sm);
        }
    }
</style>

<section class="orders-page">
    <div class="container">
        <div class="orders-header">
            <h1>📦 My Orders</h1>
            <p>Track and view your order history</p>
        </div>

        <?php if (empty($orders)): ?>
            <div class="empty-orders">
                <div class="empty-orders-icon">🛍️</div>
                <h2>No Orders Yet</h2>
                <p style="color: var(--gray); margin-bottom: var(--spacing-lg);">
                    You haven't placed any orders yet. Start shopping now!
                </p>
                <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-primary">
                    Browse Products
                </a>
            </div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-card reveal">
                    <div class="order-header">
                        <div>
                            <div class="order-id">Order #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></div>
                            <div class="order-date">
                                Placed on <?php echo date('F d, Y \a\t h:i A', strtotime($order['created_at'])); ?>
                            </div>
                        </div>
                        <span class="order-status status-<?php echo $order['status']; ?>">
                            <?php echo $order['status']; ?>
                        </span>
                    </div>

                    <div class="order-address">
                        <strong>📍 Delivery Address:</strong><br>
                        <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                    </div>

                    <?php if (isset($order_items[$order['id']])): ?>
                        <div class="order-items">
                            <?php foreach ($order_items[$order['id']] as $item): ?>
                                <div class="order-item">
                                    <img
                                        src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($item['product_image']); ?>"
                                        alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                        class="order-item-image">
                                    <div class="order-item-details">
                                        <div class="order-item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                        <div class="order-item-qty">Quantity: <?php echo $item['quantity']; ?></div>
                                    </div>
                                    <div class="order-item-price">
                                        <?php echo format_price($item['price'] * $item['quantity']); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="order-footer">
                        <div>
                            <div style="color: var(--gray); font-size: var(--font-size-sm); margin-bottom: 4px;">
                                Total Amount
                            </div>
                            <div class="order-total"><?php echo format_price($order['total_amount']); ?></div>
                        </div>
                        <?php if ($order['status'] === 'pending'): ?>
                            <div style="color: var(--gray); font-size: var(--font-size-sm);">
                                ⏳ Your order is being processed
                            </div>
                        <?php elseif ($order['status'] === 'processing'): ?>
                            <div style="color: var(--primary); font-size: var(--font-size-sm);">
                                📦 Your order is being prepared
                            </div>
                        <?php elseif ($order['status'] === 'shipped'): ?>
                            <div style="color: var(--secondary); font-size: var(--font-size-sm);">
                                🚚 Your order is on the way
                            </div>
                        <?php elseif ($order['status'] === 'delivered'): ?>
                            <div style="color: var(--secondary); font-size: var(--font-size-sm);">
                                ✅ Delivered successfully
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>