<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql1="select max(loanum) from noninstallmentloan where typofloa='".$_GET['loano']."' 
and bracod='".$_SESSION['branchcode']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_fetch_array($result1);
if($row1[0]==null)
echo 1;
else
echo $row1[0]+1;
mysqli_close($con);
?>