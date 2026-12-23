<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
else
{
	if((!empty($_POST["sbdep"])) && ($_POST["sta"]==1))
	{
$debit=0;
$credit=0;
$jamkha;
if($_POST['tratyp']==2)
{
	$debit=$_POST['traamo'];
	$jamkha="DEBIT";
	$fornam="Form-42(CWF)";
	$paityp="Paid";
}
else if($_POST['tratyp']==1)
{
	$credit=$_POST['traamo'];
	$jamkha="CREDIT";
	$fornam="Form-43(PIS)";
	$paityp="Received";
}
if (empty($_POST['nar']))
	$nar=0;
else
	$nar=$_POST['nar'];
if (empty($_POST['chenum']))
	$chenum=0;
else
	$chenum=$_POST['chenum'];

	if(empty($_POST['trato']))
		$trato=0;
	else
		$trato=$_POST['trato'];

	if(empty($_POST['traaccnum']))
		$traaccnum=0;
	else
		$traaccnum=$_POST['traaccnum'];

$sql1="select heanameng,heanamkan from masterhead where idno='2'";
$result1=mysqli_query($con,$sql1);
$res1=mysqli_fetch_array($result1);

////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{
	$sql="insert into temp_sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,
	chenum,creusenam,bracod,cusnam,traheanam,traaccnum) values('".$_POST['sbdep']."','".$_POST['accnum']."',
	'".$debit."','".$credit."','".$_POST['traby']."','".$nar."',
	'".$_POST['tradat']."','".$_POST['vounum']."','".$chenum."','".$_SESSION['username']."',
	'".$_SESSION['branchcode']."','".$_POST['cusnam']."','".$trato."','".$traaccnum."')";
	$result=mysqli_query($con,$sql); 
	if($result)
	echo"<script>alert('Transaction Is Passed to Passing Officer')</script>";
///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idnum) from temp_sbtra where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////
}
else
{
	$passta=3;
	$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,
	chenum,creusenam,bracod) values('".$_POST['sbdep']."','".$_POST['accnum']."',
	'".$debit."','".$credit."','".$_POST['traby']."','".$nar."',
	'".$_POST['tradat']."','".$_POST['vounum']."','".$chenum."','".$_SESSION['username']."',
	'".$_SESSION['branchcode']."')";
	$result=mysqli_query($con,$sql);
	if($result)
	echo"<script>alert('Transaction is Successfull')</script>";
