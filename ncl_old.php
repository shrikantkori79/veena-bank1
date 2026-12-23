<?php
	include 'session.php';
	include 'connection.php';
	if(!$con)
	{
		echo"Failed to connect the mysql:".mysqli_connect_error();
	}
?>
<html>
<head> 
	<script src="w3.js"></script>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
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
								<font color="white" size="5">NCL REPORT</font>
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
					<table  style="width:10%">
						<tr>
							<td >
								<font color="red">*</font>
								<font color="white">Start Date</font> <br>
								<input type="date" name="stadat" id="stadat"  value="<?php echo $_SESSION["logdate"];?>" 
								required style="width:180px">
							</td>
							<td>
								<?php
									include 'connection.php';
									if(!$con)
									{
										echo"Failed to connect the mysql:".mysqli_connect_error();
									}
									echo '<font color="red">*</font><font color="white">Branch Code</font><br>
									<select name="bracod"  id="bracod" onchange="printbranam(this.value)" style="width:170;height:30"/>';
									echo '<option value=0></option>';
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

									echo '</td>
									<td colspan=2>
									<font color="red">*</font><font color="white">Branch Name</font><br>
									<select name="branam" id="branam" onchange="printbracod(this.value)"  style="width:300;height:30"/>';
									echo '<option value=0></option>';
									if($res2)
									{
										while($rec2=mysqli_fetch_array($res2))
										{
											echo '<option>'.$rec2[0].'</option>';	
										}
										echo '</select>';
									}
								?>
							</td>
							<td>
								<center>
									<img id="loaimg" style="margin-left:40%;" />
							</td>
						</tr>

						<tr><td>&nbsp; &nbsp; </td></tr>

						<!-- <tr>
							<td >
								<font color="red">*</font>
								<font color="white">Start Date</font> <br>
								<input type="date" name="stadat" id="stadat"  value="<?php echo $_SESSION["logdate"];?>" 
								required style="width:180px">
							</td>
							<td >
								<font color="red">*</font>
								<font color="white">End Date</font> <br>
								<input type="date" name="enddat" id="enddat"  value="<?php echo $_SESSION["logdate"];?>" 
								required style="width:180px">
							</td>
						</tr> -->

						<tr><td>&nbsp; &nbsp; </td></tr>

						<tr>
							<td colspan="2">
								<fieldset style="width:100%">
									<legend align="center" style="font-size:15px">Type Of Loan</legend>
									<input type="radio" name="typofloa" id="typofloa" checked value="1" 
									onclick="printloatyp();" onfocusout="printloatyp();"/> Installment Loans
									<br> <input type="radio" name="typofloa"  id="typofloa" value="2" 
									onclick="printloatyp();" onfocusout="printloatyp()" /> Non-Installment Loans
								</fieldset>
							</td>
							<td style="vertical-align:top">
								<font color="white">List of Loans</font><br>
								<select name="loanamlis" id="loanamlis" required style="width:250px;height:30px">
									<option></option>
								</select>
							</td>
						</tr>

						<tr><td>&nbsp; &nbsp; </td></tr>

						<tr>
							<td colspan="3">
								<center>
									<button type="button" onclick="generate()" class="btn btn-info" 
										style="width:110px;background-color:#172d44;height:45px;font-size:16px" 
										onmouseover="this.style.background='#2a537d';color:'black'" 
										onmouseout="this.style.background='#172d44';color:'white'"
										onfocus="this.style.background='#2a537d';color:'black'" 
										onfocusout="this.style.background='#172d44';color:'white'">GENERATE 
									</button>&nbsp; &nbsp; 
									<button type="button" onclick="showengrep()" class="btn btn-info" 
										style="width:180px;background-color:#172d44;height:45px;font-size:16px" 
										onmouseover="this.style.background='#2a537d';color:'black'" 
										onmouseout="this.style.background='#172d44';color:'white'"
										onfocus="this.style.background='#2a537d';color:'black'" 
										onfocusout="this.style.background='#172d44';color:'white'">SHOW ENG REPORT
									</button>&nbsp; &nbsp; 
									<button type="button" onclick="showkanrep()" class="btn btn-info" 
										style="width:180px;background-color:#172d44;height:45px;font-size:16px" 
										onmouseover="this.style.background='#2a537d';color:'black'" 
										onmouseout="this.style.background='#172d44';color:'white'"
										onfocus="this.style.background='#2a537d';color:'black'" 
										onfocusout="this.style.background='#172d44';color:'white'">SHOW KAN REPORT
									</button><br><br>
									<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
										<span class="glyphicon glyphicon-refresh">REFRESH</span>
									</button>&nbsp; &nbsp; 
									<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
									<span class="glyphicon glyphicon-remove" >EXIT</span></a>
								</center>
							</td>
						</tr>

						<tr>
							<td colspan="3">
								<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table" style="font-size:12;">
								</table>
							</td>
						</tr>
					</table>
				</form>
			</div>
		</div>
	</div>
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
		var select;

		function printloatyp() {
			var xmlhttp = newobject();
			if(xmlhttp) {
				var loan = document.getElementsByName('typofloa');
				select = document.getElementById("loanamlis");
				select.options.length = 0;
				if(loan[0].checked) {
					xmlhttp.open("GET", "installmentloan.php?", true);
					xmlhttp.onreadystatechange = function() {
						if(xmlhttp.readyState == 4) {
							if(xmlhttp.responseText) {
								select = document.getElementById("loanamlis");
								select.options.length = 0;
								select.options[select.options.length] = new Option();
								var data1;
								data1 = xmlhttp.responseText.split("||");
								for(var i = 0; i <= (data1.length) - 2; i = i + 1) {
									select.options[select.options.length] = new Option(data1[i], data1[i]);
								}
							}
						}
					}
					xmlhttp.send(null);
				} 
				else if(loan[1].checked) {
					xmlhttp.open("GET", "noninstallmentloan.php?", true);
					xmlhttp.onreadystatechange = function() {
						if(xmlhttp.readyState == 4) {
							if(xmlhttp.responseText) {
								select = document.getElementById("loanamlis");
								select.options.length = 0;
								select.options[select.options.length] = new Option();
								var data2;
								data2 = xmlhttp.responseText.split("||");
								for(var i = 0; i <= (data2.length) - 2; i = i + 1) {
									select.options[select.options.length] = new Option(data2[i], data2[i]);
								}
								//document.form.loanameng.focus();
							}
						}
					}
					xmlhttp.send(null);
				}
			}
		}

		function generate() {
			var bracod = document.form.bracod.value;
			var stadat = document.form.stadat.value;
			// var enddat = document.form.enddat.value;
			var typofloa = document.form.typofloa.value;
			var loanamlis = document.form.loanamlis.value;
			if(xmlhttp && bracod != 0) {
				//Showing loading image//////////////////
				document.getElementById("loaimg").src = "loading_image.gif";
				xmlhttp.open("GET", "nclrep.php?bracod=" + bracod + "&sdat=" + stadat + "&typofloa=" + typofloa + 
				"&loanamlis=" + loanamlis, true);
				xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						document.getElementById("loaimg").src = "";
						//alert(xmlhttp.responseText);
						var data = xmlhttp.responseText;
						if(xmlhttp.responseText == 1) alert("Genereted Successfully");
						else {
							alert("No Records");
							alert(xmlhttp.responseText);
						}
					}
				}
				xmlhttp.send(null);
			}
		}

		function nclheadingeng() {
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			row.style.textAlign = "center";

			var tit1 = row.insertCell(0);
			tit1.innerHTML = "<b>Sl.No</b>";

			var tit1 = row.insertCell(1);
			tit1.innerHTML = "<b>Loaner Name</b>";

			var tit1 = row.insertCell(2);
			tit1.innerHTML = "<b>Loan.No</b>";

			var tit1 = row.insertCell(3);
			tit1.innerHTML = "<b>Customer ID</b>";

			var tit1 = row.insertCell(4);
			tit1.innerHTML = "<b>Loan Balance</b>";

			var tit1 = row.insertCell(5);
			tit1.innerHTML = "<b>Share Type</b>";

			var tit1 = row.insertCell(6);
			tit1.innerHTML = "<b>Share Number</b>";

			var tit1 = row.insertCell(7);
			tit1.innerHTML = "<b>Share Balance</b>";

			var tit1 = row.insertCell(8);
			tit1.innerHTML = "<b>SB Type</b>";

			var tit1 = row.insertCell(9);
			tit1.innerHTML = "<b>SB Acc Number</b>";

			var tit1 = row.insertCell(10);
			tit1.innerHTML = "<b>Uttar No</b>";

			var tit1 = row.insertCell(11);
			tit1.innerHTML = "<b>Acre/Gunte</b>";

			var tit1 = row.insertCell(12);
			tit1.innerHTML = "<b>Crop</b>";


			var tit1 = row.insertCell(13);
			tit1.innerHTML = "<b>Survey Number</b>";

			var tit1 = row.insertCell(14);
			tit1.innerHTML = "<b>Valuation</b>";

			var tit1 = row.insertCell(15);
			tit1.innerHTML = "<b>Land Place</b>";

			var tit1 = row.insertCell(16);
			tit1.innerHTML = "<b>Place</b>";

			var tit1 = row.insertCell(17);
			tit1.innerHTML = "<b>Gender</b>";

			var tit1 = row.insertCell(18);
			tit1.innerHTML = "<b>Caste</b>";

			var tit1 = row.insertCell(19);
			tit1.innerHTML = "<b>Category</b>";

			var tit1 = row.insertCell(20);
			tit1.innerHTML = "<b>Mobile No</b>";

			var tit1 = row.insertCell(21);
			tit1.innerHTML = "<b>DCC Account No</b>";

			var tit1 = row.insertCell(22);
			tit1.innerHTML = "<b>Pan Card No</b>";

			var tit1 = row.insertCell(23);
			tit1.innerHTML = "<b>Aadhar Card No</b>";

			var tit1 = row.insertCell(24);
			tit1.innerHTML = "<b>Ration Card No</b>";
		}

		function nclheadingkan() {
			var table = document.getElementById("table");
			var rowcount1 = table.rows.length;
			var row = table.insertRow(rowcount1);
			row.style.textAlign = "center";
			var row = table.insertRow(rowcount1);
			row.style.textAlign = "center";
			var tit1 = row.insertCell(0);
			tit1.innerHTML = "<b>ಕ್ರಮ.ಸಂಖ್ಯೆ</b>";
			
			var tit1 = row.insertCell(1);
			tit1.innerHTML = "<b>ಸಾಲಗಾರರ ಹೆಸರು</b>";

			var tit1 = row.insertCell(2);
			tit1.innerHTML = "<b>ಸಾಲದ ಸಂಖ್ಯೆ</b>";

			var tit1 = row.insertCell(3);
			tit1.innerHTML = "<b>ಸದಸ್ಯ ಸಂಖ್ಯೆ</b>";

			var tit1 = row.insertCell(4);
			tit1.innerHTML = "<b>ಸಾಲದ ಬಾಕಿ</b>";


			var tit1 = row.insertCell(5);
			tit1.innerHTML = "<b>ಶೇರ್ ಹೆಸರು</b>";

			var tit1 = row.insertCell(6);
			tit1.innerHTML = "<b>ಶೇರ್ ನಂಬರ</b>";

			var tit1 = row.insertCell(7);
			tit1.innerHTML = "<b>ಶೇರ್ ಬಾಕಿ</b>";

			var tit1 = row.insertCell(8);
			tit1.innerHTML = "<b>ಡಿಪೋಸಿಟ್ ಹೆಸರು</b>";

			var tit1 = row.insertCell(9);
			tit1.innerHTML = "<b>ಡಿಪೋಸಿಟ್ ಖಾತೆ ನಂಬರ</b>";

			var tit1 = row.insertCell(10);
			tit1.innerHTML = "<b>ಉತಾರ ನಂಬರ್</b>";

			var tit1 = row.insertCell(11);
			tit1.innerHTML = "<b>ಎಕರೆ/ಗುಂಟೆ</b>";

			var tit1 = row.insertCell(12);
			tit1.innerHTML = "<b>ಬೆಳೆ</b>";


			var tit1 = row.insertCell(13);
			tit1.innerHTML = "<b>ಸರ್ವೇ ನಂಬರ</b>";

			var tit1 = row.insertCell(14);
			tit1.innerHTML = "<b>ಮೌಲ್ಯಮಾಪನ</b>";

			var tit1 = row.insertCell(15);
			tit1.innerHTML = "<b>ಜಾಗದ ಊರು</b>";

			var tit1 = row.insertCell(16);
			tit1.innerHTML = "<b>ಊರು</b>";

			var tit1 = row.insertCell(17);
			tit1.innerHTML = "<b>ಲಿಂಗ</b>";

			var tit1 = row.insertCell(18);
			tit1.innerHTML = "<b>ಜಾತಿ</b>";

			var tit1 = row.insertCell(19);
			tit1.innerHTML = "<b>ಪಂಗಡ</b>";

			var tit1 = row.insertCell(20);
			tit1.innerHTML = "<b>ಮೊಬೈಲ್ ನಂಬರ</b>";

			var tit1 = row.insertCell(21);
			tit1.innerHTML = "<b>ಡಿ.ಸಿ.ಸಿ ಬ್ಯಾಂಕ್ ಖಾತೆ ನಂಬರ</b>";

			var tit1 = row.insertCell(22);
			tit1.innerHTML = "<b>ಪ್ಯಾನ್ ಕಾರ್ಡ್ ನಂಬರ</b>";

			var tit1 = row.insertCell(23);
			tit1.innerHTML = "<b>ಆಧಾರ ಕಾರ್ಡ್ ನಂಬರ</b>";

			var tit1 = row.insertCell(24);
			tit1.innerHTML = "<b>ರೇಶನ ಕಾರ್ಡ್ ನಂಬರ</b>";

		}

		function showengrep() {
			var bracod = document.form.bracod.value;
			var stadat = document.form.stadat.value;
			// var enddat = document.form.enddat.value;
			var typofloa = document.form.typofloa.value;
			var loanamlis = document.form.loanamlis.value;
			var branam = document.form.branam.value;
			if(xmlhttp && bracod != 0) {
				var mywin = window.open("");
				xmlhttp.open("GET", "nclreportsho.php?bracod=" + bracod, true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						// alert(xmlhttp.responseText);
						if(xmlhttp.responseText == 0) alert("No Records");
						else {
							var data = JSON.parse(xmlhttp.responseText);
							nclheadingeng();
							var slno = 1;
							for(var i = 0; i < data.length; i++){
								var table = document.getElementById("table");
								var rowcount1 = table.rows.length;
								var row = table.insertRow(rowcount1);

								var tit1 = row.insertCell(0);
								tit1.innerHTML = slno;

								var tit1 = row.insertCell(1);
								tit1.innerHTML = data[i][12]; //Cusnam

								var tit1 = row.insertCell(2);
								tit1.innerHTML = data[i][0]; //loan num

								var tit1 = row.insertCell(3);
								tit1.innerHTML = data[i][11];  //Customer ID

								var tit1 = row.insertCell(4);
								tit1.style.textAlign = "right";
								tit1.innerHTML = Number(data[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");  //Loan Balance

								var tit1 = row.insertCell(5);
								tit1.innerHTML = data[i][19];  //Share Type

								var tit1 = row.insertCell(6);
								tit1.innerHTML = data[i][20];  //Share Number

								var tit1 = row.insertCell(7);
								tit1.style.textAlign = "right";
								tit1.innerHTML = data[i][21];  //Share Balance

								var tit1 = row.insertCell(8);
								tit1.innerHTML = data[i][22];  //SB Type

								var tit1 = row.insertCell(9);
								tit1.innerHTML = data[i][23];  //SB Acc Number

								var tit1 = row.insertCell(10);
								tit1.innerHTML = data[i][4];  //Uttar No

								var tit1 = row.insertCell(11);
								tit1.innerHTML = `${data[i][5]} / ${data[i][6]}`;  //Acre/Gunte

								var tit1 = row.insertCell(12);
								tit1.innerHTML = data[i][7]; //Crop
								
								var tit1 = row.insertCell(13);
								tit1.innerHTML = data[i][9];  //Survey Number
								
								var tit1 = row.insertCell(14);
								tit1.innerHTML = data[i][8];   //Valuation
								
								var tit1 = row.insertCell(15);
								tit1.innerHTML = data[i][10]; //Land Place
								
								var tit1 = row.insertCell(16);
								tit1.innerHTML = data[i][14];  //Place
								
								var tit1 = row.insertCell(17);
								if(data[i][18] == 1) var gen = "MALE";
								else gen = "FEMALE";
								tit1.innerHTML = gen;  //Gender
								
								var tit1 = row.insertCell(18);
								tit1.innerHTML = data[i][15];  //Caste
								
								var tit1 = row.insertCell(19);
								tit1.innerHTML = data[i][16];  //Category
								
								var tit1 = row.insertCell(20);
								tit1.innerHTML = data[i][17];  //Mobile No
								
								var tit1 = row.insertCell(21);
								tit1.innerHTML = data[i][27];  //DCC Account No
								
								var tit1 = row.insertCell(22);
								tit1.innerHTML = data[i][28];  //Pan Card No
								
								var tit1 = row.insertCell(23);
								tit1.innerHTML = data[i][29];  //Aadhar Card No
								
								var tit1 = row.insertCell(24);
								tit1.innerHTML = data[i][30];  //Ration Card No
								slno++;
							}
							//////////////Printing///////////////////////////
							//var mywin=window.open("");
							var table = document.getElementById("table");
							table.style.visibility = "visible";
							mywin.document.write(text); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4px"><b>NCL REPORT</Font></center><br>');
							mywin.document.write('<hr>');
							mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
							mywin.document.write('<b>Branch Name: ' + branam + '<br>');
							var dat1 = new Date(stadat);
							var day = dat1.getUTCDate();
							var mon = dat1.getUTCMonth() + 1;
							var yea = dat1.getUTCFullYear();
							if(day < 10) day = "0" + day;
							if((mon) < 10) mon = "0" + (mon);
							var dat3 = day + '/' + (mon) + '/' + yea;
							// var dat1 = new Date(enddat);
							// var day = dat1.getUTCDate();
							// var mon = dat1.getUTCMonth() + 1;
							// var yea = dat1.getUTCFullYear();
							// if(day < 10) day = "0" + day;
							// if((mon) < 10) mon = "0" + (mon);
							// var dat2 = day + '/' + (mon) + '/' + yea;
							mywin.document.write('<b>From Date: ' + dat3 +  '<br>');
							mywin.document.write('<center>' + table.outerHTML + '</center>');
							/////////////Export to Excel Sheet////////////////////////////////
							var html = text + "<br><center><font size='4'><b>NCL REPORT</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>From Date: " + dat3 + "<br><br>" + table.outerHTML;
							var blob = new Blob([html], {
								type: "application/vnd.ms-excel"
							});
							var blobUrl = URL.createObjectURL(blob);
							window.location = blobUrl;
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
				}
				xmlhttp.send(null);
			}
		}

		function showkanrep() {
			var bracod = document.form.bracod.value;
			var stadat = document.form.stadat.value;
			// var enddat = document.form.enddat.value;
			var typofloa = document.form.typofloa.value;
			var loanamlis = document.form.loanamlis.value;
			var branam = document.form.branam.value;
			if(xmlhttp && bracod != 0) {
				var mywin = window.open("");
				xmlhttp.open("GET", "nclreportsho.php?bracod=" + bracod, true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						//alert(xmlhttp.responseText);
						if(xmlhttp.responseText == 0) alert("No Records");
						else {
							var data = JSON.parse(xmlhttp.responseText);
							nclheadingkan();
							var slno = 1;
							for(var i = 0; i < data.length; i++) {
								var table = document.getElementById("table");
								var rowcount1 = table.rows.length;
								var row = table.insertRow(rowcount1);

								var tit1 = row.insertCell(0);
								tit1.innerHTML = slno;

								var tit1 = row.insertCell(1);
								tit1.innerHTML = data[i][13]; //Cusnam

								var tit1 = row.insertCell(2);
								tit1.innerHTML = data[i][0]; //loan num

								var tit1 = row.insertCell(3);
								tit1.innerHTML = data[i][11];  //Customer ID

								var tit1 = row.insertCell(4);
								tit1.style.textAlign = "right";
								tit1.innerHTML = Number(data[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");  //Loan Balance

								var tit1 = row.insertCell(5);
								tit1.innerHTML = data[i][31];  //Share Type

								var tit1 = row.insertCell(6);
								tit1.innerHTML = data[i][20];  //Share Number

								var tit1 = row.insertCell(7);
								tit1.style.textAlign = "right";
								tit1.innerHTML = data[i][21];  //Share Balance

								var tit1 = row.insertCell(8);
								tit1.innerHTML = data[i][32];  //SB Type

								var tit1 = row.insertCell(9);
								tit1.innerHTML = data[i][23];  //SB Acc Number

								var tit1 = row.insertCell(10);
								tit1.innerHTML = data[i][4];  //Uttar No

								var tit1 = row.insertCell(11);
								tit1.innerHTML = `${data[i][5]} / ${data[i][6]}`;  //Acre/Gunte

								var tit1 = row.insertCell(12);
								tit1.innerHTML = data[i][7]; //Crop
								
								var tit1 = row.insertCell(13);
								tit1.innerHTML = data[i][9];  //Survey Number
								
								var tit1 = row.insertCell(14);
								tit1.innerHTML = data[i][8];   //Valuation
								
								var tit1 = row.insertCell(15);
								tit1.innerHTML = data[i][10]; //Land Place
								
								var tit1 = row.insertCell(16);
								tit1.innerHTML = data[i][24];  //Place
								
								var tit1 = row.insertCell(17);
								if(data[i][18] == 1) var gen = "ಗಂಡು";
								else gen = "ಹೆಣ್ಣು";
								tit1.innerHTML = gen;  //Gender
								
								var tit1 = row.insertCell(18);
								tit1.innerHTML = data[i][25];  //Caste
								
								var tit1 = row.insertCell(19);
								tit1.innerHTML = data[i][26];  //Category
								
								var tit1 = row.insertCell(20);
								tit1.innerHTML = data[i][17];  //Mobile No
								
								var tit1 = row.insertCell(21);
								tit1.innerHTML = data[i][27];  //DCC Account No
								
								var tit1 = row.insertCell(22);
								tit1.innerHTML = data[i][28];  //Pan Card No
								
								var tit1 = row.insertCell(23);
								tit1.innerHTML = data[i][29];  //Aadhar Card No
								
								var tit1 = row.insertCell(24);
								tit1.innerHTML = data[i][30];  //Ration Card No

								slno++;
							}
							//////////////Printing///////////////////////////
							//var mywin=window.open("");
							var table = document.getElementById("table");
							table.style.visibility = "visible";
							mywin.document.write(text1); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4px"><b>NCL ಮಾಹಿತಿ</Font></center><br>');
							mywin.document.write('<hr>');
							mywin.document.write('<b>ಬ್ರಾಂಚ ಕೋಡ: ' + bracod + '<br>');
							mywin.document.write('<b>ಬ್ರಾಂಚ ಹೆಸರು: ' + branam + '<br>');
							var dat1 = new Date(stadat);
							var day = dat1.getUTCDate();
							var mon = dat1.getUTCMonth() + 1;
							var yea = dat1.getUTCFullYear();
							if(day < 10) day = "0" + day;
							if((mon) < 10) mon = "0" + (mon);
							var dat3 = day + '/' + (mon) + '/' + yea;
							// var dat1 = new Date(enddat);
							// var day = dat1.getUTCDate();
							// var mon = dat1.getUTCMonth() + 1;
							// var yea = dat1.getUTCFullYear();
							// if(day < 10) day = "0" + day;
							// if((mon) < 10) mon = "0" + (mon);
							// var dat2 = day + '/' + (mon) + '/' + yea;
							mywin.document.write('<b>ದಿನಾಂಕ: ' + dat3 + '<br>');
							mywin.document.write('<center>' + table.outerHTML + '</center>');
							/////////////Export to Excel Sheet////////////////////////////////
							var html = text + "<br><center><font size='4'><b>NCL ಮಾಹಿತಿ</font></center><br>" + "<b>ಬ್ರಾಂಚ ಕೋಡ: " + bracod + "<br><b>ಬ್ರಾಂಚ ಹೆಸರು: " + branam + "<br><b>ದಿನಾಂಕ: " + dat3 + "<br><br>" + table.outerHTML;
							var blob = new Blob([html], {
								type: "application/vnd.ms-excel"
							});
							var blobUrl = URL.createObjectURL(blob);
							window.location = blobUrl;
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
				}
				xmlhttp.send(null);
			}
		}


	</script>
</body>
</html>