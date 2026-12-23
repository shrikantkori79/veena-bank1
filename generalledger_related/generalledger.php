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
    <link rel="stylesheet" type="text/css" href="css/smoothness/jquery-ui-1.8.17.custom.css">
   <!--<link rel="stylesheet" type="text/css" href="css/main.css">-->

    <script type="text/javascript" src="js/jquery/jquery-1.7.1.min.js"></script>
    <script type="text/javascript" src="js/jquery/jquery-ui-1.8.17.custom.min.js"></script>
    <script type="text/javascript" src="js/basic.js"></script>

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
	var cashcre;
	var cashdeb;

	function generate() {
		var bracod = document.form.bracod.value;
		var stadat = new Date(document.form.stadat.value);
		var stadat1 = "";
		var enddat1 = "";
		stadat1 = document.form.stadat.value;
		var enddat = new Date(document.form.enddat.value);
		enddat1 = document.form.enddat.value;
		//alert(stadat1);
		//alert(enddat1);
		if(xmlhttp && bracod != 0) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			xmlhttp.open("GET", "genledrep.php?bracod=" + bracod + "&dat=" + stadat1 + "&enddat=" + enddat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					// alert(xmlhttp.responseText);
					// document.getElementById("Text").value=xmlhttp.responseText;
					document.getElementById("loaimg").src = "";
					var data = xmlhttp.responseText.split("||");
					if(data[0] == "inserted") {
						alert("Genereted Successfully");
						cashcre = JSON.parse(data[1]);
						cashdeb = JSON.parse(data[2]);
					} else {
						alert("Failed");
						alert(xmlhttp.responseText);
					}
				}
			}
			xmlhttp.send(null);
		}
	}


	function crdreng(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			if(btnval == "engpdf") var mywin = window.open("");
			xmlhttp.open("GET", "glengcrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					//alert(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					//alert(data[0]);
					var cashinhandob = data[3];
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 5);
					if(reptyp == 1) tit1.innerHTML = "<b><center>" + cashinhandname + "</b>";
					else if(reptyp == 2) tit1.innerHTML = "<b><center>" + cashinhandnamekan + "</b>";
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.innerHTML = "<b><center>Date</b>";
					var tit1 = row.insertCell(1);
					tit1.innerHTML = "<b><center>OB</b>";
					var tit1 = row.insertCell(2);
					tit1.innerHTML = "<b><center>CR</b>";
					var tit1 = row.insertCell(3);
					tit1.innerHTML = "<b><center>DR</b>";
					var tit1 = row.insertCell(4);
					tit1.innerHTML = "<b><center>CB</b>";
					var cascr = 0;
					var casdr = 0;
					for(var a = 0; a < dat.length; a++) {
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = dat[a];
						var tit2 = row.insertCell(1);
						tit2.innerHTML = Number(cashinhandob).toFixed(2);
						var tit2 = row.insertCell(2);
						tit2.innerHTML = Number(cashcre[a]).toFixed(2);
						cascr = cascr + Number(cashcre[a]);
						var tit2 = row.insertCell(3);
						tit2.innerHTML = Number(cashdeb[a]).toFixed(2);
						casdr = casdr + Number(cashdeb[a]);
						var tit2 = row.insertCell(4);
						var cb = (Number(cashinhandob) + Number(cashcre[a]));
						var cb1 = cb - Number(cashdeb[a]);
						tit2.innerHTML = Number(cb1).toFixed(2);
						cashinhandob = cb1;
					}
					//Adding cashinhand total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>Total";
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + cascr.toFixed(2);
					var tit2 = row.insertCell(3);
					tit2.innerHTML = "<b>" + casdr.toFixed(2);
					var tit2 = row.insertCell(4);
					/* //Dispaying Head wise CR DR

					for(var b=0;b<heanam.length;b++)
					{
						var headcr=0;
						var headdr=0;
						
						var table1=document.getElementById("table");
						var rowcount1=table1.rows.length;
						var row=table1.insertRow(rowcount1);
						var tit1=row.insertCell(0);
						tit1.setAttribute('colspan',5);
						tit1.innerHTML="<b><center>"+heanam[b]+"</b>"; 
						
						var table2=document.getElementById("table");
						var rowcount2=table2.rows.length;
						var row=table2.insertRow(rowcount2);
						var tit1=row.insertCell(0);
						tit1.innerHTML="<b><center>Date</b>";
						var tit1=row.insertCell(1);
						tit1.innerHTML="<b><center>OB</b>";
						var tit1=row.insertCell(2);
						tit1.innerHTML="<b><center>CR</b>";
						var tit1=row.insertCell(3);
						tit1.innerHTML="<b><center>DR</b>";
						var tit1=row.insertCell(4);
						tit1.innerHTML="<b><center>CB</b>";
						
						var sta=0;
						for(var c=0;c<dat.length;c++)
						{	
							for(var d=0;d<rec.length;d++)
							{
									if((dat[c]==rec[d][1]) && (heanam[b]==rec[d][0]))
									{
										/* if(!((rec[d][2]==0 && rec[d][5]==0) && (rec[d][3]==0 && rec[d][4]==0)) )
										{ 
											var table=document.getElementById("table");
											var rowcount1=table.rows.length;
											var row=table.insertRow(rowcount1);
											var tit1=row.insertCell(0);
											tit1.innerHTML=dat[c];
											var tit2=row.insertCell(1);
											tit2.innerHTML=Number(rec[d][2]).toFixed(2);
											var tit2=row.insertCell(2);
											tit2.innerHTML=Number(rec[d][3]).toFixed(2);
											headcr=headcr+Number(rec[d][3]);
											var tit2=row.insertCell(3);
											tit2.innerHTML=Number(rec[d][4]).toFixed(2);
											headdr=headdr+Number(rec[d][4]);
											var tit2=row.insertCell(4);
											tit2.innerHTML=Number(rec[d][5]).toFixed(2);
											sta=1;
										//}					
									}
							}
						}
						
							//Adding Head total cr and dr
							var table=document.getElementById("table");
							var rowcount1=table.rows.length;
							var row=table.insertRow(rowcount1);
							var tit1=row.insertCell(0);
							var tit2=row.insertCell(1);
							tit2.innerHTML="<b>Total";
							var tit2=row.insertCell(2);
							tit2.innerHTML="<b>"+headcr.toFixed(2);
							var tit2=row.insertCell(3);
							tit2.innerHTML="<b>"+headdr.toFixed(2);
							var tit2=row.insertCell(4);	
						
						/*  if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						}  
							
					} */
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "engpdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger Cashinhand CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} else if(btnval = "engexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For Cashinhand CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	////////////////////////////////Share//////////////////////////////////////////
	function sharecrdr(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			if(btnval == "sharepdf") var mywin = window.open("");
			xmlhttp.open("GET", "sharecrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var heanamkan = JSON.parse(data[3]);
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
					var gratotcr = 0;
					var gratotdr = 0;
					//Dispaying Head wise CR DR
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var headdr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						if(reptyp == 1) tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						else if(reptyp == 2) tit1.innerHTML = "<b><center>" + heanamkan[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>CR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>DR</b>";
						var tit1 = row.insertCell(4);
						tit1.innerHTML = "<b><center>CB</b>";
						var sta = 0;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									/* if(!((rec[d][2]==0 && rec[d][5]==0) && (rec[d][3]==0 && rec[d][4]==0)) )
									{ */
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									tit2.innerHTML = Number(rec[d][2]).toFixed(2);
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headcr = headcr + Number(rec[d][3]);
									gratotcr = gratotcr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = Number(rec[d][4]).toFixed(2);
									headdr = headdr + Number(rec[d][4]);
									gratotdr = gratotdr + Number(rec[d][4]);
									var tit2 = row.insertCell(4);
									tit2.innerHTML = Number(rec[d][5]).toFixed(2);
									sta = 1;
									//}					
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headcr.toFixed(2);
						var tit2 = row.insertCell(3);
						tit2.innerHTML = "<b>" + headdr.toFixed(2);
						var tit2 = row.insertCell(4);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Total";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(3);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "sharepdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger for Share CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} else if(btnval = "shareexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For Share CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	///////////////////////////////////////////////////////////////////////////////
	////////////////////////////////SB//////////////////////////////////////////
	function sbcrdr(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			if(btnval == "sbpdf") var mywin = window.open("");
			xmlhttp.open("GET", "sbcrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var heanamkan = JSON.parse(data[3]);
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
					var gratotcr = 0;
					var gratotdr = 0;
					//Dispaying Head wise CR DR
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var headdr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						if(reptyp == 1) tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						if(reptyp == 2) tit1.innerHTML = "<b><center>" + heanamkan[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>CR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>DR</b>";
						var tit1 = row.insertCell(4);
						tit1.innerHTML = "<b><center>CB</b>";
						var sta = 0;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									/* if(!((rec[d][2]==0 && rec[d][5]==0) && (rec[d][3]==0 && rec[d][4]==0)) )
									{ */
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									tit2.innerHTML = Number(rec[d][2]).toFixed(2);
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headcr = headcr + Number(rec[d][3]);
									gratotcr = gratotcr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = Number(rec[d][4]).toFixed(2);
									headdr = headdr + Number(rec[d][4]);
									gratotdr = gratotdr + Number(rec[d][4]);
									var tit2 = row.insertCell(4);
									tit2.innerHTML = Number(rec[d][5]).toFixed(2);
									sta = 1;
									//}					
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headcr.toFixed(2);
						var tit2 = row.insertCell(3);
						tit2.innerHTML = "<b>" + headdr.toFixed(2);
						var tit2 = row.insertCell(4);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Total";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(3);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "sbpdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger For SB CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} else if(btnval = "sbexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For SB CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	//////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////Carrier-old profit/loss//////////////////////////////////////////
	function carrierprolos(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			if(btnval == "carrpdf") var mywin = window.open("");
			xmlhttp.open("GET", "carriercrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var heanamkan = JSON.parse(data[3]);
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
					var gratotcr = 0;
					var gratotdr = 0;
					//Dispaying Head wise CR DR
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var headdr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						if(reptyp == 1) tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						else if(reptyp == 2) tit1.innerHTML = "<b><center>" + heanamkan[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>CR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>DR</b>";
						var tit1 = row.insertCell(4);
						tit1.innerHTML = "<b><center>CB</b>";
						var sta = 0;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									/* if(!((rec[d][2]==0 && rec[d][5]==0) && (rec[d][3]==0 && rec[d][4]==0)) )
									{ */
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									tit2.innerHTML = Number(rec[d][2]).toFixed(2);
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headcr = headcr + Number(rec[d][3]);
									gratotcr = gratotcr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = Number(rec[d][4]).toFixed(2);
									headdr = headdr + Number(rec[d][4]);
									gratotdr = gratotdr + Number(rec[d][4]);
									var tit2 = row.insertCell(4);
									tit2.innerHTML = Number(rec[d][5]).toFixed(2);
									sta = 1;
									//}					
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headcr.toFixed(2);
						var tit2 = row.insertCell(3);
						tit2.innerHTML = "<b>" + headdr.toFixed(2);
						var tit2 = row.insertCell(4);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Total";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(3);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "carrpdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger For Carrier-old Profit/Loss CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} else if(btnval = "carrexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For Carrier-old Profit/Loss CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	//////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////TD//////////////////////////////////////////
	function tdcrdr(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			if(btnval == "tdpdf") var mywin = window.open("");
			xmlhttp.open("GET", "tdcrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var heanamkan = JSON.parse(data[3]);
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
					var gratotcr = 0;
					var gratotdr = 0;
					//Dispaying Head wise CR DR
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var headdr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						if(reptyp == 1) tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						else if(reptyp == 2) tit1.innerHTML = "<b><center>" + heanamkan[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>CR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>DR</b>";
						var tit1 = row.insertCell(4);
						tit1.innerHTML = "<b><center>CB</b>";
						var sta = 0;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									/* if(!((rec[d][2]==0 && rec[d][5]==0) && (rec[d][3]==0 && rec[d][4]==0)) )
									{ */
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									tit2.innerHTML = Number(rec[d][2]).toFixed(2);
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headcr = headcr + Number(rec[d][3]);
									gratotcr = gratotcr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = Number(rec[d][4]).toFixed(2);
									headdr = headdr + Number(rec[d][4]);
									gratotdr = gratotdr + Number(rec[d][4]);
									var tit2 = row.insertCell(4);
									tit2.innerHTML = Number(rec[d][5]).toFixed(2);
									sta = 1;
									//}					
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headcr.toFixed(2);
						var tit2 = row.insertCell(3);
						tit2.innerHTML = "<b>" + headdr.toFixed(2);
						var tit2 = row.insertCell(4);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Total";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(3);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "tdpdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger For Term Deposit CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} else if(btnval = "tdexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For Term Deposit CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	//////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////FD//////////////////////////////////////////
	function fdcrdr(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			if(btnval == "fdpdf") var mywin = window.open("");
			xmlhttp.open("GET", "fdcrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var heanamkan = JSON.parse(data[3]);
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
					var gratotcr = 0;
					var gratotdr = 0;
					//Dispaying Head wise CR DR
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var headdr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						if(reptyp == 1) tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						else if(reptyp == 2) tit1.innerHTML = "<b><center>" + heanamkan[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>CR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>DR</b>";
						var tit1 = row.insertCell(4);
						tit1.innerHTML = "<b><center>CB</b>";
						var sta = 0;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									/* if(!((rec[d][2]==0 && rec[d][5]==0) && (rec[d][3]==0 && rec[d][4]==0)) )
									{ */
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									tit2.innerHTML = Number(rec[d][2]).toFixed(2);
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headcr = headcr + Number(rec[d][3]);
									gratotcr = gratotcr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = Number(rec[d][4]).toFixed(2);
									headdr = headdr + Number(rec[d][4]);
									gratotdr = gratotdr + Number(rec[d][4]);
									var tit2 = row.insertCell(4);
									tit2.innerHTML = Number(rec[d][5]).toFixed(2);
									sta = 1;
									//}					
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headcr.toFixed(2);
						var tit2 = row.insertCell(3);
						tit2.innerHTML = "<b>" + headdr.toFixed(2);
						var tit2 = row.insertCell(4);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Total";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(3);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "fdpdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger For Fixed Deposit CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} else if(btnval = "fdexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For Fixed Deposit CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	//////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////RD//////////////////////////////////////////
	function rdcrdr(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			if(btnval == "rdpdf") var mywin = window.open("");
			xmlhttp.open("GET", "rdcrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var heanamkan = JSON.parse(data[3]);
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
					var gratotcr = 0;
					var gratotdr = 0;
					//Dispaying Head wise CR DR
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var headdr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						if(reptyp == 1) tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						else if(reptyp == 2) tit1.innerHTML = "<b><center>" + heanamkan[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>CR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>DR</b>";
						var tit1 = row.insertCell(4);
						tit1.innerHTML = "<b><center>CB</b>";
						var sta = 0;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									/* if(!((rec[d][2]==0 && rec[d][5]==0) && (rec[d][3]==0 && rec[d][4]==0)) )
									{ */
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									tit2.innerHTML = Number(rec[d][2]).toFixed(2);
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headcr = headcr + Number(rec[d][3]);
									gratotcr = gratotcr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = Number(rec[d][4]).toFixed(2);
									headdr = headdr + Number(rec[d][4]);
									gratotdr = gratotdr + Number(rec[d][4]);
									var tit2 = row.insertCell(4);
									tit2.innerHTML = Number(rec[d][5]).toFixed(2);
									sta = 1;
									//}					
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headcr.toFixed(2);
						var tit2 = row.insertCell(3);
						tit2.innerHTML = "<b>" + headdr.toFixed(2);
						var tit2 = row.insertCell(4);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Total";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(3);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "rdpdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger Fro Recurring Deposit CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} else if(btnval = "rdexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For Recurring Deposit CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	//////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////Pigmy//////////////////////////////////////////
	function pigmycrdr(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			if(btnval == "pigmypdf") var mywin = window.open("");
			xmlhttp.open("GET", "pigmycrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var heanamkan = JSON.parse(data[3]);
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
					var gratotcr = 0;
					var gratotdr = 0;
					//Dispaying Head wise CR DR
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var headdr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						if(reptyp == 1) tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						else if(reptyp == 2) tit1.innerHTML = "<b><center>" + heanamkan[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>CR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>DR</b>";
						var tit1 = row.insertCell(4);
						tit1.innerHTML = "<b><center>CB</b>";
						var sta = 0;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									/* if(!((rec[d][2]==0 && rec[d][5]==0) && (rec[d][3]==0 && rec[d][4]==0)) )
									{ */
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									tit2.innerHTML = Number(rec[d][2]).toFixed(2);
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headcr = headcr + Number(rec[d][3]);
									gratotcr = gratotcr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = Number(rec[d][4]).toFixed(2);
									headdr = headdr + Number(rec[d][4]);
									gratotdr = gratotdr + Number(rec[d][4]);
									var tit2 = row.insertCell(4);
									tit2.innerHTML = Number(rec[d][5]).toFixed(2);
									sta = 1;
									//}					
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headcr.toFixed(2);
						var tit2 = row.insertCell(3);
						tit2.innerHTML = "<b>" + headdr.toFixed(2);
						var tit2 = row.insertCell(4);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Total";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(3);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "pigmypdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger For Pigmy Deposit CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} else if(btnval = "pigmyexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For Pigmy Deposit CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	//////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////Loan//////////////////////////////////////////
	function loancrdr(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			if(btnval == "loanpdf") var mywin = window.open("");
			xmlhttp.open("GET", "loancrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var heanamkan = JSON.parse(data[3]);
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
					var gratotcr = 0;
					var gratotdr = 0;
					//Dispaying Head wise CR DR
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var headdr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						if(reptyp == 1) tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						else if(reptyp == 2) tit1.innerHTML = "<b><center>" + heanamkan[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>CR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>DR</b>";
						var tit1 = row.insertCell(4);
						tit1.innerHTML = "<b><center>CB</b>";
						var sta = 0;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									/* if(!((rec[d][2]==0 && rec[d][5]==0) && (rec[d][3]==0 && rec[d][4]==0)) )
									{*/
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									tit2.innerHTML = Number(rec[d][2]).toFixed(2);
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headcr = headcr + Number(rec[d][3]);
									gratotcr = gratotcr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = Number(rec[d][4]).toFixed(2);
									headdr = headdr + Number(rec[d][4]);
									gratotdr = gratotdr + Number(rec[d][4]);
									var tit2 = row.insertCell(4);
									tit2.innerHTML = Number(rec[d][5]).toFixed(2);
									sta = 1;
									//}					
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headcr.toFixed(2);
						var tit2 = row.insertCell(3);
						tit2.innerHTML = "<b>" + headdr.toFixed(2);
						var tit2 = row.insertCell(4);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Total";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(3);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "loanpdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger For Loan CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} else if(btnval = "loanexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For Loan CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	//////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////income and Expanse//////////////////////////////////////////
	function incexpcrdr(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0){
			if(btnval == "incexppdf") var mywin = window.open("");
			var ref = 1;
			xmlhttp.open("GET", "incexpcrdr.php?bracod=" + bracod + "&dat=" + stadat1 + "&ref=" + ref, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					// alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var heanamkan = JSON.parse(data[3]);
					// var subheanam = JSON.parse(data[4]);
					// var subheanamkan = JSON.parse(data[5]);
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
					
					var gratotcr = 0;
					var gratotdr = 0;
					//Dispaying Head wise CR DR
					for (var a = 0; a < heanam.length; a++){
							var headcr = 0;
							var headdr = 0;
							var table1 = document.getElementById("table");
							var rowcount1 = table1.rows.length;
							var row = table1.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							tit1.setAttribute('colspan', 5);
							if(reptyp == 1) tit1.innerHTML ="<b><center>" + heanam[a]  + "</b>";
							else if(reptyp == 2) tit1.innerHTML ="<b><center>" + heanamkan[a]  + "</b>";
							// if(reptyp == 1) tit1.innerHTML ="<b><center>" + heanam[a] + "/" + subheanam[b] + "</b>";
							// else if(reptyp == 2) tit1.innerHTML ="<b><center>" + heanamkan[a] + "/" + subheanamkan[b]  + "</b>";
							var table2 = document.getElementById("table");
							var rowcount2 = table2.rows.length;
							var row = table2.insertRow(rowcount2);
							var tit1 = row.insertCell(0);
							tit1.innerHTML = "<b><center>Date</b>";
							var tit1 = row.insertCell(1);
							tit1.innerHTML = "<b><center>OB</b>";
							var tit1 = row.insertCell(2);
							tit1.innerHTML = "<b><center>CR</b>";
							var tit1 = row.insertCell(3);
							tit1.innerHTML = "<b><center>DR</b>";
							var tit1 = row.insertCell(4);
							tit1.innerHTML = "<b><center>CB</b>";
							var sta = 0;
							for(var c = 0; c < dat.length; c++) {
								for(var d = 0; d < rec.length; d++) {
									if((dat[c] == rec[d][1]) && (heanam[a] == rec[d][0])) {
										var table = document.getElementById("table");
										var rowcount1 = table.rows.length;
										var row = table.insertRow(rowcount1);
										var tit1 = row.insertCell(0);
										tit1.innerHTML = dat[c];
										var tit2 = row.insertCell(1);
										tit2.innerHTML = Number(rec[d][2]).toFixed(2);

										var tit2 = row.insertCell(2);
										tit2.innerHTML = Number(rec[d][3]).toFixed(2);
										headcr = headcr + Number(rec[d][3]);
										gratotcr = gratotcr + Number(rec[d][3]);

										var tit2 = row.insertCell(3);
										tit2.innerHTML = Number(rec[d][4]).toFixed(2);
										headdr = headdr + Number(rec[d][4]);
										gratotdr = gratotdr + Number(rec[d][4]);

										var tit2 = row.insertCell(4);
										tit2.innerHTML = Number(rec[d][5]).toFixed(2);
										sta = 1;
									}
								}
							}

							//Adding Head total cr and dr
							var table = document.getElementById("table");
							var rowcount1 = table.rows.length;
							var row = table.insertRow(rowcount1);
							var tit1 = row.insertCell(0);
							var tit2 = row.insertCell(1);
							tit2.innerHTML = "<b>Total";
							var tit2 = row.insertCell(2);
							tit2.innerHTML = "<b>" + headcr.toFixed(2);
							var tit2 = row.insertCell(3);
							tit2.innerHTML = "<b>" + headdr.toFixed(2);
							var tit2 = row.insertCell(4);
							/* if(sta==0)
							{
								var table1=document.getElementById("table");
								table1.deleteRow(rowcount2-1);
								table1.deleteRow(rowcount2-1);
							} */
					}

					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Total";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(3);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "incexppdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger For Income And Expanses CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} 
					else if(btnval = "incexpexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For Income And Expanses CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	//////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////other//////////////////////////////////////////
	function othercrdr(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			if(btnval == "otherpdf") var mywin = window.open("");
			var ref = 2;
			xmlhttp.open("GET", "othercrdr.php?bracod=" + bracod + "&dat=" + stadat1 + "&ref=" + ref, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					// alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var heanamkan = JSON.parse(data[3]);
					// var subheanam = JSON.parse(data[4]);
					// var subheanamkan = JSON.parse(data[5]);
					// console.log(subheanam)
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;

					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}

					var gratotcr = 0;
					var gratotdr = 0;
					
					//---------------------------------Dispaying Head wise CR DR--------------------------//
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var headdr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						if(reptyp == 1) tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						else if(reptyp == 2) tit1.innerHTML = "<b><center>" + heanamkan[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>CR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>DR</b>";
						var tit1 = row.insertCell(4);
						tit1.innerHTML = "<b><center>CB</b>";
						var sta = 0;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									tit2.innerHTML = Number(rec[d][2]).toFixed(2);
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headcr = headcr + Number(rec[d][3]);
									gratotcr = gratotcr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = Number(rec[d][4]).toFixed(2);
									headdr = headdr + Number(rec[d][4]);
									gratotdr = gratotdr + Number(rec[d][4]);
									var tit2 = row.insertCell(4);
									tit2.innerHTML = Number(rec[d][5]).toFixed(2);
									sta = 1;
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headcr.toFixed(2);
						var tit2 = row.insertCell(3);
						tit2.innerHTML = "<b>" + headdr.toFixed(2);
						var tit2 = row.insertCell(4);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}

					//----------------------Dispaying Sub Head wise CR DR----------------------------------------//
					// for (var a = 0; a < heanam.length; a++) {
					// 	for(var b = 0; b < subheanam.length; b++) {
					// 		var headcr = 0;
					// 		var headdr = 0;
					// 		var table1 = document.getElementById("table");
					// 		var rowcount1 = table1.rows.length;
					// 		var row = table1.insertRow(rowcount1);
					// 		var tit1 = row.insertCell(0);
					// 		tit1.setAttribute('colspan', 5);
					// 		if(reptyp == 1) tit1.innerHTML ="<b><center>" + heanam[a] + "/" + subheanam[b] + "</b>";
					// 		else if(reptyp == 2) tit1.innerHTML ="<b><center>" + heanamkan[a] + "/" + subheanamkan[b]  + "</b>";
					// 		var table2 = document.getElementById("table");
					// 		var rowcount2 = table2.rows.length;
					// 		var row = table2.insertRow(rowcount2);
					// 		var tit1 = row.insertCell(0);
					// 		tit1.innerHTML = "<b><center>Date</b>";
					// 		var tit1 = row.insertCell(1);
					// 		tit1.innerHTML = "<b><center>OB</b>";
					// 		var tit1 = row.insertCell(2);
					// 		tit1.innerHTML = "<b><center>CR</b>";
					// 		var tit1 = row.insertCell(3);
					// 		tit1.innerHTML = "<b><center>DR</b>";
					// 		var tit1 = row.insertCell(4);
					// 		tit1.innerHTML = "<b><center>CB</b>";
					// 		var sta = 0;
					// 		// for(var c = 0; c < dat.length; c++) {
					// 		// 	for(var d = 0; d < rec.length; d++) {
					// 		// 		if((dat[c] == rec[d][1]) && (heanam[a] == rec[d][0]) && (subheanam[b] == rec[d][6])) {
					// 		// 			var table = document.getElementById("table");
					// 		// 			var rowcount1 = table.rows.length;
					// 		// 			var row = table.insertRow(rowcount1);

					// 		// 			var tit1 = row.insertCell(0);
					// 		// 			tit1.innerHTML = dat[c];

					// 		// 			var tit2 = row.insertCell(1);
					// 		// 			tit2.innerHTML = Number(rec[d][2]).toFixed(2);

					// 		// 			var tit2 = row.insertCell(2);
					// 		// 			tit2.innerHTML = Number(rec[d][3]).toFixed(2);

					// 		// 			headcr = headcr + Number(rec[d][3]);
					// 		// 			gratotcr = gratotcr + Number(rec[d][3]);

					// 		// 			var tit2 = row.insertCell(3);
					// 		// 			tit2.innerHTML = Number(rec[d][4]).toFixed(2);

					// 		// 			headdr = headdr + Number(rec[d][4]);
					// 		// 			gratotdr = gratotdr + Number(rec[d][4]);

					// 		// 			var tit2 = row.insertCell(4);
					// 		// 			tit2.innerHTML = Number(rec[d][5]).toFixed(2);
					// 		// 			sta = 1;
					// 		// 		}
					// 		// 	}
					// 		// }

					// 		//Adding Head total cr and dr
					// 		var table = document.getElementById("table");
					// 		var rowcount1 = table.rows.length;
					// 		var row = table.insertRow(rowcount1);
					// 		var tit1 = row.insertCell(0);
					// 		var tit2 = row.insertCell(1);
					// 		tit2.innerHTML = "<b>Total";
					// 		var tit2 = row.insertCell(2);
					// 		tit2.innerHTML = "<b>" + headcr.toFixed(2);
					// 		var tit2 = row.insertCell(3);
					// 		tit2.innerHTML = "<b>" + headdr.toFixed(2);
					// 		var tit2 = row.insertCell(4);
					// 	}
					// }
				
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Total";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(3);
					//////////////Printing///////////////////////////

					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "otherpdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger For Other Transaction CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} 
					else if(btnval = "otherexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For Other Transaction CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	//////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////other Bank Transaction//////////////////////////////////////////
	function bankcrdr(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			if(btnval == "bankpdf") var mywin = window.open("");
			xmlhttp.open("GET", "bankcrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var heanamkan = JSON.parse(data[3]);
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
					var gratotcr = 0;
					var gratotdr = 0;
					//Dispaying Head wise CR DR
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var headdr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						if(reptyp == 1) tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						else if(reptyp == 2) tit1.innerHTML = "<b><center>" + heanamkan[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>CR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>DR</b>";
						var tit1 = row.insertCell(4);
						tit1.innerHTML = "<b><center>CB</b>";
						var sta = 0;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									/* if(!((rec[d][2]==0 && rec[d][5]==0) && (rec[d][3]==0 && rec[d][4]==0)) )
									{ */
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									tit2.innerHTML = Number(rec[d][2]).toFixed(2);
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headcr = headcr + Number(rec[d][3]);
									gratotcr = gratotcr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = Number(rec[d][4]).toFixed(2);
									headdr = headdr + Number(rec[d][4]);
									gratotdr = gratotdr + Number(rec[d][4]);
									var tit2 = row.insertCell(4);
									tit2.innerHTML = Number(rec[d][5]).toFixed(2);
									sta = 1;
									//}					
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headcr.toFixed(2);
						var tit2 = row.insertCell(3);
						tit2.innerHTML = "<b>" + headdr.toFixed(2);
						var tit2 = row.insertCell(4);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Total";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(3);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "bankpdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger For Bank Transaction CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} 
					else if(btnval = "bankexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For Bank Transaction CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	///////////////////////////////////////////////////////////////////////////////////
	////////////////////////////////Inventory Software Transaction//////////////////////////////////////////
	function invcrdr(reptyp, btnval) {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			if(btnval == "invpdf") var mywin = window.open("");
			xmlhttp.open("GET", "invcrdr.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var heanamkan = JSON.parse(data[3]);
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
					var gratotcr = 0;
					var gratotdr = 0;
					//Dispaying Head wise CR DR
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var headdr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						if(reptyp == 1) tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						else if(reptyp == 2) tit1.innerHTML = "<b><center>" + heanamkan[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>CR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>DR</b>";
						var tit1 = row.insertCell(4);
						tit1.innerHTML = "<b><center>CB</b>";
						var sta = 0;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									/* if(!((rec[d][2]==0 && rec[d][5]==0) && (rec[d][3]==0 && rec[d][4]==0)) )
									{ */
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									tit2.innerHTML = Number(rec[d][2]).toFixed(2);
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headcr = headcr + Number(rec[d][3]);
									gratotcr = gratotcr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = Number(rec[d][4]).toFixed(2);
									headdr = headdr + Number(rec[d][4]);
									gratotdr = gratotdr + Number(rec[d][4]);
									var tit2 = row.insertCell(4);
									tit2.innerHTML = Number(rec[d][5]).toFixed(2);
									sta = 1;
									//}					
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headcr.toFixed(2);
						var tit2 = row.insertCell(3);
						tit2.innerHTML = "<b>" + headdr.toFixed(2);
						var tit2 = row.insertCell(4);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Total";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(3);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					if(btnval == "invpdf") {
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>General Ledger For Inventory Transaction CR/DR</font></center></br>');
						mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
						mywin.document.write('<b>Branch Name: ' + branam + '</br>');
						mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
						mywin.document.write('<hr>');
						mywin.document.write('<center>' + table.outerHTML + '</center>');
						var table = document.getElementById("table");
						table.style.visibility = "hidden";
						/* mywin.print();
						mywin.close(); */
					} else if(btnval = "invexcel") {
						//Excel
						var html = text + "<br><center><font size='4'><b>General Ledger For Bank Transaction CR/DR</font></center></br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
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
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	//////////////////////////////////////////////////////////////////////////////////
	function creeng() {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			var mywin = window.open("");
			xmlhttp.open("GET", "glengcre.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var cashinhandob = data[3];
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 4);
					tit1.innerHTML = "<b><center>" + cashinhandname + "</b>";
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.innerHTML = "<b><center>Date</b>";
					var tit1 = row.insertCell(1);
					tit1.innerHTML = "<b><center>OB</b>";
					var tit1 = row.insertCell(2);
					tit1.innerHTML = "<b><center>CR</b>";
					var tit1 = row.insertCell(3);
					tit1.innerHTML = "<b><center>Credited Balance</b>";
					var cascr = 0;
					for(var a = 0; a < dat.length; a++) {
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = dat[a];
						var tit2 = row.insertCell(1);
						tit2.innerHTML = Number(cashinhandob).toFixed(2);
						var tit2 = row.insertCell(2);
						tit2.innerHTML = Number(cashcre[a]).toFixed(2);
						cascr = cascr + Number(cashcre[a]);
						var tit2 = row.insertCell(3);
						var cb = (Number(cashinhandob) + Number(cashcre[a]));
						tit2.innerHTML = Number(cb).toFixed(2);
						cashinhandob = cb;
					}
					//Adding cashinhand total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>Total";
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + cascr.toFixed(2);
					var tit2 = row.insertCell(3);
					var gratotcr = 0;
					//Dispaying Head wise CR DR
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 4);
						tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>CR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>Credited Balance</b>";
						var sta = 0;
						var t = 1;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									/* if(!((rec[d][2]==0 && rec[d][3]==0)) )
									{ */
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									if(t == 1) {
										tit2.innerHTML = Number(rec[d][2]).toFixed(2);
										var cb = Number(rec[d][2]);
									} else {
										tit2.innerHTML = ob;
										var cb = Number(ob);
									}
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headcr = headcr + Number(rec[d][3]);
									gratotcr = gratotcr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = (cb + Number(rec[d][3])).toFixed(2);
									var ob = (cb + Number(rec[d][3])).toFixed(2);
									sta = 1;
									t++;
									//}					
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headcr.toFixed(2);
						var tit2 = row.insertCell(3);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Credit";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotcr.toFixed(2);
					var tit2 = row.insertCell(2);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					mywin.document.write(text); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4"><b>General Ledger Credit</font></center></br>');
					mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
					mywin.document.write('<b>Branch Name: ' + branam + '</br>');
					mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
					mywin.document.write('<hr>');
					mywin.document.write('<center>' + table.outerHTML + '</center>');
					var table = document.getElementById("table");
					table.style.visibility = "hidden";
					/* mywin.print();
					mywin.close(); */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
				}
			}
			xmlhttp.send(null);
		}
	}

	function debeng() {
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var enddat1 = document.form.enddat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			var mywin = window.open("");
			xmlhttp.open("GET", "glengdeb.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					//alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var dat = JSON.parse(data[1]);
					var heanam = JSON.parse(data[2]);
					var cashinhandob = data[3];
					/* var table=document.getElementById("table");
					table.style.visibility="visible"; */
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 4);
					tit1.innerHTML = "<b><center>" + cashinhandname + "</b>";
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.innerHTML = "<b><center>Date</b>";
					var tit1 = row.insertCell(1);
					tit1.innerHTML = "<b><center>OB</b>";
					var tit1 = row.insertCell(2);
					tit1.innerHTML = "<b><center>DR</b>";
					var tit1 = row.insertCell(3);
					tit1.innerHTML = "<b><center>Debited Balance</b>";
					var casdr = 0;
					for(var a = 0; a < dat.length; a++) {
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = dat[a];
						var tit2 = row.insertCell(1);
						tit2.innerHTML = Number(cashinhandob).toFixed(2);
						var tit2 = row.insertCell(2);
						tit2.innerHTML = Number(cashcre[a]).toFixed(2);
						casdr = casdr + Number(cashcre[a]);
						var tit2 = row.insertCell(3);
						var cb = (Number(cashinhandob) - Number(cashdeb[a]));
						tit2.innerHTML = Number(cb).toFixed(2);
						cashinhandob = cb;
					}
					//Adding cashinhand total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>Total";
					var tit2 = row.insertCell(2);
					tit2.innerHTML = "<b>" + casdr.toFixed(2);
					var tit2 = row.insertCell(3);
					var gratotdr = 0;
					//Dispaying Head wise CR DR
					for(var b = 0; b < heanam.length; b++) {
						var headdr = 0;
						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 4);
						tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
						var table2 = document.getElementById("table");
						var rowcount2 = table2.rows.length;
						var row = table2.insertRow(rowcount2);
						var tit1 = row.insertCell(0);
						tit1.innerHTML = "<b><center>Date</b>";
						var tit1 = row.insertCell(1);
						tit1.innerHTML = "<b><center>OB</b>";
						var tit1 = row.insertCell(2);
						tit1.innerHTML = "<b><center>DR</b>";
						var tit1 = row.insertCell(3);
						tit1.innerHTML = "<b><center>Debited Balance</b>";
						var sta = 0;
						var t = 1;
						for(var c = 0; c < dat.length; c++) {
							for(var d = 0; d < rec.length; d++) {
								if((dat[c] == rec[d][1]) && (heanam[b] == rec[d][0])) {
									/* if(!((rec[d][2]==0 && rec[d][3]==0)) )
									{ */
									var table = document.getElementById("table");
									var rowcount1 = table.rows.length;
									var row = table.insertRow(rowcount1);
									var tit1 = row.insertCell(0);
									tit1.innerHTML = dat[c];
									var tit2 = row.insertCell(1);
									if(t == 1) {
										tit2.innerHTML = Number(rec[d][2]).toFixed(2);
										var cb = Number(rec[d][2]);
									} else {
										tit2.innerHTML = ob;
										var cb = Number(ob);
									}
									var tit2 = row.insertCell(2);
									tit2.innerHTML = Number(rec[d][3]).toFixed(2);
									headdr = headdr + Number(rec[d][3]);
									gratotdr = gratotdr + Number(rec[d][3]);
									var tit2 = row.insertCell(3);
									tit2.innerHTML = (cb - Number(rec[d][3])).toFixed(2);
									var ob = (cb - Number(rec[d][3])).toFixed(2);
									sta = 1;
									t++;
									//}					
								}
							}
						}
						//Adding Head total cr and dr
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						var tit2 = row.insertCell(1);
						tit2.innerHTML = "<b>Total";
						var tit2 = row.insertCell(2);
						tit2.innerHTML = "<b>" + headdr.toFixed(2);
						var tit2 = row.insertCell(3);
						/* if(sta==0)
						{
							var table1=document.getElementById("table");
							table1.deleteRow(rowcount2-1);
							table1.deleteRow(rowcount2-1);
						} */
					}
					//Adding Head total cr and dr
					var table = document.getElementById("table");
					var rowcount1 = table.rows.length;
					var row = table.insertRow(rowcount1);
					var tit1 = row.insertCell(0);
					tit1.setAttribute('colspan', 2);
					tit1.innerHTML = "<b>Grand Debit";
					var tit2 = row.insertCell(1);
					tit2.innerHTML = "<b>" + gratotdr.toFixed(2);
					var tit2 = row.insertCell(2);
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table = document.getElementById("table");
					table.style.visibility = "visible";
					mywin.document.write(text); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4"><b>General Ledger Debit</font></center></br>');
					mywin.document.write('<b>Branch Code: ' + bracod + '</br>');
					mywin.document.write('<b>Branch Name: ' + branam + '</br>');
					mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b></br></br>');
					mywin.document.write('<hr>');
					mywin.document.write('<center>' + table.outerHTML + '</center>');
					var table = document.getElementById("table");
					table.style.visibility = "hidden";
					/* mywin.print();
					mywin.close(); */
					//Clearing the Table Values
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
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
					<table style="width:100%;margin-left:-1%">
						<tr>
							<td align="lift">
								<font color="white" size="5">GENERAL LEDGER</font>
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
				<form name="form" id="form" >
					<table  style="width:10%">
						<?php
							//Including Start Date ,End date,Branch Code and Branch Name 
							include 'bracodnam.php';
						?>

						<tr >
							<td colspan="3"></br></td>
						</tr>&nbsp;

						<tr style="background-color:gray;border-bottom:1px solid #000; border-top:1px solid #000;">
							<td colspan="4" style="border-right:1px solid #000;border-left:1px solid #000;"></br>
								<center>
									<button type="button" onclick="generate()" class="btn btn-info" 
									style="background-color:#172d44;width:170px;;height:45px;font-size:20px" 
									onmouseover="this.style.background='#2a537d';color:'black'" onmouseout="this.style.background='#172d44';color:'white'"
									onfocus="this.style.background='#2a537d';color:'black'" onfocusout="this.style.background='#172d44';color:'white'">Generate </button>
									</br></br>
									<center> <font size="4" ><b><u>SHOW</u></b></font></center> <br>
									&nbsp; &nbsp; <button type="button" onclick="creeng()" class="btn btn-info"style="width:100px;">All Head CR </button>
									&nbsp; &nbsp;  <button type="button" onclick="debeng()" class="btn btn-info"style="width:120px;">All Head DR</button>
								</br></br>
							</center>
							</td>

						</tr>

						<tr style="background-color:gray;border-top:1px solid #000;">
							<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;vertical-align:top">
								<center>
									<font size="6"><u> <b>English Report</font></u></br></br>

									&nbsp; 
									<button type="button" value="engpdf" onclick="crdreng(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">Cashinhand 
									</br>DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="engexcel" onclick="crdreng(1,this.value)" class="btn btn-info" style="width:120px;height:50px;">Cashinhand </br>DR/CR to Excel</button></br></br>

									&nbsp; 
									<button type="button" value="sharepdf" onclick="sharecrdr(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">Share DR/CR</button>
									&nbsp; &nbsp;  

									<button type="button" value="shareexcel" onclick="sharecrdr(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">Share DR/CR </br>to Excel</button></br></br>

									&nbsp; 
									<button type="button" value="sbpdf" onclick="sbcrdr(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">SB DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="sbexcel" onclick="sbcrdr(1,this.value)" class="btn btn-info" style="width:120px;height:50px;">SB DR/CR </br>to Excel</button></br></br>

									&nbsp; 
									<button type="button" value="tdpdf" onclick="tdcrdr(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">TD DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="tdexcel" onclick="tdcrdr(1,this.value)" class="btn btn-info" style="width:120px;height:50px;">TD DR/CR </br>to Excel</button></br></br>

									&nbsp; 
									<button type="button" value="fdpdf" onclick="fdcrdr(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">FD DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="fdexcel" onclick="fdcrdr(1,this.value)" class="btn btn-info" style="width:120px;height:50px;">FD DR/CR </br>to Excel</button></br></br>

									&nbsp; 
									<button type="button" value="rdpdf" onclick="rdcrdr(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">RD DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="rdexcel" onclick="rdcrdr(1,this.value)" class="btn btn-info" style="width:120px;height:50px;">RD DR/CR 
									</br>to Excel</button></br></br>

									&nbsp; 
									<button type="button" value="pigmypdf" onclick="pigmycrdr(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">Pigmy DR/CR
									</button>
									&nbsp; &nbsp; 
									<button type="button" value="pigmyexcel" onclick="pigmycrdr(1,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									Pigmy DR/CR </br>to Excel</button></br></br>

									&nbsp; 
									<button type="button" value="loanpdf" onclick="loancrdr(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">Loan DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="loanexcel" onclick="loancrdr(1,this.value)" class="btn btn-info" style="width:120px;height:50px;">Loan DR/CR </br>to Excel</button></br></br>

									&nbsp; 
									<button type="button" value="incexppdf" onclick="incexpcrdr(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Inc&Exp DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="incexpexcel" onclick="incexpcrdr(1,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									Inc&Exp DR/CR </br>to Excel</button></br></br>

									&nbsp; 
									<button type="button" value="bankpdf" onclick="bankcrdr(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Bank DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="bankexcel" onclick="bankcrdr(1,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									Bank DR/CR </br>to Excel</button></br></br>

									&nbsp; 
									<button type="button" value="otherpdf" onclick="othercrdr(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Other DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="otherexcel" onclick="othercrdr(1,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									Other DR/CR </br>to Excel</button></br></br>

									&nbsp; 
									<button type="button" value="carrpdf" onclick="carrierprolos(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">Carrier-old <br>Profit/Loss</button>
									&nbsp; &nbsp; 
									<button type="button" value="carrexcel" onclick="carrierprolos(1,this.value)" class="btn btn-info" style="width:120px;height:50px;">Carrier-old Profit </br>or Loss to Excel</button></br></br>

									&nbsp; 
									<button type="button" value="invpdf" onclick="invcrdr(1,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Inventory DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="invexcel" onclick="invcrdr(1,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									Inventory DR/CR </br>to Excel</button></br></br>
								</center>
							</td>

							<td colspan="2" style="border-right:1px solid #000;vertical-align:top">
								<center>
									<font size="6"><u> <b>Kannada Report</font></u></br></br>

									&nbsp; <button type="button" value="engpdf" onclick="crdreng(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Cashinhand </br>DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="engexcel" onclick="crdreng(2,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									Cashinhand </br>DR/CR to Excel</button></br></br>

									&nbsp; <button type="button" value="sharepdf" onclick="sharecrdr(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Share DR/CR</button>
									&nbsp; &nbsp;  
									<button type="button" value="shareexcel" onclick="sharecrdr(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Share DR/CR </br>to Excel</button></br></br>

									&nbsp; <button type="button" value="sbpdf" onclick="sbcrdr(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">SB DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="sbexcel" onclick="sbcrdr(2,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									SB DR/CR </br>to Excel</button></br></br>

									&nbsp; <button type="button" value="tdpdf" onclick="tdcrdr(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">TD DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="tdexcel" onclick="tdcrdr(2,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									TD DR/CR </br>to Excel</button></br></br>

									&nbsp; <button type="button" value="fdpdf" onclick="fdcrdr(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">FD DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="fdexcel" onclick="fdcrdr(2,this.value)" class="btn btn-info" style="width:120px;height:50px;">FD DR/CR </br>to Excel</button></br></br>

									&nbsp; <button type="button" value="rdpdf" onclick="rdcrdr(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">RD DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="rdexcel" onclick="rdcrdr(2,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									RD DR/CR </br>to Excel</button></br></br>

									&nbsp; <button type="button" value="pigmypdf" onclick="pigmycrdr(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Pigmy DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="pigmyexcel" onclick="pigmycrdr(2,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									Pigmy DR/CR </br>to Excel</button></br></br>

									&nbsp; <button type="button" value="loanpdf" onclick="loancrdr(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Loan DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="loanexcel" onclick="loancrdr(2,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									Loan DR/CR </br>to Excel</button></br></br>

									&nbsp; <button type="button" value="incexppdf" onclick="incexpcrdr(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Inc&Exp DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="incexpexcel" onclick="incexpcrdr(2,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									Inc&Exp DR/CR </br>to Excel</button></br></br>

									&nbsp; <button type="button" value="bankpdf" onclick="bankcrdr(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Bank DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="bankexcel" onclick="bankcrdr(2,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									Bank DR/CR </br>to Excel</button></br></br>

									&nbsp; <button type="button" value="otherpdf" onclick="othercrdr(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Other DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="otherexcel" onclick="othercrdr(2,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									Other DR/CR </br>to Excel</button></br></br>

									&nbsp; <button type="button" value="carrpdf" onclick="carrierprolos(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">Carrier-old <br>Profit/Loss</button>
									&nbsp; &nbsp; 
									<button type="button" value="carrexcel" onclick="carrierprolos(2,this.value)" class="btn btn-info" style="width:120px;height:50px;">Carrier-old Profit </br>or Loss to Excel</button></br></br>

									&nbsp; <button type="button" value="invpdf" onclick="invcrdr(2,this.value)" class="btn btn-info"style="width:120px;height:50px;">
									Inventory DR/CR</button>
									&nbsp; &nbsp; 
									<button type="button" value="invexcel" onclick="invcrdr(2,this.value)" class="btn btn-info" style="width:120px;height:50px;">
									Inventory DR/CR </br>to Excel</button></br></br>
								</center>
							</td>
						</tr>

						<tr>
							<td colspan="5">
								<center>
									</br>
									<button type="button" class="btn btn-info"  style="width:140px;height:40px;font-size:18px" 
									onclick="
										//Clearing the Table Values
										var table1=document.getElementById('table');
										var rowcount1=table1.rows.length;
										var j=0;
										for (var i=0;i<=rowcount1-1;i++)
										{
											table1.deleteRow(j);
										} 
										document.getElementById('form').reset();">
										<span class="glyphicon glyphicon-refresh"><b>REFRESH</span>
									</button>&nbsp; &nbsp;
									<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
									<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
								</center>	
								<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table">
								</table>
							</td>
						</tr>
					</table>
				</form>
				</center>
			</div>
		</div>
	</div>

</body>
</html>

