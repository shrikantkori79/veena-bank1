<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
else
{
$sql="select shanamkan,memendnum,memstanum from mastershare where shanameng='".$_GET['shaname']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($row==0)
{
	echo "incorrect";
}
else 
{
	$array = mysqli_fetch_array($result);
	echo  $array[0];
	echo "||";
	echo  $array[1];
	echo "||";
}

$sql1="select max(shanum) from newshare where selsha='".$_GET['shaname']."'
and bracod='".$_SESSION['branchcode']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_fetch_array($result1);
if($row1[0]==null)
echo $array[2];
else
echo $row1[0]+1;

mysqli_close($con);
}
?>