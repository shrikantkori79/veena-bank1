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
			$a1=$row[0]; //sub eng
			$a2=$row[1]; //sub kan
			
			$sql="insert into createotheraccount(selheanameng,selsubnameng,accnameng,accnamkan,bracod)
			values('".$_GET['hdname']."','".$_GET['sunam']."','".$a1."','".$a2."','".$_SESSION['branchcode']."')";
			$result=mysqli_query($con,$sql);
			if($result)
				$y=1;
		}
		if($y==1)
		echo"inserted";
		else
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}
	}
}
?>