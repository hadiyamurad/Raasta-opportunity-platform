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
<body class="rasta-body">
    <!-- Header -->
    <header class="rasta-header">
        <nav class="rasta-nav">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                   
                    <a href="../pages/index.php" class="rasta-logo">Raasta</a>
                    
                  
                    <ul class="rasta-nav-menu d-none d-lg-flex mx-auto">
                        <li><a href="../pages/index.php" class="rasta-nav-link">Home</a></li>
                        <li><a href="../pages/apply.php" class="rasta-nav-link">Apply</a></li>
                        <li><a href="../pages/program.php" class="rasta-nav-link">Programs</a></li>
                        <li><a href="../pages/about.php" class="rasta-nav-link">About Us</a></li>
                    </ul>
                    
                   
                    <div class="rasta-nav-buttons d-none d-lg-flex">
                        <a href="../pages/contact.php" class="rasta-button rasta-button-secondary">Contact Us</a>
                        <?php
                        session_start();
                        if(isset($_SESSION['user_id']) || isset($_SESSION['username'])) {
                         
                            echo '<a href="../pages/dashboard.php" class="rasta-button rasta-button-primary">Profile</a>';
                        } else {
                            
                            echo '<a href="../auth/register.php" class="rasta-button rasta-button-primary">Sign Up</a>';
                        }
                        ?>
                    </div>
                    
                    <!-- Mobile Menu Button -->
                    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu">
                        <span class="material-icons">menu</span>
                    </button>
                </div>
                
                <!-- Mobile Menu -->
                <div class="collapse d-lg-none" id="mobileMenu">
                    <ul class="rasta-nav-menu mt-3">
                        <li><a href="../pages/index.php" class="rasta-nav-link">Home</a></li>
                        <li><a href="../pages/apply.php" class="rasta-nav-link">Apply</a></li>
                        <li><a href="../pages/program.php" class="rasta-nav-link">Programs</a></li>
                        <li><a href="../pages/about.php" class="rasta-nav-link">About Us</a></li>
                        <li><a href="../pages/contact.php" class="rasta-nav-link">Contact Us</a></li>
                        <?php
                        // Same logic for mobile menu
                        if(isset($_SESSION['user_id']) || isset($_SESSION['username'])) {
                            echo '<li><a href="../pages/dashboard.php" class="rasta-nav-link">Profile</a></li>';
                        } else {
                            echo '<li><a href="../auth/register.php" class="rasta-nav-link">Sign Up</a></li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>