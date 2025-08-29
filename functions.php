<?php
require_once 'config.php';


function redirect($url) {
    header("Location: $url");
    exit();
}


function addManager($name, $email, $password) {
    global $pdo;
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$name, $email, $hashed_password, MANAGER]);
}


function getAllManagers() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM users WHERE role = ".MANAGER);
    return $stmt->fetchAll();
}


function getAllCustomers() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM users WHERE role = ".CUSTOMER);
    return $stmt->fetchAll();
}


function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}


function getMessages() {
    global $pdo;
    $stmt = $pdo->query("SELECT m.*, u.name as customer_name FROM messages m JOIN users u ON m.user_id = u.id ORDER BY m.created_at DESC");
    return $stmt->fetchAll();
}


function sendMessage($userId, $subject, $message) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO messages (user_id, subject, message) VALUES (?, ?, ?)");
    return $stmt->execute([$userId, $subject, $message]);
}


function replyToMessage($messageId, $reply) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE messages SET reply = ?, replied_at = NOW() WHERE id = ?");
    return $stmt->execute([$reply, $messageId]);
}



function searchContent($query) {
    global $pdo;
    
    $results = [];
    
    
    $pages = [
        'about.php' => 'About Us',
        'services.php' => 'Our Services',
        'trainers.php' => 'Our Trainers',
        'membership.php' => 'Membership Plans',
        'contact.php' => 'Contact Us',
        'blog.php' => 'Fitness Blog',
        'timetable.php' => 'Class Schedule'
    ];
    
    foreach ($pages as $page => $title) {
        $content = @file_get_contents($page);
        if ($content !== false && (stripos($content, $query) !== false || stripos($title, $query) !== false)) {
            $results[] = [
                'title' => $title,
                'url' => $page,
                'snippet' => getSnippet($content, $query)
            ];
        }
    }
    
    
    try {
        $stmt = $pdo->prepare("SELECT id, title, content FROM blog_posts WHERE title LIKE ? OR content LIKE ?");
        $searchTerm = "%$query%";
        $stmt->execute([$searchTerm, $searchTerm]);
        
        while ($row = $stmt->fetch()) {
            $results[] = [
                'title' => $row['title'],
                'url' => 'blog_post.php?id=' . $row['id'],
                'snippet' => getSnippet($row['content'], $query)
            ];
        }
    } catch (PDOException $e) {
        
    }
    
    return $results;
}

function getSnippet($content, $query) {
    $pos = stripos($content, $query);
    if ($pos === false) {
        return substr(strip_tags($content), 0, 150) . '...';
    }
    
    $start = max(0, $pos - 50);
    $end = min(strlen($content), $pos + 50);
    $snippet = substr($content, $start, $end - $start);
    return '...' . strip_tags($snippet) . '...';
}
?>
