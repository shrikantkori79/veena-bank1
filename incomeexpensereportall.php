<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

//and subnameng='".$_GET['subheanam']."'

$sql="select * from incomeexpense  where bracod='".$_GET['bracod']."'
and heanameng='".$_GET['heanam']."' 
and casdat between '".$_GET['stadat']."' and 
'".$_GET['enddat']."' ";

$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);
$tn=array(array($fie));	
if($row==0)
{
	echo "incorrect";
}
else if($row>0)
{
	$x=0;
		while($r=mysqli_fetch_array($result))
		{
			for($j=0;$j<$fie;$j++)
			{
				$tn[$x][$j]= $r[$j];	
			}
			$x++;
		}
			$tn1=json_encode($tn);
			echo $tn1;
}
else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>