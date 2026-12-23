<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$sql1="select DATE_FORMAT(casdat,'%d %b %Y'),DATE_FORMAT(prodat,'%d %b %Y'),accnum,cernum,cusid,guanam,relwitgua,nomnam,
relwitcus,traby,offer,extintper,depamo,DATE_FORMAT(matdat,'%d %b %Y'),intper,matamo,typoffd,opevounum,clovounum,opechenum,
clochenum,DATE_FORMAT(witdat,'%d %b %Y'),witamo,wittraby,witintper,witintamo,witusenam,creusenam,sbintamo,nar,proamo,bracod,
deptyp,joi from depositfdnew where typoffd='".$_GET['depnam']."' and bracod='".$_GET['bracod']."' and casdat between 
'".$_GET['stadat']."' and '".$_GET['enddat']."' order by accnum,cernum";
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