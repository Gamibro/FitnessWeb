<?php 
include('connection.php');
$sql = "SELECT t.trainer_Id, t.trainer_Type, t.speciality, t.trainer_name, s.staffPhone, s.staffEmail,
        s.staffStatus
        FROM trainer t 
        JOIN gymstaff s ON t.staffId = s.staffId
        WHERE s.staffStatus ='Active'
        ORDER BY trainer_Id ASC"; //select non-retired gym staff trainers
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coaches</title>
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
       <h1>Meet Our Coaches</h1>
       <p>Scroll down to get to know them, discover their specialties, and see how they support you every step of the way!</p>
      
    </section>   
    <div class="container">
    <?php 
    if(mysqli_num_rows($result)>0){
        while($row = mysqli_fetch_array($result))
        { ?>
        <div class='trainerBox'>
            <div class='trainerContent'>
                <div class='trainerDetails'>
    
                <input type='hidden' name='id' value="<?php echo ($row['trainer_Id']);?>" readonly/>
                        
                <label for='trainer_name'>Trainer Name</label>
                <input type = 'text' name='trainer_name' value ="<?php echo ($row['trainer_name']);?>" readonly/>
                        
                <label for = 'trainer_type'>Trainer Type</label>
                <input type='text' name= 'trainer_type' value ="<?php echo ($row['trainer_Type']);?>"readonly/>
                        
                <label for = 'trainer_type'>Email</label>
                <input type='text' name= 'trainer_email' value ="<?php echo ($row['staffEmail']);?>" readonly/>
                        
                <label for ='speciality'>Qualifications</label>
                <textarea name='speciality' readonly><?php echo ($row['speciality']);?></textarea>
                        
                <label for ='contact'>Contact</label>
                <input type = 'text' name='contact' value ="<?php echo($row['staffPhone']);?>" readonly/>
                </div> 

                <div class='trainerImage'>
                <img src ='images/trainer.jpg'/>
                </div> 
            </div>
        </div>     
            
    <?php  }
}?>

    

  
    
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

