<?php
require_once 'config.php';
require_once 'auth.php';
require_once 'functions.php';
checkRole(MANAGER);

if (!isset($_GET['id'])) {
    header("Location: messages.php");
    exit();
}
$messageId = $_GET['id'];
$message = $pdo->prepare("SELECT m.*, u.name as customer_name FROM messages m JOIN users u ON m.user_id = u.id WHERE m.id = ?");
$message->execute([$messageId]);
$message = $message->fetch();

if (!$message) {
    header("Location: messages.php");
    exit();
}
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reply = trim($_POST['reply']);
    
    if (empty($reply)) {
        $error = "Please enter a reply";
    } else {
        if (replyToMessage($messageId, $reply)) {
            $success = "Reply sent successfully!";
        } else {
            $error = "Failed to send reply. Please try again.";
        }
    }
}
$pageTitle = "Reply to Message - Fitness Club";
require_once 'header.php';
require_once 'navigation.php';
?>
<section class="reply-message">
    <div class="reply-container">
        <h2>Reply to Message</h2>
        
        <?php if ($error): ?>
            <div class="error-message" style="color: red; margin-bottom: 15px;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success-message" style="color: green; margin-bottom: 15px;"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="message-details">
            <p><strong>From:</strong> <?php echo htmlspecialchars($message['customer_name']); ?></p>
            <p><strong>Date:</strong> <?php echo date('M j, Y H:i', strtotime($message['created_at'])); ?></p>
            <p><strong>Subject:</strong> <?php echo htmlspecialchars($message['subject']); ?></p>
            <div class="message-content">
                <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
            </div>
        </div>
        <form method="POST">
            <div class="form-group">
                <label for="reply">Your Reply</label>
                <textarea id="reply" name="reply" rows="5" required><?php echo htmlspecialchars($message['reply'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn">Send Reply</button>
                <a href="messages.php" class="btn btn-secondary">Back to Messages</a>
            </div>
        </form>
    </div>
</section>
<style>
.reply-message {
    margin-top: 80px;
    padding: 50px 20px;
    background: #0a192f;
    color: white;
}

.reply-container {
    max-width: 800px;
    margin: 0 auto;
    background: #172a45;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    border: 1px solid #ffd700;
}

.message-details {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #172a45;
}

.message-content {
    margin-top: 20px;
    padding: 15px;
    background: rgba(0, 0, 0, 0.2);
    border-radius: 5px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #ffd700;
}

.form-group textarea {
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