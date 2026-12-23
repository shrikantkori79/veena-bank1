<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
/////////Decrementing a values of counter which check when server is going off/////////////////////
$sql1="select countval from log_counter";
$result1=mysqli_query($con,$sql1);
$row=mysqli_num_rows($result1);
if($row>0)
{
	$res=mysqli_fetch_array($result1);
	$count=$res[0]-1;
	$sql3="update log_counter set countval='".$count."'";
	$result3=mysqli_query($con,$sql3);
	if($result3)
		echo 1;
}
//////////////////////////////////////////////
//Inserting User Logout Time////////////////////////
			   date_default_timezone_set("Asia/Kolkata");
			   $logtime= date("h:i:sa");
			   $logtyp=2; ///Means Logout time
			   $sql99="insert into usertime(usenam,dat,logtyp,logtime,bracod) values('".$_SESSION["username"]."',
			   '".$_SESSION["logdate"]."','".$logtyp."','".$logtime."','".$_SESSION["branchcode"]."')";
			   $result99=mysqli_query($con,$sql99);
			   ///////////////////////////////////////////////////////////
	
mysqli_close($con);
?>