<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql="select credit,debit from sbtra where typofsb='".$_GET['sbdep']."' and 
accnum='".$_GET['datalist']."' and bracod='".$_SESSION['branchcode']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	$cre=0;
	$dep=0;
	$oldbal=0;
	while($array = mysqli_fetch_array($result))
	{
		$cre=$cre+$array[0];
		$dep=$dep+$array[1];
	}
	$oldbal=$cre-$dep;
	echo $oldbal;	//0.old Balance
	echo "||";
	
	$sql1="select cusid from depositsbnew where typofsb='".$_GET['sbdep']."'
	and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['datalist']."'";
	$result1=mysqli_query($con,$sql1);
	$row= mysqli_fetch_array($result1);
	//Displaying Images 1.photo  //22
		/* $dir1='http://'.$ip.':8887/customer_photo/'.$_SESSION["branchcode"].'_'.$row[0].'.jpg';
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
			echo "http://".$ip.":8887/customer_photo/noimage.png";*/
		echo "||"; 
		
		//Displaying Images 1.photo     //23
		/* $dir11='http://'.$ip.':8887/customer_sign/'.$_SESSION["branchcode"].'_'.$row[0].'.jpg';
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
	 $sql2="select cusnameng from customer where cusid='".$row[0]."' and bracod='".$_SESSION['branchcode']."'";
		$result2=mysqli_query($con,$sql2);
		$row2= mysqli_fetch_array($result2);
		if($row2[0])
			echo $row2[0];   //3.customer Name
		else
			echo "no name";
		echo "||";
		echo $row[0]; //4.Customer ID
		
		/////////Checking whether customer block or not///////////////////
		$cusid=$row[0];
		$sql3="select * from customerblocklist where cusid='".$cusid."' and 
		bracod='".$_SESSION['branchcode']."' and sb=1";
		$result3=mysqli_query($con,$sql3);
		$row3=mysqli_num_rows($result3);
		echo "||";
		echo $row3;   //5.block or not 
}
 else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
} 
mysqli_close($con);
?>