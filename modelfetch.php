<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
if($_GET['ref']==1)
{
	$sql1="select planameng from place";
}
else if($_GET['ref']==11)
{
	$sql1="select planamkan from place";
}
else if($_GET['ref']==2)
{
	$sql1="select occnameng from occupation";
}
else if($_GET['ref']==22)
{
	$sql1="select occnamkan from occupation";
}
else if($_GET['ref']==3)
{
	$sql1="select casnameng from caste";
}
else if($_GET['ref']==33)
{
	$sql1="select casnamkan from caste";
}
else if($_GET['ref']==4)
{
	$sql1="select catnameng from category";
}
else if($_GET['ref']==44)
{
	$sql1="select catnamkan from category";
}
else if($_GET['ref']==5)
{
	$sql1="select mottoneng from mothertongue";
}
else if($_GET['ref']==55)
{
	$sql1="select mottonkan from qualification";
}
$result1=mysqli_query($con,$sql1);
if($result1)
{
	while($array1 = mysqli_fetch_array($result1))
	{
		if(strcasecmp($array1[0],$_GET['val'])==0)
		{
			echo "exist";
			break;
		}
	}
}
mysqli_close($con);
?>