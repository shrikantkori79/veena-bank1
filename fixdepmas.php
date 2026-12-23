<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if((!empty($_POST["fixdepnameng"])) && ($_POST["sta"]==1))
 {
$sql="insert into masterfd(fixdepnameng,fixdepnamkan,datofint,matyea,matday,interest,prematded,loaondep,intonloa,sbintaftday,
sbint,dupcerfee,bracod)
values('".$_POST['fixdepnameng']."','".$_POST['fixdepnamkan']."','".$_POST['datofapp']."','".$_POST['matyea']."',
'".$_POST['matday']."','".$_POST['interest']."','".$_POST['prematded']."','".$_POST['loaondep']."','".$_POST['intonloa']."'
,'".$_POST['sbintaftday']."','".$_POST['sbint']."','".$_POST['dupcerfee']."','".$_SESSION["branchcode"]."')";
//echo $sql;
$result=mysqli_query($con,$sql);
if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	echo "<script> window.location.href='fixdepmas.php'</script>";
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
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<script src="w3.js"></script>  
<script src="xmlobject.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.form.fixdepnameng.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function verifyname(fixnam)
{
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","fixnamfetch.php?fix="+fixnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Fixed Deposite Name Already Created!");
							document.form.fixdepnameng.value="";
							document.form.fixdepnameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifynamekan(fixnam)
{
	var xmlhttp=newobject();
	if(xmlhttp && (!(fixnam==0)))
			{ 
				 xmlhttp.open("GET","fixnamkanfetch.php?fix="+fixnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Fixed Deposite Name Already Created!");
							document.form.fixdepnamkan.value="";
							document.form.fixdepnamkan.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function printnumber()
{
	if(!document.form.interest.value=="")
	{
		if(isNaN(form.interest.value))
		{
		alert("Please provide  Numbers only");
		document.form.interest.value="";
		document.form.interest.focus();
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
<style>
.scrolldisplay4
{
	overflow:auto;
	height:115px;
}
</style>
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
					<font color="white" size="5">FIXED DEPOSIT MASTER</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">      

<form name="form" method="POST" action="<?php $_PHP_SELF ?>" onsubmit="return message();">
<table style="width:68%;align:left">
<tr>
<?php
echo'<td ><font color="red">*</font><font color="white">Head Name In English</font><br>';
echo '<input type="hidden" name="sta" />';
$sql="select heanameng,heanamkan from masterhead where idno='2'";
$result=mysqli_query($con,$sql);
$res=mysqli_fetch_array($result);
echo '<div style="width:220px;height:27px;background-color:#C0C0C0"> <center>'.$res[0].'</div></td>';
echo'<td ><font color="red">*</font><font color="white">Head Name In Kannada</font><br>';
echo '<div style="width:220px;height:27px;background-color:#C0C0C0"><center>'.$res[1].'</div></td>';

$i=1;
$sql1="select fixdepnameng from masterfd order by fixdepnameng";
$result1=mysqli_query($con,$sql1);
echo '<td colspan="2" bgcolor="#C0C0C0" rowspan="5" style="vertical-align:top">';
echo '<font style="font-weight:bold"><u>LIST OF FIXED DEPOSITS</u></font>';
echo '<div class="scrolldisplay4">';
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

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">FD Name In English </font><br>
<input type="text" name="fixdepnameng" required  size="20" autocomplete="off"
 onchange="verifyname(this.value)"></td>
<td><font color="red">*</font><font color="white">FD Name In Kannada </font><br>
<input type="text" name="fixdepnamkan"  required  size="20" autocomplete="off"
onchange="verifynamekan(this.value)"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><font color="red">*</font><font color="white">Date of Interest Applicable</font><br>
<input type="date" name="datofapp" value="<?php echo $_SESSION['logdate'];?>" style="width:220px"
required autocomplete="off"></td>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Maturity Years</font> <br>
<?php
// echo'<input type="text"  list="matyea" multiple required>';
  echo'<select name="matyea" id="matyea"  required style="width:220px">';
 for($i=1;$i<=20;$i++)
 {
 echo'<option>'.$i.'</option>';
 }
 echo'</select>';
?>
</td>
<td><font color="red">*</font><font color="white">Maturity Days </font><br>
<?php
 //echo'<input type="text" list="matday"  />';
 echo'<select name="matday" id="matday"  required style="width:220px">';
 for($i=0;$i<=365;$i++)
 {
 echo'<option>'.$i.'</option>';
 }
 echo'</select>';
?>
</td>
<td><font color="red">*</font><font color="white">Interest%</font><br>
<input type="text" name="interest" required onkeyup="printnumber()" autocomplete="off"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Premature Deduction% </font><br>
<input type="text" name="prematded" required onkeyup="printnumber()" autocomplete="off"></td>
<td><font color="red">*</font><font color="white">Loan % on Deposit </font><br>
<input type="text" name="loaondep" required onkeyup="printnumber()" autocomplete="off"></td>
<td><font color="red">*</font><font color="white">Interest% On Loan</font><br>
<input type="text" name="intonloa" required onkeyup="printnumber()" autocomplete="off"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">SB Interest After Days </font><br>
<input type="text" name="sbintaftday" required onkeyup="printnumber()" autocomplete="off"></td>
<td><font color="red">*</font><font color="white">SB Interest% </font><br>
<input type="text" name="sbint" required onkeyup="printnumber()" autocomplete="off"></td>
<td><font color="red">*</font><font color="white">Duplicate Certificate Fees</font><br>
<input type="text" name="dupcerfee" required onkeyup="printnumber()" autocomplete="off"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr bgcolor="#C0C0C0"><td colspan="3"><center><a href="fixdepoff.php" ><font color="red"><b>Click Here To Create New Offers For This Deposite</font></a>
</center></td></tr>

</table>
</form>
</div>
</div>
</div>
</center>
</body>
</html>