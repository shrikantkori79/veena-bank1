<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
////////////////selecting Date from the Server_login table/////////////
$sql="select stadat from server_login ";
	$result=mysqli_query($con,$sql);
	$res=mysqli_fetch_array($result);
	if($res[0]==null)
		echo 0;
	else 
		echo $res[0]; //14.Server date
	echo "||";
mysqli_close($con);
?>
