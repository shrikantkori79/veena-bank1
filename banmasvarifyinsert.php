<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	if($_GET['ref']==1)
	{
		$sql1="select bannameng from createbankmaster where bannameng='".$_GET['head']."'";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_num_rows($result1);
		if($row1>0)
			echo 1; //exist
	}
	else if($_GET['ref']==2)
	{
		$sql1="select bannamkan from createbankmaster where bannamkan='".$_GET['head']."'";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_num_rows($result1);
		if($row1>0)
			echo 1; //exist
	}
	else if($_GET['ref']==3)
	{
		$y=0;
		$arr=json_decode($_GET['array']);
		if(is_array($arr))
		{
			foreach($arr as $row)
			{
				$a1=$row[0]; //hea eng
				$a2=$row[1]; //hea kan
				$a3=$row[2]; //ifsc code
				$a4=$row[3]; //place 
			
				if(empty($a2))
				$a2=0;
				$sql="insert into createbankmaster(bannameng,bannamkan,ifsccode,place)
				values('".$a1."','".$a2."','".$a3."','".$a4."')";
				$result=mysqli_query($con,$sql);
				if($result)
				$y=1;
			}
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