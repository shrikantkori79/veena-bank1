<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
			
//////////////////////////1.Share///////////////////////////////////////////////
//////////////////////credit///////////////////////////////
$stadat1=new DateTime($_GET['dat']);
$enddat2=new DateTime($_GET['enddat']);
//$_GET['bracod']=1;
$enddat1=$enddat2->add(new DateInterval('P1D'));
$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);
$x=0;
foreach($datarange as $date)
{
	$cresum[$x]=0;
	$debsum[$x]=0;
$cre=1; 
//echo $date->format("Y-m-d")."<br>";
$d=$date->format("Y-m-d");
$sql2="select sum(facval*numofsha),sum(entfee),sum(sercha),sum(mis) from sharetran 
where bracod='".$_GET['bracod']."' and dat='".$d."' and  debcre='".$cre."'";
$res2=mysqli_query($con,$sql2);
$row2=mysqli_num_rows($res2);
$shaeng="Share";
if($row2>0)
{
	$r2=mysqli_fetch_array($res2);
	$shacre1[$x]=0;
	$shacre1[$x]=$r2[0]+$r2[1]+$r2[2]+$r2[3];	
}
///////////////DEBIT/////////////////////
$deb=2; //debit
$sql3="select sum(facval*numofsha) from sharetran where bracod='".$_GET['bracod']."' 
and  dat='".$d."' and debcre='".$deb."'";
$res3=mysqli_query($con,$sql3);
$row3=mysqli_num_rows($res3);
$shaeng="Share";
if($row3>0)
{
	$r3=mysqli_fetch_array($res3);
	$shadeb1[$x]=0;
	if(!$r3[0]==null)
	$shadeb1[$x]=$r3[0];
}

////////////////////////////////////2.SB ACCOUNT////////////////////////////
$sql5="select sum(credit),sum(debit) from sbtra where bracod='".$_GET['bracod']."'
and dat='".$d."' ";
$res5=mysqli_query($con,$sql5);
$row5=mysqli_num_rows($res5);
$sbeng="SB";
$sbcre1[$x]=0;
$sbdeb1[$x]=0;
if($row5>0)
{
	$r5=mysqli_fetch_array($res5);
	if(!$r5[0]==null)
		$sbcre1[$x]=$r5[0];
	if(!$r5[1]==null)
		$sbdeb1[$x]=$r5[1];
}
	
////////////////////////////////////3.TERM DEPOSIT ACCOUNT////////////////////////////
 $sql7="select sum(depamo) from deposittermnew where bracod='".$_GET['bracod']."'
and casdat='".$d."'";
$res7=mysqli_query($con,$sql7);
$row7=mysqli_num_rows($res7);
$tdnam="TD";
$tdcre1[$x]=0;
if($row7>0)
{
	$r7=mysqli_fetch_array($res7);
	if(!$r7[0]==null)
		$tdcre1[$x]=$r7[0];					
}

$sql8="select sum(witamo),sum(witintamo) ,sum(sbintamo) from deposittermnew 
where bracod='".$_GET['bracod']."' and witdat='".$d."'";
$res8=mysqli_query($con,$sql8);
$row8=mysqli_num_rows($res8);
$witamo=0;
$witintamo=0;
$tddeb1[$x]=0;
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
 casdat='".$d."'";
 $res9=mysqli_query($con,$sql9);
$row9=mysqli_num_rows($res9);
$misamo=0;
if($row9>0)
{
	$r9=mysqli_fetch_array($res9);
	if(!$r9[0]==null)
		$misamo=$r9[0];
}
$tddeb1[$x]=$witamo+$witintamo+$sbintamo+$misamo;
					
////////////////////////////////////4.Fixed DEPOSIT ACCOUNT////////////////////////////
$sql11="select sum(depamo) from depositfdnew where bracod='".$_GET['bracod']."'
and casdat='".$d."'";
$res11=mysqli_query($con,$sql11);
$row11=mysqli_num_rows($res11);
$fdnam="FD";
$fdcre1[$x]=0;
if($row11>0)
{
	$r11=mysqli_fetch_array($res11);
	if(!$r11[0]==null)
		$fdcre1[$x]=$r11[0];					
}

$sql12="select sum(witamo),sum(witintamo) ,sum(sbintamo) from depositfdnew 
where bracod='".$_GET['bracod']."' and witdat='".$d."'";
$res12=mysqli_query($con,$sql12);
$row12=mysqli_num_rows($res12);
$witamo=0;
$fddeb1[$x]=0;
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
$sql9="select sum(intamo) from fdprovision where bracod='".$_GET['bracod']."' and
 prodat='".$d."'";
 $res9=mysqli_query($con,$sql9);
$row9=mysqli_num_rows($res9);
$intamo1=0;
if($row9>0)
{
	$r9=mysqli_fetch_array($res9);
	if(!$r9[0]==null)
		$intamo1=$r9[0];
}

$fddeb1[$x]=$witamo+$witintamo+$sbintamo+$intamo1;
	

///////////////////////////////5.PIGMY//////////////////////////////////////////////
//1.Pigmy Agent Posting
$sql14="select sum(credit),sum(debit) from pigmyagentposting where bracod='".$_GET['bracod']."'
and tradat='".$d."'";
$res14=mysqli_query($con,$sql14);
$row14=mysqli_num_rows($res14);
$heanam="pig age pos";
$pigcre1[$x]=0;
$pigdeb1[$x]=0;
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

//2.Pigmy Account Posting
$sql16="select sum(credit),sum(debit) from pigmyaccountposting where bracod='".$_GET['bracod']."'
and tradat='".$d."'";
$res16=mysqli_query($con,$sql16);
$row16=mysqli_num_rows($res16);
$heanam="pig acc pos";
if($row16>0)
{
	$r16=mysqli_fetch_array($res16);
	if(!$r16[0]==null)
		$credit=$credit+$r16[0];
	if(!$r16[1]==null)
		$debit=$debit+$r16[1];
}

////Pigmy Close
$sql17="select sum(cloamo),sum(intamo),sum(misc),sum(comamo) from depositpigmynew where bracod='".$_GET['bracod']."'
and clodat='".$d."' ";
$res17=mysqli_query($con,$sql17);
$row17=mysqli_num_rows($res17);
$cloamo=0;
$intamo=0;
$misc=0;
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
		$comamo1=$r17[3];
}
				
