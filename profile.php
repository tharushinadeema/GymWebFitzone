<?php
require_once 'config.php';
require_once 'auth.php';
require_once 'functions.php';
checkRole(CUSTOMER);

// Get current user data
$userId = $_SESSION['user_id'];
$user = getUserById($userId);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($phone)) {
        $error = "Please fill in all required fields";
    } elseif (!empty($password) && $password != $confirm_password) {
        $error = "Passwords do not match";
    } else {
        // Check if email exists for another user
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $userId]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Email already exists for another account!";
        } else {
            // Update user data
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, password = ? WHERE id = ?");
                $success = $stmt->execute([$name, $email, $phone, $hashed_password, $userId]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
                $success = $stmt->execute([$name, $email, $phone, $userId]);
            }
            
            if ($success) {
                $_SESSION['user_name'] = $name;
                $user = getUserById($userId); // Refresh user data
                $success = "Profile updated successfully!";
            } else {
                $error = "Failed to update profile. Please try again.";
            }
        }
    }
}

$pageTitle = "My Profile - Fitness Club";
require_once 'header.php';
require_once 'navigation.php';
?>

<section class="profile">
    <div class="profile-container">
        <h2>My Profile</h2>
        
        <?php if ($error): ?>
            <div class="error-message" style="color: red; margin-bottom: 15px;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success-message" style="color: green; margin-bottom: 15px;"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">New Password (leave blank to keep current)</label>
                <input type="password" id="password" name="password">
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn">Update Profile</button>
                <a href="customer_dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</section>

<style>
.profile {
    margin-top: 80px;
    padding: 50px 20px;
    background: #0a192f;
    color: white;
}

.profile-container {
    max-width: 600px;
    margin: 0 auto;
    background: #172a45;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    border: 1px solid #ffd700;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #ffd700;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ffd700;
    background: rgba(255, 255, 255, 0.1);
    color: white;
}

.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.btn-secondary {
    background: #6c757d;
}

.btn-secondary:hover {
    background: #5a6268;
}
</style>

<?php require_once 'footer.php'; ?>