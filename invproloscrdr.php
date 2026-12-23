<?php
// include 'connection.php';
include 'inv_connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
 /////////////////////////Fetching OldBalance///////////////////////////////////
$cash=0;
$cashinhand=0;
//fetching the cash in hand(OPENING BALANCE) 
/* $sql6="select max(date) from cashinhand where bracod='".$_GET['bracod']."' 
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
$cashinhand=($cash+$credit)-$debit; */ 

/////////////////////////////////////Displaying Data///////////////////////
	$sql5="select heanam,profit,loss,heanamkan,idno from profitloss_report where
	(profit<>0 or loss<>0) order by idno ";
	$result5=mysqli_query($con,$sql5);
	// echo $sql5;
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
	mysqli_close($con);	

	// $sql5="select heanameng,credit,debit,heanamkan,idnum from profitloss where
	// (credit<>0 or debit<>0) order by idnum ";
	// $result5=mysqli_query($con,$sql5);
	// $row5=mysqli_num_rows($result5);
	// if($result5)
	// {
	// 	$a=0;
	// 	while($r5=mysqli_fetch_array($result5))
	// 	{
	// 		if($r5[0]=="Invoice Purchase Treading Miscelleneous")
	// 		{
	// 			$idnum=$r5[4];
	// 			$sql6="select sum(credit)-sum(debit) from profitloss where idnum>='".$idnum."'";
	// 			$result6=mysqli_query($con,$sql6);
	// 			$res=mysqli_fetch_array($result6);
	// 			if($res[0]>0)
	// 			{
	// 				$rec[$a][0]="INVENTORY PROFIT";
	// 				$rec[$a][1]=$res[0];
	// 				$rec[$a][2]=0;
	// 				$rec[$a][3]="ಇನ್ವೆಂಟರೀ ಲಾಭ";
	// 			}
	// 			else
	// 			{
	// 				$rec[$a][0]="INVENTORY LOSS";
	// 				$rec[$a][1]=0;
	// 				$rec[$a][2]=-($res[0]);
	// 				$rec[$a][3]="ಇನ್ವೆಂಟರೀ ಹಾನಿ";
	// 			}
	// 			$a++;
	// 			break;
	// 		}
	// 		else
	// 		{
	// 			$rec[$a][0]=$r5[0];
	// 			$rec[$a][1]=$r5[1];
	// 			$rec[$a][2]=$r5[2];
	// 			$rec[$a][3]=$r5[3];
	// 			$a++;
	// 		}
	// 	}						
	// }
	// if($a>0)
	// {	
	// 	$rec1=json_encode($rec);
	// 	echo $rec1;
	// }
	// else
	// 	echo "no";
	// echo "||";
	// mysqli_close($con);			
?>