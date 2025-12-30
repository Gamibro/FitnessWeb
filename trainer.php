<?php 
session_start();
if (!isset($_SESSION['user']) || !isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    header("Location: Login.php");
    exit();
    
}
$role = $_SESSION['role'];
$userId = $_SESSION['id'];

include('connection.php');
$baseSql = "SELECT t.trainer_Id, t.trainer_Type, t.speciality, t.trainer_name, s.staffPhone, s.staffEmail,
        s.staffStatus
        FROM trainer t 
        JOIN gymstaff s ON t.staffId = s.staffId";
if($role =="Trainer"){
    $sql = "$baseSql WHERE s.staffId = '$userId' AND s.staffStatus = 'Active'";
}else{ //if the role is Front Desk 
    $sql = "$baseSql WHERE s.staffStatus = 'Active' ORDER BY trainer_Id ASC";
}
$result = mysqli_query($conn,$sql);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer</title>
    <link rel="stylesheet" type="text/css" href = "navigation.css"/>
    <link rel="stylesheet" type="text/css" href = "trainer.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,
    100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,
    700;1,800;1,900&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body>

   <?php //navigation bar for the staff members except gym admin?>
        <section class="sub-header">
            <nav>
                <a href="choose.html"><img src="#" height="0"></a>
                <div class="nav-links" id="navLinks">
                    <i class="fa fa-times" onclick="hideMenu()"></i>
                    <ul>
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href ="" id="active">Trainer Profiles</a></li>
                        <li><a href ="classes.php">Class Lists</a></li>
                        <li><a href="viewAppointments.php">View Booking</a></li>
                        <li><a href = "responseInquiries.php">Inquiries</a></li>
                        <li><a href= "Logout.php">Logout</a></li>
                    </ul>
                </div>
                <i class="fa fa-bars" onclick="showMenu()"></i>
            </nav>
            <h1>Trainer Profile</h1>
        </section>

    <div class="container">
    <?php 
    if(mysqli_num_rows($result)>0){

        while($row = mysqli_fetch_array($result)){  ?>  
            <div class='trainerBox'>
                <div class='trainerContent'>
                    <div class='trainerDetails'>
                        <div class='trainerImage'> <img src ='images/trainer.avif'/> </div> 
                        <label for="id">Trainer Identity</label>
                        <input type='text' name='id' value="<?php echo htmlspecialchars($row['trainer_Id']);?>" readonly/>
                        
                        <label for='trainer_name'>Trainer Name</label>
                        <input type = 'text' name='trainer_name' value ="<?php echo htmlspecialchars($row['trainer_name']);?>" readonly/>
                        
                        <label for = 'trainer_type'>Trainer Type</label>
                        <input type='text' name= 'trainer_type' value ="<?php echo htmlspecialchars($row['trainer_Type']);?>"readonly/>
                        
                        <label for = 'trainer_type'>Email</label>
                        <input type='text' name= 'trainer_email' value ="<?php echo htmlspecialchars($row['staffEmail']);?>" readonly/>
                        
                        <label for ='speciality'>Qualifications</label>
                        <textarea name='speciality' readonly><?php echo htmlspecialchars($row['speciality']);?></textarea>
                        
                        <label for ='contact'>Contact</label>
                        <input type = 'text' name='contact' value ="<?php echo htmlspecialchars($row['staffPhone']);?>" readonly/>
                    </div> 

                
                </div>
            </div> 
 <?php  }
    }else{
        echo "<script>alert('Trainer details are not yet added by Gym Manager');
         window.location = 'profile.php';</script>";
    }
  
    ?>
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