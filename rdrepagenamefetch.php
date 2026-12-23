<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
else
{	
	$sql="select agenameng from createrdagent where agenum='".$_GET['agenum']."' and
	 rddep='".$_GET['typofpig']."' and bracod='".$_GET['bracod']."'";
	$result=mysqli_query($con,$sql);
	$row=mysqli_num_rows($result);	
	if($result)
	{
		if($row==1)
		{
			$array = mysqli_fetch_array($result);
			echo  $array[0];
			echo "||";
		}
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 
}
mysqli_close($con);
?>