/////////If transaction By is transfer//////////////////////////
	if($_POST['traby']==3)
	{
		$debit=0;
		$traby=3;
		$chenum1=0;	
		$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debit."','".$_POST['traamo']."',
		'".$traby."','".$nar."','".$_POST['tradat']."','".$_POST['vounum']."','".$chenum1."',
		'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
		$result1=mysqli_query($con,$sql1);
		if($result1)
		echo "<script> alert('Transfered Successfully');</script>";
		else
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}
	}
}
///////////Inserting into Casher Table//////////////////////////////////
	$amo=$_POST['traamo'];
	if($_POST['traby']==1)	//Cash
	{
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_POST['tradat']."',2,'".$_POST['sbdep']."',0,'".$_POST['accnum']."','0','".$_POST['tratyp']."',
		0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$_POST['nar']."'
		,'".$ide."','".$passta."',3)";
	//	echo "<script> alert('CASH');</script>";
		$result1=mysqli_query($con,$sql1);
		if(!$result1)
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}
	}
	else   ///////////Inserting into Contra Table//////////////////////////////////
	{
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
			('".$_POST['tradat']."',2,'".$_POST['sbdep']."',0,'".$_POST['accnum']."','0','".$_POST['tratyp']."',
		0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$_POST['nar']."'
			,'".$trato."','".$traaccnum."','".$_POST['traby']."','".$chenum."','".$ide."','".$passta."',3)";
			$result1=mysqli_query($con,$sql1);
			//echo "<script> alert('CONTRA');</script>";
	}
}
	////////////Voucher sbtra()//////////////////
}	
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<link rel="stylesheet" type="text/css" href="css/smoothness/jquery-ui-1.8.17.custom.css">
<!--<link rel="stylesheet" type="text/css" href="css/main.css">-->
<script type="text/javascript" src="js/jquery/jquery-1.7.1.min.js"></script>
<script type="text/javascript" src="js/jquery/jquery-ui-1.8.17.custom.min.js"></script>
<script type="text/javascript" src="../dist/jspdf.debug.js"></script>
<script type="text/javascript" src="js/basic.js"></script>
<style>
@media print{@page{size:287mm 99mm; margin:-40mm 15mm 15mm 15mm;}}
p 
{
  background-color: black;
  margin: 20px;
  border: 1px solid black;
  padding: 15px; 
  min-width:100px; 
  display: inline-block;
}
</style>
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src='header.js'></script>
<script src='place.txt'></script>
<script>
 var xmlhttp=newobject();
 //OnWindow Load Check Num Box hidden
 window.onload=function(e)
{
	 var chenum=document.getElementById("chenum");
	chenum.style.display="none";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.display="none";
	  var accno=document.getElementById("accno");
	accno.style.display="none";
	var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
	
	window.history.forward(0); 
	document.form.tradat.focus();
	////Date lock Check
	if(sessionStorage.getItem("datelockstatus")==1)
		document.getElementById("tradat").readOnly=true;
	else if(sessionStorage.getItem("datelockstatus")==0)
		document.getElementById("tradat").readOnly=false;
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
var phopat=new Array();
var sigpat=new Array();
function printcuslisandoldbal(typofsb,deptyp)
{
	if(deptyp==1)
	{
		document.form.cusnam.value="";
		document.form.cusid.value="";
		document.getElementById("pho").src="";
		document.getElementById("sig").src="";
		document.form.oldbal.value="";
		select2=document.getElementById("accnum");
	}
	else
		select2=document.getElementById("traaccnum");
	select2.options.length=0
	select2.options[select2.options.length] = new Option("");
	if(xmlhttp && typofsb)
			{ 
				 xmlhttp.open("GET","sbcuslisandoldbalfetch.php?typofsb="+typofsb,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						 data=xmlhttp.responseText.split("||");
							 
				        if(xmlhttp.responseText)
						{
							for(var i=2;i<=(data.length)-2;i++)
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
function printcusnam()
{
	document.getElementById("pho").src="";
	document.getElementById("sig").src="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.oldbal.value="";
	var datalist=Number(document.form.accnum.value);
	document.form.cusloadet.value="";
	document.form.cusloadef.value="";
	document.form.surdet.value="";
	if(datalist)	
	{
		if(isNaN(datalist))
		{
			alert("Alphabates Are Not Allowed");
			document.form.accnum.value="";
			document.form.accnum.focus();
		}	
			caloldbal();
	}
}
function caloldbal()
{
	var datalist=Number(document.form.accnum.value);
	var sbdep=document.form.sbdep.value;
	document.form.blosta.value=0;
		if(xmlhttp)
			{ 
				 xmlhttp.open("GET","sboldbalfetch.php?datalist="+datalist+"&sbdep="+sbdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							//alert(xmlhttp.responseText);
							var data=xmlhttp.responseText.split("||");
							document.form.oldbal.value=data[0];
							document.form.cusnam.value=data[3];
							document.form.cusid.value=data[4];
							document.form.newbal.value="";
							calculation();	
							document.form.blosta.value=data[5];	
						}
						else if(xmlhttp.responseText=="")
						{
							alert("No Transaction"); 
						} 
					}
				}
				xmlhttp.send(null);
		}
}
function printbox()
{
	var chenum=document.getElementById("chenum");
	chenum.style.display="block";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.display="none";
	  var accno=document.getElementById("accno");
	accno.style.display="none";
	var cre=document.getElementById("cre");
	cre.style.visibility="visible"; 
	document.getElementById("trato").required=false;
	document.getElementById("traaccnum").required=false;
}
function hidebox()
{
	var chenum=document.getElementById("chenum");
	chenum.style.display="none";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.display="none";
	  var accno=document.getElementById("accno");
	accno.style.display="none";
	var cre=document.getElementById("cre");
	cre.style.visibility="visible"; 
	document.getElementById("trato").required=false;
	document.getElementById("traaccnum").required=false;
}
function hidebox1()
{
	var chenum=document.getElementById("chenum");
	chenum.style.display="none";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.display="block";
	var accno=document.getElementById("accno");
	accno.style.display="block"; 
	var cre=document.getElementById("cre");
	cre.style.visibility="hidden"; 
	document.form.tratyp.value=2;	
	document.getElementById("trato").required=true;
	document.getElementById("traaccnum").required=true;
}
function checktraamo(tamt)
{
	if(isNaN(document.form.traamo.value))
	 {
		 alert("Alphabates Are Not Allowed");
		 document.form.traamo.value="";
		document.form.traamo.focus();
	 }
}
function calculation()
{
	if(document.form.sbdep.value=="")
  {
	  alert("Plz Select type of SB");
	  document.form.traamo.value="";
		document.form.sbdep.focus();
  }
  else if(document.form.accnum.value=="")
  {
	   alert("Plz Enter Account no");
	  document.form.traamo.value="";
		document.form.accnum.focus();
  }
    var minbal=data[0];
	var maxbal=data[1];
if(document.form.traamo.value)
{	
     
	if(Number(document.form.oldbal.value==0) && document.form.tratyp.value==2)
	{
		alert("Can not debit with Zero balance");
		document.form.traamo.value="";
		document.form.newbal.value="";
		document.form.traamo.focus();
	}
	else if(Number(document.form.traamo.value)<minbal)
	{
		alert("Transaction Shold not be less than "+minbal);
		document.form.traamo.value="";
		document.form.newbal.value="";
		document.form.traamo.focus();
	}
	else if(Number(document.form.traamo.value)>maxbal && (maxbal!=0))
	{
		alert("Transaction Shold not be grater than "+maxbal);
		document.form.traamo.value="";
		document.form.newbal.value="";
		document.form.traamo.focus();
	}
	else if(document.form.tratyp.value==2)
		document.form.newbal.value=Number(document.form.oldbal.value) - Number(document.form.traamo.value);
	else if(document.form.tratyp.value==1)
		document.form.newbal.value=Number(document.form.oldbal.value) + Number(document.form.traamo.value);							
	 
if(document.form.traamo.value && document.form.newbal.value)
	{
		if(((Number(document.form.oldbal.value)<Number(document.form.traamo.value))	&& document.form.tratyp.value==2 )
		|| ((document.form.tratyp.value==2) && (Number(document.form.newbal.value)<minbal)))
		{
			alert("Insufficient Balance");
			document.form.traamo.value="";
			document.form.newbal.value="";
			document.form.traamo.focus();
		}
	}	 
}
}
function sbclose()
{
	if(document.form.vounum.value=="")
	{
		alert("Please Provide A Voucher Number");
		document.form.vounum.focus();
	}
	else if(document.form.sbdep.value=="")
	{
		alert("Please Select A SB Type");
		document.form.sbdep.focus();
	}
	else if(document.form.accnum.value=="")
	{
		alert("Please Choose Account Number");
		document.form.accnum.focus();
	}
	else
	{
		var sbbal=document.form.oldbal.value;
		var msg=confirm('Do You Want Close A SB account with Balance Amount= '+sbbal+' ?');
	if(msg)
	{
		var vounum=document.form.vounum.value;
		var sbdep=document.form.sbdep.value;
		var accnum=document.form.accnum.value;
		var tradat=document.form.tradat.value;
		var tra=document.form.traby.value;
		var oldbal=document.form.oldbal.value;
		var chenum=document.form.chenum.value;
		var cusnam=document.form.cusnam.value;
		if(xmlhttp)
		{ 
			xmlhttp.open("GET","sbclose.php?vounum="+vounum+
			"&sbdep="+sbdep+"&accnum="+accnum+"&dat="+tradat+
			"&tra="+tra+"&oldbal="+oldbal+"&chenum="+chenum+"&cusnam="+cusnam+true);
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4 && xmlhttp.status == 200)
				{
					//alert(xmlhttp.responseText);
					var data=xmlhttp.responseText.split("||");
						if(data[0]=="Closed")
							alert("Closed Successfully");
						else
							alert("Failed");
					document.getElementById("form1").reset();
				}
			}
			xmlhttp.send(null);
		}
		
	}
	else
		alert("You Cancled");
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
function printaccno()
{
	document.form.accnum.value="";
	var sbdep=document.form.sbdep.value;
	var cusnam=document.form.cusnam.value;
	var xmlhttp=newobject();
			if(xmlhttp  && sbdep && cusnam)
			{ 
				var ref=1;
				 xmlhttp.open("GET","sbbalfetch1.php?cusnam="+cusnam+"&typofsb="+sbdep+"&ref="+ref,true);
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
							document.getElementById("myUL").style.display="none";
							document.form.cusnam.focus(); */
						}
					}	
				}
				xmlhttp.send(null);
			}	
}
function passbook()
{
	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	
	var typofsb=document.form.sbdep.value;
	var bracod=document.form.bracod.value;
	var accnum=document.form.accnum.value;
	var enddat=new Date().toISOString().split('T')[0];
	var stadat="1986-01-01";
	if(xmlhttp && accnum && bracod && typofsb)
			{ 
				 xmlhttp.open("GET","sbfetch.php?typofsb="+typofsb+
				 "&bracod="+bracod+"&accnum="+accnum+"&stadat="+stadat+
				 "&enddat="+enddat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						//alert(xmlhttp.responseText);
						if(xmlhttp.responseText=="Incorrect")
						{
							alert("No Transaction"); 
							document.getElementById("table").style.display="none";
						}
						else 
						{
							document.getElementById("loadet").style.display = "none";
							 data1=JSON.parse(xmlhttp.responseText);
							 var table=document.getElementById("table");
							 table.style.display="block";
							var rowcount=table.rows.length;
							var cnt1=1;
							var bal=0;
							for(var i=0;i<data1.length;i++)
							{
								var row=table.insertRow(cnt1);
								row.style.textAlign='center';
								var cell1=row.insertCell(0);
								cell1.innerHTML=cnt1;
								var cell2=row.insertCell(1);//dat
								cell2.innerHTML=data1[i][1];
								var cell3=row.insertCell(2);//vounum
								cell3.innerHTML=data1[i][0];
								var cell4=row.insertCell(3);	cell4.style.textAlign="right";//credit
								cell4.innerHTML=(Number(data1[i][2]).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cre=Number(data1[i][2]);
								var cell5=row.insertCell(4);	cell5.style.textAlign="right";//debit
								cell5.innerHTML=(Number(data1[i][3]).toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var deb=Number(data1[i][3]);
								 bal=bal+Number(cre-deb);
								var cell6=row.insertCell(5);	cell6.style.textAlign="right";//Balance
								cell6.innerHTML=(bal.toFixed(2)).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cell7=row.insertCell(6);//traby
								if(data1[i][4]==1)
									var traby="Cash";
								else if(data1[i][4]==2 )
									var traby="Contra";
								else if(data1[i][4]==3 )
									var traby="Transfer";
								cell7.innerHTML=traby;
								var cell8=row.insertCell(7);//nar
								cell8.innerHTML=data1[i][5];
								cnt1++;
							}
						} 
					}
				}
				xmlhttp.send(null);
		}
}
function showdetail()
{
	var cusid=document.form.cusid.value;
	var bracod=document.form.bracod.value;
	var dat=document.form.tradat.value;
	if(xmlhttp && cusid && bracod)
			{ 
		
				 xmlhttp.open("GET","showdetail.php?cusid="+cusid+"&bracod="+bracod
				 +"&dat="+dat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						// alert(xmlhttp.responseText);
				       if(xmlhttp.responseText)
					   {
						   document.getElementById("table").style.display="none";
						   document.getElementById("loadet").style.display = "block";
						   ////Clearing A Both Textbox
						    document.form.cusloadet.value="";
						    document.form.cusloadef.value="";
						    document.form.surdet.value="";
							
						   	var data=xmlhttp.responseText.split("||");
							//alert(data[0]);
							var casdat;
							//////////////////////////////////LOAN DETAIL//////////////////////////////////////////////
							var cond=0;	
							document.getElementById("loandetail").style.fontWeight="bold";
							document.getElementById("loandetail").style.color = "blue";
							//document.form.cusloadet.value=str1;
							  var a=1;
							if(!(data[6]==0))
							{
								var insloa=JSON.parse(data[6]);
								//alert(share[0][0].length)
								for(var i=0;i<(insloa.length);i++)
								{
									var trandat= new Date(insloa[i][14]);  //withdaraw date
									var casday = trandat.getDate();
									var casmon = trandat.getMonth() + 1;
									var casyea = trandat.getFullYear();
									if(casday < 10) casday = "0"+ casday
									if(casmon < 10) casmon = "0"+ casmon
									casdat = `${casday} - ${casmon} - ${casyea}`;

									if(Number(insloa[i][2])>Number(cond))
									{
										document.form.cusloadet.value=document.form.cusloadet.value+
										"\n"+(a)+"] "+"Loan Name: "+insloa[i][0]+
										",   Loan No: "+insloa[i][1]+",   Loan Bal: "+ Math.round(insloa[i][2]) + 
										",\n  Loan Withdrawal Date: " + casdat + ".";
										a++;
									}
								}  
							}
							if(!(data[7]==0))
							{
								var noninsloa=JSON.parse(data[7]);
								//alert(share[0][0].length)
								for(var j=0;j<(noninsloa.length);j++)
								{
									var trandat= new Date(noninsloa[j][11]);  //loan number
									var casday = trandat.getDate();
									var casmon = trandat.getMonth() + 1;
									var casyea = trandat.getFullYear();
									if(casday < 10) casday = "0"+ casday
									if(casmon < 10) casmon = "0"+ casmon
									casdat = `${casday} - ${casmon} - ${casyea}`;
									if(Number(noninsloa[j][7])>Number(cond))
									{
										document.form.cusloadet.value=document.form.cusloadet.value+
										"\n"+(a)+"] "+"Loan Name: "+noninsloa[j][0]+
										",   Loan No: "+noninsloa[j][1]+",   Loan Bal: "+ Math.round(noninsloa[j][7]) + 
										",\n  Loan Withdrawal Date: " + casdat + ".";
										a++;
									}
								}  
							}
							if(!(data[8]==0))
							{
								var deploa=JSON.parse(data[8]);
									//alert(share[0][0].length)
								for(var k=0;k<(deploa.length);k++)
								{
										var trandat= new Date(insloa[k][15]);  //withdrawal Date
										var casday = trandat.getDate();
										var casmon = trandat.getMonth() + 1;
										var casyea = trandat.getFullYear();
										if(casday < 10) casday = "0"+ casday
										if(casmon < 10) casmon = "0"+ casmon
										casdat = `${casday} - ${casmon} - ${casyea}`;

										if(Number(deploa[k][11])>Number(cond))
										{
											document.form.cusloadet.value=document.form.cusloadet.value+
											"\n"+(a)+"] "+"Loan Name: "+deploa[k][0]+
											",   Loan No: "+deploa[k][1]+",   Loan Bal: "+Math.round(deploa[k][11])+",   Acc No: "+deploa[k][7]
											+",   Cert No: "+deploa[k][8]+",   Age No: "+deploa[k][9] +",\n  Loan Withdrawal Date: " + casdat + 
											".";
											a++;
										}
								}  
							}
						 
						var str2=".=="+"LOAN DEFAULTOR DETAIL==.";
						document.getElementById('cusloadef').style.fontWeight='bold';
						document.getElementById('cusloadef').style.color='red';
						//document.form.cusloadef.value=document.form.cusloadef.value+str2;
		
						///////////////////////////////////LOAN DEFAULTER DETAIL//////////////////////////////////////////////
							//////////////1.Installment Loan Defaulter////////////////////////////////////
							var b=1;
							var defamt2=new Array();
							if(!(data[6]==0))
							{
								var insloa=JSON.parse(data[6]);
								for(var i=0;i<(insloa.length);i++)
								{
									if(Number(insloa[i][2])>Number(cond))
									{						   
										var sanamo=Number(insloa[i][6]);
										var noofins=Number(insloa[i][7]);
										var instyp=Number(insloa[i][8]);
										var insdays=Number(insloa[i][12]);
										var noofgap=Number(insloa[i][13]);
										var insamo=Number(Math.round(sanamo/noofins));
										var panamo=0;
										var bal=Number(insloa[i][2]);
										var intdat2=new Date(insloa[i][10]);
										var totloapaid=Number(insloa[i][11]);
										var defamo1=0;
										defamt2[i]=0;
													for(var j=1;j<=(noofins+noofgap);j++)
														{
															var mydate=new Date(insloa[i][9]);
															if(instyp==2)
															{
																var date=mydate.getUTCDate();
																var day=insdays;
																mydate.setUTCDate(date+day*j);
															}
															else if(instyp==0.5)
															{
																var date=mydate.getUTCDate();
																mydate.setUTCDate(date+15*j);
															}
															else
															{
																var date=mydate.getUTCDate();
																var month=mydate.getUTCMonth();
																var year=mydate.getUTCFullYear();
																if(instyp==12)
																{
																	if(month==1 && (year%4==0))
																	{
																		var da=mydate.getUTCDate();
																		mydate.setUTCMonth(month+(instyp*j));
																		var ye=mydate.getUTCFullYear();
																		//alert(da)
																		if(!(ye%4==0) && da==29)
																		{
																			mydate.setUTCDate(da-1);
																			mydate.setUTCMonth(1);
																		}
																		else
																		mydate.setUTCDate(da);
																	}
																	else
																	{
																		mydate.setUTCFullYear(year+j);
																	}
																}
																else
																{
																	var da1=mydate.getUTCDate();
																	if(da1==31)
																	{
																		mydate.setUTCDate(da1-3);
																		mydate.setUTCMonth(month+(instyp*j));
																		var mon=mydate.getUTCMonth();
																		var yea=mydate.getUTCFullYear();
																		if(mon==0)
																			mydate.setUTCDate(31);
																		else if(mon==1)
																		{
																			if(yea%4==0)
																			mydate.setUTCDate(29);
																			else
																			mydate.setUTCDate(28);	
																		}
																		else if(mon==2)
																			mydate.setUTCDate(31);
																		else if(mon==3)
																			mydate.setUTCDate(30);
																		else if(mon==4)
																			mydate.setUTCDate(31);
																		else if(mon==5)
																			mydate.setUTCDate(30);
																		else if(mon==6)
																			mydate.setUTCDate(31);
																		else if(mon==7)
																			mydate.setUTCDate(31);
																		else if(mon==8)
																			mydate.setUTCDate(30);
																		else if(mon==9)
																			mydate.setUTCDate(31);
																		else if(mon==10)
																			mydate.setUTCDate(30);
																		else if(mon==11)
																			mydate.setUTCDate(31);
																	}
																else if(da1==30 || da1==29)
																{
																	mydate.setUTCDate(da1-3);
																		mydate.setUTCMonth(month+(instyp*j));
																		var mon=mydate.getUTCMonth();
																	if(mon==1)
																		{
																			var yea=mydate.getUTCFullYear();
																			if(yea%4==0)
																			var date1=mydate.setUTCDate(29);
																			else
																			var date1=mydate.setUTCDate(28);	
																		}
																		else
																		mydate.setUTCDate(da1);	
																}
																else
																	mydate.setUTCMonth(month+(instyp*j));
																			
																	}
																	
																}
															var insdat=mydate.toISOString().split('T')[0];
															var insdat1=new Date(insdat);
															var insamo1;
															if(j==(noofins+noofgap))
															{
																var lasinsamo=insamo+(sanamo-(insamo*noofins));
																insamo1=lasinsamo;
															}
															else
															{
																insamo1=insamo;
															}
														//Last Int Date
															var day=0;
															var intdat=new Date(document.form.tradat.value);
															if(insdat1<=intdat2)
															{
																if(intdat>intdat2)
																day=Math.round((intdat-intdat2)/(1000*60*60*24));	
															}
															else 
															{
																if(insdat1<intdat)
																day=Math.round((intdat-insdat1)/(1000*60*60*24));
															}
															//////////If noofgap///////////
															if(j<=noofgap)
															{
																day=0;
																insamo1=0;
															}
															///////////////////////////
															var newbal;
															if(totloapaid>=insamo1)
															{
																totloapaid=totloapaid-insamo1;
																newbal=0;
															}
															else 
															{
																newbal=insamo1-totloapaid;
																totloapaid=0;
															}
															//////////If noofgap///////////
															if(j<=noofgap)
															{
																newbal=0;
															}
															///////////////////////////
															//if defaulter date equal to defualter list date
															var days=Math.round((intdat-insdat1)/(1000*60*60*24));
															//if(day>0 || days==0 )
															if(intdat>=insdat1 && newbal>0)
																defamo1=defamo1+newbal;
														}
														//alert(i+"="+defamo1)
														defamt2[i]=Math.round(defamo1);
														if(defamo1>0)
														{
															document.form.cusloadef.value=document.form.cusloadef.value+
																"\n"+(b)+"] "+"Loan Name: "+insloa[i][0]+
																",   Loan No: "+insloa[i][1]+",  Default Amount: "+defamo1+".\n";
																b++;
														}
									}
								}
							}

							//////////////////////////////////////////////////////////////////////////////////////////////////////////
							//////////////2.Non-Installment Loan Defaulter////////////////////////////////////
							var defamt=new Array();
							if(!(data[7]==0))
							{
								var noninsloa=JSON.parse(data[7]);
								if(!(data[13]==1))
								var data2=JSON.parse(data[13]); ///Withdraw Transactions
								else
								var data2=0;
								for(var k=0;k<(noninsloa.length);k++)
								{
									if(Number(noninsloa[k][7])>Number(cond))
									{
										var stadat=new Date(document.form.tradat.value);
											var sanamo=Number(noninsloa[k][2]);  //Total Sanction Amt
											var totwitamt=Number(noninsloa[k][6]);  //Total withdrawal amt
											var loabal=Number(noninsloa[k][7]); //Baltopay or Defaulter Amt
											var bal=Number(noninsloa[k][8]); //Total Loan Paid
											var loanum=noninsloa[k][1];  //loan number
											var totintamo=0;
											var totpanintamo=0;
											var defamount=0;
											defamt[k]=0;
											for(var i=0;i<data2.length;i++)
											{
												if(noninsloa[k][1]==data2[i][1])
												{
													var newbal=0;
													if(bal>=Number(data2[i][5]))
													{
														bal=bal-Number(data2[i][5]);
														newbal=0;
													}
													else 
													{
														newbal=Number(data2[i][5])-bal;
														bal=0;
													}
													var witdat=new Date(data2[i][3]);
													
													var intdat=new Date(document.form.tradat.value);
													var norday=0;
													if(intdat>witdat)
													norday=Math.round((intdat-witdat)/(1000*60*60*24));
												//alert(norday)
													var intamo=((Number(newbal)*norday*Number(data2[i][17]))/36500).toFixed(2);
													totintamo=totintamo+Number(intamo);
													var duedat=new Date(data2[i][4]);
													var panday;
													
													if(intdat>duedat)
													{
														panday=Math.round((intdat-duedat)/(1000*60*60*24));
														defamount=defamount+newbal;
													}
													else
														panday=0;
													var panintamo=((Number(newbal)*panday*Number(data2[i][10]))/36500).toFixed(2);
													totpanintamo=totpanintamo+Number(panintamo);
												}
											}//Inner For loop
											/* intamo1[k]=Math.round(totintamo);
											panamo[k]=Math.round(totpanintamo); */
											defamt[k]=Math.round(defamount);
											if(defamount>0)
											{
												document.form.cusloadef.value=document.form.cusloadef.value+
												"\n"+(b)+"] "+"Loan Name: "+ noninsloa[k][0] + ",   Loan No: "+ noninsloa[k][1]+ ",  Default Amount: "+ Math.round(defamount)   + 
												".\n";
												b++;
											}
									}
								}
							}

							////////////////////////////////////////////////////////////////////////////////////////////////////////////
							//////////////3.Deposit Loan Defaulter////////////////////////////////////						   
							var defamt1=new Array();
							if(!(data[8]==0))
							{
								var deploa=JSON.parse(data[8]);
								if(!(data[14]==1))
								var data2=JSON.parse(data[14]); ///Withdraw Transactions
								else
								var data2=0;
								for(var k=0;k<(deploa.length);k++)
								{
									if(Number(deploa[k][11])>Number(cond))
									{
										var stadat=new Date(document.form.tradat.value);
											var sanamo=Number(deploa[k][2]);  //Total Sanction Amt
											var totwitamt=Number(deploa[k][10]);  //Total withdrawal amt
											var loabal=Number(deploa[k][11]); //Baltopay or Defaulter Amt
											var bal=Number(deploa[k][12]); //Total Loan Paid
											var loanum=deploa[k][1];  //loan number
											var totintamo=0;
											var totpanintamo=0;
											var defamount=0;
											defamt1[k]=0;
											for(var i=0;i<data2.length;i++)
													{
														if(deploa[k][1]==data2[i][1])
														{
															var newbal=0;
															if(bal>=Number(data2[i][5]))
															{
																bal=bal-Number(data2[i][5]);
																newbal=0;
															}
															else 
															{
																newbal=Number(data2[i][5])-bal;
																bal=0;
															}
															var witdat=new Date(data2[i][3]);
															
															var intdat=new Date(document.form.tradat.value);
															var norday=0;
															if(intdat>witdat)
															norday=Math.round((intdat-witdat)/(1000*60*60*24));
														//alert(norday)
															var intamo=((Number(newbal)*norday*Number(data2[i][17]))/36500).toFixed(2);
															totintamo=totintamo+Number(intamo);
															var duedat=new Date(data2[i][4]);
															var panday;
															
															if(intdat>duedat)
															{
																panday=Math.round((intdat-duedat)/(1000*60*60*24));
																defamount=defamount+newbal;
															}
															else
																panday=0;
															var panintamo=((Number(newbal)*panday*Number(data2[i][10]))/36500).toFixed(2);
															totpanintamo=totpanintamo+Number(panintamo);
														}
													}//Inner For loop
													/* intamo1[k]=Math.round(totintamo);
													panamo[k]=Math.round(totpanintamo); */
													defamt1[k]=Math.round(defamount);
													if(defamount>0)
														{
															document.form.cusloadef.value=document.form.cusloadef.value+
																"\n"+(b)+"] "+"Loan Name: "+deploa[k][0]+
																",   Loan No: "+deploa[k][1]+",  Default Amount: "+Math.round(defamount)+".\n";
															b++;
														}
									}
								}
							}

							var str4="\n\n.===="+"SURITY NAMES====.";
							document.getElementById('cusloadef').style.fontWeight='bold';
							document.form.cusloadef.value=document.form.cusloadef.value+str4;
							var c=1;
							if(!(data[6]==0))
							{
								var insloa=JSON.parse(data[6]);
								for(var i=0;i<(insloa.length);i++)
								{
									/* if(defamt2[i]>0)
									{ */
									if(Number(insloa[i][2])>0)
									{
										document.form.cusloadef.value=document.form.cusloadef.value+
										"\n"+(c)+"] "+"Loan Name: "+insloa[i][0]+
										",   Loan No: "+insloa[i][1]+".\n Surity1: "+insloa[i][3]+
										".\n Surity2: "+insloa[i][4]+".\n Surity3: "+insloa[i][5]+".\n";
										c++;
									}
									//}
								}  
							}
							if(!(data[7]==0))
							{
								var noninsloa=JSON.parse(data[7]);
								for(var j=0;j<(noninsloa.length);j++)
								{
									/* if(defamt[j]>0)
									{ */
									if(Number(noninsloa[j][7])>0)
									{
										document.form.cusloadef.value=document.form.cusloadef.value+
										"\n"+(c)+"] "+"Loan Name: "+noninsloa[j][0]+
										",   Loan No: "+noninsloa[j][1]+".\n Surity1: "+noninsloa[j][3]+
										".\n Surity2: "+noninsloa[j][4]+".\n Surity3: "+noninsloa[j][5]+".\n";
										c++;
									}
									//}
								}  
							}
							if(!(data[8]==0))
							{
								var deploa=JSON.parse(data[8]);
								for(var k=0;k<(deploa.length);k++)
								{
									/*  if(defamt1[k]>0)
									{ */
									if(Number(deploa[k][11])>0)
									{
										document.form.cusloadef.value=document.form.cusloadef.value+
										"\n"+(c)+"] "+"Loan Name: "+deploa[k][0]+
										",   Loan No: "+deploa[k][1]+".\n Surity1: "+deploa[k][3]+
										".\n Surity2: "+deploa[k][4]+".\n Surity3: "+deploa[k][5]+".\n";
										c++;
									}
									//}
								}  
							}

						 	///////////////////////////////////////////////////////////////////////////  
						    var str3=".="+"SURITY FOR LOANS DETAIL=.";
							document.getElementById('surdet').style.fontWeight='bold';
							document.getElementById('surdet').style.color='green';
							// document.form.surdet.value=document.form.surdet.value+str3;
							var d=1;
							if(!(data[15]==1))
							{
								//alert(data[15])
								var sur=JSON.parse(data[15]);
								for(var i=0;i<(sur.length);i++)
								{
									var trandat= new Date(sur[i][5]);  //withdaraw date
									var casday = trandat.getDate();
									var casmon = trandat.getMonth() + 1;
									var casyea = trandat.getFullYear();
									if(casday < 10) casday = "0"+ casday
									if(casmon < 10) casmon = "0"+ casmon
									casdat = `${casday} - ${casmon} - ${casyea}`;

									if(Number(sur[i][4])>0)
									{
										document.form.surdet.value=document.form.surdet.value+
										"\n\n"+(d)+"] "+"Loan Name: "+sur[i][0]+",   Loan No: "+sur[i][1]+
										",   Customer Id: "+sur[i][2]+",   Loaner Name: "+sur[i][3]+",   Loan Bal: " + 
										Math.round(sur[i][4]) + ",   Loan Withdrawal Date: " + casdat  + ".";
										d++;
									}
								}  
							}
					   }
					}
				}
				xmlhttp.send(null);
			}
}
function checkblock()
{
	if(document.form.tratyp.value==2 && Number(document.form.blosta.value)==1)
   {
		var save=document.getElementById('save');
		save.style.visibility = 'hidden';
		document.getElementById('close').style.visibility = 'hidden';
		$(document).keypress(
		  function(event)
		  {
			if (event.which == '13' && document.form.tratyp.value==2 && Number(document.form.blosta.value)==1)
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
		document.getElementById('close').style.visibility = 'visible';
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
					<font color="white" size="5">SB TRANSACTION</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >                 

<form name="form" action="<?php $_PHP_SELF ?>" method="POST" id="form1"
onsubmit="return message();"> 
<table style="width:10%;align:left">
<tr>
<td>
<input type="hidden" name="bracod" value="<?php echo $_SESSION['branchcode'];?>" />

<font color="red">*</font><font color="white">Transaction Date</font> <br>
<input type="date" name="tradat" value="<?php echo $_SESSION['logdate'];?>" required id="tradat" style="width:180px"/>
</td>
<td><font color="red">*</font><font color="white">Voucher No</font><br>
<input type="text" name="vounum" required autocomplete="off" size="15px"/>
<input type="hidden" name="sta" />
</td>
<td>
<font color="red">*</font><font color="white">Deposit Types</font><br>
<?php
$sql1="select deptypeng from mastersb order by deptypeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="sbdep" onfocusout="printcuslisandoldbal(this.value,1)" required style="width:200px;height:28">';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td rowspan="6" style="vertical-align:top">
<fieldset style="margin:20px">
<legend align="center" style="font-size:9px;font-weight:bold"><button type="button" class="btn btn-info  btn-lg" onclick="showphoto()" style="width:90;height:30;font-size:12px">Show Images</button></legend>
&nbsp; &nbsp; Photo<br>
<img src="" id="pho" style="width:100px; height:80px; float:left;margin-left:20px"><br><br>
&nbsp; &nbsp; Signature<br>
<img src="" id="sig" style="width:100px; height:80px; float:left;margin-left:20px">
</fieldset>
</td>

<!--<td rowspan="10" style="vertical-align:top;background-color:gray"><center>
&nbsp; &nbsp; <button type="button" class="btn btn-info btn-lg" style="font-weight:bold" 
onclick="showdetail()">Show Loan Detail</button><br>
<br></td>--->
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<!---<td>Cus List<br>
<select name="cuslis" id="cuslis" multiple onfocusout="printaccnumandnam()"
style="width:163px" size="3">
</select>
</td>-->
<td colspan="2">
<font color="red">*</font><font color="white">Customer Name / Customer ID</font><br>
<?php
include 'cusnam1.php';
?>
</td>
<td style="vertical-align:top">
<font color="red">*</font><font color="white">Account No</font><br>
<select name="accnum" id="accnum" required onfocusout="printcusnam(this.value)" style="height:28;width:200;"/>
<option></option>
</select>
<input type="hidden" name="blosta"/>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td>
<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>">
<font color="red">*</font><font color="white">Old Balance</font><br>
<input type="text" name="oldbal" required readonly size="15px" /></td>
<td><fieldset><legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked onclick="hidebox()" /> Cash &nbsp; &nbsp;
<input type="radio" name="traby" value="2" onclick="printbox()"/> Contra<br>
<input type="radio" name="traby" value="3" onclick="hidebox1()" > Transfer 
</fieldset></td>
<td>
<font id="chenum" color="black"><font color="white">Check.No</font><br>
 <input type="text" name="chenum"  size="15" autocomplete="off"/></font>
<font id="tratypdep" color="black"><font color="red">*</font><font color="white">Deposit Type</font><br>
<?php
$sql2="select deptypeng from mastersb order by deptypeng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	echo '<select name="trato" id="trato" onfocusout="printcuslisandoldbal(this.value,2)" style="height:27;width:200">';
	echo'<option> </option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
?>
</font>
<font id="accno" color="black"><font color="red">*</font><font color="white">Acc.No</font><br>
<select name="traaccnum" id="traaccnum" style="height:27;width:200" onfocusout="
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
</font>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset style="width:190px"><legend align="center">Transaction Type</legend>
<span id="cre">
<input type="radio"  name="tratyp" value="1" checked onclick="calculation();" onfocusout="checkblock()"/> Credit </span>&nbsp; &nbsp;
<input type="radio" name="tratyp" value="2" onclick="calculation();" onfocusout="checkblock()"/> Debit
</fieldset></td>

<td>
<font color="red">*</font><font color="white">Transaction Amount</font><br>
<input type="text" name="traamo" onchange="calculation();" onfocusout="checkblock()" onkeyup="checktraamo(this.value)"
required size="15px"/></td>
<td><font color="red">*</font><font color="white">New Balance</font><br>
<input type="text" name="newbal" required readonly size="15px"/></td>
<td>
<font color="white">Narration</font><br>
<textarea rows="1" name="nar" cols="15"></textarea></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4">
&nbsp; <button class="btn btn-info btn-lg" style="font-size:20px;width:100px;height:45px" type="submit" id="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px"
onclick="document.getElementById('form1').reset();
				document.form.tradat.focus();
					var chenum=document.getElementById('chenum');
	chenum.style.display='none';
	var cre=document.getElementById('cre');
	cre.style.visibility='visible'; 
	var tratypdep=document.getElementById('tratypdep');
	tratypdep.style.display='none';
	  var accno=document.getElementById('accno');
	accno.style.display='none';
	var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
	 document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	 var select2=document.getElementById('accnum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							var select2=document.getElementById('traaccnum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							//Clearing the Table Values
	var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	"/><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;
<a href="sbpassbook.php" class="btn btn-info btn-lg" style="font-size:15px;width:150px;height:60px">
<span class="glyphicon glyphicon-print"><b> PRINT <br> PASSBOOK</span></a> &nbsp;
<button type="button"  class="btn btn-info btn-lg" style="font-size:19px;width:160px;height:45px" 
onclick="sbclose()" id="close">
<span class="glyphicon glyphicon-remove"><b>CLOSE SB</span></button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:110px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
<br><br>
<center><div id="statement"><font color="red">Customer Is Blocked</font></div></center>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>

<tr bgcolor="gray">
<td colspan="4"><center>
<input type="button" onclick="passbook()" class="btn btn-info btn-lg" value="Show Passbook"
style="font-weight:bold">  &nbsp; &nbsp; &nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-weight:bold" 
onclick="showdetail()">Show Loan Detail</button>
<br><br>
<table border="2" class="Blanktable" style="width:100%;display:none" id="table">
<tr bgcolor="#C0C0C0">
<td style="width:5%"><b>Sl.No</td>
<td style="width:10%"><b>Voucher.No</td>
<td style="width:20%"><b>Cash Date</td>
<td><b>Credit</td>
<td><b>Debit</td>
<td><b>Balance</td>
<td><b>Tra By</td>
<td><b>Narration</td>
</tr>
</table><br>

<div id="loadet" style="display:none">
<div style="background-color:#282828;color:white"><center>LOAN &nbsp; DETAIL</center></div>
<textarea style="text-align:justify;text-justify:inter-word;font-size:17px;" cols="83" rows="5" id="loandetail" name="cusloadet"  readonly></textarea><br><br>
<div style="background-color:#282828;color:white"><center>LOAN &nbsp; DEFAULTOR &nbsp; DETAIL</center></div>
<textarea style="text-align:justify;text-justify:inter-word;font-size:17px;" cols="83" rows="5" name="cusloadef" id="cusloadef" readonly></textarea><br><br>
<div style="background-color:#282828;color:white"><center>SURITY &nbsp; FOR &nbsp; LOANS &nbsp; DETAIL</center></div>
<textarea style="text-align:justify;text-justify:inter-word;font-size:17px;" cols="83" rows="5" name="surdet" id="surdet" readonly></textarea>
</div>

</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>
<tr bgcolor="gray"></tr>

</table>
</table>
</form>
</div>
</div>
</div>
</center>
</body>
</html>