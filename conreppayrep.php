<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
//Selecting Report Sub-Heads 
$sql9="select engnam,kannam from report_heads";
$result9=mysqli_query($con,$sql9);
$i=0;
while($res9=mysqli_fetch_array($result9))
{
	$engnam[$i]=$res9[0];
	$kannam[$i]=$res9[1];
	$i++;
} 

//Clearing receiptpayment table
$sql="delete from receiptpayment";
$result=mysqli_query($con,$sql);

//////////////////////////Share///////////////////////////////////////////////
$sql1="select shanam,bracod from sharetran group by bracod,shanam";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //Share Name While
		$shaeng="<b>BRANCH ".$r1[1].": </b>".$r1[0];
			$bracod=$r1[1];
		//fetching share Kannada Name
			$sql77="select shanamkan from mastershare where 
			bracod='".$bracod."' and shanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$shakan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$shakan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r77[0]; //share Kannada Name
			}
				
//finding credit AND Debit On this Date wrt cash and contra					
	$cre=1; 
$sql2="select sum(facval*numofsha),sum(entfee),sum(sercha),sum(mis) from sharetran 
where bracod='".$bracod."' and shanam='".$r1[0]."' and dat between '".$_GET['dat']."'
 and  '".$_GET['enddat']."' and debcre='".$cre."'";
$res2=mysqli_query($con,$sql2);
$row2=mysqli_num_rows($res2);
$shacre2=0;
$entcas=0;
$sercas=0;
$miscas=0;
if($row2>0)
{
	$r2=mysqli_fetch_array($res2);
	$shacre2=$r2[0];
	if(!$r2[1]==null)
		$entcas=$r2[1];
	if(!$r2[2]==null)
		$sercas=$r2[2];
	if(!$r2[3]==null)
		$miscas=$r2[3];	
}
///////////////DEBIT/////////////////////
$deb=2; //debit
$sql3="select sum(facval*numofsha) from sharetran where bracod='".$bracod."' 
and   shanam='".$r1[0]."' and debcre='".$deb."' and dat between '".$_GET['dat']."'
 and  '".$_GET['enddat']."'";
$res3=mysqli_query($con,$sql3);
$row3=mysqli_num_rows($res3);
if($row3>0)
{
	$r3=mysqli_fetch_array($res3);
	$shadeb2=0;
	if(!$r3[0]==null)
	$shadeb2=$r3[0];
}

	//Inserting Data into generalledger table
					//1.Share CR/DR
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$shaeng."','".$shakan."'
					,'".$shacre2."','".$shadeb2."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					//2.Share  entfee
					$shaeng1=$shaeng." ".$engnam[0];
					$shakan1=$shakan." ".$kannam[0];
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$shaeng1."','".$shakan1."'
					,'".$entcas."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					//3.Share  sercha
					$shaeng2=$shaeng." ".$engnam[1];
					$shakan2=$shakan." ".$kannam[1];
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$shaeng2."','".$shakan2."'
					,'".$sercas."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					//4.Share  mis
					$shaeng3=$shaeng." ".$engnam[2];
					$shakan3=$shakan." ".$kannam[2];
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$shaeng3."','".$shakan3."'
					,'".$miscas."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
	}//End of Share Name while

}//end of if

////////////////////////////////////SB Transaction////////////////////////////
 $sql1="select typofsb,bracod from sbtra  group by bracod,typofsb";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sbeng="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where bracod='".$bracod."' 
			and deptypeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$sbkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$sbkan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r77[0]; //SB Kannada Name
			}
				
//finding credit AND Debit On this Date wrt cash and contra
	$sql5="select sum(credit),sum(debit) from sbtra where bracod='".$bracod."'
	and dat between '".$_GET['dat']."' and '".$_GET['enddat']."' and typofsb='".$r1[0]."'";
	$res5=mysqli_query($con,$sql5);
	$row5=mysqli_num_rows($res5);
	$sbcre2=0;
	$sbdeb2=0;
if($row5>0)
{
	$r5=mysqli_fetch_array($res5);
	if(!$r5[0]==null)
		$sbcre2=$r5[0];
	if(!$r5[1]==null)
		$sbdeb2=$r5[1];
}

	//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$sbeng."','".$sbkan."',
					'".$sbcre2."','".$sbdeb2."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
	}//End of Share Name while

}//end of if
////////////////////////////////////SB Create Account////////////////////////////
 $sql1="select typofsb,bracod from depositsbnew group by bracod,typofsb";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sbeng="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where bracod='".$bracod."' 
			and deptypeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$sbkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$sbkan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r77[0]; //SB Kannada Name
			}
				
//finding credit AND Debit On this Date wrt cash and contra
	$sql5="select sum(pasfee),sum(entfee),sum(mis) from depositsbnew where bracod='".$bracod."'
	and depdat between '".$_GET['dat']."' and '".$_GET['enddat']."' and typofsb='".$r1[0]."'";
	$res5=mysqli_query($con,$sql5);
	$row5=mysqli_num_rows($res5);
	$sbpasfee=0;
	$sbentfee=0;
	$sbmis=0;
