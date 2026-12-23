<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql2="select mintraamo,maxtraamo from mastersb where deptypeng='".$_GET['typofsb']."'
	and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
		$row1=mysqli_num_rows($result2);
if($result2)
{
	if($row1==1)
	{
		$arr1=mysqli_fetch_array($result2);
		echo $arr1[0];
		echo "||";
		echo $arr1[1];
		echo "||";
	}
}
$clodat="1986-01-01";
$sql="select accnum,cusid from depositsbnew where typofsb='".$_GET['typofsb']."'
and bracod='".$_SESSION['branchcode']."' and clodat='".$clodat."' order by accnum";
$result=mysqli_query($con,$sql);
$row2=mysqli_num_rows($result);	
if($result)
{
	while($array = mysqli_fetch_array($result))
	{
		/* $sql1="select cusnameng from customer where cusid='".$array[1]."' and
		bracod='".$_SESSION['branchcode']."'";
		$result1=mysqli_query($con,$sql1);
		$row2=mysqli_num_rows($result1);
		if($result1)
		{
			if($row2==1)
			{
				$arr=mysqli_fetch_array($result1);
				//Customer Name
				echo $arr[0];	
			}
			else
				echo "No Name";
		}
		echo "||"; */
		//Account Number
		echo  $array[0];
		echo "||";
		
		//Displaying Images 1.photo
		/* $dir1='customer_photo/'.$_SESSION['branchcode'].'_'.$array[1].'.jpg';
		$dir2='customer_photo/'.$_SESSION['branchcode'].'_'.$array[1].'.png';
		$dir3='customer_photo/'.$_SESSION['branchcode'].'_'.$array[1].'.bmp';
		$dir4='customer_photo/noimage.png'; //default image
		if(@file_get_contents($dir1)==true)  //21
			echo $dir1;
		else if(@file_get_contents($dir2)==true) 
			echo $dir2;
		else if(@file_get_contents($dir3)==true) 
			echo $dir3;
		else
			echo $dir4;
		echo "||"; */
		
		//Displaying Images 1.photo
		/* $dir11='customer_sign/'.$_SESSION['branchcode'].'_'.$array[1].'.jpg';
		$dir21='customer_sign/'.$_SESSION['branchcode'].'_'.$array[1].'.png';
		$dir31='customer_sign/'.$_SESSION['branchcode'].'_'.$array[1].'.bmp';
		$dir41='customer_sign/noimage.png'; //default image
		if(@file_get_contents($dir11)==true)  //22
			echo $dir11;
		else if(@file_get_contents($dir21)==true) 
			echo $dir21;
		else if(@file_get_contents($dir31)==true) 
			echo $dir31;
		else
			echo $dir41;
		echo "||"; */
	}
}
 else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
} 
mysqli_close($con);
?>