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
<script>
var dat1;
var dat2;
window.onload = function(e) {
	window.history.forward(0);
	var table = document.getElementById("table");
	table.style.visibility = "hidden";
	document.form.stadat.focus();
};
// window.onload=window.history.forward(0);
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
var xmlhttp = newobject();
var deptyp;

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
//Global Declaration 
var sbtra;
var cusnameng;
var cusnamkan;
var sbkan;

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
		xmlhttp.open("GET", "sbinfofetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&deptyp=" + deptyp + "&selque1=" + selque1 + "&selque2=" + selque2 + "&sort=" + sort, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				document.getElementById("loaimg").src = "";
				var data = xmlhttp.responseText.split("||");
				if(xmlhttp.responseText == "incorrect") alert("No Records");
				else {
					alert("generated successfully");
					sbtra = JSON.parse(data[0]);
					cusnameng = JSON.parse(data[1]);
					cusnamkan = JSON.parse(data[2]);
					sbkan = JSON.parse(data[3]);
					/*  alert(data[0]);
					alert(data[1]);
					alert(data[2]);
					alert(data[3]); */
				}
			}
		}
		xmlhttp.send(null);
	}
}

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

function empty() {
	//Clearing the Table Values
	var table1 = document.getElementById("table");
	var rowcount1 = table1.rows.length;
	var j = 0;
	for(var i = 0; i <= rowcount1 - 1; i++) {
		table1.deleteRow(j);
	}
}

function debtabletitle() {
	var table = document.getElementById("table");
	var rowcount1 = table.rows.length;
	var row = table.insertRow(rowcount1);
	var tit1 = row.insertCell(0);
	tit1.innerHTML = "<b>SL.No";
	var tit2 = row.insertCell(1);
	tit2.innerHTML = "<b>Voucher No";
	var tit3 = row.insertCell(2);
	tit3.innerHTML = "<b>Date";
	var tit5 = row.insertCell(3);
	tit5.innerHTML = "<b>Account No";
	var tit6 = row.insertCell(4);
	tit6.innerHTML = "<b>Customer Name";
	var tit7 = row.insertCell(5);
	tit7.innerHTML = "<b>Debit Amt";
	var tit8 = row.insertCell(6);
	tit8.innerHTML = "<b> Check No";
	var tit9 = row.insertCell(7);
	tit9.innerHTML = "<b>Narration";
}

