<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select fixdepnamkan from masterfd where fixdepnameng='".$_GET['fdname']."'";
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

$sql1="select offnameng,extint from fixeddepositeoffer where fixdepnameng='".$_GET['fdname']."' ";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	while($rec=mysqli_fetch_array($result1))
	{
		echo $rec[0];
		echo "||";
		echo $rec[1];
		echo "||";
	}
}
mysqli_close($con);
?>