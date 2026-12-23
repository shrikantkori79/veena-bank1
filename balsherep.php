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

//Clearing Maincashbook table
$sql="delete from balancesheet";
$result=mysqli_query($con,$sql);

//////////////////////////Share///////////////////////////////////////////////
$ide="Member Share";
//Fetching Head Name
$sql11="select heanameng,heanamkan from masterhead where idno='1'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);
$head=$res11[0];
$headkan=$res11[1];

$sql1="select shanam from sharetran where bracod='".$_GET['bracod']."' group by shanam";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //Share Name While
		$shaeng=$r1[0];
		//fetching share Kannada Name
			$sql77="select shanamkan from mastershare where 
			 shanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$shakan=0;
			else
			{
				$r77=mysqli_fetch_array($result77);
				$shakan=$r77[0]; //share Kannada Name
			}
				
						//finding credit AND Debit On this Date wrt cash and contra
						/////////CREDIT//////////////
						$cre=1; //credit
						$crecash=0;
						$shaob=0;
						$sql8="select sum(facval*numofsha) from sharetran where 
						debcre='".$cre."' and dat<='".$_GET['dat']."' and
						shanam='".$r1[0]."' and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash=$r8[0];
						
						///////////////DEBIT/////////////////////
						$deb=2; //debit
						$debcash=0;
						$sql10="select sum(facval*numofsha) from sharetran where 
						debcre='".$deb."' and dat<='".$_GET['dat']."' and shanam='".$r1[0]."'
						and bracod='".$_GET['bracod']."'";
						$result10=mysqli_query($con,$sql10);
							$r10=mysqli_fetch_array($result10);
							if(!$r10[0]==null)
							$debcash=$r10[0];
						$shaob=$crecash-$debcash;
	
			//Inserting Data into generalledger table
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$head."','".$shaeng."','".$shakan."','".$shaob."','".$ide."','".$headkan."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;	
	}//End of Share Name while
if($x==1)
	echo "inserted";
else
{
	$error=mysqli_error($con);
	echo $error;
}
echo "||";
}//end of if

////////////////////////////////////SB ACCOUNT////////////////////////////
$ide="Member Deposit";
//Fetching Head Name
$sql11="select heanameng,heanamkan from masterhead where idno='2'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);
$head=$res11[0];
$headkan=$res11[1];

 $sql1="select typofsb from sbtra where bracod='".$_GET['bracod']."' group by typofsb";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sbeng=$r1[0];
		//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where deptypeng='".$r1[0]."'";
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
						$cash=1; //cash
						$crecash1=0;
						$debcash1=0;
						$sbob=0;
						$sql8="select sum(credit),sum(debit) from sbtra where 
						dat<='".$_GET['dat']."' and typofsb='".$r1[0]."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash1=$r8[0];
						if(!$r8[1]==null)
							$debcash1=$r8[1];
						
						//Share Old Balance
						$sbob=$crecash1-$debcash1;
	//Inserting Data into generalledger table
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$head."','".$sbeng."','".$sbkan."','".$sbob."','".$ide."','".$headkan."')";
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

////////////////////////////////////TERM DEPOSIT ACCOUNT////////////////////////////
$sql1="select typofterm from deposittermnew where bracod='".$_GET['bracod']."'
 group by typofterm";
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
		terdepnameng='".$r1[0]."'";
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
						$tdob=0;
						////////////////////////CASH//////////////////////
						////////////////////////CASH//////////////////////
						$sql8="select sum(depamo) from deposittermnew where 
						bracod='".$_GET['bracod']."' and casdat<='".$_GET['dat']."' and typofterm='".$r1[0]."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash2=$r8[0];
						
						$sql8="select sum(witamo) from deposittermnew where 
						bracod='".$_GET['bracod']."' and  witdat<='".$_GET['dat']."' and typofterm='".$r1[0]."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcash2=$r8[0];
						
						$misob=0;
						/* $sql9="select sum(traamo) from mistransaction where bracod='".$_GET['bracod']."' and
						casdat<='".$_GET['dat']."' and typofterm='".$r1[0]."'";
						 $res9=mysqli_query($con,$sql9);
						$row9=mysqli_num_rows($res9);
						$misamo=0;
						if($row9>0)
						{
							$r9=mysqli_fetch_array($res9);
							if(!$r9[0]==null)
								$misob=$r9[0];
						} */
						
						//Term Old Balance
						$tdob=$crecash2-$debcash2;
						
					//Inserting Data into maincashbook table
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$head."','".$tereng."','".$terkan."','".$tdob."','".$ide."','".$headkan."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	
					//MIS
					/* $heanam=$tereng." MIS";
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob) 
					values('".$head."','".$heanam."','".$heanam."','".$misob."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1; */					
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo $error;
}
}//end of if
				
