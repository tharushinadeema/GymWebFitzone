<?php
require_once 'config.php';
require_once 'auth.php';
require_once 'functions.php';
checkRole(MANAGER);

$customers = getAllCustomers();

$pageTitle = "View Customers - Fitness Club";
require_once 'header.php';
require_once 'navigation.php';
?>

<section class="customers">
    <div class="customers-container">
        <h2>Customer List</h2>
        
        <div class="customers-list">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td><?php echo $customer['id']; ?></td>
                        <td><?php echo htmlspecialchars($customer['name']); ?></td>
                        <td><?php echo htmlspecialchars($customer['email']); ?></td>
                        <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($customer['created_at'])); ?></td>
                        <td>
                            <a href="#" class="btn btn-small">View</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="customers-actions">
            <a href="manager_dashboard.php" class="btn">Back to Dashboard</a>
        </div>
    </div>
</section>

<style>
.customers {
    margin-top: 80px;
    padding: 50px 20px;
    background: #0a192f;
    color: white;
}

.customers-container {
    max-width: 1200px;
    margin: 0 auto;
}

.customers-list table {
    width: 100%;
    border-collapse: collapse;
    margin: 30px 0;
}

.customers-list th, .customers-list td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #172a45;
}

.customers-list th {
    background: #172a45;
    color: #ffd700;
}

.customers-list tr:hover {
    background: rgba(23, 42, 69, 0.5);
}

.btn-small {
    padding: 5px 10px;
    font-size: 0.8rem;
}

.customers-actions {
    display: flex;
    justify-content: center;
    margin-top: 30px;
}

@media (max-width: 768px) {
    .customers-list table {
        display: block;
        overflow-x: auto;
    }
}
</style>
<?php require_once 'footer.php'; ?>