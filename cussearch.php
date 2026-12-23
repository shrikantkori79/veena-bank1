<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select * from customer where cusid='".$_GET['id']."' and 
bracod='".$_SESSION["branchcode"]."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array["dob"];	//0.
		echo "||";
		echo  $array["addr1"];	//1.
		echo "||";
		echo  $array["addr2"];	//2.
		echo "||";
		echo  $array["addr3"];	//3.
		echo "||";
		echo  $array["pla"];	//4.
		echo "||";
		echo  $array["occ"];	//5.
		echo "||";
		echo  $array["cas"];	//6.
		echo "||";
		echo  $array["pri"];	//7.
		echo "||";
		echo  $array["gen"];	//8.
		echo "||";
		echo  $array["qua"];	//9.
		echo "||";
		echo  $array["mobnum"];	//10.
		echo "||";
		echo  $array["phonum"];	//11.
		echo "||";
		echo  $array["pancarnum"];	//12.
		echo "||";
		echo  $array["aadcarnum"];	//13.
		echo "||";
		echo  $array["votcarnumorratcarnum"];	//14.
		echo "||";
		echo  $array["nomnameng"];	//15.
		echo "||";
		echo  $array["relwitcuseng"];	//16.
		echo "||";
		echo  $array["intnum"];	//17.
		echo "||";
		$sql1="select cusnameng,cusnamkan from customer where cusid='".$array[20]."' and bracod='".$_SESSION["branchcode"]."'";
		$result1=mysqli_query($con,$sql1);
		if($result1)
		{
			if(mysqli_num_rows($result1)==1)
			{
				$row=mysqli_fetch_array($result1);
				echo $row[0];	//18
				echo "||";
				$cusnamkan=$row[1];
			}
			else if(mysqli_num_rows($result1)==0)
			{
				echo 0;
				echo "||";
				$cusnamkan=0;
			}
		}
		
		echo  $array["dirnam"];	//19
		echo "||";
		echo  $array["cusnameng"];	//20
		echo "||";
		//Displaying Images 
		$user=$_SESSION['branchcode'].'_'.$_GET['id'];
	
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
		echo "||";
		
		//Customer kan name 
		echo $array[22];  //23
	}
}
mysqli_close($con);
?>