////////////////////////////////////Fixed DEPOSIT ACCOUNT////////////////////////////
$sql1="select typoffd from depositfdnew where bracod='".$_GET['bracod']."' group by typoffd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$fdeng=$r1[0];
		//fetching kannada name of depotype 
		$sql4="select fixdepnamkan from masterfd where 
		fixdepnameng='".$r1[0]."' ";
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
/* $debcash2=0;
$sql8="select sum(witamo) from depositfdnew where 
						bracod='".$_GET['bracod']."' and  witdat<='".$_GET['dat']."' and typoffd='".$fdeng."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcash2=$r8[0]; */
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
						$fdob=0;
						$witdat="1986-01-01";
/* $sql="select casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,traby,offer,extintper,depamo,matdat,intper
,matamo,typoffd,opevounum,clovounum,opechenum,clochenum,witdat,witamo,wittraby,witintper,witintamo,witusenam,creusenam,
sbintamo,nar,proamo,bracod,deptyp,joi from depositfdnew where bracod='".$_GET['bracod']."'
and typoffd='".$fdeng."' and casdat<='".$_GET['dat']."' "; */

$sql="select casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,traby,offer,extintper,depamo,matdat,intper
,matamo,typoffd,opevounum,clovounum,opechenum,clochenum,witdat,witamo,wittraby,witintper,witintamo,witusenam,creusenam,
sbintamo,nar,proamo,bracod,deptyp,joi from depositfdnew where bracod='".$_GET['bracod']."'
and typoffd='".$fdeng."' and (witdat='".$witdat."' or witdat>'".$_GET['dat']."') and 
casdat<='".$_GET['dat']."'";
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
			and bracod='".$r[31]."' and prodat<='".$_GET['dat']."'";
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
			$pro=($proamo+$interest);
			/* $sqlt="INSERT INTO `fdinterestreport`(`accnum`, `cernum`, `proamo`, 
			`intamo`, `oldamo`, `bracod`) VALUES ('".$r[2]."','".$r[3]."','".$pro."',
			0,0,0)";
			mysqli_query($con,$sqlt); */
	}
}	
						//$fdob=$proamt-$debcash2;
						$fdob=$proamt;
			
					//Inserting Data into generalledger table
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan) 
					values('".$head."','".$fdeng."','".$fdkan."','".$fdob."','".$ide."','".$headkan."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;	

						//FD provision
					/* $heanam=$fdeng." FD Provision";
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob)
					values('".$head."','".$heanam."','".$heanam."','".$fdintob."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1; */
					
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo $error;
}
}//end of if
	
