<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if((!empty($_POST["deptypeng"])) && ($_POST["sta"]==1))
 {
$sql="insert into mastersb(deptypeng,deptypkan,pasfee,entfee,mis,duppasfee,cheissfee,minbalwitche,minbalche,mintraamo,
maxtraamo,noofrow,bracod)
values('".$_POST['deptypeng']."','".$_POST['deptypkan']."','".$_POST['pasfee']."','".$_POST['entfee']."',
'".$_POST['mis']."','".$_POST['duppasfee']."','".$_POST['cheissfee']."','".$_POST['minbalwitche']."','".$_POST['minbalche']."'
,'".$_POST['mintraamo']."','".$_POST['maxtraamo']."','".$_POST['noofrow']."','".$_SESSION["branchcode"]."')";
$result=mysqli_query($con,$sql);
if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	//echo "<script> window.location.href='sbmas.php';</script>";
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
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<script src="xmlobject.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.form.deptypeng.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function verifyname(sbnam)
{
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","sbnamfetch.php?sb="+sbnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Deposit Already Created!");
							document.form.deptypeng.value="";
							document.form.deptypeng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifynamekan(sbnam)
{
	var xmlhttp=newobject();
	 if(xmlhttp && (!(sbnam==0)))
			{ 
				 xmlhttp.open("GET","sbnamkanfetch.php?sb="+sbnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Deposit Already Created!");
							document.form.deptypkan.value="";
							document.form.deptypkan.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}

function printnumber()
{
if(!document.form.pasfee.value=="")
	{
		if(isNaN(form.pasfee.value))
		{
		alert("Please provide  Numbers only");
		document.form.pasfee.value="";
		document.form.pasfee.focus();
		}
	} 
	if(!document.form.entfee.value=="")
	{
		if(isNaN(form.entfee.value))
		{
		alert("Please provide  Numbers only");
		document.form.entfee.value="";
		document.form.entfee.focus();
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
	if(!document.form.duppasfee.value=="")
	{
		if(isNaN(form.duppasfee.value))
		{
		alert("Please provide  Numbers only");
		document.form.duppasfee.value="";
		document.form.duppasfee.focus();
		}
	} 
	if(!document.form.cheissfee.value=="")
	{
		if(isNaN(form.cheissfee.value))
		{
		alert("Please provide  Numbers only");
		document.form.cheissfee.value="";
		document.form.cheissfee.focus();
		}
	} 
	if(!document.form.minbalwitche.value=="")
	{
		if(isNaN(form.minbalwitche.value))
		{
		alert("Please provide  Numbers only");
		document.form.minbalwitche.value="";
		document.form.minbalwitche.focus();
		}
	} 
	if(!document.form.minbalche.value=="")
	{
		if(isNaN(form.minbalche.value))
		{
		alert("Please provide  Numbers only");
		document.form.minbalche.value="";
		document.form.minbalche.focus();
		}
	} 
	if(!document.form.mintraamo.value=="")
	{
		if(isNaN(form.mintraamo.value))
		{
		alert("Please provide  Numbers only");
		document.form.mintraamo.value="";
		document.form.mintraamo.focus();
		}
	} 
	if(!document.form.maxtraamo.value=="")
	{
		if(isNaN(form.maxtraamo.value))
		{
		alert("Please provide  Numbers only");
		document.form.maxtraamo.value="";
		document.form.maxtraamo.focus();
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
.scrolldisplay2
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
					<font color="white" size="5">SB MASTER</font>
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
echo '<div style="width:218px;height:27px;background-color:#C0C0C0"><center>'.$res[0].'</div></td>';
echo'<td ><font color="red">*</font><font color="white">Head Name In Kannada</font><br>';
echo '<div style="width:218px;height:27px;background-color:#C0C0C0"><center>'.$res[1].'</div></td>';
$i=1;
$sql1="select deptypeng from mastersb order by deptypeng";
$result1=mysqli_query($con,$sql1);
echo '<td rowspan="3" bgcolor="#C0C0C0" >';

echo '<font style="font-weight:bold"><u>LIST OF DEPOSITS</u></font>';
echo '<div class="scrolldisplay2">';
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
<td><font color="red">*</font><font color="white">Deposit Type In English</font><br>
<input type="text" name="deptypeng" required autocomplete="off" 
onchange="verifyname(this.value)"></td>
<td><font color="red">*</font><font color="white">Deposit Type In Kannada</font><br>
<input type="text" name="deptypkan" required autocomplete="off"
onchange="verifynamekan(this.value)"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Passbook Fees</font><br>
<input type="text" name="pasfee" required onkeyup="printnumber()" autocomplete="off"></td>
<td><font color="red">*</font><font color="white">Entrance Fees</font><br>
<input type="text" name="entfee" required onkeyup="printnumber()" autocomplete="off"></td>
<td><font color="red">*</font><font color="white">Miscellaneous</font><br>
<input type="text" name="mis"  required onkeyup="printnumber()" autocomplete="off"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Duplicate Passbook Fees</font><br>
<input type="text" name="duppasfee" required onkeyup="printnumber()" autocomplete="off"></td>
<td><font color="red">*</font><font color="white">Cheque Issue Fees</font><br>
<input type="text" name="cheissfee" required onkeyup="printnumber()" autocomplete="off"></td>
<td><font color="red">*</font><font color="white">Min Balance With Cheque</font><br>
<input type="text" name="minbalwitche" required onkeyup="printnumber()" autocomplete="off"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Min Bal Without Cheque</font><br>
<input type="text" name="minbalche" required onkeyup="printnumber()" autocomplete="off"></td>
<td><font color="red">*</font><font color="white">Min Transaction Amount</font><br>
<input type="text" name="mintraamo" required onkeyup="printnumber()" autocomplete="off"></td>
<td><font color="red">*</font><font color="white">Max Transaction Amount</font><br>
<input type="text" name="maxtraamo" required onkeyup="printnumber()" autocomplete="off"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><center><fieldset><legend style="font-size:20px" align="center">Passbook Setting</legend>
<font color="red">*</font>No.of Row Per Page In Passbook<br>
<input type="text" name="noofrow" required onkeyup="printnumber()" autocomplete="off"></fieldset></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file">SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh">REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" >EXIT</span></a></center>
</td>
</tr>
</table>
</form>
</center>
</body>
</html>