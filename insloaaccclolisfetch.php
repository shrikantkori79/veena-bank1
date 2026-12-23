<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
//Setting From Date and To Date

$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];

$sql1="select loanum from instalment_loan_tran where bracod='".$_GET['bracod']."'
and typofloa='".$_GET['deptyp']."' and casdat between '".$stadat."' and 
'".$enddat."' group by loanum order by loanum";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{
	if($row1==0)
	{
		echo 0;
		echo "||";
	}
	else if($row1>0)
	{	
		$x=0;
		while($r1=mysqli_fetch_array($result1))
		{
				$bal=0;
				$loanpaid=0;
				$witamt=0;
						$sql8="select sum(loapaid),sum(witamt),max(casdat) from instalment_loan_tran where 
						casdat between '".$stadat."' and '".$enddat."' and typofloa='".$_GET['deptyp']."' and 
						loanum='".$r1[0]."' and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
							if(!$r8[0]==null)
							$loanpaid=$r8[0];
						if(!$r8[1]==null)
							$witamt=$r8[1];
						
						$bal=$witamt-$loanpaid;
						if($bal==0)
						{
							if(!$r8[2]==null)
							$casdat=$r8[2];
							else if($r8[2]==null)
								$casdat=0;
							
							$sql11="select typofloa,loanum,DATE_FORMAT(loadat,'%d %b %Y'),cusid,sur1,sur2,sur3,dirnam,
							sanamo,noofins,DATE_FORMAT(clodat,'%d %b %Y'),insamo,instyp,bracod from installmentloan 
							where bracod='".$_GET['bracod']."'
							and typofloa='".$_GET['deptyp']."' and loanum='".$r1[0]."'";
							$result11=mysqli_query($con,$sql11);
							$row11=mysqli_num_rows($result11);		
							$fie=mysqli_num_fields($result11);
							$r11=mysqli_fetch_array($result11);
							 for($j=0;$j<$fie;$j++)
							{
								$tn[$x][$j]= $r11[$j];	
							} 
							
							$sql2="select cusnameng from customer where bracod='".$_GET['bracod']."' and
							cusid='".$r11[3]."'";
							$result2=mysqli_query($con,$sql2);
							$row2=mysqli_num_rows($result2);
							if($row2>0)
							{
								$r2=mysqli_fetch_array($result2);
								$cusnam[$x]=$r2[0];
							}
							else
								$cusnam[$x]=0;
							$x++;
						}
		}//end of while
		if($x>0)
		{
			$clolis=json_encode($tn);
			echo $clolis;
			echo "||";
			$cus=json_encode($cusnam);
			echo $cus; 
		}
		else
			echo "no";
	}
}

 else
{
	$error=mysqli_error($con);
	echo $error;
}
?>