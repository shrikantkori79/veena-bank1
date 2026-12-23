<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql1="select noofrow from mastersb where deptypeng='".$_GET['typofsb']."' and bracod='".$_GET['bracod']."'";
	$result1=mysqli_query($con,$sql1);
	$array1 = mysqli_fetch_array($result1);
	echo $array1[0];
	echo "||";
	
$clodat="1986-01-01";
$sql="select accnum,cusid from depositsbnew where typofsb='".$_GET['typofsb']."'
and bracod='".$_GET['bracod']."' order by accnum";
$result=mysqli_query($con,$sql);
$row2=mysqli_num_rows($result);	
if($result)
{
	while($array = mysqli_fetch_array($result))
	{
		/* $sql1="select cusnameng from customer where cusid='".$array[1]."' and
		bracod='".$_GET['bracod']."'";
		$result1=mysqli_query($con,$sql1);
		$row2=mysqli_num_rows($result1);
		if($result1)
		{
			if($row2==1)
			{
				$arr=mysqli_fetch_array($result1);
				//Customer Name
				echo $arr[0];
				
			}		
		}
		echo "||"; */
		//Account Number
		echo  $array[0];
		echo "||";
	}
}
 else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
} 
mysqli_close($con);
?>