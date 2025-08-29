// Mobile Menu Toggle
document.querySelector('.menu-toggle').addEventListener('click', function () {
    document.querySelector('.nav-links').classList.toggle('active');
});

// Close mobile menu when clicking a link
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', function() {
        document.querySelector('.nav-links').classList.remove('active');
    });
});












// Smooth Scroll for About Page Links
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            window.scrollTo({ top: target.offsetTop, behavior: 'smooth' });
        }
    });
});

// Mobile Menu Toggle
document.querySelector('.menu-toggle')?.addEventListener('click', function () {
    document.querySelector('.nav-links').classList.toggle('active');
});

// Page Transition for Navigation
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

// Reset transition when page loads
window.addEventListener('load', function() {
    document.querySelector('.page-transition')?.classList.remove('active');
});

// Close mobile menu when clicking a link
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', function() {
        document.querySelector('.nav-links').classList.remove('active');
    });
});








// Add hover effect for trainers
document.querySelectorAll('.trainer-card').forEach(card => {
    card.addEventListener('mouseenter', () => {
        card.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.3)';
    });

    card.addEventListener('mouseleave', () => {
        card.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.2)';
    });
});











// Contact Form Validation
document.querySelector('.contact-form').addEventListener('submit', function (e) {
    e.preventDefault();
    alert('Your message has been sent successfully!');
});











// Animate Membership Cards on Hover
document.querySelectorAll('.membership-card').forEach(card => {
    card.addEventListener('mouseenter', () => {
        card.style.transform = 'scale(1.1)';
        card.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.4)';
    });

    card.addEventListener('mouseleave', () => {
        card.style.transform = 'scale(1)';
        card.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.3)';
    });
});









// Animate Services Cards on Scroll
document.addEventListener("DOMContentLoaded", () => {
    const serviceCards = document.querySelectorAll('.service-card');

    function showCards() {
        serviceCards.forEach(card => {
            let cardTop = card.getBoundingClientRect().top;
            let windowHeight = window.innerHeight;
            if (cardTop < windowHeight - 50) {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }
        });
    }

    window.addEventListener('scroll', showCards);
    showCards();
});









document.addEventListener("DOMContentLoaded", () => {
    const inputs = document.querySelectorAll(".input-group input");

    inputs.forEach(input => {
        input.addEventListener("focus", () => {
            input.previousElementSibling.style.top = "-15px";
            input.previousElementSibling.style.fontSize = "0.8rem";
            input.previousElementSibling.style.color = "#ffd700"; // Gold
        });

        input.addEventListener("blur", () => {
            if (input.value === "") {
                input.previousElementSibling.style.top = "10px";
                input.previousElementSibling.style.fontSize = "1rem";
                input.previousElementSibling.style.color = "#ccc";
            }
        });
    });
});






// Mobile Menu Toggle
document.querySelector('.menu-toggle').addEventListener('click', function () {
    document.querySelector('.nav-links').classList.toggle('active');
});

// Page Transition for Navigation
document.querySelectorAll('.nav-links a').forEach(link => {
    if (link.classList.contains('btn')) return;
    
    link.addEventListener('click', function(e) {
        // Don't prevent default for current page anchor links
        if (this.getAttribute('href') === window.location.pathname) return;
        
        e.preventDefault();
        const href = this.getAttribute('href');
        
        // Start transition
        document.querySelector('.page-transition').classList.add('active');
        
        // Navigate after transition completes
        setTimeout(() => {
            window.location.href = href;
        }, 600);
    });
});

// Reset transition when page loads
window.addEventListener('load', function() {
    document.querySelector('.page-transition').classList.remove('active');
});

// Close mobile menu when clicking a link
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', function() {
        document.querySelector('.nav-links').classList.remove('active');
    });
});

// Animate timetable rows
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

