<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
if($_GET['quq1']=="Caste Wise")	//Caste Wise
{
$sql1="select caseng from caste";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	$x=0;
		while($r1=mysqli_fetch_array($result1))
		{
			$cast[$x]= $r1[0];	
			$x=$x+1;
		}
		$cas=json_encode($cast);
		echo $cas;
		echo "||";
}
}
else if($_GET['quq1']=="Priority Wise")	//priority Wise
{
$sql1="select prieng from priority";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	$x=0;
		while($r1=mysqli_fetch_array($result1))
		{
			$prio[$x]= $r1[0];	
			$x=$x+1;
		}
		$pri=json_encode($prio);
		echo $pri;
		echo "||";
}
}
 else if($_GET['quq1']=="Place Wise")	//place Wise
{
$sql1="select plaeng from place";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	$x=0;
		while($r1=mysqli_fetch_array($result1))
		{
			$plac[$x]= $r1[0];	
			$x=$x+1;
		}
		$pla=json_encode($plac);
		echo $pla;
		echo "||";
}
}
else if($_GET['quq1']=="Gender Wise")	//Gender Wise
{
	$gend[0]= "Male";	
	$gend[1]= "Female";
	$gen=json_encode($gend);
	echo $gen;
	echo "||";
}
else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>