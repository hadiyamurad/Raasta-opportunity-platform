<?php
session_start();
include '../pages/connection.php';

// Accept Program
if (isset($_POST['acceptProgram'])) {
    $id = intval($_POST['programId']);

    if (mysqli_query($conn, "UPDATE programs SET request_status='approved' WHERE id=$id")) {
        $_SESSION['program-success'] = "Program approved successfully.";
    } else {
        $_SESSION['program-error'] = "Error while approving program.";
    }

    header("Location: ../pages/programs.php");
    exit;
}


// Decline Program
if (isset($_POST['declineProgram'])) {
    $id = intval($_POST['programId']);
    if (mysqli_query($conn, "UPDATE programs SET request_status='rejected', status='cancelled' WHERE id=$id")) {
        $_SESSION['program-success'] = "Program declined successfully.";
    } else {
        $_SESSION['program-error'] = "Error while declining program.";
    }
    header("Location: ../pages/programs.php");
    exit;
}

// Update Program
if (isset($_POST['updateProgram'])) {
    $id = intval($_POST['editProgramId']);
    $name = mysqli_real_escape_string($conn, $_POST['programName']);
    $orgName = mysqli_real_escape_string($conn, $_POST['organizationName']); // stored as text for now
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $capacity = intval($_POST['capacity']);
    $seatsFilled = intval($_POST['seatsFilled']);
    $seatsLeft = intval($_POST['seatsLeft']);
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];
    $status = mysqli_real_escape_string($conn, strtolower($_POST['status']));

    $sql = "UPDATE programs SET 
        name='$name', category='$category', description='$description', 
        capacity=$capacity, seats_filled=$seatsFilled, seats_left=$seatsLeft,
        start_date='$startDate', end_date='$endDate', status='$status',
        updated_at=NOW()
        WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['program-success'] = "Program updated successfully.";
    } else {
        $_SESSION['program-error'] = "Error while updating program.";
    }
    header("Location: ../pages/programs.php");
    exit;
}

// Delete Program
if (isset($_GET['deleteProgramId'])) {
    $id = intval($_GET['deleteProgramId']);
    if (mysqli_query($conn, "DELETE FROM programs WHERE id=$id")) {
        $_SESSION['program-success'] = "Program deleted successfully.";
    } else {
        $_SESSION['program-error'] = "Error while deleting program.";
    }
    header("Location: ../pages/programs.php");
    exit;
}
?>
