<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
 if((!empty($_POST["pigdepeng"])) && ($_POST["sta"]==1))
 {
$sql="insert into masterpigmy(pigdepeng,pigdepkan,matday,interest,dedbefday,dedint,
mis,loaper,loaint,panint,bracod)
values('".$_POST['pigdepeng']."','".$_POST['pigdepkan']."','".$_POST['matday']."','".$_POST['interest']."',
'".$_POST['dedbefday']."','".$_POST['dedint']."','".$_POST['mis']."','".$_POST['loaper']."','".$_POST['loaint']."'
,'".$_POST['panint']."','".$_SESSION["branchcode"]."')";

$result=mysqli_query($con,$sql);
if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	echo "<script> window.location.href='pigdepmas.php'</script>";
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