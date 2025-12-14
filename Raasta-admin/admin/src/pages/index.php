<?php
session_start();
include 'header.php';
include 'connection.php'; // make sure it connects to `raasta`

// ====== STATS ======
$totalParticipants = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM applications"))['total'];
$totalNGOs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM organizations"))['total'];
$totalPrograms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM programs WHERE `request_status` = 'approved'"))['total'];
$ongoingPrograms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM programs WHERE status='ongoing'"))['total'];
$upcomingPrograms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM programs WHERE status='upcoming'"))['total'];
$pendingApprovals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM programs WHERE request_status='pending'"))['total'];

// ====== CHART DATA ======

// Participants over months
$participantsMonthly = [];
$result = mysqli_query($conn, "SELECT MONTH(registration_date) AS month, COUNT(*) AS total 
                               FROM applications GROUP BY MONTH(registration_date)");
while ($row = mysqli_fetch_assoc($result)) {
    $participantsMonthly[(int)$row['month']] = $row['total'];
}
$monthlyData = [];
for ($m = 1; $m <= 12; $m++) {
    $monthlyData[] = isset($participantsMonthly[$m]) ? $participantsMonthly[$m] : 0;
}

// Participants by NGO
$ngoLabels = [];
$ngoCounts = [];
$result = mysqli_query($conn, "SELECT o.name, COUNT(a.id) AS total 
                               FROM organizations o 
                               LEFT JOIN applications a ON o.id = a.organization_id 
                               GROUP BY o.id 
                               ORDER BY total DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($result)) {
    $ngoLabels[] = $row['name'];
    $ngoCounts[] = $row['total'];
}

// Programs by NGO
$progLabels = [];
$progCounts = [];
$result = mysqli_query($conn, "SELECT o.name, COUNT(p.id) AS total 
                               FROM organizations o 
                               LEFT JOIN programs p ON o.id = p.organization_id 
                               GROUP BY o.id 
                               ORDER BY total DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($result)) {
    $progLabels[] = $row['name'];
    $progCounts[] = $row['total'];
}

// ====== RECENT ACTIVITY ======
$recentActivities = [];
$result = mysqli_query($conn, "
    (SELECT applicant_name AS actor, CONCAT('registered for Program ID ', program_id) AS action, created_at 
     FROM applications)
    UNION
    (SELECT name AS actor, CONCAT('added new program \"', name, '\"') AS action, created_at 
     FROM programs)
    UNION
    (SELECT name AS actor, 'joined as new NGO' AS action, created_at 
     FROM organizations)
    ORDER BY created_at DESC LIMIT 7
");
while ($row = mysqli_fetch_assoc($result)) {
    $recentActivities[] = $row;
}
?>
<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-sm-12">
        <div class="home-tab">

          <!-- Stats Cards -->
          <div class="row mb-5">
            <div class="col-sm-12">
              <div class="statistics-details d-flex align-items-center justify-content-between">
                <div>
                  <p class="statistics-title">Total Participants</p>
                  <h3 class="rate-percentage"><?php echo $totalParticipants; ?></h3>
                </div>
                <div>
                  <p class="statistics-title">Total Organizations</p>
                  <h3 class="rate-percentage"><?php echo $totalNGOs; ?></h3>
                </div>
                <div>
                  <p class="statistics-title">Accepted Programs</p>
                  <h3 class="rate-percentage"><?php echo $totalPrograms; ?></h3>
                </div>
                <div>
                  <p class="statistics-title">Ongoing Programs</p>
                  <h3 class="rate-percentage"><?php echo $ongoingPrograms; ?></h3>
                </div>
                <div class="d-none d-md-block">
                  <p class="statistics-title">Upcoming Programs</p>
                  <h3 class="rate-percentage"><?php echo $upcomingPrograms; ?></h3>
                </div>
                <div>
                  <p class="statistics-title">Pending Approvals</p>
                  <h3 class="rate-percentage"><?php echo $pendingApprovals; ?></h3>
                </div>
              </div>
            </div>
          </div>

          <!-- Charts Section -->
          <div class="row">
            <!-- Row 1: Bar + Donut -->
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-center">Participants Over Months</h4>
                  <div style="height:300px;">
                    <canvas id="participantsBarChart"></canvas>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-center">Participants by Organization</h4>
                  <div style="height:300px;">
                    <canvas id="participantsDonutChart"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Row 2: Horizontal Bar + Recent Activity -->
          <div class="row">
            <!-- Horizontal Bar Chart -->
            <div class="col-md-8 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-center">Programs by Organization</h4>
                  <div style="height:400px;">
                    <canvas id="programsHorizontalBarChart"></canvas>
                  </div>
                </div>
              </div>
            </div>

            <!-- Recent Activity -->
            <div class="col-md-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Recent Activity</h4>
                  <ul class="list-unstyled">
                    <?php foreach ($recentActivities as $activity): ?>
                      <li class="mb-3">
                        <p class="mb-1">
                          <strong><?php echo htmlspecialchars($activity['actor']); ?></strong>
                          <?php echo htmlspecialchars($activity['action']); ?>
                        </p>
                        <small class="text-muted"><?php echo $activity['created_at']; ?></small>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              </div>
            </div>
          </div>

        </div> <!-- home-tab -->
      </div>
    </div>
  </div>
  <!-- content-wrapper ends -->

  <footer class="footer">
    <div class="d-sm-flex justify-content-center justify-content-sm-between">
      <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">
        Raasta - Connecting NGOs, Programs, and Communities
      </span>
      <span class="float-none float-sm-end d-block mt-1 mt-sm-0 text-center">
        Copyright © 2025. All rights reserved.
      </span>
    </div>
  </footer>
</div>
<!-- main-panel ends -->
</div>
<!-- page-body-wrapper ends -->
</div>
<!-- container-scroller -->

<!-- plugins:js -->
<script src="../assets/vendors/js/vendor.bundle.base.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="../assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
<script src="../assets/vendors/progressbar.js/progressbar.min.js"></script>
<!-- inject:js -->
<script src="../assets/js/off-canvas.js"></script>
<script src="../assets/js/hoverable-collapse.js"></script>
<script src="../assets/js/template.js"></script>
<script src="../assets/js/settings.js"></script>
<script src="../assets/js/todolist.js"></script>
<!-- endinject -->

<!-- Custom js for this page-->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    initCharts();
  });

  function initCharts() {
    const pastelColors = [
      'rgba(255, 179, 186, 0.8)',
      'rgba(255, 223, 186, 0.8)',
      'rgba(255, 255, 186, 0.8)',
      'rgba(186, 255, 201, 0.8)',
      'rgba(186, 225, 255, 0.8)',
      'rgba(219, 186, 255, 0.8)'
    ];

    // Participants Over Months
    var ctx1 = document.getElementById("participantsBarChart").getContext('2d');
    new Chart(ctx1, {
      type: 'bar',
      data: {
        labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
        datasets: [{
          label: "Participants",
          data: <?php echo json_encode($monthlyData); ?>,
          backgroundColor: pastelColors
        }]
      },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });

    // Participants by NGO
    var ctx2 = document.getElementById("participantsDonutChart").getContext('2d');
    new Chart(ctx2, {
      type: 'doughnut',
      data: {
        labels: <?php echo json_encode($ngoLabels); ?>,
        datasets: [{
          data: <?php echo json_encode($ngoCounts); ?>,
          backgroundColor: pastelColors
        }]
      },
      options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { position: 'bottom' } } }
    });

    // Programs by NGO
    var ctx3 = document.getElementById("programsHorizontalBarChart").getContext('2d');
    new Chart(ctx3, {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($progLabels); ?>,
        datasets: [{
          label: "Programs",
          data: <?php echo json_encode($progCounts); ?>,
          backgroundColor: pastelColors
        }]
      },
      options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
    });
  }
</script>
<!-- End custom js for this page-->
</body>
</html>
