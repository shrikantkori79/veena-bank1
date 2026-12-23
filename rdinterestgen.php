<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$clodat="1986-01-01";	
$sql="select * from depositrdnew where typofrd='".$_GET['rdtyp']."' and  bracod='".$_SESSION["branchcode"]."'
and clodat='".$clodat."' and depdat<='".$_GET['tilldat']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	$x=0;
	while($array = mysqli_fetch_assoc($result))
	{
		$cusid=$array["cusid"];
		$accnum=$array["accnum"];
		$agenum=$array["agenum"];
		$cernum=$array["cernum"];
		$intper=$array["intper"];
		$extper=$array["extintper"];
		$interest=0;
		$totint=$intper+$extper;
		$depdat=date_create($array["depdat"]);
		$matdat=date_create($array["matdat"]);
		$tilldat=date_create($_GET['tilldat']);
		 if($matdat<$tilldat)
		{
			$diff=date_diff($depdat,$matdat);
			$stadat=$depdat;
			$enddat=$matdat;
		}
		else
		{
			$diff=date_diff($depdat,$tilldat);
			$stadat=$depdat;
			$enddat=$tilldat;
		} 
		$depdate=$array["depdat"];
		$tradat=$depdate;
		$condat=date_create("1986-01-01");
		$intear=0;
		$totdep=0;
		while($condat<=$enddat)
		{
			//echo $accnum." = ".$tradat." || ";
			////////////////////////////////////CREDIT///////////////////////////////////			
			$sql2="select credit from rddeposit where typofrd='".$_GET['rdtyp']."' 
			and accnum='".$accnum."'  and  bracod='".$_SESSION['branchcode']."' and cernum='".$cernum."' and
			agenum='".$agenum."' and enddat='".$tradat."' ";
			$result2=mysqli_query($con,$sql2);
			if($result2)
			{
				$array2 = mysqli_fetch_array($result2);
				$credit=0;
				$credit=$array2[0];
				//echo $credit."||";
				if($credit>0)
				{
					$totdep=$totdep+$credit;
					$intear=(($totdep+$intear)*$totint/1200)+$intear;
				}
			}
			///////////////UPDATING ENDDATE//////////////
			$tradat=date_create($tradat);
			$tradat->modify('+30 day');
			$tradat=$tradat->format("Y-m-d");
			$condat=date_create($tradat);
		}////////End of Month while loop
		
		//////////////CALCULATING INTEREST/////////////////
		if($intear>=0)
		$interest=round($intear);
		//////////////////////FINDING TOTAL DEPOSIT////////////////////////////////////////
		$sql3="select sum(credit) from rddeposit where typofrd='".$_GET['rdtyp']."' 
			and accnum='".$accnum."'  and  bracod='".$_SESSION['branchcode']."' and cernum='".$cernum."' and
			agenum='".$agenum."' and tradat<='".$_GET['tilldat']."' ";
		$result3=mysqli_query($con,$sql3);
		$array3 = mysqli_fetch_array($result3);
		if($array3[0]==null)
			$cretot=0;
		else
			$cretot=$array3[0];
			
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
		 if($cretot>0)
		{		
			$tn[$x][0]=$accnum;
			$tn[$x][1]=$cusnam;
			$tn[$x][2]=$agenum;
			$tn[$x][3]=$cernum;
			$tn[$x][4]=$array["depdat"]; //depdate
			$tn[$x][5]=$cretot;  //Tot credited amt
			$tn[$x][6]=$totint;
			$tn[$x][7]=$interest;  //interest amt
			$tn[$x][8]=$interest+$cretot; //int+totcreamt
			$x++;
		} 
	}////////////End of while loop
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