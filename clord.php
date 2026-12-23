<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
if((!empty($_POST['vounum'])) && ($_POST["sta"]==1))
{
	$sql11="select heanameng,heanamkan from masterhead where idno='2'";
	$result11=mysqli_query($con,$sql11);
	$res11=mysqli_fetch_array($result11);

	if(!empty($_POST['nar']))
		$nar=$_POST['nar'];
	else
		$nar=0;
	
	if (empty($_POST['chenum']))
			$chenum=0;
		else
			$chenum=$_POST['chenum'];
		
		if (empty($_POST['trato']))
			$trato=0;
		else
			$trato=$_POST['trato'];
		
		if (empty($_POST['traaccnum']))
			$traaccnum=0;
		else
			$traaccnum=$_POST['traaccnum'];
		
		$vounum=$_POST["vounum"];
	
	$sta=2;//status of closing
 if($_POST['traby']==3)
{
	$chenum=0;
	$debit=0;
	$traby=3;
	if($_SESSION["allpasoffper"]==1)
	{
		/* $sql="insert into temp_sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debit."',
		'".$_POST['totvouamo']."','".$traby."','".$nar."','".$_POST['clodat']."',
		'".$_POST['vounum']."','".$chenum."','".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
		$result=mysqli_query($con,$sql); */
	}
	else
	{
		$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debit."',
		'".$_POST['totvouamo']."','".$traby."','".$nar."','".$_POST['clodat']."',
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

if(!empty($_POST['chenum']))
  $che=$_POST['chenum'];
else
	$che=0;
////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;	
	if($_SESSION["allpasoffper"]==1)
	{
		$depdat="1986-01-01";
		$sql1="insert into temp_depositrdnew(typofrd,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,
		gurnam,nomnam,relwitcust,relwitgur,offer,matdat,intamo,intper,extintper,comper,
		witusenam,comamo,nar,misc,traby,bracod,cernum,instyp,insamo,matamo,vounum,creusenam,
		sta,wittraby,noofins,chenum,status,trato,traaccnum,cusnam)
		values('".$_POST['typofrddep']."','".$_POST['clodat']."','".$_POST['rdagenum']."',0,'".$_POST['accnum']."',
		0,'".$_POST['clodat']."','".$_POST['depamo']."',0,0,0,0,0,'".$depdat."','".$_POST['intamo']."',
		0,0,'".$_POST['comper']."','".$_SESSION['username']."','".$_POST['comamo']."','".$nar."',0,0,
		'".$_SESSION['branchcode']."','".$_POST['cernum']."',0,0,0,'".$_POST['vounum']."',0,'".$sta."',
		'".$_POST['traby']."',0,'".$che."',1,'".$trato."','".$traaccnum."','".$_POST['cusnam']."')";
		$result1=mysqli_query($con,$sql1);	
			if($result1)
		echo"<script>alert('Transaction Is Passed to Passing Officer')</script>";
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	}
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idno) from temp_depositrdnew where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////
	}
	else
	{
		$passta=3;
		$sql1="update depositrdnew set clodat='".$_POST['clodat']."',intamo='".$_POST['intamo']."',
		cloamo='".$_POST['depamo']."',wittraby='".$_POST['traby']."',
		witusenam='".$_SESSION['username']."',chenum='".$che."',
		nar='".$nar."' ,sta='".$sta."',comper='".$_POST['comper']."',
		comamo='".$_POST['comamo']."' where typofrd='".$_POST['typofrddep']."'and 
		bracod='".$_SESSION['branchcode']."' and agenum='".$_POST['rdagenum']."'
		and accnum='".$_POST['accnum']."'and cernum='".$_POST['cernum']."'";
		$result1=mysqli_query($con,$sql1);
		if($result1)
			echo"<script> alert('RD Closed Successfully');</script>";
		else
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}		
	}
	if($result1)
	{
		///////////Inserting into Casher Table//////////////////////////////////
		if($_POST['traby']==1)	//Cash
		{
			$amo=$_POST['depamo'];
			$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
			('".$_POST['clodat']."',2,'".$_POST['typofrddep']."','".$_POST['rdagenum']."','".$_POST['accnum']."',
			'".$_POST['cernum']."',2,0,0,0,'".$amo."','".$_POST['intamo']."',0,0,0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
			,'".$ide."','".$passta."',8)";
			$result1=mysqli_query($con,$sql1);
		}
		else	///////////Inserting into Contra Table//////////////////////////////////
		{
			$amo=$_POST['depamo'];
				$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
				`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
				`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
				('".$_POST['clodat']."',2,'".$_POST['typofrddep']."','".$_POST['rdagenum']."','".$_POST['accnum']."',
			'".$_POST['cernum']."',2,0,0,0,'".$amo."','".$_POST['intamo']."',0,0,0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
				,'".$trato."','".$traaccnum."','".$_POST['traby']."','".$che."','".$ide."','".$passta."',8
				)";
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
	var sta=document.getElementById("sta");
	sta.style.visibility="hidden";
	var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
	 var per=document.getElementById("per");
	per.style.visibility="hidden";
	 var cal=document.getElementById("cal");
	cal.style.visibility="hidden";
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
  function closecal()
{
	var cal=document.getElementById("cal");
	cal.style.visibility="hidden";
}
function showcal()
{
	var cal=document.getElementById("cal");
	cal.style.visibility="visible";
}
   var select1;
   var select2;
   var select3;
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
function printdepandtradet()
{
	var cernum=document.form.cernum.value;
	if(cernum)
	{
		var typofrddep=document.form.typofrddep.value;
		var accnum=document.form.accnum.value;
		var totvouamo=document.form.totvouamo.value;
		if(xmlhttp && typofrddep && accnum )
			{ 
				 xmlhttp.open("GET","rdperandtrafetch.php?typofrddep="+typofrddep+
				 "&accnum="+accnum+"&cernum="+cernum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						//alert(xmlhttp.responseText);
							var  data=xmlhttp.responseText.split("||");
							//alert(data);
				        if(xmlhttp.responseText)
						{
							//alert(data[13]);
							if(data[13]>0)
							{
								var loanum=JSON.parse(data[14]);
								//alert(loanum);
								var loanumlist="";
								for(var i=0;i<loanum.length;i++)
								{
									if(i>0)
										loanumlist=loanumlist+", "+loanum[i];
									else
										loanumlist=loanum[i];
								}
								alert("You have Loan Balance on this Reccuring Deposit. Loan No: "+loanumlist);
								document.getElementById("form").reset();
							}	
							else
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
							if(data[4]==1)
								var instyp="Monthly Instalment";
							if(data[4]==3)
								var instyp="Quarterly Instalment";
							if(data[4]==6)
								var instyp="Half Yearly Instalment";
							if(data[4]==12)
								var instyp="Yearly Instalment";
							document.getElementById('instyp').innerHTML=instyp;
							document.getElementById('insamo').innerHTML=data[7];
							document.getElementById('intper').innerHTML=data[3];
							document.getElementById('extint2').innerHTML=data[8];
							document.getElementById('nom').innerHTML=data[5];
							document.getElementById('rel').innerHTML=data[6];
							
							document.form.extint1.value=data[8];
							document.form.depamo.value=data[11];
							//alert(data[11]);
							
							//Initialization
							document.form.calint.value=0;
							document.form.totint.value=0;
							document.form.matamo.value=0;
							document.form.totvouamo.value=0;
							document.form.intamo.value=0;
							
							//Calculation 
						//	var matdat=new Date(document.getElementById('matdat').innerHTML);
							var clodat=new Date(document.form.clodat.value);
	if(clodat<matdat)
	{
		alert("Account is not matured");
		//Displaying Statement
		var sta=document.getElementById("sta");
		sta.style.visibility="visible";
		var per=document.getElementById("per");
		per.style.visibility="visible";
		document.getElementById("per").innerHTML=data[12];
			//Displaying  Claint
			if(Number(data[3])>Number(data[12]))
		document.form.calint.value=data[3]-data[12];
	//Displaying Total Interest
	document.form.totint.value=Number(document.form.calint.value)+Number(data[8]);
	//Displaying Maturity Amount
	document.form.matamo.value=document.form.depamo.value;
	//Displaying Total Interest Amount
	document.form.intamo.value=((Number(document.form.depamo.value)*
					Number(document.form.totint.value))/1200).toFixed(2);
//Displaying Total Voucher Amount
	document.form.totvouamo.value=Math.round(Number(document.form.depamo.value)+
									Number(document.form.intamo.value));
//Calculating Commission Amount	
document.form.comper.value=agecom;
document.form.comamo.value=((Number(data[7])*agecom)/100).toFixed(2);								
	}
	else
	{
		alert("Account is Matured");
		//Hide the Statement
		var sta=document.getElementById("sta");
		sta.style.visibility="hidden";
		var per=document.getElementById("per");
		per.style.visibility="hidden";
		//Displaying  Claint
		document.form.calint.value=data[3];
		//Displaying Total Interest
	document.form.totint.value=Number(document.form.calint.value)+Number(data[8]);
	//Displaying Maturity Amount
	document.form.matamo.value=data[9]; //matamo
	//Displaying Total Interest Amount
	document.form.intamo.value=(Number(data[9])-Number(document.form.depamo.value)).toFixed(2);
	//Displaying Total Voucher Amount
	document.form.totvouamo.value=Math.round(document.form.matamo.value);
	//Calculating Commission Amount	
document.form.comper.value=0;
document.form.comamo.value=0;	
	
	}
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
var agecom;

function printagentname(agenum)
{
	var typofrddep=document.form.typofrddep.value;
	document.form.rdagenam.value="";
			if(xmlhttp && typofrddep && agenum)
			{ 
				 xmlhttp.open("GET","rdagentnamefetch1.php?agenum="+agenum
				 +"&typofrddep="+typofrddep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
						document.form.rdagenam.value=data[0];
						agecom=data[1];
					   }
					else
					{
						//alert("Agent name does not exist");
						document.form.rdagenam.value="";
						document.form.rdagenum.value="";
						document.form.rdagenum.focus();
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
			if(xmlhttp && typofrddep && agenam)
			{ 
				 xmlhttp.open("GET","rdagentnumfetch1.php?agenam="+agenam
				 +"&typofrddep="+typofrddep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
						document.form.rdagenum.value=data[0];
						agecom=data[1];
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
function passbook()
{
	var agenum=document.form.rdagenum.value;
	var accnum=document.form.accnum.value;
	var cernum=document.form.cernum.value;
	var typofrddep=document.form.typofrddep.value;
	var tradat=document.form.clodat.value;
	if(xmlhttp && typofrddep && tradat && agenum && accnum && cernum)
	{ 
			 var mywin1=window.open("");
		xmlhttp.open("GET","rdpassbookfetch.php?typofrddep="+typofrddep+
				 "&tradat="+tradat+"&agenum="+agenum+"&accnum="+accnum+
				 "&cernum="+cernum,true);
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
		var table1=document.getElementById("table1");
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
		tit1.innerHTML="<b>Balance";
		var tit2=row.insertCell(5);
		tit2.innerHTML="<b>Narration";
		var tit2=row.insertCell(6);
		tit2.innerHTML="<b>Create User Name";
		
var cnt1=1;	
var bal=0;	
 for(var a=0;a<data.length;a++)
{
	
		var table1=document.getElementById("table1");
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
		bal=bal+cre;
		var tit1=row.insertCell(4);tit1.style.textAlign="right";
		tit1.innerHTML=bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
		var tit2=row.insertCell(5);
		tit2.innerHTML=data[a][3];
		var tit2=row.insertCell(6);
		tit2.innerHTML=data[a][4];
		cnt1++;
}

//////////////Printing///////////////////////////

	var table=document.getElementById("table1");
	table.style.visibility="visible";
	mywin1.document.write(text); //Header File
	mywin1.document.write('<hr>');
	mywin1.document.write('<center><font size="4"><b>RD Passbook</font></center><br>');
	mywin1.document.write('<center><font size="4"><b>Branch Name: '+document.form.branam.value+'</font></center>');
	mywin1.document.write('<hr>');
	mywin1.document.write('<p style="margin-left:80px;"><b>Account No:</b>'+document.form.accnum.value+'<br>');
	mywin1.document.write('<b>Accounter Name:</b>'+document.form.cusnam.value+'<br>');
	mywin1.document.write('<b>Pigmy Type:</b>'+typofrddep+'<br>');
	mywin1.document.write('<p style="margin-left:80px;">'+table.outerHTML+'</p');

	var table=document.getElementById("table1");
	table.style.visibility="hidden";
	
	/* mywin1.print();
	mywin1.close();  */

	//Clearing the Table Values
	var table1=document.getElementById("table1");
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
	var sta=document.getElementById("sta");
	sta.style.visibility="hidden";
	var per=document.getElementById("per");
	per.style.visibility="hidden";
}
function printagentname1(agenum)
{
	empty();
	printagenam(agenum);
}
function printagentnumber(agenam)
{
	empty();
	printagenum(agenam)
}
function checkblock()
{
		if(Number(document.form.blosta.value)==1)
		{
			var save=document.getElementById('save');
			save.style.visibility = 'hidden';
			$(document).keypress(
			function(event)
			{
				if (event.which == '13' && Number(document.form.blosta.value)==1)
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
		var msg=confirm('Do You Want To Close RD?');
		if(msg)
			document.form.sta.value=1;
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
</script>
<style>
.boxed{ border:1px solid black;
width:320px;
height:220px;}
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
					<font color="white" size="5">CLOSE RD</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">                 
<form name="form" id="form" action="<?php $_PHP_SELF ?>" method="POST" 
onsubmit="return message();">
<input type="hidden" name="blosta" />

<table style="width:10%;align:left;margin-top:-1%">

<tr>
<td><font color="red">*</font><font color="white">Closing Date</font><br>
<input type="date" name="clodat" value="<?php echo $_SESSION['logdate'];?>" id="dat"
onfocusout="printdepandtradet()" required style="width:200px"></td>
<td><font color="red">*</font><font color="white">Voucher Number</font><br>
<input type="text" name="vounum" autocomplete="off" required size="15" >
<input type="hidden" name="sta" />
<td></td>
</td>

<td rowspan="3" colspan="3" style="vertical-align:top">
<div class="boxed" ><b><center>
<input type="button" onclick="showcal()" class="btn btn-info btn-lg" value="Show Calculator" style="font-weight:bold:width:180;height:35">
</center></b>
<div id="cal" >
<fieldset style="width:240px;margin-left:10%;height:130">
<!---<legend align="center" style="font-size:1em;font-weight:bold">Calculator</legend>-->
<b>IE=</b>((TD+BIE)*Int%)/1200+BIE<br>
<br>
<b>IE:</b>Interest Earned<br>
<b>TD:</b>Total Deposit<br>
<b>BIE:</b>Before Int Earned<br>
<b>Int%:</b>Interest%

</fieldset><center>
<input type="button" onclick="closecal()" class="btn btn-info btn-lg" value="Close Calculator" style="font-weight:bold:width:180;height:35">
</div>
</div>
<font id="sta" color="red">THIS ACCOUNT IS NOT MATURED DEDUCTION INTEREST % IS </font>&nbsp; 
<font color="red" id="per"></font>
</td>
</tr>

<tr>
<td><font color="red">*</font><font color="white">RD Type</font><br>
<?php
$sql1="select rddepeng from masterrd order by rddepeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofrddep" onfocusout="printrdagentnumandnam(this.value)" required 
	style="height:28;width:200">';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td>
<font color="red">*</font><font color="white">Agent No</font><br>
<select name="rdagenum" id="rdagenum" required onchange="printagentname1(this.value)" style="height:28;width:180"/>
<option></option></select>
</td>
<td>
<font color="red">*</font><font color="white">Agent Name</font><br>
<select name="rdagenam" id="rdagenam" required onchange="printagentnumber(this.value)" style="height:28;width:180"/>
<option></option></select>
</td>
</tr>

<tr>
<!---<td>
Customer List<br>
<select name="cuslis" id="cuslis" multiple
 onfocusout="printaccnumandnam(this.value)" required size="3"></select>
</td>-->
<td colspan="2" style="vertical-align:top">
<font color="red">*</font><font color="white">Customer Name / ID</font><br>
<?php
include 'cusnam1.php';
?>
</td>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Account No</font><br>
<select name="accnum" id="accnum" required onfocusout="printcusnam(this.value,2)" style="height:28;width:180"/>
<option></option></select>
<input type="hidden" name="comper">
<input type="hidden" name="comamo">
</td>
<!---<td>
<font color="red">*</font>Accounter Name<br>
<input type="text" name="cusnam" required readonly size="15">
</td>-->
</tr>

<tr>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Certificate No</font><br>
<select name="cernum" id="cernum" onfocusout="printdepandtradet()" style="height:28;width:200"
 required></select>
</td>

<td rowspan=2 style="vertical-align:top">
<font color="black" id="chenum"><font color="white">Check No</font><br>
<input type="text" name="chenum" id="chenum" size="15"  ><br>
<font id="tratypdep" color="black"><font color="red">*</font><font color="white">Deposit Type</font><br>
<?php
$sql2="select deptypeng from mastersb order by deptypeng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	echo '<select name="trato" id="trato" onfocusout="printaccnum()" style="height:28;width:180" >';
	echo'<option> </option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
	?>
</font><br><font id="accno" color="black"><font color="red">*</font><font color="white">Acc.No</font><br>
<select name="traaccnum" id="traaccnum" style="height:28;width:180" onfocusout="
if( !(document.form.trato.value))
{
	alert('Choose Transfer Deposit Type');
	document.form.trato.focus();
}
else if(!document.form.traaccnum.value)
{
	alert('Choose Accout.No');
	document.form.trato.focus();
}" 
  /></select>
</font></td>
<td rowspan="2" style="vertical-align:top" colspan="2">
<fieldset style="width:210px;margin-left:0px">
<legend align="center" style="font-size:15px;font-weight:bold">
<button type="button" class="btn btn-info  btn-lg" onclick="showphoto()" style="font-weight:bold;height:30;font-size:15px">Show Images</button>
</legend>
Photo &nbsp; &nbsp; &nbsp; &nbsp;  Signature <br>
<img src="" id="pho" style="width:80px; height:60px; float:left;margin-left:0px">
<img src="" id="sig" style="width:80px; height:60px; float:left;margin-left:20px">
</fieldset>
</td>
</tr>
 
<tr>
<td><br><fieldset style="width:90%"><legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked id="cash" onclick="hidebox()" > Cash 
<input type="radio" name="traby" value="2" onclick="printbox()" > Contra <br>
<input type="radio" name="traby" value="3" onclick="hidebox1()" > Transfer 
</fieldset></td>
</tr>

<tr>
<td colspan=3><center><div id="statement"><font color="red">Customer Is Blocked</font></div></center></td>
</tr>

<tr>
<td colspan="2" style="vertical-align:top"><br>
<fieldset style="width:400px;height:260px">
<legend align="center" style="font-size:15px;font-weight:bold">Transaction Detail</legend>
<table class="table" style="width:70%;align:left">
<tr>
<td><font color="red">*</font>Withdraw Amt <br>
<input type="text" class="tradet" name="depamo" size="10" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
document.form.totvouamo.value= Number(document.form.depamo.value)+Number(document.form.intamo.value);"></td>
<td><font color="red">*</font>Mat Amt<br>
<input type="text" class="tradet" name="matamo" size="7" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}"></td>
<td><font color="red">*</font>Cal Int%<br>
<input type="text" class="tradet" name="calint" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
cal();
" size="7"></td>
</tr>
<script>
/* function cal()
{
	document.form.totint.value=Number(document.form.calint.value)+Number(document.form.extint1.value);
	document.form.intamo.value=((Number(document.form.depamo.value)*
	Number(document.form.totint.value))/1200).toFixed(2);
	document.form.totvouamo.value= Number(document.form.depamo.value)+Number(document.form.intamo.value);
} */
</script>
<tr>
<td><font color="red">*</font>Ext Int%<br>
<input type="text" class="tradet" name="extint1" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
cal();" size="7"></td>
<td><font color="red">*</font>Tot Int%<br>
<input type="text" class="tradet" name="totint" required readonly size="7"></td>
<td><font color="red">*</font>Int Amt<br>
<input type="text" class="tradet" name="intamo" size="7" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
document.form.totvouamo.value= Number(document.form.depamo.value)+Number(document.form.intamo.value);"></td>
</tr>

<tr>
<td><font color="red">*</font>Tot Vou Amt<br>
<input type="text" class="tradet" name="totvouamo" size="7" readonly></td>
<td><font color="red">*</font>Narration<br>
<textarea cols="7" class="tradet" rows="1" name="nar" ></textarea></td>
</tr>
</table>
</fieldset>
</td>

 <td  colspan="3" style="vertical-align:top"><br>
<fieldset style="width:350px;margin:5px;height:250">
<legend align="center" style="font-size:15px;font-weight:bold">Deposit Detail</legend>
<table class="table" style="width:70%;align:left">
<tr>
<td><font color="red">*</font>Dep Date <br>
<div class="border" name="depdat" id="depdat" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Mat Date <br>
<div class="border" name="matdat" id="matdat" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td ><font color="red">*</font>Inst Type<br>
<div class="border" name="instyp" id="instyp" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>

<tr>
<td><font color="red">*</font>Inst Amt<br>
<div class="border" name="insamo" id="insamo" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Int%<br>
<div class="border" name="intper" id="intper" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Extra Int%<br>
<div class="border" name="extint2" id="extint2" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>

<tr>
<td><font color="red">*</font>Nominee<br>
<div class="border" name="nom" id="nom" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td ><font color="red">*</font>Relation<br>
<div class="border" name="rel" id="rel" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>

</table>
</fieldset>
</td>
</tr>

<tr>
<td colspan="5"><center>
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit" 
id="save" name="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick=" document.getElementById('form').reset();
empty();
var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	var tratypdep=document.getElementById('tratypdep');
	tratypdep.style.visibility='hidden';
	  var accno=document.getElementById('accno');
	accno.style.visibility='hidden'; 
	/* var select3= document.getElementById('cuslis');
						select3.options.length=0; */
						var select7= document.getElementById('cernum');
						select7.options.length=0;
						 var select2= document.getElementById('accnum');
						select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
		var save=document.getElementById('save');
		save.style.visibility = 'visible';
						var select2=document.getElementById('rdagenum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							
	var select2=document.getElementById('rdagenam');
			select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	document.form.clodat.focus();
	var sta=document.getElementById('sta');
	sta.style.visibility='hidden';
	 var per=document.getElementById('per');
	per.style.visibility='hidden';
 "><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;
 <a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
 &nbsp; &nbsp; 
<button type="button" class="btn btn-info" onclick="passbook()" class="btn btn-info btn-lg"
 style="font-size:16px;width:200px;height:55px"> 
 <span class="glyphicon glyphicon-print" ><b> SHOW/PRINT<br>PASSBOOK</span></button>&nbsp; 
<br>
<table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table1">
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