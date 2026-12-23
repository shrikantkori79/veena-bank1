<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
if($_GET['ref']==1)                 //////////English Name Verify
{
	$sql1="select headname from carrierprofitorloss where bracod='".$_SESSION['branchcode']."'";
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	if($result1)
	{
		while($array1 = mysqli_fetch_array($result1))
		{
			if(strcasecmp($array1[0],$_GET['heanam'])==0)
			{
				echo "exist";
				break;
			}
		}
	}
}
else if($_GET['ref']==2) /////////Kannada Name Verify
{
	$sql1="select * from carrierprofitorloss where heakan='".$_GET['heanam']."' and bracod='".$_SESSION['branchcode']."'";
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	if($row1>0)
	echo 1;
}
mysqli_close($con);
?>