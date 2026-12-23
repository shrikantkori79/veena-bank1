<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else if(!empty($_POST["vounum"]))
 { 
	$sql1="select cernum from depositfdnew where bracod='".$_SESSION["branchcode"]."' and typoffd='".$_POST['typoffd']."'
			and accnum='".$_POST['accnum']."' and cernum='".$_POST['cernum']."'";
	$result1=mysqli_query($con,$sql1);
	$row=mysqli_num_rows($result1);
	if($row>0)
	{ 
		$cernum=$_POST['cernum'];
		echo "<script> alert('Certificate No: $cernum is already created. Try Again With Different Certificate No.')</script>"; 
	}
	else if(($row==0) && ($_POST["sta"]==1))
 {
	$tra=$_POST['tra'];
	
	if(empty($_POST['typofoff']))
	$typofoff=0;
	else
	$typofoff=$_POST['typofoff'];

	if(empty($_POST['extint']))
	$extint=0;
	else
	$extint=$_POST['extint'];

	if(empty($_POST['chenum']))
	$chenum=0;
	else
	$chenum=$_POST['chenum'];

if(empty($_POST["guanam"]))
		   $_POST["guanam"]=0; 
	  if(empty($_POST["relwitgua"]))
		   $_POST['relwitgua']=0;

	$clochenum=0;
	$clovounum=0;
	$witdat="1986-01-01";
	$witamo=0;
	$wittraby=0;
	$witintper=0;
	$witintamo=0;
	$sbintamo=0;
	$nar=0;
	$witusenam=0;
	
	$sql11="select heanameng,heanamkan from masterhead where idno='2'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);

////////////////////////////////////Passing Officer///////////////////////////////////////
$joi=1; //It Means Single Fd Account
$ide=0;
$passta=1;
if($_SESSION["allpasoffper"]==1)
{
	$sql="insert into temp_depositfdnew(casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,
	traby,offer,extintper,depamo,matdat,intper,matamo,typoffd,opevounum,witamo,wittraby,witintper,
	witintamo,witusenam,creusenam,sbintamo,nar,proamo,bracod,deptyp,witdat,clovounum,opechenum,
	clochenum,joi,cusnam)
	values('".$_POST['casdat']."','".$_POST['prodat']."','".$_POST['accnum']."','".$_POST['cernum']."'
	,'".$_POST['cusid']."','".$_POST['guanam']."','".$_POST['relwitgua']."','".$_POST['nomnam']."'
	,'".$_POST['relwitcus']."','".$_POST['tra']."','".$typofoff."','".$extint."','".$_POST['depamt']."'
	,'".$_POST['matdat']."','".$_POST['interest']."','".$_POST['matamt']."','".$_POST['typoffd']."',
	'".$_POST['vounum']."','".$witamo."','".$wittraby."','".$witintper."','".$witintamo."',
	'".$witusenam."','".$_SESSION["username"]."','".$sbintamo."','".$nar."',
	'".$_POST['proamt']."','".$_SESSION["branchcode"]."','".$_POST['calmet']."','".$witdat."',
	'".$clovounum."','".$chenum."','".$clochenum."','".$joi."','".$_POST['cusnam']."')";
	$result=mysqli_query($con,$sql);
	
	///////////////////Selecting a max idno of passing officer table//////////////////////////
	$sql2="select max(idno) from temp_depositfdnew where bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$rec=mysqli_fetch_array($result2);
	if($rec[0]!=null)
		$ide=$rec[0];
	////////////////////////////////////////////////////////////////////////////////////////////
	
	if($result)
	{
		$intamo=0;
		$oldamo=0;
		$record="new";
		$sql1="insert into temp_fdprovision(typoffd,accnum,cernum,prodat,proamo,intamo,oldamo,
		creusenam,bracod,record,cusnam) values('".$_POST['typoffd']."','".$_POST['accnum']."',
		'".$_POST['cernum']."','".$_POST['prodat']."','".$_POST['proamt']."','".$intamo."'
		,'".$oldamo."','".$_SESSION["username"]."','".$_SESSION["branchcode"]."','".$record."','".$_POST['cusnam']."')";
		$result1=mysqli_query($con,$sql1);
		if($result1)
		{
			echo"<script>alert('Transaction Is Passed to Passing Officer')</script>";
			//echo "<script> window.location.href='crenewfd.php';</script>";
		}
		else
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}
	}
}
else
{
	$passta=3;
	$sql="insert into depositfdnew(casdat,prodat,accnum,cernum,cusid,guanam,relwitgua,nomnam,relwitcus,
	traby,offer,extintper,depamo,matdat,intper,matamo,typoffd,opevounum,witamo,wittraby,witintper,
	witintamo,witusenam,creusenam,sbintamo,nar,proamo,bracod,deptyp,witdat,clovounum,opechenum,
	clochenum,joi)
	values('".$_POST['casdat']."','".$_POST['prodat']."','".$_POST['accnum']."','".$_POST['cernum']."'
	,'".$_POST['cusid']."','".$_POST['guanam']."','".$_POST['relwitgua']."','".$_POST['nomnam']."'
	,'".$_POST['relwitcus']."','".$_POST['tra']."','".$typofoff."','".$extint."','".$_POST['depamt']."'
	,'".$_POST['matdat']."','".$_POST['interest']."','".$_POST['matamt']."','".$_POST['typoffd']."',
	'".$_POST['vounum']."','".$witamo."','".$wittraby."','".$witintper."','".$witintamo."',
	'".$witusenam."','".$_SESSION["username"]."','".$sbintamo."','".$nar."',
	'".$_POST['proamt']."','".$_SESSION["branchcode"]."','".$_POST['calmet']."','".$witdat."',
	'".$clovounum."','".$chenum."','".$clochenum."','".$joi."')";
	$result=mysqli_query($con,$sql);
	if($result)
	{
		$intamo=0;
		$oldamo=0;
	$sql1="insert into fdprovision(typoffd,accnum,cernum,prodat,proamo,intamo,oldamo,
	creusenam,bracod) values('".$_POST['typoffd']."','".$_POST['accnum']."',
	'".$_POST['cernum']."','".$_POST['prodat']."','".$_POST['proamt']."','".$intamo."'
	,'".$oldamo."','".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
	$result1=mysqli_query($con,$sql1);
	if($result1)
		{
			echo"<script>alert('FD Created Successfully')</script>";
			//echo "<script> window.location.href='crenewfd.php';</script>";
		}
		else
		{
			$error=mysqli_error($con);
			echo "<script> alert(\"$error\");</script>";
		}
	}
}
	///////////Inserting into Casher Table//////////////////////////////////
	$amo=$_POST['depamt'];
	if($_POST['tra']==1)	//Cash
	{
		$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
		`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
		`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
		('".$_POST['casdat']."',2,'".$_POST['typoffd']."',0,'".$_POST['accnum']."','".$_POST['cernum']."',1,
		0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
		'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
		,'".$ide."','".$passta."',3)";
		$result1=mysqli_query($con,$sql1);
	}
	else	///////////Inserting into Contra Table//////////////////////////////////
	{
			$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`sbtyp`, `sbaccnum`,`traby`,`chenum`,`voutyp`) VALUES
			('".$_POST['casdat']."',2,'".$_POST['typoffd']."',0,'".$_POST['accnum']."','".$_POST['cernum']."',1,
				0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
				'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
				,'".$ide."','".$passta."'
			,0,0,'".$_POST['tra']."','".$chenum."',3)";
			$result1=mysqli_query($con,$sql1);
	}
   }
 }
