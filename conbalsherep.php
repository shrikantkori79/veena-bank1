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

$sql1="select shanam,bracod from sharetran group by bracod,shanam";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //Share Name While
		$shaeng="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching share Kannada Name
			$sql77="select shanamkan from mastershare where 
			 shanameng='".$r1[0]."' and bracod='".$bracod."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$shakan=0;
			else
			{
				$r77=mysqli_fetch_array($result77);
				$shakan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r77[0]; //share Kannada Name
			}
				
						//finding credit AND Debit On this Date wrt cash and contra
						/////////CREDIT//////////////
						$cre=1; //credit
						$crecash=0;
						$shaob=0;
						$sql8="select sum(facval*numofsha) from sharetran where 
						debcre='".$cre."' and dat<='".$_GET['dat']."' and
						shanam='".$r1[0]."' and bracod='".$bracod."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash=$r8[0];
						
						///////////////DEBIT/////////////////////
						$deb=2; //debit
						$debcash=0;
						$sql10="select sum(facval*numofsha) from sharetran where 
						debcre='".$deb."' and dat<='".$_GET['dat']."' and shanam='".$r1[0]."'
						and bracod='".$bracod."'";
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

$sql1="select typofsb,bracod from sbtra group by bracod,typofsb";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sbeng="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where deptypeng='".$r1[0]."' and bracod='".$bracod."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$sbkan=0;
			else
			{
				$r77=mysqli_fetch_array($result77);
				$sbkan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r77[0]; //SB Kannada Name
			}
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash1=0;
						$debcash1=0;
						$sbob=0;
						$sql8="select sum(credit),sum(debit) from sbtra where 
						dat<='".$_GET['dat']."' and typofsb='".$r1[0]."' and bracod='".$bracod."'";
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
$sql1="select typofterm,bracod from deposittermnew group by bracod,typofterm";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$tereng="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching kannada name of depotype 
		$sql4="select terdepnamkan from mastertermdeposite where 
		terdepnameng='".$r1[0]."' and bracod='".$bracod."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4>0)
		{
			$r4=mysqli_fetch_array($result4);
			$terkan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r4[0];
		}
		else if($row4==0)
			$terkan=0;
		
//finding credit AND Debit On this Date wrt cash and contra
						$crecash2=0;
						$debcash2=0;
						$tdob=0;
						////////////////////////CASH//////////////////////
						$sql8="select sum(depamo) from deposittermnew where 
						bracod='".$bracod."' and casdat<='".$_GET['dat']."' and typofterm='".$r1[0]."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash2=$r8[0];
						
						$sql8="select sum(witamo) from deposittermnew where 
					    bracod='".$bracod."' and  witdat<='".$_GET['dat']."' and typofterm='".$r1[0]."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcash2=$r8[0];
						
						//Term Old Balance
						$tdob=$crecash2-$debcash2;
						
					//Inserting Data into maincashbook table
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$head."','".$tereng."','".$terkan."','".$tdob."','".$ide."','".$headkan."')";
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
$sql1="select typoffd,bracod from depositfdnew group by bracod,typoffd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$fdeng="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1[1];
		//fetching kannada name of depotype 
		$sql4="select fixdepnamkan from masterfd where 
		fixdepnameng='".$r1[0]."' ";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4>0)
		{
			$r4=mysqli_fetch_array($result4);
			$fdkan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r4[0];
		}
		else
			$fdkan=0;
	
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$fdob=0;
$witdat="1986-01-01";
$sql="select casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,traby,offer,extintper,depamo,matdat,intper
,matamo,typoffd,opevounum,clovounum,opechenum,clochenum,witdat,witamo,wittraby,witintper,witintamo,witusenam,creusenam,
sbintamo,nar,proamo,bracod,deptyp,joi from depositfdnew where bracod='".$bracod."'
and typoffd='".$r1[0]."' and (witdat='".$witdat."' or witdat>'".$_GET['dat']."') and 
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
	}
}	
						$fdob=$proamt;
					//Inserting Data into generalledger table
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan) 
					values('".$head."','".$fdeng."','".$fdkan."','".$fdob."','".$ide."','".$headkan."')";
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
//1.Pigmy Agent Posting And 2.Pigmy Account Posting
$sql1="select pigdepeng,pigdepkan,bracod from masterpigmy group by bracod,pigdepeng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //PIGMY Name While
		$pigeng=$r1[0];
		$pigkan=$r1[1]; //pigmy Kannada Name
		$bracod=$r1['bracod'];
	
					$sql45="select agenum from createpigmyagent where pigdep='".$pigeng."' 
					and bracod='".$bracod."'";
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
						where tradat<='".$_GET['dat']."' and typofpig='".$r1[0]."' and bracod='".$bracod."'
						and agenum='".$rec45[0]."' ";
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
						where tradat<='".$_GET['dat']."' and typofpig='".$r1[0]."' and agenum='".$rec45[0]."'
						and bracod='".$bracod."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash5=$r8[0];
						if(!$r8[1]==null)
							$debcash5=$r8[1];
						
						//Pigmy Close
						$cloamocas99=0;
						$sql44="select sum(cloamo) from depositpigmynew where 
						typofpig='".$r1[0]."' and clodat<='".$_GET['dat']."' and agenum='".$rec45[0]."' 
						and bracod='".$bracod."'";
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
						$pigeng1="<b>BRANCH ".$r1['bracod'].": </b>".$pigeng;
						$pigkan1="<b>ಬ್ರಾಂಚ್  ".$r1['bracod'].": </b>".$pigkan;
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

