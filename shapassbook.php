<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$sql1="select dat,vounum,(facval*numofsha),traby,debcre
 from sharetran where shanam='".$_GET['shanameng']."' and
shanum='".$_GET['shanum']."' and bracod='".$_SESSION['branchcode']."' 
order by dat,idnum";
$result1=mysqli_query($con,$sql1);
$fie=mysqli_num_fields($result1);
$row1=mysqli_num_rows($result1);
$tn=array(array($fie));	
if($result1)
{	
if($row1==0)
		echo "null";
	else
	{
	$x=0;
		while($r1=mysqli_fetch_array($result1))
		{
			for($j=0;$j<$fie;$j++)
			{
				$tn[$x][$j]= $r1[$j];	
			}
			$x=$x+1;
		}
		$tn1=json_encode($tn);
		echo $tn1;
	}
}
else
{
	$error=mysqli_error($con);
	echo $error;
}  
mysqli_close($con);
?>
