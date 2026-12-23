<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$sql="select DATE_FORMAT(dat,'%d %b %Y'),shanam,shanum,debcre,traby,chenum,trato,traaccnum,facval,numofsha,entfee,sercha,mis,nar,idnum,vounum,
creusenam,shafro,shato,bracod from sharetran where shanam='".$_GET['depnam']."'
 and bracod='".$_GET['bracod']."' and shanum='".$_GET['accnum']."'
 and dat between '".$_GET['stadat']."' and '".$_GET['enddat']."' order by dat,idnum";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);	
if($result)
{
	if($row==0)
		echo 0;
	else if($row>0)
	{ 
		$x=0;
		while($array = mysqli_fetch_array($result))
		{
			for($j=0;$j<$fie;$j++)
			{
				$tn[$x][$j]= $array[$j];	
			}
			$x++;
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