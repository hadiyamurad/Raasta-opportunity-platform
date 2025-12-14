<?php
// session_start();
include("../connection/connection.php");
$org_id = $_SESSION['organization_id'] ?? 1;

$sql = "SELECT 
            program_id,
            name,
            category,
            description,
            capacity,
            start_date,
            end_date,
            CASE
                WHEN CURDATE() < start_date THEN 'upcoming'
                WHEN end_date IS NOT NULL AND CURDATE() > end_date THEN 'completed'
                WHEN CURDATE() >= start_date AND (end_date IS NULL OR CURDATE() <= end_date) THEN 'ongoing'
                ELSE 'completed'
            END AS status
        FROM programs
        WHERE organization_id = ?
        ORDER BY start_date DESC";  

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $org_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include("./header.php"); ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Your Programs</h3>
        <a href="./add_programs.php" class="btn btn-primary btn-lg shadow-sm">
            <i class="mdi mdi-plus"></i> Add New Program
        </a>
    </div>

    <div class="row justify-content-center mb-3">
        <div class="col-md-8">
            <?php if (isset($_GET['added']) && $_GET['added'] == 1): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm text-center" role="alert">
                    <i class="mdi mdi-check-circle-outline"></i>
                    <strong>Success!</strong> Program added successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-lg border-0 h-100 rounded-4">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-3 fw-semibold"><?= htmlspecialchars($row['name']) ?></h4>
                        <p class="mb-2"><strong>📂 Category:</strong> <?= htmlspecialchars($row['category']) ?></p>
                        <p class="mb-2"><strong>👥 Capacity:</strong> <?= htmlspecialchars($row['capacity']) ?></p>

                        <p class="mb-3">
                            <strong>📅 Status:</strong>
                            <?php
                            $status = $row['status'];
                            $badgeClass = match ($status) {
                                'upcoming' => 'bg-primary',
                                'ongoing' => 'bg-success',
                                'completed' => 'bg-secondary',
                                'cancelled' => 'bg-danger',
                                default => 'bg-dark'
                            };
                            ?>
                            <span class="badge <?= $badgeClass ?> px-3 py-2">
                                <?= ucfirst(htmlspecialchars($status)) ?>
                            </span>
                        </p>

                        <div class="d-flex justify-content-end mt-3">
                            <a href="edit_programs.php?id=<?= $row['program_id'] ?>"
                                class="btn btn-sm btn-outline-warning me-2 px-3">
                                <i class="mdi mdi-pencil"></i> Edit
                            </a>
                            <a href="delete_programs.php?id=<?= $row['program_id'] ?>"
                                class="btn btn-sm btn-outline-danger px-3"
                                onclick="return confirm('Are you sure you want to delete this program?');">
                                <i class="mdi mdi-delete"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include("./footer.php"); ?>
