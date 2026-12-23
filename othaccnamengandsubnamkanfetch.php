<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql1="select accnameng from createotheraccount where selsubnameng='".$_GET['subnameng']."'
and selheanameng='".$_GET['heanameng']."' and bracod='".$_SESSION['branchcode']."' order by accnameng";
$result1=mysqli_query($con,$sql1);
//$row1=mysqli_num_rows($result1);
if($result1)
{	
	while($array1 = mysqli_fetch_array($result1))
	{
	echo  $array1[0];
	echo "||";
}
}
$sql="select subnamkan from createothersubhead where selheanameng='".$_GET['heanameng']."'
and subnameng='".$_GET['subnameng']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
	$array = mysqli_fetch_array($result);
		echo  $array[0];
		//echo "||";
	}
}
 /* else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}  */
mysqli_close($con);
?>