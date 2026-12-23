<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$x=0;
$y=0;
$z=0;
$w=0;
$sql1="select sanloa,sur1,sur2,sur3  from noninstallmentloan where typofloa='".$_GET['instyploa']."'
 and loanum='".$_GET['loanum']."'
and bracod='".$_SESSION['branchcode']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{
	if($row1==1)
	{
		$array1 = mysqli_fetch_array($result1);
		echo $array1[0]; //0 Saction Amount
		$sur1=$array1['sur1'];	//sur1
		$sur2=$array1['sur2'];	//sur2
		$sur3=$array1['sur3'];	//sur3
		echo "||";
		$x=1;
	}
}
 $sql2="select sum(witamt),sum(loapaid)  from noninstalment_loan_tran where typofloa='".$_GET['instyploa']."'
 and loanum='".$_GET['loanum']."'
and bracod='".$_SESSION['branchcode']."'";
$result2=mysqli_query($con,$sql2);
$row2=mysqli_num_rows($result2);	
if($result2)
{
	if($row2==1)
	{
		$array2 = mysqli_fetch_array($result2);
		if($array2[0]==null)
		{
			echo "null";
			echo "||";
			echo "||";
			echo "||";
		}
		else
		{
			echo $array2[0];//1 Total Withdrawal Amount
			echo "||";
			$totbal=$array2[0]-$array2[1];
			echo $totbal; //2 Total Loan Paid
			echo "||";
			echo $array2[1]; //3  Loan Paid
			echo "||";
		}
		$y=1;
	}
}

$sql6="select max(intdat),max(idnum) from noninstalment_loan_tran where typofloa='".$_GET['instyploa']."'
 and loanum='".$_GET['loanum']."' 
and bracod='".$_SESSION['branchcode']."'";
$result6=mysqli_query($con,$sql6);
$row6=mysqli_num_rows($result6);	
if($result6)
{
	if($row6==1)
	{
		$r6 = mysqli_fetch_array($result6);
		echo $r6[0]; //4 Interest Date
		echo "||";
		///Taking Int per And Panel % from Installment_loan_tran
		$sql2="select intper,panintper from noninstalment_loan_tran where typofloa='".$_GET['instyploa']."'
		and loanum='".$_GET['loanum']."' and bracod='".$_SESSION['branchcode']."'  and
		intdat='".$r6[0]."' and idnum='".$r6[1]."'";
		$result2=mysqli_query($con,$sql2);
		$res2 = mysqli_fetch_array($result2);
		$row2=mysqli_num_rows($result2);
		if($row2==0)
		{
			$intper="no";  //1.Interest Per
			$panintper="no";  //2.Panel Interest per
		}
		else
		{
			$intper=$res2[0];  //1.Interest Per
			$panintper=$res2[1];  //2.Panel Interest per
		}
		////////////////////////////////
	}		
}
///Taking Int per And Panel % from Installment_loan_tran
echo $intper;  //5.Interest Per
echo "||";
echo $panintper;  //6.Panel Interest per
echo "||";

$witamt=0;
$sql3="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,panintper,nar,
creusenam,chenum,traby,idnum,bracod,intper,vounum,trato,traaccnum from noninstalment_loan_tran where 
typofloa='".$_GET['instyploa']."' and loanum='".$_GET['loanum']."' and witamt>'".$witamt."'
and bracod='".$_SESSION['branchcode']."' order by casdat,idnum";
$result3=mysqli_query($con,$sql3);
$row3=mysqli_num_rows($result3);
$fie=mysqli_num_fields($result3);
$tn=array(array($fie));	
if($result3)
{
	$k=0;
	$sql33="select max(intdat) from noninstalment_loan_tran where typofloa='".$_GET['instyploa']."' and
	loanum='".$_GET['loanum']."' and (loapaid>0 or intpaid>0 or panintpaid>0) and bracod='".$_SESSION['branchcode']."'";
	$result33=mysqli_query($con,$sql33);
	$r13 = mysqli_fetch_array($result33);
	
		while($r1 = mysqli_fetch_array($result3))
		{
			$intdat=$r1[3];
			if($r13[0]!=null && $r13[0]>$intdat)
				$intdat=$r13[0];
			for($j=0;$j<$fie;$j++)
			{
				if($j==3)
					$tn[$k][$j]= $intdat;
				else			
					$tn[$k][$j]= $r1[$j];	
			}	
			$k=$k+1;
		}
		$tn1=json_encode($tn);
		echo $tn1; //7 Table Records
		$z=1;
}
echo "||";
$sql4="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,panintper,nar,
creusenam,chenum,traby,idnum,bracod,intper,vounum,trato,traaccnum from noninstalment_loan_tran where 
typofloa='".$_GET['instyploa']."' and loanum='".$_GET['loanum']."' and bracod='".$_SESSION['branchcode']."'
 order by casdat,idnum";
$result4=mysqli_query($con,$sql4);
$row4=mysqli_num_rows($result4);
$fie=mysqli_num_fields($result4);
$arr=array(array($fie));	
if($result4)
{
	$s=0;
		while($r2 = mysqli_fetch_array($result4))
		{
			for($t=0;$t<$fie;$t++)
			{
				$arr[$s][$t]= $r2[$t];	
			}
			$s=$s+1;
		}
		$arr1=json_encode($arr);
		echo $arr1; //8 Table Records
		$w=1;
}
echo "||";
///////////////////////fetching the surities names///////////////////
$sqls1="select cusnameng from customer where cusid='".$sur1."' and bracod='".$_SESSION['branchcode']."'";
$res1=mysqli_query($con,$sqls1);
$r1 = mysqli_fetch_array($res1);
echo $r1['cusnameng'];	//9.sur1
echo "||";
$sqls2="select cusnameng from customer where cusid='".$sur2."' and bracod='".$_SESSION['branchcode']."'";
$res2=mysqli_query($con,$sqls2);
$r2 = mysqli_fetch_array($res2);
echo $r2['cusnameng'];	//10.sur2
echo "||";
$sqls3="select cusnameng from customer where cusid='".$sur3."' and bracod='".$_SESSION['branchcode']."'";
$res3=mysqli_query($con,$sqls3);
$r3 = mysqli_fetch_array($res3);
echo $r3['cusnameng'];	//11.sur3
echo "||";
/////////////////////////////////////////////////////////////////////
if($x==0 && $y==0 && $z==0 && $w==0)
{
	$error=mysqli_error($con);
	echo $error;
}  
mysqli_close($con);
?>