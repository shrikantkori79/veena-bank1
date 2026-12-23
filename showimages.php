<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$user=$_SESSION['branchcode'].'_'.$_GET['cusid'];
	
		//Displaying Images 1.photo
		$dir1='http://'.$ip.':8887/customer_photo/'.$user.'.jpg';
		$dir2='http://'.$ip.':8887/customer_photo/'.$user.'.png';
		$dir3='http://'.$ip.':8887/customer_photo/'.$user.'.bmp';
		$dir4='http://'.$ip.':8887/customer_photo/noimage.png'; //default image
		if(@file_get_contents($dir1)==true)  //21
			echo "http://".$ip.":8887/customer_photo/".$user.".jpg";
		else if(@file_get_contents($dir2)==true) 
			echo "http://".$ip.":8887/customer_photo/".$user.".png";
		else if(@file_get_contents($dir3)==true) 
			echo "http://".$ip.":8887/customer_photo/".$user.".bmp";
		else
			echo "http://".$ip.":8887/customer_photo/noimage.png";
		echo "||";
		
		//Displaying Images 1.photo
		$dir11='http://'.$ip.':8887/customer_sign/'.$user.'.jpg';
		$dir22='http://'.$ip.':8887/customer_sign/'.$user.'.png';
		$dir33='http://'.$ip.':8887/customer_sign/'.$user.'.bmp';
		$dir44='http://'.$ip.':8887/customer_sign/noimage.png'; //default image
		if(@file_get_contents($dir11)==true)  //21
			echo "http://".$ip.":8887/customer_sign/".$user.".jpg";
		else if(@file_get_contents($dir22)==true) 
			echo "http://".$ip.":8887/customer_sign/".$user.".png";
		else if(@file_get_contents($dir33)==true) 
			echo "http://".$ip.":8887/customer_sign/".$user.".bmp";
		else
			echo "http://".$ip.":8887/customer_sign/noimage.png";
mysqli_close($con);
?>