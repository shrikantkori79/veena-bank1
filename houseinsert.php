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
			$a2=$row[1];  // house no
			$a3=$row[2]; //place
			$a4=$row[3]; //type of construction
			$a5=$row[4];  // utar no
			
			$sql1="insert into fledgehouse(typofloa,uttnum,loanum,ownnam,hounum,
			pla,typofcon,valuation,valuator,bracod)
			values('".$_GET['loanamlis']."','".$a5."','".$_GET['loanum']."','".$a1."','".$a2."',
			'".$a3."','".$a4."','".$_GET['val']."','".$_GET['valt']."','".$_SESSION["branchcode"]."')";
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