<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

//Clearing cashinhand table
$sql="delete from openingbalance";
$result=mysqli_query($con,$sql);

//fetching the cash in hand(OPENING BALANCE) 
$sql1="select max(date) from cashinhand where bracod='".$_GET['bracod']."'";
$result1=mysqli_query($con,$sql1);
$r1=mysqli_fetch_array($result1);
if(!$r1[0]==null)
{
	$sql2="select cash from cashinhand where bracod='".$_GET['bracod']."' 
	and date='".$r1[0]."'";
	$result2=mysqli_query($con,$sql2);
	$r2=mysqli_fetch_array($result2);
	$cash=$r2[0];
	$casdat=$r1[0];
}
else
{
	$cash=0;
	$casdat="1986-01-01";
}	
if(($r1[0]==null) || ($_GET['dat']>$r1[0]))
{
	//////////////////////////1.Share///////////////////////////////////////////////
	//////////////////////credit///////////////////////////////
	$cre=1; 
	$credit=0;
	$ent=0;
	$ser=0;
	$mis=0;
	$shacre=0;
	$sql2="select sum(facval*numofsha),sum(entfee),sum(sercha),sum(mis) from sharetran 
	where bracod='".$_GET['bracod']."' and dat>'".$casdat."' and dat<='".$_GET['dat']."'
	and debcre='".$cre."'";
	$res2=mysqli_query($con,$sql2);
	$row2=mysqli_num_rows($res2);
	$shaeng="Share";
	if($row2>0)
	{
		$r2=mysqli_fetch_array($res2);

		if(!$r2[0]==null)
			$credit=$r2[0];
		if(!$r2[1]==null)
			$ent=$r2[1];
		if(!$r2[2]==null)
			$ser=$r2[2];
		if(!$r2[3]==null)
			$mis=$r2[3];
		$shacre=$credit+$ent+$ser+$mis;
	}
	///////////////DEBIT/////////////////////
	$deb=2; //debit
	$debit=0;
	$ent=0;
	$ser=0;
	$mis=0;
	$shadeb=0;
	$sql3="select sum(facval*numofsha) from sharetran where bracod='".$_GET['bracod']."' 
	and dat>'".$casdat."' and dat<='".$_GET['dat']."' and debcre='".$deb."'";
	$res3=mysqli_query($con,$sql3);
	$row3=mysqli_num_rows($res3);
	$shaeng="Share";
	if($row3>0)
	{
		$r3=mysqli_fetch_array($res3);

		if(!$r3[0]==null)
			$debit=$r3[0];
		$shadeb=$debit;
	}						
	//Inserting Data into openingbalance table
	$sql4="insert into openingbalance(heanam,credit,debit)
	values('".$shaeng."','".$shacre."','".$shadeb."')";
	$result4=mysqli_query($con,$sql4);
	if($result4)
	$x=1;	

	////////////////////////////////////2.SB ACCOUNT////////////////////////////
	$sql5="select sum(credit),sum(debit) from sbtra where bracod='".$_GET['bracod']."'
	and dat>'".$casdat."' and dat<='".$_GET['dat']."' ";
	$res5=mysqli_query($con,$sql5);
	$row5=mysqli_num_rows($res5);
	$sbeng="SB";
	$sbcre=0;
	$sbdeb=0;
	if($row5>0)
	{
		$r5=mysqli_fetch_array($res5);
		if(!$r5[0]==null)
			$sbcre=$r5[0];
		if(!$r5[1]==null)
			$sbdeb=$r5[1];
	}

	$sql5="select sum(pasfee),sum(entfee),sum(mis) from depositsbnew where bracod='".$_GET['bracod']."'
	and depdat>'".$casdat."' and depdat<='".$_GET['dat']."' ";
	$res5=mysqli_query($con,$sql5);
	$row5=mysqli_num_rows($res5);
	$sbeng="SB";
	$sbpas=0;
	$sbent=0;
	$sbmis=0;
	if($row5>0)
	{
		$r5=mysqli_fetch_array($res5);
		if(!$r5[0]==null)
			$sbpas=$r5[0];
		if(!$r5[1]==null)
			$sbent=$r5[1];
		if(!$r5[2]==null)
			$sbmis=$r5[2];
	}
	$sbcre=$sbpas+$sbent+$sbmis+$sbcre;
						
	//Inserting Data into openingbalance table
	$sql6="insert into openingbalance(heanam,credit,debit)
	values('".$sbeng."','".$sbcre."','".$sbdeb."')";
	$result6=mysqli_query($con,$sql6);
	if($result6)
	$x=1;

	////////////////////////////////////3.TERM DEPOSIT ACCOUNT////////////////////////////
	$sql7="select sum(depamo) from deposittermnew where bracod='".$_GET['bracod']."'
	and casdat>'".$casdat."' and casdat<='".$_GET['dat']."'";
	$res7=mysqli_query($con,$sql7);
	$row7=mysqli_num_rows($res7);
	$tdnam="TD";
	$tdcre=0;
	if($row7>0)
	{
		$r7=mysqli_fetch_array($res7);
		if(!$r7[0]==null)
			$tdcre=$r7[0];					
	}

	$sql8="select sum(witamo),sum(witintamo) ,sum(sbintamo) from deposittermnew 
	where bracod='".$_GET['bracod']."' and witdat>'".$casdat."' and witdat<='".$_GET['dat']."'";
	$res8=mysqli_query($con,$sql8);
	$row8=mysqli_num_rows($res8);
	$witamo=0;
	$witintamo=0;
	$tddeb=0;
	$sbintamo=0;
	if($row8>0)
	{
		$r8=mysqli_fetch_array($res8);
		if(!$r8[0]==null)
			$witamo=$r8[0];
		if(!$r8[1]==null)
			$witintamo=$r8[1];
		if(!$r8[2]==null)
			$sbintamo=$r8[2];
	}

	$sql9="select sum(traamo) from mistransaction where bracod='".$_GET['bracod']."' and
	 casdat>'".$casdat."' and casdat<='".$_GET['dat']."'";
	 $res9=mysqli_query($con,$sql9);
	$row9=mysqli_num_rows($res9);
	$misamo=0;
	if($row9>0)
	{
		$r9=mysqli_fetch_array($res9);
		if(!$r9[0]==null)
			$misamo=$r9[0];
	}
	$tddeb=$witamo+$witintamo+$sbintamo+$misamo;
	//Inserting Data into openingbalance table
	$sql10="insert into openingbalance(heanam,credit,debit)
	values('".$tdnam."','".$tdcre."','".$tddeb."')";
	$result10=mysqli_query($con,$sql10);
	if($result10)
	$x=1;					
									
	////////////////////////////////////4.Fixed DEPOSIT ACCOUNT////////////////////////////
	$sql11="select sum(depamo) from depositfdnew where bracod='".$_GET['bracod']."'
	and casdat>'".$casdat."' and casdat<='".$_GET['dat']."'";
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
	/////////////////////////////////////////////////////////////
	$sql12="select sum(witamo),sum(witintamo) ,sum(sbintamo) from depositfdnew 
	where bracod='".$_GET['bracod']."' and witdat>'".$casdat."' and witdat<='".$_GET['dat']."'";
	$res12=mysqli_query($con,$sql12);
	$row12=mysqli_num_rows($res12);
	$witamo=0;
	$fddeb=0;
	$witintamo=0;
	$sbintamo=0;
	if($row12>0)
	{
		$r12=mysqli_fetch_array($res12);
		if(!$r12[0]==null)
			$witamo=$r12[0];
		if(!$r12[1]==null)
			$witintamo=$r12[1];
		if(!$r12[2]==null)
			$sbintamo=$r12[2];
	}

	///////////fd provision///////////
	/* $sql9="select sum(intamo) from fdprovision where bracod='".$_GET['bracod']."' and
	 prodat>'".$casdat."' and prodat<='".$_GET['dat']."'";
	 $res9=mysqli_query($con,$sql9);
	$row9=mysqli_num_rows($res9); */
	$intamo1=0;
	/* if($row9>0)
	{
		$r9=mysqli_fetch_array($res9);
		if(!$r9[0]==null)
			$intamo1=$r9[0];
	} */

	$fddeb=$witamo+$witintamo+$sbintamo+$intamo1;
	//Inserting Data into openingbalance table
	$sql13="insert into openingbalance(heanam,credit,debit)
	values('".$fdnam."','".$fdcre."','".$fddeb."')";
	$result13=mysqli_query($con,$sql13);
	if($result13)
	$x=1;
		
	///////////////////////////////5.PIGMY//////////////////////////////////////////////
	//1.Pigmy Agent Posting
	$sql14="select sum(credit),sum(debit) from pigmyagentposting where bracod='".$_GET['bracod']."'
	and tradat>'".$casdat."' and tradat<='".$_GET['dat']."'";
	$res14=mysqli_query($con,$sql14);
	$row14=mysqli_num_rows($res14);
	$heanam="pig age pos";
	$credit=0;
	$debit=0;
	if($row14>0)
	{
		$r14=mysqli_fetch_array($res14);
		if(!$r14[0]==null)
			$credit=$r14[0];
		if(!$r14[1]==null)
			$debit=$r14[1];
	}
	//Inserting Data into openingbalance table
	$sql15="insert into openingbalance(heanam,credit,debit)
	values('".$heanam."','".$credit."','".$debit."')";
	$result15=mysqli_query($con,$sql15);
	if($result15)
	$x=1;

	//2.Pigmy Account Posting
	$sql16="select sum(credit),sum(debit) from pigmyaccountposting where bracod='".$_GET['bracod']."'
	and tradat>'".$casdat."' and tradat<='".$_GET['dat']."'";
	$res16=mysqli_query($con,$sql16);
	$row16=mysqli_num_rows($res16);
	$heanam="pig acc pos";
	$credit=0;
	$debit=0;
	if($row16>0)
	{
		$r16=mysqli_fetch_array($res16);
		if(!$r16[0]==null)
			$credit=$r16[0];
		if(!$r16[1]==null)
			$debit=$r16[1];
	}

	////Pigmy Close
	$sql17="select sum(cloamo),sum(intamo),sum(misc),sum(comamo) from depositpigmynew where 
	bracod='".$_GET['bracod']."' and clodat>'".$casdat."' and clodat<='".$_GET['dat']."' ";
	$res17=mysqli_query($con,$sql17);
	$row17=mysqli_num_rows($res17);
	$cloamo=0;
	$intamo=0;
	$misc=0;
	$comamo=0;///Credit 
	if($row17>0)
	{
		$r17=mysqli_fetch_array($res17);
		if(!$r17[0]==null)
			$cloamo=$r17[0];
		if(!$r17[1]==null)
			$intamo=$r17[1];
		if(!$r17[2]==null)
			$misc=$r17[2];
		if(!$r17[3]==null)
			$comamo=$r17[3];
		$credit=$comamo+$credit+$misc;
	}
					
	////3.Pigmy Agent Commission
	$sql18="select sum(comamo) from pigmyagentcommision where bracod='".$_GET['bracod']."'
	and tradat>'".$casdat."' and tradat<='".$_GET['dat']."'";
	$res18=mysqli_query($con,$sql18);
	$row18=mysqli_num_rows($res18);
	$comamo1=0;  //debit
	$colamo=0;  //credit
	if($row18>0)
	{
		$r18=mysqli_fetch_array($res18);
		if(!$r18[0]==null)
			$comamo1=$r18[0];
		//$credit=$colamo+$credit;
	}
	 $debit=$debit+$cloamo+$intamo+$comamo1;
	//Inserting Data into openingbalance table
	$sql19="insert into openingbalance(heanam,credit,debit)
	values('".$heanam."','".$credit."','".$debit."')";
	$result19=mysqli_query($con,$sql19);
	if($result19)
	$x=1;


	////////////////////////////6.RD////////////////////////////////////////
	//1.Create new RD
	$sql20="select sum(credit) from rddeposit where bracod='".$_GET['bracod']."'
	and tradat>'".$casdat."' and tradat<='".$_GET['dat']."'";
	$res20=mysqli_query($con,$sql20);
	$row20=mysqli_num_rows($res20);
	$credit=0;
	if($row20>0)
	{
		$r20=mysqli_fetch_array($res20);
		if(!$r20[0]==null)
			$credit=$r20[0];
	}
	//2.RD Agent Commission
	$sql21="select sum(comamo) from rdagentcommision where bracod='".$_GET['bracod']."'
	and tradat>'".$casdat."' and tradat<='".$_GET['dat']."'";
	$res21=mysqli_query($con,$sql21);
	$row21=mysqli_num_rows($res21);
	$debit=0;
	$comamo1=0;
	$colamo=0; //credit
	if($row21>0)
	{
		$r21=mysqli_fetch_array($res21);
		if(!$r21[0]==null)
			$comamo1=$r21[0];
		//$credit=$credit+$colamo;
	}

	//3.RD close
	$sql22="select sum(cloamo),sum(intamo),sum(misc),sum(comamo) from depositrdnew where 
	bracod='".$_GET['bracod']."' and clodat>'".$casdat."' and clodat<='".$_GET['dat']."' ";
	$res22=mysqli_query($con,$sql22);
	$row22=mysqli_num_rows($res22);
	$cloamo=0;
	$intamo=0;
	$misc=0;
	$comamo=0; //Credit
	if($row22>0)
	{
		$r22=mysqli_fetch_array($res22);
		if(!$r22[0]==null)
			$cloamo=$r22[0];
		if(!$r22[1]==null)
			$intamo=$r22[1];
		if(!$r22[2]==null)
			$misc=$r22[2];
		if(!$r22[3]==null)
			$comamo=$r22[3];
		//$credit=$credit+$comamo;
	}
	$debit=$comamo1+$cloamo+$intamo+$misc;
	//Inserting Data into openingbalance table
	$sql23="insert into openingbalance(heanam,credit,debit)
	values('".$heanam."','".$credit."','".$debit."')";
	$result23=mysqli_query($con,$sql23);
	if($result23)
	$x=1;

	/////////////////////7.Installment Loan////////////////////////
	$heanam="Ins Loan";
	$sql23="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
	instalment_loan_tran where bracod='".$_GET['bracod']."' and casdat>'".$casdat."' 
	and casdat<='".$_GET['dat']."' ";
	$res23=mysqli_query($con,$sql23);
	$row23=mysqli_num_rows($res23);
	$credit=0;
	$debit=0;

	if($row23>0)
	{
		$r23=mysqli_fetch_array($res23);
		if(!$r23[0]==null)
			$credit=$r23[0];
		if(!$r23[1]==null)
			$credit=$credit+$r23[1];
		if(!$r23[2]==null)
			$credit=$credit+$r23[2];
		if(!$r23[3]==null)
			$credit=$credit+$r23[3];
		if(!$r23[4]==null)
			$debit=$r23[4];
	}
	//Inserting Data into openingbalance table
	$sql24="insert into openingbalance(heanam,credit,debit)
	values('".$heanam."','".$credit."','".$debit."')";
	$result24=mysqli_query($con,$sql24);
	if($result24)
	$x=1;

	/////////////////////8.Non-Installment Loan////////////////////////
	$heanam="Non-Ins Loan";
	$sql25="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
	noninstalment_loan_tran where bracod='".$_GET['bracod']."' and casdat>'".$casdat."' 
	and casdat<='".$_GET['dat']."' ";
	$res25=mysqli_query($con,$sql25);
	$row25=mysqli_num_rows($res25);
	$credit=0;
	$debit=0;

	if($row25>0)
	{
		$r25=mysqli_fetch_array($res25);
		if(!$r25[0]==null)
			$credit=$r25[0];
		if(!$r25[1]==null)
			$credit=$credit+$r25[1];
		if(!$r25[2]==null)
			$credit=$credit+$r25[2];
		if(!$r25[3]==null)
			$credit=$credit+$r25[3];
		if(!$r25[4]==null)
			$debit=$r25[4];
	}
	//Inserting Data into openingbalance table
	$sql26="insert into openingbalance(heanam,credit,debit)
	values('".$heanam."','".$credit."','".$debit."')";
	$result26=mysqli_query($con,$sql26);
	if($result26)
	$x=1;

	/////////////////////9.Deposit Loan////////////////////////
	$heanam="Deposit Loan";
	$sql27="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
	deposit_loan_tran where bracod='".$_GET['bracod']."' and casdat>'".$casdat."' 
	and casdat<='".$_GET['dat']."' ";
	$res27=mysqli_query($con,$sql27);
	$row27=mysqli_num_rows($res27);
	$credit=0;
	$debit=0;

	if($row27>0)
	{
		$r27=mysqli_fetch_array($res27);
		if(!$r27[0]==null)
			$credit=$r27[0];
		if(!$r27[1]==null)
			$credit=$credit+$r27[1];
		if(!$r27[2]==null)
			$credit=$credit+$r27[2];
		if(!$r27[3]==null)
			$credit=$credit+$r27[3];
		if(!$r27[4]==null)
			$debit=$r27[4];
	}
	//Inserting Data into openingbalance table
	$sql28="insert into openingbalance(heanam,credit,debit)
	values('".$heanam."','".$credit."','".$debit."')";
	$result28=mysqli_query($con,$sql28);
	if($result28)
	$x=1;

	//////////////////////10.Other Transaction///////////////////////////
	$heanam="Other Transaction";
	$sql29="select sum(cre),sum(deb) from otherstransaction where bracod='".$_GET['bracod']."' 
	and casdat>'".$casdat."' and casdat<='".$_GET['dat']."'";
	$res29=mysqli_query($con,$sql29);
	$row29=mysqli_num_rows($res29);
	$credit=0;
	$debit=0;

	if($row29>0)
	{
		$r29=mysqli_fetch_array($res29);
		if(!$r29[0]==null)
			$credit=$r29[0];
		if(!$r29[1]==null)
			$debit=$r29[1];
	}
	//Inserting Data into openingbalance table
	$sql30="insert into openingbalance(heanam,credit,debit)
	values('".$heanam."','".$credit."','".$debit."')";
	$result30=mysqli_query($con,$sql30);
	if($result30)
	$x=1;

//////////////////////10.Bank Transaction///////////////////////////
	$heanam="Bank Transaction";
	$sql29="select sum(cre),sum(deb) from banktransaction where bracod='".$_GET['bracod']."' 
	and casdat>'".$casdat."' and casdat<='".$_GET['dat']."'";
	$res29=mysqli_query($con,$sql29);
	$row29=mysqli_num_rows($res29);
	$credit=0;
	$debit=0;

	if($row29>0)
	{
		$r29=mysqli_fetch_array($res29);
		if(!$r29[0]==null)
			$credit=$r29[0];
		if(!$r29[1]==null)
			$debit=$r29[1];
	}
	//Inserting Data into openingbalance table
	$sql30="insert into openingbalance(heanam,credit,debit)
	values('".$heanam."','".$credit."','".$debit."')";
	$result30=mysqli_query($con,$sql30);
	if($result30)
	$x=1;

	//////////////////////12.Income And Expanse///////////////////////////
	$heanam="Income And Expanse";
	$sql31="select sum(incom),sum(expence) from incomeexpense where bracod='".$_GET['bracod']."' 
	and casdat>'".$casdat."' and casdat<='".$_GET['dat']."'";
	$res31=mysqli_query($con,$sql31);
	$row31=mysqli_num_rows($res31);
	$credit=0;
	$debit=0;

	if($row31>0)
	{
		$r31=mysqli_fetch_array($res31);
		if(!$r31[0]==null)
			$credit=$r31[0];
		if(!$r31[1]==null)
			$debit=$r31[1];
	}
	//Inserting Data into openingbalance table
	$sql32="insert into openingbalance(heanam,credit,debit)
	values('".$heanam."','".$credit."','".$debit."')";
	$result32=mysqli_query($con,$sql32);
	if($result32)
	$x=1;
	//////////////////////13.Carrier-old profit/loss///////////////////////////
	$heanam="Carrier-old Pro/Los";
	$sql31="select sum(credit),sum(debit) from profitorloss_tran where bracod='".$_GET['bracod']."' 
	and casdat>'".$casdat."' and casdat<='".$_GET['dat']."'";
	$res31=mysqli_query($con,$sql31);
	$row31=mysqli_num_rows($res31);
	$credit=0;
	$debit=0;

	if($row31>0)
	{
		$r31=mysqli_fetch_array($res31);
		if(!$r31[0]==null)
			$credit=$r31[0];
		if(!$r31[1]==null)
			$debit=$r31[1];
	}
	//Inserting Data into openingbalance table
	$sql32="insert into openingbalance(heanam,credit,debit)
	values('".$heanam."','".$credit."','".$debit."')";
	$result32=mysqli_query($con,$sql32);
	if($result32)
	$x=1;
	//////////////////////14.SB Interest///////////////////////////
	$heanam="SB Interest";
	$sql31="select sum(amo) from sbinterest where bracod='".$_GET['bracod']."' 
	and dat>'".$casdat."' and dat<='".$_GET['dat']."'";
	$res31=mysqli_query($con,$sql31);
	$row31=mysqli_num_rows($res31);
	$debit=0;
	if($row31>0)
	{
		$r31=mysqli_fetch_array($res31);
		if(!$r31[0]==null)
			$debit=$r31[0];
	}
	//Inserting Data into openingbalance table
	$sql32="insert into openingbalance(heanam,credit,debit)
	values('".$heanam."',0,'".$debit."')";
	$result32=mysqli_query($con,$sql32);
	if($result32)
	$x=1;

////////////////Inventory////////////////////////////
include 'inv_balcashinhand.php';
$sql="select sum(credit),sum(debit) from openingbalance";
	$result=mysqli_query($con,$sql);
	$invcasrow=mysqli_num_rows($result);
	if($invcasrow>0)
	{
		$arra1=mysqli_fetch_array($result);
		mysqli_close($con);
		include 'connection.php';
		$heanam="Inventory Opening Balance";
		$sql30="insert into openingbalance(heanam,credit,debit)
		values('".$heanam."','".$arra1[0]."','".$arra1[1]."')";
		$result30=mysqli_query($con,$sql30);
	}

}///////////END OF CASH IN HAND GENERATION//////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////
//include 'netbalance.php';
/* $_GET['dat1']="1980-01-01";
$_GET['dat2']=$_GET['dat']; */
include 'prolosrep.php';
include 'connection.php';
//include 'prolosrep1.php';
$credit=0;
$debit=0;
$prolos=0;
$sql="select sum(credit),sum(debit) from profitloss";
$result=mysqli_query($con,$sql);
if($result)
{
	$rec=mysqli_fetch_array($result);
	$credit=$rec[0];
	$debit=$rec[1];
	echo $credit;
	echo "||";
	echo $debit;
	$prolos=$credit-$debit;
	////////////Fetching head name of net profit and net loss/////////////////
	// Head Name
				if($prolos>0)
				{
					$sql="select heanameng,heanamkan from masterhead where idno=5";
					$result=mysqli_query($con,$sql);
					$rec=mysqli_fetch_array($result);
					$head=$rec[0];
					$headkan=$rec[1];
				}
				else 
				{
					$sql="select heanameng,heanamkan from masterhead where idno=6";
					$result=mysqli_query($con,$sql);
					$rec=mysqli_fetch_array($result);
					$head=$rec[0];
					$headkan=$rec[1];
				}
				//Inserting Data into balancesheet table
$ide="netprolos";
$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
		values('".$head."','".$head."','".$headkan."','".$prolos."','".$ide."','".$headkan."')";
$result55=mysqli_query($con,$sql55);
}
?>