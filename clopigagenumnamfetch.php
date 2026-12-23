<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$clodat="1986-01-01";
$sql="select agenum,agenameng from createpigmyagent where pigdep='".$_GET['typofpig']."'
and bracod='".$_SESSION['branchcode']."' and clodat='".$clodat."' order by agenum";
$result=mysqli_query($con,$sql);

$sql1="select agenameng from createpigmyagent where pigdep='".$_GET['typofpig']."'
and bracod='".$_SESSION['branchcode']."' and clodat='".$clodat."' order by agenameng";
$result1=mysqli_query($con,$sql1);

$row=mysqli_num_rows($result);	
if($result)
{
	while($row=mysqli_fetch_array($result))
	{
		$row1=mysqli_fetch_array($result1);
		echo  $row[0]; //agenum
		echo "||";
		echo  $row1[0];  //agenameng
		echo "||";
	}
}
 
 else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>