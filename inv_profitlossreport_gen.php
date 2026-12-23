<?php
include 'inv_connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
	////////////////////DELETING receiptpayment_Report/////////////////////
	$sql="delete from inv_profitloss_report";
	$result=mysqli_query($con,$sql);
	
	$ret=0;
	$purret=0;
	$candat="1986-01-01";  //Cancel date
	$retdat="1986-01-01";  //Return date
	///////1.other inc and exp from sales and purchase(like round value)
	////a.From Purchase Table
	$sql5="select roupre,rouval from invoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and salret='".$purret."'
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
	$head="Invoice Purchase Treading Miscelleneous";
	$headkan=" ಖರೀದಿ ವ್ಯಾಪಾರಿ ಸಾದಿಲವಾರ";
	$sql22="insert into inv_profitloss_report(heanam,profit,loss,heanamkan) 
	values('".$head."','".$purroupro."','".$purroulos."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	
	////b.From Non-Invoice Purchase Table
	$sql55="select roupre,rouval from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and salret='".$purret."'
	and (candat>'".$_GET['todat']."' or candat='".$candat."') group by puridno";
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
	$head="Non-Invoice Purchase Treading Miscelleneous";
	$headkan="ರಹಿತ ಖರೀದಿ ವ್ಯಾಪಾರಿ ಸಾದಿಲವಾರ";
	$sql22="insert into inv_profitloss_report(heanam,profit,loss,heanamkan) 
	values('".$head."','".$purroupro1."','".$purroulos1."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	
	////c.From Sales Table
	$sql6="select roupre,rouval from sales where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and purret='".$purret."'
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
	$head="Sales Treading Miscelleneous";
	$headkan="ವಿಕ್ರಿ ವ್ಯಾಪಾರಿ ಸಾದಿಲವಾರ";
	$sql22="insert into inv_profitloss_report(heanam,profit,loss,heanamkan) 
	values('".$head."','".$salroupro."','".$salroulos."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	if(!$result22)
	{
		$error=mysqli_error($con);
			echo $error."||";
	}
	
	////////2.Purchase//////////////////////////////////////////////////////////////
	$ret=0;
	$purret=0;
	$sql7="select gronam,grokannam from group_list order by gronam";
	$result7=mysqli_query($con,$sql7);
	while($r7=mysqli_fetch_array($result7))
	{
		////////3.1 Invoice Purchase//////////////////////////////////////////////////////////////
		$sql2="select sum(amt) from invoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
		and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and salret='".$purret."' 
		and itegro='".$r7[0]."'";
		$result2=mysqli_query($con,$sql2);
		$r2=mysqli_fetch_array($result2);
		if($r2[0]==null)
			$puramt=0;
		else
			$puramt=$r2[0];
		////////3.2 Non-invoice Purchase//////////////////////////////////////////////////////////////
		$sql23="select sum(amt) from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
		and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and salret='".$purret."' 
		and itegro='".$r7[0]."' and (candat>'".$_GET['todat']."' or candat='".$candat."')";
		$result23=mysqli_query($con,$sql23);
		$r23=mysqli_fetch_array($result23);
		if($r23[0]==null)
			$puramt=$puramt;
		else
			$puramt=$puramt+$r23[0];
		//$head="Purchase Amt";
		$head=$r7[0]." Purchased";
		$headkan=$r7[1]." ಖರೀದಿ";
		//////////////INSERTING INTO inv_profitloss_report TABLE////////////////////
		$sql22="insert into inv_profitloss_report(heanam,profit,loss,heanamkan)
		values('".$head."',0,'".$puramt."','".$headkan."')";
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
		$head=$r7[0]." Sold";
		$headkan=$r7[1]." ವಿಕ್ರಿ";
		//$head="Sales Amt";
		//////////////INSERTING INTO inv_profitloss_report TABLE////////////////////
		$sql22="insert into inv_profitloss_report(heanam,profit,loss,heanamkan) 
		values('".$head."','".$salamt."',0,'".$headkan."')";
		$result22=mysqli_query($con,$sql22);
	}

///////4.other inc and exp from sales and purchase(like hamali,transport,badagi,disamt)
	////a.From Invoice Purchase Table
	$sql5="select badagi,transport,hamali,disamt from invoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and salret='".$purret."'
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
	
	////b.From Non-Invoice Purchase Table
	$sql55="select badagi,transport,hamali,disamt from noninvoice_purchase where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and salret='".$purret."' 
	and (candat>'".$_GET['todat']."' or candat='".$candat."') group by puridno";
	$result55=mysqli_query($con,$sql55);
	while($r55=mysqli_fetch_array($result55))
	{
		$badpay=$badpay+$r55[0];
		$trapay=$trapay+$r55[1];
		$hampay=$hampay+$r55[2];
		$disamtrec=$disamtrec+$r55[3];
	}
	
	////c.From Sales Table
	$sql6="select badagi,transport,hamali,disamt from sales where bracod='".$_GET['bracod']."' and dat>='".$_GET['frodat']."'
	and dat<='".$_GET['todat']."' and (retdat>'".$_GET['todat']."' or retdat='".$retdat."') and purret='".$purret."' 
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
	//////////////INSERTING INTO inv_profitloss_report TABLE////////////////////
	$head="Badagi";
	$headkan="ಬಾಡಿಗೆ";
	$sql22="insert into inv_profitloss_report(heanam,profit,loss,heanamkan) values('".$head."','".$badrec."',
	'".$badpay."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	$head="Transport";
	$headkan="ಸಾರಿಗೆ ವೆಚ್ಚ";
	$sql22="insert into inv_profitloss_report(heanam,profit,loss,heanamkan) values('".$head."','".$trarec."',
	'".$trapay."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	$head="Hamali";
	$headkan="ಹಮಾಲಿ";
	$sql22="insert into inv_profitloss_report(heanam,profit,loss,heanamkan) values('".$head."','".$hamrec."',
	'".$hampay."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	$head="Discount Amt";
	$headkan="ರಿಯಾಯಿತಿ ಹಣ";
	$sql22="insert into inv_profitloss_report(heanam,profit,loss,heanamkan) values('".$head."','".$disamtrec."',
	'".$disamtpay."','".$headkan."')";
	$result22=mysqli_query($con,$sql22);
	
	/* //////////////////////////////FETCHING DATA FROM PROFIT AND LOSS///////////////////////////////		
	$sql88="select heanam,profit,loss from inv_profitloss_report where profit<>0 or loss<>0  order by idno";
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
		echo $rec1;           //0.Profit or Loss Data
	}
	else 
		echo mysqli_error($con);
	echo "||";
	////////////////////////fetching a branch name////////////////////
	$sql9="select branameng from branchmaster where bracod='".$_GET['bracod']."'";
	$result9=mysqli_query($con,$sql9);
	$r9=mysqli_fetch_array($result9);
	echo $r9[0];//1.BRANCH NAME
	echo "||";
	 */
///////////////////////Opening Balance/////////////////////
$ob=0;
include 'inv_profitlossob.php';
	/* echo "ob:".$ob;  //2.OB
	echo "||"; */
$head="Opening Stock Balance";
$headkan="ಆರಂಭ ಶಿಲ್ಕು ಮಾಲು";
$sql22="insert into inv_profitloss_report(heanam,profit,loss,heanamkan) values('".$head."',0,'".$ob."','".$headkan."')";
$result22=mysqli_query($con,$sql22);
///////////////////////Closing Balance/////////////////////
$todat=$_GET['todat'];
$cb=0;
include 'inv_profitlosscb.php';	
	/* echo "cb:".$cb;   //3.CB
	echo "||"; */
$head="Closing Stock Balance";
$headkan="ಕೊನೆಯ ಶಿಲ್ಕು ಮಾಲು";
$sql22="insert into inv_profitloss_report(heanam,profit,loss,heanamkan) values('".$head."','".$cb."',0,'".$headkan."')";
$result22=mysqli_query($con,$sql22);
?>