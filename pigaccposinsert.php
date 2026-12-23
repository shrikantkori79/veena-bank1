<?php
include 'session.php';
 include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	$chenum=0;
		if($_GET['chenum'])
			$chenum=$_GET['chenum'];
		
	$ide=0;
	$passta=3;
			
	 $arr=json_decode($_GET['array']);
	 $totvou=0;
	 if(is_array($arr))
	{
		foreach($arr as $row)
		{
			$a1=$row[0]; //accnum
			//$a2=$row[1];  // accnam
			$a3=$row[2]; //creamo
			
			$debit=0;
			/* if($_SESSION["allpasoffper"]==1)
			{
				if($a1>0)
				{
					$sql1="insert into temp_pigmyaccountposting(agenum,accnum,typofpig,credit,vounum,traby,creusenam,tradat,
					debit,bracod,chenum,cusnam)
					values('".$_GET['agenum']."','".$a1."','".$_GET['typofpig']."','".$a3."','".$_GET['vounum']."',
					'".$_GET['traby']."','".$_SESSION["username"]."','".$_GET['accposdat']."','".$debit."',
					'".$_SESSION["branchcode"]."','".$chenum."','".$_GET['cusnam']."')";
					$result1=mysqli_query($con,$sql1); 
					///////////////////Selecting a max idno of passing officer table//////////////////////////
					$sql2="select max(idnum) from temp_pigmyaccountposting where bracod='".$_SESSION['branchcode']."'";
					$result2=mysqli_query($con,$sql2);
					$rec=mysqli_fetch_array($result2);
					if($rec[0]!=null)
						$ide=$rec[0];
					////////////////////////////////////////////////////////////////////////////////////////////
				} 
			}
			else
			{*/
				if($a1>0)
				{
					$sql1="insert into pigmyaccountposting(agenum,accnum,typofpig,credit,vounum,traby,creusenam,tradat,
					debit,bracod,chenum)
					values('".$_GET['agenum']."','".$a1."','".$_GET['typofpig']."','".$a3."','".$_GET['vounum']."',
					'".$_GET['traby']."','".$_SESSION["username"]."','".$_GET['accposdat']."','".$debit."',
					'".$_SESSION["branchcode"]."','".$chenum."')";
					$result1=mysqli_query($con,$sql1); 
					$totvou=$totvou+$a3;
				}
        }
	
///////////Inserting into Casher Table//////////////////////////////////
	$amo=$totvou;
	$nar=0;
	if($_GET['traby']==1)	//Cash
	{
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_GET['accposdat']."',2,'".$_GET['typofpig']."','".$_GET['agenum']."',0,0,1,
		0,0,0,'".$amo."',0,0,0,0,0,'".$_GET['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_GET['cusnam']."','".$nar."'
		,'".$ide."','".$passta."',3)";
		$result1=mysqli_query($con,$sql1);
	}
	else	///////////Inserting into Contra Table//////////////////////////////////
	{
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`sbtyp`, `sbaccnum`,`traby`,`chenum`,`voutyp`) VALUES
			('".$_GET['accposdat']."',2,'".$_GET['typofpig']."','".$_GET['agenum']."',0,0,1,0,0,0,'".$amo."',0,0,0,0,0,'".$_GET['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_GET['cusnam']."','".$nar."','".$ide."','".$passta."',0,0,
			'".$_GET['traby']."','".$chenum."',3)";
			$result1=mysqli_query($con,$sql1);
	}
////////////////////////////////////////////////////////////////////////////////	
		
		$sql11="select heanameng,heanamkan from masterhead where idno='2'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);
		
	if($result1)
	{			
	echo"Inserted";
	echo "||";
	echo $_SESSION["allvoupri"];
	echo "||";
	echo $res11[0];
	
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}
		
	}
 } 