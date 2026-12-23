<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}

else
 {
if((!empty($_POST["rddep"])) && ($_POST['sta']==1))
 {
	 if(!empty($_POST['sbdep']))
		$sbdep=$_POST['sbdep'];
	else
		$sbdep=0;
	
	if(!empty($_POST['sbaccnum']))
		$sbaccnum=$_POST['sbaccnum'];
	else
		$sbaccnum=0;
	 
	 $clodat="1986-01-01";
$sql="insert into createrdagent(rddep,agenum,agenameng,agenamkan,agejoidat,agemobnum,agequa,agecom,
clodat,bracod,sbname,sbaccnum)
values('".$_POST['rddep']."','".$_POST['agenum']."','".$_POST['agenameng']."','".$_POST['agenamkan']."',
'".$_POST['agejoidat']."','".$_POST['agemobnum']."','".$_POST['agequa']."',
'".$_POST['agecom']."','".$clodat."','".$_SESSION["branchcode"]."','".$sbdep."',
'".$sbaccnum."')";

$result=mysqli_query($con,$sql);
if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	echo "<script> window.location.href='recdepmas.php'</script>";
}
else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
   }
   else
	  echo "<script> window.location.href='recdepmas.php'</script>"; 
 
 }
 
?>