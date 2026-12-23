<?php
include 'inv_connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
	//Clearing openingbalance table
	$sql="delete from openingbalance";
	$result=mysqli_query($con,$sql);
	
	////////1.Ledger Head//////////////////////////////////////////////////////////////
	$sql1="select heanam from leahea_tran where bracod='".$_GET['bracod']."' and dat>'".$casdat."' and dat<'".$_GET['frodat']."'
	 group by heanam order by heanam";
	$result1=mysqli_query($con,$sql1);
	while($r1=mysqli_fetch_array($result1))
	{
		$head=$r1[0];
		$sql11="select sum(credit),sum(debit) from leahea_tran where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
				and dat<'".$_GET['frodat']."' and heanam='".$r1[0]."'";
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
		//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
		$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$learec."','".$leapay."')";
		$result22=mysqli_query($con,$sql22);
	}
		
	////////2.Purchase//////////////////////////////////////////////////////////////
	$ret=0;
	$purret=0;
	$candat="1986-01-01";  //Cancel date
	$retdat="1986-01-01";  //Return date
	$sql2="select sum(amt) from invoice_purchase where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<'".$_GET['frodat']."' and (retdat>='".$_GET['frodat']."' or retdat='".$retdat."') and salret='".$purret."'";
	$result2=mysqli_query($con,$sql2);
	$r2=mysqli_fetch_array($result2);
	if($r2[0]==null)
		$puramt=0;
	else
		$puramt=$r2[0];
	
	$sql2="select sum(amt) from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<'".$_GET['frodat']."' and (retdat>='".$_GET['frodat']."' or retdat='".$retdat."') and salret='".$purret."'
	and (candat>='".$_GET['frodat']."' or candat='".$candat."')";
	$result2=mysqli_query($con,$sql2);
	$r2=mysqli_fetch_array($result2);
	if($r2[0]==null)
		$puramt=$puramt;
	else
		$puramt=$puramt+$r2[0];
	
	$head="Purchase";
	//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
	$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."',0,'".$puramt."')";
	$result22=mysqli_query($con,$sql22);	
		
	////////3.Sales//////////////////////////////////////////////////////////////
	$sql3="select sum(amt) from sales where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<'".$_GET['frodat']."' and (retdat>='".$_GET['frodat']."' or retdat='".$retdat."') and purret='".$purret."'";
	$result3=mysqli_query($con,$sql3);
	$r3=mysqli_fetch_array($result3);
	if($r3[0]==null)
		$salamt=0;
	else
		$salamt=$r3[0];
	$head="Sales";
	//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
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
				and dat<'".$_GET['frodat']."' and taxtyp='".$r4[0]."' and (retdat>='".$_GET['frodat']."' or retdat='".$retdat."') and salret='".$purret."'";
		$result44=mysqli_query($con,$sql44);
		$r44=mysqli_fetch_array($result44);
		if($r44[0]==null)
			$taxpay=0;
		else
			$taxpay=$r44[0];
		////b.From Non-Invoice Purchase_tax Table
		$sql44="select sum(taxamt) from noninvoice_purchase_tax where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
			and dat<'".$_GET['frodat']."' and taxtyp='".$r4[0]."' and (retdat>='".$_GET['frodat']."' or retdat='".$retdat."') 
			and salret='".$purret."' and (candat>='".$_GET['frodat']."' or candat='".$candat."')";
		$result44=mysqli_query($con,$sql44);
		$r44=mysqli_fetch_array($result44);
		if($r44[0]==null)
			$taxpay=$taxpay;
		else
			$taxpay=$taxpay+$r44[0];
		////c.From Sale_tax Table
		$sql42="select sum(taxamt) from sales_tax where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
				and dat<'".$_GET['frodat']."' and taxtyp='".$r4[0]."' and (retdat>='".$_GET['frodat']."' or retdat='".$retdat."') and purret='".$purret."'";
		$result42=mysqli_query($con,$sql42);
		$r42=mysqli_fetch_array($result42);
		if($r42[0]==null)
			$taxrec=0;
		else
			$taxrec=$r42[0];
		//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
		$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$taxrec."','".$taxpay."')";
		$result22=mysqli_query($con,$sql22);
	}
	
	///////5.other inc and exp from sales and purchase(like hamali,transport,badagi,disamt)
	////a.From Invoice Purchase Table
	$sql5="select badagi,transport,hamali,disamt from invoice_purchase where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<'".$_GET['frodat']."' and (retdat>='".$_GET['frodat']."' or retdat='".$retdat."') and salret='".$purret."' group by puridno";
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
	////b.From non-Invoice Purchase Table
	$sql5="select badagi,transport,hamali,disamt from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<'".$_GET['frodat']."' and (retdat>='".$_GET['frodat']."' or retdat='".$retdat."') and salret='".$purret."' 
	 and (candat>='".$_GET['frodat']."' or candat='".$candat."') group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		$badpay=$badpay+$r5[0];
		$trapay=$trapay+$r5[1];
		$hampay=$hampay+$r5[2];
		$disamtrec=$disamtrec+$r5[3];
	}
	////b.From Sales Table
	$sql6="select badagi,transport,hamali,disamt from sales where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<'".$_GET['frodat']."' and (retdat>='".$_GET['frodat']."' or retdat='".$retdat."') and purret='".$purret."' group by salidno";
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
	//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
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
	and dat<'".$_GET['frodat']."' group by heanam order by heanam";
	$result1=mysqli_query($con,$sql1);
	while($r1=mysqli_fetch_array($result1))
	{
		$head=$r1[0];
		$sql11="select sum(credit),sum(debit) from incexp_tran where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
		and dat<'".$_GET['frodat']."' and heanam='".$r1[0]."'";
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
	////a.From Purchase Table
	$sql5="select roupre,rouval from invoice_purchase where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<'".$_GET['frodat']."' and (retdat>='".$_GET['frodat']."' or retdat='".$retdat."') and salret='".$purret."' group by puridno";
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
	$sql5="select roupre,rouval from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<'".$_GET['frodat']."' and (retdat>='".$_GET['frodat']."' or retdat='".$retdat."') and salret='".$purret."'
	and (candat>='".$_GET['frodat']."' or candat='".$candat."') group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==1)
			$purroulos=$purroulos+$r5[1];
		else if($r5[0]==2)
			$purroupro=$purroupro+$r5[1];
	}
	$head="Purchase Roundup";
	$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$purroupro."','".$purroulos."')";
	$result22=mysqli_query($con,$sql22);
	
	////b.From Sales Table
	$sql6="select roupre,rouval from sales where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
	and dat<'".$_GET['frodat']."' and (retdat>='".$_GET['frodat']."' or retdat='".$retdat."') and purret='".$purret."' group by salidno";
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
	
	////////8.GST transaction//////////////////////////////////////////////////////////////
	$sql1="select gsttyp from gst_tran where bracod='".$_GET['bracod']."' and dat>'".$casdat."' and dat<'".$_GET['frodat']."'
	 group by gsttyp order by gsttyp";
	$result1=mysqli_query($con,$sql1);
	while($r1=mysqli_fetch_array($result1))
	{
		$head=$r1[0];
		$sql11="select sum(credit),sum(debit) from gst_tran where bracod='".$_GET['bracod']."' and dat>'".$casdat."'
				and dat<'".$_GET['frodat']."' and gsttyp='".$r1[0]."'";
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
		//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
		$sql22="insert into openingbalance(heanam,credit,debit) values('".$head."','".$learec."','".$leapay."')";
		$result22=mysqli_query($con,$sql22);
	}
	////////////////////////////////////////////////////End//////////////////////////////////	
?>