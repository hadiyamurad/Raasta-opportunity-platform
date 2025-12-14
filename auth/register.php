<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rasta - Your Path to Opportunity</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

     <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Custom CSS -->
     <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Sign Up Page -->
     
    <div class="auth-container" id="signup-page">
        <div class="auth-card">
            <div class="row g-0 h-100">
                <!-- Image Section -->
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="auth-image-section">
                         <img src="../assets/img/login.jpeg" alt="Register">
                    </div>
                </div>
                
                <!-- Form Section -->
                <div class="col-lg-6">
                    <div class="auth-form-section">
                        <div class="auth-form-container">
                           
                    
                            
                            <!-- Title -->
                            <h2 class="auth-title">Create an Account</h2>
                            
                            <!-- Form -->
                            <form action="auth.php" method="POST">
    <input type="hidden" name="action" value="register">
    
    <!-- Name Field -->
    <div class="auth-form-group">
        <label class="auth-form-label" for="signup-name">Full Name</label>
        <input type="text" class="auth-form-input" id="signup-name" name="fullname" placeholder="Enter your full name" required>
    </div>
    
    <!-- Email Field -->
    <div class="auth-form-group">
        <label class="auth-form-label" for="signup-email">Email Address</label>
        <input type="email" class="auth-form-input" id="signup-email" name="email" placeholder="Enter your email" required>
    </div>
    
    <!-- Password Fields in One Row -->
    <div class="auth-password-row">
        <div class="auth-form-group">
            <label class="auth-form-label" for="signup-password">Password</label>
            <input type="password" class="auth-form-input" id="signup-password" name="password" placeholder="Create password" required>
        </div>
        <div class="auth-form-group">
            <label class="auth-form-label" for="signup-confirm-password">Confirm Password</label>
            <input type="password" class="auth-form-input" id="signup-confirm-password" name="confirm_password" placeholder="Confirm password" required>
        </div>
    </div>
    
    <!-- Terms Checkbox -->
    <div class="auth-checkbox-group">
        <input type="checkbox" class="auth-checkbox" id="signup-terms" required>
        <label class="auth-checkbox-label" for="signup-terms">
            I agree to the <a href="#">Terms and Conditions</a>
        </label>
    </div>
    
    <!-- Buttons in One Row -->
    <div class="auth-button-row">
        <button type="submit" class="auth-button auth-button-primary">Sign Up</button>
        <a href="signin.php" class="auth-button auth-button-secondary">Sign In</a>
    </div>
</form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>