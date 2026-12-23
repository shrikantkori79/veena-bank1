<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
	
$sql="select bracod,casnameng,casnamkan,cusid,dat,cusnameng,dob,pla,occ,cas,pri,gen,qua,mobnum,phonum,pancarnum,
aadcarnum,votcarnumorratcarnum,nomnameng,relwitcuseng,intnum,dirnam,cusnamkan,joista,addr1,addr2,addr3,kanaddr1,
kanaddr2,kanaddr3 from customer where bracod='".$_GET['bracod']."' 
and dat between '".$_GET['stadat']."' and '".$_GET['enddat']."'  order by cusid ";

$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);
$tn=array(array($fie));
$pla=array();	
//$tn1=array(array($fie));	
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
				//$r[$j]=iconv("UTF-8","UTF-8//IGNORE",$r[$j]);
				$tn[$x][$j]= $r[$j];	
			}
			$sql1="select plakan from place where plaeng='".$tn[$x][7]."'";
			$result1=mysqli_query($con,$sql1);
			if($result1)
			{
				$r1=mysqli_fetch_array($result1);
				//$r1[0]=iconv("UTF-8","UTF-8//IGNORE",$r1[0]);
				$pla[$x]=$r1[0];
			}
			$sql2="select occkan from occupation where occeng='".$tn[$x][8]."'";
			$result2=mysqli_query($con,$sql2);
			if($result2)
			{
				$r2=mysqli_fetch_array($result2);
				//$r2[0]=iconv("UTF-8","UTF-8//IGNORE",$r2[0]);
				$occ[$x]=$r2[0];
			}
			$sql3="select caskan from caste where caseng='".$tn[$x][9]."'";
			$result3=mysqli_query($con,$sql3);
			if($result3)
			{
				$r3=mysqli_fetch_array($result3);
				//$r3[0]=iconv("UTF-8","UTF-8//IGNORE",$r3[0]);
				$cas[$x]=$r3[0];
			}
			$sql4="select prikan from priority where prieng='".$tn[$x][10]."'";
			$result4=mysqli_query($con,$sql4);
			if($result4)
			{
				$r4=mysqli_fetch_array($result4);
				//$r4[0]=iconv("UTF-8","UTF-8//IGNORE",$r4[0]);
				$pri[$x]=$r4[0];
			}
			$sql5="select quakan from qualification where quaeng='".$tn[$x][12]."'";
			$result5=mysqli_query($con,$sql5);
			if($result5)
			{
				$r5=mysqli_fetch_array($result5);
				//$r5[0]=iconv("UTF-8","UTF-8//IGNORE",$r5[0]);
				$qua[$x]=$r5[0];
			}
			$x=$x+1;
		}
		$tn1=json_encode($tn);
		echo $tn1;
		// print_r($tn1);
		// echo "||";
		// $plalis=json_encode($pla);
		// echo $plalis;
		// echo "||";
		// $occlis=json_encode($occ);
		// echo $occlis;
		// echo "||";
		// $caslis=json_encode($cas);
		// echo $caslis;
		// echo "||";
		// $prilis=json_encode($pri);
		// echo $prilis;
		// echo "||";
		// $qualis=json_encode($qua);
		// echo $qualis;
}
else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>