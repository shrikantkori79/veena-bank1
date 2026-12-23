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
	$chenum=0;
	$debit=0;
	$traby=3;
	////////////////////////////////////Passing Officer///////////////////////////////////////
	if($_SESSION["allpasoffper"]==1)
	{
		/* $sql="insert into temp_sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod,traaccnum,
		traheanam)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debit."',
		'".$_POST['totvouamo']."','".$traby."','".$nar."','".$_POST['accclodat']."',
		'".$_POST['vounum']."','".$chenum."','".$_SESSION["username"]."','".$_SESSION["branchcode"]."','".$_POST['accnum']."',
		'".$_POST['typofterdep']."')";
		$result=mysqli_query($con,$sql); */
	}
	else
	{
		$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debit."',
		'".$_POST['totvouamo']."','".$traby."','".$nar."','".$_POST['accclodat']."',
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
//$witintper=$_POST['calint']+$_POST['extint1'];
$witintper=$_POST['calint'];

$sql11="select heanameng,heanamkan from masterhead where idno='2'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);

if(!empty($_POST['chenum']))
  $clochenum=$_POST['chenum'];
else
	$clochenum=0;

$cash1=0;
$contra1=0;
if($_POST['traby']==1)
	$cash1=1;
else if($_POST['traby']==2 || $_POST['traby']==3)
	$contra1=1;

////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{
	$casdat="1986-01-01";
	$sql1="insert into temp_deposittermnew(casdat,intdat,accnum,cernum,cusid,gurnam,relwitgur,nomnam,
	relwitnom,traby,offer,extintper,depamo,matdat,intper,matamo,misamo,typofterm,witdat,
	witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,opechenum,
	clochenum,opevounum,clovounum,joi,status,trato,traaccnum,cusnam) values('".$_POST['accclodat']."','".$casdat."','".$_POST['accnum']."','".$_POST['cernum']."',
	0,0,0,0,0,0,0,0,'".$_POST['depamo1']."','".$casdat."',0,0,0,'".$_POST['typofterdep']."','".$_POST['accclodat']."',
	'".$_POST['depamo1']."','".$_POST['traby']."','".$witintper."','".$_POST['totint']."','".$_SESSION['username']."',
	0,0,'".$_POST['sbint']."','".$nar."','".$_SESSION['branchcode']."',0,'".$clochenum."',0,'".$_POST['vounum']."',0,1,
	'".$sbaccnam."','".$sbaccno."','".$_POST['cusnam']."')";
	$result1=mysqli_query($con,$sql1);
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idno) from temp_deposittermnew where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////
	if($result1)
	echo "<script> alert('Transaction Is Passed to Passing Officer');</script>";
}
else
{
	$passta=3;
	$sql1="update deposittermnew set witdat='".$_POST['accclodat']."',witamo='".$_POST['depamo1']."',
	wittraby='".$_POST['traby']."',witintper='".$witintper."',witintamo='".$_POST['totint']."',
	witusenam='".$_SESSION['username']."',sbintamo='".$_POST['sbint']."',clochenum='".$clochenum."',
	nar='".$nar."',clovounum='".$_POST['vounum']."'
	where typofterm='".$_POST['typofterdep']."'
	and bracod='".$_SESSION['branchcode']."' and accnum='".$_POST['accnum']."'
	and cernum='".$_POST['cernum']."'";
	$result1=mysqli_query($con,$sql1);
	if($result1)
	echo "<script> alert('Term Deposit Closed Successfully');</script>";
}

