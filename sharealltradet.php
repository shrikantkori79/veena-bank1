<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
 $sql1="select DATE_FORMAT(dat,'%d %b %Y'),shanam,shanum,debcre,traby,chenum,trato,traaccnum,facval,numofsha,entfee,sercha,mis,nar,idnum,vounum,
creusenam,shafro,shato,bracod from sharetran where shanam='".$_GET['depnam']."'
 and bracod='".$_GET['bracod']."' and dat between '".$_GET['stadat']."' 
 and '".$_GET['enddat']."' order by shanum,dat,idnum";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
$fie1=mysqli_num_fields($result1);	
if($result1)
{
	if($row1==0)
		echo 0;
	else if($row1>0)
	{ 
		$x=0;
		while($array1 = mysqli_fetch_array($result1))
		{
			for($j=0;$j<$fie1;$j++)
			{
				$tnn[$x][$j]= $array1[$j];	
			}
			$x++;
		}
		$tn2=json_encode($tnn);
		echo $tn2;
	}
} 
 else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>