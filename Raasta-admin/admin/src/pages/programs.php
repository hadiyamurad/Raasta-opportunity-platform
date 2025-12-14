<?php
session_start();
include 'header.php';
include 'connection.php';
date_default_timezone_set("Asia/Karachi");

// Fetch Pending Program Requests
$pendingQuery = "SELECT p.*, o.name AS organization_name 
                 FROM programs p 
                 JOIN organizations o ON p.organization_id = o.id 
                 WHERE p.request_status = 'pending'";
$pendingResult = mysqli_query($conn, $pendingQuery);

// Fetch Accepted Programs
$acceptedQuery = "SELECT p.*, o.name AS organization_name 
                  FROM programs p 
                  JOIN organizations o ON p.organization_id = o.id 
                  WHERE p.request_status = 'approved'";
$acceptedResult = mysqli_query($conn, $acceptedQuery);
?>
<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-sm-12">
        <div class="home-tab">

          <!-- Pending -->
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Program Requests (Pending)</h3>
          </div>

          <?php if (isset($_SESSION['program-success'])) { ?>
            <div class="text-success mb-2">
              <?php
              echo $_SESSION['program-success'];
              unset($_SESSION['program-success']);
              ?>
            </div>
          <?php } ?>

          <?php if (isset($_SESSION['program-error'])) { ?>
            <div class="text-danger mb-2">
              <?php
              echo $_SESSION['program-error'];
              unset($_SESSION['program-error']);
              ?>
            </div>
          <?php } ?>

          <div class="table-responsive mb-5">
            <table class="table table-bordered">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Program Name</th>
                  <th>Organization</th>
                  <th>Category</th>
                  <th>Description</th>
                  <th>Capacity</th>
                  <th>Start Date</th>
                  <th>End Date</th>
                  <th>Decision</th>
                </tr>
              </thead>
              <tbody>
                <?php if (mysqli_num_rows($pendingResult) > 0): ?>
                  <?php while ($row = mysqli_fetch_assoc($pendingResult)): ?>
                    <tr>
                      <td><?= $row['id'] ?></td>
                      <td><?= htmlspecialchars($row['name']) ?></td>
                      <td><?= htmlspecialchars($row['organization_name']) ?></td>
                      <td><?= htmlspecialchars($row['category']) ?></td>
                      <td><?= htmlspecialchars($row['description']) ?></td>
                      <td><?= $row['capacity'] ?></td>
                      <td><?= $row['start_date'] ?></td>
                      <td><?= $row['end_date'] ?></td>
                      <td>
                        <form action="../queries/programs-query.php" method="POST" style="display:inline;">
                          <input type="hidden" name="programId" value="<?= $row['id'] ?>">
                          <button type="submit" name="acceptProgram" class="btn btn-sm btn-success">Accept</button>
                        </form>
                        <form action="../queries/programs-query.php" method="POST" style="display:inline;">
                          <input type="hidden" name="programId" value="<?= $row['id'] ?>">
                          <button type="submit" name="declineProgram" class="btn btn-sm btn-danger"
                            onclick="return confirm('Are you sure you want to decline this program?');">Decline</button>
                        </form>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr><td colspan="9" class="text-center">No pending requests</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <!-- Accepted -->
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Programs Management (Accepted)</h3>
          </div>

          <div class="table-responsive">
            <table class="table table-bordered">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Program Name</th>
                  <th>Organization</th>
                  <th>Category</th>
                  <th>Description</th>
                  <th>Capacity</th>
                  <th>Seats Filled</th>
                  <th>Seats Left</th>
                  <th>Start Date</th>
                  <th>End Date</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (mysqli_num_rows($acceptedResult) > 0): ?>
                  <?php while ($row = mysqli_fetch_assoc($acceptedResult)): ?>
                    <tr>
                      <td><?= $row['id'] ?></td>
                      <td><?= htmlspecialchars($row['name']) ?></td>
                      <td><?= htmlspecialchars($row['organization_name']) ?></td>
                      <td><?= htmlspecialchars($row['category']) ?></td>
                      <td><?= htmlspecialchars($row['description']) ?></td>
                      <td><?= $row['capacity'] ?></td>
                      <td><?= $row['seats_filled'] ?></td>
                      <td><?= $row['seats_left'] ?></td>
                      <td><?= $row['start_date'] ?></td>
                      <td><?= $row['end_date'] ?></td>
                      <td><span class="badge bg-<?= ($row['status']=='ongoing') ? 'success' : (($row['status']=='completed') ? 'secondary' : 'info'); ?>">
                        <?= ucfirst($row['status']) ?></span></td>
                      <td>
                        <button class="btn btn-sm btn-warning edit-btn"
                          data-id="<?= $row['id'] ?>"
                          data-name="<?= htmlspecialchars($row['name']) ?>"
                          data-organization="<?= htmlspecialchars($row['organization_name']) ?>"
                          data-category="<?= htmlspecialchars($row['category']) ?>"
                          data-description="<?= htmlspecialchars($row['description']) ?>"
                          data-capacity="<?= $row['capacity'] ?>"
                          data-seatsfilled="<?= $row['seats_filled'] ?>"
                          data-seatsleft="<?= $row['seats_left'] ?>"
                          data-start="<?= $row['start_date'] ?>"
                          data-end="<?= $row['end_date'] ?>"
                          data-status="<?= $row['status'] ?>"
                          data-bs-toggle="modal" data-bs-target="#editProgramModal">Edit</button>
                        <a href="../queries/programs-query.php?deleteProgramId=<?= $row['id'] ?>"
                          onclick="return confirm('Are you sure you want to delete this program?');"
                          class="btn btn-sm btn-danger">Delete</a>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr><td colspan="12" class="text-center">No accepted programs</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>
  <footer class="footer">
    <div class="d-sm-flex justify-content-center justify-content-sm-between">
      <span class="text-muted">Raasta - Connecting Organizations, Programs, and Communities</span>
      <span class="float-sm-end">Copyright © 2025. All rights reserved.</span>
    </div>
  </footer>