function engdeb() {
	var bracod = document.form.bracod.value;
	var deptyp = document.form.deptyp.value;
	var selque1 = document.form.selque1.value;
	var sort = document.form.sort.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(bracod != 0 && deptyp != 0 && selque1 != 0 && sort != 0) {
		empty();
		debtabletitle(); //Including Table Title
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		var cnt1 = 1;
		var debtot = 0;
		for(var i = 0; i < sbtra.length; i++) {
			if(sbtra[i][3] == 0) //credit=0 means Debit
			{
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = sbtra[i][8]; //vou no
				var cell3 = row.insertCell(2);
				cell3.innerHTML = sbtra[i][6]; //Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = sbtra[i][1]; //Account Number
				var cell6 = row.insertCell(4);
				cell6.innerHTML = cusnameng[i]; //Customer Name
				var cell7 = row.insertCell(5);
				cell7.style.textAlign = 'right';
				cell7.innerHTML = Number(sbtra[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Debit
				debtot = debtot + Number(sbtra[i][2]);
				var cell8 = row.insertCell(6);
				cell8.innerHTML = sbtra[i][9]; //Check Number
				var cell9 = row.insertCell(7);
				cell9.innerHTML = sbtra[i][5]; //Narration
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
		tit1.innerHTML = '<b>Total Debit</b>';
		var tit1 = row.insertCell(1);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = "<b>" + debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(2);
		var tit1 = row.insertCell(3);
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Deposit Debit Details</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		mywin.document.write('<b>Branch Name: ' + branam + '<br>');
		mywin.document.write('<b>SB Name: ' + deptyp + '<br>');
		mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		empty();
		/* mywin.print();
		mywin.close(); */
	}
}

function kandeb() {
	var bracod = document.form.bracod.value;
	var deptyp = document.form.deptyp.value;
	var selque1 = document.form.selque1.value;
	var sort = document.form.sort.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(bracod != 0 && deptyp != 0 && selque1 != 0 && sort != 0) {
		empty();
		debtabletitle(); //Including Table Title
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		var cnt1 = 1;
		var debtot = 0;
		for(var i = 0; i < sbtra.length; i++) {
			if(sbtra[i][3] == 0) //credit=0 means Debit
			{
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = sbtra[i][8]; //vou no
				var cell3 = row.insertCell(2);
				cell3.innerHTML = sbtra[i][6]; //Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = sbtra[i][1]; //Account Number
				var cell6 = row.insertCell(4);
				cell6.innerHTML = cusnamkan[i]; //Customer Name
				var cell7 = row.insertCell(5);
				cell7.style.textAlign = 'right';
				cell7.innerHTML = Number(sbtra[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Debit
				var cell8 = row.insertCell(6);
				cell8.innerHTML = sbtra[i][9]; //Check Number
				var cell9 = row.insertCell(7);
				cell9.innerHTML = sbtra[i][5]; //Narration
				debtot = debtot + Number(sbtra[i][2]);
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
		tit1.innerHTML = '<b>Total Debit</b>';
		var tit1 = row.insertCell(1);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = "<b>" + debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(2);
		var tit1 = row.insertCell(3);
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text1); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>ಡಿಪೋಸಿಟ್ ಖರ್ಚಿನ ಮಾಹಿತಿ</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು : ' + branamkan + '<br>');
		mywin.document.write('<b>ಡಿಪೋಸಿಟ್ ಹೆಸರು: ' + sbkan[0] + '<br>');
		mywin.document.write('<b>ಇಲ್ಲಿಂದ್: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		empty();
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
	var tit2 = row.insertCell(1);
	tit2.innerHTML = "<b>Voucher No";
	var tit3 = row.insertCell(2);
	tit3.innerHTML = "<b>Date";
	var tit5 = row.insertCell(3);
	tit5.innerHTML = "<b>Account No";
	var tit6 = row.insertCell(4);
	tit6.innerHTML = "<b>Customer Name";
	var tit7 = row.insertCell(5);
	tit7.innerHTML = "<b>Credit Amt";
	var tit8 = row.insertCell(6);
	tit8.innerHTML = "<b> Check No";
	var tit9 = row.insertCell(7);
	tit9.innerHTML = "<b>Narration";
}

function engcre() {
	var bracod = document.form.bracod.value;
	var deptyp = document.form.deptyp.value;
	var selque1 = document.form.selque1.value;
	var sort = document.form.sort.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(bracod != 0 && deptyp != 0 && selque1 != 0 && sort != 0) {
		empty();
		cretabletitle(); //Including Table Title
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		var cnt1 = 1;
		var cretot = 0;
		for(var i = 0; i < sbtra.length; i++) {
			if(sbtra[i][2] == 0) //Debit=0 means credit
			{
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = sbtra[i][8]; //vou no
				var cell3 = row.insertCell(2);
				cell3.innerHTML = sbtra[i][6]; //Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = sbtra[i][1]; //Account Number
				var cell6 = row.insertCell(4);
				cell6.innerHTML = cusnameng[i]; //Customer Name
				var cell7 = row.insertCell(5);
				cell7.style.textAlign = 'right';
				cell7.innerHTML = Number(sbtra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit
				cretot = cretot + Number(sbtra[i][3]);
				var cell8 = row.insertCell(6);
				cell8.innerHTML = sbtra[i][9]; //Check Number
				var cell9 = row.insertCell(7);
				cell9.innerHTML = sbtra[i][5]; //Narration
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
		tit1.innerHTML = '<b>Total Credit</b>';
		var tit1 = row.insertCell(1);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = "<b>" + cretot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(2);
		var tit1 = row.insertCell(3);
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Deposit Credit Details </font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		mywin.document.write('<b>Branch Name: ' + branam + '<br>');
		mywin.document.write('<b>SB Name: ' + deptyp + '<br>');
		mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		empty();
		/* mywin.print();
		mywin.close(); */
	}
}

function kancre() {
	var bracod = document.form.bracod.value;
	var deptyp = document.form.deptyp.value;
	var selque1 = document.form.selque1.value;
	var sort = document.form.sort.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(bracod != 0 && deptyp != 0 && selque1 != 0 && sort != 0) {
		empty();
		cretabletitle(); //Including Table Title
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		var cnt1 = 1;
		var cretot = 0;
		for(var i = 0; i < sbtra.length; i++) {
			if(sbtra[i][2] == 0) //credit=0 means Debit
			{
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = sbtra[i][8]; //vou no
				var cell3 = row.insertCell(2);
				cell3.innerHTML = sbtra[i][6]; //Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = sbtra[i][1]; //Account Number
				var cell6 = row.insertCell(4);
				cell6.innerHTML = cusnamkan[i]; //Customer Name
				var cell7 = row.insertCell(5);
				cell7.style.textAlign = 'right';
				cell7.innerHTML = Number(sbtra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit
				var cell8 = row.insertCell(6);
				cell8.innerHTML = sbtra[i][9]; //Check Number
				var cell9 = row.insertCell(7);
				cell9.innerHTML = sbtra[i][5]; //Narration
				cretot = cretot + Number(sbtra[i][3]);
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
		tit1.innerHTML = '<b>Total Credit</b>';
		var tit1 = row.insertCell(1);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = "<b>" + cretot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(2);
		var tit1 = row.insertCell(3);
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text1); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>ಡಿಪೋಸಿಟ್ ಜಮಾ ಮಾಹಿತಿ</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು : ' + branamkan + '<br>');
		mywin.document.write('<b>ಡಿಪೋಸಿಟ್ ಹೆಸರು: ' + sbkan[0] + '<br>');
		mywin.document.write('<b>ಇಲ್ಲಿಂದ್: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		empty();
		/* mywin.print();
		mywin.close(); */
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
	var tit2 = row.insertCell(1);
	tit2.setAttribute('rowspan', 2);
	tit2.innerHTML = "<b>Voucher No";
	var tit3 = row.insertCell(2);
	tit3.setAttribute('rowspan', 2);
	tit3.innerHTML = "<b>Date";
	var tit5 = row.insertCell(3);
	tit5.setAttribute('rowspan', 2);
	tit5.innerHTML = "<b>Account No";
	var tit6 = row.insertCell(4);
	tit6.setAttribute('rowspan', 2);
	tit6.innerHTML = "<b>Customer Name";
	var tit7 = row.insertCell(5);
	tit7.setAttribute('colspan', 2);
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
	var tit1 = row.insertCell(2);
	tit1.innerHTML = "<b>Cash";
	var tit2 = row.insertCell(3);
	tit2.innerHTML = "<b>Contra";
}

function engdebcre() {
	var bracod = document.form.bracod.value;
	var deptyp = document.form.deptyp.value;
	var selque1 = document.form.selque1.value;
	var sort = document.form.sort.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(bracod != 0 && deptyp != 0 && selque1 != 0 && sort != 0) {
		empty();
		var cretotcas = 0;
		var cretotcon = 0;
		var debtotcas = 0;
		var debtotcon = 0;
		debcretitle(); //Including Table Title
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		var cnt1 = 1;
		for(var i = 0; i < sbtra.length; i++) {
			var row = table.insertRow(rowcount + (cnt1 - 1));
			var cell1 = row.insertCell(0);
			cell1.innerHTML = cnt1;
			var cell2 = row.insertCell(1);
			cell2.innerHTML = sbtra[i][8]; //vou no
			var cell3 = row.insertCell(2);
			cell3.innerHTML = sbtra[i][6]; //Date
			var cell5 = row.insertCell(3);
			cell5.innerHTML = sbtra[i][1]; //Account Number
			var cell6 = row.insertCell(4);
			cell6.innerHTML = cusnameng[i]; //Customer Name
			var cell6 = row.insertCell(5);
			var cell7 = row.insertCell(6);
			var cell8 = row.insertCell(7);
			var cell9 = row.insertCell(8);
			cell6.style.textAlign = 'right';
			cell7.style.textAlign = 'right';
			cell8.style.textAlign = 'right';
			cell9.style.textAlign = 'right';
			if(sbtra[i][4] == 1) {
				cell7.innerHTML = "0.00";
				cell9.innerHTML = "0.00";
				cell6.innerHTML = Number(sbtra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit
				cell8.innerHTML = Number(sbtra[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //debit
				cretotcas = cretotcas + Number(sbtra[i][3]);
				debtotcas = debtotcas + Number(sbtra[i][2]);
			} else {
				cell6.innerHTML = "0.00";
				cell8.innerHTML = "0.00";
				cell7.innerHTML = Number(sbtra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit
				cell9.innerHTML = Number(sbtra[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //debit
				cretotcon = cretotcon + Number(sbtra[i][3]);
				debtotcon = debtotcon + Number(sbtra[i][2]);
			}
			var cell9 = row.insertCell(9);
			cell9.style.textAlign = "right";
			cell9.innerHTML = sbtra[i][9]; //Check Number
			var cell10 = row.insertCell(10);
			cell10.style.textAlign = "right";
			cell10.innerHTML = sbtra[i][5]; //Narration
			cnt1++;
		}
		//Adding Total
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		row.style.textAlign = 'right';
		var tit1 = row.insertCell(0);
		tit1.setAttribute('colspan', 5);
		tit1.innerHTML = '<b>Total</b>';
		var tit1 = row.insertCell(1);
		tit1.innerHTML = '<b>' + cretotcas.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(2);
		tit1.innerHTML = '<b>' + cretotcon.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(3);
		tit1.innerHTML = '<b>' + debtotcas.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(4);
		tit1.innerHTML = '<b>' + debtotcon.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(5);
		var tit1 = row.insertCell(6);
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Deposit Debit&Credit Details </font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		mywin.document.write('<b>Branch Name: ' + branam + '<br>');
		mywin.document.write('<b>SB Name: ' + deptyp + '<br>');
		mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close(); */
		//excel
		var html = text + "<br><center><font size='4'><b>Deposit Debit&Credit Details </font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>SB Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
		window.location = URL.createObjectURL(new Blob([html], {
			type: "application/vnd.ms-excel"
		}));
		empty();
	}
}

function kandebcre() {
	var bracod = document.form.bracod.value;
	var deptyp = document.form.deptyp.value;
	var selque1 = document.form.selque1.value;
	var sort = document.form.sort.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(bracod != 0 && deptyp != 0 && selque1 != 0 && sort != 0) {
		empty();
		debcretitle(); //Including Table Title
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		var cnt1 = 1;
		var cretotcas = 0;
		var cretotcon = 0;
		var debtotcas = 0;
		var debtotcon = 0;
		for(var i = 0; i < sbtra.length; i++) {
			var row = table.insertRow(rowcount + (cnt1 - 1));
			var cell1 = row.insertCell(0);
			cell1.innerHTML = cnt1;
			var cell2 = row.insertCell(1);
			cell2.innerHTML = sbtra[i][8]; //vou no
			var cell3 = row.insertCell(2);
			cell3.innerHTML = sbtra[i][6]; //Date
			var cell5 = row.insertCell(3);
			cell5.innerHTML = sbtra[i][1]; //Account Number
			var cell66 = row.insertCell(4);
			cell66.innerHTML = cusnamkan[i]; //Customer Name
			var cell6 = row.insertCell(5);
			var cell7 = row.insertCell(6);
			var cell8 = row.insertCell(7);
			var cell9 = row.insertCell(8);
			cell6.style.textAlign = 'right';
			cell7.style.textAlign = 'right';
			cell8.style.textAlign = 'right';
			cell9.style.textAlign = 'right';
			if(sbtra[i][4] == 1) {
				cell7.innerHTML = "0.00";
				cell9.innerHTML = "0.00";
				cell6.innerHTML = Number(sbtra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit
				cell8.innerHTML = Number(sbtra[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //debit
				cretotcas = cretotcas + Number(sbtra[i][3]);
				debtotcas = debtotcas + Number(sbtra[i][2]);
			} else {
				cell6.innerHTML = "0.00";
				cell8.innerHTML = "0.00";
				cell7.innerHTML = Number(sbtra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit
				cell9.innerHTML = Number(sbtra[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //debit
				cretotcon = cretotcon + Number(sbtra[i][3]);
				debtotcon = debtotcon + Number(sbtra[i][2]);
			}
			var cell9 = row.insertCell(9);
			cell9.style.textAlign = "right";
			cell9.innerHTML = sbtra[i][9]; //Check Number
			var cell10 = row.insertCell(10);
			cell10.style.textAlign = "right";
			cell10.innerHTML = sbtra[i][5]; //Narration
			cnt1++;
		}
		//Adding Total
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		row.style.textAlign = 'right';
		var tit1 = row.insertCell(0);
		tit1.setAttribute('colspan', 5);
		tit1.innerHTML = '<b>ಒಟ್ಟು</b>';
		var tit1 = row.insertCell(1);
		tit1.innerHTML = '<b>' + cretotcas.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(2);
		tit1.innerHTML = '<b>' + cretotcon.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(3);
		tit1.innerHTML = '<b>' + debtotcas.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(4);
		tit1.innerHTML = '<b>' + debtotcon.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(5);
		var tit1 = row.insertCell(6);
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text1); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>ಡಿಪೋಸಿಟ್ ಜಮಾ & ಖರ್ಚಿನ ಮಾಹಿತಿ</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು : ' + branamkan + '<br>');
		mywin.document.write('<b>ಡಿಪೋಸಿಟ್ ಹೆಸರು: ' + sbkan[0] + '<br>');
		mywin.document.write('<b>ಇಲ್ಲಿಂದ್: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close(); */
		//excel
		var html = text1 + "<br><center><font size='4'><b>ಡಿಪೋಸಿಟ್ ಜಮಾ & ಖರ್ಚಿನ ಮಾಹಿತಿ</font></center><br>" + "<b>ಬ್ರಾಂಚ್ ಕೋಡ್: " + bracod + "<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: " + branamkan + "<br><b>ಡಿಪೋಸಿಟ್ ಹೆಸರು: " + sbkan[0] + "<br><b>ಇಲ್ಲಿಂದ್: " + dat1 + "  ಇಲ್ಲಿಯವರಗೆ:" + dat2 + "</b><br><br>" + table.outerHTML;
		window.location = URL.createObjectURL(new Blob([html], {
			type: "application/vnd.ms-excel"
		}));
		empty();
	}
}

//Generating Closed Account List
function closlistitle() {
	var table = document.getElementById("table");
	var rowcount1 = table.rows.length;
	var row = table.insertRow(rowcount1);
	var tit1 = row.insertCell(0);
	tit1.innerHTML = "<b>SL.No";
	var tit3 = row.insertCell(1);
	tit3.innerHTML = "<b>Account Number";
	var tit4 = row.insertCell(2);
	tit4.innerHTML = "<b>Created Date";
	var tit5 = row.insertCell(3);
	tit5.innerHTML = "<b>Customer ID";
	var tit6 = row.insertCell(4);
	tit6.innerHTML = "<b>Nominee";
	var tit7 = row.insertCell(5);
	tit7.innerHTML = "<b>Rel With Cus";
	var tit8 = row.insertCell(6);
	tit8.innerHTML = "<b>Closed Date";
}

function cloacclis() {
	var stadat = document.form.stadat.value;
	var enddat = document.form.enddat.value;
	var bracod = document.form.bracod.value;
	var deptyp = document.form.deptyp.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	//alert(shatyp);
	if(xmlhttp && bracod != 0 && deptyp != 0) {
		//Showing loading image//////////////////
		document.getElementById("loaimg").src = "loading_image.gif";
		var mywin = window.open("");
		xmlhttp.open("GET", "sbaccclolisfetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&deptyp=" + deptyp, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				document.getElementById("loaimg").src = "";
				var data = xmlhttp.responseText.split("||");
				if(data[0] == 0) {
					mywin.close();
					alert("No Records");
				} else {
					// alert(data[0]);
					var clolis = JSON.parse(data[0]);
					empty();
					closlistitle();
					var table = document.getElementById("table");
					var rowcount = table.rows.length;
					//alert(rowcount);
					var cnt1 = 1;
					for(var i = 0; i < clolis.length; i++) {
						var row = table.insertRow(rowcount + (cnt1 - 1));
						var cell1 = row.insertCell(0);
						cell1.innerHTML = cnt1;
						var cell3 = row.insertCell(1);
						cell3.innerHTML = clolis[i][1]; //Account Number
						var cell4 = row.insertCell(2);
						cell4.innerHTML = clolis[i][2]; // Date
						var cell5 = row.insertCell(3);
						cell5.innerHTML = clolis[i][3]; //Customer Id
						var cell6 = row.insertCell(4);
						cell6.innerHTML = clolis[i][4]; //Nominee
						var cell7 = row.insertCell(5);
						cell7.innerHTML = clolis[i][5]; //Rel with cus
						var cell8 = row.insertCell(6);
						cell8.innerHTML = clolis[i][9]; //Closed Date
						cnt1++;
					}
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					mywin.document.write(text); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4"><b>Deposite Closed Account List</font></center><br>');
					mywin.document.write('<hr>');
					mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
					mywin.document.write('<b>Branch Name: ' + branam + '<br>');
					mywin.document.write('<b>SB Name: ' + deptyp + '<br>');
					mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
					mywin.document.write('<center>' + table.outerHTML + '</center>');
					var table = document.getElementById("table");
					table.style.visibility = "hidden";
					/* mywin.print();
					mywin.close();  */
					//excel
					var html = text + "<br><center><font size='4'><b>Deposite Closed Account List</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>SB Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
					window.location = URL.createObjectURL(new Blob([html], {
						type: "application/vnd.ms-excel"
					}));
					empty();
				}
			}
		}
		xmlhttp.send(null);
	}
}
//Generating Balance Sheet
// Global Declaration
var tralis;
var credit = 0;
var sbkan1;

function genbal() {
	var stadat = document.form.stadat.value;
	var bracod = document.form.bracod.value;
	var deptyp = document.form.deptyp.value;
	var depamolimfro = Number(document.form.depamolimfro.value);
	var depamolimto = Number(document.form.depamolimto.value);
	if(xmlhttp && bracod != 0 && deptyp != 0 && depamolimto) {
		//Showing loading image//////////////////
		document.getElementById("loaimg").src = "loading_image.gif";
		xmlhttp.open("GET", "sbbalrepfetch.php?stadat=" + stadat + "&bracod=" + bracod + "&deptyp=" + deptyp + "&depamolimfro=" + depamolimfro + "&depamolimto=" + depamolimto, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				//  alert(xmlhttp.responseText);
				document.getElementById("loaimg").src = "";
				var data = xmlhttp.responseText.split("||");
				if(data[0] == "no transaction") alert("No Transaction");
				else if(data[0] == "No Records") alert("No Records");
				else {
					// alert(xmlhttp.responseText);
					alert("generated successfully");
					tralis = JSON.parse(data[0]); //Tran Bal List wrt SB num
					sbkan1 = data[1]; //Sb Kannada Name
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
	tit3.innerHTML = "<b>Account Number";
	var tit4 = row.insertCell(2);
	tit4.innerHTML = "<b>Customer Name";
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
}

function balkantitle() {
	var table = document.getElementById("table");
	var rowcount1 = table.rows.length;
	var row = table.insertRow(rowcount1);
	var tit1 = row.insertCell(0);
	tit1.innerHTML = "<b>ಕ್ರಮ ಸಂಖ್ಯೆ";
	var tit2 = row.insertCell(1);
	tit2.innerHTML = "<b>ಖಾತೆ ನಂಬರ";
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
}

function balwitengnam() {
	var bracod = document.form.bracod.value;
	var deptyp = document.form.deptyp.value;
	var depamolimto = Number(document.form.depamolimto.value);
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(bracod != 0 && deptyp != 0 && depamolimto) {
		empty();
		balengtitle();
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		//alert(rowcount);
		var cnt1 = 1;
		var bal = 0;
		for(var i = 0; i < tralis.length; i++) {
			var row = table.insertRow(rowcount + (cnt1 - 1));
			var cell1 = row.insertCell(0);
			cell1.innerHTML = cnt1;
			var cell3 = row.insertCell(1);
			cell3.innerHTML = tralis[i][0]; //Account Number
			var cell4 = row.insertCell(2);
			cell4.innerHTML = tralis[i][5]; //Eng customer Name
			var cell4 = row.insertCell(3);
			cell4.innerHTML = tralis[i][7]; //Cus ID
			var cell5 = row.insertCell(4);
			cell5.style.textAlign = "right";
			cell5.innerHTML = Number(tralis[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Balance
			bal = bal + Number(tralis[i][4]);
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
			cell12.innerHTML = tralis[i][34]; //Relation
			cnt1++;
		}
		//Adding Total
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.setAttribute('colspan', 4);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = '<b>Total Balance</b>';
		var tit1 = row.insertCell(1);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = "<b>" + bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>SB Balancing Details</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		mywin.document.write('<b>Branch Name: ' + branam + '<br>');
		mywin.document.write('<b>SB Name: ' + deptyp + '<br>');
		mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close();  */
		//excel
		var html = text + "<br><center><font size='4'><b>SB Balancing Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>SB Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
		window.location = URL.createObjectURL(new Blob([html], {
			type: "application/vnd.ms-excel"
		}));
		empty();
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
		empty();
		var bal = 0;
		balkantitle();
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		//alert(rowcount);
		var cnt1 = 1;
		for(var i = 0; i < tralis.length; i++) {
			var row = table.insertRow(rowcount + (cnt1 - 1));
			var cell1 = row.insertCell(0);
			cell1.innerHTML = cnt1;
			var cell3 = row.insertCell(1);
			cell3.innerHTML = tralis[i][0]; //Account Number
			var cell4 = row.insertCell(2);
			cell4.innerHTML = tralis[i][6]; //Kan customer Name
			var cell4 = row.insertCell(3);
			cell4.innerHTML = tralis[i][7]; //Cus ID
			var cell5 = row.insertCell(4);
			cell5.style.textAlign = 'right';
			cell5.innerHTML = Number(tralis[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Balance
			bal = bal + Number(tralis[i][4]);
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
			cell12.innerHTML = tralis[i][33]; //inc cer no
			var cell12 = row.insertCell(21);
			cell12.innerHTML = tralis[i][34]; //inc cer dat
			cnt1++;
		} //Adding Total
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.setAttribute('colspan', 4);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = '<b>Total Balance</b>';
		var tit1 = row.insertCell(1);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = "<b>" + bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text1); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>ದಿಪೋಸಿಟ್ ಬಾಕಿ ಮಾಹಿತಿ</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು : ' + branamkan + '<br>');
		mywin.document.write('<b>ದಿಪೋಸಿಟ್ ಹೆಸರು: ' + sbkan1 + '<br>');
		mywin.document.write('<b>ಇಲ್ಲಿಯವರಗೆ: ' + dat1 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close(); */
		//excel
		var html = text1 + "<br><center><font size='4'><b>ದಿಪೋಸಿಟ್ ಬಾಕಿ ಮಾಹಿತಿ</font></center><br>" + "<b>ಬ್ರಾಂಚ್ ಕೋಡ್: " + bracod + "<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: " + branamkan + "<br><b>ದಿಪೋಸಿಟ್ ಹೆಸರು: " + sbkan1 + "<br><b>ಇಲ್ಲಿಯವರಗೆ:" + dat1 + "</b><br><br>" + table.outerHTML;
		window.location = URL.createObjectURL(new Blob([html], {
			type: "application/vnd.ms-excel"
		}));
		empty();
	}
}

function balwitoutnamtitle() {
	var table = document.getElementById("table");
	var rowcount1 = table.rows.length;
	var row = table.insertRow(rowcount1);
	var tit1 = row.insertCell(0);
	tit1.innerHTML = "<b>SL.No";
	var tit3 = row.insertCell(1);
	tit3.innerHTML = "<b>Account Number";
	var cell4 = row.insertCell(2);
	cell4.innerHTML = "<b>Customer ID"; //Eng customer Name
	var tit5 = row.insertCell(3);
	tit5.innerHTML = "<b>Balance";
}

function balwitoutnam() {
	var bracod = document.form.bracod.value;
	var deptyp = document.form.deptyp.value;
	var depamolimto = Number(document.form.depamolimto.value);
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(bracod != 0 && deptyp != 0 && depamolimto) {
		empty();
		var bal = 0;
		balwitoutnamtitle();
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		//alert(rowcount);
		var cnt1 = 1;
		for(var i = 0; i < tralis.length; i++) {
			var row = table.insertRow(rowcount + (cnt1 - 1));
			var cell1 = row.insertCell(0);
			cell1.innerHTML = cnt1;
			var cell3 = row.insertCell(1);
			cell3.innerHTML = tralis[i][0]; //Account Number
			var cell3 = row.insertCell(2);
			cell3.innerHTML = tralis[i][7]; //CUSTOMER ID
			var cell5 = row.insertCell(3);
			cell5.style.textAlign = 'right';
			cell5.innerHTML = Number(tralis[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Balance
			bal = bal + Number(tralis[i][4]);
			cnt1++;
		}
		//Adding Total
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.setAttribute('colspan', 3);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = '<b>Total Balance</b>';
		var tit1 = row.insertCell(1);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = "<b>" + bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>SB Balancing Details Without Name</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		mywin.document.write('<b>Branch Name: ' + branam + '<br>');
		mywin.document.write('<b>SB Name: ' + deptyp + '<br>');
		mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close(); */
		//excel
		var html = text + "<br><center><font size='4'><b>SB Balancing Details Without Name</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>SB Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
		window.location = URL.createObjectURL(new Blob([html], {
			type: "application/vnd.ms-excel"
		}));
		empty();
	}
}

function balwitcrdrtitle() {
	var table = document.getElementById("table");
	var rowcount1 = table.rows.length;
	var row = table.insertRow(rowcount1);
	var tit1 = row.insertCell(0);
	tit1.innerHTML = "<b>SL.No";
	var tit3 = row.insertCell(1);
	tit3.innerHTML = "<b>Account Number";
	var tit4 = row.insertCell(2);
	tit4.innerHTML = "<b>Customer Name";
	var tit4 = row.insertCell(3);
	tit4.innerHTML = "<b>Customer ID";
	var tit5 = row.insertCell(4);
	tit5.innerHTML = "<b>Old Balance";
	var tit6 = row.insertCell(5);
	tit6.innerHTML = "<b>Credit";
	var tit7 = row.insertCell(6);
	tit7.innerHTML = "<b>Debit";
	var tit8 = row.insertCell(7);
	tit8.innerHTML = "<b>Balance";
}

function balwitcrdr() {
	var bracod = document.form.bracod.value;
	var deptyp = document.form.deptyp.value;
	var depamolimto = Number(document.form.depamolimto.value);
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(bracod != 0 && deptyp != 0 && depamolimto) {
		empty();
		var cretot = 0;
		var debtot = 0;
		var bal = 0;
		var oldbal = 0;
		balwitcrdrtitle();
		//Generating Balancing with Cr Dr
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		var depamolimfro = Number(document.form.depamolimfro.value);
		var depamolimto = Number(document.form.depamolimto.value);
		if(xmlhttp && bracod != 0 && deptyp != 0 && depamolimto) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "sbbalrepcrdrfetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&deptyp=" + deptyp + "&depamolimfro=" + depamolimfro + "&depamolimto=" + depamolimto, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					document.getElementById("loaimg").src = "";
					//alert(xmlhttp.responseText)
					var data = xmlhttp.responseText.split("||");
					if(data[0] == "no transaction") alert("No Transaction");
					else if(data[0] == "No Records") alert("No Records");
					else {
						// alert("generated successfully");
						//alert(xmlhttp.responseText);
						var tralis1 = JSON.parse(data[0]); //Tran Bal List wrt SB num
						sbkan11 = data[1]; //Sb Kannada Name
						var table = document.getElementById("table");
						var rowcount = table.rows.length;
						//alert(rowcount);
						var cnt1 = 1;
						for(var i = 0; i < tralis1.length; i++) {
							var row = table.insertRow(rowcount + (cnt1 - 1));
							var cell1 = row.insertCell(0);
							cell1.innerHTML = cnt1;
							var cell3 = row.insertCell(1);
							cell3.innerHTML = tralis1[i][0]; //Account Number
							var cell4 = row.insertCell(2);
							cell4.innerHTML = tralis1[i][5]; //Eng customer Name
							var cell4 = row.insertCell(3);
							cell4.innerHTML = tralis1[i][7]; //Eng customer Name
							var cell5 = row.insertCell(4);
							cell5.style.textAlign = 'right';
							cell5.innerHTML = Number(tralis1[i][1]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Old Balance
							var cell6 = row.insertCell(5);
							cell6.style.textAlign = 'right';
							cell6.innerHTML = Number(tralis1[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit Balance
							var cell7 = row.insertCell(6);
							cell7.style.textAlign = 'right';
							cell7.innerHTML = Number(tralis1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Debit Balance
							var cell8 = row.insertCell(7);
							cell8.style.textAlign = 'right';
							cell8.innerHTML = Number(tralis1[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Current Balance
							oldbal = oldbal + Number(tralis1[i][1]);
							cretot = cretot + Number(tralis1[i][2]);
							debtot = debtot + Number(tralis1[i][3]);
							bal = bal + Number(tralis1[i][4]);
							cnt1++;
						}
						//Adding Total
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 4);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = '<b>Total </b>';
						var tit1 = row.insertCell(1);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = "<b>" + oldbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(2);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = "<b>" + cretot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(3);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = "<b>" + debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(4);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = "<b>" + bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var mywin = window.open("");
						var table = document.getElementById("table");
						table.style.visibility = "visible";
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>SB Balancing Details With CR/DR</font></center><br>');
						mywin.document.write('<hr>');
						mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
						mywin.document.write('<b>Branch Name: ' + branam + '<br>');
						mywin.document.write('<b>SB Name: ' + deptyp + '<br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close();  */
						//excel
						var html = text + "<br><center><font size='4'><b>SB Balancing Details With CR/DR</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>SB Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
						window.location = URL.createObjectURL(new Blob([html], {
							type: "application/vnd.ms-excel"
						}));
						empty();
					}
				}
			}
			xmlhttp.send(null);
		}
	}
}
////////////////////////////////Displaying Other Report////////////////////////////
var select1;
var select2;
var cuskan = new Array();

function checkshatyp(typdep) {
	//validation
	var bracod = document.form.bracod.value;
	if(xmlhttp && bracod) {
		xmlhttp.open("GET", "sbcuslis.php?bracod=" + bracod + "&typdep=" + typdep, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				if(xmlhttp.responseText) {
					var data = xmlhttp.responseText.split("||");
					//Displaying SB holders in select box
					/* select1 = document.getElementById("numnam");
							select1.options.length=0; */
					//Displaying SB No in datalist
					select2 = document.getElementById("accnum");
					select2.options.length = 0;
					select2.options[select2.options.length] = new Option("", 0);
					//var j=0;
					for(var i = 0; i < (data.length) - 1; i++) {
						//Select
						//select1.options[select1.options.length] = 
						//new Option(data[i]+"->"+data[i+2],data[i]+"->"+data[i+2]);
						//Datalist
						select2.options[select2.options.length] = new Option(data[i], data[i]);
						/* cuskan[j]=data[i+1];
							j++; */
					}
				}
			}
		}
		xmlhttp.send(null);
	}
}

function printaccno() {
	document.form.accnum.value = "";
	var deptyp = document.form.deptyp.value;
	var cusnam = document.form.cusnameng.value;
	var bracod = document.form.bracod.value;
	var xmlhttp = newobject();
	if(xmlhttp && deptyp && cusnam) {
		var ref = 17;
		xmlhttp.open("GET", "sbbalfetch1.php?cusnam=" + cusnam + "&deptyp=" + deptyp + "&ref=" + ref + "&bracod=" + bracod, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				//alert(xmlhttp.responseText);
				if(xmlhttp.responseText) {
					var data1 = xmlhttp.responseText.split("||");
					document.form.accnum.value = data1[0];
				} else {
					alert("No Account");
					document.form.cusnameng.value = "";
					document.form.cusnamkan.value = "";
					document.form.cusnameng.focus();
				}
			}
		}
		xmlhttp.send(null);
	}
}

function printcusnam(accnum) {
	var deptyp = document.form.deptyp.value;
	var bracod = document.form.bracod.value;
	var xmlhttp = newobject();
	if(xmlhttp && accnum && deptyp) {
		var ref = 18;
		xmlhttp.open("GET", "sbbalfetch1.php?accnum=" + accnum + "&deptyp=" + deptyp + "&ref=" + ref + "&bracod=" + bracod, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				if(xmlhttp.responseText) {
					var data1 = xmlhttp.responseText.split("||");
					//alert(data1)
					document.form.cusnameng.value = data1[0];
					document.form.cusnamkan.value = data1[1];
				}
			}
		}
		xmlhttp.send(null);
	}
}

///////////////////////////Displaying Other Deposit Report/////////////////////////
function detailtitle() {
	var table = document.getElementById("table");
	var rowcount1 = table.rows.length;
	var row = table.insertRow(rowcount1);
	var tit1 = row.insertCell(0);
	tit1.innerHTML = "<b>SL.No";
	var tit3 = row.insertCell(1);
	tit3.innerHTML = "<b>Account No";
	var tit4 = row.insertCell(2);
	tit4.innerHTML = "<b>Credit";
	var tit4 = row.insertCell(3);
	tit4.innerHTML = "<b>Debit";
	var tit6 = row.insertCell(4);
	tit6.innerHTML = "<b>Tra By";
	var tit6 = row.insertCell(5);
	tit6.innerHTML = "<b>Tranasaction Date";
	var tit7 = row.insertCell(6);
	tit7.innerHTML = "<b>Voucher No";
	var tit8 = row.insertCell(7);
	tit8.innerHTML = "<b>check No";
}

function printpasboo() {
	var stadat = document.form.stadat.value;
	var enddat = document.form.enddat.value;
	var bracod = document.form.bracod.value;
	var depnam = document.form.deptyp.value;
	var accnum = document.form.accnum.value;
	var branam = document.form.branam.value;
	var cusnameng = document.form.cusnameng.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod != 0 && depnam != 0 && accnum != 0) {
		var mywin = window.open("");
		xmlhttp.open("GET", "sbfetch.php?bracod=" + bracod + "&typofsb=" + depnam + "&accnum=" + accnum + "&stadat=" + stadat + "&enddat=" + enddat, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				if(xmlhttp.responseText) {
					if(xmlhttp.responseText == "Incorrect") {
						mywin.close();
						alert("No Transactions");
					} else {
						var data = xmlhttp.responseText;
						var accdet = JSON.parse(data);
						// alert(data);	
						empty();
						//detailtitle(); //Including Table Title
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b>SL.No";
						var tit3 = row.insertCell(1);
						tit3.innerHTML = "<b>Tranasaction Date";
						var tit4 = row.insertCell(2);
						tit4.innerHTML = "<b>Credit";
						var tit4 = row.insertCell(3);
						tit4.innerHTML = "<b>Debit";
						var tit6 = row.insertCell(4);
						tit6.innerHTML = "<b>Balance";
						var tit6 = row.insertCell(5);
						tit6.innerHTML = "<b>Tra By";
						var tit7 = row.insertCell(6);
						tit7.innerHTML = "<b>Voucher No";
						var tit8 = row.insertCell(7);
						tit8.innerHTML = "<b>Check No";
						var tit8 = row.insertCell(8);
						tit8.innerHTML = "<b>Narration";
						var table = document.getElementById("table");
						var rowcount = table.rows.length;
						var cnt1 = 1;
						var bal = 0;
						var cretot = 0;
						var debtot = 0;
						var bal = Number(accdet[0][7]);
						var ob = bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						for(var i = 0; i < accdet.length; i++) {
							bal = bal + Number(accdet[i][2]) - Number(accdet[i][3]);
							var row = table.insertRow(rowcount + (cnt1 - 1));
							var cell1 = row.insertCell(0);
							cell1.innerHTML = cnt1;
							var cell3 = row.insertCell(1);
							cell3.innerHTML = accdet[i][0]; // Account No
							var cell4 = row.insertCell(2);
							cell4.style.textAlign = 'right';
							cell4.innerHTML = Number(accdet[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit
							var cell5 = row.insertCell(3);
							cell5.style.textAlign = 'right';
							cell5.innerHTML = Number(accdet[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //debit
							var cell7 = row.insertCell(4);
							cell7.innerHTML = bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Balance
							var cell7 = row.insertCell(5);
							if(Number(accdet[i][4]) == 1) var traby = "Cash";
							else if((Number(accdet[i][4]) == 2) || (Number(accdet[i][4]) == 3)) var traby = "Contra";
							cell7.innerHTML = traby; //Tra by
							var cell11 = row.insertCell(6);
							cell11.innerHTML = accdet[i][1]; //vou no
							var cell11 = row.insertCell(7);
							cell11.innerHTML = accdet[i][6]; //check no
							var cell11 = row.insertCell(8);
							cell11.innerHTML = accdet[i][5]; //check no
							cretot = cretot + Number(accdet[i][2]);
							debtot = debtot + Number(accdet[i][3]);
							cnt1++;
						}
						
						//Adding Total
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 2);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = '<b>Total </b>';
						var tit1 = row.insertCell(1);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = "<b>" + cretot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(2);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = "<b>" + debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						row.insertCell(3);
						row.insertCell(4);
						row.insertCell(5);
						row.insertCell(6);
						row.insertCell(7);
						var table = document.getElementById("table");
						table.style.visibility = "visible";
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>SB Perticular Account Passbook Details</font></center><br>');
						mywin.document.write('<hr>');
						mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
						mywin.document.write('<b>Branch Name: ' + branam + '<br>');
						mywin.document.write('<b>SB Name: ' + depnam + '<br>');
						mywin.document.write('<b>Customer Name: ' + cusnameng + '<br>');
						mywin.document.write('<b>Account Number : ' + accnum + '<br>');
						mywin.document.write('<b>Opening Balance : ' + ob + '<br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
						//excel
						var html = text + "<br><center><font size='4'><b>SB Perticular Account Passbook Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>SB Name: " + depnam + 
						"<br><b>Customer Name: " + cusnameng + 
						"<br><b>Account Number : " + accnum + 
						"<br><b>Opening Balance : " + ob  + 
						"<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
						window.location = URL.createObjectURL(new Blob([html], {
							type: "application/vnd.ms-excel"
						}));
						empty();
					}
				}
			}
		}
		xmlhttp.send(null);
	}
}

function printallpasboo() {
	var stadat = document.form.stadat.value;
	var enddat = document.form.enddat.value;
	var bracod = document.form.bracod.value;
	var depnam = document.form.deptyp.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	//var accnum=document.form.accnum.value;
	if(xmlhttp && bracod != 0 && depnam != 0) {
		//Showing loading image//////////////////
		document.getElementById("loaimg").src = "loading_image.gif";
		var mywin = window.open("");
		xmlhttp.open("GET", "sballfetch.php?bracod=" + bracod + "&typofsb=" + depnam + "&stadat=" + stadat + "&enddat=" + enddat, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				document.getElementById("loaimg").src = "";
				if(xmlhttp.responseText) {
					if(xmlhttp.responseText == "Incorrect") {
						mywin.close();
						alert("No Transactions");
					} else {
						var data = xmlhttp.responseText;
						var accdet = JSON.parse(data);
						//alert(data);	
						//Clearing the Table Values
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var j = 0;
						for(var i = 0; i <= rowcount1 - 1; i++) {
							table1.deleteRow(j);
						}
						detailtitle(); //Including Table Title
						var table = document.getElementById("table");
						var rowcount = table.rows.length;
						var cnt1 = 1;
						var bal = 0;
						var cretot = 0;
						var debtot = 0;
						for(var i = 0; i < accdet.length; i++) {
							var row = table.insertRow(rowcount + (cnt1 - 1));
							var cell1 = row.insertCell(0);
							cell1.innerHTML = cnt1;
							var cell3 = row.insertCell(1);
							cell3.innerHTML = accdet[i][7]; // Account No
							var cell4 = row.insertCell(2);
							cell4.style.textAlign = 'right';
							cell4.innerHTML = Number(accdet[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit
							var cell5 = row.insertCell(3);
							cell5.style.textAlign = 'right';
							cell5.innerHTML = Number(accdet[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //debit
							var cell7 = row.insertCell(4);
							if(Number(accdet[i][4]) == 1) var traby = "Cash";
							else if((Number(accdet[i][4]) == 2) || (Number(accdet[i][4]) == 3)) var traby = "Contra";
							cell7.innerHTML = traby; //Tra by
							var cell10 = row.insertCell(5);
							cell10.innerHTML = accdet[i][0]; //tra date
							var cell11 = row.insertCell(6);
							cell11.innerHTML = accdet[i][1]; //vou no
							var cell11 = row.insertCell(7);
							cell11.innerHTML = accdet[i][6]; //check no
							cretot = cretot + Number(accdet[i][2]);
							debtot = debtot + Number(accdet[i][3]);
							cnt1++;
						}
						//Adding Total
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 2);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = '<b>Total </b>';
						var tit1 = row.insertCell(1);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = "<b>" + cretot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(2);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = "<b>" + debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						row.insertCell(3);
						row.insertCell(4);
						row.insertCell(5);
						row.insertCell(6);
						//var mywin=window.open("");
						var table = document.getElementById("table");
						table.style.visibility = "visible";
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>SB All Account Passbook Details</font></center><br>');
						mywin.document.write('<hr>');
						mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
						mywin.document.write('<b>Branch Name: ' + branam + '<br>');
						mywin.document.write('<b>SB Name: ' + depnam + '<br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
						//excel
						var html = text + "<br><center><font size='4'><b>SB All Account Passbook Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>SB Name: " + depnam + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
						window.location = URL.createObjectURL(new Blob([html], {
							type: "application/vnd.ms-excel"
						}));
						//Clearing the Table Values
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var j = 0;
						for(var i = 0; i <= rowcount1 - 1; i++) {
							table1.deleteRow(j);
						}
					}
				}
			}
		}
		xmlhttp.send(null);
	}
}

function displayname(name) {
	document.getElementById('cusnameng').setAttribute('title', name);
}	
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
				  <table style="width:100%;margin-left:-1%"><tr><td align="lift">
					<font color="white" size="5">SB REPORT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" id="form">

<table  style="width:10%">

<?php
//Including Start Date ,End date,Branch Code and Branch Name 
include 'bracodnam.php';
?>

<tr>
<td colspan=2>
<font color="red">*</font><font color="white">Deposit Type</font><br> 
<select name="deptyp" id="deptyp" onfocusout="checkshatyp(this.value)" style="height:30;width:350"/>';
<option value=0></option>
<?php
$sql1="select deptypeng from mastersb order by deptypeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td></td>
<td>
</td>
<td ></td>
</tr>

<tr>
<td colspan="4"><br>
<div id="tabs">
    <ul>
        <li><a href="#tabs-basic">Deposit General Report</a></li>
        <li><a href="#tabs-text">Other Deposit Report</a></li>
    </ul>
      <div id="tabs-basic" style="background-color:#C0C0C0;">
<div id="accordion-basic;" style="width:700">
<table  style="width:50%;align:left;background-color:#E0E0E0;">
<tr style="border-bottom:1px solid #000; border-top:1px solid #000;">
<td style="border-right:1px solid #000;border-left:1px solid #000;" >
&nbsp;  <font color="red">*</font>Select Query  &nbsp; &nbsp; &nbsp; &nbsp;  
<font color="red">*</font>Select Query<br>
&nbsp;   <select name="selque1" id="selque1"  onchange="printque2(this.value)"/>
<option value=0></option>
<option >Caste Wise</option>
<option >Priority Wise</option>
<option >Place Wise</option>
<option >Gender Wise</option>
<option>All</option>
</select>
&nbsp;  <select name="selque2" id="selque2"  style="width:120"/>
<option value=0></option>
</select><br><br>
&nbsp;  <font color="red">*</font>Sorted Order By<br>
&nbsp;   <select name="sort" id="sort"  />
<option value=0></option>
<option>Deposit Number</option>
<option>Deposit Name</option>
<option>Transaction Amount</option>
<option>Transaction Date</option>
<option>Voucher Number</option>
</select>
<br>
<table >
<tr>
<td colspan="5">&nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<u><b>SHOW</td>
</tr>
 <tr>
 <td></td>
 <td></td>
 <td >
<button type="button" onclick="engdeb()" class="btn btn-info" style="width:110px">Eng DR</button>
</td>
<td>
</td>
<td> 
<button type="button" onclick="kandeb()" class="btn btn-info" style="width:110px">Kan DR</button>
</td>
</tr><tr>
<td>
<button type="button" onclick="gendayboo()" class="btn btn-info" 
style="width:100px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Generate <br>DayBook</button> 
</td>
<td>&nbsp; </td>
<td>
<button type="button"  onclick="engcre()" class="btn btn-info" style="width:110px">Eng CR</button>
</td>
<td>
</td>
<td>
<button type="button" onclick="kancre()" class="btn btn-info" style="width:110px">Kan CR</button>
 </td></tr><tr><td></td>
 <td></td>
 <td>
<button type="button" onclick="engdebcre()" class="btn btn-info" style="width:110px">Eng CR/DR</button>
</td>
<td> &nbsp; &nbsp;
</td>
<td>
<button type="button" onclick="kandebcre()" class="btn btn-info" style="width:110px">Kan CR/DR</button>
</td></tr></table>
</td>


<td style="border-right:1px solid #000;">
<center><table>
<tr>
<td colspan="6">
 &nbsp; &nbsp;  <font color="red">*</font>Dep Amt Limit From  &nbsp; 
<font color="red">*</font>Dep Amt Limit To<br>
&nbsp; &nbsp; &nbsp; &nbsp;   
<input type="text" name="depamolimfro" size="10" >
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
<input type="text" name="depamolimto" size="10" required  
onkeyup="checkamount2(this.value)">
</td>
</tr>
<tr>
<td colspan="5">&nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<u><b>SHOW</td>
</tr>
 <tr>
  <td rowspan="3"> 
<button type="button" onclick="genbal()" class="btn btn-info" 
style="width:100px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Generate <br>Balancing</button>
</td>
<td>&nbsp; </td>
<td>
<button type="button" onclick="balwitoutnam()" class="btn btn-info" >Balancing <br>Without Name</button><br><br>
</td>
<td></td>
<td rowspan="3"><br>
<button onclick="balwitcrdr()" type="button" class="btn btn-info"
style="width:160px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Gen & Show <br>Balancing <br>With CR/DR</button>&nbsp; &nbsp;
</td>
</tr><tr>
<td></td>
<td>
<button type="button" onclick="balwitengnam()" class="btn btn-info" >Balancing<br>  With Eng Name</button> <br>
<br></td>
<td>&nbsp; </td>
</tr>
<tr>
<td></td>
<td>
<button type="button"  onclick="balwitkannam()"class="btn btn-info" style="width:163px">Balancing<br>  With Kan Name</button>
<br><br></td><td>&nbsp; </td></tr></table>
</td>
</tr>
<tr style="border-bottom:1px solid #000;">
<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br>
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp;
<button onclick="cloacclis()" type="button" class="btn btn-info">Closed Account List</button><br>
</center><br></td>
</tr>
</table>
</div>
    </div>
	
	<div id="tabs-text" style="background-color:#C0C0C0;">
		<div id="accordion-text">
			<table  style="width:100%;align:left;">
				<tr style="border-top:1px solid #000;background-color:#E0E0E0">
					<td style="border-left:1px solid #000;">
						&nbsp; &nbsp; Customer List<br>
						&nbsp; &nbsp; 
						<select name="cusnameng" id="cusnameng" required  onmouseover="displayname(this.value)" onfocusout="printaccno(this.value)" 
						style="height:30;width:380">
						<?php
							$sql12="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
							$result12=mysqli_query($con,$sql12);
							$row=mysqli_num_rows($result12);
							if($result12)
							{
								echo'<option></option>';
								if ($row>0)
							{
									while($res12=mysqli_fetch_array($result12))
									{
										echo'<option>'.$res12[0].'</option>';
									}
									echo'</select>';
							}
							}
						?>
						&nbsp; &nbsp; &nbsp;
						</select>
					</td>

					<td style="border-right:1px solid #000;">
						<font color="red">*</font>Deposit Number<br>
						<select name="accnum" id="accnum" style="height:30;width:170" onfocusout="printcusnam(this.value)" />
						<option value=0></option>
						</select>
					</td>
				</tr>

				<tr style="background-color:#E0E0E0">
					<td style="border-left:1px solid #000;"><br>
						&nbsp; &nbsp; &nbsp; <!--- <font color="red">*</font>Eng Name<br>
						&nbsp; &nbsp; &nbsp; <input type="text" name="cusnameng" autocomplete="off" size="15">--->
					</td>

					<td style="border-right:1px solid #000;"><br>
						<font color="red">*</font>Kan Name<br>
						<input type="text" name="cusnamkan" autocomplete="off" size="15"/>
					</td>
				</tr>

				<tr style="border-bottom:1px solid #000;background-color:#E0E0E0">
					<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br><center>
						<button type="button" onclick="printpasboo()" class="btn btn-info">Print Passbook</button>
						<br><br>
					</td>
				</tr>

				<tr style="background-color:#E0E0E0">
					<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br><center>
						<button type="button" onclick="printallpasboo()" class="btn btn-info">All Account Passbook Print</button>
						<br><br>
					</td>
				</tr>

			</table>
		</div>
	</div>
</td>
	<td>&nbsp; </td>
	<td>
	<br>	
<button type="button" class="btn btn-info"  style="width:140px;height:40px;font-size:18px" onclick="
								
	var select2 = document.getElementById('accnum');
	select2.options.length=0
	select2.options[select2.options.length] = new Option('',0);
	document.getElementById('form').reset();
	/*  var select2 = document.getElementById('numnam');
	select2.options.length=0; */
	sbtra=0;
	cusnameng=0;
	cusnamkan=0;
	sbkan=0;
	tralis=0;  //Tran Bal List wrt SB num
	sbkan1=0;  //Sb Kannada Name">
	<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button><br><br>
	<a href="empty.php" class="btn btn-info btn-lg" style="width:140px;height:40px;font-size:18px" >
	<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>	
</td>
</tr>
	</table>
</tr>
</table>

<br>
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table">
</table>

</form>
</div>
</div>
</div>
</center>
</body>
</html>

