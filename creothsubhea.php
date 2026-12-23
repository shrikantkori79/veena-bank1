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
	 if(empty($_POST["subnamkan"]))
		$_POST["subnamkan"]=0; 
$sql="insert into createothersubhead(selheanameng,subnameng,subnamkan,bracod)
values('".$_POST['selheanameng']."','".$_POST['subnameng']."',
'".$_POST['subnamkan']."','".$_SESSION['branchcode']."')";
$result=mysqli_query($con,$sql);
if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	echo "<script> window.location.href='creothsubhea.php';</script>";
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
var select1;
function printothhdnamkan(hdname)
{
	select1= document.getElementById("subhealis");
						select1.options.length=0;
						document.form.subnameng.value="";
							document.form.subnamkan.value="";
								document.getElementById("heanamkan").innerHTML="&nbsp;";
	var xmlhttp=newobject();
			if(xmlhttp && hdname)
			{ 
				 xmlhttp.open("GET","othhdnamkanfetch.php?hdname="+hdname,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
						var data=xmlhttp.responseText.split("||");
					    if(data[0]=="incorrect")
							alert("Head name does not exist");
						else 
						{
							document.form.subnameng.value="";
							document.form.subnamkan.value="";
								document.getElementById("heanamkan").innerHTML="&nbsp;";
							
							if(data[0]==0)
								alert("kannada Name not exist");
							else
							document.getElementById("heanamkan").innerHTML=data[0]
							
						for(var i=1;i<=(data.length)-2;i++)
							{
								select1.options[select1.options.length] = 
								new Option(data[i],data[i]);
							}
						}
					}	
				}
				xmlhttp.send(null);
			
	document.form.subnameng.focus();	
			}	
}
function verifyname(subhea)
{
	var heanam=document.form.selheanameng.value;
	var xmlhttp=newobject();
			if(xmlhttp && subhea)
			{ 
				 xmlhttp.open("GET","subheanamfetch.php?subhea="+subhea+
				 "&heanam="+heanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Sub Head Name Already Created!");
							document.form.subnameng.value="";
							document.form.subnameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifynamekan(subhea)
{
	var heanam=document.form.selheanameng.value;
	var xmlhttp=newobject();
			if(xmlhttp && subhea && heanam)
			{ 
				document.form.subnameng.focus();
				 xmlhttp.open("GET","subheanamkanfetch.php?subhea="+subhea+
				 "&heanam="+heanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Sub Head Name Already Created!");
							document.form.subnamkan.value="";
							document.form.subnamkan.focus();
						}
						else
						{
							//alert("fff");
							printtable();
						}
					}	
				}
				xmlhttp.send(null);
			}
			else
				document.form.save.focus();
}
var cnt=1;
 function printtable()
{
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var hdname=document.form.selheanameng.value;
	var subnameng=document.form.subnameng.value;
	var subnamkan=document.form.subnamkan.value;
	if(subnameng && subnamkan && hdname)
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
					alert("English Sub-Head Name Already Added To the List");
					document.form.subnameng.value="";
					document.form.subnameng.focus();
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
					alert("Kannada Sub-Head Name Already Added To the List");
					document.form.subnamkan.value="";
					document.form.subnamkan.focus();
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
				document.form.subnameng.focus();
				cnt++;
				}
				else 
					alert("You Have Cancled");
				document.form.subnameng.value="";
				document.form.subnamkan.value="";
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
			 var arr=JSON.stringify(array);
			// alert(arr);
			xmlhttp.open("GET","othersubheadinsert.php?array="+arr+"&hdname="+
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
	var select1= document.getElementById("subhealis");
						select1.options.length=0;
						document.form.selheanameng.focus(); 
						document.getElementById("heanamkan").innerHTML="&nbsp;";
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
					<font color="white" size="5">CREATE NEW OTHER SUB-HEAD</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
<form name="form" method="POST" id="form">
<table style="width:90%">
<tr>
<td>
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Head Name In English</font><br>
<?php
$sql="select heanameng from createotherhead order by heanameng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="selheanameng" required onfocusout="printothhdnamkan(this.value)" style="width:220px;height:27px">';
	echo'<option></option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td ><font color="red">*</font><font color="white">Kannada Name</font><br>
<div style="width:220px;background-color:#C0C0C0" id="heanamkan" name="heanamkan">
&nbsp; </div></td>
<td rowspan="6" style="vertical-align:top"><font color="white">Sub-Head List</font>
<select name="subhealis" id="subhealis" multiple style="width:400px" size="10"></select>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Sub Name In English</font><br>
<input type="text" name="subnameng" required autocomplete="off" 
onfocusout="verifyname(this.value)"></td>
<td ><font color="red">*</font><font color="white">Kannada Name</font><br>
<input type="text" name="subnamkan" required autocomplete="off"
onfocusout="verifynamekan(this.value);"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2"><br><center><font color="white">List of Sub-Heads</font></center>
<table border="2" cellspacing="2"   style="width:95%" 
cellpadding="2" class="blanktable" id="table">
<tr bgcolor="#C0C0C0">
<td style="width:10%"><b>Sl.No</td>
<td  style="width:40%"><b>Sub-Head Eng Name</td>
<td  style="width:40%"><b>Sub-Head kan Name</td>
</tr>
</table>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><br><br><button type="button"  name="save" class="btn btn-info btn-lg" 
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
	var select1= document.getElementById('subhealis');
						select1.options.length=0;
		 document.form.selheanameng.focus(); 
document.getElementById('heanamkan').innerHTML='&nbsp;';		 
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