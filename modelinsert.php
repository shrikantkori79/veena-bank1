<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
if($_GET['ref']==1)
{
	$sql2="insert into place(plaeng,plakan)
		values('".$_GET['eng']."','".$_GET['kan']."')";
}
else if($_GET['ref']==2)
{
	$sql2="insert into occupation(occeng,occkan)
		values('".$_GET['eng']."','".$_GET['kan']."')";
}
else if($_GET['ref']==3)
{
	$sql2="insert into caste(caseng,caskan)
		values('".$_GET['eng']."','".$_GET['kan']."')";
}
else if($_GET['ref']==4)
{
	$sql2="insert into priority(prieng,prikan)
		values('".$_GET['eng']."','".$_GET['kan']."')";
}
else if($_GET['ref']==5)
{
	$sql2="insert into qualification(quaeng,quakan)
		values('".$_GET['eng']."','".$_GET['kan']."')";
}
$result1=mysqli_query($con,$sql2);
if($result1)
	echo "inserted";
else
{
	$error=mysqli_error($con);
	echo $error;
}
echo "||";
if($_GET['ref']==6)
{
	$sql2="select * from customer where cusid='".$_GET['cusid']."' and bracod='".$_GET['bracod']."'";
	$result2=mysqli_query($con,$sql2);
	$row=mysqli_num_rows($result2);
	if($row>0)
		echo 1;
}
mysqli_close($con);
?>