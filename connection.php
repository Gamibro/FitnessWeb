<!-- <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Selecting MySQL</title>
</head> -->
<!-- 
<body> -->

<?php 
$dbhost = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'fitness';

$conn = mysqli_connect($dbhost,$dbuser, $dbpass,$dbname); //It opens a connection  to mysql server

if(!$conn) {
 	die('Could not connect:'. mysqli_error($conn));
 }
//   echo'Connected Succesfully';

// echo'<br>';
//selecting data base


// if(!$db) {
// 	echo 'Select Database first';
	
// 	}else
	
// 	echo 'Database is Selected';
	
	// mysqli_close($conn);
?>
</body>
</html>