if($row5>0)
{
	$r5=mysqli_fetch_array($res5);
	if(!$r5[0]==null)
		$sbpasfee=$r5[0];
	if(!$r5[1]==null)
		$sbentfee=$r5[1];
	if(!$r5[2]==null)
		$sbmis=$r5[2];
}

	//Inserting Data into generalledger table
					//1.passfee					
					$sbeng1=$sbeng." ".$engnam[3];
					$sbkan1=$sbkan." ".$kannam[3];
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$sbeng1."','".$sbkan1."',
					'".$sbpasfee."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					//2.entfee					
					$sbeng2=$sbeng." ".$engnam[0];
					$sbkan2=$sbkan." ".$kannam[0];
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$sbeng2."','".$sbkan2."',
					'".$sbentfee."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					//3.Miscellaneous					
					$sbeng3=$sbeng." ".$engnam[2];
					$sbkan3=$sbkan." ".$kannam[2];
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$sbeng3."','".$sbkan3."',
					'".$sbmis."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
	}//End of Share Name while

}//end of if
////////////////////////////////////SB Interest////////////////////////////
 $sql1="select typofsb,bracod from sbinterest group by bracod,typofsb";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		//$sbeng=$r1[0]." Interest";
		$sbeng="<b>BRANCH ".$r1[1].": </b>".$r1[0]." ".$engnam[6];
		$bracod=$r1[1];
		//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where bracod='".$bracod."' 
			and deptypeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$sbkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$sbkan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r77[0]." ".$kannam[6]; //SB Kannada Name
			}
				
//finding credit AND Debit On this Date wrt cash and contra
	$sql5="select sum(amo) from sbinterest where bracod='".$bracod."'
	and dat between '".$_GET['dat']."' and '".$_GET['enddat']."' and typofsb='".$r1[0]."'";
	$res5=mysqli_query($con,$sql5);
	$row5=mysqli_num_rows($res5);
	$sbdeb2=0;
if($row5>0)
{
	$r5=mysqli_fetch_array($res5);
	if(!$r5[0]==null)
		$sbdeb2=$r5[0];
}

	//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$sbeng."','".$sbkan."',
					0,'".$sbdeb2."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
	}//End of Share Name while

}//end of if

////////////////////////////////////TERM DEPOSIT ACCOUNT////////////////////////////
$sql1="select typofterm,bracod from deposittermnew group by bracod,typofterm";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$tereng="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching kannada name of depotype 
		$sql4="select terdepnamkan from mastertermdeposite where 
		terdepnameng='".$r1[0]."' and bracod='".$bracod."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4==1)
		{
			$r4=mysqli_fetch_array($result4);
			$terkan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r4[0];
		}
		else if($row4==0)
			$terkan=0;
		
//finding credit AND Debit On this Date wrt cash and contra
						
	$sql7="select sum(depamo) from deposittermnew where bracod='".$bracod."'
and casdat between '".$_GET['dat']."' and '".$_GET['enddat']."' and typofterm='".$r1[0]."'";
$res7=mysqli_query($con,$sql7);
$row7=mysqli_num_rows($res7);
$tdnam="TD";
$tdcre2=0;
if($row7>0)
{
	$r7=mysqli_fetch_array($res7);
	if(!$r7[0]==null)
		$tdcre2=$r7[0];					
}

$sql8="select sum(witamo),sum(misamo),sum(witintamo),sum(sbintamo) from deposittermnew 
where bracod='".$bracod."' and witdat between '".$_GET['dat']."'
 and  '".$_GET['enddat']."' and typofterm='".$r1[0]."'";
$res8=mysqli_query($con,$sql8);
$row8=mysqli_num_rows($res8);
$tddeb=0;
$witamo=0;
$misamocas=0;
$sbintamocas=0;
$intamocas=0;
if($row8>0)
{
	$r8=mysqli_fetch_array($res8);
	if(!$r8[0]==null)
		$witamo=$r8[0];
	if(!$r8[1]==null)
							$misamocas=$r8[1];
						if(!$r8[2]==null)
							$intamocas=$r8[2];
						if(!$r8[3]==null)
							$sbintamocas=$r8[3];
}

 $sql9="select sum(traamo) from mistransaction where bracod='".$bracod."' and
 casdat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofterm='".$r1[0]."'";
 $res9=mysqli_query($con,$sql9);
$row9=mysqli_num_rows($res9);
$misdeb=0;
if($row9>0)
{
	$r9=mysqli_fetch_array($res9);
	if(!$r9[0]==null)
		$misdeb=$r9[0];
} 
					$tddeb=$witamo;	
					//Inserting Data into maincashbook table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$tereng."','".$terkan."'
					,'".$tdcre2."','".$tddeb."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					$tdint=0;
					$tdint=$intamocas+$sbintamocas;
					/* $tereng1=$tereng." Interest";
					$terkan1=$terkan." Interest"; */
					$tereng1=$tereng." ".$engnam[6];
					$terkan1=$terkan." ".$kannam[6];
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$tereng1."','".$terkan1."'
					,0,'".$tdint."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					/* $tereng2=$tereng." MIS Amt";
					$terkan2=$terkan." MIS Amt"; */
					$tereng2=$tereng." ".$engnam[4];
					$terkan2=$terkan." ".$kannam[4]; 
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$tereng2."','".$terkan2."'
					,0,'".$misdeb."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}//End of Share Name while

}//end of if	
		
