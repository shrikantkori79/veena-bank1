<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql1="select sum(credit),sum(debit) from profitorloss_tran where bracod='".$_SESSION['branchcode']."'
and heanam='".$_GET['heanam']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{
	$array1 = mysqli_fetch_array($result1);
	$oldbal=0;
	$profit=0;
	$loss=0;
	$sql2="select * from carrierprofitorloss where bracod='".$_SESSION['branchcode']."' and headname='".$_GET['heanam']."'";
	$res2=mysqli_query($con,$sql2);
	$row2=mysqli_num_rows($res2);
	if($row2>0)
	{
		$x=0;
		$r1=mysqli_fetch_array($res2);
		if($r1["profit"]>0)
		{
			$profit=$r1["profit"];  ///profit
			$oldbal=$array1[0]+$profit-$array1[1];
		}
		else if($r1["loss"]>0)
		{
			$loss=$r1["loss"];  ///Loss
			$oldbal=$array1[0]+$loss-$array1[1];
		}
	}
	echo $oldbal;
}
else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>