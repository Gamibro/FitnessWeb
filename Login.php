<?php 
    session_start();
    include("connection.php");

    if(isset($_POST['submit'])){ //for the login button
        
        $loginEmail = $_POST['loginEmail'];
        $loginUser = $_POST['loginUser'];
        $loginPass = $_POST['loginPass'];
        $loginRole = $_POST['loginRole'];
        $validRoles = ['Manager(Admin)','Customer','Front Desk Manager','Trainer'];

        $hashedPassword = md5($loginPass);//obtaining the hashed version of user password to prevent password mismatch

        if(empty($loginEmail)|| empty($loginUser) || empty($hashedPassword) || !in_array($loginRole,$validRoles)){
            $empMsg = "Please fill all the fields"; 
            echo "<script type ='text/javascript'>alert('$empMsg');window.location = 'Login.php';</script>";
            exit();

        }
        if($loginRole == "Customer"){
            $sql = "SELECT * FROM customer WHERE cName='$loginUser' and cEmail = '$loginEmail'
            and cPassword= '$hashedPassword'"; 
        }else{
            $sql = "SELECT * FROM gymstaff WHERE staffUser='$loginUser' and staffEmail ='$loginEmail'
            and staffPassword = '$hashedPassword'"; 
        }
        $result = mysqli_query($conn,$sql);
        $row = mysqli_fetch_array($result);

        if(mysqli_num_rows($result)==1){
            $_SESSION['id'] = $row['cId'] ?? $row['staffId'];  //using if condition to add customer/staff details to a session
            $_SESSION['user'] = $row['cName'] ?? $row['staffUser'];
            $_SESSION['role'] = $row['Role']?? $row['staffRole'];
            $status = $row['cStatus']?? $row['staffStatus'];
            if($status == "Active"){
                header("Location:profile.php");
                exit();
                
            }else{
                session_destroy();
                echo "<script>alert('You are not an active member. Please contact the gym.'); 
                window.location='Login.php';</script>";
                exit();   
            }
        }else{
            $message = "Invalid username or email or password ";
            echo "<script> alert('$message');window.location ='Login.php';</script>";
            exit();
           
        }
    }
    if(isset($_POST['update'])){ //for the update button
        $loginEmail = $_POST['loginEmail'];
        $loginUser = $_POST['loginUser'];
        $loginPass = $_POST['loginPass'];
        $loginRole = $_POST['loginRole'];
        $validRoles = ['Manager(Admin)','Customer','Front Desk Manager','Trainer'];

        $hashedNewPassword = md5($loginPass);

        if(empty($loginEmail) || empty($loginUser) || empty($loginPass) || !in_array($loginRole,$validRoles)){
            echo "<script>alert('Please fill all the fields');window.location='Login.php';</script>";
            exit();
        }
    
        if($loginRole == "Customer"){
            $checkSql = "SELECT cId FROM customer WHERE cName='$loginUser' AND cEmail='$loginEmail'";
            $updateQuery = "UPDATE customer SET cPassword='$hashedNewPassword' 
            WHERE cId="; 
        } else {
            $checkSql = "SELECT staffId FROM gymstaff WHERE staffUser='$loginUser' AND staffEmail='$loginEmail'"; 
            $updateQuery = "UPDATE gymstaff SET 
            staffPassword='$hashedNewPassword' WHERE staffId =";
        }
    
        // checking if the user exists
        $checkResult = mysqli_query($conn, $checkSql);
        
        if(mysqli_num_rows($checkResult) == 1){
            $row = mysqli_fetch_array($checkResult);
            $userId = ($loginRole == "Customer") ? $row['cId'] : $row['staffId'];

            $updateQuery.="'$userId'";

            if(mysqli_query($conn, $updateQuery)){
                echo "<script>alert('Password updated successfully');window.location='Login.php';</script>";
            } else {
                die("Query is not added to the table".mysqli_error($conn));
            }
        } else {
            echo "<script>alert('User not found');window.location='Login.php';</script>";
        }
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link rel="stylesheet" type="text/css" href="Login.css"/>
    
    
    
</head>
<body>
    <div id="cTitleContainer"><h1>Login Form</h1></div>
    <div class= "cFormContainer">
        <form action="Login.php" method="post" autocomplete="off">
            <p id="inputContainer">
                <input type="email" name="loginEmail" placeholder="Enter your email" size="50" autocomplete="new-email"/>
            </p>
            <p id="inputContainer">
                <input type="text" name="loginUser" placeholder= "Enter your username" size="50" autocomplete="off"/>
            </p>
            <p id="inputContainer">
                <input type="password" name="loginPass" placeholder="Enter Current password/Update New Password" size="50" autocomplete="off"/>
            </p>
            <p>
                <select name="loginRole" id="loginRole"  style="width:425px; height:40px; font-family:Verdana, Geneva, Tahoma, sans-serif;">
                <option value="">--Your role--</option>
                <option value="Manager(Admin)">Manager(Admin)</option>
                <option value="Customer">Customer</option>
                <option value="Front Desk Manager">Front Desk Manager</option>
                <option value="Trainer">Trainer</option>
                
                
                </select>
            </p>
            <p id="submitContainer"><input type="submit" name="submit" value="Log In" /></p>
            <p id ="updateContainer"><input type="submit" name="update" value ="Update Password"></p>
            <p id="resetContainer"><input type="reset" name="reset" value="Reset"></p>
            
            <p><a href="customerRegistration.php" id="registerCustomer">Register Customer</a></p>
            <p><a href="staffRegistration.php" id="registerStaff">Register Staff Member</a></p>
            <p><a href="home.html" id="homeLink">Home Page</a></p>
            

        </form>
    </div>
    
</body>
</html>