///////////////////////////////PIGMY//////////////////////////////////////////////
//1.Pigmy 
$sql1="select pigdepeng,pigdepkan from masterpigmy group by pigdepeng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //PIGMY Name While
		$pigeng=$r1[0];
		$pigkan=$r1[1]; //pigmy Kannada Name
	
					$sql45="select agenum from createpigmyagent where pigdep='".$pigeng."' and
						bracod='".$_GET['bracod']."'";
					$result45=mysqli_query($con,$sql45);
					while($rec45=mysqli_fetch_array($result45))
					{
						//echo $rec[0]."||";
						//Pigmy Agent Posting
						$pigcreamo=0;
						$pigdebamo=0;
						$crecash4=0;
						$debcash4=0;
						$sql8="select sum(credit),sum(debit) from pigmyagentposting
						where tradat<='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
						bracod='".$_GET['bracod']."' and agenum='".$rec45[0]."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash4=$r8[0];
						if(!$r8[1]==null)
							$debcash4=$r8[1];
						
						//Pigmy Account Posting
						$pigob2=0;
						$crecash5=0;
						$debcash5=0;
						$sql8="select sum(credit),sum(debit) from pigmyaccountposting
						where tradat<='".$_GET['dat']."' and typofpig='".$r1[0]."' and agenum='".$rec45[0]."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash5=$r8[0];
						if(!$r8[1]==null)
							$debcash5=$r8[1];
						
						//Pigmy Close
						$cloamocas99=0;
						$sql44="select sum(cloamo) from depositpigmynew where 
						typofpig='".$r1[0]."' and clodat<='".$_GET['dat']."' and agenum='".$rec45[0]."' and 
						bracod='".$_GET['bracod']."'";
						$result44=mysqli_query($con,$sql44); 
						$row11=mysqli_num_rows($result44);
						$r44=mysqli_fetch_array($result44);
						if(!$r44[0]==null)
							$cloamocas99=$r44[0];
						
						//Calculating Pigmy balance
						$pigcreamo=$crecash4+$crecash5;
						$pigdebamo=$debcash4+$debcash5+$cloamocas99;
						$pigob2=$pigcreamo-$pigdebamo;
	
						/* $pigeng1=$pigeng." Agent Posting";
						$pigkan1=$pigkan." Agent Posting"; */
						/* $pigeng1=$pigeng." ".$engnam[12];
						$pigkan1=$pigkan." ".$kannam[12]; */
						$pigeng1=$pigeng;
						$pigkan1=$pigkan;
						//Inserting Data into generalledger table
						$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
						values('".$head."','".($pigeng1." Agent".$rec45[0])."','".($pigkan1." ಏಜೆಂಟ್".$rec45[0])."','".$pigob2."','".$ide."',
						'".$headkan."')";
						$result55=mysqli_query($con,$sql55);
						if($result55)
							$x=1;
					}
					
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo $error;
}
}//end of if

//////2.Pigmy Account Posting
$sql1="select typofpig from pigmyaccountposting where bracod='".$_GET['bracod']."'
group by typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  
		$pigeng=$r1[0];
		//fetching Pigmy Kannada Name
			$sql77="select pigdepkan from masterpigmy where  pigdepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$pigkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$pigkan=$r77[0]; //pigmy Kannada Name
			}
			
				//finding credit AND Debit On this Date wrt cash and contra
						$pigob2=0;
						$crecash5=0;
						$debcash5=0;
						$sql8="select sum(credit),sum(debit) from pigmyaccountposting
						where tradat<='".$_GET['dat']."' and typofpig='".$r1[0]."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash5=$r8[0];
						if(!$r8[1]==null)
							$debcash5=$r8[1];
						
						//Calculating Pig Account Posting old balance
						$pigob2=$crecash5-$debcash5;
	
					/* $pigeng1=$pigeng." Account Posting";
					$pigkan1=$pigkan." Account Posting"; */
					$pigeng1=$pigeng." ".$engnam[11];
					$pigkan1=$pigkan." ".$kannam[11];
					//Inserting Data into generalledger table
					/* $sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan) 
					values('".$head."','".$pigeng1."','".$pigkan1."','".$pigob2."','".$ide."',
					'".$headkan."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;	 */
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo $error;
}
}//end of if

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
			$sql77="select pigdepkan from masterpigmy where  pigdepeng='".$r1[0]."'";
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
				$cloamocas99=0;
		$sql44="select sum(cloamo) from depositpigmynew where 
		typofpig='".$r1[0]."' and clodat<='".$_GET['dat']."' and 
		bracod='".$_GET['bracod']."'";
		$result44=mysqli_query($con,$sql44); 
		$row11=mysqli_num_rows($result44);
		$r44=mysqli_fetch_array($result44);
		if(!$r44[0]==null)
			$cloamocas99=$r44[0];
		
						//FD Old Balance
						$pigob3=$cloamocas99;
						
					/* $pigeng1=$pigeng7." Close Amount";
					$pigkan1=$pigkan7." Close Amount"; */
					$pigeng1=$pigeng7." ".$engnam[13];
					$pigkan1=$pigkan7." ".$kannam[13];
					//Inserting Data into generalledger table
					/* $sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$head."','".$pigeng1."','".$pigkan1."','".$pigob3."','".$ide."',
					'".$headkan."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;	 */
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
		$pigeng6="Pigmy ".$r1[0];
		//fetching Pigmy Kannada Name
			$sql77="select pigdepkan from masterpigmy where pigdepeng='".$r1[0]."'";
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
						$sql8="select sum(colamo) from pigmyagentcommision
						where tradat<='".$_GET['dat']."' and typofpig='".$r1[0]."'
						and bracod='".$_GET['bracod']."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$comcrecash6=$r8[0];
						//pigmy Old Balance
						$pigob4=$comcrecash6;
						
					$pigeng1=$pigeng6." Agent Col Amt ";
					//Inserting Data into generalledger table
					/* $sql55="insert into balancesheet(head,heanameng,heanamkan,ob) 
					values('".$head."','".$pigeng1."','".$pigeng1."','".$pigob4."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1; */
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo $error;
}
}//end of if

