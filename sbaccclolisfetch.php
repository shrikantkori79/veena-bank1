<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
//Setting From Dtae and To Date

$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];
$sql1="select typofsb,accnum,DATE_FORMAT(depdat,'%d %b %Y'),cusid,nomnam,relwitcus,pasfee,entfee,mis,
DATE_FORMAT(clodat,'%d %b %Y'),bracod,joi from depositsbnew 
where bracod='".$_GET['bracod']."' and typofsb='".$_GET['deptyp']."' and clodat between '".$stadat."' and 
'".$enddat."' order by accnum";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
$fie=mysqli_num_fields($result1);
if($result1)
{
	if($row1==0)
	{
		echo 0;
		echo "||";
	}
	else if($row1>0)
	{	
		$x=0;
		while($r1=mysqli_fetch_array($result1))
		{
			for($j=0;$j<$fie;$j++)
				{
					$tn[$x][$j]= $r1[$j];	
				}
			$x++;
		}
		$clolis=json_encode($tn);
		echo $clolis;
		echo "||";
	}
}
 else
{
	$error=mysqli_error($con);
	echo $error;
}
?>