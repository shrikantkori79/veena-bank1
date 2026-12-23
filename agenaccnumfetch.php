<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$noofrow=0;
$sql="select agenum from createpigmyagent where pigdep='".$_GET['pigdeptyp']."' and 
bracod='".$_SESSION["branchcode"]."' order by agenum";
$result=mysqli_query($con,$sql);
if($result)
{
	$noofrow=mysqli_num_rows($result);
	echo $noofrow;
	echo "||";
	while($rec1=mysqli_fetch_array($result))
	{
		echo $rec1[0];
		echo "||";
	}
	$sqlq="select agenameng from createpigmyagent where pigdep='".$_GET['pigdeptyp']."' and 
bracod='".$_SESSION["branchcode"]."' order by agenameng";
$resultq=mysqli_query($con,$sqlq);
while($rec2=mysqli_fetch_array($resultq))
	{
		echo $rec2[0];
		echo "||";
	}
	
}

$sql2="select matday,interest from masterpigmy where pigdepeng='".$_GET['pigdeptyp']."'";
$result2=mysqli_query($con,$sql2);
$row2=mysqli_num_rows($result2);
if($result2)
{
	if($row2==1)
	{
		$arr=mysqli_fetch_array($result2);
		echo $arr[0];
		echo "||";
		echo $arr[1];
		echo "||";
	}
}
	
$sql3="select offnameng from pigmydepositeoffer where pigdepeng='".$_GET['pigdeptyp']."' order by offnameng";
$result3=mysqli_query($con,$sql3);
if($result3)
{
	while($row3=mysqli_fetch_array($result3))
	{
		echo $row3[0];
		echo "||";
	}
}

mysqli_close($con);
?>