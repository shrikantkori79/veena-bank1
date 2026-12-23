<?php 
/////////Inserting A defualter list to Crystal database////////////////////////
	include 'crystal_connection.php';
	if($_GET['slno']==1)
	{
		$sqldel="delete from defaulterlist";
		odbc_exec($crycon,$sqldel);
		//$crycon->Execute($sqldel);
	}

	$todaydate=date("Y-m-d");
			$sql="insert into defaulterlist(loano,loanam,cusid,noofins,instyp,sanamt,insamt,witdat,witamt,totloapai,lasintdat,
			defamt,defdat,intper,intamt,panper,panamt,loabal,intcaluptodat,pridat,pla,mobno,cas,cat,addr1,addr2,addr3,shano,
			shatyp,sur1,sur1mobno,sur2,sur2mobno,sur3,sur3mobno,dirnam,dirmobno)
			values('".$_GET['loano']."','".$_GET['cusnam']."','".$_GET['cusid']."','".$_GET['noofins']."','".$_GET['instyp']."',
			'".$_GET['sanamt']."','".$_GET['insamt']."','".$_GET['witdat']."','".$_GET['witamt']."',
			'".$_GET['totloapai']."','".$_GET['lasintdat']."','".$_GET['defamt']."','".$_GET['defdat']."','".$_GET['intper']."',
			'".$_GET['intamt']."','".$_GET['panper']."','".$_GET['panamt']."','".$_GET['loabal']."','".$_GET['stadat']."',
			'".$todaydate."','".$_GET['pla']."','".$_GET['mobno']."','".$_GET['caste']."','".$_GET['cat']."',
			'".$_GET['addr1']."','".$_GET['addr2']."','".$_GET['addr3']."','".$_GET['shano']."','".$_GET['shatyp']."',
			'".$_GET['sur1']."','".$_GET['sur1mobno']."','".$_GET['sur2']."','".$_GET['sur2mobno']."','".$_GET['sur3']."',
			'".$_GET['sur3mobno']."','".$_GET['dirnam']."','".$_GET['dirmobno']."')";
			$result=odbc_exec($crycon,$sql);
			//$result=$crycon->Execute($sql);

		if($result)
			echo 1;
		else
		{
			$error="Error";
			echo $error;
		}
?>