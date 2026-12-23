<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if((!empty($_POST["termdep"])) && ($_POST["sta"]==1))
 {
	$sql="update mastertermdeposite set terdepnameng='".$_POST['termdep']."',
	prematded='".$_POST['prematded']."',loaondep='".$_POST['loaondep']."',
	intonloa='".$_POST['intonloa']."',panint='".$_POST['panint']."',
	sbintaftday='".$_POST['sbintaftday']."',sbint='".$_POST['sbint']."',
	dupcerfee='".$_POST['dupcerfee']."' where terdepnameng='".$_POST['termdep']."'
	and bracod='".$_SESSION["branchcode"]."'";
	 $result=mysqli_query($con,$sql);

	for($i=1;$i<12;$i++)
	 {
		 if($_POST['inter'.$i]>0)
		 {
			$sql1="insert into terminterest(terdepnameng,namofsla,interest,dat,bracod)
			values('".$_POST['termdep']."','".$i."','".$_POST['inter'.$i]."',
			'".$_POST['datofint']."','".$_SESSION["branchcode"]."')";
			 $result1=mysqli_query($con,$sql1);
		 }
	 }

if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	echo "<script> window.location.href='terdepmas.php';</script>";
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
  document.form1.terdepnameng.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function verifyname(termnam)
{
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","ternamfetch.php?term="+termnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Term Deposite Name Already Created!");
							document.form1.terdepnameng.value="";
							document.form1.terdepnameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifynamekan(termnam)
{
	var xmlhttp=newobject();
	 if(xmlhttp && (!(termnam==0)))
			{ 
				 xmlhttp.open("GET","ternamkanfetch.php?term="+termnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Term Deposite Name Already Created!");
							document.form1.terdepnamkan.value="";
							document.form1.terdepnamkan.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function message()
{
	var msg=confirm('Do You Want To Save?');
	if(msg)
		document.form1.sta.value=1;
	else
	{
		alert("You Have Cancled");
		document.form1.sta.value=2;
	}
}
///////////////////////////////////Form2/////////////////////////
function printvalues(termnam)
{
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","ternamvaluefetch.php?term="+termnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						//alert(xmlhttp.responseText);
					    if(xmlhttp.responseText)
						{
							
							var data=xmlhttp.responseText.split("||");
							document.form.prematded.value=data[0];
							document.form.loaondep.value=data[1];
							document.form.intonloa.value=data[2];
							document.form.panint.value=data[3];
							document.form.sbintaftday.value=data[4];
							document.form.sbint.value=data[5];
							document.form.dupcerfee.value=data[6];
							document.form.inter1.value=0;
							document.form.inter2.value=0;
							document.form.inter3.value=0;
							document.form.inter4.value=0;
							document.form.inter5.value=0;
							document.form.inter6.value=0;
							document.form.inter7.value=0;
							document.form.inter8.value=0;
							document.form.inter9.value=0;
							document.form.inter10.value=0;
							document.form.inter11.value=0;
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function printnumber()
{
	if(!document.form.inter1.value=="")
	{
		if(isNaN(form.inter1.value))
		{
		alert("Please provide  Numbers only");
		document.form.inter1.value="";
		document.form.inter1.focus();
		}
	} 
	if(!document.form.inter2.value=="")
	{
		if(isNaN(form.inter2.value))
		{
		alert("Please provide  Numbers only");
		document.form.inter2.value="";
		document.form.inter2.focus();
		}
	} 
	if(!document.form.inter3.value=="")
	{
		if(isNaN(form.inter3.value))
		{
		alert("Please provide  Numbers only");
		document.form.inter3.value="";
		document.form.inter3.focus();
		}
	} 
	if(!document.form.inter4.value=="")
	{
		if(isNaN(form.inter4.value))
		{
		alert("Please provide  Numbers only");
		document.form.inter4.value="";
		document.form.inter4.focus();
		}
	} 
	if(!document.form.inter5.value=="")
	{
		if(isNaN(form.inter5.value))
		{
		alert("Please provide  Numbers only");
		document.form.inter5.value="";
		document.form.inter5.focus();
		}
	} 
	if(!document.form.inter6.value=="")
	{
		if(isNaN(form.inter6.value))
		{
		alert("Please provide  Numbers only");
		document.form.inter6.value="";
		document.form.inter6.focus();
		}
	} 
	if(!document.form.inter7.value=="")
	{
		if(isNaN(form.inter7.value))
		{
		alert("Please provide  Numbers only");
		document.form.inter7.value="";
		document.form.inter7.focus();
		}
	} 
	if(!document.form.inter8.value=="")
	{
		if(isNaN(form.inter8.value))
		{
		alert("Please provide  Numbers only");
		document.form.inter8.value="";
		document.form.inter8.focus();
		}
	} 
	if(!document.form.inter9.value=="")
	{
		if(isNaN(form.inter9.value))
		{
		alert("Please provide  Numbers only");
		document.form.inter9.value="";
		document.form.inter9.focus();
		}
	} 
	if(!document.form.inter10.value=="")
	{
		if(isNaN(form.inter10.value))
		{
		alert("Please provide  Numbers only");
		document.form.inter10.value="";
		document.form.inter10.focus();
		}
	} 
	if(!document.form.inter11.value=="")
	{
		if(isNaN(form.inter11.value))
		{
		alert("Please provide  Numbers only");
		document.form.inter11.value="";
		document.form.inter11.focus();
		}
	} 
	if(!document.form.prematded.value=="")
	{
		if(isNaN(form.prematded.value))
		{
		alert("Please provide  Numbers only");
		document.form.prematded.value="";
		document.form.prematded.focus();
		}
	} 
	if(!document.form.loaondep.value=="")
	{
		if(isNaN(form.loaondep.value))
		{
		alert("Please provide  Numbers only");
		document.form.loaondep.value="";
		document.form.loaondep.focus();
		}
	} 
	if(!document.form.intonloa.value=="")
	{
		if(isNaN(form.intonloa.value))
		{
		alert("Please provide  Numbers only");
		document.form.intonloa.value="";
		document.form.intonloa.focus();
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
	if(!document.form.sbintaftday.value=="")
	{
		if(isNaN(form.sbintaftday.value))
		{
		alert("Please provide  Numbers only");
		document.form.sbintaftday.value="";
		document.form.sbintaftday.focus();
		}
	} 
	if(!document.form.sbint.value=="")
	{
		if(isNaN(form.sbint.value))
		{
		alert("Please provide  Numbers only");
		document.form.sbint.value="";
		document.form.sbint.focus();
		}
	}
	if(!document.form.dupcerfee.value=="")
	{
		if(isNaN(form.dupcerfee.value))
		{
		alert("Please provide  Numbers only");
		document.form.dupcerfee.value="";
		document.form.dupcerfee.focus();
		}
	}	
}
function message1()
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
					<font color="white" size="5">TERM DEPOSIT MASTER</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">
						
<form name="form1" method="POST" action="newterminsert.php" 
onsubmit="return message();">
<table  style="width:55%;align:left">
<tr>
<td colspan="3"><fieldset style="width:108%">
<legend align="center" style="font-size:20px;">Create New Term Deposit</legend>
<table class="table">
<tr>
<td>
<input type="hidden" name="sta" />
<font color="red">*</font>TD Name In English<br>
<input type="text" name="terdepnameng" size="15" autocomplete="off" required  
onchange="verifyname(this.value)"></td>
<td><font color="red">*</font>TD Name In Kannada<br>
<input type="text" name="terdepnamkan" size="15" required 
onchange="verifynamekan(this.value)"  autocomplete="off"></td>
<?php
/* echo'<td align="center"><font color="red">*</font>Deposit Head Name In English<br>';
echo '<input type="hidden" name="sta" />';
$sql="select heanameng,heanamkan from masterhead where idno='2'";
$result=mysqli_query($con,$sql);
$res=mysqli_fetch_array($result);
echo '<div style="width:245px;background-color:white">'.$res[0].'</div></td>';
echo'<td align="center"><font color="red">*</font>Deposit Head Name In Kannada<br>';
echo '<div style="width:245px;background-color:white">'.$res[1].'</div></td>'; */
$i=1;
$sql1="select terdepnameng from mastertermdeposite order by terdepnameng";
$result1=mysqli_query($con,$sql1);
echo '<td  bgcolor="#C0C0C0" rowspan="2" style="width:30%">';

echo '<font style="font-weight:bold"><u>LIST OF TD</u></font>';
echo '<div class="scrolldisplay" >';
while($res1=mysqli_fetch_array($result1))
{
	echo '<font style="font-weight:bold">';
	echo $i;
	echo '] &nbsp;';
	echo '</font>';
	echo $res1[0];
	echo"<br>";
	$i++;
}
echo "</div>";
echo "</td>";
?>
</tr>

<tr>
<td colspan="2"><center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button></center>
</td>
</tr>
</table>
</fieldset>
</td>
</tr>
</table>
</form>

<br>
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" 
onsubmit="return message1();">
<table>
<tr>
<td colspan="3" bgcolor="navy">
</td>
</tr>
</table>
<table  style="width:10%;align:left">
<tr >
<td colspan="3"><fieldset style="width:115%">
<legend align="center" style="font-size:20px;">Slab & Rate of Interest</legend>

<table class="table">
<tr>
<tr>
<td colspan="3">
<input type="hidden" name="sta" />
Type of Deposits<br>
<?php
$sql1="select terdepnameng from mastertermdeposite order by terdepnameng";
$result1=mysqli_query($con,$sql1);
echo '<select name="termdep" required onfocusout="printvalues(this.value)">';
echo '<option></option>';
while($res1=mysqli_fetch_array($result1))
{
	echo '<option>';
	echo $res1[0];
	echo '</option>';
}
echo "</select>";
?>
</td>
</tr>
<td>
Days 0-15<br>
<input type="text" name="inter1" size="5" onkeyup="printnumber(this.value)" required  
autocomplete="off"/>
</td>
<td>
Days 16-30<br>
<input type="text" name="inter2" size="5" onkeyup="printnumber(this.value)" required  
autocomplete="off"/>
</td>
<td>
Days 31-45<br>
<input type="text" name="inter3" size="5" onkeyup="printnumber(this.value)" required  
autocomplete="off"/>
</td>
<td>
Days 46-90<br>
<input type="text" name="inter4" size="5" onkeyup="printnumber(this.value)" required  
autocomplete="off"/>
</td>
<td>
Days 91-6 Months<br>
<input type="text" name="inter5" size="10" onkeyup="printnumber(this.value)" required  
autocomplete="off"/>
</td>
<td>
6 Months to 1 Year
<input type="text" name="inter6" size="10" onkeyup="printnumber(this.value)" required  
autocomplete="off"/>
</td>
</tr>

<tr>
<td>
1-1.5 Years<br>
<input type="text" name="inter7" size="5" onkeyup="printnumber(this.value)" required  
autocomplete="off"/>
</td>
<td>1.5-2 Years<br>
<input type="text" name="inter8" size="5" onkeyup="printnumber(this.value)" required  
autocomplete="off"/>
</td>
<td>2-3 Years<br>
<input type="text" name="inter9" size="5" onkeyup="printnumber(this.value)" required  
autocomplete="off"/>
</td>
<td>3-4 Years<br>
<input type="text" name="inter10" size="5" onkeyup="printnumber(this.value)" required  
autocomplete="off"/>
</td>
<td>4 Year Onwords<br>
<input type="text" name="inter11" size="10" onkeyup="printnumber(this.value)" required  
autocomplete="off"/>
</td>
</tr>
</table>


<table class="table" style="margin-top:-2%">
<tr>
<td colspan="3" bgcolor="#303030">
</td>
</tr>
<tr >
<td ><font color="red">*</font>Date of Interest Applicable<br>
<input type="date" name="datofint" value="<?php echo $_SESSION['logdate'];?>" style="width:220px" required></td>
<td><font color="red">*</font>Premature Deduction%<br>
<input type="text" name="prematded" onkeyup="printnumber(this.value)" required autocomplete="off"></td>
<td><font color="red">*</font>Loan% on Deposit<br>
<input type="text" name="loaondep" onkeyup="printnumber(this.value)" required autocomplete="off"></td>
</tr>

<tr >
<td><font color="red">*</font>Interest% on Loan<br>
<input type="text" name="intonloa" onkeyup="printnumber(this.value)" required autocomplete="off"></td>
<td><font color="red">*</font>Panel Interest%<br>
<input type="text" name="panint" onkeyup="printnumber(this.value)" required autocomplete="off"></td>
<td><font color="red">*</font>SB Interest After Days<br>
<input type="text" name="sbintaftday" onkeyup="printnumber(this.value)" required autocomplete="off"></td>
</tr>

<tr>
<td><font color="red">*</font>SB Interest%<br>
<input type="text" name="sbint" onkeyup="printnumber(this.value)" required autocomplete="off"></td>
<td ><font color="red">*</font>Duplicate Certificate Fees<br>
<input type="text" name="dupcerfee" onkeyup="printnumber(this.value)" required autocomplete="off"></td>
</tr>

<tr>
<td colspan="3"><center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center>
</td>
</tr>

<tr><td colspan="3"><center><a href="terdepoff.php" ><font color="red"><b>Click Here To Create New Offers For This Deposit</font></a>
</center></td></tr>
</table>
</fieldset>
</td>
</tr>
</table>

</form>
</body>
</html>