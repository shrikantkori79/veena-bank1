<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select agenum from createpigmyagent where agenameng='".$_GET['agenameng']."'
and pigdep='".$_GET['typofpig']."' and bracod='".$_GET['bracod']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0];
	}
}
else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>