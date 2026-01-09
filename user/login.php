<?php

/**
 * ShopX E-Commerce - User Login
 * Authenticate existing users
 */

require_once '../config/config.php';
require_once '../includes/functions.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect(SITE_URL . '/index.php');
}

$page_title = 'Login';
$error = '';
$redirect_to = $_GET['redirect'] ?? 'index';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } else {
        // Fetch user
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            // Redirect
            if ($redirect_to === 'checkout') {
                redirect(SITE_URL . '/checkout.php');
            } else {
                redirect(SITE_URL . '/index.php');
            }
        } else {
            $error = 'Invalid email or password';
        }
    }
}

include '../includes/header.php';
?>

<style>
    .auth-page {
        margin-top: 90px;
        padding: var(--spacing-2xl) 0;
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .auth-card {
        max-width: 500px;
        width: 100%;
        background: var(--white);
        border-radius: var(--radius-xl);
        padding: var(--spacing-2xl);
        box-shadow: var(--shadow-xl);
        animation: scaleIn 0.4s ease-out;
    }

    .auth-card h1 {
        text-align: center;
        margin-bottom: var(--spacing-lg);
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid var(--danger);
        padding: var(--spacing-sm) var(--spacing-md);
        border-radius: var(--radius-md);
        margin-bottom: var(--spacing-md);
    }

    .auth-link {
        text-align: center;
        margin-top: var(--spacing-md);
        color: var(--gray);
    }

    .auth-link a {
        color: var(--primary);
        font-weight: 600;
    }

    .auth-link a:hover {
        text-decoration: underline;
    }
</style>

<section class="auth-page">
    <div class="auth-card">
        <h1>Welcome Back</h1>

        <?php if ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" data-validate>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input
                    type="email"
                    name="email"
                    class="form-input"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required>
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
                Login
            </button>
        </form>

        <div class="auth-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>