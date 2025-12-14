<?php
include("../connection/connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $org_id = $_SESSION['organization_id'] ?? 1;
    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $capacity = $_POST['capacity'];
    $start_date = $_POST['start_date'];
    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;

    $sql = "INSERT INTO programs 
            (name, organization_id, category, description, capacity, start_date, end_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sississ",
        $name,
        $org_id,
        $category,
        $description,
        $capacity,
        $start_date,
        $end_date
    );

    if ($stmt->execute()) {
        header("Location: programs.php?added=2");
        exit;
    } else {
        echo "SQL Error: " . $stmt->error;
        exit;
    }
}
?>

<?php include("./header.php"); ?>

<div class="container mt-4">
    <h3 class="mb-4">Add New Program</h3>
    
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Program Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-control" required>
                <option value="Scholarship">Scholarship</option>
                <option value="Loan">Loan</option>
                <option value="Grant">Grant</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Capacity</label>
            <input type="number" name="capacity" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">➕ Add Program</button>
    </form>
</div>

<?php include("./footer.php"); ?>
