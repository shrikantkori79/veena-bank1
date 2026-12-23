<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql="select `share`,`sb`,`rd`,`pigmy`,`fd`,`td` from customerblocklist where 
cusid='".$_GET['cusid']."' and bracod='".$_SESSION['branchcode']."'";
$result=mysqli_query($con,$sql);
if($result)
{
	$row = mysqli_fetch_array($result);
	$nooffield=mysqli_num_fields($result);
	for($i=0;$i<$nooffield;$i++)
	{
		$data[$i]=$row[$i];
	}
	echo json_encode($data);
}
 else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>