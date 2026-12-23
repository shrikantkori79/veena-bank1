<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
//$clodat="1986-01-01";
$sql="select accnum,cusid,cernum from depositrdnew where typofrd=
'".$_GET['depnam']."' and bracod='".$_GET['bracod']."' and 
agenum='".$_GET['agenum']."' order by accnum,cernum ";
$result=mysqli_query($con,$sql);
$row2=mysqli_num_rows($result);	
if($result)
{
	while($array = mysqli_fetch_array($result))
	{
		$sql1="select cusnameng,cusnamkan from customer where cusid='".$array[1]."' and
		bracod='".$_GET['bracod']."'";
		$result1=mysqli_query($con,$sql1);
		$row3=mysqli_num_rows($result1);
		if($result1)
		{
			if($row3>0)
			{
				$arr=mysqli_fetch_array($result1);
				//Customer Name English
				echo $arr[0];
				echo "||";
				//Customer Name Kannada
				echo $arr[1];
				echo "||";
			}
			else
			{
				//Customer Name English
				echo 0;
				echo "||";
				//Customer Name Kannada
				echo 0;
				echo "||";
			}
		}
		echo  $array[0];
		echo "||";
		echo  $array[2];
		echo "||";
	}//end of while
}
 else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>