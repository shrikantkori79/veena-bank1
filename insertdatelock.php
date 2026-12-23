<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}

		 //Clearing Date-Lock table
		$sql1="delete from datelock";
		$result1=mysqli_query($con,$sql1);

		$bracod="0";
		 $sql="insert into datelock(locdat,bracod)
		values('".$_GET['datloc']."','".$bracod."')";
		$result=mysqli_query($con,$sql);
		if($result)
			echo 1;
		else
		{
			$error=mysqli_error($con);
			echo $error;
		}
		
		 //deleting Date from  server_login table
		$sql2="delete from server_login";
		$result2=mysqli_query($con,$sql2);

?>