////3.Pigmy Agent Commission
$sql18="select sum(comamo) from pigmyagentcommision where bracod='".$_GET['bracod']."'
and tradat='".$d."' ";
$res18=mysqli_query($con,$sql18);
$row18=mysqli_num_rows($res18);
$comamo=0;
if($row18>0)
{
	$r18=mysqli_fetch_array($res18);
	if(!$r18[0]==null)
		$comamo=$r18[0];
}
 $debit=$debit+$cloamo+$intamo+$comamo;
 
 $pigcre1[$x]=$credit+$misc+$comamo1;
 $pigdeb1[$x]=$debit;


////////////////////////////6.RD////////////////////////////////////////
//1.Create new RD
$sql20="select sum(credit) from rddeposit where bracod='".$_GET['bracod']."'
and tradat='".$d."' ";
$res20=mysqli_query($con,$sql20);
$row20=mysqli_num_rows($res20);
$rdcre1[$x]=0;
$rddeb1[$x]=0;
if($row20>0)
{
	$r20=mysqli_fetch_array($res20);
	if(!$r20[0]==null)
	$rdcre1[$x]=$r20[0];
}
//2.RD Agent Commission
$sql21="select comamo from rdagentcommision where bracod='".$_GET['bracod']."'
and tradat='".$d."' ";
$res21=mysqli_query($con,$sql21);
$row21=mysqli_num_rows($res21);
$comamo=0;
if($row21>0)
{
	$r21=mysqli_fetch_array($res21);
	if(!$r21[0]==null)
		$comamo=$r21[0];
}
//3.RD close
$sql22="select cloamo,intamo,misc from depositrdnew where bracod='".$_GET['bracod']."'
and clodat='".$d."'  ";
$res22=mysqli_query($con,$sql22);
$row22=mysqli_num_rows($res22);
$cloamo=0;
$intamo=0;
$misc=0;
if($row22>0)
{
	$r22=mysqli_fetch_array($res22);
	if(!$r22[0]==null)
		$cloamo=$r22[0];
	if(!$r22[1]==null)
		$intamo=$r22[1];
	if(!$r22[2]==null)
		$misc=$r22[2];
}
$rddeb1[$x]=$comamo+$cloamo+$intamo+$misc;

