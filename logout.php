<?php
session_start();

if (isset($_SESSION['user']) && isset($_SESSION['id']) && isset($_SESSION['role'])) {
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session
    echo "<script>alert('You have been successfully logged out');
    window.location.href = 'home.html';
    </script>";
} else {
    header("Location: LoginSessions.php");
    exit(); 
}
?>
