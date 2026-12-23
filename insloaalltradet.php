<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];
$sql="select typofloa,loanum,DATE_FORMAT(casdat,'%d %b %Y'),DATE_FORMAT(intdat,'%d %b %Y'),DATE_FORMAT(duedat,'%d %b %Y'),                              witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,traby,idnum,bracod,vounum,trato,traaccnum,intdat from instalment_loan_tran where typofloa='".$_GET['depnam']."' and bracod='".$_GET['bracod']."'  and 
casdat between '".$stadat."' and '".$enddat."' order by loanum,casdat,idnum";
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
			$intdat=$array['intdat'];
			$sql1="select cusid from installmentloan where loanum='".$array['loanum']."' and 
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
			//////////Taking Interest Detail/////////////////////
			$sql6="select max(intdat),sum(witamt)-sum(loapaid) from instalment_loan_tran where 
			typofloa='".$array['typofloa']."' and loanum='".$array['loanum']."' and intdat<'".$array['intdat']."' and bracod='".$_GET['bracod']."'";
			$que6=mysqli_query($con,$sql6);
			$res6=mysqli_fetch_array($que6);
			if($res6[0]!=null)
				$tn[$x][22]= $res6[0];		//Maximum Interest Date
			else
				$tn[$x][22]=0;
			if($res6[1]!=null)
				$tn[$x][23]= $res6[1];		//Balance Amount
			else
				$tn[$x][23]=0;
			$tn[$x][24]=$intdat;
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