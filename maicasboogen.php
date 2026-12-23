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
$sql="delete from maincashbook";
$result=mysqli_query($con,$sql);

if($_GET['ordby']==1)  //1 means Account No
{
//////////////////////////Share///////////////////////////////////////////////
$sql1="select shanam from sharetran where bracod='".$_GET['bracod']."'
and dat='".$_GET['dat']."' group by shanam";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //Share Name While
		$sql2="select idnum from sharetran where bracod='".$_GET['bracod']."'
		and dat='".$_GET['dat']."' and shanam='".$r1[0]."' order by shanum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofshanum=$row2;
		$shaeng=$r1[0];
		
		//fetching share Kannada Name
			$sql77="select shanamkan from mastershare where 
			bracod='".$_GET['bracod']."' and shanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$shakan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$shakan=$r77[0]; //share Kannada Name
			}

		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //Share No While
				//Fetching voucher number 
				$sql22="select vounum,shanum from sharetran where bracod='".$_GET['bracod']."'
				and dat='".$_GET['dat']."' and shanam='".$r1[0]."' and idnum='".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum=$r22[0];
				$shanum=$r22[1];
				
						//finding credit AND Debit On this Date wrt cash and contra
						/////////CREDIT//////////////
						$cre=1; //credit
						$cash=1; //cash
						$crecash=0;
						$entcas=0;
						$sercas=0;
						$miscas=0;
						$crecont=0;
						$entcont=0;
						$sercont=0;
						$miscont=0;
						$sql8="select sum(facval*numofsha),sum(entfee),sum(sercha),
						sum(mis)from sharetran where bracod='".$_GET['bracod']."' and
						debcre='".$cre."' and dat='".$_GET['dat']."' and
						shanam='".$r1[0]."' and idnum='".$r2[0]."' and 
						traby='".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash=$r8[0];
						if(!$r8[1]==null)
							$entcas=$r8[1];
						if(!$r8[2]==null)
							$sercas=$r8[2];
						if(!$r8[3]==null)
							$miscas=$r8[3];
						
						
						$cont=2; //contra
						$sql9="select sum(facval*numofsha),sum(entfee),sum(sercha),
						sum(mis)from sharetran where bracod='".$_GET['bracod']."' and
						debcre='".$cre."' and dat='".$_GET['dat']."' and
						shanam='".$r1[0]."' and idnum='".$r2[0]."' and 
						traby<>'".$cash."' ";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
							if(!$r9[0]==null)
							$crecont=$r9[0];
						if(!$r9[1]==null)
							$entcont=$r9[1];
						if(!$r9[2]==null)
							$sercont=$r9[2];
						if(!$r9[3]==null)
							$miscont=$r9[3];
						
						///////////////DEBIT/////////////////////
						$deb=2; //debit
						$debcash=0;
						$debcont=0;
						$sql10="select sum(facval*numofsha) from sharetran where 
						debcre='".$deb."' and dat='".$_GET['dat']."' and
						shanam='".$r1[0]."' and idnum='".$r2[0]."' and bracod='".$_GET['bracod']."' and
						traby='".$cash."' ";
						$result10=mysqli_query($con,$sql10);
							$r10=mysqli_fetch_array($result10);
							if(!$r10[0]==null)
							$debcash=$r10[0];
							
						$sql11="select sum(facval*numofsha) from sharetran where 
						debcre='".$deb."' and dat='".$_GET['dat']."' and bracod='".$_GET['bracod']."' and
						shanam='".$r1[0]."' and idnum='".$r2[0]."' and 
						traby<>'".$cash."'";
						$result11=mysqli_query($con,$sql11);
							$r11=mysqli_fetch_array($result11);
							if(!$r11[0]==null)
							$debcont=$r11[0];
						
			//Fetching Customer name
			$sql88="select cusid from newshare where selsha='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and shanum='".$shanum."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng=$r99[0];
						$cusnamkan=$r99[1];
					}
			}
						$cretot=$crecash+$crecont;
						$debtot=$debcash+$debcont;
						$head="Share";
					//Inserting Data into maincashbook table
			if($cretot>0 || $debtot>0)
			{
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$shaeng."','".$shakan."',
					'".$noofshanum."','".$vounum."','".$shanum."','".$cusnameng."'
					,'".$cusnamkan."','".$crecash."','".$crecont."','".$cretot."'
					,'".$debcash."','".$debcont."','".$debtot."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
					
					/* $heanam=$shaeng." Enterence Fee";
					$heanamkan=$shakan." Enterence Fee"; */
					$heanam=$shaeng." ".$engnam[0];
					$heanamkan=$shakan." ".$kannam[0];
					$enttot=$entcas+$entcont;
					if($enttot>0)
					{
						$sql66="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
						vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
						condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
						'".$noofshanum."','".$vounum."','".$shanum."','".$cusnameng."'
						,'".$cusnamkan."','".$entcas."','".$entcont."','".$enttot."'
						,0,0,0,0,0)";
						$result66=mysqli_query($con,$sql66);
						if($result66)
							$x=1;
					}
					
					/* $heanam=$shaeng." Service Charge";
					$heanamkan=$shakan." Service Charge"; */
					$heanam=$shaeng." ".$engnam[1];
					$heanamkan=$shakan." ".$kannam[1];
					$sertot=$sercas+$sercont;
					if($sertot>0)
					{
						$sql77="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
						vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
						condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
						'".$noofshanum."','".$vounum."','".$shanum."','".$cusnameng."'
						,'".$cusnamkan."','".$sercas."','".$sercont."','".$sertot."'
						,0,0,0,0,0)";
						$result77=mysqli_query($con,$sql77);
						if($result77)
							$x=1;
					}
					
					/* $heanam=$shaeng." Misc";
					$heanamkan=$shakan." Misc"; */
					$heanam=$shaeng." ".$engnam[2];
					$heanamkan=$shakan." ".$kannam[2];
					$mistot=$miscas+$miscont;
					if($mistot>0)
					{
						$sql33="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
						vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
						condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
						'".$noofshanum."','".$vounum."','".$shanum."','".$cusnameng."'
						,'".$cusnamkan."','".$miscas."','".$miscont."','".$mistot."'
						,0,0,0,0,0)";
						$result33=mysqli_query($con,$sql33);
						if($result33)
							$x=1;
					}
					
			}//End of Share No while
		}
	}//End of Share Name while
	//Sending Data Array1 and Array2
}
	
