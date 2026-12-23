<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
if($_GET['typofdep']==1)
{
$sql="select terdepnamkan from mastertermdeposite where terdepnameng='".$_GET['typofloa']."'";
$result=mysqli_query($con,$sql);
while($row2 = mysqli_fetch_array($result))
	   {
		echo $row2[0];
		echo "||";
	   }
}
else if($_GET['typofdep']==2)
	{
		$sql2="select fixdepnamkan from masterfd where fixdepnameng='".$_GET['typofloa']."'"; 
		$result=mysqli_query($con,$sql2);
	    while($row2 = mysqli_fetch_array($result))
	   {
		echo $row2[0];
		echo "||";
	   }
	}

	else if($_GET['typofdep']==3)
	{
		$sql2="select pigdepkan from masterpigmy where pigdepeng='".$_GET['typofloa']."'"; 
		$result=mysqli_query($con,$sql2);
	    while($row2 = mysqli_fetch_array($result))
	   {
		echo $row2[0];
		echo "||";
	   }
	}
	else if($_GET['typofdep']==4)
	{
		$sql2="select rddepkan from masterrd where rddepeng='".$_GET['typofloa']."'";
	$result=mysqli_query($con,$sql2);		
	    while($row2 = mysqli_fetch_array($result))
	   {
		echo $row2[0];
		echo "||";
	   }
	}
$y=0;	
	$clodat="1986-01-01";
$sql5="select loanum,cusid from depositeloannew where typofloa='".$_GET['typofloa']."'
and bracod='".$_SESSION['branchcode']."' and clodat='".$clodat."' order by loanum";
$result5=mysqli_query($con,$sql5);
$row5=mysqli_num_rows($result5);	
if($result5)
{
	while($array5 = mysqli_fetch_array($result5))
	{
		/* $sql6="select cusnameng from customer where cusid='".$array5[1]."' and
		bracod='".$_SESSION['branchcode']."'";
		$result6=mysqli_query($con,$sql6);
		$row6=mysqli_num_rows($result6);
		if($result6)
		{
			if($row6==1)
			{
				$arr=mysqli_fetch_array($result6);
				//4.Customer Name
				echo $arr[0];
				echo "||";
			}
			else
			{
				echo "No Name";
				echo "||";
			}
		} */
		//5.Loan Number
		echo  $array5[0];
		echo "||";		
	}
	$y=1;
}
if( $y==0)
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}  

mysqli_close($con);
?>