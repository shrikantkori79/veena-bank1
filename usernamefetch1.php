<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$status=1;//means present	
$sql1="select lognam from userlogin where bracod='".$_GET['bcode']."'
and allusecre=1 and status='".$status."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{
	if($row1==0)
		echo "incorrect";	
	else
	{	
		while($array1 = mysqli_fetch_array($result1))
		{
			echo  $array1[0];
			echo "||";
		}
	}
}
mysqli_close($con);
?>