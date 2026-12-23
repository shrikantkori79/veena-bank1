<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$sql10="select accnamkan from createotheraccount where 
bracod='".$_GET['bracod']."' and selsubnameng='".$_GET['subheanam']."' and
selheanameng='".$_GET['heanam']."' and accnameng='".$_GET['accnameng']."'";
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