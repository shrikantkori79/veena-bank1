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
<script type="text/javascript" src="js/jquery/jquery-1.7.1.min.js"></script>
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
//window.onload=window.history.forward(0);
document.onkeydown = function(e) {
	if(e.ctrlKey && (e.keyCode === 85)) {
		return false;
	}
	if(e.keyCode === 27) //Escape 
		window.open("empty.php", "blankpage");
};

function checkdate() {
	var stadat = new Date(document.form.stadat.value);
	var enddat = new Date(document.form.enddat.value);
	if(enddat < stadat) {
		alert("End Date Should Be Greater Than Star Date");
		document.form.enddat.value = document.form.stadat.value;
	}
}
$(function() {
	$("#accordion-basic, #accordion-text, #accordion-graphic").accordion({
		autoHeight: false,
		navigation: true
	});
	$("#tabs").tabs();
	$(".button").button();
});
var shatyp;
var xmlhttp = newobject();
var select1;
var select2;
var cuskan = new Array();

function checkshatyp(shanam) {
	//validation
	var bracod = document.form.bracod.value;
	if(xmlhttp && bracod != 0 && shanam != 0) {
		xmlhttp.open("GET", "shacuslis.php?bracod=" + bracod + "&shanam=" + shanam, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				if(xmlhttp.responseText) {
					var data = xmlhttp.responseText.split("||");
					//Displaying share holders in select box
					/* select1 = document.getElementById("shanumnam");
							select1.options.length=0; */
					//Displaying Share No in datalist
					select2 = document.getElementById("accnum");
					select2.options.length = 0;
					select2.options[select2.options.length] = new Option("", 0);
					//var j=0;
					for(var i = 0; i < (data.length) - 1; i++) {
						//Select
						/* select1.options[select1.options.length] = 
						new Option(data[i]+"->"+data[i+2],data[i]+"->"+data[i+2]); */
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
	var shatyp = document.form.shatyp.value;
	var cusnam = document.form.cusnameng.value;
	var bracod = document.form.bracod.value;
	var xmlhttp = newobject();
	if(xmlhttp && shatyp && cusnam && bracod) {
		var ref = 15;
		xmlhttp.open("GET", "sbbalfetch1.php?cusnam=" + cusnam + "&shatyp=" + shatyp + "&ref=" + ref + "&bracod=" + bracod, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				//alert(xmlhttp.responseText);
				if(xmlhttp.responseText) {
					var data1 = xmlhttp.responseText.split("||");
					document.form.accnum.value = data1[0];
				} else {
					/* alert("No Account");
					document.form.cusnameng.value="";
					document.form.cusnamkan.value="";
					document.form.cusnameng.focus(); */
				}
			}
		}
		xmlhttp.send(null);
	}
}

function printcusnam(accnum) {
	var shatyp = document.form.shatyp.value;
	var bracod = document.form.bracod.value;
	var xmlhttp = newobject();
	if(xmlhttp && accnum && shatyp) {
		var ref = 16;
		xmlhttp.open("GET", "sbbalfetch1.php?shanum=" + accnum + "&shatyp=" + shatyp + "&ref=" + ref + "&bracod=" + bracod, true);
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
var shatra;
var cusnameng;
var cusnamkan;
var sbkan;

function gendayboo() {
	var stadat = document.form.stadat.value;
	var enddat = document.form.enddat.value;
	var bracod = document.form.bracod.value;
	var shatyp = document.form.shatyp.value;
	var selque1 = document.form.selque1.value;
	var selque2 = document.form.selque2.value;
	var sort = document.form.sort.value;
	if(xmlhttp && bracod != 0 && sort != 0 && selque1 != 0 && shatyp != 0) {
		//document.body.style.cursor = 'wait';
		//Showing loading image//////////////////
		document.getElementById("loaimg").src = "loading_image.gif";
		xmlhttp.open("GET", "shainfofetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&shatyp=" + shatyp + "&selque1=" + selque1 + "&selque2=" + selque2 + "&sort=" + sort, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				document.getElementById("loaimg").src = "";
				var data = xmlhttp.responseText.split("||");
				document.body.style.cursor = 'default';
				if(xmlhttp.responseText == "incorrect"){
					alert("No Records");
					shatra = "";
				} 
				else{
					//alert(xmlhttp.responseText);
					alert("generated successfully");
					shatra = JSON.parse(data[0]);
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
	var tit4 = row.insertCell(3);
	tit4.innerHTML = "<b>Share No";
	var tit5 = row.insertCell(4);
	tit5.innerHTML = "<b>Customer Name";
	var tit6 = row.insertCell(5);
	tit6.innerHTML = "<b>Debit";
	var tit7 = row.insertCell(6);
	tit7.innerHTML = "<b>Check No";
	var tit8 = row.insertCell(7);
	tit8.innerHTML = "<b>Narration";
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

function engdeb() {
	var bracod = document.form.bracod.value;
	var shatyp = document.form.shatyp.value;
	var selque1 = document.form.selque1.value;
	var selque2 = document.form.selque2.value;
	var sort = document.form.sort.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(bracod != 0 && sort != 0 && selque1 != 0 && shatyp != 0) {
		//Clear the Table
		empty();
		debtabletitle(); //Including Table Title
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		var cnt1 = 1;
		var debtot = 0;
		for(var i = 0; i < shatra.length; i++) {
			if(shatra[i][3] == 2) //2 means Debit
			{
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = shatra[i][15]; //vou no
				var cell3 = row.insertCell(2);
				cell3.innerHTML = shatra[i][0]; //Date
				var cell4 = row.insertCell(3);
				cell4.innerHTML = shatra[i][2]; //Share no
				var cell5 = row.insertCell(4);
				cell5.innerHTML = cusnameng[i]; //Cusnameng
				var cell6 = row.insertCell(5);
				cell6.style.textAlign = "right";
				cell6.innerHTML = Number(shatra[i][8] * shatra[i][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Cash
				var tot = shatra[i][8] * shatra[i][9];
				debtot = debtot + Number(tot);
				var cell7 = row.insertCell(6);
				cell7.innerHTML = shatra[i][5]; //Contra
				var cell8 = row.insertCell(7);
				cell8.innerHTML = shatra[i][13]; //Narration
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
		tit1.style.textAlign = "right";
		tit1.innerHTML = '<b>' + debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(2);
		var tit1 = row.insertCell(3);
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Share Debit Details</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		mywin.document.write('<b>Branch Name: ' + branam + '<br>');
		mywin.document.write('<b>Share Name: ' + shatyp + '<br>');
		mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close(); */
		//Clear the Table
		empty();
	}
}

function kandeb() {
	var bracod = document.form.bracod.value;
	var shatyp = document.form.shatyp.value;
	var branam = document.form.branam.value;
	var selque1 = document.form.selque1.value;
	var selque2 = document.form.selque2.value;
	var sort = document.form.sort.value;
	//Print Date
	printdate();
	var debtot = 0;
	if(bracod != 0 && sort != 0 && selque1 != 0 && shatyp != 0) {
		//Clear the Table
		empty();
		//debtabletitle(); //Including Table Title
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>ಕ್ರಮ.ಸಂಖ್ಯೆ";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>ವೊಚರ್ ನಂಬರ";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>ದಿನಾಂಕ";
		var tit4 = row.insertCell(3);
		tit4.innerHTML = "<b>ಶೇರ್ ನಂಬರ";
		var tit5 = row.insertCell(4);
		tit5.innerHTML = "<b>ಸದಸ್ಯರ ಹೆಸರು";
		var tit6 = row.insertCell(5);
		tit6.innerHTML = "<b>ಖರ್ಚ";
		var tit7 = row.insertCell(6);
		tit7.innerHTML = "<b>ಚೆಕ್ ನಂಬರ";
		var tit8 = row.insertCell(7);
		tit8.innerHTML = "<b>ವಿವರಣೆ";
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		var cnt1 = 1;
		for(var i = 0; i < shatra.length; i++) {
			if(shatra[i][3] == 2) //2 means Debit
			{
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = shatra[i][15]; //vou no
				var cell3 = row.insertCell(2);
				cell3.innerHTML = shatra[i][0]; //Date
				var cell4 = row.insertCell(3);
				cell4.innerHTML = shatra[i][2]; //Share no
				var cell5 = row.insertCell(4);
				cell5.innerHTML = cusnamkan[i]; //Cusnameng
				var cell6 = row.insertCell(5);
				cell6.style.textAlign = "right";
				cell6.innerHTML = Number(shatra[i][8] * shatra[i][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Cash
				var tot = shatra[i][8] * shatra[i][9];
				debtot = debtot + Number(tot);
				var cell7 = row.insertCell(6);
				cell7.innerHTML = shatra[i][5]; //Contra
				var cell8 = row.insertCell(7);
				cell8.innerHTML = shatra[i][13]; //Narration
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
		tit1.innerHTML = '<b>ಒಟ್ಟು ಖರ್ಚ</b>';
		var tit1 = row.insertCell(1);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = '<b>' + debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(2);
		var tit1 = row.insertCell(3);
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write("<html><head><meta http-equiv='Content-Type' content='text/html;charset=utf-8'/></head><body>"); //Header File
		mywin.document.write(text1); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>ಶೇರ್  ಖರ್ಚಿನ  ಮಾಹಿತಿ</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್ : ' + bracod + '<br>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು : ' + branamkan + '<br>');
		mywin.document.write('<b>ಶೇರ್ ಹೆಸರು : ' + sbkan[0] + '<br>');
		mywin.document.write('<b>ಇಲ್ಲಿಂದ: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center></body></html>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close(); */
		//Clear the Table
		empty();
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
	var tit4 = row.insertCell(3);
	tit4.innerHTML = "<b>Share No";
	var tit5 = row.insertCell(4);
	tit5.innerHTML = "<b>Customer Name";
	var tit6 = row.insertCell(5);
	tit6.innerHTML = "<b>Credit";
	var tit7 = row.insertCell(6);
	tit7.innerHTML = "<b>Check No";
	var tit8 = row.insertCell(7);
	tit8.innerHTML = "<b>SB Acc Name";
	var tit9 = row.insertCell(8);
	tit9.innerHTML = "<b>SB Acc No";
	var tit10 = row.insertCell(9);
	tit10.innerHTML = "<b>Narration";
}

function engcre() {
	var bracod = document.form.bracod.value;
	var branam = document.form.branam.value;
	var shatyp = document.form.shatyp.value;
	var selque1 = document.form.selque1.value;
	var selque2 = document.form.selque2.value;
	var sort = document.form.sort.value;
	//Print Date
	printdate();
	if(bracod != 0 && sort != 0 && selque1 != 0 && shatyp != 0) {
		//Clear the Table
		empty();
		cretabletitle(); //Including Table Title
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		//alert(rowcount);
		var cnt1 = 1;
		var cretot = 0;
		for(var i = 0; i < shatra.length; i++) {
			if(shatra[i][3] == 1) //1 means credit
			{
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = shatra[i][15]; //vou no
				var cell3 = row.insertCell(2);
				cell3.innerHTML = shatra[i][0]; //Date
				var cell4 = row.insertCell(3);
				cell4.innerHTML = shatra[i][2]; //Share no
				var cell5 = row.insertCell(4);
				cell5.innerHTML = cusnameng[i]; //Cusnameng
				var cell6 = row.insertCell(5);
				cell6.style.textAlign = "right";
				cell6.innerHTML = Number(shatra[i][8] * shatra[i][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Cash
				var tot = shatra[i][8] * shatra[i][9];
				cretot = cretot + Number(tot);
				var cell7 = row.insertCell(6);
				cell7.innerHTML = shatra[i][5]; //Contra
				var cell8 = row.insertCell(7);
				cell8.innerHTML = shatra[i][6]; //SB account
				var cell9 = row.insertCell(8);
				cell9.innerHTML = shatra[i][7]; //SB Acc No
				var cell10 = row.insertCell(9);
				cell10.innerHTML = shatra[i][13]; //Narration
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
		tit1.style.textAlign = "right";
		tit1.innerHTML = '<b>' + cretot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(2);
		var tit1 = row.insertCell(3);
		var tit1 = row.insertCell(4);
		var tit1 = row.insertCell(5);
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Share Credit Details</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		mywin.document.write('<b>Branch Name: ' + branam + '<br>');
		mywin.document.write('<b>Share Name: ' + shatyp + '<br>');
		mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close(); */
		//Clear the Table
		empty();
	}
}

function kancre() {
	var bracod = document.form.bracod.value;
	var branam = document.form.branam.value;
	var shatyp = document.form.shatyp.value;
	var selque1 = document.form.selque1.value;
	var selque2 = document.form.selque2.value;
	var sort = document.form.sort.value;
	//Print Date
	printdate();
	if(bracod != 0 && sort != 0 && selque1 != 0 && shatyp != 0) {
		//Clear the Table
		empty();
		var cretot = 0;
		//Including Table Title
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>ಕ್ರಮ.ಸಂಖ್ಯೆ";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>ವೊಚರ್ ನಂಬರ";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>ದಿನಾಂಕ";
		var tit4 = row.insertCell(3);
		tit4.innerHTML = "<b>ಶೇರ್ ನಂಬರ";
		var tit5 = row.insertCell(4);
		tit5.innerHTML = "<b>ಸದಸ್ಯರ ಹೆಸರು";
		var tit6 = row.insertCell(5);
		tit6.innerHTML = "<b>ಜಮಾ";
		var tit7 = row.insertCell(6);
		tit7.innerHTML = "<b>ಚೆಕ್ ನಂಬರ";
		var tit8 = row.insertCell(7);
		tit8.innerHTML = "<b>ಎಸ್.ಬಿ ಖಾತೆ ಹೆಸರು";
		var tit9 = row.insertCell(8);
		tit9.innerHTML = "<b>ಎಸ್.ಬಿ ಖಾತೆ ನಂಬರ";
		var tit10 = row.insertCell(9);
		tit10.innerHTML = "<b>ವಿವರಣೆ ";
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		//alert(rowcount);
		var cnt1 = 1;
		for(var i = 0; i < shatra.length; i++) {
			if(shatra[i][3] == 1) //1 means credit
			{
				var row = table.insertRow(rowcount + (cnt1 - 1));
				var cell1 = row.insertCell(0);
				cell1.innerHTML = cnt1;
				var cell2 = row.insertCell(1);
				cell2.innerHTML = shatra[i][15]; //vou no
				var cell3 = row.insertCell(2);
				cell3.innerHTML = shatra[i][0]; //Date
				var cell4 = row.insertCell(3);
				cell4.innerHTML = shatra[i][2]; //Share no
				var cell5 = row.insertCell(4);
				cell5.innerHTML = cusnamkan[i]; //CUSNAMENG
				var cell6 = row.insertCell(5);
				cell6.style.textAlign = 'right';
				cell6.innerHTML = Number(shatra[i][8] * shatra[i][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Cash
				var tot = shatra[i][8] * shatra[i][9];
				cretot = cretot + Number(tot);
				var cell7 = row.insertCell(6);
				cell7.innerHTML = shatra[i][5]; //Contra
				var cell8 = row.insertCell(7);
				cell8.innerHTML = shatra[i][6]; //SB account
				var cell9 = row.insertCell(8);
				cell9.innerHTML = shatra[i][7]; //SB Acc No
				var cell10 = row.insertCell(9);
				cell10.innerHTML = shatra[i][13]; //Narration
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
		tit1.innerHTML = '<b>ಒಟ್ಟು ಜಮಾ</b>';
		var tit1 = row.insertCell(1);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = '<b>' + cretot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var tit1 = row.insertCell(2);
		var tit1 = row.insertCell(3);
		var tit1 = row.insertCell(4);
		var tit1 = row.insertCell(5);
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text1); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>ಶೇರ್  ಜಮಾ ಮಾಹಿತಿ</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್ : ' + bracod + '<br>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು : ' + branamkan + '<br>');
		mywin.document.write('<b>ಶೇರ್ ಹೆಸರು : ' + sbkan[0] + '<br>');
		mywin.document.write('<b>ಇಲ್ಲಿಂದ್: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close(); */
		//Clear the Table
		empty();
	}
}

function engdebcretitle() {
	var table = document.getElementById("table");
	var rowcount1 = table.rows.length;
	var row = table.insertRow(rowcount1);
	row.style.textAlign = 'center';
	var tit1 = row.insertCell(0);
	tit1.setAttribute('rowspan', 2);
	tit1.innerHTML = "<b>SL.No";
	var tit2 = row.insertCell(1);
	tit2.setAttribute('rowspan', 2);
	tit2.innerHTML = "<b>Voucher No";
	var tit3 = row.insertCell(2);
	tit3.setAttribute('rowspan', 2);
	tit3.innerHTML = "<b>Date";
	var tit4 = row.insertCell(3);
	tit4.setAttribute('rowspan', 2);
	tit4.innerHTML = "<b>Share No";
	var tit5 = row.insertCell(4);
	tit5.setAttribute('rowspan', 2);
	tit5.innerHTML = "<b>Customer Name";
	var tit6 = row.insertCell(5);
	tit6.setAttribute('colspan', 2);
	tit6.innerHTML = "<b>Credit";
	var tit7 = row.insertCell(6);
	tit7.setAttribute('colspan', 2);
	tit7.innerHTML = "<b>Debit";
	var tit9 = row.insertCell(7);
	tit9.setAttribute('rowspan', 2);
	tit9.innerHTML = "<b>Narration";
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
	var branam = document.form.branam.value;
	var shatyp = document.form.shatyp.value;
	var selque1 = document.form.selque1.value;
	var selque2 = document.form.selque2.value;
	var sort = document.form.sort.value;
	//Print Date
	printdate();
	if(bracod != 0 && sort != 0 && selque1 != 0 && shatyp != 0) {
		//Clear the Table
		empty();
		engdebcretitle(); //Including Table Title
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		//alert(rowcount);
		var cnt1 = 1;
		var cretotcas = 0;
		var cretotcon = 0;
		var debtotcas = 0;
		var debtotcon = 0;
		for(var i = 0; i < shatra.length; i++) {
			var row = table.insertRow(rowcount + (cnt1 - 1));
			var cell1 = row.insertCell(0);
			cell1.innerHTML = cnt1;
			var cell2 = row.insertCell(1);
			cell2.innerHTML = shatra[i][15]; //vou no
			var cell3 = row.insertCell(2);
			cell3.innerHTML = shatra[i][0]; //Date
			var cell4 = row.insertCell(3);
			cell4.innerHTML = shatra[i][2]; //Share no
			var cell5 = row.insertCell(4);
			cell5.innerHTML = cusnameng[i]; //Cusnameng
			var cell6 = row.insertCell(5);
			var cell7 = row.insertCell(6);
			var cell8 = row.insertCell(7);
			var cell9 = row.insertCell(8);
			var credit = 0;
			var debit = 0;
			if(shatra[i][3] == 1) credit = shatra[i][8] * shatra[i][9];
			else if(shatra[i][3] == 2) debit = shatra[i][8] * shatra[i][9];
			cell6.style.textAlign = 'right';
			cell7.style.textAlign = 'right';
			cell8.style.textAlign = 'right';
			cell9.style.textAlign = 'right';
			if(shatra[i][4] == 1) {
				cell6.innerHTML = Number(credit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Cash Credit
				cretotcas = cretotcas + Number(credit);
				cell7.innerHTML = "0.00"; //Contra Credit
				cell8.innerHTML = Number(debit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Cash debit
				debtotcas = debtotcas + Number(debit);
				cell9.innerHTML = "0.00"; //Contra debit
			} else {
				cell7.innerHTML = Number(credit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Contra Credit
				cretotcon = cretotcon + Number(credit);
				cell6.innerHTML = "0.00"; //Cash Credit
				cell9.innerHTML = Number(debit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Contra debit
				debtotcon = debtotcon + Number(debit);
				cell8.innerHTML = "0.00"; //Cash debit
			}
			var cell9 = row.insertCell(9);
			cell9.style.textAlign = 'right';
			cell9.innerHTML = shatra[i][13]; //Narration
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
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Share Debit&Credit Details </font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		mywin.document.write('<b>Branch Name: ' + branam + '<br>');
		mywin.document.write('<b>Share Name: ' + shatyp + '<br>');
		mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close(); */
		//excel
		var html = text + "<br><center><font size='4'><b>Share Debit&Credit Details </font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Share Name: " + shatyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
		//window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
		var blob = new Blob([html], {
			type: "application/vnd.ms-excel"
		});
		var blobUrl = URL.createObjectURL(blob);
		window.location = blobUrl;
		//Clear the Table
		empty();
	}
}

function kandebcre() {
	var bracod = document.form.bracod.value;
	var branam = document.form.branam.value;
	var shatyp = document.form.shatyp.value;
	var selque1 = document.form.selque1.value;
	var selque2 = document.form.selque2.value;
	var sort = document.form.sort.value;
	//Print Date
	printdate();
	if(bracod != 0 && sort != 0 && selque1 != 0 && shatyp != 0) {
		//Clear the Table
		empty();
		//Including Table Title
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		row.style.textAlign = 'center';
		var tit1 = row.insertCell(0);
		tit1.setAttribute('rowspan', 2);
		tit1.innerHTML = "<b>ಕ್ರಮ ಸಂಖ್ಯೆ";
		var tit2 = row.insertCell(1);
		tit2.setAttribute('rowspan', 2);
		tit2.innerHTML = "<b>ವೊಚರ್ ನಂಬರ";
		var tit3 = row.insertCell(2);
		tit3.setAttribute('rowspan', 2);
		tit3.innerHTML = "<b>ದಿನಾಂಕ";
		var tit4 = row.insertCell(3);
		tit4.setAttribute('rowspan', 2);
		tit4.innerHTML = "<b>ಶೇರ್ ನಂಬರ";
		var tit5 = row.insertCell(4);
		tit5.setAttribute('rowspan', 2);
		tit5.innerHTML = "<b>ಸದಸ್ಯರ ಹೆಸರು";
		var tit6 = row.insertCell(5);
		tit6.setAttribute('colspan', 2);
		tit6.innerHTML = "<b>ಜಮಾ";
		var tit7 = row.insertCell(6);
		tit7.setAttribute('colspan', 2);
		tit7.innerHTML = "<b>ಖರ್ಚ";
		var tit9 = row.insertCell(7);
		tit9.setAttribute('rowspan', 2);
		tit9.innerHTML = "<b>ವಿವರಣೆ";
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		row.style.textAlign = 'center';
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>ಕ್ಯಾಶ್";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>ಕಾಂಟ್ರಾ";
		var tit1 = row.insertCell(2);
		tit1.innerHTML = "<b>ಕ್ಯಾಶ್";
		var tit2 = row.insertCell(3);
		tit2.innerHTML = "<b>ಕಾಂಟ್ರಾ";
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		//alert(rowcount);
		var cnt1 = 1;
		var cretotcas = 0;
		var cretotcon = 0;
		var debtotcas = 0;
		var debtotcon = 0;
		for(var i = 0; i < shatra.length; i++) {
			var row = table.insertRow(rowcount + (cnt1 - 1));
			var cell1 = row.insertCell(0);
			cell1.innerHTML = cnt1;
			var cell2 = row.insertCell(1);
			cell2.innerHTML = shatra[i][15]; //vou no
			var cell3 = row.insertCell(2);
			cell3.innerHTML = shatra[i][0]; //Date
			var cell4 = row.insertCell(3);
			cell4.innerHTML = shatra[i][2]; //Share no
			var cell5 = row.insertCell(4);
			cell5.innerHTML = cusnamkan[i]; //Cusnameng
			var cell6 = row.insertCell(5);
			var cell7 = row.insertCell(6);
			var cell8 = row.insertCell(7);
			var cell9 = row.insertCell(8);
			var credit = 0;
			var debit = 0;
			if(shatra[i][3] == 1) credit = shatra[i][8] * shatra[i][9];
			else if(shatra[i][3] == 2) debit = shatra[i][8] * shatra[i][9];
			cell6.style.textAlign = 'right';
			cell7.style.textAlign = 'right';
			cell8.style.textAlign = 'right';
			cell9.style.textAlign = 'right';
			if(shatra[i][4] == 1) {
				cell6.innerHTML = Number(credit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Cash Credit
				cretotcas = cretotcas + Number(credit);
				cell7.innerHTML = "0.00"; //Contra Credit
				cell8.innerHTML = Number(debit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Cash debit
				debtotcas = debtotcas + Number(debit);
				cell9.innerHTML = "0.00"; //Contra debit
			} else {
				cell7.innerHTML = Number(credit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Contra Credit
				cretotcon = cretotcon + Number(credit);
				cell6.innerHTML = "0.00"; //Cash Credit
				cell9.innerHTML = Number(debit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Contra debit
				debtotcon = debtotcon + Number(debit);
				cell8.innerHTML = "0.00"; //Cash debit
			}
			var cell9 = row.insertCell(9);
			cell9.style.textAlign = 'right';
			cell9.innerHTML = shatra[i][13]; //Narration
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
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text1); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>ಶೇರ್  ಜಮಾ ಮತ್ತು ಖರ್ಚಿನ ಮಾಹಿತಿ</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್ : ' + bracod + '<br>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು : ' + branamkan + '<br>');
		mywin.document.write('<b>ಶೇರ್ ಹೆಸರು : ' + sbkan[0] + '<br>');
		mywin.document.write('<b>ಇಲ್ಲಿಂದ್: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close(); */
		//excel
		var html = text1 + "<br><center><font size='4'><b>ಶೇರ್  ಜಮಾ ಮತ್ತು ಖರ್ಚಿನ ಮಾಹಿತಿ</font></center><br>" + "<b>ಬ್ರಾಂಚ್ ಕೋಡ್ : " + bracod + "<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು : " + branamkan + "<br><b>ಶೇರ್ ಹೆಸರು : " + sbkan[0] + "<br><b>ಇಲ್ಲಿಂದ್: " + dat1 + " ಇಲ್ಲಿಯವರಗೆ: " + dat2 + "</b><br><br>" + table.outerHTML;
		//var win=window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
		var blob = new Blob([html], {
			type: "application/vnd.ms-excel"
		});
		var blobUrl = URL.createObjectURL(blob);
		window.location = blobUrl;
		//Clear the Table
		empty();
	}
}

function checkamount1(framo) {
	if(isNaN(framo)) {
		alert("Only Alphabates are Allowed");
		document.form.shaamolimfro.value = 0;
	}
}

function checkamount2(toamo) {
	var shaamolimfro = Number(document.form.shaamolimfro.value);
	if(isNaN(toamo)) {
		alert("Only Alphabates are Allowed");
		document.form.depamolimto.value = "";
	} else if(toamo && Number(toamo) < shaamolimfro) {
		alert("To Amount Must be Greater Than From Amount");
		document.form.depamolimto.value = "";
	}
}
// Global Declaration
var tralis;
var credit = 0;
var shakan;

function genbal() {
	var stadat = document.form.stadat.value;
	var bracod = document.form.bracod.value;
	var shatyp = document.form.shatyp.value;
	var shaamolimfro = Number(document.form.shaamolimfro.value);
	var shaamolimto = Number(document.form.shaamolimto.value);
	if(xmlhttp && bracod != 0 && shatyp != 0 && shaamolimto) {
		//Showing loading image//////////////////
		document.getElementById("loaimg").src = "loading_image.gif";
		xmlhttp.open("GET", "shabalrepfetch.php?stadat=" + stadat + "&bracod=" + bracod + "&shatyp=" + shatyp + "&shaamolimfro=" + shaamolimfro + "&shaamolimto=" + shaamolimto, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				// alert(xmlhttp.responseText)
				document.getElementById("loaimg").src = "";
				var data = xmlhttp.responseText.split("||");
				if(data[0] == "no transaction") alert("No Transaction");
				else if(data[0] == "No Records") alert("No Records");
				else {
					alert("generated successfully");
					// alert(xmlhttp.responseText);
					tralis = JSON.parse(data[0]); //Tran Bal List wrt share num
					shakan = data[1]; //Share Kannada Name
				}
			}
		}
		xmlhttp.send(null);
	}
}

function closlistitle() {
	var table = document.getElementById("table");
	var rowcount1 = table.rows.length;
	var row = table.insertRow(rowcount1);
	var tit1 = row.insertCell(0);
	tit1.innerHTML = "<b>SL.No";
	var tit2 = row.insertCell(1);
	tit2.innerHTML = "<b>Share Name";
	var tit3 = row.insertCell(2);
	tit3.innerHTML = "<b>Share Number";
	var tit4 = row.insertCell(3);
	tit4.innerHTML = "<b>Share Date";
	var tit5 = row.insertCell(4);
	tit5.innerHTML = "<b>Customer ID";
	var tit6 = row.insertCell(5);
	tit6.innerHTML = "<b>Nominee";
	var tit7 = row.insertCell(6);
	tit7.innerHTML = "<b>Rel With Cus";
	var tit8 = row.insertCell(7);
	tit8.innerHTML = "<b>Closed Date";
	var tit9 = row.insertCell(8);
	tit9.innerHTML = "<b>Branch code";
}

function cloacclis() {
	var stadat = document.form.stadat.value;
	var enddat = document.form.enddat.value;
	var branam = document.form.branam.value;
	var bracod = document.form.bracod.value;
	var shatyp = document.form.shatyp.value;
	//Print Date
	printdate();
	//alert(shatyp);
	if(xmlhttp && bracod != 0 && shatyp != 0) {
		//Showing loading image//////////////////
		document.getElementById("loaimg").src = "loading_image.gif";
		var mywin = window.open("");
		xmlhttp.open("GET","shaaccclolisfetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + 
		"&shatyp=" + shatyp, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				document.getElementById("loaimg").src = "";
				var data = xmlhttp.responseText.split("||");
				if(data[0] == 0) {
					mywin.close();
					alert("No Records");
				} else {
					//alert(data[0]);
					var clolis = JSON.parse(data[0]);
					//Clear the Table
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
						var cell2 = row.insertCell(1);
						cell2.innerHTML = clolis[i][0]; //Share Name
						var cell3 = row.insertCell(2);
						cell3.innerHTML = clolis[i][1]; //Share Number
						var cell4 = row.insertCell(3);
						cell4.innerHTML = clolis[i][2]; //Share Date
						var cell5 = row.insertCell(4);
						cell5.innerHTML = clolis[i][3]; //Customer Id
						var cell6 = row.insertCell(5);
						cell6.innerHTML = clolis[i][4]; //Nominee
						var cell7 = row.insertCell(6);
						cell7.innerHTML = clolis[i][5]; //Rel with cus
						var cell8 = row.insertCell(7);
						cell8.innerHTML = clolis[i][6]; //Closed Date
						var cell9 = row.insertCell(8);
						cell9.innerHTML = clolis[i][7]; //Branch code
						cnt1++;
					}
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					mywin.document.write(text); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4"><b>Share Closed Account List</font></center><br>');
					mywin.document.write('<hr>');
					mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
					mywin.document.write('<b>Branch Name: ' + branam + '<br>');
					mywin.document.write('<b>Share Name: ' + shatyp + '<br>');
					mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
					mywin.document.write('<center>' + table.outerHTML + '</center>');
					var table = document.getElementById("table");
					table.style.visibility = "hidden";
					/* mywin.print();
					mywin.close(); */
					//Excel
					var html = text + "<br><center><font size='4'><b>Share Closed Account List</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Share Name: " + shatyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
					//window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
					var blob = new Blob([html], {
						type: "application/vnd.ms-excel"
					});
					var blobUrl = URL.createObjectURL(blob);
					window.location = blobUrl;
					//Clear the Table
					empty();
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
	var tit2 = row.insertCell(1);
	tit2.innerHTML = "<b>Share Name";
	var tit3 = row.insertCell(2);
	tit3.innerHTML = "<b>Share Number";
	var tit4 = row.insertCell(3);
	tit4.innerHTML = "<b>Customer Name";
	var tit4 = row.insertCell(4);
	tit4.innerHTML = "<b>Customer ID";
	var tit5 = row.insertCell(5);
	tit5.innerHTML = "<b>Balance";
	var tit5 = row.insertCell(6);
	tit5.innerHTML = "<b>Place";
	var tit5 = row.insertCell(7);
	tit5.innerHTML = "<b>Occupation";
	var tit5 = row.insertCell(8);
	tit5.innerHTML = "<b>Caste";
	var tit5 = row.insertCell(9);
	tit5.innerHTML = "<b>Priority";
	var tit5 = row.insertCell(10);
	tit5.innerHTML = "<b>Gender";
	var tit5 = row.insertCell(11);
	tit5.innerHTML = "<b>Mobile No";
	var tit5 = row.insertCell(12);
	tit5.innerHTML = "<b>Aadhar Card No";
	var tit5 = row.insertCell(13);
	tit5.innerHTML = "<b>Address";
	var tit5 = row.insertCell(14);
	tit5.innerHTML = "<b>DCC Bank Acc.No";
	var tit5 = row.insertCell(15);
	tit5.innerHTML = "<b>Qualification";
	var tit5 = row.insertCell(16);
	tit5.innerHTML = "<b>Pan Card.No";
	var tit5 = row.insertCell(17);
	tit5.innerHTML = "<b>Voter Card.No";
	var tit5 = row.insertCell(18);
	tit5.innerHTML = "<b>Ration Card.No";
	var tit5 = row.insertCell(19);
	tit5.innerHTML = "<b>Income Cer.No";
	var tit5 = row.insertCell(20);
	tit5.innerHTML = "<b>Income Cer.Date";
	var tit5 = row.insertCell(21);
	tit5.innerHTML = "<b>Nominee Name";
	var tit5 = row.insertCell(22);
	tit5.innerHTML = "<b>Relation With Customer";
}

function balwitengnam() {
	var bracod = document.form.bracod.value;
	var branam = document.form.branam.value;
	var shatyp = document.form.shatyp.value;
	var shaamolimfro = Number(document.form.shaamolimfro.value);
	var shaamolimto = Number(document.form.shaamolimto.value);
	//Print Date
	printdate();
	if(bracod != 0 && shatyp != 0 && shaamolimto) {
		//Clear the Table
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
			var cell2 = row.insertCell(1);
			cell2.innerHTML = document.form.shatyp.value; //Share Name
			var cell3 = row.insertCell(2);
			cell3.innerHTML = tralis[i][0]; //Share Number
			var cell4 = row.insertCell(3);
			cell4.innerHTML = tralis[i][5]; //Eng customer Name
			var cell4 = row.insertCell(4);
			cell4.innerHTML = tralis[i][7]; //Cusid
			var cell5 = row.insertCell(5);
			cell5.style.textAlign = "right";
			cell5.innerHTML = Number(tralis[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Balance
			bal = bal + Number(tralis[i][4]);
			var cell4 = row.insertCell(6);
			cell4.innerHTML = tralis[i][8];
			var cell4 = row.insertCell(7);
			cell4.innerHTML = tralis[i][9];
			var cell4 = row.insertCell(8);
			cell4.innerHTML = tralis[i][10];
			var cell4 = row.insertCell(9);
			cell4.innerHTML = tralis[i][11];
			var cell4 = row.insertCell(10);
			if(tralis[i][12] == 1) var gen = "Male";
			else var gen = "Female";
			cell4.innerHTML = gen;
			var cell4 = row.insertCell(11);
			cell4.innerHTML = tralis[i][13];
			var cell4 = row.insertCell(12);
			cell4.innerHTML = tralis[i][14];
			var cell4 = row.insertCell(13);
			cell4.innerHTML = tralis[i][15] + "," + tralis[i][16] + "," + tralis[i][17];
			var cell4 = row.insertCell(14);
			cell4.innerHTML = tralis[i][25];
			var cell12 = row.insertCell(15);
			cell12.innerHTML = tralis[i][26]; //Qualification
			var cell12 = row.insertCell(16);
			cell12.innerHTML = tralis[i][27]; //pancar.no
			var cell12 = row.insertCell(17);
			cell12.innerHTML = tralis[i][28]; //vot.car.no
			var cell12 = row.insertCell(18);
			cell12.innerHTML = tralis[i][29]; //rat car.no
			var cell12 = row.insertCell(19);
			cell12.innerHTML = tralis[i][30]; //inc cer no
			var cell12 = row.insertCell(20);
			cell12.innerHTML = tralis[i][31]; //inc cer dat
			var cell12 = row.insertCell(21);
			cell12.innerHTML = tralis[i][33]; //Nominee Name
			var cell12 = row.insertCell(22);
			cell12.innerHTML = tralis[i][34]; //Relation
			cnt1++;
		}
		//Adding Total
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.setAttribute('colspan', 5);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = '<b>Total Balance</b>';
		var tit1 = row.insertCell(1);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = '<b>' + bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Share Balancing Details</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		mywin.document.write('<b>Branch Name: ' + branam + '<br>');
		mywin.document.write('<b>Share Name: ' + shatyp + '<br>');
		mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close();  */
		//Excel
		var html = text + "<br><center><font size='4'><b>Share Balancing Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Share Name: " + shatyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
		//window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
		var blob = new Blob([html], {
			type: "application/vnd.ms-excel"
		});
		var blobUrl = URL.createObjectURL(blob);
		window.location = blobUrl;
		//Clear the Table
		empty();
	}
}

function balwitkannam() {
	var bracod = document.form.bracod.value;
	var branam = document.form.branam.value;
	var shatyp = document.form.shatyp.value;
	var shaamolimfro = Number(document.form.shaamolimfro.value);
	var shaamolimto = Number(document.form.shaamolimto.value);
	//Print Date
	printdate();
	if(bracod != 0 && shatyp != 0 && shaamolimto) {
		//Clear the Table
		empty();
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>ಕ್ರಮ ಸಂಖ್ಯೆ";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>ಶೇರ್ ಹೆಸರು";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>ಶೇರ್ ನಂಬರ";
		var tit4 = row.insertCell(3);
		tit4.innerHTML = "<b>ಸದಸ್ಯರ ಹೆಸರು";
		var tit4 = row.insertCell(4);
		tit4.innerHTML = "<b>ಸದಸ್ಯ  ಸಂಖ್ಯೆ";
		var tit5 = row.insertCell(5);
		tit5.innerHTML = "<b>ಬಾಕಿ";
		var tit5 = row.insertCell(6);
		tit5.innerHTML = "<b>ಊರು";
		var tit5 = row.insertCell(7);
		tit5.innerHTML = "<b>ಕೆಲಸ";
		var tit5 = row.insertCell(8);
		tit5.innerHTML = "<b>ಜಾತಿ";
		var tit5 = row.insertCell(9);
		tit5.innerHTML = "<b>ಪಂಗಡ";
		var tit5 = row.insertCell(10);
		tit5.innerHTML = "<b>ಲಿಂಗ";
		var tit5 = row.insertCell(11);
		tit5.innerHTML = "<b>ಮೊಬೈಲ್ ನಂಬರ";
		var tit5 = row.insertCell(12);
		tit5.innerHTML = "<b>ಆಧಾರ ಕಾರ್ಡ ನಂಬರ";
		var tit5 = row.insertCell(13);
		tit5.innerHTML = "<b>ವಿಳಾಸ";
		var tit5 = row.insertCell(14);
		tit5.innerHTML = "<b>ಡಿ ಸಿ ಸಿ  ಖಾತೆ ಸಂಖ್ಯೆ";
		var tit5 = row.insertCell(15);
		tit5.innerHTML = "<b>ವಿದ್ಯಾರ್ಹತ್ತೆ";
		var tit5 = row.insertCell(16);
		tit5.innerHTML = "<b>ಪಾನ್ ಕಾರ್ಡ್ ನಂ";
		var tit5 = row.insertCell(17);
		tit5.innerHTML = "<b>ವೋಟರ್ ಕಾರ್ಡ್ ನಂ";
		var tit5 = row.insertCell(18);
		tit5.innerHTML = "<b>ರೇಶನ್ ಕಾರ್ಡ್ ನಂ";
		var tit5 = row.insertCell(19);
		tit5.innerHTML = "<b>ಆದಾಯ ಕಾರ್ಡ್ ನಂ";
		var tit5 = row.insertCell(20);
		tit5.innerHTML = "<b>ಆದಾಯ ಕಾರ್ಡ್ ದಿನಾಂಕ";
		var tit5 = row.insertCell(21);
		tit5.innerHTML = "<b>ನೊಮಿನಿ ಹೆಸರು";
		var tit5 = row.insertCell(22);
		tit5.innerHTML = "<b>ಕಸ್ಟಮರ್ ರಿಲೇಶನ್ ";
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		//alert(rowcount);
		var cnt1 = 1;
		var bal = 0;
		for(var i = 0; i < tralis.length; i++) {
			var row = table.insertRow(rowcount + (cnt1 - 1));
			var cell1 = row.insertCell(0);
			cell1.innerHTML = cnt1;
			var cell2 = row.insertCell(1);
			cell2.innerHTML = shakan; //Share Name
			var cell3 = row.insertCell(2);
			cell3.innerHTML = tralis[i][0]; //Share Number
			var cell4 = row.insertCell(3);
			cell4.innerHTML = tralis[i][6]; //Kan customer Name
			var cell4 = row.insertCell(4);
			cell4.innerHTML = tralis[i][7]; //customer ID
			var cell5 = row.insertCell(5);
			cell5.style.textAlign = "right";
			cell5.innerHTML = Number(tralis[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Balance
			bal = bal + Number(tralis[i][4]);
			var cell4 = row.insertCell(6);
			cell4.innerHTML = tralis[i][21];
			var cell4 = row.insertCell(7);
			cell4.innerHTML = tralis[i][24];
			var cell4 = row.insertCell(8);
			cell4.innerHTML = tralis[i][22];
			var cell4 = row.insertCell(9);
			cell4.innerHTML = tralis[i][23];
			var cell4 = row.insertCell(10);
			if(tralis[i][12] == 1) var gen = "ಗಂಡು";
			else var gen = "ಹೆಣ್ಣು";
			cell4.innerHTML = gen;
			var cell4 = row.insertCell(11);
			cell4.innerHTML = tralis[i][13];
			var cell4 = row.insertCell(12);
			cell4.innerHTML = tralis[i][14];
			var cell4 = row.insertCell(13);
			cell4.innerHTML = tralis[i][18] + "," + tralis[i][19] + "," + tralis[i][20];
			var cell4 = row.insertCell(14);
			cell4.innerHTML = tralis[i][25];
			var cell12 = row.insertCell(15);
			cell12.innerHTML = tralis[i][32]; //Qualification
			var cell12 = row.insertCell(16);
			cell12.innerHTML = tralis[i][27]; //pancar.no
			var cell12 = row.insertCell(17);
			cell12.innerHTML = tralis[i][28]; //vot.car.no
			var cell12 = row.insertCell(18);
			cell12.innerHTML = tralis[i][29]; //rat car.no
			var cell12 = row.insertCell(19);
			cell12.innerHTML = tralis[i][30]; //inc cer no
			var cell12 = row.insertCell(20);
			cell12.innerHTML = tralis[i][31]; //inc cer dat
			var cell12 = row.insertCell(21);
			cell12.innerHTML = tralis[i][33]; //nominee name
			var cell12 = row.insertCell(22);
			cell12.innerHTML = tralis[i][34]; //relation
			cnt1++;
		}
		//Adding Total
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.setAttribute('colspan', 5);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = '<b>ಒಟ್ಟು ಬಾಕಿ</b>';
		var tit1 = row.insertCell(1);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = '<b>' + bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text1); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>ಶೇರ್ ಬಾಕಿ ಮಾಹಿತಿ</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್ : ' + bracod + '<br>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು : ' + branamkan + '<br>');
		mywin.document.write('<b>ಶೇರ್ ಹೆಸರು : ' + shakan + '<br>');
		mywin.document.write('<b>ಇಲ್ಲಿಯವರಗೆ: ' + dat1 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close();  */
		//Excel
		var html = text1 + "<br><center><font size='4'><b>ಶೇರ್ ಬಾಕಿ ಮಾಹಿತಿ</font></center><br>" + "<b>ಬ್ರಾಂಚ್ ಕೋಡ್ : " + bracod + "<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: " + branamkan + "<br><b>ಶೇರ್ ಹೆಸರು: " + shakan + "<br><b>ಇಲ್ಲಿಯವರಗೆ:" + dat1 + "</b><br><br>" + table.outerHTML;
		//window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
		var blob = new Blob([html], {
			type: "application/vnd.ms-excel"
		});
		var blobUrl = URL.createObjectURL(blob);
		window.location = blobUrl;
		//Clear the Table
		empty();
	}
}

function balwitoutnamtitle() {
	var table = document.getElementById("table");
	var rowcount1 = table.rows.length;
	var row = table.insertRow(rowcount1);
	var tit1 = row.insertCell(0);
	tit1.innerHTML = "<b>SL.No";
	var tit2 = row.insertCell(1);
	tit2.innerHTML = "<b>Share Name";
	var tit3 = row.insertCell(2);
	tit3.innerHTML = "<b>Share Number";
	var tit3 = row.insertCell(3);
	tit3.innerHTML = "<b>Customer ID";
	var tit5 = row.insertCell(4);
	tit5.innerHTML = "<b>Balance";
}

function balwitoutnam() {
	var bracod = document.form.bracod.value;
	var branam = document.form.branam.value;
	var shatyp = document.form.shatyp.value;
	var shaamolimfro = Number(document.form.shaamolimfro.value);
	var shaamolimto = Number(document.form.shaamolimto.value);
	//Print Date
	printdate();
	if(bracod != 0 && shatyp != 0 && shaamolimto) {
		//Clear the Table
		empty();
		balwitoutnamtitle();
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		//alert(rowcount);
		var cnt1 = 1;
		var bal = 0;
		for(var i = 0; i < tralis.length; i++) {
			var row = table.insertRow(rowcount + (cnt1 - 1));
			var cell1 = row.insertCell(0);
			cell1.innerHTML = cnt1;
			var cell2 = row.insertCell(1);
			cell2.innerHTML = document.form.shatyp.value; //Share Name
			var cell3 = row.insertCell(2);
			cell3.innerHTML = tralis[i][0]; //Share Number
			var cell5 = row.insertCell(3);
			cell5.innerHTML = tralis[i][7]; //Customer ID
			var cell5 = row.insertCell(4);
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
		tit1.setAttribute('colspan', 4);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = '<b>Total Balance</b>';
		var tit1 = row.insertCell(1);
		tit1.innerHTML = '<b>' + bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
		var mywin = window.open("");
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Share Balancing Details Without Name</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		mywin.document.write('<b>Branch Name: ' + branam + '<br>');
		mywin.document.write('<b>Share Name: ' + shatyp + '<br>');
		mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
		mywin.document.write('<center>' + table.outerHTML + '</center>');
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		/* mywin.print();
		mywin.close();  */
		//Excel
		var html = text + "<br><center><font size='4'><b>Share Balancing Details Without Name</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Share Name: " + shatyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
		//window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
		var blob = new Blob([html], {
			type: "application/vnd.ms-excel"
		});
		var blobUrl = URL.createObjectURL(blob);
		window.location = blobUrl;
		//Clear the Table
		empty();
	}
}

function balwitcrdrtitle() {
	var table = document.getElementById("table");
	var rowcount1 = table.rows.length;
	var row = table.insertRow(rowcount1);
	var tit1 = row.insertCell(0);
	tit1.innerHTML = "<b>SL.No";
	var tit2 = row.insertCell(1);
	tit2.innerHTML = "<b>Share Name";
	var tit3 = row.insertCell(2);
	tit3.innerHTML = "<b>Share Number";
	var tit4 = row.insertCell(3);
	tit4.innerHTML = "<b>Customer Name";
	var tit4 = row.insertCell(4);
	tit4.innerHTML = "<b>Customer ID";
	var tit5 = row.insertCell(5);
	tit5.innerHTML = "<b>Old Balance";
	var tit6 = row.insertCell(6);
	tit6.innerHTML = "<b>Credit";
	var tit7 = row.insertCell(7);
	tit7.innerHTML = "<b>Debit";
	var tit8 = row.insertCell(8);
	tit8.innerHTML = "<b>Balance";
	var tit8 = row.insertCell(9);
	tit8.innerHTML = "<b>Account Opening Date";
}

function balwitcrdr() {
	var bracod = document.form.bracod.value;
	var branam = document.form.branam.value;
	var shatyp = document.form.shatyp.value;
	var shaamolimfro = Number(document.form.shaamolimfro.value);
	var shaamolimto = Number(document.form.shaamolimto.value);
	//Print Date
	printdate();
	if(bracod != 0 && shatyp != 0 && shaamolimto) {
		//Clear the Table
		empty();
		balwitcrdrtitle();
		//Generating Balance With CR DR
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		if(xmlhttp && bracod != 0 && shatyp != 0 && shaamolimto) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "shabalrepcrdrfetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&shatyp=" + shatyp + "&shaamolimfro=" + shaamolimfro + "&shaamolimto=" + shaamolimto, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText)
					document.getElementById("loaimg").src = "";
					var data = xmlhttp.responseText.split("||");
					if(data[0] == "no transaction") alert("No Transaction");
					else if(data[0] == "No Records") alert("No Records");
					else {
						var tralis1 = JSON.parse(data[0]); //Tran Bal List wrt share num
						var shakan1 = data[1]; //Share Kannada Name
						var table = document.getElementById("table");
						var rowcount = table.rows.length;
						//alert(rowcount);
						var cnt1 = 1;
						var cretot = 0;
						var debtot = 0;
						var bal = 0;
						var oldbal = 0;
						for(var i = 0; i < tralis1.length; i++) {
							var row = table.insertRow(rowcount + (cnt1 - 1));
							var cell1 = row.insertCell(0);
							cell1.innerHTML = cnt1;
							var cell2 = row.insertCell(1);
							cell2.innerHTML = document.form.shatyp.value; //Share Name
							var cell3 = row.insertCell(2);
							cell3.innerHTML = tralis1[i][0]; //Share Number
							var cell4 = row.insertCell(3);
							cell4.innerHTML = tralis1[i][5]; //Eng customer Name
							var cell4 = row.insertCell(4);
							cell4.innerHTML = tralis1[i][7]; //customer ID
							var cell5 = row.insertCell(5);
							cell5.style.textAlign = 'right';
							cell5.innerHTML = Number(tralis1[i][1]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Old Balance
							oldbal = oldbal + Number(tralis1[i][1]);
							var cell6 = row.insertCell(6);
							cell6.style.textAlign = 'right';
							cell6.innerHTML = Number(tralis1[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Credit Balance
							cretot = cretot + tralis1[i][2];
							var cell7 = row.insertCell(7);
							cell7.style.textAlign = 'right';
							cell7.innerHTML = Number(tralis1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Debit Balance
							debtot = debtot + tralis1[i][3];
							var cell8 = row.insertCell(8);
							cell8.style.textAlign = 'right';
							cell8.innerHTML = Number(tralis1[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //Current Balance
							bal = bal + Number(tralis1[i][4]);

							var cell8 = row.insertCell(9);
							cell8.innerHTML = tralis1[i][8];
							cnt1++;
						}
						//Adding Total
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = '<b>Total </b>';
						var tit1 = row.insertCell(1);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = '<b>' + oldbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(2);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = '<b>' + cretot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(3);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = '<b>' + debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(4);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = '<b>' + bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var mywin = window.open("");
						var table = document.getElementById("table");
						table.style.visibility = "visible";
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>Share Balancing Details With CR/DR</font></center><br>');
						mywin.document.write('<hr>');
						mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
						mywin.document.write('<b>Branch Name: ' + branam + '<br>');
						mywin.document.write('<b>Share Name: ' + shatyp + '<br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
						//Excel
						var html = text + "<br><center><font size='4'><b>Share Balancing Details With CR/DR</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Share Name: " + shatyp + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
						//window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
						var blob = new Blob([html], {
							type: "application/vnd.ms-excel"
						});
						var blobUrl = URL.createObjectURL(blob);
						window.location = blobUrl;
						//Clear the Table
						empty();
					}
				}
			}
			xmlhttp.send(null);
		}
	}
}

///////////////////////////Displaying Other Deposit Report/////////////////////////
function detailtitle() {
	var table = document.getElementById("table");
	var rowcount1 = table.rows.length;
	var row = table.insertRow(rowcount1);
	var tit1 = row.insertCell(0);
	tit1.innerHTML = "<b>SL.No";
	var tit2 = row.insertCell(1);
	tit2.innerHTML = "<b>Share Name";
	var tit3 = row.insertCell(2);
	tit3.innerHTML = "<b>Share No";
	var tit4 = row.insertCell(3);
	tit4.innerHTML = "<b>Credit";
	var tit5 = row.insertCell(4);
	tit5.innerHTML = "<b>Debit";
	var tit6 = row.insertCell(5);
	tit6.innerHTML = "<b>Tranasaction Date";
	var tit7 = row.insertCell(6);
	tit7.innerHTML = "<b>Voucher No";
	var tit8 = row.insertCell(7);
	tit8.innerHTML = "<b>check No";
	var tit9 = row.insertCell(8);
	tit9.innerHTML = "<b>Branch Code";
}

function printtra() {
	var bracod = document.form.bracod.value;
	var depnam = document.form.shatyp.value;
	var accnum = document.form.accnum.value;
	var stadat = document.form.stadat.value;
	var enddat = document.form.enddat.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod != 0 && depnam != 0 && accnum != 0) {
		var mywin = window.open("");
		xmlhttp.open("GET", "sharetradet.php?bracod=" + bracod + "&depnam=" + depnam + "&accnum=" + accnum + "&stadat=" + stadat + "&enddat=" + enddat, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				if(xmlhttp.responseText) {
					//alert(xmlhttp.responseText)
					var data = xmlhttp.responseText;
					if(data == 0) {
						mywin.close();
						alert("No Records");
					} else {
						var accdet = JSON.parse(data);
						//Clear the Table
						empty();
						detailtitle(); //Including Table Title
						var table = document.getElementById("table");
						var rowcount = table.rows.length;
						var cnt1 = 1;
						var cretot = 0;
						var debtot = 0;
						for(var i = 0; i < accdet.length; i++) {
							var row = table.insertRow(rowcount + (cnt1 - 1));
							var cell1 = row.insertCell(0);
							cell1.innerHTML = cnt1;
							var cell2 = row.insertCell(1);
							cell2.innerHTML = accdet[i][1]; //share type
							var cell3 = row.insertCell(2);
							cell3.innerHTML = accdet[i][2]; // share No
							var cell4 = row.insertCell(3);
							var credit = 0;
							var debit = 0;
							if(accdet[i][3] == 1) credit = accdet[i][8] * accdet[i][9];
							else if(accdet[i][3] == 2) debit = accdet[i][8] * accdet[i][9];
							cell4.style.textAlign = 'right';
							cell4.innerHTML = Number(credit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //credit
							var cell5 = row.insertCell(4);
							cell5.style.textAlign = 'right';
							cell5.innerHTML = Number(debit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //debit
							var cell6 = row.insertCell(5);
							cell6.innerHTML = accdet[i][0]; //tra date
							var cell7 = row.insertCell(6);
							cell7.innerHTML = accdet[i][15]; //voucher no
							var cell10 = row.insertCell(7);
							cell10.innerHTML = accdet[i][5]; //check no
							var cell11 = row.insertCell(8);
							cell11.innerHTML = accdet[i][19]; //branch code
							cretot = cretot + credit;
							debtot = debtot + debit;
							cnt1++;
						}
						//Adding Total
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 3);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = '<b>Total </b>';
						var tit1 = row.insertCell(1);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = cretot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(2);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						row.insertCell(3);
						row.insertCell(4);
						row.insertCell(5);
						row.insertCell(6);
						var table = document.getElementById("table");
						table.style.visibility = "visible";
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>Share Perticular Account Transaction Details</font></center><br>');
						mywin.document.write('<hr>');
						mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
						mywin.document.write('<b>Branch Name: ' + branam + '<br>');
						mywin.document.write('<b>Share Name: ' + depnam + '<br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
						//Excel
						var html = text + "<br><center><font size='4'><b>Share Perticular Account Transaction Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Share Name: " + depnam + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
						//window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
						var blob = new Blob([html], {
							type: "application/vnd.ms-excel"
						});
						var blobUrl = URL.createObjectURL(blob);
						window.location = blobUrl;
						//Clear the Table
						empty();
					}
				}
			}
		}
		xmlhttp.send(null);
	}
}

function printtraall() {
	var bracod = document.form.bracod.value;
	var branam = document.form.branam.value;
	var depnam = document.form.shatyp.value;
	var stadat = document.form.stadat.value;
	var enddat = document.form.enddat.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod != 0 && depnam != 0) {
		//Showing loading image//////////////////
		document.getElementById("loaimg").src = "loading_image.gif";
		var mywin = window.open("");
		xmlhttp.open("GET", "sharealltradet.php?bracod=" + bracod + "&depnam=" + depnam + "&stadat=" + stadat + "&enddat=" + enddat, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				document.getElementById("loaimg").src = "";
				if(xmlhttp.responseText) {
					var data = xmlhttp.responseText;
					if(data == 0) {
						mywin.close();
						alert("No Records");
					} else {
						var accdet = JSON.parse(data);
						//alert(data);
						//Clear the Table
						empty();
						detailtitle(); //Including Table Title
						var table = document.getElementById("table");
						var rowcount = table.rows.length;
						var cnt1 = 1;
						var cretot = 0;
						var debtot = 0;
						for(var i = 0; i < accdet.length; i++) {
							var row = table.insertRow(rowcount + (cnt1 - 1));
							var cell1 = row.insertCell(0);
							cell1.innerHTML = cnt1;
							var cell2 = row.insertCell(1);
							cell2.innerHTML = accdet[i][1]; //share type
							var cell3 = row.insertCell(2);
							cell3.innerHTML = accdet[i][2]; // share No
							var cell4 = row.insertCell(3);
							var credit = 0;
							var debit = 0;
							if(accdet[i][3] == 1) credit = accdet[i][8] * accdet[i][9];
							else if(accdet[i][3] == 2) debit = accdet[i][8] * accdet[i][9];
							cell4.style.textAlign = 'right';
							cell4.innerHTML = Number(credit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //credit
							var cell5 = row.insertCell(4);
							cell5.style.textAlign = 'right';
							cell5.innerHTML = Number(debit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","); //debit
							var cell6 = row.insertCell(5);
							cell6.innerHTML = accdet[i][0]; //tra date
							var cell7 = row.insertCell(6);
							cell7.innerHTML = accdet[i][15]; //voucher no
							var cell10 = row.insertCell(7);
							cell10.innerHTML = accdet[i][5]; //check no
							var cell11 = row.insertCell(8);
							cell11.innerHTML = accdet[i][19]; //branch code
							cretot = cretot + credit;
							debtot = debtot + debit;
							cnt1++;
						}
						//Adding Total
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 3);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = '<b>Total </b>';
						var tit1 = row.insertCell(1);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = cretot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						var tit1 = row.insertCell(2);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
						row.insertCell(3);
						row.insertCell(4);
						row.insertCell(5);
						row.insertCell(6);
						var table = document.getElementById("table");
						table.style.visibility = "visible";
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>Share All Account Transaction Details</font></center><br>');
						mywin.document.write('<hr>');
						mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
						mywin.document.write('<b>Branch Name: ' + branam + '<br>');
						mywin.document.write('<b>Share Name: ' + depnam + '<br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
						//Excel
						var html = text + "<br><center><font size='4'><b>Share All Account Transaction Details </font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Share Name: " + depnam + "<br><b>From: " + dat1 + "  To:" + dat2 + "</b><br><br>" + table.outerHTML;
						//window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
						var blob = new Blob([html], {
							type: "application/vnd.ms-excel"
						});
						var blobUrl = URL.createObjectURL(blob);
						window.location = blobUrl;
						//Clear the Table
						empty();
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

function printcer(ref) {
	var bracod = document.form.bracod.value;
	var depnam = document.form.shatyp.value;
	var accnum = document.form.accnum.value;
	var stadat = document.form.stadat.value;
	var enddat = document.form.enddat.value;
	var branam = document.form.branam.value;
	if(xmlhttp && bracod != 0 && depnam != 0) {
		xmlhttp.open("GET", "sharecer.php?bracod=" + bracod + "&depnam=" + depnam + "&accnum=" + accnum + "&stadat=" + stadat + "&enddat=" + enddat + "&ref=" + ref, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				// alert(xmlhttp.responseText)
				var data = xmlhttp.responseText.split("||");
				if(data[0] == 1 && ref == 1) {
					//var javaip=sessionStorage.getItem("javaip");
					window.open("http://" + data[1] + ":8887/Crystal_reports/SHARE_CERTIFICATE.rpt");
				}
				else if(data[0] == 1 && ref == 2){
					window.open("http://" + data[1] + ":8887/Crystal_reports/SHARE_NOTICE.rpt");
				}
				else alert(xmlhttp.responseText);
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
			<table style="width:100%;margin-left:-1%"><tr><td align="lift">
			<font color="white" size="5">SHARE REPORT</font>
			</td>
			<td align="right">
			<font color="#feb588" size="4">Branch Name : </font>
			<font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
			</td></tr></table></h3>
			</div>
			<div class="panel-body" >	
		
<form name="form" id="form">
<table  style="width:100%">

	<?php
		//Including Start Date ,End date,Branch Code and Branch Name 
		include 'bracodnam.php';
	?>

	<tr>
		<td colspan=2>
			<font color="red">*</font><font color="white">Share Type</font><br>
			<select name="shatyp" id="shatyp" onfocusout="checkshatyp(this.value)" style="height:30;width:380"/>';
			<option value=0></option>
			<?php
			$sql1="select shanameng from mastershare order by shanameng";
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
		<td></td>
	</tr>

<tr>
<td colspan="4"><br>
<div id="tabs">
    <ul>
        <li><a href="#tabs-basic">Share General Report</a></li>
        <li><a href="#tabs-text">Other Share Report</a></li>
    </ul>
    <div id="tabs-basic" style="background-color:#C0C0C0">
<div id="accordion-basic">
<table  style="width:50%;align:left;">
<tr style="border-bottom:1px solid #000; border-top:1px solid #000;background-color:#E0E0E0">
<td style="border-right:1px solid #000;border-left:1px solid #000;" >
&nbsp;  <font color="red">*</font>Select Query  &nbsp; &nbsp;  
<font color="red">*</font>Select Query<br>
&nbsp;  <select name="selque1" id="selque1"  onchange="printque2(this.value)"/>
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
&nbsp;  <select name="sort" id="sort"  />
<option value=0></option>
<option>Share Number</option>
<option>Share Name</option>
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
<button type="button"  onclick="engcre()"class="btn btn-info" style="width:110px">Eng CR</button>
</td>
<td>
</td>
<td>
<button type="button" onclick="kancre()" class="btn btn-info" style="width:110px">Kan CR</button>
 </td></tr><tr><td></td>
 <td></td>
 <td>
<button type="button" onclick="engdebcre()" class="btn btn-info" style="width:110px">Eng CR/DR </button>
<br></td>
<td> &nbsp; &nbsp;
</td>
<td>
<button type="button" onclick="kandebcre()" class="btn btn-info" style="width:110px">Kan CR/DR</button>
<br>
</td>
</tr>
</table>
</td>


	<td style="border-right:1px solid #000;">
		<center>
			<table>
				<tr>
					<td colspan="6">
						<font color="red">*</font>Share Amt Limit From  &nbsp; &nbsp;
						<font color="red">*</font>Share Amt Limit To <br> &nbsp; &nbsp; &nbsp; &nbsp;   
						<input type="text" name="shaamolimfro" size="10" onkeyup="checkamount1(this.value)"> &nbsp; &nbsp; &nbsp; 
							&nbsp; &nbsp; &nbsp;
						<input type="text" name="shaamolimto" size="10" required  onkeyup="checkamount2(this.value)">
					</td>
				</tr>
				<tr>
					<td colspan="5">&nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
						<u><b>SHOW</b></u>
					</td>
				</tr>
				<tr>
					<td rowspan="3"> 
						<button type="button" onclick="genbal()" class="btn btn-info"  
						style="width:100px;background-color:#172d44" 
						onmouseover="this.style.background='#2a537d';color:'black'" 
						onmouseout="this.style.background='#172d44';color:'white'"
						onfocus="this.style.background='#2a537d';color:'black'" 
						onfocusout="this.style.background='#172d44';color:'white'">Generate <br>Balancing</button>
					</td>
					<td>&nbsp; </td>
					<td>
						<button type="button" onclick="balwitoutnam()" class="btn btn-info" >Balancing <br>Without Name</button><br><br>
					</td>
					<td></td>
					<td rowspan="3"><br>
						<button onclick="balwitcrdr()" type="button" class="btn btn-info" style="width:160px;background-color:#172d44" 
						onmouseover="this.style.background='#2a537d';color:'black'" 
						onmouseout="this.style.background='#172d44';color:'white'"
						onfocus="this.style.background='#2a537d';color:'black'" 
						onfocusout="this.style.background='#172d44';color:'white'">Gen & Show <br>Balancing <br>With CR/DR</button>
						&nbsp; &nbsp;
					</td>
				</tr>
				<tr>
					<td></td>
					<td>
						<button type="button" onclick="balwitengnam()" class="btn btn-info" >Balancing<br>  With Eng Name</button> <br><br>
					</td>
					<td>&nbsp; </td>
				</tr>
				<tr>
					<td></td>
					<td>
						<button type="button"  onclick="balwitkannam()"class="btn btn-info" style="width:163px">
							Balancing<br>  With Kan Name</button><br><br>
					</td>
					<td>&nbsp;</td>
				</tr>
			</table>
		</center>
	</td>
</tr>
<!--///////////////////////// Updating General Notice///////////////////////////////////////// -->
<tr style="border-bottom:1px solid #000;background-color:#E0E0E0">
	<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br>
		&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp;
			<button onclick="cloacclis()" type="button" class="btn btn-info">Closed Account List</button> 
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<button onclick="printcer(2)" type="button" class="btn btn-info">General Notice</button>
			<br>
		</center><br>
	</td>
</tr>
</table>
</div>
    </div>
	
<div id="tabs-text" style="background-color:#C0C0C0">
<div id="accordion-text">
<table  style="width:100%;align:left">
<tr style="border-top:1px solid #000;background-color:#E0E0E0">

<td style="border-left:1px solid #000;">
&nbsp; &nbsp; Customer List<br>
&nbsp; &nbsp;  
<?php
include 'cusnam3.php';
?>
 <!---<select type="text" name="shanumnam" id="shanumnam" multiple
onfocusout="printshanumandnam(this.value)"  size="3"/>
</select>-->
</td>

<td style="border-right:1px solid #000;">
<font color="red">*</font>Share Number<br>
<select name="accnum" id="accnum" style="height:30;width:170" onfocusout="printcusnam(this.value)" />
<option value=0></option>
</select>
</td>
</tr>

<tr style="background-color:#E0E0E0">
<td style="border-left:1px solid #000;"><br>
&nbsp; &nbsp; &nbsp;  <!---<font color="red">*</font>Eng Name<br>
&nbsp; &nbsp; &nbsp; <input type="text" name="cusnameng" required autocomplete="off" size="15">--->
</td>
<td style="border-right:1px solid #000;"><br>
<font color="red">*</font>Kan Name<br>
<input type="text" name="cusnamkan" required autocomplete="off" readonly size="15"/>
</td>
</tr>

<tr style="border-bottom:1px solid #000;background-color:#E0E0E0" >
<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br><center>
<button type="button" onclick="printtra()" class="btn btn-info">Print Transactions</button>&nbsp; &nbsp;
<button type="button"  onclick="printcer(1)" class="btn btn-info">Print Certificate</button><br><br>
</td>
</tr>

<tr style="background-color:#E0E0E0">
<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br><center>
<button type="button" onclick="printtraall()" class="btn btn-info">Print Transactions 
For All Accounts</button>
<br><br></td>
</tr>

</table>
</div>
    </div>
	</td>
	<td>&nbsp; </td>
	<td>
	<br>	
<button type="button" class="btn btn-info" style="width:140px;height:40px;font-size:18px" onclick="
							
								var select2 = document.getElementById('accnum');
								select2.options.length=0
							select2.options[select2.options.length] = new Option('',0);
							
							document.getElementById('form').reset();
							 /* var select2 = document.getElementById('shanumnam');
							select2.options.length=0; */
							shatra=0;
							  cusnameng=0;
							  cusnamkan=0;
							  sbkan=0;
							   tralis=0;  //Tran Bal List wrt share num
							shakan=0;  //Share Kannada Name
							" ><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>
<br><br>
<a href="empty.php" class="btn btn-info btn-lg" style="width:140px;height:40px;font-size:18px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>	</td>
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
