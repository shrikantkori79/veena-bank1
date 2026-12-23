<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	



$sql="select DATE_FORMAT(dat,'%d/%m/%Y'),vounum,credit,debit,traby,nar,chenum from sbtra where 
bracod='".$_GET['bracod']."' and typofsb='".$_GET['typofsb']."' and accnum='".$_GET['accnum']."' and 
dat between '".$_GET['stadat']."' and '".$_GET['enddat']."' order by dat,idnum";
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
		if($x==0)
		{
			//////////Finding a Balance before Start date//////////////////////
			$sql1="select sum(credit)-sum(debit) from sbtra where bracod='".$_GET['bracod']."'
			and typofsb='".$_GET['typofsb']."' and accnum='".$_GET['accnum']."' and 
			dat<'".$_GET['stadat']."'";
			$result1=mysqli_query($con,$sql1);
			$r2=mysqli_fetch_array($result1);
			$tn[$x][$j]= $r2[0];	//7.balance
		}
		else
			$tn[$x][$j]= 0;	//7.balance
			$x=$x+1;
	}
		
		
		
		$tn1=json_encode($tn);
		echo $tn1;
}
mysqli_close($con);
?>