<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
if($_GET['ref']==1)
{
	$sql1="select sta from casher_tran where idno='".$_GET['delid']."'";
	$result1=mysqli_query($con,$sql1);
	$res=mysqli_fetch_array($result1);
	if($res[0]==3 || $res[0]==2)
	{
		$sql="delete from casher_tran where idno='".$_GET['delid']."'";
		$result=mysqli_query($con,$sql);
	}
	echo $res[0];////////Status of Record////////////////
}
if($_GET['ref']==2)
{	
	$sql1="select sta from contra_tran where idno='".$_GET['delid']."'";
	$result1=mysqli_query($con,$sql1);
	$res=mysqli_fetch_array($result1);
	if($res[0]==3 || $res[0]==2)
	{
		$sql="delete from contra_tran where idno='".$_GET['delid']."'";
		$result=mysqli_query($con,$sql);
	}
	echo $res[0];////////Status of Record////////////////
}
mysqli_close($con);
?>