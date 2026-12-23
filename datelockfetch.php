<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql1="select locdat from datelock where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{
	if($row1==0)
		echo "no";	
	else
	{	
		$array1 = mysqli_fetch_array($result1);
		echo  $array1[0];
	}
}
mysqli_close($con);
?>