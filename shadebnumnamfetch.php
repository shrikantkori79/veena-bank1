<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql2="select shanamkan from mastershare where shanameng='".$_GET['shanameng']."'";
	$result2=mysqli_query($con,$sql2);
		$row1=mysqli_num_rows($result2);
if($result2)
{
	if($row1==1)
	{
		$arr1=mysqli_fetch_array($result2);
		echo $arr1[0];
		echo "||";
	}
}
 $clodat="1986-01-01";
$sql="select shanum,cusid from newshare where selsha='".$_GET['shanameng']."'
and bracod='".$_SESSION['branchcode']."' and clodat='".$clodat."' order by shanum";
$result=mysqli_query($con,$sql);
$row2=mysqli_num_rows($result);	
if($result)
{
	while($array = mysqli_fetch_array($result))
	{
		/* $sql1="select cusnameng from customer where cusid='".$array[1]."' and
		bracod='".$_SESSION['branchcode']."'";
		$result1=mysqli_query($con,$sql1);
		$row2=mysqli_num_rows($result1);
		if($result1)
		{
			if($row2==1)
			{
				$arr=mysqli_fetch_array($result1);
				//Customer Name
				echo $arr[0];
				echo "||";
			}
			else
			{
				echo "No Name";
				echo "||";
			}
		} */
		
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