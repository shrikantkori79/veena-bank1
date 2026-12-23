<?php
	include 'connection.php';
	if(mysqli_connect_errno())
	{
		echo "Failed to connect to mysqli:".mysqli_connect_error();
	}	

	//Set Maximum time to 15 min
	//ini_set('max_execution_time',900);   //time value in seconds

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
	$sql="delete from generalledger";
	$result=mysqli_query($con,$sql);

	//////////////////////////Share///////////////////////////////////////////////
	$head="Share";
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
			$sql8="select sum(facval*numofsha),sum(entfee),sum(sercha),
			sum(mis)from sharetran where 
			debcre='".$cre."' and dat<'".$_GET['dat']."' and
			shanam='".$r1[0]."' ";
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
			
			///////////////DEBIT/////////////////////
			$deb=2; //debit
			$debcash=0;
			$sql10="select sum(facval*numofsha) from sharetran where 
			debcre='".$deb."' and dat<'".$_GET['dat']."' and shanam='".$r1[0]."'";
			$result10=mysqli_query($con,$sql10);
				$r10=mysqli_fetch_array($result10);
				if(!$r10[0]==null)
				$debcash=$r10[0];
			
			//Share Old Balance
			$shaob=$crecash-$debcash;
			$entob=$entcas;
			$serob=$sercas;
			$misob=$miscas;
			$stadat1=New DateTime();
			$enddat2=New DateTime();						
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$cre=1; 
				//echo $date->format("Y-m-d")."<br>";
				$d=$date->format("Y-m-d");
				$sql2="select sum(facval*numofsha),sum(entfee),sum(sercha),sum(mis) from sharetran 
				where bracod='".$_GET['bracod']."' and shanam='".$r1[0]."' and dat='".$d."' and  
				debcre='".$cre."'";
				$res2=mysqli_query($con,$sql2);
				$row2=mysqli_num_rows($res2);
				if($row2>0)
				{
					$r2=mysqli_fetch_array($res2);
					$shacre2=0;
					$shacre2=$r2[0];	
				}
				///////////////DEBIT/////////////////////
				$deb=2; //debit
				$sql3="select sum(facval*numofsha) from sharetran where bracod='".$_GET['bracod']."' 
				and  dat='".$d."' and shanam='".$r1[0]."' and debcre='".$deb."'";
				$res3=mysqli_query($con,$sql3);
				$row3=mysqli_num_rows($res3);
				if($row3>0)
				{
					$r3=mysqli_fetch_array($res3);
					$shadeb2=0;
					if(!$r3[0]==null)
					$shadeb2=$r3[0];
				}
				//Calculating share Current Balance
				$shacb=($shaob+$shacre2)-$shadeb2;

				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$shaeng."','".$shakan."',
				'".$shaob."','".$d."','".$shacre2."','".$shadeb2."','".$shacb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				
				//updating Share  Old balance
				$shaob=$shacb;

				/* $heanam=$shaeng." Enterence Fee";
				$heanamkan=$shakan." Enterence Fee"; */
				$heanam=$shaeng." ".$engnam[0];
				$heanamkan=$shakan." ".$kannam[0];
				$entcb=0;
				$entcb=($entob+$r2[1]);
				$sql66="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."','".$entob."',
				'".$d."','".$r2[1]."',0,'".$entcb."')";
				$result66=mysqli_query($con,$sql66);
				if($result66)
					$x=1;

				//updating Share Enterence fee Old balance
				$entob=$entcb;
								
				/* $heanam=$shaeng." Service Charge";
				$heanamkan=$shakan." Service Charge"; */
				$heanam=$shaeng." ".$engnam[1];
				$heanamkan=$shakan." ".$kannam[1];
				$sercb=0;
				$sercb=($serob+$r2[2]);
				$sql77="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."','".$serob."',
				'".$d."','".$r2[2]."',0,'".$sercb."')";
				$result77=mysqli_query($con,$sql77);
				if($result77)
					$x=1;

				//updating Share service charge Old balance
				$serob=$sercb;
								
				/* $heanam=$shaeng." Misc";
				$heanamkan=$shakan." Misc"; */
				$heanam=$shaeng." ".$engnam[2];
				$heanamkan=$shakan." ".$kannam[2];
				$miscb=0;
				$miscb=($misob+$r2[3]);
				$sql33="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."','".$misob."',
				'".$d."','".$r2[3]."',0,'".$miscb."')";
				$result33=mysqli_query($con,$sql33);
				if($result33)
					$x=1;
					
				//updating Share Misc Old balance
				$misob=$miscb;
			}//END OF DATE FOR LOOP
						
		}//End of Share Name while

	}//end of if

	////////////////////////////////////SB ACCOUNT////////////////////////////
	$head="SB";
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
				$cash=1; //cash
				$sbcb=0;
				$crecash1=0;
				$debcash1=0;
				$sbob=0;
				$sql8="select sum(credit),sum(debit) from sbtra where 
				dat<'".$_GET['dat']."' and typofsb='".$r1[0]."' and
				bracod='".$_GET['bracod']."'";
				$result8=mysqli_query($con,$sql8);
					$r8=mysqli_fetch_array($result8);
				if(!$r8[0]==null)
					$crecash1=$r8[0];
				if(!$r8[1]==null)
					$debcash1=$r8[1];
				
				//Share Old Balance
				$sbob=$crecash1-$debcash1;
				$stadat1=New DateTime();
				$enddat2=New DateTime();							
				$stadat1=new DateTime($_GET['dat']);
				$enddat2=new DateTime($_GET['enddat']);
				$enddat1=$enddat2->add(new DateInterval('P1D'));
				$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql5="select sum(credit),sum(debit) from sbtra where bracod='".$_GET['bracod']."'
					and dat='".$d."' and typofsb='".$r1[0]."' ";
				$res5=mysqli_query($con,$sql5);
				$row5=mysqli_num_rows($res5);
				$sbcre2=0;
				$sbdeb2=0;
				if($row5>0)
				{
					$r5=mysqli_fetch_array($res5);
					if(!$r5[0]==null)
						$sbcre2=$r5[0];
					if(!$r5[1]==null)
						$sbdeb2=$r5[1];
				}

				//Calculating SB Current Balance
				$sbcb=($sbob+$sbcre2)-$sbdeb2;
				
				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$sbeng."','".$sbkan."',
				'".$sbob."','".$d."','".$sbcre2."','".$sbdeb2."','".$sbcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
					
				//updating Share  Old balance
				$sbob=$sbcb;
			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "1".$error;
		}
	}//end of if

	////////////////////////////////////SB Interest////////////////////////////
	$head="SB";
	$sql1="select typofsb from sbinterest where bracod='".$_GET['bracod']."' group by typofsb";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{  //SB Name While
			//$sbeng=$r1[0]." Interest";
			$sbeng=$r1[0]." ".$engnam[6];
			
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
				$sbkan=$r77[0]." ".$kannam[6]; //SB Kannada Name
			}
				
			//finding credit AND Debit On this Date wrt cash and contra
			$sbcb=0;
			$debcash1=0;
			$sbob=0;
			$sql8="select sum(amo) from sbinterest where 
			dat<'".$_GET['dat']."' and typofsb='".$r1[0]."' and
			bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$debcash1=$r8[0];
			
			//Share Old Balance
			$sbob=$debcash1;
			$stadat1=New DateTime();
			$enddat2=New DateTime();							
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql5="select sum(amo) from sbinterest where bracod='".$_GET['bracod']."'
					and dat='".$d."' and typofsb='".$r1[0]."' ";
				$res5=mysqli_query($con,$sql5);
				$row5=mysqli_num_rows($res5);
				$sbdeb2=0;
				if($row5>0)
				{
					$r5=mysqli_fetch_array($res5);
					if(!$r5[0]==null)
						$sbdeb2=$r5[0];
				}

				//Calculating SB Current Balance
				$sbcb=$sbob+-$sbdeb2;
					
				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$sbeng."','".$sbkan."',
				'".$sbob."','".$d."',0,'".$sbdeb2."','".$sbcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
					
				//updating SB  Old balance
				$sbob=$sbcb;
			}//END OF DATE FOR LOOP				
		}//End of SB Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "2".$error;
		}
	}//end of if

	////////////////////////////////////TERM DEPOSIT ACCOUNT////////////////////////////
	$head="TD";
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
			$tdcb=0;
			$miscb=0;
			$misccb=0;
			$intcb=0;
			$sbintcb=0;
			$debcash2=0;
			$misamocas=0;
			$intamocas=0;
			$sbintamocas=0;
			$tdob=0;
			$miscob=0;
			$intob=0;
			$sbintob=0;
			////////////////////////CASH//////////////////////
			$witdat="1986-01-01";
			$sql8="select sum(depamo),sum(witamo),sum(misamo),sum(witintamo) 
			,sum(sbintamo) from deposittermnew where bracod='".$_GET['bracod']."' 
				and (casdat<'".$_GET['dat']."' or ((witdat<'".$_GET['dat']."') and (witdat>'".$witdat."')) )
			and typofterm='".$r1[0]."' ";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash2=$r8[0];
			if(!$r8[1]==null)
				$debcash2=$r8[1];
			if(!$r8[2]==null)
				$misamocas=$r8[2];
			if(!$r8[3]==null)
				$intamocas=$r8[3];
			if(!$r8[4]==null)
				$sbintamocas=$r8[4];
			
			$misob=0;
			$sql9="select sum(traamo) from mistransaction where bracod='".$_GET['bracod']."' and
			casdat<'".$_GET['dat']."' and typofterm='".$r1[0]."'";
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
			$tdob=$crecash2-$debcash2;
			$miscob=$misamocas;
			$intob=$intamocas;
			$sbintob=$sbintamocas;
			$stadat1=New DateTime();
			$enddat2=New DateTime();						
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql7="select sum(depamo) from deposittermnew where bracod='".$_GET['bracod']."'
				and casdat='".$d."'and typofterm='".$r1[0]."' ";
				$res7=mysqli_query($con,$sql7);
				$row7=mysqli_num_rows($res7);
				$tdnam="TD";
				$tdcre2=0;
				if($row7>0)
				{
					$r7=mysqli_fetch_array($res7);
					if(!$r7[0]==null)
						$tdcre2=$r7[0];					
				}

				$sql8="select sum(witamo),sum(witintamo) ,sum(sbintamo) from deposittermnew 
				where bracod='".$_GET['bracod']."' and witdat='".$d."' and typofterm='".$r1[0]."'";
				$res8=mysqli_query($con,$sql8);
				$row8=mysqli_num_rows($res8);
				$witamo=0;
				$witintamo=0;
				$sbintamo=0;
				if($row8>0)
				{
					$r8=mysqli_fetch_array($res8);
					if(!$r8[0]==null)
						$witamo=$r8[0];
					if(!$r8[1]==null)
						$witintamo=$r8[1];
					if(!$r8[2]==null)
						$sbintamo=$r8[2];
				}

				$sql9="select sum(traamo) from mistransaction where bracod='".$_GET['bracod']."' and
				casdat='".$d."' and typofterm='".$r1[0]."'";
				$res9=mysqli_query($con,$sql9);
				$row9=mysqli_num_rows($res9);
				$misdeb=0;
				if($row9>0)
				{
					$r9=mysqli_fetch_array($res9);
					if(!$r9[0]==null)
						$misdeb=$r9[0];
				}
				//Calculating Term Current Balance
				$tdcb=($tdob+$tdcre2)-$witamo;
						
							
				//Inserting Data into maincashbook table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$tereng."','".$terkan."',
				'".$tdob."','".$d."','".$tdcre2."','".$witamo."','".$tdcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//updating Share  Old balance
				$tdob=$tdcb;
				

				//MIS
				/* $heanam=$tereng." MIS";
				$heanamkan=$terkan." MIS"; */
				$heanam=$tereng." ".$engnam[4];
				$heanamkan=$terkan." ".$kannam[4];
				$miscb=($misob-$misdeb);
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$misob."','".$d."',0,'".$misdeb."','".$miscb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//updating Share  Old balance
				$misob=$miscb;
				
				//Interest Amount 
				/* $heanam=$tereng." Interest Amt";
				$heanamkan=$terkan." Interest Amt"; */
				$heanam=$tereng." ".$engnam[6];
				$heanamkan=$terkan." ".$kannam[6];
				$intcb=($intob-$witintamo);
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$intob."','".$d."',0,'".$witintamo."','".$intcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//updating Share  Old balance
				$intob=$intcb;	

				//SB Interest AMount
				/* $heanam=$tereng." SB Interest Amt";
				$heanamkan=$terkan." SB Interest Amt"; */
				$heanam=$tereng." ".$engnam[7];
				$heanamkan=$terkan." ".$kannam[7];
				$sbintcb=($sbintob-$sbintamo);
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$sbintob."','".$d."',0,'".$sbintamo."','".$sbintcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//updating Share  Old balance
				$sbintob=$sbintcb;
			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "3".$error;
		}
	}//end of if

	////////////////////////////////////Fixed DEPOSIT ACCOUNT////////////////////////////
	$head="FD";
	$sql1="select typoffd from depositfdnew where bracod='".$_GET['bracod']."'group by typoffd";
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
			$fdcb=0;
			$fdintcb=0;
			$fdsbintcb=0;
			$debcash3=0;
			$intamocas3=0;
			$sbintamocas3=0;
			$witdat="1986-01-01";
			////////////////////////CASH//////////////////////
			$sql8="select sum(depamo),sum(witamo),sum(witintamo) 
			,sum(sbintamo) from depositfdnew 
			where (casdat<'".$_GET['dat']."' or ((witdat<'".$_GET['dat']."') and (witdat>'".$witdat."')))
			and typoffd='".$r1[0]."' and bracod='".$_GET['bracod']."' ";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash3=$r8[0];
			if(!$r8[1]==null)
				$debcash3=$r8[1];
			if(!$r8[2]==null)
				$intamocas3=$r8[2];
			if(!$r8[3]==null)
				$sbintamocas3=$r8[3];
			
			//FD Provision
			$provob=0;
			$sql9="select sum(intamo) from fdprovision where bracod='".$_GET['bracod']."' and
			prodat<'".$_GET['dat']."' and typoffd='".$r1[0]."'";
				$res9=mysqli_query($con,$sql9);
			$row9=mysqli_num_rows($res9);
			$provcb=0;
			if($row9>0)
			{
				$r9=mysqli_fetch_array($res9);
				if(!$r9[0]==null)
					$provob=$r9[0];
			}
			
			//FD Old Balance
			$fdob=$crecash3-$debcash3;
			$fdintob=$intamocas3;
			$fdsbintob=$sbintamocas3;
			$stadat1=New DateTime();
			$enddat2=New DateTime();						
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql11="select sum(depamo) from depositfdnew where bracod='".$_GET['bracod']."'
				and casdat='".$d."' and typoffd='".$r1[0]."' ";
				$res11=mysqli_query($con,$sql11);
				$row11=mysqli_num_rows($res11);
				$fdnam="FD";
				$fdcre=0;
				if($row11>0)
				{
					$r11=mysqli_fetch_array($res11);
					if(!$r11[0]==null)
						$fdcre=$r11[0];					
				}

				$sql12="select sum(witamo),sum(witintamo) ,sum(sbintamo) from depositfdnew 
				where bracod='".$_GET['bracod']."' and witdat='".$d."' and typoffd='".$r1[0]."'";
				$res12=mysqli_query($con,$sql12);
				$row12=mysqli_num_rows($res12);
				$witamo1=0;
				$fddeb=0;
				$witintamo1=0;
				$sbintamo1=0;
				if($row12>0)
				{
					$r12=mysqli_fetch_array($res12);
					if(!$r12[0]==null)
						$witamo1=$r12[0];
					if(!$r12[1]==null)
						$witintamo1=$r12[1];
					if(!$r12[2]==null)
						$sbintamo1=$r12[2];
				}
				
				////Adding generated Interest Jamma when maturity ampamt=witamt
				$sql9="select matdat,witdat from depositfdnew where witdat='".$d."' and typoffd='".$r1[0]."' and 
				bracod='".$_GET['bracod']."'";
				$result9=mysqli_query($con,$sql9);
				while($r9=mysqli_fetch_array($result9))
				{
					if($r9[1]>=$r9[0])
					{
						$witamo1=$witamo1+$witintamo1; //wit int amt
						$fdcre=$fdcre+$witintamo1;
					}
				}
				/////////////////////////////////////////////////////////

				/////////FD provision
				$sql9="select sum(intamo) from fdprovision where bracod='".$_GET['bracod']."' and
				prodat='".$d."' and typoffd='".$r1[0]."'";
				$res9=mysqli_query($con,$sql9);
				$row9=mysqli_num_rows($res9);
				$provdeb=0;
				if($row9>0)
				{
					$r9=mysqli_fetch_array($res9);
					if(!$r9[0]==null)
						$provdeb=$r9[0];
				}

				//Calculating FD Current Balance
				$fdcb=($fdob+$fdcre)-$witamo1;


				//FD Provision
				/* $heanam=$fdeng." provision";
				$heanamkan=$fdkan." provision"; */
				$heanam=$fdeng." ".$engnam[5];
				$heanamkan=$fdkan." ".$kannam[5];
				$provcb=($provob-$provdeb);
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$provob."','".$d."',0,'".$provdeb."','".$provcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//updating Share  Old balance
				$provob=$provcb;

				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$fdeng."','".$fdkan."',
				'".$fdob."','".$d."','".$fdcre."','".$witamo1."','".$fdcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				/* else
				{
					$error=mysqli_error($con);
					echo $error;
				} */
				
				//updating Share  Old balance
				$fdob=$fdcb;
				
		
				//SB Interest Amount
				/* $heanam=$fdeng." SB Interest Amt";
				$heanamkan=$fdkan." SB Interest Amt"; */
				$heanam=$fdeng." ".$engnam[7];
				$heanamkan=$fdkan." ".$kannam[7];
				$fdsbintcb=($fdsbintob-$sbintamo1);
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$fdsbintob."','".$d."',0,'".$sbintamo1."','".$fdsbintcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//updating Share  Old balance
				$fdsbintob=$fdsbintcb;
				
				//Interest Amount 
				/* $heanam=$fdeng." Interest Amt";
				$heanamkan=$fdkan." Interest Amt"; */
				$heanam=$fdeng." ".$engnam[6];
				$heanamkan=$fdkan." ".$kannam[6];
				$witintcr=0;
				$witintdr=0;
				if($witintamo1>=0)
					$witintdr=$witintamo1;
				else 
					$witintcr=$witintamo1-($witintamo1*2);
					
				$fdintcb=($fdintob+$witintcr)-$witintdr;
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$fdintob."','".$d."','".$witintcr."','".$witintdr."','".$fdintcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//updating Share  Old balance
				$fdintob=$fdintcb;	
			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "4".$error;
		}
	}//end of if	

	///////////////////////////////PIGMY//////////////////////////////////////////////
	//1.Pigmy Agent Posting
	$head="Pigmy";
	$sql1="select typofpig from pigmyagentposting where bracod='".$_GET['bracod']."'
	group by typofpig";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{  //PIGMY Name While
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

			//finding credit AND Debit On this Date wrt cash and contra
			$pigob1=0;
			$pigcb1=0;
			$crecash4=0;
			$debcash4=0;
			$sql8="select sum(credit),sum(debit) from pigmyagentposting
			where tradat<'".$_GET['dat']."' and typofpig='".$r1[0]."' and 
			bracod='".$_GET['bracod']."'  ";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash4=$r8[0];
			if(!$r8[1]==null)
				$debcash4=$r8[1];
			
			//pigmy Old Balance
			$pigob1=$crecash4-$debcash4;
			$stadat1=New DateTime();
			$enddat2=New DateTime();						
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");						
				//1.Pigmy Agent Posting
				$sql14="select sum(credit),sum(debit) from pigmyagentposting where bracod='".$_GET['bracod']."'
				and tradat='".$d."' and typofpig='".$r1[0]."'";
				$res14=mysqli_query($con,$sql14);
				$row14=mysqli_num_rows($res14);
				$heanam="pig age pos";
				$credit5=0;
				$debit5=0;
				if($row14>0)
				{
					$r14=mysqli_fetch_array($res14);
					if(!$r14[0]==null)
						$credit5=$r14[0];
					if(!$r14[1]==null)
						$debit5=$r14[1];
				}
				//Calculating pig agent posting Current Balance
				$pigcb1=($pigob1+$credit5)-$debit5;
							
				/* $pigeng1=$pigeng." Agent Posting";
				$pigkan1=$pigkan." Agent Posting"; */
				$pigeng1=$pigeng." ".$engnam[12];
				$pigkan1=$pigkan." ".$kannam[12];
				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$pigeng1."','".$pigkan1."',
				'".$pigob1."','".$d."','".$credit5."','".$debit5."','".$pigcb1."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//updating pigmy agent posting  Old balance
				$pigob1=$pigcb1;

			}//END OF DATE FOR LOOP
					
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "5".$error;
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
			
			//finding credit AND Debit On this Date wrt cash and contra
			$pigob2=0;
			$pigcb2=0;
			$crecash5=0;
			$debcash5=0;
			$sql8="select sum(credit),sum(debit) from pigmyaccountposting
			where tradat<'".$_GET['dat']."' and typofpig='".$r1[0]."' and
			bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash5=$r8[0];
			if(!$r8[1]==null)
				$debcash5=$r8[1];
			
			//Calculating Pig Account Posting old balance
			$pigob2=$crecash5-$debcash5;
			$stadat1=New DateTime();
			$enddat2=New DateTime();						
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");			
				$sql16="select sum(credit),sum(debit) from pigmyaccountposting where bracod='".$_GET['bracod']."'
				and tradat='".$d."' and typofpig='".$r1[0]."' ";
				$res16=mysqli_query($con,$sql16);
				$row16=mysqli_num_rows($res16);
				$credit6=0;
				$debit6=0;
				if($row16>0)
				{
					$r16=mysqli_fetch_array($res16);
					if(!$r16[0]==null)
						$credit6=$r16[0];
					if(!$r16[1]==null)
						$debit6=$r16[1];
				}	
				//Calculating pig account posting Current Balance
				$pigcb2=($pigob2+$credit6)-$debit6;
				
				/* $pigeng1=$pigeng." Account Posting";
				$pigkan1=$pigkan." Account Posting"; */
				$pigeng1=$pigeng." ".$engnam[11];
				$pigkan1=$pigkan." ".$kannam[11];
				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$pigeng1."','".$pigkan1."',
				'".$pigob2."','".$d."','".$credit6."','".$debit6."','".$pigcb2."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//updating pigmy agent posting  Old balance
				$pigob2=$pigcb2;

			}//END OF DATE FOR LOOP
					
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "6".$error;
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
			$pigcb3=0;
			$pigintob=0;
			$pigintcb=0;
			$pigmisob=0;
			$pigmiscb=0;
			$cloamocas99=0;
			$intamocas99=0;
			$comamocas99=0;
			$misccas99=0;
			$pigreccomcb=0;
			$clodat="1986-01-01";
			$sql44="select sum(cloamo),sum(intamo),sum(misc),sum(comamo) from depositpigmynew where 
			typofpig='".$r1[0]."' and ((clodat<'".$_GET['dat']."') and (clodat>'".$clodat."')) and 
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
			if(!$r44[3]==null)
				$comamocas99=$r44[3];
			
			//FD Old Balance
			$pigob3=$cloamocas99;
			$pigintob=$intamocas99;
			$pigmisob=$misccas99;
			$pigreccomob=$comamocas99;

			$stadat1=New DateTime();
			$enddat2=New DateTime();						
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql17="select sum(cloamo),sum(intamo),sum(misc),sum(comamo) from depositpigmynew where bracod='".$_GET['bracod']."'
				and clodat='".$d."' and typofpig='".$r1[0]."' ";
				$res17=mysqli_query($con,$sql17);
				$row17=mysqli_num_rows($res17);
				$cloamo1=0;
				$intamo1=0;
				$misc1=0;
				$comamo1=0;
				if($row17>0)
				{
					$r17=mysqli_fetch_array($res17);
					if(!$r17[0]==null)
						$cloamo1=$r17[0];
					if(!$r17[1]==null)
						$intamo1=$r17[1];
					if(!$r17[2]==null)
						$misc1=$r17[2];
					if(!$r17[3]==null)
						$comamo1=$r17[3];
				}	
				$pigcb3=$pigob3-$cloamo1;
				$pigintcb=$pigintob-$intamo1;
				$pigmiscb=$pigmisob-$misc1;
				$pigreccomcb=$pigreccomob+$comamo1;

				/* $pigeng1=$pigeng7." Commission Received";
				$pigkan1=$pigkan7." Commission Received"; */
				$pigeng1=$pigeng7." ".$engnam[9];
				$pigkan1=$pigkan7." ".$kannam[9];
				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$pigeng1."','".$pigkan1."',
				'".$pigreccomob."','".$d."','".$comamo1."',0,'".$pigreccomcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$pigob3=$pigcb3;
					
				/* $pigeng1=$pigeng7." Close Amt";
				$pigkan1=$pigkan7." Close Amt"; */
				$pigeng1=$pigeng7." ".$engnam[13];
				$pigkan1=$pigkan7." ".$kannam[13];
				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$pigeng1."','".$pigkan1."',
				'".$pigob3."','".$d."',0,'".$cloamo1."','".$pigcb3."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$pigob3=$pigcb3;
				
				/* $pigeng1=$pigeng7."  Interest Amt";
				$pigkan1=$pigkan7."  Interest Amt"; */
				$pigeng1=$pigeng7." ".$engnam[6];
				$pigkan1=$pigkan7." ".$kannam[6];
				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$pigeng1."','".$pigkan1."',
				'".$pigintob."','".$d."',0,'".$intamo1."','".$pigintcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$pigintob=$pigintcb;
				
				/* $pigeng1=$pigeng7." Misc Amt";
				$pigkan1=$pigkan7." Misc Amt"; */
				$pigeng1=$pigeng7." ".$engnam[2];
				$pigkan1=$pigkan7." ".$kannam[2];
				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$pigeng1."','".$pigkan1."',
				'".$pigmisob."','".$d."',0,'".$misc1."','".$pigmiscb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$pigmisob=$pigmiscb;

			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "7".$error;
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
			$pigcb4=0;
			$sql8="select sum(comamo) from pigmyagentcommision
			where tradat<'".$_GET['dat']."' and typofpig='".$r1[0]."'
			and bracod='".$_GET['bracod']."' ";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$comcrecash6=$r8[0];
			//pigmy Old Balance
			$pigob4=$comcrecash6;
			$stadat1=New DateTime();
			$enddat2=New DateTime();						
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql18="select sum(comamo) from pigmyagentcommision where bracod='".$_GET['bracod']."'
				and tradat='".$d."' and typofpig='".$r1[0]."'";
				$res18=mysqli_query($con,$sql18);
				$row18=mysqli_num_rows($res18);
				$comamo=0;
				if($row18>0)
				{
					$r18=mysqli_fetch_array($res18);
					if(!$r18[0]==null)
						$comamo=$r18[0];
				}	
				$pigcb4=$pigob4-$comamo;
				
				/* $pigeng1=$pigeng6." Agent Commission";
				$pigkan1=$pigkan6." Agent Commission"; */
				$pigeng1=$pigeng6." ".$engnam[10];
				$pigkan1=$pigkan6." ".$kannam[10];
				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$pigeng1."','".$pigkan1."',
				'".$pigob4."','".$d."',0,'".$comamo."','".$pigcb4."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$pigob4=$pigcb4;

			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "8".$error;
		}
	}//end of if

	////////////////////////////RD////////////////////////////////////////
	//1.Create new RD
	$head="RD";
	$sql1="select typofrd from rddeposit where bracod='".$_GET['bracod']."' group by typofrd";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{  //RD Agent no While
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
			
			//finding credit On this Date wrt cash and contra
			$crecash7=0;
			$rdob1=0;
			$rdcb1=0;

			$sql8="select sum(credit) from rddeposit
			where tradat<'".$_GET['dat']."' and typofrd='".$r1[0]."' 
			and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash7=$r8[0];
					
			$rdob1=$crecash7;
			$stadat1=New DateTime();
			$enddat2=New DateTime();				
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql20="select sum(credit) from rddeposit where bracod='".$_GET['bracod']."'
				and tradat='".$d."' and typofrd='".$r1[0]."' ";
				$res20=mysqli_query($con,$sql20);
				$row20=mysqli_num_rows($res20);
				$credit2=0;
				if($row20>0)
				{
					$r20=mysqli_fetch_array($res20);
					if(!$r20[0]==null)
						$credit2=$r20[0];
				}
				$rdcb1=$rdob1+$credit2;
			
				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$rdeng7."','".$rdkan7."',
				'".$rdob1."','".$d."','".$credit2."',0,'".$rdcb1."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$rdob1=$rdcb1;

			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "9".$error;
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
			
			//fetching RD Kannada Name
			$sql77="select rddepkan from masterrd where 
			bracod='".$_GET['bracod']."' and rddepeng='".$r1[0]."'";
			$result77=mysqli_query($con,$sql77);
			$row77=mysqli_num_rows($result77);
			if($row77==0)
				$rdkan8=0;
			else if($row77==1)
			{
				$r77=mysqli_fetch_array($result77);
				$rdkan8=$r77[0]; //RD Kannada Name
			}
			
			//finding credit AND Debit On this Date wrt cash and contra
			$comcrecash8=0;
			$rdob2=0;
			$rdcb2=0;
			$sql8="select sum(comamo) from rdagentcommision
			where tradat<'".$_GET['dat']."' and typofrd='".$r1[0]."' and 
			bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$comcrecash8=$r8[0];
			
			$rdob2=$comcrecash8;
			$stadat1=New DateTime();
			$enddat2=New DateTime();						
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql21="select sum(comamo) from rdagentcommision where bracod='".$_GET['bracod']."'
				and tradat='".$d."' and typofrd='".$r1[0]."' ";
				$res21=mysqli_query($con,$sql21);
				$row21=mysqli_num_rows($res21);
				$rddeb2=0;
				if($row21>0)
				{
					$r21=mysqli_fetch_array($res21);
					if(!$r21[0]==null)
						$rddeb2=$r21[0];
				}
				$rdcb2=$rdob2-$rddeb2;
				
				/* $rdeng9=$rdeng8." Agent Commission";
				$rdkan9=$rdkan8." Agent Commission"; */
				$rdeng9=$rdeng8." ".$engnam[10];
				$rdkan9=$rdkan8." ".$kannam[10];
				//Inserting Data into generalledger table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$rdeng9."','".$rdkan9."',
				'".$rdob2."','".$d."',0,'".$rddeb2."','".$rdcb2."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$rdob2=$rdcb2;

			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "10".$error;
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
			
			$cloamocas9=0;
			$intamocas9=0;
			$misccas9=0;
			$rdcloob=0;
			$rdintob=0;
			$rdmisob=0;
			$rdclocb=0;
			$rdintcb=0;
			$rdmiscb=0;	
			$clodat="1986-01-01";
			$sql44="select sum(cloamo),sum(intamo),sum(misc) from depositrdnew where 
			((clodat<'".$_GET['dat']."') and (clodat>'".$clodat."')) and typofrd='".$r1[0]."' ";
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
			$stadat1=New DateTime();
			$enddat2=New DateTime();	
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql22="select sum(cloamo),sum(intamo),sum(misc) from depositrdnew where bracod='".$_GET['bracod']."'
				and clodat='".$d."' and typofrd='".$r1[0]."' ";
				$res22=mysqli_query($con,$sql22);
				$row22=mysqli_num_rows($res22);
				$cloamo2=0;
				$intamo2=0;
				$misc2=0;
				if($row22>0)
				{
					$r22=mysqli_fetch_array($res22);
					if(!$r22[0]==null)
						$cloamo2=$r22[0];
					if(!$r22[1]==null)
						$intamo2=$r22[1];
					if(!$r22[2]==null)
						$misc2=$r22[2];
				}
				$rdclocb=$rdcloob-$cloamo2;
				$rdintcb=$rdintob-$intamo2;
				$rdmiscb=$rdmisob-$misc2;

				/* $rdeng1=$rdeng7." Close Amt";
				$rdkan1=$rdkan7." Close Amt"; */
				$rdeng1=$rdeng7." ".$engnam[13];
				$rdkan1=$rdkan7." ".$kannam[13];
				//Inserting Data into maincashbook table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$rdeng1."','".$rdkan1."',
				'".$rdcloob."','".$d."',0,'".$cloamo2."','".$rdclocb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$rdcloob=$rdclocb;

				/* $rdeng1=$rdeng7." Interest Amt";
				$rdkan1=$rdkan7." Interest Amt"; */
				$rdeng1=$rdeng7." ".$engnam[6];
				$rdkan1=$rdkan7." ".$kannam[6];
				//Inserting Data into maincashbook table					
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$rdeng1."','".$rdkan1."',
				'".$rdintob."','".$d."',0,'".$intamo2."','".$rdintcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$rdintob=$rdintcb;

				/* $rdeng1=$rdeng7. " Misc Amt";
				$rdkan1=$rdkan7. " Misc Amt"; */
				$rdeng1=$rdeng7." ".$engnam[2];
				$rdkan1=$rdkan7." ".$kannam[2];
				//Inserting Data into maincashbook table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$rdeng1."','".$rdkan1."',
				'".$rdmisob."','".$d."',0,'".$misc2."','".$rdmiscb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$rdmisob=$rdmiscb;
			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "11".$error;
		}
	}//end of if

					
	/////////////////////Installment Loan////////////////////////
	$head="Loan";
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
			$inscb=0;
			$insintob=0;
			$insintcb=0;
			$inspancb=0;
			$inspanob=0;
			$insmisob=0;
			$insmiscb=0;
			$sql8="select sum(loapaid),sum(witamt),sum(intpaid),
			sum(panintpaid),sum(misc) from instalment_loan_tran where 
			casdat<'".$_GET['dat']."' and typofloa='".$r1[0]."' and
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
			//Calculating Old balance
			$insob=$debcash11-$crecash11;
			$insintob=$intcas11;
			$inspanob=$panintcas11;
			$insmisob=$miscas11;
			$stadat1=New DateTime();
			$enddat2=New DateTime();					
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql23="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
				instalment_loan_tran where bracod='".$_GET['bracod']."' and casdat='".$d."' 
				and typofloa='".$r1[0]."'";
				$res23=mysqli_query($con,$sql23);
				$row23=mysqli_num_rows($res23);
				$insloacre2=0;
				$insloadeb2=0;
				if($row23>0)
				{
					$r23=mysqli_fetch_array($res23);
						if(!$r23[0]==null)
					$insloacre2=$r23[0];
					if(!$r23[4]==null)
						$insloadeb2=$r23[4];
				}
				$inscb=($insob+$insloacre2)-$insloadeb2;
				$insintcb=($insintob+$r23[1]);
				$inspancb=$inspanob+$r23[2];
				$insmiscb=$insmisob+$r23[3];

				//Inserting Data into maincashbook table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$loaeng11."','".$loakan11."',
				'".$insob."','".$d."','".$insloacre2."','".$insloadeb2."','".$inscb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$insob=$inscb;
				
				//Inserting Data into maincashbook table
				/* $heanam=$loaeng11." Interest Amt";
				$heanamkan=$loakan11." Interest Amt"; */
				$heanam=$loaeng11." ".$engnam[6];
				$heanamkan=$loakan11." ".$kannam[6];
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$insintob."','".$d."','".$r23[1]."',0,'".$insintcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$insintob=$insintcb;

								
				//Inserting Data into maincashbook table
				/* $heanam=$loaeng11." Panel Interest Amt";
				$heanamkan=$loakan11." Panel Interest Amt"; */
				$heanam=$loaeng11." ".$engnam[8];
				$heanamkan=$loakan11." ".$kannam[8];
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$inspanob."','".$d."','".$r23[2]."',0,'".$inspancb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$inspanob=$inspancb;
			
				//Inserting Data into maincashbook table
				/* $heanam=$loaeng11." Misc Amt";
				$heanamkan=$loakan11." Misc Amt"; */
				$heanam=$loaeng11." ".$engnam[2];
				$heanamkan=$loakan11." ".$kannam[2];
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$insmisob."','".$d."','".$r23[3]."',0,'".$insmiscb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$insmisob=$insmiscb;
			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "12".$error;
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
			$noninscb=0;
			$noninsintob=0;
			$noninsintcb=0;
			$noninspancb=0;
			$noninspanob=0;
			$noninsmisob=0;
			$noninsmiscb=0;
			$sql8="select sum(loapaid),sum(witamt),sum(intpaid),
			sum(panintpaid),sum(misc) from noninstalment_loan_tran where 
			casdat<'".$_GET['dat']."' and typofloa='".$r1[0]."' and
			bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash12=$r8[0];
			if(!$r8[1]==null)
				$debcash12=$r8[1];
			if(!$r8[2]==null)
				$intcas12=$r8[2];
			if(!$r8[3]==null)
				$panintcas12=$r8[3];
			if(!$r8[4]==null)
				$miscas12=$r8[4];
			//Calculating Old balance
			$noninsob=$debcash12-$crecash12;
			$noninsintob=$intcas12;
			$noninspanob=$panintcas12;
			$noninsmisob=$miscas12;
			$stadat1=New DateTime();
			$enddat2=New DateTime();					
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql23="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
				noninstalment_loan_tran where bracod='".$_GET['bracod']."' and casdat='".$d."' 
				and typofloa='".$r1[0]."'";
				$res23=mysqli_query($con,$sql23);
				$row23=mysqli_num_rows($res23);
				$insloacre3=0;
				$insloadeb3=0;
				if($row23>0)
				{
					$r23=mysqli_fetch_array($res23);
						if(!$r23[0]==null)
					$insloacre3=$r23[0];
					if(!$r23[4]==null)
						$insloadeb3=$r23[4];
				}
				$noninscb=($noninsob+$insloacre3)-$insloadeb3;
				$noninsintcb=($noninsintob+$r23[1]);
				$noninspancb=$noninspanob+$r23[2];
				$noninsmiscb=$noninsmisob+$r23[3];
							
				//Inserting Data into maincashbook table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$loaeng11."','".$loakan11."',
				'".$noninsob."','".$d."','".$insloacre3."','".$insloadeb3."','".$noninscb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$noninsob=$noninscb;
				
				//Inserting Data into maincashbook table
				/* $heanam=$loaeng11." Interest Amt";
				$heanamkan=$loakan11." Interest Amt"; */
				$heanam=$loaeng11." ".$engnam[6];
				$heanamkan=$loakan11." ".$kannam[6];
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$noninsintob."','".$d."','".$r23[1]."',0,'".$noninsintcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$noninsintob=$noninsintcb;

							
				//Inserting Data into maincashbook table
				/* 	$heanam=$loaeng11." Panel Interest Amt";
				$heanamkan=$loakan11." Panel Interest Amt"; */
				$heanam=$loaeng11." ".$engnam[8];
				$heanamkan=$loakan11." ".$kannam[8];
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$noninspanob."','".$d."','".$r23[2]."',0,'".$noninspancb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$noninspanob=$noninspancb;
			
				//Inserting Data into maincashbook table
				/* $heanam=$loaeng11." Misc Amt";
				$heanamkan=$loakan11." Misc Amt"; */
				$heanam=$loaeng11." ".$engnam[2];
				$heanamkan=$loakan11." ".$kannam[2];
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$noninsmisob."','".$d."','".$r23[3]."',0,'".$noninsmiscb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$noninsmisob=$noninsmiscb;
			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "13".$error;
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
			//finding credit AND Debit On this Date wrt cash and contra
			$crecash13=0;
			$debcash13=0;
			$intcas13=0;
			$panintcas13=0;
			$miscas13=0;
			$depob=0;
			$depcb=0;
			$depintob=0;
			$depintcb=0;
			$deppancb=0;
			$deppanob=0;
			$depmisob=0;
			$depmiscb=0;
			$sql8="select sum(loapaid),sum(witamt),sum(intpaid),
			sum(panintpaid),sum(misc) from deposit_loan_tran where 
			casdat<'".$_GET['dat']."' and typofloa='".$r1[0]."' and
			bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash13=$r8[0];
			if(!$r8[1]==null)
				$debcash13=$r8[1];
			if(!$r8[2]==null)
				$intcas13=$r8[2];
			if(!$r8[3]==null)
				$panintcas13=$r8[3];
			if(!$r8[4]==null)
				$miscas13=$r8[4];
			//Calculating Old balance
			$depob=$debcash13-$crecash13;
			$depintob=$intcas13;
			$deppanob=$panintcas13;
			$depmisob=$miscas13;
			$stadat1=New DateTime();
			$enddat2=New DateTime();					
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql23="select sum(loapaid),sum(intpaid),sum(panintpaid),sum(misc),sum(witamt) from 
				deposit_loan_tran where bracod='".$_GET['bracod']."' and casdat='".$d."' 
				and typofloa='".$r1[0]."'";
				$res23=mysqli_query($con,$sql23);
				$row23=mysqli_num_rows($res23);
				$insloacre3=0;
				$insloadeb3=0;
				if($row23>0)
				{
					$r23=mysqli_fetch_array($res23);
					if(!$r23[0]==null)
					$insloacre3=$r23[0];
					if(!$r23[4]==null)
						$insloadeb3=$r23[4];
				}
				$depcb=($depob+$insloacre3)-$insloadeb3;
				$depintcb=($depintob+$r23[1]);
				$deppancb=$deppanob+$r23[2];
				$depmiscb=$depmisob+$r23[3];
							
				//Inserting Data into maincashbook table
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$loaeng11."','".$kan."',
				'".$depob."','".$d."','".$insloacre3."','".$insloadeb3."','".$depcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$depob=$depcb;
				
				//Inserting Data into maincashbook table
				//$heanam=$loaeng11." Interest Amt";
				$heanam=$loaeng11." ".$engnam[6];
				$heanamkan=$kan." ".$kannam[6];
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$depintob."','".$d."','".$r23[1]."',0,'".$depintcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$depintob=$depintcb;

								
				//Inserting Data into maincashbook table
				//$heanam=$loaeng11." Panel Interest Amt";
				$heanam=$loaeng11." ".$engnam[8];
				$heanamkan=$kan." ".$kannam[8];
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$deppanob."','".$d."','".$r23[2]."',0,'".$deppancb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$deppanob=$deppancb;

				//Inserting Data into maincashbook table
				//$heanam=$loaeng11." Misc Amt";
				$heanam=$loaeng11." ".$engnam[2];
				$heanamkan=$kan." ".$kannam[2];
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heanam."','".$heanamkan."',
				'".$depmisob."','".$d."','".$r23[3]."',0,'".$depmiscb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$depmisob=$depmiscb;
			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "14".$error;
		}
	}//end of if


	//////////////////////bank Transaction///////////////////////////
	$head="Bank transaction";
	$sql1="select bannameng from banktransaction group by bannameng";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{ 
			$heaeng44=$r1[0];
			
			//fetching Other Transaction head  Kannada Name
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
		
			//finding credit AND Debit On this Date wrt cash and contra
			$crecash44=0;
			$debcash44=0;
			$othob=0;
			$othcb=0;
			$sql8="select sum(cre),sum(deb) from banktransaction
			where casdat<'".$_GET['dat']."' and bannameng='".$r1[0]."'
			and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($con,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash44=$r8[0];
			if(!$r8[1]==null)
				$debcash44=$r8[1];
			//Calculating Old balance
			$othob=$crecash44-$debcash44;
			$stadat1=New DateTime();
			$enddat2=New DateTime();
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql29="select sum(cre),sum(deb) from banktransaction where bracod='".$_GET['bracod']."' 
				and casdat='".$d."' and bannameng='".$r1[0]."'";
				$res29=mysqli_query($con,$sql29);
				$row29=mysqli_num_rows($res29);
				$othcre2=0;
				$othdeb2=0;
				if($row29>0)
				{
					$r29=mysqli_fetch_array($res29);
					if(!$r29[0]==null)
						$othcre2=$r29[0];
					if(!$r29[1]==null)
						$othdeb2=$r29[1];
				}
				$othcb=($othob+$othcre2)-$othdeb2;						
									
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heaeng44."','".$heakan44."',
				'".$othob."','".$d."','".$othcre2."','".$othdeb2."','".$othcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$othob=$othcb;
			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "15".$error;
		}
	}//end of if



