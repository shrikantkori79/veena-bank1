<?php
include 'session.php';
 include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	 $y=0;
	 $arr=json_decode($_GET['array']);
	 if(is_array($arr))
	{
		
		foreach($arr as $row)
		{
			$a1=$row[0]; //Account Number
			$a2=$row[1]; //Certificate Number
			$a3=$row[2]; //Agent Number
			
			$sql="insert into depositloanfledgedetail(loahea,typofloa,loanum,
			accnum,cernum,agenum,bracod)
			values('".$_GET['loahea']."','".$_GET['typofloa']."',
			'".$_GET['loanum']."','".$a1."','".$a2."','".$a3."',
			'".$_SESSION["branchcode"]."')";
			$result=mysqli_query($con,$sql); 

			if($result)			
			$y=1;
		}
if($y==1)
echo"inserted";
else
{
$error=mysqli_error($con);
	echo $error;
}
	}
 } 
?>
