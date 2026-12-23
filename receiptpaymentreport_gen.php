<?php
//include 'session.php';
include 'inv_connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
	////////////////////DELETING receiptpayment_Report/////////////////////
	$sql="delete from receiptpayment_report";
	$result=mysqli_query($con,$sql);
	$_GET['frodat']=$_GET['dat'];
	$_GET['todat']=$_GET['enddat'];
	////////1.Ledger Head//////////////////////////////////////////////////////////////
	$sql1="select heanam from leahea_tran where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' group by heanam order by heanam";
	$result1=mysqli_query($con,$sql1);
	while($r1=mysqli_fetch_array($result1))
	{
		$sql2="select subheanam,subheakannam from ledger_subhead where heanam='".$r1[0]."'";
			$res2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($res2);
			if($row2>0)
			{
				while($r2=mysqli_fetch_array($res2))
				{
					$head=$r2[0];
					$heakan44=$r2[1];
					////////////////////////////////////////////////////////////////////////////
					$sql11="select sum(credit),sum(debit) from leahea_tran where bracod='".$_GET['bracod']."' and 
					dat>='".$_GET['frodat']."'and dat<='".$_GET['todat']."' and heanam='".$r1[0]."' 
					and subnam='".$r2[0]."'";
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
					$sql22="insert into receiptpayment_report(heanam,rec,pay,heakannam) 
					values('".$head."','".$learec."','".$leapay."','".$heakan44."')";
					$result22=mysqli_query($con,$sql22);
				}
			}
	}
		
	////////2.Purchase//////////////////////////////////////////////////////////////
	$ret=0;
	$candat="1986-01-01";  //Cancel date
	$retdat="1986-01-01";  //Return date
	$purret=0;
	$sql7="select gronam,grokannam from group_list order by gronam";
	$result7=mysqli_query($con,$sql7);
	while($r7=mysqli_fetch_array($result7))
	{
		////////2.1 Invoice Purchase//////////////////////////////////////////////////////////////
		$sql2="select sum(amt) from invoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
		and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and salret='".$purret."'
		and itegro='".$r7[0]."'";
		$result2=mysqli_query($con,$sql2);
		$r2=mysqli_fetch_array($result2);
		if($r2[0]==null)
			$puramt=0;
		else
			$puramt=$r2[0];
		////////2.2 Non-Invoice Purchase//////////////////////////////////////////////////////////////
		$sql2="select sum(amt) from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
		and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and salret='".$purret."'
		and itegro='".$r7[0]."' and (candat>'".$_GET['todat']."' or candat='".$candat."')";
		$result2=mysqli_query($con,$sql2);
		$r2=mysqli_fetch_array($result2);
		if($r2[0]==null)
			$puramt=$puramt;
		else
			$puramt=$puramt+$r2[0];
		$head=$r7[0];
		$headkan=$r7[1];
		//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
		$sql22="insert into receiptpayment_report(heanam,rec,pay,heakannam) values('".$head."',0,'".$puramt."','".$headkan."')";
		$result22=mysqli_query($con,$sql22);	
			
		////////3.Sales//////////////////////////////////////////////////////////////
		$sql3="select sum(amt) from sales where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
		and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and purret='".$purret."'
		and itegro='".$r7[0]."'";
		$result3=mysqli_query($con,$sql3);
		$r3=mysqli_fetch_array($result3);
		if($r3[0]==null)
			$salamt=0;
		else
			$salamt=$r3[0];
		$head=$r7[0];
		$headkan=$r7[1];
		//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
		$sql22="insert into receiptpayment_report(heanam,rec,pay,heakannam) values('".$head."','".$salamt."',0,'".$headkan."')";
		$result22=mysqli_query($con,$sql22);
	}
	
	////////4.Tax Detail//////////////////////////////////////////////////////////////
	$sql4="select taxnam,taxkannam from tax_list order by taxnam";
	$result4=mysqli_query($con,$sql4);
	while($r4=mysqli_fetch_array($result4))
	{
		$head=$r4[0];
		$headkan=$r4[1];
		////a.From Invoice Purchase_tax Table
		$sql44="select sum(taxamt) from invoice_purchase_tax where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
				and dat<='".$_GET['todat']."' and taxtyp='".$r4[0]."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."')
				and salret='".$purret."'";
		$result44=mysqli_query($con,$sql44);
		$r44=mysqli_fetch_array($result44);
		if($r44[0]==null)
			$taxpay=0;
		else
			$taxpay=$r44[0];
		////b.From non invoice Purchase_tax Table
		$sql44="select sum(taxamt) from noninvoice_purchase_tax where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
				and dat<='".$_GET['todat']."' and taxtyp='".$r4[0]."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."')
				and salret='".$purret."' and (candat>'".$_GET['todat']."' or candat='".$candat."')";
		$result44=mysqli_query($con,$sql44);
		$r44=mysqli_fetch_array($result44);
		if($r44[0]==null)
			$taxpay=$taxpay;
		else
			$taxpay=$taxpay+$r44[0];
		////c.From Sale_tax Table
		$sql42="select sum(taxamt) from sales_tax where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
				and dat<='".$_GET['todat']."' and taxtyp='".$r4[0]."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and purret='".$purret."'";
		$result42=mysqli_query($con,$sql42);
		$r42=mysqli_fetch_array($result42);
		if($r42[0]==null)
			$taxrec=0;
		else
			$taxrec=$r42[0];
		////////////////GST Transaction//////////////////////////
		////////////////////////////////////////////////////////////////////////////
		$sql11="select sum(credit),sum(debit) from gst_tran where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
				and dat<='".$_GET['todat']."' and gsttyp='".$r4[0]."'";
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
		//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
		$sql22="insert into receiptpayment_report(heanam,rec,pay,heakannam) values('".$head."','".$taxrec."','".$taxpay."','".$headkan."')";
		$result22=mysqli_query($con,$sql22);
	}
	
	///////5.other inc and exp from sales and purchase(like hamali,transport,badagi,disamt)
	////a.From Invoice Purchase Table
	$sql5="select badagi,transport,hamali,disamt from invoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and salret='".$purret."' group by puridno";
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
	$sql5="select badagi,transport,hamali,disamt from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and salret='".$purret."' 
	and (candat>'".$_GET['todat']."' or candat='".$candat."') group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		$badpay=$badpay+$r5[0];
		$trapay=$trapay+$r5[1];
		$hampay=$hampay+$r5[2];
		$disamtrec=$disamtrec+$r5[3];
	}
	
	////c.From Sales Table
	$sql6="select badagi,transport,hamali,disamt from sales where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and purret='".$purret."' group by salidno";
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
	$headkan="ಬಾಡಿಗೆ";
	$sql22="insert into receiptpayment_report(heanam,rec,pay,heakannam) values('".$head."','".$badrec."','".$badpay."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	$head="Transport";
	$headkan="ಸಾರಿಗೆ ವೆಚ್ಚ";
	$sql22="insert into receiptpayment_report(heanam,rec,pay,heakannam) values('".$head."','".$trarec."','".$trapay."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	$head="Hamali";
	$headkan="ಹಮಾಲಿ";
	$sql22="insert into receiptpayment_report(heanam,rec,pay,heakannam) values('".$head."','".$hamrec."','".$hampay."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	$head="Discount Amt";
	$headkan="ರಿಯಾಯಿತಿ ಹಣ";
	$sql22="insert into receiptpayment_report(heanam,rec,pay,heakannam) values('".$head."','".$disamtrec."','".$disamtpay."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	//////////////////////////////////////////////////////////////////////////////////////
	
	///////6.other inc and exp from sales and purchase(like round value)
	////a.From Invoice Purchase Table
	$sql5="select roupre,rouval from invoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and salret='".$purret."' group by puridno";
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
	$head="Invoice Purchase Treading Miscelleneous";
	$headkan=" ಖರೀದಿ ವ್ಯಾಪಾರಿ ಸಾದಿಲವಾರ";
	//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
	$sql22="insert into receiptpayment_report(heanam,rec,pay,heakannam) values('".$head."','".$purroupro."','".$purroulos."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	
	////b.From Non-invoice Purchase Table
	$sql5="select roupre,rouval from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and salret='".$purret."' 
	and (candat>'".$_GET['todat']."' or candat='".$candat."') group by puridno";
	$result5=mysqli_query($con,$sql5);
	$purroulos1=0;
	$purroupro1=0;
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==1)
			$purroulos1=$purroulos1+$r5[1];
		else if($r5[0]==2)
			$purroupro1=$purroupro1+$r5[1];
	}
	$head="Non-Invoice Purchase Treading Miscelleneous";
	$headkan="ರಹಿತ ಖರೀದಿ ವ್ಯಾಪಾರಿ ಸಾದಿಲವಾರ";
	//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
	$sql22="insert into receiptpayment_report(heanam,rec,pay,heakannam) values('".$head."','".$purroupro1."','".$purroulos1."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	
	////c.From Sales Table
	$sql6="select roupre,rouval from sales where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and purret='".$purret."' group by salidno";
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
	$head="Sales Treading Miscelleneous";
	$headkan="ವಿಕ್ರಿ ವ್ಯಾಪಾರಿ ಸಾದಿಲವಾರ";
	//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
	$sql22="insert into receiptpayment_report(heanam,rec,pay,heakannam) values('".$head."','".$salroupro."','".$salroulos."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	////////////////////////////////////////////////////////////////////////////////////////////////
	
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
					$sql11="select sum(credit),sum(debit) from incexp_tran where bracod='".$_GET['bracod']."' and 
					dat>='".$_GET['frodat']."' and dat<='".$_GET['todat']."' and heanam='".$r1[0]."' and 
					subnam='".$r2[0]."'";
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
					//////////////INSERTING INTO RECEIPT AND PAYMENT REPORT TABLE////////////////////
					$sql22="insert into receiptpayment_report(heanam,rec,pay,heakannam) 
					values('".$head."','".$profit."','".$loss."','".$headkan."')";
					$result22=mysqli_query($con,$sql22);
				}
			}
	}
	////////////////////////////////////////////////////////////////////////////////////////////////
	
	///////////////////////////////////////////////////////////////////////////////////////////////////		
	$sql88="select heanam,rec,pay,heakannam from receiptpayment_report where rec<>0 or pay<>0  order by idno";
	$result88=mysqli_query($con,$sql88);
	$invrow=mysqli_num_rows($result88);
	if($invrow>0)
	{
		$a=0;
		while($r88=mysqli_fetch_array($result88))
		{				
				$invrec[$a][0]=$r88[0];
				$invrec[$a][1]=$r88[1];
				$invrec[$a][2]=$r88[2];
				$invrec[$a][3]=$r88[3];
			$a++;
		}
		
	}
	else 
		echo mysqli_error($con);

	/* ////////////////////////fetching a branch name////////////////////
	$sql9="select branameng from branchmaster where bracod='".$_GET['bracod']."'";
	$result9=mysqli_query($con,$sql9);
	$r9=mysqli_fetch_array($result9);
	echo $r9[0];//BRANCH NAME
	echo "||"; */
	
///////////////////////Opening Balance (Cash in Hand)/////////////////////
include 'inv_reppaycashinhandgen.php';

mysqli_close($con);

include 'connection.php';
if($invrow>0)
{
	for($j=0;$j<$invrow;$j++)
	{
		$sql22="insert into receiptpayment(heanameng,heanamkan,totcr,totdr) 
			values('".$invrec[$j][0]."','".$invrec[$j][3]."','".$invrec[$j][1]."','".$invrec[$j][2]."')";
		$result22=mysqli_query($con,$sql22);
	}
}
?>