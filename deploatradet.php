<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];
$sql="select loahea,typofloa,loanum,DATE_FORMAT(loadat,'%d %b %Y'),cusid,sur1,sur2,sur3,dirnam,posloa,sanloa,loaper,intper,
panintper,clodat,bracod from depositeloannew where typofloa='".$_GET['depnam']."' and bracod='".$_GET['bracod']."' and
loanum='".$_GET['accnum']."' and loadat between '".$stadat."' and '".$enddat."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);	
if($result)
{
	if($row>0)
	{ 
		$array = mysqli_fetch_array($result);
			for($j=0;$j<$fie;$j++)
			{
				$tn[$j]= $array[$j];	
			}
		$tn1=json_encode($tn);
		echo $tn1;	//0.Account Detail
		echo "||";
		$sql13="select cusnameng from customer where cusid='".$array[4]."'
		and bracod='".$_GET['bracod']."'";
		$result13=mysqli_query($con,$sql13);
		$array3 = mysqli_fetch_array($result13);
		echo $array3[0]; //1.Cusnam
		echo "||";
		
		$sql5="select cusnameng from customer where 
		cusid='".$array[5]."'
		and bracod='".$_GET['bracod']."'";
		$result5=mysqli_query($con,$sql5);
		if($result5)
			{
				$r5=mysqli_fetch_array($result5); 
				echo $r5[0]; 				//2 sur1eng
				echo "||";		
			}
		
		$sql6="select cusnameng from customer where
		cusid='".$array[6]."'
		and bracod='".$_GET['bracod']."'";
		$result6=mysqli_query($con,$sql6);
		if($result6)
			{
				$r6=mysqli_fetch_array($result6); 
				echo $r6[0];       //3 sur2eng 
				echo "||";
			}
			
			$sql7="select cusnameng from customer where
			cusid='".$array[7]."'
		and bracod='".$_GET['bracod']."'";
		$result7=mysqli_query($con,$sql7);
		if($result7)
			{
				$r7=mysqli_fetch_array($result7); 
				echo $r7[0];       //4 sur3eng
				echo "||";
			}
	}
	else if($row==0)
		echo "no records";
}
 else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>