<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	if((!empty($_POST["loanamlis"])) && ($_POST["sta"]==1))
	{
		//////////Checking Loan No already Created or not//////////////////////////////
		$sql1="select loanum from noninstallmentloan where bracod='".$_SESSION["branchcode"]."' and typofloa='".$_POST['loanamlis']."'
		and loanum='".$_POST['loanum']."'";
		 $result1=mysqli_query($con,$sql1);
		 $row=mysqli_num_rows($result1);
		 if($row>0)
		 {
			 $sql2="select max(loanum) from noninstallmentloan where typofloa='".$_POST['loanamlis']."'
				and bracod='".$_SESSION['branchcode']."'";
				$result2=mysqli_query($con,$sql2);
				$rec2=mysqli_fetch_array($result2);
				$loanum=$rec2[0]+1;
				 echo "<script> alert('This Loan No is already created so Loan No Has Been Changed to $loanum')</script>";
			 $_POST['loanum']=$rec2[0]+1;
		 }
		///////////////////////////////////////////////////////////////////////////////////////////
		$clodat="1986-01-01";
		$sql3="insert into noninstallmentloan(typofloa,loanum,loadat,cusid,sur1,sur2,sur3,dirnam,sanloa
		,bracod,clodat)
		values('".$_POST['loanamlis']."','".$_POST['loanum']."','".$_POST['loadat']."',
		'".$_POST['cusid']."','".$_POST['sur1']."','".$_POST['sur2']."','".$_POST['sur3']."',
		'".$_POST['dirnam']."','".$_POST['sanloa']."','".$_SESSION["branchcode"]."',
		'".$clodat."')";
		$result3=mysqli_query($con,$sql3);
		if($result3)
		{
			echo"<script>alert('Created Successfully')</script>";
			echo "<script> window.location.href='newnoninsloa.php';</script>";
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
<script src="name_idfetch.js"></script>
<script src="directorverify.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
	 document.form.loadat.focus();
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
var loanum;
function printloanum(loano)
{
	document.form.loanum.value="";
			if(xmlhttp && loano)
			{ 
				 xmlhttp.open("GET","nonloanumfetch.php?loano="+loano,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							document.form.loanum.value=xmlhttp.responseText;
							loanum=xmlhttp.responseText;
						}
						else
						{
							alert("Loan Number not exist");
							document.form.loanum.value="";
						} 
					}
				}
				xmlhttp.send(null);
				document.form.loanum.focus();
		}
		document.form.loanum.focus();
}

