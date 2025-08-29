<?php

require_once 'config.php';
require_once 'auth.php';

$pageTitle = "Services - Fitness Club";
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
        
        
        .services {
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

    
    <section class="services">
        <h2>Our Fitness Services</h2>
        <p>We provide the best services to help you achieve your fitness goals.</p>

        <div class="services-container">
            <div class="service-card">
                <img src="assests/images/personaltraining.jpg" alt="Personal Training">
                <h3>Personal Training</h3>
                <p>Custom workouts with a certified trainer to help you reach your goals faster. Get personalized attention and proper form guidance.</p>
            </div>

            <div class="service-card">
                <img src="assests/images/groupclasses.jpg" alt="Group Classes">
                <h3>Group Classes</h3>
                <p>Fun, energetic workouts with others. Choose from HIIT, yoga, spin and more. Great for motivation and variety.</p>
            </div>

            <div class="service-card">
                <img src="assests/images/gymmeal.jpg" alt="Nutrition Plans">
                <h3>Nutrition Plans</h3>
                <p>Custom meal plans to match your fitness goals. Get advice on what to eat and when for best results.</p>
            </div>

            <div class="service-card">
                <img src="assests/images/cardio.jpg" alt="Cardio Training">
                <h3>Cardio Training</h3>
                <p>Improve heart health and burn calories with our cardio equipment and classes. Options for all fitness levels.</p>
            </div>

           
            <div class="service-heading" style="width: 100%; text-align: center; margin: 30px 0;">
                <h3 style="color: #ffd700; font-size: 2rem;">Gym Equipments</h3>
            </div>

            
            <div class="service-card">
                <img src="assests/images/treadmill.jpg" alt="Treadmill">
                <h3>Treadmill</h3>
                <p>Motorized running machine for cardio workouts with adjustable speed and incline.</p>
            </div>

            <div class="service-card">
                <img src="assests/images/elliptical.jpeg" alt="Elliptical Machine">
                <h3>Elliptical Machine</h3>
                <p>Low-impact cardio equipment that simulates stair climbing, walking, or running.</p>
            </div>

            <div class="service-card">
                <img src="assests/images/latpulldownmachine.jpg" alt="Lat Pulldown Machine">
                <h3>Lat Pulldown Machine</h3>
                <p>Targets back muscles, particularly the latissimus dorsi, with adjustable weights.</p>
            </div>

            <div class="service-card">
                <img src="assests/images/legpressmachine.jpg" alt="Leg Press Machine">
                <h3>Leg Press Machine</h3>
                <p>Strengthens lower body muscles including quads, hamstrings, and glutes.</p>
            </div>

            <div class="service-card">
                <img src="assests/images/chestpress.jpeg" alt="Chest Press Machine">
                <h3>Chest Press Machine</h3>
                <p>Isolates chest muscles for controlled pushing movements with adjustable resistance.</p>
            </div>

            <div class="service-card">
                <img src="assests/images/smithmachine.jpeg" alt="Smith Machine">
                <h3>Smith Machine</h3>
                <p>Barbell fixed within steel rails for safe weight training with guided movement.</p>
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

       
        document.addEventListener("DOMContentLoaded", () => {
            const serviceCards = document.querySelectorAll('.service-card');
            
            
            serviceCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(50px)';
                card.style.transition = 'all 0.6s ease-out';
            });

            function showCards() {
                serviceCards.forEach((card, index) => {
                    let cardTop = card.getBoundingClientRect().top;
                    let windowHeight = window.innerHeight;
                    if (cardTop < windowHeight - 100) {
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, index * 150); 
                    }
                });
            }

            window.addEventListener('scroll', showCards);
            showCards(); 
        });
    </script>
</body>
</html>