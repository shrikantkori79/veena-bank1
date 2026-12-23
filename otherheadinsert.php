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
			$a1=$row[0]; //hea eng
			$a2=$row[1]; //hea kan
			
				if(empty($a2))
				$a2=0;
				$sql="insert into createotherhead(heanameng,heanamkan,bracod)
				values('".$a1."','".$a2."','".$_SESSION['branchcode']."')";
				$result=mysqli_query($con,$sql);
			if($result)
				$y=1;
			/* //////////////////Inserting other head to BalancesheetDesign Table///////////
			$sl1="select max(liaord),max(assord) from balancesheetdesign";
			$result1=mysqli_query($con,$sql1); */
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