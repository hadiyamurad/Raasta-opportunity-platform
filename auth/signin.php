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

<body>
  <?php
session_start();

if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger text-center" style="margin:20px auto; max-width:600px;">
        <?= htmlspecialchars($_SESSION['error']); ?>
    </div>
<?php 
unset($_SESSION['error']);
endif;

if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success text-center" style="margin:20px auto; max-width:600px;">
        <?= htmlspecialchars($_SESSION['success']); ?>
    </div>
<?php 
unset($_SESSION['success']);
endif;
?>

    <div class="auth-container" id="login-page" >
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
                            <!-- Logo -->
                            
                            <!-- Title -->
                            <h2 class="auth-title">Sign In to Your Account</h2>
                            
                            <!-- Form -->
                            <form action="auth.php" method="POST">
    <input type="hidden" name="action" value="login">
    
    <!-- Email Field -->
    <div class="auth-form-group">
        <label class="auth-form-label" for="login-email">Email Address</label>
        <input type="email" class="auth-form-input" id="login-email" name="email" placeholder="Enter your email" required>
    </div>
    
    <!-- Password Field -->
    <div class="auth-form-group">
        <label class="auth-form-label" for="login-password">Password</label>
        <input type="password" class="auth-form-input" id="login-password" name="password" placeholder="Enter your password" required>
    </div>
    
    <!-- Buttons in One Row -->
    <div class="auth-button-row">
        <button type="submit" class="auth-button auth-button-primary">Sign In</button>
        <a href="register.php" class="auth-button auth-button-secondary">Create Account</a>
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