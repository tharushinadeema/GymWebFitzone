<?php
require_once 'config.php';
require_once 'auth.php';
checkRole(CUSTOMER);


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_appointment'])) {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $purpose = $_POST['purpose'];
    $datetime = "$date $time";
    
    $stmt = $pdo->prepare("INSERT INTO appointments (customer_id, appointment_date, purpose) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $datetime, $purpose]);
    $success = "Appointment booked successfully!";
}


$stmt = $pdo->prepare("SELECT * FROM appointments WHERE customer_id = ? ORDER BY appointment_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$appointments = $stmt->fetchAll();


$stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE user_id = ? AND reply IS NOT NULL");
$stmt->execute([$_SESSION['user_id']]);
$messages_count = $stmt->fetchColumn();

$pageTitle = "My Dashboard - Fitness Club";
require_once 'header.php';
require_once 'navigation.php';
?>

<section class="customer_dashboard">
    <div class="dashboard-container">
        <h2>Welcome, <?php echo $_SESSION['user_name']; ?></h2>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Your Membership</h3>
                <p>None</p>
            </div>
            <div class="stat-card">
                <h3>Next Class</h3>
                <p>Yoga - Tomorrow 6:00 AM</p>
            </div>
            <div class="stat-card">
                <h3>Appointments</h3>
                <p><?php echo count($appointments); ?></p>
            </div>
            <div class="stat-card">
                <h3>Messages</h3>
                <p><?php echo $messages_count; ?></p>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h3>Book Appointment</h3>
            <?php if (isset($success)): ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php endif; ?>
            <form method="POST" class="appointment-form">
                <div class="form-group">
                    <label for="date">Date:</label>
                    <input type="date" id="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label for="time">Time:</label>
                    <input type="time" id="time" name="time" required>
                </div>
                <div class="form-group">
                    <label for="purpose">Purpose:</label>
                    <textarea id="purpose" name="purpose" required></textarea>
                </div>
                <button type="submit" name="book_appointment" class="btn">Book Appointment</button>
            </form>
        </div>
        
        <div class="dashboard-section">
            <h3>Your Appointments</h3>
            <?php if (empty($appointments)): ?>
                <p>No appointments booked yet.</p>
            <?php else: ?>
                <div class="appointments-list">
                    <?php foreach ($appointments as $appointment): ?>
                        <div class="appointment-card">
                            <div class="appointment-info">
                                <p><strong>Date:</strong> <?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?></p>
                                <p><strong>Time:</strong> <?php echo date('g:i A', strtotime($appointment['appointment_date'])); ?></p>
                                <p><strong>Purpose:</strong> <?php echo htmlspecialchars($appointment['purpose']); ?></p>
                                <p><strong>Status:</strong> <span class="status-<?php echo $appointment['status']; ?>"><?php echo ucfirst($appointment['status']); ?></span></p>
                            </div>
                            <?php if (!empty($appointment['manager_notes'])): ?>
                                <div class="manager-notes">
                                    <p><strong>Manager Notes:</strong> <?php echo htmlspecialchars($appointment['manager_notes']); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="dashboard-actions">
            <a href="profile.php" class="btn">View Profile</a>
            <a href="contact.php" class="btn">Contact Us</a>
        </div>
    </div>
</section>

<style>
.customer_dashboard {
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
    padding: 0 20px;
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
    font-size: 1.8rem;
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

.appointment-form {
    max-width: 500px;
    margin: 0 auto;
}

.form-group {
    margin-bottom: 20px;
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
    background-color: #0a192f;
    color: white;
}

.form-group textarea {
    min-height: 100px;
}

.appointments-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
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

.manager-notes {
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px dashed #d4af37;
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