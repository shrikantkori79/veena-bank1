<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
//////////////////////////////////FLEDGE DETAIL FETCHING//////////////////////////////////////////////////////
///////1.LAND DETAIL
$sql2="select * from fledgevehical where  bracod='".$_GET["bracod"]."' order by loanum";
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
			$vehical[$a][0]=$array2["loanum"];
			$vehical[$a][1]=$cusnam;
			$vehical[$a][2]=$array2["typofloa"];
			$vehical[$a][3]=$array2["ownnam"];
			$vehical[$a][4]=$array2["pla"];
			$vehical[$a][5]=$array2["vehnam"];
			$vehical[$a][6]=$array2["modyer"];
			$vehical[$a][7]=$array2["chenum"];
			$vehical[$a][8]=$array2["shonam"];
			$vehical[$a][9]=$array2["usetyp"];
			$vehical[$a][10]=$array2["insnam"];
			$vehical[$a][11]=$array2["insamo"];
			$intdat=date_create($array2["insdat"]);
			$vehical[$a][12]=DATE_FORMAT($intdat,'d M Y');
			$insduedat=date_create($array2["insduedat"]);
			$vehical[$a][13]=DATE_FORMAT($insduedat,'d M Y');
			$vehical[$a][14]=$bal;
			$a++;
		}
		 //////1.Land detail
	if($a>0)
	{
		$vehicaldet=json_encode($vehical);
		echo $vehicaldet;
		echo "||";
	}
	 $sql2="select loanum from fledgevehical where  bracod='".$_GET["bracod"]."' group by loanum order by loanum ";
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