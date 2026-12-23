<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$joint=0;
$sql="select DATE_FORMAT(casdat,'%d %b %Y'),DATE_FORMAT(prodat,'%d %b %Y'),accnum,cernum,cusid,guanam,relwitgua,nomnam,
relwitcus,traby,offer,extintper,depamo,DATE_FORMAT(matdat,'%d %b %Y'),intper,matamo,typoffd,opevounum,clovounum,opechenum,
clochenum,DATE_FORMAT(witdat,'%d %b %Y'),witamo,wittraby,witintper,witintamo,witusenam,creusenam,sbintamo,nar,proamo,bracod,
deptyp,joi from depositfdnew where typoffd='".$_GET['depnam']."' and bracod='".$_GET['bracod']."' and
 accnum='".$_GET['accnum']."' and cernum='".$_GET['cernum']."' and casdat between 
'".$_GET['stadat']."' and '".$_GET['enddat']."' ";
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
			
			$cusnamkan=$array1[22];
			$pla=$array1[7];
			$sql88="select plakan from place where plaeng='".$pla."'";
			$result88=mysqli_query($con,$sql88);
			$array88 = mysqli_fetch_array($result88);
			$plakan=$array88[0];
			
			for($j=0;$j<$fie1;$j++)
			{
				$tn1[$j]= $array1[$j];	
			}
			if($array[33]==2)//Checking account is joint or not
				$joint=1;
	}
	else echo "no";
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
$sqldel="delete from depositfdnew";
odbc_exec($crycon,$sqldel);
//$crycon->Execute($sqldel);
////////////////////////////////////////

$sql="insert into depositfdnew(casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,traby,offer,extintper,depamo,matdat,intper
,matamo,typoffd,opevounum,clovounum,opechenum,clochenum,witdat,witamo,wittraby,witintper,witintamo,witusenam,creusenam,
sbintamo,nar,proamo,bracod,deptyp,joi,depamtinword,matamoinword)
	values('".$tn[0]."','".$tn[1]."','".$tn[2]."','".$tn[3]."',
	'".$tn[4]."','".$tn[5]."','".$tn[6]."','".$tn[7]."'
	,'".$tn[8]."','".$tn[9]."','".$tn[10]."','".$tn[11]."',
	'".$tn[12]."','".$tn[13]."','".($tn[14]+$tn[11])."','".$tn[15]."',
	'".$tn[16]."','".$tn[17]."','".$tn[18]."','".$tn[19]."','".$tn[20]."',
	'".$tn[21]."','".$tn[22]."','".$tn[23]."','".$tn[24]."',
	'".$tn[25]."','".$tn[26]."','".$tn[27]."','".$tn[28]."','".$tn[29]."',
	'".$tn[30]."','".$tn[31]."','".$tn[32]."','".$tn[33]."','".$word1."','".$word2."')";
odbc_exec($crycon,$sql);
//$crycon->Execute($sql);

$sqldel1="delete from customer";
odbc_exec($crycon,$sqldel1);
//$crycon->Execute($sqldel1);
if($joint==1)
	{
		$cusnameng=$tn1[5]. " AND OTHERS";
		$cusnamkan=$tn1[22]. " ಮತ್ತು ಇತರರು";
	}
	else 
	{
		$cusnameng=$tn1[5];
		$cusnamkan=$tn1[22];
	}
$sql2="insert into customer(`bracod`, `casnameng`, `casnamkan`, `cusid`, `dat`, `cusnameng`, `dob`, `pla`, `occ`, `cas`, 
`pri`, `gen`, `qua`, `mobnum`, `phonum`, `pancarnum`, `aadcarnum`, `votcarnumorratcarnum`, `nomnameng`, `relwitcuseng`, 
`intnum`, `dirnam`, `cusnamkan`, `joista`, `addr1`, `addr2`, `addr3`, `kanaddr1`, `kanaddr2`, `kanaddr3`)
	values('".$tn1[0]."','".$tn1[1]."','".$tn1[2]."','".$tn1[3]."',
	'".$tn1[4]."','".$cusnameng."','".$tn1[6]."','".$tn1[7]."'
	,'".$tn1[8]."','".$tn1[9]."','".$tn1[10]."','".$tn1[11]."',
	'".$tn1[12]."','".$tn1[13]."','".$tn1[14]."','".$tn1[15]."',
	'".$tn1[16]."','".$tn1[17]."','".$tn1[18]."','".$tn1[19]."','".$tn1[20]."',
	'".$tn1[21]."','".$cusnamkan."','".$tn1[23]."','".$tn1[24]."',
	'".$tn1[25]."','".$tn1[26]."','".$tn1[27]."','".$tn1[28]."','".$tn1[29]."')";
odbc_exec($crycon,$sql2);
//$crycon->Execute($sql2);
//odbc_close($crycon);
# close the connection
/* $crycon->Close();
$crycon = null; */

	include 'connection.php';

	echo $ip;
?>