<?php

require_once 'config.php';
require_once 'auth.php';
require_once 'functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "Please fill in all fields";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } else {
        
        $userId = isLoggedIn() ? $_SESSION['user_id'] : NULL;
        
        
        $stmt = $pdo->prepare("INSERT INTO messages (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$userId, $name, $email, $subject, $message])) {
            $success = "Your message has been sent successfully! We'll get back to you soon.";
        } else {
            $error = "Failed to send message. Please try again.";
        }
    }
}

$pageTitle = "Contact Us - Fitness Club";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        
        .page-transition {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #111;
            z-index: 9999;
            transform: scaleY(0);
            transform-origin: bottom;
            transition: transform 0.6s ease-in-out;
        }
        .page-transition.active {
            transform: scaleY(1);
            transform-origin: top;
        }
        
        
        .contact,
        .map {
            margin-top: 80px;
        }

        /* Add this to your existing styles */
    .logo-link {
        text-decoration: none !important;
        color: #d4af37 !important;
    }
    
    .logo-link:hover {
        text-decoration: none !important;
    }
    
    /* Update the existing .logo class */
    .logo {
        color: inherit; /* This will inherit from the parent .logo-link */
        font-weight: bold;
    }
    </style>
</head>
<body>
    
    <div class="page-transition"></div>

   
    <header>
    <nav class="navbar">
    <a href="./index.php" class="logo-link">
        <div class="logo">FitZone Club</div>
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

               
           
            <li class="search-container">
                <form action="search.php" method="GET">
                    <input type="text" placeholder="Search..." name="query">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </li>
            
            <?php if (isLoggedIn()): ?>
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


<style>

.dropdown {
    position: relative;
    display: inline-block;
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

.search-container {
    margin-left: auto;
    padding: 0 15px;
}

.search-container form {
    display: flex;
    align-items: center;
}

.search-container input {
    padding: 8px 15px;
    border: 1px solid #d4af37;
    border-radius: 20px 0 0 20px;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    outline: none;
}

.search-container button {
    padding: 8px 12px;
    background: #d4af37;
    color: #0a192f;
    border: 1px solid #d4af37;
    border-radius: 0 20px 20px 0;
    cursor: pointer;
    transition: background 0.3s;
}

.search-container button:hover {
    background: #c9a227;
}

</style>

    
    <section class="contact">
        <div class="contact-container">
            <h2>Get In Touch</h2>
            <p>We would love to hear from you! Fill out the form below and we will get back to you soon.</p>

            <?php if ($error): ?>
                <div class="error-message" style="color: red; margin-bottom: 15px;"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message" style="color: green; margin-bottom: 15px;"><?php echo $success; ?></div>
            <?php endif; ?>

            <form action="contact.php" method="POST" class="contact-form">
                <input type="text" name="name" placeholder="Your Name" required value="<?php echo isLoggedIn() ? htmlspecialchars($_SESSION['user_name']) : ''; ?>">
                <input type="email" name="email" placeholder="Your Email" required value="<?php echo isLoggedIn() ? htmlspecialchars(getUserById($_SESSION['user_id'])['email']) : ''; ?>">
                <input type="text" name="subject" placeholder="Subject" required>
                <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
    </section>

   
    <section class="map">
        <h2>Find Us</h2>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.511404787757!2d80.3608876!3d7.4817695!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae3398ab06be8b9%3A0x1f90e4e71e885052!2sKurunegala!5e0!3m2!1sen!2slk!4v1620000000000!5m2!1sen!2slk" 
                width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
    </section>

   
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                <span>Fitzone Club</span>
            </div>
            <div class="footer-links">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="trainers.php">Trainers</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="membership.php">Membership</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="timetable.php">Timetable</a></li>
                </ul>
            </div>
            <div class="footer-social">
                <p><i class="fas fa-phone"></i> Contact : +94 77 236 2067</p>
                <p><i class="fas fa-map-marker-alt"></i> Address : 31 Main Street, Kurunagala</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Fitzone Club. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        
        document.querySelector('.menu-toggle').addEventListener('click', function () {
            document.querySelector('.nav-links').classList.toggle('active');
        });

        
        document.querySelectorAll('.nav-links a').forEach(link => {
            if (link.classList.contains('btn')) return;
            
            link.addEventListener('click', function(e) {
                
                if (this.getAttribute('href') === window.location.pathname) return;
                
                e.preventDefault();
                const href = this.getAttribute('href');
                
                
                document.querySelector('.page-transition').classList.add('active');
                
                
                setTimeout(() => {
                    window.location.href = href;
                }, 600);
            });
        });

        
        window.addEventListener('load', function() {
            document.querySelector('.page-transition').classList.remove('active');
        });

        
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelector('.nav-links').classList.remove('active');
            });
        });
    </script>
</body>
</html>