<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$x=0;
$y=0;
$typofloa=2;
$sql1="select loanamkan,loaint,panint,mis from loanmaster where typofloa='".$typofloa."' and 
loanameng='".$_GET['instyploa']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{
	if($row1==1)
	{
		$res=mysqli_fetch_array($result1);
		echo $res[0];  //0.Loan Kannada Name
		echo "||";
		echo $res[1];  //1.Interest Per
		echo "||";
		echo $res[2];  //2.Panel Interest per
		echo "||";
		echo $res[3];  //2.Mis
		echo "||";
		$x=1;
	}
}

$clodat="1986-01-01";
$sql="select loanum,cusid from noninstallmentloan where typofloa='".$_GET['instyploa']."'
and bracod='".$_SESSION['branchcode']."' and clodat='".$clodat."' order by loanum";
$result=mysqli_query($con,$sql);
$row2=mysqli_num_rows($result);	
if($result)
{
	while($array = mysqli_fetch_array($result))
	{
		/* $sql1="select cusnameng from customer where cusid='".$array[1]."' and
		bracod='".$_SESSION['branchcode']."'";
		$result1=mysqli_query($con,$sql1);
		$row2=mysqli_num_rows($result1);
		if($result1)
		{
			if($row2==1)
			{
				$arr=mysqli_fetch_array($result1);
				//3.Customer Name
				echo $arr[0];
				echo "||";
			}
			else
			{
				echo "No Name";
				echo "||";
			}
		} */
		//4.Loan Number
		echo  $array[0];
		echo "||";		
	}
	$y=1;
}
if($x==0 && $y==0)
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
} 
mysqli_close($con);
?>