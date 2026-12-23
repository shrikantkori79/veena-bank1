<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select * from customer where cusnameng='".$_GET['cusnam1']."' and 
	bracod='".$_SESSION["branchcode"]."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array["cusid"];
		echo "||";
		echo  $array["dob"];
		echo "||";
		echo  $array["qua"];
		echo "||";
		echo  $array["pla"];
		echo "||";
		echo  $array["occ"];
		echo "||";
		echo  $array["cas"];
		echo "||";
		echo  $array["pri"];
		echo "||";
		echo  $array["mobnum"];
		echo "||";
		echo  $array["phonum"];
		echo "||";
		echo  $array["gen"];
		echo "||";
		echo  $array["aadcarnum"];
		echo "||";
		echo  $array["pancarnum"];
		echo "||";
		echo  $array["votcarnumorratcarnum"];
		echo "||";
		$sql6="select cusnameng from customer where cusid='".$array["intnum"]."' and bracod='".$_SESSION["branchcode"]."'";
		$result6=mysqli_query($con,$sql6);
		$row6 = mysqli_fetch_array($result6);
		if(!($row6[0]==null))
			echo  $row6[0];  //13
		else 
			echo  0; 
		echo "||";
		echo  $array["dirnam"];
		echo " || ";
	//Displaying Images 1.photo  //29
		/* $dir1='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$array["cusid"].'.jpg';
		$dir2='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$array["cusid"].'.png';
		$dir3='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$array["cusid"].'.bmp';
		$dir4='http://'.$ip.':8887/customer_photo/noimage.png'; //default image
		if(@file_get_contents($dir1)==true)  
			echo "http://".$ip.":8887/customer_photo/".$_SESSION["branchcode"].'_'.$array["cusid"].'.jpg';
		else if(@file_get_contents($dir2)==true) 
			echo "http://".$ip.":8887/customer_photo/".$_SESSION["branchcode"].'_'.$array["cusid"].'.png';
		else if(@file_get_contents($dir3)==true) 
			echo "http://".$ip.":8887/customer_photo/".$_SESSION["branchcode"].'_'.$array["cusid"].'.bmp';
		else
			echo "http://".$ip.":8887/customer_photo/noimage.png";
		echo "||"; */
		
		//Displaying Images 2.Signature     //23
		/* $dir11='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$array["cusid"].'.jpg';
		$dir21='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$array["cusid"].'.png';
		$dir31='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$array["cusid"].'.bmp';
		$dir41='http://'.$ip.':8887/customer_sign/noimage.png'; //default image
		if(@file_get_contents($dir11)==true)  
			echo "http://".$ip.":8887/customer_sign/".$_SESSION["branchcode"].'_'.$array["cusid"].'.jpg';
		else if(@file_get_contents($dir21)==true) 
			echo "http://".$ip.":8887/customer_sign/".$_SESSION["branchcode"].'_'.$array["cusid"].'.png';
		else if(@file_get_contents($dir31)==true) 
			echo "http://".$ip.":8887/customer_sign/".$_SESSION["branchcode"].'_'.$array["cusid"].'.bmp';
		else
			echo "http://".$ip.":8887/customer_sign/noimage.png"; */
	}
}
mysqli_close($con);
?>