<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else if(isset($_POST["cover"]) && ($_POST["sta"]==1))
{
	$sql="select `typofsb`, `accnum`, `depdat`, `cusid`, `nomnam`, `relwitcus`, `pasfee`, `entfee`, `mis`, `clodat`, 
	`bracod`, `joi`, `idno` from depositsbnew where accnum='".$_POST["accnum"]."' and typofsb='".$_POST['typofsb']."'
	and bracod='".$_POST['bracod']."'";
	$result=mysqli_query($con,$sql);
	$fie=mysqli_num_fields($result);	
	$res=mysqli_fetch_array($result);
	$cusid=$res[3];
	for($j=0;$j<$fie;$j++)
	{
		$tn[$j]= $res[$j];	
	}
	
	$sql1="SELECT `bracod`, `casnameng`, `casnamkan`, `cusid`, `dat`, `cusnameng`, `dob`, `pla`, `occ`, `cas`, `pri`, 
	`gen`, `qua`, `mobnum`, `phonum`, `pancarnum`, `aadcarnum`, `votcarnumorratcarnum`, `nomnameng`, `relwitcuseng`, 
	`intnum`, `dirnam`, `cusnamkan`, `joista`, `addr1`, `addr2`, `addr3`, `kanaddr1`, `kanaddr2`, `kanaddr3` FROM 
	`customer` WHERE cusid='".$cusid."' and bracod='".$_POST['bracod']."' ";
	$result1=mysqli_query($con,$sql1);
	$fie1=mysqli_num_fields($result1);
	$array1 = mysqli_fetch_array($result1);
	for($j=0;$j<$fie1;$j++)
	{
		$tn1[$j]= $array1[$j];	
	}
	mysqli_close($con); //Closing a Connection
	////////////////INSERTING A DATA INTO MDB ACCESS FILE/////////////////////////////////////	
	include 'crystal_connection.php';
	$sqldel="delete from depositsbnew";
	odbc_exec($crycon,$sqldel);
	//$crycon->Execute($sqldel);

	$sql="insert into depositsbnew(typofsb,accnum,depdat,cusid,nomnam,relwitcus,pasfee,entfee,
	 mis,clodat,bracod, joi, idno)
	values('".$tn[0]."','".$tn[1]."','".$tn[2]."','".$tn[3]."','".$tn[4]."','".$tn[5]."','".$tn[6]."','".$tn[7]."','".$tn[8]."',
	'".$tn[9]."','".$tn[10]."','".$tn[11]."','".$tn[12]."')";
	$exc1=odbc_exec($crycon,$sql);
	//$exc1=$crycon->Execute($sql);

	$sqldel1="delete from customer";
	odbc_exec($crycon,$sqldel1);
	//$crycon->Execute($sqldel1);
	$sql2="insert into customer(`bracod`, `casnameng`, `casnamkan`, `cusid`, `dat`, `cusnameng`, `dob`, `pla`, `occ`, `cas`, 
	`pri`, `gen`, `qua`, `mobnum`, `phonum`, `pancarnum`, `aadcarnum`, `votcarnumorratcarnum`, `nomnameng`, `relwitcuseng`, 
	`intnum`, `dirnam`, `cusnamkan`, `joista`, `addr1`, `addr2`, `addr3`, `kanaddr1`, `kanaddr2`, `kanaddr3`)
		values('".$tn1[0]."','".$tn1[1]."','".$tn1[2]."','".$tn1[3]."','".$tn1[4]."','".$tn1[5]."','".$tn1[6]."','".$tn1[7]."'
		,'".$tn1[8]."','".$tn1[9]."','".$tn1[10]."','".$tn1[11]."','".$tn1[12]."','".$tn1[13]."','".$tn1[14]."','".$tn1[15]."',
		'".$tn1[16]."','".$tn1[17]."','".$tn1[18]."','".$tn1[19]."','".$tn1[20]."','".$tn1[21]."','".$tn1[22]."','".$tn1[23]."',
		'".$tn1[24]."','".$tn1[25]."','".$tn1[26]."','".$tn1[27]."','".$tn1[28]."','".$tn1[29]."')";
	$exc2=odbc_exec($crycon,$sql2);
	//$exc2=$crycon->Execute($sql2);
	odbc_close($crycon);
	# close the connection
	/* $crycon->Close();
	$crycon = null; */
	
	include 'connection.php';
	if($exc1 && $exc2)
		echo"<script>window.open('http://".$ip.":8887/Crystal_reports/SB_COVER_PAGE.rpt')</script>";
