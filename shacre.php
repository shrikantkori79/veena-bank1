<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	if((!empty($_POST["shanameng"])) && ($_POST["sta"]==1))
	{
		$debcre=1; 
	
	if(empty($_POST['trato']))
	$trato=0;
	else
	$trato=$_POST['trato'];
	
	if(empty($_POST['traaccnum']))
	$traaccnum=0;
	else
	$traaccnum=$_POST['traaccnum'];
	
	if(empty($_POST['chenum']))
	$chenum=0;
	else
	$chenum=$_POST['chenum'];

//Fetching Head Name
$sql11="select heanameng,heanamkan from masterhead where idno='1'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);

////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{
	$sql="insert into temp_sharetran(dat,shanam,shanum,debcre,traby,chenum,trato,traaccnum,
	facval,numofsha,entfee,sercha,mis,nar,vounum,creusenam,shafro,shato,bracod,cusnam)
	values('".$_POST['datoftra']."','".$_POST['shanameng']."','".$_POST['accnum']."','".$debcre."',
	'".$_POST['tra']."','".$chenum."','".$trato."','".$traaccnum."','".$_POST['facval']."',
	'".$_POST['noofsha']."','".$_POST['entfee']."','".$_POST['sercha']."','".$_POST['mis']."'
	,'".$_POST['nar']."','".$_POST['vounum']."','".$_SESSION["username"]."','".$_POST['shafro']."',
	'".$_POST['shato']."','".$_SESSION["branchcode"]."','".$_POST['cusnam']."')";
	$result=mysqli_query($con,$sql);
	if($result)
		echo"<script>alert('Transaction Is Passed to Passing Officer')</script>";
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	}
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idnum) from temp_sharetran where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////
}
else
{
	$passta=3;
	$sql="insert into sharetran(dat,shanam,shanum,debcre,traby,chenum,trato,traaccnum,
	facval,numofsha,entfee,sercha,mis,nar,vounum,creusenam,shafro,shato,bracod)
	values('".$_POST['datoftra']."','".$_POST['shanameng']."','".$_POST['accnum']."','".$debcre."',
	'".$_POST['tra']."','".$chenum."','".$trato."','".$traaccnum."','".$_POST['facval']."',
	'".$_POST['noofsha']."','".$_POST['entfee']."','".$_POST['sercha']."','".$_POST['mis']."'
	,'".$_POST['nar']."','".$_POST['vounum']."','".$_SESSION["username"]."','".$_POST['shafro']."',
	'".$_POST['shato']."','".$_SESSION["branchcode"]."')";
	$result=mysqli_query($con,$sql);
	if($result)
		echo"<script>alert('Saved Successfully')</script>";
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	}
}
///////////////////End of Contra///////////////////////////////////////////////////

