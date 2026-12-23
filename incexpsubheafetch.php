<?php
include 'connection.php';

//Fetching Kannada names of head 
$sql1="select incexpheanamkan from incomeexpensehead where incexpheanameng='".$_GET['dep']."'";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	$array1 = mysqli_fetch_array($result1);
	echo $array1[0];
	echo "||";
}	

//Fetching Income and Expense Sub-head names with respective Branch Code
$sql10="select incexpsubnameng from incomeexpensesubhead where heanameng='".$_GET['dep']."' order by incexpsubnameng";
$result10=mysqli_query($con,$sql10);
if($result10)
{
	while($array10 = mysqli_fetch_array($result10))
	{
		echo $array10[0]; //eng 
		echo "||";
	}
	   //0.income and expanse sub head Type	    
}	
else
{
	$error=mysqli_error($con);
	echo $error;
}	
?>