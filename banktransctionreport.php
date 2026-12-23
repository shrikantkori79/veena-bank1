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
window.onload=function(e){
	 window.history.forward(0);
	  var table=document.getElementById("table");
 table.style.visibility="hidden";  
  document.form.stadat.focus();
//////////////Fecting Head names////////////
 gettingheadnames();  
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  }; 
 var xmlhttp=newobject();
var dat1;
var dat2;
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
	//Global Declaration 
	var headname;
	var ob;
	var datecrdr;
	var cb;
	function generate()
	{
		var bracod=document.form.bracod.value;
		var stadat1="";
		var enddat1="";
		var stadat=new Date(document.form.stadat.value);
		stadat1=document.form.stadat.value;
		var enddat=new Date(document.form.enddat.value);
		enddat1=document.form.enddat.value;
		if(xmlhttp && bracod!=0)
		{ 
			//Showing loading image//////////////////
			document.getElementById("loaimg").src="loading_image.gif";
			xmlhttp.open("GET","banktransactiongenbal.php?bracod="+bracod+"&dat="+stadat1+"&enddat="+enddat1,true);
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
				{
					// alert(xmlhttp.responseText);
					var data =xmlhttp.responseText.split("||");
					// alert(data)
					document.getElementById("loaimg").src="";
					if(data[0]==1)
					{
						alert("Genereted Successfully");
					}
					else 
					{
						alert("Failed"); 
						alert(xmlhttp.responseText);
					}
				}	
			}
			xmlhttp.send(null);
		}
	}

	function balengtitle()
	{
		var table=document.getElementById("table");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit3=row.insertCell(0);
		tit3.innerHTML="<b>BANK Head NAME";
		var tit4=row.insertCell(1);
		tit4.innerHTML="<b>BANK BALANCE";
	}

	function balkantitle()
	{
		var table=document.getElementById("table");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit2=row.insertCell(0);
		tit2.innerHTML="<b>ಬ್ಯಾಂಕ ಹೆಸರು ";
		var tit4=row.insertCell(1);
		tit4.innerHTML="<b>ಬ್ಯಾಂಕ  ಬಾಕಿ";
	}

	function show(lan){
		var bracod = document.form.bracod.value;
		var stadat1 = document.form.stadat.value;
		var branam = document.form.branam.value;
		//Print Date
		printdate();
		if(xmlhttp && bracod != 0) {
			xmlhttp.open("GET", "banktrangenbal.php?bracod=" + bracod + "&dat=" + stadat1, true);
			xmlhttp.onreadystatechange = function() {
				if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					// alert(xmlhttp.responseText);
					var data = xmlhttp.responseText.split("||");
					var rec = JSON.parse(data[0]);
					var heanam = JSON.parse(data[1]);
					var heanamkan = JSON.parse(data[2]);
					// alert(heanamkan);
					// var mywin=window.open("");
					var table1 = document.getElementById("table");
					var rowcount1 = table1.rows.length;
					var j = 0;
					for(var i = 0; i <= rowcount1 - 1; i++) {
						table1.deleteRow(j);
					}
					
					var oldbal = 0;
					for(var b = 0; b < heanam.length; b++) {
						var headcr = 0;
						var headdr = 0;

						var table1 = document.getElementById("table");
						var rowcount1 = table1.rows.length;
						var row = table1.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						tit1.setAttribute('colspan', 5);
						if(lan == 1){
							tit1.innerHTML = "<b><center>" + heanam[b] + "</b>";
							balengtitle()
						} 
						else if(lan == 2){
							tit1.innerHTML = "<b><center>" + heanamkan[b] + "</b>";
							balkantitle()

						} 
						oldbal = 0;
						for(var d = 0; d < rec.length; d++) {
							if((heanam[b] == rec[d][0])) {
								var table = document.getElementById("table");
								var rowcount1 = table.rows.length;
								var row = table.insertRow(rowcount1);
								var tit1 = row.insertCell(0);
								if(lan == 1) tit1.innerHTML = rec[d][1]
								else tit1.innerHTML = rec[d][4]
								var tit2 = row.insertCell(1);
								tit2.style.textAlign = 'right';
								tit2.innerHTML = Number(-(rec[d][2])).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								oldbal = oldbal +  Number(-(rec[d][2]));
							}
						}

						//Adding Total
						var table = document.getElementById("table");
						var rowcount1 = table.rows.length;
						var row = table.insertRow(rowcount1);
						var tit1 = row.insertCell(0);
						// tit1.setAttribute('colspan', 3);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = '<b>Total</b>';
						var tit1 = row.insertCell(1);
						tit1.style.textAlign = 'right';
						tit1.innerHTML = "<b>" + oldbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
					}

					var mywin=window.open("");
					var table=document.getElementById("table");
					table.style.visibility="visible";
					// mywin.document.write(text); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4"><b>BANK Balancing Details</font></center><br>');
					mywin.document.write('<hr>');
					mywin.document.write('<b>Branch Code: '+bracod +'<br>');
					mywin.document.write('<b>Branch Name: '+branam +'<br>');
					// mywin.document.write('<b>SB Name: '+deptyp +'<br>');
					mywin.document.write('<b>Date: '+stadat1+'</b><br><br>');
					mywin.document.write('<center>'+table.outerHTML+'</center>');

					var table=document.getElementById("table");
					table.style.visibility="hidden";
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
					<font color="white" size="5">OTHER BANK TRANSACTION REPORT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
<form name="form" id="form" >
<table  style="width:10%">
<?php
	//Including Start Date ,End date,Branch Code and Branch Name 
	include 'bracodnam.php';
?>

<tr >
<td colspan="4"><br></td>
</tr>

<tr style="background-color:gray;border-bottom:1px solid #000; border-top:1px solid #000;">
<td colspan="4" style="border-right:1px solid #000;border-left:1px solid #000;"><br>
<center>
<button type="button" onclick="generate()" class="btn btn-info" 
style="background-color:#172d44;width:170px;;height:45px;font-size:20px" onmouseover="this.style.background='#2a537d';color:'black'" onmouseout="this.style.background='#172d44';color:'white'"
onfocus="this.style.background='#2a537d';color:'black'" onfocusout="this.style.background='#172d44';color:'white'">Generate </button>
<br><br>
<button type="button" onclick="show(1)" class="btn btn-info" 
style="background-color:#172d44;width:250px;;height:45px;font-size:20px" onmouseover="this.style.background='#2a537d';color:'black'" onmouseout="this.style.background='#172d44';color:'white'"
onfocus="this.style.background='#2a537d';color:'black'" onfocusout="this.style.background='#172d44';color:'white'">Show Report In English</button>
<button type="button" onclick="show(2)" class="btn btn-info" 
style="background-color:#172d44;width:250px;;height:45px;font-size:20px" onmouseover="this.style.background='#2a537d';color:'black'" onmouseout="this.style.background='#172d44';color:'white'"
onfocus="this.style.background='#2a537d';color:'black'" onfocusout="this.style.background='#172d44';color:'white'">Show Report In Kannada</button>
<br><br></td>
</tr>

<tr>
<td   colspan="4"><center><br>
<button type="button" class="btn btn-info"  style="width:140px;height:40px;font-size:18px" onclick="
								//Clearing the Table Values
	var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
    document.getElementById('form').reset();" >
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; &nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table">
</table>
</td>
</tr>

</form></center>
</div>
</div>
</div>
</body>
</html>

