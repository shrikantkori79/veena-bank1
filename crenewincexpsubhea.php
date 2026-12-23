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
window.onload=function(e){
	 window.history.forward(0); 
	  document.form.heanameng.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
var select1;
function printhdnamkan(hdname)
{
	var xmlhttp=newobject();
			if(xmlhttp )
			{ 
				 xmlhttp.open("GET","hdnamkanfetch.php?hdname="+hdname,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
						var data=xmlhttp.responseText.split("||");
					   
						/*else 
						{ */
							document.form.incexpsubnameng.value="";
							document.form.incexpsubnamkan.value="";
							document.getElementById('heanamkan').innerHTML='&nbsp;';
							
							document.getElementById('heanamkan').innerHTML=data[0];
							if(data[0]=="incorrect")
								document.getElementById('heanamkan').innerHTML="";
							select1= document.getElementById("incexpsublis");
							select1.options.length=0;
							for(var i=1;i<=(data.length)-2;i++)
							{
								select1.options[select1.options.length] = 
								new Option(data[i],data[i]);
							}
						//}
					}	
				}
				xmlhttp.send(null);
			
document.form.incexpsubnameng.focus();	
			}		
}
function verifyname(incexpsubnam)
{
	var hdname=document.form.heanameng.value
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","incexpsubnamfetch.php?incexpsub="+incexpsubnam
				 +"&hdname="+hdname,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						//alert(xmlhttp.responseText);
					    if(xmlhttp.responseText=="exist")
						{
							alert("Income Expense Sub Head Name Already Created!");
							document.form.incexpsubnameng.value="";
							document.form.incexpsubnameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifynamekan(incexpsubnam)
{
	
	var hdname=document.form.heanameng.value;
	var xmlhttp=newobject();
			if(xmlhttp && incexpsubnam && (!(incexpsubnam==0)))
			{ 
		document.form.incexpsubnameng.focus();
				 xmlhttp.open("GET","incexpsubkannamfetch.php?incexpsub="+incexpsubnam
				 +"&hdname="+hdname,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						//alert(xmlhttp.responseText);
					    if(xmlhttp.responseText=="exist")
						{
							alert("Income Expense Sub Head Name Already Created!");
							document.form.incexpsubnamkan.value="";
							document.form.incexpsubnamkan.focus();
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
	
	var hdname=document.form.heanameng.value;
	var incexpsubnamkan=document.form.incexpsubnamkan.value;
	var incexpsubnameng=document.form.incexpsubnameng.value;
	if(incexpsubnamkan && incexpsubnameng && hdname)
	{
		var t=0; 
		var s=0; 
		if(rowcount>1)
		{
			for(var i=1;i<=rowcount-1;i++)
			{
				var preengval=table.rows[i].cells[1].innerHTML;
				var preengval1=preengval.toUpperCase();
				var incexpsubnameng1=incexpsubnameng.toUpperCase();
				if(preengval1.localeCompare(incexpsubnameng1)==0)
				{
					alert("English Sub-Head Name Already Added To the List");
					document.form.incexpsubnameng.value="";
					document.form.incexpsubnameng.focus();
					t=1;
					break;
				}
			}
			for(var i=1;i<=rowcount-1;i++)
			{
				var prekanval=table.rows[i].cells[2].innerHTML;
				var preengval1=prekanval.toUpperCase();
				var incexpsubnamkan1=incexpsubnamkan.toUpperCase();
				if(preengval1.localeCompare(incexpsubnamkan1)==0)
				{
					alert("Kannada Sub-Head Name Already Added To the List");
					document.form.incexpsubnamkan.value="";
					document.form.incexpsubnamkan.focus();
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
				cell2.innerHTML=incexpsubnameng;
				var cell3=row.insertCell(2);
				cell3.innerHTML=incexpsubnamkan;
				document.form.incexpsubnameng.focus();
				cnt++;
				}
				else 
					alert("You Have Cancled");
				document.form.incexpsubnameng.value="";
				document.form.incexpsubnamkan.value="";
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
			var hdname=document.form.heanameng.value;
			 var arr=JSON.stringify(array);
			// alert(arr);
			xmlhttp.open("GET","incexpsubheadinsert.php?array="+arr+"&hdname="+
			hdname,true);									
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
	var select1= document.getElementById("incexpsublis");
						select1.options.length=0;
						document.form.heanameng.focus(); 
						document.getElementById('heanamkan').innerHTML='&nbsp;';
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
					<h4><font color="white" >NEW INCOME EXPENSE SUB HEAD </font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	

<form name="form" method="POST"  id="form" > 
<table style="width:60%">
<tr>
<td style="vertical-align:top">
<font color="red">*</font><font color="white">Head Name In English</font><br>
<?php
$sql="select incexpheanameng from incomeexpensehead order by incexpheanameng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="heanameng" required onfocusout="printhdnamkan(this.value)">';
	echo'<option></option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?></td>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Kannada Name</font><br>
<div style="width:220px;height:27px;background-color:#C0C0C0" id="heanamkan" name="heanamkan">
&nbsp; </div></td>
<td rowspan="3" ><font color="white">List of Sub-Head</font><br>
<select name="incexpsublis" id="incexpsublis" multiple >
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Sub Name In English</font><br>
<input type="text" name="incexpsubnameng"  autocomplete="off" style="width:230px;"
onchange="verifyname(this.value)"/></td>
<td colspan="2"><font color="red">*</font><font color="white">Kannada Name</font><br>
<input type="text" name="incexpsubnamkan"  autocomplete="off" style="width:220px;"
onfocusout="verifynamekan(this.value)"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2" style="vertical-align:top"><br>
<table border="2" cellspacing="2"   style="width:90%" 
cellpadding="2" class="blanktable" id="table">
<tr bgcolor="#C0C0C0">
<td style="width:10%"><b>Sl.No</td>
<td  style="width:40%"><b>Sub-Head Eng Name</td>
<td  style="width:40%"><b>Sub-Head kan Name</td>
</tr>
</table>
</td>
<td ><br><button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px"
 onclick="insert()">
 <span class="glyphicon glyphicon-save-file"><b>SAVE</span></button><br><br>
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form').reset();
var table=document.getElementById('table');
	var rowcount=table.rows.length;
	var j=1;
	for (var i=1;i<=rowcount-1;i++)
	{
		table.deleteRow(j);
	}
	var select1= document.getElementById('incexpsublis');
						select1.options.length=0;
						 document.form.heanameng.focus(); 
						 document.getElementById('heanamkan').innerHTML='&nbsp;';
">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>
<br><br>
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