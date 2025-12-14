<?php
include '../config/config.php';


 include('../partials/header.php'); 

$user_id = $_SESSION['user_id'];
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_query);

if (!$user_result) {
    die("Error fetching user data: " . mysqli_error($conn));
}

$user = mysqli_fetch_assoc($user_result);


$update_message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
   
    if (!empty($fullname) && !empty($email)) {
      
        $email_check_query = "SELECT id FROM users WHERE email = '$email' AND id != $user_id";
        $email_check_result = mysqli_query($conn, $email_check_query);
        
        if (!$email_check_result) {
            $update_message = "<div class='alert alert-danger'>Database error: " . mysqli_error($conn) . "</div>";
        } elseif (mysqli_num_rows($email_check_result) > 0) {
            $update_message = "<div class='alert alert-danger'>Email already exists!</div>";
        } else {
          
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $update_query = "UPDATE users SET name = '$fullname', email = '$email', password = '$hashed_password' WHERE id = $user_id";
            } else {
                $update_query = "UPDATE users SET name = '$fullname', email = '$email' WHERE id = $user_id";
            }
            
            if (mysqli_query($conn, $update_query)) {
                $update_message = "<div class='alert alert-success'>Profile updated successfully!</div>";
              
                $user_result = mysqli_query($conn, $user_query);
                $user = mysqli_fetch_assoc($user_result);
            } else {
                $update_message = "<div class='alert alert-danger'>Error updating profile: " . mysqli_error($conn) . "</div>";
            }
        }
    } else {
        $update_message = "<div class='alert alert-danger'>Please fill in all required fields!</div>";
    }
}

$programs_by_status = [
    'applied' => [],
    'approved' => [],
    'cancelled' => []
];


$table_check_query = "SHOW TABLES LIKE 'applications'";
$table_check_result = mysqli_query($conn, $table_check_query);

