<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

///////Fetching Customer Name//////////////////////
$sql2="select cusid from customer where cusnameng='".$_GET['shaholnam']."' and bracod='".$_SESSION['branchcode']."'";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	$arr2=mysqli_fetch_array($result2);
	$sql3="select shanum from newshare where selsha='".$_GET['shanameng']."' and bracod='".$_SESSION['branchcode']."'
		and  cusid='".$arr2[0]."' ";
	$result3=mysqli_query($con,$sql3);
	$arr3=mysqli_fetch_array($result3);
	echo $arr3[0];
}
echo "||";
///////////////////////////////////////////////////////
$sql="select facval,numofsha from sharetran where shanum='".$arr3[0]."' and 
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
$sql1="select facval,numofsha from sharetran where shanum='".$arr3[0]."' and 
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

mysqli_close($con);
?>