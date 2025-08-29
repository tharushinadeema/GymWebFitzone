<?php
require_once 'config.php';
require_once 'auth.php';
checkRole(ADMIN);


$pageTitle = "Admin Dashboard - Fitness Club";
require_once 'header.php';
require_once 'navigation.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<section class="admin_dashboard">
    <div class="dashboard-container">
        <h2>Admin Dashboard</h2>
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Total Managers</h3>
                <p><?php 
                    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = ".MANAGER);
                    echo $stmt->fetchColumn();
                ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Customers</h3>
                <p><?php 
                    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = ".CUSTOMER);
                    echo $stmt->fetchColumn();
                ?></p>
            </div>
            <div class="stat-card">
                <h3>Pending Messages</h3>
                <p><?php 
                    $stmt = $pdo->query("SELECT COUNT(*) FROM messages WHERE reply IS NULL");
                    echo $stmt->fetchColumn();
                ?></p>
            </div>
        </div>
        
        <div class="dashboard-actions">
            <a href="managers.php" class="btn">Manage Managers</a>
            <a href="add_manager.php" class="btn">Add New Manager</a>
        </div>
    </div>
</section>

<style>


.admin_dashboard {
    margin-top: 80px;
    padding: 80px 20px;
    background-color: #0a192f;
    color: #ffffff;
    min-height: calc(100vh - 80px);
}

.dashboard-container {
    max-width: 1200px;
    margin: 0 auto;
    text-align: center;
}

.dashboard-container h2 {
    color: #d4af37;
    font-size: 2.5rem;
    margin-bottom: 20px;
    position: relative;
}

.dashboard-container h2::after {
    content: '';
    display: block;
    width: 80px;
    height: 4px;
    background: #d4af37;
    margin: 15px auto;
    border-radius: 2px;
}

.dashboard-stats {
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
    margin: 50px 0;
}

.stat-card {
    background-color: #172a45;
    padding: 30px;
    border-radius: 10px;
    flex: 1;
    min-width: 250px;
    max-width: 300px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    border: 1px solid #d4af37;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
}

.stat-card h3 {
    color: #d4af37;
    font-size: 1.5rem;
    margin-bottom: 15px;
}

.stat-card p {
    font-size: 2.5rem;
    font-weight: bold;
    color: #ffffff;
}

.dashboard-actions {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 50px;
}

@media (max-width: 768px) {
    .dashboard-stats {
        flex-direction: column;
        align-items: center;
    }
    
    .stat-card {
        width: 100%;
        max-width: 350px;
    }
    
    .dashboard-actions {
        flex-direction: column;
        align-items: center;
    }
}

</style>

<?php require_once 'footer.php'; ?>