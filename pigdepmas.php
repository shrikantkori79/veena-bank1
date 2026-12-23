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
  document.form.pigdepeng.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	    if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
var xmlhttp=newobject();
function verifyname(pignam)
{
	
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","pignamfetch.php?pigmy="+pignam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Pigmy Deposite Name Already Created!");
							document.form.pigdepeng.value="";
							document.form.pigdepeng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifynamekan(pignam)
{
	if(xmlhttp && (!(pignam==0)))
			{ 
				 xmlhttp.open("GET","pignamkanfetch.php?pigmy="+pignam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Pigmy Deposite Name Already Created!");
							document.form.pigdepkan.value="";
							document.form.pigdepkan.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function printnumber()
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
	if(!document.form.matday.value=="")
	{
		if(isNaN(form.matday.value))
		{
		alert("Please provide  Numbers only");
		document.form.matday.value="";
		document.form.matday.focus();
		}
	}
	if(!document.form.dedbefday.value=="")
	{
		if(isNaN(form.dedbefday.value))
		{
		alert("Please provide  Numbers only");
		document.form.dedbefday.value="";
		document.form.dedbefday.focus();
		}
	} 
	if(!document.form.dedint.value=="")
	{
		if(isNaN(form.dedint.value))
		{
		alert("Please provide  Numbers only");
		document.form.dedint.value="";
		document.form.dedint.focus();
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
	if(!document.form.loaint.value=="")
	{
		if(isNaN(form.loaint.value))
		{
		alert("Please provide  Numbers only");
		document.form.loaint.value="";
		document.form.loaint.focus();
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
	if(!document.form.mis.value=="")
	{
		if(isNaN(form.mis.value))
		{
		alert("Please provide  Numbers only");
		document.form.mis.value="";
		document.form.mis.focus();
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
	if(!document.form1.dedcom.value=="")
	{
		if(isNaN(form1.dedcom.value))
		{
		alert("Please provide  Numbers only");
		document.form1.dedcom.value="";
		document.form1.dedcom.focus();
		}
	} 
}
var agenum;
function printagenum(pigdep)
{
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	
	//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount-1;i++)
	{
		table.deleteRow(j);
	}  
	document.form1.agenum.value="";
			if(xmlhttp && pigdep)
			{
				 xmlhttp.open("GET","pigagefetch.php?pigdep="+pigdep,true);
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
if(data1[1]=="incorrect")
{
}
else
{
	var data=JSON.parse(data1[1]);
		var table=document.getElementById("table");
	var rowcount=table.rows.length;					 
for(var i=0;i<data.length;i++)
{
	var row=table.insertRow(rowcount+i);
	var cell1=row.insertCell(0);
	cell1.innerHTML=data[i][0];
	var cell2=row.insertCell(1);
	cell2.innerHTML=data[i][1];
	var cell3=row.insertCell(2);
	cell3.innerHTML=data[i][2];
	var cell4=row.insertCell(3);
	cell4.innerHTML=data[i][3];
	var cell5=row.insertCell(4);
	cell5.innerHTML=data[i][4];
	var cell6=row.insertCell(5);
	cell6.innerHTML=data[i][5];
	var cell7=row.insertCell(6);
	cell7.innerHTML=data[i][6];
	var cell8=row.insertCell(7);
	if(data[i][7]=="1986-01-01")
		data[i][7]="1986-01-01";
	cell8.innerHTML=data[i][7];
}			 
					   }
					   }
					}
				}
				xmlhttp.send(null);
			}			
}
function checkagenum(ageno)
{
	var pigdep=document.form1.pigdep.value;
	if(isNaN(ageno))
	{
		alert("Aplabates are not allowed");
		if(agenum)
		document.form1.agenum.value=agenum;
		else
		document.form1.agenum.value="";	
		document.form1.agenum.focus();
	}
	else 
	{
		if(xmlhttp)
			{ 
				 xmlhttp.open("GET","pigagenumverify.php?ageno="+ageno+
				 "&pigdep="+pigdep,true);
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
}
function verifyagenam(agenam)
{
	var pigdep=document.form1.pigdep.value;
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","pigangnamverify.php?agenam="+agenam+
				 "&pigdep="+pigdep,true);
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
function verifyagenamkan(agenam)
{
	var pigdep=document.form1.pigdep.value;
	var xmlhttp=newobject();
	if(agenam==0)
	{
	}
			else if(xmlhttp)
			{ 
				 xmlhttp.open("GET","pigangnamkanverify.php?agenam="+agenam+
				 "&pigdep="+pigdep,true);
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
function checkaccnum(accnum)
{
	var sbtyp=document.form1.sbdep.value;
	if(isNaN(accnum))
	{
		alert("Aplabates are not allowed");
		document.form1.sbaccnum.value="";
		document.form1.sbaccnum.focus();
	}
	else 
	{
		if(xmlhttp)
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
							document.form1.sbaccnum.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
	}
}
function message()
{
	var msg=confirm('Do You Want To Save?');
	if(msg)
		document.form.sta.value=1;
	else
	{
		alert("You Have Cancled");
		document.form.sta.value=2;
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
<style>
.scrolldisplay6
{
	overflow:auto;
	height:160px;
}
</style>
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
					<font color="white" size="5">PIGMY DEPOSIT MASTER</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	

<form name="form" method="POST" action="pigdepmasinsert.php" onsubmit="return message();"> 
<table style="width:68%">

<tr>
<?php
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
echo'<td ><font color="red">*</font><font color="white">Head Name In English</font><br>';
echo '<input type="hidden" name="sta" />';
$sql="select heanameng,heanamkan from masterhead where idno='2'";
$result=mysqli_query($con,$sql);
$res=mysqli_fetch_array($result);
echo '<div style="width:220px;height:27px;background-color:#C0C0C0"><center>'.$res[0].'</div></td>';
echo'<td ><font color="red">*</font><font color="white">Head Name In Kannada</font><br>';
echo '<div style="width:220px;height:27px;background-color:#C0C0C0"><center>'.$res[1].'</div></td>';
$i=1;
$sql1="select pigdepeng from masterpigmy order by pigdepeng";
$result1=mysqli_query($con,$sql1);
echo '<td colspan="2" bgcolor="#C0C0C0"  rowspan="5">';
echo '<font style="font-weight:bold"><u>LIST OF DEPOSITS</u></font>';
echo '<div class="scrolldisplay6">';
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
}
?>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr >
<td><font color="red">*</font><font color="white">Pigmy Deposit In English</font><br>
<input type="text" name="pigdepeng" required  autocomplete="off"  
onfocusout="verifyname(this.value)"/></td>
<td><font color="red" style="font-family:Nudi 05 k_0;">*</font><font color="white">Pigmy Deposit In Kannada</font><br>
<input type="text" name="pigdepkan"  autocomplete="off"
onfocusout="verifynamekan(this.value)" required /></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr >
<td><font color="red">*</font><font color="white">Maturity Days</font><br>
<input type="text" name="matday" required onkeyup="printnumber()" autocomplete="off" /></td>
<td ><font color="red">*</font><font color="white">Interest%</font><br>
<input type="text" name="interest"  required onkeyup="printnumber()" autocomplete="off"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr >
<td><font color="red">*</font><font color="white">Deduction Before Days</font> <br>
<input type="text" name="dedbefday" required onkeyup="printnumber()" autocomplete="off"/></td>
<td><font color="red">*</font><font color="white">Deduction Int%</font> <br>
<input type="text" name="dedint" required onkeyup="printnumber()" autocomplete="off"/></td>
<td><font color="red">*</font><font color="white">Miscellaneous</font><br>
<input type="text" name="mis" required onkeyup="printnumber()" autocomplete="off"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr >
<td>
<font color="red">*</font><font color="white">Loan% </font><br>
<input type="text" name="loaper" required onkeyup="printnumber()" autocomplete="off"/></td>
<td><font color="red">*</font><font color="white">Loan Int%</font> <br>
<input type="text" name="loaint" required onkeyup="printnumber()" autocomplete="off"/></td>
<td><font color="red">*</font><font color="white">Panel%</font><br>
<input type="text" name="panint" required onkeyup="printnumber()" autocomplete="off"/>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr >
<td colspan="3"><center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button></center>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr bgcolor="#C0C0C0"><td colspan="3"><center><a href="pigdepoff.php" ><font color="red"><b>Click Here To Create New Offers For This Deposite</font></a>
</center></td></tr> 

<tr><td>&nbsp; &nbsp; </td></tr>

</table>
</form>

<!-----------------2nd Form------------------------------------------>
<form name="form1" method="POST" action="crepigageinsert.php" id="form1"
onsubmit="return message1();"> 
<tr>
<td colspan="3">
<fieldset style="width:55%">
<legend align="center" style="font-size:20px">Create New Agent</legend>
<center>
<table class="table" style="width:10%">
<tr>
<td>
<input type="hidden" name="sta" />
<font color="red">*</font>Pigmy Deposit<br>
<?php
$sql="select pigdepeng from masterpigmy order by pigdepeng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="pigdep" onfocusout="printagenum(this.value)" required style="width:170px;height:27px">';
	echo'<option></option>';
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
	echo '<select name="sbdep" id="sbdep" style="width:175px;height:27px" >';
	echo'<option></option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td>SB Account Number<br>
<input type="text" name="sbaccnum" size="15" onchange="checkaccnum(this.value)" 
autocomplete="off" />
</td>
</tr>

<tr>
<td><font color="red">*</font>Agent Number<br>
<input type="text" name="agenum" size="15" onkeyup="checkagenum(this.value)" 
autocomplete="off" required />
</td>
<td><font color="red">*</font>Agent Name In Eng<br>
<input type="text" name="agenameng" size="15" required autocomplete="off"
onfocusout="verifyagenam(this.value)"/></td>
<td><font color="red">*</font>Agent Name In Kan<br>
<input type="text" name="agenamkan" size="15"  required autocomplete="off"
onfocusout="verifyagenamkan(this.value)"/></td>
</tr>

<tr>
<td><font color="red">*</font>Agent Joining Date <br>
<input type="date" name="agejoidat" value="<?php echo $_SESSION['logdate'];?>" readonly  autocomplete="off"/></td>
<td><font color="red">*</font>Agent Mobile No<br>
<input type="text" name="agemobnum" size="15" required autocomplete="off"/></td>
<td><font color="red">*</font>Agent Qualification<br>
<input type="text" name="agequa" required autocomplete="off"size="15"/></td>
</tr>

<tr>
<td><font color="red">*</font>Agent Commission% <br>
<input type="text" name="agecom" required onkeyup="printnumber()" size="15" autocomplete="off"/></td>
<td colspan="2"><font color="red">*</font>Deduction Commission% <br>
<input type="text" name="dedcom"  required onkeyup="printnumber()" size="15" autocomplete="off"/></td>
</tr>

<tr>
<td colspan="3"><center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px"
onclick="document.getElementById('form1').reset();
var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center></td>
</tr>

<tr bgcolor="gray">
<td colspan="3"><center><b style="font-size:20px">Agent List<br>
<table border="1" id="table" class="Blanktable" style="width:100%">
<tr bgcolor="#C0C0C0">
<td>Agt No</td>
<td>Agt Name</td>
<td style="width:15%">Join Date</td>
<td>Mob.No</td>
<td>Agt Qual</td>
<td>Agt Comm%</td>
<td>Ded Comm%</td>
<td style="width:15%">Close Date</td>
</tr>
</table></center>
<br></td>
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