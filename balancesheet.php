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
<meta http-equiv="Content-Type" content="text/html;charset=utf-8"/>  
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="bracodnam.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script src="headnamefetch.js"></script>
<script>
	window.onload = function(e) {
		window.history.forward(0);
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		var table = document.getElementById("table3");
		table.style.visibility = "hidden";
		document.form.dat.focus();
		//////////////Fetching Head names////////////
		gettingheadnames();
	};

	document.onkeydown = function(e) {
		if(e.ctrlKey && (e.keyCode === 85)) {
			return false;
		}
		if(e.keyCode === 27) //Escape 
			window.open("empty.php", "blankpage");
	};

	var xmlhttp = newobject();
	var dat11;
	var dat2;

	function printdate() {
		var dat1 = new Date(document.form.dat.value);
		var day = dat1.getUTCDate();
		var mon = dat1.getUTCMonth();
		var yea = dat1.getUTCFullYear();
		dat11 = day + "/" + (mon + 1) + "/" + yea;
		//alert(dat1)
	}

//Global Declaration 
var cresum = 0;
var debsum = 0;

	function generate() {
		var bracod = document.form.bracod.value;
		var dat = document.form.dat.value;
		var date = new Date(document.form.dat.value);
		var day = date.getUTCDate();
		var mon = date.getUTCMonth();
		var yea = date.getUTCFullYear();
		/* alert(day)
		alert(mon) */
		if(mon < 3 && day <= 31) {
			var date1 = (yea - 1) + "-04-01";
			var date2 = dat;
		} else {
			var date1 = yea + "-04-01";
			var date2 = dat;
		}
		//alert (date1);
		//alert (date2);
		if(xmlhttp && bracod == -1) {
			//Showing loading image//////////////////
			var reptyp = 1;
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "conbalsherep.php?dat=" + dat + "&dat1=" + date1 + "&dat2=" + date2 + "&bracod=" + bracod + "&reptyp=" + reptyp, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					document.getElementById("loaimg").src = "";
					var data = xmlhttp.responseText.split("||");
					if(data[0] == "inserted") alert("Genereted Successfully");
					else {
						alert("Failed");
						alert(xmlhttp.responseText);
					}
					cresum = Number(data[2]);
					debsum = Number(data[3]);
				}
			}
			xmlhttp.send(null);
		} else if(xmlhttp && bracod != 0) {
			//Showing loading image//////////////////
			var reptyp = 2;
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "balsherep.php?bracod=" + bracod + "&dat=" + dat + "&dat1=" + date1 + "&dat2=" + date2 + "&reptyp=" + reptyp, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					document.getElementById("loaimg").src = "";
					var data = xmlhttp.responseText.split("||");
					if(data[0] == "inserted") alert("Genereted Successfully");
					else {
						alert("Failed");
						alert(xmlhttp.responseText);
					}
					cresum = Number(data[2]);
					debsum = Number(data[3]);
				}
			}
			xmlhttp.send(null);
		}
	}

function emptytable() {
	//Clearing the Table Values
	var table1 = document.getElementById("table1");
	var rowcount1 = table1.rows.length;
	var j = 2;
	for(var i = 2; i <= rowcount1 - 1; i++) {
		table1.deleteRow(j);
	}
	var table1 = document.getElementById("table2");
	var rowcount1 = table1.rows.length;
	var j = 2;
	for(var i = 2; i <= rowcount1 - 1; i++) {
		table1.deleteRow(j);
	}
	var table1 = document.getElementById("table");
	var rowcount1 = table1.rows.length;
	var j = 1;
	for(var i = 1; i <= rowcount1 - 1; i++) {
		table1.deleteRow(j);
	}
	var table1 = document.getElementById("table4");
	var rowcount1 = table1.rows.length;
	var j = 2;
	for(var i = 2; i <= rowcount1 - 1; i++) {
		table1.deleteRow(j);
	}
	var table1 = document.getElementById("table5");
	var rowcount1 = table1.rows.length;
	var j = 2;
	for(var i = 2; i <= rowcount1 - 1; i++) {
		table1.deleteRow(j);
	}
	var table1 = document.getElementById("table3");
	var rowcount1 = table1.rows.length;
	var j = 1;
	for(var i = 1; i <= rowcount1 - 1; i++) {
		table1.deleteRow(j);
	}
}
var tab1subsum = 0;
var tab1heasum = 0;
var tab2subsum = 0;
var tab2heasum = 0;