?>
<html>
<head>
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="name&idfetch.js"></script>
<script src="fdcernumverify.js"></script>
<script>
window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	window.history.forward(0);
	document.form.casdat.focus();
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
var xmlhttp=newobject();
var matyea;
var matdays;
var accnum;
var inte;
function printaccnum(fixdepnameng)
{
	var select1=document.getElementById("typofoff");
	select1.options.length=0
	select1.options[select1.options.length] = new Option("");
	document.form.accnum.value="";
	document.form.interest.value="";
			if(xmlhttp && fixdepnameng)
			{ 
				 xmlhttp.open("GET","fdaccnumfetch.php?fixdepnameng="+fixdepnameng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if(xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText.split("||");
							//alert(data);
							accnum=data[0];
							document.form.accnum.value=data[0];
							document.form.interest.value=data[1];
							inte=data[1];
							matyea=Number(data[2]);
							matdays=Number(data[3]);
							var casdat=document.form.casdat.value;
							var mydate=new Date(document.form.casdat.value);
							var year=mydate.getUTCFullYear();
							mydate.setUTCFullYear(year+matyea);
							var date=mydate.getUTCDate();
							mydate.setUTCDate(date+Number(data[3]));
							document.form.matdat.value=mydate.toISOString().split('T')[0];
					        var matdat=new Date(document.form.matdat.value);
							var casdat=new Date(document.form.casdat.value);
							var matday=Math.round((matdat-casdat)/(1000*60*60*24));
							//var data2=Number(data[3]);
							//alert(matday);
							document.form.matday.value=matday;
							for(var i=4;i<=(data.length)-2;i++)
							{
								select1.options[select1.options.length] = new Option(data[i],data[i]);
							}	
						}
						else
						{
							alert("Account Number not exist");
							document.form.accnum.value="";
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
function printextraint(offnam)
{
	var typoffd=document.form.typoffd.value;
	document.form.extint.value="";
	if(xmlhttp && typoffd && offnam && (!(offnam==0)))
			{ 
				 xmlhttp.open("GET","fdoffintfetch.php?offnam="+offnam+
				 "&typoffd="+typoffd,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							document.form.extint.value=xmlhttp.responseText;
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
function printnumber()
{
	if(!document.form.proamt.value=="")
	{
		if(isNaN(form.proamt.value))
		{
		alert("Please provide Provsion Amount in Numbers only");
		document.form.proamt.value="";
		document.form.proamt.focus();
		}
	} 
}
function printamount()
{
	if(!document.form.depamt.value=="")
	{
		if(isNaN(form.depamt.value))
		{
			alert("Please provide Deposite Amount in Numbers only");
			document.form.depamt.value="";
			document.form.depamt.focus();
		}
		else
		{
			var matamt=Number(document.form.matamt.value);
			var proamt=Number(document.form.proamt.value);
			var depamt=Number(document.form.depamt.value);
			
			//alert(document.form.calmet.value);
			if(document.form.calmet.value==1)
			{
				if(document.form.proamt.value=="")
				document.form.proamt.value=document.form.depamt.value;
				document.form.matamt.value=depamt*2;
			}
			else if(document.form.calmet.value==2)
			{
				document.form.proamt.value=document.form.depamt.value;
				printcal();
			}
		}
	}
	/* if(document.form.calmet.value==1)
			{
				//document.form.proamt.readOnly=true;
				document.form.interest.readOnly=true;
				document.form.matday.readOnly=true;
				document.form.matdat.readOnly=true;
			}
			else if(document.form.calmet.value==2)
			{
				//document.form.proamt.readOnly=false;
				document.form.matday.readOnly=false;
				document.form.interest.readOnly=false;
				document.form.matdat.readOnly=false;
			} */
			if(document.form.matdat.value)
			{
				var stadat=new Date(document.form.casdat.value);
							  var enddat=new Date(document.form.matdat.value);
							  var matday=Math.round((enddat-stadat)/(1000*60*60*24));
							  if(matday<0)
							  {
								  alert("Please Select Maturity Date Greater Than Cash Date");
								  document.form.matdat.value=document.form.casdat.value;
								  document.form.matamt.value=0;
								  document.form.matday.value=0;
							  }
							  else
							  document.form.matday.value=matday;
							
			}
}
function verifycernum(cernum)
{
	verify(cernum);
}
function printcal()
{
	var extint=Number(document.form.extint.value);
	var interest=Number(document.form.interest.value);
	var totint=extint+interest;
	var depamt=Number(document.form.depamt.value);
	//alert(depamt);
	var matdat=new Date(document.form.matdat.value);
	var matyea=matdat.getUTCFullYear();
	var casdat=new Date(document.form.casdat.value);
	var casmon=casdat.getUTCMonth();
	var casdate=casdat.getUTCDate();
	var casyea=casdat.getUTCFullYear();
	var stadat=new Date();
	if((casmon<2 && casdate<31) || ((casmon==2) && casdate<31))
	{
		stadat.setUTCDate(31);
		stadat.setUTCMonth(2);
		stadat.setUTCFullYear(casyea);
		if(matdat<stadat)
			stadat=matdat;
	}
	else if(casmon>=2)
	{
		stadat.setUTCDate(31);
		stadat.setUTCMonth(2);
		stadat.setUTCFullYear(casyea+1);
		if(matdat<stadat)
			stadat=matdat;
	}
		//alert(casdat);
		//alert(stadat);
		var days1=Math.round((stadat-casdat)/(1000*60*60*24));
		//alert("d1="+days1);
		var intamt1=(days1*depamt*totint)/36500;
		depamt=depamt+Number(intamt1);
		//alert("1="+depamt);
		if(casyea==matyea)
		{
			var days2=Math.round((matdat-stadat)/(1000*60*60*24));
				//alert("d2="+days2);
			var intamt2=(days2*depamt*totint)/36500;
			depamt=depamt+Number(intamt2);
			//alert("2="+depamt);
		}
		else 
		{
			var stayea=stadat.getUTCFullYear();
			while(matdat>=stadat)
			{
				stayea=stayea+1;
				var stadat1=new Date(stadat);
				stadat1.setUTCFullYear(stayea);
				if(matdat<stadat1)
				stadat1=matdat;	
				//alert("stadat="+stadat);
				//alert("stadat1="+stadat1);
				var days3=Math.round((stadat1-stadat)/(1000*60*60*24));
				//alert("d3="+days3);
				var intamt3=(days3*depamt*totint)/36500;
				depamt=depamt+Number(intamt3);
				//alert("3="+depamt);
				stadat.setUTCFullYear(stayea);
			}
			if(matdat>stadat1)
			{
				var days4=Math.round((matdat-stadat1)/(1000*60*60*24));
				//alert("d4="+days4);
				var intamt4=(days4*depamt*totint)/36500;
				depamt=depamt+Number(intamt4);
				//alert("4="+depamt);
			}
		}
		document.form.matamt.value=Math.round(depamt);	
}
function checkaccno(accno)
{
	var typoffd=document.form.typoffd.value;
	if(isNaN(accno))
	{
		alert("Alphabates Are Not Allowed");
		if(accno && typoffd)
			document.form.accnum.value=accnum;
		else
		{
			document.form.accnum.value="";
			document.form.accnum.focus();
		}
	}
}
function verifyacc(anum)
{
	var typofdep=document.form.typoffd.value;
	
	if(xmlhttp && anum && typofdep)
			{ 
				 xmlhttp.open("GET","fdaccnumverify.php?anum="+anum+"&typofdep="+
				 typofdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						//alert(xmlhttp.responseText)
				       if(xmlhttp.responseText)
					   {
							var data=xmlhttp.responseText.split("||");
							if(data[2]==1)
							{
								document.form.cusid.value=data[0];
								document.form.cusnam.value=data[1];
								document.form.cusid.readOnly=true;
								document.form.cusnam.readOnly=true;
							}
							else if(data[2]==2)
							{
								alert("It is Joint Account");
							   document.form.accnum.value="";
							   document.form.accnum.focus();
							   document.form.cusid.value=0;
								document.form.cusnam.value=0;
								document.form.cusid.readOnly=false;
								document.form.cusnam.readOnly=false;
							}
					   }
					   else
					   {
						   document.form.cusid.value=0;
							document.form.cusnam.value=0;
							document.form.cusid.readOnly=false;
							document.form.cusnam.readOnly=false;
					   }
					   
					}
				}
				xmlhttp.send(null);
			}
}
function checkproamo(proamo)
{
	if(isNaN(proamo) && proamo)
	{
		alert("Alphabates Are Not Allowed");
		document.form.proamt.value="";
		document.form.proamt.focus();
	}
	if(document.form.calmet.value==1)
	{
		//document.form.proamt.value=document.form.depamt.value;
		var depamt=document.form.depamt.value;
				document.form.matamt.value=depamt*2;
	}		
}
function checkintper(interest)
{
	var typofdep=document.form.typoffd.value;
	if(isNaN(interest) && interest)
	{
		alert("Alphabates Are Not Allowed");
		//alert(interest);
		if(typofdep)
		document.form.interest.value=inte;
		else 
		document.form.interest.value="";
		document.form.interest.focus();
	}
	else if(interest)
		printamount();
		
}
function checkdepamo()
{
	if(!document.form.depamt.value=="")
	{
		if(isNaN(form.depamt.value))
		{
		alert("Please provide Deposite Amount in Numbers only");
		document.form.depamt.value="";
		document.form.depamt.focus();
		}
	}
}
function printmatdat(matday)
{
	if(isNaN(matday))
	{
		alert("Alphabates Are Not Allowed");
		document.form.matday.value="";
		document.form.matday.focus();
	}
	else
	{
		var matdat=new Date(document.form.casdat.value);
		var dat=matdat.getUTCDate();
		matdat.setUTCDate(dat+Number(matday));
		document.form.matdat.value=matdat.toISOString().split('T')[0];
		printamount();
	}
}
function message()
{
	if(document.form.cusid.value==0)
		alert("Enter a Customer ID");
	else	
	{
		var msg=confirm('Do You Want To Create?');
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
					<font color="white" size="5">CREATE NEW FD</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >     
<form name="form" action="<?php $_PHP_SELF?>" method="POST" onsubmit="return message();"
id="form">
<table style="width:73%;align:left">

<tr>
<td><font color="red">*</font><font color="white">Cashbook Date</font><br>
<input type="date" name="casdat" value="<?php echo $_SESSION["logdate"];?>" id="dat"
onchange="document.form.prodat.value=this.value" style="width:180px"></td>
<td><font color="red">*</font><font color="white">Voucher No</font><br>
<input type="text" name="vounum" autocomplete="off" required size="15">
<input type="hidden" name="sta" />
</td>
<td><font color="red">*</font><font color="white">FD Type</font><br>
<?php
$sql1="select fixdepnameng from masterfd order by fixdepnameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typoffd"  required onfocusout="printaccnum(this.value)" style="width:200px;height:28">';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td><font color="red">*</font><font color="white">Account No</font><br>
<input type="text" name="accnum" autocomplete="off" onkeyup="checkaccno(this.value)" onfocusout="verifyacc(this.value)"
size="15"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Certificate No</font><br>
<input type="text" name="cernum" size="15" autocomplete="off" required onfocusout="verifycernum(this.value)"></td>
<td colspan="3"><font color="red">*</font><font color="white">Customer Id/Name</font><br>
<?php
include 'cusid.php';
?>
<?php
include 'cusnam.php';
?>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td  colspan=4 bgcolor="gray">
<center><b><u><div id="gua1">Guardian Details For Minor Customer</div></u></b></center>
<!---<div id="gua"><font color="red">*</font>Gaurdian Name  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font color="red">*</font>Relation With Cus<br>
<input type="text" name="guanam" autocomplete="off"  size="15px"/>
&nbsp; &nbsp;
<input type="text" name="relwitgua"   size="15px"/></div>--->
<?php include 'guadesign.php';?><br><br>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Nominee Name</font><br> 
<input type="text" name="nomnam"  size="15" autocomplete="off" required></td>
<td colspan=3><font color="red">*</font><font color="white">Rel With Cus</font><br>
<input type="text" name="relwitcus" size="15" autocomplete="off" required></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset style="width:100%"><legend align="center">Transaction By</legend>
<input type="radio" name="tra" value="1" checked onclick="hidebox()" > Cash 
<input type="radio" name="tra" value="2" onclick="printbox()"> Contra 
<br>
<input type="text" name="chenum" id="chenum" size="10" placeholder="Cheque.No" autocomplete="off"/>
</fieldset></td>
<td><fieldset style="width:100%"><legend align="center">Cal Method</legend>
<input type="radio" name="calmet" value="1" checked onfocusout="printamount()"> Double  <br>
<input type="radio" name="calmet" value="2"  onfocusout="printamount()"> Calculation
</fieldset></td>
<td><font color="red">*</font><font color="white">Type of offers</font><br>
<select  name="typofoff" id="typofoff" onchange="printextraint(this.value)" style="height:30;width:200">
<option></option></select>
</td>
<td><font color="red">*</font><font color="white">Extra Interest%</font><br>
<input type="text" name="extint" autocomplete="off"  size="15px"  <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Interest%</font><br>
<input type="text" name="interest" autocomplete="off" onkeyup="checkintper(this.value)" size="15px" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> ></td>
<td ><font color="red">*</font><font color="white">Deposit Amt</font><br>
<input type="text" name="depamt" onfocusout="printamount()" onkeyup="checkdepamo(this.value)" autocomplete="off" size="15px" required></td>
<td><font color="red">*</font><font color="white">Provision Amt</font><br>
<input type="text" name="proamt" autocomplete="off" onkeyup="checkproamo(this.value)" size="15px" required  ></td>
<td><font color="red">*</font><font color="white">Maturity Amt</font><br>
<input type="text" name="matamt" autocomplete="off" readonly size="15px" ></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Maturity Date</font><br>
<input type="date" name="matdat" required  onchange="printamount()" style="width:180px" 
<?php if($_SESSION['allvouedi']==0) echo "readonly"; ?>  ></td>
<td><font color="red">*</font><font color="white">Maturity Days</font><br>
<input type="text" name="matday" onkeyup="printmatdat(this.value)" required size="15px" autocomplete="off"
<?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> ></td>
<td colspan="2"><font color="red">*</font><font color="white">Provision Date</font> <br>
<input type="date" name="prodat" value="<?php echo $_SESSION["logdate"];?>" style="width:180px" onfocusout="
	var mydate=new Date(this.value);
	var year=mydate.getUTCFullYear();
	mydate.setUTCFullYear(year+matyea);
	var date=mydate.getUTCDate();
	mydate.setUTCDate(date+Number(matdays));
	document.form.matdat.value=mydate.toISOString().split('T')[0];
	var matdat=new Date(document.form.matdat.value);
	var prodat=new Date(this.value);
	var matday=Math.round((matdat-prodat)/(1000*60*60*24));
	document.form.matday.value=matday;"></td>
</tr>

<tr>
<td colspan="4"><br>
<center>
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp; &nbsp; &nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick=" document.getElementById('form').reset();
	var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	document.form.casdat.focus();
	var select2=document.getElementById('typofoff');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
	"/><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; &nbsp; &nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center><br></td>
</tr>

</table>
</form>
</div>
</div>
</div>
</body>
</html>