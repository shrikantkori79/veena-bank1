<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select matdat,intper,extintper,depdat from depositpigmynew where typofpig='".$_GET['typofpig']."' and 
accnum='".$_GET['accnum']."' and bracod='".$_SESSION["branchcode"]."' and agenum='".$_GET['agenum']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0]; //0 matdat
		echo "||";
		echo  $array[1]; //1 intper
		echo "||";
	}
} 

$sql1="select dedint,matday,dedbefday from masterpigmy  where pigdepeng='".$_GET['typofpig']."' ";
$result1=mysqli_query($con,$sql1);
//$row1=mysqli_num_rows($result1);	
if($result1)
{
	
		while($array1 = mysqli_fetch_array($result1))
		{
		echo  $array1[0]; //2 dedint
		echo "||";
		echo  $array1[1]; //3 matday
		echo "||";
		echo  $array1[2];	//4 dedbefday
		echo "||";
	}
		
}

$sql3="select loanum  from depositloanfledgedetail where typofloa='".$_GET['typofpig']."'
and bracod='".$_SESSION['branchcode']."' and accnum='".$_GET['accnum']."'
and agenum='".$_GET['agenum']."' ";
$result3=mysqli_query($con,$sql3);
$row3=mysqli_num_rows($result3);
$t=0;	
if($result3)
{
	$loabal=0;
	while($array3 = mysqli_fetch_array($result3))
	{
		$sql4="select sum(witamt),sum(loapaid)  from deposit_loan_tran where typofloa='".$_GET['typofpig']."'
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
	echo $loabal;// 5.loan balance
	echo "||";
echo  $array[2]; //6 extintper
echo "||";

$sql2="select dedcom from createpigmyagent where pigdep='".$_GET['typofpig']."' and
agenum='".$_GET['agenum']."' and bracod='".$_SESSION["branchcode"]."'";
$result2=mysqli_query($con,$sql2);
$row2=mysqli_num_rows($result2);	
if($result2)
{
	if($row2==1)
	{
		$array2 = mysqli_fetch_array($result2);
		echo  $array2[0];  //7.dedcom%
		echo "||";
	}
}

echo  $array[3]; //8 depdat
echo "||";
}
////////////////////Fetching Passbook//////////////////////////////////////////
$sql1="select * from pigmyaccountposting where typofpig='".$_GET['typofpig']."'
and agenum='".$_GET['agenum']."' and bracod='".$_SESSION['branchcode']."' 
and tradat<='".$_GET['tradat']."' and accnum='".$_GET['accnum']."'
order by tradat,idnum ";
$result1=mysqli_query($con,$sql1);	
$row=mysqli_num_rows($result1);
if($result1)
{	
	if($row>0)
	  {
		$x=0;
			while($r1=mysqli_fetch_assoc($result1))
			{
				$tn[$x][0]= $r1["tradat"];//0.tradat	
				$tn[$x][1]= $r1["credit"];//2.credit	
				$tn[$x][2]= $r1["debit"];	//3.debit
				$x=$x+1;
			}
			$tn1=json_encode($tn);
			echo $tn1;             //9.Passbook
	 }
	  else 
		  echo "no data";		
}
else
{
	$error=mysqli_error($con);
	echo $error;
} 
echo "||";
if($t>0)
{
	echo json_encode($loabalno); //10.Loannors
	echo "||";
}
 
mysqli_close($con);
?>