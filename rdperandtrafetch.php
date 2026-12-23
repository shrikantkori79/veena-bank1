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

$sql="select *  from depositrdnew where typofrd='".$_GET['typofrddep']."'
and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['accnum']."'
and cernum='".$_GET['cernum']."'";
$result=mysqli_query($con,$sql);
$row2=mysqli_num_rows($result);	
if($result)
{
	if($row2==1)
	{
		$array = mysqli_fetch_assoc($result);
				echo $array["depdat"]; //0.depdat
				echo "||";
				echo $array["matdat"];//1.matdat
				echo "||";
				echo $array["insamo"]; //2.depamo
				echo "||";
				echo $array["intper"]; //3.depint or intper
				echo "||";
				echo $array["instyp"]; //4.instyp
				echo "||";
				echo $array["nomnam"]; //5.nom
				echo "||";
				echo $array["relwitcust"]; //6.rel
				echo "||";
				echo $array["insamo"]; //7.insamo
				echo "||";
				echo $array["extintper"]; //8.extintper
				echo "||";
				echo $array["matamo"]; //9.Matamo
				echo "||";
				$x=1;
	}
}
$sql2="select max(enddat),SUM(credit)  from rddeposit where typofrd='".$_GET['typofrddep']."'
and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['accnum']."'
and cernum='".$_GET['cernum']."' ";
$result2=mysqli_query($con,$sql2);
$row2=mysqli_num_rows($result2);	
if($result2)
{
	if($row2==1)
	{
		$array2 = mysqli_fetch_array($result2);
				echo $array2[0]; //10 last Transaction date
				echo "||";
				echo $array2[1]; //11 Total Deposited Amount
				echo "||";
				$Z=1;
	}
}

$sql1="select dedint  from masterrd where rddepeng='".$_GET['typofrddep']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{
	if($row1==1)
	{
		$array1 = mysqli_fetch_array($result1);
				echo $array1[0]; //12 dedint
				echo "||";
				$y=1;
	}
}

$sql3="select loanum  from depositloanfledgedetail where typofloa='".$_GET['typofrddep']."'
and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['accnum']."'
and cernum='".$_GET['cernum']."' ";
$result3=mysqli_query($con,$sql3);
$row3=mysqli_num_rows($result3);
$t=0;	
if($result3)
{
	$loabal=0;
		while($array3 = mysqli_fetch_array($result3))
		{
			$sql4="select sum(witamt),sum(loapaid)  from deposit_loan_tran where typofloa='".$_GET['typofrddep']."'
			and bracod='".$_SESSION['branchcode']."' and loanum='".$array3[0]."' ";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);	
			if($result4)
			{
				if($row4>0)
				{
					$array4 = mysqli_fetch_array($result4);
					if($array4[0]==null && $array4[1]==null)
					{
						//echo 0;
					}
					else
					{
						$loabal=$loabal+($array4[0]-$array4[1]);
						$loabalno[$t]=$array3[0];
						$t++;
					}
				}
			} 
		}
	echo $loabal;// 13.loan balance
	echo "||";
	echo json_encode($loabalno); //14.Loannors
	echo "||";
}

 if($x==0 && $z==0 && $y==1)
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
} 
mysqli_close($con);
?>