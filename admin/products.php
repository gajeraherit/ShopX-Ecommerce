<?php

/**
 * ShopX E-Commerce - Admin Products Management
 * Manage products (view list only - add/edit/delete can be added later)
 */

require_once '../config/config.php';
require_once '../includes/functions.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    redirect(SITE_URL . '/admin/login.php');
}

// Fetch all products
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();

$page_title = 'Manage Products';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - ShopX</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/animations.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: var(--spacing-lg);
        }

        .admin-header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            padding: var(--spacing-lg);
            margin-bottom: var(--spacing-lg);
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--white);
        }

        .admin-nav {
            display: flex;
            gap: var(--spacing-md);
        }

        .admin-nav a {
            color: var(--white);
            padding: var(--spacing-xs) var(--spacing-md);
            border-radius: var(--radius-md);
            transition: var(--transition-base);
        }

        .admin-nav a:hover,
        .admin-nav a.active {
            background: rgba(255, 255, 255, 0.2);
        }

        .admin-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            padding: var(--spacing-xl);
            box-shadow: var(--shadow-xl);
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
        }

        .products-table th {
            text-align: left;
            padding: var(--spacing-sm);
            border-bottom: 2px solid var(--light-dark);
            color: var(--gray);
            font-size: var(--font-size-sm);
            text-transform: uppercase;
        }

        .products-table td {
            padding: var(--spacing-sm);
            border-bottom: 1px solid var(--light-dark);
        }

        .product-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: var(--radius-md);
        }
    </style>
</head>

<body>
    <div class="admin-container">
        <!-- Header -->
        <div class="admin-header">
            <div>
                <h1>🛡️ Manage Products</h1>
                <p>View and manage your product catalog</p>
            </div>
            <div class="admin-nav">
                <a href="dashboard.php">Dashboard</a>
                <a href="products.php" class="active">Products</a>
                <a href="orders.php">Orders</a>
                <a href="<?php echo SITE_URL; ?>/index.php" target="_blank">View Store</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <!-- Products List -->
        <div class="admin-section">
            <h2 style="margin-bottom: var(--spacing-lg);">All Products (<?php echo count($products); ?>)</h2>

            <?php if (empty($products)): ?>
                <p style="text-align: center; color: var(--gray); padding: var(--spacing-xl);">
                    No products found
                </p>
            <?php else: ?>
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <img
                                        src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo htmlspecialchars($product['image']); ?>"
                                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                                        class="product-thumb">
                                </td>
                                <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($product['category']); ?></td>
                                <td><strong><?php echo format_price($product['price']); ?></strong></td>
                                <td>
                                    <?php if ($product['stock'] > 0): ?>
                                        <span style="color: var(--success);"><?php echo $product['stock']; ?> units</span>
                                    <?php else: ?>
                                        <span style="color: var(--danger);">Out of stock</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>