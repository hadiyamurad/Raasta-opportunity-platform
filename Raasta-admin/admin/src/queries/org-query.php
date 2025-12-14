<?php
session_start();
include '../pages/connection.php';

// ================== ADD ORGANIZATION ==================
if (isset($_POST['addOrgBtn'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['orgName']);
    $type     = mysqli_real_escape_string($conn, $_POST['orgType']);
    $reg_no   = mysqli_real_escape_string($conn, $_POST['registrationNo']);
    $email    = mysqli_real_escape_string($conn, $_POST['orgEmail']);
    $contact  = mysqli_real_escape_string($conn, $_POST['orgContact']);
    $address  = mysqli_real_escape_string($conn, $_POST['orgAddress']);
    $password = $_POST['orgPassword'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['org-error'] = "Invalid email format.";
    } elseif (!preg_match('/^[0-9]{10,15}$/', $contact)) {
        $_SESSION['org-error'] = "Contact number must be numeric and 10-15 digits.";
    } elseif (strlen($password) < 8) {
        $_SESSION['org-error'] = "Password must be at least 8 characters long.";
    } else {
       
        $checkEmail = mysqli_query($conn, "SELECT id FROM organizations WHERE email='$email'");
        if (mysqli_num_rows($checkEmail) > 0) {
            $_SESSION['org-error'] = "This email is already registered with another organization.";
        } else {
           
            $query = "INSERT INTO organizations (name, type, reg_no, email, contact, address, password) 
                      VALUES ('$name', '$type', '$reg_no', '$email', '$contact', '$address', '$password')";
            if (mysqli_query($conn, $query)) {
                $_SESSION['org-success'] = "Organization added successfully.";
            } else {
                $_SESSION['org-error'] = "Failed to add organization. Error: " . mysqli_error($conn);
            }
        }
    }
    header("Location: ../pages/org.php");
    exit();
}

// ================== UPDATE ORGANIZATION ==================
if (isset($_POST['editOrgBtn'])) {
    $id       = mysqli_real_escape_string($conn, $_POST['editOrgId']);
    $name     = mysqli_real_escape_string($conn, $_POST['orgName']);
    $type     = mysqli_real_escape_string($conn, $_POST['orgType']);
    $reg_no   = mysqli_real_escape_string($conn, $_POST['registrationNo']);
    $email    = mysqli_real_escape_string($conn, $_POST['orgEmail']);
    $contact  = mysqli_real_escape_string($conn, $_POST['orgContact']);
    $address  = mysqli_real_escape_string($conn, $_POST['orgAddress']);
    $password = $_POST['orgPassword'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['org-error'] = "Invalid email format.";
    } elseif (!preg_match('/^[0-9]{10,15}$/', $contact)) {
        $_SESSION['org-error'] = "Contact number must be numeric and 10-15 digits.";
    } elseif (!empty($password) && strlen($password) < 8) {
        $_SESSION['org-error'] = "Password must be at least 8 characters long.";
    } else {
       
        $checkEmail = mysqli_query($conn, "SELECT id FROM organizations WHERE email='$email' AND id != '$id'");
        if (mysqli_num_rows($checkEmail) > 0) {
            $_SESSION['org-error'] = "This email is already registered with another organization.";
        } else {
            if (!empty($password)) {
                
                $query = "UPDATE organizations 
                          SET name='$name', type='$type', reg_no='$reg_no', email='$email', 
                              contact='$contact', address='$address', password='$password'
                          WHERE id='$id'";
            } else {
               
                $query = "UPDATE organizations 
                          SET name='$name', type='$type', reg_no='$reg_no', email='$email', 
                              contact='$contact', address='$address'
                          WHERE id='$id'";
            }

            if (mysqli_query($conn, $query)) {
                $_SESSION['org-success'] = "Organization updated successfully.";
            } else {
                $_SESSION['org-error'] = "Failed to update organization. Error: " . mysqli_error($conn);
            }
        }
    }
    header("Location: ../pages/org.php");
    exit();
}

// ================== DELETE ORGANIZATION ==================
if (isset($_GET['deleteOrgId'])) {
    $id = mysqli_real_escape_string($conn, $_GET['deleteOrgId']);
    $query = "DELETE FROM organizations WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        $_SESSION['org-success'] = "Organization deleted successfully.";
    } else {
        $_SESSION['org-error'] = "Failed to delete organization. Error: " . mysqli_error($conn);
    }
    header("Location: ../pages/org.php");
    exit();
}
?>
