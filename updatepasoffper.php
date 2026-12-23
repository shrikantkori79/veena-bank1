<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
////////UPadating Passing Officer Permission////////////////
	$sql="update branchmaster set allpasoffper='".$_GET['perm']."' where bracod='".$_GET['bracod']."'";
	$result=mysqli_query($con,$sql);
	if($result)
		echo 1;
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}

?>