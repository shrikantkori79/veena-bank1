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
  document.form.pigtyp.focus(); 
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
	if(document.form.pigtyp.value==0)
	{
		alert("Please Choose Term Deposit Type");
		val=1;
		document.form.pigtyp.focus();
	}
	if(val==0)
	{
		var xmlhttp=newobject();
		var pigtyp=document.form.pigtyp.value;
			if(xmlhttp && pigtyp)
			{ 
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				var stadat=document.form.stadat.value;
				 xmlhttp.open("GET","pigmydailyinterestgen.php?pigtyp="+pigtyp+"&tilldat="+stadat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
						document.getElementById("loaimg").src="";
						//alert(xmlhttp.responseText)
					    if(xmlhttp.responseText=="null")
							alert("No Accounts");
						else
						{
							alert("Generated Successfully");
							data=0;
							data=JSON.parse(xmlhttp.responseText);
						}
					}	
				}
				xmlhttp.send(null);
			}	
	}
}
function generateprowise()
{
	 /////////////Checking empty at a time///////////////
	 var val=0;
	if(document.form.pigtyp.value==0)
	{
		alert("Please Choose Term Deposit Type");
		val=1;
		document.form.pigtyp.focus();
	}
	if(val==0)
	{
		var xmlhttp=newobject();
		var pigtyp=document.form.pigtyp.value;
			if(xmlhttp && pigtyp)
			{ 
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				var stadat=document.form.stadat.value;
				 xmlhttp.open("GET","pigmyprointerestgen.php?pigtyp="+pigtyp+"&tilldat="+stadat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
						document.getElementById("loaimg").src="";
						//alert(xmlhttp.responseText)
					    if(xmlhttp.responseText=="null")
							alert("No Accounts");
						else
						{
							alert("Generated Successfully");
							data=0;
							data=JSON.parse(xmlhttp.responseText);
						}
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
	dat1=staday+"/"+(stamon+1)+"/"+stayea;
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
	var pigtyp=document.form.pigtyp.value;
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
	tit4.innerHTML="<b>Agent.No";
	var tit4=row.insertCell(4);
	tit4.innerHTML="<b>Deposit Date";
	var tit4=row.insertCell(5);
	tit4.innerHTML="<b>Old Amt";
	var tit4=row.insertCell(6);
	tit4.innerHTML="<b>Days";
	var tit4=row.insertCell(7);
	tit4.innerHTML="<b>Int%";
	var tit4=row.insertCell(8);
	tit4.innerHTML="<b>Int Amt";
	var tit4=row.insertCell(9);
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
		cell2.innerHTML=data[i][2]; // age no
		var cell2=row.insertCell(4);
		cell2.innerHTML=data[i][3]; // Deposit date
		var cell2=row.insertCell(5);
		cell2.innerHTML=Number(data[i][4]).toFixed(2); //depamt
		var cell2=row.insertCell(6);
		cell2.innerHTML=data[i][5]; //days
		var cell2=row.insertCell(7);
		cell2.innerHTML=data[i][6]; //int%
		var cell2=row.insertCell(8);
		cell2.innerHTML=data[i][7].toFixed(2); //int amt
		totint=totint+Number(data[i][7].toFixed(2));
		var cell4=row.insertCell(9);
		cell4.innerHTML=data[i][8].toFixed(2); //tot amt
		totamt=totamt+Number(data[i][8].toFixed(2));
		cnt++;
	}
	//Adding Total Production
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',8);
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
		mywin.document.write('<center><font size="4"><b>Pigmy Interest Details</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Pigmy Name: '+pigtyp +'<br>');
		mywin.document.write('<b>As on: '+dat1+'</b><br><br>');
		mywin.document.write('<center>'+table.outerHTML+'</center>');

		/* mywin.print();
		mywin.close(); */
	}
	else if(btnval="excel")
	{
		//Excel
		var html=text+"<br><center><font size='4'><b>Pigmy Interest Details</font></center><br>"+
		"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Pigmy Name: "+pigtyp +"<br>"+
		"<b>As on: "+dat1+"</b><br><br>"+table.outerHTML;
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
					<font color="white" size="5">PIGMY DEPOSIT INTEREST</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" method="POST" id="form1"
 onsubmit="return message();">
<table  class="table" style="width:50%">
<tr>
<td style="border-top:0px"><font color="red">*</font><font color="white">Pigmy Deposit Type</font><br>
<?php
$sql1="select pigdepeng from masterpigmy order by pigdepeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="pigtyp"  id="pigtyp" required style="height:30;width:220" >';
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

<td colspan="2" style="border-top:0px"><font color="red">*</font><font color="white">Select Date</font><br>
<input type="date" name="stadat" style="width:220px" value="<?php echo $_SESSION["logdate"];?>"  required>
</td>

<td rowspan=2 style="border-top:0px"><center>
<img id="loaimg" style="margin-left:40%;" />
</td>
</tr>

<tr>
<td style="border-top:0px;">
<button class="btn btn-info btn-lg" type="button" 
style="font-size:18px;width:200px;height:60px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white"
onclick="generate()">
<b>Calculate Interest <br> on Day base</button>
</td>
<td rowspan="2" style="border-top:0px;"><br><br>
<button class="btn btn-info btn-lg" style="font-size:18px;width:150px;height:45px" type="button"
onclick="show(this.value)" value="pdf"><b>SHOW IN PDF</button>
</td>
<td rowspan="2" style="border-top:0px;"><br><br>
<button class="btn btn-info btn-lg" style="font-size:18px;width:170px;height:45px" type="button"
onclick="show(this.value)" value="excel"><b>SHOW IN EXCEL</button>
</td>
</tr>

<tr>
<td style="border-top:0px;">
<button class="btn btn-info btn-lg" type="button" 
style="font-size:18px;width:200px;height:60px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white"
onclick="generateprowise()">
<b>Calculate Interest <br> on Production base</button>
</td>
</tr>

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
</tr>

<tr>
<td colspan="3">
<center>
<button type="button" class="btn btn-info btn-lg" style="width:150px;height:45px;font-size:18px" 
onclick="document.getElementById('form1').reset();
var select1= document.getElementById('pigtyp');
				select1value=0;
				document.form.pigtyp.focus();
				var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	data=0;">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="width:150px;height:45px;font-size:18px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center><br><br></td>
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