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
$nar=0;
$trato=0;
$traaccnum=0;

if($_POST["nar"])
	$nar=$_POST["nar"];
if(!empty($_POST['chenum']))
		$chenum=$_POST['chenum'];
	else
		$chenum=0;
	
$sql11="select heanameng,heanamkan from masterhead where idno='2'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);

if($_POST["traby"]==3)
{
		$trato=$_POST['trato'];
		$traaccnum=$_POST['traaccnum'];
	//$sbtraamo=$_POST['totamo']+$_POST['intamo']+$_POST['mis'];
	$sbtraamo=$_POST['gratot'];
	////////////////////////////////////Passing Officer///////////////////////////////////////
	if($_SESSION["allpasoffper"]==1)
	{
		/* $sql="insert into temp_sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debcre."','".$sbtraamo."',
		'".$_POST['traby']."','".$_POST['nar']."','".$_POST['accclodat']."','".$_POST['vounum']."','".$chenum."',
		'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
		$result=mysqli_query($con,$sql); */
	}
	else
	{
		$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debcre."','".$sbtraamo."',
		'".$_POST['traby']."','".$nar."','".$_POST['accclodat']."','".$_POST['vounum']."','".$chenum."',
		'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
		$result=mysqli_query($con,$sql);
		if($result)
		{
			echo"<script>alert('Transfered Successfully')</script>";
		}
	}
}

if($_POST["chenum"])
	$chenum=$_POST["chenum"];

