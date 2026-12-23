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
	$debit=0;
$credit=0;
$chenum=0;

if(empty($_POST['nar']))
	$nar=0;
	else
	$nar=$_POST['nar'];

if($_POST['traty']==1)
{
	$debit=$_POST['traamo'];
	$tratyp=2;
	$jamkha="DEBIT";
	$fornam="Form-42(CWF)";
	$paityp="Paid";
}
else if($_POST['traty']==2)
{
	$tratyp=1;
	$credit=$_POST['traamo'];
	$jamkha="CREDIT";
	$fornam="Form-43(PIS)";
	$paityp="Received";
}

if(!empty($_POST["chenum"]))
	$chenum=$_POST['chenum'];

$sql1="select heanameng,heanamkan from masterhead where idno='2'";
$result1=mysqli_query($con,$sql1);
$res1=mysqli_fetch_array($result1);

////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{
	$sql="insert into temp_pigmyagentposting(agenum,tradat,debit,credit,nar,traby,vounum,creusenam,
	typofpig,bracod,chenum,cusnam)
	values('".$_POST['agenum']."','".$_POST['ageposdat']."','".$debit."','".$credit."',
	'".$_POST['nar']."','".$_POST['traby']."','".$_POST['vounum']."','".$_SESSION["username"]."',
	'".$_POST['typofpig']."','".$_SESSION["branchcode"]."','".$chenum."','".$_POST['agenameng']."')";
	$result=mysqli_query($con,$sql);
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idno) from temp_pigmyagentposting where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////
	if($result)
	echo"<script>alert('Transaction Is Passed to Passing Officer');</script>";
}
else
{
	$passta=3;
	$sql="insert into pigmyagentposting(agenum,tradat,debit,credit,nar,traby,vounum,creusenam,
	typofpig,bracod,chenum)
	values('".$_POST['agenum']."','".$_POST['ageposdat']."','".$debit."','".$credit."',
	'".$_POST['nar']."','".$_POST['traby']."','".$_POST['vounum']."','".$_SESSION["username"]."',
	'".$_POST['typofpig']."','".$_SESSION["branchcode"]."','".$chenum."')";
	$result=mysqli_query($con,$sql);
	if($result)
	echo"<script>alert('Pigmy Created Successfully')</script>";
}
if($result)
{
	//echo"<script>alert('Pigmy Created Successfully')</script>";
	//echo "<script> window.location.href='pigagepos.php';</script>";
	
	///////////Inserting into Casher Table//////////////////////////////////
	$amo=$_POST['traamo'];
	if($_POST['traby']==1)	//Cash
	{
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_POST['ageposdat']."',2,'".$_POST['typofpig']."','".$_POST['agenum']."',0,0,'".$tratyp."',
		0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['agenameng']."','".$nar."'
		,'".$ide."','".$passta."',3)";
		$result1=mysqli_query($con,$sql1);
	}
	else	///////////Inserting into Contra Table//////////////////////////////////
	{
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`sbtyp`, `sbaccnum`,`traby`,`chenum`,`voutyp`) VALUES
			('".$_POST['ageposdat']."',2,'".$_POST['typofpig']."','".$_POST['agenum']."',0,0,'".$tratyp."',
			0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['agenameng']."','".$nar."'
			,'".$ide."','".$passta."',0,0,'".$_POST['traby']."','".$chenum."',3)";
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
 window.onload=function(e){
	 window.history.forward(0);
	 document.form.ageposdat.focus();
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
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
function printagenum()
{
	var agenameng=document.form.agenameng.value;
	var typofpig=document.form.typofpig.value;
	document.form.agenum.value="";
	document.form.oldbal.value=0;
			if(xmlhttp && typofpig && agenameng)
			{ 
				 xmlhttp.open("GET","pigagenumfetch.php?agenameng="+agenameng+
				 "&typofpig="+typofpig,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.agenum.value=data[0];
							caloldbal();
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
var xmlhttp=newobject();
function printagenam()
{
	var agenum=document.form.agenum.value;
	var typofpig=document.form.typofpig.value;
	document.form.agenameng.value="";
	document.form.oldbal.value=0;
			if(xmlhttp && typofpig && agenum)
			{ 
				 xmlhttp.open("GET","pigagenamfetch.php?agenum="+agenum+"&typofpig="
				 +typofpig,true);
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
						caloldbal();
					}
					}
				}
				xmlhttp.send(null);
			}
}
var data;
function caloldbal()
{
	var agenum=Number(document.form.agenum.value);
	var typofpig=document.form.typofpig.value;
		if(xmlhttp && typofpig && agenum)
			{ 
				 xmlhttp.open("GET","pigageoldbalfetch.php?agenum="+agenum+
				 "&typofpig="+typofpig,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
							document.form.oldbal.value=xmlhttp.responseText;
						else if(xmlhttp.responseText=="")
							//alert("No Transaction");
						document.form.oldbal.value=0;
					}
				}
				xmlhttp.send(null);
		}
}
function printbal()
{
	/* if(!document.form.oldbal.value=="")
	{
		if(isNaN(form.oldbal.value))
		{
		alert("Please provide Old Balance in Numbers only");
		document.form.oldbal.value="";
		document.form.oldbal.focus();
		}
	}
	if(!document.form.newbal.value=="")
	{
		if(isNaN(form.newbal.value))
		{
		alert("Please provide New Balance in Numbers only");
		document.form.newbal.value="";
		document.form.newbal.focus();
		}
	}
	*/
if(!document.form.traamo.value=="")
{
		if(isNaN(form.traamo.value))
		{
		alert("Please provide Transaction Amount in Numbers only");
		document.form.traamo.value="";
		document.form.traamo.focus();
		}
	 else
	 {
		var traamo=Number(document.form.traamo.value);
		var oldbal=Number(document.form.oldbal.value);
		var newbal=Number(document.form.newbal.value);
		
		if(traamo>oldbal && (document.form.traty.value==1))
		{
			alert("Balance can not be overdrawn Please check the Balance");
			document.form.newbal.value="";
			document.form.traamo.value="";
			document.form.traamo.focus();
		}
		else if(document.form.traty.value==2)
		document.form.newbal.value=oldbal+traamo; 
		else if(document.form.traty.value==1) 
		document.form.newbal.value=oldbal-traamo;
	 }
}
}
var data;
var select2;
var select1;
function printagenumnam()
{
	var xmlhttp=newobject();
	var typofpig=document.form.typofpig.value;
	select1= document.getElementById("agenum");
	select1.options.length=0;
	select1.options[select1.options.length] = new Option("");
						
	select2=document.getElementById("agenameng");
	select2.options.length=0;
	select2.options[select2.options.length] = new Option("");
	document.form.oldbal.value="";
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
							//alert(xmlhttp.responseText);
							for(var i=0;i<=(data.length)-2;i=i+2)
							{
								//select1.options[select1.options.length] = new Option(data[i]+data[i+1],data[i]+data[i+1]);
								select1.options[select1.options.length] = new Option(data[i],data[i]);
								select2.options[select2.options.length] = new Option(data[i+1],data[i+1]);
							}
						}
						/* else if(data=="")
						{
							alert("No Agent");
						}  */
					}
				}
				xmlhttp.send(null);
		}
}
function passbook()
{
	var typofpig=document.form.typofpig.value;
	var agenum=document.form.agenum.value;
	var oldbal=Number(document.form.oldbal.value);
	
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	if(xmlhttp && typofpig && agenum)
	{ 
		
		xmlhttp.open("GET","pigagentpassbookfetch.php?agenum="+agenum
		+"&typofpig="+typofpig,true);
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
							cell2.innerHTML=typofpig;
							var cell4=row.insertCell(2);
							cell4.innerHTML=data1[i][4];
							var cell4=row.insertCell(3);
							cell4.innerHTML=agenum;
							var cell5=row.insertCell(4);cell5.style.textAlign="right";//credit
							cell5.innerHTML=Number(data1[i][1]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							var cre=Number(data1[i][1]);
							var cell6=row.insertCell(5);cell6.style.textAlign="right";//debit
							cell6.innerHTML=Number(data1[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							var deb=Number(data1[i][2]);
							bal=bal+(cre-deb);
							var cell6=row.insertCell(6);cell6.style.textAlign="right";//bal
							cell6.innerHTML=bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
							var cell6=row.insertCell(7);//tra by
							if(data1[i][3]==1)
								var traby="Cash";
							else if((data1[i][3]==2) || (data1[i][3]==3))
								var traby="Contra";
							cell6.innerHTML=traby;
							cnt1++;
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
	if(document.form.agenum.value=="")
		alert("Enter a Agent Number");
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
					<font color="white" size="5">PIGMY AGENT POSTING</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">  
				  
<form name="form" method="POST" action="<?php $_PHP_SELF?>" id="form" 
onsubmit="return message();" >
<table style="width:57%;align:left">

<tr>
<td><font color="red">*</font><font color="white">Agent Posting Date</font><br>
<input type="date" name="ageposdat" value="<?php echo $_SESSION["logdate"];?>" id="dat"
style="width:180px"></td>
<td><font color="red">*</font><font color="white">Voucher Number</font><br>
<input type="text" name="vounum" autocomplete="off" required size="15">
<input type="hidden" name="sta" />
</td>
<td>
<font color="red">*</font><font color="white">Pigmy Deposit Type</font><br>
<?php
$sql1="select pigdepeng from masterpigmy order by pigdepeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofpig"  required onfocusout="printagenumnam()" style="width:200px;height:28">';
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
<td style="vertical-align:top"><font color="red">*</font><font color="white">Agent Number</font><br>
<select name="agenum" id="agenum" required onchange="printagenam()" style="height:28;width:180"/>
<option></option></select>
</td>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Agent Name</font><br>
<select name="agenameng" id="agenameng" required onchange="printagenum()" style="height:28;width:180"/>
<option></option></select>
</td>
<td><font color="red">*</font><font color="white">Old Balance</font><br>
<input type="text" name="oldbal" autocomplete="off" required readonly size="18"></td>
 </tr>
 
 <tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset style="width:90%;">
<legend style="font-size:15px" align="center">Tran By</legend>
<input type="radio" name="traby" value="1" onclick="hidebox()" checked > Cash 
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra <br> 
<input type="text" name="chenum" id="chenum"  size="10" placeholder="Cheque.No">
 </fieldset>
 </td>
 
 <td style="vertical-align:top"><fieldset style="width:90%">
 <legend style="font-size:15px" align="center">Tran Type</legend>
<input type="radio" name="traty" value="1" checked onclick="printbal()" > Debit
 <input type="radio" name="traty" value="2" onclick="printbal()"  > Credit
 </fieldset>
 </td>

<td style="vertical-align:top"><font color="red">*</font><font color="white">Transaction Amount</font><br>
<input type="text" name="traamo" onkeyup="printbal()" autocomplete="off" size="18" required></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">New Balance</font><br>
<input type="text" name="newbal" autocomplete="off" size="15" readonly required></td>
<td colspan=2><font color="red">*</font><font color="white">Narration</font><br>
<textarea name="nar" cols="18" rows="1" autocomplete="off" required></textarea></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3">
<center>
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick=" document.getElementById('form').reset();
var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	document.form.ageposdat.focus();
	var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var select2=document.getElementById('agenum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							
	var select2=document.getElementById('agenameng');
			select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center><br>
</td>
</tr>

<tr>
<td colspan="5" bgcolor="gray">
</td>
</tr>

<tr bgcolor="gray">
<td colspan="5"><br><center><button type="button" onclick="passbook()" class="btn btn-info btn-lg" 
style="font-size:20px;width:180px;height:45px" >
<span class="glyphicon glyphicon-book"><b> PASSBOOK</span></button>
<br><br>
<table border="2" cellspacing="2" cellpadding="2" class="Blanktable" style="width:80%" 
id="table">
<tr bgcolor="#C0C0C0">
<td style="width:15%" ><b>Cash Date</td>
<td style="width:20%"><b>Pigmy Name</td>
<td style="width:15%"><b>Voucher No</td>
<td><b>Agent No</td>
<td><b>Credit</td>
<td><b>Debit</td>
<td><b>Balance</td>
<td><b>Tra by</td>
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