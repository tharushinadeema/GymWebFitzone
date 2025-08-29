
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