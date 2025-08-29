<?php
require_once 'config.php';
require_once 'auth.php';
require_once 'functions.php';
checkRole(ADMIN);

$error = '';
$success = '';


if (isset($_GET['delete_id'])) {
    $managerId = $_GET['delete_id'];
    
    
    if ($managerId != $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = ?");
        $stmt->execute([$managerId, MANAGER]);
        
        if ($stmt->rowCount() > 0) {
            $success = "Manager deleted successfully!";
        } else {
            $error = "Failed to delete manager or manager not found.";
        }
    } else {
        $error = "You cannot delete your own admin account!";
    }
    
   
    header("Location: managers.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_manager'])) {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
  
    if (empty($name) || empty($email) || empty($phone)) {
        $error = "Please fill in all required fields";
    } elseif (!empty($password) && $password != $confirm_password) {
        $error = "Passwords do not match";
    } else {
        
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Email already exists for another account!";
        } else {
           
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, password = ? WHERE id = ?");
                $result = $stmt->execute([$name, $email, $phone, $hashed_password, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
                $result = $stmt->execute([$name, $email, $phone, $id]);
            }
            
            if ($result) {
                $success = "Manager updated successfully!";
            } else {
                $error = "Failed to update manager. Please try again.";
            }
        }
    }
}

$managers = getAllManagers();

$pageTitle = "Manage Managers - Fitness Club";
require_once 'header.php';
require_once 'navigation.php';


$editManager = null;
if (isset($_GET['edit_id'])) {
    $editId = $_GET['edit_id'];
    foreach ($managers as $manager) {
        if ($manager['id'] == $editId) {
            $editManager = $manager;
            break;
        }
    }
}
?>
<section class="managers">
    <div class="managers-container">
        <h2>Manage Managers</h2>
        
        <?php if ($error): ?>
            <div class="error-message" style="color: red; margin-bottom: 15px;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success-message" style="color: green; margin-bottom: 15px;"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($editManager): ?>
        <div class="edit-manager-form" style="background: #172a45; padding: 20px; margin-bottom: 30px; border-radius: 5px; border: 1px solid #ffd700;">
            <h3>Edit Manager: <?php echo htmlspecialchars($editManager['name']); ?></h3>
            <form method="POST">
                <input type="hidden" name="edit_manager" value="1">
                <input type="hidden" name="id" value="<?php echo $editManager['id']; ?>">
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="name" style="display: block; margin-bottom: 5px; color: #ffd700;">Full Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($editManager['name']); ?>" required style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ffd700; background: rgba(255,255,255,0.1); color: white;">
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="email" style="display: block; margin-bottom: 5px; color: #ffd700;">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($editManager['email']); ?>" required style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ffd700; background: rgba(255,255,255,0.1); color: white;">
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="phone" style="display: block; margin-bottom: 5px; color: #ffd700;">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($editManager['phone']); ?>" required style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ffd700; background: rgba(255,255,255,0.1); color: white;">
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="password" style="display: block; margin-bottom: 5px; color: #ffd700;">New Password (leave blank to keep current)</label>
                    <input type="password" id="password" name="password" style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ffd700; background: rgba(255,255,255,0.1); color: white;">
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="confirm_password" style="display: block; margin-bottom: 5px; color: #ffd700;">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ffd700; background: rgba(255,255,255,0.1); color: white;">
                </div>
                
                <div class="form-actions" style="display: flex; gap: 10px;">
                    <button type="submit" class="btn">Update Manager</button>
                    <a href="managers.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
        <?php endif; ?>
        
        <div class="managers-list">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($managers as $manager): ?>
                    <tr>
                        <td><?php echo $manager['id']; ?></td>
                        <td><?php echo htmlspecialchars($manager['name']); ?></td>
                        <td><?php echo htmlspecialchars($manager['email']); ?></td>
                        <td><?php echo htmlspecialchars($manager['phone']); ?></td>
                        <td>
                            <a href="managers.php?edit_id=<?php echo $manager['id']; ?>" class="btn btn-small">Edit</a>
                            <a href="managers.php?delete_id=<?php echo $manager['id']; ?>" 
                               class="btn btn-small btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this manager?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="managers-actions">
            <a href="add_manager.php" class="btn">Add New Manager</a>
            <a href="admin_dashboard.php" class="btn">Back to Dashboard</a>
        </div>
    </div>
</section>
<style>
.managers {
    margin-top: 80px;
    padding: 50px 20px;
    background: #0a192f;
    color: white;
}

.managers-container {
    max-width: 1200px;
    margin: 0 auto;
}

.managers-list table {
    width: 100%;
    border-collapse: collapse;
    margin: 30px 0;
}

.managers-list th, .managers-list td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #172a45;
}

.managers-list th {
    background: #172a45;
    color: #ffd700;
}

.managers-list tr:hover {
    background: rgba(23, 42, 69, 0.5);
}

.btn-small {
    padding: 5px 10px;
    font-size: 0.8rem;
    margin-right: 5px;
}

.btn-danger {
    background: #dc3545;
}

.btn-danger:hover {
    background: #c82333;
}

.btn-secondary {
    background: #6c757d;
}

.btn-secondary:hover {
    background: #5a6268;
}

.managers-actions {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
}

@media (max-width: 768px) {
    .managers-list table {
        display: block;
        overflow-x: auto;
    }
    
    .managers-actions {
        flex-direction: column;
        align-items: center;
    }
}
</style>
<?php require_once 'footer.php'; ?>