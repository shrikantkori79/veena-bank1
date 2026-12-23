<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

$sql11="select agenum from createrdagent where typofrd='".$_GET['rddeptyp']."' and 
bracod='".$_SESSION["branchcode"]."'";
$result11=mysqli_query($con,$sql11);
$row=mysqli_num_rows($result11);
if($result11)
{
	while($row2=mysqli_fetch_array($result1))
	{
		echo $row2[0];
		echo "||";
	}
}

mysqli_close($con);
?>