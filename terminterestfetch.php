<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$sql2="select max(dat) from  terminterest where  
dat<='".$_GET['depdat1']."' and namofsla='".$_GET['slabno']."' and 
terdepnameng='".$_GET['typofterdep']."'";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	$array2 = mysqli_fetch_array($result2);
	if($array2[0]==null)
		echo "no";
	else
	{
		$sql1="select max(idno) from terminterest where dat='".$array2[0]."' and namofsla='".$_GET['slabno']."' and 
		terdepnameng='".$_GET['typofterdep']."'";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_num_rows($result1);
		if($result1)
		{
			$array1 = mysqli_fetch_array($result1);
			if(!($array1[0]==null))
			{
				$sql3="select interest from terminterest where dat='".$array2[0]."' and namofsla='".$_GET['slabno']."' and 
				terdepnameng='".$_GET['typofterdep']."' and idno='".$array1[0]."'";
				$result3=mysqli_query($con,$sql3);
				$row3=mysqli_num_rows($result3);
				if($result3)
				{
					$array3 = mysqli_fetch_array($result3);
					echo $array3[0];
				}
			}
			else
			echo $array1[0];
				
				
		}
	}
}
else 
{
	$error=mysqli_error($con);
	echo $error;
}	
mysqli_close($con);
?>