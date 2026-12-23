<?php

	include 'session.php';
	include 'connection.php';
	if(mysqli_connect_errno())
	{
		echo "Failed to connect to mysqli:".mysqli_connect_error();
	}
	////////////////Clearing the Baddibill_report table/////////////////////////
	$sqldel="delete from baddibill_report";
	mysqli_query($con,$sqldel);
	///////////////////////////////////////////////////////////////////////////	
	if($_GET['typofloa']==1)
	{
		$tablename="instalment_loan_tran";
		$tablename1="installmentloan";
	}
	else if($_GET['typofloa']==2)
	{
		$tablename="noninstalment_loan_tran";
		$tablename1="noninstallmentloan";
	}
	///////////////////////////////////////////////////////////////////////////////	
	$sql88="select loanum from ".$tablename." where bracod='".$_GET['bracod']."' and typofloa='".$_GET['loanamlis']."' group by loanum order by loanum"; 

	/* $sql88="select loanum from ".$tablename." where bracod='".$_GET['bracod']."' and typofloa='".$_GET['loanamlis']."' and loanum=1137"; */

	$result88=mysqli_query($con,$sql88);
	while($arr8 = mysqli_fetch_array($result88))
	{
		$sql="delete from baddibill_wit_passbook";
		$result=mysqli_query($con,$sql);
		$sql="delete from baddibill_dep_passbook";
		$result=mysqli_query($con,$sql);
		$loanum=$arr8[0];

		///////Fetching the customer id from loan create table//////////////////////////
		$sql22="select loadat,cusid,sur1,sur2,sur3,dirnam from ".$tablename1." where 
		typofloa='".$_GET['loanamlis']."' and bracod='".$_GET['bracod']."' and loanum='".$loanum."'";
		$res22=mysqli_query($con,$sql22);
		$array22 = mysqli_fetch_array($res22);
		$cusid=$array22[1];
		$sur1=$array22[2];
		$sur2=$array22[3];
		$sur3=$array22[4];
		$dirnameng=$array22[5];

		/////////////////Fetching Share number From Share table//////////////////////////////
		$sql33="select shanum from newshare where cusid='".$cusid."' and bracod='".$_GET['bracod']."'";
		$res33=mysqli_query($con,$sql33);
		$row1=mysqli_num_rows($res33);
		$shanum=0;
		if($row1>0)
		{
			$array33 = mysqli_fetch_array($res33);
			$shanum=$array33[0];
		}
		//////////////////////////////////////////////////////////////////////////////////
		if($_GET['typofloa']==1)
		{
			$sql22="select sanamo from ".$tablename1." where 
				typofloa='".$_GET['loanamlis']."' and bracod='".$_GET['bracod']."' and loanum='".$loanum."'";
				$res22=mysqli_query($con,$sql22);
				$array22 = mysqli_fetch_array($res22);
				$sanamo=$array22[0];
		}
		else if($_GET['typofloa']==2)
		{
			$sql22="select sanloa from ".$tablename1." where 
				typofloa='".$_GET['loanamlis']."' and bracod='".$_GET['bracod']."' and loanum='".$loanum."'";
				$res22=mysqli_query($con,$sql22);
				$array22 = mysqli_fetch_array($res22);
				$sanamo=$array22[0];
		}

		///////////Fetching the customer,surities and director name from customer table//////////////////
		$sql5="select cusnameng,cusnamkan,pla,cas,pri,mobnum,addr1,addr2,addr3,kanaddr1,kanaddr2,
		kanaddr3,dob,occ,gen,pancarnum,aadcarnum,votcarnumorratcarnum,nomnameng,relwitcuseng,intnum,phonum from customer where cusid='".$cusid."' and bracod='".$_GET['bracod']."'";
		$result5=mysqli_query($con,$sql5);
		if($result5)
		{
			$r5=mysqli_fetch_array($result5); 
			$cuseng=$r5[0];       //7 cuseng
			if($r5[1]==null)
				$cuskan=0;			//8 cuskan
			else 
			$cuskan=$r5[1];       
			$pla=$r5[2];       
			$cas=$r5[3];       
			$pri=$r5[4];       
			$mobnum=$r5[5];       
			$add1=$r5[6];       
			$add2=$r5[7];       
			$add3=$r5[8];
			if($r5[9]==null)
				$kanadd1=0;			//21 kanaddr1
			else 
				$kanadd1=$r5[9];
			if($r5[10]==null)
				$kanadd2=0;			//21 kanaddr2
			else 
				$kanadd2=$r5[10];
			if($r5[11]==null)
				$kanadd3=0;			//21 kanaddr3
			else 
				$kanadd3=$r5[11];				
				$dob=$r5[12];				
				$occ=$r5[13];				
			if($r5[14]==1)
				$gen="Male";
			else if($r5[14]==2)
				$gen="Female";
			else
				$gen=0;
			$pancar=$r5[15];
			$aadcar=$r5[16];
			$votcar=$r5[17];
			$nomnam=$r5[18];
			$relwit=$r5[19];
			$intnum=$r5[20];
			$dccaccnum=$r5[21];
		}
		$sql10="select plakan from place where plaeng='".$pla."'";
		$result10=mysqli_query($con,$sql10);
		if($result10)
		{
			$r10=mysqli_fetch_array($result10);
				if($r10[0]==null)
				$plakan=0;			//24 plakan
			else 
			$plakan=$r10[0];
		}
		
		$sql11="select caskan from caste where caseng='".$cas."'";
		$result11=mysqli_query($con,$sql11);
		if($result11)
		{
			$r11=mysqli_fetch_array($result11);
			if($r11[0]==null)				//25 caskan
				$caskan=0;
			else 
				$caskan=$r11[0];
		}
		
		$sql12="select prikan from priority where prieng='".$pri."'";
		$result12=mysqli_query($con,$sql12);
		if($result12)
		{
			$r12=mysqli_fetch_array($result12);
			if($r12[0]==null)			//26 prikan
				$prikan=0;
			else 
				$prikan=$r12[0];
		}
		
		$sql12="select occkan from occupation where occeng='".$occ."'";
		$result12=mysqli_query($con,$sql12);
		if($result12)
		{
			$r12=mysqli_fetch_array($result12);
			if($r12[0]==null)			//26 prikan
				$occkan=0;
			else 
				$occkan=$r12[0];
		}
		
		$sql6="select cusnameng,cusnamkan from customer where cusid='".$sur1."' and bracod='".$_GET['bracod']."'";
		$result6=mysqli_query($con,$sql6);
		if($result6)
		{
			$r6=mysqli_fetch_array($result6); 
			$sur1eng=$r6[0];       //9 sur1eng
			if($r6[1]==null)
				$sur1kan=0;			//10 sur1kan
			else 
			$sur1kan=$r6[1];       
		}
			
		$sql7="select cusnameng,cusnamkan from customer where cusid='".$sur2."' and bracod='".$_GET['bracod']."'";
		$result7=mysqli_query($con,$sql7);
		if($result7)
		{
			$r7=mysqli_fetch_array($result7); 
			$sur2eng=$r7[0];       //11 sur2eng
			if($r7[1]==null)
				$sur2kan=0;			//12 sur2kan
			else 
			$sur2kan=$r7[1];       
		}
			
		$sql7="select cusnameng,cusnamkan from customer where cusid='".$sur3."' and bracod='".$_GET['bracod']."'";
		$result7=mysqli_query($con,$sql7);
		if($result7)
		{
			$r7=mysqli_fetch_array($result7); 
			$sur3eng=$r7[0];       //11 sur3eng
			if($r7[1]==null)
				$sur3kan=0;			//12 sur3kan
			else 
			$sur3kan=$r7[1];       
		}
			
		$sql7="select cusnameng,cusnamkan from customer where cusid='".$intnum."' and bracod='".$_GET['bracod']."'";
		$result7=mysqli_query($con,$sql7);
		if($result7)
		{
			$r7=mysqli_fetch_array($result7); 
			$intnumeng=$r7[0];       //11 $intnumeng
			if($r7[1]==null)
				$intnumkan=0;			//12 $intnumkan
			else 
			$intnumkan=$r7[1];       
		}
			
		$sql8="select dirnamkan from masterdirector where dirnameng='".$dirnameng."' and 
		bracod='".$_GET['bracod']."'";
		$result8=mysqli_query($con,$sql8);
		if($result8)
		{
			$r8=mysqli_fetch_array($result8); 
			if($r8[0]==null)
				$dirnamkan=0;			//13 dirkan
			else 
			$dirnamkan=$r8[0];       
		}

		///////////////////////////////////////////////////////////////////////////////////
		////////////////////////Taking Land Detail Of this loanum///////////////////////////
		$sql99="select sum(accr),sum(gun) from fledgeland where typofloa='".$_GET['loanamlis']."' and 
		loanum='".$loanum."' and bracod='".$_GET['bracod']."'";
		$result99=mysqli_query($con,$sql99);
		$acr=0;
		$gun=0;
		$surnum=0;
		$lanpla=0;
		$array99 = mysqli_fetch_array($result99);
		if($array99[0]!=null)
			$acr=$array99[0];
		if($array99[1]!=null)
			$gun=$array99[1];
		if($gun>0 || $acr>0)
		{
			$gun=$gun+($acr*40);
			$acr=$gun/40;
			$arr=explode(".",$acr);
			$acr=$arr[0];
			$gun=round((($gun/40)-$arr[0])*40);
		}
		$sql66="select surnum,pla from fledgeland where typofloa='".$_GET['loanamlis']."' and loanum='".$loanum."'
		and bracod='".$_GET['bracod']."'";
		$result66=mysqli_query($con,$sql66);
		$row66=mysqli_num_rows($result66);
		if($row66>0)
		{
			$array66 = mysqli_fetch_array($result66);
			$surnum=$array66[0];
			$lanpla=$array66[1];
		}

		///////////////////////////////////////////////////////////////////////////////////
		/////////////Taking Withdraw record Between Two dates /////////////////////////////////////////
		$sql1="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,traby,idnum,bracod,vounum,trato,traaccnum FROM ".$tablename." where 
		typofloa='".$_GET['loanamlis']."' and bracod='".$_GET['bracod']."'  and witamt>0 and loanum='".$loanum."' order by casdat,idnum";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_num_rows($result1);
		if($result1)
		{
			while($array1 = mysqli_fetch_array($result1))
			{
				$witamt=$array1[5];
				$sql2="INSERT INTO baddibill_wit_passbook(casdat,withdraw) 
				VALUES ('".$array1[2]."','".$witamt."')";
				$result2=mysqli_query($con,$sql2);				
			}
		}

		/////////////Taking Deposit record Between Two dates/////////////////////////////////////////
		$sql1="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,traby,idnum,bracod,vounum,trato,traaccnum FROM ".$tablename." where 
		typofloa='".$_GET['loanamlis']."' and bracod='".$_GET['bracod']."'  and loapaid>0 and 
		loanum='".$loanum."' and casdat<='".$_GET["dedat"]."' order by casdat,idnum";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_num_rows($result1);
		if($result1)
		{
			while($array1 = mysqli_fetch_array($result1))
			{
				$depamt=$array1[6];
				$sql2="INSERT INTO baddibill_dep_passbook(casdat,deposit) 
				VALUES ('".$array1[2]."','".$depamt."')";
				$result2=mysqli_query($con,$sql2);					
			}
		}

		////////////////////Filtering////////////////////////////////////////////////////////////////
		$zero=0;		
		$sql22="select casdat,deposit,idno from baddibill_dep_passbook where deposit>".$zero." order by idno";
		$result22=mysqli_query($con,$sql22);
		$row22=mysqli_num_rows($result22);
		$sql44="select casdat,withdraw,idno from baddibill_wit_passbook where withdraw>".$zero." order by idno";
		$result44=mysqli_query($con,$sql44);
		$row44=mysqli_num_rows($result44);
		$array44 = mysqli_fetch_array($result44);
		$array22 = mysqli_fetch_array($result22);
		$dep=$array22[1];
		$depidno=$array22[2];
		$depdat=$array22[0];
		$wit=$array44[1];
		$witidno=$array44[2];
		$witdat=$array44[0];

		$status=0;
		while($dep>0 || $wit>0)				
		{
			$depamt=0;
			$witamt=0;
			if($dep>$wit && $dep>0 && $wit!=null)
			{
				//echo "1 ||";
				$dep=$dep-$wit;
				$sql4="update baddibill_dep_passbook set deposit='".$dep."' where idno='".$depidno."'";
				$result4=mysqli_query($con,$sql4);
				
				$sql45="delete from baddibill_wit_passbook where idno='".$witidno."'";
				$result45=mysqli_query($con,$sql45);
				
				$depamt=$wit;
				$witamt=$wit;
				$sql7="insert into baddibill_report(loanum,witdat,witamt,casdat,deposit,cusnameng,cusnamkan,cusid,
				dob,place,occ,cas,pri,gen,qua,mobnum,dccaccnum,pancarnum,aadcarnum,votorratcarnum,nomnam,relwitcus,
				intnam,dirnam,addr1,addr2,addr3,kanaddr1,kanaddr2,kanaddr3,placekan,occkan,caskan,prikan,quakan,intnamkan,dirnamkan,acr,gun,surnum,lanpla,shanum) 
				values('".$loanum."','".$witdat."','".$witamt."','".$depdat."','".$depamt."','".$cuseng."',
				'".$cuskan."','".$cusid."','".$sanamo."','".$pla."','".$occ."','".$cas."','".$pri."','".$gen."',0,
				'".$mobnum."','".$dccaccnum."','".$pancar."','".$aadcar."','".$votcar."','".$nomnam."','".$relwit."','".$intnumeng."','".$dirnameng."','".$add1."','".$add2."','".$add3."','".$kanadd1."','".$kanadd2."','".$kanadd3."','".$plakan."','".$occkan."','".$caskan."','".$prikan."',0,'".$intnumkan."',
				'".$dirnamkan."','".$acr."','".$gun."','".$surnum."','".$lanpla."','".$shanum."')";
				$res=mysqli_query($con,$sql7);
				
				$witidno=$witidno+1;
				$sql5="select withdraw,casdat from baddibill_wit_passbook where idno='".$witidno."'";
				$result5=mysqli_query($con,$sql5);
				$wit=0;
				$witdat=0;
				$row5=mysqli_num_rows($result5);
				if($row5>0)
				{
					$array5 = mysqli_fetch_array($result5);
					$wit=$array5[0];
					$witdat=$array5[1];
				}
			}
			else if($dep<$wit && $wit>0  && $dep!=null)
			{
				//echo "2 ||";
				$wit=$wit-$dep;
				$sql4="update baddibill_wit_passbook set withdraw='".$wit."' where idno='".$witidno."'";
				$result4=mysqli_query($con,$sql4);
				
				$sql45="delete from baddibill_dep_passbook where idno='".$depidno."'";
				$result45=mysqli_query($con,$sql45);
				
				$depamt=$dep;
				$witamt=$dep;
				$sql7="insert into baddibill_report(loanum,witdat,witamt,casdat,deposit,cusnameng,cusnamkan,cusid,
				dob,place,occ,cas,pri,gen,qua,mobnum,dccaccnum,pancarnum,aadcarnum,votorratcarnum,nomnam,relwitcus,
				intnam,dirnam,addr1,addr2,addr3,kanaddr1,kanaddr2,kanaddr3,placekan,occkan,caskan,prikan,quakan,intnamkan,dirnamkan,acr,gun,surnum,lanpla,shanum) 
				values('".$loanum."','".$witdat."','".$witamt."','".$depdat."','".$depamt."','".$cuseng."',
				'".$cuskan."','".$cusid."','".$sanamo."','".$pla."','".$occ."','".$cas."','".$pri."','".$gen."',0,
				'".$mobnum."','".$dccaccnum."','".$pancar."','".$aadcar."','".$votcar."','".$nomnam."','".$relwit."','".$intnumeng."','".$dirnameng."','".$add1."','".$add2."','".$add3."','".$kanadd1."','".$kanadd2."','".$kanadd3."','".$plakan."','".$occkan."','".$caskan."','".$prikan."',0,'".$intnumkan."',
				'".$dirnamkan."','".$acr."','".$gun."','".$surnum."','".$lanpla."','".$shanum."')";
				$res=mysqli_query($con,$sql7);
				
				$depidno=$depidno+1;
				$sql6="select deposit,casdat from baddibill_dep_passbook where idno='".$depidno."'";
				$result6=mysqli_query($con,$sql6);
				$dep=0;
				$depdat=0;
				$row6=mysqli_num_rows($result6);
				if($row6>0)
				{
					$array6 = mysqli_fetch_array($result6);
					$dep=$array6[0];
					$depdat=$array6[1];
				}
			}
			else if($dep==$wit && $dep!=null && $wit!=null)
			{
				//echo "3 *";
				$sql45="delete from baddibill_wit_passbook where idno='".$witidno."'";
				$result45=mysqli_query($con,$sql45);
				
				$sql45="delete from baddibill_dep_passbook where idno='".$depidno."'";
				$result45=mysqli_query($con,$sql45);
				
				$depamt=$dep;
				$witamt=$wit;
				$sql7="insert into baddibill_report(loanum,witdat,witamt,casdat,deposit,cusnameng,cusnamkan,cusid,
				dob,place,occ,cas,pri,gen,qua,mobnum,dccaccnum,pancarnum,aadcarnum,votorratcarnum,nomnam,relwitcus,
				intnam,dirnam,addr1,addr2,addr3,kanaddr1,kanaddr2,kanaddr3,placekan,occkan,caskan,prikan,quakan,intnamkan,dirnamkan,acr,gun,surnum,lanpla,shanum) 
				values('".$loanum."','".$witdat."','".$witamt."','".$depdat."','".$depamt."','".$cuseng."',
				'".$cuskan."','".$cusid."','".$sanamo."','".$pla."','".$occ."','".$cas."','".$pri."','".$gen."',0,
				'".$mobnum."','".$dccaccnum."','".$pancar."','".$aadcar."','".$votcar."','".$nomnam."','".$relwit."','".$intnumeng."','".$dirnameng."','".$add1."','".$add2."','".$add3."','".$kanadd1."','".$kanadd2."','".$kanadd3."','".$plakan."','".$occkan."','".$caskan."','".$prikan."',0,'".$intnumkan."',
				'".$dirnamkan."','".$acr."','".$gun."','".$surnum."','".$lanpla."','".$shanum."')";
				$res=mysqli_query($con,$sql7);
				
				$witidno=$witidno+1;
				$sql7="select withdraw,casdat from baddibill_wit_passbook where idno='".$witidno."'";
				$result7=mysqli_query($con,$sql7);
				$row7=mysqli_num_rows($result7);
				$wit=0;
				$witdat=0;
				if($row7>0)
				{
					$array7 = mysqli_fetch_array($result7);
					$wit=$array7[0];
					$witdat=$array7[1];
				}
				
				$depidno=$depidno+1;
				$sql8="select deposit,casdat from baddibill_dep_passbook where idno='".$depidno."'";
				$result8=mysqli_query($con,$sql8);
				$row8=mysqli_num_rows($result8);
				$dep=0;
				$depdat=0;
				if($row8>0)
				{
					$array8 = mysqli_fetch_array($result8);
					$dep=$array8[0];
					$depdat=$array8[1];
				}
				//echo $dep."||";
			}
			else
			{
				//echo "4 ||";
					$sql77="SELECT `casdat`, `withdraw`, `idno` FROM `baddibill_wit_passbook`";
				$result77=mysqli_query($con,$sql77);
				while($array77 = mysqli_fetch_array($result77))
				{
					$sql7="insert into baddibill_report(loanum,witdat,witamt,casdat,deposit,cusnameng,cusnamkan,cusid,dob,place,occ,cas,pri,gen,qua,mobnum,dccaccnum,pancarnum,aadcarnum,votorratcarnum,nomnam,relwitcus,intnam,dirnam,addr1,addr2,addr3,kanaddr1,kanaddr2,kanaddr3,placekan,occkan,caskan,prikan,quakan,intnamkan,dirnamkan,acr,gun,surnum,lanpla,shanum) 
					values('".$loanum."','".$array77[0]."','".$array77[1]."','".$_GET['codat']."',0,'".$cuseng."','".$cuskan."','".$cusid."','".$sanamo."','".$pla."','".$occ."','".$cas."','".$pri."','".$gen."',0,'".$mobnum."','".$dccaccnum."','".$pancar."','".$aadcar."','".$votcar."','".$nomnam."',
					'".$relwit."','".$intnumeng."','".$dirnameng."','".$add1."','".$add2."','".$add3."',
					'".$kanadd1."','".$kanadd2."','".$kanadd3."','".$plakan."','".$occkan."','".$caskan."',
					'".$prikan."',0,'".$intnumkan."','".$dirnamkan."','".$acr."','".$gun."','".$surnum."',
					'".$lanpla."','".$shanum."')";
					$res=mysqli_query($con,$sql7);
						if(!$res)
					{
						$error=mysqli_error($con);
						echo $error;
					}
				}
				$sql67="delete from baddibill_wit_passbook";
				$result67=mysqli_query($con,$sql67); 
				$status=1;
			}
			if($status==1)
				break;
		}  
		////////////////deleting Record/////////////////////////////////
		$sql45="update baddibill_report set casdat='".$_GET['codat']."' where deposit=0";
		$result45=mysqli_query($con,$sql45);
	}

	$sql="select * from baddibill_report";
	$res=mysqli_query($con,$sql);
	$row=mysqli_num_rows($res);
	if($row>0)
		echo 1;
	else 
		echo 0;
	
mysqli_close($con);
?>