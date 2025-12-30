<?php 
session_start();
if(!isset($_SESSION['id']) || !isset($_SESSION['user'])|| !isset($_SESSION['role'])){
    header("Location:Login.php");
}

include('connection.php');

$userID = $_SESSION['id'];
$planId = isset($_SESSION['plan_Id']) ? $_SESSION['plan_Id'] : ''; //gets planId if exists in session

if(isset($_POST['payNow'])){
   
    $_SESSION['membership_name'] = $_POST['membership_name']; //store values in sessions
    $_SESSION['plan_Id'] = $_POST['plan_Id']; 
    $planId = $_SESSION['plan_Id']; 
    
}


if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['submit'])){
    
    $membership = $_SESSION['membership_name'];
    $amount = $_POST['amount'];
    $dateOfPayment = $_POST['payDate'];
    $status = "Paid";

    $sql = "INSERT INTO payment(plan_Id,cId,Amount,Date,Status)
    VALUES('$planId','$userID','$amount','$dateOfPayment','$status')";
    $result = mysqli_query($conn,$sql);
    if($result){
        echo "<script>alert('Payment is made successful');</script>";
    }else{
        echo"<script>alert('Payment failed.Please try again');</script>";
    }
}
    //Gets the payment history only if the planId is set
    if(!empty($planId)) {
        $query = "SELECT * FROM payment WHERE cId='$userID' AND plan_Id='$planId'";
        $selectResult = mysqli_query($conn, $query);
    } else {
    $selectResult = false; 
    }
   

    $selectResult = mysqli_query($conn,$query);
    


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership Payments</title>
    <link rel="stylesheet" type = "text/css" href="membershipPayment.css"/>
</head>
<body>
    
    <div class="flip-box">
        <div class="flip-box-inner">
        <div class="flip-box-front">
            <h1>Payment Details</h1>
            <form action="membershipPayment.php" method="post" onsubmit="return confirmPayment()">
                <p><label for="membership">Membership Name</label>
                <input type="text" name="membership" value="<?php echo $_SESSION['membership_name'];?>" readonly/></p>

                <p><label for="customerid">Customer Identity</label>
                <input type="text" name="customerid" value="<?php echo $userID;?>" readonly/></p>

             

                <p><label for="amount">Amount</label>
                <input type="number" name="amount" required placeholder="Numbers only"/></p>

                <p><label for="payDate">Date of Payment</label>
                <input type="date" name="payDate" required/></p>

                <input type="hidden" name="status"/>



                <input type="submit" name="submit" value="Pay">

            </form>
                
            </div>
        </div>
    </div>
    <h2 style= "font-size:18px;color:black;font-family:'Poppins',sans-seriff;text-align:center;">
        <?php echo $_SESSION['membership_name']." Payment History";?>
    </h2>

    <div class = "tablePosition">
    <table class="membershipTable">
        <tr>
            <th>Amount</th>
            <th>Paid date</th>
            <th>Status</th>
        </tr>
        <?php 
        if(mysqli_num_rows($selectResult)>=1){
            while($row=mysqli_fetch_array($selectResult)){
                echo"<tr> 
                <td>".$row['Amount']."</td>
                <td>".$row['Date']."</td>
                <td>".$row['Status']."</td>
                </tr>";
    
            }
        }else{
            echo "<tr><td colspan =5>No records found</td>";
        }
        ?>
    </table>
    </div>        
    <script>
        function confirmPayment() {
            return confirm("Are you sure you want to make this payment?");
        }
    </script>
</body>
</html>