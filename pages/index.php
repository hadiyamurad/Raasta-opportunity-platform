<!-- Header Partial -->
    <?php include '../partials/header.php'; ?>

    <main>
        <!-- Hero Section -->
        <section class="rasta-hero" id="hero">
            <div class="container">
                <div class="rasta-hero-content">
                    <h1 class="rasta-hero-title">Rasta — Your Path to Opportunity</h1>
                    <p class="rasta-hero-subtitle">By the people. For the people</p>
                    <a href="apply.php" class="rasta-button rasta-button-primary">Apply Now</a>
                </div>
            </div>
        </section>

        <!-- Core Features Section -->
        <section class="rasta-section">
            <div class="container">
                <h2 class="rasta-section-title">Find Your Support Options</h2>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="rasta-feature-card">
                            <div class="rasta-feature-icon">
                                <span class="material-icons">school</span>
                            </div>
                            <h3 class="rasta-feature-title">Scholarships & Fee Waivers</h3>
                            <p class="rasta-feature-description">Need or merit based, local and national options.</p>
                            <a href="program.php" class="rasta-button rasta-button-secondary">Explore scholarships</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="rasta-feature-card">
                            <div class="rasta-feature-icon">
                                <span class="material-icons">volunteer_activism</span>
                            </div>
                            <h3 class="rasta-feature-title">NGO Programs & Relief</h3>
                            <p class="rasta-feature-description">Local NGOs, emergency relief and targeted programs.</p>
                            <a href="contact.php" class="rasta-button rasta-button-secondary">Find support</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="rasta-feature-card">
                            <div class="rasta-feature-icon">
                                <span class="material-icons">description</span>
                            </div>
                            <h3 class="rasta-feature-title">Public Assistance</h3>
                            <p class="rasta-feature-description">Step-by-step help with government programs and applications.</p>
                            <a href="apply.php" class="rasta-button rasta-button-secondary">Start application</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section class="rasta-section bg-light">
            <div class="container">
                <h2 class="rasta-section-title">How Rasta Works</h2>
                <div class="row rasta-process-steps">
                    <div class="col-md-3 rasta-process-step">
                        <div class="rasta-step-number">1</div>
                        <h3 class="rasta-step-title">Enter CINC and income</h3>
                        <p class="rasta-step-description">Provide your basic information securely</p>
                    </div>
                    <div class="col-md-3 rasta-process-step">
                        <div class="rasta-step-number">2</div>
                        <h3 class="rasta-step-title">Database scan</h3>
                        <p class="rasta-step-description">We match you with eligible programs</p>
                    </div>
                    <div class="col-md-3 rasta-process-step">
                        <div class="rasta-step-number">3</div>
                        <h3 class="rasta-step-title">Personalized list appears</h3>
                        <p class="rasta-step-description">See all options tailored to your situation</p>
                    </div>
                    <div class="col-md-3 rasta-process-step">
                        <div class="rasta-step-number">4</div>
                        <h3 class="rasta-step-title">Apply or get guided help</h3>
                        <p class="rasta-step-description">Complete applications with assistance</p>
                    </div>
                </div>
                <!-- <div class="text-center mt-5">
                    <a href="#" class="rasta-button rasta-button-ghost">Learn more about how it works</a>
                </div> -->
            </div>
        </section>

        <!-- Values Section -->
        <section class="rasta-section">
            <div class="container">
                <h2 class="rasta-section-title">Our Values</h2>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="rasta-value-card">
                            <div class="rasta-value-icon">
                                <span class="material-icons">visibility</span>
                            </div>
                            <h3 class="rasta-value-title">Transparency</h3>
                            <p class="rasta-value-description">Clear information about all programs with no hidden requirements</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="rasta-value-card">
                            <div class="rasta-value-icon">
                                <span class="material-icons">emoji_events</span>
                            </div>
                            <h3 class="rasta-value-title">Opportunity</h3>
                            <p class="rasta-value-description">Connecting students with resources they wouldn't find otherwise</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="rasta-value-card">
                            <div class="rasta-value-icon">
                                <span class="material-icons">accessibility</span>
                            </div>
                            <h3 class="rasta-value-title">Accessibility</h3>
                            <p class="rasta-value-description">Available to everyone regardless of background or location</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="rasta-value-card">
                            <div class="rasta-value-icon">
                                <span class="material-icons">trending_up</span>
                            </div>
                            <h3 class="rasta-value-title">Growth</h3>
                            <p class="rasta-value-description">Helping students focus on education without financial barriers</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Updated Highlight Section -->
        <section class="rasta-highlight">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h2 class="rasta-highlight-title">Over 10,000 students connected with financial aid last year</h2>
                        <p class="rasta-highlight-text">Join thousands who have found educational support through Rasta</p>
                        <a href="../auth/register.php" class="rasta-button rasta-button-primary">Get Started Today</a>
                    </div>
                    <div class="col-lg-6 mt-4 mt-lg-0">
                        <img src="../assets/img/student.png" 
                             alt="Students celebrating" class="img-fluid">
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer Partial -->
    <?php include '../partials/footer.php'; ?>

    <script src="../assets/js/script.js"></script>
</body>
</html>