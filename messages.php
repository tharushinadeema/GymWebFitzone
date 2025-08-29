<?php
require_once 'config.php';
require_once 'auth.php';
require_once 'functions.php';
checkRole(MANAGER);

$messages = getMessages();

$pageTitle = "Customer Messages - Fitness Club";
require_once 'header.php';
require_once 'navigation.php';
?>
<section class="messages">
    <div class="messages-container">
        <h2>Customer Messages</h2>
        
        <div class="messages-list">
            <table>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($message['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($message['subject']); ?></td>
                        <td><?php echo substr(htmlspecialchars($message['message']), 0, 50) . '...'; ?></td>
                        <td><?php echo date('M j, Y', strtotime($message['created_at'])); ?></td>
                        <td>
                            <?php if ($message['reply']): ?>
                                <span class="status-replied">Replied</span>
                            <?php else: ?>
                                <span class="status-pending">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="reply_message.php?id=<?php echo $message['id']; ?>" class="btn btn-small">View/Reply</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<style>
.messages {
    margin-top: 80px;
    padding: 50px 20px;
    background: #0a192f;
    color: white;
}

.messages-container {
    max-width: 1200px;
    margin: 0 auto;
}

.messages-list table {
    width: 100%;
    border-collapse: collapse;
    margin: 30px 0;
}

.messages-list th, .messages-list td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #172a45;
}

.messages-list th {
    background: #172a45;
    color: #ffd700;
}

.messages-list tr:hover {
    background: rgba(23, 42, 69, 0.5);
}

.status-pending {
    color: #ffc107;
    font-weight: bold;
}

.status-replied {
    color: #28a745;
    font-weight: bold;
}

.btn-small {
    padding: 5px 10px;
    font-size: 0.8rem;
}

@media (max-width: 768px) {
    .messages-list table {
        display: block;
        overflow-x: auto;
    }
}
</style>
<?php require_once 'footer.php'; ?>