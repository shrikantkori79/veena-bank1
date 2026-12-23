<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$x=0;
$sql1="select max(agenum) from createrdagent where rddep='".$_GET['rddepeng']."' 
and bracod='".$_SESSION["branchcode"]."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_fetch_array($result1);
if($result1)
{
	if($row1[0]==0)
	echo 1;
	else
	echo $row1[0]+1;
	echo "||";
	$x=1;
}
if($x==0 )
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>