//------------------------- Updating Other Transaction AND Income AND Expanse Transaction-------------------------------------

	//////////////////////Other Transaction///////////////////////////
	$head="Other transaction";
	$sql1="select heanameng from otherstransaction where bracod='".$_GET['bracod']."'
	group by heanameng";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{ 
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

			$sql99="select subnameng,subnamkan from createothersubhead where 
			bracod='".$_GET['bracod']."' and selheanameng='".$r1[0]."'";
			$result99=mysqli_query($con,$sql99);
			$row99=mysqli_num_rows($result99);
			$subheanameng = 0;
			$subheanamkan = 0;
			if($row99 > 0)
			{
				while ($r99=mysqli_fetch_array($result99)) {
					$subheanameng = $r99[0];
					$subheanamkan = $r99[1];
					
					//finding credit AND Debit On this Date wrt cash and contra
					$crecash44=0;
					$debcash44=0;
					$othob=0;
					$othcb=0;
					$sql8="select sum(cre),sum(deb) from otherstransaction
					where casdat<'".$_GET['dat']."' and heanameng='".$r1[0]."' and bracod='".$_GET['bracod']."' and subnameng = '".$subheanameng."'";
					$result8=mysqli_query($con,$sql8);
					$r8=mysqli_fetch_array($result8);
					if(!$r8[0]==null)
						$crecash44=$r8[0];
					if(!$r8[1]==null)
						$debcash44=$r8[1];
		
					//Calculating Old balance
					$othob=$crecash44-$debcash44;
					$stadat1=New DateTime();
					$enddat2=New DateTime();
					$stadat1=new DateTime($_GET['dat']);
					$enddat2=new DateTime($_GET['enddat']);
					$enddat1=$enddat2->add(new DateInterval('P1D'));
					$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);
					foreach($datarange as $date)
					{
						$d=$date->format("Y-m-d");
						$sql29="select sum(cre),sum(deb) from otherstransaction where bracod='".$_GET['bracod']."' 
						and casdat='".$d."' and heanameng='".$r1[0]."' and subnameng = '".$subheanameng."'";
						$res29=mysqli_query($con,$sql29);
						// echo $sql29;
						$row29=mysqli_num_rows($res29);
						$othcre2=0;
						$othdeb2=0;
						if($row29>0)
						{
							$r29=mysqli_fetch_array($res29);
							if(!$r29[0]==null)
								$othcre2=$r29[0];
							if(!$r29[1]==null)
								$othdeb2=$r29[1];
						}
						$othcb=($othob+$othcre2)-$othdeb2;						
						$henameng = $heaeng44 .'/'.$subheanameng;					
						$henamkan = $heakan44 .'/'.$subheanamkan;					
						$sql55="insert into generalledger(head,heanameng,heanamkan,ob
						,dat,cr,dr,cb) values('".$head."','".$henameng."','".$henamkan."',
						'".$othob."','".$d."','".$othcre2."','".$othdeb2."','".$othcb."')";
						$result55=mysqli_query($con,$sql55);
						if($result55)
							$x=1;
						//Updating Old Balance
						$othob=$othcb;
					}//END OF DATE FOR LOOP
				}
			}
			
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "16".$error;
		}
	}//end of if
			





	//////////////////////Income And Expanse///////////////////////////
	$head="Income And Expanse";
	$sql1="select heanameng from incomeexpense where bracod='".$_GET['bracod']."'
	group by heanameng";
	$res1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{  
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

			$sql88 ="SELECT `incexpsubnameng`, `incexpsubnamkan` FROM `incomeexpensesubhead` where 
			bracod='".$_GET['bracod']."' and heanameng='".$r1[0]."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			$incexpsubnameng = 0;
			$incexpsubnamkan = 0;
			if($row88 > 0)
			{
				while ($r88=mysqli_fetch_array($result88)) {
					$incexpsubnameng = $r88[0];
					$incexpsubnamkan = $r88[1];

					//finding credit AND Debit On this Date wrt cash and contra
					$crecash55=0;
					$debcash55=0;
					$incob=0;
					$inccb=0;

					$sql8="select sum(incom),sum(expence) from incomeexpense
					where casdat<'".$_GET['dat']."' and heanameng='".$r1[0]."' and subnameng ='".$r88[0]."' 
					and bracod='".$_GET['bracod']."'";
					$result8=mysqli_query($con,$sql8);
					$r8=mysqli_fetch_array($result8);
					if(!$r8[0]==null)
						$crecash55=$r8[0];
					if(!$r8[1]==null)
						$debcash55=$r8[1];
					//Calculating Old balance
					$incob=$crecash55-$debcash55;
					
					$stadat1=New DateTime();
					$enddat2=New DateTime();					
					$stadat1=new DateTime($_GET['dat']);
					$enddat2=new DateTime($_GET['enddat']);
					$enddat1=$enddat2->add(new DateInterval('P1D'));
					$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);
		
					foreach($datarange as $date)
					{
						$d=$date->format("Y-m-d");
						$sql31="select sum(incom),sum(expence) from incomeexpense where bracod='".$_GET['bracod']."' 
						and casdat='".$d."' and heanameng='".$r1[0]."' and subnameng ='".$r88[0]."'";
						$res31=mysqli_query($con,$sql31);
						$row31=mysqli_num_rows($res31);
						$inccre7=0;
						$incdeb7=0;
						if($row31>0)
						{
							$r31=mysqli_fetch_array($res31);
							if(!$r31[0]==null)
								$inccre7=$r31[0];
							if(!$r31[1]==null)
								$incdeb7=$r31[1];
						}	
						$inccb=($incob+$inccre7)-$incdeb7;			
						
						$henameng = $heaeng55 .'/'.$incexpsubnameng;					
						$henamkan = $heakan55 .'/'.$incexpsubnamkan;
							
						$sql55="insert into generalledger(head,heanameng,heanamkan,ob
						,dat,cr,dr,cb) values('".$head."','".$henameng."','".$henamkan."',
						'".$incob."','".$d."','".$inccre7."','".$incdeb7."','".$inccb."')";
						$result55=mysqli_query($con,$sql55);
						if($result55)
							$x=1;

						// $sql55="insert into generalledger(head,heanameng,heanamkan,ob
						// ,dat,cr,dr,cb) values('".$head."','".$incexpsubnameng."','".$incexpsubnamkan."',
						// '".$incob."','".$d."','".$inccre7."','".$incdeb7."','".$inccb."')";
						// $result55=mysqli_query($con,$sql55);
						// if($result55)
						// 	$x=1;
						//Updating Old Balance
						$incob=$inccb;
					}//END OF DATE FOR LOOP
				}
			}
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "17".$error;
		}
	}//end of if







