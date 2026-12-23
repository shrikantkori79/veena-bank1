<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
else
{
	if((!empty($_POST["vocnum"])) && ($_POST["sta"]==1))
   {
	   $nar=0;
	   $chenum=0;
	   if(!empty($_POST['nar']))
		$nar=$_POST['nar'];
		
	if($_POST['traby']==2)
	$chenum=$_POST['chenum'];

$sql11="select heanameng,heanamkan from masterhead where idno='2'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);

$datatildat = date('Y-m-d',strtotime($_POST['datatildat']));
////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{	
	$sql1="insert into temp_rddeposit(typofrd,accnum,cernum,tradat,credit,enddat,nar,
	vounum,creusenam,agenum,bracod,traby,chenum,cusnam) values('".$_POST['typofrddep']."','".$_POST['accnum']."',
	'".$_POST['cernum']."','".$_POST['casdat']."','".$_POST['totvouamo']."','".$datatildat."',
	'".$nar."','".$_POST['vocnum']."','".$_SESSION['username']."','".$_POST['rdagenum']."',
	'".$_SESSION['branchcode']."','".$_POST['traby']."','".$chenum."','".$_POST['cusnam']."')";
	$result1=mysqli_query($con,$sql1);
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idnum) from temp_rddeposit where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////
	if($result1)
		echo "<script>alert('Transaction Is Passed to Passing Officer')</script>";
}
else
{
	$passta=3;	
	$sql1="insert into rddeposit(typofrd,accnum,cernum,tradat,credit,enddat,nar,
	vounum,creusenam,agenum,bracod,traby,chenum) values('".$_POST['typofrddep']."','".$_POST['accnum']."',
	'".$_POST['cernum']."','".$_POST['casdat']."','".$_POST['totvouamo']."','".$datatildat."',
	'".$nar."','".$_POST['vocnum']."','".$_SESSION['username']."','".$_POST['rdagenum']."',
	'".$_SESSION['branchcode']."','".$_POST['traby']."','".$chenum."')";
	$result1=mysqli_query($con,$sql1);
	if($result1)
		echo "<script> alert('Rd Deposited Successfully');</script>";
}
if($result1)
{
	//echo "<script> alert('Rd Deposited Successfully');</script>";
	///////////Inserting into Casher Table//////////////////////////////////
	if($_POST['traby']==1)	//Cash
	{
		$amo=$_POST['totvouamo'];
		$sql3="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_POST['casdat']."',1,'".$_POST['typofrddep']."','".$_POST['rdagenum']."','".$_POST['accnum']."',
		'".$_POST['cernum']."',1,0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vocnum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
		,'".$ide."','".$passta."',3)";
		$result3=mysqli_query($con,$sql3);
		if(!$result3)
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}
	}
	else	///////////Inserting into Contra Table//////////////////////////////////
	{
		$amo=$_POST['totvouamo'];
			$sql4="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
			('".$_POST['casdat']."',2,'".$_POST['typofrddep']."','".$_POST['rdagenum']."','".$_POST['accnum']."',
			'".$_POST['cernum']."',1,0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vocnum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
			,0,0,'".$_POST['traby']."','".$chenum."','".$ide."','".$passta."',3)";
			$result4=mysqli_query($con,$sql4);
	}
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
<script src="rdagenam_idfetch.js"></script>
<script src='header.js'></script>
<script src='place.txt'></script>
<script src="rddepfun.js"></script>
<script>
var xmlhttp=newobject();
 window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	 var cal=document.getElementById("cal");
	cal.style.visibility="hidden";
	var table1=document.getElementById("table1");
	table1.style.visibility="hidden";
	window.history.forward(0);
	document.form.casdat.focus();
	////Date lock Check
	if(sessionStorage.getItem("datelockstatus")==1)
		document.getElementById("casdat").readOnly=true;
	else if(sessionStorage.getItem("datelockstatus")==0)
		document.getElementById("casdat").readOnly=false;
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
}