function liabilitis(reptyp, head, data, tabhead) {
	tab1subsum = 0;
	tab1heasum = 0;
	/////////////////////liabilities/////////////////////////////////////
	var datalen = 0;
	for(var a = 0; a < head.length; a++) {
		var graamt = 0;
		var graamt1 = 0;
		var sta = 0;
		var sta1 = 0;
		for(var b = 0; b < data.length; b++) {
			if(head[a] == data[b][0]) {
				if(data[b][2] > 0) graamt = graamt + Number(data[b][2]);
				else graamt1 = graamt1 + Number(data[b][2] - (data[b][2] * 2));
			}
		}
		if((!graamt == 0) || (!graamt1 == 0)) {
			for(var b = 0; b < data.length; b++) {
				if(head[a] == data[b][0]) {
					//alert(data[b][3])
					if((data[b][3] == "Member Loan") || (data[b][3] == "cashinhan") || (data[b][3] == "closing stock balance")) {
						if(data[b][2] < 0) {
							if((sta1 == 0)) {
								var table = document.getElementById("table1");
								if(reptyp == 2) var table = document.getElementById("table4");
								var rowcount1 = table.rows.length;
								var row = table.insertRow(rowcount1);
								var tit1 = row.insertCell(0);
								if(reptyp == 1) tit1.innerHTML = "<b>" + head[a] + "</b>";
								else if(reptyp == 2) tit1.innerHTML = "<b>" + data[b][5] + "</b>";
								var tit1 = row.insertCell(1);
								var tit1 = row.insertCell(2);
								tit1.style.textAlign = "right";
								tit1.innerHTML = "<b>" + graamt1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								tab1heasum = tab1heasum + graamt1;
								sta1++;
							}
							var table = document.getElementById("table1");
							if(reptyp == 2) var table = document.getElementById("table4");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							if(reptyp == 1) tit1.innerHTML = '<p style="margin-left:30px;">' + data[b][1] + '</p>';
							else if(reptyp == 2) tit1.innerHTML = '<p style="margin-left:30px;">' + data[b][4] + '</p>';
							var tit1 = row.insertCell(1);
							var amt = Number(data[b][2]);
							var am = amt - (amt * 2);
							tit1.style.textAlign = "right";
							tit1.innerHTML = am.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit1 = row.insertCell(2);
							tab1subsum = tab1subsum + am;
						}
					} else {
						if((data[b][2] > 0)) { //alert("+"+sta)
							if((sta == 0)) {
								var table = document.getElementById("table1");
								if(reptyp == 2) var table = document.getElementById("table4");
								var rowcount1 = table.rows.length;
								var row = table.insertRow(rowcount1);
								var tit1 = row.insertCell(0);
								if(reptyp == 1) {
									if(head[a] == 1) tit1.innerHTML = "<b>" + balancewithotherbank + "</b>";
									else if(head[a] == 2) tit1.innerHTML = "<b>" + loanfromotherbank + "</b>";
									else tit1.innerHTML = "<b>" + head[a] + "</b>";
								} else if(reptyp == 2) {
									if(head[a] == 1) tit1.innerHTML = "<b>" + balancewithotherbankkan + "</b>";
									else if(head[a] == 2) tit1.innerHTML = "<b>" + loanfromotherbankkan + "</b>";
									else tit1.innerHTML = "<b>" + data[b][5] + "</b>";
								}
								var tit1 = row.insertCell(1);
								var tit1 = row.insertCell(2);
								tit1.style.textAlign = "right";
								tit1.innerHTML = "<b>" + graamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								tab1heasum = tab1heasum + graamt;
								sta++;
							}
							var table = document.getElementById("table1");
							if(reptyp == 2) var table = document.getElementById("table4");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							if(reptyp == 1) tit1.innerHTML = '<p style="margin-left:30px;">' + data[b][1] + '</p>';
							else if(reptyp == 2) tit1.innerHTML = '<p style="margin-left:30px;">' + data[b][4] + '</p>';
							var tit1 = row.insertCell(1);
							var amt = Number(data[b][2]);
							tit1.style.textAlign = "right";
							tit1.innerHTML = amt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit1 = row.insertCell(2);
							tab1subsum = tab1subsum + amt;
						}
					}
					//////////////Finding data length//////////////
					datalen++;
				}
			}
		}
	}
	//alert(datalen);
	//alert(data.length);
	//alert(data[46][0]);
	//////////////////Adding remaining Heads//////////////
	var remhead = new Array();
	var t = 0;
	for(var i = 0; i < tabhead.length; i++) {
		var comsta = 0;
		for(var j = 0; j < head.length; j++) {
			if(tabhead[i] == head[j]) {
				var comsta = 1;
				break;
			}
		}
		if(comsta == 0) {
			remhead[t] = tabhead[i];
			t++;
		}
	}
	for(var a = 0; a < remhead.length; a++) {
		var graamt2 = 0;
		var graamt3 = 0;
		for(var i = 0; i < data.length; i++) {
			if(remhead[a] == data[i][0]) {
				if(data[i][2] > 0) graamt2 = graamt2 + Number(data[i][2]);
				else graamt3 = graamt3 + Number(data[i][2] - (data[i][2] * 2));
			}
		}
		var st = 0;
		var st1 = 0;
		if(!(graamt2 == 0) || (!graamt3 == 0)) {
			for(var j = 0; j < data.length; j++) {
				if(remhead[a] == data[j][0]) {
					if((data[j][3] == "Member Loan") || (data[j][3] == "cashinhan") || (data[j][3] == "closing stock balance")) {
						if(data[j][2] < 0) {
							if((st1 == 0)) {
								var table = document.getElementById("table1");
								if(reptyp == 2) var table = document.getElementById("table4");
								var rowcount1 = table.rows.length;
								var row = table.insertRow(rowcount1);
								var tit1 = row.insertCell(0);
								if(reptyp == 1) tit1.innerHTML = "<b>" + remhead[a] + "</b>";
								else if(reptyp == 2) tit1.innerHTML = "<b>" + data[j][5] + "</b>";
								var tit1 = row.insertCell(1);
								var tit1 = row.insertCell(2);
								tit1.style.textAlign = "right";
								tit1.innerHTML = "<b>" + graamt3.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								tab1heasum = tab1heasum + graamt3;
								st1++;
							}
							var table = document.getElementById("table1");
							if(reptyp == 2) var table = document.getElementById("table4");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							if(reptyp == 1) tit1.innerHTML = '<p style="margin-left:30px;">' + data[j][1] + '</p>';
							else if(reptyp == 2) tit1.innerHTML = '<p style="margin-left:30px;">' + data[j][4] + '</p>';
							var tit1 = row.insertCell(1);
							var amt = Number(data[j][2]);
							var am = amt - (amt * 2);
							tit1.style.textAlign = "right";
							tit1.innerHTML = am.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit1 = row.insertCell(2);
							tab1subsum = tab1subsum + am;
						}
					} else {
						if((data[j][2] > 0)) { //alert("+"+sta)
							if((st == 0)) {
								var table = document.getElementById("table1");
								if(reptyp == 2) var table = document.getElementById("table4");
								var rowcount1 = table.rows.length;
								var row = table.insertRow(rowcount1);
								var tit1 = row.insertCell(0);
								if(reptyp == 1) tit1.innerHTML = "<b>" + remhead[a] + "</b>";
								else if(reptyp == 2) tit1.innerHTML = "<b>" + data[j][5] + "</b>";
								var tit1 = row.insertCell(1);
								var tit1 = row.insertCell(2);
								tit1.style.textAlign = "right";
								tit1.innerHTML = "<b>" + graamt2.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								tab1heasum = tab1heasum + graamt2;
								st++;
							}
							var table = document.getElementById("table1");
							if(reptyp == 2) var table = document.getElementById("table4");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							if(reptyp == 1) tit1.innerHTML = '<p style="margin-left:30px;">' + data[j][1] + '</p>';
							else if(reptyp == 2) tit1.innerHTML = '<p style="margin-left:30px;">' + data[j][4] + '</p>';
							var tit1 = row.insertCell(1);
							var amt = Number(data[j][2]);
							tit1.style.textAlign = "right";
							tit1.innerHTML = amt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit1 = row.insertCell(2);
							tab1subsum = tab1subsum + amt;
						}
					}
				}
			}
		}
	}
}
//////////////////////////Assets//////////////////////////////
function assets(reptyp, head1, data, tabhead) {
	tab2subsum = 0;
	tab2heasum = 0;
	for(var a = 0; a < head1.length; a++) {
		var graamt = 0;
		var graamt1 = 0;
		var sta = 0;
		var sta1 = 0;
		for(var b = 0; b < data.length; b++) {
			if(head1[a] == data[b][0]) {
				if(data[b][2] > 0) graamt = graamt + Number(data[b][2]);
				else graamt1 = graamt1 + Number(data[b][2] - (data[b][2] * 2));
			}
		}
		if((!graamt == 0) || (!graamt1 == 0)) {
			for(var b = 0; b < data.length; b++) {
				if(head1[a] == data[b][0]) {
					if((data[b][3] == "Member Loan") || (data[b][3] == "cashinhan") || (data[b][3] == "closing stock balance")) {
						if((data[b][2] > 0)) {
							if((sta == 0)) {
								var table = document.getElementById("table2");
								if(reptyp == 2) var table = document.getElementById("table5");
								var rowcount1 = table.rows.length;
								var row = table.insertRow(rowcount1);
								var tit1 = row.insertCell(0);
								if(reptyp == 1) tit1.innerHTML = "<b>" + head1[a] + "</b>";
								else if(reptyp == 2) tit1.innerHTML = "<b>" + data[b][5] + "</b>";
								var tit1 = row.insertCell(1);
								var tit1 = row.insertCell(2);
								tit1.style.textAlign = "right";
								tit1.innerHTML = "<b>" + graamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								tab2heasum = tab2heasum + graamt;
								sta++;
							}
							var table = document.getElementById("table2");
							if(reptyp == 2) var table = document.getElementById("table5");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							if(reptyp == 1) tit1.innerHTML = '<p style="margin-left:30px;">' + data[b][1] + '</p>';
							else if(reptyp == 2) tit1.innerHTML = '<p style="margin-left:30px;">' + data[b][4] + '</p>';
							var tit1 = row.insertCell(1);
							var amt = Number(data[b][2]);
							tit1.style.textAlign = "right";
							tit1.innerHTML = amt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit1 = row.insertCell(2);
							tab2subsum = tab2subsum + amt;
						}
					} else {
						if(data[b][2] < 0) { //alert("-"+sta1)
							if((sta1 == 0)) {
								var table = document.getElementById("table2");
								if(reptyp == 2) var table = document.getElementById("table5");
								var rowcount1 = table.rows.length;
								var row = table.insertRow(rowcount1);
								var tit1 = row.insertCell(0);
								/* if(reptyp==1)
									tit1.innerHTML="<b>"+head1[a]+"</b>";
								else if(reptyp==2)
									tit1.innerHTML="<b>"+data[b][5]+"</b>"; */
								if(reptyp == 1) {
									if(head1[a] == 1) tit1.innerHTML = "<b>" + balancewithotherbank + "</b>";
									else if(head1[a] == 2) tit1.innerHTML = "<b>" + loanfromotherbank + "</b>";
									else tit1.innerHTML = "<b>" + head1[a] + "</b>";
								} else if(reptyp == 2) {
									if(head1[a] == 1) tit1.innerHTML = "<b>" + balancewithotherbankkan + "</b>";
									else if(head1[a] == 2) tit1.innerHTML = "<b>" + loanfromotherbankkan + "</b>";
									else tit1.innerHTML = "<b>" + data[b][5] + "</b>";
								}
								var tit1 = row.insertCell(1);
								var tit1 = row.insertCell(2);
								tit1.style.textAlign = "right";
								tit1.innerHTML = "<b>" + graamt1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								tab2heasum = tab2heasum + graamt1;
								sta1++;
							}
							var table = document.getElementById("table2");
							if(reptyp == 2) var table = document.getElementById("table5");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							if(reptyp == 1) tit1.innerHTML = '<p style="margin-left:30px;">' + data[b][1] + '</p>';
							else if(reptyp == 2) tit1.innerHTML = '<p style="margin-left:30px;">' + data[b][4] + '</p>';
							var tit1 = row.insertCell(1);
							var amt = Number(data[b][2]);
							var am = amt - (amt * 2);
							tit1.style.textAlign = "right";
							tit1.innerHTML = am.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit1 = row.insertCell(2);
							tab2subsum = tab2subsum + am;
						}
					}
				}
			}
		}
	}
	//////////////////Adding remaining Heads//////////////
	var remhead = new Array();
	var t = 0;
	for(var i = 0; i < tabhead.length; i++) {
		var comsta = 0;
		for(var j = 0; j < head1.length; j++) {
			if(tabhead[i] == head1[j]) {
				var comsta = 1;
				break;
			}
		}
		if(comsta == 0) {
			remhead[t] = tabhead[i];
			//alert(remhead[t])
			t++;
		}
	}
	for(var a = 0; a < remhead.length; a++) {
		var graamt2 = 0;
		var graamt3 = 0;
		for(var i = 0; i < data.length; i++) {
			if(remhead[a] == data[i][0]) {
				if(data[i][2] > 0) graamt2 = graamt2 + Number(data[i][2]);
				else graamt3 = graamt3 + Number(data[i][2] - (data[i][2] * 2));
			}
		}
		var st = 0;
		var st1 = 0;
		if(!(graamt3 == 0) || (!graamt2 == 0)) {
			for(var j = 0; j < data.length; j++) {
				if(remhead[a] == data[j][0]) {
					if((data[j][3] == "Member Loan") || (data[j][3] == "cashinhan") || (data[j][3] == "closing stock balance")) {
						if(data[j][2] > 0) {
							if((st1 == 0)) {
								var table = document.getElementById("table2");
								if(reptyp == 2) var table = document.getElementById("table5");
								var rowcount1 = table.rows.length;
								var row = table.insertRow(rowcount1);
								var tit1 = row.insertCell(0);
								if(reptyp == 1) tit1.innerHTML = "<b>" + remhead[a] + "</b>";
								else if(reptyp == 2) tit1.innerHTML = "<b>" + data[j][5] + "</b>";
								var tit1 = row.insertCell(1);
								var tit1 = row.insertCell(2);
								tit1.style.textAlign = "right";
								tit1.innerHTML = "<b>" + graamt2.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								tab2heasum = tab2heasum + graamt2;
								st1++;
							}
							var table = document.getElementById("table2");
							if(reptyp == 2) var table = document.getElementById("table5");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							if(reptyp == 1) tit1.innerHTML = '<p style="margin-left:30px;">' + data[j][1] + '</p>';
							else if(reptyp == 2) tit1.innerHTML = '<p style="margin-left:30px;">' + data[j][4] + '</p>';
							var tit1 = row.insertCell(1);
							var amt = Number(data[j][2]);
							tit1.style.textAlign = "right";
							//var am=amt-(amt*2);
							tit1.innerHTML = amt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit1 = row.insertCell(2);
							tab2subsum = tab2subsum + amt;
						}
					} else {
						if((data[j][2] < 0)) { //alert("+"+sta)
							if((st == 0)) {
								var table = document.getElementById("table2");
								if(reptyp == 2) var table = document.getElementById("table5");
								var rowcount1 = table.rows.length;
								var row = table.insertRow(rowcount1);
								var tit1 = row.insertCell(0);
								tit1.innerHTML = "<b>" + remhead[a] + "</b>";
								if(reptyp == 1) tit1.innerHTML = "<b>" + remhead[a] + "</b>";
								else if(reptyp == 2) tit1.innerHTML = "<b>" + data[j][5] + "</b>";
								var tit1 = row.insertCell(1);
								var tit1 = row.insertCell(2);
								tit1.style.textAlign = "right";
								tit1.innerHTML = "<b>" + graamt3.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
								tab2heasum = tab2heasum + graamt3;
								st++;
							}
							var table = document.getElementById("table2");
							if(reptyp == 2) var table = document.getElementById("table5");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							if(reptyp == 1) tit1.innerHTML = '<p style="margin-left:30px;">' + data[j][1] + '</p>';
							else if(reptyp == 2) tit1.innerHTML = '<p style="margin-left:30px;">' + data[j][4] + '</p>';
							var tit1 = row.insertCell(1);
							var amt = Number(data[j][2]);
							var am = amt - (amt * 2);
							tit1.style.textAlign = "right";
							tit1.innerHTML = am.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
							var tit1 = row.insertCell(2);
							tab2subsum = tab2subsum + am;
						}
					}
				}
			}
		}
	}
}
////////////////////////////PRINTING LIABILITIS/ASSETES////////////////////////////////////
function engliaass(reptyp, btnval) {
	var bracod = document.form.bracod.value;
	var dat = document.form.dat.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod != 0) {
		if(btnval == "pdf") var mywin = window.open("");
		xmlhttp.open("GET", "balshecrdr.php?bracod=" + bracod + "&dat=" + dat, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				//alert(xmlhttp.responseText)
				var data1 = xmlhttp.responseText.split("||");
				var data = JSON.parse(data1[0]); //record
				//var cashinhandob=Number(data1[1]);/////////But not used
				//var ide=JSON.parse(data1[3]);  //but not used
				var tabhead = JSON.parse(data1[3]); //Balancesheet table head order
				//alert(data1[3]);
				if((!(data1[1] == 0)) && (!(data1[1] == 0))) {
					var head = JSON.parse(data1[1]); //liabilities order
					var head1 = JSON.parse(data1[2]); //assets order
				} else {
					var head = tabhead; //liabilities order
					var head1 = tabhead; //assets order
				}
				///////////////Calling Liabilities///////////////
				liabilitis(reptyp, head, data, tabhead);
				//alert(head1)
				///////////////////////////Calling Assets/////////////////////////////////////
				assets(reptyp, head1, data, tabhead);
				var table = document.getElementById("table");
				if(reptyp == 2) var table = document.getElementById("table3");
				var rowcount1 = table.rows.length;
				var row = table.insertRow(rowcount1);
				var tit1 = row.insertCell(0);
				//tit1.innerHTML="<div style='height:30px;border-left:6px solid black' color='black'><b>Total: </b></div>";
				tit1.innerHTML = "<table border='1' cellspacing='0' cellpadding='2' class='Blanktable' width='100%'><tr><td style='width:50%'><b><u>Total</b></td><td style='width:25%;align:right'><b>" + tab1subsum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></td><td style='width:25%;align:right'><b>" + tab1heasum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></td>";
				if(reptyp == 2) tit1.innerHTML = "<table border='1' cellspacing='0' cellpadding='2' class='Blanktable' width='100%'><tr><td style='width:50%'><b><u>ಒಟ್ಟು</b></td><td style='width:25%;align:right'><b>" + tab1subsum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></td><td style='width:25%;align:right'><b>" + tab1heasum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></td>";
				var tit1 = row.insertCell(1);
				tit1.innerHTML = "<table border='1' cellspacing='0' cellpadding='2' class='Blanktable' width='100%'><tr><td style='width:50%'><b><u>Total</b></td><td style='width:25%;align:right'><b>" + tab2subsum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></td><td style='width:25%;align:right'><b>" + tab2heasum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></td>";
				if(reptyp == 2) tit1.innerHTML = "<table border='1' cellspacing='0' cellpadding='2' class='Blanktable' width='100%'><tr><td style='width:50%'><b><u>ಒಟ್ಟು</b></td><td style='width:25%;align:right'><b>" + tab2subsum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></td><td style='width:25%;align:right'><b>" + tab2heasum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></td>";
				//////////////Printing///////////////////////////
				var table = document.getElementById("table");
				if(reptyp == 2) var table = document.getElementById("table3");
				table.style.visibility = "visible";
				if(btnval == "pdf") {
					//Pdf
					if(reptyp == 1) {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>BalanceSheet Lia/Ass </font></center><br>');
						mywin.document.write('<hr>');
						mywin.document.write('<div style="margin-left:5%"><b>Branch Code: ' + bracod + '<br>');
						mywin.document.write('<b>Branch Name: ' + branam + '<br>');
						mywin.document.write('<b>Date: ' + dat11 + '</b><br><br>');
					} else if(reptyp == 2) {
						mywin.document.write(text1); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>ಅಢಾವೆ ಪತ್ರಿಕೆ</font></center><br>');
						mywin.document.write('<hr>');
						mywin.document.write('<div style="margin-left:5%"><b>ಬ್ರಾಂಚ್ ಕೋಡ: ' + bracod + '<br>');
						mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
						mywin.document.write('<b>ದಿನಾಂಕ: ' + dat11 + '</b><br><br>');
					}
					mywin.document.write(table.outerHTML + '</div>');
					var table = document.getElementById("table");
					if(reptyp == 2) var table = document.getElementById("table3");
					table.style.visibility = "hidden";
					/* mywin.print();
					mywin.close();  */
				} else if(btnval = "excel") {
					//Excel
					if(reptyp == 1) var html = text + "<br><center><font size='4'><b>BalanceSheet Lia/Ass </font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Date: " + dat11 + "</b><br><br>" + table.outerHTML;
					else if(reptyp == 2) var html = text1 + "<br><center><font size='4'><b>ಅಢಾವೆ ಪತ್ರಿಕೆ</font></center><br>" + "<b>ಬ್ರಾಂಚ್ ಕೋಡ: " + bracod + "<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: " + branamkan + "<br><b>ದಿನಾಂಕ: " + dat11 + "</b><br><br>" + table.outerHTML;
					window.location = URL.createObjectURL(new Blob([html], {
						type: "application/vnd.ms-excel"
					}));
					var table = document.getElementById("table");
					if(reptyp == 2) var table = document.getElementById("table3");
					table.style.visibility = "hidden";
				}
				///////////////Clearing Tables///////////////
				emptytable();
			}
		}
		xmlhttp.send(null);
	}
}
////////////////////////////PRINTING LIABILITIS////////////////////////////////////
function englia(reptyp) {
	var bracod = document.form.bracod.value;
	var dat = document.form.dat.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod != 0) {
		var mywin = window.open("");
		xmlhttp.open("GET", "balshecrdr.php?bracod=" + bracod + "&dat=" + dat, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				//alert(xmlhttp.responseText)
				var data1 = xmlhttp.responseText.split("||");
				var data = JSON.parse(data1[0]);
				//var cashinhandob=Number(data1[1]);/////////But not used
				//var ide=JSON.parse(data1[3]);  //but not used
				var tabhead = JSON.parse(data1[3]); //Balancesheet table head order
				//alert(data1[3]);
				if((!(data1[1] == 0)) && (!(data1[1] == 0))) {
					var head = JSON.parse(data1[1]); //liabilities order
					var head1 = JSON.parse(data1[2]); //assets order
				} else {
					var head = tabhead; //liabilities order
					var head1 = tabhead; //assets order
				}
				///////////////Calling Liabilities///////////////
				liabilitis(reptyp, head, data, tabhead);
				///////////////Adding total/////////////////////////
				var table = document.getElementById("table1");
				if(reptyp == 2) var table = document.getElementById("table4");
				var rowcount1 = table.rows.length;
				var row = table.insertRow(rowcount1);
				var tit1 = row.insertCell(0);
				tit1.innerHTML = "<b><u>Total </b>";
				if(reptyp == 2) tit1.innerHTML = "<b><u>ಒಟ್ಟು</b>";
				var tit1 = row.insertCell(1);
				tit1.style.textAlign = "right";
				tit1.innerHTML = "<b>" + tab1subsum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				var tit1 = row.insertCell(2);
				tit1.style.textAlign = "right";
				tit1.innerHTML = "<b>" + tab1subsum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				//////////////Printing///////////////////////////
				//var mywin=window.open("");
				var table = document.getElementById("table");
				if(reptyp == 2) var table = document.getElementById("table3");
				table.style.visibility = "visible";
				var table1 = document.getElementById("table1");
				if(reptyp == 2) var table1 = document.getElementById("table4");
				if(reptyp == 1) {
					mywin.document.write(text); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4"><b>BalanceSheet Liabities </font></center><br>');
					mywin.document.write('<hr>');
					mywin.document.write('<div style="margin-left:5%"><b>Branch Code: ' + bracod + '<br>');
					mywin.document.write('<b>Branch Name: ' + branam + '<br>');
					mywin.document.write('<b>Date: ' + dat11 + '</b><br><br>');
				} else if(reptyp == 2) {
					mywin.document.write(text1); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4"><b>ಅಢಾವೆ ಪತ್ರಿಕೆಯ ಜವಾಬ್ದಾರಿಗಳು</font></center><br>');
					mywin.document.write('<hr>');
					mywin.document.write('<div style="margin-left:5%"><b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
					mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
					mywin.document.write('<b>ದಿನಾಂಕ: ' + dat11 + '</b><br><br>');
				}
				mywin.document.write("<center>" + table1.outerHTML);
				var table = document.getElementById("table");
				if(reptyp == 2) var table = document.getElementById("table3");
				table.style.visibility = "hidden";
				/* mywin.print();
				mywin.close(); */
				///////////////Clearing Tables///////////////
				emptytable();
			}
		}
		xmlhttp.send(null);
	}
}
////////////////////////////PRINTING ASSETES////////////////////////////////////
function engass(reptyp) {
	var bracod = document.form.bracod.value;
	var dat = document.form.dat.value;
	var branam = document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod != 0) {
		var mywin = window.open("");
		xmlhttp.open("GET", "balshecrdr.php?bracod=" + bracod + "&dat=" + dat, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				//alert(xmlhttp.responseText)
				var data1 = xmlhttp.responseText.split("||");
				var data = JSON.parse(data1[0]);
				//var cashinhandob=Number(data1[1]);/////////But not used
				//var ide=JSON.parse(data1[3]);  //but not used
				var tabhead = JSON.parse(data1[3]); //Balancesheet table head order
				//alert(data1[3]);
				if((!(data1[1] == 0)) && (!(data1[1] == 0))) {
					var head = JSON.parse(data1[1]); //liabilities order
					var head1 = JSON.parse(data1[2]); //assets order
				} else {
					var head = tabhead; //liabilities order
					var head1 = tabhead; //assets order
				}
				///////////////////////////Calling Assets/////////////////////////////////////
				assets(reptyp, head1, data, tabhead);
				///////////////Adding total/////////////////////////
				var table = document.getElementById("table2");
				if(reptyp == 2) var table = document.getElementById("table5");
				var rowcount1 = table.rows.length;
				var row = table.insertRow(rowcount1);
				var tit1 = row.insertCell(0);
				tit1.innerHTML = "<b><u>Total</b>";
				if(reptyp == 2) tit1.innerHTML = "<b><u>ಒಟ್ಟು</b>";
				var tit1 = row.insertCell(1);
				tit1.style.textAlign = "right";
				tit1.innerHTML = "<b>" + tab2subsum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				var tit1 = row.insertCell(2);
				tit1.style.textAlign = "right";
				tit1.innerHTML = "<b>" + tab2heasum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				//////////////Printing///////////////////////////
				//var mywin=window.open("");
				var table = document.getElementById("table");
				if(reptyp == 2) var table = document.getElementById("table3");
				table.style.visibility = "visible";
				var table2 = document.getElementById("table2");
				if(reptyp == 2) var table2 = document.getElementById("table5");
				if(reptyp == 1) {
					mywin.document.write(text); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4"><b>BalanceSheet Assets </font></center><br>');
					mywin.document.write('<hr>');
					mywin.document.write('<div style="margin-left:5%"><b>Branch Code: ' + bracod + '<br>');
					mywin.document.write('<b>Branch Name: ' + branam + '<br>');
					mywin.document.write('<b>Date: ' + dat11 + '</b><br><br>');
				} else if(reptyp == 2) {
					mywin.document.write(text1); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4"><b>ಅಢಾವೆ ಪತ್ರಿಕೆಯ ಆಸ್ತಿಗಳು</font></center><br>');
					mywin.document.write('<hr>');
					mywin.document.write('<div style="margin-left:5%"><b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
					mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
					mywin.document.write('<b>ದಿನಾಂಕ: ' + dat11 + '</b><br><br>');
				}
				mywin.document.write("<center>" + table2.outerHTML);
				var table = document.getElementById("table");
				if(reptyp == 2) var table = document.getElementById("table3");
				table.style.visibility = "hidden";
				/* mywin.print();
				mywin.close(); */
				//Clearing the Table Values
				emptytable();
			}
		}
		xmlhttp.send(null);
	}
}
 </script>
