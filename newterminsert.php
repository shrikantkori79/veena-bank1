<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if((!empty($_POST["terdepnameng"])) && ($_POST["sta"]==1))
 {
	 
	 $novalue=0;
	 
	$sql="insert into mastertermdeposite(terdepnameng,terdepnamkan,prematded,loaondep,intonloa,
	panint,sbintaftday,sbint,dupcerfee,bracod)
	values('".$_POST['terdepnameng']."','".$_POST['terdepnamkan']."',
	'".$novalue."','".$novalue."',
	'".$novalue."','".$novalue."','".$novalue."',
	'".$novalue."','".$novalue."','".$_SESSION["branchcode"]."')";

	/* for($i=1;$i<12;$i++)
	 {
		$sql1="insert into terminterest(terdepnameng,namofsla,interest,dat,bracod)
		values('".$_POST['terdepnameng']."','".$i."','".$_POST['inter'.$i]."','".$_POST['datofint']."','".$_SESSION["branchcode"]."')";
		 $result1=mysqli_query($con,$sql1);
	 } */
	 $result=mysqli_query($con,$sql);
	

if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	//echo "<script> window.location.href='terdepmas.php';</script>";
}
else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
   }
   echo "<script> window.location.href='terdepmas.php';</script>";
   }
?>