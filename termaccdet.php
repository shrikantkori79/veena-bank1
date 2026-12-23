<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
//$deptyp=1; 		//1 means term Deposite type ,2 means MIS deposite
$joint=0; 		
$sql="select DATE_FORMAT(casdat,'%d %b %Y'),DATE_FORMAT(intdat,'%d %b %Y'),accnum,cernum,cusid,gurnam,relwitgur,
nomnam,relwitnom,traby,offer,extintper,depamo,DATE_FORMAT(matdat,'%d %b %Y'),intper,matamo,misamo,typofterm,
DATE_FORMAT(witdat,'%d %b %Y'),witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,opechenum,
clochenum,clovounum,opevounum,joi from deposittermnew where typofterm='".$_GET['depnam']."' and bracod='".$_GET['bracod']."'
and accnum='".$_GET['accnum']."' and cernum='".$_GET['cernum']."'  and casdat between '".$_GET['stadat']."' and 
'".$_GET['enddat']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);	
if($result) 
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
			for($j=0;$j<$fie;$j++)
			{
				$tn[$j]= $array[$j];	
			}
		$tn2=json_encode($tn);
		echo $tn2;
			
			$sql1="SELECT `bracod`, `casnameng`, `casnamkan`, `cusid`, `dat`, `cusnameng`, `dob`, `pla`, `occ`, `cas`, `pri`, 
			`gen`, `qua`, `mobnum`, `phonum`, `pancarnum`, `aadcarnum`, `votcarnumorratcarnum`, `nomnameng`, `relwitcuseng`, 
			`intnum`, `dirnam`, `cusnamkan`, `joista`, `addr1`, `addr2`, `addr3`, `kanaddr1`, `kanaddr2`, `kanaddr3` FROM 
			`customer` WHERE cusid='".$array[4]."' and bracod='".$_GET['bracod']."' ";
			$result1=mysqli_query($con,$sql1);
			$fie1=mysqli_num_fields($result1);
			$array1 = mysqli_fetch_array($result1);
			$x=0;
			$cusnamkan=$array1[22];
			$pla=$array1[7];
			$sql88="select plakan from place where plaeng='".$pla."'";
			$result88=mysqli_query($con,$sql88);
			$array88 = mysqli_fetch_array($result88);
			$plakan=$array88[0];
			
			for($j=0;$j<$fie1;$j++)
			{
				$tn1[$x][$j]= $array1[$j];	
			}
			$x++;
			if($array[25]==1 && $array[33]==2)
				$joint=1;
			/* if($array[25]==1 && $array[33]==2)
			{
				$sqlsel="select typofterm,accnum,cusid,gurnam,relwitgur,nomnam,relwitnom,cernum,bracod FROM jointterm
				where accnum='".$_GET['accnum']."' and typofterm='".$_GET['depnam']."' and bracod='".$_GET['bracod']."'
				and cernum='".$_GET['cernum']."' and cusid<>'".$array[4]."'";
				$result2=mysqli_query($con,$sqlsel);
				while($array2 = mysqli_fetch_array($result2))
				{
					$sql1="SELECT `bracod`, `casnameng`, `casnamkan`, `cusid`, `dat`, `cusnameng`, `dob`, `pla`, `occ`, `cas`, `pri`, 
					`gen`, `qua`, `mobnum`, `phonum`, `pancarnum`, `aadcarnum`, `votcarnumorratcarnum`, `nomnameng`, `relwitcuseng`, 
					`intnum`, `dirnam`, `cusnamkan`, `joista`, `addr1`, `addr2`, `addr3`, `kanaddr1`, `kanaddr2`, `kanaddr3` FROM 
					`customer` WHERE cusid='".$array2[2]."' and bracod='".$_GET['bracod']."' ";
					$result1=mysqli_query($con,$sql1);
					$fie1=mysqli_num_fields($result1);
					$array1 = mysqli_fetch_array($result1);
					for($j=0;$j<$fie1;$j++)
					{
						$tn1[$x][$j]= $array1[$j];	
					}
					$x++;
				}
			} */
	}
	else
		echo "no";
}
 else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
echo "||";
	echo $cusnamkan;	//1
	echo "||";
	echo $plakan;		//2
	echo "||";