////////////////////////////////////Fixed DEPOSIT ACCOUNT////////////////////////////
$sql1="select typoffd,bracod from depositfdnew group by bracod,typoffd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$fdeng="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching kannada name of depotype 
		$sql4="select fixdepnamkan from masterfd where 
		fixdepnameng='".$r1[0]."' and bracod='".$bracod."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4==1)
		{
			$r4=mysqli_fetch_array($result4);
			$fdkan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r4[0];
		}
		else if($row4==0)
			$fdkan=0;
		
//finding credit AND Debit On this Date wrt cash and contra			
	$sql11="select sum(depamo) from depositfdnew where bracod='".$bracod."'
and casdat between '".$_GET['dat']."' and  '".$_GET['enddat']."'
 and typoffd='".$r1[0]."' ";
$res11=mysqli_query($con,$sql11);
$row11=mysqli_num_rows($res11);
$fdnam="FD";
$fdcre=0;
if($row11>0)
{
	$r11=mysqli_fetch_array($res11);
	if(!$r11[0]==null)
		$fdcre=$r11[0];					
}

$sql12="select sum(witamo),sum(witintamo),sum(sbintamo) from depositfdnew where 
bracod='".$bracod."' and witdat between '".$_GET['dat']."' and  '".$_GET['enddat']."'
 and typoffd='".$r1[0]."'";
$res12=mysqli_query($con,$sql12);
$row12=mysqli_num_rows($res12);
$fddeb=0;
$witamo1=0;
$witintamo1=0;
$sbintamo1=0;
if($row12>0)
{
	$r12=mysqli_fetch_array($res12);
	if(!$r12[0]==null)
		$witamo1=$r12[0];
	/* if(!$r12[1]==null)
		$witintamo1=$r12[1]; */
	if(!$r12[2]==null)
		$sbintamo1=$r12[2];
}
						//FD Provision
						$provob=0;
						$sql9="select sum(intamo) from fdprovision where bracod='".$bracod."' and
						prodat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typoffd='".$r1[0]."'";
						 $res9=mysqli_query($con,$sql9);
						$row9=mysqli_num_rows($res9);
						$provcb=0;
						if($row9>0)
						{
							$r9=mysqli_fetch_array($res9);
							if(!$r9[0]==null)
								$provob=$r9[0];
						}
						
					$fddeb=$witamo1;
					
					$sql9="select matdat,witdat,witintamo from depositfdnew where witdat between '".$_GET['dat']."' and 
					'".$_GET['enddat']."' and typoffd='".$r1[0]."' and bracod='".$bracod."'";
						$result9=mysqli_query($con,$sql9);
						while($r9=mysqli_fetch_array($result9))
						{
							if($r9[1]>=$r9[0])
							{
								//$fdcre=$fdcre+$witintamo1; //wit int amt
								$fdcre=$fdcre+$r9[2]; //wit int amt
								//$fddeb=$fddeb+$witintamo1;
								$fddeb=$fddeb+$r9[2];
							}
						}
						
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$fdeng."','".$fdkan."',
					'".$fdcre."','".$fddeb."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					$fdint=0;
					$totcr=0;
					$totdr=0;
					
					///////////////TAKING INTEREST AMOUNT OF WITHDRAWAL////////////
					$sqlw="select witintamo from depositfdnew where bracod='".$bracod."' and 
					witdat between '".$_GET['dat']."' and '".$_GET['enddat']."' and typoffd='".$r1[0]."'";
					$record=mysqli_query($con,$sqlw);
					while($arr=mysqli_fetch_array($record))
					{
						if($arr[0]>=0)
							$totdr=$totdr+$arr[0];
						else
							$totcr=$totcr+$arr[0];
					}
					//////////////////////////////////////////////////////////////////
					$totdr=$totdr+$sbintamo1;
					$totcr=$totcr-($totcr*2);
						
					/* $fdeng1=$fdeng." Interest"; 
					$fdkan1=$fdkan." Interest";  */
					$fdeng1=$fdeng." ".$engnam[6]; 
					$fdkan1=$fdkan." ".$kannam[6]; 
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$fdeng1."','".$fdkan1."',
					'".$totcr."','".$totdr."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					$fdproamt=0;
					$fdproamt=$provob;
					/* $fdeng2=$fdeng." Provision Amt";
					$fdkan2=$fdkan." Provision Amt"; */
					$fdeng2=$fdeng." ".$engnam[5]; 
					$fdkan2=$fdkan." ".$kannam[5];
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$fdeng2."','".$fdkan2."',
					0,'".$fdproamt."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					////////////provamount Jamma/////////////
					$fdeng2=$fdeng; 
					$fdkan2=$fdkan;
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$fdeng2."','".$fdkan2."',
					'".$fdproamt."',0)";
					$result55=mysqli_query($con,$sql55);
					
	}//End of Share Name while

}//end of if
	
///////////////////////////////PIGMY//////////////////////////////////////////////
//1.Pigmy Agent Posting
$sql1="select typofpig,bracod from pigmyagentposting group by bracod,typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //PIGMY Name While
		$pigeng="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching Pigmy Kannada Name
			$sql77="select pigdepkan from masterpigmy where 
			bracod='".$bracod."' and pigdepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$pigkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$pigkan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r77[0]; //pigmy Kannada Name
			}
	
