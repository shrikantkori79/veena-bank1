<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if((!empty($_POST["shanameng"]))  && ($_POST["sta"]==1))
 {
$sql="insert into mastershare(shanameng,shanamkan,shastanum,shaendnum,
memstanum,memendnum,facval,entfee,sercha,mis,bracod)
values('".$_POST['shanameng']."','".$_POST['shanamkan']."','".$_POST['shastanum']."','".$_POST['shaendnum']."',
'".$_POST['memstanum']."','".$_POST['memendnum']."','".$_POST['facval']."','".$_POST['entfee']."','".$_POST['sercha']."'
,'".$_POST['mis']."','".$_SESSION['branchcode']."')";

$result=mysqli_query($con,$sql);
if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	echo "<script> window.location.href='shamas.php';</script>";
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
  document.form.datofsha.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function verifyname(shanam)
{
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","shanamfetch.php?share="+shanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Share Name Already Created!");
							document.form.shanameng.value="";
							document.form.shanameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifynamekan(shanam)
{
	var xmlhttp=newobject();
	if(xmlhttp && (!(shanam==0)))
			{ 
				 xmlhttp.open("GET","shanamkanfetch.php?share="+shanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Share Name Already Created!");
							document.form.shanamkan.value="";
							document.form.shanamkan.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function printshaheanam(sel)
{
	document.form.shaheanameng.value=sel;
}

function printnumber()
{
if(!document.form.shastanum.value=="")
	{
		if(isNaN(form.shastanum.value))
		{
		alert("Please provide  Numbers only");
		document.form.shastanum.value="";
		document.form.shastanum.focus();
		}
	} 
	if(!document.form.shaendnum.value=="")
	{
		if(isNaN(form.shaendnum.value))
		{
		alert("Please provide  Numbers only");
		document.form.shaendnum.value="";
		document.form.shaendnum.focus();
		}
	} 
	if(!document.form.memstanum.value=="")
	{
		if(isNaN(form.memstanum.value))
		{
		alert("Please provide  Numbers only");
		document.form.memstanum.value="";
		document.form.memstanum.focus();
		}
	} 
	if(!document.form.memendnum.value=="")
	{
		if(isNaN(form.memendnum.value))
		{
		alert("Please provide  Numbers only");
		document.form.memendnum.value="";
		document.form.memendnum.focus();
		}
	} 
	if(!document.form.facval.value=="")
	{
		if(isNaN(form.facval.value))
		{
		alert("Please provide  Numbers only");
		document.form.facval.value="";
		document.form.facval.focus();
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
	if(!document.form.sercha.value=="")
	{
		if(isNaN(form.sercha.value))
		{
		alert("Please provide  Numbers only");
		document.form.sercha.value="";
		document.form.sercha.focus();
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
.scrolldisplay3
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
					<font color="white" size="5">SHARE MASTER</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" onsubmit="return message();">
<table style="width:68%;align:left">
<tr>
<td >
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Date of Share </font><br>
<input type="date" name="datofsha" value="<?php echo $_SESSION['logdate'];?>" 
onfocusout="document.form.shanameng.focus()" readonly style="width:220px"></td>
<?php
echo'<td  ><font color="red">*</font><font color="white">Head Name In English</font><br>';
$sql="select heanameng,heanamkan from masterhead where idno='1'";
$result=mysqli_query($con,$sql);
$res=mysqli_fetch_array($result);
echo '<div style="width:215px;height:27px;background-color:#C0C0C0"><center>'.$res[0].'</div></td>';
echo'<td ><font color="red">*</font><font color="white">Head Name In Kannada</font><br>';
echo '<div style="width:215px;height:27px;background-color:#C0C0C0"><center>'.$res[1].'</div></td>';
?>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Share Name In English</font><br>
<input type="text" name="shanameng" required autocomplete="off" onchange="verifyname(this.value)" ></td>
<td><font color="red">*</font><font color="white">Share Name In Kannada</font><br>
<input type="text" name="shanamkan" required autocomplete="off" onchange="verifynamekan(this.value)"></td>
<?php
$i=1;
$sql1="select shanameng from mastershare order by shanameng";
$result1=mysqli_query($con,$sql1);
echo '<td rowspan="3" bgcolor="#C0C0C0" >';
echo '<font style="font-weight:bold"><u>LIST OF SHARES</u></font>';
echo '<div class="scrolldisplay3">';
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
<td ><font color="red">*</font><font color="white">Share Start No</font><br>
<input type="text" name="shastanum" required onkeyup="printnumber()" autocomplete="off"></td>
<td ><font color="red">*</font><font color="white">Share End No</font><br>
<input type="text" name="shaendnum" required onkeyup="printnumber()" autocomplete="off"
onfocusout="if(this.value<document.form.shastanum.value && this.value)
{
	alert('Share End No should Be Greater Than Share Start No');
	document.form.shaendnum.value='';
}"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Member Start No</font><br>
<input type="text" name="memstanum" required onkeyup="printnumber()" autocomplete="off"></td>
<td ><font color="red">*</font><font color="white">Member End No</font><br>
<input type="text" name="memendnum" required onkeyup="printnumber()" autocomplete="off"
onfocusout="if(this.value<document.form.memstanum.value && this.value)
{
	alert('Share End No should Be Greater Than Share Start No');
	document.form.memendnum.value='';
}"></td>
<td ><font color="red">*</font><font color="white">Face Value</font><br>
<input type="text" name="facval" required onkeyup="printnumber()" autocomplete="off"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Entrance Fee</font><br>
<input type="text" name="entfee" required onkeyup="printnumber()" autocomplete="off"></td>
<td ><font color="red">*</font><font color="white">Service Charge</font><br>
<input type="text" name="sercha" required onkeyup="printnumber()" autocomplete="off"></td>
<td ><font color="red">*</font><font color="white">Miscellaneous</font><br>
<input type="text" name="mis" required onkeyup="printnumber()" autocomplete="off"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file">SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh">REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" >EXIT</span></a></center>
</tr>
</table>
</center>
</form>
</body>
</html>