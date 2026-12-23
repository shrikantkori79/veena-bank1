<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$witdat="1986-01-01";
$sql="select cusid  from deposittermnew where typofterm='".$_GET['typofterdep']."'
and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['accnum']."'";
$result=mysqli_query($con,$sql);
$row2=mysqli_num_rows($result);	
if($result)
{
	$row = mysqli_fetch_array($result);
	//////////checking this customer is blocked or not//////////////////////////
	$cusid=$row[0];
	$sql3="select * from customerblocklist where cusid='".$cusid."' and 
	bracod='".$_SESSION['branchcode']."' and td=1";
	$result3=mysqli_query($con,$sql3);
	$row3=mysqli_num_rows($result3);
	echo $row3;   //0.block or not
	////////////////////////////////////////////////////////////////////////////
	//Displaying Images 1.photo  //22
		/*  $dir1='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$row[0].'.jpg';
		$dir2='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$row[0].'.png';
		$dir3='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$row[0].'.bmp';
		$dir4='http://'.$ip.':8887/customer_photo/noimage.png'; //default image
		if(@file_get_contents($dir1)==true)  
			echo "http://".$ip.":8887/customer_photo/".$_SESSION["branchcode"].'_'.$row[0].'.jpg';
		else if(@file_get_contents($dir2)==true) 
			echo "http://".$ip.":8887/customer_photo/".$_SESSION["branchcode"].'_'.$row[0].'.png';
		else if(@file_get_contents($dir3)==true) 
			echo "http://".$ip.":8887/customer_photo/".$_SESSION["branchcode"].'_'.$row[0].'.bmp';
		else
			echo "http://".$ip.":8887/customer_photo/noimage.png"; */
		echo "||"; 
		
		//Displaying Images 1.photo     //23
		/*  $dir11='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$row[0].'.jpg';
		$dir21='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$row[0].'.png';
		$dir31='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$row[0].'.bmp';
		$dir41='http://'.$ip.':8887/customer_sign/noimage.png'; //default image
		if(@file_get_contents($dir11)==true)  
			echo "http://".$ip.":8887/customer_sign/".$_SESSION["branchcode"].'_'.$row[0].'.jpg';
		else if(@file_get_contents($dir21)==true) 
			echo "http://".$ip.":8887/customer_sign/".$_SESSION["branchcode"].'_'.$row[0].'.png';
		else if(@file_get_contents($dir31)==true) 
			echo "http://".$ip.":8887/customer_sign/".$_SESSION["branchcode"].'_'.$row[0].'.bmp';
		else
		 echo "http://".$ip.":8887/customer_sign/noimage.png"; */
	 echo "||";
	 //customer name
	 $sql2="select cusnameng from customer where cusid='".$row[0]."' and
		bracod='".$_SESSION['branchcode']."'";
		$result2=mysqli_query($con,$sql2);
		$row3= mysqli_fetch_array($result2);
		if($row3[0])
		echo $row3[0];
	else
		echo "no name"; 
echo "||";
echo $row[0];	//Customer ID
echo "||";

$sql5="select cernum  from deposittermnew where typofterm='".$_GET['typofterdep']."'
and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['accnum']."' and
witdat='".$witdat."' order by cernum";
$result5=mysqli_query($con,$sql5);
while($row2 = mysqli_fetch_array($result5))
	{
				//Certificate  Number
				if($row2[0]!=null)
					echo $row2[0];
				else
					echo "";
				echo "||";
	}	
}
 else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
} 
mysqli_close($con);
?>