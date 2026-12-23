<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else if((!empty($_POST["heanameng"])) && ($_POST["sta"]==1))
 {

if (empty($_POST['chenum']))
	$chenum=0;
else
	$chenum=$_POST['chenum'];

if (empty($_POST['nar']))
	$nar=0;
else
	$nar=$_POST['nar'];
$debit=0;
$debit1='';
$credit=0;
$credit1='';
$casconcre='';
$cascondeb='';
$traamo=0;
$recpai='';
if($_POST['traty']==1)
{
	$credit=$_POST['traamo'];
	$credit1=$_POST['traamo'];
	$tratyp="CREDIT";
	$traamo=$credit;
	$cascondeb=$credit;
	$fornam="Form-35(RV)";
	$recpai="Received";
}
else if($_POST['traty']==2)
{
	$debit=$_POST['traamo'];
	$debit1=$_POST['traamo'];
	$tratyp="DEBIT";
	$traamo=$debit;
	$casconcre=$debit;
	$fornam="Form-36(PV)";
	$recpai="Paid";
}
	
	$sql="insert into otherstransaction(heanameng,subnameng,accnameng,deb,cre,traby,nar,
	casdat,vounum,chenum,creusenam,bracod)
	values('".$_POST['heanameng']."','".$_POST['subnameng']."','".$_POST['accnameng']."','".$debit."','".$credit."',
	'".$_POST['traby']."','".$nar."','".$_POST['tradat']."','".$_POST['vounum']."','".$chenum."',
	'".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
	$result=mysqli_query($con,$sql);
	if($result)
	{
		echo"<script>alert('Transaction is Successful')</script>";
		$ide=0;
		$passta=3;
		///////////Inserting into Casher Table//////////////////////////////////
		if($_POST['traby']==1)	//Cash
		{
			$amo=$_POST['traamo'];
			$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
			('".$_POST['tradat']."',4,'".$_POST['heanameng']."',0,'".$_POST['accnameng']."','".$_POST['subnameng']."'
			,'".$_POST['traty']."',0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."',0,'".$nar."'
			,'".$ide."','".$passta."',11)";
			$result1=mysqli_query($con,$sql1);
		}
		else	///////////Inserting into Contra Table//////////////////////////////////
		{
			$amo=$_POST['traamo'];
				$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
				`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
				`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
				('".$_POST['tradat']."',4,'".$_POST['heanameng']."',0,'".$_POST['accnameng']."','".$_POST['subnameng']."'
				,'".$_POST['traty']."',0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
				'".$_SESSION["branchcode"]."','".$_SESSION["username"]."',0,'".$nar."'
				,0,0,'".$_POST['traby']."','".$chenum."','".$ide."','".$passta."',11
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
<script>
 window.onload=function(e){
	window.history.forward(0);
document.form.tradat.focus();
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
function printaccnamkan()
{
	var accnameng=document.form.accnameng.value;
	var subnameng=document.form.subnameng.value;
	var heanameng=document.form.heanameng.value;
	document.getElementById("accnamkan").innerHTML="&nbsp;";
	document.form.oldbal.value=0;
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var xmlhttp=newobject();
			if(xmlhttp && accnameng && subnameng && heanameng)
			{ 
				 xmlhttp.open("GET","othaccnamkanfetch.php?accnameng="+accnameng+"&subnameng="+
				 subnameng+"&heanameng="+heanameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText)
						{	
							document.getElementById("accnamkan").innerHTML=xmlhttp.responseText;
							caloldbal();
						}
						else 
						{
							alert("Account name does not exist");
							document.getElementById("accnamkan").innerHTML="&nbsp;";
							document.form.accnameng.value="";
							document.form.accnameng.focus();							
						}
					}	
				}
				xmlhttp.send(null);
			}	
}
var oldbal=0;
function caloldbal()
{
	var accnameng=document.form.accnameng.value;
	var heanameng=document.form.heanameng.value;
	var subnameng=document.form.subnameng.value;
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
		if(xmlhttp && accnameng && heanameng && subnameng)
			{ 
				 xmlhttp.open("GET","othtraoldbalfetch.php?accnameng="+accnameng+"&heanameng="+heanameng+
				 "&subnameng="+subnameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText<0)
						{
							document.form.oldbal.value=Number(xmlhttp.responseText-(xmlhttp.responseText*2)).toFixed(2)+" dr";
							oldbal=Number(xmlhttp.responseText);
						}
						else if(xmlhttp.responseText>0)
						{
							//alert(xmlhttp.responseText)
							document.form.oldbal.value=Number(xmlhttp.responseText).toFixed(2)+" cr";
							oldbal=Number(xmlhttp.responseText);
						}
						else
							document.form.oldbal.value=0;
					}
				}
				xmlhttp.send(null);
		}
}
function printbal()
{
	if(document.form.traamo.value)
	{
		if(!document.form.traamo.value=="")
		{
			if(isNaN(form.traamo.value))
			{
			alert("Please provide Transaction Amount in Numbers only");
			document.form.traamo.value="";
			document.form.traamo.focus();
			}
		} 
	/* if(!document.form.newbal.value=="")
	{
		if(isNaN(form.newbal.value))
		{
		alert("Please provide New Balance in Numbers only");
		document.form.newbal.value="";
		document.form.newbal.focus();
		}
	}  */
	var traamo=Number(document.form.traamo.value);
	var newbal=Number(document.form.newbal.value);
	if(document.form.traty.value==1)
		newbal=oldbal+traamo;
	else if(document.form.traty.value==2) 
		newbal=oldbal-traamo;
	newbal=newbal.toFixed(2);
	if(newbal<0)
		document.form.newbal.value=newbal-(newbal*2)+" dr";
	else
		document.form.newbal.value=newbal+" cr";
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
var data;
var select2;
var select1;
function printsubnameng()
{
	var xmlhttp=newobject();
	document.getElementById("subnamkan").innerHTML="&nbsp;";
	document.form.oldbal.value=0;
	document.getElementById("accnamkan").innerHTML="&nbsp;";
	document.getElementById("heanamkan").innerHTML="&nbsp;";
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var heanameng=document.form.heanameng.value;
	if(xmlhttp && heanameng)
			{ 
				 xmlhttp.open("GET","othsubnamengfetch.php?heanameng="+heanameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						 select1= document.getElementById("subnameng");
						select1.options.length=0
							select1.options[select1.options.length] = new Option("");
						
						var select2= document.getElementById("accnameng");
						select2.options.length=0
							select2.options[select2.options.length] = new Option("");
						
						var options="";
							 data=xmlhttp.responseText.split("||");
							
				        if(xmlhttp.responseText)
						{
							for(var i=0;i<=(data.length)-2;i=i+1)
							{
								select1.options[select1.options.length] = new Option(data[i],data[i]);
							}
							
							 if(data[i]=="")
								alert("Subname not exist");
							else
								document.getElementById("heanamkan").innerHTML=data[i];
						}
					}
				}
				xmlhttp.send(null);
		}
}
function printsubnamkanandaccnameng()
{
	var xmlhttp=newobject();
	document.getElementById("accnamkan").innerHTML="&nbsp;";
	document.getElementById("subnamkan").innerHTML="&nbsp;";
	var subnameng=document.form.subnameng.value;
	var heanameng=document.form.heanameng.value;
	select1= document.getElementById("accnameng");
	select1.options.length=0
	select1.options[select1.options.length] = new Option("");
	document.form.oldbal.value=0;
	if(xmlhttp && heanameng && subnameng)
			{ 
				 xmlhttp.open("GET","othaccnamengandsubnamkanfetch.php?subnameng="+
				 subnameng+"&heanameng="+heanameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						data=xmlhttp.responseText.split("||");
							
				        if(xmlhttp.responseText)
						{
							for(var i=0;i<=(data.length)-2;i=i+1)
							{
								//select1.options[select1.options.length] = new Option(data[i]+data[i+1],data[i]+data[i+1]);
								select1.options[select1.options.length] = new Option(data[i],data[i]);
							}
							document.getElementById("subnamkan").innerHTML=data[i];
						} 
					}
				}
				xmlhttp.send(null);
		}
}
function passbook()
{
	var accnam=document.form.accnameng.value;
	var subnam=document.form.subnameng.value;
	var heanam=document.form.heanameng.value;
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	if(xmlhttp && accnam!=0 && subnam!=0 && heanam)
	{	
		xmlhttp.open("GET","othpassbookfetch.php?subnam="+subnam
		+"&heanam="+heanam+"&accnam="+accnam,true);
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
							var bal1=0;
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
								var cell4=row.insertCell(3);
								cell4.innerHTML=data1[i][3];
								var cell5=row.insertCell(4);cell5.style.textAlign="right";
								cell5.innerHTML=Number(data1[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cre=Number(data1[i][4]);
								var cell6=row.insertCell(5);cell6.style.textAlign="right";//debit
								cell6.innerHTML=Number(data1[i][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var deb=Number(data1[i][5]);
								bal=bal+(cre-deb);
								//alert(bal)
								if(bal<0)
									bal1=(bal-(bal*2)).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+" dr";
								else if(bal>=0)
									bal1=bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+" cr";
								var cell6=row.insertCell(6);cell6.style.textAlign="right";//debit
								cell6.innerHTML="<b>"+bal1;
								var cell4=row.insertCell(7);
								cell4.innerHTML=data1[i][6];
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
	var val=0;
	var list=document.getElementsByTagName("select");
	for(var i=0;i<list.length;i=i+2)
	{
		//alert(list[i].value)
		if(list[i].value==0)
		{
			alert("Some fields Are empty");
			var name1=list[i].name;
			document.getElementById(name1).focus(); 
			val=1;
			break;
		}
	}
	if(val==0)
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
					<font color="white" size="5">OTHER TRANSACTION</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">
					                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     
<form name="form" action="<?php $_PHP_SELF ?>" method="POST" id="form"
onsubmit="return message();">
<table style="width:80%;align:left">

<tr>
<td><font color="red">*</font><font color="white">Transaction Date</font><br>
<input type="date" name="tradat" value="<?php echo $_SESSION["logdate"];?>" id="dat"
style="width:200px"></td>
<td>
<font color="red">*</font><font color="white">Voucher Number</font><br>
<input type="text" name="vounum" autocomplete="off" required size="18">
<input type="hidden" name="sta" />
</td>
<td><font color="red">*</font><font color="white">Head Name In Eng</font><br>
<?php
$sql="select heanameng from createotherhead order by heanameng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="heanameng" required onfocusout="printsubnameng()" style="width:200px;height:28">';
	echo'<option value=0> </option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td><font color="red">*</font><font color="white">Head Name In Kan</font><br>
<center><div style="width:200px;background-color:#C0C0C0;height:28" id="heanamkan">&nbsp; </div></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">SubName In Eng</font><br>
<select name="subnameng" id="subnameng" required onchange="printsubnamkanandaccnameng()" style="height:28;width:200"/>
<option value=0></option></select>
</td>
<td><font color="red">*</font><font color="white">SubName In Kan</font><br>
<center><div style="width:200px;background-color:#C0C0C0;height:28" id="subnamkan">&nbsp; </div></td>
<td><font color="red">*</font><font color="white">Account Name In Eng</font><br>
<select name="accnameng" id="accnameng" required onchange="printaccnamkan()" style="height:28;width:200"/>
<option></option></select>
</td>
<td><font color="red">*</font><font color="white">Account Name In Kan</font><br>
<center><div style="width:200px;background-color:#C0C0C0;height:28" id="accnamkan">&nbsp; </div></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset style="width:100%">
<legend  align="center">Transaction Type</legend>
<input type="radio" name="traty" value="1" checked > Credit &nbsp; 
 <input type="radio" name="traty" value="2"  > Debit
 </fieldset><br>
 </td>
 
<td style="vertical-align:top"><fieldset style="width:180px">
<legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked onclick="hidebox()" > Cash &nbsp; 
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra
 </fieldset></td>
 <td colspan="2">
 <font color="black" id="chenum"><font color="white">Cheque No</font>
 <br><input type="text" name="chenum"  size="10"  autocomplete="off"/>
 </td>
 </tr>

<tr>
<td><font color="red">*</font><font color="white">Old Balance</font> <br>
<input type="text" name="oldbal" autocomplete="off" required readonly size="18"></td>
<td><font color="red">*</font><font color="white">Transaction Amount</font> <br>
<input type="text" name="traamo" autocomplete="off" required  size="18" onkeyup="printbal()"></td>
<td><font color="red">*</font><font color="white">New Balance</font><br>
<input type="text" name="newbal" autocomplete="off" readonly size="18"></td>
<td><font color="red">*</font><font color="white">Narration</font><br>
<textarea name="nar" cols="20" rows="1" name="nar" autocomplete="off" ></textarea></td>
</tr>

<tr>
<td colspan="4"><br>
<center>
<button class="btn btn-info btn-lg" style="font-size:18px;width:140px;height:45px" type="submit" name="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  &nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:140px;height:45px"  
onclick=" document.getElementById('form').reset();						
	document.form.tradat.focus();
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
	document.getElementById('heanamkan').innerHTML='&nbsp;';
	document.getElementById('subnamkan').innerHTML='&nbsp;';
	document.getElementById('accnamkan').innerHTML='&nbsp;';
	var select2=document.getElementById('subnameng');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							var select2=document.getElementById('accnameng');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
 "><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:18px;width:140px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr bgcolor="gray">
<td colspan="4"><br><center><input type="button" onclick="passbook()" class="btn btn-info btn-lg" value="Passbook"
style="font-weight:bold"><br><br>
<table border="2" cellspacing="2" cellpadding="2" class="Blanktable" style="width:100%" 
id="table">
<tr bgcolor="#C0C0C0">
<td style="width:20%"><b>Cash Date</td>
<td style="width:20%"><b>Head Name</td>
<td style="width:20%"><b>Sub-Head Name</td>
<td><b>Account Name</td>
<td><b>Credit</td>
<td><b>Debit</td>
<td><b>Balance</td>
<td><b>Narration</td>
</tr>
</table><br>
</td>
</tr>

</table>
</form></center>
</div>
</div>
</div>	
</body>
</html>