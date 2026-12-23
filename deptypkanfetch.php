<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select deptypkan,pasfee,entfee,mis from mastersb where deptypeng='".$_GET['deptypeng']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0];
		echo "||";
		echo  $array[1];
		echo "||";
		echo  $array[2];
		echo "||";
		echo  $array[3];
		echo "||";
	}
}

$sql1="select max(accnum) from depositsbnew where typofsb='".$_GET['deptypeng']."'
and bracod='".$_SESSION['branchcode']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_fetch_array($result1);
if($row1[0]==null)
echo 1;
else
echo $row1[0]+1;

mysqli_close($con);
?>