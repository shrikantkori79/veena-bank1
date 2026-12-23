<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$sql1="select debit from pigmyaccountposting where typofpig='".$_GET['typofpig']."' 
and accnum='".$_GET['accnum']."'  and  bracod='".$_SESSION['branchcode']."' and 
agenum='".$_GET['agenum']."' and debit>0 and tradat between '".$_GET['depdate1']."' and
'".$_GET['matdate1']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{
	if($row1==0)
	{
		$stadat1=new DateTime($_GET['depdate1']);
		$enddat2=new DateTime($_GET['matdate1']);
		//$enddat1=$stadat1->add(new DateInterval('P1D'));
		$datarange=new DatePeriod($stadat1,new DateInterval('P1D'),$enddat2);
		$x=0;
		foreach($datarange as $date)
		{
			$d=$date->format("Y-m-d");
			//echo $d;
			$sql="select sum(credit) from pigmyaccountposting where typofpig='".$_GET['typofpig']."' 
			and accnum='".$_GET['accnum']."'  and  bracod='".$_SESSION['branchcode']."' and 
			agenum='".$_GET['agenum']."' and tradat='".$d."'";
			$result=mysqli_query($con,$sql);
			$row=mysqli_num_rows($result);	
			if($result)
			{
				$array = mysqli_fetch_array($result);
				if($array[0]==null)
					$credit[$x]=0;
				else
					$credit[$x]=$array[0];
			}
			else
			{
				$error=mysqli_error($con);
				echo $error;
			}
			$x++; 
		}
		echo(json_encode($credit));
	}
	else
		echo "nointamo";
}
	mysqli_close($con);
?>