////////////////////////////////////SB Transaction////////////////////////////
$sql1="select typofsb from sbtra where bracod='".$_GET['bracod']."'
and dat='".$_GET['dat']."' group by typofsb";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select idnum from sbtra where bracod='".$_GET['bracod']."'
		and dat='".$_GET['dat']."' and typofsb='".$r1[0]."' order by accnum,idnum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum=$row2;
		$sbeng=$r1[0];
		//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where 
			bracod='".$_GET['bracod']."' and deptypeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$sbkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$sbkan=$r77[0]; //SB Kannada Name
			}
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //SB No While
				//Fetching voucher number 
				$sql22="select vounum,accnum from sbtra where bracod='".$_GET['bracod']."'
				and dat='".$_GET['dat']."' and typofsb='".$r1[0]."' and idnum=
				'".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum1=$r22[0];
				$accnum=$r22[1];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash1=0;
						$crecont1=0;
						$debcash1=0;
						$debcont1=0;
						$sql8="select sum(credit),sum(debit) from sbtra where 
						dat='".$_GET['dat']."' and typofsb='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby='".$cash."'  and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash1=$r8[0];
						if(!$r8[1]==null)
							$debcash1=$r8[1];
						
						$sql9="select sum(credit),sum(debit) from sbtra where 
						dat='".$_GET['dat']."' and typofsb='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby<>'".$cash."'
						and bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont1=$r9[0];
						if(!$r9[1]==null)
							$debcont1=$r9[1];
						
						//Fetching Customer name
			$sql88="select cusid from depositsbnew where typofsb='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$accnum."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng1=$r99[0];
						$cusnamkan1=$r99[1];
					}
			}
						$cretot1=$crecash1+$crecont1;
						$debtot1=$debcash1+$debcont1;
						$head="SB";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$sbeng."','".$sbkan."',
					'".$noofaccnum."','".$vounum1."','".$accnum."','".$cusnameng1."'
					,'".$cusnamkan1."','".$crecash1."','".$crecont1."','".$cretot1."'
					,'".$debcash1."','".$debcont1."','".$debtot1."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
}
////////////////////////////////////SB ACCOUNT////////////////////////////
$sql1="select typofsb from depositsbnew where bracod='".$_GET['bracod']."'
and depdat='".$_GET['dat']."' group by typofsb";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select accnum from depositsbnew where bracod='".$_GET['bracod']."'
		and depdat='".$_GET['dat']."' and typofsb='".$r1[0]."' group by accnum order by accnum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum=$row2;
		$sbeng=$r1[0];
		//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where 
			bracod='".$_GET['bracod']."' and deptypeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$sbkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$sbkan=$r77[0]; //SB Kannada Name
			}
			
		if($row2>0)
		{
			
			while($r2=mysqli_fetch_array($res2))
			{ //SB No While
				//Fetching voucher number 
				/* $sql22="select vounum from sbtra where bracod='".$_GET['bracod']."'
				and dat='".$_GET['dat']."' and typofsb='".$r1[0]."' and accnum=
				'".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22); */
				$vounum1=0;
				$accnum=$r2[0];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$pasfee=0;
						$entfee=0;
						$mis=0;
						$sql8="select sum(pasfee),sum(entfee),sum(mis) from depositsbnew where 
						depdat='".$_GET['dat']."' and typofsb='".$r1[0]."' and 
						accnum='".$r2[0]."'  and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$pasfee=$r8[0];
						if(!$r8[1]==null)
							$entfee=$r8[1];
						if(!$r8[2]==null)
							$mis=$r8[2];
						
						//Fetching Customer name
			$sql88="select cusid from depositsbnew where typofsb='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$r2[0]."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng1=$r99[0];
						$cusnamkan1=$r99[1];
					}
			}
			
						$head="SB";
						//1.Passbook Fee
						$sbeng1=$sbeng." ".$engnam[3];
						$sbkan1=$sbkan." ".$kannam[3];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$sbeng1."','".$sbkan1."',
					'".$noofaccnum."','".$vounum1."','".$accnum."','".$cusnameng1."'
					,'".$cusnamkan1."','".$pasfee."',0,'".$pasfee."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
						//2.Enterence Fee
						$sbeng2=$sbeng." ".$engnam[0];
						$sbkan2=$sbkan." ".$kannam[0];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$sbeng2."','".$sbkan2."',
					'".$noofaccnum."','".$vounum1."','".$accnum."','".$cusnameng1."'
					,'".$cusnamkan1."','".$entfee."',0,'".$entfee."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					//3.Miscellaneous
						$sbeng3=$sbeng." ".$engnam[2];
						$sbkan3=$sbkan." ".$kannam[2];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$sbeng3."','".$sbkan3."',
					'".$noofaccnum."','".$vounum1."','".$accnum."','".$cusnameng1."'
					,'".$cusnamkan1."','".$mis."',0,'".$mis."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
}
////////////////////////////////////TERM DEPOSIT ACCOUNT////////////////////////////
$sql1="select typofterm from deposittermnew where bracod='".$_GET['bracod']."'
and (casdat='".$_GET['dat']."' or witdat='".$_GET['dat']."') group by typofterm";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select idno from deposittermnew where bracod='".$_GET['bracod']."' and typofterm='".$r1[0]."'
		and (casdat='".$_GET['dat']."' or witdat='".$_GET['dat']."') order by accnum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum2=$row2;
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
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //TD No While
				//Fetching voucher number
				$vounum2=0;		
				$sql22="select opevounum,accnum from deposittermnew where bracod='".$_GET['bracod']."' and typofterm='".$r1[0]."' and idno='".$r2[0]."' ";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				if(!$r22[0]==null)
				$vounum2=$r22[0];
				$accnum2=$r22[1];
				//finding credit AND Debit On this Date wrt cash and contra
				$cash=1; //cash
				$crecash2=0;
				$crecont2=0;
				$debcash2=0;
				$debcont2=0;
				$misamocas=0;
				$misamocont=0;
				$intamocas=0;
				$intamocont=0;
				$sbintamocas=0;
				$sbintamocont=0;
				////////////////////////CASH//////////////////////
				/* if(($casdat==$_GET['dat'] and $witdat==$_GET['dat'])
					or ($casdat==$_GET['dat'] and $witdat=="1986-01-01")) */
					$sql8="select sum(depamo) from deposittermnew 
					where casdat='".$_GET['dat']."' 
					and typofterm='".$r1[0]."' and bracod='".$_GET['bracod']."' and
					idno='".$r2[0]."' and traby='".$cash."' ";
					$result8=mysqli_query($con,$sql8);
						$r8=mysqli_fetch_array($result8);
					if(!$r8[0]==null)
						$crecash2=$r8[0];
				
					$sql8="select sum(witamo),sum(misamo),sum(witintamo) 
					,sum(sbintamo) from deposittermnew where  witdat='".$_GET['dat']."' 
					and typofterm='".$r1[0]."' and bracod='".$_GET['bracod']."' and
					idno='".$r2[0]."' and wittraby='".$cash."' ";
					$result8=mysqli_query($con,$sql8);
						$r8=mysqli_fetch_array($result8);
					if(!$r8[0]==null)
						$debcash2=$r8[0];
					/* if(!$r8[1]==null)
						$misamocas=$r8[1]; */
					if(!$r8[2]==null)
						$intamocas=$r8[2];
					if(!$r8[3]==null)
						$sbintamocas=$r8[3];
				
					///////////////CONTRA////////////////////
					$sql8="select sum(depamo) from deposittermnew 
					where casdat='".$_GET['dat']."' 
					and typofterm='".$r1[0]."' and bracod='".$_GET['bracod']."' and
					idno='".$r2[0]."' and traby<>'".$cash."' ";
					$result8=mysqli_query($con,$sql8);
						$r8=mysqli_fetch_array($result8);
					if(!$r8[0]==null)
						$crecont2=$r8[0];
				
					$sql8="select sum(witamo),sum(misamo),sum(witintamo) 
					,sum(sbintamo) from deposittermnew where  witdat='".$_GET['dat']."' 
					and typofterm='".$r1[0]."' and bracod='".$_GET['bracod']."' and
					idno='".$r2[0]."' and wittraby<>'".$cash."' ";
					$result8=mysqli_query($con,$sql8);
						$r8=mysqli_fetch_array($result8);
					if(!$r8[0]==null)
						$debcont2=$r8[0];
					/* if(!$r8[1]==null)
						$misamocont=$r8[1]; */
					if(!$r8[2]==null)
						$intamocont=$r8[2];
					if(!$r8[3]==null)
						$sbintamocont=$r8[3];
						

			//Fetching Customer name
			$sql88="select cusid from deposittermnew where typofterm='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$accnum2."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88>0)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng2=$r99[0];
						$cusnamkan2=$r99[1];
					}
			}
						$cretot2=$crecash2+$crecont2;
						$debtot2=$debcash2+$debcont2;
						$head="TD";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$tereng."','".$terkan."',
					'".$noofaccnum2."','".$vounum2."','".$accnum2."','".$cusnameng2."'
					,'".$cusnamkan2."','".$crecash2."','".$crecont2."','".$cretot2."'
					,'".$debcash2."','".$debcont2."','".$debtot2."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					//Interest Amount 
					/* $heanam=$tereng." Interest Amount";
					$heanamkan=$terkan." Interest Amount"; */
					$heanam=$tereng." ".$engnam[6];
					$heanamkan=$terkan." ".$kannam[6];
					$inttot=$intamocas+$intamocont;
				if($inttot>0)
				{
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) 
					values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum2."','".$vounum2."','".$accnum2."','".$cusnameng2."'
					,'".$cusnamkan2."',0,0,0,'".$intamocas."','".$intamocont."','".$inttot."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
					
					//SB Interest AMount
					/* $heanam=$tereng." SB Interest Amount";
					$heanamkan=$terkan." SB Interest Amount"; */
					$heanam=$tereng." ".$engnam[7];
					$heanamkan=$terkan." ".$kannam[7];
					$sbinttot=$sbintamocas+$sbintamocont;
				if($sbinttot>0)
				{
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum2."','".$vounum2."','".$accnum2."','".$cusnameng2."'
					,'".$cusnamkan2."',0,0,0
					,'".$sbintamocas."','".$sbintamocont."','".$sbinttot."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
			}
		}
	}
}
////////////////////////MIS Transaction//////////////////////////////////////////////
$sql1="select typofterm from mistransaction where bracod='".$_GET['bracod']."'
and casdat='".$_GET['dat']."' group by typofterm";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //PIGMY Name While
		$sql2="select idno from mistransaction where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and typofterm='".$r1[0]."'  order by accnum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum4=$row2;
		$miseng=$r1[0];
		//fetching kannada name of depotype 
		$sql4="select terdepnamkan from mastertermdeposite where 
		terdepnameng='".$r1[0]."' and bracod='".$_GET['bracod']."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4==1)
		{
			$r4=mysqli_fetch_array($result4);
			$miskan=$r4[0];
		}
		else if($row4==0)
			$miskan=0;
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //account No While
				//Fetching voucher number 
				$sql22="select vounum,accnum from mistransaction where bracod='".$_GET['bracod']."' and casdat='".$_GET['dat']."'
				and typofterm='".$r1[0]."' and idno='".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum4=$r22[0];
				$accnum4=$r22[1];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$debcash4=0;
						$debcont4=0;
						$sql8="select sum(traamo) from mistransaction
						where casdat='".$_GET['dat']."' and typofterm='".$r1[0]."' and 
						idno='".$r2[0]."' and traby='".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcash4=$r8[0];
						
						$sql9="select sum(traamo) from mistransaction
						where casdat='".$_GET['dat']."' and typofterm='".$r1[0]."' and 
						idno='".$r2[0]."' and traby<>'".$cash."' and
						bracod='".$_GET['bracod']."'						";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$debcont4=$r9[0];
						
						//Fetching Customer name
			$sql88="select cusid from deposittermnew where typofterm='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$accnum4."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88>0)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng2=$r99[0];
						$cusnamkan2=$r99[1];
					}
			}
			
						$debtot4=$debcash4+$debcont4;
						$head="MIS";
						/* $pigeng1=$miseng." MIS Transaction";
						$pigkan1=$miskan." MIS Transaction"; */
						$pigeng1=$miseng." ".$engnam[4];
					$pigkan1=$miskan." ".$kannam[4];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					'".$noofaccnum4."','".$vounum4."','".$accnum4."','".$cusnameng2."'
					,'".$cusnamkan2."',0,0,0
					,'".$debcash4."','".$debcont4."','".$debtot4."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
}
////////////////////////////////////Fixed DEPOSIT ACCOUNT////////////////////////////
$sql1="select typoffd from depositfdnew where bracod='".$_GET['bracod']."'
and (casdat='".$_GET['dat']."' or witdat='".$_GET['dat']."') group by typoffd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select idno from depositfdnew where bracod='".$_GET['bracod']."'
		and (casdat='".$_GET['dat']."' or witdat='".$_GET['dat']."') and 
		typoffd='".$r1[0]."' order by accnum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum3=$row2;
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
		if($row2>0)
		{
			
			while($r2=mysqli_fetch_array($res2))
			{ //TD No While
		//Fetching voucher number
		$vounum2=0;		
		$sql22="select opevounum,accnum from depositfdnew where bracod='".$_GET['bracod']."'
		and (casdat='".$_GET['dat']."' or witdat='".$_GET['dat']."') and typoffd='".$r1[0]."' and
		idno='".$r2[0]."' ";
		$res22=mysqli_query($con,$sql22);
		$r22=mysqli_fetch_array($res22);
		if(!$r22[0]==null)
		$vounum3=$r22[0];
		$accnum3=$r22[1];
		//finding credit AND Debit On this Date wrt cash and contra
						
			$crecash3=0;
			$crecont3=0;
			$debcash3=0;
			$debcont3=0;
			$creintcas3=0;
			$creintcont3=0;
			$debintcas3=0;
			$debintcont3=0;
			$sbintamocas3=0;
			$sbintamocont3=0;
			////////////////////////CASH//////////////////////
			/* if(($casdat3==$_GET['dat'] and $witdat3==$_GET['dat'])
			or ($casdat3==$_GET['dat'] and $witdat3=="1986-01-01")) */
						$cash=1; //cash
						$sql8="select sum(depamo) from depositfdnew where casdat='".$_GET['dat']."' 
						and typoffd='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						idno='".$r2[0]."' and traby='".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash3=$r8[0];
					
						$intamt=0;
						$sql8="select sum(witamo),sum(witintamo),sum(sbintamo),sum(matamo) from depositfdnew where 
						witdat='".$_GET['dat']."' and typoffd='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						idno='".$r2[0]."' and wittraby='".$cash."'";
						$result8=mysqli_query($con,$sql8);
						$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcash3=$r8[0];
						if(!$r8[1]==null)
						{
							if($r8[1]>0)
								$debintcas3=$r8[1];
							else
								$creintcas3=$r8[1]-($r8[1]*2);
							$intamt=$r8[1];
						}
						if(!$r8[2]==null)
							$sbintamocas3=$r8[2];
						
						
						$sql8="select sum(depamo) from depositfdnew where casdat='".$_GET['dat']."' 
						and typoffd='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						idno='".$r2[0]."' and traby<>'".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecont3=$r8[0];
						
						$intamt1=0;
						$sql8="select sum(witamo),sum(witintamo) ,sum(sbintamo),sum(matamo) from depositfdnew where 
						witdat='".$_GET['dat']."' and typoffd='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						idno='".$r2[0]."' and wittraby<>'".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcont3=$r8[0];
						if(!$r8[1]==null)
						{
							if($r8[1]>0)
								$debintcont3=$r8[1];
							else
								$creintcont3=$r8[1]-($r8[1]*2);
							$intamt1=$r8[1];
						}
						if(!$r8[2]==null)
							$sbintamocont3=$r8[2];
						
						$sql9="select matdat,witdat from depositfdnew where 
						witdat='".$_GET['dat']."' and typoffd='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						accnum='".$accnum3."' ";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if($r9[1]>=$r9[0])
						{
								$crecont3=$crecont3+$intamt; //wit int amt
								$crecont3=$crecont3+$intamt1; //wit int amt
								$debcash3=$debcash3+$intamt;
								$debcont3=$debcont3+$intamt1;
								$debintcont3=$debintcont3+$debintcas3;
								$debintcas3=0;
						}
					

			//Fetching Customer name
			$sql88="select cusid from depositfdnew where typoffd='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$accnum3."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88>0)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng3=$r99[0];
						$cusnamkan3=$r99[1];
					}
			}
						$cretot3=$crecash3+$crecont3;
						$debtot3=$debcash3+$debcont3;
						$head="FD";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$fdeng."','".$fdkan."',
					'".$noofaccnum3."','".$vounum3."','".$accnum3."','".$cusnameng3."'
					,'".$cusnamkan3."','".$crecash3."','".$crecont3."','".$cretot3."'
					,'".$debcash3."','".$debcont3."','".$debtot3."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
				
					//Interest Amount 
					/* $heanam=$fdeng." Interest Amount";
					$heanamkan=$fdkan." Interest Amount"; */
					$heanam=$fdeng." ".$engnam[6];
					$heanamkan=$fdkan." ".$kannam[6];
					$debinttot3=$debintcont3+$debintcas3;
					$creinttot3=$creintcont3+$creintcas3;
				if($creinttot3!=0 || $debinttot3!=0)
				{
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum3."','".$vounum3."','".$accnum3."','".$cusnameng3."'
					,'".$cusnamkan3."','".$creintcas3."','".$creintcont3."','".$creinttot3."','".$debintcas3."',
					'".$debintcont3."','".$debinttot3."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
					
					//SB Interest Amount
					/* $heanam=$fdeng." SB Interest Amount";
					$heanamkan=$fdkan." SB Interest Amount"; */
					$heanam=$fdeng." ".$engnam[7];
					$heanamkan=$fdkan." ".$kannam[7];
					$sbinttot3=$sbintamocas3+$sbintamocont3;
				if($sbinttot3>0)
				{
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum3."','".$vounum3."','".$accnum3."','".$cusnameng3."'
					,'".$cusnamkan3."',0,0,0
					,'".$sbintamocas3."','".$sbintamocont3."','".$sbinttot3."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
			}
		}
	}
}
////////////////////////////////FD provision///////////////////////////////////////
$sql1="select typoffd from fdprovision where bracod='".$_GET['bracod']."'
and prodat='".$_GET['dat']."' group by typoffd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
$head="FD provision";
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  
		$sql2="select idnum from fdprovision where bracod='".$_GET['bracod']."'
		and prodat='".$_GET['dat']."' and typoffd='".$r1[0]."'  order by accnum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum7=$row2;
		$fdeng7=$r1[0];
		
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
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //RD agent No While
				//Fetching voucher number 
				/* $sql22="select vounum from rddeposit where 
				bracod='".$_GET['bracod']."'
				and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
				accnum='".$r2[0]."' and agenum='".$r11[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22); */
				$vounum7=0;
				
				
				//finding credit On this Date wrt cash and contra
						$cash=1; //cash
						$debcash7=0;
						$debcont7=0;
						$crecash7=0;
						$crecont7=0;
	
						$sql8="select intamo,accnum from fdprovision
						where prodat='".$_GET['dat']."' and typoffd='".$r1[0]."' and 
						idnum='".$r2[0]."' and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcont7=$r8[0];
							$crecont7=$r8[0];
						
						$accnum7=$r8[1];
						
						/* $sql9="select sum(intmo) from fdprovision
						where prodat='".$_GET['dat']."' and typoffd='".$r1[0]."' and 
						accnum='".$r2[0]."' and traby<>'".$cash."' and bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$debcont7=$r9[0]; */
				
			//Fetching Customer name
			$sql88="select cusid from depositfdnew where typoffd='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$accnum7."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88>0)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng3=$r99[0];
						$cusnamkan3=$r99[1];
					}
			}
						$debtot7=$debcash7+$debcont7;
						$cretot7=$crecash7+$crecont7;
						
					//Inserting Data into maincashbook table
					$heanam=$fdeng7." ".$engnam[5];
					$heanamkan=$fdkan." ".$kannam[5];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum7."',0,'".$accnum7."','".$cusnameng3."'
					,'".$cusnamkan3."',0,0,0,'".$debcash7."','".$debcont7."',
					'".$debtot7."'
					,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					//////////////Int amount Principle jamma///////////
					$head="FD";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$fdeng7."','".$fdkan."',
					'".$noofaccnum7."',0,'".$accnum7."','".$cusnameng3."'
					,'".$cusnamkan3."','".$crecash7."','".$crecont7."','".$cretot7."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
			}
	}
	}
}
///////////////////////////////PIGMY//////////////////////////////////////////////
//1.Pigmy Agent Posting
$sql1="select typofpig from pigmyagentposting where bracod='".$_GET['bracod']."'
and tradat='".$_GET['dat']."' group by typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
$head="Pigmy";
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //PIGMY Name While
		$sql2="select idno from pigmyagentposting where bracod='".$_GET['bracod']."'
		and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' order by idno";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum4=$row2;
		$pigeng=$r1[0];
		//fetching Pigmy Kannada Name
			$sql77="select pigdepkan from masterpigmy where 
			bracod='".$_GET['bracod']."' and pigdepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$pigkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$pigkan=$r77[0]; //pigmy Kannada Name
			}
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //Pigmy agent No While
				//Fetching voucher number 
				$sql22="select vounum,agenum from pigmyagentposting where 
				bracod='".$_GET['bracod']."'
				and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
				idno='".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum4=$r22[0];
				$accnum4=$r22[1];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash4=0;
						$crecont4=0;
						$debcash4=0;
						$debcont4=0;
						$sql8="select sum(credit),sum(debit) from pigmyagentposting
						where tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
						idno='".$r2[0]."' and traby='".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash4=$r8[0];
						if(!$r8[1]==null)
							$debcash4=$r8[1];
						
						$sql9="select sum(credit),sum(debit) from pigmyagentposting
						where tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
						idno='".$r2[0]."' and traby<>'".$cash."' and
						bracod='".$_GET['bracod']."'						";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont4=$r9[0];
						if(!$r9[1]==null)
							$debcont4=$r9[1];
						
						//Fetching Agent Name name
			
				$sql99="select agenameng,agenamkan from createpigmyagent where 
				agenum='".$accnum4."' and bracod='".$_GET['bracod']."'
				and pigdep='".$r1[0]."' ";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$agenameng4=$r99[0];
						$agenamkan4=$r99[1];
					}
						$cretot4=$crecash4+$crecont4;
						$debtot4=$debcash4+$debcont4;
						
						/* $pigeng1=$pigeng." Agent Posting";
						$pigkan1=$pigkan." Agent Posting"; */
						$pigeng1=$pigeng." ".$engnam[12];
						$pigkan1=$pigkan." ".$kannam[12]; 
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					'".$noofaccnum4."','".$vounum4."','".$accnum4."','".$agenameng4."'
					,'".$agenamkan4."','".$crecash4."','".$crecont4."','".$cretot4."'
					,'".$debcash4."','".$debcont4."','".$debtot4."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
}
//1.Pigmy Account Posting
$sql1="select typofpig from pigmyaccountposting where bracod='".$_GET['bracod']."'
and tradat='".$_GET['dat']."' group by typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{   //PIGMY Name While
		$sql11="select agenum from pigmyaccountposting where bracod='".$_GET['bracod']."'
		and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."'  group by agenum order by agenum";
		$res11=mysqli_query($con,$sql11);
		
		$pigeng=$r1[0];
		//fetching Pigmy Kannada Name
		$sql77="select pigdepkan from masterpigmy where 
		bracod='".$_GET['bracod']."' and pigdepeng='".$r1[0]."'";
		$result77=mysqli_query($con,$sql77);
		$row77=mysqli_num_rows($result77);
		if($row77==0)
			$pigkan=0;
		else if($row77==1)
		{
			$r77=mysqli_fetch_array($result77);
			$pigkan=$r77[0]; //pigmy Kannada Name
		}
		while($r11=mysqli_fetch_array($res11))
		{  //PIGMY Agent.no While LOOP
			$crecash5=0;
			$crecont5=0;
			$noofaccnum5=0;
			$vounum5=0;
			$accnum5="<b>Agent: ".$r11[0]."</b>";
			//finding credit  On this Date wrt cash and contra according to agent wise
						$cash=1; //cash
						$sql8="select sum(credit),sum(debit) from pigmyaccountposting where tradat='".$_GET['dat']."' 
						and typofpig='".$r1[0]."' and traby='".$cash."' and agenum='".$r11[0]."'
						and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash5=$r8[0];
						
						$sql9="select sum(credit),sum(debit) from pigmyaccountposting where tradat='".$_GET['dat']."' 
						and typofpig='".$r1[0]."' and traby<>'".$cash."' and agenum='".$r11[0]."'
						and bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont5=$r9[0];
				
			//Fetching Agent Name
				$sql99="select agenameng,agenamkan from createpigmyagent where agenum='".$r11[0]."' and
					bracod='".$_GET['bracod']."' and pigdep='".$r1[0]."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng5=$r99[0];
						$cusnamkan5=$r99[1];
					}

						$cretot5=$crecash5+$crecont5;
						/* $pigeng1=$pigeng." Account Posting";
						$pigkan1=$pigkan." Account Posting"; */
						$pigeng1=$pigeng." ".$engnam[11];
						$pigkan1=$pigkan." ".$kannam[11]; 
					//Inserting a pigmy jama Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					'".$noofaccnum5."','".$vounum5."','".$accnum5."','".$cusnameng5."'
					,'".$cusnamkan5."','".$crecash5."','".$crecont5."','".$cretot5."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
		
					////////////////GETTING PIGMY PART PAYMENT Account wise/////////////////////
					$sql2="select accnum from pigmyaccountposting where bracod='".$_GET['bracod']."'
					and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and
					agenum='".$r11[0]."' group by accnum order by accnum";
					$res2=mysqli_query($con,$sql2);
					$row2=mysqli_num_rows($res2);
					$noofaccnum99=$row2;
					while($r2=mysqli_fetch_array($res2))
					{ 
						
						$sql99="select idnum,vounum from pigmyaccountposting where bracod='".$_GET['bracod']."'
						and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and
						agenum='".$r11[0]."' and accnum='".$r2[0]."'";
						$res99=mysqli_query($con,$sql99);
						while($r99=mysqli_fetch_array($res99))
						{ 
							$debcash5=0;
							$debcont5=0;
							$vounum99=$r99[1];
							$accnum99=$r2[0];
							$sql66="select debit,traby from pigmyaccountposting where idnum='".$r99[0]."' and debit>0";
							$res66=mysqli_query($con,$sql66);
							$r66=mysqli_fetch_array($res66);
							if($r66[1]==1)
								$debcash5=$r66[0];
							else
								$debcont5=$r66[0];
							///////////GETTING CUSTOMER NAME/////////////////
							$cusnam=0;
							$cusnam1=0;
							$sql24="select cusid from depositpigmynew where typofpig='".$r1[0]."' and 
							bracod='".$_GET['bracod']."' and agenum='".$r11[0]."' and accnum='".$r2[0]."'";
							$res24=mysqli_query($con,$sql24);
							$rows=mysqli_num_rows($res24);
							if($rows>0)
							{
								$r24=mysqli_fetch_array($res24);
								$sql67="select cusnameng,cusnamkan from customer where bracod='".$_GET['bracod']."' and
								cusid='".$r24[0]."'";
								$res67=mysqli_query($con,$sql67);
								$rows1=mysqli_num_rows($res67);
								if($rows1>0)
								{
									$r67=mysqli_fetch_array($res67);
									$cusnam=$r67[0];
									$cusnam1=$r67[1];
								}
							}
							/////////////////////////////////////////////////
							$debtot5=$debcash5+$debcont5;
							$pigeng1=$pigeng." ".$engnam[11];
							$pigkan1=$pigkan." ".$kannam[11]; 
							//Inserting a pigmy jama Data into maincashbook table
							$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
							vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
							condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
							'".$noofaccnum99."','".$vounum99."','".$accnum99."','".$cusnam."'
							,'".$cusnam1."',0,0,0
							,'".$debcash5."','".$debcont5."','".$debtot5."',0,0)";
							$result55=mysqli_query($con,$sql55);
							if($result55)
								$x=1;
						}
					}/////////////End Of Account No Loop/////////////////////////////////////
				}///////////end of agent no while loop////////////////////
		}///////////End of pigmy deposit type//////////////////////////////
}
///////////////////2.Pigmy Close
$sql1="select typofpig from depositpigmynew where bracod='".$_GET['bracod']."'
and clodat='".$_GET['dat']."' group by typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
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
			
