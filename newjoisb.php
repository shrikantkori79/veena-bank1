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
<script src="bootstrap/js/jquery.js"></script>
<script src="xmlobject.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0); 
document.form.depdat.focus();
document.getElementById('mansig').style.display="none";	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
var accnum;
 var pasfee;
 var entfee;
 var mis;
var xmlhttp=newobject();
function printdepnamkan(deptypeng)
{
	document.getElementById("deptypkan").innerHTML="&nbsp;";
							document.form.pasfee.value="";
							document.form.entfee.value="";
							document.form.mis.value="";
							document.form.accnum.value="";
							pasfee="";
							entfee="";
							mis="";
							accnum="";
			if(xmlhttp && deptypeng)
			{ 
				 xmlhttp.open("GET","depkanfetch.php?deptypeng="+deptypeng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText.split("||");
							document.getElementById("deptypkan").innerHTML=data[0];
							document.form.pasfee.value=data[1];
							document.form.entfee.value=data[2];
							document.form.mis.value=data[3];
							pasfee=data[1];
							entfee=data[2];
							mis=data[3];
							accnum=data[4];
							document.form.accnum.value=data[4];
						}
					}
				}
				xmlhttp.send(null);	
		}
}
function checkcusid(cusnum)
{
		
	if(isNaN(cusnum))
	{
		alert("Alphabates Are Not Allowed");
		document.form.cusid.value="";	
		document.form.cusid.focus();
		document.form.cusnam.value="";
	}

}
function printcusnam(cusnum)
{
	//document.form.cusnam.value="";
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","cusnamfetch.php?intnum="+cusnum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
						document.form.cusnam.value=xmlhttp.responseText;
					else
					{
						//alert("No Such ID Exist");
						document.form.cusnam.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printcusid(cusnam)
{
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","cusnumfetch.php?cus="+cusnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
						document.form.cusid.value=xmlhttp.responseText;
					else
					{
						//alert("No Such Name Exist");
						document.form.cusid.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function checkaccnum()
{
	if(isNaN(document.form.accnum.value))
	{
		alert("Alphabates are not allowed");
		if(accnum)
		document.form.accnum.value=accnum;
		else
		document.form.accnum.value="";
		document.form.accnum.focus();
	}
}
function verify(anum)
{
	var typsb=document.form.deptypeng.value;
	if(xmlhttp && anum)
		{ 
				 xmlhttp.open("GET","sbaccnumverify.php?anum="+anum+
				 "&sbtyp="+typsb,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText=="match")
					   {
							alert("Account Number Already Created");
							document.form.accnum.value=accnum;
							document.form.accnum.focus();
					   }
					}
				}
				xmlhttp.send(null);
		}
}

function validate()
{
	if(document.form.cusid.value=="")
	{
		alert("Provide Customer ID");
		document.form.cusid.focus();
		return false;
	}
	else if(document.form.cusnam.value=="")
	{
		alert("Provide Customer Name");
		document.form.cusnam.focus();
		return false;
	}
	else if(document.form.nomnam.value=="")
	{
		alert("Provide Nominee Name");
		document.form.nomnam.focus();
		return false;
	}
	else if(document.form.relwitcus.value=="")
	{
		alert("Provide Relation");
		document.form.nomnam.focus();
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
	var cusid=document.form.cusid.value;
var cusnam=document.form.cusnam.value;
var nomnam=document.form.nomnam.value;
var rel=document.form.relwitcus.value;
if(cusid && cusnam!=0 && nomnam!=0 && rel)
{
	var msg=confirm('Do You Add To The List?');
	if(msg)
	{
	var cust=document.form.cusid.value;
	if(cust=="")
		cust=0;
	
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var cnt=rowcount;
	var row=table.insertRow(rowcount);
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt;
	var cell2=row.insertCell(1);
	cell2.innerHTML=cust;
	var cell3=row.insertCell(2);
	cell3.innerHTML=document.form.cusnam.value;
	var cell4=row.insertCell(3);
	cell4.innerHTML=document.form.nomnam.value;
	var cell5=row.insertCell(4);
	cell5.innerHTML=document.form.relwitcus.value;
	var cell5=row.insertCell(5);
	if(document.getElementById('per') && document.getElementById('per').checked)
		cell5.innerHTML=1;
	else
		cell5.innerHTML=2;
	if(document.form.acctype.value==5)
		cell5.innerHTML=1;
	cnt++;
	//Clearing The Fields in the form
	document.form.cusid.value=0;
	document.form.cusnam.value=0;
	document.form.nomnam.value="";
	document.form.relwitcus.value="";
	document.getElementById('per').checked=false;
	document.form.cusid.focus();
	}
	else
		alert("You Have cancled");
 }
}

function insert()
{
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var colcount=table.rows[0].cells.length;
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
			//alert("1  " +array[i-1][x-1])
		}
	} 
  //alert(array);
//First Record  
for (var t=0;t<1;t++)
		array1[t]=new Array(colcount-1);
	
	for (var i=1;i<2;i++)
	{
		for(var x=1;x<=colcount-1;x++)
		{
		    array1[i-1][x-1]=table.rows[i].cells[x].innerHTML;
			//alert("2  " +array1[i-1][x-1])
		}
	}  	
	//alert(array1);
	var pasfee=document.form.pasfee.value;
			var entfee=document.form.entfee.value;
			var mis=document.form.mis.value;
			var typsb=document.form.deptypeng.value;
			var accnum=document.form.accnum.value;
	
		 if(xmlhttp && pasfee && entfee && mis && typsb && accnum && (rowcount>1))
		{
			var msg=confirm("Do You Want To Save?");
			if(msg)
			{
			 var arr=JSON.stringify(array);
			 var arr1=JSON.stringify(array1);
			
			var depdat=document.form.depdat.value;
			//var cusid=document.form.cusid.value;
			
			xmlhttp.open("GET","joisbinsert.php?array="+arr+"&typsb="+typsb+"&array1="+arr1+
			"&accnum="+accnum+"&depdat="+depdat+"&pasfee="+pasfee+"&entfee="+
			entfee+"&mis="+mis,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					 var data=xmlhttp.responseText.split("||");
					if(data[0]==1)
						alert("This Account No is already created so Account No Has Been Changed");
					 if(data[1]=="inserted")
						var alt=alert("Joint SB Created Successfully!");			
					else 
						alert(xmlhttp.responseText);					
				}
			}  
			xmlhttp.send(null); 
			} 
			else 
				alert("You Have Cancled");
	//Clearing form
	document.getElementById("form").reset();
	var table1=document.getElementById("table1");
	var rowcount1=table1.rows.length;
	//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	document.form.deptypeng.focus();
		} 
				
}
function number1(val)
{
	var deptypeng=document.form.deptypeng.value;
	if(isNaN(val))
	{
		alert("Alpahbates are not allowed");
		if(pasfee && deptypeng)
		document.form.pasfee.value=pasfee;
		else
		document.form.pasfee.value="";
		document.form.pasfee.focus();
	}
}
function number2(val)
{
	var deptypeng=document.form.deptypeng.value;
	if(isNaN(val))
	{
		alert("Alpahbates are not allowed");
		if(entfee && deptypeng)
		document.form.entfee.value=entfee;
		else
		document.form.entfee.value="";
		document.form.entfee.focus();
	}
}
function number3(val)
{
	var deptypeng=document.form.deptypeng.value;
	if(isNaN(val))
	{
		alert("Alpahbates are not allowed");
		if(mis && deptypeng)
		document.form.mis.value=mis;
		else
		document.form.mis.value="";
		document.form.mis.focus();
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
					<font color="white" size="5">NEW JOINT SB</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	
				  
<form name="form" method="POST" action="joisbinsert.php" id="form">
<table style="width:75%">
<tr>
<td><font color="red">*</font><font color="white">Deposit Date</font><br>
<input type="date" name="depdat" value="<?php echo $_SESSION["logdate"];?>" style="width:180px" readonly></td>
<td ><font color="red">*</font><font color="white">Type of Deposit</font><br>
<?php
$sql="select deptypeng from mastersb order by deptypeng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="deptypeng" onfocusout="printdepnamkan(this.value)" style="width:220px;height:30px;">';
	echo'<option> </option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td><font color="white">Deposit Kannada Name</font><br>
<div style="width:220px;height:30px;background-color:#C0C0C0" id="deptypkan">
&nbsp; </div></td>

<td><font color="red">*</font><font color="white">Account No</font><br>
<input type="text" name="accnum" required onchange="verify(this.value)" autocomplete="off" style="height:30px;width:160"
onkeyup="checkaccnum(this.value)" ></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td>
<font color="red">*</font><font color="white">Type of Joint Account</font><br>
<select name="acctyp" id="acctype" onfocusout="displaymansig(this.value)" style="height:30;width:180">
<option></option>
<option value=1>Either or Survivor</option>
<option value=2>Anyone or Survivor</option>
<option value=3>Former or Survivor</option>
<option value=4>Latter or Survivor</option>
<option value=5>Jointly</option>
</select>
</td>
<td><font color="red">*</font> <font color="white">Passbook</font><br>
  <input type="text" name="pasfee"  onkeyup="number1(this.value)" autocomplete="off" />
  </td>
  <td>
<font color="red">*</font><font color="white">Entrance Fees</font><br> 
<input type="text" name="entfee"  onkeyup="number2(this.value)" autocomplete="off" /> 
</td>
<td>
<font color="red">*</font><font color="white">Miscellaneous</font><br>
<input type="text" name="mis" onkeyup="number3(this.value)" autocomplete="off" size="13">
</td>
</tr>

<script>
function displaymansig(acctyp)
{
	if(acctyp==5 || !acctyp)
		document.getElementById('mansig').style.display="none";
	else
		document.getElementById('mansig').style.display="block";
}
</script>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td colspan="2">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font color="red">*</font>Customer Id/Name<br>
<center><?php
include 'cusid.php';
?>
<?php
include 'cusnam.php';
?></center>
</td>
<td colspan=2><br>
<div id="mansig"><input type="checkbox" name="mansig" id="per" value=1 style='transform:scale(1.5);'> &nbsp; Signature Mandatory</div>
</td>
</tr>

<tr bgcolor="gray"><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td>
<font color="red">*</font>Nominee Name<br>
<input type="text" name="nomnam" autocomplete="off" size="15">
</td>
<td colspan="3"><font color="red">*</font>Relation With Cus<br>
<input type="text" name="relwitcus" autocomplete="off"  size="15" onfocusout="addrow()"></td>
</tr>

<tr bgcolor="gray"><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td colspan="4">
<center><b style="font-size:20px">Customer List</b><table border="2" class="blanktable" id="table1" style="width:90%">
<tr bgcolor="#C0C0C0">
<br>
<td style="width:5%"><b>Sl.No</td>
<td style="width:10%"><b>Cust ID</td>
<td ><b>Cust Name</td>
<td><b>Nominee Name</td>
<td><b>Relation</td>
<td><b>Signature Mandatory<br>(1.Yes 2.No)</td>
</tr>
</table></center><br>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4">
<center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="button" onclick="insert()">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  &nbsp; &nbsp;
<button type="button"class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form').reset();
var table1=document.getElementById('table1');
	var rowcount1=table1.rows.length;
	document.form.depdat.focus();
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	document.getElementById('deptypkan').innerHTML='&nbsp;';
">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>&nbsp; 
</td>
</tr>
</table>
</form></center>
</div>
</div>
</div>	
</body>
</html>