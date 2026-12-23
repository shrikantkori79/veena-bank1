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
	
	$sql1="select cernum from depositfdnew where bracod='".$_SESSION["branchcode"]."' and typoffd='".$_GET['typoffd']."'
			and accnum='".$_GET['accnum']."' and cernum='".$_GET['cernum']."'";
	$result1=mysqli_query($con,$sql1);
	$row=mysqli_num_rows($result1);
	if($row>0)
	{ 
		echo 1;
		echo "||";
	}
	else if(is_array($arr) and is_array($arr1) )
	{
		foreach($arr as $row)
		{
			$b1=$row[0]; //cusid
			$b2=$row[1]; //cusnam
			$b3=$row[2]; //guanam
			$b4=$row[3];  // relwitgua
			$b5=$row[4]; //nomnam
			$b6=$row[5]; //relwitcus
			////////////////////////////////////Passing Officer///////////////////////////////////////
			if($_SESSION["allpasoffper"]==1)
			{
				$sql="insert into temp_jointfd(typoffd,accnum,cusid,gurnam,relwitgur,nomnam,relwitnom,cernum,bracod)
				values('".$_GET['typoffd']."','".$_GET['accnum']."','".$b1."',
				'".$b3."','".$b4."','".$b5."','".$b6."','".$_GET['cernum']."','".$_SESSION["branchcode"]."')";
				$result=mysqli_query($con,$sql);
			}
			else
			{
				$sql="insert into jointfd(typoffd,accnum,cusid,gurnam,relwitgur,nomnam,relwitnom,cernum,bracod)
				values('".$_GET['typoffd']."','".$_GET['accnum']."','".$b1."',
				'".$b3."','".$b4."','".$b5."','".$b6."','".$_GET['cernum']."','".$_SESSION["branchcode"]."')";
				$result=mysqli_query($con,$sql); 
			}
			if($result)			
			$y=1;
		}
		foreach($arr1 as $row1)
		{
			$a1=$row1[0]; //cusid
			$a2=$row1[1]; //cusnam
			$a3=$row1[2]; //guanam
			$a4=$row1[3];  // relwitgua
			$a5=$row1[4]; //nomnam
			$a6=$row1[5]; //relwitcus
			$tra=$_GET['tra'];
			if(empty($_GET['typofoff']))
			$typofoff=0;
			else
			$typofoff=$_GET['typofoff'];

			if(empty($_GET['extint']))
			$extint=0;
			else
			$extint=$_GET['extint'];

			if(empty($_GET['chenum']))
			$chenum=0;
			else
			$chenum=$_GET['chenum'];
			$witdat="1986-01-01";
			$witamo=0;
			$wittraby=0;
			$witintper=0;
			$witintamo=0;
			$sbintamo=0;
			$nar=0;
			$witusenam=0;
			$gurnam=0;
			$nomnam=0;
			$clochenum=0;
			$clovounum=0;
			$sql11="select heanameng,heanamkan from masterhead where idno='2'";
			$result11=mysqli_query($con,$sql11);
			$res11=mysqli_fetch_array($result11);

			$joi=2;//It Means Joint Fd Account
			////////////////////////////////////Passing Officer///////////////////////////////////////
			$ide=0;
			$passta=1;
			if($_SESSION["allpasoffper"]==1)
			{
				$sql2="insert into temp_depositfdnew(casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,
				traby,offer,extintper,depamo,matdat,intper,matamo,typoffd,opevounum,witamo,wittraby,witintper,
				witintamo,witusenam,creusenam,sbintamo,nar,proamo,bracod,deptyp,witdat,clovounum,opechenum,
				clochenum,joi,cusnam)
				values('".$_GET['casdat']."','".$_GET['prodat']."','".$_GET['accnum']."','".$_GET['cernum']."'
				,'".$a1."','".$a3."','".$a4."','".$a5."','".$a6."','".$tra."','".$typofoff."','".$extint."','".$_GET['depamt']."'
				,'".$_GET['matdat']."','".$_GET['interest']."','".$_GET['matamt']."','".$_GET['typoffd']."','".$_GET['vounum']."'
				,'".$witamo."','".$wittraby."','".$witintper."','".$witintamo."','".$witusenam."','".$_SESSION["username"]."','".$sbintamo."'
				,'".$nar."','".$_GET['proamt']."','".$_SESSION["branchcode"]."','".$_GET['deptyp']."',
				'".$witdat."','".$clovounum."','".$chenum."','".$clovounum."','".$joi."','".$_GET['cusnam']."')";
				$result2=mysqli_query($con,$sql2);
				///////////////////Selecting a max idno of passing officer table//////////////////////////
				$sql2="select max(idno) from temp_depositfdnew where bracod='".$_SESSION['branchcode']."'";
				$result2=mysqli_query($con,$sql2);
				$rec=mysqli_fetch_array($result2);
				if($rec[0]!=null)
					$ide=$rec[0];
				////////////////////////////////////////////////////////////////////////////////////////////
			}
			else
			{
				$passta=3;
				$sql2="insert into depositfdnew(casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,
				traby,offer,extintper,depamo,matdat,intper,matamo,typoffd,opevounum,witamo,wittraby,witintper,
				witintamo,witusenam,creusenam,sbintamo,nar,proamo,bracod,deptyp,witdat,clovounum,opechenum,
				clochenum,joi)
				values('".$_GET['casdat']."','".$_GET['prodat']."','".$_GET['accnum']."','".$_GET['cernum']."'
				,'".$a1."','".$a3."','".$a4."','".$a5."','".$a6."','".$tra."','".$typofoff."','".$extint."','".$_GET['depamt']."'
				,'".$_GET['matdat']."','".$_GET['interest']."','".$_GET['matamt']."','".$_GET['typoffd']."','".$_GET['vounum']."'
				,'".$witamo."','".$wittraby."','".$witintper."','".$witintamo."','".$witusenam."','".$_SESSION["username"]."','".$sbintamo."'
				,'".$nar."','".$_GET['proamt']."','".$_SESSION["branchcode"]."','".$_GET['deptyp']."',
				'".$witdat."','".$clovounum."','".$chenum."','".$clovounum."','".$joi."')";
				$result2=mysqli_query($con,$sql2);
			}

			///////////Inserting into Casher Table//////////////////////////////////
			$amo=$_GET['depamt'];
			if($_GET['tra']==1)	//Cash
			{
				$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
				`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
				`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
				('".$_GET['casdat']."',2,'".$_GET['typoffd']."',0,'".$_GET['accnum']."','".$_GET['cernum']."',1,
				0,0,0,'".$amo."',0,0,0,0,0,'".$_GET['vounum']."',
				'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_GET['cusnam']."','".$nar."'
				,'".$ide."','".$passta."',3)";
				$result1=mysqli_query($con,$sql1);
			}
			else	///////////Inserting into Contra Table//////////////////////////////////
			{
					$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
					`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
					`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`sbtyp`, `sbaccnum`,`traby`,`chenum`,`voutyp`) VALUES
					('".$_GET['casdat']."',2,'".$_GET['typoffd']."',0,'".$_GET['accnum']."','".$_GET['cernum']."',1,
						0,0,0,'".$amo."',0,0,0,0,0,'".$_GET['vounum']."',
						'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_GET['cusnam']."','".$nar."'
						,'".$ide."','".$passta."'
					,0,0,'".$_GET['tra']."','".$chenum."',3)";
					$result1=mysqli_query($con,$sql1);
			}
			///////////////////////////////////////////////////////////////////////////////////////////
			
			$intamo=0;
			$oldamo=0;
			$record="new";
			////////////////////////////////////Passing Officer///////////////////////////////////////
			if($_SESSION["allpasoffper"]==1)
			{
				$sql3="insert into temp_fdprovision(typoffd,accnum,cernum,prodat,proamo,intamo,oldamo,
				creusenam,bracod,record,cusnam) values('".$_GET['typoffd']."','".$_GET['accnum']."',
				'".$_GET['cernum']."','".$_GET['prodat']."','".$_GET['proamt']."','".$intamo."'
				,'".$oldamo."','".$_SESSION["username"]."','".$_SESSION["branchcode"]."','".$record."','".$_GET['cusnam']."')";
				$result3=mysqli_query($con,$sql3);
			}
			else
			{
				$sql3="insert into fdprovision(typoffd,accnum,cernum,prodat,proamo,intamo,oldamo,
				creusenam,bracod) values('".$_GET['typoffd']."','".$_GET['accnum']."',
				'".$_GET['cernum']."','".$_GET['prodat']."','".$_GET['proamt']."','".$intamo."'
				,'".$oldamo."','".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
				$result3=mysqli_query($con,$sql3);
			}

			if($result2 && $result3)
				$z=1;
		}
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
?>
