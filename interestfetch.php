<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql1="select interest,tomon from masterrdinterest where typofrd='".$_GET['typofrd']."' order by tomon asc";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{
	while($array1 = mysqli_fetch_array($result1))
	{
		echo $array1[0];
		echo "||";
		echo $array1[1];
		echo "||";
	}
}
else 
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
	
mysqli_close($con);
?>