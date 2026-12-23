<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	$y=0;
	$arr=json_decode($_POST['arr']);
	$intamo=json_decode($_POST['intamt']);
	if(is_array($arr))
	{
		$i=0;
		foreach($arr as $row)
		{
			/////////////vourcher1:Non-Installment Loan Interest Recievable as A withdrawal amt/////////////////
			$loanum=$row[29]; //loanum
			$intamt=$intamo[$i]; //Int Amt
			$i++;
			$loatyp=$_POST['loatyp'];
			$traby=2; //in interest updation traby is contra
			$nar="IntAmt Rec as on: ".$_POST['updat'];
			$duedat=date_create($_POST['updat']);
			$duedat=$duedat->modify('+1 Years -1 day');
			$duedat=$duedat->format("Y-m-d");
			$vounum=1;
			$sql1="insert into noninstalment_loan_tran(typofloa,loanum,casdat,intdat,duedat, witamt,loapaid,intpaid,panintpaid,misc,panintper,nar,creusenam,chenum,traby, bracod,intper,vounum,trato,traaccnum) values('".$loatyp."','".$loanum."','".$_POST['updat']."','".$_POST['updat']."','".$duedat."','".$intamt."',0,0,0,0,'".$row[5]."','".$nar."','".$_SESSION["username"]."',0,'".$traby."','".$_SESSION["branchcode"]."','".$row[4]."','".$vounum."',0,0)";
			if($intamt>0)
			{
				$result=mysqli_query($con,$sql1); 
				$y=1;
			}
			else
				$result=0;
			/////////////vourcher2:Non-Installment Loan Interest Recievable as A withdrawal amt/////////////////
			$duedat="1986-01-01";
			$sql2="insert into noninstalment_loan_tran(typofloa,loanum,casdat,intdat,duedat, witamt,loapaid,intpaid,panintpaid,misc,panintper,nar,creusenam,chenum,traby, bracod,intper,vounum,trato,traaccnum) values('".$loatyp."','".$loanum."','".$_POST['updat']."','".$_POST['updat']."','".$duedat."',0,0,'".$intamt."',0,0,'".$row[5]."','".$nar."','".$_SESSION["username"]."',0,'".$traby."','".$_SESSION["branchcode"]."','".$row[4]."','".$vounum."',0,0)";
			if($intamt>0)
			{
				$result2=mysqli_query($con,$sql2); 
				$y=1;
			}
			else
				$result2=0;
		}
		if($result || $result2)			
			echo $y;
		else
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}	
} 
?>