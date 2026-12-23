<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if((!empty($_POST["incexpheanameng"]))  && ($_POST["sta"]==1))
 {

if (empty($_POST['chenum']))
	$chenum=0;
else
	$chenum=$_POST['chenum'];

if (empty($_POST['nar']))
	$nar=0;
else
	$nar=$_POST['nar'];
$income=0;
$income1='';
$expense=0;
$expense1='';
$casconcre='';
$cascondeb='';
$traamo=0;
if($_POST['traty']==1)
{
	$income=$_POST['traamo'];
	$income1=$_POST['traamo'];
	$tratyp="INCOME";
	$traamo=$income;
	$cascondeb=$income;
	$fornam="Form-35(RV)";
}
else if($_POST['traty']==2)
{
	$expense=$_POST['traamo'];
	$expense1=$_POST['traamo'];
	$tratyp="EXPANSE";
	$traamo=$expense;
	$casconcre=$expense;
	$fornam="Form-36(PV)";
}
	
	$sql="insert into incomeexpense(heanameng,subnameng,traby,incom,expence,nar,vounum,casdat,chenum,
	creusenam,bracod)
	values('".$_POST['incexpheanameng']."','".$_POST['subincexpnameng']."','".$_POST['traby']."','".$income."','".$expense."',
	'".$nar."','".$_POST['vounum']."','".$_POST['datoftra']."','".$chenum."',
	'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
	$result=mysqli_query($con,$sql);
	if($result)
	{
		echo"<script>alert('Transaction Successfull')</script>";
		$ide=0;
		$passta=3;
		///////////Inserting into Casher Table//////////////////////////////////
		if($_POST['traby']==1)	//Cash
		{
			$amo=$_POST['traamo'];
			$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
			('".$_POST['datoftra']."',4,'".$_POST['incexpheanameng']."',0,0,'".$_POST['subincexpnameng']."'
			,'".$_POST['traty']."',0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."',0,'".$nar."'
			,'".$ide."','".$passta."',12)";
			$result1=mysqli_query($con,$sql1);
		}
		else	///////////Inserting into Contra Table//////////////////////////////////
		{
			$amo=$_POST['traamo'];
				$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
				`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
				`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
				('".$_POST['datoftra']."',4,'".$_POST['incexpheanameng']."',0,0,'".$_POST['subincexpnameng']."'
				,'".$_POST['traty']."',0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
				'".$_SESSION["branchcode"]."','".$_SESSION["username"]."',0,'".$nar."'
				,0,0,'".$_POST['traby']."','".$chenum."','".$ide."','".$passta."',12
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
 }
?>
<html>
<head>
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script>
    document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	window.history.forward(0);
document.form.datoftra.focus();	
////Date lock Check
	if(sessionStorage.getItem("datelockstatus")==1)
		document.getElementById("dat").readOnly=true;
	else if(sessionStorage.getItem("datelockstatus")==0)
		document.getElementById("dat").readOnly=false;
   };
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
var data;
var select2;
var select1;
function printincexpheanamkanandsubhea()
{
	var xmlhttp=newobject();
	document.getElementById('subheaincexpkan').innerHTML="&nbsp;";
	document.getElementById('heaincexpkan').innerHTML="&nbsp;";
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var incexpheanameng=document.form.incexpheanameng.value;
	select1= document.getElementById("subincexpnameng");
	select1.options.length=0
	select1.options[select1.options.length] = new Option("");
	if(xmlhttp && incexpheanameng)
			{ 
				 xmlhttp.open("GET","incexpheakansubincexpeng.php?incexpheanameng="+
				 incexpheanameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						data=xmlhttp.responseText.split("||");
						if(xmlhttp.responseText)
						{
							
							for(var i=0;i<=(data.length)-2;i=i+1)
							{
								select1.options[select1.options.length] = new Option(data[i],data[i]);
							}
							document.getElementById("heaincexpkan").innerHTML=data[i];
						}
					}
				}
				xmlhttp.send(null);
		}
}
function printsubnamkan()
{
	var subincexpnameng=document.form.subincexpnameng.value;
	var incexpheanameng=document.form.incexpheanameng.value;
	var table1=document.getElementById("table");
	document.getElementById('subheaincexpkan').innerHTML="&nbsp;";
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var xmlhttp=newobject();
			if(xmlhttp && subincexpnameng && incexpheanameng)
			{ 
				 xmlhttp.open("GET","incexpsubnamkanfetch.php?subincexpnameng="+
				 subincexpnameng+"&incexpheanameng="+incexpheanameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
						//alert(xmlhttp.responseText)
					    if(xmlhttp.responseText)
						{	
							document.getElementById("subheaincexpkan").innerHTML=xmlhttp.responseText;
						}
						else 
						{
							//alert("No Such Sub Name Exist");
							document.form.subincexpnameng.value="";
							document.getElementById('subheaincexpkan').innerHTML="&nbsp;";
							document.form.subincexpnameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}	
}
function passbook(sta)
{
	var subnam=document.form.subincexpnameng.value;
	var heanam=document.form.incexpheanameng.value;
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	if(xmlhttp && subnam!=0 && heanam)
	{ 
		
		xmlhttp.open("GET","incexppassbookfetch.php?subnam="+subnam
		+"&heanam="+heanam+"&sta="+sta,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200)
			{
				if(!(xmlhttp.responseText=="no"))
				{
						data1=JSON.parse(xmlhttp.responseText);
						var table=document.getElementById("table");
						var rowcount=table.rows.length;
						var cnt1=1;
						var bal=0;
						for(var i=0;i<data1.length;i++)
						{
							var row=table.insertRow(cnt1);
							var cell1=row.insertCell(0);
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
							var cell2=row.insertCell(1);
							cell2.innerHTML=data1[i][1];
							var cell3=row.insertCell(2);
							cell3.innerHTML=data1[i][2];
							var cell5=row.insertCell(3);cell5.style.textAlign="right";
							cell5.innerHTML=Number(data1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							var cre=Number(data1[i][3]);
							var cell6=row.insertCell(4);cell6.style.textAlign="right";//debit
							cell6.innerHTML=Number(data1[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							var deb=Number(data1[i][4]);
							bal=bal+(cre-deb);
							var cell6=row.insertCell(5);cell6.style.textAlign="right";//debit
							cell6.innerHTML="<b>"+bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							var cell3=row.insertCell(6);
							cell3.innerHTML=data1[i][5];
							cnt1++;
						}
				}
			}
		}
		xmlhttp.send(null);
	}
}
function check(traamo)
{
	if(isNaN(traamo))
	{
		alert("Alphabates Are Not Allowed");
		document.form.traamo.value="";
		document.form.traamo.focus();
	}
}
function message()
{
	if(document.form.subincexpnameng.value=="")
		alert("Enter a Sub-Head Name");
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
					<font color="white" size="4">INCOME AND EXPENSES TRANSACTION</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    
<form name="form" method="POST" action="<?php $_PHP_SELF?>" id="form"
onsubmit="return message();">
<table  style="width:80%;align:left;margin-top:-2%">

<tr>
<td><font color="red">*</font><font color="white">Date of Transaction </font><br>
<input type="date" name="datoftra" value="<?php echo $_SESSION["logdate"];?>" id="dat" style="width:200px"></td>
<td><font color="red">*</font><font color="white">Voucher No </font><br>
<input type="text" name="vounum" autocomplete="off" size="18" required>
<input type="hidden" name="sta" />
</td>
<td><font color="red">*</font><font color="white">Head Name In Eng </font><br>
<?php
$sql="select incexpheanameng from incomeexpensehead order by incexpheanameng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="incexpheanameng" required onfocusout="printincexpheanamkanandsubhea()" style="height:28;width:200">';
	echo'<option> </option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?></td>
<td><font color="red">*</font><font color="white">Head Name In Kan </font><br>
<center><div style="width:200px;background-color:#C0C0C0;height:28" id="heaincexpkan">&nbsp; </div></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">SubName In Eng </font><br>
<select name="subincexpnameng" id="subincexpnameng" required onchange="printsubnamkan()" style="height:28;width:200"/>
<option></option></select></td>
<td><font color="red">*</font><font color="white">SubName In Kan </font><br>
<center><div style="width:200px;background-color:#C0C0C0;height:28" id="subheaincexpkan">&nbsp; </div></td>
<td><fieldset style="width:100%">
<legend align="center">Transaction Type</legend>
<input type="radio" name="traty" value="1" checked > Income 
<input type="radio" name="traty" value="2" > Expense <br>
</fieldset></td>
<td><fieldset>
<legend  align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked onclick="hidebox()"> Cash &nbsp; &nbsp;
<input type="radio" name="traby" value="2" onclick="printbox()"> Contra <br>
<input type="text" name="chenum" id="chenum" size="10"  autocomplete="off"
placeholder="Cheque.No"/>
</fieldset>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td ><font color="red">*</font><font color="white">Transaction Amount </font><br>
<input type="text" name="traamo" required autocomplete="off" onkeyup="check(this.value)" 
size="18"></td>
<td colspan="3"><font color="red">*</font><font color="white">Narration </font><br>
<textarea cols="20" rows="1" name="nar" ></textarea></td><br>
</tr>

<tr>
<td colspan="4"><br>
<center>
<button class="btn btn-info btn-lg" style="font-size:18px;width:140px;height:45px" type="submit" name="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:18px;width:150px;height:45px"
onclick=" document.getElementById('form').reset();						
	document.form.datoftra.focus();
	var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	//Clearing the Table Values
	var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	 document.getElementById('subheaincexpkan').innerHTML='&nbsp;';
	 document.getElementById('heaincexpkan').innerHTML='&nbsp;';
	var select2= document.getElementById('subincexpnameng');
	select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
 ">&nbsp; 
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:18px;width:140px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center><br></td>
</tr>

<tr bgcolor="gray">
<td colspan="4"><br><center><input type="button" onclick="passbook(1)" class="btn btn-info btn-lg" value="Passbook only Current FY"
style="font-weight:bold"><input type="button" onclick="passbook(2)" class="btn btn-info btn-lg" value="Passbook All Transation"
style="font-weight:bold;margin-left:10px;"><br><br>
<table border="2" cellspacing="2" cellpadding="2" class="Blanktable" width="90%" 
id="table">
<tr bgcolor="#C0C0C0">
<td style="width:15%"><b>Cash Date</td>
<td style="width:15%"><b>Head Name</td>
<td style="width:15%"><b>Sub-Head Name</td>
<td><b>Credit</td>
<td><b>Debit</td>
<td><b>Balance</td>
<td><b>Narration</td>
</tr>

</table><br>
</td>
</tr>

<tr>
<td colspan="5" bgcolor="navy">
</td>
</tr>

</table>
</form></center>
</div>
</div>
</div>		
</body>
</html>