<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$sql1="select sum(credit)  from rddeposit where tradat between '".$_GET['frodat']."'  and 
'".$_GET['todat']."' and typofrd='".$_GET['typofrddep']."' and agenum='".$_GET['agenum']."'
and bracod='".$_SESSION['branchcode']."' ";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{
	if($row1==1)
	{
		$array1 = mysqli_fetch_array($result1);
		if($array1[0]==null)
			echo "no";
		else
			echo $array1[0]; //12 Agent Collection
	}
}
 else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
} 
mysqli_close($con);
?>