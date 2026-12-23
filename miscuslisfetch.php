<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$sql="select accnum,cusid from deposittermnew where typofterm='".$_GET['typofterdep']."'
and bracod='".$_SESSION['branchcode']."' and deptyp='".$_GET['deptyp']."' group by accnum 
order by accnum";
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
		//Account Number
		echo  $array[0];
		echo "||";
	}
}
 else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>