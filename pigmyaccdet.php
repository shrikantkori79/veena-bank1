<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$sql="select agenum,accnum,typofpig,credit,vounum,traby,creusenam,DATE_FORMAT(tradat,'%d %b %Y'),debit,idnum,bracod,chenum from pigmyaccountposting 
where typofpig='".$_GET['depnam']."' and bracod='".$_GET['bracod']."' and accnum='".$_GET['accnum']."' and
 agenum='".$_GET['agenum']."' and tradat between '".$_GET['stadat']."' and '".$_GET['enddat']."' 
 order by tradat,idnum";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);	
if($result)
{
	if($row==0)
	echo "no";
else
{
	if($row>0)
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
}
 else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>