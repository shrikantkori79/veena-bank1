<?php
include 'session.php';
?>
<html>
<head> 
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
 // document.form.dirnameng.focus(); 
  document.form.stadat.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
 window.onbeforeunload=function(){
	 	window.open("empty.php","blankpage");
	  /* var xmlhttp=newobject();
		if(xmlhttp)
		{ 
			xmlhttp.open("GET","logout.php?",true);
			xmlhttp.send(null);
		} */
	  
  };
function validate()
{
	if(document.form.dirnameng.value=="")
	{
		alert("Provide Director Name");
		document.form.dirnameng.focus();
		return false;
	}
	else if(document.form.dirnamkan.value=="")
	{
		alert("Provide Director Name");
		document.form.dirnamkan.focus();
		return false;
	}
	else if(document.form.desnam.value=="")
	{
		alert("Provide Designation");
		document.form.desnam.focus();
		return false;
	}
	/* else if(document.form.stadat.value=="")
	{
		alert("Provide Start Date");
		document.form.stadat.focus();
		return false;
	} */
	else if(document.form.mobnum.value=="")
	{
		alert("Provide Mobile Number");
		document.form.mobnum.focus();
		return false;
	}
	else if(document.form.addr.value=="")
	{
		alert("Provide Address/Place");
		document.form.addr.focus();
		return false;
	}
	else
	{
		return true;
	}
}
var save; 
var showbtn;
var closebtn;
var add;
function addrow()
{
	
	 var res=validate();
	 var dirkan=document.form.dirnamkan.value;
	 var direng=document.form.dirnameng.value;
	 var desnam=document.form.desnam.value;
	 var mobnum=document.form.mobnum.value;
	 var addr=document.form.addr.value;
	 
//if(dirkan && direng && desnam && mobnum && addr)
if(!(res==false))	
{ 
	var msg=confirm("Do You Want To Add To The List?");
	if(msg)
	{
	var dkan=document.form.dirnamkan.value;
	if(dkan=="")
		dkan=0;
	
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var cnt=rowcount;
	var row=table.insertRow(rowcount);
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt;
	var cell2=row.insertCell(1);
	cell2.innerHTML=dkan;
	var cell3=row.insertCell(2);
	cell3.innerHTML=document.form.dirnameng.value;
	var cell4=row.insertCell(3);
	cell4.innerHTML=document.form.desnam.value;
	var cell5=row.insertCell(4);
	cell5.innerHTML=document.form.stadat.value;
	var cell6=row.insertCell(5);
	cell6.innerHTML=document.form.mobnum.value;
	var cell7=row.insertCell(6); 
	cell7.innerHTML=document.form.addr.value;
	cnt++;
	//Hiding the Buttons
	closebtn= document.getElementById("closebtn");
	closebtn.style.visibility = 'hidden';

	showbtn= document.getElementById("showbtn");
	showbtn.style.visibility = 'hidden';
	//Clearing The Fields in the form
	document.form.dirnameng.value="";
	document.form.dirnamkan.value="";
	document.form.desnam.value="";
	document.form.mobnum.value="";
	document.form.addr.value="";
	document.form.dirnameng.focus();
	}
	else
		alert("You Have cancled");
 }
}
function clrtab()
{
	add= document.getElementById("add");
	add.style.visibility = 'visible';
	
	save= document.getElementById("save");
	save.style.visibility = 'visible';
	
	var table1=document.getElementById("table1");
	var rowcount1=table1.rows.length;
	//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
}

