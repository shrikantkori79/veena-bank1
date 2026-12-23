<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
else
{
	if((!empty($_POST['vounum']))  && ($_POST["sta"]==1))
{
	if(!empty($_POST['nar']))
		$nar=$_POST['nar'];
	else
		$nar=0;
	if(!empty($_POST['chenum']))
		$chenum=$_POST['chenum'];
	else
		$chenum=0;
	
	if(empty($_POST['trato']))
	$trato=0;
	else
	$trato=$_POST['trato'];

	if(empty($_POST['traaccnum']))
	$traaccnum=0;
	else
	$traaccnum=$_POST['traaccnum'];
	
	if($_POST['traby']==3)
	{
		$chenum=0;
		$debit=0;
		$traby=3;
		////////////////////////////////////Passing Officer///////////////////////////////////////
		if($_SESSION["allpasoffper"]==1)
		{
			/* $sql="insert into temp_sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,
			creusenam,bracod)values('".$_POST['trato']."','".$_POST['traaccnum']."',
			'".$debit."','".$_POST['witamo']."','".$traby."','".$nar."','".$_POST['witdat']."',
			'".$_POST['vounum']."','".$chenum."','".$_SESSION["username"]."',
			'".$_SESSION["branchcode"]."')";
			$result=mysqli_query($con,$sql); */
		}
		else
		{
			$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,
			creusenam,bracod)values('".$_POST['trato']."','".$_POST['traaccnum']."',
			'".$debit."','".$_POST['witamo']."','".$traby."','".$nar."','".$_POST['witdat']."',
			'".$_POST['vounum']."','".$chenum."','".$_SESSION["username"]."',
			'".$_SESSION["branchcode"]."')";
			$result=mysqli_query($con,$sql);
			if($result)
			echo "<script> alert('Transfered Successfully');</script>";
			else
			{
				$error=mysqli_error($con);
				echo "<script> alert(\"$error\");</script>";
			}
		}
	}
	
	$sql11="select heanameng,heanamkan from masterhead where idno='3'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);

	$loapaid=0;
	$intpaid=0;
	$panintpai=0;
	$misc=0;
	////////////////////////////////////Passing Officer///////////////////////////////////////
	$ide=0;
		$passta=1;
		if($_SESSION["allpasoffper"]==1)
		{
			$sql1="insert into temp_deposit_loan_tran(typofloa,loanum,casdat,intdat,duedat,
			witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,
			traby,bracod,vounum,trato,traaccnum,cusnam) values('".$_POST['typofloa']."','".$_POST['loanum']."',
			'".$_POST['witdat']."','".$_POST['witdat']."','".$_POST['duedat']."',
			'".$_POST['witamo']."','".$loapaid."','".$intpaid."','".$panintpai."',
			'".$misc."','".$_POST['intper']."','".$_POST['panint']."','".$nar."',
			'".$_SESSION["username"]."','".$chenum."','".$_POST['traby']."',
			'".$_SESSION["branchcode"]."','".$_POST['vounum']."','".$trato."','".$traaccnum."','".$_POST['loanam']."')";
			$result1=mysqli_query($con,$sql1);
			if($result1)
			echo"<script>alert('Transaction Is Passed to Passing Officer')</script>";
			else
			{
				$error=mysqli_error($con);
				echo "<script> alert(\"$error\");</script>";
			}
			///////////////////Selecting a max idno of passing officer table//////////////////////////
			$sql2="select max(idnum) from temp_deposit_loan_tran where bracod='".$_SESSION['branchcode']."'";
			$result2=mysqli_query($con,$sql2);
			$rec=mysqli_fetch_array($result2);
			if($rec[0]!=null)
				$ide=$rec[0];
			////////////////////////////////////////////////////////////////////////////////////////////	
		}
		else
		{
			$passta=3;
			$sql1="insert into deposit_loan_tran(typofloa,loanum,casdat,intdat,duedat,
			witamt,loapaid,intpaid,panintpaid,misc,intper,panintper,nar,creusenam,chenum,
			traby,bracod,vounum,trato,traaccnum) values('".$_POST['typofloa']."','".$_POST['loanum']."',
			'".$_POST['witdat']."','".$_POST['witdat']."','".$_POST['duedat']."',
			'".$_POST['witamo']."','".$loapaid."','".$intpaid."','".$panintpai."',
			'".$misc."','".$_POST['intper']."','".$_POST['panint']."','".$nar."',
			'".$_SESSION["username"]."','".$chenum."','".$_POST['traby']."',
			'".$_SESSION["branchcode"]."','".$_POST['vounum']."','".$trato."','".$traaccnum."')";
			$result1=mysqli_query($con,$sql1);
			if($result1)
			echo"<script> alert('Deposit Loan Withdraw Successfully');</script>";
			else
			{
				$error=mysqli_error($con);
				echo "<script> alert(\"$error\");</script>";
			}
		}
	if($result1)
	{
		$_POST['typofloa']=$_POST['typofloa']." LOAN";
		///////////Inserting into Casher Table//////////////////////////////////
		if($_POST['traby']==1)	//Cash
		{
			$amo=$_POST['witamo'];
			$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
			('".$_POST['witdat']."',3,'".$_POST['typofloa']."',0,'".$_POST['loanum']."','0',2,
			0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['loanam']."','".$nar."'
			,'".$ide."','".$passta."',6)";
			$result1=mysqli_query($con,$sql1);
		}
		else	///////////Inserting into Contra Table//////////////////////////////////
		{
			$amo=$_POST['witamo'];
				$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
				`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
				`creusenam`, `cusnam`, `nar`, `sbtyp`, `sbaccnum`,`traby`,`chenum`,`ide`,`sta`,`voutyp`) VALUES
				('".$_POST['witdat']."',3,'".$_POST['typofloa']."',0,'".$_POST['loanum']."','0',2,
			0,0,0,'".$amo."',0,0,0,0,0,'".$_POST['vounum']."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['loanam']."','".$nar."'
				,'".$trato."','".$traaccnum."','".$_POST['traby']."','".$chenum."','".$ide."','".$passta."',6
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
<script src="deploafunction.js"></script>
<script>
var xmlhttp=newobject();
 //OnWindow Load Check Num Box hidden
 window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden";
	window.history.forward(0);
document.form.witdat.focus();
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
   var cusid;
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
function validate(witamo)
{
	if(isNaN(witamo))
	{
		alert("Only Numbers are allowed");
		document.form.witamo.value="";
		document.form.witamo.focus();
	}
	else if(witamo>Number(document.getElementById('balamo').innerHTML))
	{
		alert("Insuffient Balance");
		document.form.witamo.value="";
		document.form.totbal.value="";
		document.form.witamo.focus();
	}
     else
    document.form.totbal.value=Number(document.getElementById('balamo').innerHTML)-
								Number(witamo);		 
}
function printdetail()
{
	var typofloa=document.form.typofloa.value;
	var loanum=document.form.loanum.value;
	if(xmlhttp && loanum && typofloa)
			{ 
				 xmlhttp.open("GET","deploadebdetfetch.php?typofloa="+typofloa+
				 "&loanum="+loanum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{	//alert(xmlhttp.responseText)
					    if(xmlhttp.responseText)
						{
							document.getElementById('balamo').innerHTML=0;
							document.form.totbal.value=0;
							var data=xmlhttp.responseText.split("||");
							document.getElementById('totsanamo').innerHTML=data[0];
							/* document.form.intper.value=data[1];
							document.form.panint.value=data[2]; */
							if(data[8]=="no")
							{
								document.form.intper.value=data[1];
								document.form.panint.value=data[2];
							}
							else
							{
								document.form.intper.value=data[8];
								document.form.panint.value=data[9];
							}
						  if(data[3]=="null")
							document.getElementById('totloawit').innerHTML=0;
						else
							document.getElementById('totloawit').innerHTML=data[3];
						document.getElementById('balamo').innerHTML=Number(data[0])-Number(document.getElementById('totloawit').innerHTML)+Number(data[5]);
						document.form.witamo.value=document.getElementById('balamo').innerHTML; 
						} 	
					}	
				}
				xmlhttp.send(null);
			} 
}
function verifydate(duedat)
{
	var duedat=new Date(duedat);
	var witdat=new Date(document.form.witdat.value);
	if(duedat<witdat)
	{
		alert("Due Date Must be Greter than Withdrawal Date");
		document.form.duedat.value=document.form.witdat.value;
	}
}
function printaccnum()
{	
	var select3;
	var trato=document.form.trato.value;
	var loanum=document.form.loanum.value;
	var xmlhttp=newobject();
			if(xmlhttp && trato && cusid && loanum)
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
function empty()
{
	document.form.trato.value="";
	var acc= document.getElementById("traaccnum");
						acc.options.length=0;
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
function message()
{
	var sta=0;
	if(document.getElementById('balamo').innerHTML==0)
	{
		alert("Can Not Be Debit with Zero Balance");
		sta=1;
	}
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
					<font color="white" size="5">DEPOSIT LOAN DEBIT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  
<form name="form" id="form" action="<?php $_PHP_SELF ?>" method="POST"
onsubmit="return message();">
<table style="width:10%;align:left">

<tr>
<td><font color="red">*</font><font color="white">Withdrawal Date</font><br>
<input type="date" name="witdat" value="<?php echo $_SESSION['logdate'];?>" required id="dat"
 style="width:180px" onfocusout="	var mydate=new Date(this.value);
									var date=mydate.getUTCDate();
									var month=mydate.getUTCMonth();
									var year=mydate.getUTCFullYear();
								if(month==1 && (year%4==0))
									{
										var da=mydate.getUTCDate();
										mydate.setUTCMonth(month+(12));
										var ye=mydate.getUTCFullYear();
										if(!(ye%4==0) && da==29)
										{
											mydate.setUTCDate(da);
											mydate.setUTCMonth(1);
										}
										else
											mydate.setUTCDate(da);
									}
									else
										mydate.setUTCFullYear(year+1);
									var dy=mydate.getUTCDate();
									mydate.setUTCDate(dy-1);
									document.form.duedat.value=mydate.toISOString().split('T')[0];
									"></td>
<td>
<font color="red">*</font><font color="white">Due Date</font><br>
<input type="date" name="duedat" value="<?php $t1=strtotime($_SESSION['logdate']); $t=strtotime('+1 Years -1 day',$t1);echo date("Y-m-d",$t); ?>" 
onfocusout="verifydate(this.value)" required style="width:180px"></td>
<td><font color="red">*</font><font color="white">Voucher No</font><br>
<input type="text" name="vounum" required autocomplete="off" size="15">
<input type="hidden" name="sta"/>
</td>
<td><font color="red">*</font><font color="white">Deposit Type</font><br>
<select name="typofdep"  onfocusout="printdep(this.value)" style="width:220px;height:28">
<option></option>
<option value="1">TERM DEPOSIT</option>
<option value="2">FIXED DEPOSIT</option>
<option value="3">PIGMY DEPOSIT</option>
<option value="4">RECCURING DEPOSIT</option>
</select></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Loan Type</font><br>
<select name="typofloa" id="typofloa" required onfocusout="printloanamkanandloanum(this.value)" style="height:28;width:200"/>
<option></option></select>
</td>
<!---<td>Loaner List<br>
<select name="loalis" id="loalis" multiple onfocusout="printnamandnum(this.value)" >
</select></td>-->
<td colspan="2">
<font color="red">*</font><font color="white">Customer Name / ID</font><br>
<?php
include 'cusnam2.php';
?>
</td>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Loan No</font><br>
 <select name="loanum" id="loanum" required onfocusout="printloanam(this.value)" style="height:28;width:220"/>
<option></option></select>
 </td>
 <!---<td><font color="red">*</font>Loaner Name<br>
<input type="text" name="loanam" required autocomplete="off" readonly size="15" ></td>-->
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><fieldset style="width:100%">
<legend align="center" >Transaction By</legend>
<input type="radio" name="traby" value="1" checked id="cash" onclick="hidebox()" > Cash &nbsp; 
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra <br>
 <input type="radio" name="traby" value="3" onclick="hidebox1()" > Transfer 
 </fieldset></td>
<td>
<font color="black" id="chenum"><font color="white">Cheque No</font><br>
<input type="text" name="chenum" size="15" autocomplete="off"/>
<font id="tratypdep" color="black"><font color="red">*</font><font color="white">Deposit Type</font><br>
<?php
$sql2="select deptypeng from mastersb order by deptypeng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	echo '<select name="trato" id="trato" onfocusout="printaccnum()" style="height:28;width:180">';
	echo'<option value=0> </option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
	?>
</font></td>
<td colspan="2"><br><br><font id="accno" color="black"><font color="red">*</font><font color="white">Acc.No</font><br>
<select name="traaccnum" id="traaccnum" style="height:28;width:180"   autocomplete="off"  onfocusout="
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
</font></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td  colspan="2" style="vertical-align:top">
<fieldset style="width:330px;margin:5px;">
<legend align="center" style="font-size:15px;font-weight:bold">Loan Debit Description</legend>
<table style="width:100%;align:left">
<tr>
<td><font color="red">*</font>Withdrawal Amt <br>
<input type="text" class="tradet" name="witamo" size="10" required onkeyup="validate(this.value)" 
autocomplete="off" required></td>
<td><font color="red">*</font>Balance Amt <br>
<input type="text" class="tradet" name="totbal" size="10" readonly ></td>
</tr>

<tr>
<td><font color="red">*</font>Int%<br>
<input type="text" class="tradet" name="intper" size="10" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}" ></td>
<td><font color="red">*</font>Pan Int%<br>
<input type="text" class="tradet" name="panint" size="10" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}"></td>
</tr>

<tr>
<td colspan="2">Narration<br>
<textarea cols="12" class="tradet" rows="1" name="nar" ></textarea></td>
</tr>
</table>
</fieldset>
</td>

 <td colspan="3" style="vertical-align:top">
<fieldset style="width:350px;margin:5px;">
<legend align="center" style="font-size:15px;font-weight:bold">Loan Detail</legend>
<table style="width:100%;align:left">
<tr>
<td><font color="red">*</font>Tot San Amt <br>
<div class="border" name="totsanamo" id="totsanamo" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
<td><font color="red">*</font>Tot Loan Withdrawal<br>
<div class="border" name="totloawit" id="totloawit" style="width:170px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>

<tr>
<td ><font color="red">*</font>Balance Amt<br>
<div class="border" name="balamo" id="balamo" style="width:120px;background-color:#C0C0C0;" > &nbsp; </div></td>
</tr>
</table>
</fieldset>

<button class="btn btn-info btn-lg" style="font-size:16px;width:100px;height:45px" type="submit" name="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:16px;width:140px;height:45px" 
onclick=" document.getElementById('form').reset();
empty();
/* var select1= document.getElementById('loalis');
						select1.options.length=0; */						
	document.form.witdat.focus();
	var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
	var tratypdep=document.getElementById('tratypdep');
	tratypdep.style.visibility='hidden';
	  var accno=document.getElementById('accno');
	accno.style.visibility='hidden';
	var select2=document.getElementById('loanum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
						//document.getElementById('typofloakan').innerHTML='&nbsp;';
						var select=document.getElementById('typofloa');
						 select.options.length=0;
							select.options[select.options.length] = new Option('');
 "><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:18px;width:100px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center><br>
</td>
</tr>



</table></center>
</form></center>
</div>
</div>
</div>	
</body>
</html>