<?php
session_start();
if (!isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    header("Location: Login.php");
    
}
include('connection.php');

//intializing variables empty
$name = $trainerType = $speciality = $staffId = "";
$update = false;

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM trainer WHERE trainer_Id = '$id'");
    $row = mysqli_fetch_array($result);


    $name = $row['trainer_name'];
    $trainerType = $row['trainer_Type'];
    $speciality = $row['speciality'];
    $staffId = $row['staffId'];
   
    $update = true;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['trainer_Id'];
    $name = $_POST['trainer_name'];
    $trainerType = $_POST['trainer_Type'];
    $speciality = $_POST['speciality'];
    $staffId = $_POST['staffId']??'';

    if (isset($_POST['update'])) {
        $sql = "UPDATE trainer SET  
        trainer_name='$name', trainer_Type='$trainerType', speciality='$speciality'
        WHERE trainer_Id='$id'";
    } else {
        $sql = "INSERT INTO trainer (trainer_Id,trainer_name,trainer_Type,speciality,
        staffId)
         VALUES ('$id','$name', '$trainerType', '$speciality', '$staffId')";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Changes made successfully'); 
         window.location='adminTrainer.php';</script>";
        
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $update ? "Edit Trainers" : "Add Trainers"; ?></title> 
    <link rel = "stylesheet" type = "text/css" href = "addEdit.css"/>
    <!--determines the page title based on true or false on the update -->
</head>
<body>
    <h2><?php echo $update ? "Edit Trainer" : "Add Trainer"; ?></h2>
    <form action = "trainerAddEdit.php" method="post">

        <?php if (!$update) { ?>  <!-- Show the id  when inserting -->
        <label for = "trainer_Id">Trainer Id</label>
        <input type="text" name="trainer_Id" placeholder="Trainer ID(T001,T002 etc)" required>

        <label for="staffId">Staff Id</label>
        <select name="staffId" required>
            <option value="">Select a Staff Member</option>
            <?php
            // Fetch staffId from the gymstaff table
            $staffQuery = mysqli_query($conn, "SELECT staffId FROM gymstaff");
            while ($staff = mysqli_fetch_array($staffQuery)) {
                $selected = ($staff['staffId'] == $staffId) ? "selected" : "";
                echo "<option value='{$staff['staffId']}' $selected>{$staff['staffId']}</option>";
            }
            ?>
        </select><br>

        <?php } else { ?>  <!-- Hide the Id when editing -->
        <input type="hidden" name="trainer_Id" value="<?php echo $id; ?>">
        <?php } ?>

        

        <label for="trainer_name">Trainer Name</label>
        <input type="text" name="trainer_name" value="<?php echo $name; ?>" placeholder="Enter trainer name" required><br>
        
        <label for="trainer_Type">Trainer Type</label>
        <select name="trainer_Type" id="trainer_Type" required>
        <option value="">Select Trainer Type</option>
        <option value="Personal Trainer" <?php if($trainerType == "Personal Trainer") echo "selected"; ?>>Personal Trainer</option>
        <option value="Group Trainer" <?php if($trainerType == "Group Trainer") echo "selected"; ?>>Group Trainer</option>
        <option value="Body Building Trainer" <?php if($trainerType == "Body Building Trainer") echo "selected"; ?>>Body Building Trainer</option>
        <option value="Cardio Trainer" <?php if($trainerType == "Cardio Trainer") echo "selected"; ?>>Cardio Trainer</option>
        </select><br>
        
        <label for="speciality">Speciality</label>
        <textarea name="speciality" id="speciality" rows="4" 
        placeholder="Enter Speciality of the trainer"><?php echo $speciality; ?></textarea><br>
        
        <button type="submit" name="<?php echo $update ? 'update' : 'add'; ?>">
            <?php echo $update ? "Update" : "Add"; ?> Trainer
        </button>  <!--determines the button based on true or false on the update -->

    </form>
    
    
</body>
</html>
