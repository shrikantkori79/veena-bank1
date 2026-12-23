<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$clodat="1986-01-01";
$sql="select agenum,agenameng from createrdagent where rddep='".$_GET['typofrddep']."' and 
bracod='".$_SESSION["branchcode"]."' and clodat='".$clodat."' order by agenum ";
$result=mysqli_query($con,$sql);

$sql1="select agenameng from createrdagent where rddep='".$_GET['typofrddep']."' and 
bracod='".$_SESSION["branchcode"]."' and clodat='".$clodat."' order by agenameng ";
$result1=mysqli_query($con,$sql1);

if($result)
{
	while($arr=mysqli_fetch_array($result))
	{
		$arr1=mysqli_fetch_array($result1);
		echo $arr[0];
		echo "||";
		echo $arr1[0];
		echo "||";
	}
}
 else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
} 
mysqli_close($con);
?>