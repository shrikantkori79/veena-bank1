<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$clodat="1986-01-01";	
$sql="select * from depositpigmynew where typofpig='".$_GET['pigtyp']."' and  bracod='".$_SESSION["branchcode"]."'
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
		$intper=$array["intper"];
		$extper=$array["extintper"];
		$totint=$intper+$extper;
		$depdat=date_create($array["depdat"]);
		$matdat=date_create($array["matdat"]);
		$tilldat=date_create($_GET['tilldat']);
		$interest=0;
		$creint=0;
		$debint=0;
		$days=0;
		 if($matdat<$tilldat)
		{
			$diff=date_diff($depdat,$matdat);
			$stadat=$array["depdat"];
			$enddat=$array["matdat"];
		}
		else
		{
			$diff=date_diff($depdat,$tilldat);
			$stadat=$array["depdat"];
			$enddat=$_GET['tilldat'];
		} 
		/* $diff=date_diff($depdat,$matdat);
			$stadat=$array[1];
			$enddat=$array[13]; */
			
		$days=$diff->format("%R%a");
		$totdays=$diff->format("%R%a");
		///////////////FINDING DAILY DEPOSITE TO PIGMY ACCOUNT//////////////////////////
		$stadat1=new DateTime($stadat);
		$enddat2=new DateTime($enddat);
		//$enddat1=$stadat1->add(new DateInterval('P1D'));
		$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat2);
		$cretot=0;
		$debtot=0;
		foreach($datarange as $date)
		{
			$d=$date->format("Y-m-d");
			//echo $d;
			$sql2="select sum(credit),sum(debit) from pigmyaccountposting where typofpig='".$_GET['pigtyp']."' 
			and accnum='".$accnum."'  and  bracod='".$_SESSION['branchcode']."' and 
			agenum='".$agenum."' and tradat='".$d."'";
			$result2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($result2);	
			if($result2)
			{
				$array2 = mysqli_fetch_array($result2);
				//////////////CREDIT////////////////
				if($array2[0]==null)
					$credit=0;
				else
					$credit=$array2[0];
				$creint=$creint+(($credit*$days*$totint)/36500);
				/////////////DEBIT/////////////
				if($array2[1]==null)
					$debit=0;
				else
					$debit=$array2[1];
				$debint=$debint+(($debit*$days*$totint)/36500);
				///////////TOTAL INTEREST/////////////////////
				if($debint<=$creint)
				$interest=round($interest+$creint-$debint);
				////////////UPDATION OF DAYS///////////////////
				$days=$days-1;
				$cretot=$cretot+$credit;
				$debtot=$debtot+$debit;
			}
		}//End of Date for loop
		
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
		if($totdays>0)
		{		
			$tn[$x][0]=$accnum;
			$tn[$x][1]=$cusnam;
			$tn[$x][2]=$agenum;
			$tn[$x][3]=$array["depdat"]; //depdate
			$tn[$x][4]=$cretot-$debtot;  //Tot credited amt
			$tn[$x][5]=$totdays;
			$tn[$x][6]=$totint;
			$tn[$x][7]=$interest;  //interest amt
			$tn[$x][8]=$interest+$cretot-$debtot; //int+totcreamt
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