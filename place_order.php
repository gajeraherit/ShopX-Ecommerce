<?php

/**
 * ShopX E-Commerce - Place Order
 * Process order and save to database
 */

require_once 'config/config.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect(SITE_URL . '/user/login.php');
}

// Check if cart is empty
$cart_items = $_SESSION['cart'] ?? [];
if (empty($cart_items)) {
    redirect(SITE_URL . '/cart.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(SITE_URL . '/checkout.php');
}

// Get form data
$shipping_name = sanitize_input($_POST['shipping_name'] ?? '');
$shipping_phone = sanitize_input($_POST['shipping_phone'] ?? '');
$shipping_address = sanitize_input($_POST['shipping_address'] ?? '');

// Validate
if (empty($shipping_name) || empty($shipping_phone) || empty($shipping_address)) {
    $_SESSION['error'] = 'Please fill in all shipping information';
    redirect(SITE_URL . '/checkout.php');
}

// Calculate totals
$cart_total = get_cart_total();
$tax = $cart_total * 0.1;
$grand_total = $cart_total + $tax;

try {
    // Begin transaction
    $pdo->beginTransaction();

    // Insert order
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, total_amount, shipping_name, shipping_phone, shipping_address, status) 
        VALUES (?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->execute([
        $_SESSION['user_id'],
        $grand_total,
        $shipping_name,
        $shipping_phone,
        $shipping_address
    ]);

    $order_id = $pdo->lastInsertId();

    // Insert order items
    $stmt = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, price) 
        VALUES (?, ?, ?, ?)
    ");

    foreach ($cart_items as $item) {
        $stmt->execute([
            $order_id,
            $item['id'],
            $item['quantity'],
            $item['price']
        ]);

        // Update product stock
        $update_stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $update_stmt->execute([$item['quantity'], $item['id']]);
    }

    // Commit transaction
    $pdo->commit();

    // Clear cart
    unset($_SESSION['cart']);

    // Redirect to success page
    redirect(SITE_URL . '/order_success.php?order_id=' . $order_id);
} catch (Exception $e) {
    // Rollback on error
    $pdo->rollBack();
    $_SESSION['error'] = 'Order placement failed. Please try again.';
    redirect(SITE_URL . '/checkout.php');
}
