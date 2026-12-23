<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
if((!empty($_POST["vounum"])) && ($_POST["sta"]==1))
{
	if(!empty($_POST['nar']))
		$nar=$_POST['nar'];
	else
		$nar=0;
	if(!empty($_POST['chenum']))
		$chenum=$_POST['chenum'];
	else
		$chenum=0;
	
	if(empty($_POST['trato']))
	$sbaccnam=0;
	else
	$sbaccnam=$_POST['trato'];

	if(empty($_POST['traaccnum']))
	$sbaccno=0;
	else
	$sbaccno=$_POST['traaccnum'];
	
if($_POST['traby']==3)
{
	$chenum1=0;
	$debit=0;
	$traby=3;
	////////////////////////////////////Passing Officer///////////////////////////////////////
	if($_SESSION["allpasoffper"]==1)
	{
		/* $sql="insert into temp_sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debit."',
		'".$_POST['totvouamo']."','".$traby."','".$nar."','".$_POST['clodat']."',
		'".$_POST['vounum']."','".$chenum1."','".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
		$result=mysqli_query($con,$sql); */
	}
	else
	{
		$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debit."',
		'".$_POST['totvouamo']."','".$traby."','".$nar."','".$_POST['clodat']."',
		'".$_POST['vounum']."','".$chenum1."','".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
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

////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{
	$casdat="1986-01-01";
	$witintper=$_POST['calint'];
	$sql1="insert into temp_depositfdnew(casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,
	traby,offer,extintper,depamo,matdat,intper,matamo,typoffd,opevounum,witamo,wittraby,witintper,
	witintamo,witusenam,creusenam,sbintamo,nar,proamo,bracod,deptyp,witdat,clovounum,opechenum,
	clochenum,joi,status,trato,traaccnum,cusnam)
	values('".$_POST['clodat']."','".$casdat."','".$_POST['accnum']."','".$_POST['cernum']."'
	,0,0,0,0,0,0,0,0,0,'".$casdat."',0,0,'".$_POST['typoffd']."',
	0,'".$_POST['witamo']."','".$_POST['traby']."','".$witintper."','".$_POST['intamo']."',
	'".$_SESSION['username']."',0,'".$_POST['sbint']."','".$nar."',0,'".$_SESSION["branchcode"]."',0,
	'".$_POST['clodat']."','".$_POST['vounum']."',0,'".$chenum."',0,1,'".$sbaccnam."','".$sbaccno."','".$_POST['cusnam']."')";
	$result1=mysqli_query($con,$sql1);
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idno) from temp_depositfdnew where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////
	if($result1)
	echo "<script>alert('Transaction Is Passed to Passing Officer');</script>";
}
else
{
	$passta=3;
	$witintper=$_POST['calint'];
	$sql1="update depositfdnew set witdat='".$_POST['clodat']."',witamo='".$_POST['witamo']."',
	wittraby='".$_POST['traby']."',witintper='".$witintper."',witintamo='".$_POST['intamo']."',
	witusenam='".$_SESSION['username']."',sbintamo='".$_POST['sbint']."',nar='".$nar."',
	clovounum='".$_POST['vounum']."',clochenum='".$chenum."'
	where typoffd='".$_POST['typoffd']."'
	and bracod='".$_SESSION['branchcode']."' and accnum='".$_POST['accnum']."'
	and cernum='".$_POST['cernum']."'";
	$result1=mysqli_query($con,$sql1);
	if($result1)
	echo "<script> alert('FD Withdrawal is Successfully');</script>";
}
if($result1)
{
	//echo "<script> alert('FD Withdrawal is Successfully');</script>";
	
	///////////Inserting into Casher Table//////////////////////////////////
	$amo=$_POST['witamo'];
	if($_POST['traby']==1)	//Cash
	{
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_POST['clodat']."',2,'".$_POST['typoffd']."',0,'".$_POST['accnum']."','".$_POST['cernum']."',2,
		0,0,0,'".$amo."','".$_POST['intamo']."',0,'".$_POST['sbint']."',0,0,'".$_POST['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
		,'".$ide."','".$passta."',9)";
		$result1=mysqli_query($con,$sql1);
	}
	else	///////////Inserting into Contra Table//////////////////////////////////
	{
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`sbtyp`, `sbaccnum`,`traby`,`chenum`,`voutyp`) VALUES
			('".$_POST['clodat']."',2,'".$_POST['typoffd']."',0,'".$_POST['accnum']."','".$_POST['cernum']."',2,
			0,0,0,'".$amo."','".$_POST['intamo']."',0,'".$_POST['sbint']."',0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
			,'".$ide."','".$passta."'
			,'".$sbaccnam."','".$sbaccno."','".$_POST['traby']."','".$chenum."',9)";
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
?>
<html>
<head>
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="name&idfetch.js"></script>
<script src='header.js'></script>
<script src='place.txt'></script>
<script>
window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
		var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden"; 
	var table=document.getElementById("table");
	table.style.visibility="hidden";
	 var sta=document.getElementById("sta");
	sta.style.visibility="hidden";
	 var per=document.getElementById("per");
	per.style.visibility="hidden";
			var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
	window.history.forward(0);
	document.form.clodat.focus();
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
var xmlhttp=newobject();
var data;
var select2;
var select1;
var phopat=new Array();
var sigpat=new Array();
var cusid;
function printaccnumnam(typoffd)
{
	empty();
	document.form.cusnam.value="";
	document.form.cusid.value="";
	select2=document.getElementById("accnum");
	select2.options.length=0
	select2.options[select2.options.length] = new Option("");
	if(xmlhttp && typoffd)
			{ 
				 xmlhttp.open("GET","fdaccnumnamfetch.php?typoffd="+typoffd,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						data=xmlhttp.responseText.split("||");
				        if(xmlhttp.responseText)
						{
							//var t=0;
							//var selarr=new Array();
							for(var i=0;i<=(data.length)-2;i++)
							{
								//selarr[t]=data[i]+"->"+data[i+1];
								select2.options[select2.options.length] = new Option(data[i],data[i]);
								/* phopat[t]=data[i+2];
								sigpat[t]=data[i+3];
								t++; */
							}
							/* selarr.sort((a,b)=>a.localeCompare(b));
							 for(var k=0;k<(selarr.length);k++)
							{
								select1.options[select1.options.length] = new Option(selarr[k],selarr[k]);
							} */
						}
						else if(data=="")
						{
							alert("No FDs");
						} 
					}
				}
				xmlhttp.send(null);
		}
}
function printaccholnam()
{
	empty();
	document.getElementById("pho").src="";
	document.getElementById("sig").src="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	var select3= document.getElementById("cernum");
						select3.options.length=0;
	 if(document.form.accnum.value)
	printcernum();
}
/* function printaccnumandnam()
{
	empty();
	document.getElementById("pho").src="";
	document.getElementById("sig").src="";
	var select=document.form.cuslis.value;
	//alert(select2.options[i].value);
		document.form.cusnam.value="";
		document.form.accnum.value="";
		if(select)
		{
			var spl=select.split("->");
			document.form.accnum.value=spl[1];
			document.form.cusnam.value=spl[0];
		}
	// check a radio button default as cash
	document.getElementById("cash").checked=true;
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden"; 
	//Displaying Account Number
	//printcusid(cusnam);
	if(document.form.accnum.value)
	printcernum();
} */
function printaccno()
{
	document.form.accnum.value="";
	var typoffd=document.form.typoffd.value;
	var cusnam=document.form.cusnam.value;
	var xmlhttp=newobject();
			if(xmlhttp  && typoffd && cusnam)
			{ 
				var ref=5;
				 xmlhttp.open("GET","sbbalfetch1.php?cusnam="+cusnam+"&typoffd="+typoffd+"&ref="+ref,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText)
						{
							//alert(xmlhttp.responseText);
							var data1=xmlhttp.responseText.split("||");
							document.form.accnum.value=data1[0];
						}
						else 
						{
							/* alert("No Account");
							document.form.cusnam.value="";
							document.form.cusnam.focus(); */
							empty();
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
						if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText;						
								cusid=data;
								//alert(data);
							//printcernum();
						}
					}
				}
				xmlhttp.send(null);
		}
							
	}
}
function printcernum()
{
	var select3;
	var typoffd=document.form.typoffd.value;
	var accnum=document.form.accnum.value;
	if(xmlhttp && typoffd && accnum)
			{ 
				 xmlhttp.open("GET","fdcernofetch.php?typoffd="+typoffd+
				 "&accnum="+accnum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						 select3= document.getElementById("cernum");
						select3.options.length=0;
						var options="";
						//alert(xmlhttp.responseText)
							var  data=xmlhttp.responseText.split("||");
				        if(xmlhttp.responseText)
						{
							document.form.cusnam.value=data[2];
							document.form.cusid.value=data[3];
							for(var i=4;i<=(data.length)-2;i++)
							{
								select3.options[select3.options.length] = 
								new Option(data[i],data[i]);
							}
							var cusnam=document.form.cusnam.value;
							if(Number(data[0])==1)
						   {
								var save=document.getElementById('save');
								save.style.visibility = 'hidden';
								$(document).keypress(
								  function(event)
								  {
									if (event.which == '13' && Number(data[0])==1)
									{
									  event.preventDefault();
									}
									else if(event.which == '13')
									{
										$this.off("submit.my-namespace").trigger("submit");
									}
								});
								var sta=document.getElementById('statement');
								sta.style.visibility = 'visible';
							}
							else 
							{
								var save=document.getElementById('save');
								save.style.visibility = 'visible';
								var sta=document.getElementById('statement');
								sta.style.visibility = 'hidden';
							}
							printcusid(cusnam);
						} 
					}
				}
				xmlhttp.send(null);
		}
	
}
function printaccnum()
{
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
var sbintamo;
var totintamo;
function printdepdetandtradet()
{
	empty();
	var cernum=document.form.cernum.value;
if(cernum)
{
	var typoffd=document.form.typoffd.value;
	var accnum=document.form.accnum.value;
	
	var calint=document.form.calint.value;
	var sbintper=document.form.sbintper.value;
	var sbint=document.form.sbint.value;
	var sbday=document.form.sbday.value;
	var totvouamo=document.form.totvouamo.value;
	var clodat=document.form.clodat.value;
	if(xmlhttp && accnum && typoffd)
			{ 
				 xmlhttp.open("GET","fdperandtrafetch.php?typoffd="+typoffd+
				 "&accnum="+accnum+"&cernum="+cernum+"&clodat="+clodat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
							var  data=xmlhttp.responseText.split("||");
							//alert(data);
							//alert(xmlhttp.responseText)
				        if(xmlhttp.responseText)
						{
							var depdat=new Date(data[0]);
								var staday=depdat.getUTCDate();
									var stamon=depdat.getUTCMonth()+1;
									var stayea=depdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var depdat1=staday+"/"+stamon+"/"+stayea;
							document.getElementById('depdat').innerHTML=depdat1;
							var prodat=new Date(data[1]);
								var staday=prodat.getUTCDate();
									var stamon=prodat.getUTCMonth()+1;
									var stayea=prodat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var prodat1=staday+"/"+stamon+"/"+stayea;
							document.getElementById('prodat').innerHTML=prodat1;
							var matdat=new Date(data[2]);
								var staday=matdat.getUTCDate();
									var stamon=matdat.getUTCMonth()+1;
									var stayea=matdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var matdat1=staday+"/"+stamon+"/"+stayea;
							document.getElementById('matdat').innerHTML=matdat1;
							document.getElementById('depamo').innerHTML=Number(data[3]).toFixed(2);
							//document.getElementById('proamo').innerHTML=Math.round(Number(data[4]));
							document.getElementById('proamo').innerHTML=Number(data[4]).toFixed(2);
							document.getElementById('matamo').innerHTML=Number(data[5]).toFixed(2);
							document.getElementById('depint').innerHTML=data[6];
							document.getElementById('extint2').innerHTML=data[7];
							document.getElementById('dedint').innerHTML=data[11];
							document.getElementById('nom').innerHTML=data[8];
							document.getElementById('relcus').innerHTML=data[15];
							document.getElementById('gua').innerHTML=data[9];
							
							var deptyp=data[10];
							//alert(data[14]);
							document.form.extint1.value=data[7];
							document.form.calint.value=0;
							document.form.sbintper.value=0;
							document.form.sbint.value=0;
							document.form.sbday.value=0;
							document.form.totvouamo.value=0;
							document.form.witamo.value=0;
							document.form.intamo.value=0;
		
	//var matdat=new Date(document.getElementById('matdat').innerHTML);
	var accclodat=new Date(document.form.clodat.value);
	//var depdat=new Date(document.getElementById('depdat').innerHTML);
	var depdat1=data[0];////////////Deposit date
//alert(data[14]);	
if(data[14]>0)
{
	var loanum=JSON.parse(data[16]);
	//alert(loanum);
	var loanumlist="";
	for(var i=0;i<loanum.length;i++)
	{
		if(i>0)
			loanumlist=loanumlist+", "+loanum[i];
		else
			loanumlist=loanum[i];
	}
	alert("You have Loan Balance on this Fixed Deposit. Loan No: "+loanumlist);
	document.getElementById("form").reset();
	select3= document.getElementById("cernum");
	select3.options.length=0;
	/* select1= document.getElementById("cuslis");
	select1.options.length=0;  */
	document.getElementById("pho").src="";
	document.getElementById("sig").src="";
}	
else
{	
	if(accclodat<matdat)
	{
		alert("Account is not matured");
		//Displaying withdrawal amount
		document.form.witamo.value=document.getElementById('proamo').innerHTML;
		document.form.sbday.value=0;
		//Displaying Statement
		var sta=document.getElementById("sta");
		sta.style.visibility="visible";
		var per=document.getElementById("per");
		per.style.visibility="visible";
		document.getElementById("per").innerHTML=document.getElementById('dedint').innerHTML;
		
		//fetching a Term Deposit interest
		var slabno=0;
		if(accclodat>=depdat)
		var matday=Math.round((accclodat-depdat)/(1000*60*60*24));
							if(matday>0 && matday<=15)
								slabno=1;
							else if(matday>=16 && matday<=30)
									slabno=2;
							else if(matday>=31 && matday<=45)
								slabno=3;
							else if(matday>=46 && matday<=90)
									slabno=4;
							else if(matday>=91 && matday<=180)
									slabno=5;
							else if(matday>=181 && matday<=365)
									slabno=6;
							else if(matday>=366 && matday<=547)
									slabno=7;
							else if(matday>=548 && matday<=730)
									slabno=8;
							else if(matday>=731 && matday<=1095)
									slabno=9;
							else if(matday>=1096 && matday<=1460)
									slabno=10;
							else if(matday>=1461)
									slabno=11;
	//alert(matday);
		if(xmlhttp)
			{ 
				//var typofterdep="TD";
				//alert(slabno)
				 xmlhttp.open("GET","fdtermintfetch.php?depdat1="+depdat1+
				 "&slabno="+slabno,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
							var data1=xmlhttp.responseText;
							//alert(xmlhttp.responseText);
							if(data1=="no")
							{
								alert("No Interest is set for this Cashdate");
								var terint=0;
							}
							else
							{
								var terint=data1;
							}
								//Displaying  Claint
								if(Number(terint)>Number(data[11]))   //dedint
									document.form.calint.value=terint-data[11];
								else if(Number(terint)==0)
									document.form.calint.value=Number(data[6])+Number(data[7])-Number(data[11]);
								
								var totintper=document.form.calint.value;
								var terintamo=((matday*totintper*data[3])/36500).toFixed(2);
						}
		
		if(Number(document.getElementById('proamo').innerHTML)>(terintamo+Number(data[3])))
			//alert(document.form.proamo.value);
			intamo=((Number(terintamo)+Number(data[3]))-Number(document.getElementById('proamo').innerHTML));
		else
			//intamo=Number(document.getElementById('proamo').innerHTML)-Number(data[3]);
		intamo=((Number(terintamo)+Number(data[3]))-Number(document.getElementById('proamo').innerHTML));
		document.form.intamo.value=Math.round(Number(intamo));
		//document.form.intamo.value=Number(intamo).toFixed(2);
		document.form.totvouamo.value=(Number(document.form.intamo.value)+Number(document.form.sbint.value)
										+Number(document.form.witamo.value)).toFixed(2); 
					  document.form.matday.value=matday; 

					}
				}
				xmlhttp.send(null);
			}	
	}
	else
	{
		alert("Account is Matured");
		var matday=Math.round((matdat-depdat)/(1000*60*60*24));
		document.form.matday.value=matday; 
		//Displaying withdrawal amount
		document.form.witamo.value=document.getElementById('proamo').innerHTML;
		//Displaying SBdays
			var sbday=Math.round((accclodat-matdat)/(1000*60*60*24));
			document.form.sbday.value=sbday;
		if(sbday>data[12])
			document.form.sbintper.value=data[13];
		//Displaying Statement
		var sta=document.getElementById("sta");
		sta.style.visibility="hidden";
		var per=document.getElementById("per");
		per.style.visibility="hidden";
		//Displaying  Claint
		document.form.calint.value=document.getElementById('depint').innerHTML;
		
		var intamo=Number(document.getElementById('matamo').innerHTML)-Number(document.getElementById('proamo').innerHTML)
		document.form.intamo.value=Number(intamo).toFixed(2);
		
		var sbintper=Number(document.form.sbintper.value);
		var sbint=((sbintper*sbday*data[3])/36500).toFixed(2);
		document.form.sbint.value=Math.round(Number(sbint));
		var tot=Number(intamo)+Number(sbint);
		document.form.totvouamo.value=(tot+Number(document.form.witamo.value)).toFixed(2);
	} 
	sbintamo=document.form.sbint.value;
	totintamo=document.form.intamo.value;
						} 
						}
					}
				}
				xmlhttp.send(null);
		}	
}
}
function prodet()
{
	var typoffd=document.form.typoffd.value;
	var accnum=document.form.accnum.value;
	var cernum=document.form.cernum.value;
	
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	if(xmlhttp && typoffd && accnum && cernum)
	{ 
		xmlhttp.open("GET","witfdprodetfetch.php?accnum="+accnum
		+"&typoffd="+typoffd+"&cernum="+cernum,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200)
			{
				//alert(xmlhttp.responseText);
				data1=JSON.parse(xmlhttp.responseText);
							 var table=document.getElementById("table");
							var rowcount=table.rows.length;
							var cnt1=1;
							var bal=0;
							for(var i=0;i<data1.length;i++)
							{
							var row=table.insertRow(cnt1);
							var cell1=row.insertCell(0);
							cell1.innerHTML=cnt1;
							var cell1=row.insertCell(1);
							var casdat=new Date(data1[i][0]);
								var staday=casdat.getUTCDate();
									var stamon=casdat.getUTCMonth()+1;
									var stayea=casdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var dat2=staday+"/"+stamon+"/"+stayea;
							cell1.innerHTML=dat2;
							var cell2=row.insertCell(2);
							cell2.innerHTML=typoffd;
							var cell4=row.insertCell(3);cell4.style.textAlign="right";
							cell4.innerHTML=Number(data1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							var cell5=row.insertCell(4);cell5.style.textAlign="right";
							cell5.innerHTML=Number(data1[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							var cell6=row.insertCell(5);cell6.style.textAlign="right";
							cell6.innerHTML=Number(data1[i][1]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							var cell6=row.insertCell(6);
							cell6.innerHTML=data1[i][4];
							cnt1++;
							}
//////////////Printing///////////////////////////
	var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="6"><b>Provision Detail</font></center><br>');
	mywin.document.write('<center><font size="2"><b>Branch Name: '+document.form.branam.value+'</font></center>');
	mywin.document.write('<hr>');
	mywin.document.write('<p style="margin-left:80px;"><b>Account No:</b>'+document.form.accnum.value+'<br>');
	mywin.document.write('<b>Accounter Name:</b>'+document.form.cusnam.value+'<br>');
	mywin.document.write('<b>Certficate No:</b>'+document.form.cernum.value+'<br>');
		//mywin.document.write('<b>Branch Code:</b>'+data1[0][5]+'</p>');
	mywin.document.write('<p style="margin-left:80px;">'+table.outerHTML+'</p');

	var table=document.getElementById("table");
	table.style.visibility="hidden";

	/* mywin.print();
	mywin.close(); */

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}  							
							
			}
		}
		xmlhttp.send(null);
	}
}
function add()
{
	var typoffd=document.form.typoffd.value;
	if(isNaN(document.form.sbint.value))
	{
		alert("Alphabates Are Not Allowed");
		if(sbintamo && typoffd)
			document.form.sbint.value=sbintamo;
		else
		{
			document.form.sbint.value="";
			document.form.sbint.focus();
		}
	}
	if(isNaN(document.form.intamo.value))
	{
		alert("Alphabates Are Not Allowed");
		if(totintamo && typoffd)
			document.form.intamo.value=totintamo;
		else
		{
			document.form.intamo.value="";
			document.form.intamo.focus();
		}
	}
	document.form.totvouamo.value=(Number(document.form.witamo.value)+Number(document.form.intamo.value)
									+Number(document.form.sbint.value)).toFixed(2);
}
function empty()
{
	document.form.trato.value="";
	var acc= document.getElementById("traaccnum");
						acc.options.length=0;
	var list=document.getElementsByClassName("border");
	for(var i=0;i<list.length;i++)
	{
		list[i].innerHTML="";
	}
	var list1=document.getElementsByClassName("tradet");
	for(var i=0;i<list1.length;i++)
	{
		list1[i].value="";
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
		var msg=confirm('Do You Want To Withdraw?');
		if(msg)
		{
			document.form.sta.value=1;
			//alert(document.form.sta.value);
		}
		else
		{
			alert("You Have Cancled");
			document.form.sta.value=2;
		}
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
function displayname(name)
{
	document.getElementById('cusnam').setAttribute('title',name);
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
					<font color="white" size="5">WITHDRAWAL FD</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">     			  
<form name="form" id="form" action="<?php $_PHP_SELF ?>" method="POST" 
onsubmit="return message();">
<table style="width:10%;align:left">
<tr>
<td><font color="red">*</font><font color="white">Closing Date</font><br>
<input type="date" name="clodat" value="<?php echo $_SESSION["logdate"];?>"  id="dat"
style="width:180px"></td>
<td><font color="red">*</font><font color="white">Voucher No</font><br>
<input type="text" name="vounum" autocomplete="off" required size="15" >
<input type="hidden" name="sta" />
</td>
<td><font color="red">*</font><font color="white">FD Type</font><br>
<?php
$sql1="select fixdepnameng from masterfd order by fixdepnameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typoffd"  required onfocusout="printaccnumnam(this.value)" style="width:200px;height:28">';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?></td>
<!--<td>Customer List<br>
<select name="cuslis" id="cuslis" multiple onfocusout="printaccnumandnam()" 
autocomplete="off" size="2" style="width:120px"></select>
</td>--->
<td rowspan="4">
<fieldset style="width:240px;margin:5px">
<legend align="center" style="font-size:20px;font-weight:bold"><button type="button" class="btn btn-info  btn-lg" onclick="showphoto()" style="font-weight:bold">Show Images</button></legend>
&nbsp; &nbsp;  Photo  &nbsp; &nbsp; &nbsp; Signature<br>
<img src="" id="pho" style="width:100px; height:80px; float:left;margin-left:5px">
<img src="" id="sig" style="width:100px; height:80px;">
</fieldset>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2">
<font color="red">*</font><font color="white">Customer Name / Customer ID</font><br>
<?php
include 'cusnam1.php';
?>
</td>
<td><font color="red">*</font><font color="white">Account Number</font><br>
<select name="accnum" id="accnum" required onfocusout="printaccholnam(this.value)" style="height:28;width:200"/>
<option></option></select>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Certificate Number</font><br>
<select name="cernum" id="cernum" style="width:180px;height:28;" onfocusout="printdepdetandtradet()" required>
</select>
</td>
<td ><fieldset style="width:80%"><legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked id="cash" onclick="hidebox()"> Cash 
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra <br>
 <input type="radio" name="traby" value="3" onclick="hidebox1()" > Transfer 
 </fieldset></td>
<td>
<font id="chenum" color="black"><font color="white">Check.No</font><br>
<input type="text" name="chenum"  size="10" /> &nbsp; <br>  
<font id="tratypdep" color="black"><font color="red">*</font><font color="white">Deposit Type</font><br>
<?php
$sql2="select deptypeng from mastersb order by deptypeng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	echo '<select name="trato" id="trato" style="width:190px;height:28"  onfocusout="printaccnum()" >';
	echo'<option value=0> </option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
	?>
</font></td>
<td><br><br>
<font id="accno" color="black"><font color="red">*</font><font color="white">Acc.No</font><br>
<select name="traaccnum" id="traaccnum" style="width:190px;height:28" onfocusout="
if( !(document.form.trato.value))
{
	alert('Choose Transfer Deposit Type');
	document.form.trato.focus();
}
else if(!document.form.traaccnum.value)
{
	alert('Choose Accout.No');
	document.form.trato.focus();
}"/></select>
</font></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="6" bgcolor="#303030">
<font id="sta" color="red" size="3">THIS ACCOUNT IS NOT MATURED DEDUCTION INTEREST % IS </font>&nbsp; 
<font color="red" id="per" size="3"></font></td>
</tr>

 <tr  ><td colspan="6">
<center><div id="statement"><font color="red">Customer Is Blocked</font></div></center><br></td></tr>

<tr>
<td colspan="2" style="vertical-align:top">
<fieldset style="width:100%;margin-left:0px">
<legend align="center" style="font-size:15px;font-weight:bold">Transaction Detail</legend>
<table class="table" style="width:50%;align:left">
<tr>
<td><font color="red">*</font>Withdraw Amt <br>
<input type="text" class="tradet" name="witamo" size="10" autocomplete="off" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
		document.form.totvouamo.value=(Number(document.form.witamo.value)+Number(document.form.intamo.value)
									+Number(document.form.sbint.value)).toFixed(2);
"></td>
<td><font color="red">*</font>Calc Int%<br>
<input type="text" class="tradet" name="calint" size="10" autocomplete="off" <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
cal();"></td>
<td><font color="red">*</font>Ext Int%<br>
<input type="text" class="tradet" name="extint1" size="10"required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?>  
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
cal();"/></td>
</tr>
<script>
function cal()
{
	var sbday=document.form.sbday.value;
			
			var sbintper=Number(document.form.sbintper.value);
		var sbint=((sbintper*sbday*document.form.witamo.value)/36500).toFixed(2);
		document.form.sbint.value=Math.round(sbint);
		document.form.totvouamo.value=Math.round(totint)+Number(document.form.witamo.value);+Math.round(sbint);
}
</script>
<tr>
<td colspan="3"><font color="red">*</font>SB Days  &nbsp; &nbsp; <font color="red">*</font>SB Int% &nbsp; 
<font color="red">*</font>SB Int Amt   <font color="red">*</font>Maturity Days <br>
<input type="text" class="tradet" name="sbday" size="3" autocomplete="off" <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}">
&nbsp; &nbsp; &nbsp;
<input type="text" class="tradet" name="sbintper" size="3" autocomplete="off" <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?>  
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
cal();">&nbsp; &nbsp;
<input type="text" class="tradet" name="sbint" size="5" autocomplete="off" onkeyup="add()" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?>>
&nbsp; &nbsp;  <input type="text" class="tradet" name="matday" size="3" readonly >
</td>
</tr>

<tr>
<td ><font color="red">*</font>Interest Amt<br>
<input type="text" class="tradet" name="intamo" size="10" autocomplete="off" onkeyup="add()" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
></td>
<td ><font color="red">*</font>Tot Vou Amt<br>
<input type="text" class="tradet" name="totvouamo" size="10" autocomplete="off" readonly></td>
<td><font color="red">*</font>Narration<br>
<textarea cols="10" class="tradet" rows="1" name="nar" autocomplete="off" ></textarea></td>
</tr>
</table>
</fieldset>
</td>

 <td  style="vertical-align:top" colspan="4">
<fieldset style="width:350px;margin-left:5px">
<legend align="center" style="font-size:15px;font-weight:bold">Deposit Detail</legend>
<table class="table" style="width:10%;align:left">
<tr>
<td><font color="red">*</font>Dep Date <br>
<div class="border" name="depdat" id="depdat" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Prov Date <br>
<div class="border" name="prodat" id="prodat" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Mat Date <br>
<div class="border" name="matdat" id="matdat" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>

<tr>
<td><font color="red">*</font>Dep Amt<br>
<div class="border" name="depamo" id="depamo" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Prov Amt<br>
<div class="border" name="proamo" id="proamo" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Mat Amt<br>
<div class="border" name="matamo" id="matamo" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>

<tr>
<td><font color="red">*</font>Dep Int%<br>
<div class="border" name="depint" id="depint" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td ><font color="red">*</font>Extra Int%<br>
<div class="border" name="extint2" id="extint2" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td ><font color="red">*</font>Ded Int%<br>
<div class="border" name="dedint" id="dedint" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>

<tr>
<td ><font color="red">*</font>Nominee<br>
<div class="border" name="nom" id="nom" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Rel with Cus<br>
<div class="border" name="relcus" id="relcus" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td ><font color="red">*</font>Guardian<br>
<div class="border" name="gua" id="gua" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>">
</td>
</tr>
</table>
</fieldset>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="5">
<center>
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit" name="save" id="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick=" document.getElementById('form').reset();
empty();
	document.form.clodat.focus();
	var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
		var save=document.getElementById('save');
		save.style.visibility = 'visible';
						var select1= document.getElementById('cernum');
						select1.options.length=0;
						var select2=document.getElementById('accnum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
	var tratypdep=document.getElementById('tratypdep');
	tratypdep.style.visibility='hidden';
	  var accno=document.getElementById('accno');
	accno.style.visibility='hidden'; 
document.getElementById('pho').src='';
	document.getElementById('sig').src='';	
	var sta=document.getElementById('sta');
	sta.style.visibility='hidden';
	 var per=document.getElementById('per');
	per.style.visibility='hidden';
	"/><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
<button type="button" onclick="prodet()" class="btn btn-info btn-lg" ><b>Provision Detail</button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center>

<br>
<center><table border="1" cellspacing="0" cellpadding="0" class="Blanktable" width="600px" 
id="table">
<tr>
<td><b>Sl.No</b></td>
<td><b>Provision Date</b></td>
<td><b>FD Name</b></td>
<td><b>Old Amt</b></td>
<td><b>Int Amt<//b></td>
<td><b>Provision Amt</b></td>
<td><b>Create User Name</b></td>
</tr>
</table>
</td>
</tr>

</table>
</form>
</div>
</div>
</div>
</body>
</html>