/////////////////////7.Installment Loan////////////////////////
$sql23="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
instalment_loan_tran where bracod='".$_GET['bracod']."' and casdat='".$d."' ";
$res23=mysqli_query($con,$sql23);
$row23=mysqli_num_rows($res23);
$insloacre1[$x]=0;
$insloadeb1[$x]=0;
if($row23>0)
{
	$r23=mysqli_fetch_array($res23);
	$insloacre1[$x]=$r23[0]+$r23[1]+$r23[2]+$r23[3];
	if(!$r23[4]==null)
		$insloadeb1[$x]=$r23[4];
}

/////////////////////8.Non-Installment Loan////////////////////////
$sql25="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
noninstalment_loan_tran where bracod='".$_GET['bracod']."' and casdat='".$d."' ";
$res25=mysqli_query($con,$sql25);
$row25=mysqli_num_rows($res25);
$nonloacre1[$x]=0;
$nonloadeb1[$x]=0;
if($row25>0)
{
	$r25=mysqli_fetch_array($res25);
	$nonloacre1[$x]=$r25[0]+$r25[1]+$r25[2]+$r25[3];
	if(!$r25[4]==null)
		$nonloadeb1[$x]=$r25[4];
}

/////////////////////9.Deposit Loan////////////////////////
$sql27="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
deposit_loan_tran where bracod='".$_GET['bracod']."' and casdat='".$d."'  ";
$res27=mysqli_query($con,$sql27);
$row27=mysqli_num_rows($res27);
$deploacre1[$x]=0;
$deploadeb1[$x]=0;
if($row27>0)
{
	$r27=mysqli_fetch_array($res27);
	$deploacre1[$x]=$r27[0]+$r27[1]+$r27[2]+$r27[3];
	if(!$r27[4]==null)
		$deploadeb1[$x]=$r27[4];
}

//////////////////////10.Other Transaction///////////////////////////
$sql29="select sum(cre),sum(deb) from otherstransaction where bracod='".$_GET['bracod']."' 
and casdat='".$d."'";
$res29=mysqli_query($con,$sql29);
$row29=mysqli_num_rows($res29);
$othcre1[$x]=0;
$othdeb1[$x]=0;
if($row29>0)
{
	$r29=mysqli_fetch_array($res29);
	if(!$r29[0]==null)
		$othcre1[$x]=$r29[0];
	if(!$r29[1]==null)
		$othdeb1[$x]=$r29[1];
}

//////////////////////11.Income And Expanse///////////////////////////
$sql31="select sum(incom),sum(expence) from incomeexpense where bracod='".$_GET['bracod']."' 
and casdat='".$d."'";
$res31=mysqli_query($con,$sql31);
$row31=mysqli_num_rows($res31);
$inccre1[$x]=0;
$incdeb1[$x]=0;
if($row31>0)
{
	$r31=mysqli_fetch_array($res31);
	if(!$r31[0]==null)
		$inccre1[$x]=$r31[0];
	if(!$r31[1]==null)
		$incdeb1[$x]=$r31[1];
}
//////////////////////12.Carrier-old Profit/Loss///////////////////////////
$heanam="Carrier-old Pro/Los";
$sql31="select sum(credit),sum(debit) from profitorloss_tran where bracod='".$_GET['bracod']."' 
and casdat='".$d."'";
$res31=mysqli_query($con,$sql31);
$row31=mysqli_num_rows($res31);
$carcredit[$x]=0;
$cardebit[$x]=0;
if($row31>0)
{
	$r31=mysqli_fetch_array($res31);
	if(!$r31[0]==null)
		$carcredit[$x]=$r31[0];
	if(!$r31[1]==null)
		$cardebit[$x]=$r31[1];
}
//////////////////////13.SB Interest///////////////////////////
$heanam="SB Interest";
$sql31="select sum(amo) from sbinterest where bracod='".$_GET['bracod']."' 
and dat='".$d."'";
$res31=mysqli_query($con,$sql31);
$row31=mysqli_num_rows($res31);
$sbint[$x]=0;
if($row31>0)
{
	$r31=mysqli_fetch_array($res31);
	if(!$r31[0]==null)
		$sbint[$x]=$r31[0];
}

