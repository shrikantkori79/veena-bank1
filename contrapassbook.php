<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
////////////////////////////////1.SHARE////////////////////////////////////////////////////////
$x=0;
if($_GET['share']==1)
{
	$sql1="SELECT `dat`, `voutyp`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`, `entfee`, `sercha`, `misc`,
	`amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`, `creusenam`, `cusnam`, `nar`, `idno`,
	`sbtyp`, `sbaccnum`, `traby`, `chenum`	
	FROM `contra_tran` WHERE bracod='".$_SESSION['branchcode']."' and dat='".$_GET['dat']."' and heanam=1 order by dat,idno";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);	
	if($result1 && $row1>0)
	{
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$rec[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}  
}
///////////////////////////////////end/////////////////////////////
////////////////////////////////2.SB////////////////////////////////////////////////////////
if($_GET['deposit']==1)
{
	$sql1="SELECT `dat`, `voutyp`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`, `entfee`, `sercha`, `misc`,
	`amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`, `creusenam`, `cusnam`, `nar`, `idno`,
	`sbtyp`, `sbaccnum`, `traby`, `chenum`
	FROM `contra_tran` WHERE bracod='".$_SESSION['branchcode']."' and dat='".$_GET['dat']."' and heanam=2 order by dat,idno";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);	
	if($result1 && $row1>0)
	{
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$rec[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}  
}
///////////////////////////////////end/////////////////////////////
////////////////////////////////3.LOAN////////////////////////////////////////////////////////
if($_GET['loan']==1)
{
	$sql1="SELECT `dat`, `voutyp`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`, `entfee`, `sercha`, `misc`,
	`amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`, `creusenam`, `cusnam`, `nar`, `idno`,
	`sbtyp`, `sbaccnum`, `traby`, `chenum`
	FROM `contra_tran` WHERE bracod='".$_SESSION['branchcode']."' and dat='".$_GET['dat']."' and heanam=3 order by dat,idno";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);	
	if($result1 && $row1>0)
	{
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$rec[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}  
}
///////////////////////////////////end/////////////////////////////
////////////////////////////////4.Other////////////////////////////////////////////////////////
if($_GET['other']==1)
{
	$sql1="SELECT `dat`, `voutyp`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`, `entfee`, `sercha`, `misc`,
	`amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`, `creusenam`, `cusnam`, `nar`, `idno`,
	`sbtyp`, `sbaccnum`, `traby`, `chenum`
	FROM `contra_tran` WHERE bracod='".$_SESSION['branchcode']."' and dat='".$_GET['dat']."' and heanam=4 order by dat,idno";
	$result1=mysqli_query($con,$sql1);
	$fie=mysqli_num_fields($result1);
	$row1=mysqli_num_rows($result1);	
	if($result1 && $row1>0)
	{
			while($r1=mysqli_fetch_array($result1))
			{
				for($j=0;$j<$fie;$j++)
				{
					$rec[$x][$j]= $r1[$j];	
				}
				$x=$x+1;
			}
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}  
}
///////////////////////////////////end/////////////////////////////
if($x>0)
	echo json_encode($rec);
else
	echo 1;	//No records
mysqli_close($con);
?>
