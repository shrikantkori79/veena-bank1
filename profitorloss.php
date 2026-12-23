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
			var table4 = document.getElementById("table4");
			table4.style.visibility = "hidden";
			document.form.stadat.focus();
			//////////////Fecting Head names////////////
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
		var dat1;
		var dat2;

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

		//Global Declaration 
		var stadat1;
		var enddat1;

		function generate() {
			var bracod = document.form.bracod.value;
			stadat1 = document.form.stadat.value;
			enddat1 = document.form.enddat.value;
			if(xmlhttp && bracod == -1) {
				//Showing loading image//////////////////
				var reptyp = 1;
				document.getElementById("loaimg").src = "loading_image.gif";
				xmlhttp.open("GET", "conprolosrep.php?bracod=" + bracod + "&dat1=" + stadat1 + "&dat2=" + enddat1 + "&reptyp=" + reptyp, true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						//alert(xmlhttp.responseText);
						document.getElementById("loaimg").src = "";
						var data = xmlhttp.responseText.split("||");
						if(data[0] == "inserted") {
							alert("Genereted Successfully");
						} else if(data[0] == 0) alert("No Record");
						else alert(xmlhttp.responseText);
					}
				}
				xmlhttp.send(null);
			} 
			else if(xmlhttp && bracod != 0) {
				//Showing loading image//////////////////
				var reptyp = 2;
				document.getElementById("loaimg").src = "loading_image.gif";
				xmlhttp.open("GET", "prolosrep.php?bracod=" + bracod + "&dat1=" + stadat1 + "&dat2=" + enddat1 + "&reptyp=" + reptyp, true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						//alert(xmlhttp.responseText);
						document.getElementById("loaimg").src = "";
						var data = xmlhttp.responseText.split("||");
						//document.getElementById("que").innerHTML=data[0];
						if(data[0] == "inserted") {
							alert("Genereted Successfully");
						} else if(data[0] == 0) alert("No Record");
						else alert(xmlhttp.responseText);
					}
				}
				xmlhttp.send(null);
			}
		}

		function onesidprolos(btnval) {
			var bracod = document.form.bracod.value;
			var stadat1 = document.form.stadat.value;
			var enddat1 = document.form.enddat.value;
			var branam = document.form.branam.value;
			//Print Date
			printdate();
			if(xmlhttp && bracod != 0) {
				if(btnval == "engpdf") var mywin = window.open("");
				xmlhttp.open("GET", "proloscrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						// alert(xmlhttp.responseText);
						var data1 = xmlhttp.responseText.split("||");
						if(data1[0] == "no") {
							if(btnval == "engpdf") mywin.close();
							alert("No Profit/Loss");
						} 
						else {
							var data = JSON.parse(data1[0]);
							var table1 = document.getElementById("table3");
							var rowcount1 = table1.rows.length;
							var j = 0;
							for(var i = 0; i <= rowcount1 - 1; i++) {
								table1.deleteRow(j);
							}
							/* var table=document.getElementById("table");
							table.style.visibility="visible"; */
							var ob = 0;
							var table = document.getElementById("table3");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							tit1.innerHTML = "<center><b>Head Name</b>";
							var tit2 = row.insertCell(1);
							tit2.innerHTML = "<center><b>Profit</b>";
							var tit2 = row.insertCell(2);
							tit2.innerHTML = "<center><b>Loss</b>";
							//Dispaying Head wise CR DR
							var recbal = 0;
							var paybal = 0;
							for(var a = 0; a < data.length; a++) {
								var table1 = document.getElementById("table3");
								var rowcount1 = table1.rows.length;
								var row = table1.insertRow(rowcount1);
								var tit1 = row.insertCell(0);
								tit1.innerHTML = data[a][0];
								var tit2 = row.insertCell(1);
								var cash1 = Number(data[a][1]);
								recbal = recbal + cash1;
								tit2.innerHTML = "<p align='right'>" + cash1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",")+"</p>";
								var tit2 = row.insertCell(2);
								var cash2 = Number(data[a][2]);
								paybal = paybal + cash2;
								tit2.innerHTML = "<p align='right'>" + cash2.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",")+"</p>";
							}
							var table1 = document.getElementById("table3");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							tit1.innerHTML = "<b>Total</b>";
							var tit1 = row.insertCell(1);
							tit1.innerHTML = "<b><p align='right'>" + recbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							var tit1 = row.insertCell(1);
							tit1.innerHTML = "<b><p align='right'>" + paybal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							var tot = 0;
							var table1 = document.getElementById("table3");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);
							//tit1.setAttribute('colspan',2);
							if(recbal - paybal > 0) {
								var tit1 = row.insertCell(0);
								tit1.setAttribute('colspan', 2);
								var pro = recbal - paybal;
								tit1.innerHTML = "<b><p align='right'>" + netprofitname + ": " + pro.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
								tot = recbal;
								var tit1 = row.insertCell(1);
							} else if(recbal - paybal <= 0) {
								var tit1 = row.insertCell(0);
								tit1.setAttribute('colspan', 3);
								var los = paybal - recbal;
								tit1.innerHTML = "<b><p align='right'>" + netlossname + ": " + los.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
								tot = paybal;
							}
							var table1 = document.getElementById("table3");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							tit1.innerHTML = "<b>Grand Total";
							var tit1 = row.insertCell(1);
							tit1.innerHTML = "<b><p align='right'>" + tot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							var tit1 = row.insertCell(2);
							tit1.innerHTML = "<b><p align='right'>" + tot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							//////////////Printing///////////////////////////
							//var mywin=window.open("");
							var table = document.getElementById("table3");
							table.style.visibility = "visible";
							if(btnval == "engpdf") {
								mywin.document.write(text); //Header File
								mywin.document.write('<hr>');
								mywin.document.write('<center><font size="4"><b>Profit And Loss</font></center><br>');
								mywin.document.write('<hr>');
								mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
								mywin.document.write('<b>Branch Name: ' + branam + '<br>');
								mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
								mywin.document.write('<center>' + table.outerHTML + '</center>');
								var table = document.getElementById("table3");
								table.style.visibility = "hidden";
								/* mywin.print();
								mywin.close(); */
							} 
							else if(btnval = "engexcel") {
								//Excel
								var html = text + "<br><center><font size='4'><b>Profit And Loss</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
								window.location = URL.createObjectURL(new Blob([html], {
									type: "application/vnd.ms-excel"
								}));
								var table = document.getElementById("table");
								table.style.visibility = "hidden";
							}
							//Clearing the Table Values
							var table1 = document.getElementById("table3");
							var rowcount1 = table1.rows.length;
							var j = 0;
							for(var i = 0; i <= rowcount1 - 1; i++) {
								table1.deleteRow(j);
							}
						}
					}
				}
				xmlhttp.send(null);
			}
		}

		function kanonesidprolos(btnval) {
			var bracod = document.form.bracod.value;
			var stadat1 = document.form.stadat.value;
			var enddat1 = document.form.enddat.value;
			var branam = document.form.branam.value;
			//Print Date
			printdate();
			if(xmlhttp && bracod != 0) {
				if(btnval == "engpdf") var mywin = window.open("");
				xmlhttp.open("GET", "proloscrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						//alert(xmlhttp.responseText);
						var data1 = xmlhttp.responseText.split("||");
						if(data1[0] == "no") {
							if(btnval == "engpdf") mywin.close();
							alert("No Profit/Loss");
						} else {
							var data = JSON.parse(data1[0]);
							var table1 = document.getElementById("table3");
							var rowcount1 = table1.rows.length;
							var j = 0;
							for(var i = 0; i <= rowcount1 - 1; i++) {
								table1.deleteRow(j);
							}
							/* var table=document.getElementById("table");
							table.style.visibility="visible"; */
							var ob = 0;
							var table = document.getElementById("table3");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							tit1.innerHTML = "<center><b>ಹೆಡ್ ಹೆಸರು</b>";
							var tit2 = row.insertCell(1);
							tit2.innerHTML = "<center><b>ಆದಾಯ</b>";
							var tit2 = row.insertCell(2);
							tit2.innerHTML = "<center><b>ಖರ್ಚು</b>";
							//Dispaying Head wise CR DR
							var recbal = 0;
							var paybal = 0;
							for(var a = 0; a < data.length; a++) {
								var table1 = document.getElementById("table3");
								var rowcount1 = table1.rows.length;
								var row = table1.insertRow(rowcount1);
								var tit1 = row.insertCell(0);
								tit1.innerHTML = data[a][3];
								var tit2 = row.insertCell(1);
								var cash1 = Number(data[a][1]);
								recbal = recbal + cash1;
								tit2.innerHTML = "<p align='right'>" + cash1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";
								var tit2 = row.insertCell(2);
								var cash2 = Number(data[a][2]);
								paybal = paybal + cash2;
								tit2.innerHTML = "<p align='right'>" + cash2.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";
							}
							var table1 = document.getElementById("table3");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							tit1.innerHTML = "<b>ಒಟ್ಟು</b>";
							var tit1 = row.insertCell(1);
							tit1.innerHTML = "<b><p align='right'>" + recbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							var tit1 = row.insertCell(1);
							tit1.innerHTML = "<b><p align='right'>" + paybal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							var tot = 0;
							var table1 = document.getElementById("table3");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);
							//tit1.setAttribute('colspan',2);
							if(recbal - paybal > 0) {
								var tit1 = row.insertCell(0);
								tit1.setAttribute('colspan', 2);
								var pro = recbal - paybal;
								tit1.innerHTML = "<b><p align='right'>" + netprofitnamekan + ": " + pro.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
								tot = recbal;
								var tit1 = row.insertCell(1);
							} else if(recbal - paybal <= 0) {
								var tit1 = row.insertCell(0);
								tit1.setAttribute('colspan', 3);
								var los = paybal - recbal;
								tit1.innerHTML = "<b><p align='right'>" + netlossnamekan + ": " + los.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
								tot = paybal;
							}
							var table1 = document.getElementById("table3");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							tit1.innerHTML = "<b>ಒಟ್ಟು ಮೊತ್ತ";
							var tit1 = row.insertCell(1);
							tit1.innerHTML = "<b><p align='right'>" + tot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							var tit1 = row.insertCell(2);
							tit1.innerHTML = "<b><p align='right'>" + tot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							//////////////Printing///////////////////////////
							//var mywin=window.open("");
							var table = document.getElementById("table3");
							table.style.visibility = "visible";
							if(btnval == "engpdf") {
								mywin.document.write(text1); //Header File
								mywin.document.write('<hr>');
								mywin.document.write('<center><font size="4"><b>ಲಾಭ ಮತ್ತು ನಷ್ಟದ ಮಾಹಿತಿ</font></center><br>');
								mywin.document.write('<hr>');
								mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
								mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
								mywin.document.write('<b>ಇಲ್ಲಿಂದ: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
								mywin.document.write('<center>' + table.outerHTML + '</center>');
								var table = document.getElementById("table3");
								table.style.visibility = "hidden";
							} else if(btnval = "engexcel") { //Excel
								var html = text1 + "<br><center><font size='4'><b>ಲಾಭ ಮತ್ತು ನಷ್ಟದ ಮಾಹಿತಿ</font></center><br>" + "<b>ಬ್ರಾಂಚ್ ಕೋಡ್: " + bracod + "<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: " + branam + "<br><b>ಇಲ್ಲಿಂದ: " + dat1 + " ಇಲ್ಲಿಯವರಗೆ: " + dat2 + "</b><br><br>" + table.outerHTML;
								window.location = URL.createObjectURL(new Blob([html], {
									type: "application/vnd.ms-excel"
								}));
								var table = document.getElementById("table");
								table.style.visibility = "hidden";
							}
							//Clearing the Table Values
							var table1 = document.getElementById("table3");
							var rowcount1 = table1.rows.length;
							var j = 0;
							for(var i = 0; i <= rowcount1 - 1; i++) {
								table1.deleteRow(j);
							}
						}
					}
				}
				xmlhttp.send(null);
			}
		}

		function engprolos(reptyp, btnval, banorinv) {
			stadat1 = document.form.stadat.value;
			enddat1 = document.form.enddat.value;
			var bracod = document.form.bracod.value;
			var branam = document.form.branam.value;
			//Print Date
			printdate();
			if(xmlhttp && bracod != 0) {
				if(btnval == "engpdf") var mywin = window.open("");
				if(banorinv == "bank") xmlhttp.open("GET", "proloscrdr.php?", true);
				else xmlhttp.open("GET", "invproloscrdr.php?", true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						// alert(xmlhttp.responseText);
						var data1 = xmlhttp.responseText.split("||");
						if(data1[0] == "no") {
							if(btnval == "engpdf") mywin.close();
							alert("No Profit/Loss");
						} else {
							var data = JSON.parse(data1[0]);
							var prosum = 0;
							var lossum = 0;
							for(var a = 0; a < data.length; a++) {
								if(data[a][1] > 0) {
									var table1 = document.getElementById("table1");
									if(reptyp == 2) var table1 = document.getElementById("table5");
									var rowcount1 = table1.rows.length;
									var row = table1.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									if(reptyp == 1) tit1.innerHTML = data[a][0];
									else if(reptyp == 2) tit1.innerHTML = data[a][3];
									var tit2 = row.insertCell(1);
									var cash = Number(data[a][1]);
									tit2.innerHTML = "<p align='right'>" + cash.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",") +
									"</p>";
									prosum = prosum + cash;
								}
								if(data[a][2] > 0) {
									var table1 = document.getElementById("table2");
									if(reptyp == 2) var table1 = document.getElementById("table6");
									var rowcount1 = table1.rows.length;
									var row = table1.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									if(reptyp == 1) tit1.innerHTML = data[a][0];
									else if(reptyp == 2) tit1.innerHTML = data[a][3];
									var tit2 = row.insertCell(1);
									var cash = Number(data[a][2]);
									tit2.innerHTML = "<p align='right'>" + cash.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";
									lossum = lossum + cash;
								}
							}
							var table1 = document.getElementById("table");
							if(reptyp == 2) var table1 = document.getElementById("table4");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							tit1.innerHTML = "<b><p align='right'>Total Profit: " + prosum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							if(reptyp == 2) tit1.innerHTML = "<b><p align='right'>ಒಟ್ಟು ಆದಾಯ: " + prosum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							var tit2 = row.insertCell(1);
							tit2.innerHTML = "<b><p align='right'>Total Loss: " + lossum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							if(reptyp == 2) tit2.innerHTML = "<b><p align='right'>ಒಟ್ಟು ಖರ್ಚು: " + lossum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							var tot = 0;
							var table1 = document.getElementById("table");
							if(reptyp == 2) var table1 = document.getElementById("table4");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);
							//tit1.setAttribute('colspan',2);
							if(prosum - lossum > 0) {
								var tit1 = row.insertCell(0);
								var tit2 = row.insertCell(1);
								var pro = prosum - lossum;
								if(reptyp == 1) tit2.innerHTML = "<b><p align='right'>" + netprofitname + ": " + pro.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
								else if(reptyp == 2) tit2.innerHTML = "<b><p align='right'>" + netprofitnamekan + ": " + pro.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
								tot = prosum;
							} else if(prosum - lossum <= 0) {
								var tit1 = row.insertCell(0);
								var tit2 = row.insertCell(1);
								var los = lossum - prosum;
								if(reptyp == 1) tit1.innerHTML = "<b><p align='right'>" + netlossname + ": " + los.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
								else if(reptyp == 2) tit1.innerHTML = "<b><p align='right'>" + netlossnamekan + ": " + los.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
								tot = lossum;
							}
							var table1 = document.getElementById("table");
							if(reptyp == 2) var table1 = document.getElementById("table4");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							tit1.innerHTML = "<b><p align='right'>Total: " + tot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							if(reptyp == 2) tit1.innerHTML = "<b><p align='right'>ಒಟ್ಟು: " + tot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							var tit1 = row.insertCell(1);
							tit1.innerHTML = "<b><p align='right'>Total: " + tot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							if(reptyp == 2) tit1.innerHTML = "<b><p align='right'>ಒಟ್ಟು: " + tot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							//////////////Printing///////////////////////////
							//var mywin=window.open("");
							var table = document.getElementById("table");
							if(reptyp == 2) var table = document.getElementById("table4");
							table.style.visibility = "visible";
							if(btnval == "engpdf") {
								if(reptyp == 1) {
									mywin.document.write(text); //Header File
									mywin.document.write('<hr>');
									mywin.document.write('<center><font size="4"><b>Profit/Loss Details</font></center><br>');
									mywin.document.write('<hr>');
									mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
									mywin.document.write('<b>Branch Name: ' + branam + '<br>');
									mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
									var table = document.getElementById("table");
								} else if(reptyp == 2) {
									var table = document.getElementById("table4");
									mywin.document.write(text1); //Header File
									mywin.document.write('<hr>');
									mywin.document.write('<center><font size="4"><b>ಲಾಭ ಮತ್ತು ನಷ್ಟದ ಮಾಹಿತಿ</font></center><br>');
									mywin.document.write('<hr>');
									mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
									mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
									mywin.document.write('<b>ಇಲ್ಲಿಂದ: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
								}
								mywin.document.write('<center>' + table.outerHTML + '</center>');
								table.style.visibility = "hidden";
							} else if(btnval = "engexcel") { //Excel
								if(reptyp == 1) {
									var html = text + "<br><center><font size='4'><b>Profit/Loss Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
									window.location = URL.createObjectURL(new Blob([html], {
										type: "application/vnd.ms-excel"
									}));
									var table = document.getElementById("table");
								} else if(reptyp == 2) {
									var html = text1 + "<br><center><font size='4'><b>ಲಾಭ ಮತ್ತು ನಷ್ಟದ ಮಾಹಿತಿ</font></center><br>" + "<b>ಬ್ರಾಂಚ್ ಕೋಡ್: " + bracod + "<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: " + branamkan + "<br><b>ಇಲ್ಲಿಂದ: " + dat1 + " ಇಲ್ಲಿಯವರಗೆ: " + dat2 + "</b><br><br>" + table.outerHTML;
									window.location = URL.createObjectURL(new Blob([html], {
										type: "application/vnd.ms-excel"
									}));
									var table = document.getElementById("table4");
								}
								table.style.visibility = "hidden";
							}
							//Clearing the Table Values
							var table1 = document.getElementById("table1");
							if(reptyp == 2) var table1 = document.getElementById("table5");
							var rowcount1 = table1.rows.length;
							var j = 1;
							for(var i = 1; i <= rowcount1 - 1; i++) {
								table1.deleteRow(j);
							}
							var table1 = document.getElementById("table2");
							if(reptyp == 2) var table1 = document.getElementById("table6");
							var rowcount1 = table1.rows.length;
							var j = 1;
							for(var i = 1; i <= rowcount1 - 1; i++) {
								table1.deleteRow(j);
							}
							var table1 = document.getElementById("table");
							if(reptyp == 2) var table1 = document.getElementById("table4");
							var rowcount1 = table1.rows.length;
							var j = 1;
							for(var i = 1; i <= rowcount1 - 1; i++) {
								table1.deleteRow(j);
							}
						}
					}
				}
				xmlhttp.send(null);
			}
		}

		function engpro(reptyp) {
			stadat1 = document.form.stadat.value;
			enddat1 = document.form.enddat.value;
			var bracod = document.form.bracod.value;
			var branam = document.form.branam.value;
			//Print Date
			printdate();
			if(xmlhttp && bracod != 0) {
				var mywin = window.open("");
				xmlhttp.open("GET", "proloscr.php?", true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						//alert(xmlhttp.responseText);
						var data1 = xmlhttp.responseText.split("||");
						if(data1[0] == "no") {
							mywin.close();
							alert("No Profit");
						} else {
							var data = JSON.parse(data1[0]);
							var prosum = 0;
							for(var a = 0; a < data.length; a++) {
								if(data[a][1] > 0) {
									var table1 = document.getElementById("table1");
									if(reptyp == 2) var table1 = document.getElementById("table5");
									var rowcount1 = table1.rows.length;
									var row = table1.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									if(reptyp == 1) tit1.innerHTML = data[a][0];
									else if(reptyp == 2) tit1.innerHTML = data[a][2];
									var tit2 = row.insertCell(1);
									var cash = Number(data[a][1]);
									tit2.innerHTML = "<p align='right'>" + cash.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";
									prosum = prosum + cash;
								}
							}
							var table1 = document.getElementById("table1");
							if(reptyp == 2) var table1 = document.getElementById("table5");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							tit1.setAttribute('colspan', 2);
							tit1.innerHTML = "<b><p align='right'>Total Profit: " + prosum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							if(reptyp == 2) tit1.innerHTML = "<b><p align='right'>ಒಟ್ಟು ಆದಾಯ: " + prosum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							//////////////Printing///////////////////////////
							//var mywin=window.open("");
							var table = document.getElementById("table");
							if(reptyp == 2) var table = document.getElementById("table4");
							table.style.visibility = "visible";
							if(reptyp == 1) {
								var table1 = document.getElementById("table1");
								mywin.document.write(text); //Header File
								mywin.document.write('<hr>');
								mywin.document.write('<center><font size="4"><b>Profit Details</font></center><br>');
								mywin.document.write('<hr>');
								mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
								mywin.document.write('<b>Branch Name: ' + branam + '<br>');
								mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
								var table = document.getElementById("table");
							}
							if(reptyp == 2) {
								var table1 = document.getElementById("table5");
								mywin.document.write(text1); //Header File
								mywin.document.write('<hr>');
								mywin.document.write('<center><font size="4"><b>ಲಾಭದ  ಮಾಹಿತಿ</font></center><br>');
								mywin.document.write('<hr>');
								mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
								mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
								mywin.document.write('<b>ಇಲ್ಲಿಂದ: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
								var table = document.getElementById("table4");
							}
							mywin.document.write('<center>' + table1.outerHTML + '</center>');
							table.style.visibility = "hidden";
							//Clearing the Table Values
							var table1 = document.getElementById("table1");
							if(reptyp == 2) var table1 = document.getElementById("table5");
							var rowcount1 = table1.rows.length;
							var j = 1;
							for(var i = 1; i <= rowcount1 - 1; i++) {
								table1.deleteRow(j);
							}
						}
					}
				}
				xmlhttp.send(null);
			}
		}

		function englos(reptyp) {
			stadat1 = document.form.stadat.value;
			enddat1 = document.form.enddat.value;
			var bracod = document.form.bracod.value;
			var branam = document.form.branam.value;
			//Print Date
			printdate();
			if(xmlhttp && bracod != 0) {
				var mywin = window.open("");
				xmlhttp.open("GET", "prolosdr.php?", true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						//alert(xmlhttp.responseText);
						var data1 = xmlhttp.responseText.split("||");
						if(data1[0] == "no") {
							mywin.close();
							alert("No Loss");
						} else {
							var data = JSON.parse(data1[0]);
							var lossum = 0;
							for(var a = 0; a < data.length; a++) {
								if(data[a][1] > 0) {
									var table1 = document.getElementById("table2");
									if(reptyp == 2) var table1 = document.getElementById("table6");
									var rowcount1 = table1.rows.length;
									var row = table1.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									if(reptyp == 1) tit1.innerHTML = data[a][0];
									else if(reptyp == 2) tit1.innerHTML = data[a][2];
									var tit2 = row.insertCell(1);
									var cash = Number(data[a][1]);
									tit2.innerHTML = "<p align='right'>" + cash.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";
									lossum = lossum + cash;
								}
							}
							var table1 = document.getElementById("table2");
							if(reptyp == 2) var table1 = document.getElementById("table6");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							tit1.setAttribute('colspan', 2);
							tit1.innerHTML = "<b><p align='right'>Total Loss: " + lossum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							if(reptyp == 2) tit1.innerHTML = "<b><p align='right'>ಒಟ್ಟು ಖರ್ಚು: " + lossum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
							//////////////Printing///////////////////////////
							//var mywin=window.open("");
							var table = document.getElementById("table");
							if(reptyp == 2) var table = document.getElementById("table4");
							table.style.visibility = "visible";
							if(reptyp == 1) {
								var table1 = document.getElementById("table2");
								mywin.document.write(text); //Header File
								mywin.document.write('<hr>');
								mywin.document.write('<center><font size="4"><b>Profit Details</font></center><br>');
								mywin.document.write('<hr>');
								mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
								mywin.document.write('<b>Branch Name: ' + branam + '<br>');
								mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
								var table = document.getElementById("table");
							}
							if(reptyp == 2) {
								var table1 = document.getElementById("table6");
								mywin.document.write(text1); //Header File
								mywin.document.write('<hr>');
								mywin.document.write('<center><font size="4"><b>ಲಾಭದ  ಮಾಹಿತಿ</font></center><br>');
								mywin.document.write('<hr>');
								mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: ' + bracod + '<br>');
								mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: ' + branamkan + '<br>');
								mywin.document.write('<b>ಇಲ್ಲಿಂದ: ' + dat1 + ' ಇಲ್ಲಿಯವರಗೆ: ' + dat2 + '</b><br><br>');
								var table = document.getElementById("table4");
							}
							mywin.document.write('<center>' + table1.outerHTML + '</center>');
							table.style.visibility = "hidden";
							//Clearing the Table Values
							var table1 = document.getElementById("table2");
							if(reptyp == 2) var table1 = document.getElementById("table6");
							var rowcount1 = table1.rows.length;
							var j = 1;
							for(var i = 1; i <= rowcount1 - 1; i++) {
								table1.deleteRow(j);
							}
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
									<font color="white" size="5">PROFIT LOSS</font>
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
		
<form name="form" >
<table style="width:10%">
	<?php
		//Including Start Date ,End date,Branch Code and Branch Name 
		include 'bracodnam.php';
	?>

	<tr>
		<td colspan="3"><div id="que"></div><br></td>
	</tr>

<tr style="background-color:gray;border-bottom:1px solid #000; border-top:1px solid #000;">
	<td colspan="3" style="border-right:1px solid #000;border-left:1px solid #000;"><br>
		<center>
			<button type="button" onclick="generate()" class="btn btn-info" 
			style="background-color:#172d44;width:170px;height:45px;font-size:20px" 
			onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
			onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white"> Generate </button>
			<br><br>&nbsp; 

			<button type="button" onclick="engpro(1)" class="btn btn-info" style="width:143px;" >Show English  <br> Profit</button>
			&nbsp; &nbsp;

			<button type="button" onclick="engpro(2)" class="btn btn-info" style="width:143px;">Show Kannada  <br>Profit</button><br><br>
				&nbsp; 

			<button type="button" onclick="englos(1)" class="btn btn-info" style="width:143px;">Show English  <br>Loss </button>
				&nbsp; &nbsp;

			<button type="button" onclick="englos(2)" class="btn btn-info"  style="width:143px;">Show Kannada  <br>Loss</button><br><br>
			&nbsp; 

			<button type="button" value="engpdf" onclick="engprolos(1,this.value,'bank')" class="btn btn-info" 
			style="width:143px;">Show English <br> Profit/Loss</button> &nbsp; &nbsp;

			<button type="button" onclick="engprolos(2,this.value,'bank')" value="engpdf" class="btn btn-info" 
			style="width:143px;">Show Kannada <br> Profit/Loss</button><br><br> &nbsp; 

			<button type="button" value="engpdf" onclick="engprolos(1,this.value,'inv')" class="btn btn-info" 
			style="width:143px;">Show English <br>Inventory Profit/Loss</button>
			&nbsp; &nbsp;

			<button type="button" onclick="engprolos(2,this.value,'inv')" value="engpdf" class="btn btn-info" 
			style="width:143px;">Show Kannada <br>Inventory Profit/Loss</button><br><br>&nbsp; 

			<button type="button" value="engexcel" onclick="engprolos(1,this.value,'bank')" class="btn btn-info" 
			style="width:143px;">Show English <br>Profit/Loss to Excel</button>&nbsp; &nbsp; 

			<button type="button" value="engexcel" onclick="engprolos(2,this.value,'bank')" class="btn btn-info" 
			style="width:143px;">Show Kannada <br>Profit/Loss to Excel</button>
			<br><br>&nbsp;

			<button type="button" value="engpdf" onclick="onesidprolos(this.value)" class="btn btn-info" 
			style="width:143px;">Show Eng one Side<br>Profit/Loss </button>
			&nbsp; &nbsp; 

			<button type="button" value="engexcel" onclick="onesidprolos(this.value)" class="btn btn-info" 
			style="width:143px;">Show Eng one Side <br>Profit/Loss to Excel</button>
			<br><br>&nbsp;

			<button type="button" value="engpdf" onclick="kanonesidprolos(this.value)" class="btn btn-info" 
			style="width:143px;">Show Kan one Side<br>Profit/Loss </button>
			&nbsp; &nbsp; 

			<button type="button" value="engexcel" onclick="kanonesidprolos(this.value)" class="btn btn-info" 
			style="width:143px;">Show Kan one Side <br>Profit/Loss to Excel</button>
			<br><br>
		</center>
	</td>
<td colspan="3"  style="border-right:1px solid #000;">
<center><br>
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button><br><br>
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
<table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table">
<tr>
	<td  style="vertical-align:top">
		<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table1">
			<tr>
				<td><b><center>Profit Head</center></b></td>
				<td><b><center>Amount</center></b></td>
			</tr>
		</table>
	</td>

<td style="vertical-align:top" >
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table2">
<tr>
<td><b><center>Loss Head</center></b></td>
<td><b><center>Amount</center></b></td>
</tr>
</table>
</td>
</tr>
</table>
<table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table3">
</table>
<!----------------Kannada Title-------------------------------------------->
<table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table4">
<tr>
<td  style="vertical-align:top">
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table5">
<tr>
<td><b><center>ಆದಾಯ</center></b></td>
<td><b><center>ಮೊಬಲಗು</center></b></td>
</tr>
</table>
</td>

<td style="vertical-align:top" >
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table6">
<tr>
<td><b><center>ಖರ್ಚು</center></b></td>
<td><b><center>ಮೊಬಲಗು</center></b></td>
</tr>
</table>
</td>
</tr>
</table>
</td>
</tr>


</form></center>
</div>
</div>
</div>
</body>
</html>