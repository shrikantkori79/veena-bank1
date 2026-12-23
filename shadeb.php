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
	 //Fetching Head Name
	   $sql11="select heanameng,heanamkan from masterhead where idno='1'";
		$result11=mysqli_query($con,$sql11);
		$res11=mysqli_fetch_array($result11);

	$debcre=2; 

	if(empty($_POST['shafro']))
	$shafro=0;
	else
	$shafro=$_POST['shafro'];
	
	if(empty($_POST['shato']))
	$shato=0;
	else
	$shato=$_POST['shato'];

	if(empty($_POST['entfee']))
	$entfee=0;
	else
	$entfee=$_POST['entfee'];
	
	if(empty($_POST['sercha']))
	$sercha=0;
	else
	$sercha=$_POST['sercha'];
	
	if(empty($_POST['mis']))
	$mis=0;
	else
	$mis=$_POST['mis'];
	
	if(empty($_POST['chenum']))
	$chenum=0;
	else
	$chenum=$_POST['chenum'];

	if(empty($_POST['nar']))
	$nar=0;
	else
	$nar=$_POST['nar'];
	
	if(empty($_POST['trato']))
	$trato=0;
	else
	$trato=$_POST['trato'];

	if(empty($_POST['traaccnum']))
	$traaccnum=0;
	else
	$traaccnum=$_POST['traaccnum'];

