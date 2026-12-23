<?php
//include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if((!empty($_POST["branameng"]))  && ($_POST["sta"]==1))
   {
		$voupri=$_POST["allvoupri"];	
		$pasoffper=$_POST["allpasoffper"];
		
		$sta=1;//default value for Status of Branch exist or not 
		$sql="insert into branchmaster(branameng,branamkan,bracod,braplaeng,braplakan,incnameng,incnamkan,mobnum,phonum,
		sta,allvoupri,allpasoffper,otplog)
		values('".$_POST['branameng']."','".$_POST['branamkan']."','".$_POST['bracod']."','".$_POST['braplaeng']."',
		'".$_POST['braplakan']."','".$_POST['incnameng']."','".$_POST['incnamkan']."','".$_POST['mobnum']."',
		'".$_POST['phonum']."','".$sta."','".$voupri."','".$pasoffper."','".$_POST['otplog']."')";

		$result=mysqli_query($con,$sql);
		if($result)
		{
			echo"<script>alert('Branch Created Successfully')</script>";
			//echo "<script> window.location.href='bramas.php';</script>";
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
///////////////////////////////////////////////////////////////////////////////////////////
window.onload=function(e){
	 window.history.forward(0);
  document.form.bracod.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("adminlogin.php","_parent");
  };
function verifycode(bc)
{
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","bracodfetch.php?bc="+bc,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Branch Code Already Created!");
							document.form.bracod.value="";
							document.form.bracod.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifyname(bn)
{
	var bcode=document.form.bracod.value;
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","branchnamefetch.php?bn="+bn+"&bc="+bcode,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Branch Name Already Created!");
							document.form.branameng.value="";
							document.form.branameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifykanname(bn)
{
	var bcode=document.form.bracod.value;
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","brakannamfetch.php?bn="+bn+"&bc="+bcode,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Branch Name Already Created!");
							document.form.branamkan.value="";
							document.form.branamkan.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function message()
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
</script>
<style>
.scrolldisplay1
{
	overflow:auto;
	height:200px;
}
</style>
</head>
<body oncontextmenu="return false">
<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>
<!-----<div class="main">
     <div class="header_resize">
      <div class="logo">
        <h1><span>Bank Management</span><small>System</small></h1>
      </div>
      <div class="clr"></div>
  </div>--->
  <div class="main">
     <div class="header_resize">
        <h1>&nbsp; &nbsp; &nbsp; <span>Bank Management</span><small>System</small></h1>
    </div>
  </div>
  </div>
        <div class="article" style="width:100%">
		<div class="panel panel-primary" >
				  <div class="panel-heading">
					<h3 class="panel-title"><font style="margin-left:17%"><b>CREATE NEW BRANCH</b></font></h3>
				  </div>
				  <div class="panel-body">					  
<form name="form" action="<?php $_PHP_SELF ?>" method="POST" 
onsubmit="return message();">
<table style="align:left;width:52%">
<tr>
<td>
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Branch Code</font><br>
<input type="text" name="bracod" autocomplete="off" onchange="verifycode(this.value)"required></td>
<td><font color="red">*</font><font color="white"> Branch Name In English</font><br>
<input type="text" name="branameng" id="branameng" autocomplete="off" onchange="verifyname(this.value)" required></td>
<td><font color="red">*</font><font color="white">Branch Name In Kannada</font><br>
<input type="text" name="branamkan" id="branamkan" autocomplete="off"  onchange="verifykanname(this.value)"  required>
</td>
</tr>

<tr><td>&nbsp;  </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Branch Place In English</font><br>
<input type="text" name="braplaeng" autocomplete="off"  required></td>
<td><font color="red">*</font><font color="white">Branch Place In Kannada</font><br>
<input type="text" name="braplakan" autocomplete="off" required></td>
<td rowspan="7" bgcolor="#E0E0E0" style="vertical-align:top">&nbsp; &nbsp; <b><u>  LIST OF BRANCHES</u></b><br> 
<div class="scrolldisplay1">
<?php
$i=1;
$sql="select bracod,branameng from branchmaster order by bracod";
$result=mysqli_query($con,$sql);
if($result)
{
	while($res=mysqli_fetch_array($result))
	{
		/* echo '<font style="font-weight:bold">';
		echo $i;
		echo '] &nbsp;';
		echo '</font>'; */
		echo $res[0].'->'.$res[1];
		echo"<br>";
		$i++;
	}
}
?>
</div>
</td>
</tr>

<tr><td>&nbsp;  </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Incharge Name In English</font><br>
<input type="text" name="incnameng" autocomplete="off"  required></td>
<td><font color="red">*</font><font color="white">Incharge Name In Kannada</font><br>
<input type="text" name="incnamkan" autocomplete="off"  required></td>
</tr>

<tr><td>&nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Mobile Number</font><br>
<input type="text" name="mobnum" autocomplete="off"  required></td>
<td><font color="red">*</font><font color="white">Phone Number</font><br>
<input type="text" name="phonum"autocomplete="off" required></td>
</tr>

<tr><td>&nbsp; </td></tr>

<tr>
<td colspan=2><fieldset><legend align="center">Type of Voucher.No </legend>
<center><input type="radio" name="traby" value="1" checked /> Manual Voucher.No &nbsp; &nbsp;
<input type="radio" name="traby" value="2" onclick="printbox()"/> Auto-update Voucher.No<br>
</fieldset></td>
</tr>

<tr><td>&nbsp; </td></tr>

<tr>
<td colspan="3">
<fieldset>
<legend align="center" style="font-size:20px;">Branch Settings</legend>
<b> 1] Do You Want Voucher Printing &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  <input type="radio" name="allvoupri" value="1"  style='transform:scale(1.5);' checked > Yes  
&nbsp; &nbsp; &nbsp; <input type="radio" name="allvoupri" value="0"  style='transform:scale(1.5);'> No<br><br>
2] Do You Want Set a Passing Officer &nbsp; &nbsp; &nbsp; &nbsp; <input type="radio" name="allpasoffper" value="1" style='transform:scale(1.5);' checked> Yes
&nbsp; &nbsp; &nbsp; <input type="radio" name="allpasoffper" value="0" style='transform:scale(1.5);' > No<br><br>
3] Do You Want OTP Login &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
<input type="radio" name="otplog" value="1" style='transform:scale(1.5);' checked> Yes
&nbsp; &nbsp; &nbsp; <input type="radio" name="otplog" value="2" style='transform:scale(1.5);' > No
</fieldset>
</td>
</tr>

<tr>
<td colspan="3"><br><center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="adminlogin.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center></td>
</tr>
</table>
</table>
</form>
</center>
</div>
</div>
</div>	
</body>
</html>