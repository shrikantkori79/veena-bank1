<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
	
$sql1="select max(accnum) from depositfdnew where typoffd='".$_GET['fixdepnameng']."' and 
bracod='".$_SESSION["branchcode"]."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_fetch_array($result1);
if($row1[0]==null)
	$accnum=1;
else
	$accnum=$row1[0]+1;
				$sql2="select max(accnum) from temp_depositfdnew where typoffd='".$_GET['fixdepnameng']."' and 
				bracod='".$_SESSION["branchcode"]."' and  accnum>='".$accnum."'";
				$result2=mysqli_query($con,$sql2);
				$row2=mysqli_fetch_array($result2);
				if($row2[0]==null)
					echo $accnum;
				else
					echo $row2[0]+1;
			
echo "||";

$sql3="select interest,matyea,matday from masterfd where fixdepnameng='".$_GET['fixdepnameng']."'";
$result3=mysqli_query($con,$sql3);
$row3=mysqli_num_rows($result3);	
if($result3)
{
	if($row3==1)
	{
		$row3=mysqli_fetch_array($result3);
		echo $row3[0];
		echo "||";
		echo $row3[1];
		echo "||";
		echo $row3[2];
		echo "||";
		
	}
}
$sql2="select offnameng from fixeddepositeoffer where fixdepnameng='".$_GET['fixdepnameng']."' order by offnameng ";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	while($row2=mysqli_fetch_array($result2))
	{
		echo $row2[0];
		echo "||";
	}
} 
mysqli_close($con);
?>