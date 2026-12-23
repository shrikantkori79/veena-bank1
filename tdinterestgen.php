<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

//////////////Calculating Months between Two Months//////////////////
/* $diff=date_diff($dat1,$dat2);
$day=$diff->format("%a"); */
$witdat="1986-01-01";
$sql1="select * from deposittermnew where typofterm='".$_GET['tertyp']."' and bracod='".$_SESSION['branchcode']."' and
(witdat='".$witdat."' or witdat>'".$_GET['tilldat']."') and intdat<='".$_GET['tilldat']."' and deptyp=1";
$result1=mysqli_query($con,$sql1);	
$row1=mysqli_num_rows($result1);
if($result1 && ($row1>0))
{
	$x=0;
	while($arr1=mysqli_fetch_assoc($result1))
	{
		$accnum=$arr1["accnum"];
		$cernum=$arr1["cernum"];
		$depamo=$arr1["depamo"];
		$depint=$arr1["intper"]+$arr1["extintper"];   //int%+extra%
		$cusid=$arr1["cusid"];
		$intappdat=date_create($arr1["intdat"]);
		$matdat=date_create($arr1["matdat"]);
		$tilldat=date_create($_GET['tilldat']);
		if($matdat<$tilldat)
			$diff=date_diff($intappdat,$matdat);
		else
			$diff=date_diff($intappdat,$tilldat);
		$days=$diff->format("%R%a");
		////////////CALCULATING INTEREST///////////
		$interest=round(($depamo*$days*$depint)/36500);
		///////////Fecthing customer name from customer table///////////////////////
		$sql4="select cusnameng from customer where bracod='".$_SESSION['branchcode']."' and cusid='".$cusid."'";
		$result4=mysqli_query($con,$sql4);
		$row=mysqli_num_rows($result4);
		if($result4)
		{
			if($row>0)
			{
				$arr4=mysqli_fetch_array($result4);
				$cusnam=$arr4[0];
			}
			else
			$cusnam="No Name";	
		}
		///////////////////////Putting data to Data record/////////////////////
		if($days>0)
		{
			$tn[$x][0]=$accnum;
			$tn[$x][1]=$cusnam;
			$tn[$x][2]=$cernum;
			$tn[$x][3]=$arr1["intdat"];
			$tn[$x][4]=$depamo;
			$tn[$x][5]=$days;
			$tn[$x][6]=$depint;
			$tn[$x][7]=$interest;
			$tn[$x][8]=$interest+$depamo; 
			$x++;
		}
	}//end of main while loop
	    $tn1=json_encode($tn);
		echo $tn1;   	
} 
else if(mysqli_error($con))
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
else
echo "null";	

mysqli_close($con);
?>