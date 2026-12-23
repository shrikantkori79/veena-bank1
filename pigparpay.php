<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if((!empty($_POST["typofpig"])) && ($_POST["sta"]==1))
	{
		$sql11="select heanameng,heanamkan from masterhead where idno='2'";
		$result11=mysqli_query($con,$sql11);
		$res11=mysqli_fetch_array($result11);

		$chenum=0;
		if($_POST['chenum'])
			$chenum=$_POST['chenum'];
	 
	$credit=0;
	
	$nar=0;
	if($_POST["nar"])
	$nar=$_POST["nar"];
////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{
	$sql="insert into temp_pigmyaccountposting(agenum,accnum,typofpig,credit,vounum,traby,creusenam,tradat,
		debit,bracod,chenum,cusnam)
		values('".$_POST['agenum']."','".$_POST['accnum']."','".$_POST['typofpig']."','".$credit."','".$_POST['vounum']."',
		'".$_POST['traby']."','".$_SESSION["username"]."','".$_POST['tradat']."','".$_POST['witamo']."',
		'".$_SESSION["branchcode"]."','".$chenum."','".$_POST['cusnam']."')";
	$result=mysqli_query($con,$sql);
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idnum) from temp_pigmyaccountposting where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////
	if($result)
		echo "<script>alert('Transaction Is Passed to Passing Officer')</script>";
}
else
{
	$passta=3;
			$sql="insert into pigmyaccountposting(agenum,accnum,typofpig,credit,vounum,traby,creusenam,tradat,
			debit,bracod,chenum,nar)
			values('".$_POST['agenum']."','".$_POST['accnum']."','".$_POST['typofpig']."','".$credit."','".$_POST['vounum']."',
			'".$_POST['traby']."','".$_SESSION["username"]."','".$_POST['tradat']."','".$_POST['witamo']."',
			'".$_SESSION["branchcode"]."','".$chenum."','".$nar."')";
			$result=mysqli_query($con,$sql);
			if($result)
			echo"<script>alert('Saved Successfully')</script>";
}
if($result)
{
	//echo"<script>alert('Created Successfully')</script>";
	//echo "<script> window.location.href='pigagepos.php';</script>";
	
	///////////Inserting into Casher Table//////////////////////////////////
	$amo=$_POST['witamo'];
	if($_POST['traby']==1)	//Cash
	{
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_POST['tradat']."',2,'".$_POST['typofpig']."','".$_POST['agenum']."','".$_POST['accnum']."',0,2,
		0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
		,'".$ide."','".$passta."',3)";
		$result1=mysqli_query($con,$sql1);
	}
	else	///////////Inserting into Contra Table//////////////////////////////////
	{
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`sbtyp`, `sbaccnum`,`traby`,`chenum`,`voutyp`) VALUES
			('".$_POST['tradat']."',2,'".$_POST['typofpig']."','".$_POST['agenum']."','".$_POST['accnum']."',0,2,0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."','".$ide."','".$passta."',0,0,'".$_POST['traby']."','".$chenum."',3)";
			$result1=mysqli_query($con,$sql1);
	}
	///////////////////////////////////////////////////////////////////////////////////////////
}
else
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
   }
 }
?>
<html>
<head>
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src='header.js'></script>
<script src='place.txt'></script>
<script src="pigfetchaccnum.js"></script>
<script>
  document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
	var table=document.getElementById("table");
 table.style.visibility="hidden";
	window.history.forward(0);
