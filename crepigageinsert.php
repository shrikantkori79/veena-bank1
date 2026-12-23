<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	 if((!empty($_POST["pigdep"])) && ($_POST["sta"]==1))
{
	
	if(!empty($_POST['agenamkan']))
		$agenamkan=$_POST['agenamkan'];
	else
		$agenamkan=0;
	
	if(!empty($_POST['sbdep']))
		$sbdep=$_POST['sbdep'];
	else
		$sbdep=0;
	
	if(!empty($_POST['sbaccnum']))
		$sbaccnum=$_POST['sbaccnum'];
	else
		$sbaccnum=0;
	
	$clodat="1986-01-01";
	
  $sql="insert into createpigmyagent(pigdep,agenum,agenameng,agenamkan,agejoidat,
 agemobnum,agequa,agecom,dedcom,bracod,clodat,sbname,sbaccnum)
values('".$_POST['pigdep']."','".$_POST['agenum']."','".$_POST['agenameng']."',
'".$agenamkan."','".$_POST['agejoidat']."','".$_POST['agemobnum']."',
'".$_POST['agequa']."','".$_POST['agecom']."','".$_POST['dedcom']."',
'".$_SESSION["branchcode"]."','".$clodat."','".$sbdep."','".$sbaccnum."')";

$result=mysqli_query($con,$sql);
if($result)
{ 
	echo"<script>alert('Pigmy Agent Created Successfully')</script>";
	echo "<script> window.location.href='pigdepmas.php';</script>";
}
 else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
}
else
echo "<script> window.location.href='pigdepmas.php'</script>";	 
 }
?>