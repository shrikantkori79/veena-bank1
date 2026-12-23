<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

//Opening BALANCE
$ob=0;

$sqlcod="select bracod from branchmaster where sta=1";
$resultcod=mysqli_query($con,$sqlcod);
while($rescod=mysqli_fetch_array($resultcod))
{
	$_GET['bracod']=$rescod[0];
	//fetching the cash in hand(OPENING BALANCE) 
	$sql1="select max(date) from cashinhand where bracod='".$_GET['bracod']."' 
	and date<='".$_GET['dat']."'";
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
		if($_GET['dat']>$casdat)
		{
			include 'cashinhand.php';
			$cre=0;
			$deb=0;
			$sql4="select sum(credit),sum(debit) from openingbalance";
			$result4=mysqli_query($con,$sql4);
			$r4=mysqli_fetch_array($result4);
			if(!$r4[0]==null)
				$cre=$r4[0];
			if(!$r4[1]==null)
				$deb=$r4[1];
			$ob=$ob+$cash+$cre-$deb;
		}
		else if($_GET['dat']==$casdat)
			$ob=$ob+$cash;
		else
		{
			include 'recpaynocashdatecashinhand.php';
			$ob=$ob+$cresum-$debsum;
		}	
	}
	else
	{
		$cash=0;
		$casdat="1986-01-01";
		include 'recpaynocashdatecashinhand.php';
		$ob=$ob+$cresum-$debsum;
	}
}			
//include 'cashinhand.php';
?>