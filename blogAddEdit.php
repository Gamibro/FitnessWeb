<?php
session_start();
if(!isset($_SESSION['id']) || !isset($_SESSION['role'])){
    header('Location:Login.php');
    exit();
}
include('connection.php');

//intializing variables empty
$title = $content = $category = $date = "";
$update = false;

if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM blog WHERE blogId = '$id'");
    $row = mysqli_fetch_array($result);

    $title = $row['title'];
    $content = $row['content'];
    $category = $row['category'];
    $date = $row['date'];
    $update = true;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['blogId'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $date= $_POST['date'];
 

    if (isset($_POST['update'])) {
        $sql = "UPDATE blog SET  
        title='$title', content='$content', category='$category',date='$date' 
        WHERE blogId='$id'";
    } else {
        $sql = "INSERT INTO blog (blogId,title,content,category,date)
         VALUES ('$id','$title', '$content', '$category', '$date')";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Changes made successfully'); window.location.href='adminBlog.php';</script>";;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $update ? "Edit Blog" : "Add Blog"; ?></title> 
    <link rel = "stylesheet" type ="text/css" href ="addEdit.css"/>
    <!--determines the page title based on true or false on the update -->
</head>
<body>
    <h1><?php echo $update ? "Edit Blog" : "Add Blog"; ?></h2>
    <form action = "blogAddEdit.php" method="post" onclick=" return confirmation()">

        <?php if (!$update) { ?>  <!-- Show the id  when inserting -->

        <label for="blogId">Blog Id</label>   
        <input type="text" name="blogId" placeholder="Blog Id" required>

        <?php } else { ?>  <!-- Hide the Id when editing -->

        <input type="hidden" name="blogId" value="<?php echo $id; ?>">
        <?php } ?>

        <label for="title">Blog Title</label>
        <input type="text" name="title" value="<?php echo $title; ?>" placeholder="Blog Title" required><br>
        
        <label for="content">Blog Content</label>
        <textarea name="content" id="content" rows="4" 
        placeholder="Blog Content"><?php echo $content; ?></textarea><br>

        <label for="date">Posted Date</label>
        <input type="text" name="date" value="<?php echo $date;?>" placeholder="YYYY-MM-DD" required><br>

        <label for="category">Blog Category</label>
        <select name="category" id="category" required>
        <option value="">Select Blog Category</option>
        <option value="Workout Routines" <?php if($category == "Workout Routines") echo "selected"; ?>>Workout Routines</option>
        <option value="Healthy Recipes" <?php if($category == "Healthy Recipes") echo "selected"; ?>>Healthy Recipes</option>
        <option value="Success Stories" <?php if($category == "Success Stories") echo "selected"; ?>>Success Stories</option>
        <option value="Meal Plans" <?php if($category == "Meal Plans") echo "selected"; ?>>Meal Plans</option>
        </select><br>

        <button type="submit" name="<?php echo $update ? 'update' : 'add'; ?>">
            <?php echo $update ? "Update" : "Add"; ?> Blog
        </button>  <!--determines the button based on true or false on the update -->

    </form>
    
    
</body>
</html>
