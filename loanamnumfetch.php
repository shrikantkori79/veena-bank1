<?php
include 'session.php';
include 'connection.php';

$tablename="";
$sql1="select typofloa from loanmaster where loanameng='".$_GET['loan']."'";
$result1=mysqli_query($con,$sql1);
$r1=mysqli_num_rows($result1);	
if($r1==1)
{
	$row1 = mysqli_fetch_array($result1);
    if($row1[0]==1)
	{
		//$tablename='installmentloan';
		$sql2="select cusid,loanum from installmentloan where typofloa='".$_GET['loan']."'
		and bracod='".$_SESSION['branchcode']."' order by loanum";
		$result2=mysqli_query($con,$sql2);
	}
	else if($row1[0]==2)
	{
		//$tablename='noninstallmentloan';
		$sql2="select cusid,loanum from noninstallmentloan where typofloa='".$_GET['loan']."'
		and bracod='".$_SESSION['branchcode']."' order by loanum";
		$result2=mysqli_query($con,$sql2);
	}
}
if($result2)
{
	while($row2=mysqli_fetch_array($result2))
	{
		/* $sql3="select cusnameng from customer where cusid='".$row2[0]."' and
		bracod='".$_SESSION['branchcode']."' ";
		$result3=mysqli_query($con,$sql3);
		$r3=mysqli_num_rows($result3);	
		if($r3==1)
		{
			$row3=mysqli_fetch_array($result3);
			echo $row3[0]; //Customer Name
			echo "||";
		}
		else
		{
			echo "NO Name";
			echo "||";
		} */
		echo $row2[1]; //Loan Number
		echo "||";
	}
}
else
{
	$error=mysqli_error($con);
	echo $error;
}	
?>