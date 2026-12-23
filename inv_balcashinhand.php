<?php
include 'inv_connection.php';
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
	/////Inserting into openingbalance table/////////////////////
	////////1.Ledger Head////////////////////////////////////////////////////////////// 
	$sql1="select heanam from leahea_tran where bracod='".$_GET['bracod']."' and dat>'".$casdat."' and dat<='".$_GET['dat']."'
	 group by heanam order by heanam";
	$result1=mysqli_query($con,$sql1);
	while($r1=mysqli_fetch_array($result1))
	{
		$head=$r1[0];
		$sql11="select sum(credit),sum(debit) from leahea_tran where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
				and dat<='".$_GET['dat']."' and heanam='".$r1[0]."'";
		$result11=mysqli_query($con,$sql11);
		$r11=mysqli_fetch_array($result11);
		if($r11[0]==null)
			$learec=0;
		else
			$learec=$r11[0];
		if($r11[1]==null)
			$leapay=0;
		else
			$leapay=$r11[1];
		//////////////INSERTING INTO openingbalance REPORT TABLE////////////////////
		$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$learec."','".$leapay."')";
		$result22=mysqli_query($con,$sql22);
	}
		
	////////2.Purchase//////////////////////////////////////////////////////////////
	$ret=0;
	$purret=0;
	$candat="1986-01-01";  //Cancel date
	$retdat="1986-01-01";  //Return date
	$sql2="select sum(amt) from invoice_purchase where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<='".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."'";
	$result2=mysqli_query($con,$sql2);
	$r2=mysqli_fetch_array($result2);
	if($r2[0]==null)
		$puramt=0;
	else
		$puramt=$r2[0];
	$head="Invoice Purchase";
	//////////////INSERTING INTO openingbalance REPORT TABLE////////////////////
	$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."',0,'".$puramt."')";
	$result22=mysqli_query($con,$sql22);

	$sql8="select sum(amt) from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<='".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."'
	and (candat>'".$_GET['dat']."' or candat='".$candat."')";
	$result8=mysqli_query($con,$sql8);
	$r8=mysqli_fetch_array($result8);
	if($r8[0]==null)
		$puramt1=0;
	else
		$puramt1=$r8[0];
	$head="Non-Invoice Purchase";
	//////////////INSERTING INTO openingbalance REPORT TABLE////////////////////
	$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."',0,'".$puramt1."')";
	$result22=mysqli_query($con,$sql22);	
		
	////////3.Sales//////////////////////////////////////////////////////////////
	$sql3="select sum(amt) from sales where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<='".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and purret='".$purret."'";
	$result3=mysqli_query($con,$sql3);
	$r3=mysqli_fetch_array($result3);
	if($r3[0]==null)
		$salamt=0;
	else
		$salamt=$r3[0];
	$head="Sales";
	//////////////INSERTING INTO openingbalance REPORT TABLE////////////////////
	$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$salamt."',0)";
	$result22=mysqli_query($con,$sql22);
	
	////////4.Tax Detail//////////////////////////////////////////////////////////////
	$sql4="select taxnam from tax_list order by taxnam";
	$result4=mysqli_query($con,$sql4);
	while($r4=mysqli_fetch_array($result4))
	{
		$head=$r4[0];
		////a.From Invoice Purchase_tax Table
		$sql44="select sum(taxamt) from invoice_purchase_tax where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
				and dat<='".$_GET['dat']."' and taxtyp='".$r4[0]."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."')
				and salret='".$purret."'";
		$result44=mysqli_query($con,$sql44);
		$r44=mysqli_fetch_array($result44);
		if($r44[0]==null)
			$taxpay=0;
		else
			$taxpay=$r44[0];
		
		////b.From Non-Invoice Purchase_tax Table
		$sql444="select sum(taxamt) from noninvoice_purchase_tax where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
				and dat<='".$_GET['dat']."' and taxtyp='".$r4[0]."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."')
				and salret='".$purret."' and (candat>'".$_GET['dat']."' or candat='".$candat."')";
		$result444=mysqli_query($con,$sql444);
		$r444=mysqli_fetch_array($result444);
		if($r444[0]==null)
			$taxpay=$taxpay;
		else
			$taxpay=$taxpay+$r444[0];
		
		////c.From Sale_tax Table
		$sql42="select sum(taxamt) from sales_tax where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
				and dat<='".$_GET['dat']."' and taxtyp='".$r4[0]."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."')
				and purret='".$purret."'";
		$result42=mysqli_query($con,$sql42);
		$r42=mysqli_fetch_array($result42);
		if($r42[0]==null)
			$taxrec=0;
		else
			$taxrec=$r42[0];
		////////////////GST Transaction//////////////////////////
		$sql11="select sum(credit),sum(debit) from gst_tran where bracod='".$_GET['bracod']."' and
		dat>'".$casdat."' and dat<='".$_GET['dat']."' and gsttyp='".$r4[0]."'";
		$result11=mysqli_query($con,$sql11);
		$r11=mysqli_fetch_array($result11);
		if($r11[0]==null)
			$cre=0;
		else
			$cre=$r11[0];
		if($r11[1]==null)
			$deb=0;
		else
			$deb=$r11[1];
		//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
		$taxrec=$taxrec+$cre;
		$taxpay=$taxpay+$deb;
		//////////////INSERTING INTO openingbalance REPORT TABLE////////////////////
		$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$taxrec."','".$taxpay."')";
		$result22=mysqli_query($con,$sql22);
	}
	
	///////5.other inc and exp from sales and purchase(like hamali,transport,badagi,disamt)
	////a.From Invoice Purchase Table
	$sql5="select badagi,transport,hamali,disamt from invoice_purchase where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<='".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."' 
	group by puridno";
	$result5=mysqli_query($con,$sql5);
	$badpay=0;
	$trapay=0;
	$hampay=0;
	$disamtrec=0;
	while($r5=mysqli_fetch_array($result5))
	{
		$badpay=$badpay+$r5[0];
		$trapay=$trapay+$r5[1];
		$hampay=$hampay+$r5[2];
		$disamtrec=$disamtrec+$r5[3];
	}
	////b.From Non Invoice Purchase Table
	$sql55="select badagi,transport,hamali,disamt from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<='".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."' 
	and (candat>'".$_GET['dat']."' or candat='".$candat."') group by puridno";
	$result55=mysqli_query($con,$sql55);
	while($r55=mysqli_fetch_array($result55))
	{
		$badpay=$badpay+$r55[0];
		$trapay=$trapay+$r55[1];
		$hampay=$hampay+$r55[2];
		$disamtrec=$disamtrec+$r55[3];
	}
	
	////c.From Sales Table
	$sql6="select badagi,transport,hamali,disamt from sales where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<='".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and purret='".$purret."' 
	group by salidno";
	$result6=mysqli_query($con,$sql6);
	$badrec=0;
	$trarec=0;
	$hamrec=0;
	$disamtpay=0;
	while($r6=mysqli_fetch_array($result6))
	{
		$badrec=$badrec+$r6[0];
		$trarec=$trarec+$r6[1];
		$hamrec=$hamrec+$r6[2];
		$disamtpay=$disamtpay+$r6[3];
	}
	//////////////INSERTING INTO openingbalance REPORT TABLE////////////////////
	$head="Badagi";
	$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$badrec."','".$badpay."')";
	$result22=mysqli_query($con,$sql22);
	$head="Transport";
	$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$trarec."','".$trapay."')";
	$result22=mysqli_query($con,$sql22);
	$head="Hamali";
	$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$hamrec."','".$hampay."')";
	$result22=mysqli_query($con,$sql22);
	$head="Discount Amt";
	$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$disamtrec."','".$disamtpay."')";
	$result22=mysqli_query($con,$sql22);
	
	////////6.Income and Expenses Head//////////////////////////////////////////////////////////////
	$sql1="select heanam from incexp_tran where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<='".$_GET['dat']."' group by heanam order by heanam";
	$result1=mysqli_query($con,$sql1);
	while($r1=mysqli_fetch_array($result1))
	{
		$head=$r1[0];
		$sql11="select sum(credit),sum(debit) from incexp_tran where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
		and dat<='".$_GET['dat']."' and heanam='".$r1[0]."'";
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
		$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$profit."','".$loss."')";
		$result22=mysqli_query($con,$sql22);
	}
	
	///////7.other inc and exp from sales and purchase(like round value)
	////a.From Invoice Purchase Table
	$sql5="select roupre,rouval from invoice_purchase where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<='".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."' 
	group by puridno";
	$result5=mysqli_query($con,$sql5);
	$purroulos=0;
	$purroupro=0;
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==1)
			$purroulos=$purroulos+$r5[1];
		else if($r5[0]==2)
			$purroupro=$purroupro+$r5[1];
	}
	$head="Invoice Purchase Roundup";
	$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$purroupro."','".$purroulos."')";
	$result22=mysqli_query($con,$sql22);
	
	////b.From Non Invoice Purchase Table
	$sql55="select roupre,rouval from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<='".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."' 
	and (candat>'".$_GET['dat']."' or candat='".$candat."') group by puridno";
	$result55=mysqli_query($con,$sql55);
	$purroulos1=0;
	$purroupro1=0;
	while($r55=mysqli_fetch_array($result55))
	{
		if($r55[0]==1)
			$purroulos1=$purroulos1+$r55[1];
		else if($r55[0]==2)
			$purroupro1=$purroupro1+$r55[1];
	}
	$head="Non-Invoice Purchase Roundup";
	$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$purroupro1."','".$purroulos1."')";
	$result22=mysqli_query($con,$sql22);
	
	////c.From Sales Table
	$sql6="select roupre,rouval from sales where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<='".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and purret='".$purret."' 
	group by salidno";
	$result6=mysqli_query($con,$sql6);
	$salroulos=0;
	$salroupro=0;
	while($r6=mysqli_fetch_array($result6))
	{
		if($r6[0]==1)
			$salroupro=$salroupro+$r6[1];
		else if($r6[0]==2)
			$salroulos=$salroulos+$r6[1];
	}
	$head="Sales Roundup";
	$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$salroupro."','".$salroulos."')";
	$result22=mysqli_query($con,$sql22);
	////////////////////////////////////////////////////End//////////////////////////////////
}
	
	///////////////////////Calculating cashinhand/////////////////////////////
	/* $cre=0;
	$deb=0;
	$ob=0;
	$sql="select sum(credit),sum(debit) from openingbalance";
	$result=mysqli_query($con,$sql);
	$arra1=mysqli_fetch_array($result);
	if($arra1[0]!=null)
		$cre=$arra1[0];
	if($arra1[1]!=null)
		$deb=$arra1[1];
	$ob=$cash+$cre-$deb; */
?>