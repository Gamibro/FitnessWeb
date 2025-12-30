<?php 
session_start();
include("connection.php");
if (!isset($_SESSION['user']) || !isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    header("Location: Login.php");
    
}
$userId = $_SESSION['id'];
$classId =isset($_SESSION['class_Id'])?$_SESSION['class_Id']:'';
$trainerId =isset($_SESSION['trainer_Id'])?$_SESSION['trainer_Id']:'';
$trainerName = isset($_SESSION['trainer_name'])?$_SESSION['trainer_name']: '';
$className= isset($_SESSION['class_Name'])?$_SESSION['class_Name']:'';

if(isset($_POST['enroll'])){  //if the customer selects enroll button in the classes.php
    $_SESSION['trainer_name'] = $_POST['trainer_name'];
    $_SESSION['class_Name'] = $_POST['class_Name'];
    $_SESSION['class_Id'] = $_POST['class_Id'];
    $_SESSION['trainer_Id'] = $_POST['trainer_Id'];


    $classId = $_SESSION['class_Id'];
    $trainerId = $_SESSION['trainer_Id'];
    $trainerName = $_SESSION['trainer_name'];
    $className = $_SESSION['class_Name'];
  
    
}
if(isset($_POST['book'])){  //if the user selects book button
    $bookingDate = $_POST['booking_Date'];
   
    $checkQuery = "SELECT Status FROM booking
    WHERE class_Id = '$classId' AND book_Date = '$bookingDate' 
    AND Status = 'Cancelled' LIMIT 1"; //checks if the staff member has already cancelled a certain class 

    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('This class is cancelled for the selected date.');</script>";
    } else {
        //runs if the specific class is not cancelled 
        $sql = "INSERT INTO booking(cId,class_Id,trainer_Id,book_Date,Status) 
        VALUES('$userId','$classId','$trainerId','$bookingDate','Pending')";
        $result = mysqli_query($conn,$sql); 
        if($result){
            echo "<script>alert('Booking successful');</script>";
        }else{
            echo "<script>alert('Something went wrong');</script>";
        }

    }
}

if(!empty($classId) && !empty($trainerId)){ //checks if the class id or the trainer id is empty
    $selectQuery = "SELECT c.class_Name, t.trainer_Name, b.book_Date,b.Status,b.book_Id,c.class_Price
    FROM booking b
    JOIN class c ON b.class_Id = c.class_Id
    JOIN trainer t ON b.trainer_Id = t.trainer_Id
    WHERE b.cId = '$userId'";

    $selectResult = mysqli_query($conn,$selectQuery);
}
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking</title>
    <link rel ="stylesheet" type ="text/css" href="booking.css"/>
</head>
<body>

    <div class="booking">
        <h3>Booking Details</h3>
        <form action="booking.php" method="post" onsubmit="return sendConfirmation()">
            <input type="hidden" name="booking_Id"/>
            <div class = "formGroup">
                <label for="customerId">Customer Id</label>
                <input type="text" name="customerId" value="<?php echo $userId;?>" readonly/>

            </div>
               
            <div class= "formGroup">
                <label for="className">Class name</label>
                <input type="text" name="className" value="<?php echo $className;?>" readonly/>
            </div>

            <div class="formGroup">
                <label for="trainerName">Trainer Name</label>
                <input type="text" name = "trainerName"  value= "<?php echo $trainerName;?>" readonly/>

            </div>
                
            <div class="formGroup">
                <label for="booking_Date">Booking Date</label>
                <input type="date" name="booking_Date" required/>

            </div>
                
                
                <input type="submit" name="book" value="Book Now"/>
        </form>
    </div>
        
        <div class = "tablePosition">
            <h1>Customer Booking history</h1>
            <table class="bookingTable">
                <tr>
                <th>Class Name</th>
                <th>Price</th>
                <th>Booking date</th>
                <th>Status</th>
                
            </tr>
            <?php 
             if(mysqli_num_rows($selectResult)>0){
                 while($row=mysqli_fetch_array($selectResult)){
                     echo "<tr>
                     <td>".$row['class_Name']."</td>
                     <td>".$row['class_Price']."</td>
                     <td>".$row['book_Date']."</td>
                     <td>".$row['Status']."</td>
                     </tr>";
                 }
                
             }
             else{
                 echo "<tr><td colspan=6>No records found</td></tr>";
             }
            
            ?>
        </table>
        </div>
        <script>
            function sendConfirmation(){
                return confirm("Are you sure you want to book a class");
            }
        </script>
    
</body>
</html>