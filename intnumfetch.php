<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select cusid,dob from customer where cusnameng='".$_GET['intnam']."' and 
bracod='".$_SESSION["branchcode"]."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0];
		echo  "||";
		echo  $array[1];
	}
}
mysqli_close($con);
?>