////////////////////////////////////////
include 'currency_to_word.php';
$num=$tn[12];   //Dep amt
$word1=numbertoword($num);
$num1=$tn[15];   //Mat amt
$word2=numbertoword($num1);
/////////////////////////////////////////
	echo $word1;		//3
	echo "||";
	echo $word2;		//4
echo "||";
	
include 'crystal_connection.php';
$sqldel="delete from deposittermnew";
odbc_exec($crycon,$sqldel);
//$crycon->Execute($sqldel);

$sql="insert into deposittermnew(casdat,intdat,accnum,cernum,cusid,gurnam,relwitgur,nomnam,relwitnom,traby,offer,extintper,
depamo,matdat,intper,matamo,misamo,typofterm,witdat,witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,
sbintamo,nar,bracod,opechenum,clochenum,opevounum,clovounum,joi,depamtinword,matamoinword)
values('".$tn[0]."','".$tn[1]."','".$tn[2]."','".$tn[3]."','".$tn[4]."','".$tn[5]."','".$tn[6]."','".$tn[7]."','".$tn[8]."',
'".$tn[9]."','".$tn[10]."','".$tn[11]."','".$tn[12]."','".$tn[13]."','".($tn[14]+$tn[11])."','".$tn[15]."','".$tn[16]."','".$tn[17]."',
'".$tn[18]."','".$tn[19]."','".$tn[20]."','".$tn[21]."','".$tn[22]."','".$tn[23]."','".$tn[24]."','".$tn[25]."','".$tn[26]."',
'".$tn[27]."','".$tn[28]."','".$tn[29]."','".$tn[30]."','".$tn[31]."','".$tn[32]."','".$tn[33]."','".$word1."','".$word2."')";
odbc_exec($crycon,$sql);
//$crycon->Execute($sql);

$sqldel1="delete from customer";
odbc_exec($crycon,$sqldel1);
//$crycon->Execute($sqldel1);
for($t=0;$t<$x;$t++)
{
	if($joint==1)
	{
		$cusnameng=$tn1[$t][5]. " AND OTHERS";
		$cusnamkan=$tn1[$t][22]. " ಮತ್ತು ಇತರರು";
	}
	else 
	{
		$cusnameng=$tn1[$t][5];
		$cusnamkan=$tn1[$t][22];
	}
	$sql2="insert into customer(`bracod`, `casnameng`, `casnamkan`, `cusid`, `dat`, `cusnameng`, `dob`, `pla`, `occ`, `cas`, 
	`pri`, `gen`, `qua`, `mobnum`, `phonum`, `pancarnum`, `aadcarnum`, `votcarnumorratcarnum`, `nomnameng`, `relwitcuseng`, 
	`intnum`, `dirnam`, `cusnamkan`, `joista`, `addr1`, `addr2`, `addr3`, `kanaddr1`, `kanaddr2`, `kanaddr3`)
	values('".$tn1[$t][0]."','".$tn1[$t][1]."','".$tn1[$t][2]."','".$tn1[$t][3]."','".$tn1[$t][4]."','".$cusnameng."',
	'".$tn1[$t][6]."','".$tn1[$t][7]."','".$tn1[$t][8]."','".$tn1[$t][9]."','".$tn1[$t][10]."','".$tn1[$t][11]."',
	'".$tn1[$t][12]."','".$tn1[$t][13]."','".$tn1[$t][14]."','".$tn1[$t][15]."','".$tn1[$t][16]."','".$tn1[$t][17]."',
	'".$tn1[$t][18]."','".$tn1[$t][19]."','".$tn1[$t][20]."','".$tn1[$t][21]."','".$cusnamkan."','".$tn1[$t][23]."',
	'".$tn1[$t][24]."','".$tn1[$t][25]."','".$tn1[$t][26]."','".$tn1[$t][27]."','".$tn1[$t][28]."','".$tn1[$t][29]."')";
	odbc_exec($crycon,$sql2);
	//$crycon->Execute($sql2);
}
odbc_close($crycon);
# close the connection
/* $crycon->Close();
$crycon = null; */
	include 'connection.php';

	echo $ip;	//5
?>