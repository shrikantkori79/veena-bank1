<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

//Fetching Customer Name accourding to typing
$sql="select cusid from customer where cusnamkan='".$_GET['intnam']."' and 
bracod='".$_GET["bracod"]."'";
echo $sql;
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row>0)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0];
	}
}
mysqli_close($con);
?>