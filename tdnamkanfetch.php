<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
else
{
$sql="select terdepnamkan from mastertermdeposite where terdepnameng='".$_GET['tdname']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($row==0)
	echo "incorrect";
else 
{
	$array = mysqli_fetch_array($result);
	echo  $array[0];	
}
echo "||";

$sql1="select offnameng,extint from termdepositeoffer where selterdepeng='".$_GET['tdname']."'";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	while($rec=mysqli_fetch_array($result1))
	{
		echo $rec[0];
		echo "||";
		echo $rec[1];
		echo "||";
	}
}
mysqli_close($con);
}
?>