<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$sql10="select incexpsubnamkan from incomeexpensesubhead where  incexpsubnameng='".$_GET['subheadnam']."'";
$result10=mysqli_query($con,$sql10);
if($result10)
{
		$array10 = mysqli_fetch_array($result10);
		echo $array10[0]; //kan 
		echo "||";
}	
 else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>