<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql2="select shanamkan,facval,entfee,sercha,mis,shastanum,shaendnum from mastershare 
where shanameng='".$_GET['share']."'";
	$result2=mysqli_query($con,$sql2);
		$row1=mysqli_num_rows($result2);
if($result2)
{
	if($row1==1)
	{
		$arr1=mysqli_fetch_array($result2);
		echo $arr1[0];
		echo "||";
		echo $arr1[1];
		echo "||";
		echo $arr1[2];
		echo "||";
		echo $arr1[3];
		echo "||";
		echo $arr1[4];
		echo "||";
		/* echo $arr1[5];  //shastanum
		echo "||"; */
		echo $arr1[6];	//shaendnum
		echo "||";
	}
}

$sql2="select max(shato) from sharetran where shanam='".$_GET['share']."' and
bracod='".$_SESSION['branchcode']."'";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	$arr2=mysqli_fetch_array($result2);
	if($arr2[0]==null)
		echo $arr1[5];
	else
		echo $arr2[0]+1; 
	echo "||";
}

 $clodat="1986-01-01";
 $sql="select shanum,cusid from newshare where selsha='".$_GET['share']."'
and bracod='".$_SESSION['branchcode']."' and clodat='".$clodat."' order by shanum";
$result=mysqli_query($con,$sql);
$row2=mysqli_num_rows($result);	
if($result)
{
	while($array = mysqli_fetch_array($result))
	{
		/* $sql1="select cusnameng from customer where cusid='".$array[1]."' and
		bracod='".$_SESSION['branchcode']."'";
		$result1=mysqli_query($con,$sql1);
		$row3=mysqli_num_rows($result1);
		if($result1)
		{
			if($row3==1)
			{
				$arr=mysqli_fetch_array($result1);
				//Customer Name
				echo $arr[0];
				echo "||";
			}
			else 
			{
				echo "No Name";
				echo "||";
			}				
		} */
		echo  $array[0];
		echo "||";
	}
}
 else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
} 
mysqli_close($con);
?>