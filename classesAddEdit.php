<?php
session_start();
if(!isset($_SESSION['id']) || !isset($_SESSION['role'])){
    header('Location:Login.php');
    exit();
}

include('connection.php');

//intializing variables empty
$name = $description = $trainerId = $price = $day = $start = $end = "";
$update = false;

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM class WHERE class_Id = '$id'");
    if($row = mysqli_fetch_array($result)){
        $name = $row['class_Name'];
        $trainerId = $row['trainer_Id'];
        $description = $row['class_Description'];
        $price = $row['class_Price'];
        $day = $row['day_of_class'];
        $start = $row['startTime'];
        $end = $row['endTime'];

        $update = true;
    }


    
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = trim($_POST['class_Id']);
    $name = trim($_POST['class_Name']);
    $description = trim($_POST['class_Description']);
    $price = trim($_POST['class_Price']);
    $trainerId = trim($_POST['trainer_Id']);
    $day = trim($_POST['day_of_class']);
    $start = trim($_POST['startTime']);
    $end = trim($_POST['endTime']);

    $trainerCheck = mysqli_query($conn, "SELECT * FROM trainer WHERE trainer_Id = '$trainerId'");
    if (mysqli_num_rows($trainerCheck) == 0) {
        echo "<script>alert('The selected trainer does not exist.');</script>";
        exit(); // Stop further execution
    }
    
    if (isset($_POST['update'])) {
        $sql = "UPDATE class SET  
        class_Name='$name', class_Description='$description', class_Price='$price', 
        trainer_Id='$trainerId', day_of_class='$day', startTime='$start', endTime='$end' 
        WHERE class_Id='$id'";
    } else {
        $sql = "INSERT INTO class (class_Id,class_Name,class_Description,trainer_Id,
        class_Price, day_of_class, startTime,endTime)
        VALUES ('$id','$name', '$description', '$trainerId', '$price', '$day','$start','$end')";
    }
    $query = mysqli_query($conn,$sql);
    if ($query) {
        echo "<script>alert('Changes made successfully'); 
         window.location.href='adminClasses.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $update ? "Edit Classes" : "Add Classes"; ?></title> 
    <link rel ="stylesheet" type = "text/css" href = "addEdit.css"/>
    
</head>
<body>
    <h2><?php echo $update ? "Edit Classes" : "Add Classes"; ?></h2>
    <form action = "classesAddEdit.php" method="post">

        <?php if (!$update) { ?>  <!-- Show the id  when inserting -->
        <label for="class_Id">Class Id</label>
        <input type="text" name="class_Id" placeholder="Class Identity(Class01,Class02 etc)" required>

        <?php } else { ?>  <!-- Hide the Id when editing -->
        <input type="hidden" name="class_Id" value="<?php echo $id; ?>">
        <?php } ?>
        <label for="class_Name">Class Name</label>
        <input type="text" name="class_Name" value="<?php echo $name; ?>" placeholder="Name of class" required><br>
        
        <label for="class_Description">Class Description</label>
        <textarea name="class_Description" id="class_Description" placeholder="Description of class"><?php echo $description;?></textarea><br>
       
        <label for="trainer_Id">Trainer Id</label>
        <select name="trainer_Id" id="trainer_Id" required>
            <option value="">Select a Trainer</option>
            <?php
            $trainerQuery = mysqli_query($conn, "SELECT trainer_Id FROM trainer");
            while ($trainer = mysqli_fetch_array($trainerQuery)) {

                $selected = ($trainer['trainer_Id'] == $trainerId) ? "selected" : "";
                echo "<option value='{$trainer['trainer_Id']}' $selected>{$trainer['trainer_Id']}</option>";
            }
            ?>
        </select><br>
        
        <label for="class_Price">Class Price</label>
        <input type="text" name="class_Price" value="<?php echo $price; ?>" placeholder="Entrance Price(Rs.)" required><br>
        
        <label for="day_of_class">Day of Class</label>
        <input type="text" name="day_of_class" value="<?php echo $day; ?>" placeholder="Day(Sunday,Monday,Tuesday etc)" required><br>
        
        <label for="startTime">Start Time</label>
        <input type="time" name="startTime" value="<?php echo $start; ?>" placeholder="Class Start time" required><br>
        
        <label for="endTime">End Time</label>
        <input type="time" name="endTime" value="<?php echo $end; ?>" placeholder="Class End time" required><br>

        <button type="submit" name="<?php echo $update ? 'update' : 'add'; ?>">
            <?php echo $update ? "Update" : "Add"; ?> Class
        </button>  <!--determines the button based on true or false on the update -->

    </form>
   
    
</body>
</html>
