<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$x=0;
$y=0;
$witdat="1986-01-01";
$witamo=0;
$wittraby=0;
$nar=0;
$sbintamo=0;
$witintper=0;
$witintamo=0;
$deptyp=2;
$witusenam=0;
if(!empty($_POST["typofterdep"])) 
{
	if (empty($_POST['chenum']))
		$opechenum=0;
	else
		$opechenum=$_POST['chenum'];
	
	if(empty($_POST["guanam"]))
		$_POST["guanam"]=0; 
	if(empty($_POST["relwitgua"]))
		$_POST['relwitgua']=0;
	
	$sql1="select cernum from deposittermnew where bracod='".$_SESSION["branchcode"]."' and typofterm='".$_POST['typofterdep']."' and accnum='".$_POST['accnum']."' and cernum='".$_POST['cernum']."'";
	$result1=mysqli_query($con,$sql1);
	$row=mysqli_num_rows($result1);
	if($row>0)
	{
		$cernum=$_POST['cernum'];
		echo "<script> alert('Certificate No: $cernum is already created.Try Again With Different Certificate No.')</script>"; 
	}
	else if(($row==0) &&  ($_POST["sta"]==1))
	{

	   //Fetching Head Name
		$sql11="select heanameng,heanamkan from masterhead where idno='2'";
		$result11=mysqli_query($con,$sql11);
		$res11=mysqli_fetch_array($result11);
		if(empty($_POST["typofoff"]))
		{
			$typofoff=0;
			$extint=0;
		}
		else
		{
			$typofoff=$_POST["typofoff"]; 
			$extint=$_POST["extint"];
		}

			$clovounum=0;
			$clochenum=0;
			$opevounum=$_POST["vounum"];	  
			$joi=2;

////////////////////////////////////Passing Officer///////////////////////////////////////
		$ide=0;
		$passta=1;
		if($_SESSION["allpasoffper"]==1)
		{
			$sql="insert into temp_deposittermnew(casdat,intdat,accnum,cernum,cusid,gurnam,relwitgur,nomnam,
			relwitnom,traby,offer,extintper,depamo,matdat,intper,matamo,misamo,typofterm,witdat,
			witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,opechenum,
			clochenum,opevounum,clovounum,joi,cusnam)
			values('".$_POST['casdat']."','".$_POST['insstadat']."','".$_POST['accnum']."','".$_POST['cernum']."',
			'".$_POST['cusid']."','".$_POST['guanam']."','".$_POST['relwitgua']."','".$_POST['nomnam']."'
			,'".$_POST['relwitcus']."','".$_POST['traby']."','".$typofoff."','".$extint."',
			'".$_POST['depamo']."','".$_POST['matdat']."','".$_POST['intper']."','".$_POST['depamo']."',
			'".$_POST['monins']."','".$_POST['typofterdep']."','".$witdat."','".$witamo."','".$wittraby."',
			'".$witintper."','".$witintamo."','".$witusenam."','".$_SESSION['username']."',
			'".$deptyp."','".$sbintamo."','".$nar."','".$_SESSION['branchcode']."','".$opechenum."',
			'".$clochenum."','".$opevounum."','".$clovounum."','".$joi."','".$_POST['cusnam']."')";
			$result=mysqli_query($con,$sql);
			///////////////////Selecting a max idno of passing officer table//////////////////////////
			$sql2="select max(idno) from temp_deposittermnew where bracod='".$_SESSION['branchcode']."'";
			$result2=mysqli_query($con,$sql2);
			$rec=mysqli_fetch_array($result2);
			if($rec[0]!=null)
				$ide=$rec[0];
			////////////////////////////////////////////////////////////////////////////////////////////
			if($result)
				echo "<script>alert('Transaction Is Passed to Passing Officer');</script>";
				
		}
		else
		{
			$passta=3;
			$sql="insert into deposittermnew(casdat,intdat,accnum,cernum,cusid,gurnam,relwitgur,nomnam,
			relwitnom,traby,offer,extintper,depamo,matdat,intper,matamo,misamo,typofterm,witdat,
			witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,opechenum,
			clochenum,opevounum,clovounum,joi)
			values('".$_POST['casdat']."','".$_POST['insstadat']."','".$_POST['accnum']."','".$_POST['cernum']."',
			'".$_POST['cusid']."','".$_POST['guanam']."','".$_POST['relwitgua']."','".$_POST['nomnam']."'
			,'".$_POST['relwitcus']."','".$_POST['traby']."','".$typofoff."','".$extint."',
			'".$_POST['depamo']."','".$_POST['matdat']."','".$_POST['intper']."','".$_POST['depamo']."',
			'".$_POST['monins']."','".$_POST['typofterdep']."','".$witdat."','".$witamo."','".$wittraby."',
			'".$witintper."','".$witintamo."','".$witusenam."','".$_SESSION['username']."',
			'".$deptyp."','".$sbintamo."','".$nar."','".$_SESSION['branchcode']."','".$opechenum."',
			'".$clochenum."','".$opevounum."','".$clovounum."','".$joi."')";
			$result=mysqli_query($con,$sql);
			if($result)
			$x=1;
		}

	
		$trato=0;
		$traamo=0;
		$traaccnum=0;
		$nar=1;
		////////////////////////////////////Passing Officer///////////////////////////////////////
		if($_SESSION["allpasoffper"]==1)
		{
			$record="new";
			$sql1="insert into temp_mistransaction(typofterm,casdat,accnum,cernum,stadat,enddat,traby,trato,
			traamo,traaccnum,nar,bracod,chenum,vounum,creusenam,record,cusnam) values('".$_POST['typofterdep']."',
			'".$_POST['casdat']."','".$_POST['accnum']."','".$_POST['cernum']."',
			'".$_POST['insstadat']."','".$_POST['insstadat']."','".$_POST['traby']."','".$trato."',
			'".$traamo."','".$traaccnum."','".$nar."','".$_SESSION['branchcode']."','".$opechenum."',
			'".$opevounum."','".$_SESSION['username']."','".$record."','".$_POST['cusnam']."')";
			$result1=mysqli_query($con,$sql1);
		}
		else
		{
			$sql1="insert into mistransaction(typofterm,casdat,accnum,cernum,stadat,enddat,traby,trato,
			traamo,traaccnum,nar,bracod,chenum,vounum) values('".$_POST['typofterdep']."',
			'".$_POST['casdat']."','".$_POST['accnum']."','".$_POST['cernum']."',
			'".$_POST['insstadat']."','".$_POST['insstadat']."','".$_POST['traby']."','".$trato."',
			'".$traamo."','".$traaccnum."','".$nar."','".$_SESSION['branchcode']."','".$opechenum."',
			'".$opevounum."')";
			$result1=mysqli_query($con,$sql1);
			if($result1)
			$y=1;
			if($x==1 && $y==1)
			echo "<script> alert('MIS Created Successfully');</script>";
		}

		if($result && $result1)
		{
			///////////Inserting into Casher Table//////////////////////////////////
			if($_POST['traby']==1)	//Cash
			{
				$amo=$_POST['depamo'];
				$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
				`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
				('".$_POST['casdat']."',2,'".$_POST['typofterdep']."',0,'".$_POST['accnum']."','".$_POST['cernum']."',1,
				0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
				'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."',0
				,'".$ide."','".$passta."',3)";
				$result1=mysqli_query($con,$sql1);
			}
			else	///////////Inserting into Contra Table//////////////////////////////////
			{
					$amo=$_POST['depamo'];
					$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
					`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`sbtyp`, `sbaccnum`,`traby`,`chenum`,`voutyp`) VALUES('".$_POST['casdat']."',2,'".$_POST['typofterdep']."',0,'".$_POST['accnum']."',
					'".$_POST['cernum']."',1,0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
					'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."',
					0,'".$ide."','".$passta."',0,0,'".$_POST['traby']."','".$opechenum."',3)";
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
<script src="name&idfetch.js"></script>
<script src="termofferandacc.js"></script>
<script src="termextrainterestfetch.js"></script>
<script src="termmatdatandamount.js"></script>
<script src="termcernumverify.js"></script>
<script>
var xmlhttp=newobject();
window.onload=function(e){
	var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	window.history.forward(0);
	document.form.casdat.focus();
	document.form.matday.value='';
	var stadat=new Date(document.form.casdat.value);
	var enddat=new Date(document.form.matdat.value);
	var matday=Math.round((enddat-stadat)/(1000*60*60*24));
	document.form.matday.value=matday;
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
function printaccnumandoff(termdeptyp)
{
	printAO(termdeptyp);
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
function verifycernum(cernum)
{
	verify(cernum);
}
function printextraint(offnam)
{
	extrainterest(offnam);			
}
function checkaccno(accno)
{
	var typofterdep=document.form.typofterdep.value;
	if(isNaN(accno))
	{
		alert("Alphabates Are Not Allowed");
		if(accno && typofterdep)
			document.form.accnum.value=accnum;
		else
		{
			document.form.accnum.value="";
			document.form.accnum.focus();
		}
	}
}
function printmatdat(matday)
{
	if(isNaN(matday))
	{
		alert("Alphabates Are Not Allowed");
		document.form.matday.value="";
		document.form.matdat.value=document.form.insstadat.value;
		document.form.matday.focus();
	}
	else
	{
		var matdat=new Date(document.form.insstadat.value);
		var dat=matdat.getUTCDate();
		matdat.setUTCDate(dat+Number(matday));
		document.form.matdat.value=matdat.toISOString().split('T')[0];
		//Calculating Maturity Amount
		if(matday)
		printmatday();
	}
}
/* function verifyacc(anum)
{
	var typofdep=document.form.typofterdep.value;
	if(xmlhttp && anum && typofdep)
			{ 
				 xmlhttp.open("GET","mistermaccnumverify.php?anum="+anum+"&typofdep="+
				 typofdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						//alert(xmlhttp.responseText)
				       if(xmlhttp.responseText=="match")
					   {
						   alert("Account No Already Created");
							document.form.accnum.value="";
							document.form.accnum.focus();
					   }
					}
				}
				xmlhttp.send(null);
			}
} */
function verifyacc(anum)
{
	var typofdep=document.form.typofterdep.value;
	if(xmlhttp && anum && typofdep)
			{ 
				 xmlhttp.open("GET","termaccnumverify.php?anum="+anum+"&typofdep="+
				 typofdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						//alert(xmlhttp.responseText)
				       if(xmlhttp.responseText)
					   {
						  
							var data=xmlhttp.responseText.split("||");
							 //alert(data[2]);
							if(data[2]==1 )
							{
								alert("It is Term Deposit Account");
							   document.form.accnum.value="";
							   document.form.accnum.focus();
							   document.form.cusid.value=0;
								document.form.cusnam.value=0;
								document.form.cusid.readOnly=false;
								document.form.cusnam.readOnly=false;
							}
						   else if(data[2]==2)
						   {
								document.form.cusid.value=data[0];
								document.form.cusnam.value=data[1];
								document.form.cusid.readOnly=true;
								document.form.cusnam.readOnly=true;
						   }
						   else if(data[0]=="new account")
						   {
							   document.form.cusid.value=0;
								document.form.cusnam.value=0;
								document.form.cusid.readOnly=false;
								document.form.cusnam.readOnly=false;
						   }
							   
					   }
					}
				}
				xmlhttp.send(null);
			}
}
function printmatday()
{
	document.form.matday.value="";
	var stadat=new Date(document.form.insstadat.value);
	var enddat=new Date(document.form.matdat.value);
	var matday=Math.round((enddat-stadat)/(1000*60*60*24));
	document.form.matday.value=matday;
	
	var typofterdep=document.form.typofterdep.value;
	//Fetching Interest
	var depdat1=document.form.casdat.value;
	var slabno=0;
	
							document.form.intper.value="";
							if(matday>0 && matday<=15)
								slabno=1;
							else if(matday>=16 && matday<=30)
								slabno=2;
							else if(matday>=31 && matday<=45)
								slabno=3;
							else if(matday>=46 && matday<=90)
								slabno=4;
							else if(matday>=91 && matday<=180)
								slabno=5;
							else if(matday>=181 && matday<=365)
								slabno=6;
							else if(matday>=366 && matday<=547)
								slabno=7;
							else if(matday>=548 && matday<=730)
								slabno=8;
							else if(matday>=731 && matday<=1095)
								slabno=9;
							else if(matday>=1096 && matday<=1460)
								slabno=10;
							else if(matday>=1461)
								slabno=11;
	
	//Fetching Interest
	if(xmlhttp && typofterdep)
			{ 
				
				 xmlhttp.open("GET","terminterestfetch.php?typofterdep="+typofterdep+
				 "&slabno="+slabno+"&depdat1="+depdat1,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
							var data=xmlhttp.responseText;
							//alert(data);
							if(data=="no" )
							{
								//alert("No Interest SET");
								document.form.intper.value=0;
							}
							else
							{
								document.form.intper.value=data;
								intval=document.form.intper.value;
							//Calculating Maturity Amount
								calculatematamo();
							}
						
					   }
					}
				}
				xmlhttp.send(null);
			}
}
function calculatematamo()
{
	//Calculating Maturity Amount
	document.form.matday.value="";
	var stadat=new Date(document.form.insstadat.value);
	var enddat=new Date(document.form.matdat.value);
	var matday=Math.round((enddat-stadat)/(1000*60*60*24));
	document.form.matday.value=matday;
	var depamo=Number(document.form.depamo.value);
	var intper=Number(document.form.intper.value);
	var extint=Number(document.form.extint.value);
	var totint=intper+extint;
	var intear=(depamo*30*totint)/36500;
	var panel=(intear*30*totint)/36500;
	var misamo=Math.round(intear-panel);
	document.form.monins.value=misamo;
}
function checkdepamo(depamo)
{
	var depamo=document.form.depamo.value;
   if(isNaN(depamo))
	{
		alert("Please Enter Amount in Numbers only");
		document.form.depamo.value="";
		document.form.depamo.focus();
	}
	else
		//Calculating Maturity Amount
		calculatematamo();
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
function checknumber(intper)
{
	var typofterdep=document.form.typofterdep.value;
	if(isNaN(intper))
	{
		alert("Enter in numbers only");
		if(intval && typofterdep)
		document.form.intper.value=intval;
		else
		{
			document.form.intper.value="";
			document.form.intper.focus();
		}
		//printmatday();
	}
	else 
	{
		//Calculating Maturity Amount
		calculatematamo();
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
				  <table style="width:100%;margin-left:-1%"><tr><td align="left">
					<font color="white" size="5">CREATE NEW MIS</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body"> 				  

<form name="form" action="<?php $_PHP_SELF ?>" method="POST" onsubmit="return message();"
id="form"> 
<table style="width:75%;align:left">
<tr>
<td><font color="red">*</font><font color="white">CashBook Date</font><br>
<input type="date" name="casdat" value="<?php echo $_SESSION['logdate'];?>" required onfocusout="document.form.insstadat.value=this.value"
style="width:180px" id="dat"/></td>
<td ><font color="red">*</font><font color="white">Installment Start Date</font><br>
<input type="date" name="insstadat" value="<?php echo $_SESSION['logdate'];?>" style="width:180px"required /></td>
<td ><font color="red">*</font><font color="white">Voucher No</font><br>
<input type="text" name="vounum" required autocomplete="off" size="15px" />
<input type="hidden" name="sta" />
</td>
<td ><font color="red">*</font><font color="white">Type of MIS</font><br>
<?php
$sql1="select terdepnameng from mastertermdeposite order by terdepnameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofterdep" onfocusout="printaccnumandoff(this.value)" required  style="width:200px" >';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td ><font color="red">*</font><font color="white">Account No</font><br>
<input type="text" name="accnum" required onkeyup="checkaccno(this.value)" onfocusout="verifyacc(this.value)"
autocomplete="off" size="15px"/></td>
<td ><font color="red">*</font><font color="white">Certificate No</font><br>
<input type="text" name="cernum" onfocusout="verifycernum(this.value)" required 
size="15px"/></td>
<td colspan="2"><font color="red">*</font><font color="white">Customer Id/Name</font><br>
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
<?php include 'guadesign.php';?><br><br></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Nominee Name</font><br>
<input type="text" name="nomnam" required size="15px"/></td>
<td colspan=3><font color="red">*</font><font color="white">Rel With Customer</font><br>
<input type="text" name="relwitcus" required size="15px" /></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset><legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked onclick="hidebox()" /> Cash 
<input type="radio" name="traby" value="2" onclick="printbox()" /> Contra<br>
<input type="text" name="chenum" id="chenum" size="10" placeholder="Cheque.No"/>
</fieldset></td>
<td><font color="red">*</font><font color="white">Offer Name</font><br>
<select  name="typofoff" id="typofoff" onchange="printextraint(this.value)" style="height:28;width:180">
<option></option></select>
</td>
<td><font color="red">*</font><font color="white">Extra Interest%</font><br>
<input type="text" name="extint" value="0" size="15px" <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}"/></td>
<td><font color="red">*</font><font color="white">Deposit Amount</font></font><br>
<input type="text" name="depamo"  required onkeyup="checkdepamo(this.value)"  size="15px"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Maturity Date</font><br>
<input type="date" name="matdat"  value="<?php $t=strtotime('+1 Years');
echo date("Y-m-d",$t);?>" required  onfocusout="var stadat=new Date(document.form.insstadat.value);
	var enddat=new Date(document.form.matdat.value);
	if(enddat<stadat)
	{
		alert('Maturity Date Must be Greater Than Interest Start Date');
		 this.value=document.form.insstadat.value;
		//document.form.matday.value=0;
		//document.form.intper.value=0;
	}
	printmatday();
	"/></td>
<td><font color="red">*</font><font color="white">Maturity Days</font><br>
<input type="text" name="matday" onkeyup="printmatdat(this.value)" value="" size="15px"/></td>
<td><font color="red">*</font><font color="white">Interest%</font><br>
<input type="text" name="intper" value="0"  onkeyup="checknumber(this.value)" 
size="15px" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> /></td>
<td><font color="red">*</font><font color="white">Monthly Installment</font><br>
<input type="text" name="monins" readonly size="15px"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4"><center>
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick=" document.getElementById('form').reset();
document.form.matday.value='';
	var stadat=new Date(document.form.casdat.value);
	var enddat=new Date(document.form.matdat.value);
	var matday=Math.round((enddat-stadat)/(1000*60*60*24));
	document.form.matday.value=matday;
	document.form.casdat.focus();
	var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	var select2=document.getElementById('typofoff');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							
	"/><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center><br></td>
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