if($result1)
{
	///////////Inserting into Casher Table//////////////////////////////////
	if($_POST['traby']==1)	//Cash
	{
		$amo=$_POST['depamo1'];
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_POST['accclodat']."',2,'".$_POST['typofterdep']."',0,'".$_POST['accnum']."','".$_POST['cernum']."',2,
		0,0,0,'".$amo."','".$_POST['totint']."',0,'".$_POST['sbint']."',0,0,'".$_POST['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
		,'".$ide."','".$passta."',8)";
		$result1=mysqli_query($con,$sql1);
	}
	else	///////////Inserting into Contra Table//////////////////////////////////
	{
		$amo=$_POST['depamo1'];
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`sbtyp`, `sbaccnum`,`traby`,`chenum`,`voutyp`) VALUES
			('".$_POST['accclodat']."',2,'".$_POST['typofterdep']."',0,'".$_POST['accnum']."','".$_POST['cernum']."',2,
				0,0,0,'".$amo."','".$_POST['totint']."',0,'".$_POST['sbint']."',0,0,'".$_POST['vounum']."',
				'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
				,'".$ide."','".$passta."'
			,'".$sbaccnam."','".$sbaccno."','".$_POST['traby']."','".$clochenum."',8)";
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
<script src="termcertificatenofetch.js"></script>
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
	 var sta=document.getElementById("sta");
	sta.style.visibility="hidden";
	 var per=document.getElementById("per");
	per.style.visibility="hidden";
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
   var select1;
   var select2;
   var select3;
   var cusid;
