<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$x=0;
$y=0;

$clodat="1986-01-01";
$sql="select agenameng from createrdagent where agenum='".$_GET['agenum']."' and
bracod='".$_SESSION['branchcode']."' and rddep='".$_GET['rddep']."' and 
clodat='".$clodat."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0];
		echo "||";
		$x=1;
	
		$sql1="select max(accnum) from depositrdnew where typofrd='".$_GET['rddep']."' and 
		bracod='".$_SESSION["branchcode"]."' and agenum='".$_GET['agenum']."'";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_fetch_array($result1);
		if($result1)
		{
			if($row1[0]==null)
			$accnum=1;
			else
			$accnum=$row1[0]+1;
		
				$sql2="select max(accnum) from temp_depositrdnew where typofrd='".$_GET['rddep']."' and 
				bracod='".$_SESSION["branchcode"]."' and agenum='".$_GET['agenum']."' and accnum>='".$accnum."'";
				$result2=mysqli_query($con,$sql2);
				$row2=mysqli_fetch_array($result2);
				if($row2[0]==null)
					echo $accnum;
				else
					echo $row2[0]+1;
			$y=1;
		}
	}
}

if($x==0 && $y==0)
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>