////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{
	$numofsha=1;
	$sql="insert into temp_sharetran(dat,shanam,shanum,debcre,traby,chenum,trato,traaccnum,
	facval,numofsha,entfee,sercha,mis,nar,vounum,creusenam,shafro,shato,bracod,cusnam)
	values('".$_POST['datoftra']."','".$_POST['shanameng']."','".$_POST['accnum']."','".$debcre."',
	'".$_POST['traby']."','".$chenum."','".$trato."','".$traaccnum."',
	'".$_POST['traamo']."','".$numofsha."','".$entfee."','".$sercha."','".$mis."','".$_POST['nar']."',
	'".$_POST['vounum']."','".$_SESSION["username"]."','".$shafro."','".$shato."',
	'".$_SESSION["branchcode"]."','".$_POST['cusnam']."')";
	$result=mysqli_query($con,$sql);
	if($result)
		echo"<script>alert('Transaction Is Passed to Passing Officer')</script>";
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
	if($_POST['traby']==3)
	{
		$debit=0;
		$traby=3;
		$chenum1=0;	
		$sql1="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
		values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debit."','".$_POST['traamo']."',
		'".$traby."','".$nar."','".$_POST['datoftra']."','".$_POST['vounum']."','".$chenum1."',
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
	$numofsha=1;
	$sql="insert into sharetran(dat,shanam,shanum,debcre,traby,chenum,trato,traaccnum,
	facval,numofsha,entfee,sercha,mis,nar,vounum,creusenam,shafro,shato,bracod)
	values('".$_POST['datoftra']."','".$_POST['shanameng']."','".$_POST['accnum']."','".$debcre."',
	'".$_POST['traby']."','".$chenum."','".$trato."','".$traaccnum."',
	'".$_POST['traamo']."','".$numofsha."','".$entfee."','".$sercha."','".$mis."','".$_POST['nar']."',
	'".$_POST['vounum']."','".$_SESSION["username"]."','".$shafro."','".$shato."',
	'".$_SESSION["branchcode"]."')";
	$result=mysqli_query($con,$sql);
	if($result)
		echo"<script>alert('Share Debited Successfully')</script>";
}
if($result)
{
	///////////Inserting into Casher Table//////////////////////////////////
	$amo=$_POST['traamo'];
	if($_POST['traby']==1)	//Cash
	{
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_POST['datoftra']."',1,'".$_POST['shanameng']."',0,'".$_POST['accnum']."','0','".$debcre."',
		'".$entfee."','".$sercha."','".$mis."','".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$_POST['nar']."'
		,'".$ide."','".$passta."',2)";
		$result1=mysqli_query($con,$sql1);
	}
	else   ///////////Inserting into Contra Table//////////////////////////////////
	{
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
			('".$_POST['datoftra']."',1,'".$_POST['shanameng']."',0,'".$_POST['accnum']."','0','".$debcre."',
			'".$entfee."','".$sercha."','".$mis."','".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$_POST['nar']."'
			,'".$trato."','".$traaccnum."','".$_POST['traby']."','".$chenum."'
			,'".$ide."','".$passta."',2)";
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
<script src="header.js"></script>
<script src="place.txt"></script>
<script>
window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden";
	var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
	window.history.forward(0);
	document.form.datoftra.focus();
	
	////Date lock Check
	if(sessionStorage.getItem("datelockstatus")==1)
		document.getElementById("datoftra").readOnly=true;
	else if(sessionStorage.getItem("datelockstatus")==0)
		document.getElementById("datoftra").readOnly=false;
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
var cusid;
function printshanumnam()
{
	var xmlhttp=newobject();
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.accnum.value="";
	
	document.form.trato.value="";
	var acc= document.getElementById("traaccnum");
	acc.options.length=0;
	
	select2=document.getElementById("accnum");
	select2.options.length=0
	select2.options[select2.options.length] = new Option("");
	 document.getElementById("shanamkan").innerHTML="&nbsp;";
	
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	
	//Displaying Account Number
	var shanameng=document.form.shanameng.value;
	if(xmlhttp && shanameng)
			{ 
				 xmlhttp.open("GET","shadebnumnamfetch.php?shanameng="+shanameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						data=xmlhttp.responseText.split("||");
				        if(xmlhttp.responseText)
						{
					       document.getElementById("shanamkan").innerHTML=data[0];
							 for(var j=1;j<=(data.length)-2;j++)
							{
								select2.options[select2.options.length] = new Option(data[j],data[j]);
							}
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
function printcusnam(accnum)
{
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	
	document.form.shabal.value="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.trato.value="";
	var acc= document.getElementById("traaccnum");
	acc.options.length=0;
						
	if(accnum)
	{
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
	
  if(shanamnumlis)
  {
	document.form.trato.value="";
	var acc= document.getElementById("traaccnum");
			acc.options.length=0; 
			shabal1();
  }
}
function shabal()
{
	var accnum=document.form.accnum.value;
	var shanameng=document.form.shanameng.value;
	var shaholnam=document.form.cusnam.value;
	document.form.blosta.value="";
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
							printcusid(document.form.cusnam.value);
							document.form.blosta.value=data1[3];
							checkblock();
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
	var shaholnam=document.form.cusnam.value;
	document.form.blosta.value="";
	var xmlhttp=newobject();
			if(xmlhttp && shanameng)
			{ 
				 xmlhttp.open("GET","shabalfetch1.php?shaholnam="+shaholnam+"&shanameng="+shanameng,true);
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
							document.form.blosta.value=data1[3];
							checkblock();
							printcusid(shaholnam);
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
function checkblock()
{		
	if(Number(document.form.blosta.value)==1)
   {
		var save=document.getElementById('save');
		save.style.visibility = 'hidden';
		document.getElementById('close').style.visibility = 'hidden';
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
				//$("#form1").trigger("submit");
				//$(this).unbind('submit').submit();
				//return true;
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
						}
					}
				}
				xmlhttp.send(null);
		}
							
	}
}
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
function printnumber()
{
	if(!document.form.traamo.value=="")
	{
		if(isNaN(form.traamo.value)) 
		{
		 alert("Please provide in Numbers only");
		 document.form.traamo.value="";
		 document.form.traamo.focus();
		}
	}
}
function calculatetraamo()
{
	if(document.form.traamo.value)
	{
	     var traamo=Number(document.form.traamo.value);
		 var shabal=Number(document.form.shabal.value);
		 if(traamo>shabal)
		 {
			 alert("Share can not be overdrawn please check the share balance");
			 document.form.traamo.value="";
			 document.form.traamo.focus();
		 }
		 else
		 {
			 document.form.shabal.value=shabal-traamo;
		 }
	}
}
function closeshare()
{
	if(document.form.vounum.value=="")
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
		var tra=document.form.traby.value;
		var chenum=document.form.chenum.value;
		var trato=document.form.trato.value;
		var traaccnum=document.form.traaccnum.value;
		var shaholnam=document.form.cusnam.value;
		var vounum=document.form.vounum.value;
		var datoftra=document.form.datoftra.value;
		if(xmlhttp)
		{ 
			xmlhttp.open("GET","shaclo.php?vounum="+vounum+
			"&shanam="+shanameng+"&shanum="+accnum+"&dat="+datoftra+
			"&tra="+tra+"&chenum="+chenum+"&trato="+trato+
			"&traaccnum="+traaccnum+"&cusnam="+shaholnam,true);
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4 && xmlhttp.status == 200)
				{
					//alert(xmlhttp.responseText);
					var close=0;//not closed
					var data=xmlhttp.responseText.split("||");
					if(document.form.traby.value==3)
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
				}
			}
			xmlhttp.send(null);
		}
		
	}
	else
		alert("You Cancled");
	
	}
}
function printaccnum()
{
	//alert(cusid);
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
		var msg=confirm('Do You Want To Debit?');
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
					<font color="white" size="5">SHARE DEBIT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">                    

<form name="form" action="<?php $_PHP_SELF ?>" method="POST" id="form1"
 onsubmit="return message();"> 
 <input type="hidden" name="blosta" />
<table style="width:50%">
<tr>
<td><font color="white">Date of Transaction</font><br>
<input type="date" name="datoftra" value="<?php echo $_SESSION["logdate"];?>" id="datoftra" 
style="width:180px"></td>
<td><font color="red">*</font><font color="white">Voucher No</font><br>
<input type="text" name="vounum" required autocomplete="off" size="17px"/>
<input type="hidden" name="sta" />
</td>
<td><font color="red">*</font><font color="white">Share English Name</font><br>
<?php
$sql1="select shanameng from mastershare order by shanameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="shanameng" required onfocusout="printshanumnam(this.value)" style="width:250px;height:27" >';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td ><font color="red">*</font><font color="white">Kannada Name</font><br>
<center><div style="width:215px;background-color:#C0C0C0;height:27" id="shanamkan">
&nbsp; </div></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<!--<td>Share Holder List<br><select type="text" name="shanumnam" id="shanumnam" multiple autocomplete="off" 
onfocusout="printshanumandnam(this.value)" style="width:180px" size="3"/>
</select></td>--->
<td colspan="2"><font color="white">Share Holder Name / Customer ID</font><br>
<?php
include 'cusnam1.php';
?></td>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Share No</font><br>
<select name="accnum" id="accnum" required onfocusout="printcusnam(this.value)" style="height:27;width:250"/>
<option></option></select></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset style="width:180px"><legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked id="cash" onclick="hidebox()" > Cash  &nbsp;
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra <br>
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
	echo '<select name="trato" id="trato" onfocusout="printaccnum()" style="height:27;width:200">';
	echo'<option> </option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
?>
</font></td>
<td colspan="2"><br><br><font id="accno" color="black"><font color="red">*</font><font color="white">Acc.No</font><br>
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
<td><font color="red">*</font><font color="white">Transaction Amount</font><br>
<input type="text" name="traamo" onchange="calculatetraamo()" onkeyup="printnumber()" 
autocomplete="off" size="15px" required /></td>
<td><font color="white">Share Balance</font><br>
<input type="text" name="shabal" autocomplete="off" readonly size="17px"></td>
<td colspan="2">
<font color="red">*</font><font color="white">Narration</font><br>
<textarea rows="1" cols="25" name="nar"  autocomplete="off" value="0" ></textarea></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4"><center>
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit" id="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form1').reset();
				document.form.datoftra.focus();
					var tratypdep=document.getElementById('tratypdep');
	tratypdep.style.visibility='hidden';
	  var accno=document.getElementById('accno');
	accno.style.visibility='hidden';
	var sta=document.getElementById('statement');
		sta.style.visibility = 'hidden';
		var save=document.getElementById('save');
		save.style.visibility = 'visible';
	
		document.getElementById('close').style.visibility = 'visible';
	var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	 var select2=document.getElementById('accnum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							document.getElementById('shaholnam').value='';
	document.getElementById('shanamkan').innerHTML='&nbsp;';
							
	"/><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
	<button type="button" onclick="closeshare()" class="btn btn-info btn-lg" id="close"
	style="font-size:18px;width:210px;height:45px">
	<span class="glyphicon glyphicon-remove" ><b>CLOSE SHARE</span></button>&nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center>
<br><br>
<center><div id="statement"><font color="red">Customer Is Blocked</font></div></center><br>
</td>
</tr>

<tr >
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>

<tr bgcolor="gray">
<td colspan="4">
<center><input type="button" onclick="passbook()" class="btn btn-info btn-lg" value="Passbook"><br><br>
<table border="2" cellspacing="2" cellpadding="2" class="Blanktable" width="100%" 
id="table">
<tr bgcolor="#C0C0C0">
<td><b>SL.No</td>
<td  style="width:15%"><b>Cash Date</td>
<td  style="width:20%"><b>Share Name</td>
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