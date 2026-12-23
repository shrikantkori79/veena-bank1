<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
////////////////Clearing the DCB Report tables/////////////////////////
$sql="delete from dcb_report";
$result=mysqli_query($con,$sql);
///////////////////////////////////////////////////////////////////////////////
if($_GET['typofloa']==1)
	$tablename="instalment_loan_tran";
else if($_GET['typofloa']==2)
	$tablename="noninstalment_loan_tran";
///////////////////////////////////////////////////////////////////////////////	
if($_GET['typofloa']==1)
{
	$sql88="select loanum from instalment_loan_tran where bracod='".$_GET['bracod']."' and 
	typofloa='".$_GET['loanamlis']."' group by loanum order by loanum";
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
		$befloapai=$arr2[0];
		$befwitamt=$arr2[1];
		$sql22="select sum(loapaid),sum(witamt) from instalment_loan_tran where bracod='".$_GET['bracod']."' and 
		typofloa='".$_GET['loanamlis']."' and loanum='".$loanum."' and casdat between '".$_GET['sdat']."'
		and '".$_GET['edat']."'";
		$result22=mysqli_query($con,$sql22);
		$arr22 = mysqli_fetch_array($result22);
		$witloapai=$arr22[0];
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
		$beftotinsamo=0;
		$wittotinsamo=0;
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
				//$mydate=date_create($mydate);
				//echo $mydate->format("d")."-".$mydate->format("m")."-".$mydate->format("Y")."++";
				if($mydate<$stadat)
				{
					//echo $j."=".$insamo3."++";
					$beftotinsamo=$beftotinsamo+$insamo3;
				}
				//getting Chalti demand amount
				if($mydate>=$stadat && $mydate<=$enddat)
				{
					$wittotinsamo=$wittotinsamo+$insamo3;
				}
		}//END OF NO.OF INSTALLMENT LOOP
		$demchalti=0;
		$demsusti=0;
		$colsusti=0;
		$colchalti=0;
		//echo $befloapai."||".$witloapai."||".$beftotinsamo."||".$wittotinsamo."||";
		$outstabefbal=$befloapai-$beftotinsamo;
		/////////////Condition 1:No Susti Found///////////////////////////////
		if($outstabefbal>0)
		{
			$demsusti=0;
			if($outstabefbal>=$wittotinsamo)
				$demchalti=0;
			else
				$demchalti=$wittotinsamo-$outstabefbal;
			if($demchalti>=$witloapai)
				$colchalti=$witloapai;
			else
				$colchalti=$demchalti;
		}
		else if($outstabefbal<0)
		{
			$demchalti=$wittotinsamo;
			$demsusti=$beftotinsamo-$befloapai;
			if($demsusti<=$witloapai)
			{
				$colsusti=$demsusti;
				$balwitloapai=$witloapai-$demsusti;
				if($balwitloapai<=$wittotinsamo)
					$colchalti=$balwitloapai;
				else
					$colchalti=$wittotinsamo;
			}
			else
			{
				$colsusti=$witloapai;
				$colchalti=0;
			}
		}
		else if($outstabefbal==0)
		{
			$demsusti=0;
			$colsusti=0;
			$demchalti=$wittotinsamo;
			if($wittotinsamo>$witloapai)
				$colchalti=$witloapai;
			else
				$colchalti=$wittotinsamo;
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
		//echo $demsusti."||";
		////////////////END OF BALANCE/////////////////////////////////////////////////////////////////
		////////////INSERTING INTO A REPORT TABLE/////////////////////////////////////
		insertdetail($loanum,$demsusti,$demchalti,$totdem,$colsusti,$colchalti,$totcol,$sustibal,$chaltibal,$bal,$cusid,
		$dirnam,$con);
	}//END OF NO.OF Loan.No LOOP
}
else if($_GET['typofloa']==2)
{
	$sql88="select loanum from noninstalment_loan_tran where bracod='".$_GET['bracod']."' and 
	typofloa='".$_GET['loanamlis']."' group by loanum order by loanum";
	$result88=mysqli_query($con,$sql88);
	while($arr8 = mysqli_fetch_array($result88))
	{
		$loanum=$arr8[0];
		$demchalti=0;
		$demsusti=0;
		$colsusti=0;
		$colchalti=0;
			////////FINDING DEMAND,COLLECTION AND BALANCE AMOUT//////////////////////
			$befwitamo=0;
			$befloapai=0;
			$sql2="select sum(loapaid) from noninstalment_loan_tran where typofloa='".$_GET['loanamlis']."' and 
			loanum='".$loanum."' and bracod='".$_GET['bracod']."' and casdat<'".$_GET['sdat']."'";
			$result2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($result2);	
			if($result2)
			{
				$array2 = mysqli_fetch_array($result2);
				if(!($array2[0]==null))
					$befloapai=$array2[0];//Total Loan Paid
			}
			$sql26="select sum(witamt) from noninstalment_loan_tran where typofloa='".$_GET['loanamlis']."' and 
			loanum='".$loanum."' and bracod='".$_GET['bracod']."' and duedat<'".$_GET['sdat']."'";
			$result26=mysqli_query($con,$sql26);
			$row26=mysqli_num_rows($result26);	
			if($result26)
			{
				$array26 = mysqli_fetch_array($result26);
				if(!($array26[0]==null))
					$befwitamo=$array26[0];//Total Loan Paid
			}
			
			$witwitamo=0;
			$witloapai=0;
			$sql24="select sum(loapaid) from noninstalment_loan_tran where typofloa='".$_GET['loanamlis']."' and 
			loanum='".$loanum."' and bracod='".$_GET['bracod']."' and casdat between '".$_GET['sdat']."' and 
			'".$_GET['edat']."'";
			$result24=mysqli_query($con,$sql24);
			$row24=mysqli_num_rows($result24);	
			if($result24)
			{
				$array24 = mysqli_fetch_array($result24);
				if(!($array24[0]==null))
					$witloapai=$array24[0]; //Total Loan Paid	
			}
			$sql28="select sum(witamt) from noninstalment_loan_tran where typofloa='".$_GET['loanamlis']."' and 
			loanum='".$loanum."' and bracod='".$_GET['bracod']."' and duedat between '".$_GET['sdat']."' and 
			'".$_GET['edat']."'";
			$result28=mysqli_query($con,$sql28);
			$row28=mysqli_num_rows($result28);	
			if($result28)
			{
				$array28 = mysqli_fetch_array($result28);
				if(!($array28[0]==null))
					$witwitamo=$array28[0]; //Total Loan Paid	
			}
		//////////////DCB CALCULATION///////////////////////////
		$beftotinsamo=$befwitamo;
		$wittotinsamo=$witwitamo;
		//echo $befloapai."||".$witloapai."||".$beftotinsamo."||".$wittotinsamo."||";
		$outstabefbal=$befloapai-$beftotinsamo;
		/////////////Condition 1:No Susti Found///////////////////////////////
		if($outstabefbal>0)
		{
			$demsusti=0;
			if($outstabefbal>=$wittotinsamo)
				$demchalti=0;
			else
				$demchalti=$wittotinsamo-$outstabefbal;
			if($demchalti>=$witloapai)
				$colchalti=$witloapai;
			else
				$colchalti=$demchalti;
		}
		else if($outstabefbal<0)
		{
			$demchalti=$wittotinsamo;
			$demsusti=$beftotinsamo-$befloapai;
			if($demsusti<=$witloapai)
			{
				$colsusti=$demsusti;
				$balwitloapai=$witloapai-$demsusti;
				if($balwitloapai<=$wittotinsamo)
					$colchalti=$balwitloapai;
				else
					$colchalti=$wittotinsamo;
			}
			else
			{
				$colsusti=$witloapai;
				$colchalti=0;
			}
		}
		else if($outstabefbal==0)
		{
			$demsusti=0;
			$colsusti=0;
			$demchalti=$wittotinsamo;
			if($wittotinsamo>$witloapai)
				$colchalti=$witloapai;
			else
				$colchalti=$wittotinsamo;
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
			//////////////////////////////////////////////////////////////////////////////////////////////////
			//////////FINDING NON_INSTALLMENT DETAILS///////////////////////////////////////////////////////////
			$sql1="select cusid,dirnam  from noninstallmentloan where typofloa='".$_GET['loanamlis']."' and 
			loanum='".$loanum."' and bracod='".$_GET['bracod']."'";
			$result1=mysqli_query($con,$sql1);	
			if($result1)
			{
				$array1 = mysqli_fetch_array($result1);
				$cusid=$array1[0];   //Customer ID
				$dirnam=$array1[1];   //Director name
			}
		////////////INSERTING INTO A REPORT TABLE/////////////////////////////////////
		insertdetail($loanum,$demsusti,$demchalti,$totdem,$colsusti,$colchalti,$totcol,$sustibal,$chaltibal,$bal,$cusid,
		$dirnam,$con);
	}//LOAN.NO WHILE LOOP
}///////////END INSTALLMENT LOAN

function insertdetail($loanum,$sustidem,$chaltidem,$totdem,$susticol,$chalticol,$totcol,$sustibal,$chaltibal,$bal,$cusid,
			$dirnam,$con)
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
		//echo $sustidem."||".$chaltidem."||".$susticol."||".$chalticol."||";
		//////////////Inserting Into report table///////////////////////////////////////////////////////
		if(!($sustidem==0 && $chaltidem==0 && $susticol==0 && $chalticol==0))
		{
			$sqlins="INSERT INTO `dcb_report`(`loanum`,`demsusti`,`demchalti`,`demtot`,`colsusti`,`colchalti`,`coltot`,`balsusti`,
			`balchalti`,`baltot`,`cusid`,`cusnameng`,`cusnamkan`,`pla`,`cas`,`pri`,`mobnum`,`addr1`,`addr2`,`addr3`,`kaddr1`,
			`kaddr2`,`kaddr3`,`palkan`,`caskan`,`prikan`,`occ`,`occkan`,`qua`,`quakan`,`dccaccnum`,`pancarnum`,`aadcarnum`,
			`ratcarnum`,`nomnam`,`relwitcus`,`intnam`,`intnamkan`,`dirnam`,`dirnamkan`) VALUES('".$loanum."','".$sustidem."',
			'".$chaltidem."','".$totdem."','".$susticol."','".$chalticol."','".$totcol."','".$sustibal."','".$chaltibal."',
			'".$bal."','".$cusid."','".$cusnameng."','".$cusnamkan."','".$place."','".$caste."','".$priority."','".$mobno."',
			'".$add1."','".$add2."','".$add3."','".$kanadd1."','".$kanadd2."','".$kanadd3."','".$placekan."','".$castekan."',
			'".$prioritykan."','".$occ."','".$occkan."',0,0,'".$dccaccnum."','".$pancarnum."','".$aadcarnum."','".$votcarnum."'
			,'".$nomnameng."','".$rel."','".$intnumeng."','".$intnumkan."','".$dirnam."','".$dirnamkan."')";
			$resultins=mysqli_query($con,$sqlins);
		}
}

$sqlsel="select * from dcb_report";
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