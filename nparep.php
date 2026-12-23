<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
////////////////Clearing the DCB Report tables/////////////////////////
$sql="delete from npa_report";
$result=mysqli_query($con,$sql);
///////////////////////////////////////////////////////////////////////////////
if($_GET['typofloa']==1)
	$tablename="instalment_loan_tran";
else if($_GET['typofloa']==2)
	$tablename="noninstalment_loan_tran";
///////////////////////////////////////////////////////////////////////////////	
if($_GET['typofloa']==1)
{
	//$sql88="select loanum from ".$tablename." where bracod='".$_GET['bracod']."' and typofloa='".$_GET['loanamlis']."'
	$sql88="select loanum from instalment_loan_tran where bracod='".$_GET['bracod']."' and typofloa='".$_GET['loanamlis']."'
	group by loanum order by loanum";
	$result88=mysqli_query($con,$sql88);
	while($arr8 = mysqli_fetch_array($result88))
	{
		$loanum=$arr8[0];
		///SELECTING INSTALLMENTS DETAIL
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
		////////FINDING BALANCE TO PAY LOAN
		$totwitamo=0;
		$loapaid=0;
		$sql2="select sum(witamt),sum(loapaid),intper,panintper from instalment_loan_tran where 
		typofloa='".$_GET['loanamlis']."' and loanum='".$loanum."' and bracod='".$_GET['bracod']."'";
		$result2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($result2);	
		if($result2)
		{
			if($row2==1)
			{
				$array2 = mysqli_fetch_array($result2);
				if(!($array2[0]==null))
					$totwitamo=$array2[0];//4 Total Withdrawal Amount
				if(!($array2[1]==null))
					$loapaid=$array2[1]; //5  tot Loan Paid
				$totbal=$totwitamo-$loapaid;//6 Bal to Pay
				$intper=$array2[2]; //7  Interest %
				$panintper=$array2[3]; //8  Panel Interest %
			}
		}
		/////////FINDING FIRST WITHDRAWAL DATE
		$loapaid1=0;
		$sql3="select min(intdat) from instalment_loan_tran where typofloa='".$_GET['loanamlis']."' and loanum='".$loanum."'
		and loapaid='".$loapaid1."' and bracod='".$_GET['bracod']."'";
		$result3=mysqli_query($con,$sql3);
		$row3=mysqli_num_rows($result3);	
		if($result3)
		{
			if($row3==1)
			{
				$array3 = mysqli_fetch_array($result3);
				$witdat=$array3[0]; //8 Interest Date or withdrawal date
			}
		}
		$sql4="select max(intdat) from instalment_loan_tran where 
		typofloa='".$_GET['loanamlis']."' and loanum='".$loanum."'
		 and bracod='".$_GET['bracod']."' and intdat<='".$_GET['dat']."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);	
		if($result4)
		{
			if($row4==1)
			{
				$array4 = mysqli_fetch_array($result4);
				if($array4[0]==null)
				$lasintdat=$array3[0];
				else			
				 $lasintdat=$array4[0]; //9 Last Interest Date
			}
		}
		/////////////FINDING DEFAULT AMOUNT FROM INSTALLMENT TABLE///////////////////////
		$dat=date_create($_GET['dat']);
		$lasdat=date_create($lasintdat);
		$defamt=0;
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
						$day3=$mydate->format("d");
						$mydate->modify('+'.($instype*$j).'month');
						$yea3=$mydate->format("Y");
						if($yea3%4!=0 && $day3==29)
						{
							$mydate->modify('-'.(1).'day');
						}
					}
					else
						$mydate->modify('+'.($j).'years');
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
					else if($day4==30)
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
				$insamo1=0;
				$lasinsamo=0;
				if($j==($noofins+$noofgap))
				{
					$lasinsamo=$insamo+($sanamo-($insamo*$noofins));
					$insamo1=$lasinsamo;
				}
				else
				{
					$insamo1=$insamo;
				}
				//////////If noofgap///////////
				if($j<=$noofgap)
				{
					$insamo1=0;
				}
				///////////////////////////
				$dembal=0;
				if($loapaid>=$insamo1)
				{
					$loapaid=$loapaid-$insamo1;
					$dembal=0;
				}
				else 
				{
					$dembal=$insamo1-$loapaid;
					$loapaid=0;
				}
				//////////If noofgap///////////
				if($j<=$noofgap)
				{
					$dembal=0;
				}
				///////////////////////////
				//getting total demand amount
				$day=0;
				if($mydate<=$lasdat)
				{
					if($dat>$lasdat)
					$day=$dat->diff($lasdat)->format("%a");
				}
				else
				{
					if($dat>$mydate)
					$day=$dat->diff($mydate)->format("%a");	
				}
				if($day>0)
				{
					$defamo1=0;
					$defamo2=0;
					$defamo3=0;
					$defamo4=0;
					$defamo5=0;
					$defamo6=0;
					if($day<=365)
						$defamo1=$dembal;
					else if($day>365 && $day<=(365*2))
						$defamo2=$dembal;
					else if($day>(365*2) && $day<=(365*3))
						$defamo3=$dembal;
					else if($day>(365*3) && $day<=(365*4))
						$defamo4=$dembal;
					else if($day>(365*4) && $day<=(365*5))
						$defamo5=$dembal;
					else if($day>(365*5))
						$defamo6=$dembal;
					
					$defamt=$defamt+$dembal;
					////////////INSERTING INTO A REPORT TABLE/////////////////////////////////////
					insertdetail($loanum,$day,$defamo1,$defamo2,$defamo3,$defamo4,$defamo5,$defamo6,$cusid,$dirnam,$con);
				}
		}//END OF NO.OF INSTALLMENT LOOP
		/* if($defamt>0)
		{
			////////////INSERTING INTO A REPORT TABLE/////////////////////////////////////
			insertdetail($loanum,$days,$defamt,$cusid,$dirnam,$con);
		} */
	}//LOAN.NO WHILE LOOP
}///////////END INSTALLMENT LOAN
else if($_GET['typofloa']==2)
{
	$sql88="select loanum from noninstalment_loan_tran where bracod='".$_GET['bracod']."' and typofloa='".$_GET['loanamlis']."'
	group by loanum order by loanum";
	$result88=mysqli_query($con,$sql88);
	while($arr8 = mysqli_fetch_array($result88))
	{
		$loanum=$arr8[0];
		////////////Selecting customer id from noninstallment loan//////////////////////////////
		$sql33="select * from noninstallmentloan where bracod='".$_GET['bracod']."' and typofloa='".$_GET['loanamlis']."' and loanum='".$loanum."'";
		$result33=mysqli_query($con,$sql33);
		$array33 = mysqli_fetch_array($result33);
		$cusid=$array33['cusid'];
		////////FINDING Total balance to pay AMOUT//////////////////////
		$totwitamo=0;
		$totloapaid=0;
		$bal=0;
		$sql2="select sum(witamt),sum(loapaid) from noninstalment_loan_tran where typofloa='".$_GET['loanamlis']."' and 
		loanum='".$loanum."' and bracod='".$_GET['bracod']."'";
		$result2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($result2);	
		if($result2)
		{
			$array2 = mysqli_fetch_array($result2);
			if(!($array2[0]==null))
				$totwitamo=$array2[0];//Total Withdrawal Amount
			if(!($array2[1]==null))
				$totloapaid=$array2[1]; //Total Loan Paid
			$bal=$totwitamo-$totloapaid;
		}
		
		/////FINDING ALL WITHDRAWAL TRANSACTIONS//////////////////////
		$loapaid=0;
		$sql2="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,panintper,nar,
		creusenam,chenum,traby,idnum,bracod,intper,vounum,trato,traaccnum from noninstalment_loan_tran where 
		typofloa='".$_GET['loanamlis']."' and loanum='".$loanum."' and bracod='".$_GET['bracod']."' 
		and loapaid='".$loapaid."'";
		$result2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($result2);	
		if($result2)
		{
			$defamount=0;
			while($array2 = mysqli_fetch_array($result2))
			{
				$newbal=0;
				$day=0;
								if($bal>=$array2[5])
								{
									$bal=$bal-$array2[5];
									$newbal=0;
								}
								else 
								{
									$newbal=$array2[5]-$bal;
									$bal=0;
								}
								if($_GET['dat']>$array2[4])
								{
									$dat12=date_create($_GET['dat']);
									$dat13=date_create($array2[4]);
									$day=$dat12->diff($dat13)->format("%a");
									$defamo1=0;
									$defamo2=0;
									$defamo3=0;
									$defamo4=0;
									$defamo5=0;
									$defamo6=0;
									if($day<=365)
										$defamo1=$newbal;
									else if($day>365 && $day<=(365*2))
										$defamo2=$newbal;
									else if($day>(365*2) && $day<=(365*3))
										$defamo3=$newbal;
									else if($day>(365*3) && $day<=(365*4))
										$defamo4=$newbal;
									else if($day>(365*4) && $day<=(365*5))
										$defamo5=$newbal;
									else if($day>(365*5))
										$defamo6=$newbal;
									$defamount=$defamount+$newbal;
									////////////INSERTING INTO A REPORT TABLE/////////////////////////////////////
									insertdetail($loanum,$day,$defamo1,$defamo2,$defamo3,$defamo4,$defamo5,$defamo6,$cusid,$dirnam,$con);
								}
			}
		}
		/* if($defamount>0)
		{
			////////////INSERTING INTO A REPORT TABLE/////////////////////////////////////
			insertdetail($loanum,$days,$defamt,$cusid,$dirnam,$con);
		} */
	}//LOAN.NO WHILE LOOP
}///////////END INSTALLMENT LOAN