////////////////////////////////////Carrier-old Profit/loss////////////////////////////
$head="carrier";
$sql1="select headname,heakan from carrierprofitorloss where bracod='".$_GET['bracod']."' group by headname";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  //SB Name While
		$careng=$r1[0];
		$carkan=$r1[1];
		
		
				
				//finding credit AND Debit On this Date wrt cash and contra
				$cash=1; //cash
				$sbcb=0;
				$crecash1=0;
				$debcash1=0;
				$sbob=0;
				$sql8="select sum(credit),sum(debit) from profitorloss_tran where 
				casdat<'".$_GET['dat']."' and heanam='".$r1[0]."'  and
				bracod='".$_GET['bracod']."'";
				$result8=mysqli_query($con,$sql8);
					$r8=mysqli_fetch_array($result8);
				if(!$r8[0]==null)
					$crecash1=$r8[0];
				if(!$r8[1]==null)
					$debcash1=$r8[1];
				
				//Share Old Balance
				$sbob=$crecash1-$debcash1;
				$stadat1=New DateTime();
				$enddat2=New DateTime();							
				$stadat1=new DateTime($_GET['dat']);
				$enddat2=new DateTime($_GET['enddat']);
				$enddat1=$enddat2->add(new DateInterval('P1D'));
				$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

	foreach($datarange as $date)
	{
		$d=$date->format("Y-m-d");
		$sql5="select sum(credit),sum(debit) from profitorloss_tran where bracod='".$_GET['bracod']."'
			and casdat='".$d."' and heanam='".$r1[0]."' ";
		$res5=mysqli_query($con,$sql5);
		$row5=mysqli_num_rows($res5);
		$sbcre2=0;
		$sbdeb2=0;
		if($row5>0)
		{
			$r5=mysqli_fetch_array($res5);
			if(!$r5[0]==null)
				$sbcre2=$r5[0];
			if(!$r5[1]==null)
				$sbdeb2=$r5[1];
		}

		//Calculating SB Current Balance
		$sbcb=($sbob+$sbcre2)-$sbdeb2;
			
		//Inserting Data into generalledger table
		$sql55="insert into generalledger(head,heanameng,heanamkan,ob
		,dat,cr,dr,cb) values('".$head."','".$careng."','".$carkan."',
		'".$sbob."','".$d."','".$sbcre2."','".$sbdeb2."','".$sbcb."')";
		$result55=mysqli_query($con,$sql55);
		if($result55)
			$x=1;
		//updating Share  Old balance
		$sbob=$sbcb;
	}//END OF DATE FOR LOOP
					
}//End of Share Name while
	if($x==0)
	{
		$error=mysqli_error($con);
		echo "18".$error;
	}
}//end of if
///////////////////////////////////Adding Inventory General ledger////////////////////////////////////
include 'inv_connection.php';
//////////////////////1.Ledger Head/////////////////////////
$sql1="select heanam from leahea_tran where bracod='".$_GET['bracod']."' group by heanam order by heanam";
$res1=mysqli_query($invcon,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
include 'inv_connection.php';
/////////////Fetching Kannada name of head name ////////////////////////
		$sqlkan="select heakannam from ledger_head where heanam='".$r1[0]."'";
		$result=mysqli_query($invcon,$sqlkan);
		$heakan44=0;
		$rkan=mysqli_fetch_array($result);
		$heakan44=$rkan[0];
		////////////////////////////////////////////////////////////////////////////

		$heaeng44=$r1[0];
		$head="Inventory";
				//finding credit AND Debit On this Date wrt cash and contra
						$crecash44=0;
						$debcash44=0;
						$othob=0;
						$othcb=0;
						$sql8="select sum(credit),sum(debit) from leahea_tran where dat<'".$_GET['dat']."' 
						and heanam='".$r1[0]."' and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($invcon,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash44=$r8[0];
						if(!$r8[1]==null)
							$debcash44=$r8[1];
						//Calculating Old balance
					$othob=$crecash44-$debcash44;
$stadat1=New DateTime();
$enddat2=New DateTime();
$stadat1=new DateTime($_GET['dat']);
$enddat2=new DateTime($_GET['enddat']);
$enddat1=$enddat2->add(new DateInterval('P1D'));
$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

foreach($datarange as $date)
{
	$d=$date->format("Y-m-d");
	$sql29="select sum(credit),sum(debit) from leahea_tran where bracod='".$_GET['bracod']."' 
and dat='".$d."' and heanam='".$r1[0]."'";
$res29=mysqli_query($invcon,$sql29);
$row29=mysqli_num_rows($res29);
$othcre2=0;
$othdeb2=0;
if($row29>0)
{
	$r29=mysqli_fetch_array($res29);
	if(!$r29[0]==null)
		$othcre2=$r29[0];
	if(!$r29[1]==null)
		$othdeb2=$r29[1];
}
$othcb=($othob+$othcre2)-$othdeb2;		
mysqli_close($invcon);
include 'connection.php';				
						
					$sql55="insert into generalledger(head,heanameng,heanamkan,ob
					,dat,cr,dr,cb) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$othob."','".$d."','".$othcre2."','".$othdeb2."','".$othcb."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					//Updating Old Balance
					$othob=$othcb;
					mysqli_close($con);
					include 'inv_connection.php';
					}//END OF DATE FOR LOOP
					
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo "19".$error;
}
}//end of if
/////////////////////2.Invoice Purchase ///////////////////////
include 'inv_connection.php';
$sql1="select gronam,grokannam from group_list order by gronam";
$res1=mysqli_query($invcon,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
		include 'inv_connection.php';
		//$head="Purchase";
		$head="Inventory";	
				//finding credit AND Debit On this Date wrt cash and contra
						$crecash44=0;
						$debcash44=0;
						$othob=0;
						$othcb=0;
						$purret=0;
	$candat="1986-01-01";  //Cancel date
	$retdat="1986-01-01";  //Return date
						$sql8="select sum(amt) from invoice_purchase where dat<'".$_GET['dat']."'
		and itegro='".$r1[0]."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."' 
		 and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($invcon,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$othob=$r8[0];
						
$stadat1=New DateTime();
$enddat2=New DateTime();
$stadat1=new DateTime($_GET['dat']);
$enddat2=new DateTime($_GET['enddat']);
$enddat1=$enddat2->add(new DateInterval('P1D'));
$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

foreach($datarange as $date)
{
	$d=$date->format("Y-m-d");
	$sql29="select sum(amt) from invoice_purchase where dat='".$d."'
		and itegro='".$r1[0]."' and (retdat>'".$d."' or retdat='".$retdat."') and salret='".$purret."' 
		 and bracod='".$_GET['bracod']."'";
		 //echo $sql29."||";
$res29=mysqli_query($invcon,$sql29);
if(!$res29)
{
	$error=mysqli_error($invcon);
		echo "20".$error;
}
$row29=mysqli_num_rows($res29);
$othcre2=0;
$othdeb2=0;
if($row29>0)
{
	$r29=mysqli_fetch_array($res29);
	if(!$r29[0]==null)
		$othdeb2=$r29[0];
}
$othcb=($othob+$othcre2)-$othdeb2;		
mysqli_close($invcon);
include 'connection.php';				
						
						$heaeng44=$r1[0]." Invoice Purchased";
						$heakan44=$r1[1]." ರಶೀದಿ  ಖರೀದಿ";
					$sql55="insert into generalledger(head,heanameng,heanamkan,ob
					,dat,cr,dr,cb) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$othob."','".$d."','".$othcre2."','".$othdeb2."','".$othcb."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
					{
						//echo $heaeng44."||";
						$x=1;
					}
					//Updating Old Balance
					$othob=$othcb;
					mysqli_close($con);
					include 'inv_connection.php';
					}//END OF DATE FOR LOOP
					
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo "21".$error;
}
}//end of if