var xmlhttp=newobject();
/* function printloanum(loano)
{
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","nonloanumfetch.php?loano="+loano,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							document.form.loanum.value=xmlhttp.responseText;
						}
						else
						{
							alert("Loan Number not exist");
							document.form.loanum.value="";
						} 
					}
				}
				xmlhttp.send(null);
		}
}
 */
 function checkloanum(lnum)
{
	var typofloa=document.form.loanamlis.value;
	if(isNaN(document.form.loanum.value))
	{
		alert("Alphabates are not allowed");
		if(loanum && typofloa)
		document.form.loanum.value=loanum;
		else
		document.form.loanum.value="";	
		document.form.loanum.focus();
	}
}
function verify(lnum)
{
	var typofloa=document.form.loanamlis.value;
		if(xmlhttp && typofloa && lnum)
			{ 
		
				 xmlhttp.open("GET","noninsloanumverify.php?lnum="+lnum+
				 "&typofloa="+typofloa,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText=="match")
					   {
							alert("Loan Number Already Created");
							document.form.loanum.value=loanum;
							document.form.loanum.focus();
					   }
					}
				}
				xmlhttp.send(null);
			}
}
function printsur1(cusnam)
{
	document.form.sur1.value="";
			if(xmlhttp && cusnam)
			{ 
				 xmlhttp.open("GET","intnumfetch.php?intnam="+cusnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				
				       if(xmlhttp.responseText)
					   {
						    var data=xmlhttp.responseText.split("||");
							document.form.sur1.value=data[0];
					   }
					else
					{
						//alert("No Such Surity Name Found");
						document.form.sur1.value="";
						document.form.surnam1.focus();
						document.form.surnam1.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printsurnam1(cusid)
{
	document.form.surnam1.value="";
			if(xmlhttp && cusid)
			{ 
				 xmlhttp.open("GET","intnamfetch.php?cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						    var data=xmlhttp.responseText.split("||");
							document.form.surnam1.value=data[0];
					   }
					else
					{
						//alert("No Such Surity Id Found");
						document.form.sur1.value="";
						document.form.sur1.focus();
						document.form.surnam1.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}

function printsur2(cusnam)
{
	document.form.sur2.value="";
			if(xmlhttp && cusnam)
			{ 
				 xmlhttp.open("GET","intnumfetch.php?intnam="+cusnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				
				       if(xmlhttp.responseText)
					   {
						    var data=xmlhttp.responseText.split("||");
							document.form.sur2.value=data[0];
					   }
					else
					{
						//alert("No Such Surity Name Found");
						document.form.sur2.value="";
						document.form.surnam2.focus();
						document.form.surnam2.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printsurnam2(cusid)
{
	document.form.surnam2.value="";
			if(xmlhttp && cusid)
			{ 
				 xmlhttp.open("GET","intnamfetch.php?cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						    var data=xmlhttp.responseText.split("||");
							document.form.surnam2.value=data[0];
					   }
					else
					{
						//alert("No Such Surity Id Found");
						document.form.sur2.value="";
						document.form.sur2.focus();
						document.form.surnam2.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printsur3(cusnam)
{
	document.form.sur3.value="";
			if(xmlhttp && cusnam)
			{ 
				 xmlhttp.open("GET","intnumfetch.php?intnam="+cusnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				
				       if(xmlhttp.responseText)
					   {
						    var data=xmlhttp.responseText.split("||");
							document.form.sur3.value=data[0];
					   }
					else
					{
						//alert("No Such Surity Name Found");
						document.form.sur3.value="";
						document.form.surnam3.focus();
						document.form.surnam3.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printsurnam3(cusid)
{
	document.form.surnam3.value="";
			if(xmlhttp && cusid)
			{ 
				 xmlhttp.open("GET","intnamfetch.php?cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						    var data=xmlhttp.responseText.split("||");
							document.form.surnam3.value=data[0];
					   }
					else
					{
						//alert("No Such Surity Id Found");
						document.form.sur3.value="";
						document.form.sur3.focus();
						document.form.surnam3.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printnumber()
{
	if(!document.form.sanloa.value=="")
	{
		if(isNaN(form.sanloa.value))
		{
		alert("Please provide  Numbers only");
		document.form.sanloa.value="";
		document.form.sanloa.focus();
		}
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
					<font color="white" size="5">New Non-Installment Loan</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">

<form name="form" method="POST" action="<?php $_PHP_SELF?>" id="form"
onsubmit="return message();"> 
<table style="width:60%">
<tr>
<td>
<font color="red">*</font><font color="white">Loan Date</font><br>
<input type="date" name="loadat" value="<?php echo $_SESSION["logdate"];?>"  readonly style="width:180px"/>
</td>
<td >
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Type of Loans</font><br>
<?php
$sql="select loanameng from loanmaster where typofloa='2'  order by loanameng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="loanamlis" id="loanamlis" onfocusout="printloanum(this.value)"  style="width:240;height:30"
	required >';
	echo'<option> </option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?></td>
<td><font color="red">*</font><font color="white">Loan Number</font><br>
<input type="text" name="loanum" onfocusout="verify(this.value)" required onkeyup="checkloanum(this.value)"
autocomplete="off" size="28" />
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td ><font color="red">*</font><font color="white">Director Name</font> <br>
<?php
$enddat="1980-01-01";
$sql2="select dirnameng from masterdirector where bracod='".$_SESSION["branchcode"]."'
and enddat='".$enddat."' order by dirnameng";
$result2=mysqli_query($con,$sql2);
$row=mysqli_num_rows($result2);
if($result2)
{
	echo'<select name="dirnam" id="dirnam" required style="height:30;width:170">';
	echo '<option></option>';
		while($res2=mysqli_fetch_array($result2))
		{
			echo'<option>'.$res2[0].'</option>';
		}
		echo'</select>';
}
?> 
</td>
<td>
<font color="red">*</font><font color="white">Customer Id/Name</font><br>
<?php
include 'cusid.php';
include 'cusnam.php';
?>
</td>

<td rowspan="9">
<fieldset>
<legend align="center" style="font-size:15px">Fledge Details</legend>
<center><a href="landet.php" class="btn btn-info" style="width:200px;font-size:18px" ><span >Land Detail</span></a><br><br>
<a href="houdet.php"  class="btn btn-info" style="width:200px;font-size:18px" ><span>House Detail</span></a><br><br>
<a href="goldet.php"  class="btn btn-info" style="width:200px;font-size:18px" ><span>Gold Detail</span></a><br><br>
<a href="vehdet.php"  class="btn btn-info" style="width:200px;font-size:18px" ><span>Vehicle Detail</span></a><br><br>
<a href="#"   class="btn btn-info" style="width:200px;font-size:18px"><span>Pay Securities Detail</span></a><br><br></center>
</fieldset>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">1st Surity ID</font><br>
<?php
$sql12="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result12=mysqli_query($con,$sql12);
$row=mysqli_num_rows($result12);
if($result12)
{
	echo '<select  name="sur1" id="cusidlist" onchange="printsurnam1(this.value)" required style="height:30;width:170">';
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
?></td>
<td><font color="red">*</font><font color="white">1st Surity Name</font><br>
<?php
$sql13="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result13=mysqli_query($con,$sql13);
$row=mysqli_num_rows($result13);
if($result13)
{
	echo '<select  name="surnam1" id="cusnamlist" onchange="printsur1(this.value)" required style="height:30;width:240">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res13=mysqli_fetch_array($result13))
		{
			echo'<option>'.$res13[0].'</option>';
		}
		echo'</select>';
   }
}
?></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">2nd Surity ID</font><br>
<?php
$sql12="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result12=mysqli_query($con,$sql12);
$row=mysqli_num_rows($result12);
if($result12)
{
	echo '<select  name="sur2" id="cusidlist" onchange="printsurnam2(this.value)" required style="height:30;width:170">';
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
?></td>
<td><font color="red">*</font><font color="white">2nd Surity Name</font><br>
<?php
$sql13="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result13=mysqli_query($con,$sql13);
$row=mysqli_num_rows($result13);
if($result13)
{
	echo '<select  name="surnam2" id="cusnamlist" onchange="printsur2(this.value)" required style="height:30;width:240">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res13=mysqli_fetch_array($result13))
		{
			echo'<option>'.$res13[0].'</option>';
		}
		echo'</select>';
   }
}
?></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">3rd Surity ID</font><br>
<?php
$sql12="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result12=mysqli_query($con,$sql12);
$row=mysqli_num_rows($result12);
if($result12)
{
	echo '<select name="sur3" id="cusidlist" onchange="printsurnam3(this.value)" required style="height:30;width:170">';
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
?></td>
<td><font color="red">*</font><font color="white">3rd Surity Name</font><br>
<?php
$sql13="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result13=mysqli_query($con,$sql13);
$row=mysqli_num_rows($result13);
if($result13)
{
	echo '<select name="surnam3" id="cusnamlist" onchange="printsur3(this.value)" required style="height:30;width:240">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res13=mysqli_fetch_array($result13))
		{
			echo'<option>'.$res13[0].'</option>';
		}
		echo'</datalist>';
   }
}
?></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2"><font color="red">*</font><font color="white">Sanction Loan</font><br>
<input type="text" name="sanloa" onkeyup="printnumber()" autocomplete="off" required
size="40"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><center><br>
<button type="submit" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" id="save"/>
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" /> 
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;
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