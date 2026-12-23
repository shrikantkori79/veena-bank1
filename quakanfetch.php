<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select quakan from qualification where quaeng='".$_GET['qua']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row>0)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0];
	}
	else
		echo  0;
}
mysqli_close($con);
?>