<?php 
session_start();
if (!isset($_SESSION['user']) || !isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    header("Location: Login.php");
    
}
$role = $_SESSION['role'];
$username = $_SESSION['user'];
$id = $_SESSION['id'];

include("connection.php");

if($role == "Trainer"){
    $sql = "SELECT b.book_Id, b.cId, c.class_Name, c.class_Price, b.class_Id, b.book_Date, b.Status 
    FROM booking b
    JOIN class c ON c.class_Id = b.class_Id
    JOIN trainer t ON t.trainer_Id = c.trainer_Id
    JOIN gymStaff g ON g.staffId = t.staffId
    WHERE g.staffId = '$id'";   //retrieves only the booking details made by the relevant user
    
}else if($role =="Front Desk Manager"){
     $sql = "SELECT b.book_Id, b.cId, c.class_Name, c.class_Price, b.class_Id, b.book_Date, b.Status 
                    FROM booking b
                    JOIN class c ON c.class_Id = b.class_Id
                    JOIN trainer t ON t.trainer_Id = c.trainer_Id
                    JOIN gymStaff g ON g.staffId = t.staffId"; //retrieves all the booked details of trainers
}else if($role == "Manager(Admin)"){
    include('adminBooking.php');//direct to the admin's booking details
    exit();
}


if(isset($_POST['update'])){
    $bookedDate = $_POST['bookedDate'];
    $classIdentity = $_POST['classid'];
    $bookingStatus = $_POST['status'];

    $updateSql = "UPDATE booking set Status = '$bookingStatus'
    WHERE class_Id='$classIdentity' and book_Date ='$bookedDate'";
    $updateResult = mysqli_query($conn,$updateSql);
    if(!$updateResult){
        die("Status not updated try again".mysqli_error($conn));
    }else{
        echo"<script>alert('Booking confirmed')</script>";
        
    }
}
if($_SERVER['REQUEST_METHOD']==="POST" && isset($_POST['searchClassId'])){
    $searchClassId = trim($_POST['searchClassId']);
    if($searchClassId ===""){
        if($role == "Trainer"){
            $sql = "SELECT b.book_Id, b.cId, c.class_Name, c.class_Price, b.class_Id, b.book_Date, b.Status 
                    FROM booking b
                    JOIN class c ON c.class_Id = b.class_Id
                    JOIN trainer t ON t.trainer_Id = c.trainer_Id
                    JOIN gymStaff g ON g.staffId = t.staffId
                    WHERE g.staffId = '$id'";
        } else if($role == "Front Desk Manager"){
            $sql = "SELECT b.book_Id, b.cId, c.class_Name, c.class_Price, b.class_Id, b.book_Date, b.Status 
                    FROM booking b
                    JOIN class c ON c.class_Id = b.class_Id
                    JOIN trainer t ON t.trainer_Id = c.trainer_Id
                    JOIN gymStaff g ON g.staffId = t.staffId";
        }

    } else {
        // Search based on the given class id
        $sql = "SELECT b.book_Id, b.cId, c.class_Name, c.class_Price, b.class_Id, b.book_Date, b.Status 
                FROM booking b
                JOIN class c ON c.class_Id = b.class_Id
                WHERE b.class_Id LIKE '%$searchClassId'";
    }

    $result = mysqli_query($conn, $sql);
} else {
    // No search form get submitted we execute the default one
    $result = mysqli_query($conn, $sql);
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Appointments</title>
    <link rel="stylesheet" type = "text/css" href="navigation.css"/>
    <link rel ="stylesheet" type = "text/css" href="viewAppointments.css"/>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,
    100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,
    700;1,800;1,900&display=swap" rel="stylesheet">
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
                    <li><a href ="trainer.php">Trainer Profiles</a></li>
                    <li><a href ="classes.php">Class Lists</a></li>
                    <li><a href="#" id="active">View Booking</a></li>
                    <li><a href = "responseInquiries.php">Inquiries</a></li>
                    <li><a href= "Logout.php">Logout</a></li>
                </ul>
            </div>
            <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
        <h1>Booking Appointments</h1>
    </section>
    
        <div class = "searchBlog">
        <div class= "searchContainer">
            <form action ="viewAppointments.php" method ="post">
                <input type="text" name="searchClassId" placeholder="Enter Class No"/>
                <button name="search">Search</button>
            </form>
        </div>
        </div>
        <table class="appointmentTable">
            <tr>  
                <th>Book No</th>
                <th>Class Id</th>
                <th>Class name</th>
                <th>Booked Customer</th>
                <th>Booked Date</th>
                <th>Status</th>
            </tr>
            <?php 
            if(mysqli_num_rows($result)>0){
                while($row=mysqli_fetch_array($result)){
                    echo "<tr>
                   
                    <td>".$row['book_Id']."</td>
                    <td>".$row['class_Id']."</td>
                    <td>".$row['class_Name']."</td>
                    <td>".$row['cId']."</td>
                    <td>".$row['book_Date']."</td>
                    <td>".$row['Status']."</td>
                    </tr>";
                }
                
            }
            else{
                echo "<tr><td colspan=7>No records found</td></tr>";
            }
            
            ?>     
            
        </table>
 
    
    <div class="flip-box">
        <div class="flip-box-inner">
        <div class="flip-box-front">
            <h5>Booking Form</h5>
            <form action="viewAppointments.php" method="post" onsubmit="return confirmUpdate()">

                <p><label for="classid">Class Identity</label>
                <input type="text" name="classid" required/></p>

                <p><label for="bookedDate">Booked Date</label>
                <input type="date" name="bookedDate" required/></p>
                
                <p><label for="status">Status</label>
                <input type="text" name="status" placeholder="Enter Booked/Cancelled" required/></p>

                <input type="submit" name="update" value="Confirm Booked Date"/>

            </form>
                
            </div>
        </div>
    </div>

    <script>
    function confirmUpdate(){
        return confirm("Are your details confirmed?");
    }
    </script>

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