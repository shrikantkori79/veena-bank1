<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

////////////////////////////////////Fixed DEPOSIT ACCOUNT////////////////////////////
$ide="Member Deposit";
//Fetching Head Name
$sql11="select heanameng,heanamkan from masterhead where idno='2'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);
$head=$res11[0];
$headkan=$res11[1];

// Step 1: Get all FD types for the branch
$sql1="select typoffd from depositfdnew where bracod='".$_GET['bracod']."' group by typoffd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{  
		$fdeng=$r1[0];
		
		// Step 2: Fetch Kannada name of FD type
		$sql4="select fixdepnamkan from masterfd where fixdepnameng='".$r1[0]."' ";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4==1)
		{
			$r4=mysqli_fetch_array($result4);
			$fdkan=$r4[0];
		}
		else if($row4==0)
			$fdkan=0;
		
		// Step 3: Select FD records matching criteria
		// Conditions:
		// - Branch code matches
		// - FD type matches
		// - Withdrawal date is either '1986-01-01' (not yet withdrawn) OR withdrawal date is after report date
		// - Cash/opening date is on or before report date
		$witdat="1986-01-01";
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
			// Step 4 & 5: Loop through each FD record and calculate provision
			while($r=mysqli_fetch_array($result))
			{
				$proamo=0;
				$proamo=$r[30];  // Initial provision amount from depositfdnew
				
				// Step 5: Query FD Provision table for dynamic provision calculation
				// Get all provision records for this specific FD account
				// Where provision date is on/before report date
				$sql1="select typoffd,accnum,cernum,prodat,proamo,intamo,oldamo,idnum,creusenam,bracod from fdprovision where 
				accnum='".$r[2]."' and cernum='".$r[3]."' and typoffd='".$r[16]."'
				and bracod='".$r[31]."' and prodat<='".$_GET['dat']."'";
				$result1=mysqli_query($con,$sql1);
				$row=mysqli_num_rows($result1);
				
				if($row>0)
				{
					$interest=0;
					// Step 6: Calculate total provision amount
					// Formula: FD Balance = Sum of (proamo + intamo)
					while($r1=mysqli_fetch_array($result1))
					{
						$interest=$interest+$r1[5];  // $r1[5] = intamo (interest amount)
						$provdate=$r1[3];
					}
				}
				
				// Accumulate provision amount for all transactions
				$proamt=$proamt+($proamo+$interest);	
				$pro=($proamo+$interest);
			}
		}	
		
		// Step 7: Final FD Balance
		$fdob=$proamt;
		
		// Step 8: Insert into balance sheet
		$sql55="insert into balancesheet(head,heanameng,heanamkan,ob,identity,heakan) 
		values('".$head."','".$fdeng."','".$fdkan."','".$fdob."','".$ide."','".$headkan."')";
		$result55=mysqli_query($con,$sql55);
		if($result55)
			$x=1;	
		else
		{
			$error=mysqli_error($con);
			echo "Error: ".$error;
		}
	}
	
	if($x==0)
	{
		$error=mysqli_error($con);
		echo "Error: ".$error;
	}
}

mysqli_close($con);
?>
