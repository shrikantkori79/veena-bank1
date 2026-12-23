<?php

$_GET['frodat']=$_GET['dat1'];
$_GET['todat']=$_GET['dat2'];
include 'connection.php';
if($_GET['reptyp']==2)
{
	//Clearing profitloss table
	$sql="delete from profitloss";
	$result=mysqli_query($con,$sql);
}
mysqli_close($con);

include 'inv_profitlossreport_gen1.php';
mysqli_close($con);

include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

/* /////////////////////////Fetching OldBalance///////////////////////////////////
$cash=0;
$cashinhand=0;
//fetching the cash in hand(OPENING BALANCE) 
$sql6="select max(date) from cashinhand where bracod='".$_GET['bracod']."' 
and date<'".$_GET['dat']."'";
$result6=mysqli_query($con,$sql6);
$r6=mysqli_fetch_array($result6);
if(!$r6[0]==null)
{
	$sql7="select cash from cashinhand where bracod='".$_GET['bracod']."' 
	and date='".$r6[0]."'";
	$result7=mysqli_query($con,$sql7);
	$r7=mysqli_fetch_array($result7);
	$cash=$r7[0];
}
$sql33="select sum(credit),sum(debit) from openingbalance";
$result33=mysqli_query($con,$sql33);
$row33=mysqli_num_rows($result33);
$credit=0;
$debit=0;
if($result33)
{
	if($row33>0)
	{
		$r33=mysqli_fetch_array($result33);
	if(!$r33[0]==null)
		$credit=$r33[0];
	if(!$r33[1]==null)
		$debit=$r33[1];
	}
}
$cashinhand=($cash+$credit)-$debit; */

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
 
	// if($_GET['reptyp']==2)
	// {
	// 	//Clearing profitloss table
	// 	$sql="delete from profitloss";
	// 	$result=mysqli_query($con,$sql);
	// }

	//////////////////////////Share///////////////////////////////////////////////
	$sql1="select shanam from sharetran where bracod='".$_GET['bracod']."' group by shanam";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{  
			//Share Name While
			$shaeng=$r1[0];

			//fetching share Kannada Name
			$sql77="select shanamkan from mastershare where 
			bracod='".$_GET['bracod']."' and shanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0) $shakan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$shakan=$r77[0]; //share Kannada Name
			}
				
			//finding credit AND Debit On this Date wrt cash and contra
			/////////CREDIT//////////////
			$cre=1; //credit
			$shaob=0;
			$shacb=0;
			$crecash=0;
			$entcas=0;
			$entob=0;
			$sercas=0;
			$serob=0;
			$miscas=0;
			$misob=0;
			$sql8="select sum(entfee),sum(sercha),sum(mis)from sharetran where 
			debcre='".$cre."' and dat between '".$_GET['dat1']."' and '".$_GET['dat2']."' and
			shanam='".$r1[0]."' and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$entcas=$r8[0];
			if(!$r8[1]==null)
				$sercas=$r8[1];
			if(!$r8[2]==null)
				$miscas=$r8[2];
			
			//Share Old Balance
			$entob=$entcas;
			$serob=$sercas;
			$misob=$miscas;
						
			//Inserting Data into generalledger table
			/* $heanam=$shaeng." Enterence Fee";
			$heakan=$shakan." Enterence Fee"; */
			$heanam=$shaeng." ".$engnam[0];
			$heakan=$shakan." ".$kannam[0];
			$sql66="insert into profitloss(heanameng,heanamkan,credit,debit) 
			values('".$heanam."','".$heakan."','".$entob."',0)";
			$result66=mysqli_query($con,$sql66);
			if($result66)
				$x=1;
			
			/* $heanam=$shaeng." Service Charge";
			$heakan=$shakan." Service Charge"; */
			$heanam=$shaeng." ".$engnam[1];
			$heakan=$shakan." ".$kannam[1];
			$sql77="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heakan."','".$serob."',0)";
			$result77=mysqli_query($con,$sql77);
			if($result77)
				$x=1;

			/* $heanam=$shaeng." Misc";
			$heakan=$shakan." Misc"; */
			$heanam=$shaeng." ".$engnam[2];
			$heakan=$shakan." ".$kannam[2];
			$sql33="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heakan."','".$misob."',0)";
			$result33=mysqli_query($con,$sql33);
			if($result33) 
			$x=1;
		}//End of Share Name while

	}//end of if

	////////////////////////////////////SB ACCOUNT////////////////////////////
	$sql1="select typofsb from sbtra where bracod='".$_GET['bracod']."' group by typofsb";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{  
			//SB Name While
			$sbeng=$r1[0];
			//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where bracod='".$_GET['bracod']."' 
			and deptypeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$sbkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$sbkan=$r77[0]; //SB Kannada Name
			}
					
			//finding credit AND Debit On this Date wrt cash and contra
							
			$sql5="select sum(pasfee),sum(entfee),sum(mis) from depositsbnew where bracod='".$_GET['bracod']."'
			and  depdat between '".$_GET['dat1']."' and '".$_GET['dat2']."' and typofsb='".$r1[0]."' ";
			$res5=mysqli_query($con,$sql5);
			$row5=mysqli_num_rows($res5);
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
			//Inserting Data into generalledger table
			/* $heanam=$sbeng." Passbook Fee";
			$heanamkan=$sbkan." Passbook Fee"; */
			$heanam=$sbeng." ".$engnam[3];
			$heanamkan=$sbkan." ".$kannam[3];
			$sql66="insert into profitloss(heanameng,heanamkan,credit,debit) 
			values('".$heanam."','".$heanamkan."','".$sbpas."',0)";
			$result66=mysqli_query($con,$sql66);
			if($result66)
				$x=1;
			
			/* $heanam=$sbeng." Enterence Fee";
			$heanamkan=$sbkan." Enterence Fee"; */
			$heanam=$sbeng." ".$engnam[0];
			$heanamkan=$sbkan." ".$kannam[0];
			$sql77="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heanamkan."','".$sbent."',0)";
			$result77=mysqli_query($con,$sql77);
			if($result77)
				$x=1;

			/* $heanam=$sbeng." Misc";
			$heanamkan=$sbkan." Misc"; */
			$heanam=$sbeng." ".$engnam[2];
			$heanamkan=$sbkan." ".$kannam[2];
			$sql33="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heanamkan."','".$sbmis."',0)";
			$result33=mysqli_query($con,$sql33);
			if($result33)
				$x=1;
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}//end of if

	///////////////////////////SB Interest///////////////////////////////////////
	$sql1="select typofsb from sbinterest where bracod='".$_GET['bracod']."' group by typofsb";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{  
			//SB Name While
			$sbeng=$r1[0]." Interest";

			//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where bracod='".$_GET['bracod']."' 
			and deptypeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$sbkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$sbkan=$r77[0]." Interest"; //SB Kannada Name
			}
					
			//finding credit AND Debit On this Date wrt cash and contra
							
			$sql5="select sum(amo) from sbinterest where bracod='".$_GET['bracod']."'
			and  dat between '".$_GET['dat1']."' and '".$_GET['dat2']."' and typofsb='".$r1[0]."' ";
			$res5=mysqli_query($con,$sql5);
			$row5=mysqli_num_rows($res5);
			$sbint=0;
			if($row5>0)
			{
				$r5=mysqli_fetch_array($res5);
				if(!$r5[0]==null)
					$sbint=$r5[0];
			}
			
			//Inserting Data into generalledger table
			$sql66="insert into profitloss(heanameng,heanamkan,credit,debit) 
			values('".$sbeng."','".$sbkan."',0,'".$sbint."')";
			$result66=mysqli_query($con,$sql66);
			if($result66)
				$x=1;
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}//end of if

	////////////////////////////////////TERM DEPOSIT ACCOUNT////////////////////////////
	$sql1="select typofterm from deposittermnew where bracod='".$_GET['bracod']."' group by typofterm";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{  //SB Name While
			$tereng=$r1[0];
			//fetching kannada name of depotype 
			$sql4="select terdepnamkan from mastertermdeposite where 
			terdepnameng='".$r1[0]."' and bracod='".$_GET['bracod']."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4==1)
			{
				$r4=mysqli_fetch_array($result4);
				$terkan=$r4[0];
			}
			else if($row4==0)
				$terkan=0;
			
			//finding credit AND Debit On this Date wrt cash and contra
			$crecash2=0;
			$debcash2=0;
			$intamocas=0;
			$sbintamocas=0;
			$tdob=0;
			$miscob=0;
			$intob=0;
			$sbintob=0;
			////////////////////////CASH//////////////////////
			$sql8="select sum(misamo),sum(witintamo) 
			,sum(sbintamo) from deposittermnew where bracod='".$_GET['bracod']."' 
				and witdat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
				and typofterm='".$r1[0]."' ";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[1]==null)
				$intamocas=$r8[1];
			if(!$r8[2]==null)
				$sbintamocas=$r8[2];
			
			$misob=0;
			$sql9="select sum(traamo) from mistransaction where bracod='".$_GET['bracod']."' and
			casdat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
			and typofterm='".$r1[0]."'";
				$res9=mysqli_query($con,$sql9);
			$row9=mysqli_num_rows($res9);
			$misamo=0;
			if($row9>0)
			{
				$r9=mysqli_fetch_array($res9);
				if(!$r9[0]==null)
					$misob=$r9[0];
			}
			
			//Term Old Balance
			$intob=$intamocas;
			$sbintob=$sbintamocas;
						
			//Inserting Data into profitloss table;

			//MIS
			/* $heanam=$tereng." MIS";
			$heanamkan=$terkan." MIS"; */
			$heanam=$tereng." ".$engnam[4];
			$heanamkan=$terkan." ".$kannam[4];
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heanamkan."',0,'".$misob."')";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;

			//Interest Amount 
			/* 	$heanam=$tereng." Interest Amount";
			$heanamkan=$terkan." Interest Amount"; */
			$heanam=$tereng." ".$engnam[6];
			$heanamkan=$terkan." ".$kannam[6];
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heanamkan."',0,'".$intob."')";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;
			
			//SB Interest AMount
			/* $heanam=$tereng." SB Interest Amount";
			$heanamkan=$terkan." SB Interest Amount"; */
				$heanam=$tereng." ".$engnam[7];
			$heanamkan=$terkan." ".$kannam[7];
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heanamkan."',0,'".$sbintob."')";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}//end of if	
				
	////////////////////////////////////Fixed DEPOSIT ACCOUNT////////////////////////////
	$sql1="select typoffd from depositfdnew where bracod='".$_GET['bracod']."'group by typoffd";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{ 
			//SB Name While
			$fdeng=$r1[0];
			//fetching kannada name of depotype 
			$sql4="select fixdepnamkan from masterfd where 
			fixdepnameng='".$r1[0]."' and bracod='".$_GET['bracod']."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4==1)
			{
				$r4=mysqli_fetch_array($result4);
				$fdkan=$r4[0];
			}
			else if($row4==0)
				$fdkan=0;
			
			//finding credit AND Debit On this Date wrt cash and contra
			$crecash3=0;
			$fdob=0;
			$fdintob=0;
			$fdsbint=0;
			$debcash3=0;
			$intamocas3=0;
			$sbintamocas3=0;
			////////////////////////CASH//////////////////////
			$sql8="select sum(witintamo),sum(sbintamo) from 
			depositfdnew where witdat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
			and typoffd='".$r1[0]."' and bracod='".$_GET['bracod']."' ";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$intamocas3=$r8[0];
			if(!$r8[1]==null)
				$sbintamocas3=$r8[1];
			
			$provob=0;
			$sql9="select intamo from fdprovision where bracod='".$_GET['bracod']."' and
			prodat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
			and typoffd='".$r1[0]."'";
				$res9=mysqli_query($con,$sql9);
			$row9=mysqli_num_rows($res9);
			$fdprovamo=0;
			if($row9>0)
			{
				while($r9=mysqli_fetch_array($res9))
				{
					/* if(!$r9[0]==null)
					$provob=$r9[0]; */
					$provob=$provob+$r9[0];
				}
			}
			
			//FD Old Balance
			$fdintcr=0;
			$fdintdr=0;
			if($intamocas3>=0)
				$fdintdr=$intamocas3;
			else
				$fdintcr=$intamocas3-$intamocas3*2;
			$fdsbintob=$sbintamocas3;
			$fdprovamo=$provob;
				
			//Inserting Data into generalledger table

			//SB Interest AMount
			/* $heanam=$fdeng." SB Interest Amount";
			$heanamkan=$fdkan." SB Interest Amount"; */
			$heanam=$fdeng." ".$engnam[7];
			$heanamkan=$fdkan." ".$kannam[7];
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heanamkan."',0,'".$fdsbintob."')";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;

			//Interest Amount 
			/* $heanam=$fdeng." Interest Amount";
			$heanamkan=$fdkan." Interest Amount"; */
			$heanam=$fdeng." ".$engnam[6];
			$heanamkan=$fdkan." ".$kannam[6];
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heanamkan."','".$fdintcr."','".$fdintdr."')";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;
			
			//FD provision
			/* $heanam=$fdeng." Provision";
			$heanamkan=$fdkan." Provision"; */
			$heanam=$fdeng." ".$engnam[5];
			$heanamkan=$fdkan." ".$kannam[5];
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heanamkan."',0,'".$fdprovamo."')";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}//end of if	

	///////////////////////////////PIGMY//////////////////////////////////////////////
	////////3.Pigmy Close
	 $sql1="select typofpig from depositpigmynew where bracod='".$_GET['bracod']."'
	 group by typofpig";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{ 
			$pigeng7=$r1[0];
			//fetching Pigmy Kannada Name
			$sql77="select pigdepkan from masterpigmy where 
			bracod='".$_GET['bracod']."' and pigdepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$pigkan7=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$pigkan7=$r77[0]; //pigmy Kannada Name
			}

			$pigob3=0;
			$pigintob=0;
			$pigmisob=0;
			$cloamocas99=0;
			$intamocas99=0;
			$comamocas99=0;
			$misccas99=0;
			$sql44="select sum(comamo),sum(intamo),sum(misc) from depositpigmynew where 
			typofpig='".$r1[0]."' and clodat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
			and 
			bracod='".$_GET['bracod']."'";
			$result44=mysqli_query($con,$sql44); 
			$row11=mysqli_num_rows($result44);
			$r44=mysqli_fetch_array($result44);
			if(!$r44[0]==null)
				$cloamocas99=$r44[0];
			if(!$r44[1]==null)
				$intamocas99=$r44[1];
			if(!$r44[2]==null)
				$misccas99=$r44[2];
			
			//FD Old Balance
			$pigob3=$cloamocas99;
			$pigintob=$intamocas99;
			$pigmisob=$misccas99;
						
							
			/* $pigeng1=$pigeng7." Commission Amount";
			$pigeng1kan=$pigkan7." Commission Amount"; */
			$pigeng1=$pigeng7." ".$engnam[9];
			$pigeng1kan=$pigkan7." ".$kannam[9]; 
			//Inserting Data into generalledger table
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit) 
			values('".$pigeng1."','".$pigeng1kan."','".$pigob3."',0)";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;
			
			/* $pigeng1=$pigeng7."  Interest Amount";
			$pigeng1kan=$pigkan7."  Interest Amount"; */
			$pigeng1=$pigeng7." ".$engnam[6];
			$pigeng1kan=$pigkan7." ".$kannam[6]; 
			//Inserting Data into generalledger table
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$pigeng1."','".$pigeng1kan."',0,'".$pigintob."')";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;
			
			/* $pigeng1=$pigeng7." Misc";
			$pigeng1kan=$pigkan7." Misc"; */
			$pigeng1=$pigeng7." ".$engnam[2];
			$pigeng1kan=$pigkan7." ".$kannam[2]; 
			//Inserting Data into generalledger table
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit) 
			values('".$pigeng1."','".$pigeng1kan."','".$pigmisob."',0)";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;		
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}//end of if
				
	//4.Pigmy Agent Commission
	$sql1="select typofpig from pigmyagentcommision where bracod='".$_GET['bracod']."'
	 group by typofpig";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{  
			$pigeng6=$r1[0];
			//fetching Pigmy Kannada Name
				$sql77="select pigdepkan from masterpigmy where 
				bracod='".$_GET['bracod']."' and pigdepeng='".$r1[0]."'";
				$result77=mysqli_query($con,$sql77);
				$row77=mysqli_num_rows($result77);
				if($row77==0)
					$pigkan6=0;
				else if($row77==1)
				{
					$r77=mysqli_fetch_array($result77);
					$pigkan6=$r77[0]; //pigmy Kannada Name
				}
			
					//finding credit AND Debit On this Date wrt cash and contra
							$comcrecash6=0;
							$pigob4=0;
							$sql8="select sum(comamo) from pigmyagentcommision
							where tradat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
							and typofpig='".$r1[0]."'
							and bracod='".$_GET['bracod']."' ";
							$result8=mysqli_query($con,$sql8);
								$r8=mysqli_fetch_array($result8);
							if(!$r8[0]==null)
								$comcrecash6=$r8[0];
							//pigmy Old Balance
							$pigob4=$comcrecash6;
						
						/* $pigeng1=$pigeng6." Agent Commission ";
						$pigeng1kan=$pigkan6." Agent Commission "; */
						$pigeng1=$pigeng6." ".$engnam[10];
						$pigeng1kan=$pigkan6." ".$kannam[10]; 
						//Inserting Data into generalledger table
						$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
						values('".$pigeng1."','".$pigeng1kan."',0,'".$pigob4."')";
						$result55=mysqli_query($con,$sql55);
						if($result55)
							$x=1;
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}//end of if

	////////////////////////////RD////////////////////////////////////////
	//2.RD Agent Commission
	$sql1="select typofrd from rdagentcommision where bracod='".$_GET['bracod']."'
	group by typofrd";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{  //RD Name While
			$rdeng8=$r1[0];	
				//fetching rd Kannada Name
				$sql77="select rddepkan from masterrd where 
				bracod='".$_GET['bracod']."' and rddepeng='".$r1[0]."'";
				$result77=mysqli_query($con,$sql77);
				$row77=mysqli_num_rows($result77);
				if($row77==0)
					$rdkan8=0;
				else if($row77==1)
				{
					$r77=mysqli_fetch_array($result77);
					$rdkan8=$r77[0]; //rd Kannada Name
				}
					//finding credit AND Debit On this Date wrt cash and contra
							$comcrecash8=0;
							$rdob2=0;
							$sql8="select sum(comamo) from rdagentcommision
							where tradat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
							and typofrd='".$r1[0]."' and 
							bracod='".$_GET['bracod']."'";
							$result8=mysqli_query($con,$sql8);
								$r8=mysqli_fetch_array($result8);
							if(!$r8[0]==null)
								$comcrecash8=$r8[0];
							
							$rdob2=$comcrecash8;
		
						/* $rdeng9=$rdeng8." Agent Commission";
						$rdeng9kan=$rdkan8." Agent Commission"; */
						$rdeng9=$rdeng8." ".$engnam[10];
						$rdeng9kan=$rdkan8." ".$kannam[10];
						//Inserting Data into generalledger table
						$sql55="insert into profitloss(heanameng,heanamkan,credit,debit) 
						values('".$rdeng9."','".$rdeng9kan."',0,'".$rdob2."')";
						$result55=mysqli_query($con,$sql55);
						if($result55)
							$x=1;
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}//end of if

	//3.RD close
	$sql1="select typofrd from depositrdnew where bracod='".$_GET['bracod']."'
	 group by typofrd";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{  
			//RD Agent no While
			$rdeng7=$r1[0];
			//fetching rd Kannada Name
			$sql77="select rddepkan from masterrd where 
			bracod='".$_GET['bracod']."' and rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan7=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan7=$r77[0]; //rd Kannada Name
			}
				$cloamocas9=0;
				$intamocas9=0;
				$misccas9=0;
				$rdcloob=0;
				$rdintob=0;
				$rdmisob=0;				
			$sql44="select sum(comamo),sum(intamo),sum(misc) from depositrdnew where 
			clodat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
			and typofrd='".$r1[0]."' ";
			$result44=mysqli_query($con,$sql44); 
			$row1=mysqli_num_rows($result44);
			$r44=mysqli_fetch_array($result44);
			if(!$r44[0]==null)
				$cloamocas9=$r44[0];
			if(!$r44[1]==null)
				$intamocas9=$r44[1];
			if(!$r44[2]==null)
				$misccas9=$r44[2];		
			$rdcloob=$cloamocas9;
			$rdintob=$intamocas9;
			$rdmisob=$misccas9;
		
			/* $rdeng1=$rdeng7." Commission Amount";
			$rdeng1kan=$rdkan7." Commission Amount"; */
			/* $rdeng1=$rdeng7." ".$engnam[9];
			$rdeng1kan=$rdkan7." ".$kannam[9];
			//Inserting Data into profitloss table
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit) 
			values('".$rdeng1."','".$rdeng1kan."','".$rdcloob."',0)";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1; */

			/* $rdeng1=$rdeng7." Interest Amount";
			$rdeng1kan=$rdkan7." Interest Amount"; */
			$rdeng1=$rdeng7." ".$engnam[6];
			$rdeng1kan=$rdkan7." ".$kannam[6];
			//Inserting Data into profitloss table					
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$rdeng1."','".$rdeng1kan."',0,'".$rdintob."')";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;

			/* $rdeng1=$rdeng7. " Miscellaneous";
			$rdeng1kan=$rdkan7. " Miscellaneous"; */
			$rdeng1=$rdeng7." ".$engnam[2];
			$rdeng1kan=$rdkan7." ".$kannam[2];
			//Inserting Data into profitloss table
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$rdeng1."','".$rdeng1kan."',0,'".$rdmisob."')";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;			
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}//end of if
					
	/////////////////////Installment Loan////////////////////////
	$sql1="select typofloa from instalment_loan_tran where bracod='".$_GET['bracod']."'
	group by typofloa";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{
			$loaeng11=$r1[0];
			//fetching kannada name of depotype 
			$typofloa=1;
			$sql4="select loanamkan from loanmaster where loanameng='".$r1[0]."' 
			and bracod='".$_GET['bracod']."' and typofloa='".$typofloa."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4==1)
			{
				$r4=mysqli_fetch_array($result4);
				$loakan11=$r4[0];
			}
			else if($row4==0)
				$loakan11=0;
			
			//finding credit AND Debit On this Date wrt cash and contra
			$crecash11=0;
			$debcash11=0;
			$intcas11=0;
			$panintcas11=0;
			$miscas11=0;
			$insob=0;
			$insintob=0;
			$inspanob=0;
			$insmisob=0;
			$sql8="select sum(intpaid),sum(panintpaid),sum(misc) from 
			instalment_loan_tran where 
			casdat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
			and typofloa='".$r1[0]."' and
			bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$intcas11=$r8[0];
			if(!$r8[1]==null)
				$panintcas11=$r8[1];
			if(!$r8[2]==null)
				$miscas11=$r8[2];
			//Calculating Old balance
			$insintob=$intcas11;
			$inspanob=$panintcas11;
			$insmisob=$miscas11;
		
			//Inserting Data into profitloss table
			/* $heanam=$loaeng11." Interest Amount";
			$heanamkan=$loakan11." Interest Amount"; */
			$heanam=$loaeng11." ".$engnam[6];
			$heanamkan=$loakan11." ".$kannam[6];
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heanamkan."','".$insintob."',0)";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;
							
			//Inserting Data into profitloss table
			/* $heanam=$loaeng11." Panel Interest Amount";
			$heanamkan=$loakan11." Panel Interest Amount"; */
			$heanam=$loaeng11." ".$engnam[8];
			$heanamkan=$loakan11." ".$kannam[8];
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heanamkan."','".$inspanob."',0)";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;
		
			//Inserting Data into profitloss table
			/* $heanam=$loaeng11." Miscellaneous";
			$heanamkan=$loakan11." Miscellaneous"; */
			$heanam=$loaeng11." ".$engnam[2];
			$heanamkan=$loakan11." ".$kannam[2];
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heanamkan."','".$insmisob."',0)";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;
			else 
			{
				$error=mysqli_error($con);
				echo $error;
			}
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}//end of if
					
	/////////////////////Non-Installment Loan////////////////////////
	$sql1="select typofloa from noninstalment_loan_tran where bracod='".$_GET['bracod']."'
	group by typofloa";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{
			$loaeng11=$r1[0];
			//fetching kannada name of depotype 
			$typofloa=2;
			$sql4="select loanamkan from loanmaster where loanameng='".$r1[0]."' 
			and bracod='".$_GET['bracod']."' and typofloa='".$typofloa."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4==1)
			{
				$r4=mysqli_fetch_array($result4);
				$loakan11=$r4[0];
			}
			else if($row4==0)
				$loakan11=0;
			
			//finding credit AND Debit On this Date wrt cash and contra
			$crecash12=0;
			$debcash12=0;
			$intcas12=0;
			$panintcas12=0;
			$miscas12=0;
			$noninsob=0;
			$noninsintob=0;
			$noninspanob=0;
			$noninsmisob=0;
			$sql8="select sum(intpaid),sum(panintpaid),sum(misc) from 
			noninstalment_loan_tran where 
			casdat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
			and typofloa='".$r1[0]."' and
			bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$intcas12=$r8[0];
			if(!$r8[1]==null)
				$panintcas12=$r8[1];
			if(!$r8[2]==null)
				$miscas12=$r8[2];
			//Calculating Old balance
			$noninsintob=$intcas12;
			$noninspanob=$panintcas12;
			$noninsmisob=$miscas12;
			
			//Inserting Data into profitloss table
			/* $heanam=$loaeng11." Interest Amount";
			$heanamkan=$loakan11." Interest Amount"; */
			$heanam=$loaeng11." ".$engnam[6];
			$heanamkan=$loakan11." ".$kannam[6];
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit) 
			values('".$heanam."','".$heanamkan."','".$noninsintob."',0)";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;
			
			//Inserting Data into profitloss table
			/* $heanam=$loaeng11." Panel Interest Amount";
			$heanamkan=$loakan11." Panel Interest Amount"; */
			$heanam=$loaeng11." ".$engnam[8];
			$heanamkan=$loakan11." ".$kannam[8];
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit) 
			values('".$heanam."','".$heanamkan."','".$noninspanob."',0)";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;
		
			//Inserting Data into profitloss table
			/* $heanam=$loaeng11." Miscellaneous";
			$heanamkan=$loakan11." Miscellaneous"; */
			$heanam=$loaeng11." ".$engnam[2];
			$heanamkan=$loakan11." ".$kannam[2];
			$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
			values('".$heanam."','".$heanamkan."','".$noninsmisob."',0)";
			$result55=mysqli_query($con,$sql55);
			if($result55)
				$x=1;
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}//end of if

	/////////////////////Deposit Loan////////////////////////
	$sql1="select typofloa from deposit_loan_tran where bracod='".$_GET['bracod']."'
	group by typofloa";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{
			$loaeng11=$r1[0]." Loan";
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
				else if($row4==0)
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
				else if($row4==0)
					$kan=0;
			}
			else if($r12[0]==3)  //PD
			{
				$sql77="select pigdepkan from masterpigmy where  pigdepeng='".$r1[0]."'";
				$result77=mysqli_query($con,$sql77);
				$row77=mysqli_num_rows($result77);
				if($row77==0)
					$kan=0;
				else if($row77>0)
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
				if($row77==0)
					$kan=0;
				else if($row77>0)
				{
					$r77=mysqli_fetch_array($result77);
					$kan=$r77[0]; //RD Kannada Name
				}
			}
			$kan=$kan." ಸಾಲ";
			////////////////end of kannada////////////////////////////
			//finding credit AND Debit On this Date wrt cash and contra
							$crecash13=0;
							$debcash13=0;
							$intcas13=0;
							$panintcas13=0;
							$miscas13=0;
							$depob=0;
							$depintob=0;
							$deppanob=0;
							$depmisob=0;
							$sql8="select sum(intpaid),sum(panintpaid),sum(misc) from
							deposit_loan_tran where 
							casdat between '".$_GET['dat1']."' and '".$_GET['dat2']."'
							and typofloa='".$r1[0]."' and
							bracod='".$_GET['bracod']."'";
							$result8=mysqli_query($con,$sql8);
								$r8=mysqli_fetch_array($result8);
							if(!$r8[0]==null)
								$intcas13=$r8[0];
							if(!$r8[1]==null)
								$panintcas13=$r8[1];
							if(!$r8[2]==null)
								$miscas13=$r8[2];
						//Calculating Old balance
						$depintob=$intcas13;
						$deppanob=$panintcas13;
						$depmisob=$miscas13;
						
						//Inserting Data into profitloss table
						//$heanam=$loaeng11." Loan Interest Amount";
						$heanam=$loaeng11." ".$engnam[6];
						$heanamkan=$kan." ".$kannam[6];
						$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
						values('".$heanam."','".$heanamkan."','".$depintob."',0)";
						$result55=mysqli_query($con,$sql55);
						if($result55)
							$x=1;
						
						//Inserting Data into profitloss table
						//$heanam=$loaeng11." Loan Panel Interest Amount";
						$heanam=$loaeng11." ".$engnam[8];
						$heanamkan=$kan." ".$kannam[8];
						$sql55="insert into profitloss(heanameng,heanamkan,credit,debit) 
						values('".$heanam."','".$heanamkan."','".$deppanob."',0)";
						$result55=mysqli_query($con,$sql55);
						if($result55)
							$x=1;
					
						//Inserting Data into profitloss table
						//$heanam=$loaeng11." Loan Miscellaneous";
						$heanam=$loaeng11." ".$engnam[2];
						$heanamkan=$kan." ".$kannam[2];
						$sql55="insert into profitloss(heanameng,heanamkan,credit,debit) 
						values('".$heanam."','".$heanamkan."','".$depmisob."',0)";
						$result55=mysqli_query($con,$sql55);
						if($result55)
							$x=1;
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}//end of if

	//////////////////////Other Transaction///////////////////////////
				
	//////////////////////Income And Expanse///////////////////////////
	$sql1="select * from incomeexpensehead where bracod='".$_GET['bracod']."'";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{ 
			$heaeng44=$r1[0];
			$sql2="select * from incomeexpensesubhead where bracod='".$_GET['bracod']."' and heanameng='".$r1[0]."'";
			$res2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($res2);
			if($row2>0)
			{
				while($r2=mysqli_fetch_array($res2))
				{
					//finding credit AND Debit On this Date wrt cash and contra
					$crecash55=0;
					$debcash55=0;
					$sql8="select sum(incom),sum(expence) from incomeexpense where casdat
					between '".$_GET['dat1']."' and '".$_GET['dat2']."' and heanameng='".$r1[0]."' and  
					subnameng='".$r2[1]."' and bracod='".$_GET['bracod']."'";
					$result8=mysqli_query($con,$sql8);
					$r8=mysqli_fetch_array($result8);
					if(!$r8[0]==null)
						$crecash55=$r8[0];
					if(!$r8[1]==null)
						$debcash55=$r8[1];						
							
					$sql55="insert into profitloss(heanameng,heanamkan,credit,debit)
						values('".$r2[1]."','".$r2[2]."','".$crecash55."','".$debcash55."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}//End of Share Name while
			}
		}
		if($x==0)
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}//end of if
	
	///////////////////////Opening Balance (Cash in Hand)/////////////////////
	//include 'proloscashinhand.php';
	// $_GET['frodat']=$_GET['dat1'];
	// $_GET['todat']=$_GET['dat2'];
	// include 'inv_profitlossreport_gen1.php';
	//mysqli_close($con);

	include 'connection.php';
	$sql="select * from profitloss where (credit<>0 or debit<>0)";
	$result=mysqli_query($con,$sql);
	$row=mysqli_num_rows($result);
	if($row>0)
		echo "inserted";
	else if($row==0)
		echo 0;
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}
	
    echo "||";	
mysqli_close($con);
?>