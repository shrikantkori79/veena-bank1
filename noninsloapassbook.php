<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
	$sql1="select typofloa,loanum,casdat,intdat,duedat,witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,traby,idnum,bracod,vounum,trato,traaccnum from noninstalment_loan_tran where typofloa='".$_GET['instyploa']."' and loanum='".$_GET['loanum']."' and bracod='".$_SESSION['branchcode']."' and casdat>='".$_GET['frodat']."' and casdat<='".$_GET['todat']."'
		order by casdat,idnum";
		$result1=mysqli_query($con,$sql1);
		$fie=mysqli_num_fields($result1);
		$row=mysqli_num_rows($result1);
		$tn=array(array($fie));	
		if($result1)
		{	
			if($row>0)
			{
				$x=0;
				while($r1=mysqli_fetch_array($result1))
				{
					for($j=0;$j<$fie;$j++)
					{
						$tn[$x][$j]= $r1[$j];	
					}
					$x=$x+1;
				}
				$tn1=json_encode($tn);
				echo $tn1;
			}
		}
		else
		{
			$error=mysqli_error($con);
			echo $error;
		} 
echo "||";
////////////////Getting old balance////////////////////////////////////////////////////////
		$sql="select sum(witamt),sum(loapaid) from noninstalment_loan_tran where typofloa='".$_GET['instyploa']."' and loanum='".$_GET['loanum']."'  and casdat<'".$_GET['frodat']."' and bracod='".$_SESSION['branchcode']."'";
		$result=mysqli_query($con,$sql);
		$witamt=0;
		$loapaid=0;
		$res=mysqli_fetch_array($result);
		$witamt=$res[0];
		$loapaid=$res[1];
		$bal=$witamt-$loapaid;
		echo $bal;
echo "||";
///////////////Taking noof rows per passbook from loanmaster///////////
$sql3="select noofrow from loanmaster where typofloa=2 and loanameng='".$_GET['instyploa']."' and
		bracod='".$_SESSION['branchcode']."'";
		$result3=mysqli_query($con,$sql3);
		$res3=mysqli_fetch_array($result3);
		echo $res3[0];
echo "||";		//2		
?>		