////////////////////////////RD////////////////////////////////////////
//1.Create new RD
$sql1="select rddepeng,rddepkan from masterrd group by rddepeng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //RD Agent no While
		$rdeng7=$r1[0];
		$rdkan7=$r1[1]; //RD Kannada Name
			
				//CR:rd deposit amt from rddeposit table 
					$crecash7=0;
					$rdbalamo=0;
					$sql8="select sum(credit) from rddeposit
					where tradat<='".$_GET['dat']."' and typofrd='".$r1[0]."' 
					and bracod='".$_GET['bracod']."'";
					$result8=mysqli_query($con,$sql8);
						$r8=mysqli_fetch_array($result8);
					if(!$r8[0]==null)
						$crecash7=$r8[0];
				//DR:rd close amt from depositrdnew 
					$cloamocas9=0;			
					$sql44="select sum(cloamo) from depositrdnew where 
					clodat<='".$_GET['dat']."' and typofrd='".$r1[0]."' and  bracod='".$_GET['bracod']."'";
					$result44=mysqli_query($con,$sql44); 
					$row1=mysqli_num_rows($result44);
					$r44=mysqli_fetch_array($result44);
					if(!$r44[0]==null)
						$cloamocas9=$r44[0];
				//Calculating Rd balance
					$rdbalamo=$crecash7-$cloamocas9;
					
					//Inserting Data into generalledger table
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan) 
					values('".$head."','".$rdeng7."','".$rdkan7."','".$rdbalamo."','".$ide."',
					'".$headkan."')";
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
			
				//finding credit AND Debit On this Date wrt cash and contra
						$comcrecash8=0;
						$rdob2=0;
						$sql8="select sum(colamo) from rdagentcommision
						where tradat<='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$comcrecash8=$r8[0];
						
						$rdob2=$comcrecash8;

					$rdeng9=$rdeng8." Agent Col Amt";
					//Inserting Data into generalledger table
					/* $sql55="insert into balancesheet(head,heanameng,heanamkan,ob) 
					values('".$head."','".$rdeng9."','".$rdeng9."','".$rdob2."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1; */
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
	{  //RD Agent no While
		$rdeng7=$r1[0];
			//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan7=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan7=$r77[0]; //RD Kannada Name
			}
				$cloamocas9=0;
				$rdcloob=0;				
				$sql44="select sum(cloamo) from depositrdnew where 
				clodat<'=".$_GET['dat']."' and typofrd='".$r1[0]."' ";
				$result44=mysqli_query($con,$sql44); 
				$row1=mysqli_num_rows($result44);
				$r44=mysqli_fetch_array($result44);
				if(!$r44[0]==null)
					$cloamocas9=$r44[0];
		
				$rdcloob=$cloamocas9;
	
					/* $rdeng1=$rdeng7." Close Amount";
					$rdkan1=$rdkan7." Close Amount"; */
					$rdeng1=$rdeng7." ".$engnam[13];
					$rdkan1=$rdkan7." ".$kannam[13];
					//Inserting Data into maincashbook table
					/* $sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan) 
					values('".$head."','".$rdeng1."','".$rdkan1."','".$rdcloob."','".$ide."',
					'".$headkan."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1; */
			
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo $error;
}
}//end of if
				
