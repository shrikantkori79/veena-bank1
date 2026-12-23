<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	$sql="select loanameng from loanmaster where typofloa='1' order by loanameng ";
	$result=mysqli_query($con,$sql);
	if($result)
	{
		while($row = mysqli_fetch_array($result))
		{
			echo  $row[0];
			echo "||";
			
		}
	}
 }	
?>