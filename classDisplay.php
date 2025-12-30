<?php 

include('connection.php');
$sql = "SELECT c.class_Id,t.trainer_name,t.trainer_Id,c.class_Name,c.class_Price,
c.class_Description,c.day_of_class,c.startTime,c.endTime 
FROM trainer t,class c 
WHERE c.trainer_Id = t.trainer_Id"; //select information if both foreign key and the primary key of trainer id match
$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Classes</title>
    <link rel = "stylesheet" type="text/css" href = "home.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,
    100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,
    700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">


</head>
<body>
    <section class="sub-sub-header">
       <h1>FitZone's Classes</h1>
       <p>Unleash your potential with our dynamic range of fitness classes, tailored just for YOU!</p>
    </section>
    <section class="cardContainer">
    <?php if(mysqli_num_rows($result)>=1){
        while($row = mysqli_fetch_array($result)){ ?>
            <div class="card">
                <!-- <img src="" alt=""> -->
                <div class="card-Content">
                    <h3><?php echo $row['class_Name']?></h3>
                    <p><strong>TRAINER: </strong><?php echo $row['trainer_name'];?></p>
                    <p><strong>PRICE: </strong><?php echo $row['class_Price'];?></p>
                    <p><strong>ABOUT: </strong><?php echo $row['class_Description'];?></p>
                    <p><strong>SCHEDULED DAY : </strong> <?php echo $row['day_of_class'];?></p>
                    <p><strong>START TIME : </strong><?php echo $row['startTime'];?></p>
                    <p><strong>END TIME :</strong><?php echo $row['endTime'];?></p>
                    <a href="Login.php" class="hero-btn red-btn">JOIN</a>
                    
                </div>
            </div>
        <?php }
        }?>
    </section>

  
    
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