/////////////////////Installment Loan/////////////////////////////
$ide="Member Loan";
//Fetching Head Name
$sql11="select heanameng,heanamkan from masterhead where idno='3'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);
$head=$res11[0];
$headkan=$res11[1];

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
		$sql4="select loanamkan from loanmaster where loanameng='".$r1[0]."'  and typofloa='".$typofloa."'";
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
						$insob=0;
						$sql8="select sum(loapaid),sum(witamt)from instalment_loan_tran 
						where casdat<='".$_GET['dat']."' and typofloa='".$r1[0]."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash11=$r8[0];
						if(!$r8[1]==null)
							$debcash11=$r8[1];
						
					//Calculating Old balance
					$insob=$debcash11-$crecash11;
				
					//Inserting Data into maincashbook table
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$head."','".$loaeng11."','".$loakan11."','".$insob."','".$ide."',
					'".$headkan."')";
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
		$sql4="select loanamkan from loanmaster where loanameng='".$r1[0]."' and typofloa='".$typofloa."'";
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
						$noninsob=0;
						$sql8="select sum(loapaid),sum(witamt) from noninstalment_loan_tran
						where casdat<='".$_GET['dat']."' and typofloa='".$r1[0]."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash12=$r8[0];
						if(!$r8[1]==null)
							$debcash12=$r8[1];
						
					//Calculating Old balance
					$noninsob=$debcash12-$crecash12;
					
		
					//Inserting Data into maincashbook table
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$head."','".$loaeng11."','".$loakan11."','".$noninsob."','".$ide."',
					'".$headkan."')";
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
		$loaeng11=$r1[0];
		////////Fetching Kannada name
		$sql12="select loahea from depositeloannew where typofloa='".$loaeng11."'";
		$result12=mysqli_query($con,$sql12);
		$r12=mysqli_fetch_array($result12);
		$kan=0;
		if($r12[0]==1)  //TD
		{
			$sql4="select terdepnamkan from mastertermdeposite where 
			terdepnameng='".$loaeng11."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4==1)
			{
				$r4=mysqli_fetch_array($result4);
				$kan=$r4[0];
			}
			else if($row4==0)
				$kan=0;
		}
		else if($r12[0]==2) //FD
		{
			$sql4="select fixdepnamkan from masterfd where 
			fixdepnameng='".$loaeng11."' ";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4==1)
			{
				$r4=mysqli_fetch_array($result4);
				$kan=$r4[0];
			}
			else if($row4==0)
				$kan=0;
		}
		else if($r12[0]==3)  //PD
		{
			$sql77="select pigdepkan from masterpigmy where  pigdepeng='".$loaeng11."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$kan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$kan=$r77[0]; //pigmy Kannada Name
			}
		}
		else if($r12[0]==4)  //RD
		{
			$sql77="select rddepkan from masterrd where rddepeng='".$loaeng11."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$kan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$kan=$r77[0]; //RD Kannada Name
			}
		}
		$loaeng11=$r1[0]." LOAN";
		$kan=$kan." ಸಾಲ";
		////////////////end of kannada////////////////////////////
		//finding credit AND Debit On this Date wrt cash and contra
						$crecash13=0;
						$debcash13=0;
						$depob=0;
						$sql8="select sum(loapaid),sum(witamt) from deposit_loan_tran where 
						casdat<='".$_GET['dat']."' and typofloa='".$r1[0]."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash13=$r8[0];
						if(!$r8[1]==null)
							$debcash13=$r8[1];
					
					//Calculating Old balance
					$depob=$debcash13-$crecash13;
		
					//Inserting Data into maincashbook table
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$head."','".$loaeng11."','".$kan."','".$depob."','".$ide."',
					'".$headkan."')";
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

//////////////////////Bank Transaction///////////////////////////
$ide="Bank Member";

$sql1="select bannameng,bannamkan from createbankmaster order by bannameng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	$heasum=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
		$heaeng44=$r1[0];
		$heakan44=$r1[1];
			
			$sql2="select acctypeng,acctypkan,acctyp from createbankaccounttype order by acctypeng";
			$res2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($res2);
			if($row2>0)
			{
				while($r2=mysqli_fetch_array($res2))
				{
					//finding credit AND Debit On this Date wrt cash and contra
						$crecash44=0;
						$debcash44=0;
						$othob=0;
						$sql8="select sum(cre),sum(deb) from banktransaction
						where casdat<='".$_GET['dat']."' and bannameng='".$r1[0]."' and acctypeng='".$r2[0]."'
						and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash44=$r8[0];
						if(!$r8[1]==null)
							$debcash44=$r8[1];
						//Calculating Old balance
						$othob=$crecash44-$debcash44;
						$heasum=$heasum+$othob;
						
						if($r2[2]==1)
							$sql11="select heanameng,heanamkan from masterhead where idno='10'";
						else if($r2[2]==2)
							$sql11="select heanameng,heanamkan from masterhead where idno='11'";
						
							$result11=mysqli_query($con,$sql11);
							$res11=mysqli_fetch_array($result11);
							$head=$res11[0];
							$headkan=$res11[1];

					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$head."','".$r1[0]." ".$r2[0]."','".$r1[1]." ".$r2[1]."','".$othob."','".$ide."',
					'".$headkan."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					else
					{
						$error=mysqli_error($con);
						echo $error;
					}
				}
				
			}
		
			/* $sql55="insert into balancesheet(head,heanameng,heanamkan,ob)
					values('".$r1[0]."','".$r1[0]."','".$r1[2]."','".$heasum."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;	 */					
						
					
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo $error;
}
}//end of if

