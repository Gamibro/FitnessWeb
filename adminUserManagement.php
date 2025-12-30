<?php
session_start();
if (!isset($_SESSION['user']) || !isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    header("Location: Login.php");
    exit();
    
}
include('connection.php'); 
//sql query for selecting customers
$selectCustomer = "SELECT * FROM customer";
$customerResult = mysqli_query($conn,$selectCustomer);
if (!$customerResult) {
    die(" Customer Query failed: " . mysqli_error($conn)); 
}
//sql query for selecting staff
$selectStaff = "SELECT * FROM gymstaff WHERE staffRole <>'Manager(Admin)'";
$staffResult =mysqli_query($conn,$selectStaff);
if(!$staffResult){
    die(" Staff Query failed: ".mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Managing Users</title>
    <link rel = "stylesheet" type ="text/css" href ="navigation.css"/>
    <link rel = "stylesheet" type = "text/css" href = "adminStyle.css"/>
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
            <a href="choose.html"><img src="#" height="0"></a>
            <div class="nav-links" id="navLinks">
                <i class="fa fa-times" onclick="hideMenu()"></i>
                <ul>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="" id="active">Users</a></li>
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
        <h1>User Management</h1>
    </section>
    <div class ="box">
       <div id='title'><h1>Customer Management</h1></div>
    </div style="overflow-x:auto;">
    <table class="inquiryTable">
        <tr>
            <th>Customer Id</th>
            <th>User name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Birthday</th>
            <th>Status</th>   
            <th>Action</th>  
        </tr>
        <?php 
        if(mysqli_num_rows($customerResult)>0){
            while($row = mysqli_fetch_array($customerResult)){
                echo "<tr>
                <td>".$row['cId']."</td>
                <td>".$row['cName']."</td>
                <td>".$row['cEmail']."</td>
                <td>".$row['cGender']."</td>
                <td>".$row['cPhone']."</td>
                <td>".$row['cBirthDate']."</td>
                <td>
                <form method='POST' action='updateUserStatus.php'>
                 <input type='hidden' name='id' value='".$row['cId']."'>
                 <input type='hidden' name='type' value='customer'>
                 <select name='status'>
                  <option value='Active' ".($row['cStatus']=='Active' ? 'selected' : '').">Active</option>
                  <option value='Inactive' ".($row['cStatus']=='Inactive' ? 'selected' : '').">Inactive</option>
                 </select>
                 <td>
                  <button type='submit' name='update'>Update</button>
                  </td>
                </form>

                </td>
                </tr>";
            }
        } else { ?>
            <tr><td colspan=7>No customer records found</td></tr>
        <?php } ?> 
    </table>

    <div class ="box">
       <div id='title'><h1>Gym Staff Management</h1></div>
    </div>

    <table class="inquiryTable">
        <tr>
            <th>Staff Id</th>
            <th>User name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Birthday</th> 
            <th>Role</th>  
            <th>Status</th>
            <th>Action</th>  
        </tr>
        <?php 
        if(mysqli_num_rows($staffResult)>0){
            while($row = mysqli_fetch_array($staffResult)){
                echo "<tr>
                <td>".$row['staffId']."</td>
                <td>".$row['staffUser']."</td>
                <td>".$row['staffEmail']."</td>
                <td>".$row['Gender']."</td>
                <td>".$row['staffPhone']."</td>
                <td>".$row['staffBirth']."</td>
                <td>".$row['staffRole']."</td>
                <td>
                <form method='POST' action='updateUserStatus.php'>
                    <input type='hidden' name='id' value='".$row['staffId']."'>
                    <input type='hidden' name='type' value='staff'>
                    <select name='status'>
                        <option value='Active' ".($row['staffStatus']=='Active' ? 'selected' : '').">Active</option>
                        <option value='Inactive' ".($row['staffStatus']=='Inactive' ? 'selected' : '').">Inactive</option>
                    </select>
                    <td>
                    <button type='submit' name='update'>Update</button>
                    </td>
                </form>
                </td>
                </tr>";
            }
        } else { ?>
            <tr><td colspan=9>No staff records found</td></tr>
        <?php } ?> 
    </table>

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