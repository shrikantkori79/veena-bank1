<?php
include 'inv_connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

//Opening BALANCE
$invob=0;
//Clearing openingbalance table
$sql="delete from openingbalance";
$result=mysqli_query($con,$sql);

//fetching the cash in hand(OPENING BALANCE) 
$sql1="select max(date) from cashinhand where bracod='".$_GET['bracod']."' 
and date<='".$_GET['frodat']."'";
$result1=mysqli_query($con,$sql1);
$r1=mysqli_fetch_array($result1);
if(!$r1[0]==null)
{
	$sql2="select cash from cashinhand where bracod='".$_GET['bracod']."' 
	and date='".$r1[0]."'";
	$result2=mysqli_query($con,$sql2);
	$r2=mysqli_fetch_array($result2);
	$cash=$r2[0];
	$casdat=$r1[0];
	$enddat=new DateTime($r1[0]);
	$enddat=$enddat->modify('+1 day');
	$enddat=$enddat->format('Y-m-d');
	if($_GET['frodat']>$enddat)
	{
		include 'inv_reppaycashinhand.php';
		$cre=0;
		$deb=0;
		$sql4="select sum(credit),sum(debit) from openingbalance";
		$result4=mysqli_query($con,$sql4);
		$r4=mysqli_fetch_array($result4);
		if(!$r4[0]==null)
			$cre=$r4[0];
		if(!$r4[1]==null)
			$deb=$r4[1];
		$invob=$cash+$cre-$deb;
		//echo "1=".$invob;
	}
	else if($_GET['frodat']==$enddat)
	{
		$invob=$cash;
		//echo "2=".$invob;
	}
	else
	{
		include 'inv_recpaynocashdatecashinhand.php';
		$cre=0;
		$deb=0;
		$sql4="select sum(credit),sum(debit) from openingbalance";
		$result4=mysqli_query($con,$sql4);
		$r4=mysqli_fetch_array($result4);
		if(!$r4[0]==null)
			$cre=$r4[0];
		if(!$r4[1]==null)
			$deb=$r4[1];
		$invob=$cre-$deb;
		//echo "3=".$invob;
	}	
}
else
{
	$cash=0;
	$casdat="1986-01-01";
	include 'inv_recpaynocashdatecashinhand.php';
	$cre=0;
		$deb=0;
		$sql4="select sum(credit),sum(debit) from openingbalance";
		$result4=mysqli_query($con,$sql4);
		$r4=mysqli_fetch_array($result4);
		if(!$r4[0]==null)
			$cre=$r4[0];
		if(!$r4[1]==null)
			$deb=$r4[1];
		$invob=$cre-$deb;
}			
?>