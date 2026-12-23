<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

$sql="select sum(debcon),sum(oldcrdr),sum(crecon),sum(newcrdr),accnam from report_others 
 where heanam='".$_GET['heanam']."' and subnam='".$_GET['subheanam']."'
   group by accnam order by accnam ";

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
				if( $r[$j]==null)
				$tn[$x][$j]= 0;
				else			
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