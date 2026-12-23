<?php
include 'session.php';
include 'inv_connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
	////////////////////DELETING profitloss_report/////////////////////
	$sql="delete from profitloss_report";
	$result=mysqli_query($con,$sql);
	
	///////////////////////Finding Inventory Profit or loss/////////////////////
	include 'inv_profitlossreport_gen.php';

	$sql88="select heanam,profit,loss,heanamkan from inv_profitloss_report";
	$result88=mysqli_query($con,$sql88);
	while($r8=mysqli_fetch_array($result88))
	{
		$heanam=$r8[0];
		$profit=$r8[1];
		$loss=$r8[2];
		$headkan=$r8[3];
		$sql22="insert into profitloss_report(heanam,profit,loss,heanamkan) 
		values('".$heanam."','".$profit."','".$loss."','".$headkan."')";
		$result22=mysqli_query($con,$sql22);
	}

	////////1.Income and Expenses Head//////////////////////////////////////////////////////////////
	$sql1="select heanam from incexp_tran where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' group by heanam order by heanam";
	$result1=mysqli_query($con,$sql1);
	while($r1=mysqli_fetch_array($result1))
	{
		$sql2="select subheanam,subheakannam from incexp_subhead where heanam='".$r1[0]."'";
			$res2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($res2);
			if($row2>0)
			{
				while($r2=mysqli_fetch_array($res2))
				{
					$head=$r2[0];
					$headkan=$r2[1];
					$sql11="select sum(credit),sum(debit) from incexp_tran where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
							and dat<='".$_GET['todat']."' and heanam='".$r1[0]."' and subnam='".$r2[0]."'";
					$result11=mysqli_query($con,$sql11);
					$r11=mysqli_fetch_array($result11);
					if($r11[0]==null)
						$profit=0;
					else
						$profit=$r11[0];
					if($r11[1]==null)
						$loss=0;
					else
						$loss=$r11[1];
					//////////////INSERTING INTO PROFIT AND LOSS REPORT TABLE////////////////////
					$sql22="insert into profitloss_report(heanam,profit,loss,heanamkan) 
					values('".$head."','".$profit."','".$loss."','".$headkan."')";
					$result22=mysqli_query($con,$sql22);
				}
			}
	}

	// //////////////////////////////FETCHING DATA FROM PROFIT AND LOSS///////////////////////////////		
	// 	$sql88="select heanam,profit,loss,heanamkan from profitloss_report";
	// 	$result88=mysqli_query($con,$sql88);
	// 	while($r88=mysqli_fetch_array($result88))
	// 	{
	// 		$heanam=$r88[0];
	// 		$profit=$r88[1];
	// 		$loss=$r88[2];
	// 		$headkan=$r88[3];
	// 		mysqli_close($con);
	// 		include 'connection.php';
	// 		$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
	// 		values('".$heanam."','".$headkan."','".$profit."','".$loss."')";
	// 		$result55=mysqli_query($con,$sql55);
	// 		mysqli_close($con);
	// 		include 'inv_connection.php';
	// 	}
	// ///////////////////////////////////////////////////////////////////////////

	//////////////////////////////FETCHING DATA FROM PROFIT AND LOSS///////////////////////////////		
		$sql88="select sum(profit),sum(loss) from profitloss_report";
		$result88=mysqli_query($con,$sql88);
		while($r88=mysqli_fetch_array($result88))
		{
			// $heanam=$r88[0];
			$profit=$r88[0];
			$loss=$r88[1];
			// $headkan=$r88[3];
			// $prolos = $profit - $loss;
			if($profit > $loss){
				$prolos = $profit - $loss;
				$profit = $prolos;
				$loss = 0;
				$heanam ="TRADING PROFIT";
				$headkan = "ವ್ಯಾಪಾರಿ ಲಾಭ";
			}
			else{
				$prolos = $profit - $loss;
				$profit = 0;
				$loss = $prolos;
				$heanam ="TRADING PROFIT";
				$headkan = "ವ್ಯಾಪಾರಿ ಹಾನಿ";
			}
			mysqli_close($con);
			include 'connection.php';
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$headkan."','".$profit."','".$loss."')";
			$result55=mysqli_query($con,$sql55);
			mysqli_close($con);
			include 'inv_connection.php';
		}
	///////////////////////////////////////////////////////////////////////////
?>