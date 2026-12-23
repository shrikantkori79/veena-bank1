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
$a=0;
$sql1="select sanamo,noofins,instyp,insamo,noofgap  from installmentloan where typofloa='".$_GET['instyploa']."'
 and loanum='".$_GET['loanum']."'
and bracod='".$_GET['branchcode']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{
	if($row1==1)
	{
		$array1 = mysqli_fetch_array($result1);
		$noofdays=$array1[3];		//installment Amount
		$noofgap=$array1[4];		//installment Amount
		echo $array1[0]; //0 Saction Amount
		echo "||";
		$x=1;
	}
}
 $sql2="select sum(witamt),sum(loapaid) from instalment_loan_tran where typofloa='".$_GET['instyploa']."'
 and loanum='".$_GET['loanum']."'
and bracod='".$_GET['branchcode']."'";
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
$loapaid=0;
$sql3="select min(intdat)  from instalment_loan_tran where typofloa='".$_GET['instyploa']."'
 and loanum='".$_GET['loanum']."' and loapaid='".$loapaid."'
and bracod='".$_GET['branchcode']."'";
$result3=mysqli_query($con,$sql3);
$row3=mysqli_num_rows($result3);	
if($result3)
{
	if($row3==1)
	{
		$array3 = mysqli_fetch_array($result3);
		echo $array3[0]; //4 Interest Date or withdrawal date
		echo "||";
		$z=1;
	}
}

$result4=mysqli_query($con,$sql1);
$row4=mysqli_num_rows($result4);	
if($result4)
{
	if($row4==1)
	{
		$array4 = mysqli_fetch_array($result4);
		echo $array4[1]; //5 No.of installment
		echo "||";
		echo $array4[2]; //6 Installment Type
		echo "||";
		$a=1;
	}
}
//and intdat<='".$_GET['intdat']."'

$sql6="select max(intdat) from instalment_loan_tran where typofloa='".$_GET['instyploa']."'
 and loanum='".$_GET['loanum']."' 
and bracod='".$_GET['branchcode']."'";
$result6=mysqli_query($con,$sql6);
$row6=mysqli_num_rows($result6);	
if($result6)
{
	if($row6==1)
	{
		$r6 = mysqli_fetch_array($result6);
		echo $r6[0]; //7 Last Interest Date
		
	}		
}

echo "||";
		$sql22="select intper from instalment_loan_tran where typofloa='".$_GET['instyploa']."'
 and loanum='".$_GET['loanum']."' 
and bracod='".$_GET['branchcode']."'";
		$result22=mysqli_query($con,$sql22);
$array22 = mysqli_fetch_array($result22);

echo $array22[0];///loaint% 8 		
	echo "||";
echo $noofdays;		//9. Installment Amount
echo "||";
echo $noofgap;		//10. no.of gaps
echo "||";
if($x==0 && $y==0 && $z==0 && $a==0 && $w=0)
{
	$error=mysqli_error($con);
	echo $error;
}  
mysqli_close($con);
?>