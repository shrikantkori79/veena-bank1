<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
 
$sql="select sbaccnum from createrdagent where rddep='".$_GET['rddep']."' and
 bracod='".$_SESSION['branchcode']."' and agenum='".$_GET['agenum']."' and
 sbname='".$_GET['sbdep']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==0)
		echo 0;
	else
	{
		while($array = mysqli_fetch_array($result))
		{
			echo  $array[0];
		}
	}
}
mysqli_close($con);
?>