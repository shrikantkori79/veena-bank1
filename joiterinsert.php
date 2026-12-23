<?php
include 'session.php';
 include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	$misamo=0;
	$witdat="1986-01-01";
	$witamo=0;
	$wittraby=0;
	$nar=0;
	$sbintamo=0;
	$witintper=0;
	$witintamo=0;
	$deptyp=1;
	$witusenam=0;
	$y=0;
	$z=0;
	$arr=json_decode($_GET['array']);
	$arr1=json_decode($_GET['array1']);
	
	$sql1="select cernum from deposittermnew where bracod='".$_SESSION["branchcode"]."' and typofterm='".$_GET['typofterdep']."'
			and accnum='".$_GET['accnum']."' and cernum='".$_GET['cernum']."'";
	$result1=mysqli_query($con,$sql1);
	$row=mysqli_num_rows($result1);
	if($row>0)
	{
		echo 1; 
		echo "||";
	}
	else if(is_array($arr) && is_array($arr1) && $row==0)
	{
		foreach($arr as $row)
		{
			$a1=$row[0]; //cusid
			$a2=$row[1];  // cusnam
			$a3=$row[2]; //guanam
			$a4=$row[3]; //relwitgua
			$a5=$row[4];  // nomnam
			$a6=$row[5]; //relwitcus
			////////////////////////////////////Passing Officer///////////////////////////////////////
			if($_SESSION["allpasoffper"]==1)
			{
				$sql1="insert into temp_jointterm(typofterm,accnum,cusid,gurnam,relwitgur,nomnam,
				relwitnom,cernum,bracod)
				values('".$_GET['typofterdep']."','".$_GET['accnum']."','".$a1."','".$a3."',
				'".$a4."','".$a5."','".$a6."','".$_GET['cernum']."','".$_SESSION["branchcode"]."')";
				$result1=mysqli_query($con,$sql1); 
			}
			else
			{
				$sql1="insert into jointterm(typofterm,accnum,cusid,gurnam,relwitgur,nomnam,
				relwitnom,cernum,bracod)
				values('".$_GET['typofterdep']."','".$_GET['accnum']."','".$a1."','".$a3."',
				'".$a4."','".$a5."','".$a6."','".$_GET['cernum']."','".$_SESSION["branchcode"]."')";
				$result1=mysqli_query($con,$sql1); 
			}

			if($result1)			
			$y=1;
		}
		foreach($arr1 as $row1)
		{
			$b1=$row1[0]; //cusid
			$b2=$row1[1];  // cusnam
			$b3=$row1[2]; //gaunam
			$b4=$row1[3]; //relwitgua
			$b5=$row1[4];  // nomnam
			$b6=$row1[5]; //relwitcus
			
			$clovounum=0;
			$clochenum=0;
			
		if(empty($_GET["typofoff"]))
	   {
		   $typofoff=0;
		   $extint=0;
	   }
	   else
	   {
		  $typofoff=$_GET["typofoff"]; 
		  $extint=$_GET["extint"];
	   }
	
////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
		{
			$joi=2;//it means join term deposit		
			$sql2="insert into temp_deposittermnew(casdat,intdat,accnum,cernum,cusid,gurnam,relwitgur,nomnam,
			relwitnom,traby,offer,extintper,depamo,matdat,intper,matamo,misamo,typofterm,witdat,
			witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,opechenum,
			clochenum,opevounum,clovounum,joi,cusnam)
			values('".$_GET['casdat']."','".$_GET['intappdat']."','".$_GET['accnum']."',
			'".$_GET['cernum']."',
			'".$b1."','".$b3."','".$b4."','".$b5."'
			,'".$b6."','".$_GET['traby']."','".$typofoff."','".$extint."',
			'".$_GET['depamo']."','".$_GET['matdat']."','".$_GET['intper']."','".$_GET['matamo']."',
			'".$misamo."','".$_GET['typofterdep']."','".$witdat."','".$witamo."','".$wittraby."',
			'".$witintper."','".$witintamo."','".$witusenam."','".$_SESSION['username']."',
			'".$deptyp."','".$sbintamo."','".$nar."','".$_SESSION['branchcode']."','".$_GET['chenum']."',
			'".$clochenum."','".$_GET['vounum']."','".$clovounum."','".$joi."','".$_GET['cusnam']."')";
			$result2=mysqli_query($con,$sql2);
			///////////////////Selecting a max idno of passing officer table//////////////////////////
			$sql2="select max(idno) from temp_deposittermnew where bracod='".$_SESSION['branchcode']."'";
			$result2=mysqli_query($con,$sql2);
			$rec=mysqli_fetch_array($result2);
			if($rec[0]!=null)
				$ide=$rec[0];
			////////////////////////////////////////////////////////////////////////////////////////////
		}
			else
			{
				$passta=3;
				$joi=2;//it means join term deposit		
				$sql2="insert into deposittermnew(casdat,intdat,accnum,cernum,cusid,gurnam,relwitgur,nomnam,
				relwitnom,traby,offer,extintper,depamo,matdat,intper,matamo,misamo,typofterm,witdat,
				witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,opechenum,
				clochenum,opevounum,clovounum,joi)
				values('".$_GET['casdat']."','".$_GET['intappdat']."','".$_GET['accnum']."',
				'".$_GET['cernum']."',
				'".$b1."','".$b3."','".$b4."','".$b5."'
				,'".$b6."','".$_GET['traby']."','".$typofoff."','".$extint."',
				'".$_GET['depamo']."','".$_GET['matdat']."','".$_GET['intper']."','".$_GET['matamo']."',
				'".$misamo."','".$_GET['typofterdep']."','".$witdat."','".$witamo."','".$wittraby."',
				'".$witintper."','".$witintamo."','".$witusenam."','".$_SESSION['username']."',
				'".$deptyp."','".$sbintamo."','".$nar."','".$_SESSION['branchcode']."','".$_GET['chenum']."',
				'".$clochenum."','".$_GET['vounum']."','".$clovounum."','".$joi."')";
							$result2=mysqli_query($con,$sql2); 
			}

			if($result2)			
			$z=1;
		///////////Inserting into Casher Table//////////////////////////////////
			if($_GET['traby']==1)	//Cash
			{
				$amo=$_GET['depamo'];
				$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
				`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
				`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
				('".$_GET['casdat']."',2,'".$_GET['typofterdep']."',0,'".$_GET['accnum']."','".$_GET['cernum']."',1,
				0,0,0,'".$amo."',0,0,0,0,0,'".$_GET['vounum']."',
				'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_GET['cusnam']."','".$nar."'
				,'".$ide."','".$passta."',3)";
				$result1=mysqli_query($con,$sql1);
			}
			else	///////////Inserting into Contra Table//////////////////////////////////
			{
				$amo=$_GET['depamo'];
					$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
					`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
					`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`sbtyp`, `sbaccnum`,`traby`,`chenum`,`voutyp`) VALUES
					('".$_GET['casdat']."',2,'".$_GET['typofterdep']."',0,'".$_GET['accnum']."','".$_GET['cernum']."',1,
						0,0,0,'".$amo."',0,0,0,0,0,'".$_GET['vounum']."',
						'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_GET['cusnam']."','".$nar."'
						,'".$ide."','".$passta."'
					,0,0,'".$_GET['traby']."','".$_GET['chenum']."',3)";
					$result1=mysqli_query($con,$sql1);
			}
		}
		
		$sql11="select heanameng,heanamkan from masterhead where idno='2'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);
		
	if($y==1 && $z==1)
	{
		echo "Inserted";
		echo "||";
		echo $_SESSION["allvoupri"];
		echo "||";
		echo $res11[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo $error;
	}
		
	}
 } 