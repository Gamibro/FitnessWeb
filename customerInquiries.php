<?php 
session_start();
include('connection.php');
if (!isset($_SESSION['user']) || !isset($_SESSION['id']) || !isset($_SESSION['role'])) { //checks whether the user is logged in 
    header("Location: Login.php");
    
}
$customerId = $_SESSION['id'];
if(isset($_POST['send'])){ //if user selects the send button
    $queryName = $_POST['inquiryName'];
    $queryMessage =$_POST['message'];
    $queryType = $_POST['messageType'];
    $response = isset($_POST['response'])? $_POST['response']:""; //provides a null value to the response as default
 
    

    $sql = "INSERT INTO query(cId,query_Name,message,message_Type,response)
    VALUES('$customerId','$queryName','$queryMessage','$queryType','$response')";
    $result = mysqli_query($conn,$sql);
    
}
$message_Type = [];
$results = mysqli_query($conn,"SHOW COLUMNS FROM query LIKE 'message_Type'");
$row = mysqli_fetch_array($results);
if($row){
    preg_match("/^enum\((.*)\)$/",$row['Type'],$matches); 
    if(isset($matches[1])){
        $enumValues = explode(",",str_replace("'","",$matches[1]));
        $message_Type = $enumValues;

    }
    
}
if(isset($_POST['search'])){
    $searchType = $_POST['searchMessageType'];
    $query = "SELECT * FROM query WHERE message_Type LIKE '%$searchType%' and cId ='$customerId'";
   
}else{
    $query = "SELECT *FROM query WHERE cId = '$customerId'";

}
$queryResult = mysqli_query($conn,$query);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Queries</title>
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
    <section class="sub-header">
        <nav>
            <a href="choose.html"><img src="#" height="0"></a>
            <div class="nav-links" id="navLinks">
                <i class="fa fa-times" onclick="hideMenu()"></i>
                <ul>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="membership.php">Membership</a></li>
                    <li><a href="classes.php">Classes</a></li>
                    <li><a href="" id="active">Inquiries</a></li>
                    <li><a href="logout.php">Logout</a></li>
                    
                </ul>
            </div>
            <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
        <h1>Submission Inquiries</h1>
    </section>

    <div class="container">
        <div class="contactPic"><img src="images\inquiry.jpg"></div>
        <div class="inquiry">
            <h3>State Your Inquiry!</h3>
            <form action="customerInquiries.php" method="post" onsubmit="return sendConfirmation()">
                <div class = "formGroup">
                    <label for="customerId">Customer Identity</label>
                    <input type="text" name="customerId" value="<?php echo $customerId;?>" readonly/>

                </div>
                <div class= "formGroup">
                    <label for="inquriyName">Query Name</label>
                    <input type="text" name="inquiryName" required/>
                </div>
                <div class="formGroup">
                    <label for="message">Message</label>
                    <textarea name="message" id="message" rows="3" cols="30" required></textarea>
                </div>

                <div class="formGroup">
                    <label for="messageType">Message Type</label></p>
                    <select name="messageType" id="messageType" required>
                    <option value="">Select Message Type</option>
                    <?php
                    
                    foreach($message_Type as $type){
                     echo"<option value='$type'>$type</option>";
                    }
                    ?>
                    </select>
                    

                </div>
                <input type="submit" name="send" value="Send"/>
            </form>
        </div>
    </div>
   
    
    <div class = "searchBlog">
        <h1>Inquiry history</h1>
        <div class= "searchContainer">
            <form action ="customerInquiries.php" method ="post">
            <input type="text" name="searchMessageType" placeholder="Request,Inquiry,Complaint"/>
            <button name="search">Search</button>
            </form>
        </div>
    </div>

    <div class = "tablePosition">
        <table class="inquiryTable">
            <tr>
                <th>Title</th>
                <th>Message</th>
                <th>Message Type</th>
                <th>Response</th>
            </tr>
            <?php 
            if(mysqli_num_rows($queryResult)>0){
                while($row=mysqli_fetch_array($queryResult)){
                    echo "<tr>
                    <td>".$row['query_Name']."</td>
                    <td>".$row['message']."</td>
                    <td>".$row['message_Type']."</td>
                    <td>".$row['response']."</td>
                    </tr>";
                }
            }
            else{
                echo "<tr><td colspan=4>No records found</td></tr>";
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
