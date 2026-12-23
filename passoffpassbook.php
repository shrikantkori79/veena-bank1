<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
////////////////////////////////1.SHARE////////////////////////////////////////////////////////
if($_GET['share']==1)
{
	$sql1="select dat,shanam,shanum,debcre,traby,chenum,trato,traaccnum,
	facval,numofsha,entfee,sercha,mis,nar,idnum,vounum,creusenam,shafro,shato,bracod,cusnam 
	from temp_sharetran where bracod='".$_SESSION['branchcode']."' and dat='".$_GET['dat']."' order by dat,idnum";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$sha=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
			$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$sha[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$sha1=json_encode($sha);   //0.share
			echo $sha1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}  
}
else 
{
	echo "no share";
	echo "||";
}
///////////////////////////////////end/////////////////////////////
/////////////////////////////////////2.Deposite//////////////////////////////////////////////////
if($_GET['deposit']==1)
{
	//////////////////////////SB////////////////////////////////////////////////////////////////////////
	$sql1="select typofsb,accnum,debit,credit,traby,nar,dat,idnum,vounum,
	chenum,creusenam,bracod,traaccnum,traheanam,cusnam 
	from temp_sbtra where bracod='".$_SESSION['branchcode']."' and dat='".$_GET['dat']."'  order by dat,idnum";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$sb=array(array($fie));	
	if($result1)
	{	
			$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				//if($r1[4]==1 || $r1[4]==2) //only taking traby is cash or contra
				//{
					for($j=0;$j<$fie;$j++)
					{
						$sb[$x][$j]= $r1[$j];	
					}
					$x=$x+1;
				//}
			}
			if($x>0)
			{
				$sb1=json_encode($sb); //1.sb
				echo $sb1;
			}
			else
				echo "no";
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}
///////////////////////////////////end/////////////////////////////	
//////////////////////////////////TD/////////////////////////////////////////////////////////////////////
	$sql1="select casdat,intdat,accnum,cernum,cusid,gurnam,relwitgur,nomnam,
	relwitnom,traby,offer,extintper,depamo,matdat,intper,matamo,misamo,typofterm,witdat,
	witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,opechenum,
	clochenum,clovounum,opevounum,joi,status,idno,cusnam,trato,traaccnum
	from temp_deposittermnew where bracod='".$_SESSION['branchcode']."' and casdat='".$_GET['dat']."' order by casdat";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //2.term
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 	
	///////////////////////////////////end/////////////////////////////
	//////////////////////////////////MIS/////////////////////////////////////////////////////////////////////
	$record="new";
	$sql1="select typofterm,casdat,accnum,cernum,stadat,enddat,traby,trato,traamo,idno,traaccnum,nar,bracod,chenum,
	vounum,record,creusenam,cusnam
	from temp_mistransaction where bracod='".$_SESSION['branchcode']."' and record<>'".$record."' and
	casdat='".$_GET['dat']."' order by casdat,idno";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //3.MIS
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 
	///////////////////////////////////end/////////////////////////////
