<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
else
{

$clodat="1986-01-01";	
$sql="select agenameng from createpigmyagent where agenum='".$_GET['agenum']."' and
 pigdep='".$_GET['typofpig']."' and bracod='".$_SESSION['branchcode']."'
  and clodat='".$clodat."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0];
	}
	else
		echo "no";
	echo "||";
}

$y=0;
$sql1="select max(todat) from pigmyagentcommision where agenum='".$_GET['agenum']."' and
bracod='".$_SESSION['branchcode']."' and typofpig='".$_GET['typofpig']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{
 if($row1==1)
	{
		$array1 = mysqli_fetch_array($result1);
		if($array1[0]==null)
			echo "null";
		else
		echo  $array1[0];
		$y=1;
	}
}
}
mysqli_close($con);
?>