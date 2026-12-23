<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select fontsize from tablefontsize";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
if($row==0)
	echo 1;
else 
{
	$r1=mysqli_fetch_array($result);
	echo $r1[0];
}
mysqli_close($con);
?>