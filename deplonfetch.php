<?php
include 'connection.php';

//if($_GET['dep']=="TERM DEPOSITE")
if($_GET['dep']==1)
{
	$sql1="select terdepnameng from mastertermdeposite  order by terdepnameng";
	$result1=mysqli_query($con,$sql1);
	$r1=mysqli_num_rows($result1);	
	while($row1 = mysqli_fetch_array($result1))
	{
		echo $row1[0];
		echo "||";
	}
}
else if($_GET['dep']==2)  //"FIXED DEPOSITE"
{
	$sql2="select fixdepnameng from masterfd  order by fixdepnameng";
	$result2=mysqli_query($con,$sql2);
	while($row2 = mysqli_fetch_array($result2))
	{
		echo $row2[0];
		echo "||";
	}
}	
else if($_GET['dep']==3)  //"PIGMY DEPOSITE"
{
	$sql4="select pigdepeng from masterpigmy  order by pigdepeng";
	$result4=mysqli_query($con,$sql4);
	while($row4 = mysqli_fetch_array($result4))
	{
		echo $row4[0];
		echo "||";
	 }
}
else if($_GET['dep']==4)  //"PIGMY DEPOSITE"
{
	$sql5="select rddepeng from masterrd  order by rddepeng";
	$result5=mysqli_query($con,$sql5);
	while($row5 = mysqli_fetch_array($result5))
	{
		echo $row5[0];
		echo "||";
	} 
}
else
{
	$error=mysqli_error($con);
	echo $error;
}	
?>