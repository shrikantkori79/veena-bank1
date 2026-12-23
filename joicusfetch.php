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
	
	 $sql3="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' and cusnameng='".$_GET['gronameng']."'";
	 $result3=mysqli_query($con,$sql3);
	$row1=mysqli_num_rows($result3);
	if($row1>0)
	{
		 echo 1;
		 echo "||";
	}
	else if(is_array($arr) && $row1==0)
	{
		$sql1="select cusid from customer where bracod='".$_SESSION["branchcode"]."' and cusid='".$_GET['cusid1']."'";
		 $result1=mysqli_query($con,$sql1);
		 $row=mysqli_num_rows($result1);
		 if($row>0)
		 {
			$sql2="select max(cusid) from customer where  bracod='".$_SESSION['branchcode']."'";
				$result2=mysqli_query($con,$sql2);
				$rec2=mysqli_fetch_array($result2);
				$cusid=$rec2[0]+1;
				 echo 2;
			 $_GET['cusid1']=$rec2[0]+1;
		 }
		  echo "||";
		foreach($arr as $row)
		{
			$a1=$row[0]; //Mem Name
			$a2=$row[1]; //Mobile No
			$a3=$row[2]; //Gender
			$a4=$row[3];  // Nominee
			$a5=$row[4]; //Rel wit cus
			$a6=$row[5]; //Authority
			$a7=$row[6]; //Des
			
			$sql1="insert into jointcustomer(cusid,cusnam,mobnum,gen,nomnam,relwitcus,
			aut,des,bracod)
			values('".$_GET['cusid1']."','".$a1."','".$a2."','".$a3."','".$a4."','".$a5."','".$a6."',
			'".$a7."','".$_SESSION["branchcode"]."')";
			$result1=mysqli_query($con,$sql1); 
			if($result1)			
			$y=1;
		}
		if($y==1)
		{
			$joista=2;  //Status of Joint
			$casnameng=0;
			$casnamkan=0;
			$dob="1986-01-01";
			$val=0;
			
			$sql2="insert into customer(casnameng,casnamkan,cusid,dat,cusnameng,addr1,addr2,addr3,pla,gen,
			mobnum,intnum,dirnam,joista,bracod,dob,occ,cas,pri,qua,phonum,pancarnum,aadcarnum,
			votcarnumorratcarnum,nomnameng,relwitcuseng,cusnamkan,kanaddr1,kanaddr2,kanaddr3)
			values('".$casnameng."','".$casnamkan."','".$_GET['cusid1']."','".$_GET['dat']."','".$_GET['gronameng']."',
			'".$_GET['addr1']."','".$_GET['addr2']."','".$_GET['addr3']."',
			'".$_GET['plalis']."','".$val."','".$_GET['mobnum']."',
			'".$_GET['cusid']."','".$_GET['dirnamlist']."','".$joista."',
			'".$_SESSION["branchcode"]."','".$dob."','".$val."','".$val."','".$val."','".$val."',
			'".$val."','".$val."','".$val."','".$val."','".$val."','".$val."','".$_GET['gronamkan']."','".$val."',
			'".$val."','".$val."')";
			$result2=mysqli_query($con,$sql2);
			if($result2)			
				$z=1;
		}
		if($y==1 && $z==1)
			echo "inserted";
		else
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}
	}
 } 
?>