//finding credit AND Debit On this Date wrt cash and contra											
//1.Pigmy Agent Posting
$sql14="select sum(credit),sum(debit) from pigmyagentposting where bracod='".$bracod."'
and tradat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofpig='".$r1[0]."' ";
$res14=mysqli_query($con,$sql14);
$row14=mysqli_num_rows($res14);
$heanam="pig age pos";
$credit5=0;
$debit5=0;
if($row14>0)
{
	$r14=mysqli_fetch_array($res14);
	if(!$r14[0]==null)
		$credit5=$r14[0];
	if(!$r14[1]==null)
		$debit5=$r14[1];
}
				
						/* $pigeng1=$pigeng." Agent Posting";
						$pigkan1=$pigkan." Agent Posting"; */
						$pigeng1=$pigeng." ".$engnam[12];
						$pigkan1=$pigkan." ".$kannam[12];
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$pigeng1."','".$pigkan1."',
					'".$credit5."','".$debit5."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
	}//End of Share Name while

}//end of if

//////2.Pigmy Account Posting
$sql1="select typofpig,bracod from pigmyaccountposting group by bracod,typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  
		$pigeng="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching Pigmy Kannada Name
			$sql77="select pigdepkan from masterpigmy where 
			bracod='".$bracod."' and pigdepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$pigkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$pigkan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r77[0]; //pigmy Kannada Name
			}
			$sql11="select agenum from pigmyaccountposting where bracod='".$bracod."' and tradat between 
			'".$_GET['dat']."' and  '".$_GET['enddat']."' and typofpig='".$r1[0]."'  group by agenum 
			order by agenum";
		$res11=mysqli_query($con,$sql11);
		while($r11=mysqli_fetch_array($res11))
		{
				//finding credit AND Debit On this Date wrt cash and contra
				$sql16="select sum(credit),sum(debit) from pigmyaccountposting where bracod='".$bracod."' and tradat 
				between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofpig='".$r1[0]."' and agenum='".$r11[0]."' ";
				$res16=mysqli_query($con,$sql16);
				$row16=mysqli_num_rows($res16);
				$credit6=0;
				$debit6=0;
				if($row16>0)
				{
					$r16=mysqli_fetch_array($res16);
					if(!$r16[0]==null)
						$credit6=$r16[0];
					if(!$r16[1]==null)
						$debit6=$r16[1];
				}

					/* $pigeng1=$pigeng." Account Posting";
					$pigkan1=$pigkan." Account Posting"; */
					$pigeng1=$pigeng." AGENT No: ".$r11[0]." ".$engnam[11];
						$pigkan1=$pigkan."  ಏಜೆಂಟ ನಂ:  ".$r11[0]." ".$kannam[11];
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$pigeng1."','".$pigkan1."',
					'".$credit6."','".$debit6."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;	
		}
	}//End of Share Name while

}//end of if

////////3.Pigmy Close
 $sql1="select typofpig,bracod from depositpigmynew group by bracod,typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
		$pigeng7="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
			//fetching Pigmy Kannada Name
			$sql77="select pigdepkan from masterpigmy where 
			bracod='".$bracod."' and pigdepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$pigkan7=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$pigkan7="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r77[0]; //pigmy Kannada Name
			}
			
$sql17="select sum(intamo),sum(misc),sum(comamo) from depositpigmynew where bracod='".$bracod."'
and clodat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofpig='".$r1[0]."' ";
$res17=mysqli_query($con,$sql17);
$row17=mysqli_num_rows($res17);
$cloamo1=0;
$intamo1=0;
$misc1=0;
$com1=0;
if($row17>0)
{
	$r17=mysqli_fetch_array($res17);
	if(!$r17[0]==null)
		$intamo1=$r17[0];
	if(!$r17[1]==null)
		$misc1=$r17[1];
	if(!$r17[2]==null)
		$com1=$r17[2];
}

			$sql67="select agenum from depositpigmynew where bracod='".$bracod."'
		and clodat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofpig='".$r1[0]."'
		group by agenum order by agenum";
		$res67=mysqli_query($con,$sql67);
	while($r67=mysqli_fetch_array($res67))
	{
		$sql97="select sum(cloamo) from depositpigmynew where bracod='".$bracod."' and 
		agenum='".$r67[0]."'
		and clodat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofpig='".$r1[0]."' ";
		$res97=mysqli_query($con,$sql97);
		$r97=mysqli_fetch_array($res97);
		if(!$r97[0]==null)
			$cloamo1=$r97[0];
		/* $pigeng1=$pigeng7." Close Amount";
					$pigkan1=$pigkan7." Close Amount"; */
					$pigeng1=$pigeng7." AGENT No: ".$r67[0]." ".$engnam[13];
					$pigkan1=$pigkan7."  ಏಜೆಂಟ ನಂ:  ".$r67[0]." ".$kannam[13];
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$pigeng1."','".$pigkan1."',
					0,'".$cloamo1."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}
		

					
					
					/* $pigeng1=$pigeng7." Miscellaneous";
					$pigkan1=$pigkan7." Miscellaneous"; */
					$pigeng1=$pigeng7." ".$engnam[2];
					$pigkan1=$pigkan7." ".$kannam[2];
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$pigeng1."','".$pigkan1."',
					'".$misc1."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					/* $pigeng1=$pigeng7." Commission Received";
					$pigkan1=$pigkan7." Commission Received"; */
					$pigeng1=$pigeng7." ".$engnam[9];
					$pigkan1=$pigkan7." ".$kannam[9];
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$pigeng1."','".$pigkan1."',
					'".$com1."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					/* $pigeng1=$pigeng7." Interest Amount";
					$pigkan1=$pigkan7." Interest Amount"; */
					$pigeng1=$pigeng7." ".$engnam[6];
					$pigkan1=$pigkan7." ".$kannam[6];
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$pigeng1."','".$pigkan1."',
					0,'".$intamo1."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
	}//End of Share Name while

}//end of if
			
