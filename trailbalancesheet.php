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
<script src="xmlobject.js"></script>
<script src="bracodnam.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script>
	window.onload=function(e){
		window.history.forward(0);
		var table=document.getElementById("table");
		table.style.visibility="hidden";  
		document.form.stadat.focus(); 
	};

	document.onkeydown=function(e)
	{
		if(e.ctrlKey && (e.keyCode===85)){return false;}
		if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
	}; 

	var xmlhttp=newobject();
	function printbranchname(bracod)
	{
		document.form.branam.value="";
		if(xmlhttp)
		{ 
			xmlhttp.open("GET","branamfetch.php?bcode="+bracod,true);
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
				{
					var data=xmlhttp.responseText.split("||");
					if(data[0]=="incorrect")
					{
						alert("Branch Code not exist");
						document.form.bracod.value="";
						document.form.branam.value="";
						document.form.bracod.focus();	
					} 
					else 
					{
						document.form.branam.value=data[0];
					}
				}	
			}
			xmlhttp.send(null);
		}
	}

		//Global Declaration 
		var cresum = 0;
	var debsum = 0;

	function generate() {
		var bracod = document.form.bracod.value;
		var stadat = document.form.stadat.value;
		var enddat = document.form.enddat.value;
		if(xmlhttp && bracod == -1) {
			//Showing loading image//////////////////
			var reptyp = 1;
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "contrailbalsherep.php?stadat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&reptyp=" + reptyp, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					// alert(xmlhttp.responseText);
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
		else if(xmlhttp && bracod != 0) {
			//Showing loading image//////////////////
			var reptyp = 2;
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "trailbalsherep.php?dat=" + stadat + "&enddat=" + enddat + "&bracod=" + bracod + "&reptyp=" + reptyp, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					alert(xmlhttp.responseText);
					document.getElementById("loaimg").src = "";
					var data = xmlhttp.responseText.split("||");
					if(data[0] == "inserted") 
					alert("Genereted Successfully");
				}
			}
			xmlhttp.send(null);
		}
	}

	function printdate()
	{
		var stadat=new Date(document.form.stadat.value);
		var staday=stadat.getUTCDate();
		var stamon=stadat.getUTCMonth();
		var stayea=stadat.getUTCFullYear();
		dat1=staday+"/"+(stamon+1)+"/"+stayea;
		var enddat=new Date(document.form.enddat.value);
		var endday=enddat.getUTCDate();
		var endmon=enddat.getUTCMonth();
		var endyea=enddat.getUTCFullYear();
		dat2=endday+"/"+(endmon+1)+"/"+endyea;
	}

	function emptytable() {
		//Clearing the Table Values
		var table1 = document.getElementById("table");
		var rowcount1 = table1.rows.length;
		var j = 1;
		for(var i = 1; i <= rowcount1 - 1; i++) {
			table1.deleteRow(j);
		}

		// var table1 = document.getElementById("table1");
		// var rowcount1 = table1.rows.length;
		// var j = 2;
		// for(var i = 2; i <= rowcount1 - 1; i++) {
		// 	table1.deleteRow(j);
		// }

		// var table1 = document.getElementById("table2");
		// var rowcount1 = table1.rows.length;
		// var j = 2;
		// for(var i = 2; i <= rowcount1 - 1; i++) {
		// 	table1.deleteRow(j);
		// }

		// var table1 = document.getElementById("table3");
		// var rowcount1 = table1.rows.length;
		// var j = 1;
		// for(var i = 1; i <= rowcount1 - 1; i++) {
		// 	table1.deleteRow(j);
		// }

		// var table1 = document.getElementById("table4");
		// var rowcount1 = table1.rows.length;
		// var j = 2;
		// for(var i = 2; i <= rowcount1 - 1; i++) {
		// 	table1.deleteRow(j);
		// }

		// var table1 = document.getElementById("table5");
		// var rowcount1 = table1.rows.length;
		// var j = 2;
		// for(var i = 2; i <= rowcount1 - 1; i++) {
		// 	table1.deleteRow(j);
		// }

	
	}

	function showengkanrep(reptyp) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if (xmlhttp && bracod != 0) {
			

			xmlhttp.open("GET", "trailbalcrdr.php?bracod=" + bracod, true);
			xmlhttp.onreadystatechange = function() {
				if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					// alert(xmlhttp.responseText);
					var data1 = xmlhttp.responseText.split("||");
					
					// if(xmlhttp.responseText == "incorrect") {
					// 	alert("no records");
					// 	cusdata = "";
					// }
					if (data1 == "incorrect") {
						alert("no records");
					} 
					
						
					else {
						var data;
						data = JSON.parse(data1[0]);
						// if (btnval == "engpdf")
						var mywin = window.open("");
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var j = 0;
						for (var i = 0; i <= rowcount1 - 1; i++) {
							table1.deleteRow(j);
						}


						/* var table=document.getElementById("table");
						table.style.visibility="visible"; */
						var ob = 0;
						var cb = 0;
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<center><b>Head Name</b>";

						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<center><b>Opening Balance</b>";

						var tit3 = row.insertCell(2);
						tit3.innerHTML = "<center><b>CREDIT</b>";

						var tit4 = row.insertCell(3);
						tit4.innerHTML = "<center><b>DEBIT</b>";

						var tit5 = row.insertCell(4);
						tit5.innerHTML = "<center><b>Closing Balance</b>";

						// //Dispaying Head wise CR DR
						var credit = 0;
						var debit = 0;
						for (var a = 0; a < data.length; a++) {
							var table1 = document.getElementById("table");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);

							var tit1 = row.insertCell(0);
							tit1.innerHTML = data[a][0];

							var tit2 = row.insertCell(1);
							var ob1 = Number(data[a][2]);
							ob = ob1 + ob;
							var totob = ob1
							if(Math.sign(ob1) == -1)  var totob = -(ob1);
							tit2.innerHTML = "<p align='right'>" + Number(totob).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";

							var tit3 = row.insertCell(2);
							var cash1 = Number(data[a][3]);
							credit = credit + cash1;
							tit3.innerHTML = "<p align='right'>" + Number(data[a][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";

							var tit4 = row.insertCell(3);
							var cash2 = Number(data[a][4]);
							debit = debit + cash2;
							tit4.innerHTML = "<p align='right'>" + cash2.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";

							var tit5 = row.insertCell(4);
							var cb1 = Number(data[a][5]);
							cb = cb1 + cb;
							var totcb = cb1
							if(Math.sign(cb1) == -1) totcb = -(cb1);
							
							tit5.innerHTML = "<p align='right'>" + Number(totcb).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";
						}
						// var cb = 0;
						// var rectot = credit + ob;
						// cb = rectot - debit;

						// Total Rec And Pay
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b>Total</b>";
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<p align='right'><b>" + Number(ob).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";

						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<p align='right'><b>" + Number(credit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";

						var tit2 = row.insertCell(3);
						tit2.innerHTML = "<p align='right'><b>" + Number(debit).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";

						var tit2 = row.insertCell(4);
						// cb = -(Number(cb))
						tit2.innerHTML = "<p align='right'><b>" + Number(cb).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";

						//////////////Printing///////////////////////////
						//var mywin=window.open("");
						var table = document.getElementById("table");
						table.style.visibility = "visible";
						if (reptyp == 1) {
							mywin.document.write(text); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4"><b>Trail Balance Sheet</font></center><br>');
							mywin.document.write('<hr>');
							mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
							mywin.document.write('<b>Branch Name: ' + branam + '<br>');
							mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');

							mywin.document.write('<center>' + table.outerHTML + '</center>');

							var table = document.getElementById("table");
							table.style.visibility = "hidden";

							/* mywin.print();
							mywin.close(); */
						} 
						else if (reptyp = 2) {
							//Excel
							mywin.close(); 
							var html = text + "<br><center><font size='4'><b>Trail Balance Sheet</font></center><br>" +
								"<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
							window.location = URL.createObjectURL(new Blob([html], {
								type: "application/vnd.ms-excel"
							}));
							var table = document.getElementById("table");
							table.style.visibility = "hidden";
						}

						//Clearing the Table Values
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var j = 0;
						for (var i = 0; i <= rowcount1 - 1; i++) {
							table1.deleteRow(j);
						}
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	// function showengkandeb(reptyp) {
		
	// 	var bracod = document.form.bracod.value;
	// 	var stadat1 = document.form.stadat.value;
	// 	var enddat1 = document.form.enddat.value;
	// 	var branam = document.form.branam.value;
	// 	//Print Date
	// 	printdate();
	// 	if (xmlhttp && bracod != 0) {
	// 		// if (btnval == "engpdf")
	// 		var mywin = window.open("");

	// 		xmlhttp.open("GET", "trailbalcrdr.php?bracod=" + bracod, true);
	// 		xmlhttp.onreadystatechange = function() {
	// 			if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
	// 				alert(xmlhttp.responseText);
	// 				// var data1 = xmlhttp.responseText.split("||");
	// 				// var data;
	// 				// if (data1[0] == "no") {
	// 				// 	/* if(btnval=="engpdf")
	// 				// 	mywin.close();
	// 				// 	alert("No Receipt/Payament"); */
	// 				// 	data = 0;
	// 				// } 
					
	// 				// else {
	// 				// 	data = JSON.parse(data1[0]);
	// 				// }


	// 				// var table1 = document.getElementById("table");
	// 				// var rowcount1 = table1.rows.length;
	// 				// var j = 0;
	// 				// for (var i = 0; i <= rowcount1 - 1; i++) {
	// 				// 	table1.deleteRow(j);
	// 				// }


	// 				// /* var table=document.getElementById("table");
	// 				// table.style.visibility="visible"; */
	// 				// var ob = 0;
	// 				// var table = document.getElementById("table");
	// 				// var rowcount1 = table.rows.length;
	// 				// var row = table.insertRow(rowcount1);
	// 				// var tit1 = row.insertCell(0);
	// 				// tit1.innerHTML = "<center><b>Head Name</b>";
	// 				// var tit2 = row.insertCell(1);
	// 				// tit2.innerHTML = "<center><b>Receipt</b>";
	// 				// var tit2 = row.insertCell(2);
	// 				// tit2.innerHTML = "<center><b>Payament</b>";

	// 				// //Opening Balance
	// 				// var table = document.getElementById("table");
	// 				// var rowcount1 = table.rows.length;
	// 				// var row = table.insertRow(rowcount1);
	// 				// var tit1 = row.insertCell(0);
	// 				// tit1.innerHTML = "<b>" + cashinhandname + "</b>";
	// 				// var tit2 = row.insertCell(1);
	// 				// ob = Number(opebal);
	// 				// tit2.innerHTML = "<p align='right'><b>" + Number(ob).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";
	// 				// var tit2 = row.insertCell(2);
	// 				// var zero = 0;
	// 				// tit2.innerHTML = "<p align='right'><b>" + Number(zero).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";

	// 				// //Dispaying Head wise CR DR
	// 				// var recbal = 0;
	// 				// var paybal = 0;
	// 				// for (var a = 0; a < data.length; a++) {
	// 				// 	var table1 = document.getElementById("table");
	// 				// 	var rowcount1 = table1.rows.length;
	// 				// 	var row = table1.insertRow(rowcount1);
	// 				// 	var tit1 = row.insertCell(0);
	// 				// 	tit1.innerHTML = data[a][0];
	// 				// 	var tit2 = row.insertCell(1);
	// 				// 	var cash1 = Number(data[a][1]);
	// 				// 	recbal = recbal + cash1;
	// 				// 	tit2.innerHTML = "<p align='right'>" + cash1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";
	// 				// 	var tit2 = row.insertCell(2);
	// 				// 	var cash2 = Number(data[a][2]);
	// 				// 	paybal = paybal + cash2;
	// 				// 	tit2.innerHTML = "<p align='right'>" + cash2.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";
	// 				// }
	// 				// var cb = 0;
	// 				// var rectot = recbal + ob;
	// 				// cb = rectot - paybal;

	// 				// //Total Rec And Pay
	// 				// var table = document.getElementById("table");
	// 				// var rowcount1 = table.rows.length;
	// 				// var row = table.insertRow(rowcount1);
	// 				// var tit1 = row.insertCell(0);
	// 				// tit1.innerHTML = "<b>Total</b>";
	// 				// var tit2 = row.insertCell(1);
	// 				// var zero = 0;
	// 				// tit2.innerHTML = "<p align='right'><b>" + recbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";
	// 				// var tit2 = row.insertCell(2);
	// 				// cb = Number(cb);
	// 				// tit2.innerHTML = "<p align='right'><b>" + paybal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";

	// 				// //Closing Balance
	// 				// var table = document.getElementById("table");
	// 				// var rowcount1 = table.rows.length;
	// 				// var row = table.insertRow(rowcount1);
	// 				// var tit1 = row.insertCell(0);
	// 				// tit1.innerHTML = "<b>" + closingbalancename + "</b>";
	// 				// var tit2 = row.insertCell(1);
	// 				// var zero = 0;
	// 				// tit2.innerHTML = "<p align='right'><b>" + Number(zero).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";
	// 				// var tit2 = row.insertCell(2);
	// 				// cb = Number(cb);
	// 				// tit2.innerHTML = "<p align='right'><b>" + cb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";

	// 				// var paytot = paybal + cb;

	// 				// var table1 = document.getElementById("table");
	// 				// var rowcount1 = table1.rows.length;
	// 				// var row = table1.insertRow(rowcount1);
	// 				// var tit1 = row.insertCell(0);
	// 				// tit1.innerHTML = "<b>Total</b>";
	// 				// var tit1 = row.insertCell(1);
	// 				// tit1.innerHTML = "<b><p align='right'>" + rectot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
	// 				// var tit1 = row.insertCell(1);
	// 				// tit1.innerHTML = "<b><p align='right'>" + paytot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";

	// 				// //////////////Printing///////////////////////////
	// 				// //var mywin=window.open("");
	// 				// var table = document.getElementById("table");
	// 				// table.style.visibility = "visible";
	// 				// if (btnval == "engpdf") {
	// 				// 	mywin.document.write(text); //Header File
	// 				// 	mywin.document.write('<hr>');
	// 				// 	mywin.document.write('<center><font size="4"><b>Receipt And Payment</font></center><br>');
	// 				// 	mywin.document.write('<hr>');
	// 				// 	mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
	// 				// 	mywin.document.write('<b>Branch Name: ' + branam + '<br>');
	// 				// 	mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');

	// 				// 	mywin.document.write('<center>' + table.outerHTML + '</center>');

	// 				// 	var table = document.getElementById("table");
	// 				// 	table.style.visibility = "hidden";

	// 				// 	/* mywin.print();
	// 				// 	mywin.close(); */
	// 				// } 
	// 				// else if (btnval = "engexcel") {
	// 				// 	//Excel
	// 				// 	var html = text + "<br><center><font size='4'><b>Receipt And Payment</font></center><br>" +
	// 				// 		"<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
	// 				// 	window.location = URL.createObjectURL(new Blob([html], {
	// 				// 		type: "application/vnd.ms-excel"
	// 				// 	}));
	// 				// 	var table = document.getElementById("table");
	// 				// 	table.style.visibility = "hidden";
	// 				// }

	// 				// //Clearing the Table Values
	// 				// var table1 = document.getElementById("table");
	// 				// var rowcount1 = table1.rows.length;
	// 				// var j = 0;
	// 				// for (var i = 0; i <= rowcount1 - 1; i++) {
	// 				// 	table1.deleteRow(j);
	// 				// }
	// 			}
	// 		}
	// 		xmlhttp.send(null);
	// 	}


	// }
	// function showengkancre(reptyp) {
		
	// 	var bracod = document.form.bracod.value;
	// 	var stadat1 = document.form.stadat.value;
	// 	var enddat1 = document.form.enddat.value;
	// 	var branam = document.form.branam.value;
	// 	//Print Date
	// 	printdate();
	// 	if (xmlhttp && bracod != 0) {
	// 		// if (btnval == "engpdf")
	// 		var mywin = window.open("");

	// 		xmlhttp.open("GET", "trailbalcrdr.php?bracod=" + bracod, true);
	// 		xmlhttp.onreadystatechange = function() {
	// 			if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
	// 				alert(xmlhttp.responseText);
	// 				// var data1 = xmlhttp.responseText.split("||");
	// 				// var data;
	// 				// if (data1[0] == "no") {
	// 				// 	/* if(btnval=="engpdf")
	// 				// 	mywin.close();
	// 				// 	alert("No Receipt/Payament"); */
	// 				// 	data = 0;
	// 				// } 
					
	// 				// else {
	// 				// 	data = JSON.parse(data1[0]);
	// 				// }


	// 				// var table1 = document.getElementById("table");
	// 				// var rowcount1 = table1.rows.length;
	// 				// var j = 0;
	// 				// for (var i = 0; i <= rowcount1 - 1; i++) {
	// 				// 	table1.deleteRow(j);
	// 				// }


	// 				// /* var table=document.getElementById("table");
	// 				// table.style.visibility="visible"; */
	// 				// var ob = 0;
	// 				// var table = document.getElementById("table");
	// 				// var rowcount1 = table.rows.length;
	// 				// var row = table.insertRow(rowcount1);
	// 				// var tit1 = row.insertCell(0);
	// 				// tit1.innerHTML = "<center><b>Head Name</b>";
	// 				// var tit2 = row.insertCell(1);
	// 				// tit2.innerHTML = "<center><b>Receipt</b>";
	// 				// var tit2 = row.insertCell(2);
	// 				// tit2.innerHTML = "<center><b>Payament</b>";

	// 				// //Opening Balance
	// 				// var table = document.getElementById("table");
	// 				// var rowcount1 = table.rows.length;
	// 				// var row = table.insertRow(rowcount1);
	// 				// var tit1 = row.insertCell(0);
	// 				// tit1.innerHTML = "<b>" + cashinhandname + "</b>";
	// 				// var tit2 = row.insertCell(1);
	// 				// ob = Number(opebal);
	// 				// tit2.innerHTML = "<p align='right'><b>" + Number(ob).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";
	// 				// var tit2 = row.insertCell(2);
	// 				// var zero = 0;
	// 				// tit2.innerHTML = "<p align='right'><b>" + Number(zero).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";

	// 				// //Dispaying Head wise CR DR
	// 				// var recbal = 0;
	// 				// var paybal = 0;
	// 				// for (var a = 0; a < data.length; a++) {
	// 				// 	var table1 = document.getElementById("table");
	// 				// 	var rowcount1 = table1.rows.length;
	// 				// 	var row = table1.insertRow(rowcount1);
	// 				// 	var tit1 = row.insertCell(0);
	// 				// 	tit1.innerHTML = data[a][0];
	// 				// 	var tit2 = row.insertCell(1);
	// 				// 	var cash1 = Number(data[a][1]);
	// 				// 	recbal = recbal + cash1;
	// 				// 	tit2.innerHTML = "<p align='right'>" + cash1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";
	// 				// 	var tit2 = row.insertCell(2);
	// 				// 	var cash2 = Number(data[a][2]);
	// 				// 	paybal = paybal + cash2;
	// 				// 	tit2.innerHTML = "<p align='right'>" + cash2.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p>";
	// 				// }
	// 				// var cb = 0;
	// 				// var rectot = recbal + ob;
	// 				// cb = rectot - paybal;

	// 				// //Total Rec And Pay
	// 				// var table = document.getElementById("table");
	// 				// var rowcount1 = table.rows.length;
	// 				// var row = table.insertRow(rowcount1);
	// 				// var tit1 = row.insertCell(0);
	// 				// tit1.innerHTML = "<b>Total</b>";
	// 				// var tit2 = row.insertCell(1);
	// 				// var zero = 0;
	// 				// tit2.innerHTML = "<p align='right'><b>" + recbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";
	// 				// var tit2 = row.insertCell(2);
	// 				// cb = Number(cb);
	// 				// tit2.innerHTML = "<p align='right'><b>" + paybal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";

	// 				// //Closing Balance
	// 				// var table = document.getElementById("table");
	// 				// var rowcount1 = table.rows.length;
	// 				// var row = table.insertRow(rowcount1);
	// 				// var tit1 = row.insertCell(0);
	// 				// tit1.innerHTML = "<b>" + closingbalancename + "</b>";
	// 				// var tit2 = row.insertCell(1);
	// 				// var zero = 0;
	// 				// tit2.innerHTML = "<p align='right'><b>" + Number(zero).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";
	// 				// var tit2 = row.insertCell(2);
	// 				// cb = Number(cb);
	// 				// tit2.innerHTML = "<p align='right'><b>" + cb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</b></p>";

	// 				// var paytot = paybal + cb;

	// 				// var table1 = document.getElementById("table");
	// 				// var rowcount1 = table1.rows.length;
	// 				// var row = table1.insertRow(rowcount1);
	// 				// var tit1 = row.insertCell(0);
	// 				// tit1.innerHTML = "<b>Total</b>";
	// 				// var tit1 = row.insertCell(1);
	// 				// tit1.innerHTML = "<b><p align='right'>" + rectot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";
	// 				// var tit1 = row.insertCell(1);
	// 				// tit1.innerHTML = "<b><p align='right'>" + paytot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "</p></b>";

	// 				// //////////////Printing///////////////////////////
	// 				// //var mywin=window.open("");
	// 				// var table = document.getElementById("table");
	// 				// table.style.visibility = "visible";
	// 				// if (btnval == "engpdf") {
	// 				// 	mywin.document.write(text); //Header File
	// 				// 	mywin.document.write('<hr>');
	// 				// 	mywin.document.write('<center><font size="4"><b>Receipt And Payment</font></center><br>');
	// 				// 	mywin.document.write('<hr>');
	// 				// 	mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
	// 				// 	mywin.document.write('<b>Branch Name: ' + branam + '<br>');
	// 				// 	mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');

	// 				// 	mywin.document.write('<center>' + table.outerHTML + '</center>');

	// 				// 	var table = document.getElementById("table");
	// 				// 	table.style.visibility = "hidden";

	// 				// 	/* mywin.print();
	// 				// 	mywin.close(); */
	// 				// } 
	// 				// else if (btnval = "engexcel") {
	// 				// 	//Excel
	// 				// 	var html = text + "<br><center><font size='4'><b>Receipt And Payment</font></center><br>" +
	// 				// 		"<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
	// 				// 	window.location = URL.createObjectURL(new Blob([html], {
	// 				// 		type: "application/vnd.ms-excel"
	// 				// 	}));
	// 				// 	var table = document.getElementById("table");
	// 				// 	table.style.visibility = "hidden";
	// 				// }

	// 				// //Clearing the Table Values
	// 				// var table1 = document.getElementById("table");
	// 				// var rowcount1 = table1.rows.length;
	// 				// var j = 0;
	// 				// for (var i = 0; i <= rowcount1 - 1; i++) {
	// 				// 	table1.deleteRow(j);
	// 				// }
	// 			}
	// 		}
	// 		xmlhttp.send(null);
	// 	}


	// }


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
				<table style="width:100%;margin-left:-1%">
					<tr>
						<td align="lift">
							<font color="white" size="5">TRAIL BALANCESHEET</font>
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
				<table  style="width:10%">
					<?php
						//Including Start Date ,End date,Branch Code and Branch Name 
						include 'bracodnam.php';
					?>

					<tr>
						<td colspan="3"><br><br></td>
					</tr>

					<tr style="background-color:gray;border-bottom:1px solid #000; border-top:1px solid #000;">

						<td colspan="3" style="border-right:1px solid #000;border-left:1px solid #000;"><br>
							<center>
								<button type="button" onclick="generate()" class="btn btn-info" 
									style="background-color:#172d44;width:170px;height:45px;font-size:20px" 
									onmouseover="this.style.background='#2a537d';color:'black'" 
									onmouseout="this.style.background='#172d44';color:'white'"
									onfocus="this.style.background='#2a537d';color:'black'" 
									onfocusout="this.style.background='#172d44';color:'white'">Generate 
								</button>
								<br><br>

								<!-- &nbsp;  -->
								<!-- <button type="button" class="btn btn-info" style="width:150px;"  onclick="showengkandeb(1)">Show English Debit</button>
								&nbsp; &nbsp;  
								<button type="button" class="btn btn-info"style="width:160px;" onclick="showengkandeb(2)">Show Kannada Debit</button><br><br>
								&nbsp; 
								<button type="button" class="btn btn-info" style="width:150px;"  onclick="showengkancre(1)">Show English Credit </button>
								&nbsp; &nbsp; 
								<button type="button" class="btn btn-info" style="width:160px;" onclick="showengkancre(2)">Show Kannada Credit</button><br><br>
								&nbsp; 
								<button type="button" class="btn btn-info" style="width:160px;" onclick="showengkanrep(2)">Show Kannada DR/CR</button><br><br>
								&nbsp; 
								<button type="button" value="engexcel" onclick="" class="btn btn-info" style="width:150px;">Show English <br>DR/CR to Excel</button>
								&nbsp; &nbsp; 
								<button type="button" onclick="" class="btn btn-info" style="width:160px;">Show Kannada <br>DR/CR to Excel</button> -->


								<button type="button" class="btn btn-info" style="width:fit-content;height:40px;font-size:20px;" onclick="showengkanrep(1)">Show Report </button>
								&nbsp; &nbsp;  
								<button type="button" class="btn btn-info" style="width:fit-content;height:40px;font-size:20px;" onclick="showengkanrep(2)">Show Report In Excel </button>
								&nbsp; &nbsp;  

								<br><br>
							</center>	
						</td>
						
						<td colspan="3" style="border-right:1px solid #000;" >
							<center>
								<br>
								<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
									<span class="glyphicon glyphicon-refresh"><b>REFRESH</span>
								</button><br><br>
								<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
									<span class="glyphicon glyphicon-remove" ><b>EXIT</span>
								</a>
								<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table">
								</table>
							</center>
						</td>
					</tr>

				</table>
			</form>
		</div>
	</div>
</div>

</body>
</html>