//////////////////////Other Transaction///////////////////////////
$ide="Other Member";

$sql1="select heanameng,heanamkan,bracod from createotherhead where bracod='".$_GET['bracod']."'";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	$heasum=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
		$heaeng44=$r1[0];
		$heakan44=$r1[1];
			
			$sql2="select selheanameng,subnamkan,subnameng,bracod from createothersubhead where 
			bracod='".$_GET['bracod']."' and selheanameng='".$r1[0]."'";
			$res2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($res2);
			if($row2>0)
			{
				while($r2=mysqli_fetch_array($res2))
				{
					//finding credit AND Debit On this Date wrt cash and contra
						$crecash44=0;
						$debcash44=0;
						$othob=0;
						$sql8="select sum(cre),sum(deb) from otherstransaction
						where casdat<='".$_GET['dat']."' and heanameng='".$r1[0]."' and subnameng='".$r2[2]."'
						and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash44=$r8[0];
						if(!$r8[1]==null)
							$debcash44=$r8[1];
						//Calculating Old balance
					$othob=$crecash44-$debcash44;
					$heasum=$heasum+$othob;
					
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$r1[0]."','".$r2[2]."','".$r2[1]."','".$othob."','".$ide."',
					'".$r1[1]."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
			}
		
			/* $sql55="insert into balancesheet(head,heanameng,heanamkan,ob)
					values('".$r1[0]."','".$r1[0]."','".$r1[2]."','".$heasum."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;	 */					
						
					
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo $error;
}
}//end of if

