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
			$a1=$row[0]; //itenam
			$a2=$row[1];  //noofite 
			$a3=$row[2]; //golwei
			$a4=$row[3]; //kacwei
			$a5=$row[4];  //totwei
			
			$sql1="insert into fledgegold(typofloa,loanum,ownnam,itenam,numofite,golwei,
			kacwei,netwei,pergraval,pacnum,valuator,bracod)
			values('".$_GET['loanamlis']."','".$_GET['loanum']."','".$_GET['ownnam']."',
			'".$a1."','".$a2."','".$a3."','".$a4."','".$a5."','".$_GET['totvalpergra']."',
			'".$_GET['pacnum']."','".$_GET['valnam']."','".$_SESSION["branchcode"]."')";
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