function closecal()
{
	var chenum=document.getElementById("cal");
	chenum.style.visibility="hidden";
}
function showcal()
{
	var cal=document.getElementById("cal");
	cal.style.visibility="visible";
}

function hidebox()
{
	document.form.nar.focus();
	var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	
}
var select1;
var select2;
var select3;
var instyp1;
var ltradat;
function printdepandtradet()
{
	var cernum=document.form.cernum.value;
if(cernum)
{
	var typofrddep=document.form.typofrddep.value;
	var accnum=document.form.accnum.value;
	var totvouamo=document.form.totvouamo.value;
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table.deleteRow(j);
	}
	if(xmlhttp && accnum && typofrddep)
			{ 
				 xmlhttp.open("GET","rdperandtrafetch.php?typofrddep="+typofrddep+
				 "&accnum="+accnum+"&cernum="+cernum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
							var  data=xmlhttp.responseText.split("||");
							//alert(data);
				        if(xmlhttp.responseText)
						{
							var matdat=new Date(document.getElementById('matdat').innerHTML);
							var tradat=new Date(document.form.tradat.value);
							document.form.totvouamo.value=0;
							
							
							var lastradat1=new Date(data[10]);
							if(lastradat1>tradat)
							{
								alert("Cash Book Date Is Less Than Last Transaction Date");
								document.form.tradat.value=data[10];
							}
							else
							{
								var matdat1=new Date(data[1]);
								/* if(tradat>matdat1)
								{
									alert("Your Account is Matured,Create New RD Account");
									document.getElementById("form").reset();
								}
								else
								{ */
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
							document.getElementById('depamo').innerHTML=data[2];
							document.getElementById('depint').innerHTML=data[3];
							if(data[4]==1)
								var instyp="Monthly Instalment";
							if(data[4]==3)
								var instyp="Quarterly Instalment";
							if(data[4]==6)
								var instyp="Half Yearly Instalment";
							if(data[4]==12)
								var instyp="Yearly Instalment";
							document.getElementById('instyp').innerHTML=instyp;
							document.getElementById('nom').innerHTML=data[5];
							document.getElementById('rel').innerHTML=data[6];
							
							 //Displaying Last Transaction Date
							// alert(data[0])
						    ltradat=data[10];
							var mydate=new Date(data[10]);
								var staday=mydate.getUTCDate();
									var stamon=mydate.getUTCMonth()+1;
									var stayea=mydate.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var lastradat1=staday+"/"+stamon+"/"+stayea;
									document.form.lastradat.value=lastradat1;
							
							//Displaying No.of Installment
							instyp1=Number(data[4]);
							//alert(instyp1)
							//var totday=Math.round((tradat-mydate)/(1000*60*60*24));
							//var mon=Math.trunc(totday/(30*instyp1));
							
var mon=Math.trunc((tradat.getUTCMonth() - mydate.getUTCMonth() + (12 * (tradat.getUTCFullYear() - mydate.getUTCFullYear())))/instyp1);
								//alert(mon)
									var dat1=mydate.getUTCDate();
									var lastDayOfMonth1 = new Date(mydate.getUTCFullYear(), mydate.getUTCMonth()+1, 0);
									var mon1day=lastDayOfMonth1.getUTCDate()+1;
									
									var dat2=tradat.getUTCDate();
									if((!((tradat.getUTCFullYear())%4==0)) && dat1==29 && (tradat.getUTCMonth()==1))
										dat1=Number(dat1)+2;
									//alert(dat1)
									var lastDayOfMonth2 = new Date(tradat.getUTCFullYear(), tradat.getUTCMonth()+1, 0);
									var mon2day=lastDayOfMonth2.getUTCDate()+1;
									//alert(mon1day)
									if(instyp1==12)
									{
										//alert(mon)
										if((tradat.getUTCMonth()==1) && (mydate.getUTCMonth()==1) && (!((tradat.getUTCFullYear())%4==0)) && mydate.getUTCDate()==29)
										{
											if(tradat.getUTCDate()<28)
											mon--;
										}
										else if((tradat.getUTCMonth()==1) && (mydate.getUTCMonth()==1) && ((tradat.getUTCFullYear())%4==0) && mydate.getUTCDate()==29)
										{
											if(tradat.getUTCDate()<29)
											mon--;
										}
										else if(tradat.getUTCMonth()==mydate.getUTCMonth())
										{
											if(tradat.getUTCDate()<mydate.getUTCDate())
											mon--;
										}
									}
									else if(!(instyp1==12) && tradat.getUTCDate() < mydate.getUTCDate() && ( !(dat1==mon1day) || !(dat2==mon2day)))
										mon--;
									
							document.form.noofins.value=mon;
							//Displaying Installment Last Date
							
							var date=mydate.getUTCDate();
								var month=mydate.getUTCMonth();
								var year=mydate.getUTCFullYear();
								if(instyp1==12)
									{
										if(month==1 && (year%4==0))
										{
											var da=mydate.getUTCDate();
											mydate.setUTCMonth(month+(instyp1*mon));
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
											mydate.setUTCFullYear(year+mon);
										}
									}
									else
									{
										var da1=mydate.getUTCDate();
										if(da1==31)
										{
											mydate.setUTCDate(da1-3);
											mydate.setUTCMonth(month+(instyp1*mon));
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
											mydate.setUTCMonth(month+(instyp1*mon));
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
										   mydate.setUTCMonth(month+(instyp1*mon));		
									}
									var dd=mydate.getUTCDate();
									var mm=mydate.getUTCMonth()+1;
									var yyyy=mydate.getUTCFullYear();
									if(dd<10)
									dd="0"+dd;
									if(mm<10)
										mm="0"+mm;
									var lastradat1=dd+'/'+mm+'/'+yyyy; //Installment Date
									document.form.tildat.value=lastradat1;
									document.form.datatildat.value=mydate.toISOString().split('T')[0];
									/* var dayofmonth=lastradat.getUTCDate();
							lastradat.setUTCDate(dayofmonth+(30*mon*instyp1));
							document.form.datatildat.value=lastradat.toISOString().split('T')[0];
							var staday=lastradat.getUTCDate();
									var stamon=lastradat.getUTCMonth()+1;
									var stayea=lastradat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var lastradat1=staday+"/"+stamon+"/"+stayea;
							document.form.tildat.value=lastradat1; */
							//Displaying no.of installment Amount
						    document.form.insamo.value=data[2];
							//Displaying Total Voucher Amount
							document.form.totvouamo.value=mon*Number(data[2]); 
							//}
							}
						} 
					}
				}
				xmlhttp.send(null);
		}
}		
}
function showinstallment()
{
	//empty();
	var typofrddep=document.form.typofrddep.value;
	var rdagenum=document.form.rdagenum.value;
	var accnum=document.form.accnum.value;
	var cernum=document.form.cernum.value;
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table.deleteRow(j);
	}
	if(xmlhttp && typofrddep && rdagenum && accnum && cernum)
	{ 
		xmlhttp.open("GET","rdinstallmentfetch.php?rdagenum="+rdagenum
		+"&accnum="+accnum+"&typofrddep="+typofrddep+"&cernum="+cernum,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200)
			{
				//alert(xmlhttp.responseText);
				data1=JSON.parse(xmlhttp.responseText);
					var table=document.getElementById("table");
					var rowcount=table.rows.length;
					
						var insamo=Number(data1[0][0]);
						var noofins=Number(data1[0][1]);
						var instyp=Number(data1[0][2]);
						var  intper=Number(data1[0][3]);
						var extint=Number(data1[0][4]);
						var totint=extint+intper;
						
						
							var totdep=0;
							var intear=0;
							var intear1=0;
							var matamo=0;
							var days=30;
							
							for(var j=0;j<noofins;j++)
							{
								var mydate=new Date(data1[0][5]);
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
								
								///////////Table Display////////////////////////////
								var table=document.getElementById("table");
								var rowcount=table.rows.length;
								var row=table.insertRow(rowcount);
								row.style.textAlign="right";
								var cell1=row.insertCell(0);
								cell1.innerHTML=document.form.accnum.value;
								var cell1=row.insertCell(1);
								cell1.innerHTML=document.form.cernum.value;
								var cell1=row.insertCell(2);
								cell1.innerHTML=j+1;
								var cell2=row.insertCell(3);
								cell2.innerHTML=insamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cell3=row.insertCell(4);
								totdep=totdep+insamo;
								cell3.innerHTML=totdep.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cell4=row.insertCell(5);
								intear=(((Number(totdep)+intear)*totint)/1200)+intear;
								var intear1=intear.toFixed(2);
								cell4.innerHTML=intear1.toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cell5=row.insertCell(6);
								matamo=totdep+Number(intear1);
								cell5.innerHTML=matamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cell6=row.insertCell(7);
								cell6.innerHTML=dt;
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
	var tradat=document.form.tradat.value;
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
	
	var table1=document.getElementById("table1");
	table1.style.visibility="visible";
	mywin1.document.write(text); //Header File
	mywin1.document.write('<hr>');
	mywin1.document.write('<center><font size="4"><b>RD Passbook</font></center><br>');
	mywin1.document.write('<center><font size="4"><b>Branch Name: '+document.form.branam.value+'</font></center>');
	mywin1.document.write('<hr>');
	mywin1.document.write('<p style="margin-left:80px;"><b>Account No:</b>'+document.form.accnum.value+'<br>');
	mywin1.document.write('<b>Accounter Name:</b>'+document.form.cusnam.value+'<br>');
	mywin1.document.write('<b>RD Type:</b>'+typofrddep+'<br>');
	mywin1.document.write('<p style="margin-left:80px;">'+table1.outerHTML+'</p');

	var table1=document.getElementById("table1");
	table1.style.visibility="hidden";
	
	/* mywin1.print();
	mywin1.close(); */ 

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
function printagentname1(agenum)
{
	empty();
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table.deleteRow(j);
	}
	printagenam(agenum);
}
function printagentnumber(agenam)
{
	empty();
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table.deleteRow(j);
	}
	printagenum(agenam);
}
function empty()
{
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
	var msg=confirm('Do You Want To Deposit?');
	if(msg)
		document.form.sta.value=1;
	else
	{
		alert("You Have Cancled");
		document.form.sta.value=2;
	}
}
</script>
<style>
.boxed{ border:1px solid black;
width:320px;
height:220px;}
</style>
</head>

<body  oncontextmenu="return false">
<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>
<?php include "formhead.php"; ?>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary">
				  <div class="panel-heading">
				 <h3 class="panel-title">
				  <table style="width:100%;margin-left:-1%"><tr><td align="lift">
					<font color="white" size="5">RD DEPOSIT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">          
<form name="form" id="form" action="<?php $_PHP_SELF ?>" method="POST" onsubmit="return message();" >
<table style="width:10%;align:left;margin-top:-1%">

<tr>
<td><font color="red">*</font><font color="white">Transaction Date</font><br>
<input type="date" name="casdat" id="casdat" value="<?php echo $_SESSION['logdate'];?>" id="dat"
onfocusout="printdepandtradet()" required style="width:200px"></td>
<td><font color="red">*</font><font color="white">Till Date</font><br>
<input type="date" name="tradat" id="tradat" value="<?php echo $_SESSION['logdate'];?>" id="dat"
onfocusout="printdepandtradet()" required style="width:180px"></td>
<td><font color="red">*</font><font color="white">Voucher No</font><br>
<input type="text" name="vocnum" required autocomplete="off" size="15">
<input type="hidden" name="sta" />
</td>

<td rowspan="3" style="vertical-align:top">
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
</td>
</tr>

<tr>
<td><font color="red">*</font><font color="white">RD Type</font><br>
<?php
$sql1="select rddepeng from masterrd order by rddepeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofrddep" onfocusout="printrdagentnumandnam(this.value)"  required  style="height:28;width:200">';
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
<option></option></select></td>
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
 onfocusout="printaccnumandnam(this.value)"  size="3" ></select>
</td>--->
<td colspan="2" style="vertical-align:top">
<font color="red">*</font><font color="white">Customer Name / ID</font><br>
<?php
include 'cusnam1.php';
?>
</td>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Account No</font><br>
<select name="accnum" id="accnum" required onfocusout="printcusnam(this.value,1)" style="height:28;width:180"/>
<option></option></select>
</td>
</tr>

<tr>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Certificate No</font><br>
<select name="cernum" id="cernum" onfocusout="printdepandtradet()" required style="height:28;width:200"></select>
</td>
<td colspan="2" rowspan="2" style="vertical-align:top">
<fieldset style="width:330px;margin:10px">
<legend align="center" style="font-size:20px;font-weight:bold">
<button type="button" class="btn btn-info  btn-lg" onclick="showphoto()" style="font-weight:bold;height:40">Show Images</button>
</legend>
&nbsp; &nbsp; Photo &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Signature <br>
<img src="" id="pho" style="width:125px; height:80px; float:left;margin-left:20px">
<img src="" id="sig" style="width:125px; height:80px; float:left;margin-left:20px">
</fieldset>
</td>
<td>
</td>
 </tr>
 
 <tr>
 <td style="vertical-align:top"><fieldset style="width:90%"><legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked onchange="hidebox()"  /> Cash &nbsp;
<input type="radio" name="traby" value="2" onchange="printbox()" /> Contra<br>
<input type="text" name="chenum" id="chenum" size="10" autocomplete="off"  placeholder="check.no"/>
</fieldset>
</td>
 </tr>

<tr>
<td colspan="2" style="vertical-align:top">
<fieldset style="width:400px;margin:5px">
<legend align="center" style="font-size:15px;font-weight:bold">Transaction Detail</legend>
<table class="table" style="width:70%;align:left">
<tr>
<td><font color="red">*</font>Las Tra Dat <br>
<input type="text" class="tradet"  name="lastradat" required readonly size="7"></td>
<td><font color="red">*</font>Till Date <br>
<input type="text"  class="tradet" name="tildat" required readonly size="7" ></td>
<input type="hidden"  class="tradet" name="datatildat" required readonly size="7" ></td>
<td><font color="red">*</font>No.of Inst<br>
<input type="text"  class="tradet" name="noofins" autocomplete="off" required
 onkeyup="
if(isNaN(this.value))
{
	alert('Alphabates Are Not Allowed');
	this.value='';
	this.focus();
}
else
{
	var mydate=new Date(ltradat);
								var date=mydate.getUTCDate();
								var month=mydate.getUTCMonth();
								var year=mydate.getUTCFullYear();
								
									if(instyp1==12)
									{
										if(month==1 && (year%4==0))
										{
											var da=mydate.getUTCDate();
											mydate.setUTCMonth(month+(instyp1*(this.value)));
											var ye=mydate.getUTCFullYear();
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
											mydate.setUTCFullYear(year+(this.value));
										}
									}
									else
									{
										var da1=mydate.getUTCDate();
										if(da1==31)
										{
											mydate.setUTCDate(da1-3);
											mydate.setUTCMonth(month+(instyp1*(this.value)));
											var mon=mydate.getUTCMonth();
											var yea=mydate.getUTCFullYear();
											if(mon==0 || mon==2 || mon==4 || mon==6 || mon==7 || mon==9 || mon==11)
												mydate.setUTCDate(31);
											else if(mon==1)
											{
												if(yea%4==0)
												mydate.setUTCDate(29);
											    else
												mydate.setUTCDate(28);	
											}
											else if(mon==3 || mon==5 || mon==8 || mon==10)
												mydate.setUTCDate(30);
										}
									   else if(da1==30 || da1==29)
									   {
										   mydate.setUTCDate(da1-3);
											mydate.setUTCMonth(month+(instyp1*(this.value)));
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
										   mydate.setUTCMonth(month+(instyp1*(this.value)));
												
									}
									var dd=mydate.getUTCDate();
									var mm=mydate.getUTCMonth()+1;
									var yyyy=mydate.getUTCFullYear();
									if(dd<10)
									dd='0'+dd;
									if(mm<10)
										mm='0'+mm;
									var dt=dd+'/'+mm+'/'+yyyy; //Installment Date
								document.form.tildat.value=dt;
								document.form.datatildat.value=mydate.toISOString().split('T')[0];
								document.form.totvouamo.value=this.value*Number(document.form.insamo.value);
}" size="7"></td>
</tr>

<tr>
<td><font color="red">*</font>Inst Amt<br>
<input type="text" class="tradet"  name="insamo" size="7" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
document.form.totvouamo.value=this.value*Number(document.form.noofins.value);
"></td>
<td><font color="red">*</font>Tot Vou Amt<br>
<input type="text" class="tradet"  name="totvouamo" size="10" readonly></td>
<td><font color="red">*</font>Narration<br>
<textarea cols="7"  class="tradet" rows="1" name="nar"></textarea></td>
</tr>
</table>
</fieldset>
</td>

<td colspan="2" style="vertical-align:top">
<fieldset style="width:350px;margin:5px;height:250">
<legend align="center" style="font-size:15px;font-weight:bold">Deposit Detail</legend>
<table class="table" style="width:70%;align:left">
<tr>
<td><font color="red">*</font>Dep Date <br>
<div class="border" name="depdat" id="depdat" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Mat Date <br>
<div class="border" name="matdat" id="matdat" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Dep Amount<br>
<div class="border" name="depamo" id="depamo" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>

<tr>
<td><font color="red">*</font>Dep Int%<br>
<div class="border" name="depint" id="depint" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td ><font color="red">*</font>Inst Type<br>
<div class="border" name="instyp" id="instyp" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Nominee<br>
<div class="border" name="nom" id="nom" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>

<tr>
<td colspan="2" ><font color="red">*</font>Relation<br>
<div class="border" name="rel" id="rel" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>
</table>
</fieldset>
<!---<font color="pink">If Account Closing Is PreMatured Then<br> Highlight The Information Here</font><br><br>
--></td>
</tr>
<td colspan="4">
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit" name="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick=" document.getElementById('form').reset();
empty();
var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
/* 	var select3= document.getElementById('cuslis');
						select3.options.length=0; */
						var select7= document.getElementById('cernum');
						select7.options.length=0;
						 var select2= document.getElementById('accnum');
						select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							
						var select2=document.getElementById('rdagenum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							
	var select2=document.getElementById('rdagenam');
			select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							document.getElementById('pho').src='';
	document.getElementById('sig').src='';
	var table=document.getElementById('table');
	var rowcount1=table.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table.deleteRow(j);
	}
	document.form.casdat.focus();
 "><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;
 <a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
 &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<button type="button" class="btn btn-info" onclick="passbook()" class="btn btn-info btn-lg"
 style="font-size:16px;width:200px;height:55px"> 
 <span class="glyphicon glyphicon-print" ><b> SHOW/PRINT<br>PASSBOOK</span></button><br><br>
</td>
<tr>
</tr>

<tr>
<td colspan="4" bgcolor="gray">
</td>
</tr>

<tr bgcolor="gray">
<td colspan="4"><br><center><input type="button" class="btn btn-info btn-lg" onclick="showinstallment()" value="Show Installment"
style="font-weight:bold"><br><br>
<table  border="1" id="table" cellspacing="0" cellpadding="2" class="Blanktable" style="width:70%">
<tr align="center" bgcolor="#C0C0C0">
<td><b>Account No</td>
<td><b>Cer No</td>
<td><b>Month</td>
<td><b>Dep Amt</td>
<td><b>Total Dep Amt</td>
<td><b>Int Earned</td>
<td><b>Maturity Amt</td>
<td style="width:20%"><b>Ins Date</td>
</tr>
</table><br>

<table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table1">
</table>
<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>"/>
</td>
</tr>

</table>
</form>
</div>
</div>
</div>	
</body>
</html>