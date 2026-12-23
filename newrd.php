<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$clodat="1986-01-01";
$cloamo=0;
$gurnam=0;
$relwitgur=0;

$typofoff=0;
$comper=0;
$witusenam=0;
$comamo=0;
$nar=0;
$misc=0;

$vounum=0;
$sta=1;
$wittraby=0;
$chenum=0;
$intamo=0;

if(empty($_POST['chenum']))
	$chenum=0;
else
	$chenum=$_POST['chenum'];

if(!empty($_POST["rddep"])) 
{
	$sql1="select cernum from depositrdnew where bracod='".$_SESSION["branchcode"]."' and typofrd='".$_POST['rddep']."'
			and accnum='".$_POST['accnum']."' and agenum='".$_POST['rdagenum']."' and cernum='".$_POST['cernum']."'";
	$result1=mysqli_query($con,$sql1);
	$row=mysqli_num_rows($result1);
	if($row>0)
	{
		$cernum=$_POST['cernum'];
		echo "<script> alert('Certificate No: $cernum is already created.')</script>"; 
	}
	else if($_POST["sta"]==1 && $row==0)
	{
	   if(empty($_POST["typofoff"]))
		   $typofoff=0;
	   else
		  $typofoff=$_POST["typofoff"]; 
	  
////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
$traby=$_POST['tra'];
if($_SESSION["allpasoffper"]==1)
{
	$sql="insert into temp_depositrdnew(typofrd,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,
	gurnam,nomnam,relwitcust,relwitgur,offer,matdat,intamo,intper,extintper,comper,
	witusenam,comamo,nar,misc,traby,bracod,cernum,instyp,insamo,matamo,vounum,creusenam,
	sta,wittraby,noofins,chenum,cusnam)
	values('".$_POST['rddep']."','".$_POST['rddat']."','".$_POST['rdagenum']."',
	'".$_POST['cusid']."','".$_POST['accnum']."','".$_POST['macnam']."','".$clodat."'
	,'".$cloamo."','".$gurnam."','".$_POST['nomnam']."','".$_POST['relwitcus']."',
	'".$relwitgur."','".$typofoff."','".$_POST['matdat']."','".$intamo."',
	'".$_POST['intper']."','".$_POST['extint']."','".$comper."','".$witusenam."',
	'".$comamo."','".$nar."','".$misc."','".$traby."','".$_SESSION['branchcode']."',
	'".$_POST['cernum']."','".$_POST['typofins']."','".$_POST['insamo']."',
	'".$_POST['matamo']."','".$_POST['vounum']."','".$_SESSION['username']."','".$sta."',
	'".$wittraby."','".$_POST['noofins']."','".$chenum."','".$_POST['cusnam']."')";
	$result=mysqli_query($con,$sql);
	
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idno) from temp_depositrdnew where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////

	$nar1="New Account";
	$chenum=0;
	$record=1; //it means, it is first record
	$sql1="insert into temp_rddeposit(typofrd,accnum,cernum,tradat,credit,enddat,nar,
	vounum,creusenam,agenum,bracod,traby,chenum,record,cusnam) values('".$_POST['rddep']."','".$_POST['accnum']."',
	'".$_POST['cernum']."','".$_POST['rddat']."','".$_POST['insamo']."','".$_POST['rddat']."',
	'".$nar1."','".$_POST['vounum']."','".$_SESSION['username']."','".$_POST['rdagenum']."',
	'".$_SESSION['branchcode']."','".$traby."','".$chenum."','".$record."','".$_POST['cusnam']."')";
	$result1=mysqli_query($con,$sql1);
	if(!$result1)
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	}
	if($result && $result1)
	{
		echo"<script>alert('Transaction Is Passed to Passing Officer')</script>";
	}
}
else
{
	$passta=3;
	$sql="insert into depositrdnew(typofrd,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,
	gurnam,nomnam,relwitcust,relwitgur,offer,matdat,intamo,intper,extintper,comper,
	witusenam,comamo,nar,misc,traby,bracod,cernum,instyp,insamo,matamo,vounum,creusenam,
	sta,wittraby,noofins,chenum)
	values('".$_POST['rddep']."','".$_POST['rddat']."','".$_POST['rdagenum']."',
	'".$_POST['cusid']."','".$_POST['accnum']."','".$_POST['macnam']."','".$clodat."'
	,'".$cloamo."','".$gurnam."','".$_POST['nomnam']."','".$_POST['relwitcus']."',
	'".$relwitgur."','".$typofoff."','".$_POST['matdat']."','".$intamo."',
	'".$_POST['intper']."','".$_POST['extint']."','".$comper."','".$witusenam."',
	'".$comamo."','".$nar."','".$misc."','".$traby."','".$_SESSION['branchcode']."',
	'".$_POST['cernum']."','".$_POST['typofins']."','".$_POST['insamo']."',
	'".$_POST['matamo']."','".$_POST['vounum']."','".$_SESSION['username']."','".$sta."',
	'".$wittraby."','".$_POST['noofins']."','".$chenum."')";
	$result=mysqli_query($con,$sql);

	$nar1="New Account";
	$chenum=0;
	$sql1="insert into rddeposit(typofrd,accnum,cernum,tradat,credit,enddat,nar,
	vounum,creusenam,agenum,bracod,traby,chenum) values('".$_POST['rddep']."','".$_POST['accnum']."',
	'".$_POST['cernum']."','".$_POST['rddat']."','".$_POST['insamo']."','".$_POST['rddat']."',
	'".$nar1."','".$_POST['vounum']."','".$_SESSION['username']."','".$_POST['rdagenum']."',
	'".$_SESSION['branchcode']."','".$traby."','".$chenum."')";
	$result1=mysqli_query($con,$sql1);
	if($result && $result1)
	{
		echo "<script>
		var insamo='".$_POST['insamo'] ."';
		alert('RD Created Successfully, '+insamo+' Credited To Your Account');</script>";
	}
}
///////////Inserting Guardian details//////////////////////////////////////////////
		if($_POST["guanam"])
		{
			$sql1="insert into guardiandetail(deptyp,agenum,accnum,guaid,relwitcus)
			values('".$_POST['rddep']."','".$_POST['rdagenum']."','".$_POST['accnum']."','".$_POST['guaid']."',
			'".$_POST['relwitgau']."')";
			$result1=mysqli_query($con,$sql1);
		}
		//////////////////////////////////////////////

