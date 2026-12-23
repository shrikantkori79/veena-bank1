<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
//////////////////////LOAN NUMBER FETCHING//////////////////////////////////////////////////////
/////////////////////////////////////Installment-loan/////////////////////////////////////////////////////
$clodat="1986-01-01";
	$sql1="select * from installmentloan where cusid='".$_GET['cusid']."' and  bracod='".$_GET["bracod"]."'
	and clodat='".$clodat."' order by loanum";
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	$x=0;	
	if($row1>0)
	{
		while($array1 = mysqli_fetch_assoc($result1))
		{
			$witamt=0;
			$loanpaid=0;
			$balance=0;
			$sql8="select sum(loapaid),sum(witamt) from instalment_loan_tran where casdat <='".$_GET['stadat']."' 
				and typofloa='".$array1["typofloa"]."' and loanum='".$array1["loanum"]."' and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$loanpaid=$r8[0];
			if(!$r8[1]==null)
				$witamt=$r8[1];
			$balance=$witamt-$loanpaid;
				$loanum[$x]=$array1["loanum"];
				$typofloa[$x]=$array1["typofloa"];
				$bal[$x]=$balance;
				$x++;
		}////////////End of while loop 	  
	}
//////////////////////////////////////Non-installment-loan/////////////////////////////////////////////////////
	$sql1="select * from noninstallmentloan where cusid='".$_GET['cusid']."' and  bracod='".$_GET["bracod"]."'
	and clodat='".$clodat."'";
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	if($row1>0)
	{
		while($array1 = mysqli_fetch_assoc($result1))
		{
			$witamt=0;
			$loanpaid=0;
			$balance=0;
			$sql8="select sum(loapaid),sum(witamt) from noninstalment_loan_tran where casdat <='".$_GET['stadat']."' 
				and typofloa='".$array1["typofloa"]."' and loanum='".$array1["loanum"]."' and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$loanpaid=$r8[0];
			if(!$r8[1]==null)
				$witamt=$r8[1];
			$balance=$witamt-$loanpaid;
			$loanum[$x]=$array1["loanum"];
				$typofloa[$x]=$array1["typofloa"];
				$bal[$x]=$balance;
				$x++;
		}////////////End of while loop 	  
	}
//////////////////////////////////FLEDGE DETAIL FETCHING//////////////////////////////////////////////////////
if($x>0)   //it means Loaner exist
{
	$a=0;
	$b=0;
	$c=0;
	$d=0;
	for($i=0;$i<$x;$i++)
	{
		///////1.LAND DETAIL
		$sql2="select * from fledgeland where typofloa='".$typofloa[$i]."' and  bracod='".$_GET["bracod"]."' and 
		loanum='".$loanum[$i]."'";
		$result2=mysqli_query($con,$sql2);
		while($array2 = mysqli_fetch_assoc($result2))
		{
			$land[$a][0]=$loanum[$i];
			$land[$a][1]=$typofloa[$i];
			$land[$a][2]=$array2["lanownnam"];
			$land[$a][3]=$array2["pla"];
			$land[$a][4]=$array2["uttnum"];
			$land[$a][5]=$array2["accr"];
			$land[$a][6]=$array2["gun"];
			$land[$a][7]=$array2["irrnonirr"];
			$land[$a][8]=$array2["cro"];
			$land[$a][9]=$array2["valuation"];
			$land[$a][10]=$array2["surnum"];
			$land[$a][11]=$array2["valuator"];
			$land[$a][12]=$bal[$i];
			$a++;
		}
		
		////////2.HOUSE DETAIl
		$sql2="select * from fledgehouse where typofloa='".$typofloa[$i]."' and  bracod='".$_GET["bracod"]."' and 
		loanum='".$loanum[$i]."'";
		$result2=mysqli_query($con,$sql2);
		while($array2 = mysqli_fetch_assoc($result2))
		{
			$house[$b][0]=$loanum[$i];
			$house[$b][1]=$typofloa[$i];
			$house[$b][2]=$array2["uttnum"];
			$house[$b][3]=$array2["ownnam"];
			$house[$b][4]=$array2["hounum"];
			$house[$b][5]=$array2["pla"];
			$house[$b][6]=$array2["typofcon"];
			$house[$b][7]=$array2["valuation"];
			$house[$b][8]=$array2["valuator"];
			$house[$b][9]=$bal[$i];
			$b++;
		}
		
		////////3.GOLD DETAIl
		$sql2="select * from fledgegold where typofloa='".$typofloa[$i]."' and  bracod='".$_GET["bracod"]."' and 
		loanum='".$loanum[$i]."'";
		$result2=mysqli_query($con,$sql2);
		while($array2 = mysqli_fetch_assoc($result2))
		{
			$gold[$c][0]=$loanum[$i];
			$gold[$c][1]=$typofloa[$i];
			$gold[$c][2]=$array2["ownnam"];
			$gold[$c][3]=$array2["itenam"];
			$gold[$c][4]=$array2["numofite"];
			$gold[$c][5]=$array2["golwei"];
			$gold[$c][6]=$array2["kacwei"];
			$gold[$c][7]=$array2["netwei"];
			$gold[$c][8]=$array2["pergraval"];
			$gold[$c][9]=$array2["pacnum"];
			$gold[$c][10]=$array2["valuator"];
			$gold[$c][11]=$bal[$i];
			$c++;
		}
		
		////////4.VEHICAL DETAIl
		$sql2="select * from fledgevehical where typofloa='".$typofloa[$i]."' and  bracod='".$_GET["bracod"]."' and 
		loanum='".$loanum[$i]."'";
		$result2=mysqli_query($con,$sql2);
		while($array2 = mysqli_fetch_assoc($result2))
		{
			$vehical[$d][0]=$loanum[$i];
			$vehical[$d][1]=$typofloa[$i];
			$vehical[$d][2]=$array2["ownnam"];
			$vehical[$d][3]=$array2["pla"];
			$vehical[$d][4]=$array2["vehnam"];
			$vehical[$d][5]=$array2["modyer"];
			$vehical[$d][6]=$array2["chenum"];
			$vehical[$d][7]=$array2["shonam"];
			$vehical[$d][8]=$array2["usetyp"];
			$vehical[$d][9]=$array2["insnam"];
			$vehical[$d][10]=$array2["insamo"];
			$intdat=date_create($array2["insdat"]);
			$vehical[$d][11]=DATE_FORMAT($intdat,'d M Y');
			$insduedat=date_create($array2["insduedat"]);
			$vehical[$d][12]=DATE_FORMAT($insduedat,'d M Y');
			$vehical[$d][13]=$bal[$i];
			$d++;
		}
	}///////////END OF LONUM FOR LOOP
	 //////1.Land detail
	 if($a>0)
	{
		$landdet=json_encode($land);
		echo $landdet;
	}
	else 
		echo 0;
	echo "||";
	////////2.House detail
	if($b>0)
	{
		$housedet=json_encode($house);
		echo $housedet;
	}
	else 
		echo 0;
	echo "||";
	/////////3.Gold detail
	if($c>0)
	{
		$golddet=json_encode($gold);
		echo $golddet;
	}
	else 
		echo 0;
	echo "||";
	/////////4.vehicle Detail
	if($d>0)
	{
		$vehicaldet=json_encode($vehical);
		echo $vehicaldet;
	}
	else 
		echo 0;
	echo "||";  
}	
///////////////////////////////////////////////////////////////////////////////////////////
else if(mysqli_error($con))
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
else
echo "null";	
mysqli_close($con);
?>