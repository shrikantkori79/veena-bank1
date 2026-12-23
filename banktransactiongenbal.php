<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$sql="delete from otherbankbalance";
$result=mysqli_query($con,$sql);

// $sql1 = "SELECT `bannameng`, `acctypeng`, `accnameng`, Sum(deb), Sum(cre) FROM `banktransaction` WHERE 
// casdat <= '".$_GET['dat']."' and bracod='".$_GET['bracod']."' Group by accnameng ";
// $result1 = mysqli_query($con,$sql1);
// $rows1 = mysqli_num_rows($result1);
// $fie=mysqli_num_fields($result1);
// $tn=array(array($fie));
// if($rows1 > 0){
// 	$x=0;
// 	while($r1=mysqli_fetch_array($result1)){
// 		for($j=0;$j<$fie;$j++)
// 		{
// 			$tn[$x][$j]= $r1[$j];	
// 		}

// 		$sql2="SELECT `bannamkan` FROM `createbankmaster`where bannameng='".$tn[$x][0]."'";
// 		$result2=mysqli_query($con,$sql2);
// 		if($result2)
// 		{
// 			$r2=mysqli_fetch_array($result2);
// 			$bannamkan[$x]=$r2[0];
// 		}
// 		$sql3="SELECT `acctypkan`, `acctyp` FROM `createbankaccounttype` where acctypeng='".$tn[$x][3]."'";
// 		$result3=mysqli_query($con,$sql3);
// 		if($result3)
// 		{
// 			$r3=mysqli_fetch_array($result3);
// 			$acctypkan[$x]=$r3[0];
// 			$acctyp = $r3[1];
// 		}

// 		$sql4="SELECT `accnamkan` FROM `createbankaccountname` WHERE accnameng ='".$tn[$x][2]."'";
// 		$result4=mysqli_query($con,$sql4);
// 		if($result4)
// 		{
// 			$r4=mysqli_fetch_array($result4);
// 			$accnamkan[$x]=$r4[0];
// 		}

// 		if($acctyp == 1){
// 			$bal[$x]  = $tn[$x][3] - $tn[$x][4];
// 		}else{
// 			$bal[$x] = $tn[$x][4] - $tn[$x][3];
// 		}
// 	}

	
// }



//////////////////////Bank Transaction///////////////////////////
$ide="Bank Member";

$sql1="select bannameng,bannamkan from createbankmaster order by bannameng";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
if($row1>0)
{
	$x=0;
	$heasum=0;
	while($r1=mysqli_fetch_array($res1))
	{ 
		$heaeng44=$r1[0];
		$heakan44=$r1[1];
			
			$sql2="select acctypeng,acctypkan,acctyp from createbankaccounttype order by acctypeng";
			$res2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($res2);
			if($row2>0)
			{
				while($r2=mysqli_fetch_array($res2))
				{
					//finding credit AND Debit On this Date wrt cash and contra
						$crecash44=0;
						$debcash44=0;
						$othob=0;
						$sql8="select sum(cre),sum(deb) from banktransaction
						where casdat<='".$_GET['dat']."' and bannameng='".$r1[0]."' and acctypeng='".$r2[0]."'
						and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$crecash44=$r8[0];
						if(!$r8[1]==null)
							$debcash44=$r8[1];
						//Calculating Old balance
						$othob=$crecash44-$debcash44;
						$heasum=$heasum+$othob;
						
						if($r2[2]==1)
							$sql11="select heanameng,heanamkan from masterhead where idno='10'";
						else if($r2[2]==2)
							$sql11="select heanameng,heanamkan from masterhead where idno='11'";
						
							$result11=mysqli_query($con,$sql11);
							$res11=mysqli_fetch_array($result11);
							$head=$res11[0];
							$headkan=$res11[1];

					$sql55="insert into Otherbankbalance(head,heanameng,heanamkan,ob,identity,heakan)
					values('".$head."','".$r1[0]." ".$r2[0]."','".$r1[1]." ".$r2[1]."','".$othob."','".$ide."',
					'".$headkan."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;
					else
					{
						$error=mysqli_error($con);
						echo $error;
					}
				}
				
			}
		
			/* $sql55="insert into balancesheet(head,heanameng,heanamkan,ob)
					values('".$r1[0]."','".$r1[0]."','".$r1[2]."','".$heasum."')";
					$result55=mysqli_query($con,$sql55);
					if($result55)
						$x=1;	 */					
						
					
	}//End of Share Name while
	if($x==0)
	{
		$error=mysqli_error($con);
		echo $error;
	}
}//end of if

$sql2 = "SELECT * FROM Otherbankbalance ";
$result2 = mysqli_query($con,$sql2);
$rows2 = mysqli_num_rows($result2);
if($rows2 > 0){
	echo 1;
}
else echo 0;