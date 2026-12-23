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
$credit=0; 
$chenum=0;
$debcre=0;
$trato=0;
$traaccnum=0;
$nar=0;
if($_POST['nar'])
	$nar=$_POST['nar'];
if($_POST['chenum'])
	$chenum=$_POST['chenum'];

if($_POST["traby"]==3)
{	
	$chenum1=0;
	if($_POST['trato'])
	$trato=$_POST['trato'];
	if($_POST['traaccnum'])
	$traaccnum=$_POST['traaccnum'];
////////////////////////////////////Passing Officer///////////////////////////////////////
	if($_SESSION["allpasoffper"]==1)
	{
		/* $sql="insert into temp_sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debcre."','".$_POST['comamo']."',
		'".$_POST['traby']."','".$nar."','".$_POST['comdat']."','".$_POST['vounum']."','".$chenum1."',
		'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
		$result=mysqli_query($con,$sql); */
	}
	else
	{
		$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debcre."','".$_POST['comamo']."',
		'".$_POST['traby']."','".$nar."','".$_POST['comdat']."','".$_POST['vounum']."','".$chenum1."',
		'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
		$result=mysqli_query($con,$sql);
		if($result)
		{
			echo"<script>alert('Transfered Successfully')</script>";
		}
	}
	
}

$sql11="select heanameng,heanamkan from masterhead where idno='2'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);

