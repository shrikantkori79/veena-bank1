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

	$stadat1=New DateTime();
	$enddat2=New DateTime();						
	$stadat1=new DateTime($_GET['dat']);
	$enddat2=new DateTime($_GET['enddat']);
	$enddat1=$enddat2->add(new DateInterval('P1D'));
	$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);
	$witdat="1986-01-01";
	$k=0;

	////////////////////////////////////1.Share///////////////////////////////////////////////
	$head="Share";
	$sql1="select shanam from sharetran where bracod='".$_GET['bracod']."' group by shanam";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  //Share Name While
			$shaeng=$r1[0];
			
			//fetching share Kannada Name
			$sql77="select shanamkan from mastershare where 
			bracod='".$_GET['bracod']."' and shanameng='".$shaeng."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$shakan=0;
			else 
			{
				$r77=mysqli_fetch_array($result77);
				$shakan=$r77[0]; //share Kannada Name
			}
				
			//finding old balance
			/////////CREDIT//////////////
			$shaob=0;
			$shacb=0;
			$crecash=0;
			$entob=0;
			$serob=0;
			$misob=0;
			$debcash=0;
			$sql8="select sum(facval*numofsha),sum(entfee),sum(sercha),sum(mis)from sharetran where 
			debcre=1 and dat<'".$_GET['dat']."' and shanam='".$shaeng."' ";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash=$r8[0];
			if(!$r8[1]==null)
				$entob=$r8[1];
			if(!$r8[2]==null)
				$serob=$r8[2];
			if(!$r8[3]==null)
				$misob=$r8[3];
			
			///////////////DEBIT/////////////////////
			$sql10="select sum(facval*numofsha) from sharetran where debcre=2 and 
			dat<'".$_GET['dat']."' and shanam='".$shaeng."'";
			$result10=mysqli_query($con,$sql10);
			$r10=mysqli_fetch_array($result10);
			if(!$r10[0]==null)
			$debcash=$r10[0];

			//Share Old Balance
			$shaob=$crecash-$debcash;
			
			//////////////////////////////
			$headname[$k]=$shaeng;
			$ob[$k]=$shaob;
			//////////////////////////////
		
			$y=0;
			$totcr=0;
			$totdr=0;
			$totserchacr=0;
			$totentfeecr=0;
			$totmiscr=0;
			$d=0;
			foreach($datarange as $date)
			{ 
				$dat=$date->format("Y-m-d");
				//////////////////CREDIT/////////////////
				$sql2="select sum(facval*numofsha),sum(entfee),sum(sercha),sum(mis) from sharetran 
				where bracod='".$_GET['bracod']."' and shanam='".$shaeng."' and dat='".$dat."' and debcre=1";
				$res2=mysqli_query($con,$sql2);
				$r2=mysqli_fetch_array($res2);
				$shacre2=0;
				$entfee=0;
				$sercha=0;
				$mis=0;
				if(!$r2[0]==null)
				$shacre2=$r2[0];
				if(!$r2[1]==null)
				$entfee=$r2[1];
				if(!$r2[2]==null)
				$sercha=$r2[2];
				if(!$r2[3]==null)
				$mis=$r2[3];
				///////////////DEBIT/////////////////////
				$sql3="select sum(facval*numofsha) from sharetran where bracod='".$_GET['bracod']."' 
				and  dat='".$dat."' and shanam='".$shaeng."' and debcre=2";
				$res3=mysqli_query($con,$sql3);
				$r3=mysqli_fetch_array($res3);
				$shadeb2=0;
				if(!$r3[0]==null)
				$shadeb2=$r3[0];

				///////////////////////////////////////
				$datecrdr[$k][$y]=$shacre2;		//credit
				$totcr=$totcr+$shacre2;
				$datecrdr[$k][$y+1]=$shadeb2;	//debit
				$totdr=$totdr+$shadeb2;
				$y=$y+2;
				$entfeecr[$d]=$entfee;
				$totentfeecr=$totentfeecr+$entfee;
				$serchacr[$d]=$sercha;
				$totserchacr=$totserchacr+$sercha;
				$miscr[$d]=$mis;
				$totmiscr=$totmiscr+$mis;
				$d++;
			}//END OF DATE FOR LOOP
			$cb[$k]=$ob[$k]+$totcr-$totdr;	
			if(!($totcr==0) || !($totdr==0))
			$k=$k+1;
			/////Inserting Entfee head to array/////////////
			$headname[$k]=$shaeng." ".$engnam[0];		//HEAD NAME
			$ob[$k]=$entob;								//old balance
			$z=0;
			for($m=0;$m<($d*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$entfeecr[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$z++;
			}
			$cb[$k]=$ob[$k]+$totentfeecr;				//current balance
			if(!($totentfeecr==0))
			$k=$k+1;
			//////////////////////////////////////////////////
			/////Inserting Service Charge head to array/////////////
			$headname[$k]=$shaeng." ".$engnam[1];		//HEAD NAME
			$ob[$k]=$serob;				//old balance
			$z=0;	
			for($m=0;$m<($d*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$serchacr[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$z++;
			}
			$cb[$k]=$ob[$k]+$totserchacr;				//current balance
			if(!($totserchacr==0))
			$k=$k+1;
			//////////////////////////////////////////////////
			/////Inserting Misceleneous head to array/////////////
			$headname[$k]=$shaeng." ".$engnam[2];		//HEAD NAME
			$ob[$k]=$misob;								//old balance
			$z=0;
			for($m=0;$m<($d*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$miscr[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$z++;
			}
			$cb[$k]=$ob[$k]+$totmiscr;				//current balance
			if(!($totmiscr==0))
			$k++;
			//////////////////////////////////////////////////
		}//End of Share Name while
	}//end of if


	////////////////////////////////////2.SB Transaction////////////////////////////
	$head="SB";
	$sql1="select typofsb from sbtra where bracod='".$_GET['bracod']."' group by typofsb";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  //SB Name While
			$sbeng=$r1[0];
			
			//fetching SB Kannada Name
				$sql77="select deptypkan from mastersb where bracod='".$_GET['bracod']."' 
				and deptypeng='".$sbeng."'";
				$result77=mysqli_query($con,$sql77);
				$row77=mysqli_num_rows($result77);
				if($row77==0)
					$sbkan=0;
				else
				{
					$r77=mysqli_fetch_array($result77);
					$sbkan=$r77[0]; //SB Kannada Name
				}
					
					//finding credit AND Debit On this Date wrt cash and contra
					$sbcb=0;
					$sbob=0;
					$sql8="select sum(credit)-sum(debit) from sbtra where dat<'".$_GET['dat']."' and 
					typofsb='".$sbeng."' and bracod='".$_GET['bracod']."'";
					$result8=mysqli_query($con,$sql8);
					$r8=mysqli_fetch_array($result8);
					if(!$r8[0]==null)
						$sbob=$r8[0];
					$headname[$k]=$sbeng;		//SB NAME
					$ob[$k]=$sbob;				//SB old Balance
					
			$y=0;
			$totsbcr=0;
			$totsbdr=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql5="select sum(credit),sum(debit) from sbtra where bracod='".$_GET['bracod']."'
					and dat='".$d."' and typofsb='".$sbeng."' ";
				$res5=mysqli_query($con,$sql5);
				$sbcre2=0;
				$sbdeb2=0;
				$r5=mysqli_fetch_array($res5);
				if(!$r5[0]==null)
					$sbcre2=$r5[0];
				if(!$r5[1]==null)
					$sbdeb2=$r5[1];
				$datecrdr[$k][$y]=$sbcre2;		//SB Credit
				$totsbcr=$totsbcr+$sbcre2;
				$datecrdr[$k][$y+1]=$sbdeb2;		//SB Credit
				$totsbdr=$totsbdr+$sbdeb2;
				$y=$y+2;
			}//END OF DATE FOR LOOP
			$cb[$k]=$ob[$k]+$totsbcr-$totsbdr;
			if(!($totsbcr==0) || !($totsbdr==0))
			$k++;
		}//End of SB Name while
	}//end of if

	////////////////////////////////////3.SB Account///////////////////////////////////////
	$head="SB";
	$sql1="select typofsb from depositsbnew where bracod='".$_GET['bracod']."' group by typofsb";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  //SB Name While
			$sbeng=$r1[0];
			
			//fetching SB Kannada Name
				$sql77="select deptypkan from mastersb where bracod='".$_GET['bracod']."' 
				and deptypeng='".$sbeng."'";
				$result77=mysqli_query($con,$sql77);
				$row77=mysqli_num_rows($result77);
				if($row77==0)
					$sbkan=0;
				else
				{
					$r77=mysqli_fetch_array($result77);
					$sbkan=$r77[0]; //SB Kannada Name
				}
				
			//1.SB Passbook fee
			$headname[$k]=$sbeng." ".$engnam[3];		//SB NAME
			$ob[$k]=0;				//SB old Balance
			$y=0;
			$t=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql5="select sum(pasfee),sum(entfee),sum(mis) from depositsbnew where bracod='".$_GET['bracod']."'
					and depdat='".$d."' and typofsb='".$sbeng."' ";
				$res5=mysqli_query($con,$sql5);
				$pasfee=0;
				$totpasfee=0;
				$entfee=0;
				$mis=0;
				$r5=mysqli_fetch_array($res5);
				if(!$r5[0]==null)
					$pasfee=$r5[0];
				if(!$r5[1]==null)
					$entfee=$r5[1];
				if(!$r5[2]==null)
					$mis=$r5[2];
				$datecrdr[$k][$y]=$pasfee;		//SB Passbook fee
				$totpasfee=$totpasfee+$pasfee;
				$datecrdr[$k][$y+1]=0;		
				$y=$y+2;
				$sbentfee[$t]=$entfee;
				$sbmis[$t]=$mis;
				$t++;
			}//END OF DATE FOR LOOP
			$cb[$k]=0;
			if(!($totpasfee==0))
			$k++;
			//2.SB Enterence fee
			$headname[$k]=$sbeng." ".$engnam[0];		//SB NAME
			$ob[$k]=0;				//SB old Balance
			$z=0;	
			$totentfee=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$sbentfee[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totentfee=$totentfee+$sbentfee[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totentfee==0))
			$k=$k+1;
			//3.SB Misleneous fee
			$headname[$k]=$sbeng." ".$engnam[2];		//SB NAME
			$ob[$k]=0;				//SB old Balance
			$z=0;	
			$totmis=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$sbmis[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totmis=$totmis+$sbmis[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totmis==0))
			$k=$k+1;
		}//End of SB Name while
	}//end of if

	////////////////////////////////////4.SB Interest////////////////////////////
	$head="SB";
	$sql1="select typofsb from sbinterest where bracod='".$_GET['bracod']."' group by typofsb";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  //SB Name While
			//$sbeng=$r1[0]." Interest";
			$sbeng=$r1[0]." ".$engnam[6];
			//fetching SB Kannada Name
				$sql77="select deptypkan from mastersb where bracod='".$_GET['bracod']."' and deptypeng='".$r1[0]."'";
				$result77=mysqli_query($con,$sql77);
				$row77=mysqli_num_rows($result77);
				if($row77==0)
					$sbkan=0;
				else
				{
					$r77=mysqli_fetch_array($result77);
					$sbkan=$r77[0]." ".$kannam[6]; //SB Kannada Name
				}
				//finding credit AND Debit On this Date wrt cash and contra
				$sbintob=0;
				$sql8="select sum(amo) from sbinterest where dat<'".$_GET['dat']."' and typofsb='".$r1[0]."' and
				bracod='".$_GET['bracod']."'";
				$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
				if(!$r8[0]==null)
					$sbintob=$r8[0];
				//SB interest Old Balance
				$headname[$k]=$sbeng;		//HEAD NAME
				//$Ob[$k]=$sbintamo;         //SB Interest Old Balance
				$ob[$k]=0;         //SB Interest Old Balance
			$y=0;
			$totsbint=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql5="select sum(amo) from sbinterest where bracod='".$_GET['bracod']."'
					and dat='".$d."' and typofsb='".$r1[0]."' ";
				$res5=mysqli_query($con,$sql5);
				$sbdeb2=0;
				$r5=mysqli_fetch_array($res5);
				if(!$r5[0]==null)
					$sbdeb2=$r5[0];
				$datecrdr[$k][$y]=0;
				$datecrdr[$k][$y+1]=$sbdeb2;
				$totsbint=$totsbint+$sbdeb2;
				$y=$y+2;
			}//END OF DATE FOR LOOP	
			$cb[$k]=0;			//Current Balance
			if(!($totsbint==0))
			$k++;
		}//End of SB Name while
	}//end of if

	////////////////////////////////////5.TERM DEPOSIT ACCOUNT////////////////////////////
	$head="TD";
	$sql1="select typofterm from deposittermnew where bracod='".$_GET['bracod']."' group by typofterm";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{  //TD Name While
			$tereng=$r1[0];
			//fetching kannada name of depotype 
			$sql4="select terdepnamkan from mastertermdeposite where terdepnameng='".$r1[0]."' and 
			bracod='".$_GET['bracod']."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4>0)
			{
				$r4=mysqli_fetch_array($result4);
				$terkan=$r4[0];
			}
			else 
				$terkan=0;
			//finding Term Deposit OB
			$tdob=0;
			$sql8="select sum(depamo)-sum(witamo),sum(witintamo),sum(sbintamo) from 
			deposittermnew where bracod='".$_GET['bracod']."' and (casdat<'".$_GET['dat']."' or 
			((witdat<'".$_GET['dat']."') and (witdat>'".$witdat."'))) and typofterm='".$r1[0]."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
			$tdob=$r8[0];
			//1.TD Headname
			$headname[$k]=$tereng;		//TD NAME
			$ob[$k]=$tdob;				//TD old Balance
			$y=0;
			$t=0;
			$tottdcr=0;
			$tottddr=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql7="select sum(depamo) from deposittermnew where bracod='".$_GET['bracod']."'
				and casdat='".$d."'and typofterm='".$r1[0]."' ";
				$res7=mysqli_query($con,$sql7);
				$tdcre2=0;
				$r7=mysqli_fetch_array($res7);
				if(!$r7[0]==null)
					$tdcre2=$r7[0];
				$datecrdr[$k][$y]=$tdcre2;
				$tottdcr=$tottdcr+$tdcre2;

				$sql8="select sum(witamo),sum(witintamo) ,sum(sbintamo) from deposittermnew 
				where bracod='".$_GET['bracod']."' and witdat='".$d."' and typofterm='".$r1[0]."'";
				$res8=mysqli_query($con,$sql8);
				$witamo=0;
				$witintamo=0;
				$sbintamo=0;
				$r8=mysqli_fetch_array($res8);
				if(!$r8[0]==null)
					$witamo=$r8[0];
				if(!$r8[1]==null)
					$witintamo=$r8[1];
				if(!$r8[2]==null)
					$sbintamo=$r8[2];
				$datecrdr[$k][$y+1]=$witamo;
				$tottddr=$tottddr+$witamo;
				$tdwitintamo[$t]=$witintamo;
				$tdsbintamo[$t]=$sbintamo;
				$y=$y+2;
				
				$sql9="select sum(traamo) from mistransaction where bracod='".$_GET['bracod']."' and
				casdat='".$d."' and typofterm='".$r1[0]."'";
				$res9=mysqli_query($con,$sql9);
				$misdeb=0;
				$r9=mysqli_fetch_array($res9);
				if(!$r9[0]==null)
					$misdeb=$r9[0];
				$tdmis[$t]=$misdeb;
				$t++;
			}//END OF DATE FOR LOOP
			$cb[$k]=$ob[$k]+$tottdcr-$tottddr;	
			if(!($tottdcr==0) || !($tottddr==0))
			$k++;
			//2.TD Withdrawal Interest Amount
			$headname[$k]=$tereng." ".$engnam[6];		//TD NAME
			$ob[$k]=0;				
			$z=0;	
			$totintamo=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=0;			//credit
				$datecrdr[$k][$m+1]=$tdwitintamo[$z];					//debit
				$totintamo=$totintamo+$tdwitintamo[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totintamo==0))
			$k=$k+1;
			//3.TD Withdrawal SB Interest Amount
			$headname[$k]=$tereng." ".$engnam[7];		//TD NAME
			$ob[$k]=0;				
			$z=0;
			$totsbintamo=0;		
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=0;			//credit
				$datecrdr[$k][$m+1]=$tdsbintamo[$z];					//debit
				$totsbintamo=$totsbintamo+$tdsbintamo[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totsbintamo==0))
			$k=$k+1;
			//4.TD MIS Transaction Amount
			$headname[$k]=$tereng." ".$engnam[4];		//TD NAME
			$ob[$k]=0;				
			$z=0;
			$totmisamo=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=0;			//credit
				$datecrdr[$k][$m+1]=$tdmis[$z];					//debit
				$totmisamo=$totmisamo+$tdmis[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totmisamo==0))
			$k=$k+1;
		}//End of TD Name while

	}//end of if	
		
	////////////////////////////////////6.Fixed DEPOSIT ACCOUNT////////////////////////////
	$head="FD";
	$sql1="select typoffd from depositfdnew where bracod='".$_GET['bracod']."'group by typoffd";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  //SB Name While
			$fdeng=$r1[0];
			//fetching kannada name of depotype 
			$sql4="select fixdepnamkan from masterfd where fixdepnameng='".$fdeng."' and bracod='".$_GET['bracod']."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4>0)
			{
				$r4=mysqli_fetch_array($result4);
				$fdkan=$r4[0];
			}
			else
				$fdkan=0;
			//////1.FD old Balance
			$fdob=0;
			$sql8="select sum(depamo)-sum(witamo),sum(witintamo),sum(sbintamo) from depositfdnew where 
			(casdat<'".$_GET['dat']."' or ((witdat<'".$_GET['dat']."') and (witdat>'".$witdat."')))
			and typoffd='".$fdeng."' and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$fdob=$r8[0];
			$headname[$k]=$fdeng;
			$ob[$k]=$fdob;
		$y=0;
		$t=0;
		$totfdcr=0;	
		$totfddr=0;	
		foreach($datarange as $date)
		{	///////Credit///////////////////////////////////////////////
			$d=$date->format("Y-m-d");
			$sql11="select sum(depamo) from depositfdnew where bracod='".$_GET['bracod']."'
			and casdat='".$d."' and typoffd='".$fdeng."' ";
			$res11=mysqli_query($con,$sql11);
			$fdcre=0;
			$r11=mysqli_fetch_array($res11);
			if(!$r11[0]==null)
				$fdcre=$r11[0];
			
			////////Debit///////////////////////////////////////////////
			$sql12="select sum(witamo),sum(witintamo) ,sum(sbintamo) from depositfdnew 
			where bracod='".$_GET['bracod']."' and witdat='".$d."' and typoffd='".$fdeng."'";
			$res12=mysqli_query($con,$sql12);
			$witamo1=0;
			$witintamo1=0;
			$sbintamo1=0;
			$r12=mysqli_fetch_array($res12);
			if(!$r12[0]==null)
				$witamo1=$r12[0];
			if(!$r12[1]==null)
				$witintamo1=$r12[1];
			if(!$r12[2]==null)
				$sbintamo1=$r12[2];
			
			$sql9="select matdat,witdat,accnum,cernum from depositfdnew where witdat='".$d."' and 
			typoffd='".$fdeng."' and bracod='".$_GET['bracod']."'";
			$result9=mysqli_query($con,$sql9);
			while($r9=mysqli_fetch_array($result9))
			{
				$sql55="select witintamo from depositfdnew where witdat='".$d."' and 
				typoffd='".$fdeng."' and bracod='".$_GET['bracod']."' and accnum='".$r9['accnum']."' and 
				cernum='".$r9['cernum']."'";
				$result55=mysqli_query($con,$sql55);
				$r55=mysqli_fetch_array($result55);
				$witintamt=0;
				$witintamt=$r55['witintamo'];
				if($r9[1]>=$r9[0])
				{
					$fdcre=$fdcre+$witintamt;
					$witamo1=$witamo1+$witintamt;
				}
			}
			
			$datecrdr[$k][$y]=$fdcre;
			$totfdcr=$totfdcr+$fdcre;
			$datecrdr[$k][$y+1]=$witamo1;
			$totfddr=$totfddr+$witamo1;
			$fdwitintamt[$t]=$witintamo1;
			$fdsbintamt[$t]=$sbintamo1;
			/////////FD provision/////////////////////////////////
			$sql9="select sum(intamo) from fdprovision where bracod='".$_GET['bracod']."' and
			prodat='".$d."' and typoffd='".$fdeng."'";
			$res9=mysqli_query($con,$sql9);
			$provdeb=0;
			$r9=mysqli_fetch_array($res9);
			if(!$r9[0]==null)
				$provdeb=$r9[0];
			$fdprov[$t]=$provdeb;
			$t++;
			$y=$y+2;
		}//END OF DATE FOR LOOP
		$cb[$k]=$ob[$k]+$totfdcr-$totfddr;
		if(!($totfdcr==0) || !($totfddr==0))
		$k++;
		///2.FD withdrawal Interest amount
		$headname[$k]=$fdeng." ".$engnam[6];
		$ob[$k]=0;
		$status=0;
		$z=0;	
		for($m=0;$m<($t*2);$m=$m+2)
		{
			$datecrdr[$k][$m]=0;
			$datecrdr[$k][$m+1]=0;
			if($fdwitintamt[$z]<0)
				$datecrdr[$k][$m]=$fdwitintamt[$z]-($fdwitintamt[$z]*2);	//credit
			else
				$datecrdr[$k][$m+1]=$fdwitintamt[$z];					//debit
			
			/* if($fdwitintamt[$z]>0)
				$status=1; */
			$z++;
		}
		$cb[$k]=0;				//current balance
		//if($status==0)
		$k=$k+1;
		//3.FD Withdrawal SB Interest Amount
		$headname[$k]=$fdeng." ".$engnam[7];		//TD NAME
		$ob[$k]=0;				
		$z=0;	
		$totfdsbamo=0;
		for($m=0;$m<($t*2);$m=$m+2)
		{
			$datecrdr[$k][$m]=0;			//credit
			$datecrdr[$k][$m+1]=$tdsbintamo[$z];					//debit
			$totfdsbamo=$totfdsbamo+$tdsbintamo[$z];
			$z++;
		}
		$cb[$k]=0;				//current balance
		if(!($totfdsbamo==0))
		$k=$k+1;
		//4.FD Provision Amount
		$headname[$k]=$fdeng." ".$engnam[5];		//TD NAME
		$ob[$k]=0;				
		$z=0;	
		$totfdpro=0;
		for($m=0;$m<($t*2);$m=$m+2)
		{
			$datecrdr[$k][$m]=0;			//credit
			$datecrdr[$k][$m+1]=$fdprov[$z];					//debit
			$totfdpro=$totfdpro+$fdprov[$z];
			$z++;
		}
		$cb[$k]=0;				//current balance
		if(!($totfdpro==0))
		$k=$k+1;
		}
	}//end of if	

	///////////////////////////////7.PIGMY AGENT POSTING//////////////////////////////////////////////
	//1.Pigmy Agent Posting
	$head="Pigmy";
	$sql1="select typofpig from pigmyagentposting where bracod='".$_GET['bracod']."'
	group by typofpig";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  //PIGMY Name While
			$pigeng=$r1[0];
			//fetching Pigmy Kannada Name
				$sql77="select pigdepkan from masterpigmy where 
				bracod='".$_GET['bracod']."' and pigdepeng='".$pigeng."'";
				$result77=mysqli_query($con,$sql77);
				$row77=mysqli_num_rows($result77);
				if($row77==0)
					$pigkan=0;
				else
				{
					$r77=mysqli_fetch_array($result77);
					$pigkan=$r77[0]; //pigmy Kannada Name
				}
				//finding ob/////////////
				$pigageob=0;
				$sql8="select sum(credit)-sum(debit) from pigmyagentposting where tradat<'".$_GET['dat']."' and 
					typofpig='".$pigeng."' and bracod='".$_GET['bracod']."'  ";
				$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
				if(!$r8[0]==null)
					$pigageob=$r8[0];
				$headname[$k]=$pigeng." ".$engnam[12];
				$ob[$k]=$pigageob;
				$y=0;
				$totcr=0;
				$totdr=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");						
				//1.Pigmy Agent Posting
				$sql14="select sum(credit),sum(debit) from pigmyagentposting where bracod='".$_GET['bracod']."'
				and tradat='".$d."' and typofpig='".$pigeng."'";
				$res14=mysqli_query($con,$sql14);
				$credit5=0;
				$debit5=0;
				$r14=mysqli_fetch_array($res14);
				if(!$r14[0]==null)
					$credit5=$r14[0];
				if(!$r14[1]==null)
					$debit5=$r14[1];
				$datecrdr[$k][$y]=$credit5;
				$totcr=$totcr+$credit5;
				$datecrdr[$k][$y+1]=$debit5;
				$totdr=$totdr+$debit5;
				$y=$y+2;
			}//END OF DATE FOR LOOP
			$cb[$k]=$ob[$k]+$totcr-$totdr;
			if(!($totcr==0) || !($totdr==0))
			$k++;
		}//End of Name while
	}//end of if

	///////////////////////////8.Pigmy Account Posting////////////////////////////////
	$sql1="select typofpig from pigmyaccountposting where bracod='".$_GET['bracod']."' group by typofpig";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  
			$pigeng=$r1[0];
			//fetching Pigmy Kannada Name
			$sql77="select pigdepkan from masterpigmy where bracod='".$_GET['bracod']."' and pigdepeng='".$pigeng."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$pigkan=0;
			else 
			{
				$r77=mysqli_fetch_array($result77);
				$pigkan=$r77[0]; //pigmy Kannada Name
			}
				//finding od/////////
				$pigob2=0;
				$sql8="select sum(credit)-sum(debit) from pigmyaccountposting where tradat<'".$_GET['dat']."' and
				typofpig='".$pigeng."' and bracod='".$_GET['bracod']."'";
				$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
				if(!$r8[0]==null)
					$pigob2=$r8[0];
				$headname[$k]=$pigeng." ".$engnam[11];
				$ob[$k]=$pigob2;
			$y=0;
			$totpigcr=0;
			$totpigdr=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");			
				$sql16="select sum(credit),sum(debit) from pigmyaccountposting where bracod='".$_GET['bracod']."'
				and tradat='".$d."' and typofpig='".$pigeng."' ";
				$res16=mysqli_query($con,$sql16);
				$credit6=0;
				$debit6=0;
				$r16=mysqli_fetch_array($res16);
				if(!$r16[0]==null)
					$credit6=$r16[0];
				if(!$r16[1]==null)
					$debit6=$r16[1];	
				$datecrdr[$k][$y]=$credit6;
				$datecrdr[$k][$y+1]=$debit6;
				$totpigcr=$totpigcr+$datecrdr[$k][$y];
				$totpigdr=$totpigdr+$datecrdr[$k][$y+1];
				$y=$y+2;
			}//END OF DATE FOR LOOP
			$cb[$k]=$ob[$k]+$totpigcr-$totpigdr;
			if(!($totpigcr==0) || !($totpigdr==0))
			$k++;
		}//End of Name while
	}//end of if

	//////////////////////////////////////9.Pigmy Account Close////////////////////////////////////////////////
	$sql1="select typofpig from depositpigmynew where bracod='".$_GET['bracod']."' group by typofpig";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{ 
			$pigeng7=$r1[0];
			//fetching Pigmy Kannada Name
			$sql77="select pigdepkan from masterpigmy where bracod='".$_GET['bracod']."' and pigdepeng='".$pigeng7."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$pigkan7=0;
			else
			{
				$r77=mysqli_fetch_array($result77);
				$pigkan7=$r77[0]; //pigmy Kannada Name
			}
			
			$clodat="1986-01-01";
			$cloamocas99=0;
			$sql44="select sum(cloamo),sum(intamo),sum(misc),sum(comamo) from depositpigmynew where 
			typofpig='".$pigeng7."' and ((clodat<'".$_GET['dat']."') and (clodat>'".$clodat."')) and 
			bracod='".$_GET['bracod']."'";
			$result44=mysqli_query($con,$sql44); 
			$row11=mysqli_num_rows($result44);
			$r44=mysqli_fetch_array($result44);
			if(!$r44[0]==null)
				$cloamocas99=$r44[0];
			$headname[$k]=$pigeng7." ".$engnam[13];
			$ob[$k]=$cloamocas99;
			$y=0;
			$t=0;
			$totpigcloamt=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql17="select sum(cloamo),sum(intamo),sum(misc),sum(comamo) from depositpigmynew where 
				bracod='".$_GET['bracod']."' and clodat='".$d."' and typofpig='".$pigeng7."'";
				$res17=mysqli_query($con,$sql17);
				$cloamo1=0;
				$intamo1=0;
				$misc1=0;
				$comamo1=0;
				$r17=mysqli_fetch_array($res17);
				if(!$r17[0]==null)
					$cloamo1=$r17[0];
				if(!$r17[1]==null)
					$intamo1=$r17[1];
				if(!$r17[2]==null)
					$misc1=$r17[2];
				if(!$r17[3]==null)
					$comamo1=$r17[3];	

				$datecrdr[$k][$y]=0;			//Credit
				$datecrdr[$k][$y+1]=$cloamo1;	//Debit
				$totpigcloamt=$totpigcloamt+$datecrdr[$k][$y+1];
				$pigcloint[$t]=$intamo1;
				$pigclomis[$t]=$misc1;
				$pigclocom[$t]=$comamo1;
				$t++;
				$y=$y+2;
			}//END OF DATE FOR LOOP
			$cb[$k]=$ob[$k]+$totpigcloamt;
			if(!($totpigcloamt==0))
			$k++;
			///2.pigmy withdrawal Interest amount
			$headname[$k]=$pigeng7." ".$engnam[6];
			$ob[$k]=0;
			$z=0;	
			$totpigint=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=0;			//credit
				$datecrdr[$k][$m+1]=$pigcloint[$z];					//debit
				$totpigint=$totpigint+$pigcloint[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totpigint==0))
			$k=$k+1;
			///3.pigmy withdrawal Received Misceleneous amount
			$headname[$k]=$pigeng7." ".$engnam[2];
			$ob[$k]=0;
			$z=0;
			$totpigmis=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$pigclomis[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totpigmis=$totpigmis+$pigclomis[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totpigmis==0))
			$k=$k+1;
			///4.pigmy withdrawal Received Commission amount
			$headname[$k]=$pigeng7." ".$engnam[9];
			$ob[$k]=0;
			$z=0;	
			$totpigclocom=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$pigclocom[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totpigclocom=$totpigclocom+$pigclocom[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totpigclocom==0))
			$k=$k+1;
		}//End of Name while
	}//end of if
			
	////////////////////////////////10.Pigmy Agent Commission/////////////////////////////////////
	$sql1="select typofpig from pigmyagentcommision where bracod='".$_GET['bracod']."' group by typofpig";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  
			$pigeng6=$r1[0];
			//fetching Pigmy Kannada Name
			$sql77="select pigdepkan from masterpigmy where bracod='".$_GET['bracod']."' and pigdepeng='".$pigeng6."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$pigkan6=0;
			else
			{
				$r77=mysqli_fetch_array($result77);
				$pigkan6=$r77[0]; //pigmy Kannada Name
			}
			//finding credit AND Debit On this Date wrt cash and contra
			$comcrecash6=0;
			$sql8="select sum(comamo) from pigmyagentcommision where tradat<'".$_GET['dat']."' and 
			typofpig='".$pigeng6."' and bracod='".$_GET['bracod']."' ";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$comcrecash6=$r8[0];
			$headname[$k]=$pigeng6." ".$engnam[10];
			$ob[$k]=$comcrecash6;
			$y=0;
			$totcom=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql18="select sum(comamo) from pigmyagentcommision where bracod='".$_GET['bracod']."'
				and tradat='".$d."' and typofpig='".$pigeng6."'";
				$res18=mysqli_query($con,$sql18);
				$comamo=0;
				$r18=mysqli_fetch_array($res18);
				if(!$r18[0]==null)
					$comamo=$r18[0];
				$datecrdr[$k][$y]=0;		//Credit
				$datecrdr[$k][$y+1]=$comamo;		//Debit
				$totcom=$totcom+$comamo;
				$y=$y+2;
			}//END OF DATE FOR LOOP	
			$cb[$k]=$ob[$k]+$totcom;
			if(!($totcom==0))
			$k++;
		}//End of  Name while
	}//end of if

	/////////////////////////////////////11.RD Deposit////////////////////////////////////////
	//1.Create new RD
	$head="RD";
	$sql1="select typofrd from rddeposit where bracod='".$_GET['bracod']."' group by typofrd";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  //RD Agent no While
			$rdeng7=$r1[0];
			//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where bracod='".$_GET['bracod']."' and rddepeng='".$rdeng7."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan7=0;
			else
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan7=$r77[0]; //RD Kannada Name
			}
			//finding ob
			$crecash7=0;
			$sql8="select sum(credit) from rddeposit where tradat<'".$_GET['dat']."' and typofrd='".$rdeng7."' 
					and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash7=$r8[0];
			$headname[$k]=$rdeng7;
			$ob[$k]=$crecash7;
			$y=0;
			$totrddep=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql20="select sum(credit) from rddeposit where bracod='".$_GET['bracod']."' and tradat='".$d."' 
				and typofrd='".$rdeng7."'";
				$res20=mysqli_query($con,$sql20);
				$credit2=0;
				$r20=mysqli_fetch_array($res20);
				if(!$r20[0]==null)
					$credit2=$r20[0];
				$datecrdr[$k][$y]=$credit2;
				$totrddep=$totrddep+$credit2;
				$datecrdr[$k][$y+1]=0;
				$y=$y+2;
			}//END OF DATE FOR LOOP	
			$cb[$k]=$ob[$k]+$totrddep;
			if(!($totrddep==0))
			$k++;
		}//End of Name while
	}//end of if

	///////////////////////////////////12.RD Agent Commission///////////////////////
	$sql1="select typofrd from rdagentcommision where bracod='".$_GET['bracod']."' group by typofrd";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  //RD Name While
			$rdeng8=$r1[0];	
			//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where bracod='".$_GET['bracod']."' and rddepeng='".$rdeng8."'";
			$result77=mysqli_query($con,$sql77);
			if($row77==0)
				$rdkan8=0;
			else
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan8=$r77[0]; //RD Kannada Name
			}
			//finding ob
			$comcrecash8=0;
			$sql8="select sum(comamo) from rdagentcommision where tradat<'".$_GET['dat']."' and typofrd='".$rdeng8."'
			and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$comcrecash8=$r8[0];
			$headname[$k]=$rdeng8." ".$engnam[10];	
			$ob[$k]=$comcrecash8;
			$y=0;
			$totcom=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql21="select sum(comamo) from rdagentcommision where bracod='".$_GET['bracod']."' and 
				tradat='".$d."' and typofrd='".$rdeng8."'";
				$res21=mysqli_query($con,$sql21);
				$rddeb2=0;
				$r21=mysqli_fetch_array($res21);
				if(!$r21[0]==null)
					$rddeb2=$r21[0];
				$datecrdr[$k][$y]=0;
				$datecrdr[$k][$y+1]=$rddeb2;
				$totcom=$totcom+$rddeb2;
				$y=$y+2;
			}//END OF DATE FOR LOOP	
			$cb[$k]=$ob[$k]+$totcom;
			if(!($totcom==0))
			$k++;
		}//End of Name while
	}//end of if

	////////////////////////////////13.RD close///////////////////////////////////////
	$sql1="select typofrd from depositrdnew where bracod='".$_GET['bracod']."' group by typofrd";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  //RD Agent no While
			$rdeng7=$r1[0];
			//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where bracod='".$_GET['bracod']."' and rddepeng='".$rdeng7."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan7=0;
			else
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan7=$r77[0]; //RD Kannada Name
			}
			//////finding ob////////////
			$clodat="1986-01-01";
			$cloamocas9=0;
			$sql44="select sum(cloamo),sum(intamo),sum(misc) from depositrdnew where 
			((clodat<'".$_GET['dat']."') and (clodat>'".$clodat."')) and typofrd='".$rdeng7."' ";
			$result44=mysqli_query($con,$sql44); 
			$r44=mysqli_fetch_array($result44);
			if(!$r44[0]==null)
				$cloamocas9=$r44[0];
			$headname[$k]=$rdeng7." ".$engnam[13];
			$ob[$k]=$cloamocas9;
			
			$y=0;
			$totrdcloamt=0;
			$t=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql22="select sum(cloamo),sum(intamo),sum(misc) from depositrdnew where bracod='".$_GET['bracod']."'
				and clodat='".$d."' and typofrd='".$rdeng7."' ";
				$res22=mysqli_query($con,$sql22);
				$cloamo2=0;
				$intamo2=0;
				$r22=mysqli_fetch_array($res22);
				if(!$r22[0]==null)
					$cloamo2=$r22[0];
				if(!$r22[1]==null)
					$intamo2=$r22[1];
				$datecrdr[$k][$y]=0;
				$datecrdr[$k][$y+1]=$cloamo2;
				$totrdcloamt=$totrdcloamt+$datecrdr[$k][$y+1];
				$y=$y+2;
				$rdcloint[$t]=$intamo2;
				$t++;
			}//END OF DATE FOR LOOP	
			$cb[$k]=$ob[$k]+$totrdcloamt;
			if(!($totrdcloamt==0))
			$k++;
			///2.RD withdrawal Interest amount
			$headname[$k]=$rdeng7." ".$engnam[6];
			$ob[$k]=0;
			$z=0;	
			$totrdcloint=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=0;			//credit
				$datecrdr[$k][$m+1]=$rdcloint[$z];					//debit
				$totrdcloint=$totrdcloint+$rdcloint[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totrdcloint==0))
			$k=$k+1;
		}//End of Share Name while
	}//end of if
				
	///////////////////////////////14.Installment Loan///////////////////////////////////////////
	$head="Loan";
	$sql1="select typofloa from instalment_loan_tran where bracod='".$_GET['bracod']."' group by typofloa";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{
			$loaeng11=$r1[0];
			//fetching kannada name of depotype 
			$typofloa=1;
			$sql4="select loanamkan from loanmaster where loanameng='".$loaeng11."' 
			and bracod='".$_GET['bracod']."' and typofloa='".$typofloa."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4>0)
			{
				$r4=mysqli_fetch_array($result4);
				$loakan11=$r4[0];
			}
			else if($row4==0)
				$loakan11=0;
			//finding ob
			$loaob=0;
			$sql8="select sum(witamt)-sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc) from instalment_loan_tran 
			where casdat<'".$_GET['dat']."' and typofloa='".$loaeng11."' and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$loaob=$r8[0];
			$headname[$k]=$loaeng11;
			$ob[$k]=$loaob;
			$t=0;
			$y=0;
			$totloacr=0;
			$totloadr=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql23="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
				instalment_loan_tran where bracod='".$_GET['bracod']."' and casdat='".$d."' 
				and typofloa='".$loaeng11."'";
				$res23=mysqli_query($con,$sql23);
				$insloacre2=0;
				$insloadeb2=0;
				$loaint=0;
				$loapanint=0;
				$loamis=0;
				$r23=mysqli_fetch_array($res23);
				if(!$r23[0]==null)
					$insloacre2=$r23[0];
				if(!$r23[1]==null)
					$loaint=$r23[1];
				if(!$r23[2]==null)
					$loapanint=$r23[2];
				if(!$r23[3]==null)
					$loamis=$r23[3];
				if(!$r23[4]==null)
					$insloadeb2=$r23[4];
				$datecrdr[$k][$y]=$insloacre2;
				$totloacr=$totloacr+$datecrdr[$k][$y];
				$datecrdr[$k][$y+1]=$insloadeb2;
				$totloadr=$totloadr+$datecrdr[$k][$y+1];
				$intamt[$t]=$loaint;
				$panintamt[$t]=$loapanint;
				$misamt[$t]=$loamis;
				$t++;
				$y=$y+2;
			}//END OF DATE FOR LOOP
			$cb[$k]=$ob[$k]+$totloacr-$totloadr;
			if(!($totloacr==0) || !($totloadr==0))
			$k++;
			///2.Loan Paid Interest amount
			$headname[$k]=$loaeng11." ".$engnam[6];
			$ob[$k]=0;
			$z=0;	
			$totloaint=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$intamt[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totloaint=$totloaint+$intamt[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totloaint==0))
				$k=$k+1;
			///3.Loan Paid Panel Interest amount
			$headname[$k]=$loaeng11." ".$engnam[8];
			$ob[$k]=0;
			$z=0;	
			$totloanpan=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$panintamt[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totloanpan=$totloanpan+$panintamt[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totloanpan==0))
			$k=$k+1;
			///4.Loan Paid Misceleneous amount
			$headname[$k]=$loaeng11." ".$engnam[2];
			$ob[$k]=0;
			$z=0;
			$totloamis=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$misamt[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totloamis=$totloamis+$misamt[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totloamis==0))
			$k=$k+1;
		}//End of Name while
	}//end of if
				
	///////////////////////////////15.Non-InstallmentLoan////////////////////////////////////////
	$sql1="select typofloa from noninstalment_loan_tran where bracod='".$_GET['bracod']."' group by typofloa";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{
			$loaeng11=$r1[0];
			//fetching kannada name of depotype 
			$typofloa=2;
			$sql4="select loanamkan from loanmaster where loanameng='".$loaeng11."' and bracod='".$_GET['bracod']."' 
			and typofloa='".$typofloa."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4>0)
			{
				$r4=mysqli_fetch_array($result4);
				$loakan11=$r4[0];
			}
			else
				$loakan11=0;
			
			//ob
			$noninsob=0;
			$sql8="select sum(witamt)-sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc) from 
			noninstalment_loan_tran where casdat<'".$_GET['dat']."' and typofloa='".$loaeng11."' and
			bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$noninsob=$r8[0];
			$headname[$k]=$loaeng11;
			$ob[$k]=$noninsob;
			$y=0;
			$t=0;
			$totnoninscr=0;
			$totnoninsdr=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql23="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
				noninstalment_loan_tran where bracod='".$_GET['bracod']."' and casdat='".$d."' 
				and typofloa='".$loaeng11."'";
				//echo $sql23."||";
				$res23=mysqli_query($con,$sql23);
				$insloacre3=0;
				$insloadeb3=0;
				$noninsint=0;
				$noninspanint=0;
				$noninsmis=0;
				$r23=mysqli_fetch_array($res23);
				if(!$r23[0]==null)
					$insloacre3=$r23[0];
				if(!$r23[1]==null)
					$noninsint=$r23[1];
				if(!$r23[2]==null)
					$noninspanint=$r23[2];
				if(!$r23[3]==null)
					$noninsmis=$r23[3];
				if(!$r23[4]==null)
					$insloadeb3=$r23[4];
				$datecrdr[$k][$y]=$insloacre3;
				$totnoninscr=$totnoninscr+$datecrdr[$k][$y];
				$datecrdr[$k][$y+1]=$insloadeb3;
				$totnoninsdr=$totnoninsdr+$datecrdr[$k][$y+1];
				$nonintamt[$t]=$noninsint;
				$nonpanintamt[$t]=$noninspanint;
				$nonmisamt[$t]=$noninsmis;
				$t++;
				$y=$y+2;
			}//END OF DATE FOR LOOP
			$cb[$k]=$ob[$k]+$totnoninscr-$totnoninsdr;
			if(!($totnoninscr==0) || !($totnoninsdr==0))
			$k++;
			///2.Loan Paid Interest amount
			$headname[$k]=$loaeng11." ".$engnam[6];
			$ob[$k]=0;
			$z=0;	
			$totnonint=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$nonintamt[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totnonint=$totnonint+$nonintamt[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totnonint==0))
			$k=$k+1;
			///3.Loan Paid Panel Interest amount
			$headname[$k]=$loaeng11." ".$engnam[8];
			$ob[$k]=0;
			$z=0;	
			$totnonpan=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$nonpanintamt[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totnonpan=$totnonpan+$nonpanintamt[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totnonpan==0))
			$k=$k+1;
			///4.Loan Paid Misceleneous amount
			$headname[$k]=$loaeng11." ".$engnam[2];
			$ob[$k]=0;
			$z=0;	
			$totnonmis=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$nonmisamt[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totnonmis=$totnonmis+$nonmisamt[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totnonmis==0))
			$k=$k+1;
		}//End of Loan Name while
	}//end of if

	//////////////////////////////////////16.Deposit Loan//////////////////////////////////////
	$sql1="select typofloa from deposit_loan_tran where bracod='".$_GET['bracod']."' group by typofloa";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{
			$loaeng11=$r1[0]. " Loan";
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
				else
					$kan=0;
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
				else
					$kan=0;
			}
			else if($r12[0]==3)  //PD
			{
				$sql77="select pigdepkan from masterpigmy where  pigdepeng='".$r1[0]."'";
				$result77=mysqli_query($con,$sql77);
				$row77=mysqli_num_rows($result77);
				if($row77>0)
					$kan=0;
				else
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
					$kan=0;
				else
				{
					$r77=mysqli_fetch_array($result77);
					$kan=$r77[0]; //RD Kannada Name
				}
			}
			$kan=$kan." ಸಾಲ";
			////////////////end of kannada////////////////////////////
			//finding ob//////////////////////////////////////////////
			$crecash13=0;
			$sql8="select sum(witamt)-sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc) from deposit_loan_tran
			where casdat<'".$_GET['dat']."' and typofloa='".$r1[0]."' and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash13=$r8[0];
			$headname[$k]=$loaeng11;
			$ob[$k]=$crecash13;
			$t=0;
			$y=0;
			$totloacr=0;
			$totloadr=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql23="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
				deposit_loan_tran where bracod='".$_GET['bracod']."' and casdat='".$d."' 
				and typofloa='".$r1[0]."'";
				$res23=mysqli_query($con,$sql23);
				$insloacre2=0;
				$insloadeb2=0;
				$loaint=0;
				$loapanint=0;
				$loamis=0;
				$r23=mysqli_fetch_array($res23);
				if(!$r23[0]==null)
					$insloacre2=$r23[0];
				if(!$r23[1]==null)
					$loaint=$r23[1];
				if(!$r23[2]==null)
					$loapanint=$r23[2];
				if(!$r23[3]==null)
					$loamis=$r23[3];
				if(!$r23[4]==null)
					$insloadeb2=$r23[4];
				$datecrdr[$k][$y]=$insloacre2;
				$totloacr=$totloacr+$datecrdr[$k][$y];
				$datecrdr[$k][$y+1]=$insloadeb2;
				$totloadr=$totloadr+$datecrdr[$k][$y+1];
				$intamt[$t]=$loaint;
				$panintamt[$t]=$loapanint;
				$misamt[$t]=$loamis;
				$t++;
				$y=$y+2;
			}//END OF DATE FOR LOOP
			$cb[$k]=$ob[$k]+$totloacr-$totloadr;
			if(!($totloacr==0) || !($totloadr==0))
			$k++;
			///2.Loan Paid Interest amount
			$headname[$k]=$loaeng11." ".$engnam[6];
			$ob[$k]=0;
			$z=0;	
			$totdeploaint=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$intamt[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totdeploaint=$totdeploaint+$intamt[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totdeploaint==0))
			$k=$k+1;
			///3.Loan Paid Panel Interest amount
			$headname[$k]=$loaeng11." ".$engnam[8];
			$ob[$k]=0;
			$z=0;	
			$totdeploapan=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$panintamt[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totdeploapan=$totdeploapan+$panintamt[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totdeploapan==0))
			$k=$k+1;
			///4.Loan Paid Misceleneous amount
			$headname[$k]=$loaeng11." ".$engnam[2];
			$ob[$k]=0;
			$z=0;	
			$totdeploamis=0;
			for($m=0;$m<($t*2);$m=$m+2)
			{
				$datecrdr[$k][$m]=$misamt[$z];			//credit
				$datecrdr[$k][$m+1]=0;					//debit
				$totdeploamis=$totdeploamis+$misamt[$z];
				$z++;
			}
			$cb[$k]=0;				//current balance
			if(!($totdeploamis==0))
			$k=$k+1;		
		}//End of Name while
	}//end of if

	////////////////////////////////17.Bank Transaction///////////////////////////
	$head="Bank transaction";
	$sql1="select bannameng from banktransaction group by bannameng";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{ 
			$heaeng44=$r1[0];
			//fetching Other Transaction head Kannada Name
			$sql77="select bannamkan from createbankmaster where bannameng='".$heaeng44."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$heakan44=0;
			else
			{
				$r77=mysqli_fetch_array($result77);
				$heakan44=$r77[0]; //Head Kannada Name
			}
			$sql2="select acctypeng,acctypkan from createbankaccounttype order by acctypeng";
				$res2=mysqli_query($con,$sql2);
				$row2=mysqli_num_rows($res2);
				if($row2>0)
				{
					while($r2=mysqli_fetch_array($res2))
					{
						//finding ob
						$crecash44=0;
						$sql8="select sum(cre)-sum(deb) from banktransaction where casdat<'".$_GET['dat']."' and bannameng='".$heaeng44."' and bracod='".$_GET['bracod']."'
						and acctypeng='".$r2[0]."'";
						$result8=mysqli_query($con,$sql8);
						$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash44=$r8[0];
						$headname[$k]=$heaeng44." ".$r2[0];
						$ob[$k]=$crecash44;
						$y=0;
						$totcr=0;
						$totdr=0;
						foreach($datarange as $date)
						{
							$d=$date->format("Y-m-d");
							$sql29="select sum(cre),sum(deb) from banktransaction where bracod='".$_GET['bracod']."' and casdat='".$d."' and bannameng='".$heaeng44."'
							and acctypeng='".$r2[0]."'";
							$res29=mysqli_query($con,$sql29);
							$othcre2=0;
							$othdeb2=0;
							$r29=mysqli_fetch_array($res29);
							if(!$r29[0]==null)
								$othcre2=$r29[0];
							if(!$r29[1]==null)
								$othdeb2=$r29[1];
							$datecrdr[$k][$y]=$othcre2;
							$totcr=$totcr+$datecrdr[$k][$y];
							$datecrdr[$k][$y+1]=$othdeb2;
							$totdr=$totdr+$datecrdr[$k][$y+1];
							$y=$y+2;
						}//END OF DATE FOR LOOP
						$cb[$k]=$ob[$k]+$totcr-$totdr;
						if(!($totcr==0) || !($totdr==0))
						$k++;
					}
				}
		}//End of Name while
	}//end of if

	///////////////////////////////18.Other Transaction///////////////////////////
	$head="Other transaction";
	$sql1="select heanameng from otherstransaction where bracod='".$_GET['bracod']."' group by heanameng";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{ 
			$heaeng44=$r1[0];
			//finding credit AND Debit On this Date wrt cash and contra
			$sql2="select selheanameng,subnameng,subnamkan,bracod from createothersubhead where 
				bracod='".$_GET['bracod']."' and selheanameng='".$r1[0]."'";
				$res2=mysqli_query($con,$sql2);
				$row2=mysqli_num_rows($res2);
				if($row2>0)
				{
					while($r2=mysqli_fetch_array($res2))
					{
						$othob=0;
						//finding credit AND Debit On this Date wrt cash and contra
						$sql8="select sum(cre)-sum(deb) from otherstransaction where casdat<'".$_GET['dat']."' and  bracod='".$_GET['bracod']."' and subnameng='".$r2[1]."' and heanameng='".$r1[0]."'";
						$result8=mysqli_query($con,$sql8);
						$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$othob=$r8[0];
						$headname[$k]=$heaeng44." ".$r2[1];
						$ob[$k]=$othob;
						$y=0;
						$totcre2=0;
						$totdr=0;
						$totcr=0;
						foreach($datarange as $date)
						{
							$d=$date->format("Y-m-d");
							$sql29="select sum(cre),sum(deb) from otherstransaction where bracod='".$_GET['bracod']."' and subnameng='".$r2[1]."'
							and casdat='".$d."' and heanameng='".$r1[0]."'";
							$res29=mysqli_query($con,$sql29);
							$r29=mysqli_fetch_array($res29);
							$othcre2=0;
							$othdeb2=0;
							if(!$r29[0]==null)
								$othcre2=$r29[0];
							if(!$r29[1]==null)
								$othdeb2=$r29[1];
							$datecrdr[$k][$y]=$othcre2;
							$totcr=$totcr+$datecrdr[$k][$y];
							$datecrdr[$k][$y+1]=$othdeb2;
							$totdr=$totdr+$datecrdr[$k][$y+1];
							$y=$y+2;
						}//END OF DATE FOR LOOP
						$cb[$k]=$ob[$k]+$totcr-$totdr;
						if(!($totcr==0) || !($totdr==0))
						$k++;
					}
				}
			
		}//End of Share Name while
	}//end of if
			
	////////////////////////////////////19.Income And Expanse///////////////////////////
	$head="Income And Expanse";
	$sql1="select heanameng from incomeexpense where bracod='".$_GET['bracod']."' group by heanameng";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  
			$heaeng55=$r1[0];
			$sql2="select heanameng,incexpsubnameng,incexpsubnamkan,bracod from incomeexpensesubhead where bracod='".$_GET['bracod']."' and heanameng='".$r1[0]."'";
				$res2=mysqli_query($con,$sql2);
				$row2=mysqli_num_rows($res2);
				if($row2>0)
				{
					while($r2=mysqli_fetch_array($res2))
					{
						//finding ob
						$crecash55=0;
						$sql8="select sum(incom)-sum(expence) from incomeexpense where casdat<'".$_GET['dat']."' and heanameng='".$r1[0]."' and subnameng='".$r2[1]."' and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
						$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash55=$r8[0];
						$headname[$k]=$r2[1];
						$ob[$k]=$crecash55;
						$y=0;
						$totinc=0;
						$totexp=0;
						foreach($datarange as $date)
						{
							$d=$date->format("Y-m-d");
							$sql31="select sum(incom),sum(expence) from incomeexpense where bracod='".$_GET['bracod']."' and casdat='".$d."' and heanameng='".$r1[0]."' and subnameng='".$r2[1]."'";
							$res31=mysqli_query($con,$sql31);
							$inccre7=0;
							$incdeb7=0;
							$r31=mysqli_fetch_array($res31);
							if(!$r31[0]==null)
								$inccre7=$r31[0];
							if(!$r31[1]==null)
								$incdeb7=$r31[1];
							$datecrdr[$k][$y]=$inccre7;
							$totinc=$totinc+$datecrdr[$k][$y];
							$datecrdr[$k][$y+1]=$incdeb7;
							$totexp=$totexp+$datecrdr[$k][$y+1];
							$y=$y+2;
						}//END OF DATE FOR LOOP
						$cb[$k]= $ob[$k]+$totinc-$totexp;
						if(!($totinc==0) || !($totexp==0))
						$k++;	
					}
				}				
		}//End of Name while
	}//end of if

	////////////////////////////////////20.Carrier-old Profit/loss////////////////////////////
	$head="carrier";
	$sql1="select headname,heakan from carrierprofitorloss where bracod='".$_GET['bracod']."' group by headname";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		while($r1=mysqli_fetch_array($res1))
		{  //SB Name While
			$careng=$r1[0];
			$carkan=$r1[1];
			//finding ob
			$prolosob=0;
			$sql8="select sum(credit)-sum(debit) from profitorloss_tran where casdat<'".$_GET['dat']."' and heanam='".$careng."' and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$prolosob=$r8[0];
			$headname[$k]=$careng;
			$ob[$k]=$prolosob;
			$y=0;
			$totpro=0;
			$totlos=0;
			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql5="select sum(credit),sum(debit) from profitorloss_tran where bracod='".$_GET['bracod']."' and casdat='".$d."' and heanam='".$careng."' ";
				$res5=mysqli_query($con,$sql5);
				$sbcre2=0;
				$sbdeb2=0;
				$r5=mysqli_fetch_array($res5);
				if(!$r5[0]==null)
					$sbcre2=$r5[0];
				if(!$r5[1]==null)
					$sbdeb2=$r5[1];
				$datecrdr[$k][$y]=$sbcre2;
				$totpro=$totpro+$datecrdr[$k][$y];
				$datecrdr[$k][$y+1]=$sbdeb2;
				$totlos=$totlos+$datecrdr[$k][$y+1];
				$y=$y+2;
			}//END OF DATE FOR LOOP
			$cb[$k]=$ob[$k]+$totpro-$totlos;
			if(!($totpro==0) || !($totlos==0))
			$k++;
		}//End of Name while
	}//end of if

	//Calculating 
	if($k>0)
		echo 1;
	else
		echo 2;
	echo "||";
	echo(json_encode($headname));	//1.Head name
	echo "||";
	echo(json_encode($ob));			//2.Old Balance(ob)
	echo "||";
	echo(json_encode($datecrdr));	//3.Date CR DR
	echo "||";
	echo(json_encode($cb));			//4.Current Balance
?>