<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$status=1; //Exist Branch Select	
$sql="select branameng from branchmaster where bracod='".$_GET['bcode']."' and sta='".$status."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
if($row==0)
	echo "incorrect";
else 
{
	$array = mysqli_fetch_array($result);
	echo  $array[0];  //0.Branch Name
}
echo "||";
}

//Fetching customer Id with respective Branch Code
$sql1="select cusid from customer where bracod='".$_GET['bcode']."' order by cusid";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	$x=0;
	while($array1 = mysqli_fetch_array($result1))
	{
		$cusid1[$x]=$array1[0];
		$x++;
	}
	$cusid=json_encode($cusid1);
	echo $cusid;      //1.cusid
	echo "||";
}

//Fetching Customer Eng Name with respective Branch Code
$sql2="select cusnameng from customer where bracod='".$_GET['bcode']."' order by cusnameng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	$x=0;
	while($array2 = mysqli_fetch_array($result2))
	{
		$cusnam1[$x]=$array2[0];
		$x++;
	}
	$cusnam=json_encode($cusnam1);
	echo $cusnam;     //2.cusnam
	echo "||";
}
//Fetching Customer Kan Name with respective Branch Code
$sql2="select cusnamkan,cusid from customer where bracod='".$_GET['bcode']."' order by cusnamkan";
//echo $sql2."||";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	$x=0;
	while($array2 = mysqli_fetch_array($result2))
	{
		$cusnam2[$x]=$array2[0];
		$cusid2[$x]=$array2[1];
		$x++;
	}
	$cusnamkan=json_encode($cusnam2);
	echo $cusnamkan;     //3.cusnamkan
	echo "||";
	$cusidkan=json_encode($cusid2);
	echo $cusidkan;     //4.cusid
	echo "||";
}
mysqli_close($con);
?>