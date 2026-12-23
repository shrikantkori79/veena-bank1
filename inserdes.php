<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="insert into designation(deseng,deskan)
values('".$_GET['deseng']."','".$_GET['deskan']."')";

$result=mysqli_query($con,$sql);
if($result)
	echo "inserted";
else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>