var phopat=new Array();
var sigpat=new Array();
//var deptyp=new Array();
function printaccnumandoff(typofterdep)
{	
	//var deptyp=1;
	empty();
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.getElementById("pho").src="";
	document.getElementById("sig").src="";
	 var sta=document.getElementById("sta");
	sta.style.visibility="hidden";
	 var per=document.getElementById("per");
	per.style.visibility="hidden";
	// check a radio button default as cash
	document.getElementById("cash").checked=true;
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden"; 
	select3= document.getElementById("cernum");
	select3.options.length=0;
						
	select2=document.getElementById("accnum");
	select2.options.length=0
	select2.options[select2.options.length] = new Option("");
	//Displaying Account Number
	if(xmlhttp && typofterdep )
			{ 
				 xmlhttp.open("GET","termcuslisfetch.php?typofterdep="+typofterdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						var  data=xmlhttp.responseText.split("||");
						if(xmlhttp.responseText)
						{
							for(var i=0;i<=(data.length)-2;i=i+2)
							{
								select2.options[select2.options.length] = new Option(data[i],data[i]);
							}
						}
						else if(data=="")
						{
							alert("No Accounts");
						} 
					}
				}
				xmlhttp.send(null);
		}
	
}
function printaccno()
{
	document.form.accnum.value="";
	var typofterdep=document.form.typofterdep.value;
	var cusnam=document.form.cusnam.value;
	var xmlhttp=newobject();
			if(xmlhttp  && typofterdep && cusnam)
			{ 
				var ref=4;
				 xmlhttp.open("GET","sbbalfetch1.php?cusnam="+cusnam+"&typofterdep="+typofterdep+"&ref="+ref,true);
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
					}	
				}
				xmlhttp.send(null);
			}	
}
function printcusnam(accnum)
{
	empty();
	document.getElementById("pho").src="";
	document.getElementById("sig").src="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	select3= document.getElementById("cernum");
						select3.options.length=0;
				//printcusid(cusnam);
				printcernum();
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
	printcertificateno();
}
function printbox()
{
	var chenum=document.getElementById("chenum");
	chenum.style.visibility="visible";
	//document.form.chenum.focus();
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden";
//document.form.nar.focus();	
}
function hidebox()
{
	//document.form.nar.focus();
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
	//document.form.nar.focus();
}
var sbintamo;
var totintamo;
function printdepdetandtradet()
{
	var cernum=document.form.cernum.value;
	empty();
	//document.form.cernum.focus();
if(cernum)
{
	var typofterdep=document.form.typofterdep.value;
	var accnum=document.form.accnum.value;
	
	var calint=document.form.calint.value;
	var sbintper=document.form.sbintper.value;
	var totint=document.form.totint.value;
	var sbint=document.form.sbint.value;
	var sbday=document.form.sbday.value;
	var totvouamo=document.form.totvouamo.value;
	if(xmlhttp && accnum && typofterdep)
			{ 
				 xmlhttp.open("GET","termperandtrafetch.php?typofterdep="+typofterdep+
				 "&accnum="+accnum+"&cernum="+cernum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
							var  data=xmlhttp.responseText.split("||");
							//alert(data);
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
							document.getElementById('depamo2').innerHTML=data[3];
							var matdat=new Date(data[1]);
								var staday=matdat.getUTCDate();
									var stamon=matdat.getUTCMonth()+1;
									var stayea=matdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var matdat1=staday+"/"+stamon+"/"+stayea;
							document.getElementById('matdat').innerHTML=matdat1;
							var intdat=new Date(data[2]);
								var staday=intdat.getUTCDate();
									var stamon=intdat.getUTCMonth()+1;
									var stayea=intdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var intdat1=staday+"/"+stamon+"/"+stayea;
							document.getElementById('intdat').innerHTML=intdat1;
							document.getElementById('matamo').innerHTML=data[14];
							document.getElementById('depint').innerHTML=data[4];
							document.getElementById('extint2').innerHTML=data[5];
							document.getElementById('nom').innerHTML=data[6];
							document.getElementById('rel').innerHTML=data[7];
							
							document.form.extint1.value=data[5];
							document.form.depamo1.value=data[3];
							
							var deptyp=data[15];
							document.form.calint.value=0;
	document.form.sbintper.value=0;
	document.form.totint.value=0;
	document.form.sbint.value=0;
	document.form.sbday.value=0;
	document.form.totvouamo.value=0;
	document.form.totday.value=0;
		
	//var matdat=new Date(document.getElementById('matdat').innerHTML);
	var accclodat=new Date(document.form.accclodat.value);
	//var intdat=new Date(document.getElementById('intdat').innerHTML);
	//var depdat=new Date(document.getElementById('depdat').innerHTML);
	var depdat1=data[0];//////////Deposit date
//alert(data[13]);	
if(data[13]>0)
{
	var loanum=JSON.parse(data[17]);
	var loanumlist="";
	for(var i=0;i<loanum.length;i++)
	{
		if(i>0)
			loanumlist=loanumlist+", "+loanum[i];
		else
			loanumlist=loanum[i];
	}
	alert("You have Loan Balance on this Term Deposit. Loan No: "+loanumlist);
	document.getElementById("form").reset();
	//alert(document.form.accclodat.value)
	//document.form.accclodat.focus();
	var select3= document.getElementById("cernum");
	select3.options.length=0;
	document.getElementById("pho").src="";
	document.getElementById("sig").src="";
}	
else
{	
	//document.form.traby.focus();
	if(accclodat<matdat)
	{
		//if(deptyp==1)
		//{
			alert("Account is not matured");
			//Displaying Total Days
			document.form.totday.value="";
			var totday=Math.round((accclodat-intdat)/(1000*60*60*24));
			document.form.totday.value=totday;
			document.form.sbday.value=0;
			//Displaying Statement
			var sta=document.getElementById("sta");
			sta.style.visibility="visible";
			var per=document.getElementById("per");
			per.style.visibility="visible";
			document.getElementById("per").innerHTML=data[9];
			
			//fetching a Term Deposit interest
		var slabno=0;
		if(accclodat>=intdat)
		var matday=Math.round((accclodat-intdat)/(1000*60*60*24));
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
							if(data1=="no")
							{
								alert("No Interest is set for this Cashdate");
								var terint=0;
							}
							else
							{
								var terint=data1;
							}
							//alert(terint)
								//Displaying  Claint
								if(Number(terint)>Number(data[9]))   //dedint
									document.form.calint.value=terint-data[9];
								else if(Number(terint)==0)
									document.form.calint.value=Number(data[4])+Number(data[5])-Number(data[9]); //dep%+ext%-ded%
								
								var totintper=document.form.calint.value;
			
								var totint=((totday*totintper*data[3])/36500).toFixed(2);
								if(deptyp==1)
								{
									document.form.totint.value=Math.round(totint);
									document.form.totvouamo.value=Math.round(totint)+Number(data[3]);
								}
								else
								{
									document.form.totvouamo.value=Number(data[3]);
									var intamount=Number(data[16])-Math.round(totint);
									if(intamount<0)
									{
										intamount=-(intamount);
										var intsta="Payable Interest: "+intamount;
									}
									else
										var intsta="Receivable Interest: "+intamount;
									document.getElementById("missta").innerHTML="MIS ACCOUNT==> Total Given Interest: "+data[16]+", Calculated Interest: "+Math.round(totint)+", "+intsta;
								}
					   }
					}
				}
				xmlhttp.send(null);
			}
		/*}
		else if(deptyp==2)
		{
			alert("MIS Account is not matured");
			document.form.totvouamo.value=document.getElementById('depamo2').innerHTML;
			//Displaying Statement
			var sta=document.getElementById("sta");
			sta.style.visibility="visible";
			var per=document.getElementById("per");
			per.style.visibility="visible";
			document.getElementById("per").innerHTML=0;
		}*/
		
	}
	else
	{
		if(deptyp==1)
		{
			alert("Account is Matured");
		//Displaying Total Days
		document.form.totday.value="";
		var totday=Math.round((matdat-intdat)/(1000*60*60*24));
		document.form.totday.value=totday;
		//Displaying SBdays
	var sbday=Math.round((accclodat-matdat)/(1000*60*60*24));
	document.form.sbday.value=sbday;
		if(sbday>data[10])
			document.form.sbintper.value=data[11];
		//Displaying Statement
		var sta=document.getElementById("sta");
		sta.style.visibility="hidden";
		var per=document.getElementById("per");
		per.style.visibility="hidden";
		//Displaying  Claint
		document.form.calint.value=data[4];
		
		var totintper=Number(document.form.calint.value)+Number(document.form.extint1.value);
		var totint=((totday*totintper*data[3])/36500).toFixed(2);
		document.form.totint.value=Math.round(totint);
		
		var sbintper=Number(document.form.sbintper.value);
		var sbint=((sbintper*sbday*data[3])/36500).toFixed(2);
		document.form.sbint.value=Math.round(sbint);
		sbintamo=document.form.sbint.value;
		var tot=Math.round(Number(totint)+Number(sbint));
		document.form.totvouamo.value=tot+Number(data[3]);
		}
		else if(deptyp==2)
		{
			alert("MIS Account is Matured");
			document.form.totvouamo.value=document.getElementById('depamo2').innerHTML;
			//Displaying Statement
			var sta=document.getElementById("sta");
			sta.style.visibility="hidden";
			var per=document.getElementById("per");
			per.style.visibility="hidden";
		}
		 
	}
	totintamo=document.form.totint.value;
						} 
						}
					}
				}
				xmlhttp.send(null);
		}	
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
								//alert("No Account");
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
//window.onload=window.history.forward(0);
function add()
{
	var typofterdep=document.form.typofterdep.value;
	if(isNaN(document.form.sbint.value))
	{
		alert("Alphabates Are Not Allowed");
		if(sbintamo && typofterdep)
			document.form.sbint.value=sbintamo;
		else
		{
			document.form.sbint.value="";
			document.form.sbint.focus();
		}
	}
	if(isNaN(document.form.totint.value))
	{
		alert("Alphabates Are Not Allowed");
		if(totintamo && typofterdep)
			document.form.totint.value=totintamo;
		else
		{
			document.form.totint.value="";
			document.form.totint.focus();
		}
	}
	document.form.totvouamo.value=(Number(document.form.depamo1.value)+Number(document.form.totint.value)
									+Number(document.form.sbint.value)).toFixed(2);
}
function empty()
{
	document.getElementById("missta").innerHTML="";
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
					<font color="white" size="5">CLOSE TERM DEPOSIT</font>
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
<td><font color="red">*</font><font color="white">Acc Closing Date</font><br>
<input type="date" name="accclodat" value="<?php echo $_SESSION['logdate'];?>" id="dat"
onfousout="printdepdetandtradet()" required style="width:180px"/></td>
<td ><font color="red">*</font><font color="white">Voucher No</font><br>
<input type="text" name="vounum" required autocomplete="off" size="15px"/>
<input type="hidden" name="sta" />
</td>
<td><font color="red">*</font><font color="white">TD Type</font><br>
<?php
$sql1="select terdepnameng from mastertermdeposite order by terdepnameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofterdep" onfocusout="printaccnumandoff(this.value)" required style="width:200px;height:28">';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<!---<td>Customer List<br>
<select name="cuslis" id="cuslis" multiple onfocusout="printaccnumandnam(this.value)" 
 size="2"></select>
</td>-->
<td style="vertical-align:top" rowspan="3">
<fieldset style="width:270px;margin:0px">
<legend align="center" style="font-size:20px;font-weight:bold"><button type="button" class="btn btn-info  btn-lg" onclick="showphoto()" style="font-weight:bold">Show Images</button></legend>
&nbsp; &nbsp;  Photo&nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; Signature<br>
<img src="" id="pho" style="width:90px; height:80px; float:left;margin-left:20px">
&nbsp; &nbsp; 
<img src="" id="sig" style="width:90px; height:80px; float:left;margin-left:20px">
</fieldset>
<center>
</td>
<td>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2" style="vertical-align:top">
<font color="red">*</font><font color="white">Customer Name / Customer ID</font><br>
<?php
include 'cusnam1.php';
?>
</td>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Account No</font><br>
<select name="accnum" id="accnum" required onfocusout="printcusnam(this.value)" style="height:28;width:200"/>
<option></option></select>
</td>
<td>
</td>
</tr>

<tr>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Certificate No</font><br>
<select name="cernum" id="cernum"  onfocusout="printdepdetandtradet()" required  style="width:180px;height:28;"></select>
</td>
<td><fieldset style="width:180px"><legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked id="cash" onclick="hidebox()" > Cash 
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra <br>
 <input type="radio" name="traby" value="3" onclick="hidebox1()" > Transfer 
 </fieldset>
</td>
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
<td>
</td>
 </tr>
 
 <tr><td>&nbsp; &nbsp; </td></tr>
 
 <tr>
 <td colspan="6" bgcolor="#303030">
 <font id="sta" color="red" size="3">THIS ACCOUNT IS NOT MATURED DEDUCTION INTEREST % IS </font>&nbsp; 
<font color="red" id="per" size="3"></font>
 </td>
 </tr>
 
 <tr  ><td colspan="6">
<center><div id="statement"><font color="red">Customer Is Blocked</font></div></center><br></td></tr>
 

<tr>
<td colspan="2">
<fieldset style="width:350px" >
<legend align="center" style="font-size:15px;">Transaction Detail</legend>
<table class="table" style="width:70%;align:left;margin-top:-3%">
<tr>
<td><font color="red">*</font>Total Days<br>
<input type="text" class="tradet" name="totday"  size="7"  <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}" required ></td>
<td ><font color="red">*</font>Withdraw Amt<br>
<input type="text" class="tradet" name="depamo1" size="7" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();} 
	document.form.totvouamo.value=(Number(document.form.depamo1.value)+Number(document.form.totint.value)
									+Number(document.form.sbint.value)).toFixed(2);"/></td>
									<td><font color="red">*</font>SB Days<br>