function insertdetail($loanum,$day,$defamo1,$defamo2,$defamo3,$defamo4,$defamo5,$defamo6,$cusid,$dirnam,$con)
{
	/////////////////GETTING LOANER DETAIL FROM CUSTOMER TABLE/////////////////////////////////////
		$sql9="select cusnameng,cusnamkan,pla,cas,pri,mobnum,addr1,addr2,addr3,kanaddr1,kanaddr2,
			kanaddr3,occ,pancarnum,aadcarnum,votcarnumorratcarnum,nomnameng,relwitcuseng,intnum,phonum
			from customer where cusid='".$cusid."' and bracod='".$_GET['bracod']."'";
			$result9=mysqli_query($con,$sql9);
			if($result9)
			{
				$r9=mysqli_fetch_array($result9);
				$cusnameng=$r9[0];        
				$cusnamkan=$r9[1];											
				$place=$r9[2];			
				$caste=$r9[3];		
				$priority=$r9[4];		
				$mobno=$r9[5];			
				$add1=$r9[6];			
				$add2=$r9[7];		
				$add3=$r9[8];		
				$occ=$r9[12];//occ		
				$pancarnum=$r9[13];//pancarnum		
				$aadcarnum=$r9[14];	//aadcarnum	
				$votcarnum=$r9[15];	//votcarnum
				$nomnameng=$r9[16];	//nomnameng	
				$rel=$r9[17];	//rel
				$intnum=$r9[18];	//intnum
				$dccaccnum=$r9[18];	//dccaccnum
				if($r9[9]==null)
					$kanadd1=0;			
				else 
					$kanadd1=$r9[9];
				if($r9[10]==null)
					$kanadd2=0;			
				else 
					$kanadd2=$r9[10];
				if($r9[11]==null)
					$kanadd3=0;			
				else 
					$kanadd3=$r9[11];
			}
			$sql8="select dirnamkan from masterdirector where dirnameng='".$dirnam."'
			and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			if($result8)
			{
				$r8=mysqli_fetch_array($result8); 
				if($r8[0]==null)
					$dirnamkan=0;			//16 dirkan
				else 
					$dirnamkan=$r8[0];       
			}
			$sql10="select plakan from place where plaeng='".$place."'";
			$result10=mysqli_query($con,$sql10);
			if($result10)
			{
				$r10=mysqli_fetch_array($result10);
				 if($r10[0]==null)
					$placekan=0;			//27 plakan
				else 
					$placekan=$r10[0];
			}
			
			$sql11="select caskan from caste where caseng='".$caste."'";
			$result11=mysqli_query($con,$sql11);
			if($result11)
			{
				$r11=mysqli_fetch_array($result11);
				if($r11[0]==null)				//28 caskan
					$castekan=0;
				else 
					$castekan=$r11[0];
			}
			
			$sql12="select prikan from priority where prieng='".$priority."'";
			$result12=mysqli_query($con,$sql12);
			if($result12)
			{
				$r12=mysqli_fetch_array($result12);
				if($r12[0]==null)			//29 prikan
					$prioritykan=0;
				else 
					$prioritykan=$r12[0];
			}
			
			$sql12="select occkan from occupation where occeng='".$occ."'";
			$result12=mysqli_query($con,$sql12);
			if($result12)
			{
				$r12=mysqli_fetch_array($result12);
				if($r12[0]==null)			//26 prikan
					$occkan=0;
				else 
					$occkan=$r12[0];
			}
			$sql7="select cusnameng,cusnamkan from customer where cusid='".$intnum."' and bracod='".$_GET['bracod']."'";
		$result7=mysqli_query($con,$sql7);
		if($result7)
			{
				$r7=mysqli_fetch_array($result7); 
				$intnumeng=$r7[0];       //11 $intnumeng
				if($r7[1]==null)
					$intnumkan=0;			//12 $intnumkan
				else 
				$intnumkan=$r7[1];       
			}
		//////////////////////END OF DETAIL//////////////////////////////////////////////////////
		
		//////////////Inserting Into report table///////////////////////////////////////////////////////
		$sqlins="INSERT INTO `npa_report`(`loanum`,days, `oneyea`, `twoyea`, `thryea`, `fouyea`, `fiveyea`, `fivyeaonwor`,`cusid`,`cusnameng`,
		`cusnamkan`,`pla`,`cas`,`pri`,`mobnum`,`addr1`,`addr2`,`addr3`,`kaddr1`,`kaddr2`,`kaddr3`,`palkan`,`caskan`,`prikan`,`occ`,`occkan`,
		`qua`,`quakan`,`dccaccnum`,`pancarnum`,`aadcarnum`,`ratcarnum`,`nomnam`,`relwitcus`,`intnam`,`intnamkan`,`dirnam`,`dirnamkan`) 
		VALUES('".$loanum."','".$day."','".$defamo1."','".$defamo2."','".$defamo3."','".$defamo4."','".$defamo5."','".$defamo6."','".$cusid."','".$cusnameng."',
		'".$cusnamkan."','".$place."','".$caste."','".$priority."','".$mobno."','".$add1."','".$add2."','".$add3."','".$kanadd1."','".$kanadd2."',
		'".$kanadd3."','".$placekan."','".$castekan."','".$prioritykan."','".$occ."','".$occkan."',0,0,'".$dccaccnum."','".$pancarnum."',
		'".$aadcarnum."','".$votcarnum."','".$nomnameng."','".$rel."','".$intnumeng."','".$intnumkan."','".$dirnam."','".$dirnamkan."')";
		$resultins=mysqli_query($con,$sqlins);
}

$sqlsel="select * from npa_report";
$res=mysqli_query($con,$sqlsel);
$rows=mysqli_num_rows($res);
if($rows>0)
	echo 1;
else 
{
	$error=mysqli_error($con);
	echo $error;
}

mysqli_close($con);
?>