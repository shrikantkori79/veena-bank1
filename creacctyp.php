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
<script>
window.onload=function(e)
{
	 window.history.forward(0); 
	   document.getElementById('acc1').focus(); 
};
document.onkeydown=function(e)
{
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
};
function verifyname(subhea)
{
	var xmlhttp=newobject();
			if(xmlhttp && subhea)
			{ 
				var ref=1;
				 xmlhttp.open("GET","banmasacctypverifyinsert.php?head="+subhea+
				 "&ref="+ref,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText==1)
						{
							alert("Account Type Name Already Created!");
							document.form.acctypeng.value="";
							document.form.acctypeng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifynamekan(subhea)
{
	var xmlhttp=newobject();
			if(xmlhttp && subhea)
			{ 
				var ref=2;
				document.form.acctypeng.focus();
				 xmlhttp.open("GET","banmasacctypverifyinsert.php?head="+subhea+
				 "&ref="+ref,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText==1)
						{
							alert("Account Type Already Created!");
							document.form.acctypkan.value="";
							document.form.acctypkan.focus();
						}
						else
							printtable();
					}	
				}
				xmlhttp.send(null);
			}
}
var cnt=1;
function printtable()
{
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var acctyp=document.form.acctyp.value;
	var subnameng=document.form.acctypeng.value;
	var subnamkan=document.form.acctypkan.value;
	if(subnameng && subnamkan )
	{
		var t=0; 
		var s=0; 
		if(rowcount>1)
		{
			for(var i=1;i<=rowcount-1;i++)
			{
				var preengval=table.rows[i].cells[1].innerHTML;
				var preengval1=preengval.toUpperCase();
				var subnameng1=subnameng.toUpperCase();
				//alert(preengval1)
				//alert(subnameng1)
				if(preengval1.localeCompare(subnameng1)==0)
				{
					alert("English Account Type Name Already Added To the List");
					document.form.acctypeng.value="";
					document.form.acctypeng.focus();
					t=1;
					break;
				}
			}
			for(var j=1;j<=rowcount-1;j++)
			{
				var prekanval=table.rows[j].cells[2].innerHTML;
				var preengval1=prekanval.toUpperCase();
				var subnamkan1=subnamkan.toUpperCase();
				//alert(preengval1)
				//alert(subnamkan1)
				if(preengval1.localeCompare(subnamkan1)==0)
				{
					alert("Kannada  Account Type Already Added To the List");
					document.form.acctypkan.value="";
					document.form.acctypkan.focus();
					s=1;
					break;
				}
			}
		}
			if((t==0) && (s==0))
			{
				var msg=confirm("Do You Want To Add To The List?");
				if(msg)
				{
					var row=table.insertRow(rowcount);
					 var cell1=row.insertCell(0);
					cell1.innerHTML=cnt;
					var cell2=row.insertCell(1);
					cell2.innerHTML=subnameng;
					var cell3=row.insertCell(2);
					cell3.innerHTML=subnamkan;
					var cell3=row.insertCell(3);
					cell3.innerHTML=acctyp;
					document.getElementById('acc1').focus();
					cnt++;
				}
				else 
					alert("You Have Cancled");
				document.form.acctypeng.value="";
				document.form.acctypkan.value="";
				document.form.acctyp.value="";
			}
	}
}
function insert()
{
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	
if(rowcount>1)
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
			 var arr=JSON.stringify(array);
			// alert(arr);
			var ref=3;
			xmlhttp.open("GET","banmasacctypverifyinsert.php?array="+arr+"&ref="+
			ref,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					 if(xmlhttp.responseText=="inserted")
						alert("Insert Successfully!");				
					else 
						alert(xmlhttp.responseText);				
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
	//clearing Select box
	var select1= document.getElementById("subhealis");
						select1.options.length=0;
						document.form.selheanameng.focus(); 
						document.getElementById("heanamkan").innerHTML="&nbsp;";
}
}
</script>
<style>
.scrolldisplaybox
{
	overflow:auto;
	height:95px;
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
					<font color="white" size="5">CREATE NEW ACCOUNT TYPE</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
<form name="form" method="POST" id="form">
<table style="width:50%">

<tr>
<td><fieldset style="width:250px">
<legend  align="center">Account Type</legend>
<input type="radio" name="acctyp" id="acc1" value="1"  checked > Deposit (1) &nbsp;
 <input type="radio" name="acctyp" id="acc2" value="2" > Loan (2)</fieldset>
</td>
<td rowspan="2" bgcolor="#C0C0C0"  style="vertical-align:top">
<font style="font-weight:bold"><u>Account Type List</u></font>
<div class="scrolldisplaybox">
<?php
$i=1;
$sql="select acctypeng from createbankaccounttype order by acctypeng";
$result=mysqli_query($con,$sql);
if($result)
{
	while($res=mysqli_fetch_array($result))
	{
		echo '<font style="font-weight:bold">';
		echo $i;
		echo '] &nbsp;';
		echo '</font>';
		echo $res[0];
		echo"<br>";
		$i++;
	}
}
?>
</div>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>
<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Account Type In Eng</font><br>
<input type="text" name="acctypeng" required autocomplete="off" style="width:250px"
onfocusout="verifyname(this.value)"></td>
<td ><font color="red">*</font><font color="white">Account Type In Kan</font><br>
<input type="text" name="acctypkan" required autocomplete="off" style="width:250px"
onfocusout="verifynamekan(this.value);"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><b><center><font color="white">List of Account Types</font></b><br>
<table border="2" cellspacing="2"   style="width:90%" 
cellpadding="2" class="blanktable" id="table">
<tr bgcolor="#C0C0C0">
<td style="width:10%"><b>Sl.No</td>
<td  style="width:25%"><b>Account Type Eng Name</td>
<td  style="width:25%"><b>Account Type Kan Name</td>
<td  style="width:25%"><b>Account Type</td>
</tr>
</table>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><br><center><button type="button"  name="save" class="btn btn-info btn-lg" 
style="font-size:20px;width:150px;height:45px" onclick="insert()">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form').reset();
var table=document.getElementById('table');
	var rowcount=table.rows.length;
	var j=1;
	for (var i=1;i<=rowcount-1;i++)
	{
		table.deleteRow(j);
	}
		 document.getElementById('acc1').focus(); 
var cnt=1;		 
"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></td>
</tr>
</table>
</form>
</div>
</div>
</div>
</center>
</body>
</html>