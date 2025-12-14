<?php
session_start();
include("../connection/connection.php");

// Get the logged-in org_id
$org_id = $_SESSION['organization_id'] ?? 1; 

// Fetch org details
$sql = "SELECT * FROM organizations WHERE organization_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $org_id);
$stmt->execute();
$result = $stmt->get_result();
$org = $result->fetch_assoc() ?: []; 
$GLOBALS['org'] = $org;

?>

<?php include("./header.php"); ?>

<div class="container mt-5">
    <div class="card shadow-lg p-4">
        <h2 class="mb-4">Profile Page</h2>
        <table class="table table-bordered">
            <tr>
                <th>Organization Name</th>
                <td><?php echo htmlspecialchars($org['name'] ?? 'N/A'); ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($org['email'] ?? 'N/A'); ?></td>
            </tr>
            <tr>
                <th>Contact</th>
                <td><?php echo isset($org['contact']) ? htmlspecialchars($org['contact']) : 'N/A'; ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?php echo htmlspecialchars($org['address']) ? htmlspecialchars($org['address']) : 'N/A'; ?></td>
                
            </tr>
        </table>

        <a href="edit_profile.php" class="btn btn-primary mt-3">
            <i class="mdi mdi-pencil"></i> Edit Profile
        </a>
    </div>
</div>

<?php include("./footer.php"); ?>
