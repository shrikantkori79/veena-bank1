<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$x=0;
$y=0;

$sql1="select max(agenum) from createpigmyagent where pigdep='".$_GET['pigdep']."' 
and bracod='".$_SESSION["branchcode"]."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_fetch_array($result1);
if($result1)
{
if($row1[0]==0)
echo 1;
else
echo $row1[0]+1;
echo "||";
$y=1;
}

//Fetching Already created Agent Information into table
$sql="select * from createpigmyagent where  pigdep='".$_GET['pigdep']."' and
bracod='".$_SESSION['branchcode']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);
$tn=array(array($fie));	
//$tn1=array(array($fie));	
if($row==0)
{
	echo "incorrect";
}
else 
{
	$x=0;
		while($r1=mysqli_fetch_array($result))
		{
				$tn[$x][0]= $r1["agenum"];	
				$tn[$x][1]= $r1["agenameng"];	
				$tn[$x][2]= $r1["agejoidat"];	
				$tn[$x][3]= $r1["agemobnum"];	
				$tn[$x][4]= $r1["agequa"];	
				$tn[$x][5]= $r1["agecom"];	
				$tn[$x][6]= $r1["dedcom"];	
				$tn[$x][7]= $r1["clodat"];	
			$x=$x+1;
		}
		$tn1=json_encode($tn);
		echo $tn1;
}

if($x==0 )
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>