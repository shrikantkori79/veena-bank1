<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$chenum=0;
$debcre=0;
$traby=3;	
$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
values('".$_GET['trato']."','".$_GET['traaccnum']."','".$debcre."','".$_GET['facval']."',
'".$traby."','".$_GET['nar']."','".$_GET['dat']."','".$_GET['vounum']."','".$chenum."',
'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
$result=mysqli_query($con,$sql);
if($result)
{
	echo"Transfered";
}
else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
 
mysqli_close($con);

?>