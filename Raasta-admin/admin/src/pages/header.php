<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Raasta</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="../assets/vendors/feather/feather.css">
    <link rel="stylesheet" href="../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="../assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/vendors/typicons/typicons.css">
    <link rel="stylesheet" href="../assets/vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <!-- Plugin css -->
    <link rel="stylesheet" href="../assets/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
    <link rel="stylesheet" type="text/css" href="../assets/js/select.dataTables.min.css">
    <!-- Custom css -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="shortcut icon" href="../assets/images/favicon.png" />
    <style>
      .badge-technical { background-color: #1e4dd8; color: white; }
      .badge-cultural { background-color: #4dd81e; color: white; }
      .badge-sports { background-color: #d84d1e; color: white; }
      .badge-workshop { background-color: #9d1ed8; color: white; }
      .badge-seminar { background-color: #e67e22; color: white; }
      .event-actions .btn { margin-right: 5px; }
    </style>
  </head>
  <body class="with-welcome-text">
    <div class="container-scroller">
      <!-- Navbar -->
      <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-top flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
          <div class="me-3">
            <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-bs-toggle="minimize">
              <span class="icon-menu"></span>
            </button>
          </div>
          <div class="text-black fw-bold h2">
            <!-- <a class="navbar-brand brand-logo" href="index.html">
              <img src="../assets/images/logo.svg" alt="logo" />
            </a>
            <a class="navbar-brand brand-logo-mini" href="index.html">
              <img src="../assets/images/logo-mini.svg" alt="logo" />
            </a> -->Raasta
          </div>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-top">
          <ul class="navbar-nav">
            <li class="nav-item fw-semibold d-none d-lg-block ms-0">
              <h1 class="welcome-text">Admin Dashboard</h1>
              <h3 class="welcome-sub-text">Administrator</h3>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item d-none d-lg-block">
              <div id="datepicker-popup" class="input-group date datepicker navbar-date-picker">
                <span class="input-group-addon input-group-prepend border-right">
                  <span class="icon-calendar input-group-text calendar-icon"></span>
                </span>
                <input type="text" class="form-control" id="current-date">
              </div>
            </li>
            <li class="nav-item dropdown d-none d-lg-block user-dropdown">
              <a class="nav-link" id="UserDropdown" href="#" data-bs-toggle="dropdown">
                <img class="img-xs rounded-circle" src="assets/images/faces/face8.jpg" alt="Profile image"> </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown">
                <div class="dropdown-header text-center">
                  <img class="img-md rounded-circle" src="assets/images/faces/face8.jpg" alt="Profile image">
                  <p class="mb-1 mt-3 fw-semibold">System Administrator</p>
                  <p class="fw-light text-muted mb-0">admin@eventsphere.edu</p>
                </div>
                <!-- <a class="dropdown-item"><i class="mdi mdi-account-outline text-primary me-2"></i> My Profile</a>
                <a class="dropdown-item"><i class="mdi mdi-settings-outline text-primary me-2"></i> Settings</a> -->
                <a class="dropdown-item border-top border-bottom-0 pt-2" href="../auth/logout.php" ><i class="mdi mdi-logout text-primary me-2"></i>Sign Out</a>
              </div>
            </li>
          </ul>
        </div>
      </nav>

      <!-- Sidebar -->
      <div class="container-fluid page-body-wrapper">
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item"><a class="nav-link" href="index.php"><i class="mdi mdi-view-dashboard menu-icon"></i><span class="menu-title">Dashboard</span></a></li>
            <li class="nav-item"><a class="nav-link" href="data.php"><i class="mdi mdi-chart-bar menu-icon"></i><span class="menu-title">Data</span></a></li>
            <li class="nav-item"><a class="nav-link" href="org.php"><i class="mdi mdi-earth menu-icon"></i><span class="menu-title">Organizations</span></a></li>
            <li class="nav-item"><a class="nav-link" href="programs.php"><i class="mdi mdi-calendar-text menu-icon"></i><span class="menu-title">Programs</span></a></li>
          </ul>
        </nav>