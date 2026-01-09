<?php

/**
 * ShopX E-Commerce - Admin Login
 * Authenticate admin users
 */

require_once '../config/config.php';
require_once '../includes/functions.php';

// Redirect if already logged in
if (is_admin_logged_in()) {
    redirect(SITE_URL . '/admin/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } else {
        // Fetch admin
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            // Login successful
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];

            redirect(SITE_URL . '/admin/dashboard.php');
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - ShopX</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/animations.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-login-card {
            max-width: 450px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-xl);
            padding: var(--spacing-2xl);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            animation: scaleIn 0.5s ease-out;
        }

        .admin-logo {
            text-align: center;
            margin-bottom: var(--spacing-xl);
        }

        .admin-logo h1 {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: var(--font-size-3xl);
        }

        .admin-logo p {
            color: var(--gray);
            margin-top: var(--spacing-xs);
        }
    </style>
</head>

<body>
    <div class="admin-login-card">
        <div class="admin-logo">
            <h1>🛡️ ShopX Admin</h1>
            <p>Secure Admin Portal</p>
        </div>

        <?php if ($error): ?>
            <div class="alert-error" style="margin-bottom: var(--spacing-md);">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">Admin Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-input"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required
                    autofocus>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-input"
                    required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                🔐 Login to Dashboard
            </button>
        </form>

        <div style="text-align: center; margin-top: var(--spacing-lg); color: var(--gray); font-size: var(--font-size-sm);">
            <a href="<?php echo SITE_URL; ?>/index.php" style="color: var(--primary);">← Back to Store</a>
        </div>
    </div>
</body>

</html>