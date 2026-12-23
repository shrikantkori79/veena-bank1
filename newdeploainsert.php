<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
 else
{
	if((!empty($_POST["loanum"])) )
  {
	$clodat="1986-01-01";
	if($_POST['typofdep']==1)
		$_POST['typofdep']="Term Deposite";
	else if($_POST['typofdep']==2)
		$_POST['typofdep']="Fixed Deposite";
	else if($_POST['typofdep']==3)
		$_POST['typofdep']="SB Deposite";
	else if($_POST['typofdep']==4)
		$_POST['typofdep']="pigmy Deposite";
	else if($_POST['typofdep']==5)
		$_POST['typofdep']="Recurring Deposite";
		
	$sql="insert into depositeloannew(loahea,typofloa,loanum,loadat,cusid,
	sur1,sur2,sur3,dirnam,posloa,sanloa,loaper,intper,panintper,clodat,bracod)
	values('".$_POST['typofdep']."','".$_POST['typofloa']."',
	'".$_POST['loanum']."','".$_POST['loadat']."','".$_POST['cusid']."',
	'".$_POST['sur1']."','".$_POST['sur2']."','".$_POST['sur3']."'
	,'".$_POST['dirnam']."','".$_POST['posloa']."','".$_POST['sanloa']."',
	'".$_POST['loaper']."','".$_POST['intper']."','".$_POST['panint']."',
	'".$clodat."','".$_SESSION['branchcode']."')";
	//echo $sql;

	$result=mysqli_query($con,$sql);
	if($result)
	{
		echo "<script> alert('Deposite Loan Created Successfully');</script>";
		echo "<script> window.location.href='newdeploa.php';</script>";
	}
	else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
  }
} 
?>