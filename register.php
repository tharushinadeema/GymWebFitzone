<?php
require_once 'config.php';
require_once 'auth.php';
require_once 'functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
   
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        $error = "Please fill in all fields";
    } elseif ($password != $confirm_password) {
        $error = "Passwords do not match";
    } else {
        
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Email already exists!";
        } else {
         
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$name, $email, $phone, $hashed_password, CUSTOMER])) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

$pageTitle = "Register - Fitness Club";
require_once 'header.php';
require_once 'navigation.php';
?>

<style>
  
    .register-section {
        margin-top: 80px; 
    }
</style>


<section class="register-section">
    <div class="register-box">
        <h2>Create Your Account</h2>
        <?php if ($error): ?>
            <div class="error-message" style="color: red; margin-bottom: 15px;"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="success-message" style="color: green; margin-bottom: 15px;"><?php echo $success; ?></div>
        <?php endif; ?>
        <form id="registerForm" method="POST">
            <div class="input-group">
                <input type="text" id="name" name="name" required>
                <label for="name">Full Name</label>
                <i class="fas fa-user"></i>
            </div>
            <div class="input-group">
                <input type="email" id="email" name="email" required>
                <label for="email">Email</label>
                <i class="fas fa-envelope"></i>
            </div>
            <div class="input-group">
                <input type="tel" id="phone" name="phone" required>
                <label for="phone">Phone Number</label>
                <i class="fas fa-phone"></i>
            </div>
            <div class="input-group">
                <input type="password" id="password" name="password" required>
                <label for="password">Password</label>
                <i class="fas fa-lock"></i>
            </div>
            <div class="input-group">
                <input type="password" id="confirm_password" name="confirm_password" required>
                <label for="confirm_password">Confirm Password</label>
                <i class="fas fa-lock"></i>
            </div>
            <div class="form-group">
                <input type="checkbox" id="terms" required>
                <label for="terms">I agree to the <a href="#" style="color: #ffd700;">Terms & Conditions</a></label>
            </div>
            <button type="submit" class="btn">Register</button>
            <p class="login-link">Already have an account? <a href="login.php" style="color: #ffd700;">Login Here</a></p>
        </form>
    </div>
</section>

<?php require_once 'footer.php'; ?>