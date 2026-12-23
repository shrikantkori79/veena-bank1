<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
/////////////Checking a day is closed or wt///////////////////////
	$sql1="select locdat from datelock where bracod='".$_GET['bracod']."'";
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	if($row1>0)
	{
		$dat1=mysqli_fetch_array($result1);
		echo $dat1[0];
	}
	else if($row1==0)
	{	
		/* $sql2="select dat from passing_officer_date where bcod='".$_GET['bracod']."'";
		$result2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($result2);
		if($row2>0)
		{
			$dat2=mysqli_fetch_array($result2);
			echo $dat2[0];
		} 
		else */
			echo 0;
	}

mysqli_close($con);
?>
