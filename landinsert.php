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
			$a1=$row[0]; //land/owner name
			$a2=$row[1];  // place
			$a3=$row[2]; //acre
			$a4=$row[3]; //gunta
			$a5=$row[4];  // landtype
			$a6=$row[5]; //crop
			$a7=$row[6]; //valuation
			$a8=$row[7];  // survey no
			$a9=$row[8];  // Uttar no
			
			$sql1="insert into fledgeland(typofloa,loanum,lanownnam,pla,accr,gun,irrnonirr,cro,
			valuation,surnum,valuator,bracod,uttnum)
			values('".$_GET['loanamlis']."','".$_GET['loanum']."','".$a1."','".$a2."',
			'".$a3."','".$a4."','".$a5."','".$a6."','".$a7."','".$a8."',
			'".$_GET['valt']."','".$_SESSION["branchcode"]."','".$a9."')";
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