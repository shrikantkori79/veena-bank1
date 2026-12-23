<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
//Setting From Date and To Date

$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];
$sql1="select typofpig,DATE_FORMAT(depdat,'%d %b %Y'),agenum,cusid,accnum,macnam,DATE_FORMAT(clodat,'%d %b %Y'),cloamo,
gurnam,relwitgur,nomnam,relwitcus,offer,DATE_FORMAT(matdat,'%d %b %Y'),
intamo,comper,comamo,misc,intper,extintper,witusenam,nar,vounum,traby,bracod,creusenam,chenum,trato,traaccnum from 
depositpigmynew where bracod='".$_GET['bracod']."' and typofpig='".$_GET['deptyp']."' and clodat between '".$stadat."' and 
'".$enddat."' and agenum='".$_GET['agenum']."' order by accnum";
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
			$sql2="select sum(credit) from pigmyaccountposting where bracod='".$_GET['bracod']."' and 
			typofpig='".$_GET['deptyp']."' and accnum='".$r1['accnum']."' and  agenum='".$_GET['agenum']."'";
			$result2=mysqli_query($con,$sql2);
			$r2=mysqli_fetch_array($result2);
			
			for($j=0;$j<$fie;$j++)
				{
					$tn[$x][$j]= $r1[$j];	
				}
				$tn[$x][$j]= $r2[0];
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