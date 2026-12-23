<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
if((!empty($_GET["bracod"])) && (!empty($_GET["branam"])))
 {
	$sql1="delete from datelock where bracod='".$_GET['bracod']."'";
	$res1=mysqli_query($con,$sql1);
	if($res1)
		echo"enable";
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	}
}
?>