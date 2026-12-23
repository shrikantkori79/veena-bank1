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
	if(is_array($arr))
	{
		$intamo=0;
		$noaccintamt=0; //Int Amt
		foreach($arr as $row)
		{
			$shanum=$row[0]; //shanum
			$intamt=$row[2]; //Int Amt
			$accnum=$row[3]; //SB accountno
			
				if($_POST['accnum']==$accnum)
					$noaccintamt=$noaccintamt+$intamt;
				else
				{
					$sbtype=$_POST['typofsb'];
					$sbaccnum=$accnum;
					//////////UPDATING SHARE DIVIDENT TO SB//////////////////////////////
					$traby=2; //in interest updation traby is contra
					$nar="Share Divident Upto:".$_POST['enddat'];
					$debit=0;
					$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
					values('".$sbtype."','".$sbaccnum."','".$debit."','".$intamt."','".$traby."','".$nar."',
					'".$_POST['updat']."',0,0,'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
					$result=mysqli_query($con,$sql); 
					if($result)			
					$y=1;
				else
		{
			$error=mysqli_error($con);
			echo $error;
		}
				}
		}
		/////////Inserting TOTAL INT AMT if No SB ACCOUNT to only one sb account//////////////
		if($noaccintamt>0)
		{
			$sbtype=$_POST['typofsb'];
			$sbaccnum=$_POST['accnum']; 
			$traby=2; //in interest updation traby is contra
			$nar="Share Divident Upto:".$_POST['updat'];
			$debit=0;
			$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
					values('".$sbtype."','".$sbaccnum."','".$debit."','".$noaccintamt."','".$traby."','".$nar."',
					'".$_POST['updat']."',0,0,'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
			$result=mysqli_query($con,$sql); 
			if($result)			
				$y=1;
			else
		{
			$error=mysqli_error($con);
			echo $error;
		}
		}
		///////////////////////////////////////////////////////////////////////////////////////
		if($y==1)
			echo 1;
		else
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}	
} 
?>