<?php  
if(isset($_POST['submit'])) {          
    include('connection.php');     
    $memberid = $_POST['userId'];     
    $member = $_POST['userName'];     
    $email = $_POST['emailAddress'];     
    $gender = $_POST['gender'];     
    $password = $_POST['userPassword'];     
    $phone = $_POST['userPhone'];     
    $birthDate = $_POST['userBirthDate'];     
    $status = isset($_POST['status']) ? $_POST['status'] : "Active";     
    $role = isset($_POST['role']) ? $_POST['role'] : "Customer";
    
    //hashing passwords using md5 for security 
    $hashedPassword = md5($password); 

    $sql = "INSERT INTO customer (cId,cName,cEmail,cGender,cPassword,cPhone,cBirthDate,Role,cStatus)  
            VALUES ('$memberid','$member','$email','$gender','$hashedPassword','$phone',
            '$birthDate','$role','$status')";           

    $result = mysqli_query($conn, $sql);
            

    if (!$result) {             
        die("Query is not added to the table".mysqli_error($conn));         
    } else {             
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
    <title>Customer Registration</title>
    <link rel ="stylesheet" type="text/css" href="customerRegistration.css"/>

    <script src="registration.js" defer></script>
</head>
<body>
    <div id="titleContainer"><h1>Customer Registration Form</h1></div>
    <div class="formContainer">
        <form action="customerRegistration.php" method="post" name="registrationForm" onsubmit="return validations()" autocomplete="off">
            <input type="hidden" name="id" />
            <p id="labelContainer"><label for="userName">Name</label></p>
            <p id="inputContainer"><input type="text" name="userName" placeholder="Your username" size="50" autocomplete="off"/></p>

            <p id="labelContainer"><label for="emailAddress">Email Address</label></p>
            <p id="inputContainer"><input type="text" name="emailAddress" placeholder="Your Email" size="50" autocomplete="off"/></p>

            <p id="labelContainer"><label for="userPassword">Password</label></p>
            <p id="inputContainer"><input type="password" name="userPassword" placeholder="Your Password" size="50" autocomplete="off"/></p>

            <p id="labelContainer"><label for="gender">Gender</label></p>
            <p id="radioButtonContainer">
            <input type="radio" name="gender" value="Male">
            <label for="gender"> Male</label>
            <input type="radio" name="gender" value="Female">
            <label for="gender">Female</label></p>

            <p id="labelContainer"><label for="userPhone">Phone number</label></p>
            <p id="inputContainer"><input type="text" name="userPhone" placeholder="Your phone details" size="50" autocomplete="new-number"/></p>

            <p id="labelContainer"><label for="userBirthDate">BirthDate</label></p>
            <p id ="inputContainer"><input type="date" name="userBirthDate" placeholder="Give your birth date" required/></p>

            <p id="submitContainer"><input type="submit" name="submit" value="Register"></p>

            <p id="resetContainer"><input type="reset" name="reset" value="Reset"></p>
            <p id="loginContainer"><a href="Login.php">Back to Login</a></p>

            
            
        </form>
    </div>
</body>
</html>