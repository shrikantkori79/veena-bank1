<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql1="select accnum from depositpigmynew where typofpig='".$_GET['typofpigdep']."'
and bracod='".$_SESSION['branchcode']."' and agenum='".$_GET['agenum']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{
	while($array1 = mysqli_fetch_array($result1))
	{
		if(strcasecmp($array1[0],$_GET['anum'])==0)
		{
			echo "match";
			break;
		}
	}
}
mysqli_close($con);
?>