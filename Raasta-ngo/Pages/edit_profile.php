<?php
session_start();
include("../connection/connection.php");

$org_id = $_SESSION['organization_id'] ?? 1; // fallback for testing


$sql = "SELECT * FROM organizations WHERE organization_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $org_id);
$stmt->execute();
$result = $stmt->get_result();
$org = $result->fetch_assoc() ?: [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $type = $_POST['type'] ?? '';
    $reg_no = $_POST['reg_no'] ?? '';
    $email = $_POST['email'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $address = $_POST['address'] ?? '';

    $update = "UPDATE organizations 
               SET name=?, type=?, reg_no=?, email=?, contact=?, address=? 
               WHERE organization_id=?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("ssssssi", $name, $type, $reg_no, $email, $contact, $address, $org_id);

    if ($stmt->execute()) {
        header("Location: profile.php?success=1");
        exit();
    } else {
        $error = "Error updating profile!";
    }
}
?>
<?php include("./header.php"); ?>

<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="mb-4">Edit Profile</h2>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Organization Name</label>
                <input type="text" name="name" class="form-control"
                       value="<?php echo htmlspecialchars($org['name'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="<?php echo htmlspecialchars($org['email'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Contact</label>
                <input type="text" name="contact" class="form-control"
                       value="<?php echo htmlspecialchars($org['contact'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" required><?php echo htmlspecialchars($org['address'] ?? ''); ?></textarea>
            </div>
            <button type="submit" class="btn btn-success">
                <i class="mdi mdi-content-save"></i> Save Changes
            </button>
            <a href="profile.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include("./footer.php"); ?>
