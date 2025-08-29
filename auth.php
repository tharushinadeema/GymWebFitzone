<?php
require_once 'config.php';
require_once 'functions.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function checkRole($requiredRole) {
    if (!isLoggedIn() || $_SESSION['user_role'] != $requiredRole) {
        header("Location:login_process.php");
        exit();
    }
}

function login($email, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['name'];
        return true;
    }
    return false;
}
function logout() {
    session_unset();
    session_destroy();
    header("Location:index.php");
    exit();
}
?>