////////////////////////////RD////////////////////////////////////////
//1.Create new RD
$sql1="select rddepeng,rddepkan,bracod from masterrd group by bracod,rddepeng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //RD Agent no While
		$rdeng7="<b>BRANCH ".$r1['bracod'].": </b>".$r1[0];
		$rdkan7="<b>ಬ್ರಾಂಚ್  ".$r1['bracod'].": </b>".$r1[1]; //RD Kannada Name
		$bracod=$r1['bracod'];
			
				//CR:rd deposit amt from rddeposit table 
					$crecash7=0;
					$rdbalamo=0;
					$sql8="select sum(credit) from rddeposit where tradat<='".$_GET['dat']."' and 
					typofrd='".$r1[0]."' and bracod='".$bracod."'";
					$result8=mysqli_query($con,$sql8);
						$r8=mysqli_fetch_array($result8);
					if(!$r8[0]==null)
						$crecash7=$r8[0];
				//DR:rd close amt from depositrdnew 
					$cloamocas9=0;			
					$sql44="select sum(cloamo) from depositrdnew where clodat<='".$_GET['dat']."' and 
					typofrd='".$r1[0]."' and bracod='".$bracod."'";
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
				
/////////////////////Installment Loan/////////////////////////////
$ide="Member Loan";
//Fetching Head Name
$sql11="select heanameng,heanamkan from masterhead where idno='3'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);
$head=$res11[0];
$headkan=$res11[1];

