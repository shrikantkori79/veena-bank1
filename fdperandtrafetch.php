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
$sql="select *  from depositfdnew where typoffd='".$_GET['typoffd']."'
and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['accnum']."'
and cernum='".$_GET['cernum']."' and casdat<='".$_GET['clodat']."'";
$result=mysqli_query($con,$sql);
$row2=mysqli_num_rows($result);
if($result)
{
	if($row2==1)
	{
		$array = mysqli_fetch_assoc($result);
		
		////////////////////////////FINDING PROAMT AND PRODAT///////////////////
		$days=0;
		$proamo=0;
		$proamo=$array["proamo"];
		$provdate=$array["prodat"];
		$matamo=$array["matamo"];
		/////////////////Dynamic Provision Calculation//////////////////////
		 $sql6="select sum(intamo),max(prodat) from fdprovision where typoffd='".$_GET['typoffd']."'
		and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['accnum']."'
		and cernum='".$_GET['cernum']."'";
		$result6=mysqli_query($con,$sql6);
		$row6=mysqli_num_rows($result6);	
		if($result6)
		{
			if($row6==1)
			{
				$interest=0;
				$array6 = mysqli_fetch_array($result6);
				if(!($array6[0]==null))
					$interest=$array6[0];
				$proamo=$proamo+$interest;
				if(!($array6[1]==null))
					$provdate=$array6[1];
			}
		}
		
				echo $array["casdat"]; //0.Depdat
				echo "||";
				echo $provdate; //1.prodat
				echo "||"; 
				echo $array["matdat"];  //2.matdat
				echo "||";
				echo $array["depamo"]; //3.depamo
				echo "||";
				echo $proamo; //4.proamo
				echo "||";
				echo $matamo; //5.matamo
				echo "||";
				echo $array["intper"]; //6.depintper
				echo "||";
				echo $array["extintper"]; //7.extintper
				echo "||";
				echo $array["nomnam"]; //8.nomnam
				echo "||";
				echo $array["guanam"]; //9.Guanam
				echo "||";
				echo $array["deptyp"]; //10.deptyp
				echo "||";
				$relwitcus=$array["relwitcus"];
				$x=1;
	}
}
$sql1="select prematded,sbintaftday,sbint  from masterfd where fixdepnameng='".$_GET['typoffd']."' ";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{
	if($row1==1)
	{
		$array1 = mysqli_fetch_array($result1);
				echo $array1[0]; //11. prematded
				echo "||";
				echo $array1[1];//12. sbintaftday
				echo "||";
				echo $array1[2];//13. sbint
				echo "||";
				$y=1;
	}
}

$sql3="select loanum  from depositloanfledgedetail where typofloa='".$_GET['typoffd']."'
and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['accnum']."'
and cernum='".$_GET['cernum']."' ";
/* echo $sql3;
echo "||"; */
$result3=mysqli_query($con,$sql3);
$row3=mysqli_num_rows($result3);	
if($result3)
{
	$loabal=0;
	$t=0;
	while($array3 = mysqli_fetch_array($result3))
	{
		$sql4="select sum(witamt),sum(loapaid) from deposit_loan_tran where typofloa='".$_GET['typoffd']."'
		and bracod='".$_SESSION['branchcode']."' and loanum='".$array3[0]."' ";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);	
		if($result4)
		{
			if($row4>0)
			{
				$array4 = mysqli_fetch_array($result4);
				/* echo "loan wit:".$array4[0];
				echo "|| loan loapaid:".$array4[1]."||"; */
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
	echo $loabal;// 14.loan balance
	echo "||";
	echo $relwitcus;	//15.relwitcus
	echo "||";
	echo json_encode($loabalno); //16.Loannors
	echo "||";
}
 if($x==0 && $y==0 && $z=0)
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>