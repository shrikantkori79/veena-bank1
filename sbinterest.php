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
window.onload=function(e)
{
	window.history.forward(0);
	document.form.typofsb.focus(); 
	var table=document.getElementById("table");
	table.style.visibility="hidden";   
};
document.onkeydown=function(e)
{
	if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
};
function checkdate(dat)
{
	var stadat=new Date(document.form.stadat.value);
	var enddat=new Date(document.form.enddat.value);
	if(enddat<stadat)
	{
		if(dat==1)
		{
			alert("Start Date Should Be Less than End Date");
			document.form.stadat.value=document.form.enddat.value;
		}
		else if(dat==2)
		{
			alert("End Date Should Be Greater Than Start Date");
			document.form.enddat.value=document.form.stadat.value;
		}
	}
}
function check()
{
	var day=document.form.day.value;
	var divper=document.form.divper.value;
	if(day && isNaN(day))
	{
		alert("Enter Day in Numbers Only");
		document.form.day.value="";
		document.form.day.focus();
	}
	if(divper && isNaN(divper))
	{
		alert("Enter Day in Numbers Only");
		document.form.divper.value="";
		document.form.divper.focus();
	} 
}
var data;
function generate()
{
	 /////////////Checking empty at a time///////////////
	 var val=0;
	if(document.form.typofsb.value==0)
	{
		alert("Please Choose SB Type");
		val=1;
		document.form.typofsb.focus();
	}
	else
	{	
		var list=document.getElementsByTagName("input");
		for(var i=0;i<list.length;i++)
		{
			if(list[i].value=="")
			{
				alert("Some Fields Are Empty");
				list[i].focus();
				val=1;
				break;
			}
		}
	}
	if(val==0)
	{
		var xmlhttp=newobject();
		var typofsb=document.form.typofsb.value;
			if(xmlhttp && typofsb)
			{
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				var stadat=document.form.stadat.value;
				var enddat=document.form.enddat.value;
				var day=document.form.day.value;
				var divper=document.form.divper.value;
				 xmlhttp.open("GET","sbinterestgen.php?typofsb="+typofsb+"&stadat="+stadat+"&enddat="+enddat+
				 "&day="+day+"&divper="+divper,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						document.getElementById("loaimg").src="";
						
					    if(xmlhttp.responseText=="null")
							alert("No Accounts");
						else
						{
							alert("Generated Successfully");
							//alert(xmlhttp.responseText)
							data=0;
							data=JSON.parse(xmlhttp.responseText);
						}
					}	
				}
				xmlhttp.send(null);
			}	
	}
}
function generatedaywise()
{
	 /////////////Checking empty at a time///////////////
	 var val=0;
	if(document.form.typofsb.value==0)
	{
		alert("Please Choose SB Type");
		val=1;
		document.form.typofsb.focus();
	}
	else
	{	
		var list=document.getElementsByTagName("input");
		for(var i=0;i<list.length;i++)
		{
			if(list[i].value=="" && (!(i==2)))
			{
				alert("Some Fields Are Empty");
				list[i].focus();
				val=1;
				break;
			}
		}
	}
	if(val==0)
	{
		var xmlhttp=newobject();
		var typofsb=document.form.typofsb.value;
			if(xmlhttp && typofsb)
			{ 
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				var stadat=document.form.stadat.value;
				var enddat=document.form.enddat.value;
				var day=document.form.day.value;
				var divper=document.form.divper.value;
				 xmlhttp.open("GET","sbdaywiseinterestgen.php?typofsb="+typofsb+"&stadat="+stadat+"&enddat="+enddat+"&day="+day+"&divper="+divper,true);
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
function update()
{
	/////////////Checking empty at a time///////////////
	var val=0;
	if(document.form.typofsb.value==0)
	{
		alert("Please Choose SB Type");
		val=1;
		document.form.typofsb.focus();
	}
	if(val==0)
	{
		var xmlhttp=newobject();
		var typofsb=document.form.typofsb.value;
		var updat=document.form.updat.value;
			if(xmlhttp && typofsb  && updat)
			{ 
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				xmlhttp.open("GET","sbinterestupdation.php?typofsb="+typofsb+"&updat="+updat,true);
				xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						document.getElementById("loaimg").src="";
						//alert(xmlhttp.responseText)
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
	dat1=staday+"/"+(stamon+1)+"/"+stayea;
	var enddat=new Date(document.form.enddat.value);
	var endday=enddat.getUTCDate();
	var endmon=enddat.getUTCMonth();
	var endyea=enddat.getUTCFullYear();
	dat2=endday+"/"+(endmon+1)+"/"+endyea;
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
	var typofsb=document.form.typofsb.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	var totpro=0;
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Account No";
	var tit3=row.insertCell(2);
	tit3.innerHTML="<b>Account Holder Name";
	var tit4=row.insertCell(3);
	tit4.innerHTML="<b>Interest Amt";
	
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt=1;
	for(var i=0;i<data.length;i++)
	{
		var row=table.insertRow(rowcount+(cnt-1));
		var cell1=row.insertCell(0);
		cell1.innerHTML=cnt;
		var cell2=row.insertCell(1);
		cell2.innerHTML=data[i][0]; //Account No
		var cell3=row.insertCell(2);
		cell3.innerHTML=data[i][1]; //Account Holder Name
		var cell4=row.insertCell(3);
		cell4.style.textAlign='right';
		cell4.innerHTML=data[i][2]; //Interest Amt
		totpro=totpro+Number(data[i][2]);
		cnt++;
	}
	//Adding Total Production
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total Interest</b>';
	var tit1=row.insertCell(1);
	tit1.style.textAlign='right';
	tit1.innerHTML=totpro;
	
	var table=document.getElementById("table");
	table.style.visibility="visible";
	if(btnval=="pdf")
	{
		var mywin=window.open("");
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>SB Interest Details</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>SB Name: '+typofsb +'<br>');
		mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
		mywin.document.write('<center>'+table.outerHTML+'</center>');

		/* mywin.print();
		mywin.close(); */
	}
	else if(btnval="excel")
	{
		//Excel
		var html=text+"<br><center><font size='4'><b>SB Interest Details</font></center><br>"+
		"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>SB Name: "+typofsb +"<br>"+
		"<b>From: "+dat1+" To: "+dat2+"</b><br><br>"+table.outerHTML;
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
					<font color="white" size="5">SB INTEREST</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" method="POST" id="form1"
 onsubmit="return message();">
<table class="table" style="width:70%">
<tr>
<td style="border-top:0px"><font color="red">*</font><font color="white">Deposit Type</font><br>
<?php
$sql1="select deptypeng from mastersb order by deptypeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofsb"  id="typofsb" required  style="height:30px;width:220px">';
	echo'<option value="0"></option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?></td>

<td style="border-top:0px"><font color="red">*</font><font color="white">Start Date</font><br>
<input type="date" name="stadat" style="width:220px" value="<?php echo $_SESSION["logdate"];?>" onfocusout="checkdate('1')" required>
</td>

<td style="border-top:0px"><font color="red">*</font><font color="white">End Date</font><br>
<input type="date" name="enddat" style="width:220px" value="<?php echo $_SESSION["logdate"];?>" onfocusout="checkdate('2')" required>
</td>

<td rowspan=2 style="border-top:0px"><center>
<img id="loaimg" style="margin-left:40%;" />
</td>
</tr>

<tr>
<td style="border-top:0px">
<font color="red">*</font><font color="white">Min Day</font><br>
<input type="text" name="day"  onkeyup="check(this.value)" required>
<input type="hidden" name="bracod" size="10" value="<?php echo $_SESSION['branchcode'];?>">
<input type="hidden" name="branam" size="10" value="<?php echo $_SESSION['branchname'];?>">
</td>
<td style="border-top:0px">
<font color="red">*</font><font color="white">Int%</font><br>
<input type="text" name="divper" onkeyup="check(this.value)" required>
</td>
<td style="border-top:0px">
</td>
</tr>

<tr>
<td style="border-top:0px">
<button class="btn btn-info btn-lg" type="button" 
style="font-size:18px;width:180px;height:60px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white"
onclick="generate()">
<b>Calculate Interest <br> on Minimum base</button>
</td>
<td rowspan="2" style="border-top:0px"><br><br>
<button class="btn btn-info btn-lg" style="font-size:18px;width:150px;height:45px" type="button"
onclick="show(this.value)" value="pdf"><b>SHOW IN PDF</button>
</td>
<td rowspan="2" style="border-top:0px"><br><br>
<button class="btn btn-info btn-lg" style="font-size:18px;width:170px;height:45px" type="button"
onclick="show(this.value)" value="excel"><b>SHOW IN EXCEL</button>
</td>
</tr>

<tr>
<td style="border-top:0px">
<button class="btn btn-info btn-lg" type="button" 
style="font-size:18px;width:180px;height:60px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white"
onclick="generatedaywise()">
<b>Calculate Interest <br> on Day base</button>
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
<button type="button" class="btn btn-info btn-lg" style="width:150px;height:45px;font-size:18px" 
onclick="document.getElementById('form1').reset();
var select1= document.getElementById('typofsb');
				select1value=0;
				document.form.typofsb.focus();
				var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	data=0;">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; &nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="width:170px;height:45px;font-size:18px" >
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