$sql1="select typofloa,bracod from instalment_loan_tran group by bracod,typofloa";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{
		$loaeng11="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1['bracod'];
		//fetching kannada name of depotype 
		$typofloa=1;
		$sql4="select loanamkan from loanmaster where loanameng='".$r1[0]."'  and typofloa='".$typofloa."'
		and bracod='".$bracod."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4>0)
		{
			$r4=mysqli_fetch_array($result4);
			$loakan11="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r4[0];
		}
		else
			$loakan11=0;
		
		//finding credit AND Debit On this Date wrt cash and contra
						$crecash11=0;
						$debcash11=0;
						$insob=0;
						$sql8="select sum(loapaid),sum(witamt)from instalment_loan_tran 
						where casdat<='".$_GET['dat']."' and typofloa='".$r1[0]."' and bracod='".$bracod."'";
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
$sql1="select typofloa,bracod from noninstalment_loan_tran group by bracod,typofloa";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{
		$loaeng11="<b>BRANCH ".$r1[1].": </b>".$r1[0];
		$bracod=$r1['bracod'];
		//fetching kannada name of depotype 
		$typofloa=2;
		$sql4="select loanamkan from loanmaster where loanameng='".$r1[0]."' and typofloa='".$typofloa."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4>0)
		{
			$r4=mysqli_fetch_array($result4);
			$loakan11="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$r4[0];
		}
		else
			$loakan11=0;
		
		//finding credit AND Debit On this Date wrt cash and contra
						$crecash12=0;
						$debcash12=0;
						$noninsob=0;
						$sql8="select sum(loapaid),sum(witamt) from noninstalment_loan_tran
						where casdat<='".$_GET['dat']."' and typofloa='".$r1[0]."' and bracod='".$bracod."'";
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
$sql1="select typofloa,bracod from deposit_loan_tran group by bracod,typofloa";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{
		$loaeng11=$r1[0];
		$bracod=$r1[1];
		////////Fetching Kannada name
		$sql12="select loahea from depositeloannew where typofloa='".$loaeng11."' and bracod='".$bracod."'";
		$result12=mysqli_query($con,$sql12);
		$r12=mysqli_fetch_array($result12);
		$kan=0;
		if($r12[0]==1)  //TD
		{
			$sql4="select terdepnamkan from mastertermdeposite where terdepnameng='".$loaeng11."'
			and bracod='".$bracod."'";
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
			$sql4="select fixdepnamkan from masterfd where fixdepnameng='".$loaeng11."' and bracod='".$bracod."'";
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
			$sql77="select pigdepkan from masterpigmy where pigdepeng='".$loaeng11."' and bracod='".$bracod."'";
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
			$sql77="select rddepkan from masterrd where rddepeng='".$loaeng11."' and bracod='".$bracod."'";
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
		$loaeng11="<b>BRANCH ".$r1[1].": </b>".$r1[0]." LOAN";
		$kan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$kan." ಸಾಲ";
		////////////////end of kannada////////////////////////////
		//finding credit AND Debit On this Date wrt cash and contra
						$crecash13=0;
						$debcash13=0;
						$depob=0;
						$sql8="select sum(loapaid),sum(witamt) from deposit_loan_tran where 
						casdat<='".$_GET['dat']."' and typofloa='".$r1[0]."' and
						 bracod='".$bracod."'";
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
$sql1="select bannameng,bracod,acctypeng from banktransaction group by bracod,bannameng,acctypeng 
order by bracod,bannameng,acctypeng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	$heasum=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
		$heaeng44=$r1[0];
		/////////Fetching kannada name of bank/////////////////////////////////////
		$sql34="select bannamkan from createbankmaster where bannameng='".$heaeng44."'";
		$res34=mysqli_query($con,$sql34);
		$r34=mysqli_fetch_array($res34);
		$heakan44=$r34[0];
		
		$bracod=$r1[1];	
		$accnameng=$r1[2];	
		/////////Fetching kannada name of bank/////////////////////////////////////
		$sql38="select acctypkan,acctyp from createbankaccounttype where acctypeng='".$accnameng."'";
		$res38=mysqli_query($con,$sql38);
		$r38=mysqli_fetch_array($res38);
		$accnamkan=$r38[0];
		$acctyp=$r38[1];
		
		//finding credit AND Debit On this Date wrt cash and contra
						$crecash44=0;
						$debcash44=0;
						$othob=0;
			$sql8="select sum(cre),sum(deb) from banktransaction where casdat<='".$_GET['dat']."' and 
						bannameng='".$heaeng44."' and acctypeng='".$accnameng."' and bracod='".$bracod."'";
			$result8=mysqli_query($con,$sql8);
			$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash44=$r8[0];
			if(!$r8[1]==null)
				$debcash44=$r8[1];
			//Calculating Old balance
			$othob=$crecash44-$debcash44;
			$heasum=$heasum+$othob;
						
						if($acctyp==1)
							$sql11="select heanameng,heanamkan from masterhead where idno='10'";
						else if($acctyp==2)
							$sql11="select heanameng,heanamkan from masterhead where idno='11'";
						
							$result11=mysqli_query($con,$sql11);
							$res11=mysqli_fetch_array($result11);
							$head=$res11[0];
							$headkan=$res11[1];
							
					$heanameng="<b>BRANCH ".$r1[1].": </b>".$heaeng44." ".$accnameng;
					$heanamkan="<b>ಬ್ರಾಂಚ್  ".$r1[1].": </b>".$heakan44." ".$accnamkan;
							
					$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$head."','".$heanameng."','".$heanamkan."','".$othob."','".$ide."',
					'".$headkan."')";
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

//////////////////////Other Transaction///////////////////////////
$ide="Other Member";
$sql1="select heanameng,heanamkan,bracod from createotherhead group by bracod,heanameng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	$heasum=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
		$heaeng44="<b>BRANCH ".$r1['bracod'].": </b>".$r1[0];
		$heakan44="<b>ಬ್ರಾಂಚ್  ".$r1['bracod'].": </b>".$r1[1];
		$bracod=$r1['bracod'];
			$sql2="select selheanameng,subnamkan,subnameng,bracod from createothersubhead where 
			bracod='".$bracod."' and selheanameng='".$r1[0]."'";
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
						and bracod='".$bracod."'";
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
					values('".$heaeng44."','".$r2[2]."','".$r2[1]."','".$othob."','".$ide."',
					'".$heakan44."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
			}
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo $error;
}
}//end of if

////////////////////////////////////Carrier old profit and loss ACCOUNT////////////////////////////
$ide="Member Carrier";
$sql1="select date,headname,profit,loss,bracod,heakan from carrierprofitorloss group by bracod,headname";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
				$heaeng="<b>BRANCH ".$r1['bracod'].": </b>".$r1[1];
				$heakan="<b>ಬ್ರಾಂಚ್  ".$r1['bracod'].": </b>".$r1[5];
				$bracod=$r1['bracod'];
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
						bracod='".$bracod."'";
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
							$bal='-'.($crecash1+$loss-$debcash1);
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
include 'conbalshecashinhand.php';
mysqli_close($con);
?>