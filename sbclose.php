<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
else
{
	if(!empty($_GET["sbdep"]))
	{
$credit=0;
$x=0;
$y=0;


	$nar="close";
if (empty($_GET['chenum']))
	$chenum=0;
else
	$chenum=$_GET['chenum'];

////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{
	$close=1;
	$sql="insert into temp_sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,
	chenum,creusenam,bracod,close) values('".$_GET['sbdep']."','".$_GET['accnum']."',
	'".$_GET['oldbal']."','".$credit."','".$_GET['tra']."','".$nar."',
	'".$_GET['dat']."','".$_GET['vounum']."','".$chenum."','".$_SESSION['username']."',
	'".$_SESSION['branchcode']."','".$close."')";
	$result=mysqli_query($con,$sql);
	if($result)
	{
		$x=1;
		$y=1;
	}
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idnum) from temp_sbtra where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////
}
else
{
	$passta=3;
	$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,
	chenum,creusenam,bracod) values('".$_GET['sbdep']."','".$_GET['accnum']."',
	'".$_GET['oldbal']."','".$credit."','".$_GET['tra']."','".$nar."',
	'".$_GET['dat']."','".$_GET['vounum']."','".$chenum."','".$_SESSION['username']."',
	'".$_SESSION['branchcode']."')";
	$result=mysqli_query($con,$sql);
	if($result)
	$x=1;

	$sql3="update depositsbnew set clodat='".$_GET['dat']."' where bracod='".$_SESSION['branchcode']."' 
	and accnum='".$_GET['accnum']."' and typofsb='".$_GET['sbdep']."'";
	$result3=mysqli_query($con,$sql3);
	if($result3)
	$y=1;
}
///////////Inserting into Casher Table//////////////////////////////////
	$amo=$_GET['oldbal'];
	if($_GET['tra']==1)	//Cash
	{
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_GET['dat']."',2,'".$_GET['sbdep']."',0,'".$_GET['accnum']."','0',2,
		0,0,0,'".$amo."',0,0,0,0,0,'".$_GET['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_GET['cusnam']."','".$nar."'
		,'".$ide."','".$passta."',3)";
		$result1=mysqli_query($con,$sql1);
	}
	else   ///////////Inserting into Contra Table//////////////////////////////////
	{
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
			('".$_GET['dat']."',2,'".$_GET['sbdep']."',0,'".$_GET['accnum']."','0',2,
			0,0,0,'".$amo."',0,0,0,0,0,'".$_GET['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_GET['cusnam']."','".$nar."'
			,0,0,'".$_GET['tra']."','".$chenum."','".$ide."','".$passta."',3)";
			$result1=mysqli_query($con,$sql1);
	}
	
if($x==1 && $y==1)
echo"Closed";
else
{
	$error=mysqli_error($con);
	echo $error;
}
echo "||";

if($_SESSION["allvoupri"]==1)
			echo 1;
		else
			echo 0;
		
		//Fetching Head Name
		$sql11="select heanameng,heanamkan from masterhead where idno='2'";
		$result11=mysqli_query($con,$sql11);
		$res11=mysqli_fetch_array($result11);
		echo "||";
		echo $res11[0];
	}
}	
?>