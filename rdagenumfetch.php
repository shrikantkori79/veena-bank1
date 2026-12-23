<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select agenum from createrdagent where agenameng='".$_GET['agenam']."'
and bracod='".$_SESSION["branchcode"]."' and rddep='".$_GET['rddep']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0];
		echo "||";
		$sql1="select max(accnum) from depositrdnew where typofrd='".$_GET['rddep']."' and 
		bracod='".$_SESSION["branchcode"]."' and agenum='".$array[0]."'";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_fetch_array($result1);
		if($result1)
		{
			if($row1[0]==null)
			echo 1;
			else
			{
				$accnum=$row1[0]+1;
				$sql2="select max(accnum) from temp_depositrdnew where typofrd='".$_GET['rddep']."' and 
				bracod='".$_SESSION["branchcode"]."' and agenum='".$array[0]."' and accnum>='".$accnum."'";
				$result2=mysqli_query($con,$sql2);
				$row2=mysqli_fetch_array($result2);
				if($row2[0]==null)
					echo $accnum;
				else
					echo $row2[0]+1;
			}
			$y=1;
		}
	}
}
	else 
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
mysqli_close($con);
?>