////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{
	$depdat="1986-01-01";
	$sql1="insert into temp_depositpigmynew(typofpig,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,
	gurnam,nomnam,relwitcus,relwitgur,offer,matdat,intamo,intper,extintper,comper,
	witusenam,comamo,nar,misc,traby,bracod,vounum,creusenam,chenum,trato,traaccnum,cusnam)
	values('".$_POST['typofpig']."','".$_POST['accclodat']."','".$_POST['agenum']."',0,'".$_POST['accnum']."',
	0,'".$_POST['accclodat']."','".$_POST['totamo']."',0,0,0,0,0,0,'".$_POST['intamo']."',0,0,0,'".$_SESSION["username"]."',
	'".$_POST['com']."','".$nar."','".$_POST['mis']."','".$_POST['traby']."','".$_SESSION['branchcode']."',
	'".$_POST['vounum']."',0,'".$chenum."','".$trato."','".$traaccnum."','".$_POST['cusnam']."')";
	$result1=mysqli_query($con,$sql1);
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idno) from temp_depositpigmynew where bracod='".$_SESSION['branchcode']."'";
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
	$sql1="update depositpigmynew set clodat='".$_POST['accclodat']."',cloamo='".$_POST['totamo']."',
	intamo='".$_POST['intamo']."',comamo='".$_POST['com']."',misc='".$_POST['mis']."'
	,witusenam='".$_SESSION["username"]."',nar='".$nar."',
	vounum='".$_POST['vounum']."',traby='".$_POST['traby']."',chenum='".$chenum."',trato='".$trato."',
	traaccnum='".$traaccnum."'
	where typofpig='".$_POST['typofpig']."'
	and bracod='".$_SESSION['branchcode']."' and accnum='".$_POST['accnum']."'
	and agenum='".$_POST['agenum']."'";
	$result1=mysqli_query($con,$sql1);
	if($result1)
		echo"<script>alert('Pigmy Closed Successfully')</script>";
}
if($result1)
{
	//echo"<script>alert('Pigmy Closed Successfully')</script>";
	//echo "<script> window.location.href='clopig.php';</script>";
	
	///////////Inserting into Casher Table//////////////////////////////////
	$amo=$_POST['totamo'];
	if($_POST['traby']==1)	//Cash
	{
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_POST['accclodat']."',2,'".$_POST['typofpig']."','".$_POST['agenum']."','".$_POST['accnum']."',0,2,
		0,0,'".$_POST['mis']."','".$amo."','".$_POST['intamo']."',0,0,0,'".$_POST['com']."','".$_POST['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
		,'".$ide."','".$passta."',10)";
		$result1=mysqli_query($con,$sql1);
	}
	else	///////////Inserting into Contra Table//////////////////////////////////
	{
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`sbtyp`, `sbaccnum`,`traby`,`chenum`,`voutyp`) VALUES
			('".$_POST['accclodat']."',2,'".$_POST['typofpig']."','".$_POST['agenum']."','".$_POST['accnum']."',0,2,
			0,0,'".$_POST['mis']."','".$amo."','".$_POST['intamo']."',0,0,0,'".$_POST['com']."','".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
			,'".$ide."','".$passta."'
			,'".$trato."','".$traaccnum."','".$_POST['traby']."','".$chenum."',10)";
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
window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden"; 
	var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
	window.history.forward(0); 
	document.form.accclodat.focus();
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
  var cusid;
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
function matdat()
{
	var accnum=document.form.accnum.value;
	var typofpig=document.form.typofpig.value;
	var agenum=document.form.agenum.value;
	var tradat=document.form.accclodat.value;
	//Clearing the Table Values
	var table1=document.getElementById("interesttable");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	document.form.trato.value="";
	var acc= document.getElementById("traaccnum");
	acc.options.length=0;
	if(xmlhttp && agenum && accnum && typofpig)
	{ 
			xmlhttp.open("GET","pigmatdatfetch.php?accnum="+accnum+"&typofpig="+
			typofpig+"&agenum="+agenum+"&tradat="+tradat,true);
			xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200)
			{	
				//alert(xmlhttp.responseText)
				if(xmlhttp.responseText)
				{ 
					var data=xmlhttp.responseText.split("||");
					var interest=Number(data[1]);//interest
					var dedint=Number(data[2]);//dedint
					var matday=Number(data[3]);//matday
					var dedbefday=Number(data[4]);//dedbefday
					var exintper=Number(data[6]); //extintper
					var agecomper=Number(data[7]); //agecomper
					var depdate=new Date(data[8]); //depdate
					var depdate1=data[8]; //depdate
					var totint=interest+exintper;
					document.form.intper.value=totint+" %";
					var accclodat=new Date(document.form.accclodat.value);
					var matdate=new Date(data[0]);
					var accclodat1=document.form.accclodat.value;
					var matdate1=data[0];
			
					var dat1=depdate;
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat=day+'/'+(mon)+'/'+yea;
					document.form.depdat.value=dat;
					
					var dat1=matdate;
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat3=day+'/'+(mon)+'/'+yea;
					document.form.matdat.value=dat3;
					var intdata=JSON.parse(data[9]);
					/////////////////////Showing Pigmy Interest Passbook/////////////////////////////
					var cnt1=1;
					var bal=0;
					var totintamt=0;
					for(var a=0;a<intdata.length;a++)
					{
						var table1=document.getElementById("interesttable");
						var rowcount1=table1.rows.length;
						var row=table1.insertRow(rowcount1);
						row.style.textAlign="right";
						var tit1=row.insertCell(0);
						tit1.innerHTML=cnt1;
						var tit1=row.insertCell(1);
						var dat1=new Date(intdata[a][0]);
						var day=dat1.getUTCDate();
						var mon=dat1.getUTCMonth()+1;
						var yea=dat1.getUTCFullYear();
						if(day<10)
							day="0"+day;
						if((mon)<10)
							mon="0"+(mon);
						var dat3=day+'/'+(mon)+'/'+yea;
						tit1.innerHTML=dat3;
						var tit1=row.insertCell(2);
						tit1.innerHTML=Number(intdata[a][1]).toFixed(2);
						var tit2=row.insertCell(3);
						tit2.innerHTML=Number(intdata[a][2]).toFixed(2);
						var cre=Number(intdata[a][1]);
						var deb=Number(intdata[a][2]);
						var tit2=row.insertCell(4);
						bal=bal+(cre-deb);
						tit2.innerHTML=bal.toFixed(2);
						var tit2=row.insertCell(5);
						if(document.form.intcaltyp.value==1)
							var days=Math.round((accclodat-dat1)/(1000*60*60*24));
						else if(document.form.intcaltyp.value==2)
							var days=Math.round((matdate-dat1)/(1000*60*60*24));
						if(days<0)
							days=0;
						tit2.innerHTML=days;
						var tit1=row.insertCell(6);
						var creintamt=(cre*totint*days)/36500;
						var debintamt=(deb*totint*days)/36500;
						var intamt=creintamt-debintamt;
						tit1.innerHTML=intamt.toFixed(2);
						totintamt=totintamt+Number(intamt.toFixed(2));
						cnt1++;
					}
					/////Adding Total To this Table//////////////////////////////////
					var table1=document.getElementById("interesttable");
					var rowcount1=table1.rows.length;
					var row=table1.insertRow(rowcount1);
					row.style.textAlign="right";
					var tit1=row.insertCell(0);
					tit1.setAttribute('colspan',6);
					tit1.innerHTML='<b>TOTAL</b>';
					var tit1=row.insertCell(1);
					tit1.innerHTML=totintamt.toFixed(2);
					if(document.form.intcaltyp.value==1)
						var daysdis=Math.round((accclodat-depdate)/(1000*60*60*24));
					else if(document.form.intcaltyp.value==2)
						var daysdis=Math.round((matdate-depdate)/(1000*60*60*24));
					document.form.pigday.value=daysdis;
					//////////////////////////////////////////////////////////////////
					if(Number(data[5])>0)
					{
						var loanum=JSON.parse(data[10]);
						//alert(loanum);
						var loanumlist="";
						for(var i=0;i<loanum.length;i++)
						{
							if(i>0)
								loanumlist=loanumlist+", "+loanum[i];
							else
								loanumlist=loanum[i];
						}
						alert("You have Loan Balance on this Pigmy Deposit. Loan No: "+loanumlist);
						document.getElementById("form").reset();
						select3= document.getElementById("cernum");
						select3.options.length=0;
						select1= document.getElementById("cuslis");
						select1.options.length=0;
					}
					else
					{	
						if(accclodat>matdate)
						{
							alert("Matured");
							//alert(depdate1);
							document.form.intamo.value=Math.round(totintamt);
							document.form.com.value=0; 
						}
						else
						{
							alert("Pre Matured");
							var day=Math.round((accclodat-depdate)/(1000*60*60*24));
							//alert(day)
							//alert(dedbefday)
							if(dedbefday>=Number(day))
							{
								var totamo=Number(document.form.totamo.value);
								var tot=(totamo*agecomper)/100;
								document.form.com.value=Math.round(tot);
								document.form.intamo.value=0;
							}
							else
							{
								document.form.intamo.value=0;
								document.form.com.value=0;
							}
						}
					}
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
	document.form.trato.value="";
	var acc= document.getElementById("traaccnum");
	acc.options.length=0;
	//alert("hbjk");
	if(xmlhttp && typofpig && accnum && agenum)
	{ 
		xmlhttp.open("GET","pigoldbalfetch.php?accnum="+accnum+"&typofpig="+typofpig+"&agenum="+agenum,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200)
			{
				//alert(xmlhttp.responseText)						
				if(xmlhttp.responseText)
				{
					document.form.totamo.value=xmlhttp.responseText;
					matdat();
				}
				else if(xmlhttp.responseText=="")
				{
					//alert("No Transaction");
					document.form.totamo.value=0;							
				} 
			}
		}
		xmlhttp.send(null);
	}
}
function calgratotamo()
{
	 if(isNaN(document.form.totamo.value))
	 {
		 alert("Alphabates are not allowed");
		 document.form.totamo.value="";
		document.form.totamo.focus();
	 }
	  if(isNaN(document.form.intamo.value))
	 {
		 alert("Alphabates are not allowed");
		 document.form.intamo.value="";
		document.form.intamo.focus();
	 }
	  if(isNaN(document.form.com.value))
	 {
		 alert("Alphabates are not allowed");
		 document.form.com.value="";
		document.form.com.focus();
	 }
	  if(isNaN(document.form.mis.value))
	 {
		 alert("Alphabates are not allowed");
		 document.form.mis.value="";
		document.form.mis.focus();
	 }
	 var res=Number(document.form.totamo.value)+Number(document.form.intamo.value)-
	 Number(document.form.com.value)-Number(document.form.mis.value);
	 document.form.gratot.value=Math.round(res);					
}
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
	document.form.totamo.value="";
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	document.form.trato.value="";
	var acc= document.getElementById("traaccnum");
	acc.options.length=0;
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
var select3;
var select4;
function printaccnumnam()
{
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.accnum.value="";
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	var agenum=document.form.agenum.value;
	document.form.totamo.value="";
	document.form.trato.value="";
	var acc= document.getElementById("traaccnum");
	acc.options.length=0;
	var typofpig=document.form.typofpig.value;
			if(xmlhttp && typofpig && agenum)
			{ 
				 xmlhttp.open("GET","pigcloaccnumnamfetch.php?agenum="+agenum+
				 "&typofpig="+typofpig,true);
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
							}
					   }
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
	document.form.totamo.value="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.trato.value="";
	var acc= document.getElementById("traaccnum");
		acc.options.length=0;
			if(xmlhttp && typofpig && agenum && accnum)
			{ 
				 xmlhttp.open("GET","pigaccnamfetch.php?accnum="+accnum+
				 "&agenum="+agenum+"&typofpig="+typofpig,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						//alert(xmlhttp.responseText);
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.cusnam.value=data[0];
							document.form.cusid.value=data[3];
							document.getElementById("pho").src=data[1];
							document.getElementById("sig").src=data[2];
							var cusnam=document.form.cusnam.value;
							//caloldbal();
							document.form.blosta.value=data[1];
							checkblock();
							printcusid(cusnam);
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
function printagenam()
{
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.accnum.value="";
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	document.form.agenameng.value=""; 
	document.form.totamo.value="";
	var agenum=document.form.agenum.value;
	var typofpig=document.form.typofpig.value;
	document.form.trato.value="";
	var acc= document.getElementById("traaccnum");
						acc.options.length=0;
						var select33= document.getElementById("accnum");
						select33.options.length=0;
						select33.options[select33.options.length] = new Option("");
			if(xmlhttp && typofpig && agenum)
			{ 
				 xmlhttp.open("GET","pigagenamfetch.php?agenum="+agenum+
				 "&typofpig="+typofpig,true);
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
							document.form.mis.value=data[1];
							caloldbal();
							printaccnumnam();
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
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.accnum.value="";
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	document.form.agenum.value="";
	document.form.totamo.value="";
		var acc= document.getElementById("traaccnum");
						acc.options.length=0;
						var select33= document.getElementById("accnum");
						select33.options.length=0;
						select33.options[select33.options.length] = new Option("");
			if(xmlhttp && typofpig && agenameng)
			{ 
				 xmlhttp.open("GET","pigagenumfetch.php?agenameng="+agenameng+"&typofpig="
				 +typofpig,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						document.form.agenum.value=xmlhttp.responseText;
						//printmis();							
						caloldbal();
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
function printcusid(cusnam)
{
	if(document.form.accnum.value)
	{
		var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","sbaccnumfetch.php?cusnam="+cusnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						//alert(xmlhttp.responseText)
						if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText;						
								cusid=data;
								//alert(data);
							caloldbal();
						}
					}
				}
				xmlhttp.send(null);
		}					
	}
}
function printaccnum()
{
	//alert(cusid);
	var select3;
	var trato=document.form.trato.value;
	var accnum=document.form.accnum.value;
	var xmlhttp=newobject();
			if(xmlhttp && trato && cusid && accnum)
			{ 
				 xmlhttp.open("GET","traaccnumfetch.php?trato="+trato+
				 "&cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						select3= document.getElementById("traaccnum");
						select3.options.length=0;
						select3.innerHTML="";
						//alert(xmlhttp.responseText);
					    if(xmlhttp.responseText)
						{
							var t=0;
							var data=xmlhttp.responseText.split("||");
							if(data==0)
							{
							}
							else
							{
								for(var i=0;i<=(data.length)-2;i=i+1)
								{
									select3.options[select3.options.length] = new Option(data[i]);
								}
							}
						} 
					}	
				}
				xmlhttp.send(null);
			} 
}
function passbook()
{
	var agenum=document.form.agenum.value;
	var accnum=document.form.accnum.value;
	var typofpig=document.form.typofpig.value;
	var tradat=document.form.accclodat.value;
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
	mywin1.close();  */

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
		var msg=confirm('Do You Want To Close?');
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
<style>
body
{
	transform:scaleY(0.7);
	transform-origin: top;
}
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
					<font color="white" size="5">CLOSE PIGMY</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">  
<form name="form" method="POST" action="<?php $_PHP_SELF?>" id="form" onsubmit="return message();">
 <input type="hidden" name="blosta" />
<table style="width:65%;align:left;">

<tr>
<td><font color="red">*</font><font color="white">Account Closing Date</font><br>
<input type="date" name="accclodat" value="<?php echo $_SESSION["logdate"];?>" id="dat"
style="width:180px"></td>
<td><font color="red">*</font><font color="white">Voucher Number</font><br>
<input type="text" name="vounum" autocomplete="off" required size="18">
<input type="hidden" name="sta" />
</td>
<td>
<font color="red">*</font><font color="white">Pigmy Deposit Type</font><br>
<?php
$sql1="select pigdepeng from masterpigmy order by pigdepeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofpig"  required  onfocusout="printagenumnam()" style="width:270px;height:28">';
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
<td><font color="red">*</font><font color="white">Agent Name</font><br>
<select name="agenameng" id="agenameng" required onchange="printagenum()" style="height:28;width:200"/>
<option></option></select>
</td>
<td rowspan="4"   style="vertical-align:top">
<fieldset style="width:280px;margin:0px">
<legend align="center" style="font-weight:bold">
<button type="button" class="btn btn-info  btn-lg" onclick="showphoto()" style="font-size:16px;">Show Images</button>
</legend>
&nbsp; &nbsp; &nbsp;  Photo&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Signature<br>
<img src="" id="pho" style="width:100px; height:80px; float:left;margin-left:20px">

<img src="" id="sig" style="width:100px; height:80px; float:left;margin-left:20px">
</fieldset> 
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan=2>
<fieldset style="width:280px;"><legend style="font-size:15px;" align="center">Interest Calculation Till </legend>
<input type="radio" name="intcaltyp" value="1" checked onclick="printaccnam(document.getElementById('accnum').value)" /> Close Date &nbsp;
 <input type="radio" name="intcaltyp" value="2" onclick="printaccnam(document.getElementById('accnum').value)" /> Maturity Date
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

<td style="vertical-align:top">
<font color="red">*</font><font color="white">Account Number</font><br>
<select name="accnum" id="accnum" required onfocusout="printaccnam(this.value)" style="height:28;width:180"/>
<option></option></select>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset style="width:180px"><legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked id="cash" onclick="hidebox()" > Cash &nbsp;
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra <br>
 <input type="radio" name="traby" value="3" onclick="hidebox1()" > Transfer 
 </fieldset></td>
<td><font color="black" id="chenum"><font color="white">Check No</font><br>
<input type="text" name="chenum"  size="15" /><br>
<font id="tratypdep" color="black"><font color="red">*</font><font color="white">Deposit Type</font><br>
<?php
$sql2="select deptypeng from mastersb order by deptypeng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	echo '<select name="trato" id="trato" onfocusout="printaccnum()" style="width:200px;height:28">';
	echo'<option value=0> </option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
	?>
</font></td>
<td ><br><br><font id="accno" color="black"><font color="red">*</font><font color="white">Acc.No</font><br>
<select name="traaccnum" id="traaccnum" style="width:200px;height:28" onfocusout="
if( !(document.form.trato.value))
{
	alert('Choose Transfer Deposit Type');
	document.form.trato.focus();
}
else if(!document.form.traaccnum.value)
{
	alert('Choose Accout.No');
	document.form.trato.focus();
}" /></select>
</font></td>
<td>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3">
<font color="red">*</font><font color="white">Total Amount</font> &nbsp; &nbsp; &nbsp; &nbsp; 
<font color="red">*</font><font color="white">Interest Amount</font> &nbsp;  
<font color="red">*</font><font color="white">Comm Amt</font> &nbsp; &nbsp; 
<font color="red">*</font><font color="white">Misc </font>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<font color="red">*</font><font color="white">Grand Total</font><br>
<input type="text" name="totamo" autocomplete="off" required  size="10"/> &nbsp;
<input type="text" name="intamo" autocomplete="off" required  size="8"
onkeyup="calgratotamo()" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> /> &nbsp;  
<input type="text" name="com" autocomplete="off" size="5" onkeyup="calgratotamo()" required 
<?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> /> &nbsp; 
<input type="text" name="mis" autocomplete="off"    size="5" onkeyup="calgratotamo()"
required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> > &nbsp; 
<input type="text" name="gratot" autocomplete="off" size="10" readonly>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="white">Narration</font><br>
<textarea name="nar" rows="1" cols="15" autocomplete="off"   /></textarea>
</td>
<td colspan="2">
<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>"/>
<center><div id="statement"><font color="red">Customer Is Blocked</font></div></center><br>
</td>
</tr>

<tr>
<td colspan="4"><center><br><button class="btn btn-info btn-lg" style="font-size:20px;width:110px;height:55px" 
type="submit" id="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button  type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:55px"
onclick=" document.getElementById('form').reset();
var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	var tratypdep=document.getElementById('tratypdep');
	tratypdep.style.visibility='hidden';
	  var accno=document.getElementById('accno');
	accno.style.visibility='hidden'; 
	document.form.accclodat.focus();
	document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	var select2= document.getElementById('accnum');
						select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							
						var select2=document.getElementById('agenum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
					var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
		var save=document.getElementById('save');
		save.style.visibility = 'visible';		
	var select2=document.getElementById('agenameng');
			select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
 "><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
 <button type="button" class="btn btn-info btn-lg" style="font-size:18px;width:200px;height:65px" onclick="passbook()">
<span class="glyphicon glyphicon-print"><b> SHOW/PRINT<br>PASSBOOK</span></button>&nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:110px;height:55px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>

<br>
<table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table">
</table>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td colspan="5"><br>
<b>Deposit Date:<input type="text" name="depdat" size="9px"readonly /> &nbsp; &nbsp; 
Maturity Date: <input type="text" name="matdat" size="9px" readonly /><br> <br>
Days: <input type="text" name="pigday" size="6px" readonly /> &nbsp; &nbsp;  &nbsp; &nbsp;  &nbsp; &nbsp; 
Int%: <input type="text" name="intper" size="6px" readonly /><br><br>
<table id="interesttable" border="2" cellspacing="2" cellpadding="2" class="Blanktable" width="100%" >
<tr bgcolor="#C0C0C0">
<td><b>Sl.No</td>
<td><b>Date</td>
<td><b>Credit</td>
<td><b>Debit</td>
<td><b>Balance</td>
<td><b>Days</td>
<td><b>Interest</td>
</tr>
</table><br>
</td>
</tr>

</table>
</form></center>
</div>
</div>
</div>
</body>
</html>