<?php
session_start();
include '../pages/connection.php';

if(isset($_POST['delete-partic-btn'])){

    $id = $_POST['id'];
    $query = "DELETE FROM `applications` WHERE `id` = '$id'";
    $result = mysqli_query($conn, $query);

    if($result){
      $_SESSION['partic-success'] = 'Participant deleted succesfully!';
      header('location: ../pages/data.php');
      exit();
    }else{
        $_SESSION['partic-error'] = 'Participant not deleted. Try again!';
      header('location: ../pages/data.php');
      exit();
    }
};

?>