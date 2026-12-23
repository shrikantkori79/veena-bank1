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
function validate()
{
	if(document.form.loanamlis.value=="")
	{
		alert("Provide Type Of Loan");
		document.form.loanamlis.focus();
		return false;
	}
	else if(document.form.loanum.value=="")
	{
		alert("Provide Loan Number");
		document.form.loanum.focus();
		return false;
	}
	else if(document.form.ownnam.value=="")
	{
		alert("Provide Owner Name");
		document.form.ownnam.focus();
		return false;
	}
	else if(document.form.hounum.value=="")
	{
		alert("Provide House Number");
		document.form.hounum.focus();
		return false;
	}
	else if(document.form.pla.value=="")
	{
		alert("Provide Place");
		document.form.pla.focus();
		return false;
	}
	else if(document.form.typofcon.value=="")
	{
		alert("Provide Type Of Construction");
		document.form.typofcon.focus();
		return false;
	}
	else if(document.form.utanum.value=="")
	{
		alert("Provide Utar Number");
		document.form.utanum.focus();
		return false;
	}
	else
	{
		return true;
	}
}
function addrow()
{
//var res=validate();
//if(!res==false)
	var a=document.form.loanamlis.value;
	var b=document.form.loanum.value;
	var c=document.form.ownnam.value;
	var d=document.form.hounum.value;
	var e=document.form.pla.value;
	var f=document.form.typofcon.value;
	var g=document.form.utanum.value;
	
if(a && b && c && d && e && f && g)
{
	var  msg=confirm('Do You Want To Add To The List?');
	if(msg)
	{
	var ownnam=document.form.ownnam.value;
	if(ownnam=="")
		ownnam=0;
	
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var cnt=rowcount;
	var row=table.insertRow(rowcount);
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt;
	var cell2=row.insertCell(1);
	cell2.innerHTML=ownnam;
	var cell3=row.insertCell(2);
	cell3.innerHTML=document.form.hounum.value;
	var cell4=row.insertCell(3);
	cell4.innerHTML=document.form.pla.value;
	var cell5=row.insertCell(4);
	cell5.innerHTML=document.form.typofcon.value;
	var cell6=row.insertCell(5);
	cell6.innerHTML=document.form.utanum.value;
	cnt++;
	//Clearing The Fields in the form
	document.form.ownnam.value="";
	document.form.hounum.value="";
	document.form.pla.value="";
	document.form.typofcon.value="";
	document.form.utanum.value="";
	document.form.ownnam.focus();
	}
	else
	{
		alert("You Have Cancled");
		//document.form.save.focus();
	}
 }
}
function insert()
{
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var colcount=table.rows[0].cells.length;
if(rowcount>1)
{
	if(document.form.val.value=="")
	{
		alert("Provide Valuation");
		document.form.val.focus();
	}
	else if(document.form.valt.value=="")
	{
		alert("Provide Valuator Name");
		document.form.valt.focus();
	}
	else
 {
	var xmlhttp=newobject();
	var array=new Array(rowcount-2);
	var array1=new Array(1);
	
	for (var t=0;t<=rowcount-2;t++)
		array[t]=new Array(colcount-1);
	
	for (var i=1;i<=rowcount-1;i++)
	{
		for(var x=1;x<=colcount-1;x++)
		{
		    array[i-1][x-1]=table.rows[i].cells[x].innerHTML;
		}
	} 
	var msg=confirm("Dou You Want To Save?");
	if(msg)
	{
		if(xmlhttp)
		{
			 var arr=JSON.stringify(array);
			var loanamlis=document.form.loanamlis.value;
			var loanum=document.form.loanum.value;
			var val=document.form.val.value;
			var valt=document.form.valt.value;
			
			
			xmlhttp.open("GET","houseinsert.php?array="+arr+"&loanamlis="+loanamlis+
			"&valt="+valt+"&loanum="+loanum+"&val="+val,true);									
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
						//document.form.loanamnum.value="";
						document.form.val.value="";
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
 }
var select2=document.getElementById('loanum');
		select2.options.length=0;
		select2.options[select2.options.length] = new Option('');	
							/* var select1=document.getElementById('loanamnum');
	select1.options.length=0; */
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
					<font color="white" size="5">HOUSE DETAIL</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >

<form name="form" method="POST" action="houseinsert.php" id="form"> 
<table style="width:80%">
<tr>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Type of Loans</font><br>
<?php
$sql="select loanameng from loanmaster order by loanameng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="loanamlis" id="loanamlis" onfocusout="printloanamnum(this.value)" style="width:220;height:30">';
	echo'<option> </option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?></td>
<!---<td>List of Loner<br>
<select  name="loanamnum" id="loanamnum" required multiple
onfocusout="printnamnum()" autocomplete="off" />
</select>
</td>-->
<td colspan="2">
<font color="red">*</font><font color="white">Customer Name</font><br>
<?php
include 'cusnam2.php';
?>
</td>
<td style="vertical-align:top;"><font color="red">*</font><font color="white">Loan Number</font><br>
<select name="loanum" id="loanum" onfocusout="printcusnam(this.value)" required style="height:30;width:220"/>
<option></option>
</select>
</td>
<!---<td><font color="red">*</font>Loaner Name<br>
<input type="text" name="loanam" readonly size="15" /></td>-->
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>

<tr bgcolor="gray">
<td ><font color="red">*</font>Owner Name<br>
<input type="text" name="ownnam"  autocomplete="off"  /></td>
<td><font color="red">*</font>House Number<br>
<input type="text" name="hounum" autocomplete="off" size="15"/></td>
<td><font color="red">*</font>Utar Number<br>
<input type="text" name="utanum" autocomplete="off" size="15"/></td>
<td><font color="red">*</font>Place<br>
<input type="text" name="pla" autocomplete="off" ></td>
</tr>

<tr>
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>

<tr bgcolor="gray">
<td ><font color="red">*</font>Type of Construction<br>
<input type="text" name="typofcon" list="typofcon" required autocomplete="off"  onfocusout="addrow()"/>
<datalist id="typofcon" ></datalist><br><br>
<!---<input class="btn btn-info" type="button" value="Add" 
onclick="addrow()" align="center">-->
</td>

<td colspan="3"><br><center>
<table border="2" class="blanktable" id="table1" style="width:95%">
<tr bgcolor="#C0C0C0">
<td><b>Sl.No</td>
<td style="width:20%"><b>Owner Name</td>
<td><b>House.No</td>
<td><b>Place</td>
<td><b>Type of Con</td>
<td><b>Utar.No</td>
</tr>
</table></center><br>
 </td>
</tr>

<tr>
<td colspan="4" bgcolor="gray">
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td ><font color="red">*</font><font color="white">Valuation</font><br>
<input type="text" name="val" autocomplete="off"  /></td>
<td colspan="3"><font color="red">*</font><font color="white">Valuator Name</font><br>
<input type="text" name="valt" autocomplete="off" /></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4"><center><br>
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" onclick="insert()"/>
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px"
onclick="document.getElementById('form').reset();
var table1=document.getElementById('table1');
	var rowcount1=table1.rows.length;
	
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	/* select1=document.getElementById('loanamnum');
	select1.options.length=0; */
	document.form.loanamlis.focus();
	var select2=document.getElementById('loanum');
		select2.options.length=0;
		select2.options[select2.options.length] = new Option('');	
"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a><br>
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