<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
if((!empty($_POST['vounum'])) && ($_POST["sta"]==1))
{
	if(!empty($_POST['nar']))
		$nar=$_POST['nar'];
	else
		$nar=0;
	if($_POST['chenum'])
	$chenum=$_POST['chenum'];

 if($_POST['traby']==3)
{
	$chenum=0;
	$debit=0;
	$traby=3;
	////////////////////////////////////Passing Officer///////////////////////////////////////
	if($_SESSION["allpasoffper"]==1)
	{
		/* $sql="insert into temp_sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debit."',
		'".$_POST['comamo']."','".$traby."','".$nar."','".$_POST['agecomdat']."',
		'".$_POST['vounum']."','".$chenum."','".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
		$result=mysqli_query($con,$sql); */
	}
	else
	{
		$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debit."',
		'".$_POST['comamo']."','".$traby."','".$nar."','".$_POST['agecomdat']."',
		'".$_POST['vounum']."','".$chenum."','".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
		$result=mysqli_query($con,$sql);
		if($result)
		echo "<script> alert('Transfered Successfully');</script>";
		else
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}
	}
}

$sql11="select heanameng,heanamkan from masterhead where idno='2'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);

if(!empty($_POST['chenum']))
		$chenum=$_POST['chenum'];
	else
		$chenum=0;
if(!empty($_POST['trato']))
		$trato=$_POST['trato'];
	else
		$trato=0;
if(!empty($_POST['traaccnum']))
		$traaccnum=$_POST['traaccnum'];
	else
		$traaccnum=0;

	////////////////////////////////////Passing Officer///////////////////////////////////////
	$ide=0;
	$passta=1;
	if($_SESSION["allpasoffper"]==1)
	{
		$sql1="insert into temp_rdagentcommision(agenum,tradat,nar,traby,vounum,creusenam,frodat,todat,
		colamo,comamo,colper,typofrd,bracod,chenum,trato,traaccnum,cusnam) values('".$_POST['rdagenum']."','".$_POST['agecomdat']."',
		'".$nar."','".$_POST['traby']."','".$_POST['vounum']."','".$_SESSION["username"]."',
		'".$_POST['frodat']."','".$_POST['todat']."','".$_POST['totcol']."','".$_POST['comamo']."' ,
		'".$_POST['com']."','".$_POST['typofrddep']."','".$_SESSION['branchcode']."','".$chenum."',
		'".$trato."','".$traaccnum."','".$_POST['rdagenam']."')";
		$result1=mysqli_query($con,$sql1);
		if($result1)
		echo"<script>alert('Transaction Is Passed to Passing Officer')</script>";
		else
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}
		///////////////////Selecting a max idno of passing officer table//////////////////////////
		$sql2="select max(idno) from temp_rdagentcommision where bracod='".$_SESSION['branchcode']."'";
		$result2=mysqli_query($con,$sql2);
		$rec=mysqli_fetch_array($result2);
		if($rec[0]!=null)
			$ide=$rec[0];
		////////////////////////////////////////////////////////////////////////////////////////////
	}
	else
	{
		$passta=3;
		$sql1="insert into rdagentcommision(agenum,tradat,nar,traby,vounum,creusenam,frodat,todat,
		colamo,comamo,colper,typofrd,bracod,chenum,trato,traaccnum) values('".$_POST['rdagenum']."','".$_POST['agecomdat']."',
		'".$nar."','".$_POST['traby']."','".$_POST['vounum']."','".$_SESSION["username"]."',
		'".$_POST['frodat']."','".$_POST['todat']."','".$_POST['totcol']."','".$_POST['comamo']."' ,
		'".$_POST['com']."','".$_POST['typofrddep']."','".$_SESSION['branchcode']."','".$chenum."',
		'".$trato."','".$traaccnum."')";
		$result1=mysqli_query($con,$sql1);
		if($result1)
		echo"<script>alert('RD Commissioned Successfully');</script>";
		else
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}
	}
	if($result1)
	{
		//Voucher design///////////////////////
			//pigmyagentcomm();
		///////////Inserting into Casher Table//////////////////////////////////
		$_POST['typofrddep']=$_POST['typofrddep']." COMMISSION ";
		if($_POST['traby']==1)	//Cash
		{
			$amo=0;
			$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
			('".$_POST['agecomdat']."',2,'".$_POST['typofrddep']."','".$_POST['rdagenum']."',0,
			'0',2,0,0,0,'".$amo."',0,0,0,0,'".$_POST['comamo']."','".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['rdagenam']."','".$nar."'
			,'".$ide."','".$passta."',4)";
			$result1=mysqli_query($con,$sql1);
		}
		else	///////////Inserting into Contra Table//////////////////////////////////
		{
			$amo=0;
				$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
				`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
				`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
				('".$_POST['agecomdat']."',2,'".$_POST['typofrddep']."','".$_POST['rdagenum']."',0,
			'0',2,0,0,0,'".$amo."',0,0,0,0,'".$_POST['comamo']."','".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['rdagenam']."','".$nar."'
				,'".$trato."','".$traaccnum."','".$_POST['traby']."','".$chenum."','".$ide."','".$passta."'
				,4)";
				$result1=mysqli_query($con,$sql1);
		}	
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	}
}
?>
<html>
<head>
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="rddepfun.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script>
var xmlhttp=newobject();
 //OnWindow Load Check Num Box hidden
 window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden"; 
