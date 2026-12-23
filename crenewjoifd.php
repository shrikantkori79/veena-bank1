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
<script src="name&idfetch.js"></script>
<script src="fdcernumverify.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script>
function verifycernum(cernum)
{
	verify(cernum);
}
window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	window.history.forward(0);
	document.form.casdat.focus();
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
function printcusnam(cusid)
{
	document.form.cusnam.value="";
	if(cusid)
	printname(cusid);
}
function printcusid(cusnam)
{
	document.form.cusid.value="";
	if(cusnam)
	printid(cusnam);
}
var xmlhttp=newobject();
var accnum;
var matyea;
var matdays;
function printaccnum(fixdepnameng)
{
	var select1=document.getElementById("typofoff");
	select1.options.length=0
	select1.options[select1.options.length] = new Option("");
	document.form.accnum.value="";
	document.form.interest.value="";
	document.form.matdat.value="";
	document.form.matday.value="";
			if(xmlhttp && fixdepnameng)
			{ 
				 xmlhttp.open("GET","fdaccnumfetch.php?fixdepnameng="+fixdepnameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText.split("||");
							accnum=data[0];
							document.form.accnum.value=data[0];
							document.form.interest.value=data[1];
							var data1=Number(data[2]);
							matyea=Number(data[2]);
							var casdat=document.form.casdat.value;
							var mydate=new Date(document.form.casdat.value);
							var year=mydate.getUTCFullYear();
								mydate.setUTCFullYear(year+data1);
							document.form.matdat.value=mydate.toISOString().split('T')[0];
					        var matdat=new Date(document.form.matdat.value);
							var casdat=new Date(document.form.casdat.value);
							var matday=Math.round((matdat-casdat)/(1000*60*60*24));
							var data2=Number(data[3]);
							matdays=data[3];
							 var res=matday+data2;
							document.form.matday.value=res;
							for(var i=4;i<=(data.length)-2;i=i+1)
							{
								select1.options[select1.options.length] = new Option(data[i],data[i]);
							}
						}
						else
						{
							alert("Account Number not exist");
							document.form.accnum.value="";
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
function printextraint(offnam)
{
	var typoffd=document.form.typoffd.value;
document.form.extint.value="";
	if(xmlhttp && typoffd && offnam && (!(offnam==0)))
			{ 
				 xmlhttp.open("GET","fdoffintfetch.php?offnam="+offnam+
				 "&typoffd="+typoffd,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							document.form.extint.value=xmlhttp.responseText;
						}
						else
						{
							//alert("No Such Offer");
							document.form.typofoff.value="";
							document.form.extint.value=0;
							document.form.typofoff.focus();
						}
					}
				}
				xmlhttp.send(null);
			}
			
}
function printamount()
{
	if(!document.form.depamt.value=="")
	{
		if(isNaN(form.depamt.value))
		{
			alert("Please provide Deposite Amount in Numbers only");
			document.form.depamt.value="";
			document.form.depamt.focus();
		}
		else
		{
			var matamt=Number(document.form.matamt.value);
			var proamt=Number(document.form.proamt.value);
			var depamt=Number(document.form.depamt.value);
			//document.form.proamt.value=document.form.depamt.value;
			//alert(document.form.calmet.value);
			if(document.form.calmet.value==1)
			{
				if(document.form.proamt.value=="")
				{
					document.form.proamt.value=document.form.depamt.value;
					//alert(document.form.proamt.value);
				}
				document.form.matamt.value=depamt*2;
			}
			else if(document.form.calmet.value==2)
			{
				document.form.proamt.value=document.form.depamt.value;
				printcal();
			}
		}
	}
			if(document.form.matdat.value)
			{
				var stadat=new Date(document.form.casdat.value);
							  var enddat=new Date(document.form.matdat.value);
							  var matday=Math.round((enddat-stadat)/(1000*60*60*24));
							  if(matday<0)
							  {
								  alert("Please Select Maturity Date Greater Than Cash Date");
								  document.form.matdat.value=document.form.casdat.value;
								  document.form.matamt.value=0;
								  document.form.matday.value=0;
							  }
							  else
							  document.form.matday.value=matday;
			}
}
function validate()
{
	if(document.form.typoffd.value=="")
	{
		alert("Provide Type of FD");
		document.form.typoffd.focus();
		return false;
	}
	else if(document.form.vounum.value=="")
	{
		alert("Provide Vourcher No");
		document.form.vounum.focus();
		return false;
	}
	else if(document.form.accnum.value=="")
	{
		alert("Provide Account No");
		document.form.accnum.focus();
		return false;
	}
	else if(document.form.cernum.value=="")
	{
		alert("Provide Certificate No");
		document.form.cernum.focus();
		return false;
	}
	else if(document.form.cusid.value==0)
	{
		alert("Provide Customer Id");
		document.form.cusid.focus();
		return false;
	}
	else if(document.form.cusnam.value==0)
	{
		alert("Provide Customer Name");
		document.form.cusnam.focus();
		return false;
	}
	else if(document.form.guanam.value=="")
	{
		alert("Provide Guardian Name");
		document.form.guanam.focus();
		return false;
	}
	else if(document.form.relwitgua.value=="")
	{
		alert("Provide Relation");
		document.form.relwitgua.focus();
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
		document.form.relwitcus.focus();
		return false;
	}
	else
	{
		return true;
	}
}
function addrow()
{	
	var cusid=document.form.cusid.value;
	var cusnam=document.form.cusnam.value;
	var guanam=document.form.guanam.value;
	var relwitgua=document.form.relwitgua.value;
	var nomnam=document.form.nomnam.value;
	var relwitcus=document.form.relwitcus.value;
	var fddep=document.form.typoffd.value;
var vounum=document.form.vounum.value;
var accnum=document.form.accnum.value;	
var cernum=document.form.cernum.value;
	
if(cusid!=0 && cusnam!=0 && guanam && relwitgua && nomnam && relwitcus && fddep && vounum && cernum && accnum)
{
	var cusid=document.form.cusid.value;
	if(cusid=="")
		cusid=0;
	var msg=confirm("Do You To Want To The List");
	if(msg)
	{
		var table=document.getElementById("table1");
		var rowcount=table.rows.length;
		var cnt=rowcount;
		var row=table.insertRow(rowcount);
		var cell1=row.insertCell(0);
		cell1.innerHTML=cnt;
		var cell2=row.insertCell(1);
		cell2.innerHTML=cusid;
		var cell3=row.insertCell(2);
		cell3.innerHTML=document.form.cusnam.value;
		var cell4=row.insertCell(3);
		cell4.innerHTML=document.form.guanam.value;
		var cell5=row.insertCell(4);
		cell5.innerHTML=document.form.relwitgua.value;
		var cell6=row.insertCell(5);
		cell6.innerHTML=document.form.nomnam.value;
		var cell7=row.insertCell(6); 
		cell7.innerHTML=document.form.relwitcus.value;
		cnt++;
		//Clearing The Fields in the form
		document.form.cusid.value=0;
		document.form.cusnam.value=0;
		document.form.guanam.value="";
		document.form.relwitgua.value="";
		document.form.nomnam.value="";
		document.form.relwitcus.value="";
		document.form.cusid.focus();
		document.form.cusid.readOnly=false;
		document.form.cusnam.readOnly=false;
	}
	else
		alert("You Have Cancled");
 }
}
var headnam;
var cusnam1;
function insert()
{
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var colcount=table.rows[0].cells.length;
	var xmlhttp=newobject();
	var array1=new Array(1);

if(rowcount>1)
{	
	if(document.form.depamt.value=="")
	{
		alert("Provide Deposit Amount");
		document.form.depamt.focus();
		return false;
	}
	else
	{
	var array=new Array(rowcount-1);
	for (var t=0;t<=rowcount-2;t++)
		array[t]=new Array(colcount-1);
	for (var i=1;i<=rowcount-1;i++)
	{
		for(var x=1;x<=colcount-1;x++)
		{
		    array[i-1][x-1]=table.rows[i].cells[x].innerHTML;
		}
	}  
//alert(array);
for (var t=0;t<1;t++)
		array1[t]=new Array(colcount-1);
	
	for (var i=1;i<2;i++)
	{
		for(var x=1;x<=colcount-1;x++)
		{
		    array1[i-1][x-1]=table.rows[i].cells[x].innerHTML;
		}
	} 
cusnam1=table.rows[1].cells[2].innerHTML; 	
//alert(array1);	
	if(xmlhttp)
		{
			 var arr=JSON.stringify(array);
			 var arr1=JSON.stringify(array1);
			
			var typoffd=document.form.typoffd.value;
			var accnum=document.form.accnum.value;
			var cernum=document.form.cernum.value;
			var casdat=document.form.casdat.value;
			var prodat=document.form.prodat.value;
			var cusid=document.form.cusid.value;
			var guanam=document.form.guanam.value;
			var relwitgua=document.form.relwitgua.value;
			var nomnam=document.form.nomnam.value;
			var relwitcus=document.form.relwitcus.value;
			var tra=document.form.tra.value;
			var typofoff=document.form.typofoff.value;
			var extint=document.form.extint.value;
			var depamt=document.form.depamt.value;
			var matdat=document.form.matdat.value;
			var interest=document.form.interest.value;
			var matamt=document.form.matamt.value;
			var chenum=document.form.chenum.value;
			var proamt=document.form.proamt.value;
			var deptyp=document.form.calmet.value;
			var vounum=document.form.vounum.value;
			var msg=confirm('Do You Want To Create?');
		if(msg)
		{
			xmlhttp.open("GET","joifdinsert.php?array="+arr+"&array1="+arr1+"&typoffd="+typoffd+"&accnum="+accnum+
			"&cernum="+cernum+"&casdat="+casdat+"&prodat="+prodat+"&cusid="+cusid+"&guanam="+guanam+
			"&relwitgua="+relwitgua+"&nomnam="+nomnam+"&relwitcus="+relwitcus+"&tra="+tra+"&typofoff="+typofoff+
			"&extint="+extint+"&depamt="+depamt+"&matdat="+matdat+"&interest="+interest+"&matamt="+matamt+"&chenum="+chenum
			+"&proamt="+proamt+"&deptyp="+deptyp+"&vounum="+vounum+"&cusnam="+cusnam1,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					//alert(xmlhttp.responseText)
					var data=xmlhttp.responseText.split("||");
					 if(data[0]==1)
						alert("This Certificate No is Already created.\n Try Again with Different Certificate No."); 
					 else if(data[0]=="Inserted")
					 { 
						if(data[1]==1)
							 alert('Transaction Is Passed to Passing Officer');
						 else
							alert("Joint Fd Created Successfully");
						//insertintovoucher();
						//Clearing the form
						document.getElementById("form").reset();
						//Clearing the Table Values
						var j=1;
						for (var i=1;i<=rowcount-1;i++)
						{
							table.deleteRow(j);
						}
						var chenum=document.getElementById('chenum');
						chenum.style.visibility='hidden';
						document.form.casdat.focus();
					 }					
					else 
					{
						alert("Error");	
						alert(xmlhttp.responseText)
					}
				}
			}  
		}
		else
		alert("You Have Cancled");
	
					
					
			xmlhttp.send(null); 
		}
	}		
}
}
function verifycernum(cernum)
{
	verify(cernum);
}
function printcal()
{
	var extint=Number(document.form.extint.value);
	var interest=Number(document.form.interest.value);
	var totint=extint+interest;
	var depamt=Number(document.form.depamt.value);
	//alert(depamt);
	var matdat=new Date(document.form.matdat.value);
	var matyea=matdat.getUTCFullYear();
	var casdat=new Date(document.form.casdat.value);
	var casmon=casdat.getUTCMonth();
	var casdate=casdat.getUTCDate();
	var casyea=casdat.getUTCFullYear();
	var stadat=new Date();
	if((casmon<2 && casdate<31) || ((casmon==2) && casdate<31))
	{
		stadat.setUTCDate(31);
		stadat.setUTCMonth(2);
		stadat.setUTCFullYear(casyea);
		if(matdat<stadat)
			stadat=matdat;
	}
	else if(casmon>=2)
	{
		stadat.setUTCDate(31);
		stadat.setUTCMonth(2);
		stadat.setUTCFullYear(casyea+1);
		if(matdat<stadat)
			stadat=matdat;
	}
		//alert(stadat);
		var days1=Math.round((stadat-casdat)/(1000*60*60*24));
		//alert("d1="+days1);
		var intamt1=(days1*depamt*totint)/36500;
		depamt=depamt+Number(intamt1);
		//alert("1="+depamt);
		if(casyea==matyea)
		{
			var days2=Math.round((matdat-stadat)/(1000*60*60*24));
				//alert("d2="+days2);
			var intamt2=(days2*depamt*totint)/36500;
			depamt=depamt+Number(intamt2);
			//alert("2="+depamt);
		}
		else 
		{
			var stayea=stadat.getUTCFullYear();
			while(matdat>=stadat)
			{
				stayea=stayea+1;
				var stadat1=new Date(stadat);
				stadat1.setUTCFullYear(stayea);
				if(matdat<stadat1)
				stadat1=matdat;	
				//alert("stadat="+stadat);
				//alert("stadat1="+stadat1);
				var days3=Math.round((stadat1-stadat)/(1000*60*60*24));
				//alert("d3="+days3);
				var intamt3=(days3*depamt*totint)/36500;
				depamt=depamt+Number(intamt3);
				//alert("3="+depamt);
				stadat.setUTCFullYear(stayea);
			}
			if(matdat>stadat1)
			{
				var days4=Math.round((matdat-stadat1)/(1000*60*60*24));
				//alert("d4="+days4);
				var intamt4=(days4*depamt*totint)/36500;
				depamt=depamt+Number(intamt4);
				//alert("4="+depamt);
			}
		}
		document.form.matamt.value=Math.round(depamt);
}
function checkaccno(accno)
{
	var typoffd=document.form.typoffd.value;
	if(isNaN(accno))
	{
		alert("Alphabates Are Not Allowed");
		if(accno && typoffd)
			document.form.accnum.value=accnum;
		else
		{
			document.form.accnum.value="";
			document.form.accnum.focus();
		}
	}
}
function verifyacc(anum)
{
	var typofdep=document.form.typoffd.value;
	
	if(xmlhttp)
			{ 
				 xmlhttp.open("GET","fdaccnumverify.php?anum="+anum+"&typofdep="+
				 typofdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						//alert(xmlhttp.responseText)
				       if(xmlhttp.responseText)
					   {
							var data=xmlhttp.responseText.split("||");
							if(data[2]==2 )
							{
								document.form.cusid.value=data[0];
								document.form.cusnam.value=data[1];
								document.form.cusid.readOnly=true;
								document.form.cusnam.readOnly=true;
							}
							else if(data[2]==1)
							{
								alert("It is Single Account");
							   document.form.accnum.value="";
							   document.form.accnum.focus();
							   document.form.cusid.value=0;
								document.form.cusnam.value=0;
								document.form.cusid.readOnly=false;
								document.form.cusnam.readOnly=false;
							}
					   }
					   else
					   {
						   document.form.cusid.value=0;
							document.form.cusnam.value=0;
							document.form.cusid.readOnly=false;
							document.form.cusnam.readOnly=false;
					   }
					}
				}
				xmlhttp.send(null);
			}
}
function checkproamo(proamo)
{
	if(isNaN(proamo) && proamo)
	{
		alert("Alphabates Are Not Allowed");
		document.form.proamt.value="";
		document.form.proamt.focus();
	}
	if(document.form.calmet.value==1)
	{
		//document.form.proamt.value=document.form.depamt.value;
		var depamt=document.form.depamt.value;
				document.form.matamt.value=depamt*2;
	}		
}
function checkintper(interest)
{
	var typofdep=document.form.typoffd.value;
	if(isNaN(interest) && interest)
	{
		alert("Alphabates Are Not Allowed");
		//alert(interest);
		if(typofdep)
		document.form.interest.value=inte;
		else 
		document.form.interest.value="";
		document.form.interest.focus();
	}
	else if(interest)
		printamount();
		
}
function checkdepamo()
{
	if(!document.form.depamt.value=="")
	{
		if(isNaN(form.depamt.value))
		{
		alert("Please provide Deposite Amount in Numbers only");
		document.form.depamt.value="";
		document.form.depamt.focus();
		}
	}
}
function printmatdat(matday)
{
	if(isNaN(matday))
	{
		alert("Alphabates Are Not Allowed");
		document.form.matday.value="";
		document.form.matday.focus();
	}
	else
	{
		var matdat=new Date(document.form.casdat.value);
		var dat=matdat.getUTCDate();
		matdat.setUTCDate(dat+Number(matday));
		document.form.matdat.value=matdat.toISOString().split('T')[0];
		printamount();
	}
}
</script>
<style>
.boxed{ border:1px solid black;
width:500px;
padding:25px;margin:25px}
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
					<font color="white" size="5">CREATE NEW JOINT FD</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">       
