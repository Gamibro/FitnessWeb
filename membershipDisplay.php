<?php 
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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,
    100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,
    700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    
    <link rel="stylesheet" href ="home.css"/>
</head>
<body>
    <section class="sub-header">
        <nav>
            <a href="home.html"><img src="images/fitzoneLogo.jpg"></a>
            <div class="nav-links" id="navLinks">
                <i class="fa fa-times" onclick="hideMenu()"></i>
                <ul>
                    <li><a href="home.html">Home</a></li>
                    <li><a href="servicesAndRoles.html">Services</a></li>
                    <li><a href="facilities.html">Facilities</a></li>
                    <li><a href="">Memberships</a></li>
                    <li><a href="contactUs.html">Contact</a></li>
                    <li><a href="aboutUs.html">About</a></li>
                    <li><a href="blogs.php">Blogs</a></li>
                    <li><a href="customerRegistration.php">Register</a></li>
                    <li><a href="login.php">Login</a></li>
                    
                </ul>
            </div>
            <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
       <h1>Our Memberships</h1>
    </section>
    
    <div class="container">
       
        <?php
        if(mysqli_num_rows($result)>0){
            while($row = mysqli_fetch_array($result)){ ?>
                <div class='membershipBox'>
                <div class='membershipContent'>
                    <div class='membershipDetails'>
                         <!-- Form to submit payment -->
                        <input type='hidden' value="<?php echo $row['plan_Id']?>"/>
                        <label>Membership Name</label>
                        <input type ="text" value = "<?php echo $row['membership_name']?>" readonly/>
                        <label>Features</label>
                        <textarea readonly><?php echo $row['features']?></textarea>
                        <label>Price</label>
                        <input type = 'text' value = "<?php echo $row['price']?>" readonly/>
                        <label>Benefits</label>
                        <textarea readonly><?php echo $row['benefits']?></textarea>
                        <label>Membership Duration</label>
                        <input type = 'text' value ="<?php echo $row['duration']?>" readonly/>
                    </div>
                    <!--display an image-->
                    <div class='membershipImage'>
                    <img src ='images/membershipAbout.webp' alt='Membership Images'/>
                    </div>
                </div>
                </div>
                    
    <?php }  
        }else{
            echo "<p>No membership records found</p>";
        } ?>

    </div>
    <!--Section for footer-->
    <section class="footer">
        
        <h4>About Us</h4>
        
        <p>At FitZone Fitness Club, we’re committed to transforming lives through 
            innovative fitness solutions, a <br>welcoming community, and personalized guidance.
            FitZone Fitness Club is where your fitness <br> dreams take flight—blending
             state-of-the-art equipment, a vibrant community.
        </p>
        <div class="icons">
            <i class="fa-brands fa-facebook"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-twitter"></i>
            <i class="fa-brands fa-linkedin"></i>
        </div>
        <p>Made with <i class="fa-solid fa-heart"></i> by Gamith Ranasinghe</p>


    </section>
    <!--Used for toggle menu javascript-->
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