//4.Pigmy Agent Commission
$sql1="select typofpig,bracod from pigmyagentcommision group by bracod,typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  
		$pigeng6="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching Pigmy Kannada Name
			$sql77="select pigdepkan from masterpigmy where 
			bracod='".$bracod."' and pigdepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$pigkan6=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$pigkan6="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r77[0]; //pigmy Kannada Name
			}
		
//finding credit AND Debit On this Date wrt cash and contra						
$sql18="select sum(comamo) from pigmyagentcommision where bracod='".$bracod."'
and tradat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofpig='".$r1[0]."'";
$res18=mysqli_query($con,$sql18);
$row18=mysqli_num_rows($res18);
$comamo=0;
if($row18>0)
{
	$r18=mysqli_fetch_array($res18);
	if(!$r18[0]==null)
		$comamo=$r18[0];
}
					
					/* $pigeng1=$pigeng6." Agent Commission ";
					$pigkan1=$pigkan6." Agent Commission "; */
					$pigeng1=$pigeng6." ".$engnam[10];
						$pigkan1=$pigkan6." ".$kannam[10];
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$pigeng1."','".$pigkan1."',
					0,'".$comamo."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}//End of Share Name while

}//end of if 

////////////////////////////RD////////////////////////////////////////
//1.Create new RD
$sql1="select typofrd,bracod from rddeposit group by bracod,typofrd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //RD Agent no While
		$rdeng7="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where 
			bracod='".$bracod."' and rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan7=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan7="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r77[0]; //RD Kannada Name
			}
			
//finding credit On this Date wrt cash and contra
$sql20="select sum(credit) from rddeposit where bracod='".$bracod."'
and tradat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofrd='".$r1[0]."' ";
$res20=mysqli_query($con,$sql20);
$row20=mysqli_num_rows($res20);
$credit2=0;
if($row20>0)
{
	$r20=mysqli_fetch_array($res20);
	if(!$r20[0]==null)
		$credit2=$r20[0];
}
				
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$rdeng7."','".$rdkan7."',
					'".$credit2."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}//End of Share Name while

}//end of if

 //2.RD Agent Commission
$sql1="select typofrd,bracod from rdagentcommision group by bracod,typofrd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //RD Name While
		$rdeng8="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];		
			//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where 
			bracod='".$bracod."' and rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan8=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan8=$r77[0]; //RD Kannada Name
			}
			
//finding credit AND Debit On this Date wrt cash and contra			
$sql21="select sum(comamo) from rdagentcommision where bracod='".$bracod."'
and tradat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofrd='".$r1[0]."' ";
$res21=mysqli_query($con,$sql21);
$row21=mysqli_num_rows($res21);
$rddeb2=0;
if($row21>0)
{
	$r21=mysqli_fetch_array($res21);
	if(!$r21[0]==null)
		$rddeb2=$r21[0];
}
					
					/* $rdeng9=$rdeng8." Agent Commission";
					$rdkan9=$rdkan8." Agent Commission"; */
					$rdeng9=$rdeng8." ".$engnam[10];
						$rdkan9=$rdkan8." ".$kannam[10];
					//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$rdeng9."','".$rdkan9."',
					0,'".$rddeb2."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}//End of Share Name while

}//end of if 

//3.RD close
$sql1="select typofrd,bracod from depositrdnew group by bracod,typofrd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //RD Agent no While
		$rdeng7="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
			//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where 
			bracod='".$bracod."' and rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan7=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan7="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r77[0]; //RD Kannada Name
			}
			
	$sql22="select sum(cloamo),sum(intamo),sum(misc) from depositrdnew where bracod='".$bracod."'
and clodat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and typofrd='".$r1[0]."' ";
$res22=mysqli_query($con,$sql22);
$row22=mysqli_num_rows($res22);
$cloamo2=0;
$intamo2=0;
$misc2=0;
if($row22>0)
{
	$r22=mysqli_fetch_array($res22);
	if(!$r22[0]==null)
		$cloamo2=$r22[0];
	if(!$r22[1]==null)
		$intamo2=$r22[1];
	if(!$r22[2]==null)
		$misc2=$r22[2];
}
$cloamo2=$cloamo2;
					/* $rdeng1=$rdeng7." Close Amount";
					$rdkan1=$rdkan7." Close Amount"; */
					$rdeng1=$rdeng7." ".$engnam[13];
						$rdkan1=$rdkan7." ".$kannam[13];
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$rdeng1."','".$rdkan1."',
					0,'".$cloamo2."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;	

$rdintamt=0;					
$rdintamt=$intamo2;
					/* $rdeng1=$rdeng7." Interest";
					$rdkan1=$rdkan7." Interest"; */
					$rdeng1=$rdeng7." ".$engnam[6];
						$rdkan1=$rdkan7." ".$kannam[6];
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$rdeng1."','".$rdkan1."',
					0,'".$rdintamt."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;						
	}//End of Share Name while

}//end of if
				