//////////////////////14.Bank Transaction///////////////////////////
$sql29="select sum(cre),sum(deb) from banktransaction where bracod='".$_GET['bracod']."' 
and casdat='".$d."'";
$res29=mysqli_query($con,$sql29);
$row29=mysqli_num_rows($res29);
$bancre1[$x]=0;
$bandeb1[$x]=0;
if($row29>0)
{
	$r29=mysqli_fetch_array($res29);
	if(!$r29[0]==null)
		$bancre1[$x]=$r29[0];
	if(!$r29[1]==null)
		$bandeb1[$x]=$r29[1];
}
////////////////////////////////////ADDING INVENTORY DATA//////////////////////////////////////////////////////////////
include 'inv_connection.php';
////////1.Ledger Head//////////////////////////////////////////////////////////////
$sql11="select sum(credit),sum(debit) from leahea_tran where bracod='".$_GET['bracod']."' and dat='".$d."'";
		$result11=mysqli_query($con,$sql11);
		$r11=mysqli_fetch_array($result11);
		if($r11[0]==null)
			$learec[$x]=0;
		else
			$learec[$x]=$r11[0];
		if($r11[1]==null)
			$leapay[$x]=0;
		else
			$leapay[$x]=$r11[1];
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////2.Purchase//////////////////////////////////////////////////////////////
	$ret=0;
	$purret=0;
	$candat="1986-01-01";  //Cancel date
	$retdat="1986-01-01";  //Return date
	$sql2="select sum(amt) from invoice_purchase where bracod='".$_GET['bracod']."' 
	and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and salret='".$purret."'";
	$result2=mysqli_query($con,$sql2);
	$r2=mysqli_fetch_array($result2);
	if($r2[0]==null)
		$puramt[$x]=0;
	else
		$puramt[$x]=$r2[0];
	$sql2="select sum(amt) from noninvoice_purchase where bracod='".$_GET['bracod']."' 
	and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and salret='".$purret."'
	and (candat>'".$d."' or candat='".$candat."')";
	$result2=mysqli_query($con,$sql2);
	$r2=mysqli_fetch_array($result2);
	if($r2[0]==null)
		$puramt[$x]=$puramt[$x];
	else
		$puramt[$x]=$puramt[$x]+$r2[0];
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////3.Sales//////////////////////////////////////////////////////////////
	$sql2="select sum(amt) from sales where bracod='".$_GET['bracod']."' 
	and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and purret='".$purret."'";
	$result2=mysqli_query($con,$sql2);
	$r2=mysqli_fetch_array($result2);
	if($r2[0]==null)
		$salamt[$x]=0;
	else
		$salamt[$x]=$r2[0];
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////3.Tax//////////////////////////////////////////////////////////////
	$sql2="select sum(taxamt) from invoice_purchase_tax where bracod='".$_GET['bracod']."' 
	and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and salret='".$purret."'";
	$result2=mysqli_query($con,$sql2);
	$r2=mysqli_fetch_array($result2);
	if($r2[0]==null)
		$taxpay[$x]=0;
	else
		$taxpay[$x]=$r2[0];
	$sql2="select sum(taxamt) from noninvoice_purchase_tax where bracod='".$_GET['bracod']."' 
	and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and salret='".$purret."'
	and (candat>'".$d."' or candat='".$candat."')";
	$result2=mysqli_query($con,$sql2);
	$r2=mysqli_fetch_array($result2);
	if($r2[0]==null)
		$taxpay[$x]=$taxpay[$x];
	else
		$taxpay[$x]=$taxpay[$x]+$r2[0];
