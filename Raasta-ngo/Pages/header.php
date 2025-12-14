<?php
session_start();
include("../connection/connection.php");

// Use org_id from session (replace fallback with your login logic)
$org_id = $_SESSION['organization_id'] ?? 1;

$sql = "SELECT name, email FROM organizations WHERE organization_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $org_id);
$stmt->execute();
$result = $stmt->get_result();
$org = $result->fetch_assoc();

$org_name = $org['name'] ?? "Organization";
$org_email = $org['email'] ?? "info@example.com";

// Dynamic greeting
$hour = date('H');
if ($hour < 12) {
    $greeting = "Good Morning";
} elseif ($hour < 18) {
    $greeting = "Good Afternoon";
} else {
    $greeting = "Good Evening";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Star Admin2 </title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="../staradmin-2-free/src/assets/css/styles.css">
    <link rel="stylesheet" href="../staradmin-2-free/src/assets/vendors/feather/feather.css">
    <link rel="stylesheet" href="../staradmin-2-free/src/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../staradmin-2-free/src/assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="../staradmin-2-free/src/assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../staradmin-2-free/src/assets/vendors/typicons/typicons.css">
    <link rel="stylesheet" href="../staradmin-2-free/src/assets/vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="../staradmin-2-free/src/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../staradmin-2-free/src/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="../staradmin-2-free/src/assets/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="../staradmin-2-free/src/assets/js/select.dataTables.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="../staradmin-2-free/src/assets/css/style.css">
    <!-- endinject -->
    <link rel="shortcut icon" href="../staradmin-2-free/src/assets/images/favicon.png" />
</head>

<body class="with-welcome-text">
    <div class="container-scroller">

        <!-- partial:partials/_navbar.html -->
        <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
                <div class="me-3">
                    <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
                        <span class="icon-menu"></span>
                    </button>
                </div>
                <div>
                    <a class="navbar-brand brand-logo" href="index.php">
                        <img src="../staradmin-2-free/src/assets/images/logo.svg" alt="logo" />
                    </a>
                    <a class="navbar-brand brand-logo-mini" href="index.php">
                        <img src="../staradmin-2-free/src/assets/images/logo-mini.svg" alt="logo" />
                    </a>
                </div>
            </div>
            <div class="navbar-menu-wrapper d-flex align-items-top">
                <ul class="navbar-nav">
                    <li class="nav-item fw-semibold d-none d-lg-block ms-0">
                        <h1 class="welcome-text">
                            <?php echo $greeting; ?>, <span class="text-black fw-bold"><?php echo htmlspecialchars($org_name); ?></span>
                        </h1>
                        <h3 class="welcome-sub-text">Here’s an overview of your activities</h3>
                    </li>

                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item d-none d-lg-block">
                        <div id="datepicker-popup" class="input-group date datepicker navbar-date-picker">
                            <span class="input-group-addon input-group-prepend border-right">
                                <span class="icon-calendar input-group-text calendar-icon"></span>
                            </span>
                            <input type="text" class="form-control">
                        </div>
                    </li>
                    <li class="nav-item dropdown d-none d-lg-block user-dropdown">
                        <a class="nav-link" id="UserDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                            <img class="img-xs rounded-circle" src="../staradmin-2-free/src/assets/images/faces/face8.jpg" alt="Profile image">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                            <div class="dropdown-header text-center">
                                <img class="img-md rounded-circle" src="../staradmin-2-free/src/assets/images/faces/face8.jpg" alt="Profile image">
                                <p class="mb-1 mt-3 fw-semibold"><?php echo htmlspecialchars($org_name); ?></p>
                                <p class="fw-light text-muted mb-0"><?php echo htmlspecialchars($org_email); ?></p>
                            </div>
                            <a class="dropdown-item"><i class="dropdown-item-icon mdi mdi-account-outline text-primary me-2"></i> My Profile <span class="badge badge-pill badge-danger">1</span></a>
                            <a class="dropdown-item" href="logout.php">
                                <i class="dropdown-item-icon mdi mdi-power text-primary me-2"></i> Sign Out
                            </a>
                        </div>
                    </li>
                </ul>
                <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-bs-toggle="offcanvas">
                    <span class="mdi mdi-menu"></span>
                </button>
            </div>
        </nav>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_sidebar.html -->
            <nav class="sidebar sidebar-offcanvas" id="sidebar">
                <ul class="nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="mdi mdi-grid-large menu-icon"></i>
                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item nav-category">UI Elements</li>
                    <li class="nav-item">
                        <a class="nav-link" href="./programs.php">
                            <i class="menu-icon mdi mdi-file-document-outline"></i>
                            <span class="menu-title">Programs</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="applicants.php">
                            <i class="menu-icon mdi mdi-account-group"></i>
                            <span class="menu-title">Applicants</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php">
                            <i class="menu-icon mdi mdi-account-circle"></i>
                            <span class="menu-title">Profile</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="applicants.php">
                            <i class="menu-icon mdi mdi-logout"></i>
                            <span class="menu-title">Logout</span>
                        </a>
                    </li>

                </ul>
            </nav>