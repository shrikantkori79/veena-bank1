<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if(!empty($_GET["shanam"]))
 {
	 $debcre=1;
	 $sql2="select sum(facval*numofsha) from sharetran where
	 bracod='".$_SESSION['branchcode']."' and shanum='".$_GET['shanum']."'
	 and shanam='".$_GET['shanam']."' and debcre='".$debcre."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
		$arr2=mysqli_fetch_array($result2);
	$rec=$arr2[0];
	
	$debcre=2;
	 $sql3="select sum(facval*numofsha) from sharetran where
	 bracod='".$_SESSION['branchcode']."' and shanum='".$_GET['shanum']."'
	 and shanam='".$_GET['shanam']."' and debcre='".$debcre."'";
	$result3=mysqli_query($con,$sql3);
	if($result3)
		$arr3=mysqli_fetch_array($result3);
		$bal=$rec-$arr3[0];
	 
	$shafro=0;
	$shato=0;
	$entfee=0;
	$sercha=0;
	$mis=0;
	$x=0;
	$y=0;
	
	if(empty($_GET['chenum']))
	$chenum=0;
	else
	$chenum=$_GET['chenum'];
	
	if(empty($_GET['trato']))
	$trato=0;
	else
	$trato=$_GET['trato'];
	
	if(empty($_GET['traaccnum']))
	$traaccnum=0;
	else
	$traaccnum=$_GET['traaccnum'];

$nar="Close";

 if($_GET['tra']==3)
{
	$credit=0;
	$traby=3;
	$chenum1=0;
	////////////////////////////////////Passing Officer///////////////////////////////////////
	if($_SESSION["allpasoffper"]==1)
	{
		/* $sql1="insert into temp_sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_GET['trato']."','".$_GET['traaccnum']."','".$bal."','".$credit."',
		'".$traby."','".$nar."','".$_GET['dat']."','".$_GET['vounum']."','".$chenum1."',
		'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
		$result1=mysqli_query($con,$sql1); */
	}
	else
	{
		$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_GET['trato']."','".$_GET['traaccnum']."','".$bal."','".$credit."',
		'".$traby."','".$nar."','".$_GET['dat']."','".$_GET['vounum']."','".$chenum1."',
		'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
		$result1=mysqli_query($con,$sql1);
	}
		if($result1)
			echo "Transfer";
		else
		{
			$error=mysqli_error($con);
			echo $error;
		}
		echo "||";
}

	$numofsha=1;
////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{
	$close=1;
	$sql="insert into temp_sharetran(dat,shanam,shanum,debcre,traby,chenum,trato,traaccnum,
	facval,numofsha,entfee,sercha,mis,nar,vounum,creusenam,shafro,shato,bracod,close,cusnam)
	values('".$_GET['dat']."','".$_GET['shanam']."','".$_GET['shanum']."','".$debcre."',
	'".$_GET['tra']."','".$chenum."','".$trato."','".$traaccnum."',
	'".$bal."','".$numofsha."','".$entfee."','".$sercha."','".$mis."','".$nar."',
	'".$_GET['vounum']."','".$_SESSION["username"]."','".$shafro."','".$shato."',
	'".$_SESSION["branchcode"]."','".$close."','".$_GET['cusnam']."')";
	$result=mysqli_query($con,$sql);
	if($result)
	{
		$x=1;
		$y=1;
	}
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idnum) from temp_sharetran where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////
}
else
{	
	$passta=3;
	$sql="insert into sharetran(dat,shanam,shanum,debcre,traby,chenum,trato,traaccnum,
	facval,numofsha,entfee,sercha,mis,nar,vounum,creusenam,shafro,shato,bracod)
	values('".$_GET['dat']."','".$_GET['shanam']."','".$_GET['shanum']."','".$debcre."',
	'".$_GET['tra']."','".$chenum."','".$trato."','".$traaccnum."',
	'".$bal."','".$numofsha."','".$entfee."','".$sercha."','".$mis."','".$nar."',
	'".$_GET['vounum']."','".$_SESSION["username"]."','".$shafro."','".$shato."',
	'".$_SESSION["branchcode"]."')";
	$result=mysqli_query($con,$sql);
	if($result)
	$x=1;

	$sql3="update newshare set clodat='".$_GET['dat']."' where bracod='".$_SESSION['branchcode']."' 
	and shanum='".$_GET['shanum']."' and selsha='".$_GET['shanam']."'";
	$result3=mysqli_query($con,$sql3);
	if($result3)
	$y=1;
}

///////////Inserting into Casher Table//////////////////////////////////
	$amo=$bal;
	if($_GET['tra']==1)	//Cash
	{
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_GET['dat']."',1,'".$_GET['shanam']."',0,'".$_GET['shanum']."','0','".$debcre."',
		'".$entfee."','".$sercha."','".$mis."','".$amo."',0,0,0,0,0,'".$_GET['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_GET['cusnam']."','".$nar."'
		,'".$ide."','".$passta."',2)";
		$result1=mysqli_query($con,$sql1);
	}
	else   ///////////Inserting into Contra Table//////////////////////////////////
	{
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
			('".$_GET['dat']."',1,'".$_GET['shanam']."',0,'".$_GET['shanum']."','0','".$debcre."',
		'".$entfee."','".$sercha."','".$mis."','".$amo."',0,0,0,0,0,'".$_GET['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_GET['cusnam']."','".$nar."'
			,'".$trato."','".$traaccnum."','".$_GET['tra']."','".$chenum."'
			,'".$ide."','".$passta."',2)";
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
		$sql11="select heanameng,heanamkan from masterhead where idno='1'";
		$result11=mysqli_query($con,$sql11);
		$res11=mysqli_fetch_array($result11);
		echo "||";
		echo $res11[0];

	}
}
?>