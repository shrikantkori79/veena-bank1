<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql1="select namofuse from userlogin where bracod='".$_GET['bcode']."' and namofuse='".$_GET['namofuse']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{
	if($row1>0)
		echo "exist";
}
mysqli_close($con);
?>