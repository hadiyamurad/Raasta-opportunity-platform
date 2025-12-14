<!-- Header Partial -->
    <?php include '../partials/header.php'; ?>


<style>
    h1, h2, h3, h4, h5, h6 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
    }
    
    /* Additional styling for better image display */
    .about-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
    }
</style>
</head>
<body>
    <!-- Hero Section -->
    <section class="about-hero" >
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-hero-content">
                        <h1 class="about-hero-title">Empowering Opportunities, Simplifying Access</h1>
                        <p class="about-hero-subtitle">Rasta connects you with NGOs, scholarships, government support, and financial aid—all in one place.</p>
                        <a href="#" class="rasta-button rasta-button-primary">Explore Our Services</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Who We Are Section -->
    <section class="rasta-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-2 order-1 mb-4 mb-lg-0">
                    <div class="about-card-image">
                       <img src="../assets/img/about-hero2.jpg" alt="Rasta Platform - Connecting People with Opportunities">
                    </div>
                </div>
                <!-- Content on the left -->
                <div class="col-lg-6 order-lg-1 order-2">
                    <div class="about-card-content">
                        <h2 class="about-card-title">Who We Are</h2>
                        <p class="about-card-subtitle">Rasta is a comprehensive platform dedicated to connecting individuals with essential resources and opportunities.</p>
                        <ul class="about-card-list">
                            <li>
                                <i class="fas fa-globe-americas"></i>
                                <span>A platform bridging people with NGOs and community services</span>
                            </li>
                            <li>
                                <i class="fas fa-graduation-cap"></i>
                                <span>Scholarship and education guidance at your fingertips</span>
                            </li>
                            <li>
                                <i class="fas fa-hand-holding-usd"></i>
                                <span>Access to financial aid, microloans, and welfare programs</span>
                            </li>
                            <li>
                                <i class="fas fa-file-contract"></i>
                                <span>Simplified access to government documents and policies</span>
                            </li>
                            <li>
                                <i class="fas fa-filter"></i>
                                <span>Smart filtering system to match you with the right opportunities</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Image on the right -->
                
            </div>
        </div>
    </section>

    <!-- How We Aid Section -->
    <section class="rasta-section bg-light">
        <div class="container">
            <h2 class="rasta-section-title">How We Aid</h2>
            <p class="rasta-section-subtitle">Making opportunities accessible, one step at a time.</p>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="aid-card">
                        <div class="aid-card-icon">
                            <i class="fas fa-graduation-cap"></i> 
                        </div>
                        <h3 class="aid-card-title">Scholarships</h3>
                        <p class="aid-card-description">Find and apply with ease through our comprehensive database.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="aid-card">
                        <div class="aid-card-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3 class="aid-card-title">NGO Support</h3>
                        <p class="aid-card-description">Direct links to verified organizations offering various services.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="aid-card">
                        <div class="aid-card-icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h3 class="aid-card-title">Loans & Aid</h3>
                        <p class="aid-card-description">Access microfinance and support programs for your needs.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="aid-card">
                        <div class="aid-card-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3 class="aid-card-title">Welfare Nvigation</h3>
                        <p class="aid-card-description">Step-by-step help with government programs and applications.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="aid-card">
                        <div class="aid-card-icon">
                            <i class="fas fa-filter"></i>
                        </div>
                        <h3 class="aid-card-title">Filtering System</h3>
                        <p class="aid-card-description">Personalized results tailored to your specific needs and criteria.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="aid-card">
                        <div class="aid-card-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 class="aid-card-title">24/7 Access</h3>
                        <p class="aid-card-description">Opportunities available anytime, anywhere through our platform.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Counter Section -->
    <section class="rasta-section">
        <div class="container">
            <div class="counter-section">
                <div class="row text-center">
                    <div class="col-md-3 col-6 mb-4">
                        <div class="counter-box">
                            <div class="counter-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="counter-number" data-count="10000">0</div>
                            <div class="counter-text">People Helped</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-4">
                        <div class="counter-box">
                            <div class="counter-icon">
                                <i class="fas fa-link"></i>
                            </div>
                            <div class="counter-number" data-count="500">0</div>
                            <div class="counter-text">NGOs Connected</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-4">
                        <div class="counter-box">
                            <div class="counter-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="counter-number" data-count="2000">0</div>
                            <div class="counter-text">Scholarships Shared</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-4">
                        <div class="counter-box">
                            <div class="counter-icon">
                                <i class="fas fa-file-contract"></i>
                            </div>
                            <div class="counter-number" data-count="3500">0</div>
                            <div class="counter-text">Documents Simplified</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="rasta-section bg-light">
        <div class="container">
            <h2 class="rasta-section-title">Why Choose Rasta?</h2>
            <p class="rasta-section-subtitle">Discover what makes us the preferred platform for accessing opportunities</p>
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="choose-card">
                        <div class="choose-card-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="choose-card-title">Trusted Sources</h3>
                        <p class="choose-card-description">All NGOs, scholarships, and documents on our platform are thoroughly verified for authenticity and reliability.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="choose-card">
                        <div class="choose-card-icon">
                            <i class="fas fa-mouse-pointer"></i>
                        </div>
                        <h3 class="choose-card-title">Easy to Use</h3>
                        <p class="choose-card-description">Our clean design and intuitive filtering tools make finding the right opportunities simple and efficient.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="choose-card">
                        <div class="choose-card-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="choose-card-title">Impact Driven</h3>
                        <p class="choose-card-description">We measure our success by the positive impact we create, helping thousands of people every day.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

   

    
    <script>
        // Counter animation
        function animateCounters() {
            const counters = document.querySelectorAll('.counter-number');
            const speed = 200; // The lower the slower
            
            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute('data-count');
                    const count = +counter.innerText;
                    
                    // Lower inc to slow and higher to slow
                    const inc = target / speed;
                    
                    // Check if target is reached
                    if (count < target) {
                        // Add inc to count and output in counter
                        counter.innerText = Math.ceil(count + inc);
                        // Call function every ms
                        setTimeout(updateCount, 1);
                    } else {
                        counter.innerText = target.toLocaleString();
                    }
                };
                
                updateCount();
            });
        }

        // Initialize counters when they come into view
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        observer.observe(document.querySelector('.counter-section'));
    </script>



    <!-- Footer Partial -->
    <?php include '../partials/footer.php'; ?>

    <script src="../assets/js/script.js"></script>
</body>
</html>