<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select subnamkan from createothersubhead where 
subnameng='".$_GET['subhdname']."' and	selheanameng='".$_GET['selheanameng']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
if($row==0)
{
	echo "incorrect";
}
else 
{
	$array = mysqli_fetch_array($result);
	echo  $array[0];
	
}
echo "||";	
$sql1="select accnameng from createotheraccount where bracod='".$_SESSION["branchcode"]."' and 
selheanameng='".$_GET['selheanameng']."' and selsubnameng='".$_GET['subhdname']."' order by accnameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	while($array1 = mysqli_fetch_array($result1))
	{
		echo  $array1[0];
		echo "||";
	}
	echo  $_SESSION["branchcode"];
}
else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>