/////////////////////3.Non-Invoice Purchase ///////////////////////
include 'inv_connection.php';
$sql1="select gronam,grokannam from group_list order by gronam";
$res1=mysqli_query($invcon,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
		include 'inv_connection.php';
		//$head="Purchase";
		$head="Inventory";
				//finding credit AND Debit On this Date wrt cash and contra
						$crecash44=0;
						$debcash44=0;
						$othob=0;
						$othcb=0;
						$purret=0;
	$candat="1986-01-01";  //Cancel date
	$retdat="1986-01-01";  //Return date
						$sql8="select sum(amt) from noninvoice_purchase where dat<'".$_GET['dat']."'
		and itegro='".$r1[0]."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') 
		and (candat>'".$_GET['dat']."' or candat='".$retdat."') and salret='".$purret."' 
		 and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($invcon,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$othob=$r8[0];
						
$stadat1=New DateTime();
$enddat2=New DateTime();
$stadat1=new DateTime($_GET['dat']);
$enddat2=new DateTime($_GET['enddat']);
$enddat1=$enddat2->add(new DateInterval('P1D'));
$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

foreach($datarange as $date)
{
	$d=$date->format("Y-m-d");
	$sql29="select sum(amt) from noninvoice_purchase where dat='".$d."'
		and itegro='".$r1[0]."' and (retdat>'".$d."' or retdat='".$retdat."') 
		and (candat>'".$d."' or candat='".$retdat."') and salret='".$purret."' 
		 and bracod='".$_GET['bracod']."'";
$res29=mysqli_query($invcon,$sql29);
$row29=mysqli_num_rows($res29);
$othcre2=0;
$othdeb2=0;
if($row29>0)
{
	$r29=mysqli_fetch_array($res29);
	if(!$r29[0]==null)
		$othdeb2=$r29[0];
}
$othcb=($othob+$othcre2)-$othdeb2;		
mysqli_close($invcon);
include 'connection.php';				
						
						$heaeng44=$r1[0]." Non-Invoice Purchased";
						$heakan44=$r1[1]." ರಶೀದಿ ರಹಿತ ಖರೀದಿ";
					$sql55="insert into generalledger(head,heanameng,heanamkan,ob
					,dat,cr,dr,cb) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$othob."','".$d."','".$othcre2."','".$othdeb2."','".$othcb."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
					{
						//echo $heaeng44."||";
						$x=1;
					}
					//Updating Old Balance
					$othob=$othcb;
					mysqli_close($con);
					include 'inv_connection.php';
					}//END OF DATE FOR LOOP
					
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo "22".$error;
}
}//end of if
/////////////////////4.Sales ///////////////////////
include 'inv_connection.php';
$sql1="select gronam,grokannam from group_list order by gronam";
$res1=mysqli_query($invcon,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
		include 'inv_connection.php';
		//$head="Sales";
		$head="Inventory";
				//finding credit AND Debit On this Date wrt cash and contra
						$crecash44=0;
						$debcash44=0;
						$othob=0;
						$othcb=0;
						$purret=0;
	$candat="1986-01-01";  //Cancel date
	$retdat="1986-01-01";  //Return date
						$sql8="select sum(amt) from sales where dat<'".$_GET['dat']."'
		and itegro='".$r1[0]."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and purret='".$purret."' 
		 and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($invcon,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$othob=$r8[0];
						
$stadat1=New DateTime();
$enddat2=New DateTime();
$stadat1=new DateTime($_GET['dat']);
$enddat2=new DateTime($_GET['enddat']);
$enddat1=$enddat2->add(new DateInterval('P1D'));
$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

foreach($datarange as $date)
{
	$d=$date->format("Y-m-d");
	$sql29="select sum(amt) from sales where dat='".$d."'
		and itegro='".$r1[0]."' and (retdat>'".$d."' or retdat='".$retdat."') and purret='".$purret."' 
		 and bracod='".$_GET['bracod']."'";
$res29=mysqli_query($invcon,$sql29);
$row29=mysqli_num_rows($res29);
$othcre2=0;
$othdeb2=0;
if($row29>0)
{
	$r29=mysqli_fetch_array($res29);
	if(!$r29[0]==null)
		$othcre2=$r29[0];
}
$othcb=($othob+$othcre2)-$othdeb2;		
mysqli_close($invcon);
include 'connection.php';				
						
						$heaeng44=$r1[0]." Sold";
						$heakan44=$r1[1]." ವಿಕ್ರಿ";
					$sql55="insert into generalledger(head,heanameng,heanamkan,ob
					,dat,cr,dr,cb) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$othob."','".$d."','".$othcre2."','".$othdeb2."','".$othcb."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
					{
						//echo $heaeng44."||";
						$x=1;
					}
					//Updating Old Balance
					$othob=$othcb;
					mysqli_close($con);
					include 'inv_connection.php';
					}//END OF DATE FOR LOOP
					
	}//End of Share Name while
	if($x==0)
	{
		$error=mysqli_error($con);
		echo "23".$error;
	}
}//end of if
/////////////////////5.Tax ///////////////////////
include 'inv_connection.php';
$sql1="select taxnam,taxkannam from tax_list order by taxnam";
$res1=mysqli_query($invcon,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
			include 'inv_connection.php';
			//$head="Tax";
			$head="Inventory";
			
				//finding credit AND Debit On this Date wrt cash and contra
						$crecash44=0;
						$debcash44=0;
						$othob=0;
						$othpur=0;
						$othsal=0;
						$othcb=0;
						$purret=0;
	$candat="1986-01-01";  //Cancel date
	$retdat="1986-01-01";  //Return date
						$sql8="select sum(taxamt) from invoice_purchase_tax where dat<'".$_GET['dat']."'
		 and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."' 
		 and bracod='".$_GET['bracod']."' and taxtyp='".$r1[0]."'";
						$result8=mysqli_query($invcon,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$othpur=$r8[0];
						
						$sql8="select sum(taxamt) from noninvoice_purchase_tax where dat<'".$_GET['dat']."'
		 and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."' 
		 and bracod='".$_GET['bracod']."' and taxtyp='".$r1[0]."' and (candat>'".$_GET['dat']."' or candat='".$retdat."')";
						$result8=mysqli_query($invcon,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$othpur=$othpur+$r8[0];
						
						$sql8="select sum(taxamt) from sales_tax where dat<'".$_GET['dat']."'
		and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and purret='".$purret."' 
		 and bracod='".$_GET['bracod']."' and taxtyp='".$r1[0]."'";
						$result8=mysqli_query($invcon,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$othsal=$r8[0];
						
						$othob=$othsal-$othpur;
						
$stadat1=New DateTime();
$enddat2=New DateTime();
$stadat1=new DateTime($_GET['dat']);
$enddat2=new DateTime($_GET['enddat']);
$enddat1=$enddat2->add(new DateInterval('P1D'));
$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

foreach($datarange as $date)
{
	$d=$date->format("Y-m-d");
	$sql29="select sum(taxamt) from invoice_purchase_tax where dat='".$d."'
		 and (retdat>'".$d."' or retdat='".$retdat."') and salret='".$purret."' 
		 and bracod='".$_GET['bracod']."' and taxtyp='".$r1[0]."'";
$res29=mysqli_query($invcon,$sql29);
$row29=mysqli_num_rows($res29);
$othcre2=0;
$othdeb2=0;
if($row29>0)
{
	$r29=mysqli_fetch_array($res29);
	if(!$r29[0]==null)
		$othdeb2=$r29[0];
}
	$sql29="select sum(taxamt) from noninvoice_purchase_tax where dat='".$d."'
		and (retdat>'".$d."' or  retdat='".$retdat."') and salret='".$purret."' 
		 and bracod='".$_GET['bracod']."' and taxtyp='".$r1[0]."' and (candat>'".$d."' or candat='".$retdat."')";
$res29=mysqli_query($invcon,$sql29);
$row29=mysqli_num_rows($res29);
if($row29>0)
{
	$r29=mysqli_fetch_array($res29);
	if(!$r29[0]==null)
		$othdeb2=$othdeb2+$r29[0];
}

$sql29="select sum(taxamt) from sales_tax where dat='".$d."'
		 and (retdat>'".$d."' or  retdat='".$retdat."') and purret='".$purret."' 
		 and bracod='".$_GET['bracod']."' and taxtyp='".$r1[0]."'";
$res29=mysqli_query($invcon,$sql29);
$row29=mysqli_num_rows($res29);
if($row29>0)
{
	$r29=mysqli_fetch_array($res29);
	if(!$r29[0]==null)
		$othcre2=$othcre2+$r29[0];
}
$othcb=($othob+$othcre2)-$othdeb2;		
mysqli_close($invcon);
include 'connection.php';				
						
						$heaeng44=$r1[0];
						$heakan44=$r1[1];
					$sql55="insert into generalledger(head,heanameng,heanamkan,ob
					,dat,cr,dr,cb) values('".$head."','".$heaeng44."','".$heakan44."',
					'".$othob."','".$d."','".$othcre2."','".$othdeb2."','".$othcb."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
					{
						//echo $heaeng44."||";
						$x=1;
					}
					//Updating Old Balance
					$othob=$othcb;
					mysqli_close($con);
					include 'inv_connection.php';
					}//END OF DATE FOR LOOP
					
	}//End of Share Name while
if($x==0)
{
	$error=mysqli_error($con);
	echo "24".$error;
}
}//end of if
/////////////////////6.other inc and exp from sales and purchase(like hamali,transport,badagi,disamt) ///////////////////////
include 'inv_connection.php';
			
				//finding credit AND Debit On this Date wrt cash and contra
						$badpay=0;
						$badrec=0;
						$trapay=0;
						$trarec=0;
						$hampay=0;
						$hamrec=0;
						$disamtrec=0;
						$disamtpay=0;
						$badob=0;
						$badcb=0;
						$traob=0;
						$tracb=0;
						$hamob=0;
						$hamcb=0;
						$disob=0;
						$discb=0;
						
						$purret=0;
						$candat="1986-01-01";  //Cancel date
						$retdat="1986-01-01";  //Return date
						$sql8="select badagi,transport,hamali,disamt from invoice_purchase where bracod='".$_GET['bracod']."' 
						and dat<'".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."'
						group by puridno";
						$result8=mysqli_query($invcon,$sql8);
						while($r5=mysqli_fetch_array($result8))
						{
							$badpay=$badpay+$r5[0];
							$trapay=$trapay+$r5[1];
							$hampay=$hampay+$r5[2];
							$disamtrec=$disamtrec+$r5[3];
						}
						$sql8="select badagi,transport,hamali,disamt from noninvoice_purchase where bracod='".$_GET['bracod']."' 
						and dat<'".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') 
						and (candat>'".$_GET['dat']."' or candat='".$retdat."')  and salret='".$purret."'
						group by puridno";
						$result8=mysqli_query($invcon,$sql8);
						while($r5=mysqli_fetch_array($result8))
						{
							$badpay=$badpay+$r5[0];
							$trapay=$trapay+$r5[1];
							$hampay=$hampay+$r5[2];
							$disamtrec=$disamtrec+$r5[3];
						}
						$sql8="select badagi,transport,hamali,disamt from sales where bracod='".$_GET['bracod']."' 
						and dat<'".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and purret='".$purret."'
						group by salidno";
						$result8=mysqli_query($invcon,$sql8);
						while($r6=mysqli_fetch_array($result8))
						{
							$badrec=$badrec+$r6[0];
							$trarec=$trarec+$r6[1];
							$hamrec=$hamrec+$r6[2];
							$disamtpay=$disamtpay+$r6[3];
						}
						$badob=$badrec-$badpay;
						$traob=$trarec-$trapay;
						$hamob=$hamrec-$hampay;
						$disob=$disamtrec-$disamtpay;
						
						
$stadat1=New DateTime();
$enddat2=New DateTime();
$stadat1=new DateTime($_GET['dat']);
$enddat2=new DateTime($_GET['enddat']);
$enddat1=$enddat2->add(new DateInterval('P1D'));
$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

foreach($datarange as $date)
{
		$d=$date->format("Y-m-d");
						$badpay=0;
						$badrec=0;
						$trapay=0;
						$trarec=0;
						$hampay=0;
						$hamrec=0;
						$disamtrec=0;
						$disamtpay=0;
						
						$sql8="select badagi,transport,hamali,disamt from invoice_purchase where bracod='".$_GET['bracod']."' 
						and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and salret='".$purret."'
						group by puridno";
						$result8=mysqli_query($invcon,$sql8);
						while($r5=mysqli_fetch_array($result8))
						{
							$badpay=$badpay+$r5[0];
							$trapay=$trapay+$r5[1];
							$hampay=$hampay+$r5[2];
							$disamtrec=$disamtrec+$r5[3];
						}
						$sql8="select badagi,transport,hamali,disamt from noninvoice_purchase where bracod='".$_GET['bracod']."' 
						and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') 
						and (candat>'".$d."' or candat='".$retdat."')  and salret='".$purret."'
						group by puridno";
						$result8=mysqli_query($invcon,$sql8);
						while($r5=mysqli_fetch_array($result8))
						{
							$badpay=$badpay+$r5[0];
							$trapay=$trapay+$r5[1];
							$hampay=$hampay+$r5[2];
							$disamtrec=$disamtrec+$r5[3];
						}
						$sql8="select badagi,transport,hamali,disamt from sales where bracod='".$_GET['bracod']."' 
						and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and purret='".$purret."'
						group by salidno";
						$result8=mysqli_query($invcon,$sql8);
						while($r6=mysqli_fetch_array($result8))
						{
							$badrec=$badrec+$r6[0];
							$trarec=$trarec+$r6[1];
							$hamrec=$hamrec+$r6[2];
							$disamtpay=$disamtpay+$r6[3];
						}
						$badcb=($badob+$badrec)-$badpay;
						$tracb=($traob+$trarec)-$trapay;
						$hamcb=($hamob+$hamrec)-$hampay;
						$discb=($disob+$disamtrec)-$disamtpay;		
		mysqli_close($invcon);
		include 'connection.php';				
							$head="Inventory";
							$head1="Badagi";
							$headkan="ಬಾಡಿಗೆ";
							$heaeng44=$head1;
							$heakan44=$headkan;
						$sql55="insert into generalledger(head,heanameng,heanamkan,ob
						,dat,cr,dr,cb) values('".$head."','".$heaeng44."','".$heakan44."',
						'".$badob."','".$d."','".$badrec."','".$badpay."','".$badcb."')";
						$result55=mysqli_query($con,$sql55);
						if($result55)
						{
							//echo $heaeng44."||";
							$x=1;
						}
						
						$head1="Transport";
						$headkan="ಸಾರಿಗೆ ವೆಚ್ಚ";
							$heaeng44=$head1;
							$heakan44=$headkan;
						$sql55="insert into generalledger(head,heanameng,heanamkan,ob
						,dat,cr,dr,cb) values('".$head."','".$heaeng44."','".$heakan44."',
						'".$traob."','".$d."','".$trarec."','".$trapay."','".$tracb."')";
						$result55=mysqli_query($con,$sql55);
						if($result55)
						{
							//echo $heaeng44."||";
							$x=1;
						}
						
						$head1="Hamali";
						$headkan="ಹಮಾಲಿ";
							$heaeng44=$head1;
							$heakan44=$headkan;
						$sql55="insert into generalledger(head,heanameng,heanamkan,ob
						,dat,cr,dr,cb) values('".$head."','".$heaeng44."','".$heakan44."',
						'".$hamob."','".$d."','".$hamrec."','".$hampay."','".$hamcb."')";
						$result55=mysqli_query($con,$sql55);
						if($result55)
						{
							//echo $heaeng44."||";
							$x=1;
						}
						
						$head1="Discount Amount";
						$headkan="ರಿಯಾಯಿತಿ ಹಣ";
							$heaeng44=$head1;
							$heakan44=$headkan;
						$sql55="insert into generalledger(head,heanameng,heanamkan,ob
						,dat,cr,dr,cb) values('".$head."','".$heaeng44."','".$heakan44."',
						'".$disob."','".$d."','".$disamtrec."','".$disamtpay."','".$discb."')";
						$result55=mysqli_query($con,$sql55);
						if($result55)
						{
							//echo $heaeng44."||";
							$x=1;
						}
						//Updating Old Balance
						$badob=$badcb;
						$traob=$tracb;
						$hamob=$hamcb;
						$disob=$discb;
						mysqli_close($con);
						include 'inv_connection.php';
}//END OF DATE FOR LOOP


