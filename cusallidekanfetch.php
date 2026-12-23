<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select bracod,casnameng,casnamkan,cusid,dat,cusnameng,dob,pla,occ,cas,pri,gen,qua,mobnum,phonum,pancarnum,
aadcarnum,votcarnumorratcarnum,nomnameng,relwitcuseng,intnum,dirnam,cusnamkan,joista,addr1,addr2,addr3,kanaddr1,
kanaddr2,kanaddr3 from customer where bracod='".$_GET['bracod']."'
and dat between '".$_GET['stadat']."' and '".$_GET['enddat']."' order by cusid";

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
				$tn[$x][$j]= $r[$j];	
			}
			$sql1="select plakan from place where plaeng='".$tn[$x][7]."'";
			$result1=mysqli_query($con,$sql1);
			if($result1)
			{
				$r1=mysqli_fetch_array($result1);
				 if($r1[0]==null)
					$pla[$x]=0;
				else 
				$pla[$x]=$r1[0];
			}
			$sql2="select occkan from occupation where occeng='".$tn[$x][8]."'";
			$result2=mysqli_query($con,$sql2);
			if($result2)
			{
				$r2=mysqli_fetch_array($result2);
				if($r2[0]==null)
					$occ[$x]=0;
				else 
				$occ[$x]=$r2[0];
			}
			$sql3="select caskan from caste where caseng='".$tn[$x][9]."'";
			$result3=mysqli_query($con,$sql3);
			if($result3)
			{
				$r3=mysqli_fetch_array($result3);
				if($r3[0]==null)
					$cas[$x]=0;
				else 
				$cas[$x]=$r3[0];
			}
			$sql4="select prikan from priority where prieng='".$tn[$x][10]."'";
			$result4=mysqli_query($con,$sql4);
			if($result4)
			{
				$r4=mysqli_fetch_array($result4);
				if($r4[0]==null)
					$pri[$x]=0;
				else 
				$pri[$x]=$r4[0];
			}
			$sql5="select quakan from qualification where quaeng='".$tn[$x][12]."'";
			$result5=mysqli_query($con,$sql5);
			if($result5)
			{
				$r5=mysqli_fetch_array($result5);
				if($r5[0]==null)
					$qua[$x]=0;
				else 
				$qua[$x]=$r5[0];
			}
			
			
		//Displaying Images 1.photo  //22
		 $dir1='http://'.$ip.':8887/customer_photo/'.$_GET['bracod'].'_'.$tn[$x][3].'.jpg';
		$dir2='http://'.$ip.':8887/customer_photo/'.$_GET['bracod'].'_'.$tn[$x][3].'.png';
		$dir3='http://'.$ip.':8887/customer_photo/'.$_GET['bracod'].'_'.$tn[$x][3].'.bmp';
		$dir4='http://'.$ip.':8887/customer_photo/noimage.png'; //default image
		 
		if(@file_get_contents($dir1)==true)  //21
		$pho[$x]="http://".$ip.":8887/customer_photo/".$_GET['bracod'].'_'.$tn[$x][3].'.jpg';
			//echo $dir1;
		else if(@file_get_contents($dir2)==true) 
			$pho[$x]="http://".$ip.":8887/customer_photo/".$_GET['bracod'].'_'.$tn[$x][3].'.png';
			//echo $dir2;
		else if(@file_get_contents($dir3)==true)
			$pho[$x]="http://".$ip.":8887/customer_photo/".$_GET['bracod'].'_'.$tn[$x][3].'.bmp';			
			//echo $dir3;
		else
			$pho[$x]="http://".$ip.":8887/customer_photo/noimage.png";
			//echo $dir4;
			$x=$x+1;
		}
		$tn1=json_encode($tn);
		echo $tn1;
		echo "||";
		$plalis=json_encode($pla);
		echo $plalis;
		echo "||";
		$occlis=json_encode($occ);
		echo $occlis;
		echo "||";
		$caslis=json_encode($cas);
		echo $caslis;
		echo "||";
		$prilis=json_encode($pri);
		echo $prilis;
		echo "||";
		$qualis=json_encode($qua);
		echo $qualis;
		echo "||";
		$photo=json_encode($pho);
		echo $photo;
}
else{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>