<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	$sql1="select loanameng from loanmaster where typofloa='2' order by loanameng";
	$result1=mysqli_query($con,$sql1);
	if($result1)
	{
		while($row1 = mysqli_fetch_array($result1))
		{
			echo  $row1[0];
			echo "||";
			
		}
	}
 }
 ?>