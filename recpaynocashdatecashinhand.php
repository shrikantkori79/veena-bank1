<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

//////////////////////////1.Share///////////////////////////////////////////////
//////////////////////credit///////////////////////////////
$cresum=0;
$debsum=0;
$cre=1; 
$sql25="select sum(facval*numofsha),sum(entfee),sum(sercha),sum(mis) from sharetran 
where bracod='".$_GET['bracod']."' and dat<'".$_GET['dat']."'
 and  debcre='".$cre."'";
 //echo $sql25."||";
$res25=mysqli_query($con,$sql25);
$row25=mysqli_num_rows($res25);
$shaeng="Share";
if($row25>0)
{
	$r25=mysqli_fetch_array($res25);
	$shacre1=0;
	$shacre1=$r25[0]+$r25[1]+$r25[2]+$r25[3];	
}
///////////////DEBIT/////////////////////
$deb=2; //debit
$sql3="select sum(facval*numofsha) from sharetran where bracod='".$_GET['bracod']."' 
and  dat<'".$_GET['dat']."' and debcre='".$deb."'";
$res3=mysqli_query($con,$sql3);
$row3=mysqli_num_rows($res3);
$shaeng="Share";
if($row3>0)
{
	$r3=mysqli_fetch_array($res3);
	$shadeb1=0;
	if(!$r3[0]==null)
	$shadeb1=$r3[0];
}

////////////////////////////////////2.SB ACCOUNT////////////////////////////
$sql5="select sum(credit),sum(debit) from sbtra where bracod='".$_GET['bracod']."'
and dat<'".$_GET['dat']."' ";
$res5=mysqli_query($con,$sql5);
$row5=mysqli_num_rows($res5);
$sbeng="SB";
$sbcre1=0;
$sbdeb1=0;
if($row5>0)
{
	$r5=mysqli_fetch_array($res5);
	if(!$r5[0]==null)
		$sbcre1=$r5[0];
	if(!$r5[1]==null)
		$sbdeb1=$r5[1];
}

$sql5="select sum(pasfee),sum(entfee),sum(mis) from depositsbnew where bracod='".$_GET['bracod']."'
and depdat<'".$_GET['dat']."' ";
$res5=mysqli_query($con,$sql5);
$row5=mysqli_num_rows($res5);
$sbeng="SB";
$sbpas1=0;
$sbent1=0;
$sbmis1=0;
if($row5>0)
{
	$r5=mysqli_fetch_array($res5);
	if(!$r5[0]==null)
		$sbpas1=$r5[0];
	if(!$r5[1]==null)
		$sbent1=$r5[1];
	if(!$r5[2]==null)
		$sbmis1=$r5[2];
}
$sbcre1=$sbpas1+$sbent1+$sbmis1+$sbcre1;
	
////////////////////////////////////3.TERM DEPOSIT ACCOUNT////////////////////////////
 $sql7="select sum(depamo) from deposittermnew where bracod='".$_GET['bracod']."'
and casdat<'".$_GET['dat']."'";
$res7=mysqli_query($con,$sql7);
$row7=mysqli_num_rows($res7);
$tdnam="TD";
$tdcre1=0;
if($row7>0)
{
	$r7=mysqli_fetch_array($res7);
	if(!$r7[0]==null)
		$tdcre1=$r7[0];					
}

$sql8="select sum(witamo),sum(witintamo) ,sum(sbintamo) from deposittermnew 
where bracod='".$_GET['bracod']."' and witdat<'".$_GET['dat']."'";
$res8=mysqli_query($con,$sql8);
$row8=mysqli_num_rows($res8);
$witamo=0;
$witintamo=0;
$tddeb1=0;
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
 casdat<'".$_GET['dat']."'";
 $res9=mysqli_query($con,$sql9);
$row9=mysqli_num_rows($res9);
$misamo=0;
if($row9>0)
{
	$r9=mysqli_fetch_array($res9);
	if(!$r9[0]==null)
		$misamo=$r9[0];
}
$tddeb1=$witamo+$witintamo+$sbintamo+$misamo;
					
