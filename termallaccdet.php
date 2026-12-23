<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
//$deptyp=1;
$sql1="select DATE_FORMAT(casdat,'%d %b %Y'),DATE_FORMAT(intdat,'%d %b %Y'),accnum,cernum,cusid,gurnam,relwitgur,nomnam,
relwitnom,traby,offer,extintper,depamo,DATE_FORMAT(matdat,'%d %b %Y'),intper,matamo,misamo,typofterm,
DATE_FORMAT(witdat,'%d %b %Y'),witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,opechenum,
clochenum,clovounum,opevounum,joi from deposittermnew where typofterm='".$_GET['depnam']."' and
 bracod='".$_GET['bracod']."' and casdat between '".$_GET['stadat']."' and '".$_GET['enddat']."' 
 order by accnum,cernum";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
$fie1=mysqli_num_fields($result1);	
if($result1)
{
	if($row1==0)
	{
		echo "no";
	}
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