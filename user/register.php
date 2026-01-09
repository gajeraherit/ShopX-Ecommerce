<?php

/**
 * ShopX E-Commerce - User Registration
 * Create new user account
 */

require_once '../config/config.php';
require_once '../includes/functions.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect(SITE_URL . '/index.php');
}

$page_title = 'Register';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($name)) {
        $errors[] = 'Name is required';
    }

    if (empty($email) || !validate_email($email)) {
        $errors[] = 'Valid email is required';
    }

    if (empty($phone) || !validate_phone($phone)) {
        $errors[] = 'Valid phone number is required';
    }

    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
    }

    // Check if email already exists
    if (empty($errors) && email_exists($pdo, $email)) {
        $errors[] = 'Email already registered';
    }

    // Register user
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $hashed_password]);

            $success = 'Registration successful! Redirecting to login...';
            header('refresh:2;url=' . SITE_URL . '/user/login.php');
        } catch (PDOException $e) {
            $errors[] = 'Registration failed. Please try again.';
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

    .alert {
        padding: var(--spacing-sm) var(--spacing-md);
        border-radius: var(--radius-md);
        margin-bottom: var(--spacing-md);
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border-left: 4px solid var(--success);
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid var(--danger);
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
        <h1>Create Account</h1>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <div>• <?php echo $error; ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" data-validate>
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input
                    type="text"
                    name="name"
                    class="form-input"
                    value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                    required>
            </div>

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
                <label class="form-label">Phone Number</label>
                <input
                    type="tel"
                    name="phone"
                    class="form-input"
                    value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                    required>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-input"
                    data-strength
                    required>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input
                    type="password"
                    name="confirm_password"
                    class="form-input"
                    required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Register
            </button>
        </form>

        <div class="auth-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>