var table=document.getElementById("table");
 table.style.visibility="hidden";
frodat=document.form.frodat.value;
	 todat=document.form.todat.value; 
	window.history.forward(0);
document.form.agecomdat.focus();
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
	var rddep=document.form.typofrddep.value;
	var sbdep=document.form.trato.value;
	var agenum=document.form.rdagenum.value;
	var xmlhttp=newobject();
			if(xmlhttp && rddep && sbdep && agenum)
			{ 
				 xmlhttp.open("GET","rdageaccnumfetch.php?rddep="+rddep+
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
							//alert("No Account");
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
var agecom;
var typofrddep;
function printagentname(agenum)
{
	 typofrddep=document.form.typofrddep.value;
						document.form.rdagenam.value="";
						document.form.comamo.value=0;
						document.form.totcol.value=0;
						document.form.com.value=0;
						document.form.trato.value="";
	document.form.traaccnum.value="";
			if(xmlhttp && typofrddep && agenum)
			{ 
				 xmlhttp.open("GET","rdagentnamefetch1.php?agenum="+agenum+
				 "&typofrddep="+typofrddep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
						document.form.rdagenam.value=data[0];
						document.form.totcol.value=0;
						document.form.comamo.value=0;
						agecom=data[1];
						
						document.form.com.value=agecom;
						 if(data[2]=="null")
						 {
							alert("This is the first transaction");
							document.getElementById("frodat").required=true;
							document.getElementById("frodat").readOnly=false;
							document.form.frodat.value=frodat;
							document.form.todat.value=todat;
						 }
						 else
						 {
							 alert("Last transaction date is "+data[2]);
							document.form.frodat.value=data[2];
							document.form.todat.value=data[2];
							document.getElementById("frodat").required=true;
							document.getElementById("frodat").readOnly=true;
						 }						
					   }
					else
					{
						//alert("Agent name does not exist");
						document.form.rdagenam.value="";
						document.form.rdagenum.value="";
						document.form.rdagenum.focus();
						document.form.comamo.value=0;
						document.form.totcol.value=0;
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printagentnumber(agenam)
{
	 var typofrddep=document.form.typofrddep.value;
	 document.form.rdagenum.value="";
	 document.form.comamo.value=0;
						document.form.totcol.value=0;
						document.form.com.value=0;
						document.form.trato.value="";
	document.form.traaccnum.value="";
			if(xmlhttp && agenam && typofrddep)
			{ 
				 xmlhttp.open("GET","rdagentnumfetch1.php?agenam="+agenam+
				 "&typofrddep="+typofrddep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				//alert(xmlhttp.responseText);
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
						document.form.rdagenum.value=data[0];
						agecom=data[1];
						document.form.com.value=agecom;
						document.form.comamo.value=0;
						document.form.totcol.value=0;
						document.form.com.value=agecom;
						 if(data[2]=="null")
						 {
							alert("This is the first transaction");
							document.getElementById("frodat").required=true;
							document.getElementById("frodat").readOnly=false;
							document.form.frodat.value=frodat;
							document.form.todat.value=todat;
						 }
						 else
						 {
							 alert("Last transaction date is "+data[2]);
						document.form.frodat.value=data[2];
						document.form.todat.value=data[2];
						document.getElementById("frodat").required=true;
							document.getElementById("frodat").readOnly=true;
						 }
					   }
					else
					{
						//alert("Agent number does not exist");
						document.form.rdagenam.value="";
						document.form.rdagenum.value="";
						document.form.rdagenam.focus();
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
		var rdagenum=document.form.rdagenum.value;
		var frodat1=new Date(document.form.frodat.value);
		var todat1=new Date(document.form.todat.value);
		typofrddep=document.form.typofrddep.value;
		if(frodat1<=todat1)
		{
			if(xmlhttp && typofrddep && rdagenum && todat && frodat)
			{ 
				 xmlhttp.open("GET","rdagentcollectionfetch.php?agenum="+rdagenum+
				 "&typofrddep="+typofrddep+
				 "&frodat="+frodat+"&todat="+todat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
				       if(xmlhttp.responseText=="no")
							document.form.totcol.value=0;
					   else
						 document.form.totcol.value=xmlhttp.responseText;
						calculation();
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
	var comamo=(Number(document.form.totcol.value)*
									Number(document.form.com.value))/100;
	document.form.comamo.value=Math.round(comamo);
}
function ageledprint()
{
	var rdagenum=document.form.rdagenum.value;
	var typofrddep=document.form.typofrddep.value;
	var agecomdat=document.form.agecomdat.value;
	if(xmlhttp && typofrddep && agecomdat && rdagenum)
	{
				var mywin=window.open("");
		xmlhttp.open("GET","rdagentledgerfetch.php?typofrddep="+typofrddep+
				 "&agecomdat="+agecomdat+"&rdagenum="+rdagenum,true);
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
		tit1.innerHTML="<b>Cert No";
		var tit2=row.insertCell(5);
		tit2.innerHTML="<b>Deposit Amt";
			var tit2=row.insertCell(6);
		tit2.innerHTML="<b>Narration";
	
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
		tit1.innerHTML=data[a][4];
		var tit2=row.insertCell(3);
		tit2.innerHTML=data[a][2];
		var tit1=row.insertCell(4);
		tit1.innerHTML=data[a][3];
		var tit2=row.insertCell(5);tit2.style.textAlign="right";
		tit2.innerHTML=Number(data[a][7]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
		depamo=depamo+Number(data[a][7]);
		var tit2=row.insertCell(6);
		tit2.innerHTML=data[a][6];
		cnt1++;
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',5);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+depamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
//////////////Printing///////////////////////////
	
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>RD Agent Ledger</font></center><br>');
	mywin.document.write('<center><font size="4"><b>Branch Name: '+document.form.branam.value+'</font></center>');
	mywin.document.write('<hr>');
	mywin.document.write('<p style="margin-left:80px;"><b>Agent No:</b>'+document.form.rdagenum.value+'<br>');
	mywin.document.write('<b>Agent Name:</b>'+document.form.rdagenam.value+'<br>');
	mywin.document.write('<b>Commision:</b>'+document.form.com.value+'%<br>');
		mywin.document.write('<b>RD Type:</b>'+typofrddep+'<br>');
		//mywin.document.write('<b>Branch Code:</b>'+data[0][5]+'</p>');
	mywin.document.write('<p style="margin-left:80px;">'+table.outerHTML+'</p');

	var table=document.getElementById("table");
	table.style.visibility="hidden";

	/* mywin.print();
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
		var rdagenum=document.form.rdagenum.value;
	var typofrddep=document.form.typofrddep.value;
	var agecomdat=document.form.agecomdat.value;
	if(xmlhttp && typofrddep && agecomdat && rdagenum)
	{ 
		var mywin1=window.open("");
		xmlhttp.open("GET","rdagentcommpassbookfetch.php?typofrddep="+typofrddep+
				 "&agecomdat="+agecomdat+"&rdagenum="+rdagenum,true);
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
		tit1.innerHTML="<b>From Date";
		var tit1=row.insertCell(4);
		tit1.innerHTML="<b>To Date";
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
		tit1.innerHTML=data[a][7];
		var tit1=row.insertCell(4);
		tit1.innerHTML=data[a][8];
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
	mywin1.document.write('<center><font size="4"><b>RD Agent Commission Passbook</font></center><br>');
	mywin1.document.write('<center><font size="4"><b>Branch Name: '+document.form.branam.value+'</font></center>');
	mywin1.document.write('<hr>');
	mywin1.document.write('<p style="margin-left:80px;"><b>Agent No:</b>'+document.form.rdagenum.value+'<br>');
	mywin1.document.write('<b>Agent Name:</b>'+document.form.rdagenam.value+'<br>');
	mywin1.document.write('<b>Commision%:</b>'+document.form.com.value+'<br>');
	mywin1.document.write('<b>RD Type:</b>'+typofrddep+'<br>');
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
function empty()
{
	document.form.trato.value="";
	document.form.traaccnum.value="";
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
					<font color="white" size="5">RD AGENT COMMISSION</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">                                                                                      
<form name="form" id="form" action="<?php $_PHP_SELF ?>" method="POST"
onsubmit="return message();">
<table style="width:55%;align:left">

<tr>
<td><font color="red">*</font><font color="white">Agent Comm Date</font><br>
<input type="date" name="agecomdat" value="<?php echo $_SESSION['logdate'];?>" id="dat"
onchange="document.form.frodat.value=this.value" required style="width:180px"></td>
<td><font color="red">*</font><font color="white">Voucher No</font><br>
<input type="text" name="vounum" autocomplete="off" required size="15" >
<input type="hidden" name="sta" />
</td>
<td >
<font color="red">*</font><font color="white">RD Type</font><br>
<?php
$sql1="select rddepeng from masterrd order by rddepeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofrddep" onfocusout="printrdagentnumandnam(this.value)" required style="width:200;height:28" >';
	echo'<option value=0> </option>';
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
<td><font color="red">*</font><font color="white">Agent No</font><br>
<select name="rdagenum" id="rdagenum" required onchange="printagentname(this.value)" style="height:28;width:180"/>
<option></option></select>
</td>
<td colspan="2"><font color="red">*</font><font color="white">Agent Name</font><br>
<select name="rdagenam" id="rdagenam" required onchange="printagentnumber(this.value)" style="height:28;width:370"/>
<option></option></select></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset style="width:180px"><legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked id="cash" onclick="hidebox()" > Cash &nbsp;
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra <br>
 <input type="radio" name="traby" value="3" onclick="hidebox1()" > Transfer 
 </fieldset></td>
<td><font color="black" id="chenum"><font color="white">cheque No</font><br>
<input type="text" name="chenum" id="chenum" size="10" placeholder="Cheque.No"/><br>
<font id="tratypdep" color="black"><font color="red">*</font><font color="white">Deposit Type</font><br>
<?php
$sql2="select deptypeng from mastersb order by deptypeng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	echo '<select name="trato" id="trato"  onfocusout="printaccnum()" style="width:180;height:28">';
	echo'<option> </option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
?>
</font></td>
<td ><br><br><font id="accno" color="black"><font color="red">*</font><font color="white">Acc.No</font><br>
<input type="text" name="traaccnum" id="traaccnum"  readonly   size="15" onfocusout="
if( !(document.form.trato.value))
{
	alert('Choose Transfer Deposit Type');
	document.form.trato.focus();
}
else if(!document.form.traaccnum.value)
{
	alert('Choose Accout.No');
	document.form.trato.focus();
}" />
</font></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">From Date</font><br>
<input type="date" name="frodat" id="frodat" value="<?php echo $_SESSION['logdate'];?>" 
required  onchange="printtotcolandcomamo()" style="width:180px"></td>
<td ><font color="red">*</font><font color="white">To Date</font><br>
<input type="date" name="todat" id="todat" value="<?php echo $_SESSION['logdate'];?>" 
onchange="printtotcolandcomamo()" required style="width:180px"></td>
<td><font color="red">*</font><font color="white">Total Collection</font><br>
<input type="text" name="totcol" autocomplete="off" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> size="15"
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}calculation()"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Commission %</font><br>
<input type="text" name="com" autocomplete="off" <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> size="15"
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}calculation()"></td>
<td ><font color="red">*</font><font color="white">Commission Amt</font><br>
<input type="text" name="comamo" size="15" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}"></td>
<td ><font color="red">*</font><font color="white">Narration</font><br>
<textarea rows="1" cols="18" name="nar"/></textarea>
<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>"/>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><center><button class="btn btn-info btn-lg" style="font-size:18px;width:100px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:18px;width:150px;height:45px" 
onclick=" document.getElementById('form').reset();
var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	var tratypdep=document.getElementById('tratypdep');
	tratypdep.style.visibility='hidden';
	  var accno=document.getElementById('accno');
	accno.style.visibility='hidden'; 
	document.form.agecomdat.focus();
	var select2=document.getElementById('rdagenum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							
	var select2=document.getElementById('rdagenam');
			select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
 "><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:18px;width:90px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
<br>
<br>
<button type="button" class="btn btn-info btn-lg" onclick="ageledprint()" style="width:190px">
<span class="glyphicon glyphicon-print"><b> Print Agent <br>Ledger</span></button>&nbsp;
<button type="button" class="btn btn-info btn-lg" onclick="passbook(this.value)" style="width:175px" >
<span class="glyphicon glyphicon-book"><b> Show/Print <br>Passbook</span></button>&nbsp;
<!---<button type="button" class="btn btn-info btn-lg" onclick="passbook(this.value)" value="Passbook Print" style="width:110px">
<span class="glyphicon glyphicon-print"><b> Print <br>Passbook</span></button>-->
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