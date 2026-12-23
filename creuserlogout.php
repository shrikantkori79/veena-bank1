<?php
session_start();
//remove all session variables
session_unset($_SESSION['SESS']);
//session destroy();
session_destroy();
//redirect to login page
header('location:logtocreuse.php');
?>