////////////////////////////////////Carrier old profit and loss ACCOUNT////////////////////////////
$ide="Member Carrier";

 $sql1="select date,headname,profit,loss,bracod,heakan from carrierprofitorloss where bracod='".$_GET['bracod']."'";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
				$heaeng=$r1[1];
				$heakan=$r1[5];
				$bal=0;
				if($_GET['dat']>$r1[0])
				{
					if($r1[2]>0)
						$bal=$r1[2];  ///profit
					else if($r1[3]>0)
						$bal='-'.$r1[3];  ///Loss
					
					//finding credit AND Debit On this Date wrt cash and contra
						$crecash1=0;
						$debcash1=0;
						$profit=0;
						$loss=0;
						$sql8="select sum(credit),sum(debit) from profitorloss_tran where 
						casdat<='".$_GET['dat']."' and heanam='".$r1[1]."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash1=$r8[0];
						if(!$r8[1]==null)
							$debcash1=$r8[1];
						
						//carrier Old Balance
						if($r1[2]>0)
						{
							$profit=$r1[2];  ///profit
							$bal=$crecash1+$profit-$debcash1;
						}
						else if($r1[3]>0)
						{
							$loss=$r1[3];  ///Loss
							$bal='-'.($debcash1+$loss-$crecash1);
						}
						/* echo "Bal=".$bal;
					echo "||"; */
				}
				// Head Name
				if($bal>0)
				{
					$sql="select heanameng,heanamkan from masterhead where idno=7";
					$result=mysqli_query($con,$sql);
					$rec=mysqli_fetch_array($result);
					//$head="Carrier Old Profit";
					$head=$rec[0];
					$headkan=$rec[1];
				}
				else 
				{
					$sql="select heanameng,heanamkan from masterhead where idno=8";
					$result=mysqli_query($con,$sql);
					$rec=mysqli_fetch_array($result);
					//$head="Carrier Old Loss";
					$head=$rec[0];
					$headkan=$rec[1];
				}
			
	//Inserting Data into generalledger table
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$head."','".$heaeng."','".$heakan."','".$bal."','".$ide."',
					'".$headkan."')";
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
mysqli_close($con);
	////////////////////INVENTORY DELETING balancesheet/////////////////////
	
	//$sql="delete from balancesheet";
	//$result=mysqli_query($con,$sql);
	
	////////1.Ledger Head//////////////////////////////////////////////////////////////
	include 'inv_connection.php';
	$iden=1;
	$sql1="select heanam from leahea_tran where bracod='".$_GET['bracod']."' and dat<='".$_GET['dat']."'
	 group by heanam order by heanam";
	$result1=mysqli_query($con,$sql1);
	while($r1=mysqli_fetch_array($result1))
	{
		include 'inv_connection.php';
		/////////////Fetching Kannada name of head name ////////////////////////
		$sqlkan="select heakannam from ledger_head where heanam='".$r1[0]."'";
		$result=mysqli_query($con,$sqlkan);
		$heakan44=0;
		$rkan=mysqli_fetch_array($result);
		$heakan44=$rkan[0];
		////////////////////////////////////////////////////////////////////////////
		$sql9="select subnam from leahea_tran where bracod='".$_GET['bracod']."' and  heanam='".$r1[0]."' and dat<='".$_GET['dat']."'
		 group by heanam order by heanam";
		$result9=mysqli_query($con,$sql9);
		while($r9=mysqli_fetch_array($result9))
		{
			include 'inv_connection.php';
			/////////////Fetching Kannada name of sub head name ////////////////////////
			$sqlkan1="select subheakannam from ledger_subhead where subheanam='".$r9[0]."' and heanam='".$r1[0]."'";
			$result1=mysqli_query($con,$sqlkan1);
			$subkan44=0;
			$rkan1=mysqli_fetch_array($result1);
			$subkan44=$rkan1[0];
			////////////////////////////////////////////////////////////////////////////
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
			mysqli_close($con);
			include 'connection.php';
			$head=$r1[0];
			$headname=$r9[0];
			$sql22="insert into balancesheet(head,heanameng,ob,identity,heakan,heanamkan) 
			values('".$head."','".$headname."','".$leaob."','".$iden."','".$heakan44."','".$subkan44."')";
			$result22=mysqli_query($con,$sql22);
			if(!$result22)
				echo mysqli_error($con); 
			mysqli_close($con);
		}
	}

	////////2.Tax Detail//////////////////////////////////////////////////////////////
	include 'inv_connection.php';
	$iden=2;
	$head="Tax";
	$headkan="ತೆರಿಗೆ";
	$purret=0;
	$candat="1986-01-01";  //Cancel date
	$retdat="1986-01-01";  //Return date
	$sql4="select taxnam,taxkannam from tax_list order by taxnam";
	$result4=mysqli_query($con,$sql4);
	while($r4=mysqli_fetch_array($result4))
	{
		include 'inv_connection.php';
		$headname=$r4[0];
		$headkanname=$r4[1];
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
		/////////////GST transaction///////////////////////
		$sql11="select sum(credit),sum(debit) from gst_tran where bracod='".$_GET['bracod']."' 
		and dat<='".$_GET['dat']."' and gsttyp='".$r4[0]."'";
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
		//////////////////////////////////////////////
		$taxob=($taxrec+$cre)-($taxpay+$deb);  //sal-pur
		//////////////INSERTING INTO BALNCESHEET REPORT TABLE////////////////////
		mysqli_close($con);
		include 'connection.php';
		$sql22="insert into balancesheet(head,heanameng,ob,identity,heakan,heanamkan) 
		values('".$head."','".$headname."','".$taxob."','".$iden."','".$headkan."','".$headkanname."')";
		$result22=mysqli_query($con,$sql22);
		if(!$result22)
		{
			$error=mysqli_error($con);
			echo $error;
		}
		mysqli_close($con);
	}
///////////////////////Closing stock Balance OF INVENTORY/////////////////////
$iden="closing stock balance";
$todat=$_GET['dat'];
$cb=0;
include 'inv_profitlosscb.php';
include 'connection.php';
$head="Closing Stock Balance";
$headkan="ಕೊನೆಯ ಶಿಲ್ಕು ಮಾಲು";
$headname=$head;
$headkanname=$headkan;
$closingob=$cb;
$sql22="insert into balancesheet(head,heanameng,ob,identity,heakan,heanamkan) 
		values('".$head."','".$headname."','".$closingob."','".$iden."','".$headkan."','".$headkanname."')";
		$result22=mysqli_query($con,$sql22);
		if(!$result22)
		{
			$error=mysqli_error($con);
			echo $error;
		}
///////////////////////Opening Balance (Cash in Hand)/////////////////////

include 'balshecashinhand.php';
mysqli_close($con);
?>