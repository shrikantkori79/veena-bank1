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

/////////////////////////////////////Displaying Data///////////////////////
	$sql5="select heanameng,vounum,accnum,cusnameng,cascre,concre,cretot,subnameng,
	casdeb,condeb,debtot,heanamkan,cusnamkan,subnamkan,heading from maincashbook where 
	cretot<>0 or debtot<>0 order by idno ";
	$result5=mysqli_query($con,$sql5);
	$row5=mysqli_num_rows($result5);
	if($result5)
	{
		$a=0;
		while($r5=mysqli_fetch_array($result5))
		{				
				$rec[$a][0]=$r5[0];
				$rec[$a][1]=$r5[1];
				$rec[$a][2]=$r5[2];
				$rec[$a][3]=$r5[3];
				$rec[$a][4]=$r5[4];
				$rec[$a][5]=$r5[5];
				$rec[$a][6]=$r5[6];
				$rec[$a][7]=$r5[7];
				$rec[$a][8]=$r5[8];
				$rec[$a][9]=$r5[9];
				$rec[$a][10]=$r5[10];
				$rec[$a][11]=$r5[11];  //kannada Names
				$rec[$a][12]=$r5[12];
				$rec[$a][13]=$r5[13];
				$rec[$a][14]=$r5[14];
				
			$a++;
		}						
	}
//Fetching Head names
	$sql4="select heanameng,heanamkan from maincashbook  where cretot<>0 or debtot<>0 
	group by heanameng order by idno";
	$result4=mysqli_query($con,$sql4);
	$row4=mysqli_num_rows($result4);
	if($result4)
	{
		$c=0;
		while($r4=mysqli_fetch_array($result4))
		{				
				$heanam[$c]=$r4[0];
				$heanamkan[$c]=$r4[1];
			$c++;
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
echo "||"; 
if($c>0)
{
	$heanam1=json_encode($heanam);
	echo $heanam1;
	echo "||";
	echo json_encode($heanamkan);
}
mysqli_close($con);				
?>