<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select * from lonee";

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
			/* echo $tn[$x][1];
			echo "||"; */
			//Displaying Images 1.photo
		$dir1='photos/'.$tn[$x][4].'.jpg';
		$dir2='photos/'.$tn[$x][4].'.png';
		$dir3='photos/'.$tn[$x][4].'.bmp';
		$dir4='photos/noimage.png'; //default image
		if(@file_get_contents($dir1)==true)  //21
		$pho[$x]=$dir1;
			//echo $dir1;
		else if(@file_get_contents($dir2)==true) 
			$pho[$x]=$dir2;
			//echo $dir2;
		else if(@file_get_contents($dir3)==true)
			$pho[$x]=$dir3;			
			//echo $dir3;
		else
			$pho[$x]=$dir4;
			//echo $dir4;
			$x=$x+1;
		}
		 //$tn1=json_encode($tn);
		echo $tn[1][1]; 
		echo "||"; 
		/*  $photo=json_encode($pho);
		echo $photo;  */
}
else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>