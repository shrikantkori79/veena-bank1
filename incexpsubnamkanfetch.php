<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select incexpsubnamkan from incomeexpensesubhead where incexpsubnameng='".$_GET['subincexpnameng']."' 
and  heanameng='".$_GET['incexpheanameng']."' order by incexpsubnamkan";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
if($result)
{
	if($row==1)
	{
	$array = mysqli_fetch_array($result);
	echo  $array[0];
	//echo  "||";
	}
}
else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$row\");</script>";
}

mysqli_close($con);
?>