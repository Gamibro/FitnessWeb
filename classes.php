<?php
session_start();
if(!isset($_SESSION['user']) || !isset($_SESSION['role']) || !isset($_SESSION['id'])){
    header("Location:Login.php");
    exit();
}
$role = $_SESSION['role'];
$id = $_SESSION['id'];
$username = $_SESSION['user'];

include('connection.php');
// $sql = "SELECT c.class_Id,t.trainer_name,t.trainer_Id,c.class_Name,c.class_Price,
// c.class_Description,c.day_of_class,c.startTime,c.endTime 
// FROM trainer t,class c 
// WHERE c.trainer_Id = t.trainer_Id"; //select information if both foreign key and the primary key of trainer id match

$baseSql = "SELECT c.class_Id,t.trainer_name,t.trainer_Id,c.class_Name,c.class_Price,s.staffId,s.staffStatus,
c.class_Description,c.day_of_class,c.startTime,c.endTime 
FROM trainer t
JOIN class c ON c.trainer_Id = t.trainer_Id
JOIN gymstaff s ON s.staffId = t.staffId";
if($role ==="Trainer"){
    $sql = "$baseSql WHERE s.staffId ='$id' AND s.staffStatus ='Active'";
}else{
    $sql = "$baseSql WHERE s.staffStatus ='Active'";

}

$result = mysqli_query($conn,$sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classes</title>
    <link rel = "stylesheet" type = "text/css" href="navigation.css"/>
    <link rel = "stylesheet" type ="text/css" href = "classes.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,
    100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,
    700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    
</head>
<body>
<!--Navigation bar by customers-->
   <?php
   if($role== "Customer"){ ?>
   <section class="sub-header">
        <nav>
            <a href="choose.html"><img src="#" height="0"></a>
            <div class="nav-links" id="navLinks">
                <i class="fa fa-times" onclick="hideMenu()"></i>
                <ul>

                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="membership.php">Membership</a></li>
                    <li><a href="" id="active">Classes</a></li>
                    <li><a href="customerInquiries.php">Inquiries</a></li>
                    <li><a href="logout.php">Logout</a></li>
                    
                </ul>
            </div>
            <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
        <h1>Class Enrollment</h1>
    </section>
    <?php } else if($role == "Manager(Admin)"){ //if the role is Manager(Admin)
            include('adminClasses.php');
            exit();   
    ?>
    <?php }else{ //Navigation bar for gym staff members?> 
        <section class="sub-header">
            <nav>
                <a href="choose.html"><img src="#" height="0"></a>
                <div class="nav-links" id="navLinks">
                    <i class="fa fa-times" onclick="hideMenu()"></i>
                    <ul>
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href ="trainer.php">Trainer Profiles</a></li>
                        <li><a href ="" id="active">Class Lists</a></li>
                        <li><a href="viewAppointments.php">View Booking</a></li>
                        <li><a href = "responseInquiries.php">Inquiries</a></li>
                        <li><a href= "Logout.php">Logout</a></li>
                    </ul>
                </div>
                <i class="fa fa-bars" onclick="showMenu()"></i>
            </nav>
            <h1>Class List</h1>
        </section>
        <?php
    }
 ?>
<div class="staffRow">
    <?php
    if($role == "Customer"){ //if user role is customer
        if(mysqli_num_rows($result)>=1){
            while($row = mysqli_fetch_array($result)){ ?>
                <div class= "class">
                    <img src="images/gymClass.jpg" />
                    <div class ="formContainer">
                        <form action="booking.php" method="post" target="_blank"> <!--if user is customer go to booking.php-->
                            
                            <input type="hidden" name="class_Id" value="<?php echo $row['class_Id'];?>"/>
                            <input type = "hidden" name="trainer_Id" value="<?php echo $row['trainer_Id'];?>"/>
                            
                            <!--kept hidden since class id are not necessary to be displayed
                            and to transfer them to book for customer booking-->
    
                            <label for="class_Name">Class Name</label>
                            <input type ="text" name="class_Name" value="<?php echo $row['class_Name'];?>" readonly/>

                            
                            <label for="trainer_name">Trainer</label>
                            <input type = "text" name="trainer_name" value="<?php echo $row['trainer_name'];?>" readonly/>
                            
                            <label for="price">Price</label>
                            <input type="text" name="price" value="<?php echo $row['class_Price'];?>" readonly/>
                           
                            <label for="classDescription">Description</label>
                            <textarea name="classDescription" readonly><?php echo $row['class_Description'];?></textarea>

                            <label for="classDay">Day</label>
                            <input type ="text" name= "classDay"value="<?php echo $row['day_of_class'];?>" readonly/>

                            <label for="startTime">Start Time</label>
                            <input type = "text" name="startTime" value="<?php echo $row['startTime'];?>" readonly/>

                            <label for="endTime">End Time</label>
                            <input type = "text" name = "endTime" value="<?php echo $row['endTime'];?>" readonly/>

                            <input type="submit"  name="enroll" value="Enroll Now"/>
                        </form>
                                
                    </div>
                </div>
    
         <?php }
        }
    }else{ // if the user role are trainer or front desk manager
        if(mysqli_num_rows($result)>=1){
            while($row = mysqli_fetch_array($result)){ ?>
                <div class= "class">
                    <img src="images/gymClass.jpg" />
                    <div class ="formContainer">
                          <!--readonly disables all edits made to the entered text-->
                        <label for="class_Id">Class No</label>
                        <input type="text" name="class_Id" value="<?php echo $row['class_Id'];?>"readonly/>

                        <label for="class_Name">Class Name</label>
                        <input type ="text" name="class_Name" value="<?php echo $row['class_Name'];?>" readonly/>

                        <label for="trainer_Id">Trainer Id</label>
                        <input type = "text" name="trainer_Id" value="<?php echo $row['trainer_Id'];?>" readonly/>
    
                      
                        <label for="price">Price</label>
                        <input type="text" name="price" value="<?php echo $row['class_Price'];?>" readonly/>

                       
                        <label for="classDay">Day</label>
                        <input type ="text" name= "classDay"value="<?php echo $row['day_of_class'];?>" readonly/>

                        <label for="startTime">Start Time</label>
                        <input type = "text" name="startTime" value="<?php echo $row['startTime'];?>" readonly/>

                        <label for="endTime">End Time</label>
                        <input type = "text" name = "endTime" value="<?php echo $row['endTime'];?>" readonly/>          
                    </div>
                </div>
            <?php }
        }else{
            echo "<script>alert('No classes under your guidance are established');
             window.location = 'profile.php';</script>";
        }
    }?>           
</div>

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