<?php
session_start();
include 'header.php';
include 'connection.php';

// Fetch organizations from DB
$query = "SELECT * FROM organizations ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>
<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row">
      <div class="col-sm-12">
        <div class="home-tab">

          <!-- Organization Management Header -->
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Organization Management</h3>
            <button class="btn btn-primary text-white" data-bs-toggle="modal" data-bs-target="#addOrgModal">+ Add
              Organization</button>
          </div>

          <?php if (isset($_SESSION['org-success'])) { ?>
            <div class="text-success mb-2">
              <?php
              echo $_SESSION['org-success'];
              unset($_SESSION['org-success']);
              ?>
            </div>
          <?php } ?>

          <?php if (isset($_SESSION['org-error'])) { ?>
            <div class="text-danger mb-2">
              <?php
              echo $_SESSION['org-error'];
              unset($_SESSION['org-error']);
              ?>
            </div>
          <?php } ?>

          <!-- Organization Table -->
          <div class="table-responsive">
            <table class="table table-bordered" id="orgTable">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Type</th>
                  <th>Registration No</th>
                  <th>Email</th>
                  <th>Contact</th>
                  <th>Address</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="orgTableBody">
                <?php if (mysqli_num_rows($result) > 0): ?>
                  <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                      <td><?= $row['id'] ?></td>
                      <td><?= htmlspecialchars($row['name']) ?></td>
                      <td><?= htmlspecialchars($row['type']) ?></td>
                      <td><?= htmlspecialchars($row['reg_no']) ?></td>
                      <td><?= htmlspecialchars($row['email']) ?></td>
                      <td><?= htmlspecialchars($row['contact']) ?></td>
                      <td><?= htmlspecialchars($row['address']) ?></td>
                      <td>
                        <button class="btn btn-sm btn-warning edit-btn" data-id="<?= $row['id'] ?>"
                          data-name="<?= htmlspecialchars($row['name']) ?>"
                          data-type="<?= htmlspecialchars($row['type']) ?>"
                          data-reg="<?= htmlspecialchars($row['reg_no']) ?>"
                          data-email="<?= htmlspecialchars($row['email']) ?>"
                          data-contact="<?= htmlspecialchars($row['contact']) ?>"
                          data-address="<?= htmlspecialchars($row['address']) ?>" data-bs-toggle="modal"
                          data-bs-target="#editOrgModal">Edit</button>
                        <a href="../queries/org-query.php?deleteOrgId=<?= $row['id'] ?>"
                          onclick="return confirm('Are you sure you want to delete this organization?');"
                          class="btn btn-sm btn-danger">Delete</a>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="9" class="text-center">No organizations found.</td>
                  </tr>
                <?php endif; ?>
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
      <span class="text-muted">Raasta - Connecting Organizations, Programs, and Communities</span>
      <span class="float-sm-end">Copyright © 2025. All rights reserved.</span>
    </div>
  </footer>
</div>

<!-- Add Organization Modal -->
<div class="modal fade" id="addOrgModal" tabindex="-1" aria-labelledby="addOrgModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="../queries/org-query.php" method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Add Organization</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3">
          <div class="col-md-6">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" name="orgName" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Type</label>
            <input type="text" class="form-control" name="orgType" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Registration No</label>
            <input type="text" class="form-control" name="registrationNo" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="orgEmail" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Contact</label>
            <input type="text" class="form-control" name="orgContact" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="orgPassword" required>
          </div>
          <div class="col-md-12">
            <label class="form-label">Address</label>
            <textarea class="form-control" name="orgAddress" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="addOrgBtn" class="btn btn-success">Save Organization</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Organization Modal -->
<div class="modal fade" id="editOrgModal" tabindex="-1" aria-labelledby="editOrgModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="../queries/org-query.php" method="POST" id="editOrgForm">
        <div class="modal-header">
          <h5 class="modal-title">Edit Organization</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3">
          <input type="hidden" name="editOrgId">
          <div class="col-md-6">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" name="orgName" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Type</label>
            <input type="text" class="form-control" name="orgType" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Registration No</label>
            <input type="text" class="form-control" name="registrationNo" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="orgEmail" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Contact</label>
            <input type="text" class="form-control" name="orgContact" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="orgPassword">
            <small class="text-muted">Leave blank to keep existing password</small>
          </div>
          <div class="col-md-12">
            <label class="form-label">Address</label>
            <textarea class="form-control" name="orgAddress" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="editOrgBtn" class="btn btn-primary">Update Organization</button>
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
    const editForm = document.getElementById("editOrgForm");

    editButtons.forEach(btn => {
      btn.addEventListener("click", function () {
        // Fill hidden input with ID
        editForm.querySelector("input[name='editOrgId']").value = this.dataset.id;

        // Fill all other fields
        editForm.querySelector("input[name='orgName']").value = this.dataset.name;
        editForm.querySelector("input[name='orgType']").value = this.dataset.type;
        editForm.querySelector("input[name='registrationNo']").value = this.dataset.reg;
        editForm.querySelector("input[name='orgEmail']").value = this.dataset.email;
        editForm.querySelector("input[name='orgContact']").value = this.dataset.contact;
        editForm.querySelector("textarea[name='orgAddress']").value = this.dataset.address;

        // Leave password blank on purpose (only update if user enters new one)
        editForm.querySelector("input[name='orgPassword']").value = "";
      });
    });
  });
</script>

</body>
</html>