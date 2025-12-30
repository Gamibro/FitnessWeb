<?php
include('connection.php');

if($_SERVER['REQUEST_METHOD'] =='POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $type = $_POST['type'];

    if($type == "customer") {
        $query = "UPDATE customer SET cStatus='$status' WHERE cId='$id'";
    } else if($type == "staff") {
        $query = "UPDATE gymstaff SET staffStatus='$status' WHERE staffId='$id'";
    }

    if(mysqli_query($conn, $query)){
        header("Location: adminUserManagement.php");
        exit();
    } else {
        echo "Error updating status: " . mysqli_error($conn);
    }
}
?>
