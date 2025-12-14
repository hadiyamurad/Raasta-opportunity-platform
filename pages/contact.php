<?php include '../partials/header.php'; ?>

    <!-- Contact Hero Section -->
    <section class="contact-hero">
        <div class="contact-container">
            <!-- Page Heading -->
            <div class="contact-heading">
                <h1 class="contact-main-title">Get in Touch</h1>
                <p class="contact-subtitle">We're here to help and answer any questions you might have</p>
                <!-- <div class="help-icon">
                    <i class="fas fa-hands-helping"></i>
                </div> -->
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form">
                <h2 class="contact-form-title">Send Us a Message</h2>
                <form id="contactForm" action="send_mail.php" method="post">
                    <div class="contact-form-group">
                        <label for="name" class="contact-form-label">Your Name</label>
                        <input type="text" id="name" name="name" class="contact-form-input" required>
                    </div>
                    
                    <div class="contact-form-group">
                        <label for="email" class="contact-form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="contact-form-input" required>
                    </div>
                    
                    <div class="contact-form-group">
                        <label for="message" class="contact-form-label">Message</label>
                        <textarea id="message" name="message" class="contact-form-textarea" required></textarea>
                    </div>
                    
                    <button type="submit" class="contact-form-button">Send Message</button>
                </form>
            </div>
            
            <!-- Contact Information -->
            <div class="contact-info">
                <div class="contact-image">
                    <img src="../assets/img/contact3.png" alt="Contact Us">
                </div>
                
                <h2 class="contact-info-title">Contact Information</h2>
                
                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-info-content">
                        <h4>Email</h4>
                        <p>info@rastafoundation.org</p>
                    </div>
                </div>
                
                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-info-content">
                        <h4>Phone</h4>
                        <p>+1 (555) 123-4567</p>
                    </div>
                </div>
                
                <div class="contact-info-item">
                    <div class="contact-info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-info-content">
                        <h4>Location</h4>
                        <p>123 Charity Street, Hope City, HC 12345</p>
                    </div>
                </div>
                
            </div>
        </div>
    </section>

  
<?php include '../partials/footer.php'; ?>