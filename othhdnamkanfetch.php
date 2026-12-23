<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select heanamkan from createotherhead where heanameng='".$_GET['hdname']."'";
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
$sql1="select subnameng from createothersubhead where selheanameng='".$_GET['hdname']."' order by subnameng";
$result1=mysqli_query($con,$sql1);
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