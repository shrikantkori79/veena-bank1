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
<script src="insdetfun.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
	 document.form.loanamlis.focus();
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function printnumber()
{
	if(!document.form.acr.value=="")
	{
		if(isNaN(form.acr.value))
		{
		alert("Please provide  Numbers only");
		document.form.acr.value="";
		document.form.acr.focus();
		}
	} 
	
	if(!document.form.gun.value=="")
	{
		if(isNaN(form.gun.value))
		{
		alert("Please provide  Numbers only");
		document.form.gun.value="";
		document.form.gun.focus();
		}
		else if(document.form.gun.value>40)
		{
			alert("Gunta Value Not be Greater Than 40");
		document.form.gun.value="";
		document.form.gun.focus();
		}
	} 
	if(!document.form.val.value=="")
	{
		if(isNaN(form.val.value))
		{
		alert("Please provide  Numbers only");
		document.form.val.value="";
		document.form.val.focus();
		}
	} 
}
function validate()
{
	if(document.form.loanamlis.value=="")
	{
		/* alert("Provide Type Of Loan");
		document.form.loanamlis.focus(); */
		return false;
	}
	else if(document.form.loanum.value=="")
	{
		/* alert("Provide Loan Number");
		document.form.loanum.focus(); */
		return false;
	}
	else if(document.form.lannam.value=="")
	{
		/* alert("Provide Land Name");
		document.form.lannam.focus(); */
		return false;
	}
	else if(document.form.pla.value=="")
	{
		/* alert("Provide Place");
		document.form.pla.focus(); */
		return false;
	}
	else if(document.form.acr.value=="")
	{
		/* alert("Provide Acre");
		document.form.acr.focus(); */
		return false;
	}
	else if(document.form.gun.value=="")
	{
		/* alert("Provide Gunta");
		document.form.gun.focus(); */
		return false;
	}
	else if(document.form.cro.value=="")
	{
		/* alert("Provide Crop");
		document.form.cro.focus(); */
		return false;
	}
	else if(document.form.val.value=="")
	{
		/* alert("Provide Valuation");
		document.form.val.focus(); */
		return false;
	}
	else if(document.form.surnum.value=="")
	{
		/* alert("Provide Survey Number");
		document.form.surnum.focus(); */
		return false;
	}
	else if(document.form.uttnum.value=="")
	{
		/* alert("Provide Uttar Number");
		document.form.uttnum.focus(); */
		return false;
	}
	else
		return true;
}
function addrow()
{
var res=validate();
if(!res==false)
{
	var  msg=confirm('Do You Want To Add To The List?');
	if(msg)
	{
		var land=document.form.lannam.value;
		if(land=="")
			land=0;
		
		var table=document.getElementById("table1");
		var rowcount=table.rows.length;
		var cnt=rowcount;
		var row=table.insertRow(rowcount);
		var cell1=row.insertCell(0);
		cell1.innerHTML=cnt;
		var cell2=row.insertCell(1);
		cell2.innerHTML=land;
		var cell3=row.insertCell(2);
		cell3.innerHTML=document.form.pla.value;
		var cell4=row.insertCell(3);
		cell4.innerHTML=document.form.acr.value;
		var cell5=row.insertCell(4);
		cell5.innerHTML=document.form.gun.value;
		var cell6=row.insertCell(5);
		cell6.innerHTML=document.form.irrnonirr.value;
		var cell7=row.insertCell(6);
		cell7.innerHTML=document.form.cro.value;
		var cell8=row.insertCell(7);
		cell8.innerHTML=document.form.val.value;
		var cell9=row.insertCell(8);
		cell9.innerHTML=document.form.surnum.value;
		var cell9=row.insertCell(9);
		cell9.innerHTML=document.form.uttnum.value;
		cnt++;
		//Clearing The Fields in the form
		document.form.lannam.value="";
		document.form.pla.value="";
		document.form.acr.value="";
		document.form.gun.value="";
		document.form.irrnonirr.value=1;
		document.form.cro.value="";
		document.form.val.value="";
		document.form.surnum.value="";
		document.form.uttnum.value="";
		document.form.lannam.focus();
	}
	else
	{
		alert("You Have Cancled");
		document.form.save.focus();
	}
 }
}
function insert()
{
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var colcount=table.rows[0].cells.length;
	var xmlhttp=newobject();
if(rowcount>1)
{
	if(document.form.valt.value=="")
	{
		alert("Provide Valuator Name");
		document.form.valt.focus();
	}
	else
 {
	var array=new Array(rowcount-2);
	
	for (var t=0;t<=rowcount-2;t++)
		array[t]=new Array(colcount-1);
	
	for (var i=1;i<=rowcount-1;i++)
	{
		for(var x=1;x<=colcount-1;x++)
		{
		    array[i-1][x-1]=table.rows[i].cells[x].innerHTML;
		}
	} 
  //alert(array);
	var msg=confirm("Dou You Want To Save?");
	if(msg)
	{
		if(xmlhttp)
		{
			 var arr=JSON.stringify(array);
			var loanamlis=document.form.loanamlis.value;
			var valt=document.form.valt.value;
			var loanum=document.form.loanum.value;
			
			xmlhttp.open("GET","landinsert.php?array="+arr+"&loanamlis="+loanamlis+
			"&valt="+valt+"&loanum="+loanum,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					
					 if(xmlhttp.responseText=="inserted")
					 {
						alert("Inserted Successfully!");
						document.form.loanamlis.value="";
						document.form.loanum.value="";
						document.form.loanam.value="";
						document.form.valt.value="";
					/* 	select1=document.getElementById("loanamnum");
						select1.options.length=0; */
						
					 }					
					else 
					{
						alert(xmlhttp.responseText);
					}					
				}
			}  
			xmlhttp.send(null); 
		}  
	}
	else
		alert("You Have Cancled");
	
	
	document.getElementById("form").reset();	
var table1=document.getElementById("table1");
var rowcount1=table1.rows.length;
//Clearing the Table Values
var j=1;
for (var i=1;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
document.form.loanamlis.focus();
var select2=document.getElementById('loanum');
		select2.options.length=0;
		select2.options[select2.options.length] = new Option("");
							/* var select1=document.getElementById('loanamnum');
	select1.options.length=0; */
 }	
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
					<font color="white" size="5">LAND DETAIL</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	

<form name="form" method="POST" action="landinsert.php" id="form"> 
<table style="width:75%;">
<tr>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Type of Loans</font><br>
<?php
$sql="select loanameng from loanmaster order by loanameng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="loanamlis" id="loanamlis" onfocusout="printloanamnum(this.value)" style="width:220;height:30">';
	echo'<option></option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?></td>
<!---<td >List Of Loner<br>
<select  name="loanamnum" id="loanamnum" required multiple
onfocusout="printnamnum();" autocomplete="off"/>
</select>
</td>-->
<td colspan="2">
<font color="red">*</font><font color="white">Customer Name</font><br>
<?php
include 'cusnam2.php';
?>
</td>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Loan Number</font><br>
<select name="loanum" id="loanum" onfocusout="printcusnam(this.value)" required style="height:30;width:170"/>
<option></option>
</select>
</td>
<!---<td ><font color="red">*</font>Loaner Name<br>
<input type="text" name="loanam" readonly size="15" /></td>-->
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>

<tr bgcolor="gray">
<td ><font color="red">*</font> Land/Owner Name<br>
<input type="text" name="lannam" autocomplete="off" size="15"/></td>
<td><font color="red">*</font>Place<br>
<input type="text" name="pla" autocomplete="off" size="15" /></td>
<td><font color="red">*</font>Acre<br>
<input type="text" name="acr" onkeyup="printnumber()" autocomplete="off" size="15"/></td>
<td><font color="red">*</font>Gunta<br>
<input type="text" name="gun" onchange="printnumber()"  autocomplete="off" size="15" /></td>
</tr>

<tr bgcolor="gray"><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td><font color="red">*</font>Crop<br>
<input type="text" name="cro" autocomplete="off" size="15"/></td>
<td>
<table style="width:90%">
<tr><td><fieldset><input type="radio" name="irrnonirr" value="1" checked /> Irrigation<br>
<input type="radio" name="irrnonirr" value="2" /> Non-Irrigation</fieldset></td>
</tr></table>
<td><font color="red">*</font>Valuation<br>
<input type="text" name="val" onkeyup="printnumber()" autocomplete="off" size="15" /></td>
<td><font color="red">*</font>Survey No<br>
<input type="text" name="surnum" size="15" autocomplete="off" />
<br>
<font color="red">*</font>Uttar No<br>
<input type="text" name="uttnum" size="15" autocomplete="off" onfocusout="addrow()"/></td>
</tr>

<tr bgcolor="gray"><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td colspan="3">
<table border="2" class="blanktable" id="table1" style="width:50%">
<tr bgcolor="#C0C0C0">
<td><b>Sl.No</td>
<td style="width:20%"><b>Owner Name</td>
<td><b>Place</td>
<td><b>Acre</td>
<td><b>Gunta</td>
<td><b>Land Type</td>
<td><b>Crop</td>
<td><b>Valuation</td>
<td><b>Survey No</td>
<td><b>Uttar No</td>
</tr>
</table></td><!----
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<td><br><input class="btn btn-info" type="button" value="Add" onclick="addrow()" align="center"></td>
----->

<td ><font color="red">*</font>Valuator<br>
<input type="text" name="valt" required autocomplete="off"  size="15"/></td>
</tr>

<tr bgcolor="gray"><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4" bgcolor="gray">
</td>
</tr>

<tr>
<td colspan="4"><center><br>
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px"
 name="save"  onclick="insert()"/><span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px"
onclick="document.getElementById('form').reset();
var table1=document.getElementById('table1');
	var rowcount1=table1.rows.length;
	
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
/* 	select1=document.getElementById('loanamnum');
	select1.options.length=0; */
	document.form.loanamlis.focus();
var select2=document.getElementById('loanum');
		select2.options.length=0;
		select2.options[select2.options.length] = new Option('');	
"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center><br></td>
</tr>

</table>
</fieldset>
</table>
</form>
</div>
</div>
</div>	
</center>
</body>
</html>