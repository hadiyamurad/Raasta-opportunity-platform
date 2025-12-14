<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "raasta");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";

if (isset($_POST['action']) && $_POST['action'] == 'register') {
    $message = registerUser($conn);
}

if (isset($_POST['action']) && $_POST['action'] == 'login') {
    $message = loginUser($conn);
}

function registerUser($conn) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($fullname) || empty($email) || empty($password) || empty($confirm_password)) {
        return "All fields are required.";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format.";
    }
    
    if (strlen($password) < 6) {
        return "Password must be at least 6 characters long.";
    }
    
    if ($password !== $confirm_password) {
        return "Passwords do not match.";
    }
    
    $check_email = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check_email);
    
    if (mysqli_num_rows($result) > 0) {
        return "Email already exists. Please use a different email.";
    }
    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $insert_user = "INSERT INTO users (name, email, password, role) 
                   VALUES ('$fullname', '$email', '$hashed_password', 'user')";
    
    if (mysqli_query($conn, $insert_user)) {
        return "Registration successful! You can now login.";
    } else {
        return "Error: " . mysqli_error($conn);
    }
}

// function loginUser($conn) {
//     $email = mysqli_real_escape_string($conn, $_POST['email']);
//     $password = $_POST['password'];

//     if (empty($email) || empty($password)) {
//         return "Email and password are required.";
//     }

//     $find_user = "SELECT * FROM users WHERE email = '$email'";
//     $result = mysqli_query($conn, $find_user);
    
//     if (mysqli_num_rows($result) == 0) {
//         return "User not found.";
//     }
    
//     $user = mysqli_fetch_assoc($result);
    
//     if (password_verify($password, $user['password'])) {
//         $_SESSION['user_id'] = $user['id'];
//         $_SESSION['user_email'] = $user['email'];
//         $_SESSION['user_name'] = $user['name'];
//         $_SESSION['user_role'] = $user['role'];
        
//         // Redirect based on user role
//         switch($user['role']) {
//             case 'admin':
//                 header("Location: ../admin/dashboard.php");
//                 exit();
//             case 'ngo':
//                 header("Location: ../ngo/dashboard.php");
//                 exit();
//             case 'user':
//             default:
//                 header("Location: ../pages/index.php");
//                 exit();
//         }
        
//     } else {
//         return "Invalid credentials.";
//     }
// }

function loginUser($conn) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Email and password are required.";
        header("Location: signin.php");
        exit();
    }

    $find_user = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $find_user);
    
    if (mysqli_num_rows($result) == 0) {
        $_SESSION['error'] = "User not found.";
        header("Location: signin.php");
        exit();
    }
    
    $user = mysqli_fetch_assoc($result);
    
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        
        // Redirect based on user role
        switch($user['role']) {
            case 'admin':
                header("Location: ../Raasta-admin/admin/src/pages/index.php");
                exit();
            case 'ngo':
                header("Location: ../Raasta-ngo/Pages/index.php");
                exit();
            case 'user':
            default:
                header("Location: ../pages/index.php");
                exit();
        }
    } else {
        $_SESSION['error'] = "Invalid credentials.";
        header("Location: signin.php");
        exit();
    }
}

// Close connection
mysqli_close($conn);
?>

<!-- Display message at the top -->
<?php if (!empty($message)): ?>
    <div style="padding: 10px; margin: 10px; border: 1px solid #ddd; background-color: #f8d7da; color: #721c24;">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>