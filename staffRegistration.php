<?php 
include('connection.php'); //connecting to the fitness database
if(isset($_POST['submit'])){ //runs if the user press submit

    $staffID = $_POST['userId'];
    $staffName = $_POST['userName'];
    $email = $_POST['emailAddress'];
    $gender = $_POST['gender'];
    $staffPassword = $_POST['userPassword'];
    $staffPhone = $_POST['userPhone'];
    $staffBirth = $_POST['userBirth'];
    $staffStatus = isset($_POST['staffStatus'])? $_POST['staffStatus']: 'Active'; 
    $staffRole = $_POST['role'];

    $hashedPassword = md5($staffPassword);//using hash passwords for security
    $validRoles = ["Manager(Admin)","Trainer","Front Desk Manager"]; //array storage
    if(!in_array($staffRole,$validRoles)){
        echo "<script type=text/javascript>alert('No role selected.Please Try Again');
        window.location = 'staffRegistration.php';</script>";
        exit();    
    }
    $sql = "INSERT INTO 
    gymstaff(staffId,staffUser,staffEmail,Gender,staffPassword,staffPhone,staffBirth,staffRole,staffStatus)
    VALUES('$staffID','$staffName','$email','$gender','$hashedPassword','$staffPhone','$staffBirth',
    '$staffRole','$staffStatus')";

    $result = mysqli_query($conn,$sql);

        if(!$result){
            die("Query is not added to the table".mysqli_error($conn));
        }else{
            echo "<script type='text/javascript'>
            alert('User registered successfully');
            window.location = 'Login.php'; 
            </script>";
        }
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Registration</title>
    <link rel=stylesheet type="text/css" href="staffRegistration.css">
    <script src="registration.js"></script>
</head>
<body>
    <div id="titleContainer"><h1>Staff Registration Form</h1></div>
    <div class="formContainer">
        <form action="staffRegistration.php" method="post" name="registrationForm" onsubmit="return validations()" autocomplete="off">

            <input type="hidden" name="userId" />

           
            <p id="labelContainer"><label for="userName">Name</label>
            <span id="inputContainer"><input type="text" name="userName" placeholder="Your username" size="50" autocomplete="off"/></span></p>

            
            <p id="labelContainer"><label for="emailAddress">Email Address</label>
            <span id="inputContainer"><input type="text" name="emailAddress" placeholder="Your Email" size="50" autocomplete="off"/></span></p>

          
            <p id="labelContainer"><label for="userPassword">Password</label>
            <span id= "inputContainer"><input type="password" name="userPassword" placeholder="Your Password" size="50" autocomplete="off"/></span></p>

            <p id="labelContainer"><label for="gender">Gender</label>
            <span id="radioButtonContainer">
            <input type="radio" name="gender" value="Male">
            <label for="gender"> Male</label>
            <input type="radio" name="gender" value="Female">
            <label for="gender">Female</label></span></p>

            <p id="labelContainer"><label for="userPhone">Phone number</label>
            <span id= "inputContainer"><input type="text" name="userPhone" placeholder="Your phone details" size="50" autocomplete="new-number"/></span></p>

            <p id="labelContainer"><label for="userBirth">Date of Birth</label>
            <span id= "inputContainer"><input type="date" name="userBirth" placeholder="Your Birthdate" size="50" autocomplete="new-number"/></span></p>

            <p id="labelContainer"><label for="role">Gym Roles</label>
            <span id="inputContainer">
                <select name="role" id="role">
                <option value="">--Choose your gym staff role--</option>
                <option value="Manager(Admin)">Manager(Admin)</option>
                <option value="Front Desk Manager">Front Desk Manager</option>
                <option value="Trainer">Trainer</option>
            </span>
            </select></p>
            
            <p id="submitContainer"><input type="submit" name="submit" value="Register"/></p>
            <p id="resetContainer"><input type="reset" name="reset" value="Reset"/></p>
            <p id="loginContainer"><a href="Login.php">Back to Login</a></p>
        </form>
    </div>
    
</body>
</html>