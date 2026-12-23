<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
	
$sql="select * from customer where cusid='".$_GET['cusid']."' and 
	bracod='".$_SESSION["branchcode"]."'";
$result=mysqli_query($con,$sql);
$row = mysqli_fetch_array($result);
$r1=mysqli_num_rows($result);	
if($r1==0)
{
	echo "incorrect";
}
else if($r1==1)
{
	echo  $row["cusnameng"];    //0
	echo "||";
	echo  $row["dob"];	 //1
	echo "||";
	echo  $row["qua"];	 //2
	echo "||";               
	echo  $row["pla"];	 //3
	echo "||";
	echo  $row["occ"];	 //4
	echo "||";
	echo  $row["cas"];	 //5
	echo "||";
	echo  $row["pri"];	 //6
	echo "||";
	echo  $row["mobnum"];	 //7
	echo "||";
	echo  $row["phonum"];	 //8
	echo "||";
	echo  $row["gen"];	 //9
	echo "||";
	echo  $row["aadcarnum"];	 //10
	echo "||";
	echo  $row["pancarnum"];	 //11
	echo "||";
	echo  $row["votcarnumorratcarnum"];	 //12
	echo "||";
	$sql6="select cusnameng from customer where cusid='".$row["intnum"]."' and bracod='".$_SESSION["branchcode"]."'";
	$result6=mysqli_query($con,$sql6);
	$row6 = mysqli_fetch_array($result6);
	if(!($row6[0]==null))
		echo  $row6[0];  //13
	else 
		echo  0; 
	echo "||";
	echo  $row["dirnam"];	 //14
	echo "||";
	$sql1="select quakan from qualification where quaeng='".$row["qua"]."'";
	$result1=mysqli_query($con,$sql1);
	$row1 = mysqli_fetch_array($result1);
	if(!($row1[0]==null))
		echo  $row1[0];  //15
	else 
		echo  0; 
	echo "||";
	$sql2="select plakan from place where plaeng='".$row["pla"]."'";
	$result2=mysqli_query($con,$sql2);
	$row2 = mysqli_fetch_array($result2);
	if(!($row2[0]==null))
		echo  $row2[0];  //16
	else 
		echo  0; 
	echo "||";               
	$sql3="select occkan from occupation where occeng='".$row["occ"]."'";
	$result3=mysqli_query($con,$sql3);
	$row3 = mysqli_fetch_array($result3);
	if(!($row3[0]==null))
		echo  $row3[0];  //17
	else 
		echo  0; 
	echo "||";
	$sql4="select caskan from caste where caseng='".$row["cas"]."'";
	$result4=mysqli_query($con,$sql4);
	$row4= mysqli_fetch_array($result4);
	if(!($row4[0]==null))
		echo  $row4[0];  //18
	else 
		echo  0; 
	echo "||";
	$sql5="select prikan from priority where prieng='".$row["pri"]."'";
	$result5=mysqli_query($con,$sql5);
	$row5 = mysqli_fetch_array($result5);
	if(!($row5[0]==null))
		echo  $row5[0];  //19
	else 
		echo  0; 
	echo "||";
	$sql6="select cusnamkan from customer where cusid='".$row["intnum"]."' and bracod='".$_SESSION["branchcode"]."'";
	$result6=mysqli_query($con,$sql6);
	$row6 = mysqli_fetch_array($result6);
	if(!($row6[0]==null))
		echo  $row6[0];  //20
	else 
		echo  0; 
	echo "||";
	$sql7="select dirnamkan from masterdirector where dirnameng='".$row["dirnam"]."' and bracod='".$_SESSION["branchcode"]."'";
	$result7=mysqli_query($con,$sql7);
	$row7 = mysqli_fetch_array($result7);
	if(!($row7[0]==null))
		echo  $row7[0];  //21
	else 
		echo  0; 
	echo "||";
	//Displaying Images 1.photo  //22
		/* $dir1='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$_GET['cusid'].'.jpg';
		$dir2='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$_GET['cusid'].'.png';
		$dir3='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$_GET['cusid'].'.bmp';
		$dir4='http://'.$ip.':8887/customer_photo/noimage.png'; //default image
		if(@file_get_contents($dir1)==true)  
			echo "http://".$ip.":8887/customer_photo/".$_SESSION["branchcode"].'_'.$_GET['cusid'].'.jpg';
		else if(@file_get_contents($dir2)==true) 
			echo "http://".$ip.":8887/customer_photo/".$_SESSION["branchcode"].'_'.$_GET['cusid'].'.png';
		else if(@file_get_contents($dir3)==true) 
			echo "http://".$ip.":8887/customer_photo/".$_SESSION["branchcode"].'_'.$_GET['cusid'].'.bmp';
		else
			echo "http://".$ip.":8887/customer_photo/noimage.png";
		echo "||";
		 */
		//Displaying Images 1.photo     //23
		/* $dir11='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$_GET['cusid'].'.jpg';
		$dir21='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$_GET['cusid'].'.png';
		$dir31='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$_GET['cusid'].'.bmp';
		$dir41='http://'.$ip.':8887/customer_sign/noimage.png'; //default image
		if(@file_get_contents($dir11)==true)  
			echo "http://".$ip.":8887/customer_sign/".$_SESSION["branchcode"].'_'.$_GET['cusid'].'.jpg';
		else if(@file_get_contents($dir21)==true) 
			echo "http://".$ip.":8887/customer_sign/".$_SESSION["branchcode"].'_'.$_GET['cusid'].'.png';
		else if(@file_get_contents($dir31)==true) 
			echo "http://".$ip.":8887/customer_sign/".$_SESSION["branchcode"].'_'.$_GET['cusid'].'.bmp';
		else
		 echo "http://".$ip.":8887/customer_sign/noimage.png"; */
}
mysqli_close($con);
?>