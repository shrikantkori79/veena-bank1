<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];
$sql="select typofloa,loanum,DATE_FORMAT(casdat,'%d %b %Y'),DATE_FORMAT(intdat,'%d %b %Y'),DATE_FORMAT(duedat,'%d %b %Y'),
witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,traby,idnum,bracod,vounum,trato,traaccnum 
from deposit_loan_tran where typofloa='".$_GET['depnam']."'
 and bracod='".$_GET['bracod']."'  and  casdat between '".$stadat."' and '".$enddat."' order by loanum,casdat,idnum";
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
			$witamt=0;
			$loapai=0;
			$sql1="select sum(witamt),sum(loapaid) from deposit_loan_tran where typofloa='".$_GET['depnam']."' and loanum='".$array[1]."' 
			and bracod='".$_GET['bracod']."'";
			$result1=mysqli_query($con,$sql1);
			$array1 = mysqli_fetch_array($result1);
			if($array1[0]!=null)
				$witamt= $array1[0];	
			if($array1[1]!=null)
				$loapai=$array1[1];
			$loabal=$witamt-$loapai;
			if($loabal>0)
			{
				for($j=0;$j<$fie;$j++)
				{
					$tn[$x][$j]= $array[$j];	
				}
				$sql1="select accnum,cernum from depositloanfledgedetail where loahea='".$_GET['typofloa']."' and 
				typofloa='".$_GET['depnam']."' and loanum='".$array[1]."' and bracod='".$_GET['bracod']."'";
				$result1=mysqli_query($con,$sql1);
				$array1 = mysqli_fetch_array($result1);
				$tn[$x][$j]= $array1[0];	//21.ACCOUNT NO
				$tn[$x][$j+1]= $array1[1];  //22.CERTIFIFCATE NO
				
				$sql2="select cusid from depositeloannew where loahea='".$_GET['typofloa']."' and 
				typofloa='".$_GET['depnam']."' and loanum='".$array[1]."' and bracod='".$_GET['bracod']."'";
				$result2=mysqli_query($con,$sql2);
				$array2 = mysqli_fetch_array($result2);
				$cusid=$array2[0];
				$tn[$x][$j+2]= $cusid;  //23.CUSTOMER ID
				
				$sql3="select cusnameng,cusnamkan from customer where cusid='".$cusid."' and bracod='".$_GET['bracod']."'";
				$result3=mysqli_query($con,$sql3);
				$array3 = mysqli_fetch_array($result3);
				$tn[$x][$j+3]= $array3[0];  //24.CUSTOMER ENGLISH
				$tn[$x][$j+4]= $array3[1];	//25.Customer Kannada
				$x++;
			}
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