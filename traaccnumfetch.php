<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
 
$clodat="1986-01-01";
$sql="select accnum from depositsbnew where typofsb='".$_GET['trato']."' and
 bracod='".$_SESSION['branchcode']."' and cusid='".$_GET['cusid']."' and
 clodat='".$clodat."' order by accnum";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==0)
		echo 0;
	else
	{
		while($array = mysqli_fetch_array($result))
		{
			echo  $array[0];
			echo "||";	
		}
	}
}
mysqli_close($con);
?>