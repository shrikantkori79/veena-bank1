<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
//////////////////////////////////FLEDGE DETAIL FETCHING//////////////////////////////////////////////////////
///////1.LAND DETAIL
$sql2="select * from fledgeland where  bracod='".$_GET["bracod"]."' order by loanum";
$result2=mysqli_query($con,$sql2);
$row2=mysqli_num_rows($result2);
if($row2>0)
{	
		$a=0;
		while($array2 = mysqli_fetch_assoc($result2))
		{
			$bal=0;
			$cusid=0;
			$sql="select * from loanmaster where bracod='".$_GET["bracod"]."' and loanameng='".$array2["typofloa"]."'";
			$result=mysqli_query($con,$sql);
			$array = mysqli_fetch_assoc($result);
			if($array["typofloa"]==1)	/////installment-loan
			{
				/////Fetching Cusid
					$sql1="select * from installmentloan where typofloa='".$array2["typofloa"]."' and  bracod='".$_GET["bracod"]."'
						and loanum='".$array2["loanum"]."'";
						$result1=mysqli_query($con,$sql1);
						$r1=mysqli_fetch_assoc($result1);
						$cusid=$r1["cusid"];
						
						$witamt=0;
						$loanpaid=0;
						$sql8="select sum(loapaid),sum(witamt) from instalment_loan_tran where casdat <='".$_GET['stadat']."' 
							and typofloa='".$array2["typofloa"]."' and loanum='".$array2["loanum"]."' and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
						$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$loanpaid=$r8[0];
						if(!$r8[1]==null)
							$witamt=$r8[1];
						$bal=$witamt-$loanpaid;
			}
			else if($array["typofloa"]==2)	/////Non-installment-loan
			{
				/////Fetching Cusid
					$sql1="select * from noninstallmentloan where typofloa='".$array2["typofloa"]."' and  bracod='".$_GET["bracod"]."'
						and loanum='".$array2["loanum"]."'";
						$result1=mysqli_query($con,$sql1);
						$r1=mysqli_fetch_assoc($result1);
						$cusid=$r1["cusid"];
						
						$witamt=0;
						$loanpaid=0;
						$sql8="select sum(loapaid),sum(witamt) from noninstalment_loan_tran where casdat <='".$_GET['stadat']."' 
							and typofloa='".$array2["typofloa"]."' and loanum='".$array2["loanum"]."' and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
						$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$loanpaid=$r8[0];
						if(!$r8[1]==null)
							$witamt=$r8[1];
						$bal=$witamt-$loanpaid;
			}
			/////////////Putting land Detail into land array////////////
			$sql4="select * from customer where bracod='".$_SESSION['branchcode']."' and cusid='".$cusid."'";
			$result4=mysqli_query($con,$sql4);
			$row=mysqli_num_rows($result4);
			if($result4)
			{
				if($row>0)
				{
					$arr4=mysqli_fetch_assoc($result4);
					$cusnam=$arr4["cusnameng"];
				}
				else
					$cusnam="No Name";	
			}
			$land[$a][0]=$array2["loanum"];
			$land[$a][1]=$cusnam;
			$land[$a][2]=$array2["typofloa"];
			$land[$a][3]=$array2["lanownnam"];
			$land[$a][4]=$array2["pla"];
			$land[$a][5]=$array2["uttnum"];
			$land[$a][6]=$array2["accr"];
			$land[$a][7]=$array2["gun"];
			$land[$a][8]=$array2["irrnonirr"];
			$land[$a][9]=$array2["cro"];
			$land[$a][10]=$array2["valuation"];
			$land[$a][11]=$array2["surnum"];
			$land[$a][12]=$array2["valuator"];
			$land[$a][13]=$bal;
			$a++;
		}
		 //////1.Land detail
	if($a>0)
	{
		$landdet=json_encode($land);
		echo $landdet;
		echo "||";
	}
	 $sql2="select loanum from fledgeland where  bracod='".$_GET["bracod"]."' group by loanum order by loanum ";
	$result2=mysqli_query($con,$sql2);
	$row2=mysqli_num_rows($result2);
	$x=0;
	while($array2 = mysqli_fetch_array($result2))
		{
			$loanum[$x]=$array2[0];
			$x++;
		}
	if($x>0)
	{
		$loano=json_encode($loanum);
		echo $loano;
		echo "||";
	}	 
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