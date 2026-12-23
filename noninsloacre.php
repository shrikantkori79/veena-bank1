<?php
	include 'session.php';
	include 'connection.php';
	if(mysqli_connect_errno())
	{
		echo "Failed to connect to mysqli:".mysqli_connect_error();
	}
	else
	{
		if((!empty($_POST['vounum'])) && ($_POST["sta"]==1))
		{
			$sql11="select heanameng,heanamkan from masterhead where idno='3'";
			$result11=mysqli_query($con,$sql11);
			$res11=mysqli_fetch_array($result11);

			if(!empty($_POST['nar']))
				$nar=$_POST['nar'];
			else
				$nar=0;
			if(!empty($_POST['chenum']))
				$chenum=$_POST['chenum'];
			else
				$chenum=0;
			$duedat="1986-01-01";
			$loapaid=$_POST['priamo'];
			$intpaid=$_POST['intamo'];
			$panintpai=$_POST['panintamo'];
			$misc=$_POST['mis'];
			$witamo=0;
			$trato=0;
			$traaccnum=0;
			////////////////////////////////////Passing Officer///////////////////////////////////////
			$ide=0;
			$passta=1;
			if($_SESSION["allpasoffper"]==1)
			{
				$sql1="insert into temp_noninstalment_loan_tran(typofloa,loanum,casdat,intdat,duedat,
				witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,
				traby,bracod,vounum,trato,traaccnum,cusnam) values('".$_POST['loanamlis']."','".$_POST['loanum']."',
				'".$_POST['casdat']."','".$_POST['intdat']."','".$duedat."',
				'".$witamo."','".$loapaid."','".$intpaid."','".$panintpai."',
				'".$misc."','".$_POST['intper1']."','".$_POST['panint1']."','".$nar."',
				'".$_SESSION["username"]."','".$chenum."','".$_POST['traby']."',
				'".$_SESSION["branchcode"]."','".$_POST['vounum']."','".$trato."','".$traaccnum."','".$_POST['loanam']."')";
				$result1=mysqli_query($con,$sql1);
				if($result1)
				echo"<script>alert('Transaction Is Passed to Passing Officer')</script>";
				else
				{
					$error=mysqli_error($con);
					echo "<script> alert(\"$error\");</script>";
				}
				///////////////////Selecting a max idno of passing officer table//////////////////////////
				$sql2="select max(idnum) from temp_noninstalment_loan_tran where bracod='".$_SESSION['branchcode']."'";
				$result2=mysqli_query($con,$sql2);
				$rec=mysqli_fetch_array($result2);
				if($rec[0]!=null)
					$ide=$rec[0];
				////////////////////////////////////////////////////////////////////////////////////////////
			}
			else
			{
				$passta=3;
				$sql1="insert into noninstalment_loan_tran(typofloa,loanum,casdat,intdat,duedat,
				witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,
				traby,bracod,vounum,trato,traaccnum) values('".$_POST['loanamlis']."','".$_POST['loanum']."',
				'".$_POST['casdat']."','".$_POST['intdat']."','".$duedat."',
				'".$witamo."','".$loapaid."','".$intpaid."','".$panintpai."',
				'".$misc."','".$_POST['intper1']."','".$_POST['panint1']."','".$nar."',
				'".$_SESSION["username"]."','".$chenum."','".$_POST['traby']."',
				'".$_SESSION["branchcode"]."','".$_POST['vounum']."','".$trato."','".$traaccnum."')";
				$result1=mysqli_query($con,$sql1);
				if($result1)
				echo"<script> alert('Non-Installment Loan Paid Successfully');</script>";
				else
				{
					$error=mysqli_error($con);
					echo "<script> alert(\"$error\");</script>";
				}
			}
			if($result1)
			{
				///////////Inserting into Casher Table//////////////////////////////////
				if($_POST['traby']==1)	//Cash
				{
					$amo=$loapaid;
					$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
					`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
					`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
					('".$_POST['casdat']."',3,'".$_POST['loanamlis']."',0,'".$_POST['loanum']."','0',1,
					0,0,'".$misc."','".$amo."','".$intpaid."','".$panintpai."',0,0,0,'".$_POST['vounum']."',
					'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['loanam']."','".$nar."'
					,'".$ide."','".$passta."',7)";
					$result1=mysqli_query($con,$sql1);
				}
				else	///////////Inserting into Contra Table//////////////////////////////////
				{
					$amo=$loapaid;
						$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
						`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
						`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
						('".$_POST['casdat']."',3,'".$_POST['loanamlis']."',0,'".$_POST['loanum']."','0',1,
						0,0,'".$misc."','".$amo."','".$intpaid."','".$panintpai."',0,0,0,'".$_POST['vounum']."',
						'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['loanam']."','".$nar."'
						,'".$trato."','".$traaccnum."','".$_POST['traby']."','".$chenum."','".$ide."','".$passta."',7)";
						$result1=mysqli_query($con,$sql1);
				}
			}
			else
			{
				$error=mysqli_error($con);
				echo "<script> alert(\"$error\");</script>";
			}
		}
	}
