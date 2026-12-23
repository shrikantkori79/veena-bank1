<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select credit,debit from pigmyaccountposting where typofpig='".$_GET['typofpig']."' 
and accnum='".$_GET['accnum']."'  and  bracod='".$_SESSION['branchcode']."' and 
agenum='".$_GET['agenum']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	$cre=0;
	$dep=0;
	$balamo=0;
	while($array = mysqli_fetch_array($result))
	{
		$cre=$cre+$array[0];
		$dep=$dep+$array[1];
	}
	$balamo=$cre-$dep;
	echo $balamo;
}
else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>