//////////////////////////////////FD/////////////////////////////////////////////////////////////////////
	$sql1="select casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,
	traby,offer,extintper,depamo,matdat,intper,matamo,typoffd,opevounum,clovounum,opechenum,
	clochenum,witdat,witamo,wittraby,witintper,witintamo,witusenam,creusenam,sbintamo,nar,proamo,bracod,deptyp,joi,
	status,idno,cusnam,trato,traaccnum
	from temp_depositfdnew where bracod='".$_SESSION['branchcode']."' and casdat='".$_GET['dat']."' order by casdat";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //4.FD
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}
///////////////////////////////////end/////////////////////////////	
//////////////////////////////////pigmyagentposting/////////////////////////////////////////////////////////////////////
	$sql1="select agenum,tradat,debit,credit,nar,traby,chenum,vounum,creusenam,typofpig,bracod,idno,cusnam
	from temp_pigmyagentposting where bracod='".$_SESSION['branchcode']."' and tradat='".$_GET['dat']."' order by tradat,idno";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //5.Pigmyagentposting
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 
///////////////////////////////////end/////////////////////////////	
	//////////////////////////////////pigmyaccountposting/////////////////////////////////////////////////////////////////////
	$sql1="select agenum,accnum,typofpig,credit,vounum,traby,creusenam,tradat,debit,idnum,bracod,chenum,cusnam 
	from temp_pigmyaccountposting where bracod='".$_SESSION['branchcode']."' and tradat='".$_GET['dat']."' order by tradat,idnum";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //6.pigmyaccountposting
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 	
	///////////////////////////////////end/////////////////////////////
	//////////////////////////////////depositpigmynew/////////////////////////////////////////////////////////////////////
	$sql1="select typofpig,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,
		gurnam,relwitgur,nomnam,relwitcus,offer,matdat,intamo,comper,comamo,misc,intper,extintper,
		witusenam,vounum,nar,traby,bracod,creusenam,chenum,trato,traaccnum,cusnam,idno
	from temp_depositpigmynew where bracod='".$_SESSION['branchcode']."' and clodat='".$_GET['dat']."' order by clodat";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //7.depositpigmynew
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 	
	///////////////////////////////////end/////////////////////////////
	//////////////////////////////////pigmyagentcommision/////////////////////////////////////////////////////////////////////
	$sql1="select agenum,tradat,nar,traby,vounum,creusenam,frodat,todat,colamo,
	comamo,colper,typofpig,bracod,idno,chenum,trato,traaccnum,cusnam from temp_pigmyagentcommision 
	where bracod='".$_SESSION['branchcode']."' and tradat='".$_GET['dat']."' order by tradat,idno";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //8.pigmyagentcommision
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 	
	///////////////////////////////////end/////////////////////////////
	//////////////////////////////////New RD/////////////////////////////////////////////////////////////////////
	$sql1="select typofrd,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,
	gurnam,nomnam,relwitcust,relwitgur,offer,matdat,intamo,intper,extintper,comper,
	witusenam,comamo,nar,misc,traby,bracod,cernum,instyp,insamo,matamo,vounum,creusenam,
	sta,wittraby,noofins,chenum,status,idno,cusnam,trato,traaccnum from temp_depositrdnew where bracod='".$_SESSION['branchcode']."' 
	and depdat='".$_GET['dat']."' order by depdat";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //9.depositrdnew
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 	
	///////////////////////////////////end/////////////////////////////
	//////////////////////////////////RD deposit/////////////////////////////////////////////////////////////////////
	$record=0;
	$sql1="select typofrd,accnum,cernum,tradat,idnum,credit,enddat,nar,vounum,creusenam,agenum,bracod,traby,chenum,record,
	cusnam
	from temp_rddeposit where bracod='".$_SESSION['branchcode']."' and record='".$record."' and tradat='".$_GET['dat']."' 
	order by tradat,idnum";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //10.RD deposit
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 
	///////////////////////////////////end/////////////////////////////
	//////////////////////////////////rdagentcommision/////////////////////////////////////////////////////////////////////
	$sql1="select agenum,tradat,nar,traby,vounum,creusenam,frodat,todat,colamo,comamo,colper,typofrd,bracod,idno,chenum,trato,
	traaccnum,cusnam from temp_rdagentcommision where bracod='".$_SESSION['branchcode']."' and tradat='".$_GET['dat']."'
	order by tradat,idno";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //11.rdagentcommision
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 	
	///////////////////////////////////end/////////////////////////////
}//end of If Deposit(2)
else 
{
	echo "no deposit";
	echo "||";
	echo "no deposit";
	echo "||";
	echo "no deposit";
	echo "||";
	echo "no deposit";
	echo "||";
	echo "no deposit";
	echo "||";
	echo "no deposit";
	echo "||";
	echo "no deposit";
	echo "||";
	echo "no deposit";
	echo "||";
	echo "no deposit";
	echo "||";
	echo "no deposit";
	echo "||";
	echo "no deposit";
	echo "||";
}
	
////////////////////////////////3.LOAN////////////////////////////////////////////////////////
if($_GET['loan']==1)
{
	//////////////////////////////////Installment Loan/////////////////////////////////////////////////////////////////////
	$sql1="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar
	,creusenam,chenum,traby,idnum,bracod,vounum,trato,traaccnum,cusnam from temp_instalment_loan_tran
	where bracod='".$_SESSION['branchcode']."' and casdat='".$_GET['dat']."' order by casdat,idnum";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //12.Installment Loan
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 	
	///////////////////////////////////end/////////////////////////////
	//////////////////////////////////Non-Installment Loan/////////////////////////////////////////////////////////////////////
	$sql1="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,panintper
	,nar,creusenam,chenum,traby,idnum,bracod,intper,vounum,trato,traaccnum,cusnam from temp_noninstalment_loan_tran 
	where bracod='".$_SESSION['branchcode']."' and casdat='".$_GET['dat']."' order by casdat,idnum";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //13.Non-Installment Loan
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 	
	///////////////////////////////////end/////////////////////////////
	//////////////////////////////////Deposit Loan/////////////////////////////////////////////////////////////////////
	$sql1="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,
	nar,creusenam,chenum,traby,idnum,bracod,vounum,trato,traaccnum,cusnam from temp_deposit_loan_tran where 
	bracod='".$_SESSION['branchcode']."' and casdat='".$_GET['dat']."' order by casdat,idnum";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);
	$td=array(array($fie));	
	if($result1)
	{	
		if($row1==0)
			echo "no";
		else
		{
		$x=0;
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$td[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
			$td1=json_encode($td); //14.Deposit Loan
			echo $td1;
		}
		echo "||";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 	
	///////////////////////////////////end/////////////////////////////
}//end of If LOAN(3)
else 
{
	echo "no loan";
	echo "||";
}
mysqli_close($con);
?>
