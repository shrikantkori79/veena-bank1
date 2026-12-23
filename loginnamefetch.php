<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
if($_GET['ref']==1)
{	
	$sql1="select lognam from userlogin where bracod='".$_GET['bcode']."' and lognam='".$_GET['lname']."'";
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	if($result1)
	{
		if($row1>0)
			echo "exist";
	}
}
else if($_GET['ref']==2)
{	
	$sql1="select allvouedi,alledi,alldatloc,allbacdatent,allvoutra,allmasset,allacccre,allusecre,allpasoffper,joidat,
	useadd,mobnum,pas,allcasent
	from userlogin where bracod='".$_GET['bcode']."' and lognam='".$_GET['lname']."'";
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	if($result1 && $row1>0)
	{
		$rec=mysqli_fetch_array($result1);
		echo $rec[0];
		echo "||";
		echo $rec[1];
		echo "||";
		echo $rec[2];
		echo "||";
		echo $rec[3];
		echo "||";
		echo $rec[4];
		echo "||";
		echo $rec[5];
		echo "||";
		echo $rec[6];
		echo "||";
		echo $rec[7];
		echo "||";
		echo $rec[8];
		echo "||";
		echo $rec[9];
		echo "||";
		echo $rec[10];
		echo "||";
		echo $rec[11];
		echo "||";
		//Displaying Images 1.photo  //12
		$dir1='http://'.$ip.':8887/user_photo/'.$_GET['bcode'].'_'.$_GET['lname'].'.jpg';
		$dir2='http://'.$ip.':8887/user_photo/'.$_GET['bcode'].'_'.$_GET['lname'].'.png';
		$dir3='http://'.$ip.':8887/user_photo/'.$_GET['bcode'].'_'.$_GET['lname'].'.bmp';
		$dir4='http://'.$ip.':8887/user_photo/noimage.png'; //default image
		if(@file_get_contents($dir1)==true)  
			echo "http://".$ip.":8887/user_photo/".$_GET['bcode'].'_'.$_GET['lname'].'.jpg';
		else if(@file_get_contents($dir2)==true) 
			echo "http://".$ip.":8887/user_photo/".$_GET['bcode'].'_'.$_GET['lname'].'.png';
		else if(@file_get_contents($dir3)==true) 
			echo "http://".$ip.":8887/user_photo/".$_GET['bcode'].'_'.$_GET['lname'].'.bmp';
		else
			echo "http://".$ip.":8887/user_photo/noimage.png";
		echo "||";
		
		//Displaying Images 2.Signature    //13
		$dir11='http://'.$ip.':8887/user_sign/'.$_GET['bcode'].'_'.$_GET['lname'].'.jpg';
		$dir21='http://'.$ip.':8887/user_sign/'.$_GET['bcode'].'_'.$_GET['lname'].'.png';
		$dir31='http://'.$ip.':8887/user_sign/'.$_GET['bcode'].'_'.$_GET['lname'].'.bmp';
		$dir41='http://'.$ip.':8887/user_sign/noimage.png'; //default image
		if(@file_get_contents($dir11)==true)  
			echo "http://".$ip.":8887/user_sign/".$_GET['bcode'].'_'.$_GET['lname'].'.jpg';
		else if(@file_get_contents($dir21)==true) 
			echo "http://".$ip.":8887/user_sign/".$_GET['bcode'].'_'.$_GET['lname'].'.png';
		else if(@file_get_contents($dir31)==true) 
			echo "http://".$ip.":8887/user_sign/".$_GET['bcode'].'_'.$_GET['lname'].'.bmp';
		else
			echo "http://".$ip.":8887/user_sign/noimage.png";
		echo "||";
		echo $rec[12];///////14
		echo "||";
		echo $rec[13];//15.allow for cash entry
	}
}
else if($_GET['ref']==3)
{
	$status=1;//means not present(Deactive)
		$sql1="update userlogin set status='".$status."'
		where lognam='".$_GET['lname']."' and bracod='".$_GET['bcode']."'";
			 $result1=mysqli_query($con,$sql1);
			 if($result1)
			 {
				echo 1;
			 }
			 else
			 {
				 $error=mysqli_error($con);
	             echo "<script> alert(\"$error\");</script>";
			 } 
}

mysqli_close($con);
?>