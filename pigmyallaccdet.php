<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
 $sql1="select agenum,accnum,typofpig,credit,vounum,traby,creusenam,DATE_FORMAT(tradat,'%d %b %Y'),debit,idnum,bracod,chenum from pigmyaccountposting
 where typofpig='".$_GET['depnam']."' and bracod='".$_GET['bracod']."' and agenum='".$_GET['agenum']."' and tradat between
 '".$_GET['stadat']."' and '".$_GET['enddat']."' order by accnum,tradat,idnum";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
$fie1=mysqli_num_fields($result1);	
if($result1)
{
	if($row1==0)
	echo "no";
else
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