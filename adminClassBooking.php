<?php
session_start();
if(!isset($_SESSION['id']) && !isset($_SESSION['role']) && !isset($_SESSION['user']) ){
    header("Location:Login.php");
    exit();
}
include('connection.php');
$sql = "SELECT * FROM booking";
$result = mysqli_query($conn,$sql);
if (!$result) {
    die("Query failed: " . mysqli_error($conn)); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Customer Bookings</title>
    <link rel="stylesheet" type = "text/css" href="adminStyle.css">
</head>
<body>
    <div class ="box">
        <div id='title'><h1>Customer Class Bookings</h1></div>
    </div>
    
    <table class="inquiryTable">
        <tr>
            <th>Booking Id</th>
            <th>Class Id</th>
            <th>Registered Customer Id</th>
            <th>Booked Trainer Id</th>
            <th>Booked Date</th>
            <th>Status</th>
                
        </tr>
        <?php 
        if(mysqli_num_rows($result)>0){
            while($row = mysqli_fetch_array($result)){
                echo "<tr>
                <td>" . $row['book_Id'] . "</td>
                <td>" . $row['class_Id'] . "</td>
                <td>" . $row['cId'] . "</td>
                <td>" . $row['trainer_Id'] . "</td>
                <td>" . $row['book_Date'] . "</td>
                <td>" . $row['Status'] . "</td>
            </tr>";
                }
            } else { ?>
                <tr><td colspan=6>No records found</td></tr>
            <?php } ?>

          
        </table>
</body>
</html>