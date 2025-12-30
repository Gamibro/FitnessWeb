<?php
session_start();
if(!isset($_SESSION['id']) || !isset($_SESSION['role'])){
    header("Location:Login.php");
    exit();
}
include("connection.php");
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = $_GET['id'];
    $action = $_GET['action'];

    if($action ="delete"){
        $sql = "DELETE FROM blog WHERE blogId ='$id'";
        if(mysqli_query($conn,$sql)){
            header('Location:adminBlog.php');
            exit();
        }
    }
}
?>