?>
<html>
<head>
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="noninsloafunction.js"></script>
<script src="header.js"></script>
<script>
	var xmlhttp = newobject();
	//OnWindow Load Check Num Box hidden
	window.onload = function(e) {
		var chenum = document.getElementById("chenum");
		chenum.style.visibility = "hidden";
		window.history.forward(0);
		document.form.casdat.focus();
		////Date lock Check
		if(sessionStorage.getItem("datelockstatus") == 1) document.getElementById("dat").readOnly = true;
		else if(sessionStorage.getItem("datelockstatus") == 0) document.getElementById("dat").readOnly = false;
	};
	document.onkeydown = function(e) {
		if(e.ctrlKey && (e.keyCode === 85)) {
			return false;
		}
		if(e.keyCode === 27) //Escape
			window.open("empty.php", "blankpage");
	};

	function printbox() {
		var chenum = document.getElementById("chenum");
		chenum.style.visibility = "visible";
	}

	function hidebox() {
		var chenum = document.getElementById("chenum");
		chenum.style.visibility = "hidden";
	}

	function empty() {
		//Clearing the Table Values
		var table1 = document.getElementById("table");
		var rowcount1 = table1.rows.length;
		var j = 0;
		for(var i = 0; i <= rowcount1 - 1; i++) {
			table1.deleteRow(j);
		}
		var list = document.getElementsByClassName("border");
		for(var i = 0; i < list.length; i++) {
			list[i].innerHTML = "";
		}
		var list1 = document.getElementsByClassName("tradet");
		for(var i = 0; i < list1.length; i++) {
			list1[i].value = "";
		}
	}
	//global declaration
	var array;
	var array1;
	var intamo2;
	var panintamo2;
	var sur1;
	var sur2;
	var sur3;

	function printdetail() {
		var instyploa = document.form.loanamlis.value;
		var loanum = document.form.loanum.value;
		if(loanum) {
			if(xmlhttp && instyploa) {
				xmlhttp.open("GET", "noninsloadebdetfetch.php?instyploa=" + instyploa + "&loanum=" + loanum, true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						if(xmlhttp.responseText) {
							document.form.intamo.value = 0;
							document.form.panintamo.value = 0;
							document.form.mis.value = mis;
							//Clearing the Table Values
							var table1 = document.getElementById("table");
							var rowcount1 = table1.rows.length;
							var j = 0;
							for(var i = 0; i <= rowcount1 - 1; i++) {
								table1.deleteRow(j);
							}
							var data = xmlhttp.responseText.split("||");
							sur1 = data[9];
							sur2 = data[10];
							sur3 = data[11];
							/////////Printing int% and panel int%
							//alert(data[7])
							if(data[5] == "no") {
								document.getElementById('intper').innerHTML = masintper;
								document.getElementById('panint').innerHTML = maspanper;
								document.form.intper1.value = masintper;
								document.form.panint1.value = maspanper;
							} else {
								document.getElementById('intper').innerHTML = data[5];
								document.getElementById('panint').innerHTML = data[6];
								document.form.intper1.value = data[5];
								document.form.panint1.value = data[6];
							}
							//fetching passbook record
							array1 = new Array();
							array1 = JSON.parse(data[8]);
							var intdat1 = new Date(document.form.intdat.value);
							var intdat2 = new Date(data[4]);
							if(data[1] == "null") {
								alert("Not Yet Withdrawal");
								empty();
							} else if(intdat1 < intdat2) {
								alert("Selected Loan Interest is updated Till " + data[4]);
								document.form.intdat.value = data[4];
								empty();
							} else {
								document.getElementById('totsanamo').innerHTML = data[0];
								document.getElementById('witamo').innerHTML = data[1];
								document.getElementById('loabal').innerHTML = data[2];
								array = new Array();
								array = JSON.parse(data[7]);
								//alert(array);
								//Table Display
								//Inserting headlines
								var table = document.getElementById("table");
								document.getElementById("table").style.width = "90%";
								var rowcount = table.rows.length;
								var row = table.insertRow(rowcount);
								row.style.textAlign = "center";
								var tit1 = row.insertCell(0);
								tit1.setAttribute('colspan', 12);
								tit1.innerHTML = "<center><h4><b>Installment Detail";
								var rowcount = table.rows.length;
								var row = table.insertRow(rowcount);
								var tit1 = row.insertCell(0);
								tit1.innerHTML = "<b>SL.NO";
								var tit2 = row.insertCell(1);
								tit2.style.width = "15%";
								tit2.innerHTML = "<b>With Date";
								var tit3 = row.insertCell(2);
								tit3.style.width = "15%";
								tit3.innerHTML = "<b>Int date";
								var tit4 = row.insertCell(3);
								tit4.style.width = "15%";
								tit4.innerHTML = "<b>Due Date";
								var tit5 = row.insertCell(4);
								tit5.innerHTML = "<b>With amo";
								var tit6 = row.insertCell(5);
								tit6.innerHTML = "<b>Bal Amo";
								var tit7 = row.insertCell(6);
								tit7.innerHTML = "<b>Nor Days";
								var tit8 = row.insertCell(7);
								tit8.innerHTML = "<b>Int Per";
								var tit9 = row.insertCell(8);
								tit9.innerHTML = "<b>Int Amo";
								var tit10 = row.insertCell(9);
								tit10.innerHTML = "<b>Pan Days";
								var tit11 = row.insertCell(10);
								tit11.innerHTML = "<b>Pan Int Per";
								var tit12 = row.insertCell(11);
								tit12.innerHTML = "<b>Pan Int Amo";
								var table = document.getElementById("table");
								var rowcount = table.rows.length;
								var cnt1 = 1;
								var bal = Number(data[3]);
								var totintamo = 0;
								var totpanintamo = 0;
								for(var i = 0; i < array.length; i++) {
									var row = table.insertRow(rowcount + i);
									row.style.textAlign = "right";
									var cell1 = row.insertCell(0);
									cell1.innerHTML = cnt1;
									var cell2 = row.insertCell(1);
									var casdat = new Date(array[i][2]);
									var staday = casdat.getUTCDate();
									var stamon = casdat.getUTCMonth() + 1;
									var stayea = casdat.getUTCFullYear();
									if(staday < 10) staday = "0" + staday;
									if(stamon < 10) stamon = "0" + stamon;
									var dat2 = staday + "/" + stamon + "/" + stayea;
									cell2.innerHTML = dat2;
									var cell3 = row.insertCell(2);
									var intdat = new Date(array[i][3]);
									var staday = intdat.getUTCDate();
									var stamon = intdat.getUTCMonth() + 1;
									var stayea = intdat.getUTCFullYear();
									if(staday < 10) staday = "0" + staday;
									if(stamon < 10) stamon = "0" + stamon;
									var dat = staday + "/" + stamon + "/" + stayea;
									cell3.innerHTML = dat;
									var cell4 = row.insertCell(3);
									var duedat = new Date(array[i][4]);
									var staday = duedat.getUTCDate();
									var stamon = duedat.getUTCMonth() + 1;
									var stayea = duedat.getUTCFullYear();
									if(staday < 10) staday = "0" + staday;
									if(stamon < 10) stamon = "0" + stamon;
									var dat3 = staday + "/" + stamon + "/" + stayea;
									cell4.innerHTML = dat3;
									var cell5 = row.insertCell(4);
									cell5.innerHTML = Number(array[i][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
									var cell6 = row.insertCell(5);
									if(bal >= Number(array[i][5])) {
										bal = bal - Number(array[i][5]);
										cell6.innerHTML = 0.00;
										newbal = 0;
									} else {
										cell6.innerHTML = (Number(array[i][5]) - bal).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
										newbal = Number(array[i][5]) - bal;
										bal = 0;
									}
									var cell7 = row.insertCell(6);
									var witdat = new Date(array[i][3]);
									var intdat = new Date(document.form.intdat.value);
									var norday = Math.round((intdat - witdat) / (1000 * 60 * 60 * 24));
									cell7.innerHTML = norday;
									var cell8 = row.insertCell(7);
									//cell8.innerHTML=document.form.intper.value;
									cell8.innerHTML = array[i][17];
									var intperc = array[i][17];
									var cell9 = row.insertCell(8);
									var intamo = ((Number(newbal) * norday * Number(intperc)) / 36500).toFixed(2);
									cell9.innerHTML = intamo.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
									totintamo = totintamo + Number(intamo);
									var cell10 = row.insertCell(9);
									var duedat = new Date(array[i][4]);
									var panday;
									if(intdat > duedat) panday = Math.round((intdat - duedat) / (1000 * 60 * 60 * 24));
									else panday = 0;
									cell10.innerHTML = panday;
									var cell11 = row.insertCell(10);
									//cell11.innerHTML=document.form.panint.value;
									cell11.innerHTML = array[i][10];
									var panper = array[i][10];
									var cell12 = row.insertCell(11);
									var panintamo = ((Number(newbal) * panday * Number(panper)) / 36500).toFixed(2);
									cell12.innerHTML = panintamo.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
									totpanintamo = totpanintamo + Number(panintamo);
									cnt1 = cnt1 + 1;
								}
								document.form.intamo.value = Math.round(totintamo);
								document.form.panintamo.value = Math.round(totpanintamo);
								intamo2 = Number(document.form.intamo.value);
								panintamo2 = Number(document.form.panintamo.value);
							}
						}
					}
				}
				xmlhttp.send(null);
			}
		}
	}

	function validate(priamo) {
		if(isNaN(priamo)) {
			alert("Only Numbers are allowed");
			document.form.priamo.value = "";
			document.form.priamo.focus();
		} else if(priamo > Number(document.getElementById('loabal').innerHTML)) {
			alert("Principle Amount Is More Than Balance");
			document.form.priamo.value = "";
			document.form.priamo.focus();
		} else add();
	}

	function add() {
		if(isNaN(document.form.mis.value)) {
			alert("Alphabates Are Not Allowed");
			if(mis) document.form.mis.value = mis;
			else document.form.mis.value = 0;
			document.form.mis.focus();
		}
		if(isNaN(document.form.intamo.value)) {
			alert("Alphabates Are Not Allowed");
			if(intamo2) document.form.intamo.value = intamo2;
			else document.form.intamo.value = 0;
			document.form.intamo.focus();
		}
		if(isNaN(document.form.panintamo.value)) {
			alert("Alphabates Are Not Allowed");
			if(panintamo2) document.form.panintamo.value = panintamo2;
			else document.form.panintamo.value = 0;
			document.form.panintamo.focus();
		}
		var totvouamo = 0;
		var priamo = Number(document.form.priamo.value);
		var intamo = Number(document.form.intamo.value);
		var panintamo = Number(document.form.panintamo.value);
		var mis = Number(document.form.mis.value);
		document.form.totvouamo.value = priamo + intamo + panintamo + mis;
	}
	var noofrow = 0;

	function passbook() {
		var loanum = document.form.loanum.value;
		var instyploa = document.form.loanamlis.value;
		var frodat = document.form.frodat.value;
		var todat = document.form.todat.value;
		//Clearing the Table Values
		var table1 = document.getElementById("table");
		var rowcount1 = table1.rows.length;
		var j = 0;
		for(var i = 0; i <= rowcount1 - 1; i++) {
			table1.deleteRow(j);
		}
		if(xmlhttp && instyploa && loanum && frodat && todat) {
			xmlhttp.open("GET", "noninsloapassbook.php?instyploa=" + instyploa + "&loanum=" + loanum + "&frodat=" + frodat + "&todat=" + todat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText)
					var data = xmlhttp.responseText.split("||");
					if(xmlhttp.responseText) {
						var array1 = new Array();
						array1 = JSON.parse(data[0]);
						var bal = Number(data[1]);
						noofrow = data[2];
						//alert(noofrow)
						//Inserting headlines
						var table = document.getElementById("table");
						document.getElementById("table").style.width = "90%";
						//var rowcount=table.rows.length;
						var rowcount = table.rows.length;
						var row = table.insertRow(0);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 11);
						tit1.innerHTML = "<center><h4><b>Passbook";
						var rowcount = table.rows.length;
						var row = table.insertRow(rowcount);
						row.style.textAlign = "center";
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b>SL.no";
						var tit2 = row.insertCell(1);
						tit2.style.width = "15%";
						tit2.innerHTML = "<b>Cash Date";
						var tit3 = row.insertCell(2);
						tit3.style.width = "15%";
						tit3.innerHTML = "<b>Int date";
						var tit4 = row.insertCell(3);
						tit4.innerHTML = "<b>Withdraw";
						var tit5 = row.insertCell(4);
						tit5.innerHTML = "<b>Loan Paid";
						var tit6 = row.insertCell(5);
						tit6.innerHTML = "<b>balance";
						var tit7 = row.insertCell(6);
						tit7.innerHTML = "<b>Int paid";
						var tit8 = row.insertCell(7);
						tit8.innerHTML = "<b>Pan paid";
						var tit9 = row.insertCell(8);
						tit9.innerHTML = "<b>Misc";
						var tit10 = row.insertCell(9);
						tit10.innerHTML = "<b>nar";
						var tit11 = row.insertCell(10);
						tit11.innerHTML = "<b>user";
						var table = document.getElementById("table");
						var rowcount = table.rows.length;
						var cnt1 = 1;
						var totwitamt = 0;
						var totloaamt = 0;
						var totintamt = 0;
						var totpanamt = 0;
						var totmisamt = 0;
						for(var i = 0; i < array1.length; i++) {
							var row = table.insertRow(rowcount + i);
							var cell1 = row.insertCell(0);
							cell1.innerHTML = cnt1;
							var cell2 = row.insertCell(1);
							var casdat = new Date(array1[i][2]);
							var staday = casdat.getUTCDate();
							var stamon = casdat.getUTCMonth() + 1;
							var stayea = casdat.getUTCFullYear();
							if(staday < 10) staday = "0" + staday;
							if(stamon < 10) stamon = "0" + stamon;
							var dat2 = staday + "/" + stamon + "/" + stayea;
							cell2.innerHTML = dat2;
							var cell3 = row.insertCell(2);
							var intdat = new Date(array1[i][3]);
							var staday = intdat.getUTCDate();
							var stamon = intdat.getUTCMonth() + 1;
							var stayea = intdat.getUTCFullYear();
							if(staday < 10) staday = "0" + staday;
							if(stamon < 10) stamon = "0" + stamon;
							var dat3 = staday + "/" + stamon + "/" + stayea;
							cell3.innerHTML = dat3;
							var cell4 = row.insertCell(3);
							cell4.style.textAlign = "right";
							cell4.innerHTML = Number(array1[i][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							totwitamt = totwitamt + Number(array1[i][5]);
							var cell5 = row.insertCell(4);
							cell5.style.textAlign = "right";
							cell5.innerHTML = Number(array1[i][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							totloaamt = totloaamt + Number(array1[i][6]);
							var cell6 = row.insertCell(5);
							cell6.style.textAlign = "right";
							if(array1[i][6] == 0) //if loa amo=0
								bal = bal + Number(array1[i][5]);
							else if(array1[i][5] == 0) //if wit amo=0
								bal = bal - Number(array1[i][6]);
							cell6.innerHTML = bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var cell7 = row.insertCell(6);
							cell7.style.textAlign = "right";
							cell7.innerHTML = Number(array1[i][7]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							totintamt = totintamt + Number(array1[i][7]);
							var cell8 = row.insertCell(7);
							cell8.style.textAlign = "right";
							cell8.innerHTML = Number(array1[i][8]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							totpanamt = totpanamt + Number(array1[i][8]);
							var cell9 = row.insertCell(8);
							cell9.style.textAlign = "right";
							cell9.innerHTML = Number(array1[i][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							totmisamt = totmisamt + Number(array1[i][9]);
							var cell10 = row.insertCell(9);
							cell10.innerHTML = array1[i][12];
							var cell11 = row.insertCell(10);
							cell11.innerHTML = array1[i][13];
							cnt1++;
						}
						/////////Adding Total row to the table//////////////////
						var row = table.insertRow(rowcount + i);
						var cell1 = row.insertCell(0);
						cell1.setAttribute('colspan', 3);
						cell1.style.textAlign = "right";
						cell1.innerHTML = "<b>Total";
						var cell1 = row.insertCell(1);
						cell1.style.textAlign = "right";
						cell1.innerHTML = "<b>" + totwitamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var cell1 = row.insertCell(2);
						cell1.style.textAlign = "right";
						cell1.innerHTML = "<b>" + totloaamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var cell1 = row.insertCell(3);
						cell1.innerHTML = "";
						var cell1 = row.insertCell(4);
						cell1.style.textAlign = "right";
						cell1.innerHTML = "<b>" + totintamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var cell1 = row.insertCell(5);
						cell1.style.textAlign = "right";
						cell1.innerHTML = "<b>" + totpanamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var cell1 = row.insertCell(6);
						cell1.style.textAlign = "right";
						cell1.innerHTML = "<b>" + totmisamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var cell1 = row.insertCell(7);
						cell1.setAttribute('colspan', 2);
						cell1.innerHTML = "";
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	function printloanstatement() {
		/*  var divToPrint=document.getElementById("table");
		var instyploa=document.form.loanamlis.value;
		var name=document.getElementById("loanam").value;
		var cusid=document.form.cusid.value;
		var no=document.form.loanum.value;
		var newWin= window.open("");
		newWin.document.write("<h3><b><u>LOAN STATEMENT</u></b></h3>");
		newWin.document.write("<b>Loaner Name:</b>"+name);
		newWin.document.write("<br><b>Loan Name:</b>"+instyploa);
		newWin.document.write("<br><b>Loan No:</b>"+no);
		newWin.document.write("<br><b>Customer ID:</b>"+cusid);
		newWin.document.write("<br><b>Sanction Amt:</b>"+document.getElementById('totsanamo').innerHTML);
		newWin.document.write("<br><b>Int%:</b>"+document.getElementById('intper').innerHTML +" %");
		newWin.document.write("<br><b>Panel Int%:</b>"+document.getElementById('panint').innerHTML+" %");
		newWin.document.write("<br><b>Surity1:</b>"+sur1);
		newWin.document.write("<br><b>Surity2:</b>"+sur2);
		newWin.document.write("<br><b>Surity3:</b>"+sur3);
		newWin.document.write("<br><br> "+divToPrint.outerHTML);
		newWin.document.title="LOAN PASSBOOK"; */
		var stadat = new Date(document.form.frodat.value);
		var staday = stadat.getUTCDate();
		var stamon = stadat.getUTCMonth();
		var stayea = stadat.getUTCFullYear();
		dat1 = staday + "/" + (stamon + 1) + "/" + stayea;
		var enddat = new Date(document.form.todat.value);
		var endday = enddat.getUTCDate();
		var endmon = enddat.getUTCMonth();
		var endyea = enddat.getUTCFullYear();
		dat2 = endday + "/" + (endmon + 1) + "/" + endyea;
		var divToPrint = document.getElementById("table");
		var instyploa = document.form.loanamlis.value;
		var name = document.getElementById("loanam").value;
		var cusid = document.form.cusid.value;
		var no = document.form.loanum.value;
		var newWin = window.open("");
		newWin.document.write(text);
		newWin.document.write("<hr>");
		newWin.document.write("<h3><b><u>LOAN STATEMENT</u></b></h3>");
		newWin.document.write("<b>From Date:" + dat1);
		newWin.document.write("<br>To Date:" + dat2);
		newWin.document.write("<br><table border='1' cellspacing=0; cellpadding=0;><tr><td><b>Loaner Name:</b>" + name + "</td>");
		newWin.document.write("<td><b>Int:</b>" + document.getElementById('intper').innerHTML + " %</td></tr>");
		newWin.document.write("<tr><td><b>Loan Name:</b>" + instyploa + "</td>");
		newWin.document.write("<td><b>Panel Int:</b>" + document.getElementById('panint').innerHTML + " %</td></tr>");
		newWin.document.write("<tr><td><b>Loan No:</b>" + no + "</td>");
		newWin.document.write("<td><b>Surity1:</b>" + sur1 + "</td></tr>");
		newWin.document.write("<tr><td><b>Customer ID:</b>" + cusid + "</td>");
		newWin.document.write("<td><b>Surity2:</b>" + sur2 + "</td></tr>");
		newWin.document.write("<tr><td><b>Sanction Amt:</b>" + document.getElementById('totsanamo').innerHTML + "</td>");
		newWin.document.write("<td><b>Surity3:</b>" + sur3 + "</td></tr></table>");
		newWin.document.write("<br><br> " + divToPrint.outerHTML);
		newWin.document.title = "LOAN PASSBOOK";
	}

	function printintperandpanint1(instyploa) {
		//Clearing the Table Values
		var table1 = document.getElementById("table");
		var rowcount1 = table1.rows.length;
		var j = 0;
		for(var i = 0; i <= rowcount1 - 1; i++) {
			table1.deleteRow(j);
		}
		empty();
		printintperandpanint(instyploa);
	}

	function message() {
		if(document.getElementById('witamo').innerHTML == 0) alert("can Not Be Credit With Withdrawal Amount is Zero");
		else {
			var msg = confirm('Do You Want To Credit?');
			if(msg) document.form.sta.value = 1;
			else {
				alert("You Have Cancled");
				document.form.sta.value = 2;
			}
		}
	}

	function displayname(name) {
		document.getElementById('loanam').setAttribute('title', name);
	}

	function loancoverpage() {
		var loanam = document.getElementById("loanamlis").value;
		var loanum = document.getElementById("loanum").value;
		var cusnam = document.getElementById("loanam").value;
		var bracod = document.getElementById("bracod").value;
		if(xmlhttp && loanam && loanum && cusnam){
			xmlhttp.open("GET", "loancoverpage.php?loanam=" + loanam + "&loanum=" + loanum + "&cusnam=" + cusnam + 
			"&bracod=" + bracod, true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						if(xmlhttp.responseText) {
							alert(xmlhttp.responseText);
						}
					}
				}
			xmlhttp.send(null);
		}
	}
</script>
</head>

<body oncontextmenu="return false">
<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>

<?php include "formhead.php"; ?>

        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary">
				<div class="panel-heading">
					<h3 class="panel-title">
						<table style="width:100%;margin-left:-1%">
							<tr>
								<td align="lift">
									<font color="white" size="5">NON-INSTALLMENT LOAN CREDIT</font>
								</td>
								<td align="right">
									<font color="#feb588" size="4">Branch Name : </font>
									<font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
									<input type="hidden" name="bracod" id="bracod" value="<?php echo $_SESSION['branchcode'] ?>">
								</td>
							</tr>
						</table>
					</h3>
				</div>
				<div class="panel-body">
					<form name="form" id="form" action="<?php $_PHP_SELF ?>" method="POST" onsubmit="return message();">
<table style="width:10%;align:left">
<tr>
<td><font color="red">*</font><font color="white">Cashbook Date</font><br>
<input type="date" name="casdat" value="<?php echo $_SESSION['logdate'];?>" required  id="dat" onfocusout="document.form.intdat.value=this.value"
style="width:180px"></td><td>
<font color="red">*</font><font color="white">Interest Date</font><br>
<input type="date" name="intdat" value="<?php echo $_SESSION['logdate'];?>" required
onfocusout="printdetail()" style="width:180px" <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> ></td>
<td><font color="red">*</font><font color="white">Voucher Number</font><br>
<input type="text" name="vounum" required autocomplete="off" size="15">
<input type="hidden" name="sta" />
</td>
<td><font color="red">*</font><font color="white">Loan Type In Eng</font><br>
<?php
$sql="select loanameng from loanmaster where typofloa='2' order by loanameng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="loanamlis" id="loanamlis" onfocusout="printintperandpanint1(this.value)"
	required  style="width:200px;height:28">';
	echo'<option> </option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<!--<td ><font color="red">*</font>Kannada Name
<center><div style="width:200px;background-color:white" id="typofloakan">&nbsp; </div></td>--->
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<!--<td>Loaner List<br>
<select name="loalis" id="loalis" multiple onfocusout="printnamandnum(this.value)" ></select>
</td>--->
<td colspan="2" style="vertical-align:top">
<font color="red">*</font><font color="white">Customer Name / ID</font><br>
<?php
include 'cusnam2.php';
?>
</td>
<td style="vertical-align:top">
	<font color="red">*</font>
	<font color="white">Loan No</font><br>
	<select name="loanum" id="loanum" required onfocusout="printloanam(this.value)" style="height:28;width:180">
		<option></option>
	</select>
	<fieldset style="width:100%">
		<legend align="center">Transaction By</legend>
		<input type="radio" name="traby" value="1" checked onclick="hidebox()"> Cash  &nbsp;
		<input type="radio" name="traby" value="2" onclick="printbox()" > Contra<br>
		<input type="text" id="chenum" name="chenum"  size="10" placeholder="cheque.no"></font>
	</fieldset>
 </td>
 <!--<td>
<font color="red">*</font>Loaner Name<br>
<input type="text" name="loanam" id="loanam" size="15"
readonly></td>--->
<td bgcolor="#C0C0C0" style="vertical-align:top">
<font style="font-weight:bold"><u>[Loan.No-->Balance]</u></font>
<div class="scrolldisplay3" id="loanlist"></div>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2" style="vertical-align:top">
<fieldset style="width:350px;margin:5px;">
<legend align="center" style="font-size:15px;font-weight:bold">Loan Credit Description</legend>
<table  style="width:100%;align:left">
<tr>
<td><font color="red">*</font>Principle Amt <br>
<input type="text" class="tradet" name="priamo" onkeyup="validate(this.value)" required size="10"></td>
<td><font color="red">*</font>Interest Amt<br>
<input type="text" class="tradet" name="intamo" onkeyup="add()" size="10" required 
<?php if($_SESSION['allvouedi']==0) echo "readonly"; ?>
/></td>
</tr>

<tr>
<td><font color="red">*</font>Panel Int Amt<br>
<input type="text" class="tradet" name="panintamo" onkeyup="add()" size="10" required 
<?php if($_SESSION['allvouedi']==0) echo "readonly"; ?>
/></td>
<td><font color="red">*</font>Miscellaneous<br>
<input type="text" class="tradet" name="mis" onkeyup="add()" size="10" required 
<?php if($_SESSION['allvouedi']==0) echo "readonly"; ?>
/></td>
</tr>

<tr>
<td><font color="red">*</font>Tot Vouc Amt<br>
<input type="text" class="tradet" name="totvouamo" size="10" readOnly /></td>
<td ><font color="red">*</font>Narration<br>
<textarea cols="10" class="tradet" rows="1" name="nar">
</textarea></td>
</tr>

</table>
</fieldset>
</td>

 <td colspan="2" style="vertical-align:top">
<fieldset style="width:390px;margin:5px">
<legend align="center" style="font-size:15px;font-weight:bold">Loan Detail</legend>
<table style="width:100%;align:left">
<tr>
<td><font color="red">*</font>Tot San amt <br>
<div class="border" name="totsanamo" id="totsanamo" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div>
</td>
<td colspan="2"><font color="red">*</font>Withdrawal Amt <br>
<div class="border" name="witamo" id="witamo" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div>
</td>
</tr>

<tr>
<td ><font color="red">*</font>Loan Balance<br>
<div class="border" name="loabal" id="loabal" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div>
</td>
<td ><font color="red">*</font>Interest%<br>
<div class="border" name="intper" id="intper" style="width:80px;background-color:#C0C0C0;" > &nbsp; </div>
</td>
<input type="hidden" name="intper1" id="intper1"/>
<td>
<font color="red">*</font>Panel Int%<br>
<div class="border" name="panint" id="panint" style="width:80px;background-color:#C0C0C0;" > &nbsp; </div>
</td>
<input type="hidden" name="panint1" id="panint1"/>
</tr>
</table>
</fieldset>
<center>
<button class="btn btn-info btn-lg" style="font-size:18px;width:100px;height:45px" type="submit" name="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:140px;height:45px"
onclick=" document.getElementById('form').reset();
empty();
/* var select1= document.getElementById('loalis');
	select1.options.length=0; */
	document.form.casdat.focus();
	var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	//Clearing the Table Values
	var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	//document.getElementById('typofloakan').innerHTML='&nbsp;';
	var select2=document.getElementById('loanum');
	select2.options.length=0;
	select2.options[select2.options.length] = new Option('');">
	<span class="glyphicon glyphicon-refresh"><b>REFRESH</span>
</button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:18px;width:90px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center><br>
</td>
</tr>

<tr bgcolor="gray">
<td colspan="5">
<br>
<b>From Date:<input type="date" name="frodat" style="width:180px" value="<?php echo $_SESSION["logdate"];?>" />
To Date: <input type="date" name="todat" style="width:180px" value="<?php echo $_SESSION["logdate"];?>" />&nbsp;
<button type="button" class="btn btn-info btn-lg" value="Passbook" onclick="passbook()" style="width:110px">
<span class="glyphicon glyphicon-book"><b> Show <br>Passbook</span></button>&nbsp;
<button type="button" class="btn btn-info btn-lg" value="Installments" onclick="printdetail()" style="font-size:15px;width:120px">
<span ><b>Show <br>Installment</span></button><br><br>
</center>
&nbsp; &nbsp; &nbsp; &nbsp; <b>Sl.No From:<input type="text" name="slnofro" size="9px" /> &nbsp; &nbsp;
Sl.No To: <input type="text" name="slnoto" size="9px" />
<br>
<br>
<center>
	<table id="table" border="2" cellspacing="2" cellpadding="2" class="Blanktable" width="500px">
<tr bgcolor="#C0C0C0">
<td>&nbsp; &nbsp; </td>
<td>&nbsp; &nbsp; </td>
<td>&nbsp; &nbsp; </td>
<td>&nbsp; &nbsp; </td>
<td>&nbsp; &nbsp; </td>
<td>&nbsp; &nbsp; </td>
<td>&nbsp; &nbsp; </td>
<td>&nbsp; &nbsp; </td>
<td>&nbsp; &nbsp; </td>
<td>&nbsp; &nbsp; </td>
<td>&nbsp; &nbsp; </td>
<td>&nbsp; &nbsp; </td>
</tr>
</table>
<br>
<input type="button" id="print" class="btn btn-info" value="Print Statement"
onclick="printloanstatement()" style="font-size:18px;">
<input type="button" id="printpasbok" class="btn btn-info" value="Print Passbook"
onclick="printloanpassbook()" style="font-size:18px">
<input type="button" id="cover" class="btn btn-info" value="Loan Cover Page"
onclick="loancoverpage()" style="font-size:18px">

</center><br>
</td>
</tr>

</table>
<table  cellspacing=0 cellpadding=0 id="table2" style="margin-left:-10px;font-size:15;">
</table>
</center>
</form></center>
</body>
</html>