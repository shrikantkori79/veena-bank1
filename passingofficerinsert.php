<?php
include 'session.php';
 include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {	
		$y=0;
		$z=0;
		$idno=json_decode($_POST['selidno']);
	 $arr=json_decode($_POST['array']);
	if(is_array($arr))
	{
		$x=0;
		foreach($arr as $row)
		{
			//echo $row[28];
			//////////////////////////////SHARE////////////////////////////////////////////////////////
			if($row[22]==1) //1 is identity of share
			{
				$z=1;
				$sql="select dat,shanam,shanum,debcre,traby,chenum,trato,traaccnum,
				facval,numofsha,entfee,sercha,mis,nar,idnum,vounum,creusenam,shafro,shato,bracod,close
				from temp_sharetran where idnum='".$idno[$x]."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into sharetran(dat,shanam,shanum,debcre,traby,chenum,trato,traaccnum,
					facval,numofsha,entfee,sercha,mis,nar,vounum,creusenam,shafro,shato,bracod)
					values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."',
					'".$rec[4]."','".$rec[5]."','".$rec[6]."','".$rec[7]."','".$rec[8]."',
					'".$rec[9]."','".$rec[10]."','".$rec[11]."','".$rec[12]."'
					,'".$rec[13]."','".$rec[15]."','".$rec[16]."','".$rec[17]."',
					'".$rec[18]."','".$rec[19]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{	
						if($rec[20]==1)
						{
							$sql3="update newshare set clodat='".$rec[0]."' where bracod='".$_SESSION['branchcode']."' 
							and shanum='".$rec[2]."' and selsha='".$rec[1]."'";
							$result3=mysqli_query($con,$sql3);
						}
						$y=1;
						$sql="delete from temp_sharetran where idnum='".$idno[$x]."'";
						$result=mysqli_query($con,$sql);
					}
					/////////////////Inserting into SB table if the transaction Transfer///////////
					if($rec[4]==3)
					{
						$debit=0;
						$chenum=0;	
						$traamo=($rec[8]*$rec[9])+$rec[10]+$rec[11]+$rec[12];				
						$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
						values('".$rec[6]."','".$rec[7]."','".$debit."','".$traamo."',3,'".$rec[13]."','".$rec[0]."',
						'".$rec[15]."','".$chenum."','".$rec[16]."','".$rec[19]."')";
						$result1=mysqli_query($con,$sql1);
					}
					//////////////////////////////////////////////////////////////////////////////////
					$x++;
				}
			}
			///////////////////////////////////////////SB/////////////////////////////////////////////////////
			if($row[22]==2) //2 is identity of SB
			{
				$z=1;
				$sql="select typofsb,accnum,debit,credit,traby,nar,dat,idnum,vounum,chenum,
				creusenam,bracod,traaccnum,traheanam,close from temp_sbtra where 
				idnum='".$idno[$x]."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,
					chenum,creusenam,bracod) values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."',
					'".$rec[4]."','".$rec[5]."','".$rec[6]."','".$rec[8]."','".$rec[9]."','".$rec[10]."','".$rec[11]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{
						if($rec[14]==1)
						{
							$sql3="update depositsbnew set clodat='".$rec[6]."' where bracod='".$_SESSION['branchcode']."' 
							and accnum='".$rec[1]."' and typofsb='".$rec[0]."'";
							$result3=mysqli_query($con,$sql3);
						}
						$y=1;
						$sql="delete from temp_sbtra where idnum='".$idno[$x]."'";
						$result=mysqli_query($con,$sql);
					}
					/////////////////Inserting into SB table if the transaction Transfer///////////
					if($rec[4]==3)
					{
						$debit=0;
						$chenum=0;	
						$traamo=$rec[2];	//credit			
						$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,
						vounum,chenum,creusenam,bracod)
						values('".$rec[13]."','".$rec[12]."','".$debit."','".$traamo."',3,
						'".$rec[5]."','".$rec[6]."','".$rec[8]."','".$chenum."','".$rec[10]."',
						'".$rec[11]."')";
						$result1=mysqli_query($con,$sql1);
					}
					//////////////////////////////////////////////////////////////////////////////////
					$x++;
				}
			}
			///////////////////////////////////////////TD///////////////////////////////////////////////////////
			if($row[22]==3) //3 is identity of TD
			{
				$z=1;
				///////////////////Single////////////////////////////////////////
				$sql="select casdat,intdat,accnum,cernum,cusid,gurnam,relwitgur,nomnam,
				relwitnom,traby,offer,extintper,depamo,matdat,intper,matamo,misamo,typofterm,witdat,
				witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,opechenum,
				clochenum,clovounum,opevounum,joi,status
				from temp_deposittermnew where accnum='".$row[3]."' and cernum='".$row[4]."' and 
				typofterm='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and status=0";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into deposittermnew(casdat,intdat,accnum,cernum,cusid,gurnam,relwitgur,nomnam,
						relwitnom,traby,offer,extintper,depamo,matdat,intper,matamo,misamo,typofterm,witdat,
						witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,opechenum,
						clochenum,clovounum,opevounum,joi) values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."',
					'".$rec[4]."','".$rec[5]."','".$rec[6]."','".$rec[7]."','".$rec[8]."','".$rec[9]."','".$rec[10]."','".$rec[11]."',
					'".$rec[12]."','".$rec[13]."','".$rec[14]."','".$rec[15]."','".$rec[16]."','".$rec[17]."','".$rec[18]."',
					'".$rec[19]."','".$rec[20]."','".$rec[21]."','".$rec[22]."','".$rec[23]."','".$rec[24]."','".$rec[25]."',
					'".$rec[26]."','".$rec[27]."','".$rec[28]."','".$rec[29]."','".$rec[30]."','".$rec[31]."','".$rec[32]."'
					,'".$rec[33]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{
						$y=1;
						$sql="delete from temp_deposittermnew where accnum='".$row[3]."' and cernum='".$row[4]."' and 
						typofterm='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and status=0";
						$result=mysqli_query($con,$sql); 
					}
					$x++;
				//////////////////////Joint/////////////////////////////////////
				if(($rec[33]==2) && ($rec[25]==1) )  //joi=2 and deptyp=1
				{
					$sql="select typofterm,accnum,cusid,gurnam,relwitgur,nomnam,relwitnom,cernum,bracod
					from temp_jointterm where accnum='".$row[3]."' and cernum='".$row[4]."' and 
					typofterm='".$row[1]."' and bracod='".$_SESSION['branchcode']."'";
					$result=mysqli_query($con,$sql); 
					$rows=mysqli_num_rows($result);				
					if($result && ($rows>0))
					{
						$y=0;
						while($rec=mysqli_fetch_array($result))
						{
							$sql1="insert into jointterm(typofterm,accnum,cusid,gurnam,relwitgur,nomnam,
							relwitnom,cernum,bracod) values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."',
							'".$rec[4]."','".$rec[5]."','".$rec[6]."','".$rec[7]."','".$rec[8]."')";
							$result1=mysqli_query($con,$sql1);
							if($result1)			
							$y=1;
							//$x++;
						}
					}
					if($y==1)
					{
						$sql="delete from temp_jointterm where accnum='".$row[3]."' and cernum='".$row[4]."' and 
						typofterm='".$row[1]."' and bracod='".$_SESSION['branchcode']."'";
						$result=mysqli_query($con,$sql);
					}
				}
				///////////////////////////////////////MIS///////////////////////////////
				if(($rec[33]==2) && ($rec[25]==2) )  //joi=2 and deptyp=2
				{
					$nar="new";
					$sql="select typofterm,casdat,accnum,cernum,stadat,enddat,traby,trato,traamo,idno,traaccnum
					,nar,bracod,chenum,vounum,record,creusenam
					from temp_mistransaction where accnum='".$row[3]."' and cernum='".$row[4]."' and 
					typofterm='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and traamo=0 and record='".$nar."'";
					$result=mysqli_query($con,$sql); 
					$rows=mysqli_num_rows($result);				
					if($result && ($rows>0))
					{
						$y=0;
						while($rec=mysqli_fetch_array($result))
						{
							$sql1="insert into  mistransaction(typofterm,casdat,accnum,cernum,stadat,enddat,traby,trato,
							traamo,traaccnum,nar,bracod,chenum,vounum)
							values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."',
							'".$rec[4]."','".$rec[5]."','".$rec[6]."','".$rec[7]."','".$rec[8]."','".$rec[10]."','".$rec[11]."'
							,'".$rec[12]."','".$rec[13]."','".$rec[14]."')";
							$result1=mysqli_query($con,$sql1);
							if($result1)			
							$y=1;
							//$x++;
						}
					}
					if($y==1)
					{
						$sql="delete from temp_mistransaction where accnum='".$row[3]."' and cernum='".$row[4]."' and 
						typofterm='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and traamo=0 and record='".$nar."'";
						$result=mysqli_query($con,$sql);
					}
				}
			}
				/////////////////////////////////////////Close Term Deposit////////////////////////////////////////////////
				 //status=1 means closed or 0 means running
				$sql="select casdat,intdat,accnum,cernum,cusid,gurnam,relwitgur,nomnam,
				relwitnom,traby,offer,extintper,depamo,matdat,intper,matamo,misamo,typofterm,witdat,
				witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,opechenum,
				clochenum,clovounum,opevounum,joi,status,trato,traaccnum,cusnam
				from temp_deposittermnew where accnum='".$row[3]."' and cernum='".$row[4]."' and 
				typofterm='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and status=1";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="update deposittermnew set witdat='".$rec[18]."',witamo='".$rec[19]."',wittraby='".$rec[20]."',
					witintper='".$rec[21]."',witintamo='".$rec[22]."',witusenam='".$rec[23]."',sbintamo='".$rec[26]."',
					clochenum='".$rec[30]."',nar='".$rec[27]."',clovounum='".$rec[31]."'
					where typofterm='".$rec[17]."' and bracod='".$rec[28]."' and accnum='".$rec[2]."' and cernum='".$rec[3]."'";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{						
						$y=1;
						$sql="delete from temp_deposittermnew where accnum='".$row[3]."' and cernum='".$row[4]."' and 
						typofterm='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and status=1";
						$result=mysqli_query($con,$sql); 
					}
					/////////////////Inserting into SB table if the transaction Transfer///////////
					if($rec[20]==3)
					{
						$debit=0;
						$chenum=0;	
						$traamo=$rec[19]+$rec[22]+$rec[26];				
						$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
						values('".$rec[35]."','".$rec[36]."','".$debit."','".$traamo."',3,'".$rec[27]."','".$rec[18]."',
						'".$rec[31]."','".$chenum."','".$rec[23]."','".$rec[28]."')";
						$result1=mysqli_query($con,$sql1);
					}
					//////////////////////////////////////////////////////////////////////////////////
					$x++;
				} 
			}////////////////////End of TD If///////////////////////
			///////////////////////////////////////////MIS/////////////////////////////////////////////////////
			if($row[22]==4) //4 is identity of MIS
			{
				$z=1;
				$record="new";
				$sql="select typofterm,casdat,accnum,cernum,stadat,enddat,traby,trato,traamo,idno,traaccnum
					,nar,bracod,chenum,vounum,record,creusenam
				from temp_mistransaction where idno='".$idno[$x]."' and record<>'".$record."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into mistransaction(typofterm,casdat,accnum,cernum,stadat,enddat,traby,trato,
					traamo,traaccnum,nar,bracod,chenum,vounum) values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."',
					'".$rec[4]."','".$rec[5]."','".$rec[6]."','".$rec[7]."','".$rec[8]."','".$rec[10]."','".$rec[11]."'
					,'".$rec[12]."','".$rec[13]."','".$rec[14]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{						
						$y=1;
						$sql="delete from temp_mistransaction where idno='".$idno[$x]."' and record<>'".$record."'";
						$result=mysqli_query($con,$sql);
					}
					/////////////////Inserting into SB table if the transaction Transfer///////////
					if($rec[6]==3)
					{
						$debit=0;
						$chenum=0;	
						$traamo=$rec[8];				
						$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
						values('".$rec[7]."','".$rec[10]."','".$debit."','".$traamo."',3,'".$rec[11]."','".$rec[1]."',
						'".$rec[14]."','".$chenum."','".$rec[16]."','".$rec[12]."')";
						$result1=mysqli_query($con,$sql1);
					}
					//////////////////////////////////////////////////////////////////////////////////
					$x++;
				}
				
			}
			//////////////////////End of MIS/////////////////////////////////////////////////////
			///////////////////////////////////////////FD///////////////////////////////////////////////////////
			if($row[22]==5) //5 is identity of FD
			{
				$z=1;
				///////////////////Single////////////////////////////////////////
				$sql="select casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,traby,offer,extintper,
				depamo,matdat,intper,matamo,typoffd,opevounum,clovounum,opechenum,clochenum,witdat,witamo,wittraby,
				witintper,witintamo,witusenam,creusenam,sbintamo,nar,proamo,bracod,deptyp,joi,status,idno
				from temp_depositfdnew where accnum='".$row[3]."' and cernum='".$row[4]."' and 
				typoffd='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and status=0";
				$result=mysqli_query($con,$sql);
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into depositfdnew(casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,
					traby,offer,extintper,depamo,matdat,intper,matamo,typoffd,opevounum,clovounum,opechenum,clochenum,
					witdat,witamo,wittraby,witintper,witintamo,witusenam,creusenam,sbintamo,nar,proamo,bracod,deptyp,joi)
					values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."',
					'".$rec[4]."','".$rec[5]."','".$rec[6]."','".$rec[7]."','".$rec[8]."','".$rec[9]."','".$rec[10]."','".$rec[11]."',
					'".$rec[12]."','".$rec[13]."','".$rec[14]."','".$rec[15]."','".$rec[16]."','".$rec[17]."','".$rec[18]."',
					'".$rec[19]."','".$rec[20]."','".$rec[21]."','".$rec[22]."','".$rec[23]."','".$rec[24]."','".$rec[25]."',
					'".$rec[26]."','".$rec[27]."','".$rec[28]."','".$rec[29]."','".$rec[30]."','".$rec[31]."','".$rec[32]."'
					,'".$rec[33]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{
						$y=1;
						$sql="delete from temp_depositfdnew where accnum='".$row[3]."' and cernum='".$row[4]."' and 
						typoffd='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and status=0";
						$result=mysqli_query($con,$sql); 
					}
					$x++;
				//////////////////////Joint FD/////////////////////////////////////
				if($rec[33]==2)  //joi=2 
				{
					$sql="select typoffd,accnum,cusid,gurnam,relwitgur,nomnam,relwitnom,cernum,bracod
					from temp_jointfd where accnum='".$row[3]."' and cernum='".$row[4]."' and 
					typoffd='".$row[1]."' and bracod='".$_SESSION['branchcode']."'";
					$result=mysqli_query($con,$sql); 
					$rows=mysqli_num_rows($result);				
					if($result && ($rows>0))
					{
						$y=0;
						while($rec=mysqli_fetch_array($result))
						{
							$sql1="insert into jointfd(typoffd,accnum,cusid,gurnam,relwitgur,nomnam,
							relwitnom,cernum,bracod) values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."',
							'".$rec[4]."','".$rec[5]."','".$rec[6]."','".$rec[7]."','".$rec[8]."')";
							$result1=mysqli_query($con,$sql1);
							if($result1)			
							$y=1;
							//$x++;
						}
					}
					if($y==1)
					{
						$sql="delete from temp_jointfd where accnum='".$row[3]."' and cernum='".$row[4]."' and 
						typoffd='".$row[1]."' and bracod='".$_SESSION['branchcode']."'";
						$result=mysqli_query($con,$sql);
					}
				}
				
				///////////////////////////////////////FDProvision///////////////////////////////
					$nar="new";
					$sql="select typoffd,accnum,cernum,prodat,proamo,intamo,oldamo,idnum,creusenam,bracod,record
					from temp_fdprovision where accnum='".$row[3]."' and cernum='".$row[4]."' and 
					typoffd='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and intamo=0 and oldamo=0 and
					record='".$nar."'";
					$result=mysqli_query($con,$sql); 
					$rows=mysqli_num_rows($result);				
					if($result && ($rows>0))
					{
						$y=0;
						while($rec=mysqli_fetch_array($result))
						{
							$sql1="insert into fdprovision(typoffd,accnum,cernum,prodat,proamo,intamo,oldamo,
							creusenam,bracod)
							values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."','".$rec[4]."','".$rec[5]."',
							'".$rec[6]."','".$rec[8]."','".$rec[9]."')";
							$result1=mysqli_query($con,$sql1);
							if($result1)			
							$y=1;
							//$x++;
						}
					}
					if($y==1)
					{
						$sql="delete from temp_fdprovision where accnum='".$row[3]."' and cernum='".$row[4]."' and 
						typoffd='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and intamo=0 and oldamo=0 and
						record='".$nar."'";
						$result=mysqli_query($con,$sql);
					}
				}
				/////////////////////////////////////////Close FD////////////////////////////////////////////////
				 //status=1 means closed or 0 means running
				$sql="select casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,traby,offer,extintper,
				depamo,matdat,intper,matamo,typoffd,opevounum,clovounum,opechenum,clochenum,witdat,witamo,wittraby,
				witintper,witintamo,witusenam,creusenam,sbintamo,nar,proamo,bracod,deptyp,joi,status,idno,trato,traaccnum
				from temp_depositfdnew where accnum='".$row[3]."' and cernum='".$row[4]."' and 
				typoffd='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and status=1";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="update depositfdnew set witdat='".$rec[21]."',witamo='".$rec[22]."',wittraby='".$rec[23]."',
					witintper='".$rec[24]."',witintamo='".$rec[25]."',witusenam='".$rec[26]."',sbintamo='".$rec[28]."',
					clochenum='".$rec[20]."',nar='".$rec[29]."',clovounum='".$rec[18]."'
					where typoffd='".$rec[16]."' and bracod='".$rec[31]."' and accnum='".$rec[2]."' and cernum='".$rec[3]."'";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{						
						$y=1;
						$sql="delete from temp_depositfdnew where accnum='".$row[3]."' and cernum='".$row[4]."' and 
						typoffd='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and status=1";
						$result=mysqli_query($con,$sql); 
						
					}
					/////////////////Inserting into SB table if the transaction Transfer from Close FD///////////
					if($rec['wittraby']==3)
					{
						$debit=0;
						$chenum=0;	
						$traamo=$rec['witamo']+$rec['witintamo']+$rec['sbintamo'];				
						$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
						values('".$rec['trato']."','".$rec['traaccnum']."','".$debit."','".$traamo."',3,'".$rec['nar']."',
					'".$rec['witdat']."','".$rec['clovounum']."','".$chenum."','".$rec['witusenam']."','".$rec['bracod']."')";
						$result1=mysqli_query($con,$sql1);
					}
					//////////////////////////////////////////////////////////////////////////////////
					$x++;
				}				
			}////////////////////End of FD If///////////////////////
			//////////////////////////////Pigmyagentposting////////////////////////////////////////////////////////
			if($row[22]==6) //6 is identity of Pigmyagentposting
			{
				$z=1;
				$sql="select agenum,tradat,debit,credit,nar,traby,chenum,vounum,creusenam,typofpig,bracod,idno
				from temp_pigmyagentposting where idno='".$idno[$x]."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into pigmyagentposting(agenum,tradat,debit,credit,nar,traby,chenum,vounum,creusenam,
					typofpig,bracod)
					values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."',
					'".$rec[4]."','".$rec[5]."','".$rec[6]."','".$rec[7]."','".$rec[8]."',
					'".$rec[9]."','".$rec[10]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{	
						$y=1;
						$sql="delete from temp_pigmyagentposting where idno='".$idno[$x]."'";
						$result=mysqli_query($con,$sql);
					}
					$x++;
				}
			}
			/////////////////////End of Pigmyagentposting//////////////////////////////
			//////////////////////////////Pigmyaccountposting////////////////////////////////////////////////////////
			if($row[22]==7) //7 is identity of Pigmyaccountposting
			{
				$z=1;
				$sql="select agenum,accnum,typofpig,credit,vounum,traby,creusenam,tradat,debit,idnum,bracod,chenum
				from temp_pigmyaccountposting where idnum='".$idno[$x]."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into pigmyaccountposting(agenum,accnum,typofpig,credit,vounum,traby,creusenam,tradat,
					debit,bracod,chenum)
					values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."',
					'".$rec[4]."','".$rec[5]."','".$rec[6]."','".$rec[7]."','".$rec[8]."',
					'".$rec[10]."','".$rec[11]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{	
						$y=1;
						$sql="delete from temp_pigmyaccountposting where idnum='".$idno[$x]."'";
						$result=mysqli_query($con,$sql);
					}
					$x++;
				}
			}
			/////////////////////End of pigmyaccountposting//////////////////////////////
			/////////////////////////////////////////Close pigmy////////////////////////////////////////////////
			if($row[22]==8) //8 is identity of Close pigmy
			{
				$z=1;
				$sql="select typofpig,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,gurnam,relwitgur,nomnam,relwitcus,
				offer,matdat,intamo,comper,comamo,misc,intper,extintper,witusenam,vounum,nar,traby,bracod,creusenam,
				chenum,trato,traaccnum 
				from temp_depositpigmynew where accnum='".$row[3]."' and agenum='".$row[2]."' and 
				typofpig='".$row[1]."' and bracod='".$_SESSION['branchcode']."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="update depositpigmynew set clodat='".$rec[6]."',cloamo='".$rec[7]."',intamo='".$rec[14]."',
					comamo='".$rec[16]."',misc='".$rec[17]."',witusenam='".$rec[20]."',nar='".$rec[22]."',
					vounum='".$rec[21]."',traby='".$rec[23]."',chenum='".$rec[26]."',trato='".$rec[27]."',
					traaccnum='".$rec[28]."' where typofpig='".$rec[0]."' and bracod='".$rec[24]."' and accnum='".$rec[4]."'
					and agenum='".$rec[2]."'";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{						
						$y=1;
						$sql="delete from temp_depositpigmynew where accnum='".$row[3]."' and agenum='".$row[2]."' and 
						typofpig='".$row[1]."' and bracod='".$_SESSION['branchcode']."'";
						$result=mysqli_query($con,$sql); 
					}
					/////////////////Inserting into SB table if the transaction Transfer from Close Pigmy///////////
					if($rec['traby']==3)
					{
						$debit=0;
						$chenum=0;	
						$traamo=$rec['cloamo']+$rec['intamo']-$rec['comamo']+$rec['misc'];				
						$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
						values('".$rec['trato']."','".$rec['traaccnum']."','".$debit."','".$traamo."',3,'".$rec['nar']."',
					'".$rec['clodat']."','".$rec['vounum']."','".$chenum."','".$rec['witusenam']."','".$rec['bracod']."')";
						$result1=mysqli_query($con,$sql1);
					}
					//////////////////////////////////////////////////////////////////////////////////
					$x++;
				}	
			}
			/////////////////////End of Close pigmy//////////////////////////////
			///////////////////////////////////////// pigmy agent comm////////////////////////////////////////////////
			if($row[22]==9) //9 is identity of pigmy agent comm
			{
				$z=1;
				$sql="select agenum,tradat,nar,traby,vounum,creusenam,frodat,todat,colamo,comamo,colper,typofpig,
				bracod,idno,chenum,trato,traaccnum
				from temp_pigmyagentcommision where idno='".$idno[$x]."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into pigmyagentcommision(agenum,tradat,nar,traby,vounum,creusenam,frodat,todat,colamo,
					comamo,colper,typofpig,bracod,chenum,trato,traaccnum)
					values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."','".$rec[4]."','".$rec[5]."','".$rec[6]."',
					'".$rec[7]."','".$rec[8]."','".$rec[9]."','".$rec[10]."','".$rec[11]."','".$rec[12]."','".$rec[14]."',
					'".$rec[15]."','".$rec[16]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{	
						$y=1;
						$sql="delete from temp_pigmyagentcommision where idno='".$idno[$x]."'";
						$result=mysqli_query($con,$sql);
					}
					/////////////////Inserting into SB table if the transaction Transfer from Pigmy Agent Commission///////////
					if($rec['traby']==3)
					{
						$debit=0;
						$chenum=0;	
						$traamo=$rec['comamo'];				
						$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
						values('".$rec['trato']."','".$rec['traaccnum']."','".$debit."','".$traamo."',3,'".$rec['nar']."',
					'".$rec['tradat']."','".$rec['vounum']."','".$chenum."','".$rec['creusenam']."','".$rec['bracod']."')";
						$result1=mysqli_query($con,$sql1);
					}
					//////////////////////////////////////////////////////////////////////////////////
					$x++;
				}
			}				
			/////////////////////End of pigmy agent comm//////////////////////////////
			///////////////////////////////////////// NEW RD////////////////////////////////////////////////
			if($row[22]==10) //10 is identity of NEW RD
			{
				$z=1;
				$sql="select typofrd,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,gurnam,nomnam,relwitcust,relwitgur
				,offer,matdat,intamo,intper,extintper,comper,witusenam,comamo,nar,misc,traby,bracod,cernum,instyp,insamo,
				matamo,vounum,creusenam,sta,wittraby,noofins,chenum,status
				from temp_depositrdnew where accnum='".$row[3]."' and cernum='".$row[4]."' and agenum='".$row[2]."'
				and typofrd='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and status=0";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into depositrdnew(typofrd,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,
					gurnam,nomnam,relwitcust,relwitgur,offer,matdat,intamo,intper,extintper,comper,
					witusenam,comamo,nar,misc,traby,bracod,cernum,instyp,insamo,matamo,vounum,creusenam,
					sta,wittraby,noofins,chenum)
					values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."','".$rec[4]."','".$rec[5]."','".$rec[6]."',
					'".$rec[7]."','".$rec[8]."','".$rec[9]."','".$rec[10]."','".$rec[11]."','".$rec[12]."','".$rec[13]."','".$rec[14]."',
					'".$rec[15]."','".$rec[16]."','".$rec[17]."','".$rec[18]."','".$rec[19]."','".$rec[20]."','".$rec[21]."',
					'".$rec[22]."','".$rec[23]."','".$rec[24]."','".$rec[25]."','".$rec[26]."','".$rec[27]."','".$rec[28]."',
					'".$rec[29]."','".$rec[30]."','".$rec[31]."','".$rec[32]."','".$rec[33]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{	
						$y=1;
						$sql="delete from temp_depositrdnew where  accnum='".$row[3]."' and cernum='".$row[4]."' 
						and agenum='".$row[2]."' and typofrd='".$row[1]."' and bracod='".$_SESSION['branchcode']."' 
						and status=0";
						$result=mysqli_query($con,$sql);
					}
					$x++;
				}
				///////////////////////////////////////rddeposit///////////////////////////////
					$record=1;
					$sql="select typofrd,accnum,cernum,tradat,idnum,credit,enddat,nar,vounum,creusenam,agenum,bracod,
					traby,chenum,record
					from temp_rddeposit where accnum='".$row[3]."' and cernum='".$row[4]."' and 
					typofrd='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and record='".$record."'";
					$result=mysqli_query($con,$sql); 
					$rows=mysqli_num_rows($result);				
					if($result && ($rows>0))
					{
						$y=0;
						while($rec=mysqli_fetch_array($result))
						{
							$sql1="insert into rddeposit(typofrd,accnum,cernum,tradat,credit,enddat,nar,
							vounum,creusenam,agenum,bracod,traby,chenum)
							values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."','".$rec[5]."','".$rec[6]."',
							'".$rec[7]."','".$rec[8]."','".$rec[9]."','".$rec[10]."','".$rec[11]."','".$rec[12]."',
							'".$rec[13]."')";
							$result1=mysqli_query($con,$sql1);
							if($result1)			
							$y=1;
							//$x++;
						}
					}
					if($y==1)
					{
						$sql="delete from temp_rddeposit where accnum='".$row[3]."' and cernum='".$row[4]."' and 
						typofrd='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and record='".$record."'";
						$result=mysqli_query($con,$sql);
					}
					/////////////////Close RD////////////////////////////
					//status=1 means closed or 0 means running
				$sql="select typofrd,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,gurnam,nomnam,relwitcust,relwitgur
				,offer,matdat,intamo,intper,extintper,comper,witusenam,comamo,nar,misc,traby,bracod,cernum,instyp,insamo,
				matamo,vounum,creusenam,sta,wittraby,noofins,chenum,status,trato,traaccnum
				from temp_depositrdnew where accnum='".$row[3]."' and cernum='".$row[4]."' and 
				typofrd='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and agenum='".$row[2]."' and status=1";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="update depositrdnew set clodat='".$rec[6]."',intamo='".$rec[14]."',
							cloamo='".$rec[7]."',wittraby='".$rec[31]."',
							witusenam='".$rec[18]."',chenum='".$rec[33]."',
							nar='".$rec[20]."' ,sta='".$rec[30]."',comper='".$rec[17]."',
							comamo='".$rec[19]."' where typofrd='".$rec[0]."'and 
							bracod='".$rec[23]."' and agenum='".$rec[2]."'
							and accnum='".$rec[4]."'and cernum='".$rec[24]."'";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{						
						$y=1;
						$sql="delete from temp_depositrdnew where accnum='".$row[3]."' and cernum='".$row[4]."' and 
						typofrd='".$row[1]."' and bracod='".$_SESSION['branchcode']."' and agenum='".$row[2]."' and status=1";
						$result=mysqli_query($con,$sql); 
						
					}
					/////////////////Inserting into SB table if the transaction Transfer from Close RD///////////
					if($rec['wittraby']==3)
					{
						$debit=0;
						$chenum=0;	
						$traamo=$rec['cloamo']+$rec['intamo'];				
						$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
						values('".$rec['trato']."','".$rec['traaccnum']."','".$debit."','".$traamo."',3,'".$rec['nar']."',
					'".$rec['clodat']."','".$rec['vounum']."','".$chenum."','".$rec['creusenam']."','".$rec['bracod']."')";
						$result1=mysqli_query($con,$sql1);
					}
					//////////////////////////////////////////////////////////////////////////////////
					$x++;
				}	
			}				
			/////////////////////End of NEW RD//////////////////////////////
			///////////////////////////////////////////RD rddeposit/////////////////////////////////////////////////////
			if($row[22]==11) //11 is identity of /RD rddeposit/
			{
				$z=1;
				$record=0;
				$sql="select typofrd,accnum,cernum,tradat,idnum,credit,enddat,nar,vounum,creusenam,agenum,bracod,
					traby,chenum,record
				from temp_rddeposit where idnum='".$idno[$x]."' and record='".$record."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into rddeposit(typofrd,accnum,cernum,tradat,credit,enddat,nar,
							vounum,creusenam,agenum,bracod,traby,chenum)
							values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."','".$rec[5]."','".$rec[6]."',
							'".$rec[7]."','".$rec[8]."','".$rec[9]."','".$rec[10]."','".$rec[11]."','".$rec[12]."',
							'".$rec[13]."')";
							$result1=mysqli_query($con,$sql1);
					if($result1)
					{						
						$y=1;
						$sql="delete from temp_rddeposit where idnum='".$idno[$x]."' and record='".$record."'";
						$result=mysqli_query($con,$sql);
					}
					$x++;
				}
				
			}
			//////////////////////End of RD rddeposit//////////////////////////////////////////////////////
			///////////////////////////////////////// RD agent comm////////////////////////////////////////////////
			if($row[22]==12) //12 is identity of RD agent comm
			{
				$z=1;
				$sql="select agenum,tradat,nar,traby,vounum,creusenam,frodat,todat,colamo,comamo,colper,
				typofrd,bracod,idno,chenum,trato,traaccnum
				from temp_rdagentcommision where idno='".$idno[$x]."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into rdagentcommision(agenum,tradat,nar,traby,vounum,creusenam,frodat,todat,colamo,
					comamo,colper,typofrd,bracod,chenum,trato,traaccnum)
					values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."','".$rec[4]."','".$rec[5]."','".$rec[6]."',
					'".$rec[7]."','".$rec[8]."','".$rec[9]."','".$rec[10]."','".$rec[11]."','".$rec[12]."','".$rec[14]."',
					'".$rec[15]."','".$rec[16]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{	
						$y=1;
						$sql="delete from temp_rdagentcommision where idno='".$idno[$x]."'";
						$result=mysqli_query($con,$sql);
					}
					/////////////////Inserting into SB table if the transaction Transfer from RD agent commission///////////
					if($rec['traby']==3)
					{
						$debit=0;
						$chenum=0;	
						$traamo=$rec['comamo'];				
						$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
						values('".$rec['trato']."','".$rec['traaccnum']."','".$debit."','".$traamo."',3,'".$rec['nar']."',
					'".$rec['tradat']."','".$rec['vounum']."','".$chenum."','".$rec['creusenam']."','".$rec['bracod']."')";
						$result1=mysqli_query($con,$sql1);
					}
					//////////////////////////////////////////////////////////////////////////////////
					$x++;
				}
			}				
			/////////////////////End of RD agent comm//////////////////////////////
			/////////////////////////////////////////Installment Loan////////////////////////////////////////////////
			if($row[22]==13) //13 is identity of Installment Loan
			{
				$z=1;
				$sql="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar
				,creusenam,chenum,traby,idnum,bracod,vounum,trato,traaccnum
				from temp_instalment_loan_tran where idnum='".$idno[$x]."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into instalment_loan_tran(typofloa,loanum,casdat,intdat,duedat,
					witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,
					traby,bracod,vounum,trato,traaccnum)
					values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."','".$rec[4]."','".$rec[5]."','".$rec[6]."',
					'".$rec[7]."','".$rec[8]."','".$rec[9]."','".$rec[10]."','".$rec[11]."','".$rec[12]."','".$rec[13]."','".$rec[14]."',
					'".$rec[15]."','".$rec[17]."','".$rec[18]."','".$rec[19]."','".$rec[20]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{	
						$y=1;
						$sql="delete from temp_instalment_loan_tran where idnum='".$idno[$x]."'";
						$result=mysqli_query($con,$sql);
					}
					/////////////////Inserting into SB table if the transaction Transfer from Installment Loan Debit///////////
					if($rec['traby']==3)
					{
						$debit=0;
						$chenum=0;	
						$traamo=$rec['witamt'];				
						$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
						values('".$rec['trato']."','".$rec['traaccnum']."','".$debit."','".$traamo."',3,'".$rec['nar']."',
					'".$rec['casdat']."','".$rec['vounum']."','".$chenum."','".$rec['creusenam']."','".$rec['bracod']."')";
						$result1=mysqli_query($con,$sql1);
					}
					//////////////////////////////////////////////////////////////////////////////////
					$x++;
				}
			}				
			/////////////////////End of Installment Loan//////////////////////////////
			/////////////////////////////////////////Non-Installment Loan////////////////////////////////////////////////
			if($row[22]==14) //14 is identity of Non-Installment Loan
			{
				$z=1;
				$sql="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,panintper
					,nar,creusenam,chenum,traby,idnum,bracod,intper,vounum,trato,traaccnum
				from temp_noninstalment_loan_tran where idnum='".$idno[$x]."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into noninstalment_loan_tran(typofloa,loanum,casdat,intdat,duedat,
					witamt,loapaid,intpaid,panintpaid,misc,panintper,nar,creusenam,chenum,
					traby,bracod,intper,vounum,trato,traaccnum)
					values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."','".$rec[4]."','".$rec[5]."','".$rec[6]."',
					'".$rec[7]."','".$rec[8]."','".$rec[9]."','".$rec[10]."','".$rec[11]."','".$rec[12]."','".$rec[13]."','".$rec[14]."',
					'".$rec[16]."','".$rec[17]."','".$rec[18]."','".$rec[19]."','".$rec[20]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{	
						$y=1;
						$sql="delete from temp_noninstalment_loan_tran where idnum='".$idno[$x]."'";
						$result=mysqli_query($con,$sql);
					}
					/////////////////Inserting into SB table if the transaction Transfer from Non-Installment Loan Debit///////////
					if($rec['traby']==3)
					{
						$debit=0;
						$chenum=0;	
						$traamo=$rec['witamt'];				
						$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
						values('".$rec['trato']."','".$rec['traaccnum']."','".$debit."','".$traamo."',3,'".$rec['nar']."',
					'".$rec['casdat']."','".$rec['vounum']."','".$chenum."','".$rec['creusenam']."','".$rec['bracod']."')";
						$result1=mysqli_query($con,$sql1);
					}
					//////////////////////////////////////////////////////////////////////////////////
					$x++;
				}
			}				
			/////////////////////End of Non-Installment Loan//////////////////////////////
			/////////////////////////////////////////Deposit Loan////////////////////////////////////////////////
			if($row[22]==15) //15 is identity of Deposit Loan
			{
				$z=1;
				$sql="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,
				nar,creusenam,chenum,traby,idnum,bracod,vounum,trato,traaccnum
				from temp_deposit_loan_tran where idnum='".$idno[$x]."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql1="insert into deposit_loan_tran(typofloa,loanum,casdat,intdat,duedat,
					witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,
					traby,bracod,vounum,trato,traaccnum)
					values('".$rec[0]."','".$rec[1]."','".$rec[2]."','".$rec[3]."','".$rec[4]."','".$rec[5]."','".$rec[6]."',
					'".$rec[7]."','".$rec[8]."','".$rec[9]."','".$rec[10]."','".$rec[11]."','".$rec[12]."','".$rec[13]."','".$rec[14]."',
					'".$rec[15]."','".$rec[17]."','".$rec[18]."','".$rec[19]."','".$rec[20]."')";
					$result1=mysqli_query($con,$sql1);
					if($result1)
					{	
						$y=1;
						$sql="delete from temp_deposit_loan_tran where idnum='".$idno[$x]."'";
						$result=mysqli_query($con,$sql);
					}
					/////////////////Inserting into SB table if the transaction Transfer from Non-Installment Loan Debit///////////
					if($rec['traby']==3)
					{
						$debit=0;
						$chenum=0;	
						$traamo=$rec['witamt'];				
						$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
						values('".$rec['trato']."','".$rec['traaccnum']."','".$debit."','".$traamo."',3,'".$rec['nar']."',
					'".$rec['casdat']."','".$rec['vounum']."','".$chenum."','".$rec['creusenam']."','".$rec['bracod']."')";
						$result1=mysqli_query($con,$sql1);
					}
					//////////////////////////////////////////////////////////////////////////////////
					$x++;
				}
			}				
			/////////////////////End of Deposit Loan//////////////////////////////
			////////////////////////////////Updating a CASH OR CONTRA TABLE///////////////////////////////
			if($z==1)
			{
				$sql1="update casher_tran set sta=3 where ide='".$idno[$x-1]."' and hedtyp='".$row[1]."'";
				$result1=mysqli_query($con,$sql1);
				$sql2="update contra_tran set sta=3 where ide='".$idno[$x-1]."' and hedtyp='".$row[1]."'";
				$result2=mysqli_query($con,$sql2);
			}
			////////////////////////////////////////////////////////////////////////////////////////////////
		}//////////////END OF FOR LOOP///////////////////
		if($y==1)
		{
			echo 1;
			/* //Delete Before Date from Passing officer table//////////////
			$sql1="delete from passing_officer_date where bcod='".$_SESSION['branchcode']."'";
			$result1=mysqli_query($con,$sql1);
			///Insert a New Date to passing_officer_date table
			$sql2="insert into passing_officer_date(dat,bcod) values('".$_SESSION['logdate']."','".$_SESSION['branchcode']."')";
			$result2=mysqli_query($con,$sql2); */
		}
		else
		{
			$error=mysqli_error($con);
			//echo $sql1;
			//echo "||";
			echo $error;
		}   
		
	}
 } 