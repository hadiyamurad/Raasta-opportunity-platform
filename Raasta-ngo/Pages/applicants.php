<?php
session_start();
include("../connection/connection.php");
$org_id = $_SESSION['organization_id'] ?? 1;
$sql = "SELECT a.id, a.applicant_name, a.email, a.contact, 
               a.registration_date, a.created_at, 
               p.name AS program_name
        FROM applications a
        LEFT JOIN programs p ON a.program_id = p.program_id
        WHERE a.organization_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $org_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include("./header.php"); ?>

<div class="container mt-5">
  <div class="card shadow-lg rounded-3 border-0">
    <div class="card-body">
      <h3 class="mb-4 fw-bold text-primary">Applicants List</h3>
      
      <div class="table-responsive">
        <table class="table table-hover align-middle table-bordered rounded-3 overflow-hidden">
          <thead class="table-light">
            <tr class="text-center">
              <th>#</th>
              <th>Applicant Name</th>
              <th>Email</th>
              <th>Contact</th>
              <th>Program</th>
              <th>Registration Date</th>
              <th>Created At</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td class="text-center"><?= $row['id'] ?></td>
                  <td><?= htmlspecialchars($row['applicant_name']) ?></td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td><?= htmlspecialchars($row['contact']) ?></td>
                  <td><?= htmlspecialchars($row['program_name']) ?></td>
                  <td class="text-center"><?= $row['registration_date'] ?></td>
                  <td class="text-center"><?= $row['created_at'] ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center text-muted py-4">No applicants found</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include("./footer.php"); ?>
