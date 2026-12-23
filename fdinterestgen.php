<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

//////////////Calculating Months between Two Months//////////////////
$sql="delete from fdinterestreport where bracod='".$_SESSION['branchcode']."'";
$result=mysqli_query($con,$sql);

$witdat="1986-01-01";
$sql1="select * from depositfdnew where typoffd='".$_GET['fixtyp']."' and bracod='".$_SESSION['branchcode']."' and
(witdat='".$witdat."' or witdat>'".$_GET['tilldat']."') and casdat<='".$_GET['tilldat']."' 
order by accnum,cernum";
$result1=mysqli_query($con,$sql1);	
$row1=mysqli_num_rows($result1);
if($result1 && ($row1>0))
{
	$x=0;
	while($arr1=mysqli_fetch_assoc($result1))
	{
		$accnum=$arr1["accnum"];
		$cernum=$arr1["cernum"];
		$cusid=$arr1["cusid"];
		$matamo=$arr1["matamo"];
		$provdate=$arr1["prodat"];
		$cashdate=$arr1["casdat"];
		////////////////////////////FINDING PROAMT AND PRODAT///////////////////
		
		$proamo=$arr1["proamo"];
		/////////////////Dynamic Provision Calculation//////////////////////
		$depint=$arr1["intper"]+$arr1["extintper"];	//int%+extra%
		//////////////////////Static Provision calculation///////////////////////
		$sql2="select max(prodat) from fdprovision where bracod='".$_SESSION['branchcode']."' and accnum='".$accnum."' 
		and cernum='".$cernum."' and typoffd='".$_GET['fixtyp']."' and prodat<='".$_GET['tilldat']."' ";
		$result2=mysqli_query($con,$sql2);
		if($result2)
		{
			$arr2=mysqli_fetch_array($result2);
			if(!($arr2[0]==null))
			{
				////////Calculating Provision Amount//////////////////////
				$sql3="select * from fdprovision where bracod='".$_SESSION['branchcode']."' and accnum='".$accnum."' 
				and cernum='".$cernum."' and typoffd='".$_GET['fixtyp']."'";
				$result3=mysqli_query($con,$sql3);
				if($result3)
				{
					$intamt=0;
					while($r3=mysqli_fetch_array($result3))
					{
						$intamt=$intamt+$r3["intamo"];
					}
					$proamo=$proamo+$intamt;
				}
				$proamt=$proamo;
				//echo "proamo=".$proamt."||";
				////////////////////////////////////////////////
				$provdate=$arr2[0];
				//echo "prodat=".$provdate."||";
				//$pdat = explode("-",$provdate);
				$prodat=date_create($arr2[0]);
				$matdat=date_create($arr1["matdat"]);
				$tilldat=date_create($_GET['tilldat']);
				$pdat = explode("-",$_GET['tilldat']);
				$tilyea=$pdat[0];
				$intamt=0;
				$interest=0;
				$stamon=4;
				for($i=1;$i<=4;$i++)
				{
					$days=0;
					$cal=1;
					if($i==1)
					{
						$stadat=date_create(($tilyea-1)."-04-01");
						if($prodat>$stadat)
							$stadat=$prodat;
						$enddat=date_create(($tilyea-1)."-06-30");
						if($prodat>$enddat || $stadat>$tilldat)
							$cal=0;
					}
					else if($i==2)
					{
						$stadat=date_create(($tilyea-1)."-07-01");
						if($prodat>$stadat)
							$stadat=$prodat;
						$enddat=date_create(($tilyea-1)."-09-30");
						if($prodat>$enddat || $stadat>$tilldat)
							$cal=0;
					}
					else if($i==3)
					{
						$stadat=date_create(($tilyea-1)."-10-01");
						if($prodat>$stadat)
							$stadat=$prodat;
						$enddat=date_create(($tilyea-1)."-12-31");
						if($prodat>$enddat || $stadat>$tilldat)
							$cal=0;
					}
					else
					{
						$stadat=date_create($tilyea."-01-01");
						if($prodat>$stadat)
							$stadat=$prodat;
						$enddat=date_create($tilyea."-03-31");
						if($prodat>$enddat || $stadat>$tilldat)
							$cal=0;
					}
					//echo $stadat->format("Y%m%d")."==".$enddat->format("Y%m%d")."//";
					if($matdat<$enddat)
						$diff=date_diff($stadat,$matdat);
					else
						$diff=date_diff($stadat,$enddat);
					$days=$diff->format("%R%a");
					$days=$days+1;
					
					if($cal==0)
						$days=0;
					//echo "DAYS=".$days."***";
					$intamt=($proamo*$days*$depint)/36500;
					$interest=$interest+$intamt;
					$proamo=$proamo+$intamt;
					//echo $proamo."+++".$intamt.":::::::::::::";
				}
				//echo "Interest=".$interest;
				////////////CALCULATING INTEREST///////////
				if($proamo>$matamo)
				$interest=$matamo-$proamt;
				$interest=round($interest);
				/////////New///////////
				//$newamt=round($interest+$proamt);
				//$interest=$newamt-$proamt;
				///////////////////////
				/////////New///////////
				/* $paisa=(int) $proamt;
				$newamt1=$proamt-$paisa;
				$newamt=1-$newamt1;
				$interest=$interest+$newamt; */
				///////////////////////
				//echo "Final Interest=".$interest;
			}
		}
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
		if($interest>0)
		{		
			$tn[$x][0]=$accnum;
			$tn[$x][1]=$cusnam;
			$tn[$x][2]=$cernum;
			$tn[$x][3]=$provdate;
			$tn[$x][4]=$proamt;  //old amt
			$tn[$x][5]=$days;
			$tn[$x][6]=$depint;
			
			$tn[$x][7]=$interest;
			$tn[$x][8]=$interest+$proamt; //pro amt
			$tn[$x][9]=$matamo; //matamo
			$tn[$x][10]=$cashdate; //cash date
			
			$sql9="insert into fdinterestreport(accnum,cernum,proamo,intamo,oldamo,bracod)
			values('".$accnum."','".$cernum."','".$tn[$x][8]."','".$interest."','".$proamo."','".$_SESSION['branchcode']."')";
				$result9=mysqli_query($con,$sql9);
				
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