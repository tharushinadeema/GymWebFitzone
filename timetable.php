<?php

require_once 'config.php';
require_once 'auth.php';

$pageTitle = "TimeTable - Fitness Club";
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
            padding: 15px 50px;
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
        }

        .nav-links li {
            margin-left: 30px;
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
            color: #000000;
        }

        .menu-toggle {
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            display: none;
        }

       
        .timetable-header {
            background: #0a192f;
            height: 30vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            margin-top: 70px;
            padding: 20px;
        }

        .timetable-header h1 {
            font-size: 2.5rem;
            color: #d4af37;
            margin-bottom: 15px;
        }

        .timetable-header p {
            font-size: 1.2rem;
            color: #cccccc;
            max-width: 800px;
            margin: 0 auto;
        }

       
        .timetable {
            padding: 50px 20px;
            background: #0a192f;
            color: white;
        }

        .timetable table {
            width: 100%;
            max-width: 1000px;
            margin: auto;
            border-collapse: collapse;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .timetable th, .timetable td {
            border: 1px solid #172a45;
            padding: 15px;
            text-align: center;
        }

        .timetable th {
            background: #172a45;
            color: #d4af37;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .timetable tr:nth-child(even) {
            background: rgba(23, 42, 69, 0.5);
        }

        .timetable tr:hover {
            background: rgba(212, 175, 55, 0.1);
            transition: 0.3s;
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

            .timetable-header {
                height: auto;
                padding: 50px 20px;
            }

            .timetable th, .timetable td {
                padding: 8px;
                font-size: 0.9rem;
            }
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

   
    <section class="timetable-header">
        <h1>Weekly Class Schedule</h1>
        <p>Check out our weekly class schedule and plan your workouts accordingly. All classes are led by certified instructors.</p>
    </section>

    
    <section class="timetable">
        <table>
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Class</th>
                    <th>Trainer</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                </tr>
            </thead>
            <tbody>
                
                <tr><td rowspan="4">Monday</td><td>Morning Yoga</td><td>Michel Karunathilaka</td><td>6:00 AM</td><td>7:00 AM</td></tr>
                <tr><td>HIIT Blast</td><td>Sadeesh De Kostha</td><td>7:30 AM</td><td>8:30 AM</td></tr>
                <tr><td>Strength Training</td><td>Suresh Samarathunga</td><td>5:00 PM</td><td>6:00 PM</td></tr>
                <tr><td>Zumba Dance</td><td>Michel Karunathilaka</td><td>6:30 PM</td><td>7:30 PM</td></tr>
                
               
                <tr><td rowspan="4">Tuesday</td><td>Pilates Core</td><td>Michel Karunathilaka</td><td>6:00 AM</td><td>7:00 AM</td></tr>
                <tr><td>CrossFit</td><td>Suresh Samarathunga</td><td>7:30 AM</td><td>8:30 AM</td></tr>
                <tr><td>Boxing Fitness</td><td>Sadeesh De Kostha</td><td>5:00 PM</td><td>6:00 PM</td></tr>
                <tr><td>Spin Class</td><td>Suresh Samarathunga</td><td>6:30 PM</td><td>7:30 PM</td></tr>
                
                
                <tr><td rowspan="4">Wednesday</td><td>Power Yoga</td><td>Michel Karunathilaka</td><td>6:00 AM</td><td>7:00 AM</td></tr>
                <tr><td>Bootcamp</td><td>Suresh Samarathunga</td><td>7:30 AM</td><td>8:30 AM</td></tr>
                <tr><td>Functional Training</td><td>Sadeesh De Kostha</td><td>5:00 PM</td><td>6:00 PM</td></tr>
                <tr><td>Dance Cardio</td><td>Michel Karunathilaka</td><td>6:30 PM</td><td>7:30 PM</td></tr>
                
               
                <tr><td rowspan="3">Thursday</td><td>Yoga Flow</td><td>Michel Karunathilaka</td><td>6:00 AM</td><td>7:00 AM</td></tr>
                <tr><td>Kettlebell Workout</td><td>Suresh Samarathunga</td><td>5:00 PM</td><td>6:00 PM</td></tr>
                <tr><td>Latin Dance</td><td>Michel Karunathilaka</td><td>6:30 PM</td><td>7:30 PM</td></tr>
                
                
                <tr><td rowspan="4">Friday</td><td>Stretch & Relax</td><td>Suresh Samarathunga</td><td>6:00 AM</td><td>7:00 AM</td></tr>
                <tr><td>Tabata</td><td>Sadeesh De Kostha</td><td>7:30 AM</td><td>8:30 AM</td></tr>
                <tr><td>Bodyweight Training</td><td>Suresh Samarathunga</td><td>5:00 PM</td><td>6:00 PM</td></tr>
                <tr><td>Family Fitness</td><td>Sadeesh De Kostha</td><td>6:30 PM</td><td>7:30 PM</td></tr>
                
               
                <tr><td rowspan="3">Saturday</td><td>Spin Marathon</td><td>Sadeesh De Kostha</td><td>8:00 AM</td><td>9:30 AM</td></tr>
                <tr><td>Yoga & Meditation</td><td>Michel Karunathilaka</td><td>10:00 AM</td><td>11:30 AM</td></tr>
                <tr><td>Boxing Fundamentals</td><td>Suresh Samarathunga</td><td>4:00 PM</td><td>5:00 PM</td></tr>
                
              
                <tr><td>Sunday</td><td>Rest Day</td><td>-</td><td>-</td><td>-</td></tr>
            </tbody>
        </table>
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
            const rows = document.querySelectorAll(".timetable tbody tr");
            
            rows.forEach((row, index) => {
                row.style.opacity = "0";
                row.style.transform = "translateY(20px)";
                setTimeout(() => {
                    row.style.opacity = "1";
                    row.style.transform = "translateY(0)";
                    row.style.transition = "0.5s ease-in-out";
                }, index * 100);
            });
        });
    </script>
</body>
</html>