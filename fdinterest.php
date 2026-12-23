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
 var xmlhttp=newobject();
window.onload=function(e){
	 window.history.forward(0);
  document.form.fixtyp.focus(); 
 var table=document.getElementById("table");
 table.style.visibility="hidden";   
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
var data;
function generate()
{
	 /////////////Checking empty at a time///////////////
	 var val=0;
	if(document.form.fixtyp.value==0)
	{
		alert("Please Choose FD Type");
		val=1;
		document.form.fixtyp.focus();
	}
	if(val==0)
	{
		var xmlhttp=newobject();
		var fixtyp=document.form.fixtyp.value;
			if(xmlhttp && fixtyp)
			{ 
				//document.body.style.cursor = 'wait';
				//Showing loading image//////////////////
		document.getElementById("loaimg").src="loading_image.gif";
		
				var stadat=document.form.stadat.value;
				 xmlhttp.open("GET","fdinterestgen.php?fixtyp="+fixtyp+"&tilldat="+stadat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
						//alert(xmlhttp.responseText)
						//document.body.style.cursor = 'default';
						 document.getElementById("loaimg").src="";
						 
					    if(xmlhttp.responseText=="null")
							alert("No Accounts");
						else
						{
							alert("Generated Successfully");
							data=JSON.parse(xmlhttp.responseText);
						}
					}	
				}
				xmlhttp.send(null);
			}	
	}
}
function generateplaint()
{
	 /////////////Checking empty at a time///////////////
	 var val=0;
	if(document.form.fixtyp.value==0)
	{
		alert("Please Choose FD Type");
		val=1;
		document.form.fixtyp.focus();
	}
	if(val==0)
	{
		var xmlhttp=newobject();
		var fixtyp=document.form.fixtyp.value;
			if(xmlhttp && fixtyp)
			{ 
				//document.body.style.cursor = 'wait';
				//Showing loading image//////////////////
		document.getElementById("loaimg").src="loading_image.gif";
		
				var stadat=document.form.stadat.value;
				 xmlhttp.open("GET","fdinterestgenactual.php?fixtyp="+fixtyp+"&tilldat="+stadat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
						//alert(xmlhttp.responseText)
						//document.body.style.cursor = 'default';
						 document.getElementById("loaimg").src="";
						 
					    if(xmlhttp.responseText=="null")
							alert("No Accounts");
						else
						{
							alert("Generated Successfully");
							data=JSON.parse(xmlhttp.responseText);
						}
					}	
				}
				xmlhttp.send(null);
			}	
	}
}
function update()
{
	/////////////Checking empty at a time///////////////
	 var val=0;
	if(document.form.fixtyp.value==0)
	{
		alert("Please Choose FD Type");
		val=1;
		document.form.fixtyp.focus();
	}
	if(val==0)
	{
		var xmlhttp=newobject();
		var fixtyp=document.form.fixtyp.value;
		var updat=document.form.updat.value;
			if(xmlhttp && fixtyp && updat)
			{ 
				//var rec=JSON.stringify(data);
				//Showing loading image//////////////////
			document.getElementById("loaimg1").src="loading_image.gif";
		
				 xmlhttp.open("GET","fdinterestupdation.php?fixtyp="+fixtyp+"&updat="+updat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						//alert(xmlhttp.responseText)
						 document.getElementById("loaimg1").src="";
						 
					    if(xmlhttp.responseText=="Inserted")
							alert("Updated Successfully");
						else
							alert(xmlhttp.responseText);
					}	
				}
				xmlhttp.send(null);
			}	
	}
}
function printdate()
{
	var stadat=new Date(document.form.stadat.value);
	var staday=stadat.getUTCDate();
	var stamon=stadat.getUTCMonth();
	var stayea=stadat.getUTCFullYear();
	dat2=staday+"/"+(stamon+1)+"/"+stayea;
}
function show(btnval)
{
	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	
	var bracod=document.form.bracod.value;
	var fixtyp=document.form.fixtyp.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Acc.No";
	var tit3=row.insertCell(2);
	tit3.innerHTML="<b>Acc Holder Name";
	var tit4=row.insertCell(3);
	tit4.innerHTML="<b>Cer.No";
	var tit4=row.insertCell(4);
	tit4.innerHTML="<b>Cash Date";
	var tit4=row.insertCell(5);
	tit4.innerHTML="<b>Provision Date";
	var tit4=row.insertCell(6);
	tit4.innerHTML="<b>Old Amt";
	var tit4=row.insertCell(7);
	tit4.innerHTML="<b>Maturity Amt";
	var tit4=row.insertCell(8);
	tit4.innerHTML="<b>Days";
	var tit4=row.insertCell(9);
	tit4.innerHTML="<b>Int%";
	var tit4=row.insertCell(10);
	tit4.innerHTML="<b>Int Amt";
	var tit4=row.insertCell(11);
	tit4.innerHTML="<b>New Amt";
	
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt=1;
	var totint=0;
	var totamt=0;
	for(var i=0;i<data.length;i++)
	{
		var row=table.insertRow(rowcount+(cnt-1));
		var cell1=row.insertCell(0);
		cell1.innerHTML="<b>"+cnt;
		var cell2=row.insertCell(1);
		cell2.innerHTML=data[i][0]; //acc No
		var cell3=row.insertCell(2);
		cell3.innerHTML=data[i][1]; // Holder Name
		var cell2=row.insertCell(3);
		cell2.innerHTML=data[i][2]; // cer no
		var cell2=row.insertCell(4);
		var stadat=new Date(data[i][10]);
		var staday=stadat.getUTCDate();
		var stamon=stadat.getUTCMonth();
		var stayea=stadat.getUTCFullYear();
		var dat1=staday+"/"+(stamon+1)+"/"+stayea;
		cell2.innerHTML=dat1; // CASH DATE
		var cell2=row.insertCell(5);
		var stadat=new Date(data[i][3]);
		var staday=stadat.getUTCDate();
		var stamon=stadat.getUTCMonth();
		var stayea=stadat.getUTCFullYear();
		var dat1=staday+"/"+(stamon+1)+"/"+stayea;
		cell2.innerHTML=dat1;; // int app date
		var cell2=row.insertCell(6);
		cell2.innerHTML=Number(data[i][4]).toFixed(2); //depamt
		var cell2=row.insertCell(7);
		cell2.innerHTML=Number(data[i][9]).toFixed(2); //Maturity Amount
		var cell2=row.insertCell(8);
		cell2.innerHTML=data[i][5]; //days
		var cell2=row.insertCell(9);
		cell2.innerHTML=data[i][6]; //int%
		var cell2=row.insertCell(10);
		cell2.innerHTML=data[i][7].toFixed(2); //int amt
		totint=totint+Number(data[i][7].toFixed(2));
		var cell4=row.insertCell(11);
		cell4.innerHTML=data[i][8].toFixed(2); //tot amt
		totamt=totamt+Number(data[i][8].toFixed(2));
		cnt++;
	}
	//Adding Total Production
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',10);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);
	tit1.innerHTML="<b>"+totint.toFixed(2);
	var tit1=row.insertCell(2);
	tit1.innerHTML="<b>"+totamt.toFixed(2);
	
	var table=document.getElementById("table");
	table.style.visibility="visible";
	if(btnval=="pdf")
	{
		var mywin=window.open("");
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>FD Interest Details</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>FD Name: '+fixtyp +'<br>');
		mywin.document.write('<b>As on: '+dat2+'</b><br><br>');
		mywin.document.write('<center>'+table.outerHTML+'</center>');

		/* mywin.print();
		mywin.close(); */
	}
	else if(btnval="excel")
	{
		//Excel
		var html=text+"<br><center><font size='4'><b>FD Interest Details</font></center><br>"+
		"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>FD Name: "+fixtyp +"<br>"+
		"<b>As on: "+dat2+"</b><br><br>"+table.outerHTML;
		window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
	}
	var table=document.getElementById("table");
	table.style.visibility="hidden";
	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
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
				  <table style="width:100%;margin-left:-1%"><tr><td align="lift">
					<font color="white" size="5">FIXED DEPOSIT INTEREST</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" method="POST" id="form1"
 onsubmit="return message();">
<table style="width:60%">
<tr>
<td><font color="red">*</font><font color="white">Fixed Deposit Type</font><br>
<?php
$sql1="select fixdepnameng from masterfd order by fixdepnameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="fixtyp"  id="fixtyp" required  style="height:30;width:220">';
	echo'<option value="0"></option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
<input type="hidden" name="bracod" size="10" value="<?php echo $_SESSION['branchcode'];?>">
<input type="hidden" name="branam" size="10" value="<?php echo $_SESSION['branchname'];?>">
</td>

<td><font color="red">*</font><font color="white">Select Date</font><br>
<input type="date" name="stadat" style="width:220px" value="<?php echo $_SESSION["logdate"];?>"  required>
</td>

<td rowspan=2>
<img id="loaimg" style="margin-left:40%;margin-top:10%" />
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td style="border-top:0px">
<button class="btn btn-info btn-lg" type="button" 
style="font-size:18px;width:180px;height:60px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white"
onclick="generateplaint()">
<b>Calculate <br> Plain Interest</button>
</td>
<td rowspan="2" style="border-top:0px">
<button class="btn btn-info btn-lg" style="font-size:18px;width:170px;height:45px" type="button"
onclick="show(this.value)" value="pdf"><b>SHOW IN PDF</button>
<br><br>
<button class="btn btn-info btn-lg" style="font-size:18px;width:170px;height:45px" type="button"
onclick="show(this.value)" value="excel"><b>SHOW IN EXCEL</button>
</td>
</tr>

<tr>
<td style="border-top:0px"><br>
<button class="btn btn-info btn-lg" type="button" 
style="font-size:18px;width:190px;height:60px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white"
onclick="generate()">
<b>Calculate <br> Compound Interest</button>
</td>
</tr>

<tr><td colspan=2><hr color="white"></td></tr>

<tr>
<td colspan="3">
<font color="red">*</font><font color="white">Update Date</font><br>
<input type="date" name="updat" style="width:220px" value="<?php echo $_SESSION["logdate"];?>" readonly>&nbsp; &nbsp; &nbsp; &nbsp;
<button class="btn btn-info btn-lg" type="button" 
style="font-size:18px;width:180px;height:60px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white"
onclick="update()">
<b>UPDATE TO <br> DATABASE</button> 
</td>
<td rowspan=2>
<img id="loaimg1" style="margin-left:40%;margin-top:10%" />
</td>
</tr>

<tr><td colspan=2><hr color="white"></td></tr>

<tr>
<td colspan="3">
<button type="button" class="btn btn-info btn-lg" style="width:150px;height:45px;font-size:18px" 
onclick="document.getElementById('form1').reset();
var select1= document.getElementById('fixtyp');
				select1value=0;
				document.form.fixtyp.focus();
				var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	data=0;">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="width:170px;height:45px;font-size:18px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center></td>
</tr>
</table>

<table border="1" cellspacing="0" cellpadding="2" class="Blanktable"   width="50%" id="table">
</table>
</form>
</div>
</div>
</div>
</center>
</body>
</html>