<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if(!empty($_GET["term"]))
	{
	 
	$sql="select prematded,loaondep,intonloa,panint,sbintaftday,sbint,dupcerfee 
	from mastertermdeposite where terdepnameng='".$_GET['term']."'
	and bracod='".$_SESSION["branchcode"]."'";
	 $result=mysqli_query($con,$sql);
	if($result)
	{
		$array1 = mysqli_fetch_array($result);
		echo $array1[0];  
		echo "||";
		echo $array1[1];  
		echo "||";
		echo $array1[2];  
		echo "||";
		echo $array1[3];  
		echo "||";
		echo $array1[4];  
		echo "||";
		echo $array1[5];  
		echo "||";
		echo $array1[6];  
		echo "||";
	}
else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
   }
   }
?>