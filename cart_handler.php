<?php

/**
 * ShopX E-Commerce - Cart Handler
 * AJAX handler for cart operations
 */

require_once 'config/config.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_POST['action'] ?? '';
$response = ['success' => false, 'message' => ''];

switch ($action) {
    case 'add':
        $product_id = intval($_POST['product_id'] ?? 0);
        $name = sanitize_input($_POST['name'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $image = sanitize_input($_POST['image'] ?? '');

        if ($product_id && $name && $price) {
            // Check if product already in cart
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity']++;
            } else {
                $_SESSION['cart'][$product_id] = [
                    'id' => $product_id,
                    'name' => $name,
                    'price' => $price,
                    'image' => $image,
                    'quantity' => 1
                ];
            }

            $response['success'] = true;
            $response['message'] = 'Product added to cart';
            $response['cart_count'] = get_cart_count();
        } else {
            $response['message'] = 'Invalid product data';
        }
        break;

    case 'update':
        $product_id = intval($_POST['product_id'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 0);

        if ($product_id && $quantity > 0 && isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;

            $response['success'] = true;
            $response['message'] = 'Cart updated';
            $response['cart_count'] = get_cart_count();
            $response['cart_total'] = get_cart_total();
            $response['item_price'] = $_SESSION['cart'][$product_id]['price'];
        } else {
            $response['message'] = 'Invalid request';
        }
        break;

    case 'remove':
        $product_id = intval($_POST['product_id'] ?? 0);

        if ($product_id && isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);

            $response['success'] = true;
            $response['message'] = 'Product removed from cart';
            $response['cart_count'] = get_cart_count();
            $response['cart_total'] = get_cart_total();
        } else {
            $response['message'] = 'Product not found in cart';
        }
        break;

    default:
        $response['message'] = 'Invalid action';
}

echo json_encode($response);
