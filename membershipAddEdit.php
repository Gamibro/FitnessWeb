<?php
session_start();
if(!isset($_SESSION['id']) || !isset($_SESSION['role'])){
    header('Location:Login.php');
}
include('connection.php');

//intializing variables empty
$name = $features = $price = $benefits = $duration = "";
$update = false;

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM membership WHERE plan_Id = '$id'");
    $row = mysqli_fetch_array($result);


    $name = $row['membership_name'];
    $features = $row['features'];
    $price = $row['price'];
    $benefits = $row['benefits'];
    $duration = $row['duration'];
    $update = true;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['plan_Id'];
    $name = $_POST['membership_name'];
    $features = $_POST['features'];
    $price = $_POST['price'];
    $benefits = $_POST['benefits'];
    $duration = $_POST['duration'];

    if (isset($_POST['update'])) {
        $sql = "UPDATE membership SET  
        membership_name='$name', features='$features', price='$price', 
        benefits='$benefits', duration='$duration' 
        WHERE plan_Id='$id'";
    } else {
        $sql = "INSERT INTO membership (plan_Id,membership_name, features, price, benefits, duration)
         VALUES ('$id','$name', '$features', '$price', '$benefits', '$duration')";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Changes made successfully'); 
        window.location.href='adminMembership.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $update ? "Edit Membership" : "Add Membership"; ?></title> 
    <link rel ="stylesheet" type = "text/css" href = "addEdit.css"/>
    <!--determines the page title based on true or false on the update -->
    <link rel= "stylesheet" type="text/css" href="adminManage.css"/>
</head>
<body>
    <h2><?php echo $update ? "Edit Membership" : "Add Membership"; ?></h2>
    <form action = "membershipAddEdit.php" method="post">

        <?php if (!$update) { ?>  <!-- Show the id  when inserting -->
        <label for="plan_Id">Plan Id</label>
        <input type="text" name="plan_Id" placeholder="Membership ID(ex: P001,P002)" required>

        <?php } else { ?>  <!-- Hide the Id when editing -->
        <input type="hidden" name="plan_Id" value="<?php echo $id; ?>">
        <?php } ?>

        <label for="membership_name">Membership Name</label>
        <input type="text" name="membership_name" value="<?php echo $name; ?>" placeholder="Membership Name" required><br>
        
        <label for="features">Features</label>
        <textarea name="features" id="features" rows="4" value="<?php echo $name; ?>" placeholder="Membership Features" required><?php echo $features; ?></textarea><br>
    
        <label for="price">Price</label>
        <input type="text" name="price" value="<?php echo $price; ?>" placeholder="Pricing Package" required><br>
        
        <label for="benefits">Benefits</label>
        <textarea name="benefits" id="benefits" rows="4" 
        placeholder="Membership Benefits" required><?php echo $benefits; ?></textarea>

        <label for="duration">Duration</label>
        <input type="text" name="duration" value="<?php echo $duration; ?>" placeholder="Duration" required><br>
        
        <button type="submit" name="<?php echo $update ? 'update' : 'add'; ?>">
            <?php echo $update ? "Update" : "Add"; ?> Membership
        </button>  <!--determines the button based on true or false on the update -->

    </form>
   
    
</body>
</html>
