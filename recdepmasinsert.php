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
	$sql="insert into masterrd(rddepeng,rddepkan,dedint,interest,loaper,loaint,bracod,mis,panint,fromon,tomon)
	values('".$_GET['rdnameng']."','".$_GET['rdnamkan']."','".$_GET['dedint']."','".$y."','".$_GET['loaper']."','".$_GET['loaint']."',
	'".$_SESSION["branchcode"]."','".$_GET['mis']."','".$_GET['panint']."',0,0)";
	$result=mysqli_query($con,$sql);

	 $arr=json_decode($_GET['array']);
	 if(is_array($arr))
	{
		
		foreach($arr as $row)
		{
			$a1=$row[0]; //start month
			$a2=$row[1]; //End month
			$a3=$row[2]; //Interest
			
		$sql1="insert into masterrdinterest(typofrd,dat,fromon,tomon,interest,bracod)
		values('".$_GET['rdnameng']."','".$_GET['intappdat']."','".$a1."','".$a2."',
		'".$a3."','".$_SESSION["branchcode"]."')";
		$result1=mysqli_query($con,$sql1);

			if($result&&$result1)
			{	
				$y=1;
			}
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