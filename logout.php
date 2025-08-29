<?php
// auth/logout.php

// Start the session
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the home page with a smooth transition
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logging Out - Fitness Club</title>
    <style>
        /* Page transition */
        .page-transition {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #0a1128;
            z-index: 9999;
            transform: scaleY(1);
            transform-origin: top;
            transition: transform 0.6s ease-in-out;
        }
        
        .loading-message {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #d4af37;
            font-size: 1.5rem;
            text-align: center;
            z-index: 10000;
        }
    </style>
</head>
<body>
    <!-- Page Transition Overlay (visible during logout) -->
    <div class="page-transition"></div>
    
    <!-- Loading message -->
    <div class="loading-message">
        <p>Logging you out...</p>
    </div>

    <script>
        // After the transition completes, redirect to home page
        setTimeout(function() {
            window.location.href = "index.php";
        }, 600);
    </script>
</body>
</html>