</head>
<body>

<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>


<?php include "formhead.php"; ?>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary">
				  <div class="panel-heading">
					<h3 class="panel-title">
				  <table style="width:100%;margin-left:-1%"><tr><td align="lift">
					<font color="white" size="5">BALANCESHEET</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	
		
<form name="form" >
<table  style="width:10%;margin-top:-2%">
<tr>
<td ><font color="red">*</font><font color="white">Date </font><br>
<input type="date" name="dat" id="dat"  value="<?php echo $_SESSION["logdate"];?>" 
required style="width:180px"></td>
<td>
<?php
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
echo '<br><font color="red">*</font><font color="white">Branch Code</font><br>
<select name="bracod"  id="bracod" onchange="printbranam(this.value)" style="width:170;height:30"/>';
echo '<option value=0></option>';
echo '<option value=-1>Consolidate</option>';
$status=1; //Exist Branch Select
$sql1="select bracod from branchmaster where sta='".$status."' order by bracod";
$sql2="select branameng from branchmaster where sta='".$status."' order by branameng";

$res1=mysqli_query($con,$sql1);
$res2=mysqli_query($con,$sql2);

if($res1)
{
	while($rec1=mysqli_fetch_array($res1))
	{
		echo '<option>'.$rec1[0].'</option>';	
	}
	echo '</select>';
}