////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{
	$sql1="insert into temp_pigmyagentcommision(agenum,tradat,nar,traby,vounum,creusenam,frodat,todat,colamo,
	comamo,colper,typofpig,bracod,chenum,trato,traaccnum,cusnam)
	values('".$_POST['agenum']."','".$_POST['comdat']."','".$nar."','".$_POST['traby']."',
	'".$_POST['vounum']."','".$_SESSION["username"]."','".$_POST['frodat']."','".$_POST['todat']."',
	'".$_POST['totcol']."','".$_POST['comamo']."','".$_POST['com']."','".$_POST['typofpig']."',
	'".$_SESSION["branchcode"]."','".$chenum."','".$trato."','".$traaccnum."','".$_POST['agenameng']."')";
	$result1=mysqli_query($con,$sql1);
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idno) from temp_pigmyagentcommision where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////
	if($result1)
		echo"<script>alert('Transaction Is Passed to Passing Officer')</script>";
}
else
{
	$passta=3;
	$sql1="insert into pigmyagentcommision(agenum,tradat,nar,traby,vounum,creusenam,frodat,todat,colamo,
	comamo,colper,typofpig,bracod,chenum,trato,traaccnum)
	values('".$_POST['agenum']."','".$_POST['comdat']."','".$nar."','".$_POST['traby']."',
	'".$_POST['vounum']."','".$_SESSION["username"]."','".$_POST['frodat']."','".$_POST['todat']."',
	'".$_POST['totcol']."','".$_POST['comamo']."','".$_POST['com']."','".$_POST['typofpig']."',
	'".$_SESSION["branchcode"]."','".$chenum."','".$trato."','".$traaccnum."')";
	$result1=mysqli_query($con,$sql1);
	if($result1)
		echo"<script>alert('Saved Successfully')</script>";
}
if($result1)
{
	//echo"<script>alert('Saved Successfully')</script>";
	//echo "<script> window.location.href='pigagecom.php';</script>";
	
	///////////Inserting into Casher Table//////////////////////////////////
	$amo=0;
	$_POST['typofpig']=$_POST['typofpig']." COMMISSION ";
	if($_POST['traby']==1)	//Cash
	{
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_POST['comdat']."',2,'".$_POST['typofpig']."','".$_POST['agenum']."',0,0,2,
		0,0,0,'".$amo."',0,0,0,0,'".$_POST['comamo']."','".$_POST['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['agenameng']."','".$nar."'
		,'".$ide."','".$passta."',4)";
		$result1=mysqli_query($con,$sql1);
	}
	else	///////////Inserting into Contra Table//////////////////////////////////
	{
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`sbtyp`, `sbaccnum`,`traby`,`chenum`,`voutyp`) VALUES
			('".$_POST['comdat']."',2,'".$_POST['typofpig']."','".$_POST['agenum']."',0,0,2,
			0,0,0,'".$amo."',0,0,0,0,'".$_POST['comamo']."','".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['agenameng']."','".$nar."'
			,'".$ide."','".$passta."'
			,'".$trato."','".$traaccnum."','".$_POST['traby']."','".$chenum."',4)";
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
<script>
var frodat;
var todat;
   window.onload=function(e){
	   window.history.forward(0);
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden"; 
	document.form.comdat.focus();
	////Date lock Check
	if(sessionStorage.getItem("datelockstatus")==1)
		document.getElementById("dat").readOnly=true;
	else if(sessionStorage.getItem("datelockstatus")==0)
		document.getElementById("dat").readOnly=false;
	
	 frodat=document.form.frodat.value;
	 todat=document.form.todat.value;
	
   };
    document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function printagenumnam()
{
	var xmlhttp=newobject();
	document.form.trato.value="";
	document.form.traaccnum.value="";
	document.form.com.value="";
	var typofpig=document.form.typofpig.value;
	var select1= document.getElementById("agenum");
	select1.options.length=0;
	select1.options[select1.options.length] = new Option("");
						
	var select2=document.getElementById("agenameng");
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
	var typofpig=document.form.typofpig.value;
	document.form.com.value="";
	document.form.agenum.value="";
	document.form.trato.value="";
	document.form.traaccnum.value="";
			if(xmlhttp && agenameng && typofpig)
			{ 
				 xmlhttp.open("GET","pigagenumfetch1.php?agenameng="+agenameng+
				 "&typofpig="+typofpig,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
						document.form.agenum.value=data[0];
						 if(data[1]=="null")
						 {
							alert("This is the first transaction");
							document.getElementById("frodat").required=true;
							document.getElementById("frodat").readOnly=false;
							document.form.frodat.value=frodat;
							document.form.todat.value=todat;
						 }
						 else
						 {
							alert("Last transaction date is "+data[1]);
							var mydate=new Date(data[1]);
							var dayofmonth=mydate.getUTCDate();
							mydate.setUTCDate(dayofmonth+1);
							document.form.frodat.value=mydate.toISOString().split('T')[0];
							document.form.todat.value=mydate.toISOString().split('T')[0];
							document.getElementById("frodat").required=true;
							document.getElementById("frodat").readOnly=true;
						 }	
						printcom();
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
	document.form.com.value="";
						document.form.agenameng.value="";
	document.form.trato.value="";
	document.form.traaccnum.value="";
			if(xmlhttp && typofpig && agenum)
			{ 
				 xmlhttp.open("GET","pigagenamfetch1.php?agenum="+agenum+
				 "&typofpig="+typofpig,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						  
						   var data=xmlhttp.responseText.split("||");
						document.form.agenameng.value=data[0];
						if(data[1]=="null")
						 {
							alert("This is the first transaction");
							document.getElementById("frodat").required=true;
							document.getElementById("frodat").readOnly=false;
							document.form.frodat.value=frodat;
							document.form.todat.value=todat;
						 }
						 else
						 {
							 alert("Last transaction date is "+data[1]);
							var mydate=new Date(data[1]);
							var dayofmonth=mydate.getUTCDate();
							mydate.setUTCDate(dayofmonth+1);
							document.form.frodat.value=mydate.toISOString().split('T')[0];
							document.form.todat.value=mydate.toISOString().split('T')[0];
							document.getElementById("frodat").required=true;
							document.getElementById("frodat").readOnly=true;
						 }
						printcom();
					   }
					else
					{
						//alert("No Such Agent Number exist");
						document.form.agenum.value="";
						document.form.agenum.focus();
						document.form.agenameng.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printcom()
{
	var typofpig=document.form.typofpig.value;
	var agenameng=document.form.agenameng.value;
			if(xmlhttp && typofpig && agenameng)
			{ 
				 xmlhttp.open("GET","pigagecomfetch.php?typofpig="+typofpig+
				 "&agenameng="+agenameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
						document.form.com.value=data[0];						
					   }
					else
					{
						alert("commision not exist");
						document.form.agenum.value="";
						document.form.agenum.focus();
						document.form.agenameng.value="";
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
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden"; 
}
function hidebox()
{
	var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden"; 
}
function hidebox1()
{
	var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="visible";
	  var accno=document.getElementById("accno");
	accno.style.visibility="visible"; 
	
}
function printaccnum()
{
	var select3;
	//document.form.trato.value="";
	var pigdep=document.form.typofpig.value;
	var sbdep=document.form.trato.value;
	var agenum=document.form.agenum.value;
	var xmlhttp=newobject();
			if(xmlhttp && pigdep && sbdep && agenum)
			{ 
				 xmlhttp.open("GET","pigageaccnumfetch.php?pigdep="+pigdep+
				 "&sbdep="+sbdep+"&agenum="+agenum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						//alert(xmlhttp.responseText);
					    if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText;
							if(data==0)
							{
							}
							else
							{
								document.form.traaccnum.value=data;
							}
						} 
					}	
				}
				xmlhttp.send(null);
			} 
} 
function printtotcolandcomamo()
{
	if(document.form.todat.value)
	{
		var frodat=document.form.frodat.value;
		var todat=document.form.todat.value;
		var agenum=document.form.agenum.value;
		var typofpig=document.form.typofpig.value;
		var frodat1=new Date(document.form.frodat.value);
		var todat1=new Date(document.form.todat.value);
		if(frodat1<=todat1)
		{
			if(xmlhttp && agenum && typofpig && frodat && todat)
			{ 
				 xmlhttp.open("GET","pigagecolfetch.php?agenum="+agenum+
				 "&typofpig="+typofpig+
				 "&frodat="+frodat+"&todat="+todat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
				       if(xmlhttp.responseText)
					   {
						document.form.totcol.value=xmlhttp.responseText;
						calculation();
					   }
					}
				}
				xmlhttp.send(null);
			}
	}
	else
	{
		alert("To Date Must Be Greater Than From Date");
		document.form.todat.value=document.form.frodat.value;
		document.form.comamo.value=0;
						document.form.totcol.value=0;
	}
}
}
function calculation()
{
	if(document.form.totcol.value && document.form.com.value)
	document.form.comamo.value=Math.round((Number(document.form.totcol.value)*
									Number(document.form.com.value))/100);
}
function ageledprint()
{
	var agenum=document.form.agenum.value;
	var typofpig=document.form.typofpig.value;
	var comdat=document.form.comdat.value;
	if(xmlhttp && typofpig && comdat && agenum)
	{ 
		var mywin=window.open("");
		xmlhttp.open("GET","pigagentledgerfetch.php?typofpig="+typofpig+
				 "&comdat="+comdat+"&agenum="+agenum,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data1=xmlhttp.responseText;
				
				if(data1=="no data")
				{
					mywin.close();
					alert("No Data");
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
		tit2.innerHTML="<b>Account No";
		var tit1=row.insertCell(4);
		tit1.innerHTML="<b>Deposit Amt";
		var tit2=row.insertCell(5);
		tit2.innerHTML="<b>Create User Name";
		
var cnt1=1;	
var depamo=0;	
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
		tit1.innerHTML=data[a][3];
		var tit2=row.insertCell(3);
		tit2.innerHTML=data[a][2];
		var tit1=row.insertCell(4);tit1.style.textAlign="right";
		tit1.innerHTML=Number(data[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
		depamo=depamo+Number(data[a][4]);
		var tit2=row.insertCell(5);
		tit2.innerHTML=data[a][5];
		cnt1++;
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+depamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
//////////////Printing///////////////////////////

	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>Pigmy Agent Ledger</font></center><br>');
	mywin.document.write('<center><font size="4"><b>Branch Name: '+document.form.branam.value+'</font></center>');
	mywin.document.write('<hr>');
	mywin.document.write('<p style="margin-left:80px;"><b>Agent No:</b>'+document.form.agenum.value+'<br>');
	mywin.document.write('<b>Agent Name:</b>'+document.form.agenameng.value+'<br>');
	mywin.document.write('<b>Commision%:</b>'+document.form.com.value+'<br>');
	mywin.document.write('<b>Pigmy Type:</b>'+typofpig+'<br>');
		//mywin.document.write('<b>Branch Code:</b>'+data[0][5]+'</p>');
	mywin.document.write('<p style="margin-left:80px;">'+table.outerHTML+'</p');

	var table=document.getElementById("table");
	table.style.visibility="hidden";
/* 
	mywin.print();
	mywin.close(); */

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

function passbook(print)
{
		var agenum=document.form.agenum.value;
	var typofpig=document.form.typofpig.value;
	var comdat=document.form.comdat.value;
	if(xmlhttp && typofpig && comdat && agenum)
	{ 
		var mywin1=window.open("");
		xmlhttp.open("GET","pigagentcommpassbookfetch.php?typofpig="+typofpig+
				 "&comdat="+comdat+"&agenum="+agenum,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data1=xmlhttp.responseText;
				
				if(data1=="no data")
				{
					mywin1.close();
					alert("No Data");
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
		var tit1=row.insertCell(3);
		tit1.innerHTML="<b>From date";
		var tit1=row.insertCell(4);
		tit1.innerHTML="<b>To date";
		var tit2=row.insertCell(5);
		tit2.innerHTML="<b>Collection Amt";
		var tit1=row.insertCell(6);
		tit1.innerHTML="<b>Commision%";
		var tit2=row.insertCell(7);
		tit2.innerHTML="<b>Commission Amt";
		var tit1=row.insertCell(8);
		tit1.innerHTML="<b>Narration";
		var tit2=row.insertCell(9);
		tit2.innerHTML="<b>Create User Name";
		
var cnt1=1;		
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
		var tit1=row.insertCell(3);
		var casdat=new Date(data[a][7]);
								var staday=casdat.getUTCDate();
									var stamon=casdat.getUTCMonth()+1;
									var stayea=casdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var dat2=staday+"/"+stamon+"/"+stayea;
		tit1.innerHTML=dat2;
		var tit1=row.insertCell(4);
			var casdat=new Date(data[a][8]);
								var staday=casdat.getUTCDate();
									var stamon=casdat.getUTCMonth()+1;
									var stayea=casdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var dat2=staday+"/"+stamon+"/"+stayea;
		tit1.innerHTML=dat2;
		var tit2=row.insertCell(5);tit2.style.textAlign="right";
		tit2.innerHTML=Number(data[a][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
		var tit1=row.insertCell(6);tit1.style.textAlign="right";
		tit1.innerHTML=data[a][4];
		var tit2=row.insertCell(7);tit2.style.textAlign="right";
		tit2.innerHTML=Number(data[a][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
		var tit1=row.insertCell(8);
		tit1.innerHTML=data[a][5];
		var tit2=row.insertCell(9);
		tit2.innerHTML=data[a][6];
		cnt1++;
}

//////////////Printing///////////////////////////
	
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin1.document.write(text); //Header File
	mywin1.document.write('<hr>');
	mywin1.document.write('<center><font size="4"><b>Pigmy Agent Commission Passbook</font></center><br>');
	mywin1.document.write('<center><font size="4"><b>Branch Name: '+document.form.branam.value+'</font></center>');
	mywin1.document.write('<hr>');
	mywin1.document.write('<p style="margin-left:80px;"><b>Agent No:</b>'+document.form.agenum.value+'<br>');
	mywin1.document.write('<b>Agent Name:</b>'+document.form.agenameng.value+'<br>');
	mywin1.document.write('<b>Commision:</b>'+document.form.com.value+'%<br>');
	mywin1.document.write('<b>Pigmy Type:</b>'+typofpig+'<br>');
	mywin1.document.write('<p style="margin-left:80px;">'+table.outerHTML+'</p');

	var table=document.getElementById("table");
	table.style.visibility="hidden";
	
/* if(print=="Passbook Print")
{
	mywin1.print();
	mywin1.close(); 
} */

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
function message()
{
	var sta=0;
	if(document.form.traby.value==3)
	{
		if(!(document.form.trato.value))
		{
			alert('Choose Transfer Deposit Type');
			sta=1;
		}
		else if(!document.form.traaccnum.value)
		{
			alert('Choose Accout.No');
			sta=1;
		}
	}
	if(sta==0)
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
					<font color="white" size="5">PIGMY AGENT COMMISSION</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">      
<form name="form" method="POST" action="<?php $_PHP_SELF?>" id="form" 
onsubmit="return message();">
<table style="width:58%;align:left">
<tr>
<td><font color="red">*</font><font color="white">Commission Date</font><br>
<input type="date" name="comdat" value="<?php echo $_SESSION["logdate"];?>" id="dat"
style="width:180px"></td>
<td ><font color="red">*</font><font color="white">Voucher Number</font><br>
<input type="text" name="vounum" autocomplete="off" required size="18">
<input type="hidden" name="sta" />
</td>
<td >
<font color="red">*</font><font color="white">Pigmy Deposit Type</font><br>
<?php
$sql1="select pigdepeng from masterpigmy order by pigdepeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofpig"  required onfocusout="printagenumnam()" style="width:200px;height:28">';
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
<td><font color="red">*</font><font color="white">Agent Number</font><br>
<select name="agenum" id="agenum" required onchange="printagenam()" style="height:28;width:180"/>
<option></option></select>
</td>
<td colspan="2"><font color="red">*</font><font color="white">Agent Name</font><br>
<select name="agenameng" id="agenameng" required onchange="printagenum()" style="height:28;width:200"/>
<option ></option></select>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset style="width:180px"><legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked id="cash" onclick="hidebox()" > Cash &nbsp;
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra <br>
 <input type="radio" name="traby" value="3" onclick="hidebox1()" > Transfer 
 </fieldset></td>
<td>
<font id="chenum" color="black"><font color="white">Check No </font><br>
<input type="text" name="chenum"  size="15" /><br>
<font id="tratypdep" color="black"><font color="red">*</font><font color="white">Deposit Type</font><br>
<?php
$sql2="select deptypeng from mastersb order by deptypeng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	echo '<select name="trato" id="trato" onfocusout="printaccnum()" style="width:200px;height:28">';
	echo '<option value=0> </option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
?>
</font></td>
<td ><br><br><font id="accno" color="black"><font color="red">*</font><font color="white">Acc.No</font><br>
<input type="text" name="traaccnum" id="traaccnum"  readonly  onfocusout="
if( !(document.form.trato.value))
{
	alert('Choose Transfer Deposit Type');
	document.form.trato.focus();
}
else if( !document.form.traaccnum.value)
{
	alert('Choose Accout.No');
	document.form.trato.focus();
}" size="15" />
</font></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">From Date</font><br>
<input type="date" name="frodat" id="frodat" value="<?php echo $_SESSION['logdate'];?>" 
required  onchange="printtotcolandcomamo()" style="width:180px"></td>
<td><font color="red">*</font><font color="white">To Date</font><br>
<input type="date" name="todat" value="<?php echo $_SESSION['logdate'];?>" 
onchange="printtotcolandcomamo()" required style="width:200px"></td>
<td><font color="red">*</font><font color="white">Total Collection</font><br>
<input type="text" name="totcol" autocomplete="off" <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> size="18"
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
//alert(Number(document.form.totcol.value))
document.form.comamo.value=Math.round((Number(document.form.totcol.value)*
									Number(document.form.com.value))/100)"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Commission %</font><br>
<input type="text" name="com" autocomplete="off" <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> size="15"
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
document.form.comamo.value=Math.round((Number(document.form.totcol.value)*
									Number(document.form.com.value))/100)"/></td>
<td><font color="red">*</font><font color="white">Comm Amt</font><br>
<input type="text" name="comamo" autocomplete="off" size="18" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}"></td>
<td ><font color="red">*</font><font color="white">Narration</font><br>
<textarea name="nar" rows="1" cols="20" autocomplete="off" /></textarea></td>
</tr>

<tr>
<td colspan="3"><center><br><button class="btn btn-info btn-lg" style="font-size:15px;width:100px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:15px;width:150px;height:45px" 
onclick=" document.getElementById('form').reset();
var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	var tratypdep=document.getElementById('tratypdep');
	tratypdep.style.visibility='hidden';
	  var accno=document.getElementById('accno');
	accno.style.visibility='hidden'; 
	document.form.comdat.focus();
	var select2=document.getElementById('agenum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							
	var select2=document.getElementById('agenameng');
			select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
 "><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:18px;width:100px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a><br><br>
<button type="button" class="btn btn-info btn-lg" onclick="ageledprint()" style="width:175px">
<span class="glyphicon glyphicon-print"><b> Show/Print<br> Agent Ledger</span></button>&nbsp;
<button type="button" class="btn btn-info btn-lg" onclick="passbook(this.value)" style="width:173px">
<span class="glyphicon glyphicon-book"><b> Show/Print <br>Passbook</span></button>&nbsp;
<!---<button type="button" class="btn btn-info btn-lg" onclick="passbook(this.value)" value="Passbook Print" style="width:110px">
<span class="glyphicon glyphicon-print"><b> Print <br>Passbook</span></button>--->
<br>
<table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table">
</table>
<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>"/>
</td>
</tr>

</table>
</form></center>
</div>
</div>
</div>
</body>
</html>