if (mysqli_num_rows($table_check_result) > 0) {
 
    $applied_programs_query = "
        SELECT p.title, p.description, a.status, a.id as application_id, a.applied_date 
        FROM applications a 
        JOIN programs p ON a.program_id = p.id 
        WHERE a.user_id = $user_id
        ORDER BY a.applied_date DESC
    ";
    $applied_programs_result = mysqli_query($conn, $applied_programs_query);
    
    if ($applied_programs_result) {
        while ($program = mysqli_fetch_assoc($applied_programs_result)) {
            $programs_by_status[$program['status']][] = $program;
        }
    }
} else {
    
    $table_missing = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Raasta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="../assets/style.css" rel="stylesheet">
    <style>
    
    </style>
</head>
<body>

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="rasta-section-title">Dashboard</h1>
                    <p class="text-center text-muted">Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</p>
                </div>
            </div>

            <!-- Dashboard Tabs -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="dashboard-tabs" id="dashboardTabs">
                        <a href="#profile" class="dashboard-tab active" data-tab="profile">
                            <i class="fas fa-user me-2"></i>Profile
                        </a>
                        <a href="#applied" class="dashboard-tab" data-tab="applied">
                            <i class="fas fa-file-alt me-2"></i>Applied Programs
                        </a>
                        <a href="#approved" class="dashboard-tab" data-tab="approved">
                            <i class="fas fa-check-circle me-2"></i>Approved Programs
                        </a>
                        <a href="#cancelled" class="dashboard-tab" data-tab="cancelled">
                            <i class="fas fa-times-circle me-2"></i>Cancelled Programs
                        </a>
                    </div>

                    <div class="tab-content" id="dashboardTabsContent">
                        <!-- Profile Tab -->
                       <!-- Profile Tab -->
<div class="tab-pane active" id="profile">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h3 class="mb-0"><i class="fas fa-user-edit me-2"></i>Update Profile</h3>
                </div>
                <div class="dashboard-card-body">
                    <?php echo $update_message; ?>
                    <form method="POST" action="">
                        <div class="mb-4">
                            <label for="fullname" class="form-label">Full Name</label>
                            <input type="text" class="form-control form-control-pill" id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        <div class="mb-4">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control form-control-pill" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label">New Password (leave blank to keep current)</label>
                            <input type="password" class="form-control form-control-pill" id="password" name="password">
                            <div class="form-text text-muted mt-2">Password must be at least 8 characters long.</div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="../auth/logout.php" class="rasta-button rasta-button-secondary me-md-2">Log Out</a>
                            <button type="submit" name="update_profile" class="rasta-button rasta-button-primary">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

                        <!-- Applied Programs Tab -->
                        <div class="tab-pane" id="applied">
                            <div class="row">
                                <div class="col-12">
                                    <h3 class="mb-4">Your Applied Programs</h3>
                                    <?php if (isset($table_missing)): ?>
                                        <div class="dashboard-card">
                                            <div class="empty-state">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                <h4>Programs Database Not Set Up</h4>
                                                <p>Please contact administrator to set up the programs database.</p>
                                            </div>
                                        </div>
                                    <?php elseif (empty($programs_by_status['applied'])): ?>
                                        <div class="dashboard-card">
                                            <div class="empty-state">
                                                <i class="fas fa-file-alt"></i>
                                                <h4>No Applied Programs</h4>
                                                <p>You haven't applied to any programs yet. Browse our programs to get started!</p>
                                                <a href="program.php" class="rasta-button rasta-button-primary mt-3">Browse Programs</a>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="row" id="applied-programs-container">
                                            <?php foreach ($programs_by_status['applied'] as $program): ?>
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <div class="program-card-dashboard">
                                                        <div class="program-header-dashboard">
                                                            <h5 class="program-title"><?php echo htmlspecialchars($program['title']); ?></h5>
                                                            <span class="status-badge badge-applied">Applied</span>
                                                        </div>
                                                        <div class="program-body-dashboard">
                                                            <p class="program-description"><?php 
                                                                $description = htmlspecialchars($program['description']);
                                                                echo strlen($description) > 100 ? substr($description, 0, 100) . '...' : $description;
                                                            ?></p>
                                                            <div class="program-actions mt-auto">
                                                                <button class="rasta-button rasta-button-primary view-details" data-id="<?php echo $program['application_id']; ?>">View Details</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Approved Programs Tab -->
                        <div class="tab-pane" id="approved">
                            <div class="row">
                                <div class="col-12">
                                    <h3 class="mb-4">Your Approved Programs</h3>
                                    <?php if (isset($table_missing)): ?>
                                        <div class="dashboard-card">
                                            <div class="empty-state">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                <h4>Programs Database Not Set Up</h4>
                                                <p>Please contact administrator to set up the programs database.</p>
                                            </div>
                                        </div>
                                    <?php elseif (empty($programs_by_status['approved'])): ?>
                                        <div class="dashboard-card">
                                            <div class="empty-state">
                                                <i class="fas fa-check-circle"></i>
                                                <h4>No Approved Programs</h4>
                                                <p>You don't have any approved programs yet. Keep checking back for updates!</p>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="row" id="approved-programs-container">
                                            <?php foreach ($programs_by_status['approved'] as $program): ?>
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <div class="program-card-dashboard">
                                                        <div class="program-header-dashboard">
                                                            <h5 class="program-title"><?php echo htmlspecialchars($program['title']); ?></h5>
                                                            <span class="status-badge badge-approved">Approved</span>
                                                        </div>
                                                        <div class="program-body-dashboard">
                                                            <p class="program-description"><?php 
                                                                $description = htmlspecialchars($program['description']);
                                                                echo strlen($description) > 100 ? substr($description, 0, 100) . '...' : $description;
                                                            ?></p>
                                                            <div class="program-actions mt-auto">
                                                                <button class="rasta-button rasta-button-primary view-details" data-id="<?php echo $program['application_id']; ?>">View Details</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Cancelled Programs Tab -->
                        <div class="tab-pane" id="cancelled">
                            <div class="row">
                                <div class="col-12">
                                    <h3 class="mb-4">Your Cancelled Programs</h3>
                                    <?php if (isset($table_missing)): ?>
                                        <div class="dashboard-card">
                                            <div class="empty-state">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                <h4>Programs Database Not Set Up</h4>
                                                <p>Please contact administrator to set up the programs database.</p>
                                            </div>
                                        </div>
                                    <?php elseif (empty($programs_by_status['cancelled'])): ?>
                                        <div class="dashboard-card">
                                            <div class="empty-state">
                                                <i class="fas fa-times-circle"></i>
                                                <h4>No Cancelled Programs</h4>
                                                <p>You don't have any cancelled programs.</p>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="row" id="cancelled-programs-container">
                                            <?php foreach ($programs_by_status['cancelled'] as $program): ?>
                                                <div class="col-md-6 col-lg-4 mb-4">
                                                    <div class="program-card-dashboard">
                                                        <div class="program-header-dashboard">
                                                            <h5 class="program-title"><?php echo htmlspecialchars($program['title']); ?></h5>
                                                            <span class="status-badge badge-cancelled">Cancelled</span>
                                                        </div>
                                                        <div class="program-body-dashboard">
                                                            <p class="program-description"><?php 
                                                                $description = htmlspecialchars($program['description']);
                                                                echo strlen($description) > 100 ? substr($description, 0, 100) . '...' : $description;
                                                            ?></p>
                                                            <div class="program-actions mt-auto">
                                                                <button class="rasta-button rasta-button-primary view-details" data-id="<?php echo $program['application_id']; ?>">View Details</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include('../partials/footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
 
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tabs = document.querySelectorAll('#dashboardTabs .dashboard-tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetTab = this.getAttribute('data-tab');
                    
                    
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                   
                    document.querySelectorAll('.tab-pane').forEach(pane => {
                        pane.classList.remove('active');
                    });
                    
                    document.getElementById(targetTab).classList.add('active');
                });
            });
            
           
            document.querySelectorAll('.view-details').forEach(button => {
                button.addEventListener('click', function() {
                    const applicationId = this.getAttribute('data-id');
                  
                    alert('Viewing details for application ID: ' + applicationId);
                });
            });
        });
    </script>
</body>
</html>

<?php
mysqli_close($conn);
?>