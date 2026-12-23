<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="update masterdirector set enddat='".$_GET['clodat']."' where 
bracod='".$_SESSION['branchcode']."' and dirnameng='".$_GET['dirnam']."'";
$result=mysqli_query($con,$sql);
//$tn1=array(array($fie));	
if($result)
	echo "closed";
else
	echo "no";	
mysqli_close($con);
?>