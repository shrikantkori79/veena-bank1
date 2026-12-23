<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$x=0;
$y=0;	
$sql="select agenameng from createpigmyagent where agenum='".$_GET['agenum']."' and
bracod='".$_SESSION['branchcode']."' and pigdep='".$_GET['typofpigdep']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0];
	echo "||";
		$x=1;
	
$sql1="select max(accnum) from depositpigmynew where  typofpig='".$_GET['typofpigdep']."'
 and bracod='".$_SESSION["branchcode"]."' and agenum='".$_GET['agenum']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_fetch_array($result1);
if($result1)
{
if($row1[0]==null)
echo 1;
else
echo $row1[0]+1;
$y=1;
}
	}
}

if($x==0 && $y==0)
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>