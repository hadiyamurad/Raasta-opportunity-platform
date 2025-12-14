<?php
session_start();
include 'header.php';
include 'connection.php';

$query = "SELECT * FROM `applications`";
$result = mysqli_query($conn, $query);
?>
<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-sm-12">
        <div class="home-tab">

          <!-- Participants Management Header -->
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Participants Management</h3>
          </div>

          <?php if (isset($_SESSION['partic-success'])) { ?>
            <div class="text-success mb-2">
                 <?php
                 echo $_SESSION['partic-success'];
                 unset($_SESSION['partic-success']);
                 ?>
            </div>
          <?php } ?>

          <?php if (isset($_SESSION['partic-error'])) { ?>
            <div class="text-danger mb-2">
                 <?php
                 echo $_SESSION['partic-error'];
                 unset($_SESSION['partic-error']);
                 ?>
            </div>
          <?php } ?>

          <!-- Participants Table -->
          <div class="table-responsive">
            <table class="table table-bordered" id="participantTable">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Contact</th>
                  <th>Program ID</th>
                  <th>NGO ID</th>
                  <th>Status</th>
                  <th>Registration Date</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="participantTableBody">
                <?php if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                      <td><?php echo $row['id']; ?></td>
                      <td><?php echo htmlspecialchars($row['applicant_name']); ?></td>
                      <td><?php echo htmlspecialchars($row['email']); ?></td>
                      <td><?php echo htmlspecialchars($row['contact']); ?></td>
                      <td><?php echo $row['program_id']; ?></td>
                      <td><?php echo $row['organization_id']; ?></td>
                      <td>
                        <?php if ($row['status'] == 'pending') { ?>
                          <span class="badge bg-warning">Pending</span>
                        <?php } elseif ($row['status'] == 'accepted') { ?>
                          <span class="badge bg-success">Accepted</span>
                        <?php } else { ?>
                          <span class="badge bg-danger">Declined</span>
                        <?php } ?>
                      </td>
                      <td><?php echo $row['registration_date']; ?></td>
                      <td>
                        <form method="POST" action="../queries/data-query.php" style="display:inline;">
                          <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                          <button type="submit" class="btn btn-sm btn-danger delete-btn"
                            onclick="confirm('Are you sure you want to delete this record?');"
                            name="delete-partic-btn">Delete</button>
                        </form>
                      </td>
                    </tr>
                  <?php }
                } else { ?>
                  <tr>
                    <td colspan="9" class="text-center">No applications found</td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>

        </div> <!-- home-tab -->
      </div>
    </div>
  </div>
  <!-- content-wrapper ends -->
  <footer class="footer">
    <div class="d-sm-flex justify-content-center justify-content-sm-between">
      <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Raasta - Connecting NGOs, Programs,
        and Communities</span>
      <span class="float-none float-sm-end d-block mt-1 mt-sm-0 text-center">Copyright © 2025. All rights
        reserved.</span>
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
</body>

</html>