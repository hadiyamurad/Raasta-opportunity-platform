<?php
session_start();
include("../connection/connection.php");
$org_id = $_SESSION['organization_id'] ?? 1;
$program_id = 0;
if (isset($_GET['id'])) {
    $program_id = intval($_GET['id']);
} elseif (isset($_POST['program_id'])) {
    $program_id = intval($_POST['program_id']);
}

if ($program_id <= 0) {
    header("Location: programs.php?error=invalid_id");
    exit;
}

$error_msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // collect input
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $capacity = isset($_POST['capacity']) ? (int) $_POST['capacity'] : 0;
    $start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;

    if ($end_date === null) {
        $update_sql = "UPDATE programs 
                       SET name = ?, category = ?, description = ?, capacity = ?, start_date = ?, end_date = NULL
                       WHERE program_id = ? AND organization_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        if ($update_stmt) {
            $update_stmt->bind_param("sssisii", $name, $category, $description, $capacity, $start_date, $program_id, $org_id);
        } else {
            $error_msg = "Prepare failed: " . $conn->error;
        }
    } else {
        $update_sql = "UPDATE programs 
                       SET name = ?, category = ?, description = ?, capacity = ?, start_date = ?, end_date = ?
                       WHERE program_id = ? AND organization_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        if ($update_stmt) {
            $update_stmt->bind_param("sssissii", $name, $category, $description, $capacity, $start_date, $end_date, $program_id, $org_id);
        } else {
            $error_msg = "Prepare failed: " . $conn->error;
        }
    }

    if (isset($update_stmt) && $update_stmt && $error_msg === '') {
        if ($update_stmt->execute()) {
            header("Location: programs.php?edited=1");
            exit;
        } else {
            $error_msg = "Execute failed: " . $update_stmt->error;
        }
    }
}

$select_sql = "SELECT * FROM programs WHERE program_id = ? AND organization_id = ?";
$select_stmt = $conn->prepare($select_sql);
if (!$select_stmt) {
    die("Prepare failed: " . $conn->error);
}
$select_stmt->bind_param("ii", $program_id, $org_id);
$select_stmt->execute();
$result = $select_stmt->get_result();

if (!$result || $result->num_rows === 0) {
    header("Location: programs.php?error=not_found");
    exit;
}

$program = $result->fetch_assoc();
?>
<?php include("./header.php"); ?>

<div class="container mt-4">
    <h3 class="mb-4 fw-bold">✏️ Edit Program</h3>

    <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_msg) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="program_id" value="<?= htmlspecialchars($program_id) ?>">

        <div class="mb-3">
            <label class="form-label">Program Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($program['name'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-control" required>
                <option value="Scholarship" <?= ($program['category'] ?? '') == 'Scholarship' ? 'selected' : '' ?>>Scholarship</option>
                <option value="Loan" <?= ($program['category'] ?? '') == 'Loan' ? 'selected' : '' ?>>Loan</option>
                <option value="Grant" <?= ($program['category'] ?? '') == 'Grant' ? 'selected' : '' ?>>Grant</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($program['description'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Capacity</label>
            <input type="number" name="capacity" class="form-control" value="<?= htmlspecialchars($program['capacity'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="<?= !empty($program['start_date']) ? htmlspecialchars(date('Y-m-d', strtotime($program['start_date']))) : '' ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control" value="<?= !empty($program['end_date']) ? htmlspecialchars(date('Y-m-d', strtotime($program['end_date']))) : '' ?>">
        </div>

        <div class="d-flex justify-content-between">
            <a href="programs.php" class="btn btn-secondary">⬅ Back</a>
            <button type="submit" class="btn btn-success px-4">💾 Update Program</button>
        </div>
    </form>
</div>

<?php include("./footer.php"); ?>
      