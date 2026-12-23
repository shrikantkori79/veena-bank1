<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql1=" SELECT `loanum`, `witdat`, `witamt`, `casdat`, `deposit`, `cusnameng`, `cusnamkan`, `cusid`, `dob`,
`place`, `occ`, `cas`, `pri`, `gen`, `qua`, `mobnum`, `dccaccnum`, `pancarnum`, `aadcarnum`, `votorratcarnum`, 
`nomnam`, `relwitcus`, `intnam`, `dirnam`, `addr1`, `addr2`, `addr3`, `kanaddr1`, `kanaddr2`, `kanaddr3`, `placekan`,`occkan`, `caskan`, `prikan`, `quakan`, `intnamkan`, `dirnamkan`, `idno`,`acr`,`gun`,`surnum`,`lanpla`,`shanum`
FROM `baddibill_report` WHERE witdat between '".$_GET["wsdat"]."' and '".$_GET["wedat"]."' and 
casdat between '".$_GET["dsdat"]."' and '".$_GET["dedat"]."' and  deposit >='".$_GET["mindepamt"]."' ";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
$fie=mysqli_num_fields($result1);
// echo $sql1;
if($result1)
{
	$i=0;
	while($array1 = mysqli_fetch_array($result1))
	{
		for($j=0;$j<$fie;$j++)
		{
			$tn[$i][$j]= $array1[$j];
		}
		$i++;
	}
	if($i > 0)
	{
		// print_r($tn);
		echo json_encode($tn);
		// echo $tn1;
	}
	else
		echo "No Records";
}
else 
{
	$error=mysqli_error($con);
	echo $error;
}

mysqli_close($con);
?>