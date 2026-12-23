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
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.form.rddepeng.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function verifyname(recnam)
{
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","recnamfetch.php?rd="+recnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("RD Deposite Name Already Created!");
							document.form.rddepeng.value="";
							document.form.rddepeng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifykanname(recnam)
{
	var xmlhttp=newobject();
			if(xmlhttp && (!(recnam==0)))
			{ 
				 xmlhttp.open("GET","reckannamfetch.php?rd="+recnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("RD Deposite Name Already Created!");
							document.form.rddepkan.value="";
							document.form.rddepkan.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function printnumber1()
{
if(!document.form1.agecom.value=="")
	{
		if(isNaN(form1.agecom.value))
		{
		alert("Please provide  Numbers only");
		document.form1.agecom.value="";
		document.form1.agecom.focus();
		}
	} 
}
function check()
{
	if(!document.form.interest.value=="")
	{
		if(isNaN(form.interest.value))
		{
		alert("Please provide  Numbers only");
		document.form.interest.value="";
		document.form.interest.focus();
		}
	}
}
var cnt=1;
 function printtable(interest)
{
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	
	var fromon=document.form.fromon.value;
	var tomon=document.form.tomon.value;
	var interest=document.form.interest.value;
	if(interest && fromon && tomon)
	{
		var t=0; 
		if(rowcount>1)
		{
			for(var i=1;i<=rowcount-1;i++)
			{
				var preval=table.rows[i].cells[2].innerHTML;
				if(tomon==preval)
				{
					alert("Pleaze Select Different End Month");
					document.form.tomon.focus();
					t=1;
					break;
				}
			}
		}
			if(t==0)
			{
				var msg=confirm("Do You Want To Add To The List?");
				if(msg)
				{
				var row=table.insertRow(rowcount);
				 var cell1=row.insertCell(0);
				cell1.innerHTML=cnt;
				var cell2=row.insertCell(1);
				cell2.innerHTML=fromon;
				var cell3=row.insertCell(2);
				cell3.innerHTML=tomon;
				var cell4=row.insertCell(3);
				cell4.innerHTML=interest;
				document.form.tomon.focus();
				cnt++;
				}
				else 
					alert("You Have Cancled");
				document.form.interest.value="";
			}
	}
}
var agenum;
function printagenum(rddepeng)
{
	var xmlhttp=newobject();
	document.form1.agenum.value="";
			if(xmlhttp && rddepeng)
			{
				 xmlhttp.open("GET","recagefetch.php?rddepeng="+rddepeng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data1=xmlhttp.responseText.split("||");
						  // alert(data1[1]);
							document.form1.agenum.value=data1[0];
							agenum=data1[0];
							var data=new Array();
						}
					}
				}
				xmlhttp.send(null);
			}			
}
function checkagenum(ageno)
{
	var rddepeng=document.form1.rddep.value;
	if(isNaN(ageno))
	{
		alert("Aplabates are not allowed");
		if(agenum && rddepeng)
			document.form1.agenum.value=agenum;
		else
			document.form1.agenum.value="";
			document.form1.agenum.focus();
	}
}
function verifyagenum(ageno)
{
	var rddepeng=document.form1.rddep.value;
		var xmlhttp=newobject();
		if(xmlhttp && ageno && rddepeng)
			{ 
				 xmlhttp.open("GET","recagenumverify.php?ageno="+ageno+
				 "&rddepeng="+rddepeng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Agent Number Already Created!");
							document.form1.agenum.value=agenum;
							document.form1.agenum.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function insert()
{
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	
if(rowcount>1)
{	
	//validation 
	if(document.form.rddepeng.value=="")
	{
		alert("Please Provide RD Name");
		document.form.rddepeng.focus();
	}
	else if(document.form.rddepkan.value=="")
	{
		alert("Please Provide RD Name");
		document.form.rddepkan.focus();
	}
	else if(document.form.dedint.value=="")
	{
		alert("Please Provide The Deduction%");
		document.form.dedint.focus();
	}
	else if(document.form.mis.value=="")
	{
		alert("Please Provide The Miscellaneous");
		document.form.mis.focus();
	}
	else if(document.form.loaper.value=="")
	{
		alert("Please Provide Loan% on Deposite");
		document.form.loaper.focus();
	}
	else if(document.form.loaint.value=="")
	{
		alert("Please Provide Loan%");
		document.form.loaint.focus();
	}
	else if(document.form.panint.value=="")
	{
		alert("Please Provide Panel%");
		document.form.panint.focus();
	}	
	else 
	{
		var msg=confirm("Do You Want to Save?");
		if(msg)
		{
	var colcount=table.rows[0].cells.length;
	var xmlhttp=newobject();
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
		   if(xmlhttp)
		{
			var rdnameng=document.form.rddepeng.value;
			var rdnamkan=document.form.rddepkan.value;
			var intappdat=document.form.intappdat.value;
			var dedint=document.form.dedint.value;
			var mis=document.form.mis.value;
			var loaper=document.form.loaper.value;
			var loaint=document.form.loaint.value;
			var panint=document.form.panint.value;
			 var arr=JSON.stringify(array);
			// alert(arr);
			xmlhttp.open("GET","recdepmasinsert.php?array="+arr+"&rdnameng="+
			rdnameng+"&rdnamkan="+rdnamkan+"&intappdat="+intappdat+"&dedint="+dedint+"&mis="+mis+
			"&loaper="+loaper+"&loaint="+loaint+"&panint="+panint,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					 if(xmlhttp.responseText=="inserted")
					 {
						alert("Insert Successfully!");
						window.location.href='recdepmas.php';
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
		cnt=1;
  	//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount-1;i++)
	{
		table.deleteRow(j);
	}
}
}
}
function verifyagenam(agenam)
{
	var rddep=document.form1.rddep.value;
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","recangnamverify.php?agenam="+agenam+
				 "&rddep="+rddep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Agent Name Already Created!");
							document.form1.agenameng.value="";
							document.form1.agenameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
	var xmlhttp=newobject();
function verifyagenamkan(agenam)
{
	var rddep=document.form1.rddep.value;

	if(agenam==0)
	{
	}
			else if(xmlhttp)
			{ 
				 xmlhttp.open("GET","recangnamkanverify.php?agenam="+agenam+
				 "&rddep="+rddep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Agent Name Already Created!");
							document.form1.agenamkan.value="";
							document.form1.agenamkan.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function printnumber()
{

	if(!document.form.dedint.value=="")
	{
		if(isNaN(form.dedint.value))
		{
		alert("Please provide  Numbers only");
		document.form.dedint.value="";
		document.form.dedint.focus();
		}
	} 
	if(!document.form.mis.value=="")
	{
		if(isNaN(form.mis.value))
		{
		alert("Please provide  Numbers only");
		document.form.mis.value="";
		document.form.mis.focus();
		}
	} 
	if(!document.form.loaint.value=="")
	{
		if(isNaN(form.loaint.value))
		{
		alert("Please provide  Numbers only");
		document.form.loaint.value="";
		document.form.loaint.focus();
		}
	} 
	if(!document.form.loaper.value=="")
	{
		if(isNaN(form.loaper.value))
		{
		alert("Please provide  Numbers only");
		document.form.loaper.value="";
		document.form.loaper.focus();
		}
	} 
	if(!document.form.panint.value=="")
	{
		if(isNaN(form.panint.value))
		{
		alert("Please provide  Numbers only");
		document.form.panint.value="";
		document.form.panint.focus();
		}
	}
if(!document.form1.agecom.value=="")
	{
		if(isNaN(form1.agecom.value))
		{
		alert("Please provide  Numbers only");
		document.form1.agecom.value="";
		document.form1.agecom.focus();
		}
	}	
}
function checkaccnum(accnum)
{
	if(isNaN(accnum))
	{
		alert("Aplabates are not allowed");
		document.form1.sbaccnum.value="";
		document.form1.sbaccnum.focus();
	}
}
function verifyaccnum(accnum)
{
	var sbtyp=document.form1.sbdep.value; 
		if(xmlhttp && sbtyp && accnum)
			{ 
				 xmlhttp.open("GET","sbaccnumverify.php?anum="+accnum+
				 "&sbtyp="+sbtyp,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(!(xmlhttp.responseText=="match"))
						{
							alert("No Such Account Exist!");
							document.form1.sbaccnum.value="";
							//document.form1.sbaccnum.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function message1()
{
	var msg=confirm('Do You Want To Save?');
	if(msg)
		document.form1.sta.value=1;
	else
	{
		alert("You Have Cancled");
		document.form1.sta.value=2;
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
					<font color="white" size="5">RECURRING DEPOSIT MASTER</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	
<form name="form" method="POST" id="form"> 
<table style="width:68%">
<tr>
<?php
include 'connection.php';
echo'<td style="vertical-align:top"><font color="red">*</font><font color="white">Head Name In English</font><br>';
$sql="select heanameng,heanamkan from masterhead where idno='2'";
$result=mysqli_query($con,$sql);
$res=mysqli_fetch_array($result);
echo '<div style="width:220px;height:27px;background-color:#C0C0C0"><center>'.$res[0].'</div></td>';
echo'<td style="vertical-align:top"><font color="red">*</font><font color="white">Head Name In Kannada</font><br>';
echo '<div style="width:220px;height:27px;background-color:#C0C0C0"><center>'.$res[1].'</div></td>';

$i=1;
$sql1="select rddepeng from masterrd order by rddepeng";
$result1=mysqli_query($con,$sql1);
echo '<td colspan="2" bgcolor="#C0C0C0" rowspan="3" style="vertical-align:top">';
echo '<font style="font-weight:bold"><u>LIST OF DEPOSITS</u></font>';
echo '<div class="scrolldisplay">';
while($res1=mysqli_fetch_array($result1))
{
	echo '<font style="font-weight:bold">';
	echo $i;
	echo '] &nbsp;';
	echo '</font>';
	echo $res1[0];
	echo"<br>";
	$i++;
}
echo "</div>";
echo "</td>";
?>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">RD Deposit In English</font><br>
<input type="text" name="rddepeng" required  autocomplete="off" onchange="verifyname(this.value)"/></td>
<td><font color="red">*</font><font color="white">RD Deposit In Kannada</font><br>
<input type="text" name="rddepkan" required autocomplete="off" onchange="verifykanname(this.value)"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Interest Applicable Date</font><br>
<input type="date" name="intappdat" value="<?php echo $_SESSION['logdate'];?>" required
style="width:220px"/></td>
<td><font color="red">*</font><font color="white">From Month</font> &nbsp; <font color="red">*</font><font color="white">To Month</font><br>
<select name="fromon" required style="width:100px;height:27px">
<option>1</option></select>
&nbsp; 
<?php
 echo'<select name="tomon" required  style="width:100px;height:27px">';
 for($i=1;$i<=300;$i++)
 {
	echo'<option>'.$i.'</option>';
 }
 echo'</select>';
?>
</td>
<td colspan=2><font color="red">*</font><font color="white">Interest%</font><br>
<input type="text" name="interest"  onfocusout="printtable(this.value)" required autocomplete="off" onkeyup="check()"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td>
<table border="2" cellspacing="2"   
cellpadding="2" class="blanktable" id="table">
<tr bgcolor="#C0C0C0">
<td><b>Sl.No</td>
<td><b>Start Month</td>
<td><b>End Month</td>
<td><b>Interest%</td>
</tr>
</table>
</td>

<td><font color="red">*</font><font color="white">Ded Int%</font>  &nbsp; &nbsp; &nbsp; &nbsp; <font color="red">*</font><font color="white">Loan%</font><br>
 <input type="text" name="dedint" autocomplete="off" size="7" onkeyup="printnumber(this.value)"/>&nbsp; 
<input type="text" name="loaper" autocomplete="off" size="5" onkeyup="printnumber(this.value)"/></td>
<td><font color="red">*</font><font color="white">Loan Int%</font><br> 
<input type="text" name="loaint" autocomplete="off" size="7" onkeyup="printnumber(this.value)"/></td>
<td ><font color="red">*</font><font color="white">Panel% </font><br>
<input type="text" name="panint" autocomplete="off" size="8" onkeyup="printnumber(this.value)"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4"><font color="red">*</font><font color="white">Miscellaneous</font><br>
<input type="text" name="mis" autocomplete="off" onkeyup="printnumber(this.value)"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr >
<td colspan="3"><center>
 <button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="button" onclick="insert()">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;
<button  type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" onclick="document.getElementById('form').reset();
var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	cnt=1;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr bgcolor="#C0C0C0"><td colspan="4"><center><a href="recdepoff.php" ><font color="red"><b>
Click Here To Create New Offers For This Deposit</font></a>
</center></td></tr>

<tr><td>&nbsp; &nbsp; </td></tr>
</table>
</form>


<!----------------------------2nd form------------------------------------------>
<form name="form1" method="POST" action="crerdageinsert.php" onsubmit="return message1();"> 
<fieldset style="width:50%">
<legend align="center" style="font-size:20px">Create New RD Agent</legend>
<table class="table" style="width:50%">
<tr>
<td>
<input type="hidden" name="sta" />
<font color="red">*</font>RD Deposit<br>
<?php
$sql="select rddepeng from masterrd order by rddepeng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="rddep" required onfocusout="printagenum(this.value)" style="width:220px;height:27px">';
	echo'<option> </option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td >SB Deposits<br>
<?php
$sql2="select deptypeng from mastersb order by deptypeng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	echo '<select name="sbdep" id="sbdep" style="width:220px;height:27px">';
	echo'<option> </option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td>SB Account Number<br>
<input type="text" name="sbaccnum" onfocusout="verifyaccnum(this.value)" 
autocomplete="off" onkeyup="checkaccnum(this.value)"/>
</td>
</tr>

<tr>
<td><font color="red">*</font>Agent Number<br>
<input type="text" name="agenum"  onkeyup="checkagenum(this.value)" 
autocomplete="off" required onchange="verifyagenum(this.value)"/>
</td>
<td><font color="red">*</font>Agent Name In English<br>
<input type="text" name="agenameng"  required  autocomplete="off"
onfocusout="verifyagenam(this.value)"/></td>
<td><font color="red">*</font>Agent Name In Kannada<br>
<input type="text" name="agenamkan" required autocomplete="off" 
onfocusout="verifyagenamkan(this.value)"/></td>
</tr>

<tr>
<td><font color="red">*</font>Agent Joining Date <br>
<input type="date" name="agejoidat" readonly value="<?php echo $_SESSION['logdate'];?>" style="width:220px;" />
</td>
<td><font color="red">*</font>Agent Mobile Number<br>
<input type="text" name="agemobnum" required autocomplete="off"/></td>
<td><font color="red">*</font>Agent Qualification<br>
<input type="text" name="agequa" required autocomplete="off"/></td>
</tr>

<tr>
<td ><font color="red">*</font>Agent Commission% <br>
<input type="text" name="agecom" required autocomplete="off" onkeyup="printnumber1()"/></td>

<td colspan="2"><center><button class="btn btn-info btn-lg" style="font-size:20px;width:120px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:120px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></center></a>
</td>
</tr>


</table>
</fieldset>
</form>
</div>
</div>
</div>
</center>
</body>
</html>