function show()
{  
closebtn= document.getElementById("closebtn");
	closebtn.style.visibility = 'visible';
	
	add= document.getElementById("add");
	add.style.visibility = 'hidden';

	var table1=document.getElementById("table1");
	var rowcount1=table1.rows.length;
	//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","directormasterlist.php",true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="incorrect")
						alert("Empty Directors List"); 
						else 
						{
							var data=new Array();
							 var data=JSON.parse(xmlhttp.responseText);
							 //alert(data);
				
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var cnt1=1;
	
for(var i=0;i<data.length;i++)
{
	var row=table.insertRow(rowcount+i);
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell2=row.insertCell(1);
	cell2.innerHTML=data[i][0];
	var cell3=row.insertCell(2);
	cell3.innerHTML=data[i][1];
	var cell4=row.insertCell(3);
	cell4.innerHTML=data[i][2];
	var cell5=row.insertCell(4);
	cell5.innerHTML=data[i][3];
	var cell6=row.insertCell(5);
	cell6.innerHTML=data[i][5];
	var cell7=row.insertCell(6);
	cell7.innerHTML=data[i][6];
	cnt1++;
}	
//Closing A Director Master
			var rows=document.getElementById("table1").rows;
	for(var i=1;i<rows.length;i++)
	{
		rows[i].i=i;
		rows[i].onclick=function()
		{
			var dirnam=table1.rows[this.i].cells[2].innerHTML;
			var msg=confirm('Do You Want To Close Director '+dirnam+'?');
			if(msg)
			{
				var dirnam=table1.rows[this.i].cells[2].innerHTML;
				var clodat=document.form.clodat.value;
				//alert(dirnam);
				var xmlhttp1=newobject();
			if(xmlhttp1)
			{ 
				 xmlhttp1.open("GET","closedirector.php?dirnam="+dirnam+
				 "&clodat="+clodat,true);
				 xmlhttp1.onreadystatechange=function()
				{
					if (xmlhttp1.readyState==4&& xmlhttp1.status == 200) 
					{
						//alert(xmlhttp1.responseText)
						if(xmlhttp1.responseText=="closed")
							alert("Closed Successfully");
						show();
					}
				}
				xmlhttp1.send(null);
			}
				
			}
			else
				alert("You have cancled");
		}
	} 		 
						}
					}	
				}
					xmlhttp.send(null);
			}	
			save= document.getElementById("save"); 
			save.style.visibility = 'hidden';
			
			
} 
function insert()
{
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var colcount=table.rows[0].cells.length;
if(rowcount>1)
{
	var msg=confirm("Do You Want Save?")
	if(msg)
	{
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
			xmlhttp.open("GET","dirmasinsert.php?array="+arr,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					 if(xmlhttp.responseText=="inserted")
					 {
						alert("Insert Successfully!");
						//Showing Butttons
						showbtn= document.getElementById("showbtn");
						showbtn.style.visibility = 'visible';
	
						closebtn= document.getElementById("closebtn");
						closebtn.style.visibility = 'visible';
					 }					
					else 
					{
						alert("Error");
					}					
				}
			}  
			xmlhttp.send(null); 
		}
	}
	else
	alert("You Have Cancled");
//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount-1;i++)
	{
		table.deleteRow(j);
	}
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
					<font color="white" size="5">MASTER DIRECTORS NAME JOINING</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" id="form">
<table style="width:70%">
<tr>
<td><font color="red">*</font><font color="white">Joining Date</font> <br>
<input type="date" name="stadat" value="<?php echo $_SESSION["logdate"];?>" readonly
style="width:174px"></td>
<td><font color="red">*</font><font color="white">English Name</font> <br>
<input type="text" name="dirnameng" autocomplete="off" required size="15"> </td>
<td><font color="red">*</font><font color="white">Kannada Name</font><br>
<input type="text" name="dirnamkan" autocomplete="off" required size="15"></td>
<td ><font color="red">*</font><font color="white">Designation</font><br>
<input type="text" name="desnam" autocomplete="off" required size="15"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Mobile Number</font><br>
<input type="text" name="mobnum" autocomplete="off" required size="15"></td>
<td><font color="red">*</font><font color="white">Address/Place</font><br>
<textarea rows="1" cols="15" name="addr"  ></textarea></td>
<td colspan="2"><input class="btn btn-info btn-lg" type="button" id="add" value="Add" 
onclick="addrow()" ></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td colspan="4"><br>
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;

<font color="red">*</font>Close Date <br>
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<b style="font-size:20px;"><u>DIRECTORS LIST </u></b>&nbsp; 
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
<input type="date" name="clodat" value="<?php echo $_SESSION["logdate"];?>" readonly
style="width:180px">
<br><br>
<div class="scrollit">
<table border="2" class="Blanktable" id="table1" style="cursor:hand;width:100%;">
<tr bgcolor="#C0C0C0">
<td><b>Sl.No</td>
<td style="width:20%"><b>Dir Name in Kan</td>
<td style="width:20%"><b>Dir Name in Eng</td>
<td><b>Designation Name</td>
<td style="width:25%"><b>Start Date</td>
<td><b>Mobile No</td>
<td><b>Address/Place</td>
</tr>
</table></div>
&nbsp; &nbsp; &nbsp; &nbsp; <input class="btn btn-info btn-lg" type="button" id="showbtn" value="Show Director List" onclick="show()">
&nbsp; &nbsp; &nbsp; &nbsp; <input class="btn btn-info btn-lg" type="button" id="closebtn" value="Hide Director List" onclick="clrtab()">
<br><br></td>
</tr>

<tr ><td>&nbsp; &nbsp; </td></tr>

<tr ><td colspan="4"><center>
&nbsp; &nbsp; &nbsp; &nbsp;
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="button" id="save"  onclick="insert()">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  
<button  type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" onclick="
document.getElementById('form').reset();
document.form.stadat.focus(); 
var table1=document.getElementById('table1');
	var rowcount1=table1.rows.length;
	//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	add= document.getElementById('add');
	add.style.visibility = 'visible';
	
	save= document.getElementById('save');
	save.style.visibility = 'visible';
	closebtn= document.getElementById('closebtn');
	closebtn.style.visibility = 'visible';

	showbtn= document.getElementById('showbtn');
	showbtn.style.visibility = 'visible';
"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</tr>
</table>
</form>
</center>
</div>
</div>
</div>
</body>
</html>