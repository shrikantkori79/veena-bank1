<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
?>
<html >
<head>
<meta http-equiv="Content-Type" content="text/html;charset=utf-8"/>
<script src='js/jquery/jquery-1.7.1.min.js' type='text/javascript'></script>
<script  src="jsPDF-1.3.2\jsPDF-1.3.2\libs\png_support\png.js"></script>
<script  src="jsPDF-1.3.2\jsPDF-1.3.2\libs\png_support\zlib.js"></script>

<script  src="jsPDF-1.3.2\jsPDF-1.3.2\jspdf.js"></script>
<script  src="jsPDF-1.3.2\jsPDF-1.3.2\dist\jspdf.min.js"></script>

<script src='../../dist/jspdf.debug.js'></script>
	<script src='../../libs/html2pdf.js'></script>

<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<!--<script src="bracodnam.js"></script>--->
<script src="header.js"></script>
<script src="name&idfetch1.js"></script> <!--including printing cusnam and cusid------>
<script>
	window.onload = function(e) {
		window.history.forward(0);
		var table = document.getElementById("table1");
		table.style.visibility = "hidden";
		document.form.stadat.focus();
		document.getElementById("exportreport").style.visibility = "hidden";
	};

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
	var branamkan;

	function printbranam(bracod) {
		var xmlhttp = newobject();
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		//alert(bracod)
		if(bracod == -1) document.form.branam.value = -1;
		else if(xmlhttp) {
			xmlhttp.open("GET", "branamfetch.php?bcode=" + bracod + "&stadat=" + stadat + "&enddat=" + enddat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText)
					var select1 = document.getElementById("cusidlist");
					select1.options.length = 0;
					select1.options[select1.options.length] = new Option("", 0);
					var select2 = document.getElementById("cusnamlist");
					select2.options.length = 0;
					select2.options[select2.options.length] = new Option("", 0);
					var data = xmlhttp.responseText.split("||");
					if(data[0] == "incorrect") {
						//alert("Branch Code not exist");
						document.form.bracod.value = "";
						document.form.branam.value = "";
						document.form.bracod.focus();
					} else {
						//alert(data);
						document.form.branam.value = data[0];
						branamkan = data[13]; //Branch Kannada Name
						var cusid = JSON.parse(data[1]);
						var cusnam = JSON.parse(data[2]);
						//Displaying Cusis and cusnam in Datalist
						for(var i = 0; i < (cusid.length); i++) {
							select1.options[select1.options.length] = new Option(cusid[i], cusid[i]);
						}
						for(var j = 0; j < (cusnam.length); j++) {
							select2.options[select2.options.length] = new Option(cusnam[j], cusnam[j]);
						}
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	function printbracod(branam) {
		var xmlhttp = newobject();
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		if(branam == -1) document.form.bracod.value = -1;
		else if(xmlhttp) {
			xmlhttp.open("GET", "bracodefetch.php?branam=" + branam + "&stadat=" + stadat + "&enddat=" + enddat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					var select1 = document.getElementById("cusidlist");
					select1.options.length = 0;
					select1.options[select1.options.length] = new Option("", 0);
					var select2 = document.getElementById("cusnamlist");
					select2.options.length = 0;
					select2.options[select2.options.length] = new Option("", 0);
					var data = xmlhttp.responseText.split("||");
					if(data[0] == "incorrect") {
						//alert("Branch Name not exist");
						document.form.bracod.value = "";
						document.form.branam.value = "";
						document.form.bracod.focus();
					} else {
						document.form.bracod.value = data[0];
						var cusid = JSON.parse(data[1]);
						var cusnam = JSON.parse(data[2]);
						//Displaying Cusis and cusnam in Datalist
						for(var i = 0; i < (cusid.length); i++) {
							select1.options[select1.options.length] = new Option(cusid[i], cusid[i]);
						}
						for(var j = 0; j < (cusnam.length); j++) {
							select2.options[select2.options.length] = new Option(cusnam[j], cusnam[j]);
						}
					}
				}
			}
			xmlhttp.send(null);
		}
	}
	//Global Customer Data
	/* function generate()
	{
		var stadat=document.form.stadat.value;
		var enddat=document.form.enddat.value;
		var bracod=document.form.bracod.value;
		var xmlhttp=newobject();
				if(xmlhttp && bracod)
				{ 
					xmlhttp.open("GET","cusinfofetch.php?stadat="+stadat+
					"&enddat="+enddat+"&bracod="+bracod,true);
					xmlhttp.onreadystatechange=function()
					{
						if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
						{
							//alert(xmlhttp.responseText);
							if(xmlhttp.responseText=="incorrect")
								alert("no records");
							else 
							{
								alert("Generated Successfully");
								cusdata=JSON.parse(xmlhttp.responseText);
								alert(cusdata);
							}
						}	
					}
						xmlhttp.send(null);
				}
	} */

	function checkdate() {
		var stadat = new Date(document.form.stadat.value);
		var enddat = new Date(document.form.enddat.value);
		if(enddat < stadat) {
			alert("End Date Should Be Greater Than Star Date");
			document.form.enddat.value = document.form.stadat.value;
		}
	}

	//Global Customer Data
	var cusdata;
	var data;
	var pla;
	var cas;
	var occ;
	var pri;
	var qua;
	var xmlhttp = newobject();

	function generate() {
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		var bracod = document.form.bracod.value;
		if(xmlhttp && bracod) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "cusinfofetch.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					// alert(xmlhttp.responseText);
					document.getElementById("loaimg").src = "";
					if(xmlhttp.responseText == "incorrect") {
						alert("no records");
						cusdata = "";
					} else {
						alert("Generated Successfully");
						data = xmlhttp.responseText.split("||");
						//alert(data[0])
						cusdata = JSON.parse(data[0]);
						pla = JSON.parse(data[1]);
						occ = JSON.parse(data[2]);
						cas = JSON.parse(data[3]);
						pri = JSON.parse(data[4]);
						qua = JSON.parse(data[5]);
					}
				}
			}
			xmlhttp.send(null);
		}
	}


	function genenglis() {
		var table1 = document.getElementById("table1");
		var rowcount = table1.rows.length;
		var stadat = new Date(document.form.stadat.value);
		var staday = stadat.getUTCDate();
		var stamon = stadat.getUTCMonth();
		var stayea = stadat.getUTCFullYear();
		//alert(staday+"+"+stamon+"+"+stayea);
		var enddat = new Date(document.form.enddat.value);
		var endday = enddat.getUTCDate();
		var endmon = enddat.getUTCMonth();
		var endyea = enddat.getUTCFullYear();
		var bracod = document.form.bracod.value;
		var branam = document.form.branam.value;
		var cnt1 = 1;
		//alert(cusdata);
		//var cusdata=generate();
		table1.style.visibility = "visible";
		for(var i = 0; i < cusdata.length; i++) {
			var row = table1.insertRow(rowcount + i);
			var cell1 = row.insertCell(0);
			cell1.innerHTML = cnt1;
			var cell2 = row.insertCell(1);
			cell2.innerHTML = cusdata[i][4]; //date
			var cell3 = row.insertCell(2);
			cell3.innerHTML = cusdata[i][3]; //cusid
			var cell4 = row.insertCell(3);
			cell4.innerHTML = cusdata[i][5]; //cusnam
			var cell5 = row.insertCell(4);
			cell5.innerHTML = cusdata[i][6]; //dob
			var cell6 = row.insertCell(5);
			cell6.innerHTML = cusdata[i][7]; //place
			var cell7 = row.insertCell(6);
			cell7.innerHTML = cusdata[i][8]; //occ
			var cell8 = row.insertCell(7);
			cell8.innerHTML = cusdata[i][9]; //cast
			var cell9 = row.insertCell(8);
			cell9.innerHTML = cusdata[i][10]; //pri
			var cell10 = row.insertCell(9);
			var gen
			if(cusdata[i][11] == 1) gen = "Male";
			else if(cusdata[i][11] == 2) gen = "Female";
			else gen = 0;
			cell10.innerHTML = gen;
			var cell11 = row.insertCell(10);
			cell11.innerHTML = cusdata[i][12]; //qual
			var cell12 = row.insertCell(11);
			cell12.innerHTML = cusdata[i][13]; //mobno
			var cell13 = row.insertCell(12);
			cell13.innerHTML = cusdata[i][15]; //pancarnum
			var cell14 = row.insertCell(13);
			cell14.innerHTML = cusdata[i][16]; //aadcarnum
			var cell14 = row.insertCell(14);
			cell14.innerHTML = cusdata[i][14]; //dcc acc.no
			cnt1++;
		}
		var mywin = window.open("");
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Customer Details</font></center><br>');
		mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		mywin.document.write('<b>Branch Name: ' + branam + '<br>');
		mywin.document.write('<b>From: ' + staday + '/' + (stamon + 1) + '/' + stayea + ' To: ' + endday + '/' + (endmon + 1) + '/' + endyea + '</b><br><br>');
		mywin.document.write(table1.outerHTML);
		/* mywin.print();
		mywin.close();  */
		//excel
		//setTimeout(function()
		//{
		var html = text + "<br><center><font size='4'><b>Customer Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + staday + "/" + (stamon + 1) + "/" + stayea + " To: " + endday + "/" + (endmon + 1) + "/" + endyea + "</b><br><br>" + table1.outerHTML;
		var blob = new Blob([html], {
			type: "application/vnd.ms-excel"
		});
		var blobUrl = URL.createObjectURL(blob);
		window.location = blobUrl;
		//window.open('data:application/vnd.ms-excel,'+encodeURIComponent(myBlob));
		//},5600);
		//JSPDF Code
		/* var doc = new jsPDF();
		doc.text(20, 20, 'Hello world!');
		doc.text(20, 30, 'This is client-side Javascript, pumping out a PDF.');
		doc.addPage();
		doc.text(20, 20, 'Do you like that?');
		doc.fromHTML(table);

		doc.save('Test.pdf'); */
		var table = document.getElementById("table1");
		table.style.visibility = "hidden";
		//Clearing the Table Values
		var table1 = document.getElementById("table1");
		var rowcount1 = table1.rows.length;
		var j = 1;
		for(var i = 1; i <= rowcount1 - 1; i++) {
			table1.deleteRow(j);
		}
	}

	function genkanlis() {
		var table1 = document.getElementById("table1");
		var rowcount = table1.rows.length;
		var cnt1 = 1;
		var stadat = new Date(document.form.stadat.value);
		var staday = stadat.getUTCDate();
		var stamon = stadat.getUTCMonth();
		var stayea = stadat.getUTCFullYear();
		var enddat = new Date(document.form.enddat.value);
		var endday = enddat.getUTCDate();
		var endmon = enddat.getUTCMonth();
		var endyea = enddat.getUTCFullYear();
		var bracod = document.form.bracod.value;
		//alert(cusdata);
		//var cusdata=generate();
		for(var i = 0; i < cusdata.length; i++) {
			var row = table1.insertRow(rowcount + i);
			var cell1 = row.insertCell(0);
			cell1.innerHTML = cnt1;
			var cell2 = row.insertCell(1);
			cell2.innerHTML = cusdata[i][4];
			var cell3 = row.insertCell(2);
			cell3.innerHTML = cusdata[i][3];
			var cell4 = row.insertCell(3);
			cell4.innerHTML = cusdata[i][22]; //cusnamkan
			var cell5 = row.insertCell(4);
			cell5.innerHTML = cusdata[i][6];
			var cell6 = row.insertCell(5);
			cell6.innerHTML = pla[i];
			var cell7 = row.insertCell(6);
			cell7.innerHTML = occ[i];
			var cell8 = row.insertCell(7);
			cell8.innerHTML = cas[i];
			var cell9 = row.insertCell(8);
			cell9.innerHTML = pri[i];
			var cell10 = row.insertCell(9);
			var gen
			if(cusdata[i][11] == 1) gen = "ಗಂಡು";
			else if(cusdata[i][11] == 2) gen = "ಹೆಣ್ಣು";
			else gen = 0;
			cell10.innerHTML = gen;
			var cell11 = row.insertCell(10);
			cell11.innerHTML = qua[i];
			var cell12 = row.insertCell(11);
			cell12.innerHTML = cusdata[i][13];
			var cell13 = row.insertCell(12);
			cell13.innerHTML = cusdata[i][15];
			var cell14 = row.insertCell(13);
			cell14.innerHTML = cusdata[i][16];
			var cell14 = row.insertCell(14);
			cell14.innerHTML = cusdata[i][14]; //dcc acc.no
			cnt1++;
		}
		var mywin = window.open("");
		var table = document.getElementById("table1");
		table.style.visibility = "visible";
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>ಸದಸ್ಯರ ಮಾಹಿತಿ</font></center><br>');
		mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		mywin.document.write('<b>Branch Name: ' + branamkan + '<br>');
		mywin.document.write('<b>From: ' + staday + '/' + (stamon + 1) + '/' + stayea + ' To: ' + endday + '/' + (endmon + 1) + '/' + endyea + '</b><br><br>');
		mywin.document.write(table.outerHTML);
		/* mywin.print();
		mywin.close();  */
		//excel
		var html = text + "<br><center><font size='4'><b>ಸದಸ್ಯರ ಮಾಹಿತಿ</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branamkan + "<br><b>From: " + staday + "/" + (stamon + 1) + "/" + stayea + " To: " + endday + "/" + (endmon + 1) + "/" + endyea + "</b><br><br>" + table.outerHTML;
		var blob = new Blob([html], {
			type: "application/vnd.ms-excel"
		});
		var blobUrl = URL.createObjectURL(blob);
		window.location = blobUrl;
		//window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html)); 
		var table = document.getElementById("table1");
		table.style.visibility = "hidden";
		//Clearing the Table Values
		var table1 = document.getElementById("table1");
		var rowcount1 = table1.rows.length;
		var j = 1;
		for(var i = 1; i <= rowcount1 - 1; i++) {
			table1.deleteRow(j);
		}
	}

	function gencusideeng() {
		//fecthing Customer Identity Information
		var bracod = document.form.bracod.value;
		var cusid = document.form.cusid.value;
		var cusnam = document.form.cusnam.value;
		if(xmlhttp && bracod) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			var mywin = window.open("");
			xmlhttp.open("GET", "cusinfoidefetch.php?bracod=" + bracod + "&cusid=" + cusid, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					document.getElementById("loaimg").src = "";
					if(xmlhttp.responseText == "incorrect") {
						mywin.close();
						alert("no records");
					} else {
						//alert("Generated Successfully");
						var data = xmlhttp.responseText.split("||");
						var cuside = JSON.parse(data[0]);
						var photo = JSON.parse(data[1]);
						//alert(data[1])							
						//Printing Report
						var cusid = document.form.cusid.value;
						var cusnam = document.form.cusnam.value;
						mywin.document.write(text);
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>Customer Identity Card</font></center>');
						//mywin.document.write('<img src="1tara.jpg" height="100px" width="200px" onload="window.print();window.close();"/>');
						mywin.document.write('<hr>');
						//mywin.document.write(cusnam);
						for(var i = 0; i < cuside.length; i++) {
							var gen;
							if(cuside[i][11] == 1) gen = "Male";
							else if(cuside[i][11] == 2) gen = "Female";
							else gen = 0;
							var stadat = new Date(cuside[i][4]);
							var staday = stadat.getUTCDate();
							var stamon = stadat.getUTCMonth();
							var stayea = stadat.getUTCFullYear();
							mywin.document.write('<table ><tr><td colspan="3"><img src="' + photo[i] + '" height="100px" width="200px" /></td></tr>');
							mywin.document.write("<tr><td><br><b>Customer ID: </b>" + cusid + "</td><td colspan='2'><br><b>Customer Name: </b>" + cusnam + "</td></tr>");
							mywin.document.write("<tr><td><b>Place: </b>" + cuside[i][7] + "</td><td><b>Caste: </b>" + cuside[i][9] + "</td><td><b>Category: </b>" + cuside[i][10] + "</td></tr>" + "<tr><td><b> Gender: </b>" + gen + "</td><td><b> Mobile No: </b>" + cuside[i][13] + "</td><td><b> Joining Date: </b>" + staday + '/' + (stamon + 1) + '/' + stayea + '</td></tr></table>');
							//MS.WORD
							var html = text + "<br><center><font size='4'><b>Customer Identity Card</font></center><br>" + "<table width='50%'><tr><td colspan='3'><img src=" + photo[i] + " height='10px' width='20px'/></td></tr>" + "<tr><td width='15%'><br><b>Customer ID: </b>" + cusid + "</td><td colspan='2' width='50%'><br><b>Customer Name: </b>" + cusnam + "</td></tr>" + "<tr><td><b>Place: </b>" + cuside[i][7] + "</td><td><b>Caste: </b>" + cuside[i][9] + "</td><td><b>Category </b>" + cuside[i][10] + "</td></tr>" + "<tr><td><b> Gender: </b>" + gen + "</td><td><b> Mobile No: </b>" + cuside[i][13] + "</td><td><b> Joining Date: </b>" + staday + '/' + (stamon + 1) + '/' + stayea + '</td></tr></table>';
							window.open('data:application/msword,' + encodeURIComponent(html));
						}
						//mywin.document.write('<button  onclick="window.print()">Print');
						/* setTimeout(function(){mywin.print();},10);
						setTimeout(function(){mywin.close();},10); */
					}
				}
			}
		}
		xmlhttp.send(null);
	}

	function gencusidekan() {
		//fecthing Customer Identity Information
		var bracod = document.form.bracod.value;
		var cusid = document.form.cusid.value;
		var cusnam = document.form.cusnam.value;
		if(xmlhttp && bracod) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			var mywin = window.open("");
			xmlhttp.open("GET", "cusidekanfetch.php?bracod=" + bracod + "&cusid=" + cusid, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					document.getElementById("loaimg").src = "";
					//alert(xmlhttp.responseText);
					if(xmlhttp.responseText == "incorrect") {
						mywin.close();
						alert("no records");
					} else {
						//alert("Generated Successfully");
						var data = xmlhttp.responseText.split("||");
						var cuside = JSON.parse(data[0]);
						var pla = JSON.parse(data[1]);
						var occ = JSON.parse(data[2]);
						var cas = JSON.parse(data[3]);
						var pri = JSON.parse(data[4]);
						var qua = JSON.parse(data[5]);
						var photo = JSON.parse(data[6]);
						//Displaying Report
						var cusid = document.form.cusid.value;
						mywin.document.write(text);
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>ಸದಸ್ಯರ ಗುರಿತಿನ ಚೀಟಿ</font></center>');
						mywin.document.write('<hr>');
						for(var i = 0; i < cuside.length; i++) {
							var gen;
							if(cuside[i][11] == 1) gen = "ಗಂಡು ";
							else if(cuside[i][11] == 2) gen = " ಹೆಣ್ಣು";
							else gen = 0;
							var stadat = new Date(cuside[i][4]);
							var staday = stadat.getUTCDate();
							var stamon = stadat.getUTCMonth();
							var stayea = stadat.getUTCFullYear();
							mywin.document.write('<table ><tr><td colspan="3"><img src="' + photo[i] + '" height="100px" width="200px" /></td></tr>');
							mywin.document.write("<tr><td><br><b>ಸದಸ್ಯ ಸಂಖ್ಯೆ: </b>" + cusid + "</td><td colspan='2'><br><b>ಸದಸ್ಯರ ಹೆಸರು: </b>" + cuside[i][22] + "</td></tr>");
							mywin.document.write("<tr><td><b>ಊರು: </b>" + pla[i] + "</td><td><b>ಜಾತಿ: </b>" + cas[i] + "</td><td><b>ಪಂಗಡ: </b>" + pri[i] + "</td></tr>" + "<tr><td><b> ಲಿಂಗ: </b>" + gen + "</td><td><b> ಮೊಬೈಲ್ ನಮ್: </b>" + cuside[i][13] + "</td><td><b> ಸೇರ್ಪಡೆ ದಿನಾಂಕ: </b>" + staday + '/' + (stamon + 1) + '/' + stayea + '</td></tr></table>');
							//MS.WORD
							var html = text + "<br><center><font size='4'><b>ಸದಸ್ಯರ ಗುರಿತಿನ ಚೀಟಿ</font></center><br>" + "<table width='50%'><tr><td colspan='3'><img src=" + photo[i] + " height='10px' width='20px'/></td></tr>" + "<tr><td width='15%'><br><b>ಸದಸ್ಯ ಸಂಖ್ಯೆ: </b>" + cusid + "</td><td colspan='2' width='50%'><br><b>ಸದಸ್ಯರ ಹೆಸರು: </b>" + cuside[i][22] + "</td></tr>" + "<tr><td><b>ಊರು: </b>" + pla[i] + "</td><td><b>ಜಾತಿ: </b>" + cas[i] + "</td><td><b>ಪಂಗಡ: </b>" + pri[i] + "</td></tr>" + "<tr><td><b> ಲಿಂಗ: </b>" + gen + "</td><td><b> ಮೊಬೈಲ್ ನಮ್: </b>" + cuside[i][13] + "</td><td><b> ಸೇರ್ಪಡೆ ದಿನಾಂಕ: </b>" + staday + '/' + (stamon + 1) + '/' + stayea + '</td></tr></table>';
							window.open('data:application/msword,' + encodeURIComponent(html));
							//window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
						}
					}
					/* mywin.print();
		mywin.close();	 */
				}
			}
		}
		xmlhttp.send(null);
	}

	function genallcusideeng() {
		//fecthing Customer Identity Information
		var bracod = document.form.bracod.value;
		var cusid = document.form.cusid.value;
		var cusnam = document.form.cusnam.value;
		var stadat = document.form.stadat.value;
		//alert(stadat)
		var enddat = document.form.enddat.value;
		if(xmlhttp && bracod) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			var mywin = window.open("");
			xmlhttp.open("GET", "cusinfoallidefetch.php?bracod=" + bracod + "&cusid=" + cusid + "&stadat=" + stadat + "&enddat=" + enddat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					document.getElementById("loaimg").src = "";
					if(xmlhttp.responseText == "incorrect") {
						mywin.close();
						alert("no records");
					} else {
						//alert("Generated Successfully");
						var data = xmlhttp.responseText.split("||");
						var cuside = JSON.parse(data[0]);
						//alert(cuside[1][1]);
						var photo = JSON.parse(data[1]);
						//Printing Report
						mywin.document.write(text);
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>All Customer Identity Card</font></center>');
						//mywin.document.write('<center><button  onclick="window.print();window.close();">Print</button></center>');
						//mywin.document.write('<center><button  onclick="window.print();window.close();">Export To MS-Word</button></center>');
						mywin.document.write('<hr>');
						//mywin.document.write(cusnam);
						var html = "";
						html = '<center><font size="4"><b>All Customer Identity Card</font></center>';
						for(var i = 0; i < cuside.length; i++) {
							var gen;
							if(cuside[i][11] == 1) gen = "Male";
							else if(cuside[i][11] == 2) gen = "Female";
							else gen = 0;
							var stadat = new Date(cuside[i][4]);
							var staday = stadat.getUTCDate();
							var stamon = stadat.getUTCMonth();
							var stayea = stadat.getUTCFullYear();
							mywin.document.write('<table><tr><td colspan="3"><img src="' + photo[i] + '" height="100px" width="200px" /></td></tr>');
							mywin.document.write("<tr><td><br><b>Customer ID: </b>" + cuside[i][3] + "</td><td colspan='2'><br><b>Customer Name: </b>" + cuside[i][5] + "</td></tr>");
							mywin.document.write("<tr><td><b>Place: </b>" + cuside[i][7] + "</td><td><b>Caste: </b>" + cuside[i][9] + "</td><td><b>Category </b>" + cuside[i][10] + "</td></tr>" + "<tr><td><b> Gender: </b>" + gen + "</td><td><b> Mobile No: </b>" + cuside[i][13] + "</td><td><b> Joining Date: </b>" + staday + '/' + (stamon + 1) + '/' + stayea + '</td></tr></table>-----------------------------------------------------------------------------------------------------------------------------<br>');
							//MS.WORD
							html = html + "<table  width='50%'><tr><td colspan='3'><img src=" + photo[i] + " height='10px' width='20px'/></td></tr>" + "<tr><td width='15%'><br><b>Customer ID: </b>" + cuside[i][3] + "</td><td colspan='2' width='50%'><br><b>Customer Name: </b>" + cuside[i][5] + "</td></tr>" + "<tr><td><b>Place: </b>" + cuside[i][7] + "</td><td><b>Caste: </b>" + cuside[i][9] + "</td><td><b>Category </b>" + cuside[i][10] + "</td></tr>" + "<tr><td><b> Gender: </b>" + gen + "</td><td><b> Mobile No: </b>" + cuside[i][13] + "</td><td><b> Joining Date: </b>" + staday + '/' + (stamon + 1) + '/' + stayea + '</td></tr></table>-----------------------------------------------------------------------------------------------------------------------------<br>';
						} //End of For loop
						var blob = new Blob([html], {
							type: "application/msword"
						});
						var blobUrl = URL.createObjectURL(blob);
						window.location = blobUrl;
						//window.open('data:application/msword,'+encodeURIComponent(html));
					}
				}
			}
		}
		xmlhttp.send(null);
	}

	function genallcusidekan() {
		//fecthing Customer Identity Information
		var bracod = document.form.bracod.value;
		var cusid = document.form.cusid.value;
		var cusnam = document.form.cusnam.value;
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		if(xmlhttp && bracod) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			var mywin = window.open("");
			xmlhttp.open("GET", "cusallidekanfetch.php?bracod=" + bracod + "&cusid=" + cusid + "&stadat=" + stadat + "&enddat=" + enddat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					document.getElementById("loaimg").src = "";
					if(xmlhttp.responseText == "incorrect") {
						mywin.close();
						alert("no records");
					} else {
						//alert("Generated Successfully");
						var data = xmlhttp.responseText.split("||");
						var cuside = JSON.parse(data[0]);
						var pla = JSON.parse(data[1]);
						var occ = JSON.parse(data[2]);
						var cas = JSON.parse(data[3]);
						var pri = JSON.parse(data[4]);
						var qua = JSON.parse(data[5]);
						var photo = JSON.parse(data[6]);
						//Displaying Report
						var cusid = document.form.cusid.value;
						mywin.document.write(text);
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>ಸದಸ್ಯರ ಗುರಿತಿನ ಚೀಟಿ</font></center>');
						mywin.document.write('<hr>');
						var html = "";
						html = '<center><font size="4"><b>ಸದಸ್ಯರ ಗುರಿತಿನ ಚೀಟಿ</font></center>';
						for(var i = 0; i < cuside.length; i++) {
							var gen;
							if(cuside[i][11] == 1) gen = "ಗಂಡು ";
							else if(cuside[i][11] == 2) gen = " ಹೆಣ್ಣು";
							else gen = 0;
							var stadat = new Date(cuside[i][4]);
							var staday = stadat.getUTCDate();
							var stamon = stadat.getUTCMonth();
							var stayea = stadat.getUTCFullYear();
							mywin.document.write('<table ><tr><td colspan="3"><img src="' + photo[i] + '" height="100px" width="200px" /></td></tr>');
							mywin.document.write("<tr><td><br><b>ಸದಸ್ಯ ಸಂಖ್ಯೆ: </b>" + cuside[i][3] + "</td><td colspan='2'><br><b>ಸದಸ್ಯರ ಹೆಸರು: </b>" + cuside[i][22] + "</td></tr>");
							mywin.document.write("<tr><td><b>ಊರು: </b>" + pla[i] + "</td><td><b>ಜಾತಿ: </b>" + cas[i] + "</td><td><b>ಪಂಗಡ: </b>" + pri[i] + "</td></tr>" + "<tr><td><b> ಲಿಂಗ: </b>" + gen + "</td><td><b> ಮೊಬೈಲ್ ನಮ್: </b>" + cuside[i][13] + "</td><td><b> ಸೇರ್ಪಡೆ ದಿನಾಂಕ: </b>" + staday + '/' + (stamon + 1) + '/' + stayea + '</td></tr></table>-----------------------------------------------------------------------------------------------------------------------------<br>');
							//MS.WORD
							html = html + "<table width='50%'><tr><td colspan='3'><img src=" + photo[i] + " height='10px' width='20px'/></td></tr>" + "<tr><td width='15%'><br><b>ಸದಸ್ಯ ಸಂಖ್ಯೆ: </b>" + cusid + "</td><td colspan='2' width='50%'><br><b>ಸದಸ್ಯರ ಹೆಸರು: </b>" + cuside[i][22] + "</td></tr>" + "<tr><td><b>ಊರು: </b>" + pla[i] + "</td><td><b>ಜಾತಿ: </b>" + cas[i] + "</td><td><b>ಪಂಗಡ: </b>" + pri[i] + "</td></tr>" + "<tr><td><b> ಲಿಂಗ: </b>" + gen + "</td><td><b> ಮೊಬೈಲ್ ನಮ್: </b>" + cuside[i][13] + "</td><td><b> ಸೇರ್ಪಡೆ ದಿನಾಂಕ: </b>" + staday + '/' + (stamon + 1) + '/' + stayea + '</td></tr></table>-----------------------------------------------------------------------------------------------------------------------------<br>';
						} //End of For loop
						var blob = new Blob([html], {
							type: "application/msword"
						});
						var blobUrl = URL.createObjectURL(blob);
						window.location = blobUrl;
						//window.open('data:application/msword,'+encodeURIComponent(html));
					}
				}
			}
		}
		xmlhttp.send(null);
	}

	function checkcusid(cusid) {
		if(isNaN(cusid)) {
			alert("Alphabates Are Not Allowed");
			document.form.cusid.value = "";
			document.form.cusnam.value = "";
			document.form.cusid.focus();
		}
	}

	function displayname(name) {
		document.getElementById('cusnamlist').setAttribute('title', name);
	}

	// -------------------------Customer All Accounts Details-------------------------------/

	function generatecusdetails() {
		var cusfrom = document.form.cusfrom.value;
		var custo = document.form.custo.value;
		var bracod = document.form.bracod.value;
		var dat = document.form.enddat.value;
		var stadat = document.form.stadat.value;
		if(xmlhttp && cusfrom && bracod && custo) {
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "cusalldetailsnew.php?cusfrom=" + cusfrom + "&custo=" + custo + "&bracod=" + bracod + "&enddat=" + dat + "&stadat=" + stadat, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) { 
					if(xmlhttp.responseText) {
						// alert(xmlhttp.responseText)
						document.getElementById("loaimg").src = "";
						var data = xmlhttp.responseText.split("||");
						if(xmlhttp.responseText == 1){
							alert("Generated Successfully");
							document.getElementById("exportreport").style.visibility = "visible";
						} 
						else{
							alert("No Records");
							document.getElementById("exportreport").style.visibility = "hidden";
						}

						// alert(data[8]);
						// let shadetails =JSON.parse( data[0]);
						// let shanam = JSON.parse(data[1]); 
						// let sbdetails = JSON.parse(data[2]);
						// let sbnam = JSON.parse(data[3]);



						// let table2 = document.getElementById("table2");
						// let rowcount2 = table2.rows.length;
						// // let mywin = window.open("");

						// var row = table2.insertRow(rowcount2);
						// let tit1 = row.insertCell(0);
						// tit1.innerHTML = "<b><center>Customer Id</b>";

						/////////////////////////Share////////////////////////////////
						// for (let a = 0; a < shanam.length; a++) {
						// 	let celcount = table2.rows[0].cells.length;
						// 	let tit2 = row.insertCell(celcount)
						// 	tit2.innerHTML = `<b>${shanam[a]}</b>`;
						// 	// let cusid = table2.rows[this.a].cells[0].innerHTML;
						// 	// alert(cusid)
						// 	// for (let b = 0; b < shadetails.length; b++) {
						// 	// 	if(shanam[a] == shadetails[b][1] && shadetails[b][4] == ){
						// 	// 		let rowcount2 = table2.rows.length;
						// 	// 		var row = table2.insertRow(rowcount2);
						// 	// 		var cell1 = row.insertCell(0);
						// 	// 		cell1.innerHTML = shadetails[b][4];
						// 	// 	}
						// 	// }
						// }
					
						//-------------------------------------SB----------------------------------------------------//------
						// for (let a = 0; a < sbnam.length; a++) {
						// 	let celcount = table2.rows[0].cells.length;
						// 	let tit2 = row.insertCell(celcount)
						// 	tit2.innerHTML = `<b>${sbnam[a]}</b>`;
						// }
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
								<font color="white" size="5">CUSTOMER REPORT</font>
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
			
				<form name="form" >

					<table  style="width:85%">
						<?php
							//Including Start Date ,End date,Branch Code and Branch Name 
							include 'bracodnam.php';
						?>
						<tr>
							<td colspan="4"><br>
								<center>
									<button type="button" onclick="generate()" class="btn btn-info" 
									style="font-size:17px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:'black'" 
									onmouseout="this.style.background='#172d44';color:'white'"onfocus="this.style.background='#2a537d';color:'black'" 
									onfocusout="this.style.background='#172d44';color:'white'">Generate <br>Branch-wise Customer List</button>
									&nbsp; &nbsp; &nbsp; &nbsp;  <button type="button" onclick="genenglis()" 
									class="btn btn-info" style="font-size:17px;width:130px">English List</button>
									&nbsp; &nbsp; &nbsp; &nbsp;  <button type="button" onclick="genkanlis()" 
									class="btn btn-info" style="font-size:17px;width:130px">Kannada List</a>
								</center><br><br>
							</td>
						</tr>
					</table>

					<table style="width:10%" >

						<tr style=" border-top:1px solid #000;" bgcolor="gray">
							<td  style="border-left:1px solid #000;"><br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
								<font color="red">*</font> Customer ID<br>
								<center>
									<select  name="cusid" id="cusidlist" onchange="
								document.form.cusnam.value='';
								printname(this.value);" style="height:30;width:210">
								<option value=0></option></select>
							</td>

							<td  style="border-right:1px solid #000;"><br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
								<font color="red">*</font>Customer Name<br>
								<center>
								<select  name="cusnam" id="cusnamlist" onmouseover="displayname(this.value)" onchange="printid(this.value);" style="height:30;width:210">
									<option value=0></option>
								</select>
							</td>
						</tr>

						<tr bgcolor="gray">
							<td  style="border-left:1px solid #000;"><center><br>
								<button type="button" onclick="gencusideeng()" class="btn btn-info" style="font-size:17px;">Customer Identity English</button>
							</td>
							<td  style="border-right:1px solid #000;"><center><br>
								<button type="button" onclick="genallcusideeng()" class="btn btn-info" style="font-size:17px;">All Customer Identity English</button>
							</td>
						</tr>

						<tr bgcolor="gray">
							<td style="border-left:1px solid #000;"><center><br>
								<button type="button" onclick="gencusidekan()" class="btn btn-info" style="font-size:17px;">Customer Identity Kannada</button>
							</td>
							<td  style="border-right:1px solid #000;"><center><br>
								<button type="button" onclick="genallcusidekan()" class="btn btn-info" style="font-size:17px;">All Customer Identity Kannada</button>
							</td>
						</tr>

						<tr style="border-bottom:1px solid #000;" bgcolor="gray">
							<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;">
								<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table1">
									<tr>
										<td><b>Sl.No</td>
										<td><b>Dat.of.joi</td>
										<td><b>Cusid </td>
										<td><b>Cusname</td>
										<td><b>DOB</td>
										<td><b>Place</td>
										<td><b>Occ</td>
										<td><b>Cast</td>
										<td><b>Pri</td>
										<td><b>Gender</td>
										<td><b>Qua</td>
										<td><b>MobNo</td>
										<td><b>PancarNo</td>
										<td><b>AAdhNo</td>
										<td><b>DCC Bank Acc.No</td>
										</tr>
										</table>
										<!---<br><center><button  id="printdoc" type="button" 
										onclick=" window.print();var p=document.getElementById('printdoc'); 
										p.style.visibilty='hidden';" class="btn btn-info">Print</button>-->
										</td>
									</tr>

								</table><br>
							</td>
						</tr>
						<tr>
							<td colspan = "4">
								<font color="red">*</font>
								<font color="white">	Customer Id From</font>
								<input type="text" name="cusfrom" id="cusfrom" size = "10" autocomplete="off" style="color:black">
								<font color="red">*</font>
								<font color="white">	Customer Id To</font>
								<input type="text" name="custo" id="custo" size = "10" autocomplete="off" style="color:black">
							</td>
						</tr>
						<tr>
					
							<td>	
								<br>
								<button type="button" onclick="generatecusdetails()" class="btn btn-info" 
								style="font-size:25px;background-color:#172d44;margin:15px 50px 25px 200px;" 
								onmouseover="this.style.background='#2a537d';color:'black'" onmouseout="this.style.background='#172d44';color:'white'"
								onfocus="this.style.background='#2a537d';color:'black'" onfocusout="this.style.background='#172d44';color:'white'">
								Generate</button>
								<a type="button" href = "getdataintoexcel.php" id="exportreport" class="btn btn-info" style="font-size:25px;width:170px">Show Report</a>
							</td>
						</tr>
						

						&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
						<center>
							<button type="button" class="btn btn-info"  style="width:140px;height:45px;font-size:18px" 
							onclick="
								var select1 = document.getElementById('cusidlist');
								select1.options.length=0;
								select1.options[select1.options.length] = new Option('',0);

								var select2 = document.getElementById('cusnamlist');
								select2.options.length=0;
								select2.options[select2.options.length] = new Option('',0);">
							<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
							<a href="empty.php" class="btn btn-info btn-lg" style="width:140px;height:40px;font-size:18px" >
							<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>&nbsp;&nbsp;&nbsp;&nbsp;
						</center>
					</table>		
					
				</form>
			</div>
		</div>
	</div>

</body>
</html>


