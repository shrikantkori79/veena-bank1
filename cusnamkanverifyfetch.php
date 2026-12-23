<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql1="select cusnamkan from customer where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{
	while($array1 = mysqli_fetch_array($result1))
	{
		if(strcasecmp($array1[0],$_GET['cusnam'])==0)
		{
			echo "exist";
			break;
		}
	}
}
mysqli_close($con);
?>