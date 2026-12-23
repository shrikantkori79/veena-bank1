<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$x=0;
$y=0;
$clodat="1986-01-01";
$sql="select agenameng,agecom from createrdagent where agenum='".$_GET['agenum']."' and
bracod='".$_SESSION['branchcode']."' and rddep='".$_GET['typofrddep']."'
 and clodat='".$clodat."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0];
		echo "||";
		echo $array[1];
		echo "||";
$x=1;		
	}
}

$sql1="select max(todat) from rdagentcommision where agenum='".$_GET['agenum']."' and
bracod='".$_SESSION['branchcode']."' and typofrd='".$_GET['typofrddep']."'";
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
if($x==0 && $y==0) 
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>