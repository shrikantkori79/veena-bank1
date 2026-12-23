<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////

/////////////////////////Fetching CASHINHAND Title///////////////////////////////////
$sql="select heanameng,heanamkan from masterhead where idno=4";
$result=mysqli_query($con,$sql);
$rec1=mysqli_fetch_array($result);
$cashinhandhead=$rec1[0];
$cashinhandheadkan=$rec1[1];
					
$cash=0;
$cashinhand=0;
//fetching the cash in hand(OPENING BALANCE) 
$sqlcod="select bracod from branchmaster where sta=1";
$resultcod=mysqli_query($con,$sqlcod);
while($rescod=mysqli_fetch_array($resultcod))
{
	$_GET['bracod']=$rescod[0];
	$sql6="select max(date) from cashinhand where bracod='".$_GET['bracod']."'";
	$result6=mysqli_query($con,$sql6);
	$r6=mysqli_fetch_array($result6);
	if(!$r6[0]==null)
	{
		if($_GET['dat']==$r6[0])
		{
			$sql7="select cash from cashinhand where bracod='".$_GET['bracod']."' 
			and date='".$r6[0]."'";
			$result7=mysqli_query($con,$sql7);
			$r7=mysqli_fetch_array($result7);
			$cashinhand=$cashinhand+$r7[0];
		}
		else if($_GET['dat']<$r6[0])
			$cashinhand=$cashinhand+0;
		else if($_GET['dat']>$r6[0])
		{
			$sql7="select cash from cashinhand where bracod='".$_GET['bracod']."' 
			and date='".$r6[0]."'";
			$result7=mysqli_query($con,$sql7);
			$r7=mysqli_fetch_array($result7);
			$cash=$r7[0];
			$casdat=$r6[0];
			include 'conbalcashinhand.php';
			$sql33="select sum(credit),sum(debit) from openingbalance";
			$result33=mysqli_query($con,$sql33);
			$row33=mysqli_num_rows($result33);
			$credit=0;
			$debit=0;
			if($result33)
			{
				if($row33>0)
				{
					$r33=mysqli_fetch_array($result33);
					if(!$r33[0]==null)
						$credit=$r33[0];
					if(!$r33[1]==null)
						$debit=$r33[1];
				}
			}
			$cashinhand=$cashinhand+(($cash+$credit)-$debit); 
		}
	}
	else
	{
		$casdat="1986-01-01";
		include 'conbalcashinhand.php';
		$sql33="select sum(credit),sum(debit) from openingbalance";
		$result33=mysqli_query($con,$sql33);
		$row33=mysqli_num_rows($result33);
		$credit=0;
		$debit=0;
		if($result33)
		{
			if($row33>0)
			{
				$r33=mysqli_fetch_array($result33);
			if(!$r33[0]==null)
				$credit=$r33[0];
			if(!$r33[1]==null)
				$debit=$r33[1];
			}
		}
		$cashinhand=$cashinhand+($credit-$debit); 
	}
}///////////////End of Branch Code loop////////
//Inserting Data into balancesheet table
$ide="cashinhan";
$sql8="delete from balancesheet where identity='".$ide."'";
$result8=mysqli_query($con,$sql8);

$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
		values('".$cashinhandhead."','".$cashinhandhead."','".$cashinhandheadkan."',
		'".$cashinhand."','".$ide."','".$cashinhandheadkan."')";
$result55=mysqli_query($con,$sql55);
if(!$result55)
{
	$error=mysqli_error($con);
	echo $error;
} 
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$prolos=0;
include 'conprolosrep.php';
include 'connection.php';
$credit=0;
$debit=0;
$sql="select sum(credit),sum(debit) from profitloss";
$result=mysqli_query($con,$sql);
if($result)
{
	$rec=mysqli_fetch_array($result);
	$credit=$rec[0];
	$debit=$rec[1];
	echo $credit;
	echo "||";
	echo $debit;
	$prolos=$credit-$debit;
}
////////////Fetching head name of net profit and net loss/////////////////
if($prolos>0)
{
	$sql="select heanameng,heanamkan from masterhead where idno=5";
	$result=mysqli_query($con,$sql);
	$rec=mysqli_fetch_array($result);
	$head=$rec[0];
	$headkan=$rec[1];
}
else 
{
	$sql="select heanameng,heanamkan from masterhead where idno=6";
	$result=mysqli_query($con,$sql);
	$rec=mysqli_fetch_array($result);
	$head=$rec[0];
	$headkan=$rec[1];
}
//Inserting Data into balancesheet table
$ide="netprolos";
$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
		values('".$head."','".$head."','".$headkan."','".$prolos."','".$ide."','".$headkan."')";
$result55=mysqli_query($con,$sql55);
?>