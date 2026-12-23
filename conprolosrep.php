<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	

//Selecting Report Sub-Heads 
$sql9="select engnam,kannam from report_heads";
$result9=mysqli_query($con,$sql9);
$i=0;
while($res9=mysqli_fetch_array($result9))
{
	$engnam[$i]=$res9[0];
	$kannam[$i]=$res9[1];
	$i++;
} 

//Clearing profitloss table
$sql="delete from profitloss";
$result=mysqli_query($con,$sql);

$brasql="select bracod from branchmaster where sta=1 order by bracod";
$braque=mysqli_query($con,$brasql);
while($brares=mysqli_fetch_array($braque))
{
	$_GET['bracod']=$brares[0];
	include 'prolosrep.php';
}///////END OF BRANCH CODE LOOP//////////////


include 'connection.php';
$sql="select * from profitloss where (credit<>0 or debit<>0)";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
if($row>0)
	echo "inserted";
else if($row==0)
	echo 0;
else
{
	$error=mysqli_error($con);
	echo $error;
}
    echo "||";	
mysqli_close($con);
?>