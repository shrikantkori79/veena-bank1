<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
else
{
	$clodat="1986-01-01";
$sql1="select cusid from depositpigmynew where agenum='".$_GET['agenum']."' and
 typofpig='".$_GET['typofpig']."' and bracod='".$_SESSION['branchcode']."' and 
 accnum='".$_GET['accnum']."' and clodat='".$clodat."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{
	while($array1 = mysqli_fetch_array($result1))
	{
		$sql2="select cusnameng from customer where cusid='".$array1[0]."' and
		bracod='".$_SESSION['branchcode']."'";
		$result2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($result2);
		if($result2)
		{
			if($row2>0)
			{
				$arr=mysqli_fetch_array($result2);
				//Customer Name
				echo $arr[0];
				echo "||";
			}
			else
			{
				echo "no name";
				echo "||";
			}
		}
		
		//Displaying Images 1.photo  //22
		 /* $dir1='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$cusid.'.jpg';
		$dir2='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$cusid.'.png';
		$dir3='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$cusid.'.bmp';
		$dir4='http://'.$ip.':8887/customer_photo/noimage.png'; //default image
		if(@file_get_contents($dir1)==true)  
			echo "http://".$ip.":8887/customer_photo/".$_SESSION["branchcode"].'_'.$cusid.'.jpg';
		else if(@file_get_contents($dir2)==true) 
			echo "http://".$ip.":8887/customer_photo/".$_SESSION["branchcode"].'_'.$cusid.'.png';
		else if(@file_get_contents($dir3)==true) 
			echo "http://".$ip.":8887/customer_photo/".$_SESSION["branchcode"].'_'.$cusid.'.bmp';
		else
			echo "http://".$ip.":8887/customer_photo/noimage.png"; */
	//////////checking this customer is blocked or not//////////////////////////
	$cusid=$array1[0];
	$sql3="select * from customerblocklist where cusid='".$cusid."' and 
	bracod='".$_SESSION['branchcode']."' and pigmy=1";
	$result3=mysqli_query($con,$sql3);
	$row3=mysqli_num_rows($result3);
	echo $row3;   //1.block or not
	////////////////////////////////////////////////////////////////////////////
		echo "||"; 
		
		//Displaying Images 1.photo     //23
		/*  $dir11='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$cusid.'.jpg';
		$dir21='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$cusid.'.png';
		$dir31='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$cusid.'.bmp';
		$dir41='http://'.$ip.':8887/customer_sign/noimage.png'; //default image
		if(@file_get_contents($dir11)==true)  
			echo "http://".$ip.":8887/customer_sign/".$_SESSION["branchcode"].'_'.$cusid.'.jpg';
		else if(@file_get_contents($dir21)==true) 
			echo "http://".$ip.":8887/customer_sign/".$_SESSION["branchcode"].'_'.$cusid.'.png';
		else if(@file_get_contents($dir31)==true) 
			echo "http://".$ip.":8887/customer_sign/".$_SESSION["branchcode"].'_'.$cusid.'.bmp';
		else
		 echo "http://".$ip.":8887/customer_sign/noimage.png"; */
		echo "||";
		
		echo $cusid;	//Customer ID
			echo "||";
	}
}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	} 
}
mysqli_close($con);
?>