document.form.tradat.focus();
////Date lock Check
	if(sessionStorage.getItem("datelockstatus")==1)
		document.getElementById("dat").readOnly=true;
	else if(sessionStorage.getItem("datelockstatus")==0)
		document.getElementById("dat").readOnly=false;	
	
   };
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
var data;
var select2;
var select1;
function printagenumnam()
{
	var xmlhttp=newobject();
	var typofpig=document.form.typofpig.value;
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.balamo.value="";
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	var select3= document.getElementById("accnum");
	select3.options.length=0;
	select3.options[select3.options.length] = new Option("");
				
	select1= document.getElementById("agenum");
	select1.options.length=0;
	select1.options[select1.options.length] = new Option("");
						
	select2=document.getElementById("agenameng");
	select2.options.length=0;
	select2.options[select2.options.length] = new Option("");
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
function printagenum()
{
	var agenameng=document.form.agenameng.value;
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	document.form.balamo.value="";
	document.form.agenum.value="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	var select33= document.getElementById("accnum");
	select33.options.length=0;
	select33.options[select33.options.length] = new Option("");
	var typofpig=document.form.typofpig.value;
	if(xmlhttp && agenameng && typofpig)
	{ 
		xmlhttp.open("GET","pigagenumfetch.php?agenameng="+agenameng+"&typofpig="+typofpig,true);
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
					//alert("No Such Agent Exist");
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
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	document.form.balamo.value="";
	document.form.agenameng.value=""; 
		document.form.cusnam.value="";
		document.form.cusid.value="";
	var select33= document.getElementById("accnum");
						select33.options.length=0;
						select33.options[select33.options.length] = new Option("");
			if(xmlhttp && typofpig && agenum)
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
						 //alert("No Such Agent Number exist");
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
function printaccnumnam()
{
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.accnum.value="";
	var agenum=document.form.agenum.value;
	document.form.balamo.value="";
	var typofpig=document.form.typofpig.value;
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","pigcloaccnumnamfetch.php?agenum="+agenum+"&typofpig="+typofpig,true);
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
							for(var i=0;i<=(data1.length)-2;i=i+2)
							{
								select3.options[select3.options.length] = new Option(data1[i+1],data1[i+1]);
								caloldbal();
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
	document.form.balamo.value="";
	document.getElementById("sig").src="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.blosta.value="";

			if(xmlhttp && typofpig && agenum && accnum)
			{ 
				 xmlhttp.open("GET","pigaccnamfetch.php?accnum="+accnum+
				 "&agenum="+agenum+"&typofpig="+typofpig,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.cusnam.value=data[0];
							document.form.cusid.value=data[3];
							document.form.blosta.value=data[1];
						checkblock();
							/* document.getElementById("pho").src=data[1];
							document.getElementById("sig").src=data[2]; */
							caloldbal();
					   }
					else
					{
						//alert("No Such Account Number exist");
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
var data;
function caloldbal()
{
 var agenum=document.form.agenum.value;
	var accnum=Number(document.form.accnum.value);
	var typofpig=document.form.typofpig.value;
		if(xmlhttp && accnum && typofpig && agenum)
			{ 
				 xmlhttp.open("GET","pigoldbalfetch.php?accnum="+accnum+
				 "&typofpig="+typofpig+"&agenum="+agenum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							//alert(xmlhttp.responseText);
							document.form.balamo.value=xmlhttp.responseText;
							document.form.witamo.value="";
							//calculation();	
						}
						else if(xmlhttp.responseText=="")
						{
							//alert("No Transaction");
							document.form.balamo.value=0;							
						} 
					}
				}
				xmlhttp.send(null);
		}
}
function checkno(witamo)
{
	if(isNaN(witamo))
	{
		alert("Alphabaters Are Not Allowed");
		document.form.witamo.value="";
		document.form.witamo.focus();
	}
	else if(document.form.balamo.value && Number(document.form.balamo.value==0))
	{
		alert("Can not debit with Zero balance");
		document.form.witamo.value="";
	}
	else if(Number(witamo)>Number(document.form.balamo.value))
	{
		alert("Withdrawal Amount Should Not Be Greater Than Balance");
		document.form.witamo.value="";
		document.form.witamo.focus();
	}
	else
	{
		var res=Number(document.form.balamo.value)-Number(document.form.witamo.value);
		Number(document.form.balamo.value)=res;
	}
}
function passbook()
{
	var agenum=document.form.agenum.value;
	var accnum=document.form.accnum.value;
	var typofpig=document.form.typofpig.value;
	var tradat=document.form.tradat.value;
	if(xmlhttp && typofpig && tradat && agenum && accnum)
	{ 
		var mywin1=window.open("");
		xmlhttp.open("GET","pigpassbookfetch.php?typofpig="+typofpig+
				 "&tradat="+tradat+"&agenum="+agenum+"&accnum="+accnum,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data1=xmlhttp.responseText;
				
				if(data1=="no data")
				{
					mywin1.close();
					alert("No Transactions");
				}
	else
	{
		var data=JSON.parse(data1);
			//Inserting a Title	
		var table1=document.getElementById("table");
		var rowcount1=table1.rows.length;
		var row=table1.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		tit1.innerHTML="<b>Sl.No";
		var tit1=row.insertCell(1);
		tit1.innerHTML="<b>Tra Date";
		var tit1=row.insertCell(2);
		tit1.innerHTML="<b>Voucher No";
		var tit2=row.insertCell(3);
		tit2.innerHTML="<b>Credit";
		var tit1=row.insertCell(4);
		tit1.innerHTML="<b>Debit";
		var tit2=row.insertCell(5);
		tit2.innerHTML="<b>Balance";
		var tit2=row.insertCell(6);
		tit2.innerHTML="<b>Create User Name";
		
var cnt1=1;	
var bal=0;	
 for(var a=0;a<data.length;a++)
{
	
		var table1=document.getElementById("table");
		var rowcount1=table1.rows.length;
		var row=table1.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		tit1.innerHTML=cnt1;
		var tit1=row.insertCell(1);
		var casdat=new Date(data[a][0]);
								var staday=casdat.getUTCDate();
									var stamon=casdat.getUTCMonth()+1;
									var stayea=casdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var dat2=staday+"/"+stamon+"/"+stayea;
		tit1.innerHTML=dat2;
		var tit1=row.insertCell(2);
		tit1.innerHTML=data[a][1];
		var tit2=row.insertCell(3);tit2.style.textAlign="right";
		tit2.innerHTML=Number(data[a][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
		var cre=Number(data[a][2]);
		var tit1=row.insertCell(4);tit1.style.textAlign="right";
		tit1.innerHTML=Number(data[a][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
		var deb=Number(data[a][3]);
		var tit2=row.insertCell(5);tit2.style.textAlign="right";
		bal=bal+(cre-deb);
		tit2.innerHTML=bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
		var tit2=row.insertCell(6);
		tit2.innerHTML=data[a][4];
		cnt1++;
}

//////////////Printing///////////////////////////
	
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin1.document.write(text); //Header File
	mywin1.document.write('<hr>');
	mywin1.document.write('<center><font size="4"><b>Pigmy Passbook</font></center><br>');
	mywin1.document.write('<center><font size="4"><b>Branch Name: '+document.form.branam.value+'</font></center>');
	mywin1.document.write('<hr>');
	mywin1.document.write('<p style="margin-left:80px;"><b>Account No:</b>'+document.form.accnum.value+'<br>');
	mywin1.document.write('<b>Accounter Name:</b>'+document.form.cusnam.value+'<br>');
	mywin1.document.write('<b>Pigmy Type:</b>'+typofpig+'<br>');
	mywin1.document.write('<p style="margin-left:80px;">'+table.outerHTML+'</p');

	var table=document.getElementById("table");
	table.style.visibility="hidden";
	
	/* mywin1.print();
	mywin1.close(); */ 

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	}
			}	
		}
		xmlhttp.send(null);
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
function message()
{
	if(document.form.accnum.value=="")
		alert("Enter a Account Number");
	else	
	{
		var msg=confirm('Do You Want To Save?');
		if(msg)
			document.form.sta.value=1;
		else
		{
			alert("You Have Cancled");
			document.form.sta.value=2;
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
					<font color="white" size="5">PIGMY PART PAYMENT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">      
<form name="form" method="POST" action="<?php $_PHP_SELF?>" id="form"
onsubmit="return message();">
 <input type="hidden" name="blosta" />
<table style="width:60%;align:left">

<tr>
<td><font color="red">*</font><font color="white">Transaction Date</font><br>
<input type="date" name="tradat" value="<?php echo $_SESSION["logdate"];?>" id="dat" style="width:180px"></td>
<td><font color="red">*</font><font color="white">Voucher Number</font><br>
<input type="text" name="vounum" autocomplete="off" size=15 required>
<input type="hidden" name="sta" />
</td>
<td >
<font color="red">*</font><font color="white">Pigmy Deposit Type</font><br>
<?php
$sql1="select pigdepeng from masterpigmy order by pigdepeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofpig" required onfocusout="printagenumnam()" style="width:200;height:28" >';
	echo'<option></option>';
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
<td><font color="red">*</font><font color="white">Agent Number</font><br>
<select name="agenum" id="agenum" required onchange="printagenam()" style="height:28;width:180"/>
<option></option></select>
</td>
<td>
<font color="red">*</font><font color="white">Agent Name</font><br>
<select name="agenameng" id="agenameng" required onchange="printagenum()" style="height:28;width:180"/>
<option></option></select>
</td>
<td rowspan="9" style="vertical-align:top">
<fieldset style="width:200px;margin:5px">
<legend align="center" style="font-size:15px;font-weight:bold">
<button type="button" class="btn btn-info  btn-lg" onclick="showphoto()" style="font-weight:bold;font-size:15px;">Show Images</button>
</legend>
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Photo<br>
<img src="" id="pho" style="width:150px; height:80px; float:left;margin-left:10px"><br><br><br><br>
&nbsp; &nbsp; &nbsp; &nbsp;  Signature<br>
<img src="" id="sig" style="width:150px; height:80px; float:left;margin-left:10px">
</fieldset> 
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2">
<font color="red">*</font><font color="white">Accounter Name / Customer ID</font><br>
<?php
include 'cusnam1.php';
?>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Account Number</font><br>
<select name="accnum" id="accnum" required onfocusout="printaccnam(this.value)" style="height:28;width:180"/>
<option></option></select>
</td>
<td><font color="red">*</font><font color="white">Balance Amount</font><br>
<input type="text" name="balamo" autocomplete="off" readonly size="15"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset style="width:95%">
<legend  style="font-size:15px" align="center">Tran By</legend>
<input type="radio" name="traby" value="1" checked onclick="hidebox()" > Cash &nbsp;
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra 
 </fieldset>
 </td>
 <td>
 <font color="red">*</font><font color="white">Withdrawal Amount</font><br>
<input type="text" name="witamo" autocomplete="off" size="15" onkeyup="checkno(this.value)" required>
<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>"/><br>
 <font color="black" id="chenum"><font color="white">Check No</font>
 <br><input type="text" name="chenum" size="15"  autocomplete="off"/></td>
</tr>

<tr>
<td colspan=2>
<font color="white">Narration</font><br>
<textarea name="nar" rows="1" cols="15" autocomplete="off"/></textarea>
</td>
</tr>

<tr>
<td colspan="3">
<center><div id="statement"><font color="red">Customer Is Blocked</font></div></center><br>
<center><button class="btn btn-info btn-lg" style="font-size:20px;width:110px;height:55px" type="submit"
id="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:55px" 
onclick=" document.getElementById('form').reset();
var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	document.form.tradat.focus();
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
		var select2= document.getElementById('accnum');
						select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
		var save=document.getElementById('save');
		save.style.visibility = 'visible';
						var select2=document.getElementById('agenum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							
	var select2=document.getElementById('agenameng');
			select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
 "><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:18px;width:210px;height:60px" onclick="passbook()">
<span class="glyphicon glyphicon-print"><b> SHOW/PRINT<br> PASSBOOK</span></button>&nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:100px;height:55px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center>
<br>
<table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table">
</table>
</td>
</tr>

</table>
</form></center>
</div>
</div>
</div>
</body>
</html>