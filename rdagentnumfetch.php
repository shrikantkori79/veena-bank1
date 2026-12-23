<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$clodat="1986-01-01";	
$sql="select agenum from createrdagent where agenameng='".$_GET['agenam']."'
and bracod='".$_SESSION["branchcode"]."' and clodat='".$clodat."'";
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
	echo "<script> alert(\"$error\");</script>";
}
mysqli_close($con);
?>