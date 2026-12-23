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

			//echo $row[28];
			//////////////////////////////SHARE////////////////////////////////////////////////////////
			if($_GET['tableide']==1) //1 is identity of share
			{
				$sql="delete from temp_sharetran where idnum='".$_GET['rowide']."'";
				$result=mysqli_query($con,$sql);
				$y=1;
			}
			///////////////////////////////////////////SB/////////////////////////////////////////////////////
			if($_GET['tableide']==2) //2 is identity of SB
			{
				$sql="delete from temp_sbtra where idnum='".$_GET['rowide']."'";
				$result=mysqli_query($con,$sql);
				$y=1;
			}
			///////////////////////////////////////////TD///////////////////////////////////////////////////////
			if($_GET['tableide']==3) //3 is identity of TD
			{
				///////////////////Single////////////////////////////////////////
				$sql="select casdat,intdat,accnum,cernum,cusid,gurnam,relwitgur,nomnam,
				relwitnom,traby,offer,extintper,depamo,matdat,intper,matamo,misamo,typofterm,witdat,
				witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,opechenum,
				clochenum,clovounum,opevounum,joi,status
				from temp_deposittermnew where idno='".$_GET['rowide']."' ";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql="delete from temp_deposittermnew where  idno='".$_GET['rowide']."'";
					$result=mysqli_query($con,$sql); 
	
					//////////////////////Joint/////////////////////////////////////
					if(($rec[33]==2) && ($rec[25]==1) )  //joi=2 and deptyp=1
					{
						$sql="delete from temp_jointterm where accnum='".$rec[2]."' and cernum='".$rec[3]."' and 
						typofterm='".$rec[17]."' and bracod='".$rec[28]."'";
						$result=mysqli_query($con,$sql);
					}
					///////////////////////////////////////MIS///////////////////////////////
					if(($rec[33]==2) && ($rec[25]==2) )  //joi=2 and deptyp=2
					{
						$nar="new";
						$sql="delete from temp_mistransaction where accnum='".$rec[2]."' and cernum='".$rec[3]."' and 
							typofterm='".$rec[17]."' and bracod='".$rec[28]."' and traamo=0 and record='".$nar."'";
							$result=mysqli_query($con,$sql);
					}
				}
				$y=1;
			}
				////////////////////End of TD If///////////////////////
			///////////////////////////////////////////MIS/////////////////////////////////////////////////////
			if($_GET['tableide']==4) //4 is identity of MIS
			{
				$record="new";
				$sql="delete from temp_mistransaction where idno='".$_GET['rowide']."' and record<>'".$record."'";
				$result=mysqli_query($con,$sql);
					$y=1;
			}
			//////////////////////End of MIS/////////////////////////////////////////////////////
			///////////////////////////////////////////FD///////////////////////////////////////////////////////
			if($_GET['tableide']==5) //5 is identity of FD
			{
				///////////////////Single////////////////////////////////////////
				$sql="select casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,traby,offer,extintper,
				depamo,matdat,intper,matamo,typoffd,opevounum,clovounum,opechenum,clochenum,witdat,witamo,wittraby,
				witintper,witintamo,witusenam,creusenam,sbintamo,nar,proamo,bracod,deptyp,joi,status,idno
				from temp_depositfdnew where idno='".$_GET['rowide']."' ";
				$result=mysqli_query($con,$sql);
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
					$sql="delete from temp_depositfdnew where accnum='".$rec[2]."' and cernum='".$rec[3]."' and 
						typoffd='".$rec[16]."' and bracod='".$rec[31]."'";
						$result=mysqli_query($con,$sql);
					//////////////////////Joint FD/////////////////////////////////////
					if($rec[33]==2)  //joi=2 
					{
						$sql="delete from temp_jointfd where accnum='".$rec[2]."' and cernum='".$rec[3]."' and 
						typoffd='".$rec[16]."' and bracod='".$rec[31]."'";
							$result=mysqli_query($con,$sql);
					}
					///////////////////////////////////////FDProvision///////////////////////////////
					$nar="new";
					$sql="delete from temp_fdprovision where accnum='".$rec[2]."' and cernum='".$rec[3]."' and 
						typoffd='".$rec[16]."' and bracod='".$rec[31]."' and intamo=0 and oldamo=0 and
						record='".$nar."'";
						$result=mysqli_query($con,$sql);
				}
					$y=1;
			}////////////////////End of FD If///////////////////////
			//////////////////////////////Pigmyagentposting////////////////////////////////////////////////////////
			if($_GET['tableide']==6) //6 is identity of Pigmyagentposting
			{
				$sql="delete from temp_pigmyagentposting where idno='".$_GET['rowide']."'";
				$result=mysqli_query($con,$sql);	
				$y=1;
			}
			/////////////////////End of Pigmyagentposting//////////////////////////////
			//////////////////////////////Pigmyaccountposting////////////////////////////////////////////////////////
			if($_GET['tableide']==7) //7 is identity of Pigmyaccountposting
			{
				$sql="delete from temp_pigmyaccountposting where idnum='".$_GET['rowide']."'";
				$result=mysqli_query($con,$sql);
				$y=1;	
			}
			/////////////////////End of pigmyaccountposting//////////////////////////////
			/////////////////////////////////////////Close pigmy////////////////////////////////////////////////
			if($_GET['tableide']==8) //8 is identity of Close pigmy
			{
				$sql="delete from temp_depositpigmynew where idno='".$_GET['rowide']."'";
				$result=mysqli_query($con,$sql); 
				$y=1;
			}
			/////////////////////End of Close pigmy//////////////////////////////
			///////////////////////////////////////// pigmy agent comm////////////////////////////////////////////////
			if($_GET['tableide']==9) //9 is identity of pigmy agent comm
			{
				$sql="delete from temp_pigmyagentcommision where idno='".$_GET['rowide']."'";
				$result=mysqli_query($con,$sql);
				$y=1;
			}				
			/////////////////////End of pigmy agent comm//////////////////////////////
			///////////////////////////////////////// NEW RD////////////////////////////////////////////////
			if($_GET['tableide']==10) //10 is identity of NEW RD
			{
				$sql="select typofrd,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,gurnam,nomnam,relwitcust,relwitgur
				,offer,matdat,intamo,intper,extintper,comper,witusenam,comamo,nar,misc,traby,bracod,cernum,instyp,insamo,
				matamo,vounum,creusenam,sta,wittraby,noofins,chenum,status
				from temp_depositrdnew where idno='".$_GET['rowide']."'";
				$result=mysqli_query($con,$sql); 
				$rows=mysqli_num_rows($result);				
				if($result && ($rows>0))
				{
					$rec=mysqli_fetch_array($result);
						$sql="delete from temp_depositrdnew where idno='".$_GET['rowide']."'";
						$result=mysqli_query($con,$sql);
				}
				///////////////////////////////////////rddeposit///////////////////////////////
					$record=1;
						$sql="delete from temp_rddeposit where accnum='".$rec[4]."' and cernum='".$rec[24]."' and 
						typofrd='".$rec[0]."' and bracod='".$rec[23]."' and record='".$record."'";
						$result=mysqli_query($con,$sql);
				$y=1;						
			}				
			/////////////////////End of NEW RD//////////////////////////////
			///////////////////////////////////////////RD rddeposit/////////////////////////////////////////////////////
			if($_GET['tableide']==11) //11 is identity of /RD rddeposit/
			{
				$record=1;
				//$sql="delete from temp_rddeposit where idnum='".$_GET['rowide']."' and record='".$record."'";
				$sql="delete from temp_rddeposit where idnum='".$_GET['rowide']."'";
				$result=mysqli_query($con,$sql);
				$y=1;				
			}
			//////////////////////End of RD rddeposit//////////////////////////////////////////////////////
			///////////////////////////////////////// RD agent comm////////////////////////////////////////////////
			if($_GET['tableide']==12) //12 is identity of RD agent comm
			{
				$sql="delete from temp_rdagentcommision where idno='".$_GET['rowide']."'";
				$result=mysqli_query($con,$sql);
				$y=1;
			}				
			/////////////////////End of RD agent comm//////////////////////////////
			/////////////////////////////////////////Installment Loan////////////////////////////////////////////////
			if($_GET['tableide']==13) //13 is identity of Installment Loan
			{
				$sql="delete from temp_instalment_loan_tran where idnum='".$_GET['rowide']."'";
				$result=mysqli_query($con,$sql);
				$y=1;
			}				
			/////////////////////End of Installment Loan//////////////////////////////
			/////////////////////////////////////////Non-Installment Loan////////////////////////////////////////////////
			if($_GET['tableide']==14) //14 is identity of Non-Installment Loan
			{
				$sql="delete from temp_noninstalment_loan_tran where idnum='".$_GET['rowide']."'";
				$result=mysqli_query($con,$sql);
				$y=1;
			}				
			/////////////////////End of Non-Installment Loan//////////////////////////////
			/////////////////////////////////////////Deposit Loan////////////////////////////////////////////////
			if($_GET['tableide']==15) //15 is identity of Deposit Loan
			{
				$sql="delete from temp_deposit_loan_tran where idnum='".$_GET['rowide']."'";
				$result=mysqli_query($con,$sql);
				$y=1;
			}				
			/////////////////////End of Deposit Loan//////////////////////////////	
			
			////////////////////////////////Updating a CASH OR CONTRA TABLE///////////////////////////////
			if($y==1)
			{
				$sql1="update casher_tran set sta=2 where ide='".$_GET['rowide']."' and hedtyp='".$_GET['heanam']."'";
				$result1=mysqli_query($con,$sql1);
				$sql2="update contra_tran set sta=2 where ide='".$_GET['rowide']."' and hedtyp='".$_GET['heanam']."'";
				$result2=mysqli_query($con,$sql2);
			}
			////////////////////////////////////////////////////////////////////////////////////////////////
			
		if($result)
			echo 1;
		else
		{
			$error=mysqli_error($con);
			echo $error; 
		}
 }