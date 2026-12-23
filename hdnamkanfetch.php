<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select incexpheanamkan from incomeexpensehead where 
incexpheanameng ='".$_GET['hdname']."'";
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
	echo "||";
}

$sql1="select incexpsubnameng from incomeexpensesubhead where heanameng='".$_GET['hdname']."' order by incexpsubnameng" ;
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{
	while($array1 = mysqli_fetch_array($result1))
	{
		echo  $array1[0];
		echo "||";
	}
}	

mysqli_close($con);
?>