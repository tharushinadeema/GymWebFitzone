<?php
require_once 'config.php';
require_once 'auth.php';
checkRole(MANAGER);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_appointment'])) {
    $appointment_id = $_POST['appointment_id'];
    $status = $_POST['status'];
    $notes = $_POST['notes'];
    
    $stmt = $pdo->prepare("UPDATE appointments SET status = ?, manager_notes = ? WHERE id = ?");
    $stmt->execute([$status, $notes, $appointment_id]);
    $success = "Appointment updated successfully!";
}
$stmt = $pdo->query("SELECT a.*, u.name as customer_name FROM appointments a JOIN users u ON a.customer_id = u.id ORDER BY a.appointment_date DESC");
$appointments = $stmt->fetchAll();


$stmt = $pdo->query("SELECT COUNT(*) FROM messages WHERE reply IS NULL");
$pending_messages = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM messages WHERE reply IS NOT NULL");
$replied_messages = $stmt->fetchColumn();

$pageTitle = "Manager Dashboard - Fitness Club";
require_once 'header.php';
require_once 'navigation.php';
?>
<section class="manager_dashboard">
    <div class="dashboard-container">
        <h2>Welcome, <?php echo $_SESSION['user_name']; ?></h2>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Total Customers</h3>
                <p><?php 
                    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = ".CUSTOMER);
                    echo $stmt->fetchColumn();
                ?></p>
            </div>
            <div class="stat-card">
                <h3>Pending Appointments</h3>
                <p><?php 
                    $stmt = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'");
                    echo $stmt->fetchColumn();
                ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Appointments</h3>
                <p><?php 
                    $stmt = $pdo->query("SELECT COUNT(*) FROM appointments");
                    echo $stmt->fetchColumn();
                ?></p>
            </div>
            <div class="stat-card">
                <h3>Pending Messages</h3>
                <p><?php echo $pending_messages; ?></p>
            </div>
            <div class="stat-card">
                <h3>Replied Messages</h3>
                <p><?php echo $replied_messages; ?></p>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h3>Manage Appointments</h3>
            <?php if (isset($success)): ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (empty($appointments)): ?>
                <p>No appointments found.</p>
            <?php else: ?>
                <div class="appointments-list">
                    <?php foreach ($appointments as $appointment): ?>
                        <div class="appointment-card">
                            <div class="appointment-info">
                                <p><strong>Customer:</strong> <?php echo htmlspecialchars($appointment['customer_name']); ?></p>
                                <p><strong>Date:</strong> <?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?></p>
                                <p><strong>Time:</strong> <?php echo date('g:i A', strtotime($appointment['appointment_date'])); ?></p>
                                <p><strong>Purpose:</strong> <?php echo htmlspecialchars($appointment['purpose']); ?></p>
                                <p><strong>Status:</strong> <span class="status-<?php echo $appointment['status']; ?>"><?php echo ucfirst($appointment['status']); ?></span></p>
                            </div>
                            
                            <form method="POST" class="appointment-form">
                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                <div class="form-group">
                                    <label for="status">Update Status:</label>
                                    <select id="status" name="status" required>
                                        <option value="pending" <?php echo $appointment['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="confirmed" <?php echo $appointment['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                        <option value="rejected" <?php echo $appointment['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="notes">Manager Notes:</label>
                                    <textarea id="notes" name="notes"><?php echo htmlspecialchars($appointment['manager_notes'] ?? ''); ?></textarea>
                                </div>
                                <button type="submit" name="update_appointment" class="btn">Update Appointment</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="dashboard-actions">
            <a href="messages.php" class="btn">View Messages</a>
            <a href="customers.php" class="btn">View Customers</a>
        </div>
    </div>
</section>
<style>
.manager_dashboard {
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

.dashboard-section {
    background-color: #172a45;
    padding: 30px;
    border-radius: 10px;
    margin: 30px 0;
    text-align: left;
    border: 1px solid #d4af37;
}

.dashboard-section h3 {
    color: #d4af37;
    font-size: 1.5rem;
    margin-bottom: 20px;
    text-align: center;
}

.appointments-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.appointment-card {
    background-color: #0a192f;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #d4af37;
}

.appointment-info p {
    margin: 8px 0;
}

.appointment-form {
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px dashed #d4af37;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #d4af37;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #d4af37;
    background-color: #172a45;
    color: white;
}

.form-group textarea {
    min-height: 100px;
}

.status-pending {
    color: #FFA500;
}

.status-confirmed {
    color: #00FF00;
}

.status-rejected {
    color: #FF0000;
}

.alert {
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 5px;
}

.alert.success {
    background-color: #4CAF50;
    color: white;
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
    
    .appointments-list {
        grid-template-columns: 1fr;
    }
}
</style>
<?php require_once 'footer.php'; ?>