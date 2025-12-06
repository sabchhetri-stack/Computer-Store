<?php

session_start();


if (!isset($_SESSION['user_id'])) {
   
    $_SESSION['error'] = "Access denied. Please log in.";
    header("Location: ../login.php");
    exit();
}


if ($_SESSION['is_admin'] != 1) {
    
    $_SESSION['error'] = "Access denied. You do not have administrator privileges.";
    header("Location: ../index.php");
    exit();
}

?>