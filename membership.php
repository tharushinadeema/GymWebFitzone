<?php

require_once 'config.php';
require_once 'auth.php';

$pageTitle = "Membership - Fitness Club";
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
        
      
        .membership {
            margin-top: 80px;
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
    
    <section class="membership">
        <h2>Choose Your Plan</h2>
        <p>Find the perfect membership plan that suits your fitness goals.</p>

        <div class="membership-container">
            <div class="membership-card">
                <h3>Basic</h3>
                <p class="price">RS.20,000/month</p>
                <ul>
                    <li>✔ Access to gym</li>
                    <li>✔ Free water bottle</li>
                    <li>✔ Locker facility</li>
                </ul>
                <a href="register.php" class="btn">Join Now</a>
            </div>

            <div class="membership-card premium">
                <h3>Standard</h3>
                <p class="price">RS.40,000/month</p>
                <ul>
                    <li>✔ All Basic benefits</li>
                    <li>✔ Group training sessions</li>
                    <li>✔ Personal trainer guidance</li>
                </ul>
                <a href="register.php" class="btn">Join Now</a>
            </div>

            <div class="membership-card">
                <h3>Premium</h3>
                <p class="price">RS.80,000/month</p>
                <ul>
                    <li>✔ All Standard benefits</li>
                    <li>✔ Custom diet plan</li>
                    <li>✔ 24/7 gym access</li>
                </ul>
                <a href="register.php" class="btn">Join Now</a>
            </div>

         
            <div class="membership-card special-offer" style="border: 2px dashed #ffd700; background: rgba(255, 215, 0, 0.1);">
                <h3 style="color: #ffd700;">New Year Special</h3>
                <p class="price" style="color: #ffd700;">20% OFF</p>
                <ul>
                    <li>✔ Applies to all membership plans</li>
                    <li>✔ Valid for 2 months after New Year</li>
                    <li>✔ Limited time offer</li>
                </ul>
                <a href="#" class="btn" style="background: #ffd700; color: #0a192f;">Claim Offer</a>
                <div style="position: absolute; top: 10px; right: 10px; background: #ff0000; color: white; padding: 5px 10px; border-radius: 5px; font-weight: bold; font-size: 0.8rem;">LIMITED TIME</div>
            </div>
        </div>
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

       
        document.querySelectorAll('.membership-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                if (!card.classList.contains('premium')) {
                    card.style.transform = 'scale(1.05)';
                }
                card.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.4)';
                card.style.zIndex = '10';
            });

            card.addEventListener('mouseleave', () => {
                if (!card.classList.contains('premium')) {
                    card.style.transform = 'scale(1)';
                } else {
                    card.style.transform = 'scale(1.05)';
                }
                card.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.3)';
                card.style.zIndex = '1';
            });
        });
    </script>
</body>
</html>