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
	else if(document.form.ownnam.value=="")
	{
		/* alert("Provide Owner Name");
		document.form.ownnam.focus(); */
		return false;
	}
	else if(document.form.pla.value=="")
	{
		/* alert("Provide Place");
		document.form.pla.focus(); */
		return false;
	}
	else if(document.form.vehnam.value=="")
	{
		/* alert("Provide Vehical Name");
		document.form.vehnam.focus(); */
		return false;
	}
	else if(document.form.modyea.value=="")
	{
		/* alert("Provide Model Year");
		document.form.modyea.focus(); */
		return false;
	}
	else if(document.form.chenum.value=="")
	{
		/* alert("Provide Chessi Number");
		document.form.chenum.focus(); */
		return false;
	}
	 else if(document.form.shonam.value=="")
	{
		/* alert("Provide Show Room Name");
		document.form.shonam.focus(); */
		return false;
	} 
	else if(document.form.insnam.value=="")
	{
		/* alert("Provide Insurance Name");
		document.form.insnam.focus(); */
		return false;
	}
	 else if(document.form.insamo.value=="")
	{
		/* alert("Provide Insurance Amount");
		document.form.insamo.focus(); */
		return false;
	} 
	else if(document.form.insdat.value=="")
	{
		/* alert("Provide Insurance Date");
		document.form.insdat.focus(); */
		return false;
	}
	 else if(document.form.insduedat.value=="")
	{
		/* alert("Provide Insurance Due Date");
		document.form.insduedat.focus(); */
		return false;
	} 
	else if(document.form.usetyp.value=="")
	{
		/* alert("Provide User Type");
		document.form.usetyp.focus(); */
		return false;
	} 
	else
	{
		return true;
	}
}
function addrow()
{
var res=validate();
if(!res==false)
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
	cell3.innerHTML=document.form.pla.value;
	var cell4=row.insertCell(3);
	cell4.innerHTML=document.form.vehnam.value;
	var cell5=row.insertCell(4);
	cell5.innerHTML=document.form.modyea.value;
	var cell6=row.insertCell(5);
	cell6.innerHTML=document.form.chenum.value;
	var cell7=row.insertCell(6);
	cell7.innerHTML=document.form.shonam.value;
	var cell8=row.insertCell(7);
	cell8.innerHTML=document.form.insnam.value;
	var cell9=row.insertCell(8);
	cell9.innerHTML=document.form.insamo.value;
	var cell10=row.insertCell(9);
	cell10.innerHTML=document.form.insdat.value;
	var cell11=row.insertCell(10);
	cell11.innerHTML=document.form.insduedat.value;
	var cell12=row.insertCell(11);
	cell12.innerHTML=document.form.usetyp.value;
	cnt++;
	//Clearing The Fields in the form
	document.form.ownnam.value="";
	document.form.pla.value="";
	document.form.vehnam.value="";
	document.form.modyea.value="";
	document.form.chenum.value="";
	document.form.shonam.value="";
	document.form.insnam.value="";
	document.form.insamo.value="";
	//document.form.loanamlis.value="";
	//document.form.loanum.value="";
	//document.form.loanam.value="";
	//select1=document.getElementById("loanamnum");
	//select1.options.length=0;
	document.form.ownnam.focus();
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
if(rowcount>1)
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
			
			xmlhttp.open("GET","vehicalinsert.php?array="+arr+"&loanamlis="+loanamlis+
			"&loanum="+loanum,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					
					 if(xmlhttp.responseText=="inserted")
					 {
						alert("Inserted Successfully!");
						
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
	document.form.loanamlis.focus();

document.getElementById("form").reset();	
var table1=document.getElementById("table1");
	var rowcount1=table1.rows.length;
	/* select1=document.getElementById('loanamnum');
	select1.options.length=0; */
	var select2=document.getElementById('loanum');
		select2.options.length=0;
		select2.options[select2.options.length] = new Option('');	
	//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
}	
}
function checknumber(amo)
{
	if(isNaN(amo))
	{
		alert("Proived Amount in Numbers only");
		document.form.insamo.value="";
		document.form.insamo.focus();
	}
}
function checkyear(year)
{
	if(isNaN(year))
	{
		alert("Proived Year in Numbers only");
		document.form.modyea.value="";
		document.form.modyea.focus();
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
					<font color="white" size="5">VEHICLE DETAIL</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	

<form name="form" method="POST" action="vehicalinsert.php" id="form"> 
<table style="width:78%;margin-top:-2%">
<tr>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Type Of Loans</font><br>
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
<!----<td>List Of Loner<br>
<select  name="loanamnum" id="loanamnum" required multiple
onfocusout="printnamnum()" autocomplete="off"/>
</select>
</td>--->
<td colspan="2">
<font color="red">*</font><font color="white">Customer Name</font><br>
<?php
include 'cusnam2.php';
?>
</td>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Loan Number</font><br>
<select name="loanum" id="loanum" onchange="printcusnam(this.value)" required style="height:30;width:170"/>
<option></option>
</select>
</td>
<!----<td><font color="red">*</font>Loaner Name<br>
<input type="text" name="loanam" readonly size="15"/></td>--->
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>

<tr bgcolor="gray">
<td><font color="red">*</font>Owner Name<br>
<input type="text" name="ownnam" autocomplete="off"/></td>
<td><font color="red">*</font>Place<br>
<input type="text" name="pla" autocomplete="off" size="15"/></td>
<td><font color="red">*</font>Vehicle Name<br>
<input type="text" name="vehnam" autocomplete="off" size="15"/></td>
<td><font color="red">*</font>Model Year<br>
<input type="text" name="modyea"  onkeyup="checkyear(this.value)" autocomplete="off" size="15"/></td>
</tr>

<tr><td colspan=4 bgcolor="gray">&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td><font color="red">*</font>Chessi No<br>
<input type="text" name="chenum" autocomplete="off"/></td>
<td><font color="red">*</font>ShowRoom Name<br>
<input type="text" name="shonam" autocomplete="off" size="15"/></td>
<td><font color="red">*</font>User Type<br>
<select name="usetyp" style="height:30;width:160">
<option></option>
<option>New Brand</option>
<option>Second Hand</option>
<option>Third Hand</option>
<option>Fourth Hand</option>
</select></td>
<td><font color="red">*</font>Insurance Name<br>
<input type="text" name="insnam" autocomplete="off" size="15"/></td>
</tr>

<tr><td colspan=4 bgcolor="gray">&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td><font color="red">*</font>Insurance Amount<br>
<input type="text" name="insamo" autocomplete="off" onkeyup="checknumber(this.value)"/></td>
<td><font color="red">*</font>Insurance Date<br>
<input type="date" name="insdat" value="<?php echo $_SESSION['logdate'];?>" style="width:163px"/></td>
<td colspan="2"><font color="red">*</font>Insurance Due Date<br>
<input type="date" name="insduedat" value="<?php $t=strtotime('+2 Years');
echo date("Y-m-d",$t);?>" onfocusout="addrow()" style="width:163px"/></td>
<!---<td><br><input class="btn btn-info" type="button" value="Add" 
onclick="addrow()" align="center"></td>-->
</tr>

<tr><td colspan=4 bgcolor="gray">&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td colspan="4"><br>
<table border="2" class="blanktable" id="table1" style="width:100%">
<tr bgcolor="#C0C0C0">
<td><b>Sl.No</td>
<td style="width:20%"><b>Owner Name</td>
<td style="width:20%"><b>Vehicle Name</td>
<td><b>Place</td>
<td><b>Model Year</td>
<td><b>Chessi.No</td>
<td><b>ShowRoom Name</td>
<td><b>Ins Name</td>
<td><b>Ins Amt</td>
<td style="width:20%"><b>Ins Date</td>
<td style="width:20%"><b>Ins due Date</td>
<td><b>User Type</td>
</tr>
</table>
</td><br>
</td>
</tr>

<tr><td colspan=4 bgcolor="gray">&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4" bgcolor="gray">
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4"><center>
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
	var select2=document.getElementById('loanum');
		select2.options.length=0;
		select2.options[select2.options.length] = new Option('');	
	document.form.loanamlis.focus();	 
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