<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$sql1="select itenam from golditem";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{
	$x=0;
	while($array1 = mysqli_fetch_array($result1))
	{
		if(strcasecmp($array1[0],$_GET['item'])==0)
		{
			echo "exist";
			$x=1;
			break;
		}
	}
	if($x==0)
	{
		$sql="insert into golditem(itenam)
		values('".$_GET['item']."')";

		$result=mysqli_query($con,$sql);
		if($result)
		echo "inserted";
	}
}
else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>