<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql="delete from sbdayintreport where bracod='".$_SESSION['branchcode']."'";
$result=mysqli_query($con,$sql);

$dat1=date_create($_GET['stadat']);
$dat2=date_create($_GET['enddat']);

//////////////Calculating Months between Two Months//////////////////
$diff=date_diff($dat1,$dat2);
$mon=$diff->format("%m");
$yea=$diff->format("%y");
$day=$diff->format("%a");
//$diffmon=$mon+(12*$yea);
$diffmon=round($day/30);
//echo $diffmon;
//echo $mon;

$sql22="delete from sbbalncetable";
$result22=mysqli_query($con,$sql22);
$sql22="delete from sbtratable";
$result22=mysqli_query($con,$sql22);

$clodat="1986-01-01";
$sql1="select * from depositsbnew where typofsb='".$_GET['typofsb']."' and bracod='".$_SESSION['branchcode']."' and (clodat>='".$_GET['enddat']."' or clodat='".$clodat."') order by accnum";
$result1=mysqli_query($con,$sql1);	
$row1=mysqli_num_rows($result1);
if($result1 && ($row1>0))
{
	$x=0;
	while($arr1=mysqli_fetch_assoc($result1))
	{
		$accnum=$arr1["accnum"];
		$frodat=$_GET['stadat'];
		$sql2="select sum(credit),sum(debit) from sbtra where typofsb='".$_GET['typofsb']."' and bracod='".$_SESSION['branchcode']."'
			and accnum='".$accnum."' and dat<'".$_GET['stadat']."'";
		$result2=mysqli_query($con,$sql2);
		$arr2=mysqli_fetch_array($result2);
		$obbefstadat=0;
		$obbefstadat=$arr2[0]-$arr2[1];	
		$obdat=date_create($_GET['stadat']);
		$obdat->modify('-1 day');
		$obdat=$obdat->format("Y-m-d");
		$sql11="insert into sbtratable(accno,tradat,credit,debit,bal) value('".$accnum."','".$obdat."',
					0,0,'".$obbefstadat."')";
		$result11=mysqli_query($con,$sql11);
		
		$sql44="select * from sbtra where typofsb='".$_GET['typofsb']."' and bracod='".$_SESSION['branchcode']."'
			and accnum='".$accnum."' and dat between '".$_GET['stadat']."' and '".$_GET['enddat']."'
			group by dat order by dat";
			$result44=mysqli_query($con,$sql44);
			if($result44)
			{
				$accob=$obbefstadat;
				while($arr2=mysqli_fetch_assoc($result44))
				{
					$cr=0;
					$dr=0;
					$bal=0;
					$sql88="select sum(credit),sum(debit) from sbtra where typofsb='".$_GET['typofsb']."' and bracod='".$_SESSION['branchcode']."' and accnum='".$accnum."' and dat='".$arr2['dat']."'";
					$result88=mysqli_query($con,$sql88);
					$arr8=mysqli_fetch_array($result88);
					$cr=$arr8[0];
					$dr=$arr8[1];
					$bal=$accob+$cr-$dr;
					$sql11="insert into sbtratable(accno,tradat,credit,debit,bal) value('".$accnum."','".$arr2["dat"]."','".$cr."','".$dr."','".$bal."')";
					$result11=mysqli_query($con,$sql11);
					$accob=$bal;
				}
			}
			$totbal=0;
		for($m=1;$m<=$diffmon;$m++)
		{
			////////////////Calculating cutof Date///////////////
			$stadat=date_create($_GET['stadat']);
			$stadat->modify('+'.($m-1).'month');
			$stadat=$stadat->format("Y-m-d");
			$cutofdat=date_create($stadat);
			$day=$_GET['day'];
			$cutofdat->modify('+'.($day-1).'day');
			$cutofdat=$cutofdat->format("Y-m-d");
			$todat=date_create($_GET['stadat']);
			$todat->modify('+'.$m.'month');
			$todat=$todat->format("Y-m-d");
			  /* echo $cutofdat."||"; 
			echo $stadat." To "; 
			echo $todat."||"; */  
			$minbal=0;
			$bal1=0;
			$bal2=0;
			$sql2="select max(tradat) from sbtratable where accno='".$accnum."' and tradat<='".$cutofdat."'";
			$result2=mysqli_query($con,$sql2);
			if($result2)
			{
				$arr2=mysqli_fetch_array($result2);
				if($arr2[0]!=null)
				{
					$sql2="select bal from sbtratable where accno='".$accnum."' and tradat='".$arr2[0]."'";
					$result2=mysqli_query($con,$sql2);
					while($arr3=mysqli_fetch_array($result2))
					{
						$bal1=$arr3[0];
					}
					//echo "bala=".$bal1."||";
				}
			}
			$sql2="select min(bal) from sbtratable where accno='".$accnum."' and tradat>'".$cutofdat."' and tradat<'".$todat."'";
			//echo $sql2."||||||";
			$result2=mysqli_query($con,$sql2);
			$arr3=mysqli_fetch_array($result2);
			if($arr3[0]!=null)
			{
				$bal2=$arr3[0];
				//echo "minbal=".$bal2."||";
				if($bal1>$bal2)
					$minbal=$bal2;
				else
					$minbal=$bal1;
			}
			else
				$minbal=$bal1;
			//echo "minbal=".$minbal."||";
			///////////////UPDATING FROMADATE//////////////
			$totbal=$totbal+$minbal;
		}
		//echo $totbal."||";
		///////////Calulating interest for particular Account///////////////
		$interest=round(($totbal*$_GET['divper'])/1200);
		//echo $interest."||";
		///////////Fecthing customer name from customer table///////////////////////
		$sql4="select cusnameng from customer where bracod='".$_SESSION['branchcode']."' and cusid='".$arr1["cusid"]."'";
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
		///////////////////////Taking data from Share Table/////////////////////
		if($interest>0)
		{
			$tn[$x][0]=$accnum;
			$tn[$x][1]=$cusnam;
			$tn[$x][2]=$interest;
			$sql9="insert into sbdayintreport(accnum,intamo,bracod) values('".$accnum."','".$interest."','".$_SESSION['branchcode']."')";
				$result9=mysqli_query($con,$sql9);
				if(!$result9)
				{
					$error=mysqli_error($con);
					echo $error;
				}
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