////////Sales//////////////////////////////////////////////////////////////
	$sql2="select sum(taxamt) from sales_tax where bracod='".$_GET['bracod']."' 
	and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and purret='".$purret."'";
	$result2=mysqli_query($con,$sql2);
	$r2=mysqli_fetch_array($result2);
	if($r2[0]==null)
		$taxrec[$x]=0;
	else
		$taxrec[$x]=$r2[0];
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////4.other inc and exp from sales and purchase(like hamali,transport,badagi,disamt)/////////////////////
	$sql2="select badagi,transport,hamali,disamt from invoice_purchase where bracod='".$_GET['bracod']."' 
	and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and salret='".$purret."' group by puridno";
	$result2=mysqli_query($con,$sql2);
	$badpay=0;
	$trapay=0;
	$hampay=0;
	$disamtrec=0;
	while($r5=mysqli_fetch_array($result2))
	{
		$badpay=$badpay+$r5[0];
		$trapay=$trapay+$r5[1];
		$hampay=$hampay+$r5[2];
		$disamtrec=$disamtrec+$r5[3];
	}
	$sql2="select badagi,transport,hamali,disamt from noninvoice_purchase where bracod='".$_GET['bracod']."' 
	and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and salret='".$purret."' group by puridno
	and (candat>'".$d."' or candat='".$candat."')";
	$result2=mysqli_query($con,$sql2);
	while($r5=mysqli_fetch_array($result2))
	{
		$badpay=$badpay+$r5[0];
		$trapay=$trapay+$r5[1];
		$hampay=$hampay+$r5[2];
		$disamtrec=$disamtrec+$r5[3];
	}
////////Sales//////////////////////////////////////////////////////////////
	$sql2="select badagi,transport,hamali,disamt from sales where bracod='".$_GET['bracod']."' 
	and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and purret='".$purret."' group by salidno";
	$result2=mysqli_query($con,$sql2);
	$badrec=0;
	$trarec=0;
	$hamrec=0;
	$disamtpay=0;
	while($r6=mysqli_fetch_array($result2))
	{
		$badrec=$badrec+$r6[0];
		$trarec=$trarec+$r6[1];
		$hamrec=$hamrec+$r6[2];
		$disamtpay=$disamtpay+$r6[3];
	}	
	
	$othincexpdeb[$x]=$badpay+$trapay+$hampay+$disamtpay;
	$othincexpcre[$x]=$badrec+$trarec+$hamrec+$disamtrec;
///////////////////////////////////////////////////////////////////////////////////////
////////5.Income And Expanses//////////////////////////////////////////////////////////////
$sql11="select sum(credit),sum(debit) from incexp_tran where bracod='".$_GET['bracod']."' and dat='".$d."'";
$result11=mysqli_query($con,$sql11);
$r11=mysqli_fetch_array($result11);
	if($r11[0]==null)
		$invinc[$x]=0;
	else
		$invinc[$x]=$r11[0];
	if($r11[1]==null)
		$invexp[$x]=0;
	else
		$invexp[$x]=$r11[1];
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
////////6.other inc and exp from sales and purchase(like round value)///////////////////
	$sql2="select roupre,rouval from invoice_purchase where bracod='".$_GET['bracod']."' 
	and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and salret='".$purret."' group by puridno";
	$result2=mysqli_query($con,$sql2);
	$purroulos[$x]=0;
	$purroupro[$x]=0;
	while($r5=mysqli_fetch_array($result2))
	{
		if($r5[0]==1)
			$purroulos[$x]=$purroulos[$x]+$r5[1];
		else if($r5[0]==2)
			$purroupro[$x]=$purroupro[$x]+$r5[1];
	}
	$sql2="select roupre,rouval from noninvoice_purchase where bracod='".$_GET['bracod']."' 
	and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and salret='".$purret."' group by puridno
	and (candat>'".$d."' or candat='".$candat."')";
	$result2=mysqli_query($con,$sql2);
	while($r5=mysqli_fetch_array($result2))
	{
		if($r5[0]==1)
			$purroulos[$x]=$purroulos[$x]+$r5[1];
		else if($r5[0]==2)
			$purroupro[$x]=$purroupro[$x]+$r5[1];
	}