echo '<br><br></td>
<td><br>
<font color="red">*</font><font color="white">Branch Name</font><br>
<select name="branam" id="branam" onchange="printbracod(this.value)"  style="width:170;height:30"/>';
echo '<option value=0></option>';
echo '<option value=-1>Consolidate</option>';
if($res2)
{
	while($rec2=mysqli_fetch_array($res2))
	{
		echo '<option>'.$rec2[0].'</option>';	
	}
	echo '</select>';
}
?>
<br><br></td>
<td><center>
<img id="loaimg" style="margin-left:40%;margin-top:10%" />
</td>
</tr>

<tr>
<td colspan="3"><br></td>
</tr>

<tr style="background-color:gray;border-bottom:1px solid #000; border-top:1px solid #000;">
<td colspan="3" style="border-right:1px solid #000;border-left:1px solid #000;"><br>
<center>
<button type="button" onclick="generate()" class="btn btn-info" 
 style="background-color:#172d44;width:170px;height:45px;font-size:20px" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Generate </button>
<br><br>

<button type="button" onclick="englia(1)" class="btn btn-info" style="width:170px;">Show English <br>Liabilities</button>
&nbsp; &nbsp;  
<button type="button" onclick="englia(2)" class="btn btn-info" style="width:172px;">Show Kannada <br>Liabilities</button><br><br>

