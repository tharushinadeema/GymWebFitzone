<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Fitness Club'; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
       
        .page-transition {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #0a1128;
            z-index: 9999;
            transform: scaleY(0);
            transform-origin: bottom;
            transition: transform 0.6s ease-in-out;
        }
        .page-transition.active {
            transform: scaleY(1);
            transform-origin: top;
        }

        
        .navbar {
            background-color: #0a1128;
            padding: 15px 30px; 
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .logo {
            font-size: 1.8rem;
            color: #d4af37;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-links li {
            margin-left: 30px;
            position: relative;
        }

        .nav-links a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            padding: 5px 0;
            position: relative;
        }

        .nav-links a:hover {
            color: #d4af37;
        }

        .nav-links a.active {
            color: #d4af37;
            border-bottom: 2px solid #d4af37;
        }

        .btn {
            background-color: #d4af37;
            color: #000000 !important;
            padding: 8px 20px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #c9a227;
            color: #000000 !important;
        }

        .menu-toggle {
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            display: none;
        }

        
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #0a1128;
            min-width: 200px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            border: 1px solid #d4af37;
            border-top: none;
        }

        .dropdown-content a {
            color: white;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            transition: 0.3s;
        }

        .dropdown-content a:hover {
            background-color: #172a45;
            color: #d4af37;
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        
        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }
            
            .menu-toggle {
                display: block;
            }
            
            .nav-links {
                position: fixed;
                top: 70px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 70px);
                background-color: #0a1128;
                flex-direction: column;
                align-items: center;
                padding: 20px 0;
                transition: left 0.3s ease;
            }
            
            .nav-links.active {
                left: 0;
            }
            
            .nav-links li {
                margin: 15px 0;
            }

            .dropdown-content {
                position: static;
                display: none;
                width: 100%;
                box-shadow: none;
                border: none;
            }
            
            .dropdown:hover .dropdown-content {
                display: none;
            }
            
            .dropdown.active .dropdown-content {
                display: block;
            }
        }
        
    </style>
</head>
<body>
   
    <div class="page-transition"></div>

 
    <header>
        <nav class="navbar">
        <a href="./index.php" class="logo-link">
        <div class="logo">FitZone <span>Admin</span></div>
    </a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="trainers.php">Trainers</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="membership.php">Membership</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="blog.php">Blog</a></li>
                <li><a href="timetable.php">Timetable</a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_role'] == ADMIN): ?>
                        <li class="dropdown">
                            <a href="admin_dashboard.php" class="dropbtn">Admin Panel</a>
                            <div class="dropdown-content">
                                <a href="admin_dashboard.php">Dashboard</a>
                                <a href="managers.php">Manage Managers</a>
                                <a href="add_manager.php">Add Manager</a>
                            </div>
                        </li>
                    <?php elseif ($_SESSION['user_role'] == MANAGER): ?>
                        <li class="dropdown">
                            <a href="manager_dashboard.php" class="dropbtn">Manager Panel</a>
                            <div class="dropdown-content">
                                <a href="manager_dashboard.php">Dashboard</a>
                                <a href="messages.php">Messages</a>
                                <a href="customers.php">Customers</a>
                            </div>
                        </li>
                    <?php else: ?>
                        <li><a href="customer_dashboard.php">My Account</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php" class="btn">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn">Login</a></li>
                <?php endif; ?>
            </ul>
            <div class="menu-toggle">&#9776;</div>
        </nav>
    </header>