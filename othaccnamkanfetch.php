<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select accnamkan from createotheraccount where accnameng='".$_GET['accnameng']."'
and selsubnameng='".$_GET['subnameng']."' and selheanameng='".$_GET['heanameng']."' and bracod='".$_SESSION['branchcode']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0];
		//echo  "||";
	}
}
else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$row\");</script>";
}

mysqli_close($con);
?>