<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql1="SELECT `loanum`, `days`, `oneyea`, `twoyea`, `thryea`, `fouyea`, `fiveyea`, `fivyeaonwor`, `cusid`, `cusnameng`, `cusnamkan`, `pla`, 
`cas`, `pri`, `mobnum`, `addr1`, `addr2`, `addr3`, `kaddr1`, `kaddr2`, `kaddr3`, `palkan`, `caskan`, `prikan`, `occ`, `occkan`, `qua`, `quakan`,
 `dccaccnum`, `pancarnum`, `aadcarnum`, `ratcarnum`, `nomnam`, `relwitcus`, `intnam`, `intnamkan`, `dirnam`, `dirnamkan`, `idno` FROM `npa_report`";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
$fie=mysqli_num_fields($result1);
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
	if($i>0)
	{
		$tn1=json_encode($tn);
		echo $tn1;
	}
	else
		echo 0;
}
else 
{
	$error=mysqli_error($con);
	echo $error;
}
	
mysqli_close($con);
?>