<?php
include('connection.php');

if(isset($_POST['submit'])){  // if the user clicks submit button
    $searchCategory = $_POST['blogCategory'];
    $sql = "SELECT * FROM blog WHERE category LIKE '%$searchCategory%'"; //% entered for partial matching
}else{
    $sql = "SELECT * FROM blog";
}
$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
    <link rel = "stylesheet" type="text/css" href = "home.css"/>
    <link rel = "stylesheet" type ="text/css" href = "blogs.css"/>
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
            <a href="home.html"><img src="images/fitzoneLogo.jpg"></a>
            <div class="nav-links" id="navLinks">
                <i class="fa fa-times" onclick="hideMenu()"></i>
                <ul>
                    <li><a href="home.html">Home</a></li>
                    <li><a href="servicesAndRoles.html">Services</a></li>
                    <li><a href="facilities.html">Facilities</a></li>
                    <li><a href="membershipDisplay.php">Memberships</a></li>
                    <li><a href="contactUs.html">Contact</a></li>
                    <li><a href="aboutUs.html">About</a></li>
                    <li><a href="">Blogs</a></li>
                    <li><a href="customerRegistration.php">Register</a></li>
                    <li><a href="login.php">Login</a></li>
                    
                </ul>
            </div>
            <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
       <h1>FitZone Blog</h1>
    </section>

    <div class = "searchBlog">
    <div class= "searchContainer">
        <form action ="blogs.php" method ="post">
        <input type="text" name="blogCategory" placeholder="Workout routines, Healthy recipes, Meal plans, and Success stories"/>
        <button  type="submit" name= "submit">Search</button>
        </form>
    </div>

    </div>
    <div class = "tablePosition">
        <table class="blogTable">
            <tr>
          
            <th>Blog Title</th>
            <th>Blog Content</th>
            <th>Category</th>
            <th>Date</th>
            </tr> 
            <?php 
            if(mysqli_num_rows($result)>0){

                while($row = mysqli_fetch_array($result)){
                    echo "<tr>
                        <td>".$row['title']."</td>
                        <td>".$row['content']."</td>
                        <td>".$row['category']."</td>
                        <td>".$row['date']."</td>
                        </tr>";
                        
                    }
            }else{
                echo "<tr><td colspan='4'>No results found</td></tr>";
            }
            ?>
        </table>
    </div>
    
    
    <!--Section for footer-->
    <section class="footer">
        
        <h4>About Us</h4>
        
        <p>At FitZone Fitness Club, we’re committed to transforming lives through 
            innovative fitness solutions,<br> a welcoming community, and personalized guidance.
            FitZone Fitness Club is where your <br>fitness dreams take flight—blending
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