////////////////////////////////////4.Fixed DEPOSIT ACCOUNT////////////////////////////
$sql11="select sum(depamo) from depositfdnew where bracod='".$_GET['bracod']."'
and casdat<'".$_GET['dat']."'";
$res11=mysqli_query($con,$sql11);
$row11=mysqli_num_rows($res11);
$fdnam="FD";
$fdcre1=0;
if($row11>0)
{
	$r11=mysqli_fetch_array($res11);
	if(!$r11[0]==null)
		$fdcre1=$r11[0];					
}
/////////////////////////////////////////////////////////////
/* 	$witdat="1986-01-01";
	$fdnam="FD";
$sql="select casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,traby,offer,extintper,depamo,matdat,intper
,matamo,typoffd,opevounum,clovounum,opechenum,clochenum,witdat,witamo,wittraby,witintper,witintamo,witusenam,creusenam,
sbintamo,nar,proamo,bracod,deptyp,joi from depositfdnew where bracod='".$_GET['bracod']."'
 and  casdat<'".$_GET['dat']."' and (witdat='".$witdat."' or witdat>'".$_GET['dat']."')";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$proamt=0;
if($row>0)
{
	while($r=mysqli_fetch_array($result))
	{
		$proamo=0;
		$proamo=$r[30];
		/////////////////Dynamic Provision Calculation//////////////////////
		//Fetching Provision Amount,Provision Date And Interest Amount
			$sql1="select typoffd,accnum,cernum,prodat,proamo,intamo,oldamo,idnum,creusenam,bracod from fdprovision where 
			accnum='".$r[2]."' and cernum='".$r[3]."' and typoffd='".$r[16]."'
			and bracod='".$r[31]."' and  prodat<'".$_GET['dat']."'";
			$result1=mysqli_query($con,$sql1);
			$row=mysqli_num_rows($result1);
				if($row>0)
				{
					$interest=0;
					while($r1=mysqli_fetch_array($result1))
					{
						$interest=$interest+$r1[5];
						$provdate=$r1[3];
					}
				}
			$proamt=$proamt+($proamo+$interest);	
	}
}	
$fdcre=$proamt; */
	////////////////////////////////////////////////////////////

$sql12="select sum(witamo),sum(witintamo) ,sum(sbintamo) from depositfdnew 
where bracod='".$_GET['bracod']."' and witdat<'".$_GET['dat']."'";
$res12=mysqli_query($con,$sql12);
$row12=mysqli_num_rows($res12);
$witamo=0;
$fddeb1=0;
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
 prodat<'".$_GET['dat']."'";
 $res9=mysqli_query($con,$sql9);
$row9=mysqli_num_rows($res9); */
$intamo1=0;
/* if($row9>0)
{
	$r9=mysqli_fetch_array($res9);
	if(!$r9[0]==null)
		$intamo1=$r9[0];
} */

$fddeb1=$witamo+$witintamo+$sbintamo+$intamo1;
	

///////////////////////////////5.PIGMY//////////////////////////////////////////////
//1.Pigmy Agent Posting
$sql14="select sum(credit),sum(debit) from pigmyagentposting where bracod='".$_GET['bracod']."'
and tradat<'".$_GET['dat']."'";
$res14=mysqli_query($con,$sql14);
$row14=mysqli_num_rows($res14);
$heanam="pig age pos";
$pigcre1=0;
$pigdeb1=0;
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
and tradat<'".$_GET['dat']."'";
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
and clodat<'".$_GET['dat']."' ";
$res17=mysqli_query($con,$sql17);
$row17=mysqli_num_rows($res17);
$cloamo=0;
$intamo=0;
$misc=0;
$comamo1=0;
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
and tradat<'".$_GET['dat']."' ";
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
 
 $pigcre1=$credit+$comamo1+$misc;
 $pigdeb1=$debit;


////////////////////////////6.RD////////////////////////////////////////
//1.Create new RD
$sql20="select sum(credit) from rddeposit where bracod='".$_GET['bracod']."'
and tradat<'".$_GET['dat']."'";
$res20=mysqli_query($con,$sql20);
$row20=mysqli_num_rows($res20);
$rdcre1=0;
$rddeb1=0;
if($row20>0)
{
	$r20=mysqli_fetch_array($res20);
	if(!$r20[0]==null)
	$rdcre1=$r20[0];
}
//2.RD Agent Commission
$sql21="select sum(comamo) from rdagentcommision where bracod='".$_GET['bracod']."'
and tradat<'".$_GET['dat']."' ";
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
$sql22="select sum(cloamo),sum(intamo),sum(misc) from depositrdnew where bracod='".$_GET['bracod']."'
and clodat<'".$_GET['dat']."'  ";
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
$rddeb1=$comamo+$cloamo+$intamo+$misc;

/////////////////////7.Installment Loan////////////////////////
$sql23="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
instalment_loan_tran where bracod='".$_GET['bracod']."' and casdat<'".$_GET['dat']."' ";
$res23=mysqli_query($con,$sql23);
$row23=mysqli_num_rows($res23);
$insloacre1=0;
$insloadeb1=0;
if($row23>0)
{
	$r23=mysqli_fetch_array($res23);
	$insloacre1=$r23[0]+$r23[1]+$r23[2]+$r23[3];
	if(!$r23[4]==null)
		$insloadeb1=$r23[4];
}

/////////////////////8.Non-Installment Loan////////////////////////
$sql25="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
noninstalment_loan_tran where bracod='".$_GET['bracod']."' and casdat<'".$_GET['dat']."' ";
$res25=mysqli_query($con,$sql25);
$row25=mysqli_num_rows($res25);
$nonloacre1=0;
$nonloadeb1=0;
if($row25>0)
{
	$r25=mysqli_fetch_array($res25);
	$nonloacre1=$r25[0]+$r25[1]+$r25[2]+$r25[3];
	if(!$r25[4]==null)
		$nonloadeb1=$r25[4];
}

