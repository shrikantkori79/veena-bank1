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
	$sql2="select * from sbdayintreport where bracod='".$_SESSION["branchcode"]."'";
	$result2=mysqli_query($con,$sql2); 
	$intamo=0;
	while($arr=mysqli_fetch_array($result2))
	{
			$intamo=$intamo+$arr['intamo'];
			$traby=2; //in interest updation traby is contra
			$nar="SB Interest Upto:".$_GET['updat'];
			$debit=0;
			$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
			values('".$_GET['typofsb']."','".$arr['accnum']."','".$debit."','".$arr['intamo']."','".$traby."','".$nar."',
			'".$_GET['updat']."',0,0,'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
			$result=mysqli_query($con,$sql); 
			if($result)			
			$y=1;
	}
	$x=0;
	$sql1="insert into sbinterest(typofsb,dat,amo,bracod)
			values('".$_GET['typofsb']."','".$_GET['updat']."','".$intamo."','".$_SESSION["branchcode"]."')";
	$result1=mysqli_query($con,$sql1); 
	if($result1)			
		$x=1;
		
	if(($y==1) && ($x==1))
	{
		echo "Inserted";
		$sql="delete from sbdayintreport where bracod='".$_SESSION['branchcode']."'";
		$result=mysqli_query($con,$sql);
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}
} 
?>