<button type="button" onclick="engass(1)" class="btn btn-info" style="width:170px;">Show English <br>Assets </button>
&nbsp; &nbsp;  
<button type="button" onclick="engass(2)" class="btn btn-info" style="width:172px;">Show Kannada <br>Assets</button><br><br>


<button type="button" value="pdf" onclick="engliaass(1,this.value)" class="btn btn-info" style="width:170px;">Show English <br>Lia/Ass</button>
&nbsp; &nbsp; 
<button type="button" value="pdf" onclick="engliaass(2,this.value)" class="btn btn-info" style="width:172px;">Show Kannada <br>Lia/Ass</button><br><br>

<button type="button" value="excel" onclick="engliaass(1,this.value)" class="btn btn-info" style="width:170px;">Show English <br>Lia/Ass to Excel</button>
&nbsp; &nbsp; 
<button type="button" value="excel" onclick="engliaass(2,this.value)" class="btn btn-info" style="width:172px;">Show Kannada <br>Lia/Ass to Excel</button>
<br><br>
</td>

<td colspan="3"  style="border-right:1px solid #000;"><center><br>
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button><br><br>
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
<center><table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table" style="margin-right:15%;">
<tr>
<td  style="vertical-align:top">
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table1" >
<tr>
<td colspan="3"><b><center><h3>LIABILITIES</h3></b></td>
</tr>
<tr>
<td></td>
<td><b>Amount</b></td>
<td><b>Head Total</b></td>
</tr>
</table>
</td>

<td style="vertical-align:top">
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table2">
<tr>
<td colspan="3"><b><center><h3>ASSETS</h3></b></td>
</tr>
<tr>
<td></td>
<td><b>Amount</b></td>
<td><b>Head Total</b></td>
</tr>
</table>
</td>
</tr>
</table>
<!----------------Kannada Title-------------------------------------------->
<table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table3" style="margin-right:15%;">
<tr>
<td  style="vertical-align:top">
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table4" >
<tr>
<td colspan="3"><b><center><h3>ಜವಾಬ್ದಾರಿಗಳು</h3></b></td>
</tr>
<tr>
<td></td>
<td><b>ಮೊಬಲಗು</b></td>
<td><b>ಒಟ್ಟು</b></td>
</tr>
</table>
</td>

<td style="vertical-align:top">
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table5">
<tr>
<td colspan="3"><b><center><h3>ಆಸ್ತಿಗಳು</h3></b></td>
</tr>
<tr>
<td></td>
<td><b>ಮೊಬಲಗು</b></td>
<td><b>ಒಟ್ಟು</b></td>
</tr>
</table>
</td>
</tr>
</table>
</center>
</td>
</tr>


</form></center>
</div>
</div>
</div>
</body>
</html>

