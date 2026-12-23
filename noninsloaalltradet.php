<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];
$sql="select typofloa,loanum,DATE_FORMAT(casdat,'%d %b %Y'),DATE_FORMAT(intdat,'%d %b %Y'),DATE_FORMAT(duedat,'%d %b %Y')
,witamt,loapaid,intpaid,panintpaid,misc,panintper,nar,creusenam,chenum,traby,idnum,bracod,intper,vounum,trato,traaccnum 
from noninstalment_loan_tran where typofloa='".$_GET['depnam']."'
 and bracod='".$_GET['bracod']."' and casdat between '".$stadat."' and '".$enddat."' order by loanum,casdat,idnum";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);	
if($result)
{
	if($row>0)
	{ 
		$x=0;
		while($array = mysqli_fetch_array($result))
		{
			$sql1="select cusid from noninstallmentloan where loanum='".$array['loanum']."' and 
			typofloa='".$array['typofloa']."' and bracod='".$_GET['bracod']."'";
			$result1=mysqli_query($con,$sql1);
			$row1=mysqli_num_rows($result1);
			$cusnam=0;
			if($row1>0)
			{
				$array1 = mysqli_fetch_array($result1);
				$sql2="select cusnameng from customer where cusid='".$array1['cusid']."' and bracod='".$_GET['bracod']."'";
				$result2=mysqli_query($con,$sql2);
				$row2=mysqli_num_rows($result2);
				if($row2>0)
				{
					$array2 = mysqli_fetch_array($result2);
					$cusnam=$array2['cusnameng'];
				}
			}
			
			for($j=0;$j<$fie;$j++)
			{
				$tn[$x][$j]= $array[$j];	
			}
			$tn[$x][21]= $cusnam;
			$x++;
		}
		$tn1=json_encode($tn);
		echo $tn1;
	}
	else if($row==0)
		echo "no transaction";
}
 else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>