/////////////////////Installment Loan////////////////////////
$sql1="select typofloa,bracod from instalment_loan_tran group by bracod,typofloa";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{
		$loaeng11="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching kannada name of depotype 
		$typofloa=1;
		$sql4="select loanamkan from loanmaster where loanameng='".$r1[0]."' 
		and bracod='".$bracod."' and typofloa='".$typofloa."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4==1)
		{
			$r4=mysqli_fetch_array($result4);
			$loakan11="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r4[0];
		}
		else if($row4==0)
			$loakan11=0;
		
//finding credit AND Debit On this Date wrt cash and contra
$sql23="select sum(loapaid),sum(witamt),sum(intpaid),sum(panintpaid),sum(misc) from 
instalment_loan_tran where bracod='".$bracod."' and casdat between 
'".$_GET['dat']."' and  '".$_GET['enddat']."' and typofloa='".$r1[0]."'";
$res23=mysqli_query($con,$sql23);
$row23=mysqli_num_rows($res23);
$insloacre2=0;
$insloadeb2=0;
$intpai=0;
$panint=0;
$misc=0;
if($row23>0)
{
	$r23=mysqli_fetch_array($res23);
	if(!$r23[0]==null)
	$insloacre2=$r23[0];
	if(!$r23[1]==null)
		$insloadeb2=$r23[1];
	if(!$r23[2]==null)
		$intpai=$r23[2];
	if(!$r23[3]==null)
		$panint=$r23[3];
	if(!$r23[4]==null)
		$misc=$r23[4];
}
$insloacre2=$insloacre2;				
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$loaeng11."','".$loakan11."',
					'".$insloacre2."','".$insloadeb2."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
						/* $loaengint=$loaeng11." Interest";			
						$loaengintkan=$loakan11." Interest"; */
							$loaengint=$loaeng11." ".$engnam[6];			
						$loaengintkan=$loakan11." ".$kannam[6];						
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$loaengint."','".$loaengintkan."',
					'".$intpai."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					/* $loaengpi=$loaeng11." Panel Interest";			
					$loaengpikan=$loakan11." Panel Interest"; */
					$loaengpi=$loaeng11." ".$engnam[8];			
					$loaengpikan=$loakan11." ".$kannam[8];					
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$loaengpi."','".$loaengpikan."',
					'".$panint."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					/* $loaengms=$loaeng11." Miscellaneous";			
					$loaengmskan=$loakan11." Miscellaneous"; */	
					$loaengms=$loaeng11." ".$engnam[2];			
					$loaengmskan=$loakan11." ".$kannam[2];
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$loaengms."','".$loaengmskan."',
					'".$misc."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}//End of Share Name while

}//end of if
				
/////////////////////Non-Installment Loan////////////////////////
$sql1="select typofloa,bracod from noninstalment_loan_tran group by bracod,typofloa";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{
		$loaeng11="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching kannada name of depotype 
		$typofloa=2;
		$sql4="select loanamkan from loanmaster where loanameng='".$r1[0]."' 
		and bracod='".$bracod."' and typofloa='".$typofloa."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4==1)
		{
			$r4=mysqli_fetch_array($result4);
			$loakan11="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r4[0];
		}
		else if($row4==0)
			$loakan11=0;
		
//finding credit AND Debit On this Date wrt cash and contra				
$sql23="select sum(loapaid),sum(witamt),sum(intpaid),sum(panintpaid),sum(misc) from 
noninstalment_loan_tran where bracod='".$bracod."' and casdat between 
'".$_GET['dat']."' and  '".$_GET['enddat']."' and typofloa='".$r1[0]."'";
$res23=mysqli_query($con,$sql23);
$row23=mysqli_num_rows($res23);
$insloacre3=0;
$insloadeb3=0;
$intpai1=0;
$panint1=0;
$misc1=0;
if($row23>0)
{
	$r23=mysqli_fetch_array($res23);
	if(!$r23[0]==null)
	$insloacre3=$r23[0];
	if(!$r23[1]==null)
		$insloadeb3=$r23[1];
	if(!$r23[2]==null)
		$intpai1=$r23[2];
	if(!$r23[3]==null)
		$panint1=$r23[3];
	if(!$r23[4]==null)
		$misc1=$r23[4];
}
$insloacre3=$insloacre3;					
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$loaeng11."','".$loakan11."',
					'".$insloacre3."','".$insloadeb3."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					/* $loaengint=$loaeng11." Interest";			
					$loaengintkan=$loakan11." Interest"; */	
						$loaengint=$loaeng11." ".$engnam[6];			
						$loaengintkan=$loakan11." ".$kannam[6];						
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$loaengint."','".$loaengintkan."',
					'".$intpai1."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					/* $loaengpi=$loaeng11." Panel Interest";			
					$loaengpikan=$loakan11." Panel Interest"; */
						$loaengpi=$loaeng11." ".$engnam[8];			
					$loaengpikan=$loakan11." ".$kannam[8];	
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$loaengpi."','".$loaengpikan."',
					'".$panint1."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					/* $loaengms=$loaeng11." Miscellaneous";			
					$loaengmskan=$loakan11." Miscellaneous"; */	
					$loaengms=$loaeng11." ".$engnam[2];			
					$loaengmskan=$loakan11." ".$kannam[2];					
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$loaengms."','".$loaengmskan."',
					'".$misc1."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}//End of Share Name while
}//end of if

