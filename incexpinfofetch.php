<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

//and subnameng='".$_GET['subheanam']."'

$sql="select heanameng,subnameng,traby,incom,expence,nar,vounum,idnum,DATE_FORMAT(casdat,'%d %b %Y'),chenum,creusenam,bracod from incomeexpense 
 where bracod='".$_GET['bracod']."' and heanameng='".$_GET['heanam']."'  and casdat between '".$_GET['stadat']."' and 
'".$_GET['enddat']."' order by casdat,idnum";

$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);
$tn=array(array($fie));	
if($row==0)
{
	echo "incorrect";
}
else if($row>0)
{
	$x=0;
		while($r=mysqli_fetch_array($result))
		{
			for($j=0;$j<$fie;$j++)
			{
				$tn[$x][$j]= $r[$j];	
			}
			$sql1="select incexpsubnamkan from incomeexpensesubhead where incexpsubnameng='".$r[1]."' and 
			heanameng='".$r[0]."'";
			$result1=mysqli_query($con,$sql1);
			$r1=mysqli_fetch_array($result1);
			if($r1[0]==null)
				$tn[$x][$j]=0;
			else 
				$tn[$x][$j]=$r1[0];  //12.incexpsuheanamkan
			$x++;
		}
			$tn1=json_encode($tn);
			echo $tn1;
}
else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>