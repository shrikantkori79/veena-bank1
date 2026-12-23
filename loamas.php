<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if((!empty($_POST["typofloa"])) && ($_POST["sta"]==1))
	{
		$sql="insert into loanmaster(typofloa,loanameng,loanamkan,loaint,panint,mis,noofrow,bracod)
		values('".$_POST['typofloa']."','".$_POST['loanameng']."','".$_POST['loanamkan']."','".$_POST['loaint']."','".$_POST['panint']."','".$_POST['mis']."','".$_POST['noofrow']."',
		'".$_SESSION["branchcode"]."')";
		echo $sql;
		$result=mysqli_query($con,$sql);
		if($result)
		{
			echo"<script>alert('Created Successfully')</script>";
			echo "<script> window.location.href='loamas.php';</script>";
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
document.getElementById('typofloa').focus();	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function verifyname(loamas)
{
	var instyp=document.form.typofloa.value;
	
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","loanamfetch.php?loan="+loamas+
				 "&instyp="+instyp,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Loan Name Already Created!");
							document.form.loanameng.value="";
							document.form.loanameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifynamekan(loamas)
{
	var instyp=document.form.typofloa.value;
	var xmlhttp=newobject();
			if(xmlhttp && (!(loamas==0)))
			{ 
				 xmlhttp.open("GET","loanamkanfetch.php?loan="+loamas+
				  "&instyp="+instyp,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Loan Name Already Created!");
							document.form.loanamkan.value="";
							document.form.loanamkan.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
			//document.form.loaint.focus();
}
function printnumber()
{
if(!document.form.loaint.value=="")
	{
		if(isNaN(form.loaint.value))
		{
		alert("Please provide  Numbers only");
		document.form.loaint.value="";
		document.form.loaint.focus();
		}
	} 
	if(!document.form.panint.value=="")
	{
		if(isNaN(form.panint.value))
		{
		alert("Please provide  Numbers only");
		document.form.panint.value="";
		document.form.panint.focus();
		}
	} 
	if(!document.form.mis.value=="")
	{
		if(isNaN(form.mis.value))
		{
		alert("Please provide  Numbers only");
		document.form.mis.value="";
		document.form.mis.focus();
		}
	}
if(!document.form.noofrow.value=="")
	{
		if(isNaN(form.noofrow.value))
		{
		alert("Please provide  Numbers only");
		document.form.noofrow.value="";
		document.form.noofrow.focus();
		}
	} 	
}

var select;
function printloatyp()
{
var xmlhttp=newobject();
if(xmlhttp)
{ 
	var loan=document.getElementsByName('typofloa');
	select = document.getElementById("loanamlis");
						select.options.length=0;
	if(loan[0].checked)
	{
				 xmlhttp.open("GET","installmentloan.php?",true);
				  xmlhttp.onreadystatechange=function()
			{
					if (xmlhttp.readyState==4) 
				{
					
					    if(xmlhttp.responseText)
						{
							select = document.getElementById("loanamlis");
						select.options.length=0;
							var data1;
							data1 = xmlhttp.responseText.split("||");
							for(var i=0;i<=(data1.length)-2;i=i+1)
							{
								select.options[select.options.length] = new Option(data1[i],data1[i]);
							}
							//document.form.loanameng.focus();
						} 
				}
			} 
			xmlhttp.send(null); 
		} 
else if(loan[1].checked)
	{
				 xmlhttp.open("GET","noninstallmentloan.php?",true);
				  xmlhttp.onreadystatechange=function()
			{
					if (xmlhttp.readyState==4) 
				{
					
					    if(xmlhttp.responseText)
						{
							select = document.getElementById("loanamlis");
						select.options.length=0;
							var data2;
							data2 = xmlhttp.responseText.split("||");
							for(var i=0;i<=(data2.length)-2;i=i+1)
							{
								select.options[select.options.length] = new Option(data2[i],data2[i]);
							}
							//document.form.loanameng.focus();
						} 
				}
			} 
			xmlhttp.send(null); 
   } 		
}
}
function message()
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
					<font color="white" size="5">LOAN MASTER</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" id="form" onsubmit="return message();">
<table style="width:55%">
<tr>
<td colspan="2">
<input type="hidden" name="sta" />
<fieldset style="width:90%">
<legend align="center" style="font-size:20px">Type Of Loan</legend>
<input type="radio" name="typofloa" id="typofloa" checked value="1" 
onclick="printloatyp();" onfocusout="printloatyp();"/> Installment Loans
<br> <input type="radio" name="typofloa"  id="typofloa" value="2" 
 onclick="printloatyp();" onfocusout="printloatyp()" /> Non-Installment Loans
</fieldset>
</td>
<td rowspan="2" style="vertical-align:top;"><font color="white">List of Loans</font><br>
<select name="loanamlis" id="loanamlis" multiple  >
</select>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2"><font color="red">*</font><font color="white">Loan Name In English</font></center><br>
<input type="text" name="loanameng" required autocomplete="off" style="width:290px;"
onfocusout="verifyname(this.value)"/></td>
<td ><font color="red">*</font><font color="white">Loan Name In Kannada</font></center><br>
<input type="text" name="loanamkan" required autocomplete="off" 
onfocusout="verifynamekan(this.value)"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Loan Int% </font><br>
<input type="text" name="loaint" size="10" required onkeyup="printnumber()" autocomplete="off" /></td>
<td><font color="red">*</font><font color="white">Panel Int%</font> <br>
<input type="text" name="panint" size="10" required onkeyup="printnumber()" autocomplete="off"/></td>
<td><font color="red">*</font><font color="white">Miscellaneous</font><br>
<input type="text" name="mis" size="20" required onkeyup="printnumber()" autocomplete="off"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><center><fieldset><legend style="font-size:20px" align="center">Passbook Setting</legend>
<font color="red">*</font>No.of Row Per Page In Passbook<br>
<input type="text" name="noofrow" required onkeyup="printnumber()"></fieldset></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><br><center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" onclick="
document.getElementById('form').reset();
var select = document.getElementById('loanamlis');
						select.options.length=0;
				document.getElementById('typofloa').focus();	 		
"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center></td>
</tr>
</table>
</form>


</div>
</div>
</div>	
</center>
</body>
</html>