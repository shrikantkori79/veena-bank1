<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql="delete from dcb_report";
$result=mysqli_query($con,$sql);
if($_GET['typofloa']==1)
	$tablename="instalment_loan_tran";
else if($_GET['typofloa']==2)
	$tablename="noninstalment_loan_tran";
if($_GET['typofloa']==1)
{
	$sql88="select loanum from instalment_loan_tran where bracod='".$_GET['bracod']."' and 
	typofloa='".$_GET['loanamlis']."' and (sum(witamt)-sum(loapaid))>0 and casdat<='".$_GET['sdat']."'
	group by loanum order by loanum";
	$result88=mysqli_query($con,$sql88);
	while($arr8 = mysqli_fetch_array($result88))
	{
		$loanum=$arr8[0];
		///SELECTIONG INSTALLMENTS DETAIL
		$sql1="select sanamo,noofins,instyp,insamo,cusid,dirnam,noofgap  from installmentloan where
		typofloa='".$_GET['loanamlis']."' and loanum='".$loanum."' and bracod='".$_GET['bracod']."'";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_num_rows($result1);	
		if($result1)
		{
			if($row1>0)
			{
				$array1 = mysqli_fetch_array($result1);
				$sanamo=$array1[0]; //0 Saction Amount
				$noofins=$array1[1]; //1 NoofIns
				$instype=$array1[2]; //2 instype
				$insamo=round($sanamo/$noofins);   //3.insamo
				$noofdays=$array1[3];   //3.insamo
				$cusid=$array1[4];   //4.Customer ID
				$dirnam=$array1[5];   //5.Director name
				$noofgap=$array1[6];   //6.No.of Gaps In installment
			}
		}
		$sql2="select sum(loapaid),sum(witamt) from instalment_loan_tran where bracod='".$_GET['bracod']."' and 
		typofloa='".$_GET['loanamlis']."' and loanum='".$loanum."' and casdat<'".$_GET['sdat']."'";
		$result2=mysqli_query($con,$sql2);
		$arr2 = mysqli_fetch_array($result2);
		$befloapaid=$arr2[0];
		$befwitamt=$arr2[1];
		$sql22="select sum(loapaid),sum(witamt) from instalment_loan_tran where bracod='".$_GET['bracod']."' and 
		typofloa='".$_GET['loanamlis']."' and loanum='".$loanum."' and casdat between '".$_GET['sdat']."'
		and '".$_GET['edat']."'";
		$result22=mysqli_query($con,$sql22);
		$arr22 = mysqli_fetch_array($result22);
		$aftloapaid=$arr22[0];
		$aftwitamt=$arr22[1];
		/////////FINDING FIRST WITHDRAWAL DATE////////////////////////////
		$sql3="select min(intdat) from instalment_loan_tran where typofloa='".$_GET['loanamlis']."' and 
		loanum='".$loanum."' and witamt>0 and bracod='".$_GET['bracod']."'";
		$result3=mysqli_query($con,$sql3);
		$row3=mysqli_num_rows($result3);	
		$array3 = mysqli_fetch_array($result3);
		$witdat=$array3[0]; //8 Interest Date or withdrawal date
		/////////////FINDING DEFAULT AMOUNT FROM INSTALLMENT TABLE///////////////////////
		$stadat=date_create($_GET['sdat']);
		$enddat=date_create($_GET['edat']);
		$befinsamo=0;
		$aftinsamo=0;
		$chaltidem=0;
		for($j=1;$j<=($noofins+$noofgap);$j++)
		{
			$mydate=date_create($witdat);
			$day1=0;
			$day2=0;
			$day3=0;
			$day4=0;
			$mon2=0;
			$mon3=0;
			$mon4=0;
			$yea2=0;
			$yea3=0;
			$yea4=0;
			$yea5=0;
			
			if($instype==2)
			{
				$day1=$mydate->format("d");
				$day=$noofdays;
				$mydate->modify('+'.($day*$j).'day');
				//echo $mydate->format("Y-m-d")."||";
			}
			else if($instype==0.5)
			{
				$day1=$mydate->format("d");
				$mydate->modify('+'.(15*$j).'day');
				//echo $mydate->format("Y-m-d")."||";
			}
			else
			{
				$day2=$mydate->format("d");
				$mon2=$mydate->format("m");
				$yea2=$mydate->format("Y");
				//echo $yea2."-".$mon2."-".$day2."||";
				if($instype==12)
				{
					if($mon2==2 && ($yea2%4==0))
					{
						$mydate->modify('+'.($instype*$j).'month');
						$day3=$mydate->format("d");
						$yea3=$mydate->format("Y");
						if($yea3%4!=0 && $day3==29)
							$mydate->modify('-'.(1).'day');
					}
				}
				else
				{
					$day4=$mydate->format("d");
					if($day4==31)
					{
						$mydate->modify('-'.(3).'day');
						$mydate->modify('+'.($instype*$j).'month');
						$mon3=$mydate->format("m");
						$yea4=$mydate->format("Y");
						if($mon3==1)
							$mydate->setDate($yea4,$mon3,31);
						else if($mon3==2)
						{
							if($yea4%4==0)
								$mydate->setDate($yea4,$mon3,29);
							else
								$mydate->setDate($yea4,$mon3,28);
						}
						else if($mon3==3)
							$mydate->setDate($yea4,$mon3,31); //march
						else if($mon3==4)
							$mydate->setDate($yea4,$mon3,30);	//april
						else if($mon3==5)
							$mydate->setDate($yea4,$mon3,31);	//may
						else if($mon3==6)
							$mydate->setDate($yea4,$mon3,30);	//June
						else if($mon3==7)
							$mydate->setDate($yea4,$mon3,31);	//jully
						else if($mon3==8)
							$mydate->setDate($yea4,$mon3,31);	//august
						else if($mon3==9)
							$mydate->setDate($yea4,$mon3,30);	//september
						else if($mon3==10)
							$mydate->setDate($yea4,$mon3,31);	//october
						else if($mon3==11)
							$mydate->setDate($yea4,$mon3,30);	//November
						else if($mon3==12)
							$mydate->setDate($yea4,$mon3,31);	//December
					}
					else if($day4==30 || $day4==29)
					{
						$mydate->modify('-'.(3).'day');
						$mydate->modify('+'.($instype*$j).'month');
						$mon4=$mydate->format("m");
						$yea5=$mydate->format("Y");
						if($mon4==2)
						{
							if($yea5%4==0)
								$mydate->setDate($yea5,$mon4,29);
							else
								$mydate->setDate($yea5,$mon4,28);	
						}
						else
							$mydate->setDate($yea5,$mon4,$day4);
					}
					else
						$mydate->modify('+'.($instype*$j).'month');
				}
			}
				$insamo3=0;
				$lasinsamo=0;
				if($j==($noofins+$noofgap))
				{
					$lasinsamo=$insamo+($sanamo-($insamo*$noofins));
					$insamo3=$lasinsamo;
				}
				else
				{
					$insamo3=$insamo;
				}
				//////////If noofgap///////////
				if($j<=$noofgap)
				{
					$insamo3=0;
				}
				///////////////////////////
				//getting Susti demand amount
				if($mydate<$stadat)
				{
					$befinsamo=$befinsamo+$insamo3;
				}
				//getting Chalti demand amount
				if($mydate>=$stadat && $mydate<=$enddat)
				{
					$aftinsamo=$aftinsamo+$insamo3;
				}
		}//END OF NO.OF INSTALLMENT LOOP
		$demchalti=0;
		$demsusti=0;
		$colsusti=0;
		$colchalti=0;
		$befbal=$befloapaid-$befinsamo;
		if($befbal>0)
		{
			$demsusti=0;
			if($befbal>=$aftinsamo)
				$demchalti=0;
			else
				$demchalti=$aftinsamo-$befbal;
		}
		else
		{
			$demsusti=$befinsamo-$befloapaid;
			$demchalti=$aftinsamo;
		}
		if($demchalti==0)
		{
			$demsusti=0;
			$colsusti=0;
			$colchalti=0;
		}
		else if($demsusti>0)
		{
			$aftbal=$aftloapaid-$demsusti;
			if($aftbal<=0)
			{
				$colsusti=$aftloapaid;
				$colchalti=0;
			}
			else
				$colsusti=$demsusti;
			$rembal=$demsusti-$aftloapaid;
			if($rembal>=$demchalti)
				$colchalti=$demchalti;
			else
				$colchalti=$rembal;
		}
		///////////////CALCULATION BALANCE AMOUNT//////////////////////////////////////////////////////////
		$sustibal=0;
		$chaltibal=0;
		$bal=0;
		$totdem=$demsusti+$demchalti;
		$totcol=$colsusti+$colchalti;
		$sustibal=$demsusti-$colsusti;
		$chaltibal=$demchalti-$colchalti;
		$bal=$sustibal+$chaltibal;
		////////////////END OF BALANCE/////////////////////////////////////////////////////////////////
		////////////INSERTING INTO A REPORT TABLE/////////////////////////////////////
		insertdetail($loanum,$demsusti,$demchalti,$totdem,$colsusti,$colchalti,$totcol,$sustibal,$chaltibal,$bal,$cusid,
		$dirnam,$con);
	}//END OF NO.OF Loan.No LOOP
}

mysqli_close($con);
?>