<input type="text" name="sbday" class="tradet" size="7px" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}" /></td>
</tr>
<script>
function cal()
{
	var totday=document.form.totday.value;
	var sbday=document.form.sbday.value;
	var totintper=Number(document.form.calint.value)+Number(document.form.extint1.value);
			var totint=((totday*totintper*document.form.depamo1.value)/36500).toFixed(2);
			document.form.totint.value=Math.round(totint);
			
			var sbintper=Number(document.form.sbintper.value);
		var sbint=((sbintper*sbday*document.form.depamo1.value)/36500).toFixed(2);
		document.form.sbint.value=Math.round(sbint);
		document.form.totvouamo.value=Math.round(totint)+Number(document.form.depamo1.value);+Math.round(sbint);
}
</script>
<tr>
<td><font color="red">*</font>Calc Int%<br>
<input type="text" name="calint" class="tradet" size="7px" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
cal();"/></td>

<td><font color="red">*</font>Extra Int%<br>
<input type="text" name="extint1" class="tradet" size="7px" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
cal();"/></td>
<td><font color="red">*</font>SB Int%<br>
<input type="text" name="sbintper" class="tradet" size="7px" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
cal();"/></td>
</tr>

<tr>
<td><font color="red">*</font>Total Interest<br>
<input type="text" name="totint" class="tradet" size="7px" onkeyup="add()" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
 /></td>
