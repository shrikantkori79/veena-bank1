<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
else
{
	$clodat="1986-01-01";
$sql1="select accnum,cusid from depositpigmynew where agenum='".$_GET['agenum']."' and
 typofpig='".$_GET['typofpig']."' and bracod='".$_SESSION['branchcode']."' and
 clodat='".$clodat."' order by accnum";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{
	while($array1 = mysqli_fetch_array($result1))
	{
		/* $sql2="select cusnameng from customer where cusid='".$array1[1]."' and
		bracod='".$_SESSION['branchcode']."'";
		$result2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($result2);
		if($result2)
		{
			if($row2==1)
			{
				$arr=mysqli_fetch_array($result2);
				//Customer Name
				echo $arr[0];
				echo "||";
			}
			else 
			{ */
				echo "No Name";
				echo "||";
			/*}
		}*/
		echo  $array1[0];  //Account Number
		echo "||";
		
	}
}
else
{
	$error=mysqli_error($con);
	echo $error;
} 
}
mysqli_close($con);
?>