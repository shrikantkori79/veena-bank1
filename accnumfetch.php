<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$noofrow=0;
$clodat="1986-01-01";
$sql="select agenum from createrdagent where rddep='".$_GET['rddeptyp']."' and 
bracod='".$_SESSION["branchcode"]."' and clodat='".$clodat."' order by agenum ";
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
	$sqlq="select agenameng from createrdagent where rddep='".$_GET['rddeptyp']."' and 
bracod='".$_SESSION["branchcode"]."' and clodat='".$clodat."' order  by agenameng";
$resultq=mysqli_query($con,$sqlq);
while($rec2=mysqli_fetch_array($resultq))
	{
		echo $rec2[0];
		echo "||";
	}
	
}

$sql2="select offnameng from rddepositeoffer where rddepeng='".$_GET['rddeptyp']."' order by offnameng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	while($row2=mysqli_fetch_array($result2))
	{
		echo $row2[0];
		echo "||";
	}
}

mysqli_close($con);
?>