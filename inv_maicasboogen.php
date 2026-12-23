<?php
//include 'session.php';
include 'inv_connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
	////////////////////DELETING receiptpayment_Report/////////////////////
	$sql="delete from maincashbook";
	$result=mysqli_query($con,$sql);
	$cash=1; //cash
	
	////////1.Ledger Head//////////////////////////////////////////////////////////////
	$sql1="select heanam from leahea_tran where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."' group by heanam order by heanam";
	$result1=mysqli_query($con,$sql1);
	while($r1=mysqli_fetch_array($result1))
	{
		$heaeng44=$r1[0];
		/////////////Fetching Kannada name of head name ////////////////////////
		$sqlkan="select heakannam from ledger_head where heanam='".$r1[0]."'";
		$result=mysqli_query($con,$sqlkan);
		$heakan44=0;
		$rkan=mysqli_fetch_array($result);
		$heakan44=$rkan[0];
		////////////////////////////////////////////////////////////////////////////
		$sql11="select subnam from leahea_tran where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
		and heanam='".$r1[0]."' group by subnam order by subnam";
		$result11=mysqli_query($con,$sql11);
		while($r11=mysqli_fetch_array($result11))
		{
			/////////////Fetching Kannada name of sub head name ////////////////////////
			$sqlkan1="select subheakannam from ledger_subhead where subheanam='".$r11[0]."' and heanam='".$r1[0]."'";
			$result1=mysqli_query($con,$sqlkan1);
			$subkan44=0;
			$rkan1=mysqli_fetch_array($result1);
			$subkan44=$rkan1[0];
			////////////////////////////////////////////////////////////////////////////
			$sql3="select accnam from leahea_tran where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
			 and heanam='".$r1[0]."' and subnam='".$r11[0]."' group by accnam order by accnam";
			$result3=mysqli_query($con,$sql3);
			$row2=mysqli_num_rows($result3);
			$noofaccnum44=$row2;
			while($r3=mysqli_fetch_array($result3))
			{
				
						$crecash44=0;
						$crecont44=0;
						$debcash44=0;
						$debcont44=0;
				$sql11="select sum(credit),sum(debit) from leahea_tran where bracod='".$_GET['bracod']."' and
				dat='".$_GET['dat']."' and heanam='".$r1[0]."' and subnam='".$r11[0]."' and accnam='".$r3[0]."'
				and traby='".$cash."'";
				$result8=mysqli_query($con,$sql11);
				$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash44=$r8[0];
						if(!$r8[1]==null)
							$debcash44=$r8[1];
						
						$sql44="select sum(credit),sum(debit) from leahea_tran where bracod='".$_GET['bracod']."' and
				dat='".$_GET['dat']."' and heanam='".$r1[0]."' and subnam='".$r11[0]."' and accnam='".$r3[0]."'
				and traby<>'".$cash."'";
				$result44=mysqli_query($con,$sql44);
				$r9=mysqli_fetch_array($result44);
				if(!$r9[0]==null)
							$crecont44=$r9[0];
						if(!$r9[1]==null)
							$debcont44=$r9[1];
				//////////////INSERTING INTO Maincashbook REPORT TABLE////////////////////
				$head="Other Transaction";
				
				$subeng44=$r11[0];
				$vounum44=0;
				$cretot44=$crecash44+$crecont44;
						$debtot44=$debcash44+$debcont44;
				if($cretot44>0 || $debtot44>0)
				{
					$sql22="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
							vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
							condeb,debtot,subnameng,subnamkan) values('".$head."','".$heaeng44."','".$heakan44."',
							'".$noofaccnum44."','".$vounum44."',0,0
							,0,'".$crecash44."','".$crecont44."','".$cretot44."'
							,'".$debcash44."','".$debcont44."','".$debtot44."','".$subeng44."',
							'".$subkan44."')";
					$result22=mysqli_query($con,$sql22);
				}
			}
		}
	}
		
	////////2.Purchase and Sales//////////////////////////////////////////////////////////////
	$sql7="select gronam from group_list order by gronam";
	$result7=mysqli_query($con,$sql7);
	while($r7=mysqli_fetch_array($result7))
	{
		/////////////Fetching Kannada name of head name ////////////////////////
		$sqlkan="select grokannam from group_list where gronam='".$r7[0]."'";
		$result=mysqli_query($con,$sqlkan);
		$heakan44=0;
		$rkan=mysqli_fetch_array($result);
		$heakan44=$rkan[0];
		////////////////////////////////////////////////////////////////////////////
		
		$sql8="select itenam,itecod,itekannam from item_list where gronam='".$r7[0]."' order by itenam";
		$result8=mysqli_query($con,$sql8);
		$row2=mysqli_num_rows($result8);
		$noofaccnum44=$row2;
		while($r8=mysqli_fetch_array($result8))
		{
			$cash=1; //cash
			//$purret=0;
			////////2.1 Invoice Purchase//////////////////////////////////////////////////////////////
			$sql2="select sum(amt) from invoice_purchase where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."' 
			and itegro='".$r7[0]."' and itecod='".$r8[1]."' and  traby='".$cash."'";
			$result2=mysqli_query($con,$sql2);
			$r2=mysqli_fetch_array($result2);
			if($r2[0]==null)
				$paycash=0;
			else
				$paycash=$r2[0];
			
			$sql2="select sum(amt) from invoice_purchase where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
			and itegro='".$r7[0]."' and itecod='".$r8[1]."' and traby<>'".$cash."'";
			$result2=mysqli_query($con,$sql2);
			$r2=mysqli_fetch_array($result2);
			if($r2[0]==null)
				$paycontra=0;
			else
				$paycontra=$r2[0];
			
			$sql2="select sum(amt) from invoice_purchase where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
			and itegro='".$r7[0]."' and itecod='".$r8[1]."' and traby='".$cash."'";
			$result2=mysqli_query($con,$sql2);
			$r2=mysqli_fetch_array($result2);
			if($r2[0]==null)
				$reccash=0;
			else
				$reccash=$r2[0];
			
			$sql2="select sum(amt) from invoice_purchase where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
			and itegro='".$r7[0]."' and itecod='".$r8[1]."' and traby<>'".$cash."'";
			$result2=mysqli_query($con,$sql2);
			$r2=mysqli_fetch_array($result2);
			if($r2[0]==null)
				$reccontra=0;
			else
				$reccontra=$r2[0];
			
			////////2.2 Non-Invoice Purchase//////////////////////////////////////////////////////////////
			$sql2="select sum(amt) from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
			and itegro='".$r7[0]."' and itecod='".$r8[1]."' and traby='".$cash."'";
			$result2=mysqli_query($con,$sql2);
			$r2=mysqli_fetch_array($result2);
			if($r2[0]==null)
				$paycash=$paycash;
			else
				$paycash=$paycash+$r2[0];
			
			$sql2="select sum(amt) from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
			and itegro='".$r7[0]."' and itecod='".$r8[1]."' and traby<>'".$cash."'";
			$result2=mysqli_query($con,$sql2);
			$r2=mysqli_fetch_array($result2);
			if($r2[0]==null)
				$paycontra=$paycontra;
			else
				$paycontra=$paycontra+$r2[0];
			
			$sql2="select sum(amt) from noninvoice_purchase where bracod='".$_GET['bracod']."' and (retdat='".$_GET['dat']."'
			or candat='".$_GET['dat']."') and itegro='".$r7[0]."' and itecod='".$r8[1]."' and traby='".$cash."'";
			$result2=mysqli_query($con,$sql2);
			$r2=mysqli_fetch_array($result2);
			if($r2[0]==null)
				$reccash=$reccash;
			else
				$reccash=$reccash+$r2[0];
			
			$sql2="select sum(amt) from noninvoice_purchase where bracod='".$_GET['bracod']."' and (retdat='".$_GET['dat']."'
			or candat='".$_GET['dat']."') and itegro='".$r7[0]."' and itecod='".$r8[1]."' and traby<>'".$cash."'";
			$result2=mysqli_query($con,$sql2);
			$r2=mysqli_fetch_array($result2);
			if($r2[0]==null)
				$reccontra=$reccontra;
			else
				$reccontra=$reccontra+$r2[0];	
				
			////////3.Sales//////////////////////////////////////////////////////////////
			$sql3="select sum(amt) from sales where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
			and itegro='".$r7[0]."' and itecod='".$r8[1]."' and traby='".$cash."' ";
			$result3=mysqli_query($con,$sql3);
			$r3=mysqli_fetch_array($result3);
			if($r3[0]==null)
				$reccash=$reccash;
			else
				$reccash=$reccash+$r3[0];
			
			$sql3="select sum(amt) from sales where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
			and itegro='".$r7[0]."' and itecod='".$r8[1]."' and traby<>'".$cash."' ";
			$result3=mysqli_query($con,$sql3);
			$r3=mysqli_fetch_array($result3);
			if($r3[0]==null)
				$reccontra=$reccontra;
			else
				$reccontra=$reccontra+$r3[0];
			
			$sql3="select sum(amt) from sales where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
			and itegro='".$r7[0]."' and itecod='".$r8[1]."' and traby='".$cash."' ";
			$result3=mysqli_query($con,$sql3);
			$r3=mysqli_fetch_array($result3);
			if($r3[0]==null)
				$paycash=$paycash;
			else
				$paycash=$paycash+$r3[0];
			
			$sql3="select sum(amt) from sales where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
			and itegro='".$r7[0]."' and itecod='".$r8[1]."' and traby='".$cash."' ";
			$result3=mysqli_query($con,$sql3);
			$r3=mysqli_fetch_array($result3);
			if($r3[0]==null)
				$paycontra=$paycontra;
			else
				$paycontra=$paycontra+$r3[0];
			//////////////INSERTING INTO Maincashbook REPORT TABLE////////////////////
			$vounum44=0;
			$head="PurchaseSales";
			$recipt=$reccash+$reccontra;
			$payment=$paycash+$paycontra;
			if($recipt>0 || $payment>0)
			{
				$sql22="insert into maincashbook(heading,heanameng,heanamkan,noofacc,vounum,accnum,cusnameng,cusnamkan,
				cascre,concre,cretot,casdeb,condeb,debtot,subnameng,subnamkan) 
				values('".$head."','".$r7[0]."','".$heakan44."','".$noofaccnum44."','".$vounum44."',0,0,0,
				'".$reccash."','".$reccontra."','".$recipt."','".$paycash."','".$paycontra."','".$payment."',
				'".$r8[0]."','".$r8[2]."')";
				$result22=mysqli_query($con,$sql22);
			}
		}
	}
	
	////////3.Tax Detail//////////////////////////////////////////////////////////////
	$sql4="select taxnam,taxkannam from tax_list order by taxnam";
	$result4=mysqli_query($con,$sql4);
	while($r4=mysqli_fetch_array($result4))
	{
		$sql7="select gronam,grokannam from group_list order by gronam";
		$result7=mysqli_query($con,$sql7);
		while($r7=mysqli_fetch_array($result7))
		{
			$sql8="select itenam,itecod from item_list where gronam='".$r7[0]."' order by itenam";
			$result8=mysqli_query($con,$sql8);
			$taxpaycash=0;
			$taxpaycontra=0;
			$taxreccash=0;
			$taxreccontra=0;
			while($r8=mysqli_fetch_array($result8))
			{
				////a.From Invoice Purchase_tax Table
				$sql44="select sum(taxamt) from invoice_purchase_tax where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
						 and taxtyp='".$r4[0]."' and itecod='".$r8[1]."' and traby='".$cash."'";
				$result44=mysqli_query($con,$sql44);
				$r44=mysqli_fetch_array($result44);
				if($r44[0]!=null)
					$taxpaycash=$taxpaycash+$r44[0];
				
				$sql44="select sum(taxamt) from invoice_purchase_tax where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
						 and taxtyp='".$r4[0]."' and itecod='".$r8[1]."' and traby<>'".$cash."'";
				$result44=mysqli_query($con,$sql44);
				$r44=mysqli_fetch_array($result44);
				if($r44[0]!=null)
					$taxpaycontra=$taxpaycontra+$r44[0];
				
				$sql44="select sum(taxamt) from invoice_purchase_tax where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
						 and taxtyp='".$r4[0]."' and itecod='".$r8[1]."' and traby='".$cash."'";
				$result44=mysqli_query($con,$sql44);
				$r44=mysqli_fetch_array($result44);
				if($r44[0]!=null)
					$taxreccash=$taxreccash+$r44[0];
				
				$sql44="select sum(taxamt) from invoice_purchase_tax where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
						 and taxtyp='".$r4[0]."' and itecod='".$r8[1]."' and traby<>'".$cash."'";
				$result44=mysqli_query($con,$sql44);
				$r44=mysqli_fetch_array($result44);
				if($r44[0]!=null)
					$taxreccontra=$taxreccontra+$r44[0];
				
				////b.From non invoice Purchase_tax Table
				$sql44="select sum(taxamt) from noninvoice_purchase_tax where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
						 and taxtyp='".$r4[0]."' and itecod='".$r8[1]."' and traby='".$cash."'";
				$result44=mysqli_query($con,$sql44);
				$r44=mysqli_fetch_array($result44);
				if($r44[0]!=null)
					$taxpaycash=$taxpaycash+$r44[0];
				
				$sql44="select sum(taxamt) from noninvoice_purchase_tax where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
						 and taxtyp='".$r4[0]."' and itecod='".$r8[1]."' and traby<>'".$cash."'";
				$result44=mysqli_query($con,$sql44);
				$r44=mysqli_fetch_array($result44);
				if($r44[0]!=null)
					$taxpaycontra=$taxpaycontra+$r44[0];
				
				$sql44="select sum(taxamt) from noninvoice_purchase_tax where bracod='".$_GET['bracod']."' and 
				(retdat='".$_GET['dat']."' or candat='".$_GET['dat']."')
						 and taxtyp='".$r4[0]."' and itecod='".$r8[1]."' and traby='".$cash."'";
				$result44=mysqli_query($con,$sql44);
				$r44=mysqli_fetch_array($result44);
				if($r44[0]!=null)
					$taxreccash=$taxreccash+$r44[0];
				
				$sql44="select sum(taxamt) from noninvoice_purchase_tax where bracod='".$_GET['bracod']."' and 
				(retdat='".$_GET['dat']."' or candat='".$_GET['dat']."') and taxtyp='".$r4[0]."' and 
				itecod='".$r8[1]."' and traby<>'".$cash."'";
				$result44=mysqli_query($con,$sql44);
				$r44=mysqli_fetch_array($result44);
				if($r44[0]!=null)
					$taxreccontra=$taxreccontra+$r44[0];
				
				////c.From Sale_tax Table
				$sql42="select sum(taxamt) from sales_tax where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
						 and taxtyp='".$r4[0]."' and itecod='".$r8[1]."' and traby='".$cash."' ";
				$result42=mysqli_query($con,$sql42);
				$r44=mysqli_fetch_array($result42);
				if($r44[0]!=null)
					$taxreccash=$taxreccash+$r44[0];
				
				$sql42="select sum(taxamt) from sales_tax where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
						 and taxtyp='".$r4[0]."' and itecod='".$r8[1]."' and traby<>'".$cash."' ";
				$result42=mysqli_query($con,$sql42);
				$r44=mysqli_fetch_array($result42);
				if($r44[0]!=null)
					$taxreccontra=$taxreccontra+$r44[0];
				
				$sql42="select sum(taxamt) from sales_tax where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
						 and taxtyp='".$r4[0]."' and itecod='".$r8[1]."' and traby='".$cash."' ";
				$result42=mysqli_query($con,$sql42);
				$r44=mysqli_fetch_array($result42);
				if($r44[0]!=null)
					$taxpaycash=$taxpaycash+$r44[0];
				
				$sql42="select sum(taxamt) from sales_tax where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
						 and taxtyp='".$r4[0]."' and itecod='".$r8[1]."' and traby<>'".$cash."' ";
				$result42=mysqli_query($con,$sql42);
				$r44=mysqli_fetch_array($result42);
				if($r44[0]!=null)
					$taxpaycontra=$taxpaycontra+$r44[0];
			}
			//////////////INSERTING INTO Maincashbook REPORT TABLE////////////////////
			$vounum44=0;
			$head="Tax";
			$noofaccnum44=0;
			$taxrecipt=$taxreccash+$taxreccontra;
			$taxpayment=$taxpaycash+$taxpaycontra;
			if($taxrecipt>0 || $taxpayment>0)
			{
				$sql22="insert into maincashbook(heading,heanameng,heanamkan,noofacc,vounum,accnum,cusnameng,cusnamkan,
				cascre,concre,cretot,casdeb,condeb,debtot,subnameng,subnamkan) 
				values('".$head."','".$r4[0]."','".$r4[1]."','".$noofaccnum44."','".$vounum44."',0,0,0,
				'".$taxreccash."','".$taxreccontra."','".$taxrecipt."','".$taxpaycash."','".$taxpaycontra."','".$taxpayment."',
				'".$r7[0]."','".$r7[1]."')";
				$result22=mysqli_query($con,$sql22);
			}
		}
	}
	
	///////4.other inc and exp from sales and purchase(like hamali,transport,badagi,disamt)
	////a.From Invoice Purchase Table
	$sql5="select badagi,transport,hamali,disamt from invoice_purchase where bracod='".$_GET['bracod']."' 
	and dat='".$_GET['dat']."' and traby<='".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	$badpaycash=0;
	$trapaycash=0;
	$hampaycash=0;
	$disamtreccash=0;
	while($r5=mysqli_fetch_array($result5))
	{
		$badpaycash=$badpaycash+$r5[0];
		$trapaycash=$trapaycash+$r5[1];
		$hampaycash=$hampaycash+$r5[2];
		$disamtreccash=$disamtreccash+$r5[3];
	}
	
	$sql5="select badagi,transport,hamali,disamt from invoice_purchase where bracod='".$_GET['bracod']."' 
	and dat='".$_GET['dat']."' and traby<>'".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	$badpaycontra=0;
	$trapaycontra=0;
	$hampaycontra=0;
	$disamtreccontra=0;
	while($r5=mysqli_fetch_array($result5))
	{
		$badpaycontra=$badpaycontra+$r5[0];
		$trapaycontra=$trapaycontra+$r5[1];
		$hampaycontra=$hampaycontra+$r5[2];
		$disamtreccontra=$disamtreccontra+$r5[3];
	}
	
	$sql5="select badagi,transport,hamali,disamt from invoice_purchase where bracod='".$_GET['bracod']."' 
	and retdat='".$_GET['dat']."' and traby<='".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	$badreccash=0;
	$trareccash=0;
	$hamreccash=0;
	$disamtpaycash=0;
	while($r5=mysqli_fetch_array($result5))
	{
		$badreccash=$badreccash+$r5[0];
		$trareccash=$trareccash+$r5[1];
		$hamreccash=$hamreccash+$r5[2];
		$disamtpaycash=$disamtpaycash+$r5[3];
	}
	
	$sql5="select badagi,transport,hamali,disamt from invoice_purchase where bracod='".$_GET['bracod']."' 
	and retdat='".$_GET['dat']."' and traby<>'".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	$badreccontra=0;
	$trareccontra=0;
	$hamreccontra=0;
	$disamtpaycontra=0;
	while($r5=mysqli_fetch_array($result5))
	{
		$badreccontra=$badreccontra+$r5[0];
		$trareccontra=$trareccontra+$r5[1];
		$hamreccontra=$hamreccontra+$r5[2];
		$disamtpaycontra=$disamtpaycontra+$r5[3];
	}
	////b.From Non Invoice Purchase Table
	$sql5="select badagi,transport,hamali,disamt from noninvoice_purchase where bracod='".$_GET['bracod']."'
	and dat='".$_GET['dat']."' and traby<='".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		$badpaycash=$badpaycash+$r5[0];
		$trapaycash=$trapaycash+$r5[1];
		$hampaycash=$hampaycash+$r5[2];
		$disamtreccash=$disamtreccash+$r5[3];
	}
	
	$sql5="select badagi,transport,hamali,disamt from noninvoice_purchase where bracod='".$_GET['bracod']."'
	and dat='".$_GET['dat']."' and traby<>'".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		$badpaycontra=$badpaycontra+$r5[0];
		$trapaycontra=$trapaycontra+$r5[1];
		$hampaycontra=$hampaycontra+$r5[2];
		$disamtreccontra=$disamtreccontra+$r5[3];
	}
	
	$sql5="select badagi,transport,hamali,disamt from noninvoice_purchase where bracod='".$_GET['bracod']."' 
	and (retdat='".$_GET['dat']."' or candat='".$_GET['dat']."') and traby<='".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		$badreccash=$badreccash+$r5[0];
		$trareccash=$trareccash+$r5[1];
		$hamreccash=$hamreccash+$r5[2];
		$disamtpaycash=$disamtpaycash+$r5[3];
	}
	
	$sql5="select badagi,transport,hamali,disamt from noninvoice_purchase where bracod='".$_GET['bracod']."' 
	and (retdat='".$_GET['dat']."' or candat='".$_GET['dat']."') and traby<>'".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		$badreccontra=$badreccontra+$r5[0];
		$trareccontra=$trareccontra+$r5[1];
		$hamreccontra=$hamreccontra+$r5[2];
		$disamtpaycontra=$disamtpaycontra+$r5[3];
	}
	
	////c.From Sales Table
	$sql6="select badagi,transport,hamali,disamt from sales where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
	and traby<='".$cash."' group by salidno";
	$result6=mysqli_query($con,$sql6);
	while($r6=mysqli_fetch_array($result6))
	{
		$badreccash=$badreccash+$r6[0];
		$trareccash=$trareccash+$r6[1];
		$hamreccash=$hamreccash+$r6[2];
		$disamtpaycash=$disamtpaycash+$r6[3];
	}
	
	$sql6="select badagi,transport,hamali,disamt from sales where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
	and traby<>'".$cash."' group by salidno";
	$result6=mysqli_query($con,$sql6);
	while($r6=mysqli_fetch_array($result6))
	{
		$badreccontra=$badreccontra+$r6[0];
		$trareccontra=$trareccontra+$r6[1];
		$hamreccontra=$hamreccontra+$r6[2];
		$disamtpaycontra=$disamtpaycontra+$r6[3];
	}
	
	$sql6="select badagi,transport,hamali,disamt from sales where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
	and traby<='".$cash."' group by salidno";
	$result6=mysqli_query($con,$sql6);
	while($r6=mysqli_fetch_array($result6))
	{
		$badpaycash=$badpaycash+$r6[0];
		$trapaycash=$trareccash+$r6[1];
		$hampaycash=$hampaycash+$r6[2];
		$disamtreccash=$disamtreccash+$r6[3];
	}
	
	$sql6="select badagi,transport,hamali,disamt from sales where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
	and traby<>'".$cash."' group by salidno";
	$result6=mysqli_query($con,$sql6);
	while($r6=mysqli_fetch_array($result6))
	{
		$badpaycontra=$badpaycontra+$r6[0];
		$trapaycontra=$trareccontra+$r6[1];
		$hampaycontra=$hampaycontra+$r6[2];
		$disamtreccontra=$disamtreccontra+$r6[3];
	}
	//////////////INSERTING INTO Maincashbook REPORT TABLE////////////////////
			$vounum44=0;
			$head="Badagi";
			$headkan="ಬಾಡಿಗೆ";
			$noofaccnum44=0;
			$badagirec=$badreccash+$badreccontra;
			$badagipay=$badpaycash+$badpaycontra;
			if($badagirec>0 || $badagipay>0)
			{
				$sql22="insert into maincashbook(heading,heanameng,heanamkan,noofacc,vounum,accnum,cusnameng,cusnamkan,
				cascre,concre,cretot,casdeb,condeb,debtot,subnameng,subnamkan) 
				values('".$head."','".$head."','".$headkan."','".$noofaccnum44."','".$vounum44."',0,0,0,
				'".$badreccash."','".$badreccontra."','".$badagirec."','".$badpaycash."','".$badpaycontra."','".$badagipay."',
				'".$head."','".$headkan."')";
				$result22=mysqli_query($con,$sql22);
			}
			$head="Transport";
			$headkan="ಸಾರಿಗೆ ವೆಚ್ಚ";
			$trarec=$trareccash+$trareccontra;
			$trapay=$trapaycash+$trapaycontra;
			if($trarec>0 || $trapay>0)
			{
				$sql22="insert into maincashbook(heading,heanameng,heanamkan,noofacc,vounum,accnum,cusnameng,cusnamkan,
				cascre,concre,cretot,casdeb,condeb,debtot,subnameng,subnamkan) 
				values('".$head."','".$head."','".$headkan."','".$noofaccnum44."','".$vounum44."',0,0,0,
				'".$trareccash."','".$trareccontra."','".$trarec."','".$trapaycash."','".$trapaycontra."','".$trapay."',
				'".$head."','".$headkan."')";
				$result22=mysqli_query($con,$sql22);
			}
			$head="Hamali";
			$headkan="ಹಮಾಲಿ";
			$hamrec=$hamreccash+$hamreccontra;
			$hampay=$hampaycash+$hampaycontra;
			if($hamrec>0 || $hampay>0)
			{
				$sql22="insert into maincashbook(heading,heanameng,heanamkan,noofacc,vounum,accnum,cusnameng,cusnamkan,
				cascre,concre,cretot,casdeb,condeb,debtot,subnameng,subnamkan) 
				values('".$head."','".$head."','".$headkan."','".$noofaccnum44."','".$vounum44."',0,0,0,
				'".$hamreccash."','".$hamreccontra."','".$hamrec."','".$hampaycash."','".$hampaycontra."','".$hampay."',
				'".$head."','".$headkan."')";
				$result22=mysqli_query($con,$sql22);
			}
			$head="Discount Amt";
			$headkan="ರಿಯಾಯಿತಿ ಹಣ";
			$disrec=$disamtreccash+$disamtreccontra;
			$dispay=$disamtpaycash+$disamtpaycontra;
			if($disrec>0 || $dispay>0)
			{
				$sql22="insert into maincashbook(heading,heanameng,heanamkan,noofacc,vounum,accnum,cusnameng,cusnamkan,
				cascre,concre,cretot,casdeb,condeb,debtot,subnameng,subnamkan) 
				values('".$head."','".$head."','".$headkan."','".$noofaccnum44."','".$vounum44."',0,0,0,
				'".$disamtreccash."','".$disamtreccontra."','".$disrec."','".$disamtpaycash."','".$disamtpaycontra."','".$dispay."',
				'".$head."','".$headkan."')";
				$result22=mysqli_query($con,$sql22);
			}
	//////////////////////////////////////////////////////////////////////////////////////
	
	///////6.other inc and exp from sales and purchase(like round value)
	////a.From Invoice Purchase Table
	$sql5="select roupre,rouval from invoice_purchase where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
	and traby<='".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	$rouloscash=0;
	$rouloscontra=0;
	$rouprocash=0;
	$rouprocontra=0;
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==1)
			$rouloscash=$rouloscash+$r5[1];
		else if($r5[0]==2)
			$rouprocash=$rouprocash+$r5[1];
	}
	$sql5="select roupre,rouval from invoice_purchase where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
	and traby<>'".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==1)
			$rouloscontra=$rouloscontra+$r5[1];
		else if($r5[0]==2)
			$rouprocontra=$rouprocontra+$r5[1];
	}
	$sql5="select roupre,rouval from invoice_purchase where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
	and traby<='".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==2)
			$rouloscash=$rouloscash+$r5[1];
		else if($r5[0]==1)
			$rouprocash=$rouprocash+$r5[1];
	}
	$sql5="select roupre,rouval from invoice_purchase where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
	and traby<>'".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==2)
			$rouloscontra=$rouloscontra+$r5[1];
		else if($r5[0]==1)
			$rouprocontra=$rouprocontra+$r5[1];
	}
	
	////b.From Non-invoice Purchase Table
	$sql5="select roupre,rouval from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
	and traby<='".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==1)
			$rouloscash=$rouloscash+$r5[1];
		else if($r5[0]==2)
			$rouprocash=$rouprocash+$r5[1];
	}
	$sql5="select roupre,rouval from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
	and traby<>'".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==1)
			$rouloscontra=$rouloscontra+$r5[1];
		else if($r5[0]==2)
			$rouprocontra=$rouprocontra+$r5[1];
	}
	$sql5="select roupre,rouval from noninvoice_purchase where bracod='".$_GET['bracod']."' and (retdat='".$_GET['dat']."'
	 or candat='".$_GET['dat']."') and traby<='".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==2)
			$rouloscash=$rouloscash+$r5[1];
		else if($r5[0]==1)
			$rouprocash=$rouprocash+$r5[1];
	}
	$sql5="select roupre,rouval from noninvoice_purchase where bracod='".$_GET['bracod']."' and (retdat='".$_GET['dat']."'
	 or candat='".$_GET['dat']."') and traby<>'".$cash."' group by puridno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==2)
			$rouloscontra=$rouloscontra+$r5[1];
		else if($r5[0]==1)
			$rouprocontra=$rouprocontra+$r5[1];
	}
	
	////c.From Sales Table
	$sql5="select roupre,rouval from sales where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
	and traby<='".$cash."' group by salidno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==2)
			$rouloscash=$rouloscash+$r5[1];
		else if($r5[0]==1)
			$rouprocash=$rouprocash+$r5[1];
	}
	$sql5="select roupre,rouval from sales where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
	and traby<>'".$cash."' group by salidno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==2)
			$rouloscontra=$rouloscontra+$r5[1];
		else if($r5[0]==1)
			$rouprocontra=$rouprocontra+$r5[1];
	}
	$sql5="select roupre,rouval from sales where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
	and traby<='".$cash."' group by salidno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==2)
			$rouloscash=$rouloscash+$r5[1];
		else if($r5[0]==1)
			$rouprocash=$rouprocash+$r5[1];
	}
	$sql5="select roupre,rouval from sales where bracod='".$_GET['bracod']."' and retdat='".$_GET['dat']."'
	and traby<>'".$cash."' group by salidno";
	$result5=mysqli_query($con,$sql5);
	while($r5=mysqli_fetch_array($result5))
	{
		if($r5[0]==1)
			$rouloscontra=$rouloscontra+$r5[1];
		else if($r5[0]==2)
			$rouprocontra=$rouprocontra+$r5[1];
	}
	$head="Treading Miscelleneous"; 
	$headkan="ವ್ಯಾಪಾರಿ ಸಾದಿಲವಾರ";
	//////////////INSERTING INTO Maincashbook REPORT TABLE////////////////////
			$vounum44=0;
			$noofaccnum44=0;
			$roundrec=$rouprocash+$rouprocontra;
			$roundpay=$rouloscash+$rouloscontra;
			if($roundrec>0 || $roundpay>0)
			{
				$sql22="insert into maincashbook(heading,heanameng,heanamkan,noofacc,vounum,accnum,cusnameng,cusnamkan,
				cascre,concre,cretot,casdeb,condeb,debtot,subnameng,subnamkan) 
				values('".$head."','".$head."','".$headkan."','".$noofaccnum44."','".$vounum44."',0,0,0,
				'".$rouprocash."','".$rouprocontra."','".$roundrec."','".$rouloscash."','".$rouloscontra."','".$roundpay."',
				'".$head."','".$headkan."')";
				$result22=mysqli_query($con,$sql22);
			}
	////////////////////////////////////////////////////////////////////////////////////////////////
	
	////////1.Income and Expenses Head//////////////////////////////////////////////////////////////
	$sql1="select heanam from incexp_tran where bracod='".$_GET['bracod']."' group by heanam order by heanam";
	$result1=mysqli_query($con,$sql1);
	$ro=mysqli_num_rows($result1);
	while($r1=mysqli_fetch_array($result1))
	{
		/////////////Fetching Kannada name of head name ////////////////////////
		$sqlkan="select heakannam from incexp_head where heanam='".$r1[0]."'";
		$result=mysqli_query($con,$sqlkan);
		$heakan44=0;
		$rkan=mysqli_fetch_array($result);
		$heakan44=$rkan[0];
		////////////////////////////////////////////////////////////////////////////
		$sql2="select subnam from incexp_tran where bracod='".$_GET['bracod']."' and heanam='".$r1[0]."' group by subnam order by subnam";
		$result2=mysqli_query($con,$sql2);
		while($r2=mysqli_fetch_array($result2))
		{
			
			/////////////Fetching Kannada name of sub head name ////////////////////////
			$sqlkan1="select subheakannam from incexp_subhead where subheanam='".$r2[0]."' and heanam='".$r1[0]."'";
			$resultk1=mysqli_query($con,$sqlkan1);
			$subkan44=0;
			$rkan1=mysqli_fetch_array($resultk1);
			$subkan44=$rkan1[0];
			////////////////////////////////////////////////////////////////////////////
			
			$sql11t="select sum(credit),sum(debit) from incexp_tran where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
					and subnam='".$r2[0]."' and heanam='".$r1[0]."' and traby='".$cash."'";	
			$result11t=mysqli_query($con,$sql11t);
			$r11t=mysqli_fetch_array($result11t);
			if($r11t[0]==null)
				$profitcash=0;
			else
				$profitcash=$r11t[0];
			if($r11t[1]==null)
				$losscash=0;
			else
				$losscash=$r11t[1];
			
			$sql11="select sum(credit),sum(debit) from incexp_tran where bracod='".$_GET['bracod']."' and dat='".$_GET['dat']."'
					and subnam='".$r2[0]."' and heanam='".$r1[0]."' and traby<>'".$cash."'";
			$result11=mysqli_query($con,$sql11);
			$r11=mysqli_fetch_array($result11);
			if($r11[0]==null)
				$profitcontra=0;
			else
				$profitcontra=$r11[0];
			if($r11[1]==null)
				$losscontra=0;
			else
				$losscontra=$r11[1];
			
			$vounum44=0;
			$head="Income And Expense";
			$noofaccnum44=0;
			$profit=$profitcash+$profitcontra;
			$loss=$losscash+$losscontra;
			//echo $profit."||".$loss."||";
			if($profit>0 || $loss>0)
			{
				$sql22="insert into maincashbook(heading,heanameng,heanamkan,noofacc,vounum,accnum,cusnameng,cusnamkan,
				cascre,concre,cretot,casdeb,condeb,debtot,subnameng,subnamkan) 
				values('".$head."','".$r1[0]."','".$heakan44."','".$noofaccnum44."','".$vounum44."',0,0,0,
				'".$profitcash."','".$profitcontra."','".$profit."','".$losscash."','".$losscontra."','".$loss."',
				'".$r2[0]."','".$subkan44."')";
				$result22=mysqli_query($con,$sql22);
			}
		}
	}
	////////////////////////////////////////////////////////////////////////////////////////////////
	///////////GST TRANSACTION/////////////////////////////////////
	$sql1="select gsttyp from gst_tran where bracod='".$_GET['bracod']."' 
	group by gsttyp order by gsttyp";
	$result1=mysqli_query($con,$sql1);
	$cash=1;
	while($r1=mysqli_fetch_array($result1))
	{
		/////////////Fetching Kannada name of head name ////////////////////////
		$sqlkan="select taxkannam from tax_list where taxnam='".$r1[0]."'";
		$result=mysqli_query($con,$sqlkan);
		$heakan44=0;
		$rkan=mysqli_fetch_array($result);
		$heakan44=$rkan[0];
		
		$sql33="select idno,vounum,nar from gst_tran where bracod='".$_GET['bracod']."' 
			and dat='".$_GET['dat']."' and gsttyp='".$r1[0]."' order by idno";
		$result33=mysqli_query($con,$sql33);
		while($r33=mysqli_fetch_array($result33))
		{			
			$sql11="select sum(credit),sum(debit) from gst_tran where bracod='".$_GET['bracod']."' 
			and dat='".$_GET['dat']."' and gsttyp='".$r1[0]."' and traby='".$cash."' and idno='".$r33[0]."'";
			$result11=mysqli_query($con,$sql11);
			$r11=mysqli_fetch_array($result11);
			if($r11[0]==null)
				$profitcash=0;
			else
				$profitcash=$r11[0];
			if($r11[1]==null)
				$losscash=0;
			else
				$losscash=$r11[1];
			
			$sql11="select sum(credit),sum(debit) from gst_tran where bracod='".$_GET['bracod']."' 
			and dat='".$_GET['dat']."' and gsttyp='".$r1[0]."' and traby<>'".$cash."' and idno='".$r33[0]."'";
			$result11=mysqli_query($con,$sql11);
			$r11=mysqli_fetch_array($result11);
			if($r11[0]==null)
				$profitcontra=0;
			else
				$profitcontra=$r11[0];
			if($r11[1]==null)
				$losscontra=0;
			else
				$losscontra=$r11[1];
			
			$vounum44=$r33[1];
			$head="Tax";
			$noofaccnum44=0;
			$profit=$profitcash+$profitcontra;
			$loss=$losscash+$losscontra;
			if($profit>0 || $loss>0)
			{
				$sql22="insert into maincashbook(heading,heanameng,heanamkan,noofacc,vounum,accnum,cusnameng,cusnamkan,
				cascre,concre,cretot,casdeb,condeb,debtot,subnameng,subnamkan) 
				values('".$head."', '".$r1[0]."','".$heakan44."','".$noofaccnum44."','".$vounum44."','".$r33[2]."',0,0,
				'".$profitcash."','".$profitcontra."','".$profit."','".$losscash."','".$losscontra."','".$loss."',
				'".$r1[0]."','".$heakan44."')";
				$result22=mysqli_query($con,$sql22);
			}
		}
	}
	///////////////////////////////////////////////////////////////////////////////////////////////////		
	$sql="select heading,heanameng,heanamkan,noofacc,vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,condeb,
	debtot,subnameng,subnamkan from maincashbook";
	$result=mysqli_query($con,$sql);
	$invrow=mysqli_num_rows($result);
	$fie=mysqli_num_fields($result);
	if($invrow>0)
	{
		//echo "inserted";
		$j=0;
		while($arr=mysqli_fetch_array($result))
		{
			for($i=0;$i<$fie;$i++)
			{
				$mairec[$j][$i]=$arr[$i];
			}
			$j++;
		}
	}
	/* else if($invrow==0)
		echo 0; */
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}
		//echo "||";
	/* ////////////////////////fetching a branch name////////////////////
	$sql9="select branameng from branchmaster where bracod='".$_GET['bracod']."'";
	$result9=mysqli_query($con,$sql9);
	$r9=mysqli_fetch_array($result9);
	echo $r9[0];//BRANCH NAME
	echo "||"; */
	
///////////////////////Opening Balance (Cash in Hand)/////////////////////
$_GET['frodat']=$_GET['dat'];
include 'inv_reppaycashinhandgen.php';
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
if($invrow>0)
{
	for($j=0;$j<$invrow;$j++)
	{
		$sql22="insert into maincashbook(heading,heanameng,heanamkan,noofacc,vounum,accnum,cusnameng,cusnamkan,
			cascre,concre,cretot,casdeb,condeb,debtot,subnameng,subnamkan) 
			values('".$mairec[$j][0]."','".$mairec[$j][1]."','".$mairec[$j][2]."','".$mairec[$j][3]."','".$mairec[$j][4]."'
			,'".$mairec[$j][5]."','".$mairec[$j][6]."','".$mairec[$j][7]."','".$mairec[$j][8]."','".$mairec[$j][9]."',
			'".$mairec[$j][10]."','".$mairec[$j][11]."','".$mairec[$j][12]."','".$mairec[$j][13]."',
			'".$mairec[$j][14]."','".$mairec[$j][15]."')";
		$result22=mysqli_query($con,$sql22);
	}
}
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