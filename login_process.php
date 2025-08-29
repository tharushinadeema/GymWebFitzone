<?php
require_once 'config.php';
require_once 'auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    if (login($email, $password)) {
        
        if ($_SESSION['user_role'] == ADMIN) {
            header("Location: admin_dashboard.php");
        } elseif ($_SESSION['user_role'] == MANAGER) {
            header("Location: manager_dashboard.php");
        } else {
            header("Location: customer_dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}

$pageTitle = "Login - Fitness Club";
require_once 'header.php';
require_once 'navigation.php';
?>

<section class="login-section">
    <div class="login-box">
        <h2>Login to Your Account</h2>
        <?php if ($error): ?>
            <div class="error-message" style="color: red; margin-bottom: 15px;"><?php echo $error; ?></div>
        <?php endif; ?>
        <form id="loginForm" method="POST">
            <div class="input-group">
                <input type="email" id="email" name="email" required>
                <label for="email">Email</label>
                <i class="fas fa-envelope"></i>
            </div>
            <div class="input-group">
                <input type="password" id="password" name="password" required>
                <label for="password">Password</label>
                <i class="fas fa-lock"></i>
            </div>
            <button type="submit" class="btn">Login</button>
            <p class="register-link">Don't have an account? <a href="register.php">Sign Up</a></p>
        </form>
    </div>
</section>

<?php require_once 'footer.php'; ?>