//RD Agent no While
		$sql11="select agenum from depositpigmynew where bracod='".$_GET['bracod']."'
		and clodat='".$_GET['dat']."' and typofpig='".$r1[0]."' group by agenum";
		$res11=mysqli_query($con,$sql11);
	while($r11=mysqli_fetch_array($res11))
	{  //RD Name While
		$sql2="select accnum from depositpigmynew where bracod='".$_GET['bracod']."'
		and clodat='".$_GET['dat']."' and typofpig='".$r1[0]."' and
        agenum='".$r11[0]."' group by accnum order by accnum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum99=$row2;
		$pigeng7=$r1[0];
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //RD agent No While
				//Fetching voucher number 
				$sql22="select vounum from depositpigmynew where 
				bracod='".$_GET['bracod']."'
				and clodat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
				accnum='".$r2[0]."' and agenum='".$r11[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum99=$r22[0];
				$accnum99=$r2[0];
				
				//Fetching Customer name
				$cusnameng99=0;
				$cusnamkan99=0;
			$sql88="select cusid from depositpigmynew where typofpig='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$r2[0]."' and agenum='".$r11[0]."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99>0)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng99=$r99[0];
						$cusnamkan99=$r99[1];
					}
			}
		
				//Cash 
				$cloamocas99=0;
				$intamocas99=0;
				$comamocas99=0;
				$misccas99=0;
				$cash=1;
		$sql44="select cloamo,intamo,comamo,misc from depositpigmynew where 
		typofpig='".$r1[0]."' and  agenum='".$r11[0]."' and accnum='".$r2[0]."'
		and clodat='".$_GET['dat']."' and bracod='".$_GET['bracod']."'
		and traby='".$cash."'";
		$result44=mysqli_query($con,$sql44); 
		$row11=mysqli_num_rows($result44);
		$r44=mysqli_fetch_array($result44);
		if(!$r44[0]==null)
			$cloamocas99=$r44[0];
		if(!$r44[1]==null)
			$intamocas99=$r44[1];
		if(!$r44[2]==null)
			$comamocas99=$r44[2];
		if(!$r44[3]==null)
			$misccas99=$r44[3];
		
		
		//Contra
		$cloamocont99=0;
		$intamocont99=0;
		$comamocont99=0;
		$misccont99=0;
		$sql42="select cloamo,intamo,comamo,misc from depositpigmynew where 
		typofpig='".$r1[0]."' and  agenum='".$r11[0]."' and  accnum='".$r2[0]."'
		and clodat='".$_GET['dat']."' and bracod='".$_GET['bracod']."'
		and traby<>'".$cash."'";
		$result42=mysqli_query($con,$sql42);
		$row22=mysqli_num_rows($result42);
		$r44=mysqli_fetch_array($result42);
		if(!$r44[0]==null)
			$cloamocont99=$r44[0];
		if(!$r44[1]==null)
			$intamocont99=$r44[1];
		if(!$r44[2]==null)
			$comamocont99=$r44[2];
		if(!$r44[3]==null)
			$misccont99=$r44[3];
		
	if($row11>0 or $row22>0)
	{
		$clotot99=$cloamocas99+$cloamocont99;
		/* $pigeng1=$pigeng7." Close Amt";
		$pigkan1=$pigkan7." Close Amt"; */
		$pigeng1=$pigeng7." ".$engnam[13];
		$pigkan1=$pigkan7." ".$kannam[13]; 
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					1,'".$vounum99."','".$accnum99."','".$cusnameng99."'
					,'".$cusnamkan99."',0,0,0
					,'".$cloamocas99."','".$cloamocont99."','".$clotot99."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
		$inttot99=$intamocas99+$intamocont99;
		/* $pigeng1=$pigeng7."  Int Amt";
		$pigkan1=$pigkan7."  Int Amt"; */
		$pigeng1=$pigeng7." ".$engnam[6];
		$pigkan1=$pigkan7." ".$kannam[6];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					1,'".$vounum99."','".$accnum99."','".$cusnameng99."'
					,'".$cusnamkan99."',0,0,0
					,'".$intamocas99."','".$intamocont99."','".$inttot99."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
		$comtot99=$comamocas99+$comamocont99;
		/* $pigeng1=$pigeng7." Commi Amt";
		$pigkan1=$pigkan7." Commi Amt"; */
		$pigeng1=$pigeng7." ".$engnam[9];
		$pigkan1=$pigkan7." ".$kannam[9];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					1,'".$vounum99."','".$accnum99."','".$cusnameng99."'
					,'".$cusnamkan99."'
					,'".$comamocas99."','".$comamocont99."','".$comtot99."',0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
		$misctot99=$misccas99+$misccont99;
		/* $pigeng1=$pigeng7." Misc Amt";
		$pigkan1=$pigkan7." Misc Amt"; */
		$pigeng1=$pigeng7." ".$engnam[2];
		$pigkan1=$pigkan7." ".$kannam[2];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					1,'".$vounum99."','".$accnum99."','".$cusnameng99."'
					,'".$cusnamkan99."','".$misccas99."','".$misccont99."','".$misctot99."',0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}
			}
			}
		}
	}
}				
///////////////////////////////3.Pigmy Agent Commission
$sql1="select typofpig from pigmyagentcommision where bracod='".$_GET['bracod']."'
and tradat='".$_GET['dat']."' group by typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //PIGMY Name While
		$sql2="select idno from pigmyagentcommision where bracod='".$_GET['bracod']."'
		and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' order by agenum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum6=$row2;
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
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //Pigmy agent No While
				//Fetching voucher number 
				$sql22="select vounum,agenum from pigmyagentcommision where 
				bracod='".$_GET['bracod']."'
				and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
				idno='".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum6=$r22[0];
				$accnum6=$r22[1];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$colcrecash6=0;
						$colcrecont6=0;
						$comcrecash6=0;
						$comcrecont6=0;
						$sql8="select sum(colamo),sum(comamo) from pigmyagentcommision
						where tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
						idno='".$r2[0]."' and traby='".$cash."' and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$colcrecash6=$r8[0];
						if(!$r8[1]==null)
							$comcrecash6=$r8[1];
						
						$sql9="select sum(colamo),sum(comamo) from pigmyagentcommision
						where tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
						idno='".$r2[0]."' and traby<>'".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$colcrecont6=$r9[0];
						if(!$r9[1]==null)
							$comcrecont6=$r9[1];
						
						//Fetching Agent Name name
			
				$sql99="select agenameng,agenamkan from createpigmyagent where 
				agenum='".$accnum6."' and bracod='".$_GET['bracod']."'
				and pigdep='".$r1[0]."' ";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$agenameng6=$r99[0];
						$agenamkan6=$r99[1];
					}
						$coltot6=$colcrecash6+$colcrecont6;
						$comtot6=$comcrecash6+$comcrecont6;
						$pigeng1=$pigeng6. " Agent Coll Amt";
					//Inserting Data into maincashbook table
					/* $sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigeng1."',
					'".$noofaccnum6."','".$vounum6."','".$accnum6."','".$agenameng6."'
					,'".$agenamkan6."','".$colcrecash6."','".$colcrecont6."',
					'".$coltot6."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1; */
					
					/* $pigeng1=$pigeng6." Agent Commission ";
					$pigkan1=$pigkan6." Agent Commission "; */
					$pigeng1=$pigeng6." ".$engnam[10];
					$pigkan1=$pigkan6." ".$kannam[10];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					'".$noofaccnum6."','".$vounum6."','".$accnum6."','".$agenameng6."'
					,'".$agenamkan6."',0,0,0,'".$comcrecash6."','".$comcrecont6."',
					'".$comtot6."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
}
////////////////////////////RD////////////////////////////////////////
//1.Create new RD
$sql1="select typofrd from rddeposit where bracod='".$_GET['bracod']."'
and tradat='".$_GET['dat']."' group by typofrd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
$head="RD";
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //RD Agent no While
		$sql11="select agenum from rddeposit where bracod='".$_GET['bracod']."'
		and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' group by agenum";
		$res11=mysqli_query($con,$sql11);
	while($r11=mysqli_fetch_array($res11))
	{  //RD Name While
		$sql2="select idnum from rddeposit where bracod='".$_GET['bracod']."'
		and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and
        agenum='".$r11[0]."' order by accnum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum7=$row2;
		$rdeng7=$r1[0].": Agent.No ".$r11[0];
		//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where 
			bracod='".$_GET['bracod']."' and rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan7=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan7=$r77[0]; //RD Kannada Name
			}
			$rdkan7=$rdkan7.":  ಏಜೆಂಟ್.ನಂ  ".$r11[0];
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //RD agent No While
				//Fetching voucher number 
				$sql22="select vounum,accnum from rddeposit where 
				bracod='".$_GET['bracod']."'
				and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
				idnum='".$r2[0]."' and agenum='".$r11[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum7=$r22[0];
				$accnum7=$r22[1];
				
				//finding credit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash7=0;
						$crecont7=0;
	
						$sql8="select sum(credit) from rddeposit
						where tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby='".$cash."' and agenum='".$r11[0]."'
						and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash7=$r8[0];
						
						$sql9="select sum(credit) from rddeposit
						where tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby<>'".$cash."' and agenum='".$r11[0]."' 
						and bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont7=$r9[0];
				
			//Fetching Customer name
			$sql88="select cusid from depositrdnew where typofrd='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$accnum7."' and agenum='".$r11[0]."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88>0)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng7=$r99[0];
						$cusnamkan7=$r99[1];
					}
			}
						$cretot7=$crecash7+$crecont7;
						
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng7."','".$rdkan7."',
					'".$noofaccnum7."','".$vounum7."','".$accnum7."','".$cusnameng7."'
					,'".$cusnamkan7."','".$crecash7."','".$crecont7."','".$cretot7."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					// else
					// {
						// $error=mysqli_error($con);
						// echo $error;
					// }
			}
		}
	}
	}
}
//2.RD Agent Commission
$sql1="select typofrd from rdagentcommision where bracod='".$_GET['bracod']."'
and tradat='".$_GET['dat']."' group by typofrd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //RD Name While
		$sql2="select idno from rdagentcommision where bracod='".$_GET['bracod']."'
		and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' order by idno";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum8=$row2;
		$rdeng7=$r1[0];	
		//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where 
			bracod='".$_GET['bracod']."' and rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan7=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan7=$r77[0]; //RD Kannada Name
			}
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //RD agent No While
				//Fetching voucher number 
				$sql22="select vounum,agenum from rdagentcommision where 
				bracod='".$_GET['bracod']."'
				and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
				idno='".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum8=$r22[0];
				$accnum8=$r22[1];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$colcrecash8=0;
						$colcrecont8=0;
						$comcrecash8=0;
						$comcrecont8=0;
						$sql8="select sum(colamo),sum(comamo) from rdagentcommision
						where tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
						idno='".$r2[0]."' and traby='".$cash."' and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
						if(!$result8)
						{
							$error=mysqli_error($con);
							echo $error;
						}
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$colcrecash8=$r8[0];
						if(!$r8[1]==null)
							$comcrecash8=$r8[1];
						
						$sql9="select sum(colamo),sum(comamo) from rdagentcommision
						where tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
						idno='".$r2[0]."' and traby<>'".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$colcrecont8=$r9[0];
						if(!$r9[1]==null)
							$comcrecont8=$r9[1];
						
						//Fetching Agent Name name
			
				$sql99="select agenameng,agenamkan from createrdagent where 
				agenum='".$accnum8."' and bracod='".$_GET['bracod']."'
				and rddep='".$r1[0]."' ";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$agenameng8=$r99[0];
						$agenamkan8=$r99[1];
					}
						$coltot8=$colcrecash8+$colcrecont8;
						$comtot8=$comcrecash8+$comcrecont8;
						$rdeng1=$rdeng7." RD Agent Coll Amt";
					//Inserting Data into maincashbook table
					/* $sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng1."','".$rdeng1."',
					'".$noofaccnum8."','".$vounum8."','".$accnum8."','".$agenameng8."'
					,'".$agenamkan8."','".$colcrecash8."','".$colcrecont8."',
					'".$coltot8."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1; */
					
					/* $rdeng1=$rdeng7." Agent Commission";
					$rdkan1=$rdkan7." Agent Commission"; */
					$rdeng1=$rdeng7." ".$engnam[10];
					$rdkan1=$rdkan7." ".$kannam[10];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng1."','".$rdkan1."',
					'".$noofaccnum8."','".$vounum8."','".$accnum8."','".$agenameng8."'
					,'".$agenamkan8."',0,0,0,'".$comcrecash8."','".$comcrecont8."',
					'".$comtot8."'
					,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
}
//3.RD close
$sql1="select typofrd from depositrdnew where bracod='".$_GET['bracod']."'
and clodat='".$_GET['dat']."' group by typofrd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //RD Agent no While
		$sql11="select agenum from depositrdnew where bracod='".$_GET['bracod']."'
		and clodat='".$_GET['dat']."' and typofrd='".$r1[0]."' group by agenum";
		$res11=mysqli_query($con,$sql11);
	while($r11=mysqli_fetch_array($res11))
	{  //RD Name While
		$sql2="select accnum from depositrdnew where bracod='".$_GET['bracod']."'
		and clodat='".$_GET['dat']."' and typofrd='".$r1[0]."' and
        agenum='".$r11[0]."' group by accnum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum9=$row2;
		$rdeng7=$r1[0].": Agent.No ".$r11[0];
		//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where 
			bracod='".$_GET['bracod']."' and rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan7=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan7=$r77[0]; //RD Kannada Name
			}
			$rdkan7=$rdkan7.":  ಏಜೆಂಟ್.ನಂ  ".$r11[0];
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //RD agent No While
				//Fetching voucher number 
				$sql22="select vounum from depositrdnew where 
				bracod='".$_GET['bracod']."'
				and clodat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
				accnum='".$r2[0]."' and agenum='".$r11[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum9=$r22[0];
				$accnum9=$r2[0];
				
				//Fetching Customer name
			$sql88="select cusid from depositrdnew where typofrd='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$r2[0]."' and agenum='".$r11[0]."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88>0)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng9=$r99[0];
						$cusnamkan9=$r99[1];
					}
			}
					
				
				$cash=1; //Cash 
				$cloamocas9=0;
				$intamocas9=0;
				$comamocas9=0;
				$misccas9=0;
		$sql44="select cloamo,intamo,comamo,misc from depositrdnew where 
		typofrd='".$r1[0]."' and  agenum='".$r11[0]."' and accnum='".$r2[0]."'
		and clodat='".$_GET['dat']."' and bracod='".$_GET['bracod']."'
		and wittraby='".$cash."'";
		$result44=mysqli_query($con,$sql44); 
		$row1=mysqli_num_rows($result44);
		$r44=mysqli_fetch_array($result44);
		if(!$r44[0]==null)
			$cloamocas9=$r44[0];
		if(!$r44[1]==null)
			$intamocas9=$r44[1];
		if(!$r44[2]==null)
			$comamocas9=$r44[2];
		if(!$r44[3]==null)
			$misccas9=$r44[3];
		
		
		//Contra
		$cloamocont9=0;
		$intamocont9=0;
		$comamocont9=0;
		$misccont9=0;
		$sql42="select cloamo,intamo,comamo,misc from depositrdnew where 
		typofrd='".$r1[0]."' and  agenum='".$r11[0]."' and  accnum='".$r2[0]."'
		and clodat='".$_GET['dat']."' and bracod='".$_GET['bracod']."'
		and wittraby<>'".$cash."'";
		$result42=mysqli_query($con,$sql42);
		$row2=mysqli_num_rows($result42);
		$r44=mysqli_fetch_array($result42);
		if(!$r44[0]==null)
			$cloamocont9=$r44[0];
		if(!$r44[1]==null)
			$intamocont9=$r44[1];
		if(!$r44[2]==null)
			$comamocont9=$r44[2];
		if(!$r44[3]==null)
			$misccont9=$r44[3];
		
	if($row1>0 or $row2>0)
	{
		$clotot9=$cloamocas9+$cloamocont9;
		/* $rdeng1=$rdeng7." Close Amt";
		$rdkan1=$rdkan7." Close Amt"; */
		$rdeng1=$rdeng7." ".$engnam[13];
					$rdkan1=$rdkan7." ".$kannam[13];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng1."','".$rdkan1."',
					1,'".$vounum9."','".$accnum9."','".$cusnameng9."'
					,'".$cusnamkan9."',0,0,0
					,'".$cloamocas9."','".$cloamocont9."','".$clotot9."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
		$inttot9=$intamocas9+$intamocont9;
		/* $rdeng1=$rdeng7." Interest Amount";
		$rdkan1=$rdkan7." Interest Amount"; */
		$rdeng1=$rdeng7." ".$engnam[6];
					$rdkan1=$rdkan7." ".$kannam[6];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng1."','".$rdkan1."',
					1,'".$vounum9."','".$accnum9."','".$cusnameng9."'
					,'".$cusnamkan9."',0,0,0
					,'".$intamocas9."','".$intamocont9."','".$inttot9."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
		$comtot9=$comamocas9+$comamocont9;
		$rdeng1=$rdeng7." Commission Amt";
					//Inserting Data into maincashbook table
					/* $sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng1."','".$rdeng1."',
					1,'".$vounum9."','".$accnum9."','".$cusnameng9."'
					,'".$cusnamkan9."',0,0,0
					,'".$comamocas9."','".$comamocont9."','".$comtot9."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1; */
					
		$misctot9=$misccas9+$misccont9;
		/* $rdeng1=$rdeng7. " Misc Amt";
		$rdkan1=$rdkan7. " Misc Amt"; */
		$rdeng1=$rdeng7." ".$engnam[2];
					$rdkan1=$rdkan7." ".$kannam[2];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng1."','".$rdkan1."',
					1,'".$vounum9."','".$accnum9."','".$cusnameng9."'
					,'".$cusnamkan9."',0,0,0
					,'".$misccas9."','".$misccont9."','".$misctot9."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}
			}
		}
	}
	}
}
/////////////////////Installment Loan////////////////////////
$sql1="select typofloa from instalment_loan_tran where bracod='".$_GET['bracod']."'
and casdat='".$_GET['dat']."' group by typofloa";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select idnum from instalment_loan_tran where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."'  and typofloa='".$r1[0]."' order by loanum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum11=$row2;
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
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //TD No While
		//Fetching voucher number
		$vounum11=0;		
		$sql22="select vounum,loanum from instalment_loan_tran where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
		idnum='".$r2[0]."' ";
		$res22=mysqli_query($con,$sql22);
		$r22=mysqli_fetch_array($res22);
		if(!$r22[0]==null)
		$vounum11=$r22[0];
		$accnum11=$r22[1];
		
		//Fetching Customer name
			$sql88="select cusid from installmentloan where typofloa='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and loanum='".$accnum11."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng11=$r99[0];
						$cusnamkan11=$r99[1];
					}
			}
		
		//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash11=0;
						$crecont11=0;
						$debcash11=0;
						$debcont11=0;
						$intcas11=0;
						$panintcas11=0;
						$miscas11=0;
						$intcont11=0;
						$panintcont11=0;
						$miscont11=0;
						$sql8="select sum(loapaid),sum(witamt),sum(intpaid),
						sum(panintpaid),sum(misc) from instalment_loan_tran where 
						casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby='".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash11=$r8[0];
						if(!$r8[1]==null)
							$debcash11=$r8[1];
						if(!$r8[2]==null)
							$intcas11=$r8[2];
						if(!$r8[3]==null)
							$panintcas11=$r8[3];
						if(!$r8[4]==null)
							$miscas11=$r8[4];
						
						$sql9="select sum(loapaid),sum(witamt),sum(intpaid),
						sum(panintpaid),sum(misc) from instalment_loan_tran where 
						casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby<>'".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont11=$r9[0];
						if(!$r9[1]==null)
							$debcont11=$r9[1];
						if(!$r9[2]==null)
							$intcont11=$r9[2];
						if(!$r9[3]==null)
							$panintcont11=$r9[3];
						if(!$r9[4]==null)
							$miscont11=$r9[4];
						
						
						$cretot11=$crecash11+$crecont11;
						$debtot11=$debcash11+$debcont11;
						$head="Installment Loan";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$loaeng11."','".$loakan11."',
					'".$noofaccnum11."','".$vounum11."','".$accnum11."','".$cusnameng11."'
					,'".$cusnamkan11."','".$crecash11."','".$crecont11."','".$cretot11."'
					,'".$debcash11."','".$debcont11."','".$debtot11."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					//crecont11==0
					$inttot11=$intcas11+$intcont11;
				if(!$inttot11==0)
				{
					//Inserting Data into maincashbook table
					/* $heanam=$loaeng11." Int Amt";
					$heanamkan=$loakan11." Int Amt"; */
					$heanam=$loaeng11." ".$engnam[6];
					$heanamkan=$loakan11." ".$kannam[6];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum11."','".$vounum11."','".$accnum11."','".$cusnameng11."'
					,'".$cusnamkan11."','".$intcas11."','".$intcont11."','".$inttot11."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
				$paninttot11=$panintcas11+$panintcont11;
				if(!$paninttot11==0)
				{					
					//Inserting Data into maincashbook table
					/* $heanam=$loaeng11." Pan Int Amt";
					$heanamkan=$loakan11." Pan Int Amt"; */
					$heanam=$loaeng11." ".$engnam[8];
					$heanamkan=$loakan11." ".$kannam[8];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum11."','".$vounum11."','".$accnum11."','".$cusnameng11."'
					,'".$cusnamkan11."','".$panintcas11."','".$panintcont11."',
					'".$paninttot11."',0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
				$mistot11=$miscas11+$miscont11;
				if(!$mistot11==0)
				{
					//Inserting Data into maincashbook table
					/* $heanam=$loaeng11." Misc Amt";
					$heanamkan=$loakan11." Misc Amt"; */
					$heanam=$loaeng11." ".$engnam[2];
					$heanamkan=$loakan11." ".$kannam[2];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum11."','".$vounum11."','".$accnum11."','".$cusnameng11."'
					,'".$cusnamkan11."','".$miscas11."','".$miscont11."','".$mistot11."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
		
			}
		}
	}
}
/////////////////////Non-Installment Loan////////////////////////
$sql1="select typofloa from noninstalment_loan_tran where bracod='".$_GET['bracod']."'
and casdat='".$_GET['dat']."' group by typofloa";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select idnum from noninstalment_loan_tran where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."'  and typofloa='".$r1[0]."' order by loanum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum22=$row2;
		$loaeng22=$r1[0];
		//fetching kannada name of depotype 
		$typofloa=2;
		$sql4="select loanamkan from loanmaster where loanameng='".$r1[0]."' 
		and bracod='".$_GET['bracod']."' and typofloa='".$typofloa."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4==1)
		{
			$r4=mysqli_fetch_array($result4);
			$loakan22=$r4[0];
		}
		else if($row4==0)
			$loakan22=0;
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //TD No While
		//Fetching voucher number
		$vounum11=0;		
		$sql22="select vounum,loanum from noninstalment_loan_tran where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
		idnum='".$r2[0]."' ";
		$res22=mysqli_query($con,$sql22);
		$r22=mysqli_fetch_array($res22);
		if(!$r22[0] ==null) $vounum22=$r22[0];
		$accnum22=$r22[1];

		//Fetching Customer name
			$sql88="select cusid from noninstallmentloan where typofloa='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and loanum='".$accnum22."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng22=$r99[0];
						$cusnamkan22=$r99[1];
					}
			}
		
		//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash22=0;
						$crecont22=0;
						$debcash22=0;
						$debcont22=0;
						$intcas22=0;
						$panintcas22=0;
						$miscas22=0;
						$intcont22=0;
						$panintcont22=0;
						$miscont22=0;
						$sql8="select sum(loapaid),sum(witamt),sum(intpaid),
						sum(panintpaid),sum(misc) from noninstalment_loan_tran where 
						casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby='".$cash."' and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash22=$r8[0];
						if(!$r8[1]==null)
							$debcash22=$r8[1];
						if(!$r8[2]==null)
							$intcas22=$r8[2];
						if(!$r8[3]==null)
							$panintcas22=$r8[3];
						if(!$r8[4]==null)
							$miscas22=$r8[4];
						
						$sql9="select sum(loapaid),sum(witamt),sum(intpaid),
						sum(panintpaid),sum(misc) from noninstalment_loan_tran where 
						casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby<>'".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont22=$r9[0];
						if(!$r9[1]==null)
							$debcont22=$r9[1];
						if(!$r9[2]==null)
							$intcont22=$r9[2];
						if(!$r9[3]==null)
							$panintcont22=$r9[3];
						if(!$r9[4]==null)
							$miscont22=$r9[4];
						
						
						$cretot22=$crecash22+$crecont22;
						$debtot22=$debcash22+$debcont22;
						$head="Non-Installment Loan";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$loaeng22."','".$loakan22."',
					'".$noofaccnum22."','".$vounum22."','".$accnum22."','".$cusnameng22."'
					,'".$cusnamkan22."','".$crecash22."','".$crecont22."','".$cretot22."'
					,'".$debcash22."','".$debcont22."','".$debtot22."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					//crecont11==0
					$inttot22=$intcas22+$intcont22;
				if(!$inttot22==0)
				{
					//Inserting Data into maincashbook table
					/* $heanam=$loaeng22. " Int Amt";
					$heanamkan=$loakan22. " Int Amt"; */
					$heanam=$loaeng22." ".$engnam[6];
					$heanamkan=$loakan22." ".$kannam[6];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum22."','".$vounum22."','".$accnum22."','".$cusnameng22."'
					,'".$cusnamkan22."','".$intcas22."','".$intcont22."','".$inttot22."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
				$paninttot22=$panintcas22+$panintcont22;
				if(!$paninttot22==0)
				{					
					//Inserting Data into maincashbook table
					/* $heanam=$loaeng22. " Pan Int Amt";
					$heanamkan=$loakan22. " Pan Int Amt"; */
					$heanam=$loaeng22." ".$engnam[8];
					$heanamkan=$loakan22." ".$kannam[8];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum22."','".$vounum22."','".$accnum22."','".$cusnameng22."'
					,'".$cusnamkan22."','".$panintcas22."','".$panintcont22."',
					'".$paninttot22."',0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
				$mistot22=$miscas22+$miscont22;
				if(!$mistot22==0)
				{
					//Inserting Data into maincashbook table
					/* $heanam=$loaeng22." Misc Amt";
					$heanamkan=$loakan22." Misc Amt"; */
					$heanam=$loaeng22." ".$engnam[2];
					$heanamkan=$loakan22." ".$kannam[2];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum22."','".$vounum22."','".$accnum22."','".$cusnameng22."'
					,'".$cusnamkan22."','".$miscas22."','".$miscont22."','".$mistot22."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
		
			}
		}
	}
}
/////////////////////Deposit Loan////////////////////////
$sql1="select typofloa from deposit_loan_tran where bracod='".$_GET['bracod']."'
and casdat='".$_GET['dat']."' group by typofloa";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select idnum from deposit_loan_tran where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."'  and typofloa='".$r1[0]."' order by loanum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum33=$row2;
		$loaeng33=$r1[0]." Loan";
		
		////////Fetching Kannada name
		$sql12="select loahea from depositeloannew where typofloa='".$r1[0]."'";
		$result12=mysqli_query($con,$sql12);
		$r12=mysqli_fetch_array($result12);
		if($r12[0]==1)  //TD
		{
			$sql4="select terdepnamkan from mastertermdeposite where terdepnameng='".$r1[0]."'";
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
			$sql4="select fixdepnamkan from masterfd where fixdepnameng='".$r1[0]."' ";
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
			$sql77="select pigdepkan from masterpigmy where  pigdepeng='".$r1[0]."'";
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
			$sql77="select rddepkan from masterrd where rddepeng='".$r1[0]."'";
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
		$kan=$kan." ಸಾಲ";
		////////////////end of kannada////////////////////////////
		
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //TD No While
		//Fetching voucher number
		$vounum11=0;		
		$sql22="select vounum,loanum from deposit_loan_tran where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
		idnum='".$r2[0]."' ";
		$res22=mysqli_query($con,$sql22);
		$r22=mysqli_fetch_array($res22);
		if(!$r22[0]==null)
		$vounum33=$r22[0];
		$accnum33=$r22[1];
		
		//Fetching Customer name
			$sql88="select cusid from depositeloannew where typofloa='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and loanum='".$accnum33."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng33=$r99[0];
						$cusnamkan33=$r99[1];
					}
			}
		
		//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash33=0;
						$crecont33=0;
						$debcash33=0;
						$debcont33=0;
						$intcas33=0;
						$panintcas33=0;
						$miscas33=0;
						$intcont33=0;
						$panintcont33=0;
						$miscont33=0;
						$sql8="select sum(loapaid),sum(witamt),sum(intpaid),
						sum(panintpaid),sum(misc) from deposit_loan_tran where 
						casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby='".$cash."' and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash33=$r8[0];
						if(!$r8[1]==null)
							$debcash33=$r8[1];
						if(!$r8[2]==null)
							$intcas33=$r8[2];
						if(!$r8[3]==null)
							$panintcas33=$r8[3];
						if(!$r8[4]==null)
							$miscas33=$r8[4];
						
						$sql9="select sum(loapaid),sum(witamt),sum(intpaid),
						sum(panintpaid),sum(misc) from deposit_loan_tran where 
						casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby<>'".$cash."'  and
						bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont33=$r9[0];
						if(!$r9[1]==null)
							$debcont33=$r9[1];
						if(!$r9[2]==null)
							$intcont33=$r9[2];
						if(!$r9[3]==null)
							$panintcont33=$r9[3];
						if(!$r9[4]==null)
							$miscont33=$r9[4];
						
						
						$cretot33=$crecash33+$crecont33;
						$debtot33=$debcash33+$debcont33;
						$head="Depsoit Loan";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$loaeng33."','".$kan."',
					'".$noofaccnum33."','".$vounum33."','".$accnum33."','".$cusnameng33."'
					,'".$cusnamkan33."','".$crecash33."','".$crecont33."','".$cretot33."'
					,'".$debcash33."','".$debcont33."','".$debtot33."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					//crecont11==0
					$inttot33=$intcas33+$intcont33;
				if(!$inttot33==0)
				{
					//Inserting Data into maincashbook table
					//$heanam=$loaeng33." Int Amt";
					$heanam=$loaeng33." ".$engnam[6];
					$heanamkan=$kan." ".$kannam[6];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum33."','".$vounum33."','".$accnum33."','".$cusnameng33."'
					,'".$cusnamkan33."','".$intcas33."','".$intcont33."','".$inttot33."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
				$paninttot33=$panintcas33+$panintcont33;
				if(!$paninttot33==0)
				{					
					//Inserting Data into maincashbook table
					//$heanam=$loaeng33." Pan Int Amt";
					$heanam=$loaeng33." ".$engnam[8];
					$heanamkan=$kan." ".$kannam[8];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum33."','".$vounum33."','".$accnum33."','".$cusnameng33."'
					,'".$cusnamkan33."','".$panintcas33."','".$panintcont33."',
					'".$paninttot33."',0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
				$mistot33=$miscas33+$miscont33;
				if(!$mistot33==0)
				{
					//Inserting Data into maincashbook table
					//$heanam=$loaeng33." Misc Amt";
					$heanam=$loaeng33." ".$engnam[2];
					$heanamkan=$kan." ".$kannam[2];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum33."','".$vounum33."','".$accnum33."','".$cusnameng33."'
					,'".$cusnamkan33."','".$miscas33."','".$miscont33."','".$mistot33."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
		
			}
		}
	}
}
//////////////////////Bank Transaction///////////////////////////
$sql1="select bannameng from banktransaction where casdat='".$_GET['dat']."' group by bannameng order by bannameng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //bank Transaction head  While
		$sql11="select acctypeng from banktransaction where casdat='".$_GET['dat']."' group by acctypeng order by acctypeng";
		$res11=mysqli_query($con,$sql11);
	while($r11=mysqli_fetch_array($res11))
	{  //bank Transaction sub-head  While
		$sql2="select accnameng from banktransaction where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and bannameng='".$r1[0]."' and
        acctypeng='".$r11[0]."' group by accnameng order by accnameng";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum44=$row2;
		$heaeng44=$r1[0]." ".$r11[0];
		//fetching bank Transaction head  Kannada Name
			$sql77="select bannamkan from createbankmaster where bannameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$heakan44=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$heakan44=$r77[0]; //Head Kannada Name
			}
			
			$subeng44=$r11[0];
		//fetching bank Transaction head  Kannada Name
			$sql77="select acctypkan from createbankaccounttype where acctypeng='".$r11[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$subkan44=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$subkan44=$r77[0]; //Sub-Head Kannada Name
			}
			$heakan44=$heakan44." ".$subkan44;
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //bank Transaction accnam  While
				$acceng44=$r2[0];
				//fetching bank Transaction head  Kannada Name
				$sql77="select accnamkan from createbankaccountname where 
				bracod='".$_GET['bracod']."' and accnameng='".$r2[0]."' and
				 acctypeng='".$r11[0]."' and bannameng='".$r1[0]."'";
				$result77=mysqli_query($con,$sql77);
				$row77=mysqli_num_rows($result77);
				if($row77==0)
					$acckan44=0;
				else if($row77==1)
				{
					$r77=mysqli_fetch_array($result77);
					$acckan44=$r77[0]; //Acc Kannada Name
				}
				$sqlsel="select idnum from banktransaction where bracod='".$_GET['bracod']."'
				and casdat='".$_GET['dat']."' and bannameng='".$r1[0]."' and
				acctypeng='".$r11[0]."' and accnameng='".$r2[0]."' order by accnameng";
				$resu=mysqli_query($con,$sqlsel);
			while($r2u=mysqli_fetch_array($resu))
			{ //bank Transaction idnum  While	
				//Fetching voucher number 
				$sql22="select vounum,nar from banktransaction where 
				bracod='".$_GET['bracod']."' and casdat='".$_GET['dat']."' and 
				bannameng='".$r1[0]."' and accnameng='".$r2[0]."' and 
				acctypeng='".$r11[0]."' and idnum='".$r2u[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum44=$r22[0];
				$accnum44=$r2[0];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash44=0;
						$crecont44=0;
						$debcash44=0;
						$debcont44=0;
						$sql8="select sum(cre),sum(deb) from banktransaction
						where casdat='".$_GET['dat']."' and bannameng='".$r1[0]."' and 
						accnameng='".$r2[0]."' and traby='".$cash."' and acctypeng='".$r11[0]."'
						and bracod='".$_GET['bracod']."' and idnum='".$r2u[0]."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash44=$r8[0];
						if(!$r8[1]==null)
							$debcash44=$r8[1];
						
						$sql9="select sum(cre),sum(deb) from banktransaction
						where casdat='".$_GET['dat']."' and bannameng='".$r1[0]."' and 
						accnameng='".$r2[0]."' and traby<>'".$cash."' and acctypeng='".$r11[0]."'
						and bracod='".$_GET['bracod']."' and idnum='".$r2u[0]."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont44=$r9[0];
						if(!$r9[1]==null)
							$debcont44=$r9[1];
						
						//Inserting Data into maincashbook table
						$cretot44=$crecash44+$crecont44;
						$debtot44=$debcash44+$debcont44;
						$head="Bank Transaction";
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$noofaccnum44."','".$vounum44."','".$r2[0]."','".$r22[1]."'
					,0,'".$crecash44."','".$crecont44."','".$cretot44."'
					,'".$debcash44."','".$debcont44."','".$debtot44."',0,
					0)";
					$result55=mysqli_query($con,$sql55);
				}	
			}
		}
	}
	}
}
//////////////////////Other Transaction///////////////////////////
$sql1="select heanameng from otherstransaction where bracod='".$_GET['bracod']."'
and casdat='".$_GET['dat']."' group by heanameng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //Other Transaction head  While
		$sql11="select subnameng from otherstransaction where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' group by subnameng";
		$res11=mysqli_query($con,$sql11);
	while($r11=mysqli_fetch_array($res11))
	{  //Other Transaction sub-head  While
		$sql2="select accnameng from otherstransaction where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' and
        subnameng='".$r11[0]."' group by accnameng";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum44=$row2;
		$heaeng44=$r1[0];
		//fetching Other Transaction head  Kannada Name
			$sql77="select heanamkan from createotherhead where 
			bracod='".$_GET['bracod']."' and heanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$heakan44=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$heakan44=$r77[0]; //Head Kannada Name
			}
			
			$subeng44=$r11[0];
		//fetching Other Transaction head  Kannada Name
			$sql77="select subnamkan from createothersubhead where 
			bracod='".$_GET['bracod']."' and subnameng='".$r11[0]."' and
			selheanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$subkan44=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$subkan44=$r77[0]; //Sub-Head Kannada Name
			}
			
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //Other Transaction accnam  While
		$acceng44=$r2[0];
		//fetching Other Transaction head  Kannada Name
			$sql77="select accnamkan from createotheraccount where 
			bracod='".$_GET['bracod']."' and accnameng='".$r2[0]."' and
			 selsubnameng='".$r11[0]."' and selheanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$acckan44=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$acckan44=$r77[0]; //Acc Kannada Name
			}
			$sqlsel="select idnum from otherstransaction where 
				bracod='".$_GET['bracod']."' and casdat='".$_GET['dat']."' and 
				heanameng='".$r1[0]."' and accnameng='".$r2[0]."' and 
				subnameng='".$r11[0]."' order by nar";
				$resu=mysqli_query($con,$sqlsel);
			while($r2u=mysqli_fetch_array($resu))
			{ //bank Transaction idnum  While
				//Fetching voucher number 
				$sql22="select vounum,nar from otherstransaction where 
				bracod='".$_GET['bracod']."' and casdat='".$_GET['dat']."' and 
				heanameng='".$r1[0]."' and accnameng='".$r2[0]."' and 
				subnameng='".$r11[0]."' and idnum='".$r2u[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum44=$r22[0];
				$accnum44=$r2[0];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash44=0;
						$crecont44=0;
						$debcash44=0;
						$debcont44=0;
						$sql8="select sum(cre),sum(deb) from otherstransaction
						where casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' and 
						accnameng='".$r2[0]."' and traby='".$cash."' and subnameng='".$r11[0]."'
						and bracod='".$_GET['bracod']."' and idnum='".$r2u[0]."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash44=$r8[0];
						if(!$r8[1]==null)
							$debcash44=$r8[1];
						
						$sql9="select sum(cre),sum(deb) from otherstransaction
						where casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' and 
						accnameng='".$r2[0]."' and traby<>'".$cash."' and subnameng='".$r11[0]."'
						and bracod='".$_GET['bracod']."' and idnum='".$r2u[0]."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont44=$r9[0];
						if(!$r9[1]==null)
							$debcont44=$r9[1];
						
						//Inserting Data into maincashbook table
						$cretot44=$crecash44+$crecont44;
						$debtot44=$debcash44+$debcont44;
						$head="Other Transaction";
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$noofaccnum44."','".$vounum44."','".$r22[1]."',0
					,0,'".$crecash44."','".$crecont44."','".$cretot44."'
					,'".$debcash44."','".$debcont44."','".$debtot44."','".$subeng44."',
					'".$subkan44."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
			}
		}
	}
	}
}
//////////////////////Income And Expanse///////////////////////////
$sql1="select heanameng from incomeexpense where bracod='".$_GET['bracod']."'
and casdat='".$_GET['dat']."' group by heanameng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  
		//Income And Expanse head  While
		$sql2="select subnameng from incomeexpense where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' group by subnameng";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum55=$row2;
		$heaeng55=$r1[0];
		//fetching Income And Expanse  head  Kannada Name
			$sql77="select incexpheanamkan from incomeexpensehead where 
			bracod='".$_GET['bracod']."' and incexpheanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$heakan55=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$heakan55=$r77[0]; //Head Kannada Name
			}
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ 
			//Income And Expanse sub-head  While
			$subeng55=$r2[0];
			//fetching Income And Expanse sub-head  Kannada Name
			$sql77="select incexpsubnamkan from incomeexpensesubhead where 
			bracod='".$_GET['bracod']."' and incexpsubnameng='".$r2[0]."' and
			heanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$subkan55=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$subkan55=$r77[0]; //Sub-Head Kannada Name
			}
			$sqlsel="select idnum from incomeexpense where 
				bracod='".$_GET['bracod']."' and casdat='".$_GET['dat']."' and 
				heanameng='".$r1[0]."'  and subnameng='".$r2[0]."' order by nar";
				$resu=mysqli_query($con,$sqlsel);
			while($r2u=mysqli_fetch_array($resu))
			{ //bank Transaction idnum  While
				//Fetching voucher number 
				$sql22="select vounum,nar from incomeexpense where 
				bracod='".$_GET['bracod']."' and casdat='".$_GET['dat']."' and 
				heanameng='".$r1[0]."'  and subnameng='".$r2[0]."' and idnum='".$r2u[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum55=$r22[0];
				$accnum55=$r2[0];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash55=0;
						$crecont55=0;
						$debcash55=0;
						$debcont55=0;
						$sql8="select sum(incom),sum(expence) from incomeexpense
						where casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' 
						and traby='".$cash."' and subnameng='".$r2[0]."' and
						bracod='".$_GET['bracod']."' and idnum='".$r2u[0]."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash55=$r8[0];
						if(!$r8[1]==null)
							$debcash55=$r8[1];
						
						$sql9="select sum(incom),sum(expence) from incomeexpense
						where casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' and 
						 traby<>'".$cash."' and subnameng='".$r2[0]."' and 
						 bracod='".$_GET['bracod']."' and idnum='".$r2u[0]."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont55=$r9[0];
						if(!$r9[1]==null)
							$debcont55=$r9[1];
						
						//Inserting Data into maincashbook table
						$cretot55=$crecash55+$crecont55;
						$debtot55=$debcash55+$debcont55;
						$head="Income And Expense";
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heaeng55."','".$heakan55."',
					'".$noofaccnum55."','".$vounum55."','".$r22[1]."',0
					,0,'".$crecash55."','".$crecont55."','".$cretot55."'
					,'".$debcash55."','".$debcont55."','".$debtot55."','".$subeng55."',
					'".$subkan55."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
	}
}
//////////////////////Carrire lod profit and loss///////////////////////////
$sql1="select headname,heakan from carrierprofitorloss where bracod='".$_GET['bracod']."' group by headname";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	$noofaccnum44=$row1;
	while($r1=mysqli_fetch_array($res1))
	{  
		$heaeng44="Carrier-Old Profit/Loss";
		$heakan44="Carrier-Old Profit/Loss";
				$vounum44=0;
				$accnum44=0;
				
				$sqlsel="select idno from profitorloss_tran where casdat='".$_GET['dat']."' and heanam='".$r1[0]."'  
						and bracod='".$_GET['bracod']."' order by heanam";
				$resu=mysqli_query($con,$sqlsel);
			while($r2u=mysqli_fetch_array($resu))
			{ //bank Transaction idnum  While
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash44=0;
						$crecont44=0;
						$debcash44=0;
						$debcont44=0;
						$sql8="select sum(credit),sum(debit) from profitorloss_tran where casdat='".$_GET['dat']."' and 
						heanam='".$r1[0]."' and bracod='".$_GET['bracod']."' and idno='".$r2u[0]."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecont44=$r8[0];
						if(!$r8[1]==null)
							$debcont44=$r8[1];
						
						//Inserting Data into maincashbook table
						$cretot44=$crecash44+$crecont44;
						$debtot44=$debcash44+$debcont44;
						$head="Carrier";
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$noofaccnum44."','".$vounum44."',0,'".$r1[0]."','".$r1[1]."','".$crecash44."','".$crecont44."','".$cretot44."'
					,'".$debcash44."','".$debcont44."','".$debtot44."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
	}
}
//////////////////////SB Interest///////////////////////////
$sql1="select typofsb from sbinterest where bracod='".$_GET['bracod']."' group by typofsb order by typofsb";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	$noofaccnum44=$row1;
	while($r1=mysqli_fetch_array($res1))
	{  
		$heaeng44=$r1[0]." ".$engnam[6];
		//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where 
			bracod='".$_GET['bracod']."' and deptypeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$sbkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$sbkan=$r77[0]; //SB Kannada Name
			}
				$heakan44=$sbkan." ".$kannam[6];
				$vounum44=0;
				$accnum44=0;
				
				$sqlsel="select idno from sbinterest where dat='".$_GET['dat']."' and typofsb='".$r1[0]."'  
						and bracod='".$_GET['bracod']."' order by typofsb";
				$resu=mysqli_query($con,$sqlsel);
			while($r2u=mysqli_fetch_array($resu))
			{ //bank Transaction idnum  While
				
				//finding credit AND Debit On this Date wrt cash and contra
						$debcont44=0;
						$sql8="select sum(amo) from sbinterest where dat='".$_GET['dat']."' and typofsb='".$r1[0]."'  
						and bracod='".$_GET['bracod']."' and idno='".$r2u[0]."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcont44=$r8[0];
						
						//Inserting Data into maincashbook table
						$head="SB interest";
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$noofaccnum44."','".$vounum44."','".$accnum44."',0,0,0,0,0
					,0,'".$debcont44."','".$debcont44."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
	}
} 
/////////////////////////end of all transactions//////////////////////////////////
}///////////////end of order by account.no////////////////////////////////////////
else   //order by vounum////////////////////////////////////
{
	//////////////////////////Share///////////////////////////////////////////////
$sql1="select shanam from sharetran where bracod='".$_GET['bracod']."'
and dat='".$_GET['dat']."' group by shanam";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //Share Name While
		$sql2="select idnum from sharetran where bracod='".$_GET['bracod']."'
		and dat='".$_GET['dat']."' and shanam='".$r1[0]."' order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofshanum=$row2;
		$shaeng=$r1[0];
		
		//fetching share Kannada Name
			$sql77="select shanamkan from mastershare where 
			bracod='".$_GET['bracod']."' and shanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$shakan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$shakan=$r77[0]; //share Kannada Name
			}

		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //Share No While
				//Fetching voucher number 
				$sql22="select vounum,shanum from sharetran where bracod='".$_GET['bracod']."'
				and dat='".$_GET['dat']."' and shanam='".$r1[0]."' and idnum=
				'".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum=$r22[0];
				$shanum=$r22[1];
				
						//finding credit AND Debit On this Date wrt cash and contra
						/////////CREDIT//////////////
						$cre=1; //credit
						$cash=1; //cash
						$crecash=0;
						$entcas=0;
						$sercas=0;
						$miscas=0;
						$crecont=0;
						$entcont=0;
						$sercont=0;
						$miscont=0;
						$sql8="select sum(facval*numofsha),sum(entfee),sum(sercha),
						sum(mis)from sharetran where 
						debcre='".$cre."' and dat='".$_GET['dat']."' and
						shanam='".$r1[0]."' and idnum='".$r2[0]."' and 
						traby='".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash=$r8[0];
						if(!$r8[1]==null)
							$entcas=$r8[1];
						if(!$r8[2]==null)
							$sercas=$r8[2];
						if(!$r8[3]==null)
							$miscas=$r8[3];
						
						
						$cont=2; //contra
						$sql9="select sum(facval*numofsha),sum(entfee),sum(sercha),
						sum(mis)from sharetran where 
						debcre='".$cre."' and dat='".$_GET['dat']."' and
						shanam='".$r1[0]."' and idnum='".$r2[0]."' and 
						traby<>'".$cash."' ";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
							if(!$r9[0]==null)
							$crecont=$r9[0];
						if(!$r9[1]==null)
							$entcont=$r9[1];
						if(!$r9[2]==null)
							$sercont=$r9[2];
						if(!$r9[3]==null)
							$miscont=$r9[3];
						
						///////////////DEBIT/////////////////////
						$deb=2; //debit
						$debcash=0;
						$debcont=0;
						$sql10="select sum(facval*numofsha) from sharetran where 
						debcre='".$deb."' and dat='".$_GET['dat']."' and
						shanam='".$r1[0]."' and idnum='".$r2[0]."' and 
						traby='".$cash."'";
						$result10=mysqli_query($con,$sql10);
							$r10=mysqli_fetch_array($result10);
							if(!$r10[0]==null)
							$debcash=$r10[0];
							
						$sql11="select sum(facval*numofsha) from sharetran where 
						debcre='".$deb."' and dat='".$_GET['dat']."' and
						shanam='".$r1[0]."' and idnum='".$r2[0]."' and 
						traby<>'".$cash."'";
						$result11=mysqli_query($con,$sql11);
							$r11=mysqli_fetch_array($result11);
							if(!$r11[0]==null)
							$debcont=$r11[0];
						
			//Fetching Customer name
			$sql88="select cusid from newshare where selsha='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and shanum='".$shanum."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng=$r99[0];
						$cusnamkan=$r99[1];
					}
			}
						$cretot=$crecash+$crecont;
						$debtot=$debcash+$debcont;
						$head="Share";
					//Inserting Data into maincashbook table
			if($cretot>0 || $debtot>0)
			{
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$shaeng."','".$shakan."',
					'".$noofshanum."','".$vounum."','".$shanum."','".$cusnameng."'
					,'".$cusnamkan."','".$crecash."','".$crecont."','".$cretot."'
					,'".$debcash."','".$debcont."','".$debtot."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
					
					/* $heanam=$shaeng." Enterence Fee";
					$heanamkan=$shakan." Enterence Fee"; */
					$heanam=$shaeng." ".$engnam[0];
					$heanamkan=$shakan." ".$kannam[0];
					$enttot=$entcas+$entcont;
					if($enttot>0)
					{
						$sql66="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
						vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
						condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
						'".$noofshanum."','".$vounum."','".$shanum."','".$cusnameng."'
						,'".$cusnamkan."','".$entcas."','".$entcont."','".$enttot."'
						,0,0,0,0,0)";
						$result66=mysqli_query($con,$sql66);
						if($result66)
							$x=1;
					}
					
					/* $heanam=$shaeng." Service Charge";
					$heanamkan=$shakan." Service Charge"; */
					$heanam=$shaeng." ".$engnam[1];
					$heanamkan=$shakan." ".$kannam[1];
					$sertot=$sercas+$sercont;
					if($sertot>0)
					{
						$sql77="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
						vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
						condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
						'".$noofshanum."','".$vounum."','".$shanum."','".$cusnameng."'
						,'".$cusnamkan."','".$sercas."','".$sercont."','".$sertot."'
						,0,0,0,0,0)";
						$result77=mysqli_query($con,$sql77);
						if($result77)
							$x=1;
					}
					
					/* $heanam=$shaeng." Misc";
					$heanamkan=$shakan." Misc"; */
					$heanam=$shaeng." ".$engnam[2];
					$heanamkan=$shakan." ".$kannam[2];
					$mistot=$miscas+$miscont;
					if($mistot>0)
					{
						$sql33="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
						vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
						condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
						'".$noofshanum."','".$vounum."','".$shanum."','".$cusnameng."'
						,'".$cusnamkan."','".$miscas."','".$miscont."','".$mistot."'
						,0,0,0,0,0)";
						$result33=mysqli_query($con,$sql33);
						if($result33)
							$x=1;
					}
					
			}//End of Share No while
		}
	}//End of Share Name while
	//Sending Data Array1 and Array2
}
	
