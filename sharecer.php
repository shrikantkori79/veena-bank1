<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$clodat = "1986-01-01";
if($_GET["ref"] == 1){
	$sql="select selsha,shanum,shadat,cusid,nomnam,relwitcus,clodat,bracod,idno FROM newshare
	where selsha='".$_GET['depnam']."' and bracod='".$_GET['bracod']."' and shanum='".$_GET['accnum']."'";
}
else{
	$sql="select selsha,shanum,shadat,cusid,nomnam,relwitcus,clodat,bracod,idno FROM newshare
	where selsha='".$_GET['depnam']."' and bracod='".$_GET['bracod']."' and 
	(clodat >= '".$_GET['stadat']."' or clodat = '".$clodat."') order by shanum";
}
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);	
if($result)
{
	$i = 0;
	while($array = mysqli_fetch_array($result))
	{
		
		for($j=0;$j<$fie;$j++)
		{
			$tn[$i][$j]= $array[$j];	
		}
		/* $tn2=json_encode($tn);
		echo $tn2; */
		$sql1="SELECT `bracod`, `casnameng`, `casnamkan`, `cusid`, `dat`, `cusnameng`, `dob`, `pla`, `occ`, `cas`, `pri`,`gen`, `qua`, `mobnum`, `phonum`, `pancarnum`, `aadcarnum`, `votcarnumorratcarnum`, `nomnameng`, `relwitcuseng`,`intnum`, `dirnam`, `cusnamkan`, `joista`, `addr1`, `addr2`, `addr3`, `kanaddr1`, `kanaddr2`, `kanaddr3` FROM `customer` WHERE cusid='".$array[3]."' and bracod='".$_GET['bracod']."' ";
		$result1=mysqli_query($con,$sql1);
		$fie1=mysqli_num_fields($result1);
		$array1 = mysqli_fetch_array($result1);
		for($j=0;$j<$fie1;$j++)
			{
				$tn1[$i][$j]= $array1[$j];	
			}
		//Accessing share detail
		$sql2="SELECT `dat`,`shanam`,`shanum`,`debcre`,`traby`,`chenum`,`trato`,`traaccnum`,`facval`,`numofsha`,`entfee`,`sercha`,`mis`,`nar`,`idnum`,`vounum`,`creusenam`,`shafro`,`shato`,`bracod` from sharetran WHERE shanum='".$array[1]."' and shanam='".$_GET['depnam']."' and bracod='".$_GET['bracod']."' ";
		$result2=mysqli_query($con,$sql2);
		$fie2=mysqli_num_fields($result2);
		$x=0;
		while($array2 = mysqli_fetch_array($result2)){
			for($j=0;$j<$fie2;$j++){
				$tn2[$x][$j]= $array2[$j];	
			}
			$x++;
			
		}
		/* $tn3=json_encode($tn2);
		echo $tn3; */
		$i++;
	}
}
else{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);

include 'crystal_connection.php';
$sqldel="delete from newshare";
odbc_exec($crycon,$sqldel);
//$crycon->Execute($sqldel);

////////////////////////////////////////
/* include 'currency_to_word.php';
$num=$tn[12];   //Dep amt
$word1=numbertoword($num);
$num1=$tn[15];   //Mat amt
$word2=numbertoword($num1); */
/////////////////////////////////////////
for($k=0;$k< $i ;$k++)
{
	$sql="insert into newshare(selsha,shanum,shadat,cusid,nomnam,relwitcus,clodat,bracod)
	values('".$tn[$k][0]."','".$tn[$k][1]."','".$tn[$k][2]."','".$tn[$k][3]."','".$tn[$k][4]."','".$tn[$k][5]."','".$tn[$k][6]."','".$tn[$k][7]."')";
	$res1=odbc_exec($crycon,$sql);
	//$res1=$crycon->Execute($sql);
}

$sqldel1="delete from customer";
odbc_exec($crycon,$sqldel1);
//$crycon->Execute($sqldel1);
for($k = 0;$k< $i; $k++){
	$sql2="insert into customer(`bracod`, `casnameng`, `casnamkan`, `cusid`, `dat`, `cusnameng`,`dob`,`pla`, `occ`, `cas`, `pri`, `gen`, `qua`, `mobnum`, `phonum`, `pancarnum`, `aadcarnum`, `votcarnumorratcarnum`, `nomnameng`,`relwitcuseng`,`intnum`,`dirnam`,`cusnamkan`,`joista`,`addr1`,`addr2`,`addr3`,`kanaddr1`, `kanaddr2`, `kanaddr3`)
	values('".$tn1[$k][0]."','".$tn1[$k][1]."','".$tn1[$k][2]."','".$tn1[$k][3]."','".$tn1[$k][4]."',
	'".$tn1[$k][5]."','".$tn1[$k][6]."','".$tn1[$k][7]."','".$tn1[$k][8]."','".$tn1[$k][9]."','".$tn1[$k][10]."',
	'".$tn1[$k][11]."','".$tn1[$k][12]."','".$tn1[$k][13]."','".$tn1[$k][14]."','".$tn1[$k][15]."',
	'".$tn1[$k][16]."','".$tn1[$k][17]."','".$tn1[$k][18]."','".$tn1[$k][19]."','".$tn1[$k][20]."',
	'".$tn1[$k][21]."','".$tn1[$k][22]."','".$tn1[$k][23]."','".$tn1[$k][24]."','".$tn1[$k][25]."',
	'".$tn1[$k][26]."','".$tn1[$k][27]."','".$tn1[$k][28]."','".$tn1[$k][29]."')";
	$res2=odbc_exec($crycon,$sql2);
	//$res2=$crycon->Execute($sql2);
}
$sqldel1="delete from sharetran";
odbc_exec($crycon,$sqldel1);
//$crycon->Execute($sqldel1);
for($k=0;$k<$x;$k++){
	$sql3="insert into sharetran(`dat`,`shanam`,`shanum`,`debcre`,`traby`,`chenum`,`trato`,`traaccnum`,`facval`,`numofsha`,`entfee`,`sercha`,`mis`,`nar`,`vounum`,`creusenam`,`shafro`,`shato`,`bracod`)
	values('".$tn2[$k][0]."','".$tn2[$k][1]."','".$tn2[$k][2]."','".$tn2[$k][3]."','".$tn2[$k][4]."',
	'".$tn2[$k][5]."','".$tn2[$k][6]."','".$tn2[$k][7]."','".$tn2[$k][8]."','".$tn2[$k][9]."','".$tn2[$k][10]."',
	'".$tn2[$k][11]."','".$tn2[$k][12]."','".$tn2[$k][13]."','".$tn2[$k][15]."',
	'".$tn2[$k][16]."','".$tn2[$k][17]."','".$tn2[$k][18]."','".$tn2[$k][19]."')";
	$res3=odbc_exec($crycon,$sql3);
}
//$res3=$crycon->Execute($sql3);
if($res1 && $res2 )
	echo 1;
odbc_close($crycon);
# close the connection
/* $crycon->Close();
$crycon = null; */
include 'connection.php';
echo "||";
echo $ip;
?>