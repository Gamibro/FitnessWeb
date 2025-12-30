<?php
session_start();
if(!isset($_SESSION['id']) || !isset($_SESSION['role']) || !isset($_SESSION['user']) ){
    header("Location:Login.php");
    exit();
}
include('connection.php');
$sql = "SELECT * FROM payment";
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
    <title>Membership Payment Management</title>
   
    <link rel ="stylesheet" type = "text/css" href = "adminStyle.css"/> <!--CSS to display the box style -->
    
</head>
<body>
    <div class ="box">
        <div id='title'><h1>Customer Membership Payments</h1></div>
    </div>
    <table class="inquiryTable">
        <tr>
            <th>Payment Id</th>
            <th>Membership Plan Id</th>
            <th>Customer Id</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Status</th>
                
        </tr>
        <?php 
        if(mysqli_num_rows($result)>0){
            while($row = mysqli_fetch_array($result)){
                echo "<tr>
                <td>" . $row['payment_Id'] . "</td>
                <td>" . $row['plan_Id'] . "</td>
                <td>" . $row['cId'] . "</td>
                <td>" . $row['Amount'] . "</td>
                <td>" . $row['Date'] . "</td>
                <td>" . $row['Status'] . "</td>
            </tr>";
                }
            } else { ?>
                <tr><td colspan=6>No membership payments found</td></tr>
            <?php } ?>

          
        </table>
</body>
</html>