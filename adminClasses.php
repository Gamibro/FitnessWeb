<?php
session_start();
if(!isset($_SESSION['id']) || !isset($_SESSION['user']) || !isset($_SESSION['role'])){
    header("Location:Login.php");
    exit();
}
include('connection.php');
$sql = "SELECT * FROM class";
$result = mysqli_query($conn,$sql);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Management</title>
    <link rel = "stylesheet" type = "text/css" href="navigation.css"/><!--Used to copy the navigation style -->
    <link rel ="stylesheet" type ="text/css" href = "adminStyle.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,
    100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,
    00;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">


    
</head>
<body>
    <section class="sub-header">
        <nav>
            <a href="choose.html"><img src="#" height="0"></a>
            <div class="nav-links" id="navLinks">
                <i class="fa fa-times" onclick="hideMenu()"></i>
                <ul>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="adminUserManagement.php">Users</a></li>
                    <li><a href= "adminMembership.php">Membership</a></li>
                    <li><a href ="adminTrainer.php">Trainers</a></li>
                    <li><a href="" id="active">Classes</a></li>
                    <li><a href = "responseInquiries.php">Inquiries</a></li>
                    <li><a href= "adminBlog.php">Blogs</a></li>
                    <li><a href= "Logout.php">Logout</a></li>
                </ul>
            </div>
            <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
        <h1>Class Management</h1>
    </section>

    <div class ="box">
       <div id='title'><h1>Class options</h1></div>
       <div id ='button'>
        <a href="classesAddEdit.php">Add Classes</a>
        <a href="adminClassBooking.php" target="_blank">View Bookings</a>
    </div>
    </div>
    <table class="inquiryTable">
        <tr>
            <th>Class Id</th>
            <th>Class name</th>
            <th>Class Description</th>
            <th>Trainer Id</th>
            <th>Price</th>
            <th>Day</th>
            <th>Start</th>
            <th>End</th>
            <th>Action</th>
                
        </tr>
        <?php 
        if(mysqli_num_rows($result)>0){
            while($row = mysqli_fetch_array($result)){
                echo "<tr>
                    <td>".$row['class_Id']."</td>
                    <td>".$row['class_Name']."</td>
                    <td>".$row['class_Description']."</td>
                    <td>".$row['trainer_Id']."</td>
                    <td>".$row['class_Price']."</td>
                    <td>".$row['day_of_class']."</td>
                    <td>".$row['startTime']."</td>
                    <td>".$row['endTime']."</td>
                    <td>
                    <a href='classesAddEdit.php?action=edit&id=" . $row['class_Id'] . "'>Edit</a> 
                    </td>
                    </tr>";
            }
        } else { ?>
            <tr><td colspan=8>No records found</td></tr>
            <?php } ?>

          
    </table>

    <script>
        var navLinks = document.getElementById("navLinks");
        function showMenu(){
            navLinks.style.right ="0";
        }
        function hideMenu(){
            navLinks.style.right ="-200px";
        }
    </script>
    

</body>
</html>