/////////////////////7.other inc and exp from sales and purchase(like Roudup Amount) ///////////////////////
	include 'inv_connection.php';
	//finding credit AND Debit On this Date wrt cash and contra
	$roucb=0;
	$rouob=0;
	$purret=0;
	$candat="1986-01-01";  //Cancel date
	$retdat="1986-01-01";  //Return date
	
	$roulos=0;
	$roupro=0;
	$sql8="select roupre,rouval from invoice_purchase where bracod='".$_GET['bracod']."' 
	and dat<'".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and salret='".$purret."'
	group by puridno";
	$result8=mysqli_query($invcon,$sql8);
	while($r5=mysqli_fetch_array($result8))
	{
		if($r5[0]==1)
			$roulos=$roulos+$r5[1];
		else if($r5[0]==2)
			$roupro=$roupro+$r5[1];
	}
	$sql8="select roupre,rouval from noninvoice_purchase where bracod='".$_GET['bracod']."' 
	and dat<'".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') 
	and (candat>'".$_GET['dat']."' or candat='".$retdat."')  and salret='".$purret."'
	group by puridno";
	$result8=mysqli_query($invcon,$sql8);
	while($r5=mysqli_fetch_array($result8))
	{
		if($r5[0]==1)
			$roulos=$roulos+$r5[1];
		else if($r5[0]==2)
			$roupro=$roupro+$r5[1];
	}
	$sql8="select roupre,rouval from sales where bracod='".$_GET['bracod']."' 
	and dat<'".$_GET['dat']."' and (retdat>'".$_GET['dat']."' or retdat='".$retdat."') and purret='".$purret."'
	group by salidno";
	$result8=mysqli_query($invcon,$sql8);
	while($r6=mysqli_fetch_array($result8))
	{
		if($r5[0]==2)
			$roulos=$roulos+$r5[1];
		else if($r5[0]==1)
			$roupro=$roupro+$r5[1];
	}
	$rouob=$roupro-$roulos;
	//echo $rouob."||";
						
	$stadat1=New DateTime();
	$enddat2=New DateTime();
	$stadat1=new DateTime($_GET['dat']);
	$enddat2=new DateTime($_GET['enddat']);
	$enddat1=$enddat2->add(new DateInterval('P1D'));
	$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

	foreach($datarange as $date)
	{
		$d=$date->format("Y-m-d");
		$roulos=0;
		$roupro=0;
		$sql8="select roupre,rouval from invoice_purchase where bracod='".$_GET['bracod']."' 
		and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and salret='".$purret."'
		group by puridno";
		$result8=mysqli_query($invcon,$sql8);
		while($r5=mysqli_fetch_array($result8))
		{
			if($r5[0]==1)
				$roulos=$roulos+$r5[1];
			else if($r5[0]==2)
				$roupro=$roupro+$r5[1];
		}
		$sql8="select roupre,rouval from noninvoice_purchase where bracod='".$_GET['bracod']."' 
		and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') 
		and (candat>'".$d."' or candat='".$retdat."')  and salret='".$purret."'
		group by puridno";
		$result8=mysqli_query($invcon,$sql8);
		while($r5=mysqli_fetch_array($result8))
		{
			if($r5[0]==1)
				$roulos=$roulos+$r5[1];
			else if($r5[0]==2)
				$roupro=$roupro+$r5[1];
		}
		$sql8="select roupre,rouval from sales where bracod='".$_GET['bracod']."' 
		and dat='".$d."' and (retdat>'".$d."' or retdat='".$retdat."') and purret='".$purret."'
		group by salidno";
		$result8=mysqli_query($invcon,$sql8);
		while($r6=mysqli_fetch_array($result8))
		{
			if($r5[0]==2)
				$roulos=$roulos+$r5[1];
			else if($r5[0]==1)
				$roupro=$roupro+$r5[1];
		}
		$roucb=($rouob+$roupro)-$roulos;		
		mysqli_close($invcon);
		include 'connection.php';				
								
		$head="Roundup Amount";
		$headkan="ರೌಂಡ ಅಪ್ ಹಣ";
		$heaeng44=$head;
		$heakan44=$headkan;
		$sql55="insert into generalledger(head,heanameng,heanamkan,ob
		,dat,cr,dr,cb) values('".$head."','".$heaeng44."','".$heakan44."',
		'".$rouob."','".$d."','".$roupro."','".$roulos."','".$roucb."')";
		$result55=mysqli_query($con,$sql55);
		if($result55)
		{
			//echo $heaeng44."||";
			$x=1;
		}
		//Updating Old Balance
		$rouob=$roucb;
		mysqli_close($con);
		include 'inv_connection.php';
	}//END OF DATE FOR LOOP

	include 'inv_connection.php';
	//////////////////////8.Income and Expenses Head/////////////////////////
	$sql1="select heanam from incexp_tran where bracod='".$_GET['bracod']."' group by heanam order by heanam";
	$res1=mysqli_query($invcon,$sql1);
	$row1=mysqli_num_rows($res1);
	if($row1>0)
	{
		$x=0;
		while($r1=mysqli_fetch_array($res1))
		{ 
			
			include 'inv_connection.php';
			$heaeng44=$r1[0];
			//$head="Income and Expenses";
			$head="Inventory";
			/////////////Fetching Kannada name of head name ////////////////////////
			$sqlkan="select heakannam from incexp_head where heanam='".$r1[0]."'";
			$result=mysqli_query($invcon,$sqlkan);
			$heakan44=0;
			$rkan=mysqli_fetch_array($result);
			$heakan44=$rkan[0];

			////////////////////////////////////////////////////////////////////////////
			//finding credit AND Debit On this Date wrt cash and contra
			$crecash44=0;
			$debcash44=0;
			$othob=0;
			$othcb=0;
			$sql8="select sum(credit),sum(debit) from incexp_tran where dat<'".$_GET['dat']."' 
			and heanam='".$r1[0]."' and bracod='".$_GET['bracod']."'";
			$result8=mysqli_query($invcon,$sql8);
				$r8=mysqli_fetch_array($result8);
			if(!$r8[0]==null)
				$crecash44=$r8[0];
			if(!$r8[1]==null)
				$debcash44=$r8[1];

			//Calculating Old balance
			$othob=$crecash44-$debcash44;
			$stadat1=New DateTime();
			$enddat2=New DateTime();
			$stadat1=new DateTime($_GET['dat']);
			$enddat2=new DateTime($_GET['enddat']);
			$enddat1=$enddat2->add(new DateInterval('P1D'));
			$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat1);

			foreach($datarange as $date)
			{
				$d=$date->format("Y-m-d");
				$sql29="select sum(credit),sum(debit) from incexp_tran where bracod='".$_GET['bracod']."' 
				and dat='".$d."' and heanam='".$r1[0]."'";
				$res29=mysqli_query($invcon,$sql29);
				$row29=mysqli_num_rows($res29);
				$othcre2=0;
				$othdeb2=0;
				if($row29>0)
				{
					$r29=mysqli_fetch_array($res29);
					if(!$r29[0]==null)
						$othcre2=$r29[0];
					if(!$r29[1]==null)
						$othdeb2=$r29[1];
				}
				$othcb=($othob+$othcre2)-$othdeb2;		
				mysqli_close($invcon);
				include 'connection.php';				
								
				$sql55="insert into generalledger(head,heanameng,heanamkan,ob
				,dat,cr,dr,cb) values('".$head."','".$heaeng44."','".$heakan44."',
				'".$othob."','".$d."','".$othcre2."','".$othdeb2."','".$othcb."')";
				$result55=mysqli_query($con,$sql55);
				if($result55)
					$x=1;
				//Updating Old Balance
				$othob=$othcb;
				mysqli_close($con);
				include 'inv_connection.php';
			}//END OF DATE FOR LOOP
						
		}//End of Share Name while
		if($x==0)
		{
			$error=mysqli_error($con);
			echo "25".$error;
		}
	}//end of if

	///////////////////////////////////////////////////////////////////////////////////////////////////
	include 'connection.php';
	$sql="select * from generalledger";
	$result=mysqli_query($con,$sql);
	$row=mysqli_num_rows($result);
	if($row>0)
		echo "inserted";
	else
	{
		$error=mysqli_error($con);
		echo "26".$error;
	}
		echo "||";			
	///////////////////////Opening Balance (Cash in Hand)/////////////////////
	include 'gencashinhand.php';
	//Calculating Particular Day Cashinhand Credit and Debit 
	echo(json_encode($cresum));
	echo "||";
	echo(json_encode($debsum));
	//Calculating Particular Day Share Credit and Debit 
?>