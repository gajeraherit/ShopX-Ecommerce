<?php

/**
 * ShopX E-Commerce - Header Component
 * Reusable header with animated navbar
 */

// Include configuration if not already included
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/config.php';
}

// Include functions if not already included
if (!function_exists('is_logged_in')) {
    require_once __DIR__ . '/functions.php';
}

// Get cart count
$cart_count = get_cart_count();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ShopX - Your premium online shopping destination for electronics, fashion, and more">
    <meta name="keywords" content="ecommerce, shopping, electronics, fashion, online store">
    <meta name="author" content="ShopX">
    <title><?php echo isset($page_title) ? $page_title . ' - ShopX' : 'ShopX - Premium E-Commerce'; ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/animations.css">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo SITE_URL; ?>/assets/images/favicon.ico">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container navbar-container">
            <a href="<?php echo SITE_URL; ?>/index.php" class="navbar-logo">
                ShopX
            </a>

            <ul class="navbar-menu">
                <li><a href="<?php echo SITE_URL; ?>/index.php" class="navbar-link">Home</a></li>
                <li><a href="<?php echo SITE_URL; ?>/index.php#products" class="navbar-link">Products</a></li>

                <?php if (is_logged_in()): ?>
                    <li><a href="<?php echo SITE_URL; ?>/user/orders.php" class="navbar-link">My Orders</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/user/logout.php" class="navbar-link">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo SITE_URL; ?>/user/login.php" class="navbar-link">Login</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/user/register.php" class="navbar-link">Register</a></li>
                <?php endif; ?>

                <li>
                    <a href="<?php echo SITE_URL; ?>/cart.php" class="navbar-cart">
                        🛒 Cart
                        <?php if ($cart_count > 0): ?>
                            <span class="cart-badge"><?php echo $cart_count; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>

            <!-- Mobile Menu Toggle -->
            <button class="navbar-toggle" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>