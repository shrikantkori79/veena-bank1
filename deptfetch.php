<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

$sql="select distinct(deptypeng) from mastersb where bracod='".$_SESSION['branchcode']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	
		while($array = mysqli_fetch_array($result))
		{
		echo  $array[0];
		echo "||";
		}
	
}

mysqli_close($con);

?>