////////////////////////////////////SB Transaction////////////////////////////
$sql1="select typofsb from sbtra where bracod='".$_GET['bracod']."'
and dat='".$_GET['dat']."' group by typofsb";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select idnum from sbtra where bracod='".$_GET['bracod']."'
		and dat='".$_GET['dat']."' and typofsb='".$r1[0]."' order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum=$row2;
		$sbeng=$r1[0];
		//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where 
			bracod='".$_GET['bracod']."' and deptypeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$sbkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$sbkan=$r77[0]; //SB Kannada Name
			}
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //SB No While
				//Fetching voucher number 
				$sql22="select vounum,accnum from sbtra where bracod='".$_GET['bracod']."'
				and dat='".$_GET['dat']."' and typofsb='".$r1[0]."' and idnum=
				'".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum1=$r22[0];
				$accnum=$r22[1];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash1=0;
						$crecont1=0;
						$debcash1=0;
						$debcont1=0;
						$sql8="select sum(credit),sum(debit) from sbtra where 
						dat='".$_GET['dat']."' and typofsb='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby='".$cash."'  and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash1=$r8[0];
						if(!$r8[1]==null)
							$debcash1=$r8[1];
						
						$sql9="select sum(credit),sum(debit) from sbtra where 
						dat='".$_GET['dat']."' and typofsb='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby<>'".$cash."'
						and bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont1=$r9[0];
						if(!$r9[1]==null)
							$debcont1=$r9[1];
						
						//Fetching Customer name
			$sql88="select cusid from depositsbnew where typofsb='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$accnum."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng1=$r99[0];
						$cusnamkan1=$r99[1];
					}
			}
						$cretot1=$crecash1+$crecont1;
						$debtot1=$debcash1+$debcont1;
						$head="SB";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$sbeng."','".$sbkan."',
					'".$noofaccnum."','".$vounum1."','".$accnum."','".$cusnameng1."'
					,'".$cusnamkan1."','".$crecash1."','".$crecont1."','".$cretot1."'
					,'".$debcash1."','".$debcont1."','".$debtot1."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
}
////////////////////////////////////SB ACCOUNT////////////////////////////
$sql1="select typofsb from depositsbnew where bracod='".$_GET['bracod']."'
and depdat='".$_GET['dat']."' group by typofsb";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select accnum from depositsbnew where bracod='".$_GET['bracod']."'
		and depdat='".$_GET['dat']."' and typofsb='".$r1[0]."' group by accnum order by accnum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum=$row2;
		$sbeng=$r1[0];
		//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where 
			bracod='".$_GET['bracod']."' and deptypeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$sbkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$sbkan=$r77[0]; //SB Kannada Name
			}
			
		if($row2>0)
		{
			
			while($r2=mysqli_fetch_array($res2))
			{ //SB No While
				//Fetching voucher number 
				/* $sql22="select vounum from sbtra where bracod='".$_GET['bracod']."'
				and dat='".$_GET['dat']."' and typofsb='".$r1[0]."' and accnum=
				'".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22); */
				$vounum1=0;
				$accnum=$r2[0];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$pasfee=0;
						$entfee=0;
						$mis=0;
						$sql8="select sum(pasfee),sum(entfee),sum(mis) from depositsbnew where 
						depdat='".$_GET['dat']."' and typofsb='".$r1[0]."' and 
						accnum='".$r2[0]."'  and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$pasfee=$r8[0];
						if(!$r8[1]==null)
							$entfee=$r8[1];
						if(!$r8[2]==null)
							$mis=$r8[2];
						
						//Fetching Customer name
			$sql88="select cusid from depositsbnew where typofsb='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$r2[0]."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng1=$r99[0];
						$cusnamkan1=$r99[1];
					}
			}
			
						$head="SB";
						//1.Passbook Fee
						$sbeng1=$sbeng." ".$engnam[3];
						$sbkan1=$sbkan." ".$kannam[3];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$sbeng1."','".$sbkan1."',
					'".$noofaccnum."','".$vounum1."','".$accnum."','".$cusnameng1."'
					,'".$cusnamkan1."','".$pasfee."',0,'".$pasfee."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
						//2.Enterence Fee
						$sbeng2=$sbeng." ".$engnam[0];
						$sbkan2=$sbkan." ".$kannam[0];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$sbeng2."','".$sbkan2."',
					'".$noofaccnum."','".$vounum1."','".$accnum."','".$cusnameng1."'
					,'".$cusnamkan1."','".$entfee."',0,'".$entfee."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					//3.Miscellaneous
						$sbeng3=$sbeng." ".$engnam[2];
						$sbkan3=$sbkan." ".$kannam[2];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$sbeng3."','".$sbkan3."',
					'".$noofaccnum."','".$vounum1."','".$accnum."','".$cusnameng1."'
					,'".$cusnamkan1."','".$mis."',0,'".$mis."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
}
////////////////////////////////////TERM DEPOSIT ACCOUNT////////////////////////////
$sql1="select typofterm from deposittermnew where bracod='".$_GET['bracod']."'
and (casdat='".$_GET['dat']."' or witdat='".$_GET['dat']."') 
 group by typofterm";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select idno from deposittermnew where bracod='".$_GET['bracod']."' and typofterm='".$r1[0]."'
		and (casdat='".$_GET['dat']."' or witdat='".$_GET['dat']."') order by opevounum,clovounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum2=$row2;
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
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //TD No While
				//Fetching voucher number
				$vounum2=0;		
				$sql22="select opevounum,accnum from deposittermnew where bracod='".$_GET['bracod']."'
				 and typofterm='".$r1[0]."' and idno='".$r2[0]."' ";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				if(!$r22[0]==null)
				$vounum2=$r22[0];
				$accnum2=$r22[1];
		//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash2=0;
						$crecont2=0;
						$debcash2=0;
						$debcont2=0;
						$misamocas=0;
						$misamocont=0;
						$intamocas=0;
						$intamocont=0;
						$sbintamocas=0;
						$sbintamocont=0;
						////////////////////////CASH//////////////////////
					/* if(($casdat==$_GET['dat'] and $witdat==$_GET['dat'])
						or ($casdat==$_GET['dat'] and $witdat=="1986-01-01")) */
						$sql8="select sum(depamo) from deposittermnew 
						where casdat='".$_GET['dat']."' 
						and typofterm='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						idno='".$r2[0]."' and traby='".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash2=$r8[0];
					
						$sql8="select sum(witamo),sum(misamo),sum(witintamo) 
						,sum(sbintamo) from deposittermnew where  witdat='".$_GET['dat']."' 
						and typofterm='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						idno='".$r2[0]."' and wittraby='".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcash2=$r8[0];
						/* if(!$r8[1]==null)
							$misamocas=$r8[1]; */
						if(!$r8[2]==null)
							$intamocas=$r8[2];
						if(!$r8[3]==null)
							$sbintamocas=$r8[3];
					
						///////////////CONTRA////////////////////
					
						$sql8="select sum(depamo) from deposittermnew 
						where casdat='".$_GET['dat']."' 
						and typofterm='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						idno='".$r2[0]."' and traby<>'".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecont2=$r8[0];
					
						$sql8="select sum(witamo),sum(misamo),sum(witintamo) 
						,sum(sbintamo) from deposittermnew where  witdat='".$_GET['dat']."' 
						and typofterm='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						idno='".$r2[0]."' and wittraby<>'".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcont2=$r8[0];
						/* if(!$r8[1]==null)
							$misamocont=$r8[1]; */
						if(!$r8[2]==null)
							$intamocont=$r8[2];
						if(!$r8[3]==null)
							$sbintamocont=$r8[3];
						

			//Fetching Customer name
			$sql88="select cusid from deposittermnew where typofterm='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$accnum2."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88>0)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng2=$r99[0];
						$cusnamkan2=$r99[1];
					}
			}
						$cretot2=$crecash2+$crecont2;
						$debtot2=$debcash2+$debcont2;
						$head="TD";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$tereng."','".$terkan."',
					'".$noofaccnum2."','".$vounum2."','".$accnum2."','".$cusnameng2."'
					,'".$cusnamkan2."','".$crecash2."','".$crecont2."','".$cretot2."'
					,'".$debcash2."','".$debcont2."','".$debtot2."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
				
					//MIS
					/* $heanam=$tereng." Misc";
					$heanamkan=$terkan." Misc"; */
					//It is Commented becuase It is MIS Amount of MIS Account not a Miscellaneous amt
					/* $heanam=$tereng." ".$engnam[2];
					$heanamkan=$terkan." ".$kannam[2];
					$mistot=$misamocas+$misamocont;
				if($mistot>0)
				{
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum2."','".$vounum2."','".$accnum2."','".$cusnameng2."'
					,'".$cusnamkan2."',0,0,0
					,'".$misamocas."','".$misamocont."','".$mistot."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				} */
					
					//Interest Amount 
					/* $heanam=$tereng." Interest Amount";
					$heanamkan=$terkan." Interest Amount"; */
					$heanam=$tereng." ".$engnam[6];
					$heanamkan=$terkan." ".$kannam[6];
					$inttot=$intamocas+$intamocont;
				if($inttot>0)
				{
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum2."','".$vounum2."','".$accnum2."','".$cusnameng2."'
					,'".$cusnamkan2."',0,0,0
					,'".$intamocas."','".$intamocont."','".$inttot."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
					
					//SB Interest AMount
					/* $heanam=$tereng." SB Interest Amount";
					$heanamkan=$terkan." SB Interest Amount"; */
					$heanam=$tereng." ".$engnam[7];
					$heanamkan=$terkan." ".$kannam[7];
					$sbinttot=$sbintamocas+$sbintamocont;
				if($sbinttot>0)
				{
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum2."','".$vounum2."','".$accnum2."','".$cusnameng2."'
					,'".$cusnamkan2."',0,0,0
					,'".$sbintamocas."','".$sbintamocont."','".$sbinttot."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
			}
		}
	}
}
////////////////////////MIS Transaction//////////////////////////////////////////////
$sql1="select typofterm from mistransaction where bracod='".$_GET['bracod']."'
and casdat='".$_GET['dat']."' group by typofterm";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //PIGMY Name While
		$sql2="select idno from mistransaction where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and typofterm='".$r1[0]."'  order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum4=$row2;
		$miseng=$r1[0];
		//fetching kannada name of depotype 
		$sql4="select terdepnamkan from mastertermdeposite where 
		terdepnameng='".$r1[0]."' and bracod='".$_GET['bracod']."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4==1)
		{
			$r4=mysqli_fetch_array($result4);
			$miskan=$r4[0];
		}
		else if($row4==0)
			$miskan=0;
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //account No While
				//Fetching voucher number 
				$sql22="select vounum,accnum from mistransaction where bracod='".$_GET['bracod']."' and casdat='".$_GET['dat']."'
				and typofterm='".$r1[0]."' and idno='".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum4=$r22[0];
				$accnum4=$r22[1];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$debcash4=0;
						$debcont4=0;
						$sql8="select sum(traamo) from mistransaction
						where casdat='".$_GET['dat']."' and typofterm='".$r1[0]."' and 
						idno='".$r2[0]."' and traby='".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcash4=$r8[0];
						
						$sql9="select sum(traamo) from mistransaction
						where casdat='".$_GET['dat']."' and typofterm='".$r1[0]."' and 
						idno='".$r2[0]."' and traby<>'".$cash."' and
						bracod='".$_GET['bracod']."'						";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$debcont4=$r9[0];
						
						//Fetching Customer name
			$sql88="select cusid from deposittermnew where typofterm='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$accnum4."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88>0)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng2=$r99[0];
						$cusnamkan2=$r99[1];
					}
			}
			
						$debtot4=$debcash4+$debcont4;
						$head="MIS";
						/* $pigeng1=$miseng." MIS Transaction";
						$pigkan1=$miskan." MIS Transaction"; */
						$pigeng1=$miseng." ".$engnam[4];
					$pigkan1=$miskan." ".$kannam[4];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					'".$noofaccnum4."','".$vounum4."','".$accnum4."','".$cusnameng2."'
					,'".$cusnamkan2."',0,0,0
					,'".$debcash4."','".$debcont4."','".$debtot4."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
}
////////////////////////////////////Fixed DEPOSIT ACCOUNT////////////////////////////
$sql1="select typoffd from depositfdnew where bracod='".$_GET['bracod']."'
and (casdat='".$_GET['dat']."' or witdat='".$_GET['dat']."') 
 group by typoffd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select idno from depositfdnew where bracod='".$_GET['bracod']."'
		and (casdat='".$_GET['dat']."' or witdat='".$_GET['dat']."') and 
		typoffd='".$r1[0]."' order by opevounum,clovounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum3=$row2;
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
		if($row2>0)
		{
			
			while($r2=mysqli_fetch_array($res2))
			{ //TD No While
		//Fetching voucher number
		$vounum2=0;		
		$sql22="select opevounum,accnum from depositfdnew where bracod='".$_GET['bracod']."'
		and (casdat='".$_GET['dat']."' or witdat='".$_GET['dat']."') and typoffd='".$r1[0]."' and
		idno='".$r2[0]."' ";
		$res22=mysqli_query($con,$sql22);
		$r22=mysqli_fetch_array($res22);
		if(!$r22[0]==null)
		$vounum3=$r22[0];
		$accnum3=$r22[1];
//finding credit AND Debit On this Date wrt cash and contra
						
						$crecash3=0;
						$crecont3=0;
						$debcash3=0;
						$debcont3=0;
						$creintcas3=0;
						$creintcont3=0;
						$debintcas3=0;
						$debintcont3=0;
						$sbintamocas3=0;
						$sbintamocont3=0;
						////////////////////////CASH//////////////////////
					/* if(($casdat3==$_GET['dat'] and $witdat3==$_GET['dat'])
						or ($casdat3==$_GET['dat'] and $witdat3=="1986-01-01")) */
						$cash=1; //cash
						$sql8="select sum(depamo) from depositfdnew where casdat='".$_GET['dat']."' 
						and typoffd='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						idno='".$r2[0]."' and traby='".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash3=$r8[0];
					
						$intamt=0;
						$sql8="select sum(witamo),sum(witintamo),sum(sbintamo),sum(matamo) from depositfdnew where 
						witdat='".$_GET['dat']."' and typoffd='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						idno='".$r2[0]."' and wittraby='".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcash3=$r8[0];
						if(!$r8[1]==null)
						{
							if($r8[1]>0)
								$debintcas3=$r8[1];
							else
								$creintcas3=$r8[1]-($r8[1]*2);
							$intamt=$r8[1];
						}
						if(!$r8[2]==null)
							$sbintamocas3=$r8[2];
						
						
						$sql8="select sum(depamo) from depositfdnew where casdat='".$_GET['dat']."' 
						and typoffd='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						idno='".$r2[0]."' and traby<>'".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecont3=$r8[0];
						
						$intamt1=0;
						$sql8="select sum(witamo),sum(witintamo) ,sum(sbintamo),sum(matamo) from depositfdnew where 
						witdat='".$_GET['dat']."' and typoffd='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						idno='".$r2[0]."' and wittraby<>'".$cash."' ";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcont3=$r8[0];
						if(!$r8[1]==null)
						{
							if($r8[1]>0)
								$debintcont3=$r8[1];
							else
								$creintcont3=$r8[1]-($r8[1]*2);
							$intamt1=$r8[1];
						}
						if(!$r8[2]==null)
							$sbintamocont3=$r8[2];
						
						$sql9="select matdat,witdat from depositfdnew where 
						witdat='".$_GET['dat']."' and typoffd='".$r1[0]."' and bracod='".$_GET['bracod']."' and
						accnum='".$accnum3."' ";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if($r9[1]>=$r9[0])
						{
								$crecont3=$crecont3+$intamt; //wit int amt
								$crecont3=$crecont3+$intamt1; //wit int amt
								$debcash3=$debcash3+$intamt;
								$debcont3=$debcont3+$intamt1;
								$debintcont3=$debintcont3+$debintcas3;
								$debintcas3=0;
						}
					

			//Fetching Customer name
			$sql88="select cusid from depositfdnew where typoffd='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$accnum3."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88>0)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng3=$r99[0];
						$cusnamkan3=$r99[1];
					}
			}
						$cretot3=$crecash3+$crecont3;
						$debtot3=$debcash3+$debcont3;
						$head="FD";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$fdeng."','".$fdkan."',
					'".$noofaccnum3."','".$vounum3."','".$accnum3."','".$cusnameng3."'
					,'".$cusnamkan3."','".$crecash3."','".$crecont3."','".$cretot3."'
					,'".$debcash3."','".$debcont3."','".$debtot3."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
				
					//Interest Amount 
					/* $heanam=$fdeng." Interest Amount";
					$heanamkan=$fdkan." Interest Amount"; */
					$heanam=$fdeng." ".$engnam[6];
					$heanamkan=$fdkan." ".$kannam[6];
					$debinttot3=$debintcont3+$debintcas3;
					$creinttot3=$creintcont3+$creintcas3;
				if($creinttot3!=0 || $debinttot3!=0)
				{
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum3."','".$vounum3."','".$accnum3."','".$cusnameng3."'
					,'".$cusnamkan3."','".$creintcas3."','".$creintcont3."','".$creinttot3."','".$debintcas3."',
					'".$debintcont3."','".$debinttot3."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
					
					//SB Interest Amount
					/* $heanam=$fdeng." SB Interest Amount";
					$heanamkan=$fdkan." SB Interest Amount"; */
					$heanam=$fdeng." ".$engnam[7];
					$heanamkan=$fdkan." ".$kannam[7];
					$sbinttot3=$sbintamocas3+$sbintamocont3;
				if($sbinttot3>0)
				{
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum3."','".$vounum3."','".$accnum3."','".$cusnameng3."'
					,'".$cusnamkan3."',0,0,0
					,'".$sbintamocas3."','".$sbintamocont3."','".$sbinttot3."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
			}
		}
	}
}
////////////////////////////////FD provision///////////////////////////////////////
$sql1="select typoffd from fdprovision where bracod='".$_GET['bracod']."'
and prodat='".$_GET['dat']."' group by typoffd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
$head="FD provision";
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  
		$sql2="select idnum from fdprovision where bracod='".$_GET['bracod']."'
		and prodat='".$_GET['dat']."' and typoffd='".$r1[0]."'  order by idnum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum7=$row2;
		$fdeng7=$r1[0];
		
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
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //RD agent No While
				//Fetching voucher number 
				/* $sql22="select vounum from rddeposit where 
				bracod='".$_GET['bracod']."'
				and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
				accnum='".$r2[0]."' and agenum='".$r11[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22); */
				$vounum7=0;
				
				
				//finding credit On this Date wrt cash and contra
						$cash=1; //cash
						$debcash7=0;
						$debcont7=0;
						$crecash7=0;
						$crecont7=0;
	
						$sql8="select intamo,accnum from fdprovision
						where prodat='".$_GET['dat']."' and typoffd='".$r1[0]."' and 
						idnum='".$r2[0]."' and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcont7=$r8[0];
							$crecont7=$r8[0];
						
						$accnum7=$r8[1];
						
						/* $sql9="select sum(intmo) from fdprovision
						where prodat='".$_GET['dat']."' and typoffd='".$r1[0]."' and 
						accnum='".$r2[0]."' and traby<>'".$cash."' and bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$debcont7=$r9[0]; */
				
			//Fetching Customer name
			$sql88="select cusid from depositfdnew where typoffd='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$accnum7."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88>0)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng3=$r99[0];
						$cusnamkan3=$r99[1];
					}
			}
						$debtot7=$debcash7+$debcont7;
						$cretot7=$crecash7+$crecont7;
						
					//Inserting Data into maincashbook table
					$heanam=$fdeng7." ".$engnam[5];
					$heanamkan=$fdkan." ".$kannam[5];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum7."',0,'".$accnum7."','".$cusnameng3."'
					,'".$cusnamkan3."',0,0,0,'".$debcash7."','".$debcont7."',
					'".$debtot7."'
					,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
					//////////////Int amount Principle jamma///////////
					$head="FD";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$fdeng7."','".$fdkan."',
					'".$noofaccnum7."',0,'".$accnum7."','".$cusnameng3."'
					,'".$cusnamkan3."','".$crecash7."','".$crecont7."','".$cretot7."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					
			}
	}
	}
}
///////////////////////////////PIGMY//////////////////////////////////////////////
//1.Pigmy Agent Posting
$sql1="select typofpig from pigmyagentposting where bracod='".$_GET['bracod']."'
and tradat='".$_GET['dat']."' group by typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
$head="Pigmy";
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //PIGMY Name While
		$sql2="select idno from pigmyagentposting where bracod='".$_GET['bracod']."'
		and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum4=$row2;
		$pigeng=$r1[0];
		//fetching Pigmy Kannada Name
			$sql77="select pigdepkan from masterpigmy where 
			bracod='".$_GET['bracod']."' and pigdepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$pigkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$pigkan=$r77[0]; //pigmy Kannada Name
			}
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //Pigmy agent No While
				//Fetching voucher number 
				$sql22="select vounum,agenum from pigmyagentposting where 
				bracod='".$_GET['bracod']."'
				and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
				idno='".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum4=$r22[0];
				$accnum4=$r22[1];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash4=0;
						$crecont4=0;
						$debcash4=0;
						$debcont4=0;
						$sql8="select sum(credit),sum(debit) from pigmyagentposting
						where tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
						idno='".$r2[0]."' and traby='".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash4=$r8[0];
						if(!$r8[1]==null)
							$debcash4=$r8[1];
						
						$sql9="select sum(credit),sum(debit) from pigmyagentposting
						where tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
						idno='".$r2[0]."' and traby<>'".$cash."' and
						bracod='".$_GET['bracod']."'						";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont4=$r9[0];
						if(!$r9[1]==null)
							$debcont4=$r9[1];
						
						//Fetching Agent Name name
			
				$sql99="select agenameng,agenamkan from createpigmyagent where 
				agenum='".$accnum4."' and bracod='".$_GET['bracod']."'
				and pigdep='".$r1[0]."' ";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$agenameng4=$r99[0];
						$agenamkan4=$r99[1];
					}
						$cretot4=$crecash4+$crecont4;
						$debtot4=$debcash4+$debcont4;
						
						/* $pigeng1=$pigeng." Agent Posting";
						$pigkan1=$pigkan." Agent Posting"; */
						$pigeng1=$pigeng." ".$engnam[12];
						$pigkan1=$pigkan." ".$kannam[12]; 
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					'".$noofaccnum4."','".$vounum4."','".$accnum4."','".$agenameng4."'
					,'".$agenamkan4."','".$crecash4."','".$crecont4."','".$cretot4."'
					,'".$debcash4."','".$debcont4."','".$debtot4."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
}
//1.Pigmy Account Posting
$sql1="select typofpig from pigmyaccountposting where bracod='".$_GET['bracod']."'
and tradat='".$_GET['dat']."' group by typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{   //PIGMY Name While
		$sql11="select agenum from pigmyaccountposting where bracod='".$_GET['bracod']."'
		and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."'  group by agenum order by vounum";
		$res11=mysqli_query($con,$sql11);
		$pigeng=$r1[0];
		
		//fetching Pigmy Kannada Name
		$sql77="select pigdepkan from masterpigmy where 
		bracod='".$_GET['bracod']."' and pigdepeng='".$r1[0]."'";
		$result77=mysqli_query($con,$sql77);
		$row77=mysqli_num_rows($result77);
		if($row77==0)
			$pigkan=0;
		else if($row77==1)
		{
			$r77=mysqli_fetch_array($result77);
			$pigkan=$r77[0]; //pigmy Kannada Name
		}
		while($r11=mysqli_fetch_array($res11))
		{  //PIGMY Agent no While
			$crecash5=0;
			$crecont5=0;
			$noofaccnum5=0;
			$vounum5=0;
			$accnum5="<b>Agent: ".$r11[0]."</b>";
			//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$sql8="select sum(credit),sum(debit) from pigmyaccountposting where tradat='".$_GET['dat']."' 
						and typofpig='".$r1[0]."' and traby='".$cash."' and agenum='".$r11[0]."'
						and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash5=$r8[0];
						
						$sql9="select sum(credit),sum(debit) from pigmyaccountposting where tradat='".$_GET['dat']."' 
						and typofpig='".$r1[0]."' and traby<>'".$cash."' and agenum='".$r11[0]."'
						and bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont5=$r9[0];
				
			//Fetching Agent Name
				$sql99="select agenameng,agenamkan from createpigmyagent where agenum='".$r11[0]."' and
					bracod='".$_GET['bracod']."' and pigdep='".$r1[0]."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng5=$r99[0];
						$cusnamkan5=$r99[1];
					}

						$cretot5=$crecash5+$crecont5;
						/* $pigeng1=$pigeng." Account Posting";
						$pigkan1=$pigkan." Account Posting"; */
						$pigeng1=$pigeng." ".$engnam[11];
						$pigkan1=$pigkan." ".$kannam[11]; 
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					'".$noofaccnum5."','".$vounum5."','".$accnum5."','".$cusnameng5."'
					,'".$cusnamkan5."','".$crecash5."','".$crecont5."','".$cretot5."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					////////////////GETTING PIGMY PART PAYMENT Account wise/////////////////////
					$sql2="select accnum from pigmyaccountposting where bracod='".$_GET['bracod']."'
					and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and
					agenum='".$r11[0]."' group by accnum order by vounum";
					$res2=mysqli_query($con,$sql2);
					$row2=mysqli_num_rows($res2);
					$noofaccnum99=$row2;
					while($r2=mysqli_fetch_array($res2))
					{ 
						$sql99="select idnum,vounum from pigmyaccountposting where bracod='".$_GET['bracod']."'
						and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and
						agenum='".$r11[0]."' and accnum='".$r2[0]."'";
						$res99=mysqli_query($con,$sql99);
						while($r99=mysqli_fetch_array($res99))
						{
							$debcash5=0;
							$debcont5=0;
							$vounum99=$r99[1];
							$accnum99=$r2[0];
							$sql66="select debit,traby from pigmyaccountposting where idnum='".$r99[0]."'
							and debit>0";
							$res66=mysqli_query($con,$sql66);
							$r66=mysqli_fetch_array($res66);
							if($r66[1]==1)
								$debcash5=$r66[0];
							else
								$debcont5=$r66[0];
							///////////GETTING CUSTOMER NAME/////////////////
							$cusnam=0;
							$cusnam1=0;
							$sql24="select cusid from depositpigmynew where typofpig='".$r1[0]."' and 
							bracod='".$_GET['bracod']."' and agenum='".$r11[0]."' and accnum='".$r2[0]."'";
							$res24=mysqli_query($con,$sql24);
							$rows=mysqli_num_rows($res24);
							if($rows>0)
							{
								$r24=mysqli_fetch_array($res24);
								$sql67="select cusnameng,cusnamkan from customer where bracod='".$_GET['bracod']."' and
								cusid='".$r24[0]."'";
								$res67=mysqli_query($con,$sql67);
								$rows1=mysqli_num_rows($res67);
								if($rows1>0)
								{
									$r67=mysqli_fetch_array($res67);
									$cusnam=$r67[0];
									$cusnam1=$r67[1];
								}
							}
							/////////////////////////////////////////////////
							$debtot5=$debcash5+$debcont5;
							$pigeng1=$pigeng." ".$engnam[11];
							$pigkan1=$pigkan." ".$kannam[11]; 
							//Inserting a pigmy jama Data into maincashbook table
							$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
							vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
							condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
							'".$noofaccnum99."','".$vounum99."','".$accnum99."','".$cusnam."'
							,'".$cusnam1."',0,0,0
							,'".$debcash5."','".$debcont5."','".$debtot5."',0,0)";
							$result55=mysqli_query($con,$sql55);
							if($result55)
								$x=1;
						}
					}
				//////////////////////////////////////////////////
		}
	}///////End of Agent loop
}
///////////////////2.Pigmy Close
$sql1="select typofpig from depositpigmynew where bracod='".$_GET['bracod']."'
and clodat='".$_GET['dat']."' group by typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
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
			
