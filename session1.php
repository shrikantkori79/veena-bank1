<?php
session_start();
if(!(isset($_SESSION['username1'])  && isset($_SESSION['branchcode1']) &&  isset($_SESSION["branchname1"])))
{
	echo "<script> alert('login to access this page');
	window.location='logtocreuse.php';</script>";
}
?>