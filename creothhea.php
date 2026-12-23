<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
/*else
 {
	if((!empty($_POST["heanameng"])) && ($_POST["sta"]==1))
 {
	 if(empty($_POST["heanamkan"]))
		$_POST["heanamkan"]=0;
$sql="insert into createotherhead(heanameng,heanamkan,bracod)
values('".$_POST['heanameng']."','".$_POST['heanamkan']."',
'".$_SESSION['branchcode']."')";
$result=mysqli_query($con,$sql);
if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	echo "<script> window.location.href='creothhea.php';</script>";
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
	  document.form.heanameng.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function verifyname(othhea)
{
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","othheanamfetch.php?head="+othhea,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Head Name Already Created!");
							document.form.heanameng.value="";
							document.form.heanameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifynamekan(othhea)
{
	var xmlhttp=newobject();
			if(xmlhttp && othhea && (!(othhea==0)))
			{ 
					document.form.heanameng.focus();
				 xmlhttp.open("GET","othheanamkanfetch.php?head="+othhea,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Head Name Already Created!");
							document.form.heanamkan.value="";
							//document.form.heanamkan.focus();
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
	
	var heanameng=document.form.heanameng.value;
	var heanamkan=document.form.heanamkan.value;
	
	if(heanameng && heanamkan)
	{
		var t=0; 
		var s=0; 
		if(rowcount>1)
		{
			for(var i=1;i<=rowcount-1;i++)
			{
				var preengval=table.rows[i].cells[1].innerHTML;
				var preengval1=preengval.toUpperCase();
				var incexpsubnameng1=heanameng.toUpperCase();
				if(preengval1.localeCompare(incexpsubnameng1)==0)
				{
					alert("English Head Name Already Added To the List");
					document.form.heanameng.value="";
					document.form.heanameng.focus();
					t=1;
					break;
				}
			}
			for(var i=1;i<=rowcount-1;i++)
			{
				var prekanval=table.rows[i].cells[2].innerHTML;
				var preengval1=prekanval.toUpperCase();
				var incexpsubnamkan1=heanamkan.toUpperCase();
				if(preengval1.localeCompare(incexpsubnamkan1)==0)
				{
					alert("Kannada Head Name Already Added To the List");
					document.form.heanamkan.value="";
					document.form.heanamkan.focus();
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
				cell2.innerHTML=heanameng;
				var cell3=row.insertCell(2);
				cell3.innerHTML=heanamkan;
				document.form.heanameng.focus();
				cnt++;
				}
				else 
					alert("You Have Cancled");
				document.form.heanamkan.value="";
				document.form.heanameng.value="";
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
			xmlhttp.open("GET","otherheadinsert.php?array="+arr,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					 if(xmlhttp.responseText=="inserted")
					 {
						alert("Insert Successfully!");	
						window.location.href='creothhea.php';
					 }						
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
						document.form.heanameng.focus(); 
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
					<font color="white" size="5">CREATE OTHER HEAD</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
					<br>

<form name="form" method="POST"  id="form"> 
<table >
<tr>
<td style="width:3%;vertical-align:top">
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Head Name In English</font><br>
<input type="text" name="heanameng" required autocomplete="off" 
onchange="verifyname(this.value)"/></td>
<td style="width:3%;vertical-align:top"><font color="red">*</font><font color="white">Head Name In Kannada</font><br>
<input type="text" name="heanamkan" required autocomplete="off"
onfocusout="verifynamekan(this.value)" /></td>
<td bgcolor="#C0C0C0"  style="width:20%;vertical-align:top" rowspan=5>
<font style="font-weight:bold"><u>LIST OF HEADS</u></font><br>
<div style="overflow:auto;height:230px;">
<?php
$i=1;
$sql="select heanameng from createotherhead order by heanameng";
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

<tr>
<td colspan="2"><center><font color="white">List of Head</font></center>
<table border="2" cellspacing="2"   style="width:95%" 
cellpadding="2" class="blanktable" id="table">
<tr align="center" bgcolor="#C0C0C0">
<td style="width:10%"><b>Sl.No</td>
<td  style="width:40%"><b>Head Eng Name</td>
<td  style="width:40%"><b>Head kan Name</td>
</tr>
</table>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><br><br><button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px"
 onclick="insert()">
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
	document.form.heanameng.focus(); 
"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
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