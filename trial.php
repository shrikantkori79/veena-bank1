<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	$sql="select heanameng,heanamkan from masterhead where idno='1'";
$result=mysqli_query($con,$sql);
$res=mysqli_fetch_array($result);
echo $res[0];
echo $res[1];
 }
?>