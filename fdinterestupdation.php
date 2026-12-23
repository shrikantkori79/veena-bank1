<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	$y=0;
	$sql2="select * from fdinterestreport where bracod='".$_SESSION["branchcode"]."'";
	$result2=mysqli_query($con,$sql2); 
	while($arr=mysqli_fetch_array($result2))
	{
			$sql="insert into fdprovision(typoffd,accnum,cernum,prodat,proamo,intamo,oldamo,
				creusenam,bracod) values('".$_GET['fixtyp']."','".$arr['accnum']."','".$arr['cernum']."','".$_GET['updat']."',
				'".$arr['proamo']."','".$arr['intamo']."','".$arr['oldamo']."','".$_SESSION["username"]."',
				'".$_SESSION["branchcode"]."')";
			$result=mysqli_query($con,$sql); 
			if($result)			
			$y=1;
	}
	if($y==1)
	{
		echo "Inserted";
		$sql="delete from fdinterestreport where bracod='".$_SESSION['branchcode']."'";
		$result=mysqli_query($con,$sql);
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}
} 
?>
