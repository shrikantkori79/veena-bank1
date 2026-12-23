<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql="select facval,numofsha from sharetran where shanum='".$_GET['shanum']."' and 
shanam='".$_GET['shanameng']."' and debcre=1 and bracod='".$_SESSION['branchcode']."'";
$result=mysqli_query($con,$sql);
	
$shabal=0;
$totshabal=0;
$debamo=0;
$creamo=0;
	if($result)
	{
		while($arr=mysqli_fetch_array($result))
		{
			$creamo=$creamo+($arr[0]*$arr[1]);
		}	
	} 
$sql1="select facval,numofsha from sharetran where shanum='".$_GET['shanum']."' and 
shanam='".$_GET['shanameng']."' and debcre=2 and bracod='".$_SESSION['branchcode']."'";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	while($arr1=mysqli_fetch_array($result1))
	{
		$debamo=$debamo+($arr1[0]*$arr1[1]);
	}
	echo $totshabal=$creamo-$debamo;
} 
else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
} 
echo "||";
///////Fetching Customer Name//////////////////////
$sql2="select cusid from newshare where selsha='".$_GET['shanameng']."' and bracod='".$_SESSION['branchcode']."'
and shanum='".$_GET['shanum']."'";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	$arr2=mysqli_fetch_array($result2);
	$sql3="select cusnameng from customer where cusid='".$arr2[0]."' and bracod='".$_SESSION['branchcode']."'";
	$result3=mysqli_query($con,$sql3);
	$arr3=mysqli_fetch_array($result3);
	echo $arr3[0];	//1.customer Name
	echo "||";
	echo $arr2[0];	//2.Customer ID
	$cusid=$arr2[0];
	$sql3="select * from customerblocklist where cusid='".$cusid."' and 
	bracod='".$_SESSION['branchcode']."' and share=1";
	$result3=mysqli_query($con,$sql3);
	$row3=mysqli_num_rows($result3);
	echo "||";
	echo $row3;   //3.block or not
}		
mysqli_close($con);
?>