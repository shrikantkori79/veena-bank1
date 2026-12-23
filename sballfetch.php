<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select DATE_FORMAT(dat,'%d %b %Y'),vounum,credit,debit,traby,nar,chenum,accnum from sbtra where 
bracod='".$_GET['bracod']."' and typofsb='".$_GET['typofsb']."' and
dat between '".$_GET['stadat']."' and '".$_GET['enddat']."'  order by accnum,dat,idnum";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);
$tn=array(array($fie));	
//$tn1=array(array($fie));	
if($row==0)
{
	echo "Incorrect";
}
else 
{
	$x=0;
		while($r1=mysqli_fetch_array($result))
		{
			for($j=0;$j<$fie;$j++)
			{
				$tn[$x][$j]= $r1[$j];	
			}
			$x=$x+1;
		}
		$tn1=json_encode($tn);
		echo $tn1;
}
mysqli_close($con);
?>