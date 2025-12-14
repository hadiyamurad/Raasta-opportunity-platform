 <footer class="rasta-footer">
    <div class="container">
        <!-- Main Footer Content -->
        <div class="row">
            <!-- Brand/About Column -->
            <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                <div class="footer-brand-section">
                    <h3 class="rasta-footer-title">Rasta</h3>
                    <p class="rasta-footer-text">Your path to educational opportunities and financial support</p>
                    
                    <!-- Social Media Links -->
                    <div class="footer-social">
                        <a href="#" class="social-link" aria-label="Follow us on Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Follow us on Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Follow us on Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Connect on LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Quick Links Column -->
            <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                <h4 class="rasta-footer-subtitle">Quick Links</h4>
                <ul class="rasta-footer-links">
                    <li>
                        <!-- <i class="fas fa-home footer-link-icon"></i> -->
                        <a href="../pages/index.php" class="rasta-footer-link">Home</a>
                    </li>
                    <li>
                        <!-- <i class="fas fa-info-circle footer-link-icon"></i> -->
                        <a href="../pages/about.php" class="rasta-footer-link">About</a>
                    </li>
                    <li>
                        <!-- <i class="fas fa-graduation-cap footer-link-icon"></i> -->
                        <a href="../pages/program.php" class="rasta-footer-link">Programs</a>
                    </li>
                    <li>
                        <!-- <i class="fas fa-envelope footer-link-icon"></i> -->
                        <a href="../pages/contact.php" class="rasta-footer-link">Contact</a>
                    </li>
                </ul>
            </div>
            
            <!-- Resources Column -->
            <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                <h4 class="rasta-footer-subtitle">Resources</h4>
                <ul class="rasta-footer-links">
                    <li>
                        <!-- <i class="fas fa-question-circle footer-link-icon"></i> -->
                        <a href="#" class="rasta-footer-link">FAQ</a>
                    </li>
                    <li>
                        <!-- <i class="fas fa-shield-alt footer-link-icon"></i> -->
                        <a href="#" class="rasta-footer-link">Privacy Policy</a>
                    </li>
                    <li>
                        <!-- <i class="fas fa-file-contract footer-link-icon"></i> -->
                        <a href="#" class="rasta-footer-link">Terms of Service</a>
                    </li>
                </ul>
            </div>
            
            <!-- Newsletter Column -->
            <div class="col-lg-4 col-md-6">
                <h4 class="rasta-footer-subtitle">Stay Updated</h4>
                <p class="footer-newsletter-text">Subscribe to our newsletter for the latest opportunities and updates.</p>
                
                <form class="footer-newsletter">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Your email address" aria-label="Your email address">
                        <button class="rasta-button rasta-button-primary" type="submit">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
                
                <!-- Contact Info -->
                <div class="footer-contact">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt contact-icon"></i>
                        <span>123 ABC, Karachi, Pakistan</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone contact-icon"></i>
                        <span>+1 (555) 123-4567</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope contact-icon"></i>
                        <span>raasta144@gmail.com</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="rasta-footer-bottom">
            <div class="footer-divider"></div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <p class="rasta-footer-copyright">&copy; 2025 Rasta. All rights reserved.</p>
                <div class="footer-payment-methods">
                    <span class="payment-text">We accept:</span>
                    <i class="fab fa-cc-visa payment-icon"></i>
                    <i class="fab fa-cc-mastercard payment-icon"></i>
                    <i class="fab fa-cc-paypal payment-icon"></i>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>

</style>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
    <script src="../assets/js/programs.js"></script>
    
   
    <script>
      
        function hasHeroSection() {
            const heroSections = ['hero', 'about-hero', 'pro-hero'];
            return heroSections.some(sectionId => document.getElementById(sectionId) || document.querySelector(`.${sectionId}`));
        }

        window.addEventListener('scroll', function() {
            const header = document.querySelector('.rasta-header');
            const heroSection = document.getElementById('hero') || 
                              document.querySelector('.about-hero') || 
                              document.querySelector('.pro-hero');
            
            if (heroSection) {
                
                const heroHeight = heroSection.offsetHeight;
                
                if (window.scrollY > heroHeight) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            } else {
               
                header.classList.add('scrolled');
            }
        });

      
        window.addEventListener('DOMContentLoaded', function() {
            const header = document.querySelector('.rasta-header');
            const heroSection = document.getElementById('hero') || 
                              document.querySelector('.about-hero') || 
                              document.querySelector('.pro-hero');
            
            if (!heroSection) {
             
                header.classList.add('scrolled');
            } else {
             
                const heroHeight = heroSection.offsetHeight;
                
                if (window.scrollY > heroHeight) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            }
        });

       
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>