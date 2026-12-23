<?php
include 'session.php';
 include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	 $arr=json_decode($_GET['array']);
	 if(is_array($arr))
	{
		foreach($arr as $row)
		{
			$a1=$row[0]; //owner name
			$a2=$row[1];  // vehnam
			$a3=$row[2]; //place
			$a4=$row[3]; //modyea
			$a5=$row[4];  //chenum
			$a6=$row[5];  //shonam
			$a7=$row[6];  //insnam	
			$a8=$row[7];  //insamo
			$a9=$row[8];  //insdat
			$a10=$row[9];  //insduedat
			$a11=$row[10];  //usetyp
			
			$sql1="insert into fledgevehical(typofloa,loanum,ownnam,pla,vehnam,
			modyer,chenum,shonam,usetyp,insnam,insamo,insdat,insduedat,bracod)
			values('".$_GET['loanamlis']."','".$_GET['loanum']."','".$a1."','".$a2."',
			'".$a3."','".$a4."','".$a5."','".$a6."','".$a11."','".$a7."','".$a8."','".$a9."',
			'".$a10."','".$_SESSION["branchcode"]."')";
			$result1=mysqli_query($con,$sql1); 
        }
	if($result1)
	{			
	echo"inserted";
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}
		
	}
 } 