</div>

<!-- Edit Program Modal -->
<div class="modal fade" id="editProgramModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="../queries/programs-query.php" method="POST" id="editProgramForm">
        <div class="modal-header">
          <h5 class="modal-title">Edit Program</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3">
          <input type="hidden" name="editProgramId">
          <div class="col-md-6">
            <label class="form-label">Program Name</label>
            <input type="text" class="form-control" name="programName" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Organization</label>
            <input type="text" class="form-control" name="organizationName" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Category</label>
            <input type="text" class="form-control" name="category" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Description</label>
            <input type="text" class="form-control" name="description" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Capacity</label>
            <input type="number" class="form-control" name="capacity" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Seats Filled</label>
            <input type="number" class="form-control" name="seatsFilled" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Seats Left</label>
            <input type="number" class="form-control" name="seatsLeft" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Start Date</label>
            <input type="date" class="form-control" name="startDate" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">End Date</label>
            <input type="date" class="form-control" name="endDate" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Status</label>
            <select class="form-select" name="status" required>
              <option value="upcoming">Upcoming</option>
              <option value="ongoing">Ongoing</option>
              <option value="completed">Completed</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="updateProgram" class="btn btn-primary">Update Program</button>
        </div>
      </form>
    </div>
  </div>
</div>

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
<script>
document.addEventListener("DOMContentLoaded", function () {
  const editButtons = document.querySelectorAll(".edit-btn");
  const editForm = document.getElementById("editProgramForm");

  editButtons.forEach(btn => {
    btn.addEventListener("click", function () {
      editForm.querySelector("input[name='editProgramId']").value = this.dataset.id;
      editForm.querySelector("input[name='programName']").value = this.dataset.name;
      editForm.querySelector("input[name='organizationName']").value = this.dataset.organization;
      editForm.querySelector("input[name='category']").value = this.dataset.category;
      editForm.querySelector("input[name='description']").value = this.dataset.description;
      editForm.querySelector("input[name='capacity']").value = this.dataset.capacity;
      editForm.querySelector("input[name='seatsFilled']").value = this.dataset.seatsfilled;
      editForm.querySelector("input[name='seatsLeft']").value = this.dataset.seatsleft;
      editForm.querySelector("input[name='startDate']").value = this.dataset.start;
      editForm.querySelector("input[name='endDate']").value = this.dataset.end;
      editForm.querySelector("select[name='status']").value = this.dataset.status.toLowerCase();
    });
  });
});
</script>
</body>
</html>
