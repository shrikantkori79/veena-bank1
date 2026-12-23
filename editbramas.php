<?php
//include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if((!empty($_POST["bracod"]))  && ($_POST["sta"]==1))
	{
		$voupri=$_POST["allvoupri"];	
	   $pasoffper=$_POST["allpasoffper"];
		///////EDIT BRANCH MASTER/////////////////
		$sql="update branchmaster set incnameng='".$_POST['incnameng']."',mobnum='".$_POST['mobnum']."',
			phonum='".$_POST['phonum']."',allvoupri='".$voupri."',allpasoffper='".$pasoffper."',
            	otplog='".$_POST['otplog']."' where bracod='".$_POST['bracod']."'";
		$result=mysqli_query($con,$sql);
		if($result)
		{
			echo"<script>alert('Branch Edited Successfully')</script>";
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
<script src="bracodnam.js"></script>
<script>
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
function printdetail(val)
{
	if(val)
	{
		document.form.incnameng.value=incnameng;
		document.form.mobnum.value=mobnum;
		document.form.phonum.value=phonum;
		document.form.allvoupri.value=voupri;
		document.form.allpasoffper.value=pasoff;
		document.form.otplog.value=otplog;
	}
	else
	{
		document.form.incnameng.value="";
		document.form.mobnum.value="";
		document.form.phonum.value="";
		document.form.allvoupri.value=1;
		document.form.allpasoffper.value=1;
		document.form.otplog.value=1;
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
<!-----<div class="main">
     <div class="header_resize">
      <div class="logo">
        <h1><span>Bank Management</span><small>System</small></h1>
      </div>
      <div class="clr"></div>
  </div>--->
  <div class="main">
     <div class="header_resize">
        <h1><span>Bank Management</span><small>System</small></h1>
    </div>
  </div>
  </div>
        <div class="article" style="width:100%">
			<div class="panel panel-primary" >
				  <div class="panel-heading">
					<h3 class="panel-title"><font style="margin-left:12%"><b>EDIT OLD BRANCH</b></font></h3>
				  </div>
				  <div class="panel-body">					  
<form name="form" action="<?php $_PHP_SELF ?>" method="POST" 
onsubmit="return message();">
<table style="align:left;width:36%">

<tr>
<td>
<input type="hidden" name="sta" />
<?php
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
echo '<font color="red">*</font><font color="white">Branch Code</font><br>
<select name="bracod"  id="bracod" onchange="printbranam(this.value)" style="height:30;width:230" onfocusout="printdetail(this.value)"
required />';
echo '<option></option>';
$status=1; //Exist Branch Select
$sql1="select bracod from branchmaster where sta='".$status."' order by bracod";
$sql2="select branameng from branchmaster where sta='".$status."' order by branameng";

$res1=mysqli_query($con,$sql1);
$res2=mysqli_query($con,$sql2);

if($res1)
{
	while($rec1=mysqli_fetch_array($res1))
	{
		echo '<option>'.$rec1[0].'</option>';	
	}
	echo '</select';
}

echo '</td>
<td>
<font color="red">*</font><font color="white">Branch Name</font><br>
<select name="branam" id="branam" onchange="printbracod(this.value)" style="height:30;width:230" required
onfocusout="printdetail(this.value)"/>';
echo '<option></option>'; 
if($res2)
{
	while($rec2=mysqli_fetch_array($res2))
	{
		echo '<option>'.$rec2[0].'</option>';	
	}
	echo '</select>';
}
?>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan=2><font color="red">*</font><font color="white">Incharge Name In English</font><br>
<input type="text" name="incnameng" autocomplete="off" style="height:30;width:460" required></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Mobile Number</font><br>
<input type="text" name="mobnum" autocomplete="off" style="height:30;width:230" required></td>
<td><font color="red">*</font><font color="white">Phone Number</font><br>
<input type="text" name="phonum"autocomplete="off" style="height:30;width:230" required></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2">
<fieldset>
<legend align="center" style="font-size:20px;">Branch Settings</legend>
<b> 1] Do You Want Voucher Printing &nbsp; &nbsp; &nbsp;  <input type="radio" name="allvoupri" value="1"  style='transform:scale(1.5);' checked > Yes  
&nbsp;  <input type="radio" name="allvoupri" value="0"  style='transform:scale(1.5);'> No<br><br>
2] Do You Want Set a Passing Officer <input type="radio" name="allpasoffper" value="1" style='transform:scale(1.5);' checked> Yes
&nbsp;  <input type="radio" name="allpasoffper" value="0" style='transform:scale(1.5);' > No<br><br>
3] Do You Want OTP Login &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<input type="radio" name="otplog" value="1" style='transform:scale(1.5);' checked> Yes
&nbsp;  <input type="radio" name="otplog" value="2" style='transform:scale(1.5);' > No
</fieldset>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2"><center><button class="btn btn-info btn-lg" style="font-size:20px;width:110px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;
<a href="adminlogin.php" class="btn btn-info btn-lg" style="font-size:20px;width:110px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center></td>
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