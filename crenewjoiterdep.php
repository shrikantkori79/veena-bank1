<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
?>
<html>
<head>
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="name&idfetch.js"></script>
<script src="termofferandacc.js"></script>
<script src="termextrainterestfetch.js"></script>
<script src="termmatdatandamount.js"></script>
<script src="termcernumverify.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script>
var xmlhttp=newobject();
window.onload=function(e){
	window.history.forward(0);
	var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	document.form.casdat.focus();
	document.form.matday.value='';
	var stadat=new Date(document.form.casdat.value);
	var enddat=new Date(document.form.matdat.value);
	var matday=Math.round((enddat-stadat)/(1000*60*60*24));
	document.form.matday.value=matday;
	////Date lock Check
	if(sessionStorage.getItem("datelockstatus")==1)
		document.getElementById("casdat").readOnly=true;
	else if(sessionStorage.getItem("datelockstatus")==0)
		document.getElementById("casdat").readOnly=false;
};

document.onkeydown=function(e){
	if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
};

function printaccnumandoff(termdeptyp){
	printAO(termdeptyp);
}
function checkcusid(cusid)
{
	if(isNaN(cusid))
	{
		alert("Alphabates Are Not Allowed");
		document.form.cusid.value="";
		document.form.cusnam.value="";
		document.form.cusid.focus();
	}
}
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
	extrainterest(offnam);			
}
function printmatday()
{
	printmatamoandday();
}
function verifycernum(cernum)
{
	verify(cernum);
}
function addrow()
{	
	var cusid=document.form.cusid.value;
	var cusnam=document.form.cusnam.value;
	var guanam=document.form.guanam.value;
	var relwitgua=document.form.relwitgua.value;
	var nomnam=document.form.nomnam.value;
	var relwitcus=document.form.relwitcus.value;
	var terdep=document.form.typofterdep.value;
var vounum=document.form.vounum.value;
var accnum=document.form.accnum.value;	
var cernum=document.form.cernum.value;
	
if(cusid && cusnam && guanam && relwitgua && nomnam && relwitcus && terdep && vounum && cernum && accnum)
{ 
	var msg=confirm("Do You Want To Add To The List?");
	if(msg)
	{
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt=rowcount;
	var row=table.insertRow(rowcount);
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt;
	var cell2=row.insertCell(1);
	cell2.innerHTML=document.form.cusid.value;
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
	document.form.cusid.value="";
	document.form.cusnam.value="";
	document.form.guanam.value="";
	document.form.relwitgua.value="";
	document.form.nomnam.value="";
	document.form.relwitcus.value="";
	document.form.cusid.focus();
	document.form.cusid.readOnly=false;
	document.form.cusnam.readOnly=false;
	}
	else
		alert("You Have cancled");
 }
}
var headnam;
var cusnam1;
function insert()
{
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var colcount=table.rows[0].cells.length;
	var xmlhttp=newobject();
	var array=new Array(rowcount-1);
	var array1=new Array(1);
	
	for (var t=0;t<=rowcount-2;t++)
		array[t]=new Array(colcount-1);
	
	for (var i=1;i<=rowcount-1;i++)
	{
		for(var x=1;x<=colcount-1;x++)
		{
		    array[i-1][x-1]=table.rows[i].cells[x].innerHTML;
			//alert(array[i-1][x-1])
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
		}
	}  
	cusnam1=table.rows[1].cells[2].innerHTML;
	//alert(array1);
	if(xmlhttp)
		{
			 var arr=JSON.stringify(array);
			 var arr1=JSON.stringify(array1);
			var casdat=document.form.casdat.value; //1
			var intappdat=document.form.intappdat.value; //2
			var typofterdep=document.form.typofterdep.value; //3
			var accnum=document.form.accnum.value; //4
			var cernum=document.form.cernum.value; //5
			var traby=document.form.traby.value; //6
			var depamo=document.form.depamo.value; //7
			var matdat=document.form.matdat.value; //8
			var matday=document.form.matday.value; //9
			var intper=document.form.intper.value; //10
			var matamo=document.form.matamo.value; //11
			var vounum=document.form.vounum.value; //12
			var typofoff=0; //12
			var extint=0; //13
			var chenum;
			if(document.form.typofoff.value && document.form.extint.value )
			{
				typofoff=document.form.typofoff.value;
				extint=document.form.extint.value;
			}
			 if(document.form.chenum.value)
				chenum=document.form.chenum.value;
			else
				chenum=0; 
			//alert(chenum);
		if(document.form.matamo.value)
		{
			var msg=confirm('Do You Want To Create?');
		if(msg)
		{
			 xmlhttp.open("GET","joiterinsert.php?array="+arr+"&array1="+arr1+"&casdat="+
			casdat+"&intappdat="+intappdat+"&typofterdep="+typofterdep+"&accnum="+
			accnum+"&cernum="+cernum+"&traby="+traby+"&depamo="+depamo+"&matdat="+
			matdat+"&matday="+matday+"&intper="+intper+"&matamo="+matamo+"&typofoff="+
			typofoff+"&extint="+extint+"&chenum="+chenum+"&vounum="+vounum+"&cusnam="+cusnam1,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					 var data=xmlhttp.responseText.split("||");
					  if(data[0]==1)
					 {
						alert("This Certificate No is Already created.\nTry Again with Different Certificate No."); 
					 }
					 else if(data[0]=="Inserted")
					 { 
						if(data[1]==1)
							 alert('Transaction Is Passed to Passing Officer');
						 else
							alert("Joint Fd Created Successfully");
						
								//insertintovoucher();
				
						/////////////////////////////Clearing a Form//////////////////////////////
						var table1=document.getElementById("table");
						var rowcount1=table1.rows.length;
						//Clearing the Table Values
						var j=1;
						for (var i=1;i<=rowcount1-1;i++)
						{
							table1.deleteRow(j);
						}
						//Resetting document
						document.getElementById("form").reset();
						var chenum=document.getElementById("chenum");
						chenum.style.visibility="hidden";
						document.form.matday.value='';
						var stadat=new Date(document.form.casdat.value);
						var enddat=new Date(document.form.matdat.value);
						var matday=Math.round((enddat-stadat)/(1000*60*60*24));
						document.form.matday.value=matday;
						document.form.casdat.focus();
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
	
			xmlhttp.send(null);  
		} 	
}
}
function checkaccno(accno)
{
	var typofterdep=document.form.typofterdep.value;
	if(isNaN(accno))
	{
		alert("Alphabates Are Not Allowed");
		if(accno && typofterdep)
			document.form.accnum.value=accnum;
		else
		{
			document.form.accnum.value="";
			document.form.accnum.focus();
		}
	}
}
function printmatdat(matday)
{
	if(isNaN(matday))
	{
		alert("Alphabates Are Not Allowed");
		document.form.matday.value="";
		document.form.matdat.value=document.form.intappdat.value;
		document.form.matday.focus();
	}
	else
	{
		var matdat=new Date(document.form.intappdat.value);
		var dat=matdat.getUTCDate();
		matdat.setUTCDate(dat+Number(matday));
		document.form.matdat.value=matdat.toISOString().split('T')[0];
		//Calculating Maturity Amount
		if(matday)
		printmatamoandday();
	}
}
function checknumber(intper)
{
	var typofterdep=document.form.typofterdep.value;
	if(isNaN(intper))
	{
		alert("Enter in numbers only");
		if(intval && typofterdep)
		document.form.intper.value=intval;
		else
		{
			document.form.intper.value="";
			document.form.intper.focus();
		}
		//printmatday();
	}
	else 
	{
		//Calculating Maturity Amount
		calculatematamo();
	}
}
function verifyacc(anum)
{
	var typofdep=document.form.typofterdep.value;
	
	if(xmlhttp)
			{ 
				 xmlhttp.open("GET","termaccnumverify.php?anum="+anum+"&typofdep="+
				 typofdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						//alert(xmlhttp.responseText)
				       if(xmlhttp.responseText)
					   {
						  
							var data=xmlhttp.responseText.split("||");
							 //alert(data[2]);
							if(data[2]==1 && data[3]==2)
							{
								document.form.cusid.value=data[0];
								document.form.cusnam.value=data[1];
								document.form.cusid.readOnly=true;
								document.form.cusnam.readOnly=true;
							}
							else if(data[3]==1 && data[2]==1)
							{
								alert("It is Single Account");
							   document.form.accnum.value="";
							   document.form.accnum.focus();
							   document.form.cusid.value=0;
								document.form.cusnam.value=0;
								document.form.cusid.readOnly=false;
								document.form.cusnam.readOnly=false;
							}
						   else if(data[2]==2 && data[3]==2)
						   {
							   alert("It is MIS Account");
							   document.form.accnum.value="";
							   document.form.accnum.focus();
							   document.form.cusid.value=0;
								document.form.cusnam.value=0;
								document.form.cusid.readOnly=false;
								document.form.cusnam.readOnly=false;
						   }
						   else if(data[0]=="new account")
						   {
							   document.form.cusid.value=0;
								document.form.cusnam.value=0;
								document.form.cusid.readOnly=false;
								document.form.cusnam.readOnly=false;
						   }
							   
					   }
					}
				}
				xmlhttp.send(null);
			}
}
function checkdepamo(depamo)
{
	var depamo=document.form.depamo.value;
   if(isNaN(depamo))
	{
		alert("Please Enter Amount in Numbers only");
		document.form.depamo.value="";
		document.form.depamo.focus();
	}
	else
		//Calculating Maturity Amount
		calculatematamo();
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
					<font color="white" size="4">CREATE NEW JOINT TERM DEPOSIT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">        

<form name="form" id="form" action="<?php $_PHP_SELF ?>" method="POST"> 
<table style="width:75%;align:left">

<tr>
<td><font color="red">*</font><font color="white">Cashbook Date </font><br>
<input type="date" name="casdat" value="<?php echo $_SESSION['logdate'];?>" required onfocusout="document.form.intappdat.value=this.value"
style="width:180px" id="casdat" />
</td>
<td><font color="red">*</font><font color="white">Interest App Date</font><br>
<input type="date" name="intappdat" value="<?php echo $_SESSION['logdate'];?>" required
 style="width:180px"/></td>
<td >
<font color="red">*</font><font color="white">Voucher No</font><br>
<input type="text" name="vounum" required autocomplete="off" size="15px"/>
</td>
<td ><font color="red">*</font><font color="white">Type of TD</font><br>
<?php
$sql1="select terdepnameng from mastertermdeposite order by terdepnameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofterdep" onfocusout="printaccnumandoff(this.value)" required style="width:200px;height:28" >';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Account Number</font><br>
<input type="text" name="accnum" required onkeyup="checkaccno(this.value)" size="15px" autocomplete="off"
 onfocusout="verifyacc(this.value)"/></td>
<td colspan="3"><font color="red">*</font><font color="white">Certificate Number</font><br>
<input type="text" name="cernum" onfocusout="verifycernum(this.value)" required size="15px" /></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td colspan="4"><font color="red">*</font>Customer Id/Name<br>
<?php
include 'cusid.php';
?>
<?php
include 'cusnam.php';
?>
</td>
</tr>

<tr bgcolor="gray"><td colspan="4">&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td><font color="red">*</font>Guardian Name<br>
<input type="text" name="guanam"  size="15px"/></td>
<td ><font color="red">*</font>Rel With Guardian<br>
<input type="text" name="relwitgua" size="15px" /></td>

<td><font color="red">*</font>Nominee Name<br>
<input type="text" name="nomnam"  size="15px"/></td>
<td ><font color="red">*</font>Rel with Customer<br>
<input type="text" name="relwitcus" size="15px" onfocusout="addrow()"/></td>
<!---<td colspan="2"><br><center><input type="button" class="btn btn-info" onclick="addrow()" value="Add" /></center></td>-->
</tr>

<tr bgcolor="gray"><td colspan="4">&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td colspan="4"><table border="2" id="table" class="blanktable" style="width:100%">
<tr bgcolor="#C0C0C0">
<td style="width:10%" ><b>Sl.No</td>
<td style="width:10%"><b>Cus Id</td>
<td><b>Cus Name</td>
<td><b>Gur Name</td>
<td><b>Rel With Gur</td>
<td><b>Nom Name</td>
<td><b>Rel With Cus</td>
</tr>
</table><br>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset style="width:100%"><legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked onclick="hidebox()"/> Cash 
<input type="radio" name="traby" value="2" onclick="printbox()" /> Contra<br>
<input type="text" name="chenum" id="chenum" size="10" placeholder="Cheque.No"/>
</td>
<td><font color="red">*</font><font color="white">Offer Name</font><br>
<select  name="typofoff" id="typofoff" onchange="printextraint(this.value)" style="height:28;width:180">
<option></option></select>
</td>
<td ><font color="red">*</font><font color="white">Extra Interest%</font><br> 
<input type="text" name="extint"  value="0" size="15px"  <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}"/></td>
<td><font color="red">*</font><font color="white">Deposit Amount</font><br>
<input type="text" name="depamo" onkeyup="checkdepamo(this.value)" required size="15px"  /></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Maturity Date</font><br>
<input type="date" name="matdat" value="<?php $t=strtotime('+1 Years');
echo date("Y-m-d",$t);?>" onfocusout="var stadat=new Date(document.form.intappdat.value);
	var enddat=new Date(document.form.matdat.value);
	if(enddat<stadat)
	{
		alert('Maturity Date Must be Greater Than Interest Applicable Date');
		 this.value=document.form.intappdat.value;
		//document.form.matday.value=0;
		//document.form.intper.value=0;
	}
	printmatamoandday();
	" required 
/></td>
<td><font color="red">*</font><font color="white">Maturity Days</font><br>
<input type="text" name="matday"  value="" onkeyup="printmatdat(this.value)" size="15px"/></td>
<td><font color="red">*</font><font color="white">Interest%</font><br>
<input type="text" name="intper" value="0" onkeyup="checknumber(this.value)" size="15px" required 
<?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> /></td>
<td ><font color="red">*</font><font color="white">Maturity Amount</font><br>
<input type="text" name="matamo" readonly size="15px" />
<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>"/>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4"><center>
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" onclick="insert()" />
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick=" document.getElementById('form').reset();
document.form.matday.value='';
	var stadat=new Date(document.form.casdat.value);
	var enddat=new Date(document.form.matdat.value);
	var matday=Math.round((enddat-stadat)/(1000*60*60*24));
	document.form.matday.value=matday;
	document.form.casdat.focus();
	var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var select2=document.getElementById('typofoff');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
	"/><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center><br></td>
</tr>

</table>
</form>
</div>
</div>
</div>	
</center>
</body>
</html>