<form name="form" method="POST" id="form">
<table style="width:10%;align:left">

<tr >
<td><font color="red">*</font><font color="white">Cashbook Date</font><br>
<input type="date" name="casdat" value="<?php echo $_SESSION["logdate"];?>"  id="dat"
onchange="document.form.prodat.value=this.value" style="width:180px"></td>
<td>
<font color="red">*</font><font color="white">Voucher Number</font><br>
<input type="text" name="vounum" autocomplete="off" size="19">
</td>
<td><font color="red">*</font><font color="white">Type of FD</font><br>
<?php
$sql1="select fixdepnameng from masterfd order by fixdepnameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typoffd" required onfocusout="printaccnum(this.value)"  style="width:180px;height:28">';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td ><font color="red">*</font><font color="white">Account Number</font><br>
<input type="text" name="accnum" autocomplete="off" onkeyup="checkaccno(this.value)" onfocusout="verifyacc(this.value)"
size="15">
</td>
<td><font color="red">*</font><font color="white">Certificate Number</font><br>
<input type="text" name="cernum" autocomplete="off" onfocusout="verifycernum(this.value)"
size="15">
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="5" bgcolor="gray"><br>
</td>
</tr>

<tr bgcolor="gray">
<td colspan="2"><font color="red">*</font>Customer Id/Name &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
<font color="red">*</font>Guardian Name<br>
<?php
include 'cusid.php';
?>
<?php
include 'cusnam.php';
?>
<input type="text" name="guanam"  autocomplete="off" size="10">
</td>
<td ><font color="red">*</font>Rel With Guardian<br>
<input type="text" name="relwitgua" autocomplete="off" size="15"></td>
<td><font color="red">*</font>Nominee Name<br>
<input type="text" name="nomnam"  autocomplete="off" size="15"></td>
<td colspan="2" ><font color="red">*</font>Rel With Customer<br>
<input type="text" name="relwitcus" autocomplete="off" size="15" onfocusout="addrow()"></td>
</tr>
<!---<td><br><input class="btn btn-info" type="button" value="Add" onclick="addrow()">
</td>-->

