<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
?>
<html>
<head> 
<script src="w3.js"></script>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <link rel="stylesheet" type="text/css" href="css/smoothness/jquery-ui-1.8.17.custom.css">
	<!--<link rel="stylesheet" type="text/css" href="css/main.css">-->

    <script type="text/javascript" src="js/jquery/jquery-1.7.1.min.js"></script>
    <script type="text/javascript" src="js/jquery/jquery-ui-1.8.17.custom.min.js"></script>
    <script type="text/javascript" src="../dist/jspdf.debug.js"></script>
    <script type="text/javascript" src="js/basic.js"></script>

	<script src="w3.js"></script>
	<script src="xmlobject.js"></script>
	<script src="bracodnam.js"></script>
	<script src="header.js"></script>
	<script src="place.txt"></script>
<script>
	var dat1;
	var dat2;
	window.onload = function(e) {
		window.history.forward(0);
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		document.form.stadat.focus();
		var upbutton = document.getElementById("upbutton");
		upbutton.style.display = "none";
	};

	document.onkeydown = function(e) {
		if(e.ctrlKey && (e.keyCode === 85)) {
			return false;
		}
		if(e.keyCode === 27) //Escape 
			window.open("empty.php", "blankpage");
	};

	$(function() {
		$("#accordion-basic, #accordion-text, #accordion-graphic").accordion({
			autoHeight: false,
			navigation: true
		});
		$("#tabs").tabs();
		$(".button").button();
	});

	function checkamount1(framo) {
		if(isNaN(framo)) {
			alert("Only Alphabates are Allowed");
			document.form.depamolimfro.value = 0;
		}
	}

	function checkamount2(toamo) {
		var depamolimfro = Number(document.form.depamolimfro.value);
		if(isNaN(toamo)) {
			alert("Only Alphabates are Allowed");
			document.form.depamolimto.value = "";
		} else if(toamo && Number(toamo) < depamolimfro) {
			alert("To Amount Must be Greater Than From Amount");
			document.form.depamolimto.value = "";
		}
	}

	var xmlhttp = newobject();

	function printdate() {
		var stadat = new Date(document.form.stadat.value);
		var staday = stadat.getUTCDate();
		var stamon = stadat.getUTCMonth();
		var stayea = stadat.getUTCFullYear();
		dat1 = staday + "/" + (stamon + 1) + "/" + stayea;
		var enddat = new Date(document.form.enddat.value);
		var endday = enddat.getUTCDate();
		var endmon = enddat.getUTCMonth();
		var endyea = enddat.getUTCFullYear();
		dat2 = endday + "/" + (endmon + 1) + "/" + endyea;
	}

	function emptytable() {
		//Clearing the Table Values
		var table1 = document.getElementById("table");
		var rowcount1 = table1.rows.length;
		var j = 0;
		for(var i = 0; i <= rowcount1 - 1; i++) {
			table1.deleteRow(j);
		}
	}

	////////////////////////Generating DayBook////////////////////////////////////
	//Global Declaration 
	var loatra;
	var cusnameng;
	var cusnamkan;
	var loakan;

	function gendayboo() {
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var selque1 = document.form.selque1.value;
		var selque2 = document.form.selque2.value;
		var sort = document.form.sort.value;
		if(xmlhttp && bracod != 0 && deptyp != 0 && selque1 != 0 && sort != 0) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "noninsloainfofetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&deptyp=" + deptyp + "&selque1=" + selque1 + "&selque2=" + selque2 + "&sort=" + sort, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					document.getElementById("loaimg").src = "";
					var data = xmlhttp.responseText.split("||");
					if(xmlhttp.responseText == "incorrect") alert("No Tranasaction");
					else if(xmlhttp.responseText == 0) alert("No Records");
					else {
						alert("generated successfully");
						//alert(xmlhttp.responseText);
						loatra = JSON.parse(data[0]);
						cusnameng = JSON.parse(data[1]);
						cusnamkan = JSON.parse(data[2]);
						loakan = data[3];
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	function debtabletitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit3 = row.insertCell(1);
		tit3.innerHTML = "<b>Date";
		var tit4 = row.insertCell(2);
		tit4.innerHTML = "<b>Type of Non-Ins Loan";
		var tit5 = row.insertCell(3);
		tit5.innerHTML = "<b>Loan No";
		var tit6 = row.insertCell(4);
		tit6.innerHTML = "<b>Loaner Name";
		var tit7 = row.insertCell(5);
		tit7.innerHTML = "<b>Debit Amt";
		var tit8 = row.insertCell(6);
		tit8.innerHTML = "<b>Tran By";
		var tit8 = row.insertCell(7);
		tit8.innerHTML = "<b>Check No";
		var tit9 = row.insertCell(8);
		tit9.innerHTML = "<b>Narration";
	}

	function debit() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var selque1 = document.form.selque1.value;
		var sort = document.form.sort.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0 && selque1 != 0 && sort != 0) {
			//Clearing the Table Values
			emptytable();
			debtabletitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var debamo = 0;
			for(var i = 0; i < loatra.length; i++) {
				if(Number(loatra[i][5]) > 0) //credit=0 means Debit
				{
					var row = table.insertRow(rowcount + (cnt1 - 1));
					var cell1 = row.insertCell(0);
					cell1.innerHTML = cnt1;
					var cell3 = row.insertCell(1);
					cell3.innerHTML = loatra[i][2]; //Date
					var cell4 = row.insertCell(2);
					cell4.innerHTML = loatra[i][0]; //Type of Non-ins loan
					var cell5 = row.insertCell(3);
					cell5.innerHTML = loatra[i][1]; //Account Number
					var cell6 = row.insertCell(4);
					cell6.innerHTML = cusnameng[i]; //Customer Name
					var cell7 = row.insertCell(5);
					cell7.style.textAlign = 'right';
					cell7.innerHTML = Number(loatra[i][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Debit
					debamo = debamo + Number(loatra[i][5]);
					var cell8 = row.insertCell(6);
					if(loatra[i][14] == 1) var traby = "Cash";
					else var traby = "Contra";
					cell8.innerHTML = traby; //tra by
					var cell8 = row.insertCell(7);
					cell8.innerHTML = loatra[i][13]; //Check Number
					var cell9 = row.insertCell(8);
					cell9.innerHTML = loatra[i][11]; //Narration
					cnt1++;
				}
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 5);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total</b>';
			var tit1 = row.insertCell(1);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + debamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>Non-Installment Loan Debit Details</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
			mywin.document.write('<b>Branch Name: ' + branam + '<br>');
			mywin.document.write('<b>Loan Name: ' + deptyp + '<br>');
			mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			//Clearing the Table Values
			emptytable();
			/* mywin.print();
			mywin.close(); */
		}
	}

	function cretabletitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit3 = row.insertCell(1);
		tit3.innerHTML = "<b>Date";
		var tit4 = row.insertCell(2);
		tit4.innerHTML = "<b>Type of Ins Loan";
		var tit5 = row.insertCell(3);
		tit5.innerHTML = "<b>Loan No";
		var tit6 = row.insertCell(4);
		tit6.innerHTML = "<b>Loaner Name";
		var tit7 = row.insertCell(5);
		tit7.innerHTML = "<b>Credit Amt";
		var tit8 = row.insertCell(6);
		tit8.innerHTML = "<b>Interest Amt";
		var tit9 = row.insertCell(7);
		tit9.innerHTML = "<b>Tran By";
		var tit10 = row.insertCell(8);
		tit10.innerHTML = "<b>Check No";
		var tit11 = row.insertCell(9);
		tit11.innerHTML = "<b>Narration";
	}

	function credit() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var selque1 = document.form.selque1.value;
		var sort = document.form.sort.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0 && selque1 != 0 && sort != 0) {
			//Clearing the Table Values
			emptytable();
			cretabletitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var creamo = 0;
			var intamo = 0;
			for(var i = 0; i < loatra.length; i++) {
				if(Number(loatra[i][6]) > 0) //Debit=0 means Credit
				{
					var row = table.insertRow(rowcount + (cnt1 - 1));
					var cell1 = row.insertCell(0);
					cell1.innerHTML = cnt1;
					var cell3 = row.insertCell(1);
					cell3.innerHTML = loatra[i][2]; //Date
					var cell4 = row.insertCell(2);
					cell4.innerHTML = loatra[i][0]; //Type of ins loan
					var cell5 = row.insertCell(3);
					cell5.innerHTML = loatra[i][1]; //Account Number
					var cell6 = row.insertCell(4);
					cell6.innerHTML = cusnameng[i]; //Customer Name
					var cell7 = row.insertCell(5);
					cell7.style.textAlign = 'right';
					cell7.innerHTML = Number(loatra[i][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit
					creamo = creamo + Number(loatra[i][6]);
					var cell7 = row.insertCell(6);
					cell7.style.textAlign = 'right';
					cell7.innerHTML = Number(loatra[i][7]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Int amount
					intamo = intamo + Number(loatra[i][7]);
					var cell8 = row.insertCell(7);
					if(loatra[i][14] == 1) var traby = "Cash";
					else var traby = "Contra";
					cell8.innerHTML = traby; //tra by
					var cell8 = row.insertCell(8);
					cell8.innerHTML = loatra[i][13]; //Check Number
					var cell9 = row.insertCell(9);
					cell9.innerHTML = loatra[i][11]; //Narration
					cnt1++;
				}
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 5);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total</b>';
			var tit1 = row.insertCell(1);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + creamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + intamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>Non-Installment Loan Credit Details</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
			mywin.document.write('<b>Branch Name: ' + branam + '<br>');
			mywin.document.write('<b>Loan Name: ' + deptyp + '<br>');
			mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			/* mywin.print();
			mywin.close(); */
			//Clearing the Table Values
			emptytable();
		}
	}

	function debcretitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		row.style.textAlign = "center";
		var tit1 = row.insertCell(0);
		tit1.setAttribute('rowspan', 2);
		tit1.innerHTML = "<b>SL.No";
		var tit3 = row.insertCell(1);
		tit3.setAttribute('rowspan', 2);
		tit3.innerHTML = "<b>Date";
		var tit4 = row.insertCell(2);
		tit4.setAttribute('rowspan', 2);
		tit4.innerHTML = "<b>Type of Ins Loan";
		var tit5 = row.insertCell(3);
		tit5.setAttribute('rowspan', 2);
		tit5.innerHTML = "<b>Loan No";
		var tit6 = row.insertCell(4);
		tit6.setAttribute('rowspan', 2);
		tit6.innerHTML = "<b>Loaner Name";
		var tit7 = row.insertCell(5);
		tit7.setAttribute('colspan', 3);
		tit7.innerHTML = "<b>Credit";
		var tit8 = row.insertCell(6);
		tit8.setAttribute('colspan', 2);
		tit8.innerHTML = "<b>Debit";
		var tit9 = row.insertCell(7);
		tit9.setAttribute('rowspan', 2);
		tit9.innerHTML = "<b>Check No";
		var tit10 = row.insertCell(8);
		tit10.setAttribute('rowspan', 2);
		tit10.innerHTML = "<b>Narration";
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		row.style.textAlign = 'center';
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>Cash";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Contra";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Int amt";

		var tit1 = row.insertCell(3);
		tit1.innerHTML = "<b>Cash";
		var tit2 = row.insertCell(4);
		tit2.innerHTML = "<b>Contra";
	}

	function creanddeb() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var selque1 = document.form.selque1.value;
		var sort = document.form.sort.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0 && selque1 != 0 && sort != 0) {
			//Clearing the Table Values
			emptytable();
			debcretitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var cretotcas = 0;
			var cretotcon = 0;
			var cretotint = 0;
			var debtotcas = 0;
			var debtotcon = 0;
			for(var i = 0; i < loatra.length; i++) {
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell3 = row.insertCell(1);
				cell3.innerHTML = loatra[i][2]; //Date
				var cell4 = row.insertCell(2);
				cell4.innerHTML = loatra[i][0]; //Type of Loan
				var cell5 = row.insertCell(3);
				cell5.innerHTML = loatra[i][1]; //Loan Number
				var cell6 = row.insertCell(4);
				cell6.innerHTML = cusnameng[i]; //Customer Name
				var cell6 = row.insertCell(5);
				var cell7 = row.insertCell(6);
				var cell8 = row.insertCell(7);
				var cell9 = row.insertCell(8);
				var cell10 = row.insertCell(9);
				cell6.style.textAlign = 'right';
				cell7.style.textAlign = 'right';
				cell8.style.textAlign = 'right';
				cell9.style.textAlign = 'right';
				cell10.style.textAlign = 'right';
				if(loatra[i][14] == 1) {
					cell7.innerHTML = "0.00";
					cell10.innerHTML = "0.00";
					cell6.innerHTML = Number(loatra[i][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit
					cell8.innerHTML = Number(loatra[i][7]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //int amount
					cell9.innerHTML = Number(loatra[i][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //debit
					cretotcas = cretotcas + Number(loatra[i][6]);
					debtotcas = debtotcas + Number(loatra[i][5]);
					cretotint = cretotint + Number(loatra[i][7]);
				} else {
					cell6.innerHTML = "0.00";
					cell9.innerHTML = "0.00";
					cell7.innerHTML = Number(loatra[i][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit
					cell8.innerHTML = Number(loatra[i][7]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //int amount
					cell10.innerHTML = Number(loatra[i][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //debit
					cretotcon = cretotcon + Number(loatra[i][6]);
					debtotcon = debtotcon + Number(loatra[i][5]);
					cretotint = cretotint + Number(loatra[i][7]);
				}
				var cell9 = row.insertCell(10);
				cell9.style.textAlign = "center";
				cell9.innerHTML = loatra[i][13]; //Check Number
				var cell10 = row.insertCell(11);
				cell10.innerHTML = loatra[i][11]; //Narration
				cnt1++;
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			row.style.textAlign = "right";
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 5);
			tit1.innerHTML = '<b>Total</b>';
			var tit1 = row.insertCell(1);
			tit1.innerHTML = '<b>' + cretotcas.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			tit1.innerHTML = '<b>' + cretotcon.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(3);
			tit1.innerHTML = '<b>' + cretotint.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(4);
			tit1.innerHTML = '<b>' + debtotcas.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(5);
			tit1.innerHTML = '<b>' + debtotcon.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(6);
			var tit1 = row.insertCell(7);
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>Non-Installment Loan Debit&Credit Details</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
			mywin.document.write('<b>Branch Name: ' + branam + '<br>');
			mywin.document.write('<b>Loan Name: ' + deptyp + '<br>');
			mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			/* mywin.print();
			mywin.close(); */
			//excel
			var html = text + "<br><center><font size='4'><b>Non-Installment Loan Debit And Credit Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Loan Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
			window.location = URL.createObjectURL(new Blob([html], {
				type: "application/vnd.ms-excel"
			}));
			//Clearing the Table Values
			emptytable();
		}
	}

	//////////////////////////Generating Balance Sheet/////////////////////////////
	// Global Declaration
	var tralis;
	var loakan1;

	function genbal() {
		var stadat = "1986-01-01";
		var enddat = document.form.stadat.value;
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var depamolimfro = Number(document.form.depamolimfro.value);
		var depamolimto = Number(document.form.depamolimto.value);
		if(xmlhttp && bracod != 0 && deptyp != 0 && depamolimto) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "noninsloabalrepfetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&deptyp=" + deptyp + "&depamolimfro=" + depamolimfro + "&depamolimto=" + depamolimto, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					document.getElementById("loaimg").src = "";
					var data = xmlhttp.responseText.split("||");
					if(data[0] == "no records") alert("No Records");
					else if(data[0] == "no loaner") alert("No Loans");
					else {
						alert("generated successfully");
						// alert(xmlhttp.responseText);
						tralis = JSON.parse(data[0]); //Tran Bal List wrt loan num
						loakan1 = data[1]; //Loan Kannada Name
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	function balengtitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit3 = row.insertCell(1);
		tit3.innerHTML = "<b>Loan Number";
		var tit4 = row.insertCell(2);
		tit4.innerHTML = "<b>Loaner Name";
		var tit4 = row.insertCell(3);
		tit4.innerHTML = "<b>Customer ID";
		var tit5 = row.insertCell(4);
		tit5.innerHTML = "<b>Balance";
		var tit5 = row.insertCell(5);
		tit5.innerHTML = "<b>Place";
		var tit5 = row.insertCell(6);
		tit5.innerHTML = "<b>Occupation";
		var tit5 = row.insertCell(7);
		tit5.innerHTML = "<b>Caste";
		var tit5 = row.insertCell(8);
		tit5.innerHTML = "<b>Priority";
		var tit5 = row.insertCell(9);
		tit5.innerHTML = "<b>Gender";
		var tit5 = row.insertCell(10);
		tit5.innerHTML = "<b>Mobile No";
		var tit5 = row.insertCell(11);
		tit5.innerHTML = "<b>Aadhar Card No";
		var tit5 = row.insertCell(12);
		tit5.innerHTML = "<b>Address";
		var tit5 = row.insertCell(13);
		tit5.innerHTML = "<b>DCC Bank Acc.No";
		var tit5 = row.insertCell(14);
		tit5.innerHTML = "<b>Qualification";
		var tit5 = row.insertCell(15);
		tit5.innerHTML = "<b>Pan Card.No";
		var tit5 = row.insertCell(16);
		tit5.innerHTML = "<b>Voter Card.No";
		var tit5 = row.insertCell(17);
		tit5.innerHTML = "<b>Ration Card.No";
		var tit5 = row.insertCell(18);
		tit5.innerHTML = "<b>Income Cer.No";
		var tit5 = row.insertCell(19);
		tit5.innerHTML = "<b>Income Cer.Date";
		var tit5 = row.insertCell(20);
		tit5.innerHTML = "<b>Nominee Name";
		var tit5 = row.insertCell(21);
		tit5.innerHTML = "<b>Relation with Customer";
		// -----------------------Updating Last Withdrawal date And Withdrawal Ammount -------------------------------///
		var tit5 = row.insertCell(22);
		tit5.innerHTML = "<b>Last Withdraw Date";
		var tit5 = row.insertCell(23);
		tit5.innerHTML = "<b>Last Withdraw Amount";
	}

	function balwitnam() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var depamolimto = Number(document.form.depamolimto.value);
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0 && depamolimto) {
			//Clearing the Table Values
			emptytable();
			balengtitle();
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			//alert(rowcount);
			var cnt1 = 1;
			var balamo = 0;
			for(var i = 0; i < tralis.length; i++) {
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell3 = row.insertCell(1);
				cell3.innerHTML = tralis[i][0]; //Loan Number
				var cell4 = row.insertCell(2);
				cell4.innerHTML = tralis[i][5]; //Loaner Name
				var cell4 = row.insertCell(3);
				cell4.innerHTML = tralis[i][7]; //Customer ID
				var cell5 = row.insertCell(4);
				cell5.style.textAlign = 'right';
				cell5.innerHTML = Number(tralis[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Balance
				balamo = balamo + Number(tralis[i][4]);
				var cell4 = row.insertCell(5);
				cell4.innerHTML = tralis[i][8];
				var cell4 = row.insertCell(6);
				cell4.innerHTML = tralis[i][9];
				var cell4 = row.insertCell(7);
				cell4.innerHTML = tralis[i][10];
				var cell4 = row.insertCell(8);
				cell4.innerHTML = tralis[i][11];
				var cell4 = row.insertCell(9);
				if(tralis[i][12] == 1) var gen = "Male";
				else var gen = "Female";
				cell4.innerHTML = gen;
				var cell4 = row.insertCell(10);
				cell4.innerHTML = tralis[i][13];
				var cell4 = row.insertCell(11);
				cell4.innerHTML = tralis[i][14];
				var cell4 = row.insertCell(12);
				cell4.innerHTML = tralis[i][15] + "," + tralis[i][16] + "," + tralis[i][17];
				var cell4 = row.insertCell(13);
				cell4.innerHTML = tralis[i][25];
				var cell12 = row.insertCell(14);
				cell12.innerHTML = tralis[i][26]; //Qualification
				var cell12 = row.insertCell(15);
				cell12.innerHTML = tralis[i][27]; //pancar.no
				var cell12 = row.insertCell(16);
				cell12.innerHTML = tralis[i][28]; //vot.car.no
				var cell12 = row.insertCell(17);
				cell12.innerHTML = tralis[i][29]; //rat car.no
				var cell12 = row.insertCell(18);
				cell12.innerHTML = tralis[i][30]; //inc cer no
				var cell12 = row.insertCell(19);
				cell12.innerHTML = tralis[i][31]; //inc cer dat
				var cell12 = row.insertCell(20);
				cell12.innerHTML = tralis[i][33]; //Nominee Name
				var cell12 = row.insertCell(21);
				cell12.innerHTML = tralis[i][34]; //Relation with customer

				// -----------------------Updating Last Withdrawal date And Withdrawal Ammount -------------------------------///
				var cell12 = row.insertCell(22);
				cell12.innerHTML = tralis[i][35]; //Relation with customer
				var cell12 = row.insertCell(23);
				cell12.innerHTML = Number(tralis[i][36]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Relation with customer
				cnt1++;
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 4);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total</b>';
			var tit1 = row.insertCell(1);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + balamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>Non-Installment Loan Balancing Details With Name</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
			mywin.document.write('<b>Branch Name: ' + branam + '<br>');
			mywin.document.write('<b>Loan Name: ' + deptyp + '<br>');
			mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			/* mywin.print();
			mywin.close(); 
			*/
			//excel
			var html = text + "<br><center><font size='4'><b>Non-Installment Loan Balancing Detail With Name</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Loan Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
			window.location = URL.createObjectURL(new Blob([html], {
				type: "application/vnd.ms-excel"
			}));
			//Clearing the Table Values
			emptytable();
		}
	}

	function balwitkannam() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var depamolimto = Number(document.form.depamolimto.value);
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0 && depamolimto) {
			//Clearing the Table Values
			emptytable();
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.innerHTML = "<b>ಕ್ರಮ ಸಂಖ್ಯೆ";
			var tit3 = row.insertCell(1);
			tit3.innerHTML = "<b>ಸಾಲದ ನಂಬರ";
			var tit4 = row.insertCell(2);
			tit4.innerHTML = "<b>ಸದಸ್ಯರ ಹೆಸರು";
			var tit4 = row.insertCell(3);
			tit4.innerHTML = "<b>ಸದಸ್ಯ  ಸಂಖ್ಯೆ";
			var tit5 = row.insertCell(4);
			tit5.innerHTML = "<b>ಬಾಕಿ";
			var tit5 = row.insertCell(5);
			tit5.innerHTML = "<b>ಊರು";
			var tit5 = row.insertCell(6);
			tit5.innerHTML = "<b>ಕೆಲಸ";
			var tit5 = row.insertCell(7);
			tit5.innerHTML = "<b>ಜಾತಿ";
			var tit5 = row.insertCell(8);
			tit5.innerHTML = "<b>ಪಂಗಡ";
			var tit5 = row.insertCell(9);
			tit5.innerHTML = "<b>ಲಿಂಗ";
			var tit5 = row.insertCell(10);
			tit5.innerHTML = "<b>ಮೊಬೈಲ್ ನಂಬರ";
			var tit5 = row.insertCell(11);
			tit5.innerHTML = "<b>ಆಧಾರ ಕಾರ್ಡ ನಂಬರ";
			var tit5 = row.insertCell(12);
			tit5.innerHTML = "<b>ವಿಳಾಸ";
			var tit5 = row.insertCell(13);
			tit5.innerHTML = "<b>ಡಿ ಸಿ ಸಿ  ಖಾತೆ ಸಂಖ್ಯೆ";
			var tit5 = row.insertCell(14);
			tit5.innerHTML = "<b>ವಿದ್ಯಾರ್ಹತ್ತೆ";
			var tit5 = row.insertCell(15);
			tit5.innerHTML = "<b>ಪಾನ್ ಕಾರ್ಡ್ ನಂ";
			var tit5 = row.insertCell(16);
			tit5.innerHTML = "<b>ವೋಟರ್ ಕಾರ್ಡ್ ನಂ";
			var tit5 = row.insertCell(17);
			tit5.innerHTML = "<b>ರೇಶನ್ ಕಾರ್ಡ್ ನಂ";
			var tit5 = row.insertCell(18);
			tit5.innerHTML = "<b>ಆದಾಯ ಕಾರ್ಡ್ ನಂ";
			var tit5 = row.insertCell(19);
			tit5.innerHTML = "<b>ಆದಾಯ ಕಾರ್ಡ್ ದಿನಾಂಕ";
			var tit5 = row.insertCell(20);
			tit5.innerHTML = "<b>ನೊಮಿನಿ ಹೆಸರು";
			var tit5 = row.insertCell(21);
			tit5.innerHTML = "<b>ಕಸ್ಟಮರ್ ರಿಲೇಶನ್ ";

			// -----------------------Updating Last Withdrawal date And Withdrawal Ammount -------------------------------///
			var tit5 = row.insertCell(22);
			tit5.innerHTML = "<b>ಕೊನೆಯ ವಿತರಣೆಯ ದಿನಾಂಕ";
			var tit5 = row.insertCell(23);
			tit5.innerHTML = "<b>ಕೊನೆಯ ವಿತರಣೆಯ ರಕಂ";
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			//alert(rowcount);
			var cnt1 = 1;
			var balamo = 0;
			for(var i = 0; i < tralis.length; i++) {
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell3 = row.insertCell(1);
				cell3.innerHTML = tralis[i][0]; //Loan Number
				var cell4 = row.insertCell(2);
				cell4.innerHTML = tralis[i][6]; //Loaner kan Name
				var cell4 = row.insertCell(3);
				cell4.innerHTML = tralis[i][7]; //Customer ID
				var cell5 = row.insertCell(4);
				cell5.style.textAlign = 'right';
				cell5.innerHTML = Number(tralis[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Balance
				balamo = balamo + Number(tralis[i][4]);
				var cell4 = row.insertCell(5);
				cell4.innerHTML = tralis[i][21];
				var cell4 = row.insertCell(6);
				cell4.innerHTML = tralis[i][24];
				var cell4 = row.insertCell(7);
				cell4.innerHTML = tralis[i][22];
				var cell4 = row.insertCell(8);
				cell4.innerHTML = tralis[i][23];
				var cell4 = row.insertCell(9);
				if(tralis[i][12] == 1) var gen = "ಗಂಡು";
				else var gen = "ಹೆಣ್ಣು";
				cell4.innerHTML = gen;
				var cell4 = row.insertCell(10);
				cell4.innerHTML = tralis[i][13];
				var cell4 = row.insertCell(11);
				cell4.innerHTML = tralis[i][14];
				var cell4 = row.insertCell(12);
				cell4.innerHTML = tralis[i][18] + "," + tralis[i][19] + "," + tralis[i][20];
				var cell4 = row.insertCell(13);
				cell4.innerHTML = tralis[i][25];
				var cell12 = row.insertCell(14);
				cell12.innerHTML = tralis[i][32]; //Qualification
				var cell12 = row.insertCell(15);
				cell12.innerHTML = tralis[i][27]; //pancar.no
				var cell12 = row.insertCell(16);
				cell12.innerHTML = tralis[i][28]; //vot.car.no
				var cell12 = row.insertCell(17);
				cell12.innerHTML = tralis[i][29]; //rat car.no
				var cell12 = row.insertCell(18);
				cell12.innerHTML = tralis[i][30]; //inc cer no
				var cell12 = row.insertCell(19);
				cell12.innerHTML = tralis[i][31]; //inc cer dat
				var cell12 = row.insertCell(20);
				cell12.innerHTML = tralis[i][33]; //Nominee Name
				var cell12 = row.insertCell(21);
				cell12.innerHTML = tralis[i][34]; //Relation with customer
				// -----------------------Updating Last Withdrawal date And Withdrawal Ammount -------------------------------///
				var cell12 = row.insertCell(22);
				cell12.innerHTML = tralis[i][35]; //Relation with customer
				var cell12 = row.insertCell(23);
				cell12.innerHTML = Number(tralis[i][36]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				cnt1++;
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 4);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>ಒಟ್ಟು ಬಾಕಿ</b>';
			var tit1 = row.insertCell(1);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + balamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text1); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>ಸಾಲದ  ಬಾಕಿ ಮಾಹಿತಿ</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು : ' + branamkan + '<br>');
			mywin.document.write('<b>ಸಾಲದ  ಹೆಸರು: ' + loakan1 + '<br>');
			mywin.document.write('<b>ಇಲ್ಲಿಯವರಗೆ: ' + dat1 + '</b><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			/* mywin.print();
			mywin.close();  */
			//excel
			var html = text1 + "<br><center><font size='4'><b>ಸಾಲದ  ಬಾಕಿ ಮಾಹಿತಿ</font></center><br>" + "<b>ಬ್ರಾಂಚ್ ಕೋಡ್: " + bracod + "<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: " + branamkan + "<br><b>ಸಾಲದ  ಹೆಸರು: " + loakan1 + "<br><b>ಇಲ್ಲಿಯವರಗೆ: " + dat1 + "</b><br><br>" + table.outerHTML;
			window.location = URL.createObjectURL(new Blob([html], {
				type: "application/vnd.ms-excel"
			}));
			//Clearing the Table Values
			emptytable();
		}
	}

	function balwitoutnamtitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Loan Name";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Loan Number";
		var tit3 = row.insertCell(3);
		tit3.innerHTML = "<b>Cutomer ID";
		var tit4 = row.insertCell(4);
		tit4.innerHTML = "<b>DCC Bank Acc.No";
		var tit5 = row.insertCell(5);
		tit5.innerHTML = "<b>Balance";
		
		// -----------------------Updating Last Withdrawal date And Withdrawal Ammount -------------------------------///
		var tit5 = row.insertCell(6);
		tit5.innerHTML = "<b>Last Withdraw Date";
		var tit5 = row.insertCell(7);
		tit5.innerHTML = "<b>Last Withdraw Amount";
	}

	function balwitoutnam() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var depamolimto = Number(document.form.depamolimto.value);
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0 && depamolimto) {
			//Clearing the Table Values
			emptytable();
			balwitoutnamtitle();
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			//alert(rowcount);
			var cnt1 = 1;
			var balamo = 0;
			for(var i = 0; i < tralis.length; i++) {
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = document.form.deptyp.value; //Loan Name
				var cell3 = row.insertCell(2);
				cell3.innerHTML = tralis[i][0]; //Loan Number
				var cell3 = row.insertCell(3);
				cell3.innerHTML = tralis[i][7]; //Customer ID
				var cell4 = row.insertCell(4);
				cell4.innerHTML = tralis[i][25]; //DCC Bank Account Number
				var cell5 = row.insertCell(5);
				cell5.style.textAlign = 'right';
				cell5.innerHTML = Number(tralis[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Balance
				balamo = balamo + Number(tralis[i][4]);

				// -----------------------Updating Last Withdrawal date And Withdrawal Ammount -------------------------------///
				var cell12 = row.insertCell(6);
				cell12.innerHTML = tralis[i][35]; //Relation with customer
				var cell12 = row.insertCell(7);
				cell12.innerHTML = Number(tralis[i][36]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Relation with customer
				cnt1++;
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 5);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total</b>';
			var tit1 = row.insertCell(1);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + balamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>Non-Installment Loan Balancing Details Without Name</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
			mywin.document.write('<b>Branch Name: ' + branam + '<br>');
			mywin.document.write('<b>Loan Name: ' + deptyp + '<br>');
			mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			/* 
			mywin.print();
			mywin.close(); */
			//excel
			var html = text + "<br><center><font size='4'><b>Non-Installment Loan Balancing Details Without Name</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Loan Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
			window.location = URL.createObjectURL(new Blob([html], {
				type: "application/vnd.ms-excel"
			}));
			//Clearing the Table Values
			emptytable();
		}
	}

	function balwitcrdrtitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Loan Name";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Loan Number";
		var tit4 = row.insertCell(3);
		tit4.innerHTML = "<b>Loaner Name";
		var tit4 = row.insertCell(4);
		tit4.innerHTML = "<b>Cutomer ID";
		var tit4 = row.insertCell(5);
		tit4.innerHTML = "<b>DCC Bank Acc.No";
		var tit5 = row.insertCell(6);
		tit5.innerHTML = "<b>Old Balance";
		var tit6 = row.insertCell(7);
		tit6.innerHTML = "<b>Debit";
		var tit7 = row.insertCell(8);
		tit7.innerHTML = "<b>Credit";
		var tit8 = row.insertCell(9);
		tit8.innerHTML = "<b>Balance";
		var tit9 = row.insertCell(10);
		tit9.innerHTML = "<b>Withdrawal Date";
		var tit9 = row.insertCell(11);
		tit9.innerHTML = "<b>Sanction Amount";
	}

	function balwitcrdrtitlekan() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>ಕ್ರಮ ಸಂಖ್ಯೆ";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>ಸಾಲದ ಹೆಸರು";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>ಸಾಲದ ನಂಬರ";
		var tit4 = row.insertCell(3);
		tit4.innerHTML = "<b>ಸದಸ್ಯರ ಹೆಸರು";
		var tit4 = row.insertCell(4);
		tit4.innerHTML = "<b>ಸದಸ್ಯರ ನಂಬರ";
		var tit4 = row.insertCell(5);
		tit4.innerHTML = "<b>ಡಿ ಸಿ ಸಿ ಖಾತೆ ಸಂಖ್ಯೆ";
		var tit5 = row.insertCell(6);
		tit5.innerHTML = "<b>ಹಳೆಯ ಬಾಕಿ";
		var tit6 = row.insertCell(7);
		tit6.innerHTML = "<b>ಖರ್ಚ";
		var tit7 = row.insertCell(8);
		tit7.innerHTML = "<b>ಜಮಾ";
		var tit8 = row.insertCell(9);
		tit8.innerHTML = "<b>ಬಾಕಿ";
		var tit9 = row.insertCell(10);
		tit9.innerHTML = "<b>ಖರ್ಚಿನ ದಿನಾಂಕ";
		var tit10 = row.insertCell(11);
		tit10.innerHTML = "<b>ಮಂಜೂರಾದ ಸಾಲ";
	}

	var tralis1, loakan11;

	function balwitcrdr() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var depamolimto = Number(document.form.depamolimto.value);
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0 && depamolimto) {
			//Clearing the Table Values
			// emptytable();
			// balwitcrdrtitle();
			var stadat = document.form.stadat.value;
			var enddat = document.form.enddat.value;
			var depamolimfro = Number(document.form.depamolimfro.value);
			var depamolimto = Number(document.form.depamolimto.value);
			if(xmlhttp && bracod != 0 && deptyp != 0 && depamolimto) {
				//Showing loading image//////////////////
				document.getElementById("loaimg").src = "loading_image.gif";
				xmlhttp.open("GET", "noninsloabalrepfetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&deptyp=" + deptyp + "&depamolimfro=" + depamolimfro + "&depamolimto=" + depamolimto, true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						document.getElementById("loaimg").src = "";
						// alert(xmlhttp.responseText);
						var data = xmlhttp.responseText.split("||");
						if(data[0] == "no records") alert("No Records");
						else if(data[0] == "no loaner") alert("No Loans");
						else {
							alert("generated successfully");
							tralis1 = JSON.parse(data[0]); //Tran Bal List wrt loan num
							loakan11 = data[1]; //Loan Kannada Name

							// var table=document.getElementById("table");
							// var rowcount=table.rows.length;
							//alert(rowcount);
							// 	var cnt1=1;
							// 	var crebal=0;
							// 	var oldbal=0;
							// 	var curbal=0;
							// 	var debbal=0;
							// for(var i=0;i<tralis1.length;i++)
							// {
							// 	var row=table.insertRow(rowcount+(cnt1-1));
							// 	var cell1=row.insertCell(0);
							// 	cell1.innerHTML=cnt1;
							// 	var cell2=row.insertCell(1);
							// 	cell2.innerHTML=document.form.deptyp.value; //Loan Name
							// 	var cell3=row.insertCell(2);
							// 	cell3.innerHTML=tralis1[i][0]; //Loan Number
							// 	var cell4=row.insertCell(3);
							// 	cell4.innerHTML=tralis1[i][5]; //Eng Loaner Name
							// 	var cell4=row.insertCell(4);
							// 	cell4.innerHTML=tralis1[i][7]; //Customer ID
							// 	var cell5=row.insertCell(5);cell5.style.textAlign='right';
							// 	cell5.innerHTML=Number(tralis1[i][1]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Old Balance
							// 	oldbal=oldbal+Number(tralis1[i][1]);
							// 	var cell6=row.insertCell(6);cell6.style.textAlign='right';
							// 	cell6.innerHTML=Number(tralis1[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Credit Balance
							// 	crebal=crebal+Number(tralis1[i][2]);
							// 	var cell7=row.insertCell(7);cell7.style.textAlign='right';
							// 	cell7.innerHTML=Number(tralis1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Debit Balance
							// 	debbal=debbal+Number(tralis1[i][3]);
							// 	var cell8=row.insertCell(8);cell8.style.textAlign='right';
							// 	cell8.innerHTML=Number(tralis1[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Current Balance
							// 	curbal=curbal+Number(tralis1[i][4]);
							// 	cnt1++;	
							// }
							// //Adding Total
							// var table=document.getElementById("table");
							// var rowcount1=table.rows.length;
							// var row=table.insertRow(rowcount1);
							// var tit1=row.insertCell(0);
							// tit1.setAttribute('colspan',5);
							// tit1.style.textAlign='right';
							// tit1.innerHTML='<b>Total</b>';
							// var tit1=row.insertCell(1);tit1.style.textAlign='right';
							// tit1.innerHTML="<b>"+oldbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							// var tit1=row.insertCell(2);tit1.style.textAlign='right';
							// tit1.innerHTML="<b>"+crebal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							// var tit1=row.insertCell(3);tit1.style.textAlign='right';
							// tit1.innerHTML="<b>"+debbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							// var tit1=row.insertCell(4);tit1.style.textAlign='right';
							// tit1.innerHTML="<b>"+curbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							// var mywin=window.open("");
							// var table=document.getElementById("table");
							// table.style.visibility="visible";
							// mywin.document.write(text); //Header File
							// mywin.document.write('<hr>');
							// mywin.document.write('<center><font size="4"><b>Non-Installment Loan Balancing Details With CR/DR</font></center><br>');
							// mywin.document.write('<hr>');
							// mywin.document.write('<b>Branch Code: '+bracod +'<br>');
							// mywin.document.write('<b>Branch Name: '+branam +'<br>');
							// mywin.document.write('<b>Loan Name: '+deptyp +'<br>');
							// mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br>');
							// mywin.document.write('<center>'+table.outerHTML+'</center>');
							// var table=document.getElementById("table");
							// table.style.visibility="hidden";
							// /* mywin.print();
							// mywin.close(); */
							// //excel
							// var html=text+"<br><center><font size='4'><b>Non-Installment Loan Balancing Details With CR/DR</font></center><br>"+
							// "<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Loan Name: "+deptyp +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
							// window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));
							// //Clearing the Table Values
							// 	emptytable();
						}
					}
				}
				xmlhttp.send(null);
			}
		}
	}

	//Generating Balacing with CR/DR
	function balwitcrdrkaneng(lan) {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var depamolimto = Number(document.form.depamolimto.value);
		var branam = document.form.branam.value;
		emptytable();
		// var table = document.getElementById("table");
		// var rowcount = table.rows.length;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0 && depamolimto) {
			//Clearing the Table Values
			
			if(lan == 1) {
				balwitcrdrtitle();
				var table = document.getElementById("table");
				var rowcount = table.rows.length;
				var cnt1 = 1;
				var crebal = 0;
				var oldbal = 0;
				var curbal = 0;
				var debbal = 0;
				for(var i = 0; i < tralis1.length; i++) {
					var row = table.insertRow(rowcount + (cnt1 - 1));
					var cell1 = row.insertCell(0);
					cell1.innerHTML = cnt1;
					var cell2 = row.insertCell(1);
					cell2.innerHTML = document.form.deptyp.value; //Loan Name
					var cell3 = row.insertCell(2);
					cell3.innerHTML = tralis1[i][0]; //Loan Number
					var cell4 = row.insertCell(3);
					cell4.innerHTML = tralis1[i][5]; //Eng Loaner Name
					var cell4 = row.insertCell(4);
					cell4.innerHTML = tralis1[i][7]; //Customer ID
					var cell4 = row.insertCell(5);
					cell4.innerHTML = tralis1[i][25]; //DCC Bank Account Number
					var cell5 = row.insertCell(6);
					cell5.style.textAlign = 'right';
					cell5.innerHTML = Number(tralis1[i][1]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Old Balance
					oldbal = oldbal + Number(tralis1[i][1]);
					var cell6 = row.insertCell(7);
					cell6.style.textAlign = 'right';
					cell6.innerHTML = Number(tralis1[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit Balance
					crebal = crebal + Number(tralis1[i][2]);
					var cell7 = row.insertCell(8);
					cell7.style.textAlign = 'right';
					cell7.innerHTML = Number(tralis1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Debit Balance
					debbal = debbal + Number(tralis1[i][3]);
					var cell8 = row.insertCell(9);
					cell8.style.textAlign = 'right';
					cell8.innerHTML = Number(tralis1[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Current Balance
					curbal = curbal + Number(tralis1[i][4]);
					
					var cell9 = row.insertCell(10);
					cell9.style.textAlign = 'right';
					cell9.innerHTML = tralis1[i][38];

					var cell10 = row.insertCell(11);
					cell10.style.textAlign = 'right';
					cell10.innerHTML = Number(tralis1[i][39]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Sanction Amount
					cnt1++;
				}
				//Adding Total
				var table = document.getElementById("table");
				var rowcount1 = table.rows.length;
				var row = table.insertRow(rowcount1);
				var tit1 = row.insertCell(0);
				tit1.setAttribute('colspan', 6);
				tit1.style.textAlign = 'right';
				tit1.innerHTML = '<b>Total</b>';
				var tit1 = row.insertCell(1);
				tit1.style.textAlign = 'right';
				tit1.innerHTML = "<b>" + oldbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				var tit1 = row.insertCell(2);
				tit1.style.textAlign = 'right';
				tit1.innerHTML = "<b>" + crebal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				var tit1 = row.insertCell(3);
				tit1.style.textAlign = 'right';
				tit1.innerHTML = "<b>" + debbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				var tit1 = row.insertCell(4);
				tit1.style.textAlign = 'right';
				tit1.innerHTML = "<b>" + curbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				var mywin = window.open("");
				var table = document.getElementById("table");
				table.style.visibility = "visible";
				mywin.document.write(text); //Header File
				mywin.document.write('<hr>');
				mywin.document.write('<center><font size="4"><b>Non-Installment Loan Balancing Details With CR/DR</font></center><br>');
				mywin.document.write('<hr>');
				mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
				mywin.document.write('<b>Branch Name: ' + branam + '<br>');
				mywin.document.write('<b>Loan Name: ' + deptyp + '<br>');
				mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br>');
				mywin.document.write('<center>' + table.outerHTML + '</center>');
				var table = document.getElementById("table");
				table.style.visibility = "hidden";
				/* mywin.print();
				mywin.close(); */
				//excel
				var html = text + "<br><center><font size='4'><b>Non-Installment Loan Balancing Details With CR/DR</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Loan Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
				window.location = URL.createObjectURL(new Blob([html], {
					type: "application/vnd.ms-excel"
				}));
				//Clearing the Table Values
				emptytable();
			} 
			else{
					balwitcrdrtitlekan();
					var cnt1 = 1;
					var crebal = 0;
					var oldbal = 0;
					var curbal = 0;
					var debbal = 0;
					var table = document.getElementById("table");
					var rowcount = table.rows.length;
					for(var i = 0; i < tralis1.length; i++) {
						var row = table.insertRow(rowcount + (cnt1 - 1));
						var cell1 = row.insertCell(0);
						cell1.innerHTML = cnt1;
						var cell2 = row.insertCell(1);
						cell2.innerHTML = loakan11; //Loan Name
						var cell3 = row.insertCell(2);
						cell3.innerHTML = tralis1[i][0]; //Loan Number
						var cell4 = row.insertCell(3);
						cell4.innerHTML = tralis1[i][6]; //Eng Loaner Name
						var cell4 = row.insertCell(4);
						cell4.innerHTML = tralis1[i][7]; //Customer ID
						var cell4 = row.insertCell(5);
						cell4.innerHTML = tralis1[i][25]; //DCC Bank Account Number
						var cell5 = row.insertCell(6);
						cell5.style.textAlign = 'right';
						cell5.innerHTML = Number(tralis1[i][1]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Old Balance
						oldbal = oldbal + Number(tralis1[i][1]);
						var cell6 = row.insertCell(7);
						cell6.style.textAlign = 'right';
						cell6.innerHTML = Number(tralis1[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit Balance
						crebal = crebal + Number(tralis1[i][2]);
						var cell7 = row.insertCell(8);
						cell7.style.textAlign = 'right';
						cell7.innerHTML = Number(tralis1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Debit Balance
						debbal = debbal + Number(tralis1[i][3]);
						var cell8 = row.insertCell(9);
						cell8.style.textAlign = 'right';
						cell8.innerHTML = Number(tralis1[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Current Balance
						curbal = curbal + Number(tralis1[i][4]);
						var cell9 = row.insertCell(10);
						cell9.style.textAlign = 'right';
						cell9.innerHTML = tralis1[i][38];

						var cell10 = row.insertCell(11);
						cell10.style.textAlign = 'right';
						cell10.innerHTML = Number(tralis1[i][39]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Sanction Amount
						cnt1++;
					}
					//Adding Total
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 6);
					tit1.style.textAlign = 'right';
					tit1.innerHTML = '<b>Total</b>';
					var tit1 = row.insertCell(1);
					tit1.style.textAlign = 'right';
					tit1.innerHTML = "<b>" + oldbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
					var tit1 = row.insertCell(2);
					tit1.style.textAlign = 'right';
					tit1.innerHTML = "<b>" + crebal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
					var tit1 = row.insertCell(3);
					tit1.style.textAlign = 'right';
					tit1.innerHTML = "<b>" + debbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
					var tit1 = row.insertCell(4);
					tit1.style.textAlign = 'right';
					tit1.innerHTML = "<b>" + curbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
					var mywin = window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					mywin.document.write(text); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4"><b>Non-Installment Loan Balancing Details With CR/DR</font></center><br>');
					mywin.document.write('<hr>');
					mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
					mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
					mywin.document.write('<b>ಸಾಲದ  ಹೆಸರು: ' + loakan11 + '<br>');
					mywin.document.write('<b>ಇಲ್ಲಿಂದ್: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br>');
					mywin.document.write('<center>' + table.outerHTML + '</center>');
					var table = document.getElementById("table");
					table.style.visibility = "hidden";
					/* mywin.print();
					mywin.close(); */
					//excel
					var html = text + "<br><center><font size='4'><b>Non-Installment Loan Balancing Details With CR/DR</font></center><br>" + "<b>ಬ್ರಾಂಚ್ ಕೋಡ್: " + bracod + "<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: " + branamkan + "<br><b>ಸಾಲದ  ಹೆಸರು: " + loakan11 + "<br><b>ಇಲ್ಲಿಂದ್: " + dat1 + "  ಇಲ್ಲಿಯವರಗೆ:" + dat2 + "</b><br><br>" + 
					table.outerHTML;
					window.location = URL.createObjectURL(new Blob([html], {
						type: "application/vnd.ms-excel"
					}));
				//Clearing the Table Values
				emptytable();
			}
		}
	}

	//////////////////////////////Generating Defaulter///////////////////////////////
	var data1;
	var data2;
	var panamo = new Array();
	var intamo1 = new Array();
	var defamt = new Array();
	var duedate = new Array();
	var loanamkan;
	var ipaddr;

	function gendef() {
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		if(xmlhttp && bracod != 0 && deptyp != 0) {
			// document.body.style.cursor='wait';
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "noninsdeffetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&deptyp=" + deptyp, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					document.getElementById("loaimg").src = "";
					//alert(xmlhttp.responseText);
					document.body.style.cursor = 'default';
					if(xmlhttp.responseText == "no transaction") alert("No Transaction");
					else if(xmlhttp.responseText == "no records") alert("No Records");
					else {
						var data6 = xmlhttp.responseText.split("||");
						data1 = JSON.parse(data6[0]);
						data2 = JSON.parse(data6[1]);
						loanamkan = data6[2];
						ipaddr = data6[3];
						//alert(data3[0])
						alert("generated successfully");
						//alert(xmlhttp.responseText);
						var slno = 1;
						var t = 0;
						for(var k = 0; k < data1.length; k++) {
							var stadat = new Date(document.form.stadat.value);
							var sanamo = Number(data1[k][0]); //Total Sanction Amt
							var totwitamt = Number(data1[k][1]); //Total withdrawal amt
							var loabal = Number(data1[k][2]); //Baltopay or outstanding balance
							var bal = Number(data1[k][3]); //Total Loan Paid
							var lasintdat = new Date(data1[k][6]); //def Date or Last Interest Date 
							var loanum = data1[k][29]; //loan number
							for(var i = 0; i < data2.length; i++) {
								var totintamo = 0;
								var totpanintamo = 0;
								var defamount = 0;
								/*  panamo[i]=0;
								intamo1[i]=0;
								defamt[i]=0;
								duedate[i]=0; */
								if(data1[k][29] == data2[i][1]) {
									var newbal = 0;
									if(bal >= Number(data2[i][5])) {
										bal = bal - Number(data2[i][5]);
										newbal = 0;
									} else {
										newbal = Number(data2[i][5]) - bal;
										bal = 0;
									}
									var witdat = new Date(data2[i][3]);
									var intdat = new Date(document.form.stadat.value);
									var norday = 0;
									if(intdat > witdat) norday = Math.round((intdat - witdat) / (1000 * 60 * 60 * 24));
									//alert(norday)
									var intamo = ((Number(newbal) * norday * Number(data2[i][17])) / 36500).toFixed(2);
									totintamo = Number(intamo);
									var duedat = new Date(data2[i][4]);
									var panday;
									if(intdat >= duedat) {
										panday = Math.round((intdat - duedat) / (1000 * 60 * 60 * 24));
										defamount = newbal;
										duedate[t] = data2[i][21];
									} else panday = 0;
									var panintamo = ((Number(newbal) * panday * Number(data2[i][10])) / 36500).toFixed(2);
									totpanintamo = Number(panintamo);
									intamo1[t] = Math.round(totintamo);
									panamo[t] = Math.round(totpanintamo);
									defamt[t] = Math.round(defamount);
									t++;
									/* if(defamt[i]>0)
									alert(defamt[i]) */
								}
							} //Inner For loop
						} //main For loop 
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	function loadeflis(reptyp) {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var branam = document.form.branam.value;
		var stadat = document.form.stadat.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0) {
			//Table Display
			//Clearing the Table Values
			emptytable();
			//Inserting table heading
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var row = table.insertRow(rowcount);
			var tit1 = row.insertCell(0);
			tit1.innerHTML = "<b>SL.no";
			var tit3 = row.insertCell(1);
			tit3.innerHTML = "<b>Loan No";
			var tit3 = row.insertCell(2);
			tit3.innerHTML = "<b>Loaner Name";
			var tit3 = row.insertCell(3);
			tit3.innerHTML = "<b>Customer ID";
			var tit6 = row.insertCell(4);
			tit6.innerHTML = "<b>Sanction Amt";
			var tit8 = row.insertCell(5);
			tit8.innerHTML = "<b>Withdraw Date";
			var tit8 = row.insertCell(6);
			tit8.innerHTML = "<b>Withdraw Amt";
			var tit1 = row.insertCell(7);
			tit1.innerHTML = "<b>Loan Paid";
			var tit2 = row.insertCell(8);
			tit2.innerHTML = "<b>Last Int Date";
			var tit3 = row.insertCell(9);
			tit3.innerHTML = "<b>Def Amt";
			var tit4 = row.insertCell(10);
			tit4.innerHTML = "<b>Defult Date";
			var tit5 = row.insertCell(11);
			tit5.innerHTML = "<b>Int%";
			var tit6 = row.insertCell(12);
			tit6.innerHTML = "<b>Int Amt";
			var tit7 = row.insertCell(13);
			tit7.innerHTML = "<b>Panel%";
			var tit8 = row.insertCell(14);
			tit8.innerHTML = "<b>Panel Amt";
			var tit8 = row.insertCell(15);
			tit8.innerHTML = "<b>Tot Bal Amt";
			var tit8 = row.insertCell(16);
			tit8.innerHTML = "<b>Surity1";
			var tit8 = row.insertCell(17);
			tit8.innerHTML = "<b>Surity1 Mob.No";
			var tit8 = row.insertCell(18);
			tit8.innerHTML = "<b>Surity2";
			var tit8 = row.insertCell(19);
			tit8.innerHTML = "<b>Surity2 Mob.No";
			var tit8 = row.insertCell(20);
			tit8.innerHTML = "<b>Surity3";
			var tit8 = row.insertCell(21);
			tit8.innerHTML = "<b>Surity3 Mob.No";
			var tit8 = row.insertCell(22);
			tit8.innerHTML = "<b>Dir Name";
			var tit8 = row.insertCell(23);
			tit8.innerHTML = "<b>Place";
			var tit8 = row.insertCell(24);
			tit8.innerHTML = "<b>Caste";
			var tit8 = row.insertCell(25);
			tit8.innerHTML = "<b>Category";
			var tit8 = row.insertCell(26);
			tit8.innerHTML = "<b>Mob.No";
			var tit8 = row.insertCell(27);
			tit8.innerHTML = "<b>Addr1";
			var tit8 = row.insertCell(28);
			tit8.innerHTML = "<b>Addr2";
			var tit8 = row.insertCell(29);
			tit8.innerHTML = "<b>Addr3";
			var slno = 1;
			var sanamo1 = 0;
			var witamo = 0
			var loapai = 0;
			var defamo1 = 0;
			var intamo3 = 0;
			var panamo1 = 0;
			var balamt1 = 0;
			var g = 0;
			for(var i = 0; i < data2.length; i++) {
				var defamo2 = 0;
				var intamo2 = 0;
				var panamo2 = 0;
				if(defamt[i] > 0) {
					//alert(defamt[i]);
					for(var k = 0; k < data1.length; k++) {
						if(data1[k][29] == data2[i][1]) {
							//alert(defamt[i]);
							/* for(var a=0;a<data2.length;a++)
							{
								if(data1[k][29]==data2[a][1])
									rowspan++;
							} */
							var cusnam = data1[k][27];
							var cusid = data1[k][30];
							var sanamo = data1[k][0]; //Total Sanction Amt
							var noofins = 0; //No of Installments
							var instyp = 0; //Installment Type
							var totwitamt = Number(data2[i][5]); //Total withdrawal amt
							var loabal = Number(data1[k][2]); //Baltopay or Defaulter Amt
							var totloapaid = Number(totwitamt - defamt[i]); //Total Loan Paid
							var intper = Number(data2[i][17]); //interest%
							var panintper = Number(data2[i][10]); //Panel Interest%
							var firwitdat1 = data2[i][2]; //First Withdrawal Date
							var loanum = data1[k][29]; //loan number
							var lasintdat = data1[k][6];
							defamo2 = defamt[i];
							var defdat2 = duedate[i];
							intamo2 = intamo1[i];
							panamo2 = panamo[i];
							var place = data1[k][14];
							var mobno = data1[k][17];
							var caste = data1[k][15];
							var cate = data1[k][16];
							var addr1 = data1[k][18];
							var addr2 = data1[k][19];
							var addr3 = data1[k][20];
							var sur1 = data1[k][7];
							var sur1mobno = data1[k][31];
							var sur2 = data1[k][9];
							var sur2mobno = data1[k][32];
							var sur3 = data1[k][11];
							var sur3mobno = data1[k][33];
							var dirnam = data1[k][39];
							var dirmobno = data1[k][38];
							var shano = data1[k][36];
							var shatyp = data1[k][37];
							var insamt = 0;
							//if(!(data1[k][2]==0) || !(panamo[k]==0))
							var table = document.getElementById("table");
							var rowcount = table.rows.length;
							var row = table.insertRow(rowcount);
							var cell1 = row.insertCell(0);
							cell1.innerHTML = slno;
							var cell22 = row.insertCell(1);
							/* cell22.setAttribute('rowspan',rowspan);
							rowspan=0; */
							cell22.innerHTML = data1[k][29];
							var cell22 = row.insertCell(2);
							cell22.innerHTML = data1[k][27];
							var cell22 = row.insertCell(3);
							cell22.innerHTML = data1[k][30];
							var cell3 = row.insertCell(4);
							cell3.style.textAlign = 'right';
							cell3.innerHTML = Number(data1[k][0]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							sanamo1 = sanamo1 + Number(data1[k][0]);
							var cell22 = row.insertCell(5);
							var dat6 = new Date(firwitdat1);
							var day = dat6.getUTCDate();
							var mon = dat6.toLocaleString("en-us", {
								month: "short"
							});
							var yea = dat6.getUTCFullYear();
							if(day < 10) day = "0" + day;
							var withdrawdate = day + " " + mon + " " + yea;
							cell22.innerHTML = withdrawdate; //withdraw Date
							var cell4 = row.insertCell(6);
							cell4.style.textAlign = 'right';
							cell4.innerHTML = totwitamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							witamo = witamo + totwitamt;
							var cell5 = row.insertCell(7);
							cell5.style.textAlign = 'right';
							var witbal = totwitamt - defamt[i];
							cell5.innerHTML = Number(witbal).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //tot loan paid
							loapai = loapai + Number(witbal);
							var cell6 = row.insertCell(8);
							cell6.innerHTML = data1[k][6]; //last interest date
							var cell5 = row.insertCell(9);
							cell5.style.textAlign = 'right';
							cell5.innerHTML = Number(defamt[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Defaulter Amt
							defamo1 = defamo1 + Number(defamt[i]);
							var cell6 = row.insertCell(10);
							cell6.innerHTML = duedate[i]; //last Defaulter date
							var cell5 = row.insertCell(11);
							cell5.innerHTML = intper; //int%
							var cell6 = row.insertCell(12);
							cell6.style.textAlign = 'right';
							cell6.innerHTML = Number(intamo1[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //int amt
							intamo3 = intamo3 + Number(intamo1[i]);
							var cell5 = row.insertCell(13);
							cell5.innerHTML = panintper; //panel%
							var cell6 = row.insertCell(14);
							cell6.style.textAlign = 'right';
							cell6.innerHTML = Number(panamo[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Panel Amt
							panamo1 = panamo1 + Number(panamo[i]);
							var cell5 = row.insertCell(15);
							cell5.style.textAlign = 'right';
							cell5.innerHTML = Number(data1[k][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); ///Tot Bal Amt
							balamt1 = balamt1 + Number(data1[k][2]);
							var tit3 = row.insertCell(16);
							tit3.innerHTML = data1[k][7];
							var cell22 = row.insertCell(17);
							cell22.innerHTML = data1[k][31];
							var tit3 = row.insertCell(18);
							tit3.innerHTML = data1[k][9];
							var cell22 = row.insertCell(19);
							cell22.innerHTML = data1[k][32];
							var tit3 = row.insertCell(20);
							tit3.innerHTML = data1[k][11];
							var cell22 = row.insertCell(21);
							cell22.innerHTML = data1[k][33];
							var tit3 = row.insertCell(22);
							tit3.innerHTML = data1[k][39];
							var tit3 = row.insertCell(23);
							tit3.innerHTML = data1[k][14];
							var tit3 = row.insertCell(24);
							tit3.innerHTML = data1[k][15];
							var tit3 = row.insertCell(25);
							tit3.innerHTML = data1[k][16];
							var tit3 = row.insertCell(26);
							tit3.innerHTML = data1[k][17];
							var tit3 = row.insertCell(27);
							tit3.innerHTML = data1[k][18];
							var tit3 = row.insertCell(28);
							tit3.innerHTML = data1[k][19];
							var tit3 = row.insertCell(29);
							tit3.innerHTML = data1[k][20];
							//////////////////////Inserting a defualte list to crystal database//////////////////////
							var xmlhttp = newobject();
							if(xmlhttp) {
								xmlhttp.open("GET", "deflisinsert.php?loano=" + loanum + "&cusnam=" + cusnam + "&cusid=" + cusid + "&noofins=" + noofins + "&instyp=" + instyp + "&sanamt=" + sanamo + "&witdat=" + firwitdat1 + "&witamt=" + totwitamt + "&totloapai=" + totloapaid + "&lasintdat=" + lasintdat + "&defamt=" + defamo2 + "&defdat=" + defdat2 + "&intper=" + intper + "&intamt=" + intamo2 + "&panper=" + panintper + "&panamt=" + panamo2 + "&loabal=" + loabal + "&pla=" + place + "&mobno=" + mobno + "&caste=" + caste + "&addr1=" + addr1 + "&addr2=" + addr2 + "&addr3=" + addr3 + "&shano=" + shano + "&shatyp=" + shatyp + "&sur1=" + sur1 + "&sur2=" + sur2 + "&sur3=" + sur3 + "&sur1mobno=" + sur1mobno + "&sur2mobno=" + sur2mobno + "&sur3mobno=" + sur3mobno + "&dirnam=" + dirnam + "&dirmobno=" + dirmobno + "&cat=" + cate + "&slno=" + slno + "&stadat=" + stadat + "&bracod=" + bracod + "&insamt=" + insamt, false);
								xmlhttp.onreadystatechange = function() {
									if(xmlhttp.readyState == 4) {
										//alert(xmlhttp.responseText);
										if(xmlhttp.responseText == 1) {
											//alert(slno)
										}
										/* else 
											alert(xmlhttp.responseText); */
									}
								}
								xmlhttp.send(null);
							}
						}
					} ////end of Loaner list loop
					slno++;
					////////////////////////////////////////////////////////////////////////
				} ////end of defamt>0
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			row.style.textAlign = 'right';
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 4);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total</b>';
			var tit1 = row.insertCell(1);
			tit1.innerHTML = "<b>" + sanamo1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			var tit1 = row.insertCell(3);
			tit1.innerHTML = "<b>" + witamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(4);
			tit1.innerHTML = "<b>" + loapai.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(5);
			var tit1 = row.insertCell(6);
			tit1.innerHTML = "<b>" + defamo1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(7);
			var tit1 = row.insertCell(8);
			var tit1 = row.insertCell(9);
			tit1.innerHTML = "<b>" + intamo3.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(10);
			var tit1 = row.insertCell(11);
			tit1.innerHTML = "<b>" + panamo1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(12);
			tit1.innerHTML = "<b>" + balamt1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			if(reptyp == 1) {
				var mywin = window.open("");
				var table = document.getElementById("table");
				table.style.visibility = "visible";
				mywin.document.write(text); //Header File
				mywin.document.write('<hr>');
				mywin.document.write('<center><font size="4"><b>Non-Installment Loan Defaulter List</font></center><br>');
				mywin.document.write('<hr>');
				mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
				mywin.document.write('<b>Branch Name: ' + branam + '<br>');
				mywin.document.write('<b>Loan Name: ' + deptyp + '<br>');
				mywin.document.write('<b>Defulter List as on: ' + dat1 + '</b><br>');
				mywin.document.write('<center>' + table.outerHTML + '</center>');
			} else if(reptyp == 2) {
				var table = document.getElementById("table");
				table.style.visibility = "visible";
				var html = text + "<br><center><font size='4'><b>Non-Installment Loan Defaulter List</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Loan Name: " + deptyp + "<br><b>Defulter List as on: " + dat1 + "</b><br><br>" + table.outerHTML;
				window.location = URL.createObjectURL(new Blob([html], {
					type: "application/vnd.ms-excel"
				}));
			} else if(reptyp == 3) {
				//var javaip=sessionStorage.getItem("javaip");
				window.open("http://" + ipaddr + ":8887/Crystal_reports/Loan_Defaulter_Notice.rpt");
			}
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			/* mywin.print();
			mywin.close();  */
			//Clearing the Table Values
			emptytable();
		}
	}

	function loadefliskan(reptyp) {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0) {
			//Table Display
			//Clearing the Table Values
			emptytable();
			//Inserting table heading
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var row = table.insertRow(rowcount);
			var tit1 = row.insertCell(0);
			tit1.innerHTML = "<b>ಕ್ರಮ.ಸಂಖ್ಯೆ";
			var tit3 = row.insertCell(1);
			tit3.innerHTML = "<b>ಖಾತೆ ನಂಬರ";
			var tit3 = row.insertCell(2);
			tit3.innerHTML = "<b>ಸಾಲಗಾರರ ಹೆಸರು";
			var tit3 = row.insertCell(3);
			tit3.innerHTML = "<b>ಸದಸ್ಯ ಸಂಖ್ಯೆ";
			var tit6 = row.insertCell(4);
			tit6.innerHTML = "<b>ಮಂಜೂರ ಹಣ";
			var tit8 = row.insertCell(5);
			tit8.innerHTML = "<b>ವಿತ್ತಡ್ರಾವ ದಿನಾಂಕ";
			var tit8 = row.insertCell(6);
			tit8.innerHTML = "<b>ವಿತ್ತಡ್ರಾವ ಹಣ";
			var tit1 = row.insertCell(7);
			tit1.innerHTML = "<b>ಪಾವತಿಸ ಹಣ";
			var tit2 = row.insertCell(8);
			tit2.innerHTML = "<b>ಕೊನೆಯ ಬಡ್ಡಿ ದಿನಾಂಕ";
			var tit3 = row.insertCell(9);
			tit3.innerHTML = "<b>ಕಟಬಾಕಿ ಹಣ";
			var tit4 = row.insertCell(10);
			tit4.innerHTML = "<b>ಕಟಬಾಕಿ ದಿನಾಂಕ";
			var tit5 = row.insertCell(11);
			tit5.innerHTML = "<b>ಬಡ್ಡಿ ಶೇಕಡಾ";
			var tit6 = row.insertCell(12);
			tit6.innerHTML = "<b>ಬಡ್ಡಿ ಹಣ";
			var tit7 = row.insertCell(13);
			tit7.innerHTML = "<b>ಪನಲ ಶೇಕಡಾ";
			var tit8 = row.insertCell(14);
			tit8.innerHTML = "<b>ಪನೆಲ ಹಣ";
			var tit8 = row.insertCell(15);
			tit8.innerHTML = "<b>ಒಟ್ಟು ಬಾಕಿ ಹಣ";
			var tit8 = row.insertCell(16);
			tit8.innerHTML = "<b>ಜಾಮೀನು 1";
			var tit8 = row.insertCell(17);
			tit8.innerHTML = "<b>ಜಾಮೀನು 1 ಮೊಬ.ನಂ";
			var tit8 = row.insertCell(18);
			tit8.innerHTML = "<b>ಜಾಮೀನು 2";
			var tit8 = row.insertCell(19);
			tit8.innerHTML = "<b>ಜಾಮೀನು 2 ಮೊಬ.ನಂ";
			var tit8 = row.insertCell(20);
			tit8.innerHTML = "<b>ಜಾಮೀನು 3";
			var tit8 = row.insertCell(21);
			tit8.innerHTML = "<b>ಜಾಮೀನು 3 ಮೊಬ.ನಂ";
			var tit8 = row.insertCell(22);
			tit8.innerHTML = "<b>ನಿರ್ದೇಶಕರ ಹೆಸರು";
			var tit8 = row.insertCell(23);
			tit8.innerHTML = "<b>ಊರು";
			var tit8 = row.insertCell(24);
			tit8.innerHTML = "<b>ಜಾತಿ";
			var tit8 = row.insertCell(25);
			tit8.innerHTML = "<b>ಪಂಗಡ";
			var tit8 = row.insertCell(26);
			tit8.innerHTML = "<b>ಮೊಬೈಲ್.ನಂ";
			var tit8 = row.insertCell(27);
			tit8.innerHTML = "<b>ವಿಳಾಸ1";
			var tit8 = row.insertCell(28);
			tit8.innerHTML = "<b>ವಿಳಾಸ2";
			var tit8 = row.insertCell(29);
			tit8.innerHTML = "<b>ವಿಳಾಸ3";
			var slno = 1;
			var sanamo1 = 0;
			var witamo = 0
			var loapai = 0;
			var defamo1 = 0;
			var intamo3 = 0;
			var panamo1 = 0;
			var balamt1 = 0;
			for(var i = 0; i < data2.length; i++) {
				var intamo2 = 0;
				if(defamt[i] > 0) {
					//alert(defamt[i]);
					for(var k = 0; k < data1.length; k++) {
						if(data1[k][29] == data2[i][1]) {
							//if(!(data1[k][2]==0) || !(panamo[k]==0))
							var table = document.getElementById("table");
							var rowcount = table.rows.length;
							var row = table.insertRow(rowcount);
							var cell1 = row.insertCell(0);
							cell1.innerHTML = slno;
							var cell22 = row.insertCell(1);
							cell22.innerHTML = data1[k][29];
							var cell22 = row.insertCell(2);
							cell22.innerHTML = data1[k][28];
							var cell22 = row.insertCell(3);
							cell22.innerHTML = data1[k][30];
							var cell3 = row.insertCell(4);
							cell3.style.textAlign = 'right';
							cell3.innerHTML = Number(data1[k][0]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							sanamo1 = sanamo1 + Number(data1[k][0]);
							var cell22 = row.insertCell(5);
							var dat6 = new Date(data2[i][2]);
							var day = dat6.getUTCDate();
							var mon = dat6.toLocaleString("en-us", {
								month: "short"
							});
							var yea = dat6.getUTCFullYear();
							if(day < 10) day = "0" + day;
							var withdrawdate = day + " " + mon + " " + yea;
							cell22.innerHTML = withdrawdate;
							var cell4 = row.insertCell(6);
							cell4.style.textAlign = 'right';
							var witamo1 = Number(data2[i][5]);
							cell4.innerHTML = witamo1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							witamo = witamo + witamo1;
							var cell5 = row.insertCell(7);
							cell5.style.textAlign = 'right';
							var witbal = witamo1 - defamt[i];
							cell5.innerHTML = Number(witbal).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //tot loan paid
							loapai = loapai + Number(witbal);
							var cell6 = row.insertCell(8);
							cell6.innerHTML = data1[k][6]; //last interest date
							var cell5 = row.insertCell(9);
							cell5.style.textAlign = 'right';
							cell5.innerHTML = Number(defamt[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Defaulter Amt
							defamo1 = defamo1 + Number(defamt[i]);
							var cell6 = row.insertCell(10);
							cell6.innerHTML = duedate[i]; //last Defaulter date
							var cell5 = row.insertCell(11);
							cell5.innerHTML = data2[i][17]; //int%
							var cell6 = row.insertCell(12);
							cell6.style.textAlign = 'right';
							cell6.innerHTML = Number(intamo1[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //int amt
							intamo3 = intamo3 + Number(intamo1[i]);
							var cell5 = row.insertCell(13);
							cell5.innerHTML = data2[i][10]; //panel%
							var cell6 = row.insertCell(14);
							cell6.style.textAlign = 'right';
							cell6.innerHTML = Number(panamo[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Panel Amt
							panamo1 = panamo1 + Number(panamo[i]);
							var cell5 = row.insertCell(15);
							cell5.innerHTML = Number(data1[k][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Tot bal Amt
							balamt1 = balamt1 + Number(data1[k][2]);
							var tit3 = row.insertCell(16);
							tit3.innerHTML = data1[k][8];
							var cell22 = row.insertCell(17);
							cell22.innerHTML = data1[k][31];
							var tit3 = row.insertCell(18);
							tit3.innerHTML = data1[k][10];
							var cell22 = row.insertCell(19);
							cell22.innerHTML = data1[k][32];
							var tit3 = row.insertCell(20);
							tit3.innerHTML = data1[k][12];
							var cell22 = row.insertCell(21);
							cell22.innerHTML = data1[k][33];
							var tit3 = row.insertCell(22);
							tit3.innerHTML = data1[k][13];
							var tit3 = row.insertCell(23);
							tit3.innerHTML = data1[k][24];
							var tit3 = row.insertCell(24);
							tit3.innerHTML = data1[k][25];
							var tit3 = row.insertCell(25);
							tit3.innerHTML = data1[k][26];
							var tit3 = row.insertCell(26);
							tit3.innerHTML = data1[k][17];
							var tit3 = row.insertCell(27);
							tit3.innerHTML = data1[k][21];
							var tit3 = row.insertCell(28);
							tit3.innerHTML = data1[k][22];
							var tit3 = row.insertCell(29);
							tit3.innerHTML = data1[k][23];
						}
					}
					slno++;
				}
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			row.style.textAlign = 'right';
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 4);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>ಒಟ್ಟು </b>';
			var tit1 = row.insertCell(1);
			tit1.innerHTML = "<b>" + sanamo1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			var tit1 = row.insertCell(3);
			tit1.innerHTML = "<b>" + witamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(4);
			tit1.innerHTML = "<b>" + loapai.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(5);
			var tit1 = row.insertCell(6);
			tit1.innerHTML = "<b>" + defamo1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(7);
			var tit1 = row.insertCell(8);
			var tit1 = row.insertCell(9);
			tit1.innerHTML = "<b>" + intamo3.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(10);
			var tit1 = row.insertCell(11);
			tit1.innerHTML = "<b>" + panamo1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(12);
			tit1.innerHTML = "<b>" + balamt1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			if(reptyp == 1) {
				var mywin = window.open("");
				var table = document.getElementById("table");
				table.style.visibility = "visible";
				mywin.document.write(text1); //Header File
				mywin.document.write('<hr>');
				mywin.document.write('<center><font size="4"><b>Non-Installment Loan Defaulter List</font></center><br>');
				mywin.document.write('<hr>');
				mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
				mywin.document.write('<b>Branch Name: ' + branam + '<br>');
				mywin.document.write('<b>Loan Name: ' + deptyp + '<br>');
				mywin.document.write('<b>Defulter List as on: ' + dat1 + '</b><br>');
				mywin.document.write('<center>' + table.outerHTML + '</center>');
			} else if(reptyp == 2) {
				var table = document.getElementById("table");
				table.style.visibility = "visible";
				var html = text1 + "<br><center><font size='4'><b>Non-Installment Loan Defaulter List</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Loan Name: " + deptyp + "<br><b>Defulter List as on: " + dat1 + "</b><br><br>" + table.outerHTML;
				window.location = URL.createObjectURL(new Blob([html], {
					type: "application/vnd.ms-excel"
				}));
			}
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			/* mywin.print();
			mywin.close();  */
			//Clearing the Table Values
			emptytable();
		}
	}

	function loadefnotice() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		if(bracod != 0 && deptyp != 0) {
			var mywin = window.open("");
			for(var i = 0; i < data2.length; i++) {
				if(defamt[i] > 0) {
					for(var k = 0; k < data1.length; k++) {
						if(data1[k][29] == data2[i][1]) {
							var cusnam = data1[k][27];
							var cusid = data1[k][30];
							var defdat2 = duedate[i];
							/////////////NOTICE/////////////////////////////////
							mywin.document.write('<br><br><br>');
							mywin.document.write(text); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4"><b>Notice</font></center>');
							mywin.document.write('<hr>');
							mywin.document.write('<h4>To,<br>' + data1[k][18] + '<br>' + data1[k][19] + '<br>' + data1[k][20] + '<br><br>');
							mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Subject: Make a Non-Installment Loan Payment.<br><br>');
							mywin.document.write('Dear Mr/Ms.' + cusnam + '<br><br>');
							mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;');
							mywin.document.write('This Letter is to inform you that your Non-Installment Loan with defaulter amount ' + Number(defamt[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' has a <br><br>interest amount ' + Number(intamo1[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' and panel amount is ' + Number(panamo[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + '.Please make a payment.<br><br><br>');
							mywin.document.write('<h3 align="right">Authorised Signature</h3><br>');
							mywin.document.write('<h3 >Date: ' + new Date().toISOString().split('T')[0]);
							mywin.document.write('<br>Place:' + place + '</h3>');
							mywin.document.write('<br><br><br><br><br><br><br><br>' + '<br><br><br><br><br><br><br><br>' + '<br><br><br>');
							////////////////////////////////////////////////////////
						}
					}
				}
			}
			/* mywin.print();
			mywin.close(); */
		}
	}

	function loadefnoticekan() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var befdat = new Date(document.form.stadat.value);
		var date = befdat.getUTCDate();
		var day = Number(document.form.days.value);
		befdat.setUTCDate(date + day);
		var staday = befdat.getUTCDate();
		var stamon = befdat.getUTCMonth();
		var stayea = befdat.getUTCFullYear();
		var dat22 = staday + "/" + (stamon + 1) + "/" + stayea;
		if(bracod != 0 && deptyp != 0) {
			var mywin = window.open("");
			for(var i = 0; i < data2.length; i++) {
				if(defamt[i] > 0) {
					for(var k = 0; k < data1.length; k++) {
						if(data1[k][29] == data2[i][1]) {
							var cusnam = data1[k][27];
							var cusid = data1[k][30];
							var defdat2 = duedate[i];
							/* mywin.document.write('<title>Notice</title>'); //Header File
							mywin.document.write(text1); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><img src="shake-hand.jpg" height="35px" width="55px"></center>');
							mywin.document.write('<center><h2><b>ತಿಳುವಳಿಕೆ ಪತ್ರ</b></h2></center>');
							mywin.document.write('<p align="right">ಖಾತೆ ನಂ:'+data1[k][29]+'</p>')
							mywin.document.write('<hr>');
					
							mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; ಶ್ರ್ರೀ  '+data1[k][28]+'  ಸಾ||'+data1[k][24]+' ಇವರಿಗೆ ಈ ಮೂಲಕ ತಿಳಿಸುವುದೇನೆಂದರೆ.'+'<br>');
							mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; ನೀವು ನಮ್ಮ ಸಂಘದಿಂದ ದಿನಾಂಕ  '+data1[k][34]+'  ರಂದು ಅಲ್ಪಾವದಿ ಕೃಷಿ ಬೆಲೆ ಸಾಲ/ಮಾಧ್ಯಮಾವಧಿ ಕೃಷಿ ಸಾಲ ರೂ, '+Number(data1[k][0]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")
							+' ಪಡೆದುಕೊಂಡಿದ್ದು ಅದು ದಿನಾಂಕ  '+data1[k][35]+' ರಂದು ಮುದ್ದತ್ತು ಮೀರುತ್ತದೆ. ಕಾರಣ ದಿನಾಂಕ   '+data1[k][35]+' ರೊಳಗೆ ತಾವು ಪಡೆದ ಸಾಲವನ್ನು ಮರು ಪಾವತಿಸಿ ರಾಜ್ಯ ಸರಕಾರದ ಬಡ್ಡಿ ರಿಯಾಯ್ತಿ ಯೋಜನೆಯ ಸೌಲಭ್ಯ ಪಡೆಯಬೇಕು. ಒಂದು ವೇಳೆ ಸಕಾಲಕ್ಕೆ ಸಾಲ ಮರುಪಾವತಿಸದಿದ್ದಲ್ಲಿ ರಾಜ್ಯ ಸರಕಾರದ ಬಡ್ಡಿರಿಯಾಯ್ತಿ ಯೋಜನೆ ಅನ್ವಯವಾಗುವುದಿಲ್ಲ. ಕಾರಣ ಸಾಲ ಕೊಟ್ಟ ದಿನಾಂಕದಿಂದ ಸಾಲ ತುಂಬುವ ಅವಧಿಯವರೆಗೆ ಸಂಘದ ಸಾಮಾನ್ಯ ಬಡ್ಡಿ ಆಕರಣೆ ಮಾಡಲಾಗುತ್ತದೆ. (ಸಕಾಲಕ್ಕೆ ಮರು ಪಾವತಿಸಿದಿದ್ದಲ್ಲಿ ಮಾಧ್ಯಮಾವಧಿ ಕೃಷಿ ಸಾಲಗಳಿಗೆ ಬಾಕಿ ಉಳಿದ ಎಲ್ಲಾ ಕಂತುಗಳನ್ನು ಸಂಘದ ಸಾಮಾನ್ಯ ಬಡ್ಡಿ ದರದಲ್ಲಿ ಆಕರಣೆ ಮಾಡಲಾಗುವುದು)'+'<br>');
							mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; ಕಾರಣ ತಾವು ಪಡೆದಿರುವ ಸಾಲವನ್ನು ಒಂದು ವರ್ಷದ ಅವಧಿಯೊಳಗಾಗಿ ಮರುಪಾವತಿ ಮಾಡಿ ಸರಕಾರದ ಬಡ್ಡಿ ಸಹಾಯ ಧನದ ಸೌಲಭ್ಯ ಪಡೆದುಕೊಳ್ಳಬೇಕಾಗಿ ವಿನಂತಿ. ಸದರಿ ಅವಧಿಯೊಳಗಾಗಿ ಸಾಲ ಮರು ಪಾವತಿಸಬೇಕು ಅಂತಾ ಈ ಮೂಲಕ ಕೊಟ್ಟತಿಳುವಳಿಕೆ ಪತ್ರ'+'<br>');
							mywin.document.write('<br>');
							mywin.document.write('<p align="right"><b>ಮುಖ್ಯಕಾರ್ಯನಿರ್ವಾಹಕರು</b></p>'); 
							mywin.document.write('<p align="right">ಪ್ರಾಥಮಿಕ ಕೃಷಿ ಪತ್ತಿನ ಸಹಕಾರಿ ಸಂಘ ನಿ.,</p>');
							mywin.document.write('<p align="right">'+placekan+'.</p>');  
							mywin.document.write('ಸ್ಥಳ:&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;;'+placekan+'<br>');
							var stadat=new Date();
							var staday=stadat.getUTCDate();
							var stamon=stadat.getUTCMonth();
							var stayea=stadat.getUTCFullYear();
							var dat=staday+"/"+(stamon+1)+"/"+stayea;
							mywin.document.write('ದಿನಾಂಕ: '+dat);
							mywin.document.write('<br><br><br><br><br><br><br><br><br><br>'); */
							mywin.document.write(text1); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4"><b>ನೋಟಸು</font></center>');
							mywin.document.write('<hr>');
							var tot = Number(defamt[i]) + Number(intamo1[i]) + Number(panamo[i]);
							var stadat = new Date(document.form.stadat.value);
							var staday = stadat.getUTCDate();
							var mon = stadat.toLocaleString("en-us", {
								month: "short"
							});
							var yea = stadat.getUTCFullYear();
							if(staday < 10) staday = "0" + staday;
							var dat2 = staday + " " + mon + " " + yea;
							mywin.document.write('<center>ಸಾಲ ಖಾತೆ ನಂ: ' + data1[k][29] + '&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;ಸಾಲದ ಹಣ: ' + Number(defamt[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
							mywin.document.write('<br>ಶ್ರೀ: ' + data1[k][28] + '&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; ಸಾ|| ' + data1[k][24] + '</center><br>');
							mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;');
							mywin.document.write('ತಾವು ಈ ಸೊಸಾಯಿಟಿಯಿಂದ ತೆಗೆದುಕೊಂಡ <u>' + loanamkan + '</u> ಸಾಲದ ಖಾತೆಯ ಮೇಲೆ ದಿನಾಂಕ ' + data1[k][35] + ' ರಿಂದ ದಿನಾಂಕ ' + dat2 + ' ರ ವರೆಗೆ ಆಗುವ ಅಸಲು ಹಾಗೂ ಬಡ್ಡಿಯನ್ನು <u>' + day + '</u> ದಿನದ ಒಳಗಾಗಿ ಸೊಸಾಯಿಟಿಯ ನಿಯಮದ ಪ್ರಕಾರ ತುಂಬಬೇಕು. ತಾವು ಈ ಮುದ್ದತ್ತಿಗೆ' + ' ಸರಿಯಾಗಿ ತುಂಬದಿದ್ದಲ್ಲಿ ದಂಡದ ಬಡ್ಡಿಯನ್ನು ಆಕರಿಸಲಾಗುವುದು. ಮುಂದೆ ಸಾಲದ ಸೌಲಭ್ಯ ದೊರೆಯಲಾರದು. ಕಾರಣ ತಾವು ಮುದ್ದತ್ತಿಗೆ ನಿಮ್ಮ ಸಾಲದ ಅಸಲು ಹಾಗೂ ಬಡ್ಡಿಯನ್ನು ತುಂಬಿ ಸೊಸಾಯಿಟಿಯೊಂದಿಗೆ ಸಹಕರಿಸಬೇಕಾಗಿ ವಿನಂತಿ ನೋಟಸು.<br>' + ' <center>(ಸೂಚನೆ: ಸಾಲ ತುಂಬಲು ಸೊಸಾಯಿಟಿಗೆ ಬರುವಾಗ ಈ ನೋಟಸು ತರಬೇಕು) </center><br>' + ' ಅಸಲು: ' + Number(defamt[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' <br>ಬಡ್ಡಿ: ' + Number(intamo1[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' <br>ದಂಡದ ಬಡ್ಡಿ: ' + Number(panamo[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; ಮುಖ್ಯ ಕಾರ್ಯನಿರ್ವಾಹಕರು ' + ' <br>ಪೋಸ್ಟೀಜ & ಇತರೆ:' + ' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; ದಿನಾಂಕ: ' + dat2 + ' <br>ಒಟ್ಟು:' + tot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
							mywin.document.write('<br><br><br><br><br><br>');
						}
					}
				}
			}
		}
	}
	//////////////////////////////Generating Receivable Interest /////////////////
	var data3;
	var data4;
	var intamo3 = new Array();
	var panintamo3 = new Array();
	var ipaddr1;

	function genrecint() {
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		if(xmlhttp && bracod != 0 && deptyp != 0) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "noninsdeffetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&deptyp=" + deptyp, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					document.getElementById("loaimg").src = "";
					// alert(xmlhttp.responseText);
					if(xmlhttp.responseText == "no transaction") alert("No Transaction");
					else if(xmlhttp.responseText == "no records") alert("No Records");
					else {
						var data = xmlhttp.responseText.split("||");
						// alert(data[0])
						data1 = JSON.parse(data[0]);
						data4 = JSON.parse(data[1]);
						loanamkan = data[2];
						ipaddr1 = data[3];
						alert("generated successfully");
						var upbutton = document.getElementById("upbutton");
						upbutton.style.display = "block";
						var slno = 1;
						for(var k = 0; k < data1.length; k++) {
							var stadat = new Date(document.form.stadat.value);
							var sanamo = Number(data1[k][0]); //Total Sanction Amt
							var totwitamt = Number(data1[k][1]); //Total withdrawal amt
							var loabal = Number(data1[k][2]); //Baltopay or Defaulter Amt
							var bal = Number(data1[k][3]); //Total Loan Paid
							var lasintdat = new Date(data1[k][6]); //def Date or Last Interest Date 
							var intper = Number(data1[k][4]); //interest%
							var panintper = Number(data1[k][5]); //interest%
							var loanum = data1[k][29]; //loan number
							intamo3[k] = 0;
							panintamo3[k] = 0;
							var totintamo = 0;
							var totpanintamo = 0;
							for(var i = 0; i < data4.length; i++) {
								if(data1[k][29] == data4[i][1]) {
									var newbal;
									if(bal >= Number(data4[i][5])) {
										bal = bal - Number(data4[i][5]);
										newbal = 0;
									} else {
										newbal = Number(data4[i][5]) - bal;
										bal = 0;
									}
					
									var witdat = new Date(data4[i][3]);
									var duedat = new Date(data4[i][4]);
									var intdat = new Date(document.form.stadat.value);
									var norday = 0;
									if(intdat > witdat) norday = Math.round((intdat - witdat) / (1000 * 60 * 60 * 24));
									var intamo = ((Number(newbal) * norday * Number(data1[k][4])) / 36500).toFixed(2);
									totintamo = totintamo + Number(intamo);

									var panday;
									if(intdat > duedat) panday = Math.round((intdat - duedat) / (1000 * 60 * 60 * 24));
									else panday = 0;
									var panintamo = ((Number(newbal) * panday * Number(panintper)) / 36500).toFixed(2);
									totpanintamo = totpanintamo + Number(panintamo);
								}
							} //Inner For loop
							intamo3[k] = Math.round(totintamo);
							panintamo3[k] = Math.round(totpanintamo);
							// alert(panintamo3[k]);
						} //main For loop 
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	function recintlis(reptyp) {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0) {
			//Table Display
			//Clearing the Table Values
			emptytable();
			//Inserting table heading
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var row = table.insertRow(rowcount);
			var tit1 = row.insertCell(0);
			tit1.innerHTML = "<b>SL.no";

			var tit3 = row.insertCell(1);
			tit3.innerHTML = "<b>Loan No";

			var tit3 = row.insertCell(2);
			tit3.innerHTML = "<b>Loaner Name";
			
			var tit6 = row.insertCell(3);
			tit6.innerHTML = "<b>Sanction Amt";

			var tit8 = row.insertCell(4);
			tit8.innerHTML = "<b>Withdraw Amt";

			var tit1 = row.insertCell(5);
			tit1.innerHTML = "<b>Tot Loan Paid";

			var tit2 = row.insertCell(6);
			tit2.innerHTML = "<b>Last Int Date";

			var tit3 = row.insertCell(7);
			tit3.innerHTML = "<b>Balance Amt";

			var tit5 = row.insertCell(8);
			tit5.innerHTML = "<b>Int%";

			var tit6 = row.insertCell(9);
			tit6.innerHTML = "<b>Int Amt";

			var tit8 = row.insertCell(10);
			tit8.innerHTML = "<b>Panel Int%";

			var tit9 = row.insertCell(11);
			tit9.innerHTML = "<b>Panel Int Amt";

			var tit10 = row.insertCell(12);
			tit10.innerHTML = "<b>Withdraw Date";

			var tit11 = row.insertCell(13);
			tit11.innerHTML = "<b>Mobile Number";

			var tit12 = row.insertCell(14);
			tit12.innerHTML = "<b>Customer Id";

			var tit13 = row.insertCell(15);
			tit13.innerHTML = "<b>Director Name";
			var slno = 1;
			var sanamo1 = 0;
			var witamo = 0
			var loapai = 0;
			var defamo1 = 0;
			var intamo2 = 0;
			var panintamo = 0;
			for(var k = 0; k < data1.length; k++) {
				if(intamo3[k] > 0) {
					var row = table.insertRow(rowcount + slno);

					var cell1 = row.insertCell(0);
					cell1.innerHTML = slno;

					var cell22 = row.insertCell(1);
					cell22.innerHTML = data1[k][29];

					var cell22 = row.insertCell(2);
					cell22.innerHTML = data1[k][27];

					var cell3 = row.insertCell(3);
					cell3.style.textAlign = 'right';
					cell3.innerHTML = Number(data1[k][0]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
					sanamo1 = sanamo1 + Number(data1[k][0]);

					var cell4 = row.insertCell(4);
					cell4.style.textAlign = 'right';
					var witamo1 = 0;
					for(var i = 0; i < data4.length; i++) {
						if(data1[k][29] == data4[i][1]) witamo1 = witamo1 + Number(data4[i][5]);
					}

					cell4.innerHTML = witamo1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
					witamo = witamo + witamo1;
					var cell5 = row.insertCell(5);
					cell5.style.textAlign = 'right';
					cell5.innerHTML = Number(data1[k][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //tot loan paid
					loapai = loapai + Number(data1[k][3]);

					var cell6 = row.insertCell(6);
					cell6.innerHTML = data1[k][6]; //last interest date

					var cell5 = row.insertCell(7);
					cell5.style.textAlign = 'right';
					cell5.innerHTML = Number(data1[k][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Bal to loan pay
					defamo1 = defamo1 + Number(data1[k][2]);

					var cell5 = row.insertCell(8);
					cell5.innerHTML = data1[k][4]; //int%

					var cell6 = row.insertCell(9);
					cell6.style.textAlign = 'right';
					cell6.innerHTML = Number(intamo3[k]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //int amt
					intamo2 = intamo2 + Number(intamo3[k]);

					//------------------- Updating Panel Interest And Panel Interest Amount-----------------------------//
					var tit8 = row.insertCell(10);
					tit8.style.textAlign = 'right';
					tit8.innerHTML = data1[k][5];;

					var tit9 = row.insertCell(11);
					tit9.style.textAlign = 'right';
					tit9.innerHTML = Number(panintamo3[k]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
					panintamo = panintamo + Number(panintamo3[k]);

					var tit9 = row.insertCell(12);
					tit9.innerHTML = data1[k][40]

					var tit9 = row.insertCell(13);
					tit9.innerHTML = data1[k][17]

					var tit9 = row.insertCell(14);
					tit9.innerHTML = data1[k][30]

					var tit9 = row.insertCell(15);
					tit9.innerHTML = data1[k][39]

					/////////////Inserting a Receivable Interest to Crystal Database///////////////////////////////
					if(reptyp == 3) {
						var stadat = document.form.stadat.value;
						var cusnam = data1[k][27];
						var cusid = data1[k][30];
						var sanamo = data1[k][0]; //Total Sanction Amt
						var noofins = 0; //No of Installments
						var instyp = 0; //Installment Type
						var totwitamt = Number(data1[k][5]); //Total withdrawal amt
						var loabal = Number(data1[k][2]); //Baltopay or Defaulter Amt
						var totloapaid = 0; //Total Loan Paid
						var intper = Number(data4[k][17]); //interest%
						var panintper = Number(data4[k][10]); //Panel Interest%
						var firwitdat1 = data4[k][2]; //First Withdrawal Date
						var loanum = data1[k][29]; //loan number
						var lasintdat = data1[k][6];
						var defamo2 = 0;
						var defdat2 = "01-01-1986";
						intamo2 = intamo3[k];
						var panamo2 = 0;
						var place = data1[k][14];
						var mobno = data1[k][17];
						var caste = data1[k][15];
						var cate = data1[k][16];
						var addr1 = data1[k][18];
						var addr2 = data1[k][19];
						var addr3 = data1[k][20];
						var sur1 = data1[k][7];
						var sur1mobno = data1[k][31];
						var sur2 = data1[k][9];
						var sur2mobno = data1[k][32];
						var sur3 = data1[k][11];
						var sur3mobno = data1[k][33];
						var dirnam = data1[k][39];
						var dirmobno = data1[k][38];
						var shano = data1[k][36];
						var shatyp = data1[k][37];
						var insamt = 0;
						var xmlhttp = newobject();
						if(xmlhttp) {
							xmlhttp.open("GET", "deflisinsert.php?loano=" + loanum + "&cusnam=" + cusnam + "&cusid=" + cusid + "&noofins=" + noofins + "&instyp=" + instyp + "&sanamt=" + sanamo + "&witdat=" + firwitdat1 + "&witamt=" + totwitamt + "&totloapai=" + totloapaid + "&lasintdat=" + lasintdat + "&defamt=" + defamo2 + "&defdat=" + defdat2 + "&intper=" + intper + "&intamt=" + intamo2 + "&panper=" + panintper + "&panamt=" + panamo2 + "&loabal=" + loabal + "&pla=" + place + "&mobno=" + mobno + "&caste=" + caste + "&addr1=" + addr1 + "&addr2=" + addr2 + "&addr3=" + addr3 + "&shano=" + shano + "&shatyp=" + shatyp + "&sur1=" + sur1 + "&sur2=" + sur2 + "&sur3=" + sur3 + "&sur1mobno=" + sur1mobno + "&sur2mobno=" + sur2mobno + "&sur3mobno=" + sur3mobno + "&dirnam=" + dirnam + "&dirmobno=" + dirmobno + "&cat=" + cate + "&slno=" + slno + "&stadat=" + stadat + "&bracod=" + bracod + "&insamt=" + insamt, false);
							xmlhttp.onreadystatechange = function() {
								if(xmlhttp.readyState == 4) {
									//alert(xmlhttp.responseText);
									if(xmlhttp.responseText == 1) {
										//alert(slno)
									}
									/* else 
										alert(xmlhttp.responseText); */
								}
							}
							xmlhttp.send(null);
						}
					}
					//////////////////////////////////////////////////////////////////////////////////////////////////
					slno++;
				}
			}

			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			row.style.textAlign = 'right';
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 3);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total</b>';
			var tit1 = row.insertCell(1);
			tit1.innerHTML = "<b>" + sanamo1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");

			var tit1 = row.insertCell(2);
			tit1.innerHTML = "<b>" + witamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");

			var tit1 = row.insertCell(3);
			tit1.innerHTML = "<b>" + loapai.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");

			var tit1 = row.insertCell(4);
			var tit1 = row.insertCell(5);
			tit1.innerHTML = "<b>" + defamo1.toFixed(2);
			var tit1 = row.insertCell(6);
			var tit1 = row.insertCell(7);
			tit1.innerHTML = "<b>" + intamo2.toFixed(2);
			var tit1 = row.insertCell(8);
			var tit1 = row.insertCell(9);
			tit1.innerHTML = "<b>" + panintamo.toFixed(2);
			if(reptyp == 1) {
				var mywin = window.open("");
				var table = document.getElementById("table");
				table.style.visibility = "visible";
				mywin.document.write(text); //Header File
				mywin.document.write('<hr>');
				mywin.document.write('<center><font size="4"><b>Non-Installment Loan Interest Receivable List</font></center><br>');
				mywin.document.write('<hr>');
				mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
				mywin.document.write('<b>Branch Name: ' + branam + '<br>');
				mywin.document.write('<b>Loan Name: ' + deptyp + '<br>');
				mywin.document.write('<b>As on: ' + dat1 + '</b><br>');
				mywin.document.write('<center>' + table.outerHTML + '</center>');
			} else if(reptyp == 2) {
				var table = document.getElementById("table");
				table.style.visibility = "visible";
				var html = text + "<br><center><font size='4'><b>Non-Installment Loan Defaulter List</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Loan Name: " + deptyp + "<br><b>Date: " + dat1 + "</b><br><br>" + table.outerHTML;
				window.location = URL.createObjectURL(new Blob([html], {
					type: "application/vnd.ms-excel"
				}));
			} else if(reptyp == 3) {
				//var javaip=sessionStorage.getItem("javaip");
				window.open("http://" + ipaddr1 + ":8887/Crystal_reports/Loan_Interest_Notice.rpt");
			}
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			/* mywin.print();
			mywin.close();  */
			//Clearing the Table Values
			emptytable();
		}
	}

	function recintnotice() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var befdat = new Date(document.form.stadat.value);
		var date = befdat.getUTCDate();
		var day = Number(document.form.days.value);
		befdat.setUTCDate(date + day);
		var staday = befdat.getUTCDate();
		var stamon = befdat.getUTCMonth();
		var stayea = befdat.getUTCFullYear();
		var dat22 = staday + "/" + (stamon + 1) + "/" + stayea;
		if(bracod != 0 && deptyp != 0) {
			var mywin = window.open("");
			for(k = 0; k < data1.length; k++) {
				/* mywin.document.write('<br><br><br>');
				mywin.document.write(text); //Header File
				mywin.document.write('<hr>');
				mywin.document.write('<center><font size="4"><b>Notice</font></center>');
				mywin.document.write('<hr>');
				mywin.document.write('<h4>To,<br>'+data1[i][18]+'<br>'+data1[i][19]+'<br>'+data1[i][20]+'<br><br>');
				mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Subject:  Make a Non-Installment Loan Interest Payment.<br><br>');
				mywin.document.write('Dear Mr/Ms.' +data1[i][27],'<br><br>');
				mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;');
				mywin.document.write('This Letter is to inform you that your Non-Installment Loan with amount '+Number(data1[i][0]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")
				+' has a <br><br>interest amount is '+ Number(intamo3[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+
				'.Please make a payment.<br><br><br>');
				mywin.document.write('<h3 align="right">Authorised Signature</h3><br>'); 
				mywin.document.write('<h3 >Date: '+new Date().toISOString().split('T')[0]);
				mywin.document.write('<br>Place:'+ place+'</h3>');
				mywin.document.write('<br><br><br><br><br><br><br><br>'+
				'<br><br><br><br><br><br><br><br>'+
				'<br><br><br>'); */
				if(intamo3[k] > 0) {
					mywin.document.write(text1); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4"><b>ನೋಟಸು</font></center>');
					mywin.document.write('<hr>');
					//var tot=Number(defamo[i])+Number(intamo[i])+Number(panamo[i]);
					// var stadat = new Date(document.form.stadat.value);
					// var staday = stadat.getUTCDate();
					// var stamon = stadat.getUTCMonth();
					// var stayea = stadat.getUTCFullYear();
					// var dat2 = staday + "/" + (stamon + 1) + "/" + stayea;
					//--------------------------------------- updating Date In Notice---------------------------------------//
					var stadat = new Date();
					var staday = stadat.getUTCDate();
					var stamon = stadat.getUTCMonth() + 1;
					var stayea = stadat.getUTCFullYear();
					if(staday < 10) staday = "0" + staday;
					if(stamon < 10) stamon = "0" + stamon;
					var dat2 = staday + "/" + (stamon) + "/" + stayea;
					//--------------------------------------- End of updated Date In Notice---------------------------------------//
					var dat4 = new Date(document.form.stadat.value);
					var day = dat4.getUTCDate();
					var mon = dat4.toLocaleString("en-us", {
						month: "short"
					});
					var yea = dat4.getUTCFullYear();
					if(day < 10) day = "0" + day;
					var stadat2 = day + " " + mon + " " + yea;
					var loabal = data1[k][2];
					mywin.document.write('<center>ಸಾಲ ಖಾತೆ ನಂ: ' + data1[k][29] + '&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;ಸಾಲದ ಹಣ: ' + Number(loabal).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
					mywin.document.write('<br>ಶ್ರೀ: ' + data1[k][28] + '&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; ಸಾ|| ' + data1[k][24] + '</center><br>');
					mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;');
					mywin.document.write('ತಾವು ಈ ಸೊಸಾಯಿಟಿಯಿಂದ ತೆಗೆದುಕೊಂಡ <u>' + loanamkan + '</u> ಸಾಲದ ಖಾತೆಯ ಮೇಲೆ ದಿನಾಂಕ ' + stadat2 + '  ರ ವರೆಗೆ ಸಾಲದ ಬಡ್ಡಿ ರೂ. ' + 
					Number(intamo3[k]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' ಯನ್ನು ದಿನಾಂಕ <u>' + dat22 + '</u> ಒಳಗಾಗಿ ಸೊಸಾಯಿಟಿಯ ನಿಯಮದ ಪ್ರಕಾರ ತುಂಬಬೇಕು. ತಾವು ಈ ಮುದ್ದತ್ತಿಗೆ' + ' ಸರಿಯಾಗಿ ತುಂಬದಿದ್ದಲ್ಲಿ ರೂ. ' + Number(panintamo3[k]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") +' ದಂಡದ ಬಡ್ಡಿಯನ್ನು ಆಕರಿಸಲಾಗುವುದು. ಮುಂದೆ ಸಾಲದ ಸೌಲಭ್ಯ ದೊರೆಯಲಾರದು. ಕಾರಣ ತಾವು ಮುದ್ದತ್ತಿಗೆ ನಿಮ್ಮ ಸಾಲದ ಬಡ್ಡಿಯನ್ನು ತುಂಬಿ ಸೊಸಾಯಿಟಿಯೊಂದಿಗೆ ಸಹಕರಿಸಬೇಕಾಗಿ ವಿನಂತಿ ನೋಟಸು.<br>' + ' <center>(ಸೂಚನೆ: ಬಡ್ಡಿ ತುಂಬಲು ಸೊಸಾಯಿಟಿಗೆ ಬರುವಾಗ ಈ ನೋಟಸು ತರಬೇಕು) </center><br>' + ' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; ಮುಖ್ಯ ಕಾರ್ಯನಿರ್ವಾಹಕರು ' + ' <br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; ದಿನಾಂಕ: ' + dat2);
					mywin.document.write('<br><br><br>');
				}
			}
		}
	}

	function updatetodb() {
		var xmlhttp = newobject();
		var loatyp = document.form.deptyp.value;
		var updat = document.form.stadat.value;
		if(xmlhttp && loatyp && updat) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			var arr = JSON.stringify(data1);
			var intamt = JSON.stringify(intamo3);
			///SENDING DATA TO PHP FILE USING POST METHOD INSTADE OF GET METHOD BECAUSE IT IS GIVING URL IS TOO LARGE//////////////
			$.ajax({
				type: "POST", //type of method
				url: "noninsloarecintupdation.php", //your page
				data: {
					loatyp: loatyp,
					updat: updat,
					arr: arr,
					intamt: intamt
				}, // passing the values
				success: function(res) {
					//do what you want here...
					document.getElementById("loaimg").src = "";
					var upbutton = document.getElementById("upbutton");
					upbutton.style.display = "none";
					if(res == 1) alert("Updated Successfully");
					else alert(res);
				}
			});
		}
	}

	//////////////////////////////Displaying Closed Account List///////////////////////////
	function closlistitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Loan Name";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Loan Number";
		var tit4 = row.insertCell(3);
		tit4.innerHTML = "<b>Loaner Name";
		var tit5 = row.insertCell(4);
		tit5.innerHTML = "<b>Created Date";
		var tit6 = row.insertCell(5);
		tit6.innerHTML = "<b>Director Name";
		var tit7 = row.insertCell(6);
		tit7.innerHTML = "<b>Sanction Amt";
		var tit9 = row.insertCell(7);
		tit9.innerHTML = "<b>Branch code";
	}

	function cloacclis() {
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0 && deptyp != 0) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			var mywin = window.open("");
			xmlhttp.open("GET", "noninsloaaccclolisfetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&deptyp=" + deptyp, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					document.getElementById("loaimg").src = "";
					//alert(xmlhttp.responseText);
					if(xmlhttp.responseText == "no") {
						mywin.close();
						alert("No Closed List");
					} else {
						var data = xmlhttp.responseText.split("||");
						if(data[0] == 0) {
							mywin.close();
							alert("No Loaners");
						} else {
							// alert(xmlhttp.responseText);
							var clolis = JSON.parse(data[0]);
							var cusnam = JSON.parse(data[1]);
							//Clearing the Table Values
							emptytable();
							closlistitle();
							var table = document.getElementById("table");
							var rowcount = table.rows.length;
							//alert(rowcount);
							var cnt1 = 1;
							var sanamo = 0;
							for(var i = 0; i < clolis.length; i++) {
								var row = table.insertRow(rowcount + (cnt1 - 1));
								var cell1 = row.insertCell(0);
								cell1.innerHTML = cnt1;
								var cell2 = row.insertCell(1);
								cell2.innerHTML = clolis[i][0]; //Loan Name
								var cell3 = row.insertCell(2);
								cell3.innerHTML = clolis[i][1]; //Loan Number
								var cell4 = row.insertCell(3);
								cell4.innerHTML = cusnam[i]; //Loaner Name 
								var cell5 = row.insertCell(4);
								cell5.innerHTML = clolis[i][2]; //Date
								var cell6 = row.insertCell(5);
								cell6.innerHTML = clolis[i][8]; //Director Name
								var cell7 = row.insertCell(6);
								cell7.style.textAlign = 'right';
								cell7.innerHTML = Number(clolis[i][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Sanction Amt 
								sanamo = sanamo + Number(clolis[i][9]);
								var cell9 = row.insertCell(7);
								cell9.innerHTML = clolis[i][3]; //Branch code
								cnt1++;
							}
							//Adding Total
							var table = document.getElementById("table");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							tit1.setAttribute('colspan', 6);
							tit1.style.textAlign = 'right';
							tit1.innerHTML = '<b>Total</b>';
							var tit1 = row.insertCell(1);
							tit1.style.textAlign = 'right';
							tit1.innerHTML = "<b>" + sanamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							//var mywin=window.open("");
							var table = document.getElementById("table");
							table.style.visibility = "visible";
							mywin.document.write(text); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4"><b>Non-Installment Loan Closed Account List</font></center><br>');
							mywin.document.write('<hr>');
							mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
							mywin.document.write('<b>Branch Name: ' + branam + '<br>');
							mywin.document.write('<b>Loan Name: ' + deptyp + '<br>');
							mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br>');
							mywin.document.write('<center>' + table.outerHTML + '</center>');
							var table = document.getElementById("table");
							table.style.visibility = "hidden";
							/* mywin.print();
							mywin.close(); */
							//excel
							var html = text + "<br><center><font size='4'><b>Non-Installment Loan Closed Account List</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Loan Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
							window.location = URL.createObjectURL(new Blob([html], {
								type: "application/vnd.ms-excel"
							}));
							//Clearing the Table Values
							emptytable();
						}
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	////////////////////Displaying Other Report////////////////////////////////////
	var select1;
	var select2;
	var cuskan = new Array();

	function checkloatyp(loanam) {
		//validation
		var bracod = document.form.bracod.value;
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		if(xmlhttp && bracod != 0 && loanam != 0) {
			xmlhttp.open("GET", "noninsaculis.php?bracod=" + bracod + "&loanam=" + loanam + "&stadat=" + stadat + "&enddat=" + enddat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					if(xmlhttp.responseText) {
						var data = xmlhttp.responseText.split("||");
						//Displaying share holders in select box
						select1 = document.getElementById("numnam");
						select1.options.length = 0;
						//Displaying Share No in datalist
						select2 = document.getElementById("accnum");
						select2.options.length = 0;
						select2.options[select2.options.length] = new Option("", 0);
						var j = 0;
						for(var i = 0; i < (data.length) - 2; i = i + 3) {
							//Select
							select1.options[select1.options.length] = new Option(data[i] + "->" + data[i + 2], data[i] + "->" + data[i + 2]);
							//Datalist
							select2.options[select2.options.length] = new Option(data[i + 2], data[i + 2]);
							cuskan[j] = data[i + 1];
							j++;
						}
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	function printnumandnam(namnumlis) {
		if(namnumlis) {
			var spl = namnumlis.split("->");
			document.form.accnum.value = spl[1];
			document.form.cusnameng.value = spl[0];
		}
	}

	function printcusnam(shalis) {
		var datalist = Number(document.form.accnum.value);
		var t = 0;
		for(i = 0; i < select1.length; i++) {
			var select = select1.options[i].value;
			var spl = select.split("->");
			if(datalist == spl[1]) {
				document.form.cusnameng.value = spl[0];
				document.form.cusnamkan.value = cuskan[i];
				t = 1;
				break;
			}
		}
		if(t == 0 && shalis) {
			//alert("No Such Loan No Exist");
			document.form.accnum.value = 0;
			document.form.cusnameng.value = "";
			document.form.cusnamkan.value = "";
			document.forn.accnum.focus();
		}
	}

	function loandetailtitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Loan Name";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Loan No";
		var tit4 = row.insertCell(3);
		tit4.innerHTML = "<b>Loaner Name";
		var tit5 = row.insertCell(4);
		tit5.innerHTML = "<b>Loan Date";
		var tit7 = row.insertCell(5);
		tit7.innerHTML = "<b>Surity1";
		var tit8 = row.insertCell(6);
		tit8.innerHTML = "<b>Surity2";
		var tit9 = row.insertCell(7);
		tit9.innerHTML = "<b>Surity3";
		var tit1 = row.insertCell(8);
		tit1.innerHTML = "<b>Director Name";
		var tit2 = row.insertCell(9);
		tit2.innerHTML = "<b>Sanction Amt";
		var tit5 = row.insertCell(10);
		tit5.innerHTML = "<b>Branch Code";
	}

	function printloadet() {
		var bracod = document.form.bracod.value;
		var depnam = document.form.deptyp.value;
		var accnum = document.form.accnum.value;
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0 && depnam != 0 && accnum != 0) {
			var mywin = window.open("");
			xmlhttp.open("GET", "noninsloatradet.php?bracod=" + bracod + "&depnam=" + depnam + "&accnum=" + accnum + "&stadat=" + stadat + "&enddat=" + enddat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					if(xmlhttp.responseText) {
						if(xmlhttp.responseText == "no records") {
							mywin.close();
							alert("No Account");
						} else {
							var data = xmlhttp.responseText.split("||");
							var accdet = JSON.parse(data[0]);
							//alert(xmlhttp.responseText);
							var cusnam = data[1];
							var sur1 = data[2];
							var sur2 = data[3];
							var sur3 = data[4];
							//Clearing the Table Values
							emptytable();
							loandetailtitle() //Including Table Title
							var table = document.getElementById("table");
							var rowcount = table.rows.length;
							var cnt1 = 1;
							var row = table.insertRow(rowcount + (cnt1 - 1));
							var tit1 = row.insertCell(0);
							tit1.innerHTML = cnt1;
							var tit2 = row.insertCell(1);
							tit2.innerHTML = accdet[0];
							var tit3 = row.insertCell(2);
							tit3.innerHTML = accdet[1];
							var tit4 = row.insertCell(3);
							tit4.innerHTML = cusnam;
							var tit5 = row.insertCell(4);
							tit5.innerHTML = accdet[2];
							var tit6 = row.insertCell(5);
							tit6.innerHTML = sur1;
							var tit7 = row.insertCell(6);
							tit7.innerHTML = sur2;
							var tit8 = row.insertCell(7);
							tit8.innerHTML = sur3;
							var tit9 = row.insertCell(8);
							tit9.innerHTML = accdet[8];
							var tit1 = row.insertCell(9);
							tit1.style.textAlign = "right";
							tit1.innerHTML = Number(accdet[9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit2 = row.insertCell(10);
							tit2.innerHTML = accdet[3];
							//var mywin=window.open("");
							var table = document.getElementById("table");
							table.style.visibility = "visible";
							mywin.document.write(text); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4"><b>Non-Installment Perticular Loan Detail</font></center><br>');
							mywin.document.write('<hr>');
							mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
							mywin.document.write('<b>Branch Name: ' + branam + '<br>');
							mywin.document.write('<b>Loan Name: ' + depnam + '<br>');
							mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br>');
							mywin.document.write('<center>' + table.outerHTML + '</center>');
							var table = document.getElementById("table");
							table.style.visibility = "hidden";
							/* mywin.print();
							mywin.close(); */
							//excel
							var html = text + "<br><center><font size='4'><b>Non-Installment Perticular Loan Detail</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Loan Name: " + depnam + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
							window.location = URL.createObjectURL(new Blob([html], {
								type: "application/vnd.ms-excel"
							}));
							//Clearing the Table Values
							emptytable();
						}
					}
				}
			}
		}
		xmlhttp.send(null);
	}

	function detailtitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Loaner Name";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Loan No";
		var tit4 = row.insertCell(3);
		tit4.innerHTML = "<b>Cash Date";
		var tit5 = row.insertCell(4);
		tit5.innerHTML = "<b>Interst Date";
		var tit5 = row.insertCell(5);
		tit5.innerHTML = "<b>Due Date";
		var tit7 = row.insertCell(6);
		tit7.innerHTML = "<b>Withdrawal Amt";
		var tit8 = row.insertCell(7);
		tit8.innerHTML = "<b>Loan Paid";
		var tit9 = row.insertCell(8);
		tit9.innerHTML = "<b>Interest%";
		var tit1 = row.insertCell(9);
		tit1.innerHTML = "<b>Interest Paid";
		var tit2 = row.insertCell(10);
		tit2.innerHTML = "<b>Panel Int%";
		var tit3 = row.insertCell(11);
		tit3.innerHTML = "<b>Panel Int Paid";
		var tit4 = row.insertCell(12);
		tit4.innerHTML = "<b>Misceleneous";
		var tit5 = row.insertCell(13);
		tit5.innerHTML = "<b>Tran By";
		var tit5 = row.insertCell(14);
		tit5.innerHTML = "<b>Check No";
		var tit5 = row.insertCell(15);
		tit5.innerHTML = "<b>Narration";
		var tit5 = row.insertCell(16);
		tit5.innerHTML = "<b>Branch Code";
	}

	function priledforallacc() {
		var bracod = document.form.bracod.value;
		var depnam = document.form.deptyp.value;
		var accnum = document.form.accnum.value;
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0 && depnam != 0) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			var mywin = window.open("");
			xmlhttp.open("GET", "noninsloaalltradet.php?bracod=" + bracod + "&depnam=" + depnam + "&stadat=" + stadat + "&enddat=" + enddat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					document.getElementById("loaimg").src = "";
					if(xmlhttp.responseText) {
						if(xmlhttp.responseText == "no transaction") {
							mywin.close();
							alert("No Trasactions");
						} else {
							var data = xmlhttp.responseText;
							var accdet = JSON.parse(data);
							//alert(data);	
							//Clearing the Table Values
							emptytable();
							detailtitle(); //Including Table Title
							var table = document.getElementById("table");
							var rowcount = table.rows.length;
							var cnt1 = 1;
							var witamo = 0;
							var loapai = 0;
							var intamo = 0;
							var panamo = 0;
							var misc = 0;
							for(var i = 0; i < accdet.length; i++) {
								var row = table.insertRow(rowcount + (cnt1 - 1));
								var tit1 = row.insertCell(0);
								tit1.innerHTML = cnt1;
								var tit2 = row.insertCell(1);
								tit2.innerHTML = accdet[i][21];
								var tit3 = row.insertCell(2);
								tit3.innerHTML = accdet[i][1];
								var tit4 = row.insertCell(3);
								tit4.innerHTML = accdet[i][2];
								var tit5 = row.insertCell(4);
								tit5.innerHTML = accdet[i][3];
								var tit5 = row.insertCell(5);
								if(accdet[i][4] == "1986-01-01") tit5.innerHTML = "1986-01-01";
								else tit5.innerHTML = accdet[i][4];
								var tit6 = row.insertCell(6);
								tit6.style.textAlign = 'right';
								tit6.innerHTML = Number(accdet[i][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								witamo = witamo + Number(accdet[i][5]);
								var tit7 = row.insertCell(7);
								tit7.style.textAlign = 'right';
								tit7.innerHTML = Number(accdet[i][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								loapai = loapai + Number(accdet[i][6]);
								var tit8 = row.insertCell(8);
								tit8.innerHTML = accdet[i][17];
								var tit9 = row.insertCell(9);
								tit9.style.textAlign = 'right';
								tit9.innerHTML = Number(accdet[i][7]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								intamo = intamo + Number(accdet[i][7]);
								var tit1 = row.insertCell(10);
								tit1.innerHTML = accdet[i][10];
								var tit2 = row.insertCell(11);
								tit2.style.textAlign = 'right';
								tit2.innerHTML = Number(accdet[i][8]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								panamo = panamo + Number(accdet[i][8]);
								var tit3 = row.insertCell(12);
								tit3.style.textAlign = 'right';
								tit3.innerHTML = Number(accdet[i][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								misc = misc + Number(accdet[i][9]);
								var cell8 = row.insertCell(13);
								if(accdet[i][14] == 1) var traby = "Cash";
								else var traby = "Contra";
								cell8.innerHTML = traby; //tra by
								var tit4 = row.insertCell(14);
								tit4.innerHTML = accdet[i][13];
								var tit5 = row.insertCell(15);
								tit5.innerHTML = accdet[i][11];
								var tit5 = row.insertCell(16);
								tit5.innerHTML = accdet[i][16];
								cnt1++;
							}
							//Adding Total
							var table = document.getElementById("table");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							row.style.textAlign = 'right';
							var tit1 = row.insertCell(0);
							tit1.setAttribute('colspan', 6);
							tit1.style.textAlign = 'right';
							tit1.innerHTML = '<b>Total</b>';
							var tit1 = row.insertCell(1);
							tit1.innerHTML = "<b>" + witamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit1 = row.insertCell(2);
							tit1.innerHTML = "<b>" + loapai.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit1 = row.insertCell(3);
							var tit1 = row.insertCell(4);
							tit1.innerHTML = "<b>" + intamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit1 = row.insertCell(5);
							var tit1 = row.insertCell(6);
							tit1.innerHTML = "<b>" + panamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit1 = row.insertCell(7);
							tit1.innerHTML = "<b>" + misc.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							//var mywin=window.open("");
							var table = document.getElementById("table");
							table.style.visibility = "visible";
							mywin.document.write(text); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4"><b>Non-Installment Loan Ledger For All Accounts</font></center><br>');
							mywin.document.write('<hr>');
							mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
							mywin.document.write('<b>Branch Name: ' + branam + '<br>');
							mywin.document.write('<b>Loan Name: ' + depnam + '<br>');
							mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br>');
							mywin.document.write('<center>' + table.outerHTML + '</center>');
							var table = document.getElementById("table");
							table.style.visibility = "hidden";
							/* mywin.print();
							mywin.close(); */
							//excel
							var html = text + "<br><center><font size='4'><b>Non-Installment Loan Ledger For All Accounts</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Loan Name: " + depnam + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
							window.location = URL.createObjectURL(new Blob([html], {
								type: "application/vnd.ms-excel"
							}));
							//Clearing the Table Values
							emptytable();
						}
					}
				}
			}
		}
		xmlhttp.send(null);
	}
	/////////////////////////////////End///////////////////////////////////////
</script>
</head>
<body oncontextmenu="return false">

<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>


<?php include "reportformhead.php"; ?>
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary">
				<div class="panel-heading">
					<h3 class="panel-title">
						<table style="width:100%;margin-left:-1%">
							<tr>
								<td align="lift">
									<font color="white" size="5">NON-INSTALLMENT LOAN REPORT</font>
								</td>
								<td align="right">
									<font color="#feb588" size="4">Branch Name : </font>
									<font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
								</td>
							</tr>
						</table>
					</h3>
				</div>
				<div class="panel-body">	
		
<form name="form" id="form">
<table style="width:10%">

	<?php
		//Including Start Date ,End date,Branch Code and Branch Name 
		include 'bracodnam.php';
	?>

	<tr>
		<td colspan=2>
			<font color="red">*</font><font color="white">Loan Type</font><br>
			<?php
			$sql="select loanameng from loanmaster where typofloa='2' order by loanameng";
			$result=mysqli_query($con,$sql);
			if($result)
			{
				echo'<select name="deptyp" id="deptyp"  onchange="checkloatyp(this.value)"
				style="height:30;width:350">';
				echo '<option value=0></option>';
				while($res=mysqli_fetch_array($result))
				{
				echo'<option>'.$res[0].'</option>';
				}
				echo'</select>';
			}
			?><br><br>
		</td>
	</tr>


<tr>
<td colspan="4">
<div id="tabs">
    <ul>
        <li><a href="#tabs-basic">Loan General Report</a></li>
        <li><a href="#tabs-text">Other Loan Report</a></li>
    </ul>
    <div id="tabs-basic" style="background-color:#C0C0C0;">
<div id="accordion-basic">
<table style="width:100%;align:left">
<tr style="border-bottom:1px solid #000; border-top:1px solid #000;background-color:#E0E0E0;">
<td colspan="2"style="border-right:1px solid #000;border-left:1px solid #000;" >
<center>&nbsp; 
	<font color="red">*</font>Select Query  &nbsp; &nbsp; 
	<font color="red">*</font>Select Query &nbsp; &nbsp; &nbsp; 
	<font color="red">*</font>Sorted Order By <br>
	&nbsp; 
		<select name="selque1" id="selque1"  onchange="printque2(this.value)">
			<option value=0></option>
			<option >Caste Wise</option>
			<option >Priority Wise</option>
			<option >Place Wise</option>
			<option >Gender Wise</option>
			<option>All</option>
		</select> 
	&nbsp; &nbsp; 
		<select name="selque2" id="selque2"  style="width:120">
			<option value=0></option>
		</select>
	&nbsp; &nbsp; 
		<select name="sort" id="sort"  >
			<option value=0></option>
			<option>Loan Number</option>
			<option>Loan Name</option>
			<option>Transaction Amount</option>
			<option>Transaction Date</option>
			<option>Voucher Number</option>
		</select>
	<br>
<table>
<br>
<tr>
<td></td>
<td>
<button type="button" onclick="gendayboo()" class="btn btn-info"  
style="background-color:#172d44" onmouseover="this.style.background='#2a537d';color:'black'" onmouseout="this.style.background='#172d44';color:'white'"
onfocus="this.style.background='#2a537d';color:'black'" onfocusout="this.style.background='#172d44';color:'white'">Generate DayBook</button>
</td>
<td></td>
<td>
<button type="button" onclick="debit()" class="btn btn-info">Show Debit</button> 
</td>
<td></td>
<td>
<button type="button" onclick="credit()" class="btn btn-info">Show Credit</button> 
</td>
<td></td>
<td>
<button type="button" onclick="creanddeb()" class="btn btn-info">Show CR/DR</button> 
</td>
</tr>
</table>
<br>
</td>
</tr>

<tr style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td  style="border-right:1px solid #000;border-left:1px solid #000;">
<center><table>
<tr>
<td colspan="5" ><center>
<font color="red">*</font>Dep Amt Limit From &nbsp; 
<font color="red">*</font>Dep Amt Limit To<br>
&nbsp; &nbsp;   
<input type="text" size="10" name="depamolimfro"  onfocusout="checkamount1(this.value)">
&nbsp; &nbsp; &nbsp; &nbsp; 
<input type="text" size="10" name="depamolimto" required  
onfocusout="checkamount2(this.value)"></center>
</td>
<td colspan="2"><br>
	<button type="button" onclick="genbal()" class="btn btn-info" 
	style="width:100%;background-color:#172d44" 
	onmouseover="this.style.background='#2a537d';color:'black'" 
	onmouseout="this.style.background='#172d44';color:'white'"
	onfocus="this.style.background='#2a537d';color:'black'" 
	onfocusout="this.style.background='#172d44';color:'white'">Generate Balancing</button>
	<br><br>
</td>
<td></td>
</tr>
<tr>
<td>
	<button type="button" onclick="balwitnam()" class="btn btn-info" style="width:150"> 
		Balancing <br>With Eng Name</button><br><br>
</td>
	<td></td>
<td>
	<button type="button" onclick="balwitkannam()" class="btn btn-info" style="width:150"> 
	Balancing <br>With kan Name</button> <br><br>
</td>
<td></td>
<td>
	<button type="button" onclick="balwitoutnam()" class="btn btn-info"> Balancing <br> Without Name</button> 
		<br><br>
</td>
<td></td>
</tr>
<tr>
	<td colspan="8">
		<table>
			<tr>
				<td>
					<button onclick="balwitcrdr()" type="button" class="btn btn-info " 
					style="background-color:#172d44;margin-right:15px;margin-bottom:5px;margin-left:5px;" 
					onmouseover="this.style.background='#2a537d';color:'black'" 
					onmouseout="this.style.background='#172d44';color:'white'"
					onfocus="this.style.background='#2a537d';color:'black'" 
					onfocusout="this.style.background='#172d44';color:'white'">Generate Balancing <br> With CR/DR
					</button>
				</td>
				<td>
					<button type="button" onclick="balwitcrdrkaneng(1)" class="btn btn-info" 
					style="margin-right:15px;margin-bottom:5px;" >Show CR/DR With Eng Name</button> 
				</td>

				<td>
					<button type="button" onclick="balwitcrdrkaneng(2)" class="btn btn-info" 
					style="margin-right:15px;margin-bottom:5px;" >Show CR/DR With Kan Name</button> 
				</td>
			</tr>
		</table>
	</td>

</tr>
</table>
</td>
</tr>

<tr style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td  style="border-right:1px solid #000;border-left:1px solid #000;"><br>
<center><table>
<tr>
<td>
 No.of Days<br>
<input type="text" name="days" size="10" onkeyup="
if(this.value && isNaN(this.value))
{
	alert('Alphabates Are Not Allowed');
	this.value='';
	this.focus();
}
"/> <br><br>
<button type="button" onclick="gendef()" class="btn btn-info"  
style="background-color:#172d44" onmouseover="this.style.background='#2a537d';color:'black'" onmouseout="this.style.background='#172d44';color:'white'"
onfocus="this.style.background='#2a537d';color:'black'" onfocusout="this.style.background='#172d44';color:'white'">Generate <br>Defaulter</button>
</td>
<td> &nbsp; </td>
<td>
<button type="button" onclick="loadeflis(1)" class="btn btn-info">Loan Defaulter <br>Eng List</button>
<br><br>
<button type="button" onclick="loadefliskan(1)" class="btn btn-info">Loan Defaulter <br>Kan List</button>
<br><br>
</td>
<td>&nbsp; </td>
<td>
	<button type="button" onclick="loadefnotice()" class="btn btn-info">Loan Defaulter <br>Eng Notice</button> 
<br><br>
 <button type="button" onclick="loadefnoticekan()" class="btn btn-info">Loan Defaulter <br>Kan Notice</button> 
<br><br>
</td>
<td> &nbsp; </td>
<td>
<button type="button"  onclick="loadeflis(2)"class="btn btn-info">Loan Defaulter <br>To Excel</button>
<br><br>
<button type="button"  onclick="loadefliskan(2)"class="btn btn-info">Loan Defaulter <br>To Excel</button>
<br><br>
</td></tr>

<tr>
<td> &nbsp; </td>
<td colspan=4> &nbsp;  &nbsp;  &nbsp;  
<button type="button"  onclick="loadeflis(3)"class="btn btn-info">Loan Notice <br>To Crystal</button>
</td>
</tr>

</table>
</td>
</tr>

<tr style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td  style="border-right:1px solid #000;border-left:1px solid #000;"><br>
<center><table>
 <tr>
 <td>
<button type="button" onclick="genrecint()" class="btn btn-info"  
style="background-color:#172d44" onmouseover="this.style.background='#2a537d';color:'black'" onmouseout="this.style.background='#172d44';color:'white'"
onfocus="this.style.background='#2a537d';color:'black'" onfocusout="this.style.background='#172d44';color:'white'">Generate <br>Receivable Int</button>
<br><br></td>
<td></td>
<td>
<button type="button" onclick="recintlis(1)" class="btn btn-info">Receivable<br>Interest List</button><br><br>
<button type="button" style="width:130" onclick="updatetodb(1)" id="upbutton" class="btn btn-info">Update to<br>Database</button>
<br><br></td>
<td></td>
<td>
 <button type="button" onclick="recintnotice()" class="btn btn-info">Receivable<br>Interest Notice</button> <br><br> 
 <button type="button" onclick="recintlis(3)" class="btn btn-info">Interest Notice <br>To Crystal</button>
<br><br></td>
<td ></td>
<td>
<button type="button"  onclick="recintlis(2)"class="btn btn-info">Receivable<br>Int To Excel</button>
<br><br></td></tr></table>
</td>
</tr>

<tr style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td colspan="4" style="border-right:1px solid #000;border-left:1px solid #000;"><br>
<table style="width:50%">
 <tr>
 <td>&nbsp; &nbsp; &nbsp; &nbsp; 
<button type="button" onclick="cloacclis()" class="btn btn-info">Closed Account List</button>
<br><br></td>
</tr>
</table></center>
</td>
</tr>

</table></center>
</div>
</div>


<div id="tabs-text" style="background-color:#C0C0C0;">
<div id="accordion-text">
<table  style="width:100%;align:left">
<tr style="border-top:1px solid #000;background-color:#E0E0E0;">
<td style="border-left:1px solid #000;">
<br> &nbsp; &nbsp; List of Loan Holders<br>
&nbsp; &nbsp; <select type="text" name="numnam" id="numnam" multiple
onfocusout="printnumandnam(this.value)" >
</select>
</td>

<td style="border-right:1px solid #000;">
<font color="red">*</font>Loan Number<br>
<select name="accnum" id="accnum" style="height:30;width:170" onfocusout="printcusnam(this.value)" />
<option value=0></option>
</td>
</tr>

<tr style="background-color:#E0E0E0;">
<td style="border-left:1px solid #000;">
<br>&nbsp; &nbsp; <font color="red">*</font>Loaner Eng Name<br>
&nbsp; &nbsp; <input type="text" name="cusnameng" required autocomplete="off">
</td>
<td style="border-right:1px solid #000;">
<font color="red">*</font>Loaner Kan Name<br>
<input type="text" name="cusnamkan" required autocomplete="off"/>
</td>
</tr>

<tr  style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br><center>
<button type="button" onclick="printloadet()" class="btn btn-info">Print Loan Detail</button><br><br>
</td>
</tr>

<tr  style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br><center>
<button type="button" onclick="priledforallacc()" class="btn btn-info">Print Ledger For All Accounts</button><br><br>
</td>
</tr>
</table>
</div>
</div>
</td>
<td>&nbsp; </td>
	<td style="vertical-align:top"><br><br><br><br><br><br>	
<button type="button" class="btn btn-info"  style="width:140px;height:40px;font-size:18px" 
onclick="	var select2 = document.getElementById('accnum');
		select2.options.length=0
		select2.options[select2.options.length] = new Option('',0);
		document.getElementById('form').reset();
		var select2 = document.getElementById('numnam');
		select2.options.length=0;
		loatra=0;
		cusnameng=0;
		cusnamkan=0;
		loakan=0;
		tralis=0;  //Tran Bal List wrt loan num
		loakan1=0;  //Loan Kannada Name
		data1=0;
		data2=0;
		data3=0;
		data4=0;
		var upbutton=document.getElementById('upbutton');
 upbutton.style.display='none';">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button><br><br>
<a href="empty.php" class="btn btn-info btn-lg" style="width:140px;height:40px;font-size:18px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>	</td>
</tr>
</table>

<br>
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table">
</table>

</form></center>
</div>
</div>
</div>
</body>
</html>
