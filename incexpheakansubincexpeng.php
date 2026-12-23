<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql="select incexpsubnameng from incomeexpensesubhead where 
heanameng='".$_GET['incexpheanameng']."'  order by incexpsubnameng";
$result=mysqli_query($con,$sql);
//$row=mysqli_num_rows($result);	
if($result)
{
	while($array = mysqli_fetch_array($result))
	{
		echo  $array[0];
		echo "||";
	}
}

  $sql1="select incexpheanamkan from incomeexpensehead where 
  incexpheanameng='".$_GET['incexpheanameng']."' ";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result)	
{
if($row1==1) 
{
	$array1 = mysqli_fetch_array($result1);
	echo  $array1[0];
	
} 
}
 
  /* else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}   */
mysqli_close($con);
?>