///////////Inserting into Casher Table//////////////////////////////////
	if($_POST['tra']==1)	//Cash
	{
		$amo=($_POST['noofsha']*$_POST['facval']);
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_POST['datoftra']."',1,'".$_POST['shanameng']."',0,'".$_POST['accnum']."','0','".$debcre."',
		'".$_POST['entfee']."','".$_POST['sercha']."','".$_POST['mis']."','".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$_POST['nar']."'
		,'".$ide."','".$passta."',1)";
		$result1=mysqli_query($con,$sql1);
	}
	else	///////////Inserting into Contra Table//////////////////////////////////
	{
		$amo=($_POST['noofsha']*$_POST['facval']);
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
			('".$_POST['datoftra']."',1,'".$_POST['shanameng']."',0,'".$_POST['accnum']."','0','".$debcre."',
			'".$_POST['entfee']."','".$_POST['sercha']."','".$_POST['mis']."','".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$_POST['nar']."'
			,'".$trato."','".$traaccnum."','".$_POST['tra']."','".$chenum."','".$ide."','".$passta."',1)";
			$result1=mysqli_query($con,$sql1);
	}
}////////////////End of else//////////////////////////////////////
}
?>
<html>
<head>
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script>
 window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	window.history.forward(0); 
	
	////Date lock Check
	if(sessionStorage.getItem("datelockstatus")==1)
		document.getElementById("datoftra").readOnly=true;
	else if(sessionStorage.getItem("datelockstatus")==0)
		document.getElementById("datoftra").readOnly=false;
	
	document.form.datoftra.focus();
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
var facval;
var entfee;
var sercha;
var mis;
var shafro;
var shato;
function printshanumnam(share)
{
	var xmlhttp=newobject();
	document.form.accnum.value="";
	document.form.totvou.value="";
	document.form.noofsha.value="";
	document.form.totsha.value="";
	document.form.cusnam.value="";
	document.getElementById("shanamkan").innerHTML="&nbsp;";
						   document.form.facval.value="";
						   document.form.entfee.value="";
						   document.form.sercha.value="";
						   document.form.mis.value="";
						   document.form.shafro.value="";
						   document.form.shato.value="";
						   document.form.cusid.value="";
	select2=document.getElementById("accnum");
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option("");
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	
	if(xmlhttp && share)
	{ 
		xmlhttp.open("GET","shanumnamfetch.php?share="+share,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200)
			{	
				data=xmlhttp.responseText.split("||");
							//alert(data);
				        if(xmlhttp.responseText)
						{
					       document.getElementById("shanamkan").innerHTML=data[0];
						   document.form.facval.value=data[1];
						   document.form.entfee.value=data[2];
						   document.form.sercha.value=data[3];
						   document.form.mis.value=data[4];
						   document.form.shafro.value=data[6];
						   
						   facval=data[1];
							 entfee=data[2];
							sercha=data[3];
							 mis=data[4];
							 shafro=data[6];
							 shato=data[5];
							 
							//var selarr=new Array();
							// var i=0;
							 for(var j=7;j<=(data.length)-2;j++)
							{
								//selarr[i]=data[j]+"->"+data[j+1];
								//i++;
								//Datalist
								/* options2+='<option value="'+data[j+1]+'"/>';
								select2.innerHTML=options2; */
								select2.options[select2.options.length] = new Option(data[j],data[j]);
							}
							//selarr.sort((a,b)=>a.localeCompare(b));
							/* for(var k=0;k<(selarr.length);k++)
							{
								select1.options[select1.options.length] = new Option(selarr[k],selarr[k]);
							}*/
						}
						else if(data=="")
						{
							alert("No Shares");
							document.form.cusnam.value="";
							document.form.cusid.value="";
						} 
					}
				}
				xmlhttp.send(null);
		}
}
function closeshare()
{
	if(Number(document.form.blosta.value)==1)
		alert("Customer is Blocked");
	else if(document.form.vounum.value=="")
	{
		alert("Please Provide A Voucher Number");
		document.form.vounum.focus();
	}
	else if(document.form.shanameng.value=="")
	{
		alert("Please Select A Share Type");
		document.form.shanameng.focus();
	}
	else if(document.form.accnum.value=="")
	{
		alert("Please choose share Number");
		document.form.accnum.focus();
	}
else
{
	var shabal=document.form.shabal.value;
		var msg=confirm('Do You Want Close A Share with Balance Amount= '+shabal+' ?');
	if(msg)
	{
		var vounum=document.form.vounum.value;
		var shanameng=document.form.shanameng.value;
		var accnum=document.form.accnum.value;
		var datoftra=document.form.datoftra.value;
		var tra=document.form.tra.value;
		var chenum=document.form.chenum.value;
		var shaholnam=document.form.cusnam.value;
		if(xmlhttp)
		{ 
			xmlhttp.open("GET","shaclo.php?vounum="+vounum+
			"&shanam="+shanameng+"&shanum="+accnum+"&dat="+datoftra+
			"&tra="+tra+"&chenum="+chenum+"&cusnam="+shaholnam,true);
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4 && xmlhttp.status == 200)
				{
					//alert(xmlhttp.responseText);
					var data=xmlhttp.responseText.split("||");
					if(document.form.tra.value==3)
					{
						if(data[0]=="Transfer")
							alert("Transfered Successfully");
						if(data[1]=="Closed")
							alert("Closed Successfully");
						else
							alert("Failed");
					}
					else
					{
						if(data[0]=="Closed")
							alert("Closed Successfully");
						else
							alert("Failed");
					}
						document.getElementById("form1").reset();
						document.getElementById('cusnam').value='';
							document.getElementById('cusid').value='';
					
				}
			}
			xmlhttp.send(null);
		}
		
	}
	else
		alert("You Cancled");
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
function val()
{
	sha=document.form.shanameng.value;
	if(!document.form.facval.value=="")
							{
								if(isNaN(form.facval.value))
								{
									alert("Please provide Face Value in Numbers only");
									if(sha && facval)
									document.form.facval.value=facval;
									else
									document.form.facval.value="";
									document.form.facval.focus();
								}
								else
									cal();
							}
							if(!document.form.entfee.value=="")
							{
								if(isNaN(document.form.entfee.value))
								{
									alert("Please provide Entrance Fees in Numbers only");
									if(sha && entfee)
									document.form.entfee.value=entfee;
									else
									document.form.entfee.value="";
									document.form.entfee.focus();
								}
								else
									cal();
							}
							if(!document.form.sercha.value=="")
							{
								if(isNaN(document.form.sercha.value))
								{
									alert("Please provide Sevice Charge in Numbers only");
									if(sha && sercha)
									document.form.sercha.value=sercha;
									else
									document.form.sercha.value="";
									document.form.sercha.focus();
								}
								else
									cal();
							}
							if(!document.form.mis.value=="")
							{
								if(isNaN(document.form.mis.value))
								{
									alert("Please provide Miscellaneous in Numbers only");
									if(sha && mis)
									document.form.mis.value=mis;
									else
									document.form.mis.value="";
									document.form.mis.focus();
								}
								else
									cal();
							}
							 if(!document.form.noofsha.value=="")
							{
								if(isNaN(document.form.noofsha.value))
								{
									alert("Please provide number of Share in Numbers only");
									document.form.noofsha.value="";
									document.form.noofsha.focus();
								}
								else
								{
									var entfee=Number(document.form.entfee.value);
									var sercha=Number(document.form.sercha.value);
									var mis=Number(document.form.mis.value);
									var facval=Number(document.form.facval.value);
									var noofsha=Number(document.form.noofsha.value);
									var tot=facval*noofsha;
									var shato1=Number(document.form.noofsha.value)+
									Number(document.form.shafro.value);
									if((shato1-1)>shato)
									{
										alert("Maximum Share Has Been Reached");
										document.form.shato.value="";
										document.form.totsha.value="";
										document.form.noofsha.value="";
										document.form.totvou.value=entfee+sercha+mis;
									}
									else
									{
										document.form.shato.value=(shato1-1);
										document.form.totvou.value=tot+entfee+sercha+mis;
									}
									
									
								}
							}
}
function cal()
{
	var facval=Number(document.form.facval.value);
	var noofsha=Number(document.form.noofsha.value);
	var entfee=Number(document.form.entfee.value);
	var sercha=Number(document.form.sercha.value);
	var mis=Number(document.form.mis.value);
	var tot=facval*noofsha;
	document.form.totsha.value=tot;
	document.form.totvou.value=tot+entfee+sercha+mis;
}
function printcusnam(accnum)
{
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.shabal.value="";
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	if(accnum)
	{
		/* var datalist=Number(document.form.accnum.value);
		var t=0;
		for(i=0;i<select1.length;i++)
		{
			var select=select1.options[i].value;
			var spl=select.split("->");
			if(datalist==spl[1])
			{
				document.form.cusnam.value=spl[0];
				t=1;
				break;
			}
		}
		if(t==0 && accnum)
		{
			//alert("No such Share No Exist");
			document.form.accnum.value="";
			document.form.shabal.value=0;
			document.form.cusnam.value="";
			document.form.accnum.focus();
		}
		else */
			shabal();
	}
}
 function printaccno(shanamnumlis)
{
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	document.form.shabal.value="";
	if(shanamnumlis)
	{
		/* var spl=shanamnumlis.split("->");
		document.form.cusnam.value=spl[0];
		document.form.accnum.value=spl[1]; */
		//fetching share balance
		shabal1();
	}
}
function shabal()
{
	var accnum=document.form.accnum.value;
	var shanameng=document.form.shanameng.value;
	var cusnam=document.form.cusnam.value;
	var cusid=document.form.cusid.value;
	var xmlhttp=newobject();
			if(xmlhttp && accnum && shanameng)
			{ 
				 xmlhttp.open("GET","shabalfetch.php?shanum="+accnum+"&shanameng="+shanameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText)
						{
							//alert(xmlhttp.responseText);
							var data1=xmlhttp.responseText.split("||");
							document.form.shabal.value=data1[0];
							document.form.cusnam.value=data1[1];
							document.form.cusid.value=data1[2];
							document.form.blosta.value=data1[3];
							//printcusid(cusnam);
						}
						else 
						{
							alert("share Balance not exist..");
							
						}
					}	
				}
				xmlhttp.send(null);
			}	
}
function shabal1()
{
	document.form.accnum.value="";
	var shanameng=document.form.shanameng.value;
	var cusnam=document.form.cusnam.value;
	var xmlhttp=newobject();
			if(xmlhttp  && shanameng)
			{ 
				 xmlhttp.open("GET","shabalfetch1.php?shaholnam="+cusnam+"&shanameng="+shanameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText)
						{
							//alert(xmlhttp.responseText);
							var data1=xmlhttp.responseText.split("||");
							document.form.shabal.value=data1[1];
							document.form.accnum.value=data1[0];
							//printcusid(cusnam);
						}
						else 
						{
							alert("share Balance not exist..");
							
						}
					}	
				}
				xmlhttp.send(null);
			}	
}
function passbook()
{
	var shanameng=document.form.shanameng.value;
	var accnum=document.form.accnum.value;
	
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	if(xmlhttp && shanameng && accnum)
	{ 
		xmlhttp.open("GET","shapassbook.php?shanum="+accnum
		+"&shanameng="+shanameng,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200)
			{
				//alert(xmlhttp.responseText);
				
				if(xmlhttp.responseText=="null")
					alert("No Transactions");
				else
				{
					var data1=JSON.parse(xmlhttp.responseText);
							 var table=document.getElementById("table");
							var rowcount=table.rows.length;
							var cnt1=1;
							var bal=0;
							for(var i=0;i<data1.length;i++)
							{
								var credit=0;
								var debit=0;
								if(data1[i][4]==1)
								 credit=Number(data1[i][2]);
								else if(data1[i][4]==2)
									debit=Number(data1[i][2]);
								
							var row=table.insertRow(cnt1);
							var cell1=row.insertCell(0);
							cell1.innerHTML=cnt1;
							var cell2=row.insertCell(1);
							var casdat=new Date(data1[i][0]);
								var staday=casdat.getUTCDate();
									var stamon=casdat.getUTCMonth()+1;
									var stayea=casdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var dat2=staday+"/"+stamon+"/"+stayea;
							cell2.innerHTML=dat2;
							var cell4=row.insertCell(2);
							cell4.innerHTML=shanameng;
							var cell5=row.insertCell(3);
							cell5.innerHTML=accnum;
							var cell6=row.insertCell(4);//vou no
							cell6.innerHTML=data1[i][1];
							var cell6=row.insertCell(5);//tra by
							if(data1[i][3]==1)
								var traby="Cash";
							else if((data1[i][3]==2) ||(data1[i][3]==3))
								var traby="Contra";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(6);cell6.style.textAlign="right";//credit
							cell6.innerHTML=credit.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							var cell6=row.insertCell(7);cell6.style.textAlign="right";//debit
							cell6.innerHTML=debit.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							bal=bal+(credit-debit);
							var cell6=row.insertCell(8);cell6.style.textAlign="right";//balance
							cell6.innerHTML=bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							cnt1++;
							} 
				}
			}
		}
		xmlhttp.send(null);
	}
}
function message()
{
	if(document.form.accnum.value=="")
		alert("Enter a Share Number");
	else	
	{
		var msg=confirm('Do You Want To Credit?');
		if(msg)
			document.form.sta.value=1;
		else
		{
			alert("You Have Cancled");
			document.form.sta.value=2;
		}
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
					<font color="white" size="5">SHARE CREDIT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">

<form name="form" action="<?php $_PHP_SELF ?>" method="POST" id="form1" 
onsubmit="return message();" > 
<input type="hidden" name="blosta" />
<table style="width:60%">
<tr>
<td><font color="white">Date of Transaction</font><br>
<input type="date" name="datoftra" value="<?php echo $_SESSION["logdate"];?>" id="datoftra"  style="width:180px"/></td>
<td ><font color="red">*</font><font color="white">Voucher No</font><br>
<input type="text" name="vounum" autocomplete="off" required size="15px"/>
<input type="hidden" name="sta" />
</td>
<td><font color="red">*</font><font color="white">Share English Name</font><br>
<?php
$sql1="select shanameng from mastershare order by shanameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="shanameng" required onfocusout="printshanumnam(this.value)" style="width:180px;height:27">';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?></td>
<td><font color="red">*</font><font color="white">Kannada Name</font><br>
<center><div style="width:180px;background-color:#C0C0C0;height:27" id="shanamkan">
&nbsp; </div></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<!---<td>Share Holder List<br>
<select  name="shanumnam" id="shanumnam" multiple 
onfocusout="printshanumandnam(this.value)" style="width:180px" size="3"/>
</select></td>-->
<td colspan="2"><font color="white">Share Holder Name / Customer ID</font><br>
<?php
include 'cusnam1.php';
?>
</td>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Share No</font><br>
<select name="accnum" id="accnum" required onfocusout="printcusnam(this.value)" style="height:28;width:170"/>
<option></option></select></td>

<td style="vertical-align:top"><font color="white">Old Balance</font><br>
<input type="text" name="shabal" autocomplete="off" readonly size="15px"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset style="width:85%">
<legend style="font-size:13" align="center">Transaction By</legend>
<input type="radio" name="tra" value="1" checked onclick="hidebox()"  /> Cash
<input type="radio" name="tra" value="2" onclick="printbox()" /> Contra
</fieldset></td>
<td>
<font id="chenum" color="black"><font color="white">Check.No</font><br>
 <input type="text" name="chenum"  size="15" autocomplete="off" /></font>
</td>
<td colspan="2"><font color="red">*</font><font color="white">Face Value &nbsp;  
<font color="red">*</font>No.of Share   
<font color="red">*</font>Total Share</font><br>
<input type="text" name="facval" autocomplete="off" size="8" onkeyup="val()" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}" />&nbsp; 
<input type="text" name="noofsha" onkeyup="val()" size="5px" autocomplete="off" required /> 
<input type="text" name="totsha" autocomplete="off" size="10px" required readonly /></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Entrance Fees</font><br>
<input type="text" name="entfee" onkeyup="val()" size="15px" autocomplete="off" required
 <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> /></td>
<td><font color="red">*</font><font color="white">Service Charge</font><br>
<input type="text" name="sercha" onkeyup="val()" size="15px" autocomplete="off" required 
<?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> /></td>
<td><font color="red">*</font><font color="white">Miscellaneous</font><br>
<input type="text" name="mis" onkeyup="val()" size="15px" autocomplete="off" required 
<?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> /></td>
<td><font color="white">Total Voucher</font><br>
<input type="text" name="totvou" autocomplete="off" size="15px" readonly /></td>
<td >
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="white">Share From </font><br>
<input type="text" name="shafro" autocomplete="off" size="15px" readonly required  />
<td ><font color="white">Share To</font> <br>
<input type="text" name="shato" autocomplete="off" size="15px" readonly required /></td>
<td colspan="2"><font color="red">*</font><font color="white">Narration</font><br>
<textarea rows="1" name="nar" cols="15" autocomplete="off"></textarea></td>
</tr>


<tr>
<td colspan="4"><br>
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp; 
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form1').reset();

				document.form.datoftra.focus();
				var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	document.getElementById('shanamkan').innerHTML='&nbsp;';
	 var select2=document.getElementById('accnum');
	 document.getElementById('cusnam').value='';
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							"
	/>
	<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
	<button type="button" onclick="closeshare()" class="btn btn-info btn-lg" style="font-size:18px;width:210px;height:45px">
	<span class="glyphicon glyphicon-remove" ><b>CLOSE SHARE</span></button>&nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center></td>
</tr>

<tr >
<td colspan="4" ><br>
</td>
</tr>

<tr bgcolor="gray">
<td colspan="4"><br>
<center><input type="button" onclick="passbook()" class="btn btn-info btn-lg" value="Passbook"><br><br>
<table border="2" cellspacing="2" cellpadding="2" class="Blanktable" width="100%" 
id="table">
<tr bgcolor="#C0C0C0">
<td ><b>SL.No</td>
<td style="width:15%"><b>Cash Date</td>
<td style="width:20%"><b>Share Name</td>
<td><b>Share No</td>
<td><b>Voucher No</td>
<td><b>Tra By</td>
<td><b>Credit</td>
<td><b>Debit</td>
<td><b>Balance</td>
</tr>
</table><br>
</td>
</tr>

<tr >
<td colspan="4" bgcolor="gray">
</td>
</tr>

</table>
</table>
</form>
</div>
</div>
</div>	
</center>
</body>
</html>