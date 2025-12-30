<?php 
session_start();
if(!isset($_SESSION['id']) || !isset($_SESSION['role']) || !isset($_SESSION['user'])){
    header("Location:Login.php");
}
include("connection.php");
$sql = "SELECT * FROM membership;";
$result = mysqli_query($conn,$sql);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memberships</title>
    <link rel = "stylesheet" type="text/css" href="membership.css"/>
    <link rel="stylesheet" type="text/css" href ="navigation.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,
    100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,
    700;1,800;1,900&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body><!--for the customer nav bar-->
    <section class="sub-header">
        <nav>
            <a href="choose.html"><img src="#" height="0"></a>
            <div class="nav-links" id="navLinks">
                <i class="fa fa-times" onclick="hideMenu()"></i>
                <ul>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="">Membership</a></li>
                    <li><a href="classes.php">Classes</a></li>
                    <li><a href="customerInquiries.php">Inquiries</a></li>
                    <li><a href="logout.php">Logout</a></li>
                    
                </ul>
            </div>
            <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
        <h1>Membership Payments</h1>
    </section>
        <?php
        if(mysqli_num_rows($result)>0){
            while($row = mysqli_fetch_array($result)){ ?>
                <div class='membershipBox'>
                <div class='membershipContent'>
                    <div class='membershipDetails'>
                         <!-- Form to submit payment -->
                        <form action="membershipPayment.php" method="post" target="_blank">
                        <input type='hidden' name="plan_Id" value="<?php echo $row['plan_Id']?>"/>
                        <label for="membership_name">Membership Name</label>
                        <input type ="text" name="membership_name" value = "<?php echo $row['membership_name']?>" readonly/>
                        <label for="membership_name">Features</label>
                        <textarea name="membership_features" readonly><?php echo $row['features']?></textarea>
                        <label for="membership_price">Pricing Package</label>
                        <input type = 'text' name="membership_price" value = "<?php echo $row['price']?>" readonly/>
                        <label for="membership_benefits">Benefits</label>
                        <textarea name="membership_benefits" readonly><?php echo $row['benefits']?></textarea>
                        <label for="membership_duration">Membership Duration</label>
                        <input type = 'text' value ="<?php echo $row['duration']?>" readonly/>
            
                        <button type='submit' class='payNow' name='payNow'>Pay Now</button>
                        </form>

                    </div>
                    <!--display an image-->
                    <div class='membershipImage'>
                    <img src ='images/membershipImage.jpg' alt='Membership Images'/>
                    </div>
                </div>
                </div>
                    
    <?php }  
        }else{
            echo "<p>No membership records found</p>";
        } ?>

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