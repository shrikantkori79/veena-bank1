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
<script src="header.js"></script>
<script src="place.txt"></script>
<script src="pigfetchaccnum.js"></script>
<script>
window.onload=function(e){
	window.history.forward(0);
	var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	document.form.accposdat.focus();
	////Date lock Check
	if(sessionStorage.getItem("datelockstatus")==1)
		document.getElementById("dat").readOnly=true;
	else if(sessionStorage.getItem("datelockstatus")==0)
		document.getElementById("dat").readOnly=false;
   };
    document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
var data;
var select2;
var select1;
function printagenumnam()
{
	var xmlhttp=newobject();
	var typofpig=document.form.typofpig.value;
	var select3= document.getElementById("accnum");
	select3.options.length=0;
	select3.options[select3.options.length] = new Option("");
				
	select1= document.getElementById("agenum");
	select1.options.length=0;
	select1.options[select1.options.length] = new Option("");
						
	select2=document.getElementById("agenameng");
	select2.options.length=0;
	select2.options[select2.options.length] = new Option("");
		
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	
	if(xmlhttp && typofpig)
	{
		xmlhttp.open("GET","clopigagenumnamfetch.php?typofpig="+typofpig,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						data=xmlhttp.responseText.split("||");
						if(xmlhttp.responseText)
						{
							//alert(xmlhttp.responseText);
							for(var i=0;i<=(data.length)-2;i=i+2)
							{
								//select1.options[select1.options.length] = new Option(data[i]+data[i+1],data[i]+data[i+1]);
								select1.options[select1.options.length] = new Option(data[i],data[i]);
								select2.options[select2.options.length] = new Option(data[i+1],data[i+1]);
							}
						} 
					}
				}
				xmlhttp.send(null);
		}
}
function printbox()
{
	var chenum=document.getElementById("chenum");
	chenum.style.visibility="visible";
}
function hidebox()
{
	var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
}
function printagenum()
{
	var agenameng=document.form.agenameng.value;
	var typofpig=document.form.typofpig.value;
	document.form.agenum.value="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.accnum.value="";
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	var select33= document.getElementById("accnum");
						select33.options.length=0;
						select33.options[select33.options.length] = new Option("");
			if(xmlhttp && agenameng && typofpig)
			{ 
				 xmlhttp.open("GET","pigagenumfetch.php?agenameng="+agenameng+"&typofpig="
				 +typofpig,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
						document.form.agenum.value=data[0];
						printaccnumnam();
					   }
					else
					{
						//alert("No Such Agent exist");
						document.form.agenum.value="";
						document.form.agenameng.focus();
						document.form.agenameng.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
var xmlhttp=newobject();
function printagenam()
{
	var agenum=document.form.agenum.value;
	var typofpig=document.form.typofpig.value;
	document.form.agenameng.value="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.accnum.value="";
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	var select33= document.getElementById("accnum");
						select33.options.length=0;
						select33.options[select33.options.length] = new Option("");
			if(xmlhttp && agenum && typofpig)
			{ 
				 xmlhttp.open("GET","pigagenamfetch.php?agenum="+agenum+"&typofpig="+
				 typofpig,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       var data=xmlhttp.responseText.split("||");
				       if(data[0]=="no")
					   {
						// alert("No Such Agent Number exist");
						document.form.agenum.value="";
						document.form.agenum.focus();
						document.form.agenameng.value="";  
						
					   }
						else
						{
							document.form.agenameng.value=data[0];	
							printaccnumnam();
						}
					}
				}
				xmlhttp.send(null);
			}
}
var select3;
var select4;
/* var phopat=new Array();
var sigpat=new Array(); */
function printaccnumnam()
{
	document.form.cusnam.value="";
	var agenum=document.form.agenum.value;
	var typofpig=document.form.typofpig.value;
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.accnum.value="";
	
			if(xmlhttp && typofpig && agenum)
			{ 
				 xmlhttp.open("GET","pigcloaccnumnamfetch.php?agenum="+agenum+"&typofpig="
				 +typofpig,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						select3= document.getElementById("accnum");
						select3.options.length=0;
						select3.options[select3.options.length] = new Option("");
						
							 data1=xmlhttp.responseText.split("||");
				       if(xmlhttp.responseText)
					   {	   
							var t=0;
						for(var i=0;i<=(data1.length)-2;i=i+2)
							{
								select3.options[select3.options.length] = new Option(data1[i+1],data1[i+1]);
								t++;
							}
					   }
					/* else if(data1=="")
					{

						alert("No Account");
					} */
					}
				}
				xmlhttp.send(null);
			}
}
function printaccnam(accnum)
{
	var agenum=document.form.agenum.value;
	var typofpig=document.form.typofpig.value;
	document.getElementById("pho").src="";
	document.getElementById("sig").src="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
			if(xmlhttp && typofpig && agenum && accnum)
			{ 
				 xmlhttp.open("GET","pigaccnamfetch.php?accnum="+accnum+
				 "&agenum="+agenum+"&typofpig="+typofpig,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						//alert(xmlhttp.responseText)
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.cusnam.value=data[0];
							document.form.cusid.value=data[3];
							/* document.getElementById("pho").src=data[1];
							document.getElementById("sig").src=data[2]; */
					   }
					else
					{
						//alert("No Such Agent Number exist");
						document.form.accnum.value="";
						document.form.accnum.focus();
						document.form.cusnam.value="";
						document.form.cusid.value="";
						document.getElementById("pho").src="";
						document.getElementById("sig").src="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function validate()
{
	if(document.form.typofpig.value=="")
	{
		alert("Provide Pigmy Type");
		document.form.typofpig.focus();
		return false;
	}
	else if(document.form.agenum.value=="")
	{
		alert("Provide Agent Number");
		document.form.agenum.focus();
		return false;
	}
	else if(document.form.agenameng.value=="")
	{
		alert("Provide Agent Name");
		document.form.agenameng.focus();
		return false;
	}
	else if(document.form.accnum.value=="")
	{
		alert("Provide Account Number");
		document.form.accnum.focus();
		return false;
	}
	else if(document.form.cusnam.value=="")
	{
		alert("Provide Accounter Name");
		document.form.cusnam.focus();
		return false;
	}
	else if(document.form.creamo.value=="")
	{
		alert("Provide Credit Amount");
		document.form.creamo.focus();
		return false;
	}
	else
	{
		return true;
	}
}
var remamt;
var rowcount;
var creamt1=0;
function addrow()
{	
	var accnum=document.form.accnum.value;
	if(accnum=="")
		accnum=0;
	
	//var creamo=Number(document.form.creamo.value);
	//var gratotamo=document.form.gratotamo.value;

	var table=document.getElementById("table1");
	 rowcount=table.rows.length;
	var cnt=rowcount;
	var row=table.insertRow(rowcount);
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt;
	var cell2=row.insertCell(1);
	cell2.innerHTML=accnum;
	var cell3=row.insertCell(2);
	cell3.innerHTML=document.form.cusnam.value;
	var cell4=row.insertCell(3);cell4.style.textAlign="right";
	cell4.innerHTML=document.form.creamo.value;
	creamt1=creamt1+Number(document.form.creamo.value);
	cnt++;
	//Clearing The Fields in the form
	document.form.accnum.value="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.creamo.value="";
	remamt=0;
	//Remove Row from Table2
	rows1=document.getElementById("table1").rows;	
	//alert(rows1.length);
	for(var k=1;k<rows1.length;k++)
	{
		rows1[k].k=k;
		rows1[k].onclick=function(e)
		{
			//alert(rows1[0].cells.length);
			var msg=confirm('Do You Want Remove?');
			if(msg)
			{
				remamt=Number(rows1[this.k].cells[3].innerText);
				rowcount=rowcount-1;
				//alert(rowcount);
				for(var j=0;j<rows1[0].cells.length;j++)
				{
					rows1[this.k].deleteCell(this.j);
				}
			}
			else
				alert("You have cancled");
		}
	}
}
var gratot=0;
function checkcreamt(creamt)
{
	if(isNaN(creamt))
	{
		alert("Alphabates are Not Allowed");
		document.form.creamo.value="";
		document.form.creamo.focus();
	}
}
function printgratot()
{
	  /* var res=validate();
	  if(!res==false) */
	  var pigtyp=document.form.typofpig.value;
	  var vounum=document.form.vounum.value;
	var agenum=document.form.agenum.value;
	var agenameng=document.form.agenameng.value;
	var accnum=document.form.accnum.value;
	var cusnam=document.form.cusnam.value;
	var creamo=document.form.creamo.value;
	if(pigtyp && agenum && agenameng && accnum  && cusnam && creamo && vounum)
	{
		var msg=confirm("Do You Want To Add?");
		if(msg)
		{
			if(rowcount==0)
			gratot=0;	
			var creamt=Number(document.form.creamo.value);
			document.form.gratotamo.value=Number(document.form.gratotamo.value)+creamt;
			gratot=document.form.gratotamo.value;
			addrow();
			document.form.accnum.focus();
		}
		else
			alert("You Have Cancled");
	}
}
var t=1;
function recal()
{
	var gratot1=0;
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	for (var i=1;i<=rowcount-1;i++)
	{
		if(table.rows[i].cells[3])
		gratot1=gratot1+Number(table.rows[i].cells[3].innerHTML);
		document.form.gratotamo.value=gratot1;
	} 
}
var headnam;
function insert()
{
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var colcount=table.rows[0].cells.length;
	var xmlhttp=newobject();
	var array=new Array(rowcount-2);
	var array1=new Array(1);
if(rowcount>1)
{	
	for (var t=0;t<=rowcount-2;t++)
		array[t]=new Array(colcount-1);
	
	for (var i=1;i<=rowcount-1;i++)
	{
		for(var x=1;x<=colcount-1;x++)
		{
			if(table.rows[i].cells[x])
		    array[i-1][x-1]=table.rows[i].cells[x].innerHTML;
		}
	} 
  //alert(array);
/* //First Record  
for (var t=0;t<=rowcount-3;t++)
		array1[t]=new Array(colcount-1);
	
	for (var i=1;i<=rowcount-2;i++)
	{
		for(var x=1;x<=colcount-1;x++)
		{
			if(table.rows[i].cells[x].innerHTML)
		    array1[i-1][x-1]=table.rows[i].cells[x].innerHTML;
		}
	}  */ 	
	//alert(array1);
		if(xmlhttp)
		{
			 var arr=JSON.stringify(array);
			var accnum=document.form.accnum.value;
			var agenum=document.form.agenum.value;
			var typofpig=document.form.typofpig.value;
			var vounum=document.form.vounum.value;
			var traby=document.form.traby.value;
			var accposdat=document.form.accposdat.value;
			var chenum=document.form.chenum.value;
			var cusnam=document.form.agenameng.value;
		if(document.form.vounum.value=="")
		{
				alert("Provide Voucher Number");
				document.form.vounum.focus();
		}
		else
		{
			var msg=confirm('Do You Want To Save?');
		if(msg)
		{
			xmlhttp.open("GET","pigaccposinsert.php?array="+arr+"&accnum="+accnum+
			"&agenum="+agenum+"&typofpig="+typofpig+"&vounum="+vounum+"&traby="+traby+
			"&accposdat="+accposdat+"&chenum="+chenum+"&cusnam="+cusnam,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					var data=xmlhttp.responseText.split("||");
					 if(data[0]=="Inserted")
					 {  
						/* if(data[1]==1)
							alert('Transaction Is Passed to Passing Officer');
						else */
							alert("Pigmy Account Posted Successfully!");
						
						//Clearing the data
						document.form.agenum.value="";
						document.form.agenameng.value="";
						document.form.accnum.value="";
						document.form.typofpig.value="";
						document.form.vounum.value="";
						document.form.traby.value="";
						document.form.gratotamo.value="";
						document.form.chenum.value="";
						var table1=document.getElementById("table1");
						var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
					 }					
					else 
					{
						alert(xmlhttp.responseText);
					}					
				}
			} 
		}
		else
		alert("You Have Cancled");
		}
			xmlhttp.send(null); 
		}
}
}	
function printtra()
{
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var typofrddep=document.form.typofpig.value;
	if(rowcount>1)
	{
		//Adding Total
			//Calculating Grand Total
			 var gratot1=0;
			var table=document.getElementById("table1");
			var rowcount=table.rows.length;
			for (var i=1;i<=rowcount-1;i++)
			{
				if(table.rows[i].cells[3])
				gratot1=gratot1+Number(table.rows[i].cells[3].innerHTML);
				//document.form.gratotamo.value=gratot1;
			}
	var table=document.getElementById("table1");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+gratot1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	//////////////Printing///////////////////////////
	 var mywin1=window.open("");
	var table=document.getElementById("table1");
	mywin1.document.write(text); //Header File
	mywin1.document.write('<hr>');
	mywin1.document.write('<center><font size="4"><b>Agent Transactions Detail</font></center><br>');
	mywin1.document.write('<center><font size="4"><b>Branch Name: '+document.form.branam.value+'</font></center>');
	mywin1.document.write('<hr>');
	 mywin1.document.write('<p style="margin-left:80px;"><b>Agent No:</b>'+document.form.agenum.value+'<br>');
	mywin1.document.write('<b>Agent Name:</b>'+document.form.agenameng.value+'<br>');
	mywin1.document.write('<b>Pigmy Type:</b>'+typofrddep+'<br>');
	mywin1.document.write('<p style="margin-left:80px;">'+table.outerHTML+'</p'); 
	
	/* mywin1.print();
	mywin1.close();  */

	//Clearing the Table Values
	var table1=document.getElementById("table1");
	var rowcount1=table1.rows.length;
		table1.deleteRow(rowcount1-1);
	}
}
function showphoto()
{
	var cusid=document.form.cusid.value;
	if(xmlhttp && cusid)
			{ 
				 xmlhttp.open("GET","showimages.php?cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						  //alert(xmlhttp.responseText)
						   var data=xmlhttp.responseText.split("||");
						document.getElementById("pho").src=data[0];
						document.getElementById("sig").src=data[1];
					   }
					}
				}
				xmlhttp.send(null);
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
					<font color="white" size="5">PIGMY ACCOUNT POSTING</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">
				   
<form name="form" id="form">
<table style="width:85%;align:left">

<tr>
<td><font color="red">*</font><font color="white">Account Posting Date</font><br>
<input type="date" name="accposdat" value="<?php echo $_SESSION["logdate"];?>" id="dat"
style="width:180px"></td>
<td><font color="red">*</font><font color="white">Voucher Number</font><br>
<input type="text" name="vounum" autocomplete="off" required size="15" ></td>
<td>
<font color="red">*</font><font color="white">Pigmy Deposit Type</font><br>
<?php
$sql1="select pigdepeng from masterpigmy order by pigdepeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofpig"  required onfocusout="printagenumnam()" style="width:200px;height:28" >';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td rowspan="2" style="vertical-align:top">
<fieldset style="width:260px;margin:5px">
<legend align="center" style="font-size:1.6em;font-weight:bold">
<button type="button" class="btn btn-info  btn-lg" onclick="showphoto()" style="font-weight:bold">Show Images</button>
</legend>
&nbsp; &nbsp;   Photo &nbsp; &nbsp; &nbsp; &nbsp;    Signature<br>
<img src="" id="pho" style="width:100px; height:80px; float:left;margin-left:5px">

<img src="" id="sig" style="width:100px; height:80px; float:left;margin-left:20px">
</fieldset>
</td>
</tr>

<tr>
<td><font color="red">*</font><font color="white">Agent Number</font><br>
<select name="agenum" id="agenum" required onchange="printagenam()" style="height:28;width:180"/>
<option></option></select>
</td>
<td><font color="red">*</font><font color="white">Agent Name</font><br>
<select name="agenameng" id="agenameng" required onchange="printagenum()" style="height:28;width:180"/>
<option></option></select>
</td>
<td><center><fieldset style="width:90%">
<legend style="font-size:15px" align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" onclick="hidebox()" checked > Cash &nbsp;
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra 
 <br>
 <input type="text" id="chenum" name="chenum"  size="10" placeholder="Check No">
  </fieldset></center>
 </td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="5" bgcolor="gray"><br>
</td>
</tr>

<tr bgcolor="gray">
<td colspan="2">
<font color="red">*</font>Accounter Name / Customer ID<br>
<?php
include 'cusnam1.php';
?>
</td>
<td style="vertical-align:top"><font color="red">*</font>Account Number<br>
<select name="accnum" id="accnum" required onfocusout="printaccnam(this.value)" style="height:28;width:180"/>
<option></option></select>
</td>
<!----<td><font color="red">*</font>Accounter Name<br>
<input type="text" name="cusnam"  autocomplete="off" required readonly size="15">
</td>
<td><font color="red">*</font>Customer ID<br>
<input type="text" name="cusid"  autocomplete="off" readonly size="18">
</td>----->
<td colspan="2" style="vertical-align:top"><font color="red">*</font>Credit Amount<br>
<input type="text" name="creamo" autocomplete="off" onkeyup="checkcreamt(this.value)" 
required onfocusout="printgratot()" size="15"></td>
</tr>

<tr bgcolor="gray">
<td><font color="red">*</font>Grand Total Amount<br>
<input type="text" name="gratotamo" autocomplete="off" readonly size="15"></td>
<!--<td><center>
<input class="btn btn-info" type="button" value="Add" name="add" onclick="printgratot()">
</td>--->
<td colspan="3"><br><center>
<table border="2" class="blanktable" id="table1" style="cursor:hand;width:60%"
cellspacing="0" cellpadding="0">
<tr>
<td style="width:5%"><b>Sl.no</td>
<td style="width:25%"><b>Acc.No</td>
<td><b>Accounter Name</td>
<td><b>Credit Amt</td>
</tr>
</table><br>
<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>"/>
</td>
</tr>

<tr>
<td colspan="5" bgcolor="gray"><br>
</td>
</tr>


<tr>
<td colspan="4">
<center><br>
<button type="button" onclick="recal()" class="btn btn-info btn-lg" style="height:55px" ><b>Recalculated Total</button>&nbsp;
<button type="button" onclick="printtra()" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:60px">
<span class="glyphicon glyphicon-print"><b> Print<br> Transaction</span></button>&nbsp;
<button  type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:55px" onclick="insert()">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:55px" 
onclick=" document.getElementById('form').reset();
var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	document.form.accposdat.focus();
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	var table1=document.getElementById('table1');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	t=1;
	var select2= document.getElementById('accnum');
						select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							
						var select2=document.getElementById('agenum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							
	var select2=document.getElementById('agenameng');
			select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
	"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:100px;height:55px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center>
</td>
</tr>

</table>
</form>
</center>
</div>
</div>
</div>	
</body>
</html>