//window.open("http://"+javaip+":8887/Crystal_reports/TD_CERTIFICATE.rpt");	
}
?>
<html>
<head>
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script>
var xmlhttp=newobject();
window.onload=function(e){
	window.history.forward(0); 
	document.form.bracod.focus();
   };
    document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("sbtra.php","blankpage");
  };
function printbranchnam(bracod)
{
	document.form.branam.value="";
			if(xmlhttp && bracod)
			{ 
				 xmlhttp.open("GET","branamfetch.php?bcode="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				 {
					if (xmlhttp.readyState==4) 
					{
						var data = xmlhttp.responseText.split("||");
					    if(data[0]=="incorrect")
						{
				           //alert("NO Such Branch Name Exist");
						   document.form.bracod.value="";
						   document.form.branam.value="";
						   document.form.bracod.focus();
						}
						else						
							document.form.branam.value=data[0];
					}	
				}
					xmlhttp.send(null);
			}
}
function printbranchcode(branam)
{
	document.form.bracod.value="";
			if(xmlhttp && branam)
			{ 
				 xmlhttp.open("GET","bracodefetch.php?branam="+branam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4) 
					{
						var data = xmlhttp.responseText.split("||");
					    if(data[0]=="incorrect")
						{
				           //alert("No Such Branch Code Exist");
						   document.form.bracod.value="";
						   document.form.branam.value="";
						   document.form.branam.focus();
						} 
						else 
						document.form.bracod.value=data[0];
					}	
				}
					xmlhttp.send(null);
			}
}
var data;
var select2;
var select1;
var noofrow;
function printaccnum(typofsb)
{
	document.form.cusnam.value="";
	var bracod=document.form.bracod.value;
	select2=document.getElementById("accnum");
	select2.options.length=0
	select2.options[select2.options.length] = new Option("");
	if(xmlhttp && typofsb && bracod)
			{ 
				 xmlhttp.open("GET","sbcuslisfetch.php?typofsb="+typofsb+
				 "&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						//alert(xmlhttp.responseText);
						data=xmlhttp.responseText.split("||");
				        if(xmlhttp.responseText)
						{
							noofrow=data[0];
							for(var i=1;i<=(data.length)-2;i++)
							{
								//select1.options[select1.options.length] = new Option(data[i]+"->"+data[i+1],data[i]+"->"+data[i+1]);
								select2.options[select2.options.length] = new Option(data[i],data[i]);
							}
						}
						else
						{
							alert("No Accounts");
						} 
					}
				}
				xmlhttp.send(null);
		}
}
var data1;
function distab()
{
	//Clearing the Table Values
	var table1=document.getElementById("table1");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 

	//Clearing the Table Values
	var table1=document.getElementById("table2");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	
	var typofsb=document.form.typofsb.value;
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
							alert("No Transaction"); 
						else 
						{
							 data1=JSON.parse(xmlhttp.responseText);
							 var table=document.getElementById("table1");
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
								cell2.innerHTML=data1[i][0];
								var cell3=row.insertCell(2);//vounum
								cell3.innerHTML=data1[i][1];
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
function printtable()
{

	//Clearing the Table Values
	var table1=document.getElementById("table2");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	
	var sl1=document.form.staslno.value;
	var sl2=document.form.endslno.value;
	var table2=document.getElementById("table2");
	
	var table1=document.getElementById("table1");
	var rowcount1=table1.rows.length;

									/* var rowcount2=table2.rows.length;
									var row=table2.insertRow(rowcount2);
										row.style.textAlign='center';
									var cell1=row.insertCell(0);
									//cell1.innerHTML=rowcount2;
									cell1.innerHTML="&nbsp;";
									var cell2=row.insertCell(1);//dat
									cell2.innerHTML="&nbsp; ";
									var cell3=row.insertCell(2);//NAR
									cell3.innerHTML="&nbsp;";
									var cell4=row.insertCell(3);//credit
									cell4.innerHTML="&nbsp; ";
									var cell5=row.insertCell(4);//debit
									cell5.innerHTML="&nbsp; ";
									var rowcount2=table2.rows.length;
									var row=table2.insertRow(rowcount2);
										row.style.textAlign='center';
									var cell1=row.insertCell(0);
									//cell1.innerHTML=rowcount2;
									cell1.innerHTML="&nbsp;";
									var cell2=row.insertCell(1);//dat
									cell2.innerHTML="&nbsp; ";
									var cell3=row.insertCell(2);//NAR
									cell3.innerHTML="&nbsp;";
									var cell4=row.insertCell(3);//credit
									cell4.innerHTML="&nbsp; ";
									var cell5=row.insertCell(4);//debit
									cell5.innerHTML="&nbsp; "; */
									
							var record=Number(noofrow);
							var record1=Number(noofrow);
							
							var cnt1=1;
							var cnt2=1;
							var bal=0;
							var j=1;
							record=record1+1;
							for(var i=1;i<=rowcount1-1;i++)
							{
								if(cnt2>=sl1 && cnt2<=sl2)
								{
									/* if(i==record)
									{
										for(g=0;g<8;g++)
										{
											var rowcount2=table2.rows.length;
																	var row=table2.insertRow(rowcount2);
											row.style.textAlign='center';
											for(k=0;k<5;k++) //8 is the No.of Columns of table
											{
												var cell1=row.insertCell(k);
												cell1.innerHTML="&nbsp;";
											}
										}
										j++;
										record=record1*j+1;				
									} */
 
									var rowcount2=table2.rows.length;
									var row=table2.insertRow(rowcount2);
										row.style.textAlign='left';
									var cell1=row.insertCell(0);//dat
									//cell1.innerHTML=rowcount2;
									cell1.style.width="2%";
									cell1.innerHTML=table1.rows[i].cells[1].innerHTML;
									var cell2=row.insertCell(1);//NAR
									cell2.style.width="25%";
									cell2.style.textAlign='left';
									cell2.style.marginLeft='2%';
									cell2.style.fontSize='11';
									var str=table1.rows[i].cells[7].innerHTML;
									var nar="&nbsp; &nbsp; &nbsp;"+str.substring(0,30);
									cell2.innerHTML=nar;
									var cell3=row.insertCell(2);//debit
									//cell3.style.marginLeft='5%';
									cell3.style.textAlign='right';
									cell3.style.width="7%";
									cell3.innerHTML=table1.rows[i].cells[4].innerHTML;
									var cell4=row.insertCell(3);//credit
									cell4.style.textAlign='right';
									//cell4.style.marginLeft='5%';
									cell4.style.width="9%";
									cell4.innerHTML=table1.rows[i].cells[3].innerHTML;
									var cell5=row.insertCell(4);//balance
									cell5.style.textAlign='right';
									cell5.style.width="10%";
									cell5.innerHTML=table1.rows[i].cells[5].innerHTML;
								}
								cnt2++;
								cnt1++;
							}
}
function printcusnam()
{
	document.form.cusnam.value="";
	var datalist=Number(document.form.accnum.value);
	var bracod=document.form.bracod.value;
	var sbdep=document.form.typofsb.value;
	var accnum=document.form.accnum.value;
		if(xmlhttp  && sbdep && accnum && bracod)
			{ 
				var ref=2;
				 xmlhttp.open("GET","sbbalfetch1.php?accnum="+accnum+"&typofsb="+sbdep+"&ref="+ref+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText)
						{
							//alert(xmlhttp.responseText);
							var data1=xmlhttp.responseText.split("||");
							document.form.cusnam.value=data1[0];
						}
							distab();
					}	
				}
				xmlhttp.send(null);
			}
}
function printaccno()
{
	document.form.accnum.value="";
	var sbdep=document.form.typofsb.value;
	var cusnam=document.form.cusnam.value;
	var bracod=document.form.bracod.value;
	var xmlhttp=newobject();
			if(xmlhttp  && sbdep && cusnam && bracod)
			{ 
				var ref=3;
				 xmlhttp.open("GET","sbbalfetch1.php?cusnam="+cusnam+"&typofsb="+sbdep+"&ref="+ref+"&bracod="+bracod,true);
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
							alert("No Account");
							document.form.cusnam.value="";
							document.form.cusnam.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}	
}
function verify1(sl1)
{
	if(isNaN(sl1))
	{
		alert("Alphabates Are Not Allowed");
		document.form.staslno.value="";
		document.form.staslno.focus();
	}
}
function verify2(sl2)
{
	var sl1=document.form.staslno.value;
	if(Number(sl2)<Number(sl1) && sl2)
	{
		alert("End Sl.No Is Must Be Greater Than Start Sl.No");
		document.form.endslno.value="";
	}
}
function printpassbook()
{
	//////////////Printing///////////////////////////
	var sl1=document.form.staslno.value;
	var sl2=document.form.endslno.value;
	var mywin=window.open("");
	var table=document.getElementById("table2");
	var blanks=0;
	blanks=(sl1%Number(noofrow));
	////////DELETING A HEADING OF TABLE/////////////////////
	table.deleteRow(0);
	//////////////ADDING A BLANK LINES TO THE TABLE//////////////
	 for(i=0;i<blanks;i++)
	{
		var row=table.insertRow(i);
		row.style.textAlign='center';
		for(j=0;j<5;j++) //5 is the No.of Columns of table
		{
			var cell1=row.insertCell(j);
			cell1.innerHTML="&nbsp;";
		}
	}
	
	//mywin.document.write(text); //Header File
	//mywin.document.write('<hr>');
	//mywin.document.write('<center><font size="4"><b>SB Passbook</font></center><br>');
	//mywin.document.write('<center><font size="2"><b>Branch Name: '+document.form.branam.value+'</font></center>');
	//mywin.document.write('<hr>');
	//mywin.document.write('<p style="margin-left:80px;"><b>Account No:</b>'+document.form.accnum.value+'<br>');
	//mywin.document.write('<b>Accounter Name:</b>'+document.form.cusnam.value+'<br>');
	//mywin.document.write('<b>Deposit Type:</b>'+document.form.typofsb.value+'<br>');
	
	//mywin.document.write('<html><head>'); //Header File
	//mywin.document.write('<style>@media print{@page{size:SBPASSBOOK;margin-top:15mm;}}</style></head><body>');
	mywin.document.write(table.outerHTML);

	// mywin.print();
	//mywin.close();  

	//Clearing the Table Values
	var table1=document.getElementById("table1");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 

	//Clearing the Table Values
	var table1=document.getElementById("table2");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var row=table1.insertRow(0);
	row.style.textAlign='center';
	var cell1=row.insertCell(0);
	cell1.style.border="1px dashed #999999";
	cell1.innerHTML="<b>Date";
	var cell2=row.insertCell(1);//dat
	cell2.style.border="1px dashed #999999";
	cell2.style.width="20%";
	cell2.innerHTML="<b>Nar";
	var cell3=row.insertCell(2);//vounum
	cell3.style.border="1px dashed #999999";
	cell3.innerHTML="<b>Debit";
	var cell4=row.insertCell(3);//credit
	cell4.style.border="1px dashed #999999";
	cell4.innerHTML="<b>Credit";
	var cell5=row.insertCell(4);//debit
	cell5.style.border="1px dashed #999999";
	cell5.innerHTML="<b>Balance";
}
function message()
{
		var msg=confirm('Do You Want To Print a Cover Page?');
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
.scrollit1
{
	overflow:auto;
	height:180px;
}
</style>
</head>
<body>
<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>

<?php include "formhead.php"; ?>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary">
				  <div class="panel-heading">
					<h3 class="panel-title">
				  <table style="width:100%;margin-left:-1%"><tr><td align="lift">
					<font color="white" size="5">SB PASSBOOK</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">                 

<form name="form" action="<?php $_PHP_SELF ?>" method="POST" id="form1" onsubmit="return message();" > 
<table style="width:10%;align:left">
<tr>
<td>
<font color="red">*</font><font color="white">Branch Code</font><br>
<?php
$status=1; //Exist Branch Select	
$sql="select bracod from branchmaster where sta='".$status."' order by bracod";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="bracod" id="bracod" style="height:30;width:170" required onchange="printbranchnam(this.value)"/>';
	echo '<option></option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td ><font color="red">*</font><font color="white">Branch Name</font><br>
<?php
$status=1; //Exist Branch Select	
$sql1="select branameng from branchmaster where sta='".$status."' order by branameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="branam" id="branam" style="height:30;width:170" required onchange="printbranchcode(this.value)"/>';
	echo'<option></option>';
	while($res1=mysqli_fetch_array($result1))
	{
	echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td >
<font color="red">*</font><font color="white">Deposit Type</font><br>
<?php
$sql1="select deptypeng from mastersb order by deptypeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofsb" onfocusout="printaccnum(this.value)" required style="height:30;width:200" >';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td >
<td  colspan="2"><!---Customer List<br>
<select name="accnumnam" id="accnumnam" multiple 
onfocusout="printaccnumandnam(this.value)" size="3"></select>---></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2">
<font color="white">Customer Name</font><br>
<select name="cusnam" id="cusnam" required  onfocusout="printaccno(this.value)" style="height:30;width:380"/>
<?php
$sql12="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result12=mysqli_query($con,$sql12);
$row=mysqli_num_rows($result12);
if($result12)
{
	echo'<option></option>';
	if ($row>0)
   {
		while($res12=mysqli_fetch_array($result12))
		{
			echo'<option>'.$res12[0].'</option>';
		}
		echo'</select>';
   }
}
?>
</td>
<td colspan="3">
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Account No</font><br>
<select name="accnum" id="accnum" required onfocusout="printcusnam(this.value)" style="height:30;width:200"/>
<option></option></select>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Start Sl No</font><br>
<input type="text" name="staslno" onkeyup="verify1(this.value)"  autocomplete="off" size="15" /></td>
<td><font color="red">*</font><font color="white">End Sl No</font><br>
<input type="text" name="endslno"  onfocusout="verify2(this.value)" onkeyup="if(isNaN(this.value))
{alert('Alphabates Are not allowed');
this.value='';
this.focus();
}"  autocomplete="off" size="15" /></td>

 <td colspan="3">
<button class="btn btn-info btn-lg" style="font-size:12px;width:160px;height:65px" type="button" onclick="printtable()">
<span ><b> Show Printing<br>Passbook</span></button>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr >
<td colspan="5" bgcolor="gray">
</td>
</tr>

<tr bgcolor="gray">
<td colspan="3"><br>
<center><b>PASSBOOK</center>
<br>
<div class="scrollit1">
<table border="1" class="blanktable" id="table1">
<tr align="center" bgcolor="#C0C0C0">
<td><b>Sl.No</td>
<td style="width:20%"><b>Date</td>
<td><b>Voucher No</td>
<td><b>Credit</td>
<td><b>Debit</td>
<td><b>Balance</td>
<td><b>Tran By</td>
<td><b>Nar</td>
</tr>
</table>
</div><br>
</td>
<td colspan="2"><br>
<center><button type="button" name="print" onclick="printpassbook()" class="btn btn-info btn-lg" style="font-size:12px;width:110px;height:65px" />
<span class="glyphicon glyphicon-print"><b> Print<br> Passbook</span></button>
</center>
<br>
<div class="scrollit1">
<table   cellspacing=0 cellpadding=0 id="table2" style="margin-left:-10px;font-size:15;">
<tr align="center">
<td style="border:1px dashed #999999"><b>Date</td>
<td style="border:1px dashed #999999"><b>Nar</td>
<td style="border:1px dashed #999999"><b>Debit</td>
<td style="border:1px dashed #999999"><b>Credit</td>
<td style="border:1px dashed #999999"><b>Balance</td>
</tr>
</table>
</div><br>
</td>
</tr>

<tr >
<td colspan="5" bgcolor="navy">
</td>
</tr>

<tr>
<td colspan="5"><center><br>
<button class="btn btn-info btn-lg" style="font-size:18px;width:210px;height:65px" type="submit" name="cover">
<span class="glyphicon glyphicon-print"><b>PRINT COVER <br>PAGE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:16px;width:145px;height:45px"
onclick="document.getElementById('form1').reset();
var select1= document.getElementById('accnumnam');
				select1.options.length=0;
				document.form.bracod.focus();
	var select2=document.getElementById('accnum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							select2=document.getElementById('typofsb');
							select2.innerHTML='';
							var table1=document.getElementById('table1');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 

	//Clearing the Table Values
	var table1=document.getElementById('table2');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 	
	"/><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button> &nbsp; 
 
<a href="sbtra.php" class="btn btn-info btn-lg" style="font-size:16px;width:110px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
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