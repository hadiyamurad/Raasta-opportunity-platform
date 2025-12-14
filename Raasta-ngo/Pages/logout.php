<?php
session_start();

// Destroy all session variables
$_SESSION = [];
session_unset();
session_destroy();

// Redirect to homepage or login page
header("Location: login.php"); // change to index.php if you don't have login yet
exit();
?>
