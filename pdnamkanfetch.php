<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select pigdepkan from masterpigmy where pigdepeng='".$_GET['pdname']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($row==0)
	echo "incorrect";
else 
{
	$array = mysqli_fetch_array($result);
	echo  $array[0];
}
echo "||";

$sql1="select offnameng,extint from pigmydepositeoffer where pigdepeng='".$_GET['pdname']."'";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	while($res1=mysqli_fetch_array($result1))
	{
		echo $res1[0];
		echo "||";
		echo $res1[1];
		echo "||";
	}
}

mysqli_close($con);
?>