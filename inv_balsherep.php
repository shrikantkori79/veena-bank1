<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
	////////////////////DELETING balancesheet/////////////////////
	$sql="delete from balancesheet";
	$result=mysqli_query($con,$sql);
	
	////////1.Ledger Head//////////////////////////////////////////////////////////////
	$iden=1;
	$sql1="select heanam from leahea_tran where bracod='".$_GET['bracod']."' and dat<='".$_GET['dat']."'
	 group by heanam order by heanam";
	$result1=mysqli_query($con,$sql1);
	while($r1=mysqli_fetch_array($result1))
	{
		$sql9="select subnam from leahea_tran where bracod='".$_GET['bracod']."' and  heanam='".$r1[0]."' and dat<='".$_GET['dat']."'
		 group by heanam order by heanam";
		$result9=mysqli_query($con,$sql9);
		while($r9=mysqli_fetch_array($result9))
		{
			$headname=$r1[0];
			$sql11="select sum(credit),sum(debit) from leahea_tran where bracod='".$_GET['bracod']."' and subnam='".$r9[0]."'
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
			$leaob=$learec-$leapay;
			//////////////INSERTING INTO BALNCESHEET REPORT TABLE////////////////////
			$head=$r1[0];
			$headname=$r9[0];
			$sql22="insert into balancesheet(head,heanam,ob,identity) 
			values('".$head."','".$headname."','".$leaob."','".$iden."')";
			$result22=mysqli_query($con,$sql22);
			if(!$result22)
				echo mysqli_error($con); 
		}
	}

	////////2.Tax Detail//////////////////////////////////////////////////////////////
	$iden=2;
	$head="Tax";
	$purret=0;
	$candat="1986-01-01";  //Cancel date
	$retdat="1986-01-01";  //Return date
	$sql4="select taxnam from tax_list order by taxnam";
	$result4=mysqli_query($con,$sql4);
	while($r4=mysqli_fetch_array($result4))
	{
		$headname=$r4[0];
		////a.From Invoice_Purchase_tax Table
		$sql44="select sum(taxamt) from invoice_purchase_tax where bracod='".$_GET['bracod']."' and dat<='".$_GET['dat']."'
		and taxtyp='".$r4[0]."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."'";
		$result44=mysqli_query($con,$sql44);
		$r44=mysqli_fetch_array($result44);
		if($r44[0]==null)
			$taxpay=0;
		else
			$taxpay=$r44[0];
		
		////b.From Non-Invoice_Purchase_tax Table
		$sql41="select sum(taxamt) from noninvoice_purchase_tax where bracod='".$_GET['bracod']."' and dat<='".$_GET['dat']."'
		and taxtyp='".$r4[0]."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."'
		and (candat>'".$_GET['dat']."' or candat='".$candat."')";
		$result41=mysqli_query($con,$sql41);
		$r41=mysqli_fetch_array($result44);
		if($r41[0]==null)
			$taxpay=$taxpay;
		else
			$taxpay=$taxpay+$r41[0];
		
		////c.From Sale_tax Table
		$sql42="select sum(taxamt) from sales_tax where bracod='".$_GET['bracod']."' and dat<='".$_GET['dat']."'
		and taxtyp='".$r4[0]."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and purret='".$purret."'";
		$result42=mysqli_query($con,$sql42);
		$r42=mysqli_fetch_array($result42);
		if($r42[0]==null)
			$taxrec=0;
		else
			$taxrec=$r42[0];
		$taxob=$taxrec-$taxpay;  //sal-pur
		//////////////INSERTING INTO BALNCESHEET REPORT TABLE////////////////////
		$sql22="insert into balancesheet(head,heanam,ob,identity) 
		values('".$head."','".$headname."','".$taxob."','".$iden."')";
		$result22=mysqli_query($con,$sql22);
	}
	
	
	////////3.Taking Profit And Loss from profitloss_report table////////////////////
	include 'profitlossreport_gen1.php';
	$iden=3;
	$cr=0;
	$dr=0;
	$prolos=0;
	$sql="select sum(profit),sum(loss) from profitloss_report";
	$result=mysqli_query($con,$sql);
	$arra=mysqli_fetch_array($result);
	if($arra[0]!=null)
		$cr=$arra[0];
	if($arra[1]!=null)
		$dr=$arra[1];
	$prolos=$cr-$dr;
	if($prolos>0)
		$headname="Net Profit";
	else 
		$headname="Net Loss";
	$head=$headname;
	$sql22="insert into balancesheet(head,heanam,ob,identity) 
		values('".$head."','".$headname."','".$prolos."','".$iden."')";
	$result22=mysqli_query($con,$sql22);
	
	////////////////////////fetching a branch name////////////////////
	$sql9="select branameng from branchmaster where bracod='".$_GET['bracod']."'";
	$result9=mysqli_query($con,$sql9);
	$r9=mysqli_fetch_array($result9);
	echo $r9[0];//5.BRANCH NAME
	echo "||";
	
	//////////////////////////Fetching Balancesheet report data ///////////////////////////////////////////		
	$sql88="select head,heanam,ob,identity from balancesheet where ob<>0  order by idno";
	$result88=mysqli_query($con,$sql88);
	$row=mysqli_num_rows($result88);
	if($row>0)
	{
		$a=0;
		while($r88=mysqli_fetch_array($result88))
		{				
				$rec[$a][0]=$r88[0];
				$rec[$a][1]=$r88[1];
				$rec[$a][2]=$r88[2];
			$a++;
		}
		$rec1=json_encode($rec);
		echo $rec1; //6.BALANCESHEET DATA
	}
	else 
		echo mysqli_error($con);
	echo "||";
	
	$sql5="select head from balancesheet group by head order by idno ";
	$result5=mysqli_query($con,$sql5);
	$row5=mysqli_num_rows($result5);
	if($result5)
	{
		$d=0;
		while($r5=mysqli_fetch_array($result5))
		{				
				$tabhead[$d]=$r5[0];
			$d++;
		}						
	}
	echo (json_encode($tabhead));
	echo "||";  //7.HEAD NAME  
	
	
///////////////////////Opening Balance (Cash in Hand)/////////////////////
include 'inv_balcashinhand.php';
	echo ($ob);
	echo "||";  //8.OB
	
///////////////////////Closing stock Balance/////////////////////
$todat=$_GET['dat'];
include 'inv_profitlosscb.php';	
echo $cb;
echo "||"; //9.Closing stock Balance
	
mysqli_close($con);
?>