////////Sales//////////////////////////////////////////////////////////////
	$sql2="select roupre,rouval from sales where bracod='".$_GET['bracod']."' 
	and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and purret='".$purret."' group by salidno";
	$result2=mysqli_query($con,$sql2);
	while($r5=mysqli_fetch_array($result2))
	{
		if($r5[0]==2)
			$purroulos[$x]=$purroulos[$x]+$r5[1];
		else if($r5[0]==1)
			$purroupro[$x]=$purroupro[$x]+$r5[1];
	}	
	mysqli_close($con);
	include 'connection.php';
///////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//Calculating Particular Day Credit and Debit
$cresum[$x]=$shacre1[$x]+$sbcre1[$x]+$tdcre1[$x]+$fdcre1[$x]+$pigcre1[$x]+$rdcre1[$x]+$insloacre1[$x]+
			$nonloacre1[$x]+$deploacre1[$x]+$inccre1[$x]+$othcre1[$x]+$carcredit[$x]+$bancre1[$x]
			+$learec[$x]+$salamt[$x]+$taxrec[$x]+$othincexpcre[$x]+$invinc[$x]+$purroupro[$x];
$debsum[$x]=$shadeb1[$x]+$sbdeb1[$x]+$tddeb1[$x]+$fddeb1[$x]+$pigdeb1[$x]+$rddeb1[$x]+$insloadeb1[$x]+
			$nonloadeb1[$x]+$deploadeb1[$x]+$incdeb1[$x]+$othdeb1[$x]+$cardebit[$x]+$sbint[$x]+$bandeb1[$x]
			+$leapay[$x]+$puramt[$x]+$taxpay[$x]+$othincexpdeb[$x]+$invexp[$x]+$purroulos[$x];

/* echo $shacre1[$x];
echo "||";			
echo $sbcre1[$x];
echo "||";	
echo $tdcre1[$x];
echo "||";	
echo $fdcre1[$x];
echo "||";	
echo $pigcre1[$x];
echo "||";	
echo $rdcre1[$x];
echo "||";	
echo $insloacre1[$x];
echo "||";	
echo $nonloacre1[$x];
echo "||";	
echo $deploacre1[$x];
echo "||";	
echo $inccre1[$x];
echo "||";	
echo $othcre1[$x];
echo "||";	
echo "Cre=".$cresum[$x];
echo "||";
echo $shadeb1[$x];
echo "||";			
echo $sbdeb1[$x];
echo "||";	
echo $tddeb1[$x];
echo "||";	
echo $fddeb1[$x];
echo "||";	
echo $pigdeb1[$x];
echo "||";	
echo $rddeb1[$x];
echo "||";	
echo $insloadeb1[$x];
echo "||";	
echo $nonloadeb1[$x];
echo "||";	
echo $deploadeb1[$x];
echo "||";	
echo $incdeb1[$x];
echo "||";	
echo $othdeb1[$x];
echo "||";	
echo "Deb=".$debsum[$x]; */
$x++;
} //end  of foreach loop

include 'gencasboocashinhand.php';
///////////////////////Opening Balance (Cash in Hand)/////////////////////
$_GET['frodat']=$_GET['dat'];
include 'inv_recpaynocashdatecashinhand.php';
  $sql="select heanam,credit,debit FROM openingbalance";
	$result=mysqli_query($con,$sql);
	if(!$result)
	{
		$error=mysqli_error($con);
		echo $error;
	}
	$invrow1=mysqli_num_rows($result);
	$fie1=mysqli_num_fields($result);
	if($invrow1>0)
	{
		//echo "inserted";
		$j=0;
		while($arr=mysqli_fetch_array($result))
		{
			for($i=0;$i<$fie1;$i++)
			{
				$casrec[$j][$i]=$arr[$i];
			}
			$j++;
		}
	} 
mysqli_close($con);

include 'connection.php';
if($invrow1>0)
{
	for($j=0;$j<$invrow1;$j++)
	{
		$sql22="insert into openingbalance(heanam,credit,debit) 
			values('".$casrec[$j][0]."','".$casrec[$j][1]."','".$casrec[$j][2]."')";
		$result22=mysqli_query($con,$sql22);
	}
}
?>