<td><font color="red">*</font>SB Interest<br>
<input type="text" name="sbint" class="tradet" size="7px" onkeyup="add()" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> /></td>
</tr>

<tr>
<td colspan="2"><font color="red">*</font>Total Voucher Amt<br>
<input type="text" name="totvouamo" class="tradet" size="7px" readonly  /></td>
<td ><font color="red">*</font>Narration<br>
<textarea rows="1" cols="10" class="tradet" name="nar"/></textarea></td>
</tr>
</table>
</fieldset>
</td>

<td colspan="3" style="vertical-align:top">
<fieldset style="width:280px;margin-left:10px">
<legend align="center" style="font-size:15px;">Deposit Detail</legend>
<table class="table" style="width:50%;align:left;margin-top:-3%">
<tr>
<td><font color="red">*</font>Dep Date<br>
<div class="border" name="depdat" id="depdat" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Dep Amt<br>
<div class="border" name="depamo2" id="depamo2" style="width:120px;background-color:#C0C0C0;"> &nbsp; </div></td>
<td><font color="red">*</font>Mat Date<br>
<div class="border" name="matdat" id="matdat" style="width:120px;background-color:#C0C0C0;"> &nbsp; </div></td>
</tr>

<tr>
<td><font color="red">*</font>Mat Amt<br>
<div class="border" name="matamo" id="matamo" style="width:120px;background-color:#C0C0C0;"> &nbsp; </div></td>
<td><font color="red">*</font>Dep Int%<br>
<div class="border" name="depint" id="depint" style="width:120px;background-color:#C0C0C0;"> &nbsp; </div></td>
<td><font color="red">*</font>Extra Int%<br>
<div class="border" name="extint2" id="extint2" style="width:120px;background-color:#C0C0C0;"> &nbsp; </div></td>
</tr>

