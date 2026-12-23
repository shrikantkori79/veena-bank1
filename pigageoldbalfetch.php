<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select credit,debit from pigmyagentposting where typofpig='".$_GET['typofpig']."' and 
agenum='".$_GET['agenum']."'  and  bracod='".$_SESSION['branchcode']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	$cre=0;
	$dep=0;
	$oldbal=0;
	while($array = mysqli_fetch_array($result))
	{
		$cre=$cre+$array[0];
		$dep=$dep+$array[1];
	}
	$oldbal=$cre-$dep;
	echo $oldbal;
}
else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
} 
mysqli_close($con);
?>