<footer class="bg-dark text-white pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <!-- About Section -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-about">
                    <a href="index.php" class="d-flex align-items-center mb-3 text-decoration-none">
                        <i class="fas fa-dumbbell fa-2x me-2 text-primary"></i>
                        <span class="h4 mb-0 fw-bold">Elite<span class="text-primary">Fit</span></span>
                    </a>
                    <p class="text-muted">Transform your body, transform your life with our premium fitness programs and state-of-the-art facilities.</p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="text-uppercase mb-4">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-muted text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="about.php" class="text-muted text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="#pricing" class="text-muted text-decoration-none">Memberships</a></li>
                    <li class="mb-2"><a href="contact.php" class="text-muted text-decoration-none">Contact</a></li>
                    <?php if(strlen($_SESSION['uid']) > 0): ?>
                    <li class="mb-2"><a href="booking-history.php" class="text-muted text-decoration-none">My Bookings</a></li>
                    <li class="mb-2"><a href="profile.php" class="text-muted text-decoration-none">My Profile</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-uppercase mb-4">Contact Us</h5>
                <ul class="list-unstyled text-muted">
                    <li class="mb-3 d-flex">
                        <i class="fas fa-map-marker-alt me-3 mt-1 text-primary"></i>
                        <span>123 Fitness Street, Gym City, 10001</span>
                    </li>
                    <li class="mb-3 d-flex">
                        <i class="fas fa-phone-alt me-3 mt-1 text-primary"></i>
                        <span>+1 (234) 567-8900</span>
                    </li>
                    <li class="mb-3 d-flex">
                        <i class="fas fa-envelope me-3 mt-1 text-primary"></i>
                        <span>info@elitefit.com</span>
                    </li>
                    <li class="d-flex">
                        <i class="fas fa-clock me-3 mt-1 text-primary"></i>
                        <span>Mon-Sun: 5:00 AM - 11:00 PM</span>
                    </li>
                </ul>
            </div>
            
            <!-- Newsletter -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-uppercase mb-4">Newsletter</h5>
                <p class="text-muted">Subscribe to our newsletter for the latest updates and offers.</p>
                <form class="mb-3">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Your Email" aria-label="Your Email" aria-describedby="button-subscribe">
                        <button class="btn btn-primary" type="button" id="button-subscribe">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
                <div class="app-download">
                    <p class="mb-2">Download Our App</p>
                    <a href="#" class="me-2">
                        <img src="https://via.placeholder.com/120x40/1a1a1a/ffffff?text=App+Store" alt="App Store" class="img-fluid" style="max-height: 40px;">
                    </a>
                    <a href="#">
                        <img src="https://via.placeholder.com/120x40/1a1a1a/ffffff?text=Google+Play" alt="Google Play" class="img-fluid" style="max-height: 40px;">
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="border-top border-secondary mt-4 pt-4">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> EliteFit Gym. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0 text-muted">Created with <i class="fas fa-heart text-danger"></i> by Elkasmi Fatima Zahra</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<a href="#" class="btn btn-primary btn-lg back-to-top rounded-circle" id="back-to-top" role="button">
    <i class="fas fa-arrow-up"></i>
</a>

<!-- Scroll Reveal Animation -->
<script src="https://unpkg.com/scrollreveal"></script>
<script>
    // Back to top button
    const backToTopButton = document.getElementById('back-to-top');
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTopButton.classList.add('show');
        } else {
            backToTopButton.classList.remove('show');
        }
    });
    
    backToTopButton.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    
    // Initialize ScrollReveal
    ScrollReveal().reveal('.reveal', {
        delay: 200,
        distance: '20px',
        origin: 'bottom',
        duration: 1000,
        reset: true
    });
    
    // Add animation to elements with data-aos attribute
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    });
</script>