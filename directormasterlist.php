<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$enddat="1980-01-01";	
$sql="select * from masterdirector where bracod='".$_SESSION['branchcode']."'
and enddat='".$enddat."' order by dirnameng";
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
		while($r1=mysqli_fetch_assoc($result))
		{
				$tn[$x][0]= $r1["dirnamkan"];
				$tn[$x][1]= $r1["dirnameng"];
				$tn[$x][2]= $r1["des"];
				$tn[$x][3]= $r1["stadat"];
				$tn[$x][4]= $r1["enddat"];
				$tn[$x][5]= $r1["mobnum"];
				$tn[$x][6]= $r1["addr"];
			$x=$x+1;
		}
		$tn1=json_encode($tn);
		echo $tn1;
}
mysqli_close($con);
?>