<tr>
<td><font color="red">*</font>Int Date<br>
<div class="border" name="intdat" id="intdat" style="width:120px;background-color:#C0C0C0;"> &nbsp; </div></td>
<td ><font color="red">*</font>Nominee<br>
<div class="border" name="nom" id="nom" style="width:120px;background-color:#C0C0C0;"> &nbsp; </div></td>
<td ><font color="red">*</font>Relation<br>
<div class="border" name="rel" id="rel" style="width:120px;background-color:#C0C0C0;"> &nbsp; </div></td>
</tr>
</table>
</fieldset>
</td>
</tr>

<tr>
<td colspan="6"><br>
<center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit" 
name="save" id="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick=" document.getElementById('form').reset();
	document.form.accclodat.focus();
						var select1= document.getElementById('cernum');
						select1.options.length=0;
						var select2=document.getElementById('accnum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
	var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
		var save=document.getElementById('save');
		save.style.visibility = 'visible';
document.getElementById('pho').src='';
	document.getElementById('sig').src='';	
	var tratypdep=document.getElementById('tratypdep');
	tratypdep.style.visibility='hidden';
	  var accno=document.getElementById('accno');
	accno.style.visibility='hidden'; 
	var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	var chenum=document.getElementById('sta');
	chenum.style.visibility='hidden';
	var per=document.getElementById('per');
	per.style.visibility='hidden';
	var list=document.getElementsByClassName('border');
	for(var i=0;i<list.length;i++)
	{
		list[i].innerHTML='';
	}
	"/><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center><br>
<div id="missta" style="color:white"></div>
</td>

</td>
</tr>
</table>
</form>
</div>
</div>
</div>
</center>
</body>
</html>