$sql11="select heanameng,heanamkan from masterhead where idno='2'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);
//////////Voucher//////////////////
//////////newrd();
if($result && $result1)
{
	///////////Inserting into Casher Table//////////////////////////////////
	$amo=$_POST['insamo'];
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_POST['rddat']."',2,'".$_POST['rddep']."','".$_POST['rdagenum']."','".$_POST['accnum']."','".$_POST['cernum']."',1,
		0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."','".$ide."','".$passta."',3)";
		$result1=mysqli_query($con,$sql1);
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
<script src="name&idfetch.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script>
window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	 window.history.forward(0); 
document.form.rddat.focus();
////Date lock Check
	if(sessionStorage.getItem("datelockstatus")==1)
		document.getElementById("dat").readOnly=true;
	else if(sessionStorage.getItem("datelockstatus")==0)
		document.getElementById("dat").readOnly=false;	
document.getElementById('gua').style.display="none";	
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
var xmlhttp=newobject();
function validate()
{
	if(document.form.rddep.value=="")
	{
		alert("Provide Type of RD Deposite");
		document.form.insamo.value="";
		document.form.rddep.focus();
		return false;
	}
	else if(document.form.rdagenum.value==0)
	{
		alert("Provide Agent Number");
		document.form.insamo.value="";
		document.form.rdagenum.focus();
		return false;
	}
	else if(document.form.cusid.value==0)
	{
		alert("Provide Customer ID");
		document.form.insamo.value="";
		document.form.cusid.focus();
		return false;
	}
	else if(document.form.macnam.value=="")
	{
		alert("Provide Machine Name");
		document.form.insamo.value="";
		document.form.macnam.focus();
		return false;
	}
	else if(document.form.cernum.value=="")
	{
		alert("Provide Certificate Number");
		document.form.insamo.value="";
		document.form.cernum.focus();
		return false;
	}
	else if(document.form.nomnam.value=="")
	{
		alert("Provide Nominee Name");
		document.form.insamo.value="";
		document.form.nomnam.focus();
		return false;
	}
	else if(document.form.relwitcus.value=="")
	{
		alert("Provide Relation");
		document.form.insamo.value="";
		document.form.relwitcus.focus();
		return false;
	}
	else if(document.form.typofins.value=="")
	{
		alert("Provide Installment Type");
		document.form.insamo.value="";
		document.form.typofins.focus();
		return false;
	}
	else if(document.form.insamo.value=="")
	{
		alert("Provide Installment Amount");
		document.form.insamo.focus();
		return false;
	}
	else if(document.form.noofins.value=="")
	{
		alert("Provide No.of Installment");
		document.form.noofins.focus();
		return false;
	}
	else
	return true;
}
function checkagenum(agenum)
{
	document.form.rdagenam.value="";
	document.form.accnum.value="";
	document.form.cusnam.value="";
	if(isNaN(agenum))
	{
		alert("Alphabates Are Not Allowed");
		document.form.rdagenum.value="";
		document.form.rdagenum.focus();
	}
}
var accnum;
function printagenam(agenum)
{
	document.form.accnum.value="";
	document.form.cusnam.value="";
	document.form.rdagenam.value="";
	 var rddep=document.form.rddep.value;
	
		if(xmlhttp && rddep && agenum)
			{ 
				 xmlhttp.open("GET","rdagentnamefetch.php?agenum="+agenum+
				 "&rddep="+rddep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.rdagenam.value=data[0];
							accnum=data[1];
							document.form.accnum.value=data[1];
					   }
					}
				}
				xmlhttp.send(null);
			}			
}
function printagenum(agenam)
{
	document.form.accnum.value="";
	document.form.cusnam.value="";
	document.form.rdagenum.value="";
	 var rddep=document.form.rddep.value;
	if(xmlhttp && rddep && agenam)
			{ 
				 xmlhttp.open("GET","rdagenumfetch.php?agenam="+agenam+
				  "&rddep="+rddep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
						document.form.rdagenum.value=data[0];
						document.form.accnum.value=data[1];
						accnum=data[1];
						//agecom=data[1];
					   }
						else
						{
							//alert("Agent Name does not exist");
							document.form.rdagenam.value="";
							document.form.rdagenum.value="";
							document.form.rdagenam.focus();
						}
					}
				}
				xmlhttp.send(null);
			}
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
function printaccnumandoff(rddeptyp)
{
	var select1=document.getElementById("rdagenum");
							select1.options.length=0;
							select1.options[select1.options.length] = new Option("");
							var select2=document.getElementById("rdagenam");
							select2.options.length=0;
							select2.options[select2.options.length] = new Option("");
							var select=document.getElementById("typofoff");
							select.options.length=0;
							select.options[select.options.length] = new Option("");
							document.form.accnum.value="";
			if(xmlhttp && rddeptyp)
			{ 
				 xmlhttp.open("GET","accnumfetch.php?rddeptyp="+rddeptyp,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText.split("||");
							var len=Number(data[0]);
							for(var i=1;i<=len;i++)
							{
								select1.options[select1.options.length] = new Option(data[i],data[i]);
							}
							for(var j=i;j<i+len;j++)
							{
								select2.options[select2.options.length] = new Option(data[j],data[j]);
							}
							for(var k=j;k<=(data.length)-2;k++)
							{
								select.options[select.options.length] = new Option(data[k],data[k]);
							}
						}
					}
				}
				xmlhttp.send(null);
			}
}
function printextraint(offnam)
{
	var typofdep=document.form.rddep.value;
	document.form.extint.value=0;
	if(xmlhttp && offnam && offnam)
			{ 
				 xmlhttp.open("GET","rdoffintfetch.php?offnam="+offnam+"&rddep="+typofdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
				        if(xmlhttp.responseText)
						{
							
							document.form.extint.value=xmlhttp.responseText;
							printmatday();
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
function cleartable()
{
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
		var j=1;
		for (var i=1;i<=rowcount-1;i++)
		{
			table.deleteRow(j);
		}
}
function checkinsamo(insamo)
{
	if(isNaN(insamo))
	{
		alert("Please Enter Amount in Numbers only");
		document.form.insamo.value="";
		document.form.insamo.focus();
	}
}
function checknoofins(noofins)
{
	if(isNaN(noofins))
	{
		alert("Please Enter no.of Installment in Numbers only");
		document.form.noofins.value="";
		document.form.noofins.focus();
	}
}
function printmatday()
{
	cleartable();	
	var noofins=Number(document.form.noofins.value);
	var typofoff=document.form.typofoff.value;
	var insamo=document.form.insamo.value;
	
if((noofins && insamo)|| typofoff)
{
	//alert(document.form.extint.value)
		var res=validate();
	if(!res==false)
	{
		var instyp=Number(document.form.typofins.value);
		
		//displaying the value of interest
		if(xmlhttp)
			{ 
				var typofrd=document.form.rddep.value;
				var noofmon=instyp*noofins;
				 xmlhttp.open("GET","interestfetch.php?typofrd="+typofrd,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText.split("||");
							//alert(data);
							document.form.intper.value="";
							for(var i=0;i<data.length;i=i+2)
							{
								if(noofmon>data[i+1] && noofmon<=data[i+3])
								{
									document.form.intper.value=data[i+2];
									break;
								}
								else if(noofmon<=data[1])
								{
									document.form.intper.value=data[0];
									break;
								} 	 
							}
							if(document.form.intper.value=="")
							{
								alert("No interest is Set");
								document.form.intper.value=0;
							}
							var exxint=0;
							var intper=0;
							 extint=Number(document.form.extint.value);
							 intper=Number(document.form.intper.value);
							var totint=extint+intper;
							var totdep=0;
							var intear=0;
							var intear1=0;
							var matamo=0;
							
						for(var j=0;j<=noofins;j++)
						{
								//////Calculting Installment Date/////////////////
								var mydate=new Date(document.form.rddat.value);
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
									var dd=mydate.getUTCDate();
									var mm=mydate.getUTCMonth()+1;
									var yyyy=mydate.getUTCFullYear();
									if(dd<10)
									dd="0"+dd;
									if(mm<10)
										mm="0"+mm;
									var dt=dd+'/'+mm+'/'+yyyy; //Installment Date
								
								///////////Table Display/////////////////////////////
							if(j<noofins)
							{
								var table=document.getElementById("table");
								var rowcount=table.rows.length;
								var row=table.insertRow(rowcount);
								var cell1=row.insertCell(0);
								cell1.innerHTML=j+1;
								var cell2=row.insertCell(1);
								cell2.style.textAlign="right";
								cell2.innerHTML=Number(document.form.insamo.value).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cell3=row.insertCell(2);
								cell3.style.textAlign="right";
								totdep=totdep+Number(document.form.insamo.value);
								cell3.innerHTML=totdep.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cell4=row.insertCell(3);
								cell4.style.textAlign="right";
								intear=(((Number(totdep)+intear)*totint)/1200)+intear;
								var intear1=intear.toFixed(2);
								cell4.innerHTML=intear1.toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cell5=row.insertCell(4);
								cell5.style.textAlign="right";
								matamo=totdep+Number(intear1);
								cell5.innerHTML=matamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cell6=row.insertCell(5);
								cell6.style.textAlign="right";
								cell6.innerHTML=dt;
							}
						}
	////////////Calculting Maturity Date and maturity days and maturit amount/////////////////
						document.form.matdat.value=mydate.toISOString().split('T')[0];
						var mydate=new Date(document.form.rddat.value);
						var matdat=new Date(document.form.matdat.value);
						var matday=Math.round((matdat-mydate)/(1000*60*60*24));
						document.form.matday.value=matday;
						document.form.matamo.value=Math.round(matamo);
						//document.form.intamo.value=intear.toFixed(2);
					}
					else
						alert(xmlhttp.responseText);
					}
				}
				xmlhttp.send(null);
			}
		}
	}	
}
function printmatamo()
{
	cleartable();	
	var noofins=Number(document.form.noofins.value);
	var typofoff=document.form.typofoff.value;
	var insamo=document.form.insamo.value;
	
	var exxint=0;
	var intper=0;
	intper=Number(document.form.intper.value);
	extint=Number(document.form.extint.value);
	var totint=extint+intper;
	
if((noofins && insamo && intper)|| typofoff )
{
	//alert(document.form.extint.value)
	var res=validate();
	if(!res==false)
	{
		var instyp=Number(document.form.typofins.value);
		var totdep=0;
		var intear=0;
		var intear1=0;
		var matamo=0;
		for(var j=0;j<=noofins;j++)
		{
			//////Calculting Installment Date/////////////////
			var mydate=new Date(document.form.rddat.value);
			var date=mydate.getUTCDate();
			var month=mydate.getUTCMonth();
			var year=mydate.getUTCFullYear();
			if(instyp==12)
			{
				if(month==1 && (year%4==0))
				{
					mydate.setUTCMonth(month+(instyp*j));
					var da=mydate.getUTCDate();
					var ye=mydate.getUTCFullYear();
					if(ye%4==0)
						mydate.setUTCDate(da);
					else
						mydate.setUTCDate(da-1);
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
									var dd=mydate.getUTCDate();
									var mm=mydate.getUTCMonth()+1;
									var yyyy=mydate.getUTCFullYear();
									if(dd<10)
									dd="0"+dd;
									if(mm<10)
										mm="0"+mm;
									var dt=dd+'/'+mm+'/'+yyyy; //Installment Date
								
								///////////Table Display/////////////////////////////
							if(j<noofins)
							{
								var table=document.getElementById("table");
								var rowcount=table.rows.length;
								var row=table.insertRow(rowcount);
								var cell1=row.insertCell(0);
								cell1.innerHTML=j+1;
								var cell2=row.insertCell(1);
								cell2.style.textAlign="right";
								cell2.innerHTML=document.form.insamo.value;
								var cell3=row.insertCell(2);
								totdep=totdep+Number(document.form.insamo.value);
								cell3.style.textAlign="right";
								cell3.innerHTML=totdep;
								var cell4=row.insertCell(3);
								intear=(((Number(totdep)+intear)*totint)/1200)+intear;
								var intear1=intear.toFixed(2);
								cell4.style.textAlign="right";
								cell4.innerHTML=intear1;
								var cell5=row.insertCell(4);
								matamo=totdep+Number(intear1);
								cell5.style.textAlign="right";
								cell5.innerHTML=matamo.toFixed(2);
								var cell6=row.insertCell(5);
								cell6.style.textAlign="right";
								cell6.innerHTML=dt;
							}
						}
							////////////Calculting Maturity Date and maturity days and maturity amount/////////////////
								document.form.matdat.value=mydate.toISOString().split('T')[0];
								var mydate=new Date(document.form.rddat.value);
								var matdat=new Date(document.form.matdat.value);
								var matday=Math.round((matdat-mydate)/(1000*60*60*24));
								document.form.matday.value=matday;
							document.form.matamo.value=Math.round(matamo);
			}
	}	
}
function checkaccnum(accnum1)
{
	var typofdep=document.form.rddep.value;
	if(isNaN(document.form.accnum.value))
	{
		alert("Alphabates are not allowed");
		if(accnum && typofdep)
		document.form.accnum.value=accnum;
		else
		document.form.accnum.value="";	
		document.form.accnum.focus();
	}
}
function verifyacc(anum)
{
	var typofdep=document.form.rddep.value;
	var agenum=document.form.rdagenum.value;
	if(xmlhttp && typofdep && agenum && anum)
			{ 
				 xmlhttp.open("GET","rdaccnumverify.php?anum="+anum+"&typofdep="+
				 typofdep+"&agenum="+agenum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						//alert(xmlhttp.responseText)
				       if(xmlhttp.responseText)
					   {
							var data=xmlhttp.responseText.split("||");
							document.form.cusid.value=data[0];
							document.form.cusnam.value=data[1];
							document.form.cusid.readOnly=true;
							document.form.cusnam.readOnly=true;
					   }
					   else
					   {
						   document.form.cusid.value="";
							document.form.cusnam.value="";
							document.form.cusid.readOnly=false;
							document.form.cusnam.readOnly=false;
					   }
					}
				}
				xmlhttp.send(null);
			}
}
function verifycernum(cernum)
{
	var anum=document.form.accnum.value;
	var rddep=document.form.rddep.value;
	//var cusid=document.form.cusid.value;
	if(xmlhttp && cernum && anum && rddep)
			{ 
				 xmlhttp.open("GET","rdcernumverify.php?anum="+anum+"&rddep="+
				 rddep+"&cernum="+cernum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText=="match")
					   {
							alert("Cetificate Number Already Exist for this Account");
							document.form.cernum.value="";
							//document.form.cernum.focus();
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
function message()
{
	var msg=confirm('Do You Want To Create?');
	if(msg)
		document.form.sta.value=1;
	else
	{
		alert("You Have Cancled");
		document.form.sta.value=2;
		document.form.rddat.focus();
	}
}
function print()
{
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	if(rowcount>1)
	{
		var divToPrint=document.getElementById("table");
		var no=document.form.accnum.value;
		var cusnam=document.form.cusnam.value;
		var rddep=document.form.rddep.value;
		
		var newWin= window.open("");
		 newWin.document.write(text); //Header File
		newWin.document.write('<hr>');
		newWin.document.write('<center><font size="4"><b>RD Deposit Detail</font></center><br>');
		newWin.document.write('<center><font size="2"><b>Branch Name: '+document.form.branam.value+'</font></center>');
		newWin.document.write('<hr>');
		newWin.document.write("Agent No:"+document.form.rdagenum.value+"<br>");
		newWin.document.write("Agent Name:"+document.form.rdagenam.value+"<br>");
		newWin.document.write("Accounter Name:"+cusnam);
		newWin.document.write("<br>Account No:"+no);
		newWin.document.write("<br>RD Name:"+rddep+"<br><br>");
		
		newWin.document.write(divToPrint.outerHTML); //1
		//newWin.document.title="RD Deposit Detail";  //2
		
	 /*   newWin.print();
	   newWin.close(); */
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
					<font color="white" size="5">NEW RD</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	

<form name="form" action="<?php $_PHP_SELF ?>" method="POST" id="form"
onsubmit="return message();"> 
<div id="print">
<table style="width:75%">
<tr>
<td><font color="red">*</font><font color="white">RD Date</font><br>
<input type="date" name="rddat" value="<?php echo $_SESSION['logdate'];?>" id="dat"/>
</td>
<td><font color="red">*</font><font color="white">Type of RD Deposit</font><br>
<?php
$sql1="select rddepeng from masterrd order by rddepeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="rddep" onfocusout="printaccnumandoff(this.value)" required style="width:200px;height:30">';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td><font color="red">*</font><font color="white">Agent Number</font><br>
<select name="rdagenum" id="rdagenum" onchange="printagenam(this.value)"  required style="height:30;width:200"/>
  <option></option>
  </select></td>
<td><font color="red">*</font><font color="white">Agent Name</font><br>
<select name="rdagenam" id="rdagenam" onchange="printagenum(this.value)" required style="height:30;width:170"/>
  <option></option>
  </select>
  </td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td>
  <font color="red">*</font>Voucher Number<br>
<input type="text" name="vounum" required autocomplete="off" size="15">
<input type="hidden" name="sta" />
</td>
<td colspan="2"><font color="red">*</font>Account No &nbsp; &nbsp;  
<font color="red">*</font>Customer Id/Name<br>
<input type="text" name="accnum" required autocomplete="off"
onkeyup="checkaccnum(this.value)" size="7" onfocusout="verifyacc(this.value)"/>

<?php
include 'cusid.php';
?>
<?php
include 'cusnam.php';
?>
</td>
<td><font color="red">*</font>Certificate No<br>
<input type="text" name="cernum" onfocusout="verifycernum(this.value)" required autocomplete="off" size="15" /></td>
</tr>

<tr bgcolor="gray"><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td><font color="red">*</font>Nominee Name<br>
<input type="text" name="nomnam" required autocomplete="off" size="15"/></td>
<td ><font color="red">*</font>Rel With Customer<br>
<input type="text" name="relwitcus" required autocomplete="off" size="15"/></td>
<td><font color="red">*</font>Machine Name<br>
<input type="text" name="macnam" required autocomplete="off" size="15"/></td>
<td><font color="red">*</font>Type of Installment<br>
<select name="typofins"  onchange="printmatday()" required style="height:30;width:178">
<option></option>
<option value="1">Monthly Installment</option>
<option value="3">Quarterly Installment</option>
<option value="6">Half Yearly Installment</option>
<option value="12">Yearly Installment</option>
</td>
</tr>

<tr bgcolor="gray"><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td><fieldset style="width:85%">
<legend style="font-size:13" align="center">Transaction By</legend>
<input type="radio" name="tra" value="1" checked onclick="hidebox()"  /> Cash
<input type="radio" name="tra" value="2" onclick="printbox()" /> Contra
</fieldset></td>
<td colspan=3>
<font id="chenum" color="black">Check.No<br>
 <input type="text" name="chenum"  size="15" autocomplete="off" /></font>
</td>
</tr>

<tr bgcolor="gray"><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr  bgcolor="#E0E0E0">
<td  colspan=4>
<center><b><u><div id="gua1">Guardian Details For Minor Customer</div></u></b></center>
<!-----<div id="gua"><font color="red">*</font>Gaurdian Name  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font color="red">*</font>Relation With Cus<br>
<input type="text" name="guanam" autocomplete="off"  size="15px"/>
&nbsp; &nbsp;
<input type="text" name="relwitgua"   size="15px"/></div>---->
<?php include 'guadesign.php';?>
</td>
</tr>

<tr bgcolor="#E0E0E0"><td colspan=4>&nbsp; &nbsp; </td></tr>
<tr bgcolor="gray"><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td><font color="red">*</font>Installment Amount<br>
<input type="text" name="insamo" required onchange="printmatday()" autocomplete="off" 
onkeyup="checkinsamo(this.value)" size="15"/></td>
<td><font color="red">*</font>No of Installment<br>
<?php
echo '<select name="noofins" id="noofins" onchange="printmatday()" style="height:30;width:180" required />';
echo '<option ></option>';
for($i=1;$i<=250;$i++)
{
	echo '<option>'.$i.'</option>';
}
echo '</select>';
?></td>
<td><font color="red">*</font>Type of offers<br>
<select  name="typofoff" id="typofoff" onchange="printextraint(this.value)"  style="height:30;width:170">
 <option ></option>
  </select>
</td>
<td><font color="red">*</font>Extra Interest%<br>
<input type="text" name="extint" value="0" size="15" onfocusout="printmatday()" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}"/></td>
</tr>

<tr bgcolor="gray"><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td><font color="red">*</font>Maturity Date<br>
<input type="date" name="matdat" size="5" required readonly /></td>
<td><font color="red">*</font>Maturity Days<br>
<input type="text" name="matday" required readonly size="15"/></td>
<td><font color="red">*</font>Interest%<br>
<input type="text" name="intper" value="0" size="15" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();} else printmatamo();"/></td>
<td><font color="red">*</font>Maturity Amount<br>
<input type="text" name="matamo" value="0" readonly required size="15"/>
<input type="hidden" name="intamo"/>
<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>">
</td>
</tr>

<tr bgcolor="gray"><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td colspan="4">
<center><table border="2" id="table" cellpadding="2" cellspacing="0" width="500" class="blanktable" style="width:80%">
<tr bgcolor="#C0C0C0">
<td><b>Month</td>
<td><b>Dep Amt</td>
<td><b>Total Dep</td>
<td><b>Int Earned</td>
<td><b>Maturity Amt</td>
<td style="width:20%"><b>Ins Date</td>
</tr>
</table><br><br>
<button type="button" class="btn btn-info btn-lg"  onclick="print()"/>
<span class="glyphicon glyphicon-print"><b> Print Deposit Detail</span></button>
</center>
</td>
</tr>

<tr bgcolor="gray"><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4"><br><center>
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form').reset();
var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	document.form.rddat.focus();
var select1=document.getElementById('rdagenum');
							select1.options.length=0
							select1.options[select1.options.length] = new Option('');
							var select2=document.getElementById('rdagenam');
							select2.options.length=0
							select2.options[select2.options.length] = new Option('');
							var select=document.getElementById('typofoff');
							select.options.length=0
							select.options[select.options.length] = new Option('');
							 var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a><br>
</center></td>
</tr>

</table>
</div>
</form>
</div>
</div>
</div>	
</center>
</body>
</html>