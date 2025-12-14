<?php
session_start();
include("../connection/connection.php");

if (isset($_GET['id'])) {
    $program_id = intval($_GET['id']);
    $org_id = $_SESSION['organization_id'] ?? 1;

    $sql = "DELETE FROM programs WHERE program_id = ? AND organization_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $program_id, $org_id);

    if ($stmt->execute()) {
        header("Location: programs.php?deleted=1");
        exit;
    } else {
        header("Location: programs.php?error=delete_failed");
        exit;
    }
} else {
    header("Location: programs.php?error=invalid_id");
    exit;
}
