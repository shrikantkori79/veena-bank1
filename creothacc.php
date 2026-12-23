<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
/* else
 {
	if((!empty($_POST["selheanameng"])) && ($_POST["sta"]==1))
 {
	 if(empty($_POST["accnamkan"]))
		$_POST["accnamkan"]=0;
$sql="insert into createotheraccount(selheanameng,selsubnameng,accnameng,accnamkan,
bracod)
values('".$_POST['selheanameng']."','".$_POST['selsubnameng']."',
'".$_POST['accnameng']."','".$_POST['accnamkan']."','".$_SESSION['branchcode']."')";
$result=mysqli_query($con,$sql);
if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	echo "<script> window.location.href='creothacc.php';</script>";
}
else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
   }
 } */
?>
<html>
<head>
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
 document.form.selheanameng.focus(); 	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function printothhdnamkan(hdkanname)
{
	var select1= document.getElementById("selsubnameng");
						select1.options.length=0;
						select1.options[select1.options.length] = 
								new Option('','');
						var select2= document.getElementById("accnamlis");
						select2.options.length=0;
						document.getElementById("subnamkan").innerHTML="&nbsp;";
							document.getElementById("heanamkan").innerHTML="&nbsp;";
	var xmlhttp=newobject();
			if(xmlhttp && hdkanname)
			{ 
				 xmlhttp.open("GET","othhdnamkanfetch.php?hdname="+hdkanname,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
						var data=xmlhttp.responseText.split("||");
					    if(data[0]=="incorrect")
							alert("Head name does not exist");
						else 
						{
							document.form.accnameng.value="";
							document.form.accnamkan.value="";
							document.getElementById("subnamkan").innerHTML="&nbsp;";
							document.getElementById("heanamkan").innerHTML="&nbsp;";
							
							if(data[0]==0)
								alert("kannada Name not exist");
							else
							document.getElementById("heanamkan").innerHTML=data[0];
							
						for(var i=1;i<=(data.length)-2;i++)
							{
								select1.options[select1.options.length] = 
								new Option(data[i],data[i]);
							}
						}
					}	
				}
				xmlhttp.send(null);
			
		document.getElementById("selsubnameng").focus();
			}
}
function printothsubhdnamkan(subhdkanname)
{
	document.form.accnameng.value="";
	document.form.accnamkan.value="";
				
	var select2= document.getElementById("accnamlis");
		select2.options.length=0;
		document.getElementById("subnamkan").innerHTML="&nbsp;";
	var selheanameng=document.form.selheanameng.value;
	var xmlhttp=newobject();
			if(xmlhttp && selheanameng && subhdkanname)
			{ 
				 xmlhttp.open("GET","subhdnamkanfetch.php?subhdname="+subhdkanname+
				 "&selheanameng="+selheanameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
						//alert(xmlhttp.responseText)
						var data=xmlhttp.responseText.split("||");
					    if(data[0]=="incorrect")
							alert("Sub Head name does not exist");
						else 
						{
							
							document.getElementById("subnamkan").innerHTML="&nbsp;";
							if(data[0]==0)
								alert("kannada Name not exist");
							else
								document.getElementById("subnamkan").innerHTML=data[0];
							
						for(var i=1;i<=(data.length)-2;i++)
							{
								select2.options[select2.options.length] = 
								new Option(data[i],data[i]);
							}
						}
					}	
				}
				xmlhttp.send(null);
			}	
		//document.form.accnameng.focus();	
}
function verifynamekan(othacc)
{
	var selheanameng=document.form.selheanameng.value;
	var selsubnameng=document.form.selsubnameng.value;
	var xmlhttp=newobject();
			if(xmlhttp && selheanameng && selsubnameng && (!(othacc==0)))
			{ 
		document.form.accnameng.focus();
				 xmlhttp.open("GET","accnamkanfetch.php?account="+othacc+
				 "&selsubnameng="+selsubnameng+"&selheanameng="+
				 selheanameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Account Name Already Created!");
							document.form.accnamkan.value="";
							document.form.accnamkan.focus();
						}
						else
							printtable();
					}	
				}
				xmlhttp.send(null);
			}
			else
				document.form.save.focus();
}
function verifyname(othacc)
{
	var selheanameng=document.form.selheanameng.value;
	var selsubnameng=document.form.selsubnameng.value;
	var xmlhttp=newobject();
			if(xmlhttp && selheanameng && selsubnameng && (!(othacc==0)))
			{ 
				 xmlhttp.open("GET","accnamfetch.php?account="+othacc+
				 "&selsubnameng="+selsubnameng+"&selheanameng="+
				 selheanameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Account Name Already Created!");
							document.form.accnameng.value="";
							document.form.accnameng.focus();
						}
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
	
	var hdname=document.form.selheanameng.value;
	var selsubnameng=document.form.selsubnameng.value;
	var accnameng=document.form.accnameng.value;
	var accnamkan=document.form.accnamkan.value;
	if(accnameng && accnamkan && hdname && selsubnameng)
	{
		var t=0; 
		var s=0; 
		if(rowcount>1)
		{
			for(var i=1;i<=rowcount-1;i++)
			{
				var preengval=table.rows[i].cells[1].innerHTML;
				var preengval1=preengval.toUpperCase();
				var accnameng1=accnameng.toUpperCase();
				//alert(preengval1)
				//alert(subnameng1)
				if(preengval1.localeCompare(accnameng1)==0)
				{
					alert("English Account Name Already Added To the List");
					document.form.accnameng.value="";
					document.form.accnameng.focus();
					t=1;
					break;
				}
			}
			for(var j=1;j<=rowcount-1;j++)
			{
				var prekanval=table.rows[j].cells[2].innerHTML;
				var preengval1=prekanval.toUpperCase();
				var accnamkan1=accnamkan.toUpperCase();
				//alert(preengval1)
				//alert(subnamkan1)
				if(preengval1.localeCompare(accnamkan1)==0)
				{
					alert("Kannada Account Name Already Added To the List");
					document.form.accnamkan.value="";
					document.form.accnamkan.focus();
					s=1;
					break;
				}
			}
		}
			if(((t==0) && (s==0))  )
			{
				var msg=confirm("Do You Want To Add To The List?");
				if(msg)
				{
				var row=table.insertRow(rowcount);
				 var cell1=row.insertCell(0);
				cell1.innerHTML=cnt;
				var cell2=row.insertCell(1);
				cell2.innerHTML=accnameng;
				var cell3=row.insertCell(2);
				cell3.innerHTML=accnamkan;
				document.form.accnameng.focus();
				cnt++;
				}
				else 
					alert("You Have Cancled");
				document.form.accnameng.value="";
				document.form.accnamkan.value="";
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
			var hdname=document.form.selheanameng.value;
			var sunam=document.form.selsubnameng.value;
			 var arr=JSON.stringify(array);
			// alert(arr);
			xmlhttp.open("GET","otheraccountinsert.php?array="+arr+"&hdname="+
			hdname+"&sunam="+sunam,true);									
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
						var select1= document.getElementById('accnamlis');
						select1.options.length=0;
						var select1= document.getElementById('selsubnameng');
						select1.options.length=0;
						document.form.selheanameng.focus();
						document.getElementById('heanamkan').innerHTML='&nbsp;';
						document.getElementById('subnamkan').innerHTML='&nbsp;';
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
					<font color="white" size="5">CREATE OTHER ACCOUNT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	
<form name="form" method="POST" id="form"> 
<table style="width:70%">
<tr>
<td>
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Head Name In English</font><br>
<?php
$sql="select heanameng from createotherhead  order by heanameng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="selheanameng" required onfocusout="printothhdnamkan(this.value)" style="width:220px;height:27px" >';
	echo'<option></option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td colspan="2"><font color="red">*</font><font color="white">Kannada Name</font><br>
<div style="width:220px;background-color:#C0C0C0" id="heanamkan" name="heanamkan">
&nbsp; </div></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Sub Name In English</font><br>
<select name="selsubnameng" id="selsubnameng"  required 
onfocusout="printothsubhdnamkan(this.value)" style="width:220px;height:27px">
</select>

</td>
<td><font color="red">*</font><font color="white">Kannada Name</font><br>
<div style="width:220px;background-color:#C0C0C0" id="subnamkan" name="subnamkan">
&nbsp; </div>
</td>
<td rowspan=4 style="vertical-align:top"><font color="white">Account List</font><br>
<select name="accnamlis" id="accnamlis" multiple style="width:250px" size=5></select>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Account Name In English</font><br>
<input type="text" name="accnameng" required autocomplete="off"
 onfocusout="verifyname(this.value)" /></td>
<td ><font color="red">*</font><font color="white">Kannada Name</font><br>
<input type="text" name="accnamkan" required autocomplete="off"
 onfocusout="verifynamekan(this.value)"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2"><center><font color="white">List of Account</font></center>
<table border="2" cellspacing="2"   style="width:100%" 
cellpadding="2" class="blanktable" id="table">
<tr align="center" bgcolor="#C0C0C0">
<td style="width:10%"><b>Sl.No</td>
<td  style="width:40%"><b>Acc Eng Name</td>
<td  style="width:40%"><b>Acc kan Name</td>
</tr>
</table>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><br><button type="button"  name="save" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px"
 onclick="insert()"><span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form').reset();
var table=document.getElementById('table');
	var rowcount=table.rows.length;
	var j=1;
	for (var i=1;i<=rowcount-1;i++)
	{
		table.deleteRow(j);
	}
	var select1= document.getElementById('accnamlis');
						select1.options.length=0;
						var select1= document.getElementById('selsubnameng');
						select1.options.length=0;
		 document.form.selheanameng.focus(); 
document.getElementById('heanamkan').innerHTML='&nbsp;';
document.getElementById('subnamkan').innerHTML='&nbsp;';		 
"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center></td>
</tr>
</table>
</form>
</div>
</div>
</div>	
</center>
</body>
</html>