<?php
session_start();
if(!(isset($_SESSION['username']) && isset($_SESSION['logdate']) && isset($_SESSION['branchcode'])))
{
	echo "<script> alert('login to access this page');
	window.location='adminlogin.php';</script>";
}
?>