/////////////////////Deposit Loan////////////////////////
$sql1="select typofloa,bracod from deposit_loan_tran group by bracod,typofloa";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{
		$loaeng11="<b>BRANCH ".$r1[1].": </b>".$r1[0]." Loan";
		$bracod=$r1[1];
		$kan=0;
		////////Fetching Kannada name
		$sql12="select loahea from depositeloannew where typofloa='".$r1[0]."'";
		$result12=mysqli_query($con,$sql12);
		$r12=mysqli_fetch_array($result12);
		if($r12[0]==1)  //TD
		{
			$sql4="select terdepnamkan from mastertermdeposite where terdepnameng='".$r1[0]."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4>0)
			{
				$r4=mysqli_fetch_array($result4);
				$kan=$r4[0];
			}
		}
		else if($r12[0]==2) //FD
		{
			$sql4="select fixdepnamkan from masterfd where fixdepnameng='".$r1[0]."' ";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4>0)
			{
				$r4=mysqli_fetch_array($result4);
				$kan=$r4[0];
			}
		}
		else if($r12[0]==3)  //PD
		{
			$sql77="select pigdepkan from masterpigmy where  pigdepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77>0)
			{
				$r77=mysqli_fetch_array($result77);
				$kan=$r77[0]; //pigmy Kannada Name
			}
		}
		else if($r12[0]==4)  //RD
		{
			$sql77="select rddepkan from masterrd where rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77>0)
			{
				$r77=mysqli_fetch_array($result77);
				$kan=$r77[0]; //RD Kannada Name
			}
		}
		$kan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$kan." ಸಾಲ";
////////////////end of kannada////////////////////////////
//finding credit AND Debit On this Date wrt cash and contra					
$sql23="select sum(loapaid),sum(witamt),sum(intpaid),sum(panintpaid),sum(misc) from 
deposit_loan_tran where bracod='".$bracod."' and casdat between 
'".$_GET['dat']."' and  '".$_GET['enddat']."' and typofloa='".$r1[0]."'";
$res23=mysqli_query($con,$sql23);
$row23=mysqli_num_rows($res23);
$insloacre4=0;
$insloadeb3=0;
$intpai2=0;
$panint2=0;
$misc2=0;
if($row23>0)
{
	$r23=mysqli_fetch_array($res23);
	if(!$r23[0]==null)
	$insloacre4=$r23[0];
	if(!$r23[1]==null)
		$insloadeb3=$r23[1];
if(!$r23[2]==null)
		$intpai2=$r23[2];
	if(!$r23[3]==null)
		$panint2=$r23[3];
	if(!$r23[4]==null)
		$misc2=$r23[4];
}
$insloacre4=$insloacre4;	
				
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$loaeng11."','".$kan."',
					'".$insloacre4."','".$insloadeb3."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					//$loaengint=$loaeng11." Interest";			
					$loaengint=$loaeng11." ".$engnam[6];			
					$loaengintkan=$kan." ".$kannam[6];			
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$loaengint."','".$loaengintkan."',
					'".$intpai2."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					//$loaengpi=$loaeng11." Panel Interest";				
					$loaengpi=$loaeng11." ".$engnam[8];			
					$loaengpikan=$kan." ".$kannam[8];		
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$loaengpi."','".$loaengpikan."',
					'".$panint2."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					//$loaengms=$loaeng11." Miscellaneous";			
					$loaengms=$loaeng11." ".$engnam[2];			
					$loaengmskan=$kan." ".$kannam[2];		
					//Inserting Data into receiptpayment table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$loaengms."','".$loaengmskan."',
					'".$misc2."',0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}//End of Share Name while
}//end of if

//////////////////////1.Bank Transaction///////////////////////////
$sql1="select bannameng,bracod,acctypeng from banktransaction group by bracod,bannameng,acctypeng 
order by bracod,bannameng,acctypeng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
		$heaeng44=$r1[0];
		/////////Fetching kannada name of bank/////////////////////////////////////
		$sql34="select bannamkan from createbankmaster where bannameng='".$heaeng44."'";
		$res34=mysqli_query($con,$sql34);
		$r34=mysqli_fetch_array($res34);
		$heakan44=$r34[0];
		
		$bracod=$r1[1];	
		$accnameng=$r1[2];	
		/////////Fetching kannada name of bank/////////////////////////////////////
		$sql38="select acctypkan from createbankaccounttype where acctypeng='".$accnameng."'";
		$res38=mysqli_query($con,$sql38);
		$r38=mysqli_fetch_array($res38);
		$accnamkan=$r38[0];
		
		//finding credit AND Debit On this Date wrt cash and contra
		$sql29="select sum(cre),sum(deb) from banktransaction where bracod='".$bracod."' and
		acctypeng='".$accnameng."' and casdat between '".$_GET['dat']."' and  '".$_GET['enddat']."' 
		and bannameng='".$heaeng44."'";
		$res29=mysqli_query($con,$sql29);
		$row29=mysqli_num_rows($res29);
		$othcre2=0;
		$othdeb2=0;
		if($row29>0)
		{
			$r29=mysqli_fetch_array($res29);
			if(!$r29[0]==null)
				$othcre2=$r29[0];
			if(!$r29[1]==null)
				$othdeb2=$r29[1];
		}					
		$heanameng="<b>BRANCH ".$r1[1].": </b>".$heaeng44." ".$accnameng;
		$heanamkan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$heakan44." ".$accnamkan;	
		$sql55="insert into receiptpayment(heanameng,heanamkan,totcr,totdr) values('".$heanameng."',
		'".$heanamkan."','".$othcre2."','".$othdeb2."')";
		$result55=mysqli_query($con,$sql55);
		if($result55)
		$x=1;
	}
}//end of if

