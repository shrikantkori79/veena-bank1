<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
	
$sql1="select max(accnum) from jointterm where typofterm='".$_GET['termdeptyp']."' and 
bracod='".$_SESSION["branchcode"]."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_fetch_array($result1);
if($row1[0]==0)
echo 1;
else
echo $row1[0]+1;
echo "||";

$sql2="select offnameng from termdepositeoffer where selterdepeng='".$_GET['termdeptyp']."' and 
bracod='".$_SESSION["branchcode"]."'";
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