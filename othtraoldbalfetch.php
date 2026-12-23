<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select cre,deb from otherstransaction where heanameng='".$_GET['heanameng']."' and 
accnameng='".$_GET['accnameng']."' and subnameng='".$_GET['subnameng']."' and 
 bracod='".$_SESSION['branchcode']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	$cre=0;
	$deb=0;
	$oldbal=0;
	while($array = mysqli_fetch_array($result))
	{
		$cre=$cre+$array[0];
		$deb=$deb+$array[1];
	}
	$oldbal=$cre-$deb;
	echo $oldbal;
}
else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
} 
mysqli_close($con);
?>