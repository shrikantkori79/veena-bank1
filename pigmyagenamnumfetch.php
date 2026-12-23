<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$clodat="1986-01-01";
$sql="select agenum,agenameng from createpigmyagent where pigdep='".$_GET['typofpig']."'
and bracod='".$_GET['bracod']."' and clodat='".$clodat."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row>0)
	{
		while($array = mysqli_fetch_array($result))
		{
			echo  $array[0];
			echo "||";
			echo  $array[1];
			echo "||";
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