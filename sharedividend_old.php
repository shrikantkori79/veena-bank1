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
<script src="header.js"></script>
<script>
	var xmlhttp = newobject();
	window.onload = function(e) {
		window.history.forward(0);
		document.form.shanameng.focus();
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		var upbutton = document.getElementById("upbutton");
		upbutton.style.visibility = "hidden";
	};

	document.onkeydown = function(e) {
		if(e.ctrlKey && (e.keyCode === 85)) {
			return false;
		}
		if(e.keyCode === 27) //Escape 
			window.open("empty.php", "blankpage");
	};

	function checkdate(dat) {
		var stadat = new Date(document.form.stadat.value);
		var enddat = new Date(document.form.enddat.value);
		if(enddat < stadat) {
			if(dat == 1) {
				alert("Start Date Should Be Less than End Date");
				document.form.stadat.value = document.form.enddat.value;
			} else if(dat == 2) {
				alert("End Date Should Be Greater Than Start Date");
				document.form.enddat.value = document.form.stadat.value;
			}
		}
	}

	function check() {
		var day = document.form.day.value;
		var divper = document.form.divper.value;
		if(day && isNaN(day)) {
			alert("Enter Day in Numbers Only");
			document.form.day.value = "";
			document.form.day.focus();
		}
		if(divper && isNaN(divper)) {
			alert("Enter Day in Numbers Only");
			document.form.divper.value = "";
			document.form.divper.focus();
		}
	}

	var data;

	function generate() {
		/////////////Checking empty at a time///////////////
		var val = 0;
		if(document.form.shanameng.value == 0) {
			alert("Please Choose Share Type");
			val = 1;
			document.form.shanameng.focus();
		} 
		else {
			var list = document.getElementsByTagName("input");
			for(var i = 0; i < list.length; i++) {
				if(list[i].value == "") {
					alert("Some Fields Are Empty");
					list[i].focus();
					val = 1;
					break;
				}
			}
		}
		if(val == 0) {
			var xmlhttp = newobject();
			var shanameng = document.form.shanameng.value;
			var typofsb = document.form.typofsb.value;
			var accnum = document.form.accnum.value;
			if(xmlhttp && shanameng && typofsb) {
				//Showing loading image//////////////////
				document.getElementById("loaimg").src = "loading_image.gif";
				var stadat = document.form.stadat.value;
				var enddat = document.form.enddat.value;
				var day = document.form.day.value;
				var divper = document.form.divper.value;
				xmlhttp.open("GET", "shadivigen.php?shanam=" + shanameng + "&stadat=" + stadat + "&enddat=" + enddat + "&day=" + day + "&divper=" + divper + "&typofsb=" + typofsb + "&accnum=" + accnum, true);
				xmlhttp.onreadystatechange = function() {
					if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						document.getElementById("loaimg").src = "";
						if(xmlhttp.responseText == "null") alert("No Accounts");
						else {
							alert("Generated Successfully");
							var upbutton = document.getElementById("upbutton");
							upbutton.style.visibility = "visible";
							// alert(xmlhttp.responseText)
							data = JSON.parse(xmlhttp.responseText);
						}
					}
				}
				xmlhttp.send(null);
			}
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

	function show(btnval) {
		//Clearing the Table Values
		var table1 = document.getElementById("table");
		var rowcount1 = table1.rows.length;
		var j = 0;
		for(var i = 0; i <= rowcount1 - 1; i++) {
			table1.deleteRow(j);
		}
		var bracod = document.form.bracod.value;
		var shatyp = document.form.shanameng.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		var totpro = 0;
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.innerHTML = "<b>SL.No";
		var tit2 = row.insertCell(1);
		tit2.innerHTML = "<b>Share No";
		var tit3 = row.insertCell(2);
		tit3.innerHTML = "<b>Share Holder Name";
		var tit4 = row.insertCell(3);
		tit4.innerHTML = "<b>Production";
		var tit4 = row.insertCell(4);
		tit4.innerHTML = "<b>SB Acc.No";
		var table = document.getElementById("table");
		var rowcount = table.rows.length;
		var cnt = 1;
		for(var i = 0; i < data.length; i++) {
			var row = table.insertRow(rowcount + (cnt - 1));
			var cell1 = row.insertCell(0);
			cell1.innerHTML = cnt;
			var cell2 = row.insertCell(1);
			cell2.innerHTML = data[i][0]; //Share No
			var cell3 = row.insertCell(2);
			cell3.innerHTML = data[i][1]; //Share Holder Name
			var cell4 = row.insertCell(3);
			cell4.style.textAlign = "right";
			cell4.innerHTML = Math.round(data[i][2]); //Production
			totpro = totpro + Math.round(data[i][2]);
			var cell3 = row.insertCell(4);
			cell3.style.textAlign = "right";
			cell3.innerHTML = data[i][3]; //SB acc.no
			cnt++;
		}
		//Adding Total Production
		var table = document.getElementById("table");
		var rowcount1 = table.rows.length;
		var row = table.insertRow(rowcount1);
		var tit1 = row.insertCell(0);
		tit1.setAttribute('colspan', 3);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = '<b>Total Production</b>';
		var tit1 = row.insertCell(1);
		tit1.style.textAlign = 'right';
		tit1.innerHTML = totpro;
		var tit1 = row.insertCell(2);
		var table = document.getElementById("table");
		table.style.visibility = "visible";
		if(btnval == "pdf") {
			var mywin = window.open("");
			mywin.document.write(text); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>Share Dividend Details</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
			mywin.document.write('<b>Branch Name: ' + branam + '<br>');
			mywin.document.write('<b>Share Name: ' + shatyp + '<br>');
			mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
			mywin.document.write('<center>' + table.outerHTML + '</center>');
			/* mywin.print();
			mywin.close(); */
		} 
		else if(btnval = "excel") {
			//Excel
			var html = text + "<br><center><font size='4'><b>Share Dividend Details</font></center><br>" + "<b>Branch Code: " + bracod + "<br><b>Branch Name: " + branam + "<br><b>Share Name: " + shatyp + "<br>" + "<b>From: " + dat1 + " To: " + dat2 + "</b><br><br>" + table.outerHTML;
			window.open('data:application/vnd.ms-excel,' + encodeURIComponent(html));
		}
		var table = document.getElementById("table");
		table.style.visibility = "hidden";
		//Clearing the Table Values
		var table1 = document.getElementById("table");
		var rowcount1 = table1.rows.length;
		var j = 0;
		for(var i = 0; i <= rowcount1 - 1; i++) {
			table1.deleteRow(j);
		}
	}


	//////////////////////Showing Share Notice//////////
	function sharenotice(){

		var shanameng = document.form.shanameng.value;
		var typofsb = document.form.typofsb.value;
		var accnum = document.form.accnum.value;
		var bracod = document.form.bracod.value;
		var shatyp = document.form.shanameng.value;
		var branam = document.form.branam.value;

		//Print Date
		printdate();

		var totpro = 0;
		// var table = document.getElementById("table");
		// var rowcount1 = table.rows.length;
		// var row = table.insertRow(rowcount1);
		// var tit1 = row.insertCell(0);
		// tit1.innerHTML = "<b>SL.No";
		// var tit2 = row.insertCell(1);
		// tit2.innerHTML = "<b>Share No";
		// var tit3 = row.insertCell(2);
		// tit3.innerHTML = "<b>Share Holder Name";
		// var tit4 = row.insertCell(3);
		// tit4.innerHTML = "<b>Production";
		// var tit4 = row.insertCell(4);
		// tit4.innerHTML = "<b>SB Acc.No";
		// var table = document.getElementById("table");
		// var rowcount = table.rows.length;
		// var cnt = 1;
		var mywin = window.open("");
		
		for(var i = 0; i < data.length; i++) {
			// data[i][0]; //Share No
			
			//  data[i][1]; //Share Holder Name
			// Math.round(data[i][2]); //Production

			// totpro = totpro + Math.round(data[i][2]);
			
			// cell3.innerHTML = data[i][3]; //SB acc.no
			
			mywin.document.write(text1); //Header File

			mywin.document.write('<hr>');

			mywin.document.write('<center><font size="4"><b>ಶೇರ್ ನೋಟಸು</font></center>');

			mywin.document.write('<hr>');


			let shastadat = new Date(document.form.stadat.value);
			let shastaday = shastadat.getUTCDate();
			let shastamon = shastadat.getUTCMonth();
			let shastayea = shastadat.getUTCFullYear();
			var shastamon1 = shastadat.toLocaleString("en-us", {
				month: "short"
			});
			let shastadat1 = shastaday + "/" + (shastamon + 1) + "/" + shastayea;
			let shastadat2 = shastaday + "/" + shastamon1 + "/" + shastayea;

			let shaenddat = new Date(document.form.enddat.value);
			let shaendday = shaenddat.getUTCDate();
			let shaendmon = shaenddat.getUTCMonth();
			let shaendyea = shaenddat.getUTCFullYear();

			var shaendmon1 = shaenddat.toLocaleString("en-us", {
				month: "short"
			});//Month Name in Short

			let shaenddat1 = shaendday + "/" + (shaendmon + 1) + "/" + shaendyea;
			let shaenddat2 = shaendday + "/" + shaendmon1 + "/" + shaendyea;

			var stadat = new Date();
			var staday = stadat.getUTCDate();
			var stamon = stadat.getUTCMonth();
			var stayea = stadat.getUTCFullYear();
			var dat2 = staday + "/" + (stamon + 1) + "/" + stayea;
			var dat4 = new Date();
			var day = dat4.getUTCDate();

			var mon = dat4.toLocaleString("en-us", {
				month: "short"
			});

			var yea = dat4.getUTCFullYear();
			if(day < 10) day = "0" + day;
			var stadat2 = day + " " + mon + " " + yea;
			// alert(stadat2)


			// mywin.document.write("<center><table>");
			// mywin.document.write("<tr>");
			// mywin.document.write("<td> ಶೇರ್ ಖಾತೆ ನಂ: " + data[i][0] + "</td>");
			// mywin.document.write("</tr>");
			// mywin.document.write("</table></center>");

			mywin.document.write('<center> ಶೇರ್ ಖಾತೆ ನಂ: ' + data[i][0] + '&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;ಶೇರ್ ಹಣ: ' + Number(data[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + '</center><br>');

			mywin.document.write('<br><center> ಶ್ರೀ: ' + data[i][1] + ' ಸಾ|| ' + stadat2 + '</center><br>');

			// mywin.document.write('<br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;');

			// mywin.document.write('ತಾವು ಈ ಸೊಸಾಯಿಟಿಯಿಂದ ತೆಗೆದುಕೊಂಡ <u>' + shanameng + '</u> ಸಾಲದ ಖಾತೆಯ ಮೇಲೆ ದಿನಾಂಕ ' + stadat2 + '  ರ ವರೆಗೆ ಆಗುವ ಸಾಲದ ಬಡ್ಡಿ ರೂ. ' + Number(data[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' ಯನ್ನು ದಿನಾಂಕ <u>' + stadat2 + '</u> ಒಳಗಾಗಿ ಸೊಸಾಯಿಟಿಯ ನಿಯಮದ ಪ್ರಕಾರ ತುಂಬಬೇಕು. ತಾವು ಈ ಮುದ್ದತ್ತಿಗೆ' + ' ಸರಿಯಾಗಿ ತುಂಬದಿದ್ದಲ್ಲಿ'+ Number(data[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + ' ದಂಡದ ಬಡ್ಡಿಯನ್ನು ಆಕರಿಸಲಾಗುವುದು. ಮುಂದೆ ಸಾಲದ ಸೌಲಭ್ಯ ದೊರೆಯಲಾರದು. ಕಾರಣ ತಾವು ಮುದ್ದತ್ತಿಗೆ ನಿಮ್ಮ ಸಾಲದ ಬಡ್ಡಿಯನ್ನು ತುಂಬಿ ಸೊಸಾಯಿಟಿಯೊಂದಿಗೆ ಸಹಕರಿಸಬೇಕಾಗಿ ವಿನಂತಿ ನೋಟಸು.<br>' + ' <center>(ಸೂಚನೆ: ಬಡ್ಡಿ ತುಂಬಲು ಸೊಸಾಯಿಟಿಗೆ ಬರುವಾಗ ಈ ನೋಟಸು ತರಬೇಕು) </center><br>' + ' &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; ಮುಖ್ಯ ಕಾರ್ಯನಿರ್ವಾಹಕರು ' + ' <br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; ದಿನಾಂಕ: ' + stadat2);

			mywin.document.write('<br><br><br>');
		}
		// var mywin = window.open("");
		// mywin.document.write(text); //Header File
		// mywin.document.write('<hr>');
		// mywin.document.write('<center><font size="4"><b>Share Dividend Details</font></center><br>');
		// mywin.document.write('<hr>');
		// mywin.document.write('<b>Branch Code: ' + bracod + '<br>');
		// mywin.document.write('<b>Branch Name: ' + branam + '<br>');
		// mywin.document.write('<b>Share Name: ' + shatyp + '<br>');
		// mywin.document.write('<b>From: ' + dat1 + ' To: ' + dat2 + '</b><br><br>');
		// mywin.document.write('<center>' + table.outerHTML + '</center>');	
	}


	//////////////////////Showing Sb Account Numbers///////////////////////
	function printcuslisandoldbal(typofsb) {
		if(xmlhttp && typofsb) {
			xmlhttp.open("GET", "sbcuslisandoldbalfetch.php?typofsb=" + typofsb, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					var select2 = document.getElementById("accnum");
					select2.options.length = 0
					select2.options[select2.options.length] = new Option("");
					var sbaccno = xmlhttp.responseText.split("||");
					//alert(xmlhttp.responseText)
					if(xmlhttp.responseText) {
						for(var i = 2; i <= (sbaccno.length) - 2; i++) {
							select2.options[select2.options.length] = new Option(sbaccno[i], sbaccno[i]);
						}
					} else if(sbaccno == "") alert("No Accounts");
				}
			}
			xmlhttp.send(null);
		}
	}

	////////////////////////////////////////////////////////////////////////
	////////////////Share Dividend Update to SB Account//////////////////////

	function update() {
		var xmlhttp = newobject();
		var updat = document.form.updat.value;
		var shanameng = document.form.shanameng.value;
		var enddat = document.form.enddat.value;
		var typofsb = 0;
		var accnum = 0;
		if(document.form.typofsb.value) typofsb = document.form.typofsb.value;
		if(document.form.accnum.value) accnum = document.form.accnum.value;
		if(xmlhttp && updat && shanameng && typofsb) {
			//Showing loading image//////////////////
			document.getElementById("loaimg").src = "loading_image.gif";
			var arr = JSON.stringify(data);
			///SENDING DATA TO PHP FILE USING POST METHOD INSTADE OF GET METHOD BECAUSE IT IS GIVING URL IS TOO LARGE//////////////
			$.ajax({
				type: "POST", //type of method
				url: "shareinterestupdation.php", //your page
				data: {
					typofsb: typofsb,
					updat: updat,
					accnum: accnum,
					arr: arr,
					shanameng: shanameng,
					enddat: enddat
				}, // passing the values
				success: function(res) {
					//do what you want here...
					document.getElementById("loaimg").src = "";
					var upbutton = document.getElementById("upbutton");
					upbutton.style.visibility = "hidden";
					if(res == 1) alert("Updated Successfully");
					else alert(res);
				}
			});
			//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		} else alert("Some Fields are empty");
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
							<font color="white" size="5">SHARE DIVIDENT</font>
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
			<form name="form" method="POST" action="<?php $_PHP_SELF ?>" method="POST" id="form1" 
			onsubmit="return message();">
				<table  style="width:70%">
					<tr>
						<td>
							<font color="red">*</font>
							<font color="white">Share Type</font><br>
							<?php
								$sql1="select shanameng from mastershare order by shanameng";
								$result1=mysqli_query($con,$sql1);
								if($result1)
								{
									echo'<select name="shanameng"  id="shanameng" required style="height:30;width:220" >';
									echo'<option value="0"></option>';
									while($res1=mysqli_fetch_array($result1))
									{
										echo'<option>'.$res1[0].'</option>';
									}
									echo'</select>';
								}
							?>
						</td>
						<td>
							<font color="red">*</font>
							<font color="white">Start Date</font><br>
							<input type="date" name="stadat" style="width:220px" value="<?php echo $_SESSION["logdate"];?>" onfocusout="checkdate('1')" required>
						</td>
						<td>
							<font color="red">*</font><font color="white">End Date</font><br>
							<input type="date" name="enddat" style="width:220px" value="<?php echo $_SESSION["logdate"];?>" onfocusout="checkdate('2')" required>
						</td>
						<td rowspan=2>
							<center>
								<img id="loaimg" style="margin-left:40%;" >
							</center>
						</td>
					</tr>

					<tr><td>&nbsp; &nbsp; </td></tr>

					<tr>
						<td>
							<font color="red">*</font><font color="white">Transaction Day</font><br>
							<input type="text" name="day" onkeyup="check(this.value)" required>
							<input type="hidden" name="bracod"  value="<?php echo $_SESSION['branchcode'];?>">
							<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>">
						</td>
						<td colspan="2">
							<font color="red">*</font><font color="white">Div%</font><br>
							<input type="text" name="divper" onkeyup="check(this.value)" required>
						</td>
					</tr>

					<tr>
						<td>&nbsp; &nbsp; </td>
					</tr>

					<tr>
						<td>
							<font color="red">*</font><font color="white">SB Deposit Types</font><br>
							<?php
								$sql1="select deptypeng from mastersb order by deptypeng";
								$result1=mysqli_query($con,$sql1);
								if($result1)
								{
									echo'<select name="typofsb" onfocusout="printcuslisandoldbal(this.value)" required style="height:30;width:220">';
									echo'<option></option>';
									while($res1=mysqli_fetch_array($result1))
									{
										echo'<option>'.$res1[0].'</option>';
									}
									echo'</select>';
								}
							?>
						</td>
						<td>
							<font color="red">*</font><font color="white">Account No</font><br>
							<select name="accnum" id="accnum" style="height:30;width:220"/>
								<option></option>
							</select>
						</td>
					</tr>

					<tr><td>&nbsp; &nbsp; </td></tr>

					<tr>
						<td colspan="3">
							<!-- <center> -->
								<button class="btn btn-info btn-lg" type="button"
								style="font-size:18px;width:150px;height:45px;background-color:#172d44" 
								onmouseover="this.style.background='#2a537d';color:'black'"
								onmouseout="this.style.background='#172d44';color:'white'"
								onfocus="this.style.background='#2a537d';color:'black'" 
								onfocusout="this.style.background='#172d44';color:'white'"
								onclick="generate()"> <b>GENERATE</b> </button>

								<button class="btn btn-info btn-lg" style="font-size:18px;width:150px;height:45px" type="button" onclick="show(this.value)" value="pdf"><b>SHOW IN PDF</button>

								<button class="btn btn-info btn-lg" style="font-size:18px;width:170px;height:45px" type="button" onclick="show(this.value)" value="excel"><b>SHOW IN EXCEL</button>

								<!-- Adding Button TO SHOW NOTICE -->
								<button class="btn btn-info btn-lg" style="font-size:18px;width:170px;height:45px" type="button" onclick="sharenotice()"><b>SHOW NOTICE</button>
							<!-- <center> -->
						</td>
					</tr>

					<tr><td colspan=3><hr color="white"></td></tr>

					<tr>
						<td colspan="3">
							<font color="red">*</font><font color="white">Update Date</font><br>
							<input type="date" name="updat"  style="width:220px" value="<?php echo $_SESSION["logdate"];?>" >&nbsp; &nbsp; &nbsp; &nbsp;
							<button class="btn btn-info btn-lg" type="button" id="upbutton" 
							style="font-size:18px;width:180px;height:60px;background-color:#172d44" 
							onmouseover="this.style.background='#2a537d';color:'black'" 
							onmouseout="this.style.background='#172d44';color:'white'"
							onfocus="this.style.background='#2a537d';color:'black'"
							onfocusout="this.style.background='#172d44';color:'white'"
							onclick="update()"> <b>UPDATE TO <br> DATABASE </b></button> 
						</td>
					</tr>

					<tr><td colspan=3><hr color="white"></td></tr>

					<tr>
						<td colspan="3">
							<center>
								<button type="button" class="btn btn-info btn-lg" style="width:150px;height:45px;font-size:18px"  
								onclick="document.getElementById('form1').reset();
								var select1 = document.getElementById('shanameng');
											select1value=0;
											document.form.shanameng.focus();
											var table1=document.getElementById('table');
											var rowcount1=table1.rows.length;
											var j=1;
											for (var i=1;i<=rowcount1-1;i++){
												table1.deleteRow(j);
											}
								data=0;">
								<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; &nbsp; 
								<a href="empty.php" class="btn btn-info btn-lg" style="width:170px;height:45px;font-size:18px" >
								<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
							</center><br><br>
						</td>
					</tr>

				</table>
				<table border="1" cellspacing="0" cellpadding="2" class="Blanktable"   width="50%" id="table">
				</table>
			</form>
		</div>
	</div>
</div>

</body>
</html>