//RD Agent no While
		$sql11="select agenum from depositpigmynew where bracod='".$_GET['bracod']."'
		and clodat='".$_GET['dat']."' and typofpig='".$r1[0]."' group by agenum";
		$res11=mysqli_query($con,$sql11);
	while($r11=mysqli_fetch_array($res11))
	{  //RD Name While
		$sql2="select accnum from depositpigmynew where bracod='".$_GET['bracod']."'
		and clodat='".$_GET['dat']."' and typofpig='".$r1[0]."' and
        agenum='".$r11[0]."' group by accnum order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum99=$row2;
		$pigeng7=$r1[0];
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //RD agent No While
				//Fetching voucher number 
				$sql22="select vounum from depositpigmynew where 
				bracod='".$_GET['bracod']."'
				and clodat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
				accnum='".$r2[0]."' and agenum='".$r11[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum99=$r22[0];
				$accnum99=$r2[0];
				
				//Fetching Customer name
				$cusnameng99=0;
						$cusnamkan99=0;
			$sql88="select cusid from depositpigmynew where typofpig='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$r2[0]."' and agenum='".$r11[0]."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99>0)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng99=$r99[0];
						$cusnamkan99=$r99[1];
					}
			}
		
				//Cash 
				$cloamocas99=0;
				$intamocas99=0;
				$comamocas99=0;
				$misccas99=0;
				$cash=1;
		$sql44="select cloamo,intamo,comamo,misc from depositpigmynew where 
		typofpig='".$r1[0]."' and  agenum='".$r11[0]."' and accnum='".$r2[0]."'
		and clodat='".$_GET['dat']."' and bracod='".$_GET['bracod']."'
		and traby='".$cash."'";
		$result44=mysqli_query($con,$sql44); 
		$row11=mysqli_num_rows($result44);
		$r44=mysqli_fetch_array($result44);
		if(!$r44[0]==null)
			$cloamocas99=$r44[0];
		if(!$r44[1]==null)
			$intamocas99=$r44[1];
		if(!$r44[2]==null)
			$comamocas99=$r44[2];
		if(!$r44[3]==null)
			$misccas99=$r44[3];
		
		
		//Contra
		$cloamocont99=0;
		$intamocont99=0;
		$comamocont99=0;
		$misccont99=0;
		$sql42="select cloamo,intamo,comamo,misc from depositpigmynew where 
		typofpig='".$r1[0]."' and  agenum='".$r11[0]."' and  accnum='".$r2[0]."'
		and clodat='".$_GET['dat']."' and bracod='".$_GET['bracod']."'
		and traby<>'".$cash."'";
		$result42=mysqli_query($con,$sql42);
		$row22=mysqli_num_rows($result42);
		$r44=mysqli_fetch_array($result42);
		if(!$r44[0]==null)
			$cloamocont99=$r44[0];
		if(!$r44[1]==null)
			$intamocont99=$r44[1];
		if(!$r44[2]==null)
			$comamocont99=$r44[2];
		if(!$r44[3]==null)
			$misccont99=$r44[3];
		
	if($row11>0 or $row22>0)
	{
		$clotot99=$cloamocas99+$cloamocont99;
		/* $pigeng1=$pigeng7." Close Amt";
		$pigkan1=$pigkan7." Close Amt"; */
		$pigeng1=$pigeng7." ".$engnam[13];
		$pigkan1=$pigkan7." ".$kannam[13]; 
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					1,'".$vounum99."','".$accnum99."','".$cusnameng99."'
					,'".$cusnamkan99."',0,0,0
					,'".$cloamocas99."','".$cloamocont99."','".$clotot99."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
		$inttot99=$intamocas99+$intamocont99;
		/* $pigeng1=$pigeng7."  Int Amt";
		$pigkan1=$pigkan7."  Int Amt"; */
		$pigeng1=$pigeng7." ".$engnam[6];
		$pigkan1=$pigkan7." ".$kannam[6];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					1,'".$vounum99."','".$accnum99."','".$cusnameng99."'
					,'".$cusnamkan99."',0,0,0
					,'".$intamocas99."','".$intamocont99."','".$inttot99."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
		$comtot99=$comamocas99+$comamocont99;
		/* $pigeng1=$pigeng7." Commi Amt";
		$pigkan1=$pigkan7." Commi Amt"; */
		$pigeng1=$pigeng7." ".$engnam[9];
		$pigkan1=$pigkan7." ".$kannam[9];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					1,'".$vounum99."','".$accnum99."','".$cusnameng99."'
					,'".$cusnamkan99."'
					,'".$comamocas99."','".$comamocont99."','".$comtot99."',0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
		$misctot99=$misccas99+$misccont99;
		/* $pigeng1=$pigeng7." Misc Amt";
		$pigkan1=$pigkan7." Misc Amt"; */
		$pigeng1=$pigeng7." ".$engnam[2];
		$pigkan1=$pigkan7." ".$kannam[2];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					1,'".$vounum99."','".$accnum99."','".$cusnameng99."'
					,'".$cusnamkan99."'
					,'".$misccas99."','".$misccont99."','".$misctot99."',0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}
			}
			}
		}
	}
}				
///////////////////////////////3.Pigmy Agent Commission
$sql1="select typofpig from pigmyagentcommision where bracod='".$_GET['bracod']."'
and tradat='".$_GET['dat']."' group by typofpig";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //PIGMY Name While
		$sql2="select idno from pigmyagentcommision where bracod='".$_GET['bracod']."'
		and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum6=$row2;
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
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //Pigmy agent No While
				//Fetching voucher number 
				$sql22="select vounum,agenum from pigmyagentcommision where 
				bracod='".$_GET['bracod']."'
				and tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
				idno='".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum6=$r22[0];
				$accnum6=$r22[1];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$colcrecash6=0;
						$colcrecont6=0;
						$comcrecash6=0;
						$comcrecont6=0;
						$sql8="select sum(colamo),sum(comamo) from pigmyagentcommision
						where tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
						idno='".$r2[0]."' and traby='".$cash."' and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$colcrecash6=$r8[0];
						if(!$r8[1]==null)
							$comcrecash6=$r8[1];
						
						$sql9="select sum(colamo),sum(comamo) from pigmyagentcommision
						where tradat='".$_GET['dat']."' and typofpig='".$r1[0]."' and 
						idno='".$r2[0]."' and traby<>'".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$colcrecont6=$r9[0];
						if(!$r9[1]==null)
							$comcrecont6=$r9[1];
						
						//Fetching Agent Name name
			
				$sql99="select agenameng,agenamkan from createpigmyagent where 
				agenum='".$accnum6."' and bracod='".$_GET['bracod']."'
				and pigdep='".$r1[0]."' ";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$agenameng6=$r99[0];
						$agenamkan6=$r99[1];
					}
						$coltot6=$colcrecash6+$colcrecont6;
						$comtot6=$comcrecash6+$comcrecont6;
						$pigeng1=$pigeng6. " Agent Coll Amt";
					//Inserting Data into maincashbook table
					/* $sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigeng1."',
					'".$noofaccnum6."','".$vounum6."','".$accnum6."','".$agenameng6."'
					,'".$agenamkan6."','".$colcrecash6."','".$colcrecont6."',
					'".$coltot6."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1; */
					
					/* $pigeng1=$pigeng6." Agent Commission ";
					$pigkan1=$pigkan6." Agent Commission "; */
					$pigeng1=$pigeng6." ".$engnam[10];
					$pigkan1=$pigkan6." ".$kannam[10];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$pigeng1."','".$pigkan1."',
					'".$noofaccnum6."','".$vounum6."','".$accnum6."','".$agenameng6."'
					,'".$agenamkan6."',0,0,0,'".$comcrecash6."','".$comcrecont6."',
					'".$comtot6."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
}
////////////////////////////RD////////////////////////////////////////
//1.Create new RD
$sql1="select typofrd from rddeposit where bracod='".$_GET['bracod']."'
and tradat='".$_GET['dat']."' group by typofrd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
$head="RD";
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //RD Agent no While
		$sql11="select agenum from rddeposit where bracod='".$_GET['bracod']."'
		and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' group by agenum";
		$res11=mysqli_query($con,$sql11);
	while($r11=mysqli_fetch_array($res11))
	{  //RD Name While
		$sql2="select idnum from rddeposit where bracod='".$_GET['bracod']."'
		and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and
        agenum='".$r11[0]."' order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum7=$row2;
		$rdeng7=$r1[0].": Agent.No ".$r11[0];
		//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where 
			bracod='".$_GET['bracod']."' and rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan7=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan7=$r77[0]; //RD Kannada Name
			}
			$rdkan7=$rdkan7.":  ಏಜೆಂಟ್.ನಂ  ".$r11[0];
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //RD agent No While
				//Fetching voucher number 
				$sql22="select vounum,accnum from rddeposit where 
				bracod='".$_GET['bracod']."'
				and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
				idnum='".$r2[0]."' and agenum='".$r11[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum7=$r22[0];
				$accnum7=$r22[1];
				
				//finding credit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash7=0;
						$crecont7=0;
	
						$sql8="select sum(credit) from rddeposit
						where tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby='".$cash."' and agenum='".$r11[0]."'
						and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash7=$r8[0];
						
						$sql9="select sum(credit) from rddeposit
						where tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby<>'".$cash."' and agenum='".$r11[0]."' 
						and bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont7=$r9[0];
				
			//Fetching Customer name
			$sql88="select cusid from depositrdnew where typofrd='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$accnum7."' and agenum='".$r11[0]."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88>0)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng7=$r99[0];
						$cusnamkan7=$r99[1];
					}
			}
						$cretot7=$crecash7+$crecont7;
						
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng7."','".$rdkan7."',
					'".$noofaccnum7."','".$vounum7."','".$accnum7."','".$cusnameng7."'
					,'".$cusnamkan7."','".$crecash7."','".$crecont7."','".$cretot7."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					// else
					// {
						// $error=mysqli_error($con);
						// echo $error;
					// }
			}
		}
	}
	}
}
//2.RD Agent Commission
$sql1="select typofrd from rdagentcommision where bracod='".$_GET['bracod']."'
and tradat='".$_GET['dat']."' group by typofrd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //RD Name While
		$sql2="select idno from rdagentcommision where bracod='".$_GET['bracod']."'
		and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum8=$row2;
		$rdeng7=$r1[0];	
		//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where 
			bracod='".$_GET['bracod']."' and rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan7=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan7=$r77[0]; //RD Kannada Name
			}
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //RD agent No While
				//Fetching voucher number 
				$sql22="select vounum,agenum from rdagentcommision where 
				bracod='".$_GET['bracod']."'
				and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
				idno='".$r2[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum8=$r22[0];
				$accnum8=$r22[1];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$colcrecash8=0;
						$colcrecont8=0;
						$comcrecash8=0;
						$comcrecont8=0;
						$sql8="select sum(colamo),sum(comamo) from rdagentcommision
						where tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
						idno='".$r2[0]."' and traby='".$cash."' and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
						if(!$result8)
						{
							$error=mysqli_error($con);
							echo $error;
						}
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$colcrecash8=$r8[0];
						if(!$r8[1]==null)
							$comcrecash8=$r8[1];
						
						$sql9="select sum(colamo),sum(comamo) from rdagentcommision
						where tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
						idno='".$r2[0]."' and traby<>'".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$colcrecont8=$r9[0];
						if(!$r9[1]==null)
							$comcrecont8=$r9[1];
						
						//Fetching Agent Name name
			
				$sql99="select agenameng,agenamkan from createrdagent where 
				agenum='".$accnum8."' and bracod='".$_GET['bracod']."'
				and rddep='".$r1[0]."' ";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$agenameng8=$r99[0];
						$agenamkan8=$r99[1];
					}
						$coltot8=$colcrecash8+$colcrecont8;
						$comtot8=$comcrecash8+$comcrecont8;
						$rdeng1=$rdeng7." RD Agent Coll Amt";
					//Inserting Data into maincashbook table
					/* $sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng1."','".$rdeng1."',
					'".$noofaccnum8."','".$vounum8."','".$accnum8."','".$agenameng8."'
					,'".$agenamkan8."','".$colcrecash8."','".$colcrecont8."',
					'".$coltot8."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1; */
					
					/* $rdeng1=$rdeng7." Agent Commission";
					$rdkan1=$rdkan7." Agent Commission"; */
					$rdeng1=$rdeng7." ".$engnam[10];
					$rdkan1=$rdkan7." ".$kannam[10];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng1."','".$rdkan1."',
					'".$noofaccnum8."','".$vounum8."','".$accnum8."','".$agenameng8."'
					,'".$agenamkan8."',0,0,0,'".$comcrecash8."','".$comcrecont8."',
					'".$comtot8."'
					,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
}
//3.RD close
$sql1="select typofrd from depositrdnew where bracod='".$_GET['bracod']."'
and clodat='".$_GET['dat']."' group by typofrd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //RD Agent no While
		$sql11="select agenum from depositrdnew where bracod='".$_GET['bracod']."'
		and clodat='".$_GET['dat']."' and typofrd='".$r1[0]."' group by agenum";
		$res11=mysqli_query($con,$sql11);
	while($r11=mysqli_fetch_array($res11))
	{  //RD Name While
		$sql2="select accnum from depositrdnew where bracod='".$_GET['bracod']."'
		and clodat='".$_GET['dat']."' and typofrd='".$r1[0]."' and
        agenum='".$r11[0]."' group by accnum order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum9=$row2;
		$rdeng7=$r1[0].": Agent.No ".$r11[0];
		//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where 
			bracod='".$_GET['bracod']."' and rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan7=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan7=$r77[0]; //RD Kannada Name
			}
			$rdkan7=$rdkan7.":  ಏಜೆಂಟ್.ನಂ  ".$r11[0];
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //RD agent No While
				//Fetching voucher number 
				$sql22="select vounum from depositrdnew where 
				bracod='".$_GET['bracod']."'
				and clodat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
				accnum='".$r2[0]."' and agenum='".$r11[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum9=$r22[0];
				$accnum9=$r2[0];
				
				//Fetching Customer name
			$sql88="select cusid from depositrdnew where typofrd='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$r2[0]."' and agenum='".$r11[0]."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88>0)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng9=$r99[0];
						$cusnamkan9=$r99[1];
					}
			}
					
				
		//Cash 
				$cloamocas9=0;
				$intamocas9=0;
				$comamocas9=0;
				$misccas9=0;
		$sql44="select cloamo,intamo,comamo,misc from depositrdnew where 
		typofrd='".$r1[0]."' and  agenum='".$r11[0]."' and accnum='".$r2[0]."'
		and clodat='".$_GET['dat']."' and bracod='".$_GET['bracod']."'
		and wittraby='".$cash."'";
		$result44=mysqli_query($con,$sql44); 
		$row1=mysqli_num_rows($result44);
		$r44=mysqli_fetch_array($result44);
		if(!$r44[0]==null)
			$cloamocas9=$r44[0];
		if(!$r44[1]==null)
			$intamocas9=$r44[1];
		if(!$r44[2]==null)
			$comamocas9=$r44[2];
		if(!$r44[3]==null)
			$misccas9=$r44[3];
		
		
		//Contra
		$cloamocont9=0;
		$intamocont9=0;
		$comamocont9=0;
		$misccont9=0;
		$sql42="select cloamo,intamo,comamo,misc from depositrdnew where 
		typofrd='".$r1[0]."' and  agenum='".$r11[0]."' and  accnum='".$r2[0]."'
		and clodat='".$_GET['dat']."' and bracod='".$_GET['bracod']."'
		and wittraby<>'".$cash."'";
		$result42=mysqli_query($con,$sql42);
		$row2=mysqli_num_rows($result42);
		$r44=mysqli_fetch_array($result42);
		if(!$r44[0]==null)
			$cloamocont9=$r44[0];
		if(!$r44[1]==null)
			$intamocont9=$r44[1];
		if(!$r44[2]==null)
			$comamocont9=$r44[2];
		if(!$r44[3]==null)
			$misccont9=$r44[3];
		
	if($row1>0 or $row2>0)
	{
		$clotot9=$cloamocas9+$cloamocont9;
		/* $rdeng1=$rdeng7." Close Amt";
		$rdkan1=$rdkan7." Close Amt"; */
		$rdeng1=$rdeng7." ".$engnam[13];
					$rdkan1=$rdkan7." ".$kannam[13];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng1."','".$rdkan1."',
					1,'".$vounum9."','".$accnum9."','".$cusnameng9."'
					,'".$cusnamkan9."',0,0,0
					,'".$cloamocas9."','".$cloamocont9."','".$clotot9."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
		$inttot9=$intamocas9+$intamocont9;
		/* $rdeng1=$rdeng7." Interest Amount";
		$rdkan1=$rdkan7." Interest Amount"; */
		$rdeng1=$rdeng7." ".$engnam[6];
					$rdkan1=$rdkan7." ".$kannam[6];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng1."','".$rdkan1."',
					1,'".$vounum9."','".$accnum9."','".$cusnameng9."'
					,'".$cusnamkan9."',0,0,0
					,'".$intamocas9."','".$intamocont9."','".$inttot9."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					
		$comtot9=$comamocas9+$comamocont9;
		$rdeng1=$rdeng7." Commission Amt";
					//Inserting Data into maincashbook table
					/* $sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng1."','".$rdeng1."',
					1,'".$vounum9."','".$accnum9."','".$cusnameng9."'
					,'".$cusnamkan9."',0,0,0
					,'".$comamocas9."','".$comamocont9."','".$comtot9."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1; */
					
		$misctot9=$misccas9+$misccont9;
		/* $rdeng1=$rdeng7. " Misc Amt";
		$rdkan1=$rdkan7. " Misc Amt"; */
		$rdeng1=$rdeng7." ".$engnam[2];
					$rdkan1=$rdkan7." ".$kannam[2];
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$rdeng1."','".$rdkan1."',
					1,'".$vounum9."','".$accnum9."','".$cusnameng9."'
					,'".$cusnamkan9."',0,0,0
					,'".$misccas9."','".$misccont9."','".$misctot9."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
	}
			}
		}
	}
	}
}
/////////////////////Installment Loan////////////////////////
$sql1="select typofloa from instalment_loan_tran where bracod='".$_GET['bracod']."'
and casdat='".$_GET['dat']."' group by typofloa";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select idnum from instalment_loan_tran where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."'  and typofloa='".$r1[0]."' order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum11=$row2;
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
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //TD No While
		//Fetching voucher number
		$vounum11=0;		
		$sql22="select vounum,loanum from instalment_loan_tran where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
		idnum='".$r2[0]."' ";
		$res22=mysqli_query($con,$sql22);
		$r22=mysqli_fetch_array($res22);
		if(!$r22[0]==null)
		$vounum11=$r22[0];
		$accnum11=$r22[1];
		
		//Fetching Customer name
			$sql88="select cusid from installmentloan where typofloa='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and loanum='".$accnum11."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng11=$r99[0];
						$cusnamkan11=$r99[1];
					}
			}
		
		//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash11=0;
						$crecont11=0;
						$debcash11=0;
						$debcont11=0;
						$intcas11=0;
						$panintcas11=0;
						$miscas11=0;
						$intcont11=0;
						$panintcont11=0;
						$miscont11=0;
						$sql8="select sum(loapaid),sum(witamt),sum(intpaid),
						sum(panintpaid),sum(misc) from instalment_loan_tran where 
						casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby='".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash11=$r8[0];
						if(!$r8[1]==null)
							$debcash11=$r8[1];
						if(!$r8[2]==null)
							$intcas11=$r8[2];
						if(!$r8[3]==null)
							$panintcas11=$r8[3];
						if(!$r8[4]==null)
							$miscas11=$r8[4];
						
						$sql9="select sum(loapaid),sum(witamt),sum(intpaid),
						sum(panintpaid),sum(misc) from instalment_loan_tran where 
						casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby<>'".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont11=$r9[0];
						if(!$r9[1]==null)
							$debcont11=$r9[1];
						if(!$r9[2]==null)
							$intcont11=$r9[2];
						if(!$r9[3]==null)
							$panintcont11=$r9[3];
						if(!$r9[4]==null)
							$miscont11=$r9[4];
						
						
						$cretot11=$crecash11+$crecont11;
						$debtot11=$debcash11+$debcont11;
						$head="Installment Loan";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$loaeng11."','".$loakan11."',
					'".$noofaccnum11."','".$vounum11."','".$accnum11."','".$cusnameng11."'
					,'".$cusnamkan11."','".$crecash11."','".$crecont11."','".$cretot11."'
					,'".$debcash11."','".$debcont11."','".$debtot11."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					//crecont11==0
					$inttot11=$intcas11+$intcont11;
				if(!$inttot11==0)
				{
					//Inserting Data into maincashbook table
					/* $heanam=$loaeng11." Int Amt";
					$heanamkan=$loakan11." Int Amt"; */
					$heanam=$loaeng11." ".$engnam[6];
					$heanamkan=$loakan11." ".$kannam[6];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum11."','".$vounum11."','".$accnum11."','".$cusnameng11."'
					,'".$cusnamkan11."','".$intcas11."','".$intcont11."','".$inttot11."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
				$paninttot11=$panintcas11+$panintcont11;
				if(!$paninttot11==0)
				{					
					//Inserting Data into maincashbook table
					/* $heanam=$loaeng11." Pan Int Amt";
					$heanamkan=$loakan11." Pan Int Amt"; */
					$heanam=$loaeng11." ".$engnam[8];
					$heanamkan=$loakan11." ".$kannam[8];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum11."','".$vounum11."','".$accnum11."','".$cusnameng11."'
					,'".$cusnamkan11."','".$panintcas11."','".$panintcont11."',
					'".$paninttot11."',0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
				$mistot11=$miscas11+$miscont11;
				if(!$mistot11==0)
				{
					//Inserting Data into maincashbook table
					/* $heanam=$loaeng11." Misc Amt";
					$heanamkan=$loakan11." Misc Amt"; */
					$heanam=$loaeng11." ".$engnam[2];
					$heanamkan=$loakan11." ".$kannam[2];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum11."','".$vounum11."','".$accnum11."','".$cusnameng11."'
					,'".$cusnamkan11."','".$miscas11."','".$miscont11."','".$mistot11."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
		
			}
		}
	}
}
/////////////////////Non-Installment Loan////////////////////////
$sql1="select typofloa from noninstalment_loan_tran where bracod='".$_GET['bracod']."'
and casdat='".$_GET['dat']."' group by typofloa";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select idnum from noninstalment_loan_tran where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."'  and typofloa='".$r1[0]."' order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum22=$row2;
		$loaeng22=$r1[0];
		//fetching kannada name of depotype 
		$typofloa=2;
		$sql4="select loanamkan from loanmaster where loanameng='".$r1[0]."' 
		and bracod='".$_GET['bracod']."' and typofloa='".$typofloa."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4==1)
		{
			$r4=mysqli_fetch_array($result4);
			$loakan22=$r4[0];
		}
		else if($row4==0)
			$loakan22=0;
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //TD No While
		//Fetching voucher number
		$vounum11=0;		
		$sql22="select vounum,loanum from noninstalment_loan_tran where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
		idnum='".$r2[0]."' ";
		$res22=mysqli_query($con,$sql22);
		$r22=mysqli_fetch_array($res22);
		if(!$r22[0]==null)
		$vounum22=$r22[0];
		$accnum22=$r22[1];
		
		//Fetching Customer name
			$sql88="select cusid from noninstallmentloan where typofloa='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and loanum='".$accnum22."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng22=$r99[0];
						$cusnamkan22=$r99[1];
					}
			}
		
		//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash22=0;
						$crecont22=0;
						$debcash22=0;
						$debcont22=0;
						$intcas22=0;
						$panintcas22=0;
						$miscas22=0;
						$intcont22=0;
						$panintcont22=0;
						$miscont22=0;
						$sql8="select sum(loapaid),sum(witamt),sum(intpaid),
						sum(panintpaid),sum(misc) from noninstalment_loan_tran where 
						casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby='".$cash."' and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash22=$r8[0];
						if(!$r8[1]==null)
							$debcash22=$r8[1];
						if(!$r8[2]==null)
							$intcas22=$r8[2];
						if(!$r8[3]==null)
							$panintcas22=$r8[3];
						if(!$r8[4]==null)
							$miscas22=$r8[4];
						
						$sql9="select sum(loapaid),sum(witamt),sum(intpaid),
						sum(panintpaid),sum(misc) from noninstalment_loan_tran where 
						casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby<>'".$cash."' and
						bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont22=$r9[0];
						if(!$r9[1]==null)
							$debcont22=$r9[1];
						if(!$r9[2]==null)
							$intcont22=$r9[2];
						if(!$r9[3]==null)
							$panintcont22=$r9[3];
						if(!$r9[4]==null)
							$miscont22=$r9[4];
						
						
						$cretot22=$crecash22+$crecont22;
						$debtot22=$debcash22+$debcont22;
						$head="Non-Installment Loan";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$loaeng22."','".$loakan22."',
					'".$noofaccnum22."','".$vounum22."','".$accnum22."','".$cusnameng22."'
					,'".$cusnamkan22."','".$crecash22."','".$crecont22."','".$cretot22."'
					,'".$debcash22."','".$debcont22."','".$debtot22."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					//crecont11==0
					$inttot22=$intcas22+$intcont22;
				if(!$inttot22==0)
				{
					//Inserting Data into maincashbook table
					/* $heanam=$loaeng22. " Int Amt";
					$heanamkan=$loakan22. " Int Amt"; */
					$heanam=$loaeng22." ".$engnam[6];
					$heanamkan=$loakan22." ".$kannam[6];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum22."','".$vounum22."','".$accnum22."','".$cusnameng22."'
					,'".$cusnamkan22."','".$intcas22."','".$intcont22."','".$inttot22."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
				$paninttot22=$panintcas22+$panintcont22;
				if(!$paninttot22==0)
				{					
					//Inserting Data into maincashbook table
					/* $heanam=$loaeng22. " Pan Int Amt";
					$heanamkan=$loakan22. " Pan Int Amt"; */
					$heanam=$loaeng22." ".$engnam[8];
					$heanamkan=$loakan22." ".$kannam[8];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum22."','".$vounum22."','".$accnum22."','".$cusnameng22."'
					,'".$cusnamkan22."','".$panintcas22."','".$panintcont22."',
					'".$paninttot22."',0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
				$mistot22=$miscas22+$miscont22;
				if(!$mistot22==0)
				{
					//Inserting Data into maincashbook table
					/* $heanam=$loaeng22." Misc Amt";
					$heanamkan=$loakan22." Misc Amt"; */
					$heanam=$loaeng22." ".$engnam[2];
					$heanamkan=$loakan22." ".$kannam[2];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum22."','".$vounum22."','".$accnum22."','".$cusnameng22."'
					,'".$cusnamkan22."','".$miscas22."','".$miscont22."','".$mistot22."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
		
			}
		}
	}
}
/////////////////////Deposit Loan////////////////////////
$sql1="select typofloa from deposit_loan_tran where bracod='".$_GET['bracod']."'
and casdat='".$_GET['dat']."' group by typofloa";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$sql2="select idnum from deposit_loan_tran where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."'  and typofloa='".$r1[0]."' order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum33=$row2;
		$loaeng33=$r1[0]." Loan";
		
		////////Fetching Kannada name
		$sql12="select loahea from depositeloannew where typofloa='".$r1[0]."'";
		$result12=mysqli_query($con,$sql12);
		$r12=mysqli_fetch_array($result12);
		if($r12[0]==1)  //TD
		{
			$sql4="select terdepnamkan from mastertermdeposite where terdepnameng='".$r1[0]."'";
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
			$sql4="select fixdepnamkan from masterfd where fixdepnameng='".$r1[0]."' ";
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
			$sql77="select pigdepkan from masterpigmy where  pigdepeng='".$r1[0]."'";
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
			$sql77="select rddepkan from masterrd where rddepeng='".$r1[0]."'";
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
		$kan=$kan." ಸಾಲ";
		////////////////end of kannada////////////////////////////
		
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //TD No While
		//Fetching voucher number
		$vounum11=0;		
		$sql22="select vounum,loanum from deposit_loan_tran where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
		idnum='".$r2[0]."' ";
		$res22=mysqli_query($con,$sql22);
		$r22=mysqli_fetch_array($res22);
		if(!$r22[0]==null)
		$vounum33=$r22[0];
		$accnum33=$r22[1];
		
		//Fetching Customer name
			$sql88="select cusid from depositeloannew where typofloa='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and loanum='".$accnum33."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng33=$r99[0];
						$cusnamkan33=$r99[1];
					}
			}
		
		//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash33=0;
						$crecont33=0;
						$debcash33=0;
						$debcont33=0;
						$intcas33=0;
						$panintcas33=0;
						$miscas33=0;
						$intcont33=0;
						$panintcont33=0;
						$miscont33=0;
						$sql8="select sum(loapaid),sum(witamt),sum(intpaid),
						sum(panintpaid),sum(misc) from deposit_loan_tran where 
						casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby='".$cash."' and 
						bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash33=$r8[0];
						if(!$r8[1]==null)
							$debcash33=$r8[1];
						if(!$r8[2]==null)
							$intcas33=$r8[2];
						if(!$r8[3]==null)
							$panintcas33=$r8[3];
						if(!$r8[4]==null)
							$miscas33=$r8[4];
						
						$sql9="select sum(loapaid),sum(witamt),sum(intpaid),
						sum(panintpaid),sum(misc) from deposit_loan_tran where 
						casdat='".$_GET['dat']."' and typofloa='".$r1[0]."' and 
						idnum='".$r2[0]."' and traby<>'".$cash."'  and
						bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont33=$r9[0];
						if(!$r9[1]==null)
							$debcont33=$r9[1];
						if(!$r9[2]==null)
							$intcont33=$r9[2];
						if(!$r9[3]==null)
							$panintcont33=$r9[3];
						if(!$r9[4]==null)
							$miscont33=$r9[4];
						
						
						$cretot33=$crecash33+$crecont33;
						$debtot33=$debcash33+$debcont33;
						$head="Depsoit Loan";
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$loaeng33."','".$kan."',
					'".$noofaccnum33."','".$vounum33."','".$accnum33."','".$cusnameng33."'
					,'".$cusnamkan33."','".$crecash33."','".$crecont33."','".$cretot33."'
					,'".$debcash33."','".$debcont33."','".$debtot33."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					//crecont11==0
					$inttot33=$intcas33+$intcont33;
				if(!$inttot33==0)
				{
					//Inserting Data into maincashbook table
					//$heanam=$loaeng33." Int Amt";
					$heanam=$loaeng33." ".$engnam[6];
					$heanamkan=$kan." ".$kannam[6];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum33."','".$vounum33."','".$accnum33."','".$cusnameng33."'
					,'".$cusnamkan33."','".$intcas33."','".$intcont33."','".$inttot33."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
				$paninttot33=$panintcas33+$panintcont33;
				if(!$paninttot33==0)
				{					
					//Inserting Data into maincashbook table
					//$heanam=$loaeng33." Pan Int Amt";
					$heanam=$loaeng33." ".$engnam[8];
					$heanamkan=$kan." ".$kannam[8];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum33."','".$vounum33."','".$accnum33."','".$cusnameng33."'
					,'".$cusnamkan33."','".$panintcas33."','".$panintcont33."',
					'".$paninttot33."',0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
				
				$mistot33=$miscas33+$miscont33;
				if(!$mistot33==0)
				{
					//Inserting Data into maincashbook table
					//$heanam=$loaeng33." Misc Amt";
					$heanam=$loaeng33." ".$engnam[2];
					$heanamkan=$kan." ".$kannam[2];
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heanam."','".$heanamkan."',
					'".$noofaccnum33."','".$vounum33."','".$accnum33."','".$cusnameng33."'
					,'".$cusnamkan33."','".$miscas33."','".$miscont33."','".$mistot33."'
					,0,0,0,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
				}
		
			}
		}
	}
}
//////////////////////Bank Transaction///////////////////////////
$sql1="select bannameng from banktransaction where casdat='".$_GET['dat']."' group by bannameng order by vounum";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //bank Transaction head  While
		$sql11="select acctypeng from banktransaction where casdat='".$_GET['dat']."' group by acctypeng order by vounum";
		$res11=mysqli_query($con,$sql11);
	while($r11=mysqli_fetch_array($res11))
	{  //bank Transaction sub-head  While
		$sql2="select accnameng from banktransaction where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and bannameng='".$r1[0]."' and
        acctypeng='".$r11[0]."' group by accnameng order by vounum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum44=$row2;
		$heaeng44=$r1[0]." ".$r11[0];
		//fetching bank Transaction head  Kannada Name
			$sql77="select bannamkan from createbankmaster where bannameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$heakan44=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$heakan44=$r77[0]; //Head Kannada Name
			}
			
			$subeng44=$r11[0];
		//fetching bank Transaction head  Kannada Name
			$sql77="select acctypkan from createbankaccounttype where acctypeng='".$r11[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$subkan44=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$subkan44=$r77[0]; //Sub-Head Kannada Name
			}
			$heakan44=$heakan44." ".$subkan44;
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //bank Transaction accnam  While
				$acceng44=$r2[0];
				//fetching bank Transaction head  Kannada Name
				$sql77="select accnamkan from createbankaccountname where 
				bracod='".$_GET['bracod']."' and accnameng='".$r2[0]."' and
				 acctypeng='".$r11[0]."' and bannameng='".$r1[0]."'";
				$result77=mysqli_query($con,$sql77);
				$row77=mysqli_num_rows($result77);
				if($row77==0)
					$acckan44=0;
				else if($row77==1)
				{
					$r77=mysqli_fetch_array($result77);
					$acckan44=$r77[0]; //Acc Kannada Name
				}
				$sqlsel="select idnum from banktransaction where bracod='".$_GET['bracod']."'
				and casdat='".$_GET['dat']."' and bannameng='".$r1[0]."' and
				acctypeng='".$r11[0]."' and accnameng='".$r2[0]."' order by vounum";
				$resu=mysqli_query($con,$sqlsel);
			while($r2u=mysqli_fetch_array($resu))
			{ //bank Transaction idnum  While	
				//Fetching voucher number 
				$sql22="select vounum,nar from banktransaction where 
				bracod='".$_GET['bracod']."' and casdat='".$_GET['dat']."' and 
				bannameng='".$r1[0]."' and accnameng='".$r2[0]."' and 
				acctypeng='".$r11[0]."' and idnum='".$r2u[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum44=$r22[0];
				$accnum44=$r2[0];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash44=0;
						$crecont44=0;
						$debcash44=0;
						$debcont44=0;
						$sql8="select sum(cre),sum(deb) from banktransaction
						where casdat='".$_GET['dat']."' and bannameng='".$r1[0]."' and 
						accnameng='".$r2[0]."' and traby='".$cash."' and acctypeng='".$r11[0]."'
						and bracod='".$_GET['bracod']."' and idnum='".$r2u[0]."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash44=$r8[0];
						if(!$r8[1]==null)
							$debcash44=$r8[1];
						
						$sql9="select sum(cre),sum(deb) from banktransaction
						where casdat='".$_GET['dat']."' and bannameng='".$r1[0]."' and 
						accnameng='".$r2[0]."' and traby<>'".$cash."' and acctypeng='".$r11[0]."'
						and bracod='".$_GET['bracod']."' and idnum='".$r2u[0]."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont44=$r9[0];
						if(!$r9[1]==null)
							$debcont44=$r9[1];
						
						//Inserting Data into maincashbook table
						$cretot44=$crecash44+$crecont44;
						$debtot44=$debcash44+$debcont44;
						$head="Bank Transaction";
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$noofaccnum44."','".$vounum44."','".$r2[0]."','".$r22[1]."'
					,0,'".$crecash44."','".$crecont44."','".$cretot44."'
					,'".$debcash44."','".$debcont44."','".$debtot44."',0,
					0)";
					$result55=mysqli_query($con,$sql55);
				}	
			}
		}
	}
	}
}
//////////////////////Other Transaction///////////////////////////
$sql1="select heanameng from otherstransaction where bracod='".$_GET['bracod']."'
and casdat='".$_GET['dat']."' group by heanameng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //Other Transaction head  While
		$sql11="select subnameng from otherstransaction where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' group by subnameng";
		$res11=mysqli_query($con,$sql11);
	while($r11=mysqli_fetch_array($res11))
	{  //Other Transaction sub-head  While
		$sql2="select accnameng from otherstransaction where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' and
        subnameng='".$r11[0]."' group by accnameng";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum44=$row2;
		$heaeng44=$r1[0];
		//fetching Other Transaction head  Kannada Name
			$sql77="select heanamkan from createotherhead where 
			bracod='".$_GET['bracod']."' and heanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$heakan44=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$heakan44=$r77[0]; //Head Kannada Name
			}
			
			$subeng44=$r11[0];
		//fetching Other Transaction head  Kannada Name
			$sql77="select subnamkan from createothersubhead where 
			bracod='".$_GET['bracod']."' and subnameng='".$r11[0]."' and
			selheanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$subkan44=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$subkan44=$r77[0]; //Sub-Head Kannada Name
			}
			
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ //Other Transaction accnam  While
		$acceng44=$r2[0];
		//fetching Other Transaction head  Kannada Name
			$sql77="select accnamkan from createotheraccount where 
			bracod='".$_GET['bracod']."' and accnameng='".$r2[0]."' and
			 selsubnameng='".$r11[0]."' and selheanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$acckan44=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$acckan44=$r77[0]; //Acc Kannada Name
			}
			$sqlsel="select idnum from otherstransaction where 
				bracod='".$_GET['bracod']."' and casdat='".$_GET['dat']."' and 
				heanameng='".$r1[0]."' and accnameng='".$r2[0]."' and 
				subnameng='".$r11[0]."' order by vounum";
				$resu=mysqli_query($con,$sqlsel);
			while($r2u=mysqli_fetch_array($resu))
			{ //bank Transaction idnum  While
				//Fetching voucher number 
				$sql22="select vounum,nar from otherstransaction where 
				bracod='".$_GET['bracod']."' and casdat='".$_GET['dat']."' and 
				heanameng='".$r1[0]."' and accnameng='".$r2[0]."' and 
				subnameng='".$r11[0]."' and idnum='".$r2u[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum44=$r22[0];
				$accnum44=$r2[0];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash44=0;
						$crecont44=0;
						$debcash44=0;
						$debcont44=0;
						$sql8="select sum(cre),sum(deb) from otherstransaction
						where casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' and 
						accnameng='".$r2[0]."' and traby='".$cash."' and subnameng='".$r11[0]."'
						and bracod='".$_GET['bracod']."' and idnum='".$r2u[0]."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash44=$r8[0];
						if(!$r8[1]==null)
							$debcash44=$r8[1];
						
						$sql9="select sum(cre),sum(deb) from otherstransaction
						where casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' and 
						accnameng='".$r2[0]."' and traby<>'".$cash."' and subnameng='".$r11[0]."'
						and bracod='".$_GET['bracod']."' and idnum='".$r2u[0]."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont44=$r9[0];
						if(!$r9[1]==null)
							$debcont44=$r9[1];
						
						//Inserting Data into maincashbook table
						$cretot44=$crecash44+$crecont44;
						$debtot44=$debcash44+$debcont44;
						$head="Other Transaction";
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$noofaccnum44."','".$vounum44."','".$r22[1]."',0
					,0,'".$crecash44."','".$crecont44."','".$cretot44."'
					,'".$debcash44."','".$debcont44."','".$debtot44."','".$subeng44."',
					'".$subkan44."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
			}
		}
	}
	}
}
//////////////////////Income And Expanse///////////////////////////
$sql1="select heanameng from incomeexpense where bracod='".$_GET['bracod']."'
and casdat='".$_GET['dat']."' group by heanameng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  
		//Income And Expanse head  While
		$sql2="select subnameng from incomeexpense where bracod='".$_GET['bracod']."'
		and casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' group by subnameng";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum55=$row2;
		$heaeng55=$r1[0];
		//fetching Income And Expanse  head  Kannada Name
			$sql77="select incexpheanamkan from incomeexpensehead where 
			bracod='".$_GET['bracod']."' and incexpheanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$heakan55=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$heakan55=$r77[0]; //Head Kannada Name
			}
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{ 
			//Income And Expanse sub-head  While
			$subeng55=$r2[0];
			//fetching Income And Expanse sub-head  Kannada Name
			$sql77="select incexpsubnamkan from incomeexpensesubhead where 
			bracod='".$_GET['bracod']."' and incexpsubnameng='".$r2[0]."' and
			heanameng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$subkan55=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$subkan55=$r77[0]; //Sub-Head Kannada Name
			}
			$sqlsel="select idnum from incomeexpense where 
				bracod='".$_GET['bracod']."' and casdat='".$_GET['dat']."' and 
				heanameng='".$r1[0]."'  and subnameng='".$r2[0]."' order by vounum";
				$resu=mysqli_query($con,$sqlsel);
			while($r2u=mysqli_fetch_array($resu))
			{ //bank Transaction idnum  While
				//Fetching voucher number 
				$sql22="select vounum,nar from incomeexpense where 
				bracod='".$_GET['bracod']."' and casdat='".$_GET['dat']."' and 
				heanameng='".$r1[0]."'  and subnameng='".$r2[0]."' and idnum='".$r2u[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22);
				$vounum55=$r22[0];
				$accnum55=$r2[0];
				
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash55=0;
						$crecont55=0;
						$debcash55=0;
						$debcont55=0;
						$sql8="select sum(incom),sum(expence) from incomeexpense
						where casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' 
						and traby='".$cash."' and subnameng='".$r2[0]."' and
						bracod='".$_GET['bracod']."' and idnum='".$r2u[0]."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash55=$r8[0];
						if(!$r8[1]==null)
							$debcash55=$r8[1];
						
						$sql9="select sum(incom),sum(expence) from incomeexpense
						where casdat='".$_GET['dat']."' and heanameng='".$r1[0]."' and 
						 traby<>'".$cash."' and subnameng='".$r2[0]."' and 
						 bracod='".$_GET['bracod']."' and idnum='".$r2u[0]."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$crecont55=$r9[0];
						if(!$r9[1]==null)
							$debcont55=$r9[1];
						
						//Inserting Data into maincashbook table
						$cretot55=$crecash55+$crecont55;
						$debtot55=$debcash55+$debcont55;
						$head="Income And Expense";
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heaeng55."','".$heakan55."',
					'".$noofaccnum55."','".$vounum55."','".$r22[1]."',0
					,0,'".$crecash55."','".$crecont55."','".$cretot55."'
					,'".$debcash55."','".$debcont55."','".$debtot55."','".$subeng55."',
					'".$subkan55."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
		}
	}
	}
}
//////////////////////Carrire lod profit and loss///////////////////////////
$sql1="select headname,heakan from carrierprofitorloss where bracod='".$_GET['bracod']."' group by headname";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	$noofaccnum44=$row1;
	while($r1=mysqli_fetch_array($res1))
	{  
		$heaeng44="Carrier-Old Profit/Loss";
		$heakan44="Carrier-Old Profit/Loss";
				$vounum44=0;
				$accnum44=0;
				
				$sqlsel="select idno from profitorloss_tran where casdat='".$_GET['dat']."' and heanam='".$r1[0]."'  
						and bracod='".$_GET['bracod']."' order by idno";
				$resu=mysqli_query($con,$sqlsel);
			while($r2u=mysqli_fetch_array($resu))
			{ //bank Transaction idnum  While
				//finding credit AND Debit On this Date wrt cash and contra
						$cash=1; //cash
						$crecash44=0;
						$crecont44=0;
						$debcash44=0;
						$debcont44=0;
						$sql8="select sum(credit),sum(debit) from profitorloss_tran where casdat='".$_GET['dat']."' and 
						heanam='".$r1[0]."' and bracod='".$_GET['bracod']."' and idno='".$r2u[0]."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecont44=$r8[0];
						if(!$r8[1]==null)
							$debcont44=$r8[1];
						
						//Inserting Data into maincashbook table
						$cretot44=$crecash44+$crecont44;
						$debtot44=$debcash44+$debcont44;
						$head="Carrier";
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$noofaccnum44."','".$vounum44."',0,'".$r1[0]."','".$r1[1]."','".$crecash44."','".$crecont44."','".$cretot44."'
					,'".$debcash44."','".$debcont44."','".$debtot44."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
	}
}
//////////////////////SB Interest///////////////////////////
$sql1="select typofsb from sbinterest where bracod='".$_GET['bracod']."' group by typofsb order by typofsb";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	$noofaccnum44=$row1;
	while($r1=mysqli_fetch_array($res1))
	{  
		$heaeng44=$r1[0]." ".$engnam[6];
		//fetching SB Kannada Name
			$sql77="select deptypkan from mastersb where 
			bracod='".$_GET['bracod']."' and deptypeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$sbkan=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$sbkan=$r77[0]; //SB Kannada Name
			}
				$heakan44=$sbkan." ".$kannam[6];
				$vounum44=0;
				$accnum44=0;
				
				$sqlsel="select idno from sbinterest where dat='".$_GET['dat']."' and typofsb='".$r1[0]."'  
						and bracod='".$_GET['bracod']."' order by idno";
				$resu=mysqli_query($con,$sqlsel);
			while($r2u=mysqli_fetch_array($resu))
			{ //bank Transaction idnum  While
				
				//finding credit AND Debit On this Date wrt cash and contra
						$debcont44=0;
						$sql8="select sum(amo) from sbinterest where dat='".$_GET['dat']."' and typofsb='".$r1[0]."'  
						and bracod='".$_GET['bracod']."' and idno='".$r2u[0]."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcont44=$r8[0];
						
						//Inserting Data into maincashbook table
						$head="SB interest";
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$noofaccnum44."','".$vounum44."','".$accnum44."',0,0,0,0,0
					,0,'".$debcont44."','".$debcont44."',0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
			}
	}
} 
/////////////////////////end of all transactions//////////////////////////////////
}
///////////////////////Opening Balance (Cash in Hand)/////////////////////
//fetching the cash in hand(OPENING BALANCE) 
$sql1="select max(date) from cashinhand where bracod='".$_GET['bracod']."' ";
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
	$casdat="1986-01-01";
	$cash=0;
}
include 'cashinhand.php';
include 'inv_maicasboogen.php';
////////////////////////////////////////////////////////////////////////////////////////////
$sql="select * from maincashbook";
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
//mysqli_close($con);
?>