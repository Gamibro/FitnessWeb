<?php 
session_start();
include('connection.php');
if (!isset($_SESSION['user']) || !isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    header("Location: Login.php");
    
}
$role=$_SESSION['role'];

if(isset($_POST['send'])){
    $queryId = $_POST['queryId'];
    $customerId = $_POST['customerId'];
    $queryName = $_POST['queryName'];
    $response = $_POST['response'];
 
    $sql = "UPDATE query SET response ='$response' WHERE query_Id='$queryId' and cId = '$customerId'";
 
    $result = mysqli_query($conn,$sql);
    if($result && mysqli_affected_rows($conn)>0){
        echo "<script>alert('Response sent to customer');</script>";
    }else{
        echo "<script>alert('Response not sent check the query/customer Id');</script>";
    }
    
}

if(isset($_POST['search'])){
    $searchType = $_POST['searchMessageType'];
    $query = "SELECT * FROM query WHERE message_Type LIKE '%$searchType%'";
   
}else{
    $query = "SELECT *FROM query";

}
$queryResult = mysqli_query($conn,$query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Response Queries</title>
    <link rel="stylesheet" type="text/css" href= "customerInquiries.css"/>
    <link rel="stylesheet" type="text/css" href ="navigation.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,
    100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,
    700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>
<body>
    <?php  if($role == 'Manager(Admin)'){ //checks whether the role is a manager(admin)?> 
        <section class="sub-header">
        <nav>
            <a href="choose.html"><img src="#" height="0"></a>
            <div class="nav-links" id="navLinks">
                <i class="fa fa-times" onclick="hideMenu()"></i>
                <ul>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="adminUserManagement.php">Users</a></li>
                    <li><a href= "adminMembership.php">Membership</a></li>
                    <li><a href ="adminTrainer.php">Trainers</a></li>
                    <li><a href="adminClasses.php">Classes</a></li>
                    <li><a href = "" id="active">Inquiries</a></li>
                    <li><a href= "adminBlog.php">Blogs</a></li>
                    <li><a href= "Logout.php">Logout</a></li>
                </ul>
            </div>
            <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
        <h1>Response Queries</h1>
     </section>
       
    <?php }
    else {?> <!--if the role is front end manager or trainer --> 
    <section class="sub-header">
        <nav>
            <a href="choose.html"><img src="#" height="0"></a>
            <div class="nav-links" id="navLinks">
                <i class="fa fa-times" onclick="hideMenu()"></i>
                <ul>

                    <li><a href="profile.php">Profile</a></li>
                    <li><a href ="trainer.php">Trainer Profiles</a></li>
                    <li><a href ="classes.php">Class Lists</a></li>
                    <li><a href="viewAppointments.php">View Booking</a></li>
                    <li><a href = "" id="active">Inquiries</a></li>
                    <li><a href= "Logout.php">Logout</a></li>
                 </ul>
            </div>
            <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
        <h1>Response Queries</h1>
    </section>
    <?php }?>
    <div class="container">
    <div class="contactPic"><img src="images\response.jpg"></div>
        <div class="inquiry">
            
            <h3>State your response</h3>
            <form action="responseInquiries.php" method="post" onsubmit="return sendConfirmation()">
                <div class = "formGroup">
                    <label for="queryId">Query Identity</label>
                    <input type="text" name="queryId"/>
                </div>
               
                <div class = "formGroup">
                    <label for="customerId">Send to Customer</label>
                    <input type="text" name="customerId"/>

                </div>
               
                <div class= "formGroup">
                    <label for="queryName">Query Name</label>
                    <input type="text" name="queryName" required/>
                </div>

                    
                <div class="formGroup">
                    <label for="response">Response</label>
                    <textarea name="response" id="response" placeholder="State your response" 
                    rows="3" cols="30"></textarea>

                </div>
                
                <input type="submit" name="send" value="Send"/>
            </form>
        </div>
    </div>
   
    <h1 style="color:black; font-family:Verdana, Geneva, Tahoma, sans-serif;text-align:center">Inquiry history</h1>
    <div class = "searchBlog">
            <div class= "searchContainer">
                <form action ="responseInquiries.php" method ="post">
                <input type="text" name="searchMessageType" placeholder="Request,Inquiry,Complaint"/>
                <button name="search">Search</button>
                </form>
            </div>


        <div class = "tablePosition">
            <table class="inquiryTable">
                <tr>
                
                <th>Query Identity</th>
                <th>Title</th>
                <th>Sent Customer</th>
                <th>Message</th>
                <th>Message Type</th>
                <th>Response</th>
                
            </tr>
            <?php 
            if(mysqli_num_rows($queryResult)>0){
                while($row=mysqli_fetch_array($queryResult)){
                    echo "<tr>
                    <td>".$row['query_Id']."</td>
                    <td>".$row['query_Name']."</td>
                    <td>".$row['cId']."</td>
                    <td>".$row['message']."</td>
                    <td>".$row['message_Type']."</td>
                    <td>".$row['response']."</td>
                    </tr>";
                }
                
            }
            else{
                echo "<tr><td colspan=5>No records found</td></tr>";
            }
            
            ?>    
        </table>
        </div>

    <script>
        function sendConfirmation(){
             return confirm("Send this inquiry?");
        }
    </script>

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
