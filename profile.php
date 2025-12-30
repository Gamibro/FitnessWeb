<?php 
    session_start();
    if (!isset($_SESSION['user']) || !isset($_SESSION['id']) || !isset($_SESSION['role'])) {
        header("Location: Login.php");
        
    }
    $userName = $_SESSION['user'];
    $userID = $_SESSION['id'];
    $role = $_SESSION['role'];
    
    include('connection.php'); //connection to the database
    if($role =="Customer"){   //using the selection query to add the user details to the input text boxes
        $sql = "SELECT * FROM customer WHERE cId = '$userID' AND Role = '$role'";

    }else{
        $sql = "SELECT * FROM gymstaff WHERE staffId = '$userID' AND staffRole = '$role'";
    }
    
    $result = mysqli_query($conn,$sql); //give the result
    $row = mysqli_fetch_array($result); //values are fetched by an array
    
    //if user selects update
    if(isset($_POST['update'])){
        
       
        $name = $_POST['profileName'];
        $email = $_POST['profileEmail'];
        $password = $_POST['profilePassword'];
        $gender = $_POST['profileGender'];
        $phone = $_POST['profilePhone'];
        $birthday = $_POST['profileBirth'];

       if($role == "Customer"){ //updates customer
        $query="UPDATE customer SET cName='$name',cEmail='$email',cPassword='$password',
        cGender = '$gender' ,cPhone ='$phone',cBirthDate ='$birthday' WHERE cId ='$userID'"; 
       }else{ //updates gym staff members
        $query = "UPDATE gymstaff SET staffUser ='$name',staffEmail='$email',staffPassword='$password',
        Gender ='$gender', staffPhone ='$phone', staffBirth='$birthday'WHERE staffId = $userID";

       }
       $queryResult = mysqli_query($conn,$query);
        
        if($queryResult){
            $_SESSION['user'] = $name; //stores the updated username if it is changed
            header("Location:profile.php");

        }else{
            echo "<script>alert('ERROR: something is wrong');</script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel= "stylesheet" type="text/css" href="profile.css"/>
    <link rel = "stylesheet" type="text/css" href = "navigation.css"/>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,
    100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,
    700;1,800;1,900&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <script src ="profile.js" defer></script>

</head>
<body>
    <?php 
     if($role =="Customer"){ //navigation bar for customer?>  
     <section class="sub-header">
        <nav>
            <a href="home.html"><img src="#" height="0"></a>  <!-- To Display the font icons to the right of the web page -->
            <div class="nav-links" id="navLinks">
                <i class="fa fa-times" onclick="hideMenu()"></i>
                <ul>
                    <li><a href="" id="active">Profile</a></li>
                    <li><a href="membership.php">Membership</a></li>
                    <li><a href="classes.php">Classes</a></li>
                    <li><a href="customerInquiries.php">Inquiries</a></li>
                    <li><a href="logout.php">Logout</a></li>
                    
                </ul>
            </div>
            <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
        <h1>Profile</h1>
    </section>


    <?php
    }elseif($role == "Manager(Admin)"){  
        //navigation bar for the manager ?>
     <section class="sub-header">
        <nav>
            <a href="home.html"><img src="#" height="0"></a> <!-- To Display the font icons to the right of the web page -->
            <div class="nav-links" id="navLinks">
                <i class="fa fa-times" onclick="hideMenu()"></i>
                <ul>
                    <li><a href="#" id="active">Profile</a></li>
                    <li><a href="adminUserManagement.php">Users</a></li>
                    <li><a href= "adminMembership.php">Membership</a></li>
                    <li><a href ="adminTrainer.php">Trainers</a></li>
                    <li><a href="adminClasses.php">Classes</a></li>
                    <li><a href = "responseInquiries.php">Inquiries</a></li>
                    <li><a href= "adminBlog.php">Blogs</a></li>
                    <li><a href= "Logout.php">Logout</a></li>
                </ul>
            </div>
            <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
        <h1>Profile</h1>
     </section>
       

    <?php }else{ //navigation bar for the staff members?>

        <section class="sub-header">
            <nav>
            <a href="home.html"><img src="#" height="0"></a> <!-- To Display the font icons to the right of the web page -->
                <div class="nav-links" id="navLinks">
                    <i class="fa fa-times" onclick="hideMenu()"></i>
                    <ul>
                        <li><a href="#" id="active">Profile</a></li>
                        <li><a href ="trainer.php">Trainer Profiles</a></li>
                        <li><a href ="classes.php">Class Lists</a></li>
                        <li><a href="viewAppointments.php">View Booking</a></li>
                        <li><a href = "responseInquiries.php">Inquiries</a></li>
                        <li><a href= "Logout.php">Logout</a></li>
                    </ul>
                </div>
                <i class="fa fa-bars" onclick="showMenu()"></i>
            </nav>
            <h1>Profile</h1>
        </section>
   <?php }
    ?>
    
        <div class="contentContainer">
            <div class ="card">
                <img src="images/profile.avif"><br><br>
                <h1><?php echo $_SESSION['user']; ?></h1>
                <p class="title"><?php echo $role;?></p>
               
                <div style= "margin: 5px 0; font-size:22px;">
                <a href="#" id="icons" style="text-decoration:none; color:black;"><i class="fab fa-dribbble"></i></a> 
                <a href="#" id="icons" style="text-decoration:none; color:black;"><i class="fab fa-twitter"></i></a>  
                <a href="#" id="icons" style="text-decoration:none; color:black;"><i class="fab fa-linkedin"></i></a>  
                <a href="#" id="icons" style="text-decoration:none; color:black;"><i class="fab fa-facebook"></i></a>

                </div>
                <p><button>Contact</button></p>
            </div>
        
            
        <div class="flip-box">
            <div class="flip-box-inner">
                <div class="flip-box-front">
                    <h1>Welcome <?php echo $role;?></h1>
                 
                    <form action="profile.php" name = "profileForm" method="post" onsubmit="return profileFormValidation() && updateConfirmation()">
                        <!--Details of the above selection query are inserted based on the user role-->
                        <p><label for="profileId">IDENTITY</label>  
                        <input type="text" name="profileId" value="<?php echo ($role == 'Customer') ? $row['cId'] : $row['staffId']; ?>" readonly/></p>
                        <!--used read only for the profileId so that it cant be edited by the user-->

                        <p><label for="profileName">USERNAME</label>
                        <input type="text" name="profileName" value="<?php echo ($role == 'Customer') ? $row['cName'] : $row['staffUser']; ?>"/></p>

                        <p><label for="profileEmail">EMAIL</label>
                        <input type="text" name="profileEmail" value="<?php echo ($role == 'Customer') ? $row['cEmail'] : $row['staffEmail']; ?>"></p>

                        <input type="hidden" name="profilePassword" value="<?php echo ($role == 'Customer') ? $row['cPassword'] : $row['staffPassword'];?>" readonly></p>
                         <!--password is kept hidden from the user -->

                        <p><label for="profileGender">GENDER</label>
                        <input type="text" name="profileGender" value="<?php echo ($role == 'Customer') ? $row['cGender'] : $row['Gender']; ?>"/></p>

                        <p><label for="profileBirth">BIRTHDAY</label>
                        <input type="text" name="profileBirth" value="<?php echo ($role == 'Customer') ? $row['cBirthDate'] : $row['staffBirth']; ?>"/></p>

                        <p><label for="profilePhone">PHONE NUMBER</label>
                        <input type="text" name="profilePhone" value="<?php echo ($role == 'Customer') ? $row['cPhone'] : $row['staffPhone']; ?>"/></p>

                        <input type="hidden" name="profileRole" value="<?php echo $role; ?>">

                        <input type="submit" name="update" value="Update"/>

                    </form>
                
            </div>
        </div>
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