<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql1="select max(loanum) from installmentloan where typofloa='".$_GET['loanam']."' 
and bracod='".$_SESSION["branchcode"]."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_fetch_array($result1);
if($row1[0]==null)
	echo 1;		//0.Loanum	
else
	echo $row1[0]+1;	//0.loanum
echo "||";
//////////Getting interest percentange///////////////
$sql2="select loaint from loanmaster where typofloa=1 and loanameng='".$_GET['loanam']."' and 
bracod='".$_SESSION["branchcode"]."'";
$result2=mysqli_query($con,$sql2);
$rec=mysqli_fetch_array($result2);
echo $rec[0];	//1.loaint

mysqli_close($con);
?>