<tr bgcolor="gray"><td colspan="5">&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td colspan="5">
<table border="2" class="blanktable" id="table1" style="width:100%">
<tr bgcolor="#C0C0C0">
<td style="width:5%"><b>Sl.No</td>
<td style="width:10%"><b>Cus Id</td>
<td><b>Cus Name</td>
<td><b>Gur Name</td>
<td><b>Rel With Gur</td>
<td><b>Nom Name</td>
<td><b>Rel With Cus</td>
</tr>
</table><br>
</tr>

<tr>
<td colspan="5" bgcolor="gray"><br>
</td>
</tr>

<tr>
<td colspan="5"><br>
</td>
</tr>

<tr>
<td><fieldset style="width:100%"><legend align="center">Transaction By</legend>
<input type="radio" name="tra" value="1" checked onclick="hidebox()"> Cash &nbsp;
<input type="radio" name="tra" value="2" onclick="printbox()" > Contra <br>
<input type="text" name="chenum" id="chenum" size="10" placeholder="Cheque.No" autocomplete="off"/>
</fieldset></td>
<td><fieldset style="width:100%"><legend align="center">Calculation Method</legend>
<input type="radio" name="calmet" value="1"  checked onclick="printamount()" > Double 
<input type="radio" name="calmet" value="2" onclick="printamount()" > Calculation <br>
</fieldset></td>
<td><font color="red">*</font><font color="white">Type of Offers</font><br>
<select  name="typofoff" id="typofoff" onchange="printextraint(this.value)" style="height:28;width:180">
<option></option></select>
</td>
<td><font color="red">*</font><font color="white">Extra Interest%</font><br>
<input type="text" name="extint" autocomplete="off" size="15" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}"></td>
<td><font color="red">*</font><font color="white">Interest%</font><br>
<input type="text" name="interest" autocomplete="off" onkeyup="checkintper(this.value)" size="15" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?>  ></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td ><font color="red">*</font><font color="white">Deposit Amount</font><br>
<input type="text" name="depamt" onfocusout="printamount()" size="15"  onkeyup="checkdepamo(this.value)" autocomplete="off"></td>
<td><font color="red">*</font><font color="white">Provision Amount</font><br>
<input type="text" name="proamt" autocomplete="off" size="19" onkeyup="checkproamo(this.value)" required 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}"></td>
<td><font color="red">*</font><font color="white">Maturity Amount</font><br>
<input type="text" name="matamt" autocomplete="off" size="15" readonly></td>
<td><font color="red">*</font><font color="white">Maturity Date</font><br>
<input type="date" name="matdat" required  onchange="printamount()" style="width:180px" 
<?php if($_SESSION['allvouedi']==0) echo "readonly"; ?>></td>
<td ><font color="red">*</font><font color="white">Maturity Days</font><br>
<input type="text" name="matday" autocomplete="off" onkeyup="printmatdat(this.value)" required size="15"
<?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> />
<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>"/></td>
</tr>

<tr>
<td><font color="red">*</font><font color="white">Provision Date</font> <br>
<input type="date" name="prodat" value="<?php echo $_SESSION["logdate"];?>" style="width:180px" required onfocusout="
	var mydate=new Date(this.value);
	var year=mydate.getUTCFullYear();
	mydate.setUTCFullYear(year+matyea);
	var date=mydate.getUTCDate();
	mydate.setUTCDate(date+Number(matdays));
	document.form.matdat.value=mydate.toISOString().split('T')[0];
	var matdat=new Date(document.form.matdat.value);
	var prodat=new Date(this.value);
	var matday=Math.round((matdat-prodat)/(1000*60*60*24));
	document.form.matday.value=matday;"></td>
<td colspan="4">
<center><br>
<button  type="button" id="save" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" onclick="insert()">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick=" document.getElementById('form').reset();
	var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	document.form.casdat.focus();
	var table=document.getElementById('table1');
	var rowcount=table.rows.length;
	var j=1;
					for (var i=1;i<=rowcount-1;i++)
					{
						table.deleteRow(j);
					}
					var select2=document.getElementById('typofoff');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
	"/><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center><br></td>
</tr>

</table>
</form>
</center>
</div>
</div>
</div>
</body>
</html>