//////////////////////Other Transaction///////////////////////////
$sql1="select heanameng,heanamkan,bracod from createotherhead group by bracod,heanameng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
		$heaeng44=$r1[0];
			$bracod=$r1[2];
			$sql2="select selheanameng,subnameng,subnamkan,bracod from createothersubhead where 
			bracod='".$bracod."' and selheanameng='".$r1[0]."'";
			$res2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($res2);
			if($row2>0)
			{
				while($r2=mysqli_fetch_array($res2))
				{
					//finding credit AND Debit On this Date wrt cash and contra
					$sql29="select sum(cre),sum(deb) from otherstransaction where bracod='".$bracod."'  and subnameng='".$r2[1]."'
					and casdat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and heanameng='".$r1[0]."'";
					$res29=mysqli_query($con,$sql29);
					$row29=mysqli_num_rows($res29);
					$othcre2=0;
					$othdeb2=0;
					if($row29>0)
					{
						$r29=mysqli_fetch_array($res29);
						if(!$r29[0]==null)
							$othcre2=$r29[0];
						if(!$r29[1]==null)
							$othdeb2=$r29[1];
					}					
						
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('"."<b>BRANCH ".$r1['bracod'].": </b>".$r2[1]."',
					'"."<b>ಬ್ರಾಂಚ್  ".$r1['bracod'].": </b>".$r2[2]."',
					'".$othcre2."','".$othdeb2."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}//End of Share Name while
			}
	}
}//end of if
		
 //////////////////////Income And Expanse///////////////////////////
$sql1="select incexpheanameng,incexpheanamkan,bracod from incomeexpensehead group by bracod,incexpheanameng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
		$heaeng44=$r1[0];
			$bracod=$r1[2];
			$sql2="select heanameng,incexpsubnameng,incexpsubnamkan,bracod from incomeexpensesubhead where 
			bracod='".$bracod."' and heanameng='".$r1[0]."'";
			$res2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($res2);
			if($row2>0)
			{
				while($r2=mysqli_fetch_array($res2))
				{
					//finding credit AND Debit On this Date wrt cash and contra
					$sql31="select sum(incom),sum(expence) from incomeexpense where bracod='".$bracod."'  and subnameng='".$r2[1]."'
					and casdat between '".$_GET['dat']."' and  '".$_GET['enddat']."' and heanameng='".$r1[0]."'";
					$res31=mysqli_query($con,$sql31);
					$row31=mysqli_num_rows($res31);
					$inccre7=0;
					$incdeb7=0;
					if($row31>0)
					{
						$r31=mysqli_fetch_array($res31);
						if(!$r31[0]==null)
							$inccre7=$r31[0];
						if(!$r31[1]==null)
							$incdeb7=$r31[1];
					}						
						
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('"."<b>BRANCH ".$r1['bracod'].": </b>".$r2[1]."',
					'"."<b>ಬ್ರಾಂಚ್  ".$r1['bracod'].": </b>".$r2[2]."',
					'".$inccre7."','".$incdeb7."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}//End of Share Name while
			}
	}
}//end of if 
////////////////////////////////////Carrier-old profit/loss////////////////////////////
 $sql1="select headname,heakan,bracod from carrierprofitorloss group by bracod,headname";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$bracod=$r1[2];
		$sbeng="<b>BRANCH ".$r1['bracod'].": </b>".$r1[0];
		$sbkan="<b>ಬ್ರಾಂಚ್  ".$r1['bracod'].": </b>".$r1[1];
//finding credit AND Debit On this Date wrt cash and contra
	$sql5="select  sum(credit),sum(debit) from profitorloss_tran where bracod='".$bracod."'
	and casdat between '".$_GET['dat']."' and '".$_GET['enddat']."' and heanam='".$r1[0]."'";
	$res5=mysqli_query($con,$sql5);
	$row5=mysqli_num_rows($res5);
	$sbcre2=0;
	$sbdeb2=0;
if($row5>0)
{
	$r5=mysqli_fetch_array($res5);
	if(!$r5[0]==null)
		$sbcre2=$r5[0];
	if(!$r5[1]==null)
		$sbdeb2=$r5[1];
}

	//Inserting Data into generalledger table
					$sql55="insert into receiptpayment(heanameng,heanamkan
					,totcr,totdr) values('".$sbeng."','".$sbkan."',
					'".$sbcre2."','".$sbdeb2."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
	}//End of Share Name while

}//end of if
////////////////////////////////////////////////////////////////////
$sql="select * from receiptpayment";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
if($row>0)
	echo "inserted";
else
{
	$error=mysqli_error($con);
	echo $error;
}
    echo "||";			
///////////////////////Opening Balance (Cash in Hand)/////////////////////
include 'conreppaycashinhand.php';
//include 'receiptpaymentreport_gen.php';
//Calculating Particular Day Cashinhand Credit and Debit 
/* echo($cresum);
echo "||";
echo($debsum);
echo "||"; */

echo $ob;
echo "||";
?>