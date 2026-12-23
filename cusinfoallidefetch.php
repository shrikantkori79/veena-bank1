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
		$photo=json_encode($pho);
		echo $photo;
}
else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>