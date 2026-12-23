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
<script src="place.txt"></script>
<script>
	var dat1;
	var dat2;
	window.onload = function(e) {
		window.history.forward(0);
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		document.form.stadat.focus();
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

	function checkdate() {
		var stadat = new Date(document.form.stadat.value);
		var enddat = new Date(document.form.enddat.value);
		if(enddat < stadat) {
			alert("End Date Should Be Greater Than Star Date");
			document.form.enddat.value = document.form.stadat.value;
		}
	}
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
	var tertra;
	var cusnameng;
	var cusnamkan;
	var terkan;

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
			xmlhttp.open("GET", "terminfofetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&deptyp=" + deptyp + "&selque1=" + selque1 + "&selque2=" + selque2 + "&sort=" + sort, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					document.getElementById("loaimg").src = "";
					var data = xmlhttp.responseText.split("||");
					if(xmlhttp.responseText == "incorrect") alert("No Tranasaction");
					else if(xmlhttp.responseText == 0) alert("No Records");
					else {
						alert("generated successfully");
						// alert(xmlhttp.responseText);
						tertra = JSON.parse(data[0]);
						cusnameng = JSON.parse(data[1]);
						cusnamkan = JSON.parse(data[2]);
						terkan = data[3];
						/* alert(data[0]);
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

	function cretabletitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Cash Date";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Int Date";
		var tit5 = row.insertCell(3);
		tit5.innerHTML = "<b>Acc No";
		var tit6 = row.insertCell(4);
		tit6.innerHTML = "<b>Cer No";
		var tit7 = row.insertCell(5);
		tit7.innerHTML = "<b>Customer Name";
		var tit8 = row.insertCell(6);
		tit8.innerHTML = "<b>Tra By";
		var tit9 = row.insertCell(7);
		tit9.innerHTML = "<b>Check No";
		var tit10 = row.insertCell(8);
		tit10.innerHTML = "<b>Dep Amo";
		var tit11 = row.insertCell(9);
		tit11.innerHTML = "<b>Int%";
		var tit12 = row.insertCell(10);
		tit12.innerHTML = "<b>Narration";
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
			for(var i = 0; i < tertra.length; i++) {
				var cashdate = new Date(tertra[i][34]);
				var stadat = new Date(document.form.stadat.value);
				var enddat = new Date(document.form.enddat.value);
				if(cashdate >= stadat && cashdate <= enddat) {
					var row = table.insertRow(rowcount + (cnt1 - 1));
					var cell1 = row.insertCell(0);
					cell1.innerHTML = cnt1;
					var cell2 = row.insertCell(1);
					cell2.innerHTML = tertra[i][0]; //cas date
					var cell3 = row.insertCell(2);
					cell3.innerHTML = tertra[i][1]; // interest Date
					var cell5 = row.insertCell(3);
					cell5.innerHTML = tertra[i][2]; //Account num
					var cell6 = row.insertCell(4);
					cell6.innerHTML = tertra[i][3]; //cernum
					var cell7 = row.insertCell(5);
					cell7.innerHTML = cusnameng[i]; //cus nam eng
					var cell8 = row.insertCell(6);
					var traby = 0;
					if(tertra[i][9] == 1) traby = "Cash";
					else if(tertra[i][9] == 2) traby = "Contra";
					else if(tertra[i][9] == 3) traby = "Transfer";
					cell8.innerHTML = traby; //Traby
					var cell9 = row.insertCell(7);
					cell9.innerHTML = tertra[i][29]; //check no
					var cell10 = row.insertCell(8);
					cell10.style.textAlign = "right";
					cell10.innerHTML = Number(tertra[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Dep amo
					cretot = cretot + Number(tertra[i][12]);
					var cell11 = row.insertCell(9);
					cell11.innerHTML = tertra[i][14]; //Int%
					var cell12 = row.insertCell(10);
					cell12.innerHTML = tertra[i][27]; //Narration
					cnt1++;
				}
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 8);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total Deposit</b>';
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
			mywin.document.write('<center><font size="4"><b>Term Deposit Credit Details</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
			mywin.document.write('<b>Branch Name: ' + branam + '<br>');
			mywin.document.write('<b>Term Deposit Name: ' + deptyp + '<br>');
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
			//Clearing the Table Values
			empty();
			cretabletitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var cretot = 0;
			for(var i = 0; i < tertra.length; i++) {
				var cashdate = new Date(tertra[i][34]);
				var stadat = new Date(document.form.stadat.value);
				var enddat = new Date(document.form.enddat.value);
				if(cashdate >= stadat && cashdate <= enddat) {
					var row = table.insertRow(rowcount + (cnt1 - 1));
					var cell1 = row.insertCell(0);
					cell1.innerHTML = cnt1;
					var cell2 = row.insertCell(1);
					cell2.innerHTML = tertra[i][0]; //cas date
					var cell3 = row.insertCell(2);
					cell3.innerHTML = tertra[i][1]; // interest Date
					var cell5 = row.insertCell(3);
					cell5.innerHTML = tertra[i][2]; //Account num
					var cell6 = row.insertCell(4);
					cell6.innerHTML = tertra[i][3]; //cernum
					var cell7 = row.insertCell(5);
					cell7.innerHTML = cusnamkan[i]; //cus nam kan
					var cell8 = row.insertCell(6);
					var traby = 0;
					if(tertra[i][9] == 1) traby = "ಕ್ಯಾಶ್";
					else if(tertra[i][9] == 2) traby = "ಕಾಂಟ್ರಾ";
					else if(tertra[i][9] == 3) traby = "ಟ್ರಾನ್ಸಪರ";
					cell8.innerHTML = traby; //Traby
					var cell9 = row.insertCell(7);
					cell9.innerHTML = tertra[i][29]; //check no
					var cell10 = row.insertCell(8);
					cell10.style.textAlign = "right";
					cell10.innerHTML = Number(tertra[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Dep amo
					cretot = cretot + Number(tertra[i][12]);
					var cell11 = row.insertCell(9);
					cell11.innerHTML = tertra[i][14]; //Int%
					var cell12 = row.insertCell(10);
					cell12.innerHTML = tertra[i][27]; //Narration
					cnt1++;
				}
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 8);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total Deposit</b>';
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
			mywin.document.write('<center><font size="4"><b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್  ಜಮಾ ಮಾಹಿತಿ</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
			mywin.document.write('<b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್ ಹೆಸರು: ' + terkan + '<br>');
			mywin.document.write('<b>ಇಲ್ಲಿಂದ್: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			//Clearing the Table Values
			empty();
			/* mywin.print();
			mywin.close(); */
		}
	}

	function debtabletitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Cash Date";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Withdraw Date";
		var tit5 = row.insertCell(3);
		tit5.innerHTML = "<b>Acc No";
		var tit6 = row.insertCell(4);
		tit6.innerHTML = "<b>Cer No";
		var tit7 = row.insertCell(5);
		tit7.innerHTML = "<b>Customer Name";
		var tit8 = row.insertCell(6);
		tit8.innerHTML = "<b>With Tra By";
		var tit9 = row.insertCell(7);
		tit9.innerHTML = "<b>Check No";
		var tit10 = row.insertCell(8);
		tit10.innerHTML = "<b>Withdraw Amo";
		var tit11 = row.insertCell(9);
		tit11.innerHTML = "<b>With Int%";
		var tit12 = row.insertCell(10);
		tit12.innerHTML = "<b>Narration";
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
			//Clearing the Table Values
			empty();
			debtabletitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var debtot = 0;
			for(var i = 0; i < tertra.length; i++) {
				var withdate = new Date(tertra[i][35]);
				var stadat = new Date(document.form.stadat.value);
				var enddat = new Date(document.form.enddat.value);
				if(Number(tertra[i][19]) > 0 && withdate >= stadat && withdate <= enddat) //withdrawalamo=0 means Credit
				{
					var row = table.insertRow(rowcount + (cnt1 - 1));
					var cell1 = row.insertCell(0);
					cell1.innerHTML = cnt1;
					var cell2 = row.insertCell(1);
					cell2.innerHTML = tertra[i][0]; //cas date
					var cell3 = row.insertCell(2);
					cell3.innerHTML = tertra[i][18]; // Withdraw Date
					var cell5 = row.insertCell(3);
					cell5.innerHTML = tertra[i][2]; //Account num
					var cell6 = row.insertCell(4);
					cell6.innerHTML = tertra[i][3]; //cernum
					var cell7 = row.insertCell(5);
					cell7.innerHTML = cusnameng[i]; //cus nam eng
					var cell8 = row.insertCell(6);
					var traby = 0;
					if(tertra[i][20] == 1) traby = "Cash";
					else if(tertra[i][20] == 2) traby = "Contra";
					else if(tertra[i][20] == 3) traby = "Transfer";
					cell8.innerHTML = traby; //Traby
					var cell9 = row.insertCell(7);
					cell9.innerHTML = tertra[i][30]; //check no
					var cell10 = row.insertCell(8);
					cell10.style.textAlign = 'right';
					cell10.innerHTML = Number(tertra[i][19]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //wit amo
					debtot = debtot + Number(tertra[i][19]);
					var cell11 = row.insertCell(9);
					cell11.innerHTML = tertra[i][21]; // wit Int%
					var cell12 = row.insertCell(10);
					cell12.innerHTML = tertra[i][27]; //Narration
					cnt1++;
				}
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 8);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total Withdraw</b>';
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
			mywin.document.write('<center><font size="4"><b>Term Deposit Debit Details </font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
			mywin.document.write('<b>Branch Name: ' + branam + '<br>');
			mywin.document.write('<b>Term Deposit Name: ' + deptyp + '<br>');
			mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			//Clearing the Table Values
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
			//Clearing the Table Values
			empty();
			debtabletitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var debtot = 0;
			for(var i = 0; i < tertra.length; i++) {
				var withdate = new Date(tertra[i][35]);
				var stadat = new Date(document.form.stadat.value);
				var enddat = new Date(document.form.enddat.value);
				if(Number(tertra[i][19]) > 0 && withdate >= stadat && withdate <= enddat) //withdrawalamo=0 means Credit
				{
					var row = table.insertRow(rowcount + (cnt1 - 1));
					var cell1 = row.insertCell(0);
					cell1.innerHTML = cnt1;
					var cell2 = row.insertCell(1);
					cell2.innerHTML = tertra[i][0]; //cas date
					var cell3 = row.insertCell(2);
					cell3.innerHTML = tertra[i][18]; // Withdraw Date
					var cell5 = row.insertCell(3);
					cell5.innerHTML = tertra[i][2]; //Account num
					var cell6 = row.insertCell(4);
					cell6.innerHTML = tertra[i][3]; //cernum
					var cell7 = row.insertCell(5);
					cell7.innerHTML = cusnamkan[i]; //cus nam eng
					var cell8 = row.insertCell(6);
					var traby = 0;
					if(tertra[i][20] == 1) traby = "ಕ್ಯಾಶ್";
					else if(tertra[i][9] == 2) traby = "ಕಾಂಟ್ರಾ";
					else if(tertra[i][9] == 3) traby = "ಟ್ರಾನ್ಸಪರ";
					cell8.innerHTML = traby; //Traby
					var cell9 = row.insertCell(7);
					cell9.innerHTML = tertra[i][29]; //check no
					var cell10 = row.insertCell(8);
					cell10.style.textAlign = 'right';
					cell10.innerHTML = Number(tertra[i][19]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //wit amo
					debtot = debtot + Number(tertra[i][19]);
					var cell11 = row.insertCell(9);
					cell11.innerHTML = tertra[i][21]; // wit Int%
					var cell12 = row.insertCell(10);
					cell12.innerHTML = tertra[i][27]; //Narration
					cnt1++;
				}
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 8);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total Withdraw</b>';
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
			mywin.document.write('<center><font size="4"><b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್   ಖರ್ಚಿನ ಮಾಹಿತಿ</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
			mywin.document.write('<b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್ ಹೆಸರು: ' + terkan + '<br>');
			mywin.document.write('<b>ಇಲ್ಲಿಂದ್: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			//Clearing the Table Values
			empty();
			/* mywin.print();
			mywin.close(); */
		}
	}

	function debcretitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Cash Date";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>With Date";
		var tit5 = row.insertCell(3);
		tit5.innerHTML = "<b>Acc No";
		var tit6 = row.insertCell(4);
		tit6.innerHTML = "<b>Cer No";
		var tit7 = row.insertCell(5);
		tit7.innerHTML = "<b>Customer Name";
		var tit8 = row.insertCell(6);
		tit8.innerHTML = "<b>Check No";
		var tit9 = row.insertCell(7);
		tit9.innerHTML = "<b>Dep Amo";
		var tit10 = row.insertCell(8);
		tit10.innerHTML = "<b>Int%";
		var tit11 = row.insertCell(9);
		tit11.innerHTML = "<b>Withdraw Amo";
		var tit12 = row.insertCell(10);
		tit12.innerHTML = "<b>Withdraw Int%";
		var tit13 = row.insertCell(11);
		tit13.innerHTML = "<b>Narration";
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
			//Clearing the Table Values
			empty();
			debcretitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var cretot = 0;
			var debtot = 0;
			for(var i = 0; i < tertra.length; i++) {
				var cashdate = new Date(tertra[i][34]);
				var withdate = new Date(tertra[i][35]);
				var stadat = new Date(document.form.stadat.value);
				var enddat = new Date(document.form.enddat.value);
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = tertra[i][0]; //cas date
				var cell3 = row.insertCell(2);
				var witdat = tertra[i][18];
				var fixdat = "01 Jan 1986";
				if(witdat == fixdat) witdat = "-";
				cell3.innerHTML = witdat; // Withdraw Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = tertra[i][2]; //Account num
				var cell6 = row.insertCell(4);
				cell6.innerHTML = tertra[i][3]; //cernum
				var cell7 = row.insertCell(5);
				cell7.innerHTML = cusnameng[i]; //cus nam eng
				var cell8 = row.insertCell(6);
				cell8.innerHTML = tertra[i][29]; //check no
				var cell9 = row.insertCell(7);
				cell9.style.textAlign = 'right';
				if(cashdate >= stadat && cashdate <= enddat) {
					cell9.innerHTML = Number(tertra[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Dep Amo
					cretot = cretot + Number(tertra[i][12]);
				} else cell9.innerHTML = 0;
				var cell10 = row.insertCell(8);
				cell10.innerHTML = tertra[i][14]; //Dep int%
				var cell11 = row.insertCell(9);
				cell11.style.textAlign = 'right';
				if(withdate >= stadat && withdate <= enddat) {
					cell11.innerHTML = Number(tertra[i][19]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //wit amo 
					debtot = debtot + Number(tertra[i][19]);
				} else cell11.innerHTML = 0;
				var cell12 = row.insertCell(10);
				cell12.innerHTML = tertra[i][21]; //wit Int% 
				var cell13 = row.insertCell(11);
				cell13.innerHTML = tertra[i][27]; //Narration
				cnt1++;
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 7);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total</b>';
			var tit1 = row.insertCell(1);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + cretot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			var tit1 = row.insertCell(3);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(4);
			var tit1 = row.insertCell(5);
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>Term  Deposit Debit/Credit Details </font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
			mywin.document.write('<b>Branch Name: ' + branam + '<br>');
			mywin.document.write('<b>Term Deposit Name: ' + deptyp + '<br>');
			mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			//Clearing the Table Values
			empty();
			/* mywin.print();
			mywin.close(); */
			//excel
			var html = text + "<br><center><font size='4'><b>Term Deposit Debit/Credit Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Term Deposit Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
			window.location = URL.createObjectURL(new Blob([html], {
				type: "application/vnd.ms-excel"
			}));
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
			//Clearing the Table Values
			empty();
			debcretitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var cretot = 0;
			var debtot = 0;
			for(var i = 0; i < tertra.length; i++) {
				var cashdate = new Date(tertra[i][34]);
				var withdate = new Date(tertra[i][35]);
				var stadat = new Date(document.form.stadat.value);
				var enddat = new Date(document.form.enddat.value);
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = tertra[i][0]; //cas date
				var cell3 = row.insertCell(2);
				var witdat = tertra[i][18];
				var fixdat = "01 Jan 1986";
				if(witdat == fixdat) witdat = "-";
				cell3.innerHTML = witdat; // Withdraw Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = tertra[i][2]; //Account num
				var cell6 = row.insertCell(4);
				cell6.innerHTML = tertra[i][3]; //cernum
				var cell7 = row.insertCell(5);
				cell7.innerHTML = cusnamkan[i]; //cus nam eng
				var cell8 = row.insertCell(6);
				cell8.innerHTML = tertra[i][29]; //check no
				var cell9 = row.insertCell(7);
				cell9.style.textAlign = 'right';
				if(cashdate >= stadat && cashdate <= enddat) {
					cell9.innerHTML = Number(tertra[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Dep Amo
					cretot = cretot + Number(tertra[i][12]);
				} else cell9.innerHTML = 0;
				var cell10 = row.insertCell(8);
				cell10.innerHTML = tertra[i][14]; //Dep int%
				var cell11 = row.insertCell(9);
				cell11.style.textAlign = 'right';
				if(withdate >= stadat && withdate <= enddat) {
					cell11.innerHTML = Number(tertra[i][19]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //wit amo 
					debtot = debtot + Number(tertra[i][19]);
				} else cell11.innerHTML = 0;
				var cell12 = row.insertCell(10);
				cell12.innerHTML = tertra[i][21]; //wit Int% 
				var cell13 = row.insertCell(11);
				cell13.innerHTML = tertra[i][27]; //Narration 
				cretot = cretot + Number(tertra[i][12]);
				cnt1++;
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 7);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total</b>';
			var tit1 = row.insertCell(1);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + cretot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			var tit1 = row.insertCell(3);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(4);
			var tit1 = row.insertCell(5);
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text1); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್  ಜಮಾ & ಖರ್ಚಿನ ಮಾಹಿತಿ</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
			mywin.document.write('<b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್ ಹೆಸರು: ' + terkan + '<br>');
			mywin.document.write('<b>ಇಲ್ಲಿಂದ್: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			/* mywin.print();
			mywin.close(); */
			//excel
			var html = text1 + "<br><center><font size='4'><b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್  ಜಮಾ & ಖರ್ಚಿನ ಮಾಹಿತಿ</font></center><br>" + "<b>ಬ್ರಾಂಚ್ ಕೋಡ್: " + bracod + "<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: " + branamkan + "<br><b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್ ಹೆಸರು: " + terkan + "<br><b>ಇಲ್ಲಿಂದ್: " + dat1 + "  ಇಲ್ಲಿಯವರಗೆ:" + dat2 + "</b><br><br>" + table.outerHTML;
			window.location = URL.createObjectURL(new Blob([html], {
				type: "application/vnd.ms-excel"
			}));
			//Clearing the Table Values
			empty();
		}
	}
	//Generating Balance Sheet
	// Global Declaration
	var tralis1;
	var credit = 0;
	var terkan1;
	var cusnameng1;
	var cusnamkan1;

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
			xmlhttp.open("GET", "termbalrepfetch.php?bracod=" + bracod + "&deptyp=" + deptyp + "&depamolimfro=" + depamolimfro + "&depamolimto=" + depamolimto + "&stadat=" + stadat + "&enddat=" + enddat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					document.getElementById("loaimg").src = "";
					// alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					if(data[0] == "no transaction") alert("No Transaction");
					else if(data[0] == "no records") alert("No Records");
					else {
						alert("generated successfully");
						// alert(xmlhttp.responseText);
						tralis1 = JSON.parse(data[0]); //Tran Bal List wrt share num
						cusnameng1 = JSON.parse(data[1]);
						cusnamkan1 = JSON.parse(data[2]);
						terkan1 = data[3];
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	function witoutnamtitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Cash Date";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Int Date";
		var tit5 = row.insertCell(3);
		tit5.innerHTML = "<b>Acc No";
		var tit6 = row.insertCell(4);
		tit6.innerHTML = "<b>Cer No";
		var tit6 = row.insertCell(5);
		tit6.innerHTML = "<b>Customer ID";
		var tit8 = row.insertCell(6);
		tit8.innerHTML = "<b>Tra By";
		var tit9 = row.insertCell(7);
		tit9.innerHTML = "<b>Check No";
		var tit10 = row.insertCell(8);
		tit10.innerHTML = "<b>Dep Amo";
		var tit11 = row.insertCell(9);
		tit11.innerHTML = "<b>Int%";
		var tit12 = row.insertCell(10);
		tit12.innerHTML = "<b>Narration";
	}

	function balwitoutnam() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var depamolimto = Number(document.form.depamolimto.value);
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0 && deptyp != 0 && depamolimto) {
			//Clearing the Table Values
			empty();
			witoutnamtitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var bal = 0;
			for(var i = 0; i < tralis1.length; i++) {
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = tralis1[i][0]; //cas date
				var cell3 = row.insertCell(2);
				cell3.innerHTML = tralis1[i][1]; // interest Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = tralis1[i][2]; //Account num
				var cell6 = row.insertCell(4);
				cell6.innerHTML = tralis1[i][3]; //cernum
				var tit6 = row.insertCell(5);
				tit6.innerHTML = tralis1[i][4];
				var cell8 = row.insertCell(6);
				var traby = 0;
				if(tralis1[i][9] == 1) traby = "Cash";
				else if(tralis1[i][9] == 2) traby = "Contra";
				else if(tralis1[i][9] == 3) traby = "Transfer";
				cell8.innerHTML = traby; //Traby
				var cell9 = row.insertCell(7);
				cell9.innerHTML = tralis1[i][29]; //check no
				var cell10 = row.insertCell(8);
				cell10.style.textAlign = 'right';
				cell10.innerHTML = Number(tralis1[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Dep amo
				var cell11 = row.insertCell(9);
				cell11.innerHTML = Number(tralis1[i][11]) + Number(tralis1[i][14]) ; //Int%
				var cell12 = row.insertCell(10);
				cell12.innerHTML = tralis1[i][27]; //Narration
				bal = bal + Number(tralis1[i][12]);
				cnt1++;
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 8);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total Balance</b>';
			var tit1 = row.insertCell(1);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			var tit1 = row.insertCell(3);
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>Term Deposit Balaning Without Name Details</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
			mywin.document.write('<b>Branch Name: ' + branam + '<br>');
			mywin.document.write('<b>Term Deposit Name: ' + deptyp + '<br>');
			mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			/* mywin.print();
			mywin.close(); */
			//excel
			var html = text + "<br><center><font size='4'><b>Term Deposit Balancing Without Name Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Term Deposit Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
			window.location = URL.createObjectURL(new Blob([html], {
				type: "application/vnd.ms-excel"
			}));
			//Clearing the Table Values
			empty();
		}
	}

	function cretabletitle1() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Cash Date";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Int Date";
		var tit5 = row.insertCell(3);
		tit5.innerHTML = "<b>Acc No";
		var tit6 = row.insertCell(4);
		tit6.innerHTML = "<b>Cer No";
		var tit7 = row.insertCell(5);
		tit7.innerHTML = "<b>Customer Name";
		var tit7 = row.insertCell(6);
		tit7.innerHTML = "<b>Customer ID";
		var tit8 = row.insertCell(7);
		tit8.innerHTML = "<b>Tra By";
		var tit9 = row.insertCell(8);
		tit9.innerHTML = "<b>Check No";
		var tit10 = row.insertCell(9);
		tit10.innerHTML = "<b>Dep Amo";
		var tit11 = row.insertCell(10);
		tit11.innerHTML = "<b>Int%";
		var tit5 = row.insertCell(11);
		tit5.innerHTML = "<b>Nominee Name";
		var tit5 = row.insertCell(12);
		tit5.innerHTML = "<b>Relation with Nominee";
		var tit12 = row.insertCell(13);
		tit12.innerHTML = "<b>Narration";
		var tit5 = row.insertCell(14);
		tit5.innerHTML = "<b>Place";
		var tit5 = row.insertCell(15);
		tit5.innerHTML = "<b>Occupation";
		var tit5 = row.insertCell(16);
		tit5.innerHTML = "<b>Caste";
		var tit5 = row.insertCell(17);
		tit5.innerHTML = "<b>Priority";
		var tit5 = row.insertCell(18);
		tit5.innerHTML = "<b>Gender";
		var tit5 = row.insertCell(19);
		tit5.innerHTML = "<b>Mobile No";
		var tit5 = row.insertCell(20);
		tit5.innerHTML = "<b>Aadhar Card No";
		var tit5 = row.insertCell(21);
		tit5.innerHTML = "<b>Address";
		var tit5 = row.insertCell(22);
		tit5.innerHTML = "<b>DCC Bank Acc.No";
		var tit5 = row.insertCell(23);
		tit5.innerHTML = "<b>Qualification";
		var tit5 = row.insertCell(24);
		tit5.innerHTML = "<b>Pan Card.No";
		var tit5 = row.insertCell(25);
		tit5.innerHTML = "<b>Voter Card.No";
		var tit5 = row.insertCell(26);
		tit5.innerHTML = "<b>Ration Card.No";
		var tit5 = row.insertCell(27);
		tit5.innerHTML = "<b>Income Cer.No";
		var tit5 = row.insertCell(28);
		tit5.innerHTML = "<b>Income Cer.Date";
		var tit5 = row.insertCell(29);
		tit5.innerHTML = "<b>Nominee Name";
		var tit5 = row.insertCell(30);
		tit5.innerHTML = "<b>Relation with Customer";
	}

	function balwitengnam() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var depamolimto = Number(document.form.depamolimto.value);
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0 && deptyp != 0 && depamolimto) {
			//Clearing the Table Values
			empty();
			cretabletitle1(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var bal = 0;
			for(var i = 0; i < tralis1.length; i++) {
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = tralis1[i][0]; //cas date
				var cell3 = row.insertCell(2);
				cell3.innerHTML = tralis1[i][1]; // interest Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = tralis1[i][2]; //Account num
				var cell6 = row.insertCell(4);
				cell6.innerHTML = tralis1[i][3]; //cernum
				var cell7 = row.insertCell(5);
				cell7.innerHTML = cusnameng1[i]; //cus nam eng
				var cell6 = row.insertCell(6);
				cell6.innerHTML = tralis1[i][4]; //CUSID	
				var cell8 = row.insertCell(7);
				var traby = 0;
				if(tralis1[i][9] == 1) traby = "Cash";
				else if(tralis1[i][9] == 2) traby = "Contra";
				else if(tralis1[i][9] == 3) traby = "Transfer";
				cell8.innerHTML = traby; //Traby
				var cell9 = row.insertCell(8);
				cell9.innerHTML = tralis1[i][29]; //check no
				var cell10 = row.insertCell(9);
				cell10.style.textAlign = 'right';
				cell10.innerHTML = Number(tralis1[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Dep amo
				var cell11 = row.insertCell(10);
				cell11.innerHTML = Number(tralis1[i][11]) + Number(tralis1[i][14]) ; //Int%
				var cell11 = row.insertCell(11);
				cell11.innerHTML = tralis1[i][7]; //nominee
				var cell11 = row.insertCell(12);
				cell11.innerHTML = tralis1[i][8]; //rel with nominee
				var cell12 = row.insertCell(13);
				cell12.innerHTML = tralis1[i][27]; //Narration
				var cell12 = row.insertCell(14);
				cell12.innerHTML = tralis1[i][35]; //place
				var cell12 = row.insertCell(15);
				cell12.innerHTML = tralis1[i][36]; //occ
				var cell12 = row.insertCell(16);
				cell12.innerHTML = tralis1[i][37]; //cas
				var cell12 = row.insertCell(17);
				cell12.innerHTML = tralis1[i][38]; //pri
				var cell12 = row.insertCell(18);
				if(tralis1[i][39] == 1) cell12.innerHTML = "Male"; //gen
				else cell12.innerHTML = "Female"; //gen
				var cell12 = row.insertCell(19);
				cell12.innerHTML = tralis1[i][40]; //mob.no
				var cell12 = row.insertCell(20);
				cell12.innerHTML = tralis1[i][41]; //ad car.no
				var cell12 = row.insertCell(21);
				cell12.innerHTML = tralis1[i][42] + "," + tralis1[i][43] + "," + tralis1[i][44]; //Address
				var cell12 = row.insertCell(22);
				cell12.innerHTML = tralis1[i][52]; //dcc acc.no
				var cell12 = row.insertCell(23);
				cell12.innerHTML = tralis1[i][53]; //Qualification
				var cell12 = row.insertCell(24);
				cell12.innerHTML = tralis1[i][54]; //pancar.no
				var cell12 = row.insertCell(25);
				cell12.innerHTML = tralis1[i][55]; //vot.car.no
				var cell12 = row.insertCell(26);
				cell12.innerHTML = tralis1[i][56]; //rat car.no
				var cell12 = row.insertCell(27);
				cell12.innerHTML = tralis1[i][57]; //inc cer no
				var cell12 = row.insertCell(28);
				cell12.innerHTML = tralis1[i][58]; //inc cer dat
				var cell12 = row.insertCell(29);
				cell12.innerHTML = tralis1[i][60]; //Nominee Name
				var cell12 = row.insertCell(30);
				cell12.innerHTML = tralis1[i][61]; //Relation With Customer
				bal = bal + Number(tralis1[i][12]);
				cnt1++;
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 9);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total Balance</b>';
			var tit1 = row.insertCell(1);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			var tit1 = row.insertCell(3);
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>Term Deposit Balancing With Name Details</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
			mywin.document.write('<b>Branch Name: ' + branam + '<br>');
			mywin.document.write('<b>Term Deposit Name: ' + deptyp + '<br>');
			mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			/* mywin.print();
			mywin.close(); */
			//excel
			var html = text + "<br><center><font size='4'><b>Term Deposit Balancing With Name Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Term Deposit Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
			window.location = URL.createObjectURL(new Blob([html], {
				type: "application/vnd.ms-excel"
			}));
			//Clearing the Table Values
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
		if(xmlhttp && bracod != 0 && deptyp != 0 && depamolimto) {
			//Clearing the Table Values
			empty();
			cretabletitle1(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var bal = 0;
			for(var i = 0; i < tralis1.length; i++) {
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = tralis1[i][0]; //cas date
				var cell3 = row.insertCell(2);
				cell3.innerHTML = tralis1[i][1]; // interest Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = tralis1[i][2]; //Account num
				var cell6 = row.insertCell(4);
				cell6.innerHTML = tralis1[i][3]; //cernum
				var cell7 = row.insertCell(5);
				cell7.innerHTML = cusnamkan1[i]; //cus nam eng
				var cell6 = row.insertCell(6);
				cell6.innerHTML = tralis1[i][4]; //CUS ID
				var cell8 = row.insertCell(7);
				var traby = 0;
				if(tralis1[i][9] == 1) traby = "ಕ್ಯಾಶ್";
				else if(tralis1[i][9] == 2) traby = "ಕಾಂಟ್ರಾ";
				else if(tralis1[i][9] == 3) traby = "ಟ್ರಾನ್ಸಪರ";
				cell8.innerHTML = traby; //Traby
				var cell9 = row.insertCell(8);
				cell9.innerHTML = tralis1[i][29]; //check no
				var cell10 = row.insertCell(9);
				cell10.style.textAlign = "right";
				cell10.innerHTML = Number(tralis1[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Dep amo
				var cell11 = row.insertCell(10);
				cell11.innerHTML = Number(tralis1[i][11]) + Number(tralis1[i][14]) ; //Int%
				var cell11 = row.insertCell(11);
				cell11.innerHTML = tralis1[i][7]; //nominee
				var cell11 = row.insertCell(12);
				cell11.innerHTML = tralis1[i][8]; //rel with nominee
				var cell12 = row.insertCell(13);
				cell12.innerHTML = tralis1[i][27]; //Narration
				var cell12 = row.insertCell(14);
				cell12.innerHTML = tralis1[i][48]; //place
				var cell12 = row.insertCell(15);
				cell12.innerHTML = tralis1[i][51]; //occ
				var cell12 = row.insertCell(16);
				cell12.innerHTML = tralis1[i][49]; //cas
				var cell12 = row.insertCell(17);
				cell12.innerHTML = tralis1[i][50]; //pri
				var cell12 = row.insertCell(18);
				if(tralis1[i][39] == 1) var gen = "ಗಂಡು";
				else var gen = "ಹೆಣ್ಣು";
				var cell12 = row.insertCell(19);
				cell12.innerHTML = tralis1[i][40]; //mob.no
				var cell12 = row.insertCell(20);
				cell12.innerHTML = tralis1[i][41]; //ad car.no
				var cell12 = row.insertCell(21);
				cell12.innerHTML = tralis1[i][45] + "," + tralis1[i][46] + "," + tralis1[i][47]; //Address
				var cell12 = row.insertCell(22);
				cell12.innerHTML = tralis1[i][52]; //dcc acc.no
				var cell12 = row.insertCell(23);
				cell12.innerHTML = tralis1[i][59]; //Qualification
				var cell12 = row.insertCell(24);
				cell12.innerHTML = tralis1[i][54]; //pancar.no
				var cell12 = row.insertCell(25);
				cell12.innerHTML = tralis1[i][55]; //vot.car.no
				var cell12 = row.insertCell(26);
				cell12.innerHTML = tralis1[i][56]; //rat car.no
				var cell12 = row.insertCell(27);
				cell12.innerHTML = tralis1[i][57]; //inc cer no
				var cell12 = row.insertCell(28);
				cell12.innerHTML = tralis1[i][58]; //inc cer dat
				var cell12 = row.insertCell(29);
				cell12.innerHTML = tralis1[i][60]; //Nominee Name
				var cell12 = row.insertCell(30);
				cell12.innerHTML = tralis1[i][61]; //Relation with customer
				bal = bal + Number(tralis1[i][12]);
				cnt1++;
			}
			//Adding Total
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			var tit1 = row.insertCell(0);
			tit1.setAttribute('colspan', 9);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = '<b>Total Balance</b>';
			var tit1 = row.insertCell(1);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			var tit1 = row.insertCell(3);
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text1); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್  ಬಾಕಿ ಮಾಹಿತಿ</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
			mywin.document.write('<b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್ ಹೆಸರು: ' + terkan1 + '<br>');
			mywin.document.write('<b>ಇಲ್ಲಿಯವರಗೆ: ' + dat1 + '</b><br><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			/* mywin.print();
			mywin.close(); */
			//excel
			var html = text1 + "<br><center><font size='4'><b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್ ಬಾಕಿ ಮಾಹಿತಿ</font></center><br>" + "<b>ಬ್ರಾಂಚ್ ಕೋಡ್: " + bracod + "<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: " + branamkan + "<br><b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್ ಹೆಸರು: " + terkan1 + "<br><b>ಇಲ್ಲಿಯವರಗೆ:" + dat1 + "</b><br><br>" + table.outerHTML;
			window.location = URL.createObjectURL(new Blob([html], {
				type: "application/vnd.ms-excel"
			}));
			//Clearing the Table Values
			empty();
		}
	}
	
	//Generating Balance Sheet
	// Global Declaration
	var matlis;
	var terkan2;
	var cusnameng2;
	var cusnamkan2;
	var ad1;
	var ad2;
	var ad3;
	var kad1;
	var kad2;
	var kad3;

	function genmat() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		if(xmlhttp && bracod != 0 && deptyp != 0) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "termmatlisfetch.php?bracod=" + bracod + "&deptyp=" + deptyp + "&stadat=" + stadat + "&enddat=" + enddat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					document.getElementById("loaimg").src = "";
					var data = xmlhttp.responseText.split("||");
					if(data[0] == "no transaction") alert("No Transaction");
					else if(data[0] == "no records") alert("No Records");
					else {
						alert("generated successfully");
						//alert(xmlhttp.responseText);
						matlis = JSON.parse(data[0]); //Maturity list
						cusnameng2 = JSON.parse(data[1]);
						cusnamkan2 = JSON.parse(data[2]);
						ad1 = JSON.parse(data[3]);
						ad2 = JSON.parse(data[4]);
						ad3 = JSON.parse(data[5]);
						kad1 = JSON.parse(data[6]);
						kad2 = JSON.parse(data[7]);
						kad3 = JSON.parse(data[8]);
						terkan2 = data[9];
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	function matlistitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Cash Date";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Maturity Date";
		var tit5 = row.insertCell(3);
		tit5.innerHTML = "<b>Acc No";
		var tit6 = row.insertCell(4);
		tit6.innerHTML = "<b>Cer No";
		var tit7 = row.insertCell(5);
		tit7.innerHTML = "<b>Customer Name";
		var tit8 = row.insertCell(6);
		tit8.innerHTML = "<b>Deposited Amo";
		var tit8 = row.insertCell(7);
		tit8.innerHTML = "<b>Interest Amo";
		var tit9 = row.insertCell(8);
		tit9.innerHTML = "<b>Maturity Amo";
	}

	function matliseng() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0) {
			//Clearing the Table Values
			empty();
			matlistitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var matamo = 0;
			var depamo = 0;
			var intamo = 0;
			for(var i = 0; i < matlis.length; i++) {
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = matlis[i][0]; //cas date
				var cell3 = row.insertCell(2);
				cell3.innerHTML = matlis[i][13]; // Mat Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = matlis[i][2]; //Account num
				var cell6 = row.insertCell(4);
				cell6.innerHTML = matlis[i][3]; //cernum
				var cell7 = row.insertCell(5);
				cell7.innerHTML = cusnameng2[i]; //cus nam eng
				var cell10 = row.insertCell(6);
				cell10.style.textAlign = 'right';
				cell10.innerHTML = Number(matlis[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Dep amo
				depamo = depamo + Number(matlis[i][12]);
				var cell10 = row.insertCell(7);
				cell10.style.textAlign = 'right';
				var intamt = Number(matlis[i][15]) - Number(matlis[i][12]); //Int amo
				cell10.innerHTML = intamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				intamo = intamo + Number(intamt);
				var cell11 = row.insertCell(8);
				cell11.style.textAlign = 'right';
				cell11.innerHTML = Number(matlis[i][15]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Mat Amo
				matamo = matamo + Number(matlis[i][15]);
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
			tit1.innerHTML = "<b>" + depamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + intamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(3);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + matamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>Maturity List Details</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
			mywin.document.write('<b>Branch Name: ' + branam + '<br>');
			mywin.document.write('<b>Term Deposit Name: ' + deptyp + '<br>');
			mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			//Clearing the Table Values
			empty();
			/* mywin.print();
			mywin.close(); */
		}
	}

	function matliskan() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0) {
			//Clearing the Table Values
			empty();
			var matamo = 0;
			var depamo = 0;
			var intamo = 0;
			matlistitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			for(var i = 0; i < matlis.length; i++) {
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = matlis[i][0]; //cas date
				var cell3 = row.insertCell(2);
				cell3.innerHTML = matlis[i][13]; // Mat Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = matlis[i][2]; //Account num
				var cell6 = row.insertCell(4);
				cell6.innerHTML = matlis[i][3]; //cernum
				var cell7 = row.insertCell(5);
				cell7.innerHTML = cusnamkan2[i]; //cus nam eng
				var cell10 = row.insertCell(6);
				cell10.style.textAlign = 'right';
				cell10.innerHTML = Number(matlis[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Dep amo
				depamo = depamo + Number(matlis[i][12]);
				var cell10 = row.insertCell(7);
				cell10.style.textAlign = 'right';
				var intamt = Number(matlis[i][15]) - Number(matlis[i][12]); //Int amo
				cell10.innerHTML = intamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				intamo = intamo + Number(intamt);
				var cell11 = row.insertCell(8);
				cell11.style.textAlign = 'right';
				cell11.innerHTML = Number(matlis[i][15]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Mat Amo
				matamo = matamo + Number(matlis[i][15]);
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
			tit1.innerHTML = "<b>" + depamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + intamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(3);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + matamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var mywin = window.open("");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			mywin.document.write(text1); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್  ಮ್ಯಾಚುರಿಟಿ  ಮಾಹಿತಿ</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
			mywin.document.write('<b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್ ಹೆಸರು: ' + terkan2 + '<br>');
			mywin.document.write('<b>ಇಲ್ಲಿಂದ್: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			//Clearing the Table Values
			empty();
			/*  mywin.print();
			mywin.close(); */
		}
	}

	function matnoteng() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0) {
			var mywin = window.open("");
			for(i = 0; i < matlis.length; i++) {
				////////////DATE////////////////////////////////
				var matdat = matlis[i][13];
				mywin.document.write('<br><br><br>');
				mywin.document.write(text); //Header File
				mywin.document.write('<hr>');
				mywin.document.write('<center><h1>Notice</h1></center>');
				mywin.document.write('<hr>');
				mywin.document.write('<h4>To,<br>' + ad1[i] + '<br>' + ad2[i] + '<br>' + ad3[i] + '<br><br>');
				mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Subject: Receive Matured Term Deposit.<br><br>');
				mywin.document.write('Dear Mr/Ms.' + cusnameng2[i], '<br><br>');
				mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;');
				mywin.document.write('This Letter is to inform you that your Term Deposite with amount ' + Number(matlis[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' has been <br><br>Matured on ' + matdat + ' and your maturity amount is ' + Number(matlis[i][15]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + '. Please collect your amount.<br><br><br>');
				mywin.document.write('<h3 align="right">Authorised Signature</h3><br>');
				mywin.document.write('<h3 >Date: ' + new Date().toISOString().split('T')[0]);
				mywin.document.write('<br>Place:' + place + '</h3>');
				mywin.document.write('<br><br><br><br><br><br><br><br>' + '<br><br><br><br><br><br><br><br>' + '<br><br><br>');
			}
			/* mywin.print();
			mywin.close(); */
		}
	}

	function matnotkan() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0) {
			var mywin = window.open("");
			for(i = 0; i < matlis.length; i++) {
				////////////DATE////////////////////////////////
				var matdat = matlis[i][13];
				mywin.document.write('<br><br><br>');
				mywin.document.write(text1); //Header File
				mywin.document.write('<hr>');
				mywin.document.write('<center><h1>ಸೂಚನೆ</h1></center>');
				mywin.document.write('<hr>');
				mywin.document.write('<h4>ಗೆ,<br>' + kad1[i] + '<br>' + kad2[i] + '<br>' + kad3[i] + '<br><br>');
				mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; ವಿಷಯ:  Receive Matured Term Deposit.<br><br>');
				mywin.document.write('Dear Mr/Ms.' + cusnameng2[i], '<br><br>');
				mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;');
				mywin.document.write('This Letter is to inform you that your Term Deposite with amount ' + Number(matlis[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' has been <br><br>Matured on ' + matdat + ' and your maturity amount is ' + Number(matlis[i][15]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + '. Please collect your amount.<br><br><br>');
				mywin.document.write('<h3 align="right">Authorised Signature</h3><br>');
				mywin.document.write('<h3 >Date: ' + new Date().toISOString().split('T')[0]);
				mywin.document.write('<br>Place:' + place + '</h3>');
				mywin.document.write('<br><br><br><br><br><br><br><br>' + '<br><br><br><br><br><br><br><br>' + '<br><br><br>');
			}
			/* mywin.print();
			mywin.close(); */
		}
	}

	function matliskanexc() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0) {
			//Clearing the Table Values
			empty();
			matlistitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var matamo = 0;
			var depamo = 0;
			var intamo = 0;
			for(var i = 0; i < matlis.length; i++) {
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = matlis[i][0]; //cas date
				var cell3 = row.insertCell(2);
				cell3.innerHTML = matlis[i][13]; // Mat Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = matlis[i][2]; //Account num
				var cell6 = row.insertCell(4);
				cell6.innerHTML = matlis[i][3]; //cernum
				var cell7 = row.insertCell(5);
				cell7.innerHTML = cusnamkan2[i]; //cus nam eng
				var cell10 = row.insertCell(6);
				cell10.style.textAlign = 'right';
				cell10.innerHTML = Number(matlis[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Dep amo
				depamo = depamo + Number(matlis[i][12]);
				var cell10 = row.insertCell(7);
				cell10.style.textAlign = 'right';
				var intamt = Number(matlis[i][15]) - Number(matlis[i][12]); //Int amo
				cell10.innerHTML = intamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				intamo = intamo + Number(intamt);
				var cell11 = row.insertCell(8);
				cell11.style.textAlign = 'right';
				cell11.innerHTML = Number(matlis[i][15]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Mat Amo
				matamo = matamo + Number(matlis[i][15]);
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
			tit1.innerHTML = "<b>" + depamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + intamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(3);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + matamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			var html = table.outerHTML;
			//excel
			var html = text1 + "<br><center><font size='4'><b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್  ಮ್ಯಾಚುರಿಟಿ ಮಾಹಿತಿ</font></center><br>" + "<b>ಬ್ರಾಂಚ್ ಕೋಡ್: " + bracod + "<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: " + branamkan + "<br><b>ಟರ್ಮ್ ಡಿಪೋಜಿಟ್ ಹೆಸರು: " + terkan2 + "<br><b>ಇಲ್ಲಿಂದ್: " + dat1 + "  ಇಲ್ಲಿಯವರಗೆ:" + dat2 + "</b><br><br>" + table.outerHTML;
			window.location = URL.createObjectURL(new Blob([html], {
				type: "application/vnd.ms-excel"
			}));
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			//Clearing the Table Values
			empty();
		}
	}

	function matlisengexc() {
		var bracod = document.form.bracod.value;
		var deptyp = document.form.deptyp.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(bracod != 0 && deptyp != 0) {
			//Clearing the Table Values
			empty();
			matlistitle(); //Including Table Title
			var table = document.getElementById("table");
			var rowcount = table.rows.length;
			var cnt1 = 1;
			var matamo = 0;
			var depamo = 0;
			var intamo = 0;
			for(var i = 0; i < matlis.length; i++) {
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = matlis[i][0]; //cas date
				var cell3 = row.insertCell(2);
				cell3.innerHTML = matlis[i][13]; // Mat Date
				var cell5 = row.insertCell(3);
				cell5.innerHTML = matlis[i][2]; //Account num
				var cell6 = row.insertCell(4);
				cell6.innerHTML = matlis[i][3]; //cernum
				var cell7 = row.insertCell(5);
				cell7.innerHTML = cusnameng2[i]; //cus nam eng
				var cell10 = row.insertCell(6);
				cell10.style.textAlign = 'right';
				cell10.innerHTML = Number(matlis[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Dep amo
				depamo = depamo + Number(matlis[i][12]);
				var cell10 = row.insertCell(7);
				cell10.style.textAlign = 'right';
				var intamt = Number(matlis[i][15]) - Number(matlis[i][12]); //Int amo
				cell10.innerHTML = intamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				intamo = intamo + Number(intamt);
				var cell11 = row.insertCell(8);
				cell11.style.textAlign = 'right';
				cell11.innerHTML = Number(matlis[i][15]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Mat Amo
				matamo = matamo + Number(matlis[i][15]);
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
			tit1.innerHTML = "<b>" + depamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(2);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + intamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var tit1 = row.insertCell(3);
			tit1.style.textAlign = 'right';
			tit1.innerHTML = "<b>" + matamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			var table = document.getElementById("table");
			table.style.visibility = "visible";
			var html = text + "<br><center><font size='4'><b>Term Deposit Maturity List Details </font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Term Deposit Name: " + deptyp + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
			window.location = URL.createObjectURL(new Blob([html], {
				type: "application/vnd.ms-excel"
			}));
			var table = document.getElementById("table");
			table.style.visibility = "hidden";
			//Clearing the Table Values
			empty();
		}
	}
	var select1;
	var select2;
	var cuskan = new Array();
	var cernum = new Array();

	function checkdeptyp(depnam) {
		//validation
		var bracod = document.form.bracod.value;
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		if(xmlhttp && bracod != 0 && depnam != 0) {
			xmlhttp.open("GET", "termcuslis.php?bracod=" + bracod + "&depnam=" + depnam + "&stadat=" + stadat + "&enddat=" + enddat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					if(xmlhttp.responseText) {
						var data = xmlhttp.responseText.split("||");
						//Displaying TD holders in select box
						select1 = document.getElementById("ternumnam");
						select1.options.length = 0;
						//Displaying Account No in datalist
						select2 = document.getElementById("accnum");
						select2.options.length = 0;
						select2.options[select2.options.length] = new Option("", 0);
						var j = 0;
						for(var i = 0; i < (data.length) - 2; i = i + 4) {
							//Select
							select1.options[select1.options.length] = new Option(data[i] + "->" + data[i + 2], data[i] + "->" + data[i + 2]);
							//Datalist1
							select2.options[select2.options.length] = new Option(data[i + 2], data[i + 2]);
							cernum[j] = data[i + 3];
							cuskan[j] = data[i + 1];
							j++;
						}
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	function printcusnam(terlis) {
		var datalist = Number(document.form.accnum.value);
		//Displaying Certificate No in datalist
		select3 = document.getElementById("cernum");
		select3.options.length = 0;
		select3.options[select3.options.length] = new Option("", 0);
		var t = 0;
		for(i = 0; i < select1.length; i++) {
			var select = select1.options[i].value;
			var spl = select.split("->");
			if(datalist == spl[1]) {
				document.form.cusnameng.value = spl[0];
				document.form.cusnamkan.value = cuskan[i];
				//Datalist2
				select3.options[select3.options.length] = new Option(cernum[i], cernum[i]);
				t = 1;
				break;
			}
		}
		if(t == 0 && terlis) {
			//alert("No Such Account No Exist");
			document.form.accnum.value = 0;
			document.form.cusnameng.value = "";
			document.form.cusnamkan.value = "";
			document.forn.accnum.focus();
		}
	}

	function printternumandnam(ternamnumlis) {
		if(ternamnumlis) {
			document.form.cernum.value = 0;
			var spl = ternamnumlis.split("->");
			document.form.accnum.value = spl[1];
			document.form.cusnameng.value = spl[0];
		}
	}

	function detailtitle() {
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		row.style.textAlign = "center";
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Cash Date";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Interest Date";
		var tit5 = row.insertCell(3);
		tit5.innerHTML = "<b>Acc No";
		var tit6 = row.insertCell(4);
		tit6.innerHTML = "<b>Cer No";
		var tit7 = row.insertCell(5);
		tit7.innerHTML = "<b>Customer ID";
		var tit8 = row.insertCell(6);
		tit8.innerHTML = "<b>Offer";
		var tit9 = row.insertCell(7);
		tit9.innerHTML = "<b>Off Int%";
		var tit10 = row.insertCell(8);
		tit10.innerHTML = "<b>Dep Amo";
		var tit11 = row.insertCell(9);
		tit11.innerHTML = "<b>Int%";
		var tit12 = row.insertCell(10);
		tit12.innerHTML = "<b>Mat Amo";
		var tit13 = row.insertCell(11);
		tit13.innerHTML = "<b>Mat Date";
		var tit14 = row.insertCell(12);
		tit14.innerHTML = "<b>Withdraw Amo";
		var tit15 = row.insertCell(13);
		tit15.innerHTML = "<b>Withdraw Date";
		var tit16 = row.insertCell(14);
		tit16.innerHTML = "<b>Check No";
		var tit17 = row.insertCell(15);
		tit17.innerHTML = "<b>Narration";
	}

	function accdet(reptyp) {
		var bracod = document.form.bracod.value;
		var depnam = document.form.deptyp.value;
		var accnum = document.form.accnum.value;
		var cernum = document.form.cernum.value;
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0 && cernum != 0 && depnam != 0 && accnum != 0) {
			if(reptyp == 1 || reptyp == 3) var mywin = window.open("");
			xmlhttp.open("GET", "termaccdet.php?bracod=" + bracod + "&depnam=" + depnam + "&accnum=" + accnum + "&cernum=" + cernum + "&stadat=" + stadat + "&enddat=" + enddat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText)
					if(xmlhttp.responseText == "no") {
						if(reptyp == 1) mywin.close();
						alert("No Account");
					} else {
						var data = xmlhttp.responseText.split("||");
						var accdet = JSON.parse(data[0]);
						if(reptyp == 1) {
							//Clearing the Table Values
							empty();
							detailtitle(); //Including Table Title
							var table = document.getElementById("table");
							var rowcount = table.rows.length;
							var cnt1 = 1;
							var row = table.insertRow(rowcount + (cnt1 - 1));
							row.style.textAlign = "right";
							var cell1 = row.insertCell(0);
							cell1.innerHTML = cnt1;
							var cell2 = row.insertCell(1);
							cell2.innerHTML = accdet[0]; //cas date
							var cell3 = row.insertCell(2);
							cell3.innerHTML = accdet[1]; // int Date
							var cell5 = row.insertCell(3);
							cell5.innerHTML = accdet[2]; //Account num
							var cell6 = row.insertCell(4);
							cell6.innerHTML = accdet[3]; //cernum
							var cell7 = row.insertCell(5);
							cell7.innerHTML = accdet[4]; //cus id
							var cell10 = row.insertCell(6);
							cell10.innerHTML = accdet[10]; //offer
							var cell11 = row.insertCell(7);
							cell11.innerHTML = accdet[11]; //off int%
							var cell12 = row.insertCell(8);
							cell12.innerHTML = Number(accdet[12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //dep amo
							var cell13 = row.insertCell(9);
							cell13.innerHTML = accdet[14]; //int%
							var cell14 = row.insertCell(10);
							cell14.innerHTML = Number(accdet[15]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //mat amo
							var cell15 = row.insertCell(11);
							cell15.innerHTML = accdet[13]; //mat dat
							var cell16 = row.insertCell(12);
							cell16.innerHTML = Number(accdet[19]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //wit amo
							var cell17 = row.insertCell(13);
							var witdat = accdet[18];
							var fixdat = "01 Jan 1986";
							if(witdat == fixdat) witdat = "-";
							cell17.innerHTML = witdat; // Withdraw Date
							var cell18 = row.insertCell(14);
							cell18.innerHTML = accdet[29]; //check no
							var cell19 = row.insertCell(15);
							cell19.innerHTML = accdet[27]; //narration
							var table = document.getElementById("table");
							table.style.visibility = "visible";
							mywin.document.write(text); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4"><b>Term Deposit Perticular Account Details</font></center><br>');
							mywin.document.write('<hr>');
							mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
							mywin.document.write('<b>Branch Name: ' + branam + '<br>');
							mywin.document.write('<b>Term Deposit Name: ' + depnam + '<br>');
							mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
							mywin.document.write('<center>' + table.outerHTML + '</center>');
							var table = document.getElementById("table");
							table.style.visibility = "hidden";
							/* mywin.print();
							mywin.close(); */
							//excel
							var html = text + "<br><center><font size='4'><b>Term Deposit Perticular Account Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Term Deposit Name: " + depnam + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
							window.location = URL.createObjectURL(new Blob([html], {
								type: "application/vnd.ms-excel"
							}));
							//Clearing the Table Values
							empty();
						} else if(reptyp == 2) {
							//var javaip=sessionStorage.getItem("javaip");
							window.open("http://" + data[5] + ":8887/Crystal_reports/TD_CERTIFICATE.rpt");
						} else if(reptyp == 3) {
							//var javaip=sessionStorage.getItem("javaip");
							//window.open("http://"+data[1]+":8887/Crystal_reports/TD_CERTIFICATE_KAN.rpt");	
							//alert("3423")
							var accdat = new Date(accdet[0]);
							var matdat = new Date(accdet[13]);
							var matdays = Math.round((matdat - accdat) / (1000 * 60 * 60 * 24));
							mywin.document.write('<table id="tdcer" cellpadding="3"><tr><td><b>ಖಾತೆ ಸಂಖ್ಯೆ : ' + accdet[2] + '</td><td><b> ಸರ್ಟಿಫಿಕೇಟ ಸಂಖ್ಯೆ : ' + accdet[3] + '</td></tr>');
							mywin.document.write('<tr><td colspan=2><br><b>ಶ್ರೀ/ಶ್ರೀಮತಿ : ' + data[1] + '</td></tr>');
							mywin.document.write('<tr><td ><br><b>ನೊಮಿನಿ : ' + accdet[7] + '</td><td style="vertical-align:top"><b><br>ಊರು : ' + data[2] + '</td></tr>');
							mywin.document.write('<tr><td style="vertical-align:top"><br><b>ಸ್ವಿಕರಿಸಿದ ರಕಂ : ' + Number(accdet[12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + '</td><td style="vertical-align:top"><b><br>ಅಕ್ಷರದಲ್ಲಿ ರೂ : ' + data[3] + '</td></tr>');
							mywin.document.write('<tr><td style="vertical-align:top"><br><b>ಮರುಪಾವತಿ ರಕಂ : ' + Number(accdet[15]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + '</td><td style="vertical-align:top"><b><br>ಅಕ್ಷರದಲ್ಲಿ ರೂ: ' + data[4] + '</td></tr>');
							mywin.document.write('<tr><td style="vertical-align:top"><br><b>ಹಣ ಸ್ವಿಕರಿಸಿದ ದಿನಾಂಕ : ' + accdet[0] + '</td><td style="vertical-align:top" colspan=2><br> <b>ಹಣ ಮರುಪಾವತಿಸುವ ದಿನಾಂಕ: ' + accdet[13] + '</td></tr>');
							mywin.document.write('<tr><td style="vertical-align:top"><b><br>ಬಡ್ಡಿ ದರ : ' + (Number(accdet[11]) + Number(accdet[14])) + ' %</td><td style="vertical-align:top"><b><br>ಒಟ್ಟು ದಿನಗಳು : ' + matdays + '</td></tr>');
							mywin.document.write('</table>');
							var vouta = mywin.document.getElementById("tdcer");
							vouta.style.fontSize = 12;
						}
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	function allaccdet() {
		var cernum = document.form.cernum.value;
		var bracod = document.form.bracod.value;
		var depnam = document.form.deptyp.value;
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0 && depnam != 0) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			var mywin = window.open("");
			xmlhttp.open("GET", "termallaccdet.php?bracod=" + bracod + "&depnam=" + depnam + "&stadat=" + stadat + "&enddat=" + enddat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					document.getElementById("loaimg").src = "";
					if(xmlhttp.responseText == "no") {
						mywin.close();
						alert("No Account");
					} else {
						var data = xmlhttp.responseText;
						var accdet = JSON.parse(data);
						//alert(accdet);
						//Clearing the Table Values
						empty();
						detailtitle(); //Including Table Title
						var table = document.getElementById("table");
						var rowcount = table.rows.length;
						var cnt1 = 1;
						var depamo = 0;
						var matamo = 0;
						var witamo = 0;
						for(var i = 0; i < accdet.length; i++) {
							var row = table.insertRow(rowcount + (cnt1 - 1));
							row.style.textAlign = "right";
							var cell1 = row.insertCell(0);
							cell1.innerHTML = cnt1;
							var cell2 = row.insertCell(1);
							cell2.innerHTML = accdet[i][0]; //cas date
							var cell3 = row.insertCell(2);
							cell3.innerHTML = accdet[i][1]; // int Date
							var cell5 = row.insertCell(3);
							cell5.innerHTML = accdet[i][2]; //Account num
							var cell6 = row.insertCell(4);
							cell6.innerHTML = accdet[i][3]; //cernum
							var cell7 = row.insertCell(5);
							cell7.innerHTML = accdet[i][4]; //cus id
							var cell10 = row.insertCell(6);
							cell10.innerHTML = accdet[i][10]; //offer
							var cell11 = row.insertCell(7);
							cell11.innerHTML = accdet[i][11]; //off int%
							var cell12 = row.insertCell(8);
							cell12.innerHTML = Number(accdet[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //dep amo
							depamo = depamo + Number(accdet[i][12]);
							var cell13 = row.insertCell(9);
							cell13.innerHTML = accdet[i][14]; //int%
							var cell14 = row.insertCell(10);
							cell14.innerHTML = Number(accdet[i][15]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //mat amo
							matamo = matamo + Number(accdet[i][15]);
							var cell15 = row.insertCell(11);
							cell15.innerHTML = accdet[i][13]; //mat dat
							var cell16 = row.insertCell(12);
							cell16.innerHTML = Number(accdet[i][19]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //wit amo
							witamo = witamo + Number(accdet[i][19]);
							var cell17 = row.insertCell(13);
							var witdat = accdet[i][18];
							var fixdat = "01 Jan 1986";
							if(witdat == fixdat) witdat = "-";
							cell17.innerHTML = witdat; // Withdraw Date
							var cell18 = row.insertCell(14);
							cell18.innerHTML = accdet[i][29]; //check no
							var cell19 = row.insertCell(15);
							cell19.innerHTML = accdet[i][27]; //narration
							cnt1++;
						}
						//Adding Total
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 8);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = '<b>Total</b>';
						var tit1 = row.insertCell(1);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = "<b>" + depamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(2);
						var tit1 = row.insertCell(3);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = "<b>" + matamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(4);
						var tit1 = row.insertCell(5);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = "<b>" + witamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(6);
						var tit1 = row.insertCell(7);
						var tit1 = row.insertCell(8);
						//var mywin=window.open("");
						var table = document.getElementById("table");
						table.style.visibility = "visible";
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>Term Deposit All Account Details</font></center><br>');
						mywin.document.write('<hr>');
						mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
						mywin.document.write('<b>Branch Name: ' + branam + '<br>');
						mywin.document.write('<b>Term Detposit Name: ' + depnam + '<br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close();	 */
						//excel
						var html = text + "<br><center><font size='4'><b>Term Deposit All Account Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Term Deposit Name: " + deptyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
						window.location = URL.createObjectURL(new Blob([html], {
							type: "application/vnd.ms-excel"
						}));
						//Clearing the Table Values
						empty();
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

<?php include "reportformhead.php"; ?>
  
	<div class="article" style="width:100%;align:left">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h3 class="panel-title">
					<table style="width:100%;margin-left:-1%">
						<tr>
							<td align="lift">
								<font color="white" size="5">TERM DEPOSIT REPORT</font>
							</td>
							<td align="right">
								<font color="#feb588" size="4">Branch Name : </font>
								<font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
							</td>
						</tr>
					</table>
				</h3>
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
<select name="deptyp" id="deptyp" onfocusout="checkdeptyp(this.value)" style="height:30;width:350">
<option value=0></option>
<?php
	$sql1="select terdepnameng from mastertermdeposite order by terdepnameng";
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
</tr>

<tr>
<td colspan="4" ><br>
<div id="tabs">
    <ul>
        <li><a href="#tabs-basic">Deposit General Report</a></li>
        <li><a href="#tabs-text">Other Deposit Report</a></li>
    </ul>
<div id="tabs-basic" style="background-color:#C0C0C0;">
<div id="accordion-basic" >

<table style="width:100%;align:left;">
<tr style="border-bottom:1px solid #000; border-top:1px solid #000;background-color:#E0E0E0;">
<td style="border-right:1px solid #000;border-left:1px solid #000;" >
&nbsp;  <font color="red">*</font>Select Query  &nbsp; &nbsp; &nbsp;  
<font color="red">*</font>Select Query<br>
&nbsp;  <select name="selque1" id="selque1"  onchange="printque2(this.value)">
<option value=0></option>
<option >Caste Wise</option>
<option >Priority Wise</option>
<option >Place Wise</option>
<option >Gender Wise</option>
<option>All</option>
</select> 
&nbsp;  <select name="selque2" id="selque2"  style="width:120">
<option value=0></option>
</select><br>
&nbsp;  <font color="red">*</font>Sorted Order By<br>
&nbsp;   <select name="sort" id="sort"  >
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
<td colspan="5">&nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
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
 </td></tr>
 <tr><td></td>
 <td></td>
 <td>
<button type="button" onclick="engdebcre()" class="btn btn-info" style="width:110px">Eng CR/DR</button><br><br>
</td>
<td> &nbsp; &nbsp;
</td>
<td>
<button type="button" onclick="kandebcre()" class="btn btn-info" style="width:110px">Kan CR/DR</button><br><br>
</td></tr></table>
</td>

<td style="border-right:1px solid #000;"><br>
<table>
<tr>
<td colspan="5">&nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<u><b>SHOW</td>
</tr>
 <tr>
 <td></td>
 <td>
<button type="button" onclick="matliseng()" class="btn btn-info" style="width:110px"> Eng List </button>
</td>
<td></td>
<td>
<button type="button" onclick="matliskan()" class="btn btn-info" style="width:110px"> Kan List</button>
</td>
</tr><tr>
<td>
<button type="button" onclick="genmat()" class="btn btn-info" 
style="background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white"> Generate <br>Maturity</button> 
</td>
<td>
<button type="button"  onclick="matnoteng()"class="btn btn-info" style="width:110px">Eng Notice</button>
</td>
<td> &nbsp; </td>
<td>
<button type="button" onclick="matnotkan()" class="btn btn-info" style="width:110px">Kan Notice</button>
 </td></tr><tr><td></td>
 <td>
<button type="button" onclick="matlisengexc()" class="btn btn-info" style="width:110px">Eng List <br>To Excel </button>
<br><br></td>
<td></td>
<td>
<button type="button" onclick="matliskanexc()" class="btn btn-info" style="width:110px"> Kan List<br>To Excel</button>
<br><br></td></tr></table>
</td>
 </tr>


<tr style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td colspan="5" style="border-right:1px solid #000;border-left:1px solid #000;"><br>
<table>
<tr>
<td colspan="4">
 <font color="red">*</font>Dep Amt Limit From &nbsp;   
<font color="red">*</font>Dep Amt Limit To<br>
&nbsp;    
<input type="text" size="10" name="depamolimfro"  onkeyup="checkamount1(this.value)">
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;     
<input type="text" size="10" name="depamolimto" required  
onkeyup="checkamount2(this.value)">
</td>
<td><center>
<button type="button" onclick="genbal()" class="btn btn-info"
style="background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Generate <br>Balancing</button>
</td>
</tr>

<tr>
<td colspan="5">&nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<u><b>SHOW</td>
</tr>

 <tr>
<td>
<button type="button" onclick="balwitoutnam()" class="btn btn-info" style="width:145px">Without Name</button>
<br><br></td>
<td>&nbsp; <br><br></td>
<td>
<button type="button" onclick="balwitengnam()" class="btn btn-info"  style="width:145px">With Eng Name</button> 
<br><br></td>
<td>&nbsp; <br><br></td>
<td>
<button type="button"  onclick="balwitkannam()"class="btn btn-info"  style="width:145px">With Kan Name</button>
<br><br></td>
</tr></table>
</td>
</tr>

</table></center>
</div>
</div>

<div id="tabs-text" style="background-color:#C0C0C0;">
<div id="accordion-text" >
<table  style="width:100%;align:left;">
<tr style="border-top:1px solid #000;background-color:#E0E0E0;">
<td style="border-left:1px solid #000;">
&nbsp; &nbsp; List of Account Holders<br>
&nbsp; &nbsp; 
<select type="text" name="ternumnam" id="ternumnam" multiple onfocusout="printternumandnam(this.value)" size="4" style="width:380">
</select>
</td>

<td style="border-right:1px solid #000;">
<font color="red">*</font>Account Number<br>
<select name="accnum" id="accnum" style="height:30;width:170" onfocusout="printcusnam(this.value)" >
<option value=0></option></select>
</td>
</tr>

<tr style="background-color:#E0E0E0;">
<td style="border-left:1px solid #000;"><br>
&nbsp; &nbsp; &nbsp; <font color="red">*</font>Eng Name<br>
&nbsp; &nbsp; &nbsp; <input type="text" name="cusnameng" required autocomplete="off" size="15" autocomplete="off">
</td>
<td style="border-right:1px solid #000;"><br>
<font color="red">*</font>Kan Name<br>
<input type="text" name="cusnamkan" required autocomplete="off" size="15" readonly />
</td>
</tr>

<tr style="background-color:#E0E0E0;">
<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br>
&nbsp; &nbsp; &nbsp; <font color="red">*</font>Certificate No<br>
&nbsp; &nbsp; &nbsp; 
<select name="cernum" id="cernum" style="height:30;width:170" >
<option value=0></option>
</td>
</tr>

<tr style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br><center>
<button type="button" onclick="accdet(1)" class="btn btn-info">Print Account Detail</button>&nbsp; &nbsp;
<button type="button"  onclick="accdet(2)" class="btn btn-info">Print Eng Certificate</button>&nbsp; &nbsp;
<button type="button"  onclick="accdet(3)" class="btn btn-info">Print Kan Certificate</button><br><br>
</td>
</tr>

<tr style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br><center>
<button type="button" onclick="allaccdet()" class="btn btn-info">Print Account Details Of All Accounts</button>
<br><br></td>
</tr>

</table>
</div>
</div>
</td>
<td>&nbsp; </td>
	<td style="vertical-align:top"><br><br><br><br><br><br>
<button type="button" class="btn btn-info"  style="width:140px;height:40px;font-size:18px" 
	onclick="var select2 = document.getElementById('cernum');
		select2.options.length=0;
		select2.options[select2.options.length] = new Option('',0);
		var select2 = document.getElementById('accnum');
		select2.options.length=0;
		select2.options[select2.options.length] = new Option('',0);
		document.getElementById('form').reset();
		var select2 = document.getElementById('ternumnam');
		select2.options.length=0;
		tertra=0;
		cusnameng=0;
		cusnamkan=0;
		terkan=0;
		tralis1=0;  //Tran Bal List wrt share num
		cusnameng1=0;
		cusnamkan1=0;
		terkan1=0;
		matlis=0;  //Maturity list
		cusnameng2=0;
		cusnamkan2=0;
		ad1=0;
		ad2=0;
		ad3=0;
		kad1=0;
		kad2=0;
		kad3=0;
		terkan2=0;">
	<span class="glyphicon glyphicon-refresh"><b>REFRESH</span>
</button><br><br>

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

