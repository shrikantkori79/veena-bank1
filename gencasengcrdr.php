<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$cash=0;
//fetching the cash in hand(OPENING BALANCE) 
$sql6="select max(date) from cashinhand where bracod='".$_GET['bracod']."' 
and date<'".$_GET['dat']."'";
$result6=mysqli_query($con,$sql6);
$r6=mysqli_fetch_array($result6);
if(!$r6[0]==null)
{
	$sql7="select cash from cashinhand where bracod='".$_GET['bracod']."' 
	and date='".$r6[0]."'";
	$result7=mysqli_query($con,$sql7);
	$r7=mysqli_fetch_array($result7);
	$cash=$r7[0];
}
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
$cashinhand=$cash+$credit-$debit;

////////////////////Displaying Data///////////////////////////////////
$other="Other Transaction";
$incexp="Income And Expense";
	$sql5="select heanameng,heanamkan from maincashbook where heading<>'".$other."' and heading<>'".$incexp."'
	group by heanameng order by idno ";
	$result5=mysqli_query($con,$sql5);
	$row5=mysqli_num_rows($result5);
	if($result5)
	{
		$a=0;
		while($r5=mysqli_fetch_array($result5))
		{		
				$sql1="select sum(cascre),sum(concre),sum(cretot),
				sum(casdeb),sum(condeb),sum(debtot) from
				maincashbook where heanameng='".$r5[0]."' 
				order by idno";
				$result1=mysqli_query($con,$sql1);
				$r1=mysqli_fetch_array($result1);
				$rec[$a][0]=$r5[0]; //0.Head English Name
				$rec[$a][1]=$r1[0];
				$rec[$a][2]=$r1[1];
				$rec[$a][3]=$r1[2];
				$rec[$a][4]=$r1[3];
				$rec[$a][5]=$r1[4];
				$rec[$a][6]=$r1[5];
				$rec[$a][7]=$r5[1]; //7.Head Kannada Name
			$a++;
		}						
	}
	////////////Taking a sub heads of other and income and expanses///////////////////////////
	$sql6="select subnameng,subnamkan from maincashbook where heading='".$other."' or heading='".$incexp."' group by subnameng order by idno ";
	$result6=mysqli_query($con,$sql6);
	$row6=mysqli_num_rows($result6);
	if($result6)
	{
		while($r6=mysqli_fetch_array($result6))
		{		
				$sql1="select sum(cascre),sum(concre),sum(cretot),
				sum(casdeb),sum(condeb),sum(debtot) from
				maincashbook where subnameng='".$r6[0]."' 
				order by idno";
				$result1=mysqli_query($con,$sql1);
				$r1=mysqli_fetch_array($result1);
				$rec[$a][0]=$r6[0]; //0.Head English Name
				$rec[$a][1]=$r1[0];
				$rec[$a][2]=$r1[1];
				$rec[$a][3]=$r1[2];
				$rec[$a][4]=$r1[3];
				$rec[$a][5]=$r1[4];
				$rec[$a][6]=$r1[5];
				$rec[$a][7]=$r6[1]; //7.Head Kannada Name
			$a++;
		}						
	}
if($a>0)
{	
$rec1=json_encode($rec);
echo $rec1;
}
else
	echo "no";
echo "||";
echo $cashinhand;
mysqli_close($con);			
?>