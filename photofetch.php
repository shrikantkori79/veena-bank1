<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

if($_GET['ref']==1)
{
	//Displaying Images 1.photo
	$user=$_GET['user'];
	$user = str_replace(" ", "%20", $user);
	$dir1='http://'.$ip.':8887/user_photo/'.$user.'.jpg';
	$dir2='http://'.$ip.':8887/user_photo/'.$user.'.png';
	$dir3='http://'.$ip.':8887/user_photo/'.$user.'.bmp';
	$dir4='http://'.$ip.':8887/user_photo/noimage.png'; //default image

	if(@file_get_contents($dir1)==true)  //21
		echo 1;
	else if(@file_get_contents($dir2)==true) 
		echo 2;
	else if(@file_get_contents($dir3)==true) 
		echo 3;
	else
		echo 4;
	/* if(@getimagesize($dir1))  //21
		echo 1;
	else if(@getimagesize($dir2)) 
		echo 2;
	else if(@getimagesize($dir3)) 
		echo 3;
	else
		echo 4;   */
	echo "||";
	echo $ip;
	echo "||";
	//////////////GETTING A PERMISSION OF BACK DATE ENTRY OF USER//////////////////////
	$sql="select allbacdatent from userlogin where bracod='".$_GET['bracod']."' and lognam='".$_GET['usenam']."'";
	$res1=mysqli_query($con,$sql);
	$rec1=mysqli_fetch_array($res1);
	echo $rec1[0];
}

if($_GET['ref']==2)
{
	/////////SENDING A OTP TO USER WHENE BRANCH IS HAVING A OTP LOGIN PERMISSION////////////////////////////
	$sql="select otplog from branchmaster where bracod='".$_GET['bracod']."'";
	$res=mysqli_query($con,$sql);
	$rec=mysqli_fetch_array($res);
	if($rec[0]!=null && $rec[0]==1) //SEND A OTP
	{
		//Creating a data
		$username="pkpshattalli";
		$password="9449568283";
		$senderid="PKPSHA";
		///ACCESS FROM DATABASE OF USERLOGIN/////////////////
		//////////FECTCHING USER MOBILE NO//////////////////////
		$sql1="select mobnum from userlogin where bracod='".$_GET['bracod']."' and lognam='".$_GET['usenam']."'";
		$res1=mysqli_query($con,$sql1);
		$rec1=mysqli_fetch_array($res1);
		
		$mobileno=$rec1[0]; // A single number or a comma-seperated list of numbers
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < 8; $i++) 
		{
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		$otp=$randomString;
		$message = "OTP:One Time Password is:".$otp;
		// 612 chars or less
		$message = urlencode($message);
		$priority="ndnd";
		$stype="normal";
		$data = "user=".$username."&pass=".$password."&sender=".$senderid."&phone=".$mobileno."&text=".$message.
				"&priority=".$priority."&stype=".$stype;
		//API URL
		$url="http://bhashsms.com/api/sendmsg.php";
		// init the resource
		$ch = curl_init();
		curl_setopt_array($ch, array(
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
		  CURLOPT_POSTFIELDS => $data
			//,CURLOPT_FOLLOWLOCATION => true
		));
		//Ignore SSL certificate verification
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		//get response
		$output = curl_exec($ch);
		//Print error if any
		if(!(curl_errno($ch)))
		{
			$sql2="select * from otp_list where username='".$_GET['usenam']."' and bracod='".$_GET['bracod']."'";
			$res2=mysqli_query($con,$sql2);
			$row=mysqli_num_rows($res2);
			if($row>0)
			{
				$sql3="delete from otp_list where username='".$_GET['usenam']."' and bracod='".$_GET['bracod']."'";
				$res3=mysqli_query($con,$sql3);
			}
			$sql1="insert into otp_list(username,otp,bracod) values('".$_GET['usenam']."','".$otp."','".$_GET['bracod']."')";
			$res1=mysqli_query($con,$sql1);
			echo 1;
		}
		else
		{
			echo 'error:' . curl_error($ch);
		}
		curl_close($ch);
	}
}
	
mysqli_close($con);
?>