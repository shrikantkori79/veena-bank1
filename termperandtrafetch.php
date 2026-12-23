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
$sql="select *  from deposittermnew where typofterm='".$_GET['typofterdep']."'
and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['accnum']."'
and cernum='".$_GET['cernum']."'";
$result=mysqli_query($con,$sql);
$row2=mysqli_num_rows($result);	
if($result)
{
	if($row2==1)
	{
		$array = mysqli_fetch_array($result);
				echo $array["casdat"];
				echo "||";
				echo $array["matdat"];
				echo "||";
				echo $array["intdat"];
				echo "||";
				echo $array["depamo"];
				echo "||";
				echo $array["intper"];
				echo "||";
				echo $array["extintper"];
				echo "||";
				echo $array["nomnam"];
				echo "||";
				echo $array["relwitnom"];
				echo "||";
				echo $array["misamo"]; //8.misamo
				echo "||";
				$x=1;
	}
}
$sql1="select prematded,sbintaftday,sbint  from mastertermdeposite where terdepnameng='".$_GET['typofterdep']."' ";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{
	if($row1==1)
	{
		$array1 = mysqli_fetch_array($result1);
				echo $array1[0]; //9 prematded
				echo "||";
				echo $array1[1];//10 sbintaftday
				echo "||";
				echo $array1[2];//11 sbint
				echo "||";
				$y=1;
	}
}

$sql2="select max(enddat),sum(traamo)  from mistransaction where typofterm='".$_GET['typofterdep']."'
and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['accnum']."'
and cernum='".$_GET['cernum']."' ";
$result2=mysqli_query($con,$sql2);
$row2=mysqli_num_rows($result2);	
if($result2)
{
	if($row2==1)
	{
		$array2 = mysqli_fetch_array($result2);
				echo $array2[0]; //12 Enddat
				echo "||";
				$misamo=$array2[1]; //MIS amt
				$Z=1;
	}
}

$sql3="select loanum  from depositloanfledgedetail where typofloa='".$_GET['typofterdep']."'
and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['accnum']."'
and cernum='".$_GET['cernum']."' ";
$result3=mysqli_query($con,$sql3);
$row3=mysqli_num_rows($result3);	
if($result3)
{
	$loabal=0;
	$t=0;
	while($array3 = mysqli_fetch_array($result3))
	{
		$sql4="select sum(witamt),sum(loapaid)  from deposit_loan_tran where typofloa='".$_GET['typofterdep']."'
		and bracod='".$_SESSION['branchcode']."' and loanum='".$array3[0]."' ";
		//echo $sql4;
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
}
  echo $array["matamo"]; //14.maturity amt
  echo "||";
  echo $array["deptyp"];  //15.Deptyp
  echo "||";
  echo $misamo;			//16.MIS amt
  echo "||";
  echo json_encode($loabalno); //17.Loannors
  echo "||";

 if($x==0 && $y==0 && $z=0)
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>