/////////////////////9.Deposit Loan////////////////////////
$sql27="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
deposit_loan_tran where bracod='".$_GET['bracod']."' and casdat<'".$_GET['dat']."' ";
$res27=mysqli_query($con,$sql27);
$row27=mysqli_num_rows($res27);
$deploacre1=0;
$deploadeb1=0;
if($row27>0)
{
	$r27=mysqli_fetch_array($res27);
	$deploacre1=$r27[0]+$r27[1]+$r27[2]+$r27[3];
	if(!$r27[4]==null)
		$deploadeb1=$r27[4];
}

//////////////////////10.Other Transaction///////////////////////////
$sql29="select sum(cre),sum(deb) from otherstransaction where bracod='".$_GET['bracod']."' 
and casdat<'".$_GET['dat']."'";
$res29=mysqli_query($con,$sql29);
$row29=mysqli_num_rows($res29);
$othcre1=0;
$othdeb1=0;
if($row29>0)
{
	$r29=mysqli_fetch_array($res29);
	if(!$r29[0]==null)
		$othcre1=$r29[0];
	if(!$r29[1]==null)
		$othdeb1=$r29[1];
}

//////////////////////11.bank Transaction///////////////////////////
$sql29="select sum(cre),sum(deb) from banktransaction  where casdat<'".$_GET['dat']."'";
$res29=mysqli_query($con,$sql29);
$row29=mysqli_num_rows($res29);
$bancre1=0;
$bandeb1=0;
if($row29>0)
{
	$r29=mysqli_fetch_array($res29);
	if(!$r29[0]==null)
		$bancre1=$r29[0];
	if(!$r29[1]==null)
		$bandeb1=$r29[1];
}

//////////////////////11.Income And Expanse///////////////////////////
$sql31="select sum(incom),sum(expence) from incomeexpense where bracod='".$_GET['bracod']."' 
and casdat<'".$_GET['dat']."'";
$res31=mysqli_query($con,$sql31);
$row31=mysqli_num_rows($res31);
$inccre1=0;
$incdeb1=0;
if($row31>0)
{
	$r31=mysqli_fetch_array($res31);
	if(!$r31[0]==null)
		$inccre1=$r31[0];
	if(!$r31[1]==null)
		$incdeb1=$r31[1];
}
//////////////////////12.Carrier-old Profit/Loss///////////////////////////
$heanam="Carrier-old Pro/Los";
$sql31="select sum(credit),sum(debit) from profitorloss_tran where bracod='".$_GET['bracod']."' 
and casdat<'".$_GET['dat']."'";
$res31=mysqli_query($con,$sql31);
$row31=mysqli_num_rows($res31);
$carcredit=0;
$cardebit=0;

if($row31>0)
{
	$r31=mysqli_fetch_array($res31);
	if(!$r31[0]==null)
		$carcredit=$r31[0];
	if(!$r31[1]==null)
		$cardebit=$r31[1];
}
//////////////////////13.SB Interest///////////////////////////
$heanam="SB Interest";
$sql31="select sum(amo) from sbinterest where bracod='".$_GET['bracod']."' 
and dat<'".$_GET['dat']."'";
$res31=mysqli_query($con,$sql31);
$row31=mysqli_num_rows($res31);
$sbint=0;
if($row31>0)
{
	$r31=mysqli_fetch_array($res31);
	if(!$r31[0]==null)
		$sbint=$r31[0];
}
//Calculating Particular Day Credit and Debit
$cresum=$shacre1+$sbcre1+$tdcre1+$fdcre1+$pigcre1+$rdcre1+$insloacre1+$nonloacre1+
			$deploacre1+$inccre1+$othcre1+$carcredit+$bancre1;
			//echo "credit=".$shacre1."+".$sbcre1."+".$tdcre1."+".$fdcre1."+".$pigcre1."+".$rdcre1."+".$insloacre1."+".$nonloacre1."+".
			//$deploacre1."+".$othcre1."+".$inccre1."+".$bancre1."+".$carcredit."||";
			
$debsum=$shadeb1+$sbdeb1+$tddeb1+$fddeb1+$pigdeb1+$rddeb1+$insloadeb1+$nonloadeb1
		+$deploadeb1+$incdeb1+$othdeb1+$cardebit+$sbint+$bandeb1;
		//echo "Debit=".$shadeb1."+".$sbdeb1."+".$tddeb1."+".$fddeb1."+".$pigdeb1."+".$rddeb1."+".$insloadeb1."+".$nonloadeb1
		//."+".$deploadeb1."+".$othdeb1."+".$incdeb1."+".$bandeb1."+".$cardebit."+".$sbint."||";
?>