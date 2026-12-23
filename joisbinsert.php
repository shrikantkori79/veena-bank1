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
	$z=0;
	$arr=json_decode($_GET['array']);
	$arr1=json_decode($_GET['array1']);
	if(is_array($arr) and is_array($arr1) )
	{
		//////////Checking Account No already Created or not//////////////////////////////
		$sql1="select accnum from depositsbnew where bracod='".$_SESSION["branchcode"]."' and typofsb='".$_GET['typsb']."'
		and accnum='".$_GET['accnum']."'";
		 $result1=mysqli_query($con,$sql1);
		 $row=mysqli_num_rows($result1);
		 if($row>0)
		 {
			 $sql2="select max(accnum) from depositsbnew where typofsb='".$_GET['typsb']."'
				and bracod='".$_SESSION['branchcode']."'";
				$result2=mysqli_query($con,$sql2);
				$rec2=mysqli_fetch_array($result2);
				$accnum=$rec2[0]+1;
				 echo 1;
			 $_GET['accnum']=$rec2[0]+1;
		 }
		 echo "||";
		///////////////////////////////////////////////////////////////////////////////////////////
		foreach($arr as $row)
		{
			$a1=$row[0]; //cusid
			$a2=$row[2];  // nomnam
			$a3=$row[3]; //relwitcus
			
			$sql1="insert into jointsb(typofsb,accnum,cusid,nomnam,relwitcus,bracod)
			values('".$_GET['typsb']."','".$_GET['accnum']."','".$a1."','".$a2."','".$a3."',
			'".$_SESSION["branchcode"]."')";
			$result1=mysqli_query($con,$sql1); 

			if($result1)			
			$y=1;
		}
		foreach($arr1 as $row1)
		{
			$b1=$row1[0]; //cusid
			$b2=$row1[2];  // nomnam
			$b3=$row1[3]; //relwitcus
			$joi=2;
			$clodat="1986-01-01";
			$sql2="insert into depositsbnew(typofsb,accnum,depdat,cusid,nomnam,relwitcus,
			pasfee,entfee,mis,bracod,joi,clodat)
			values('".$_GET['typsb']."','".$_GET['accnum']."','".$_GET['depdat']."','".$b1."',
			'".$b2."','".$b3."','".$_GET['pasfee']."','".$_GET['entfee']."','".$_GET['mis']."',
			'".$_SESSION["branchcode"]."','".$joi."','".$clodat."')";
			$result2=mysqli_query($con,$sql2); 

			if($result2)			
			$z=1;
		}
		if($y==1 && $z==1)
			echo"inserted";
		else
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}
 } 