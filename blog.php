<?php

require_once 'config.php';
require_once 'auth.php';

$pageTitle = "Blog - Fitness Club";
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
            background: #0a192f;
            z-index: 9999;
            transform: scaleY(0);
            transform-origin: bottom;
            transition: transform 0.6s ease-in-out;
        }
        .page-transition.active {
            transform: scaleY(1);
            transform-origin: top;
        }
        
       
        .blog-header {
            margin-top: 80px;
        }
        
      
        .blog-header {
            background: url("assests/images/blog.jpg") no-repeat center center/cover;
            height: 50vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 0 20px;
        }
        
        .blog-header h1 {
            font-size: 2.5rem;
            color: #ffd700;
        }
        
        .blog-header p {
            font-size: 1.2rem;
            margin-top: 15px;
            max-width: 800px;
        }
        
        
        .blog-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 50px 20px;
            gap: 30px;
            background-color: #0a192f;
        }
        
       
        .blog-card {
            background: #172a45;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            border-radius: 10px;
            overflow: hidden;
            width: 350px;
            transition: transform 0.3s ease-in-out;
            border: 1px solid #ffd700;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .blog-card:hover {
            transform: scale(1.05) translateY(-10px);
        }
        
        .blog-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .blog-text {
            padding: 20px;
            text-align: center;
        }
        
        .blog-text h2 {
            color: #ffd700;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }
        
        .blog-text p {
            color: #ddd;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 0;
        }
        
        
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

    
    <section class="blog-header">
        <h1>Our Fitness Blog</h1>
        <p>Stay updated with the latest fitness trends, success stories, and expert tips from our professional trainers!</p>
    </section>

    <section class="blog-content">
      
        <div class="blog-card">
            <img src="assests/images/success.jpg" alt="Success Stories">
            <div class="blog-text">
                <h2>Inspiring Success Stories</h2>
                <p>Our members' transformations showcase what's possible with dedication. Disna lost 50 pounds in 6 months through our personalized program, while Harsha went from struggling with push-ups to completing a marathon. We've helped hundreds overcome challenges like chronic pain and age-related fitness decline. Our customized programs adapt as you progress, ensuring continuous improvement with expert guidance and community support.</p>
            </div>
        </div>

        
        <div class="blog-card">
            <img src="assests/images/workouttips.jpg" alt="Workout Tips">
            <div class="blog-text">
                <h2>Expert Workout Strategies</h2>
                <p>Our NASM-certified trainers reveal effective programming through periodization - varying intensity and volume to maximize results. Beginners should focus on compound movements like squats and push-ups, while advanced trainees benefit from techniques like drop sets. Proper form is crucial - even small deviations can reduce effectiveness. Our 3D Movement Analysis System corrects form in real-time for optimal performance.</p>
            </div>
        </div>

        
        <div class="blog-card">
            <img src="assests/images/blog3.jpg" alt="Nutrition Guide">
            <div class="blog-text">
                <h2>Nutrition for Peak Performance</h2>
                <p>Macronutrient timing is key - consuming carbs and protein post-workout enhances recovery by 40%. Proper hydration with electrolytes affects both muscles and cognition. Our personalized nutrition plans deliver 2.5x better results than exercise alone. We debunk myths about carbs and fats while providing meal plans tailored to your schedule and goals, ensuring you never feel deprived.</p>
            </div>
        </div>

       
        <div class="blog-card">
            <img src="assests/images/blog4.jpg" alt="Recovery Techniques">
            <div class="blog-text">
                <h2>Optimal Recovery Methods</h2>
                <p>Active recovery increases blood flow, removing metabolic waste 40% faster. Our infrared saunas reduce soreness by 47%, while proper sleep cycles are crucial for muscle repair. We offer cryotherapy and compression protocols that reduce DOMS by 72%. Members access recovery tracking technology monitoring HRV and sleep quality for data-driven adjustments to training intensity.</p>
            </div>
        </div>

        
        <div class="blog-card">
            <img src="assests/images/blog5.jpg" alt="Mental Fitness">
            <div class="blog-text">
                <h2>The Psychology of Fitness</h2>
                <p>Building mental toughness is key to long-term fitness success. This article explores motivation strategies, habit formation, and how to overcome common psychological barriers to exercise. Learn visualization techniques used by professional athletes, how to set SMART goals, and ways to maintain consistency even when life gets busy.</p>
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
            const blogCards = document.querySelectorAll(".blog-card");
            
            blogCards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = "1";
                    card.style.transform = "translateY(0)";
                }, index * 200);
            });
        });
    </script>
</body>
</html>