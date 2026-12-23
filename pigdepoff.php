<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if((!empty($_POST["offnameng"])) && ($_POST["sta"]==1))
 {
$sql="insert into pigmydepositeoffer(pigdepeng,offnameng,offnamkan,extint,bracod)
values('".$_POST['pigdepeng']."','".$_POST['offnameng']."','".$_POST['offnamkan']."','".$_POST['extint']."',
'".$_SESSION["branchcode"]."')";

$result=mysqli_query($con,$sql);
if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	echo "<script> window.location.href='pigdepoff.php';</script>";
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
  document.form.pigdepeng.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("pigdepmas.php","blankpage");
  };
function printnumber()
{
if(!document.form.extint.value=="")
	{
		if(isNaN(form.extint.value))
		{
		alert("Please provide  Numbers only");
		document.form.extint.value="";
		document.form.extint.focus();
		}
	} 
}
function printpdnamkan(pdname)
{
	var select1=document.getElementById("offnamlis");
							select1.options.length=0;
	var xmlhttp=newobject();
			if(xmlhttp && pdname)
			{ 
				 xmlhttp.open("GET","pdnamkanfetch.php?pdname="+pdname,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
						var data;
							 data=xmlhttp.responseText.split("||");
					    if(data[0]=="incorrect")
						{
							alert("Pigmy Deposite name does not exist");
						}
						else 
						{
							document.getElementById("pigdepkan").innerHTML=data[0];
							for(var i=1;i<=(data.length-2);i=i+2)
							{
								select1.options[select1.options.length] = 
								new Option(data[i]+" ("+data[i+1]+"%)",data[i]);
							}	
						}
					}	
				}
				xmlhttp.send(null);
			}
document.form.offnameng.focus();			
}
function verifyname(pigoff)
{
	var pdname=document.form.pigdepeng.value;
	var xmlhttp=newobject();
	if(xmlhttp)
			{ 
				 xmlhttp.open("GET","pigoffnamfetch.php?pig="+pigoff+
				 "&pdname="+pdname,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Pigmy Deposite Name Already Created!");
							document.form.offnameng.value="";
							document.form.offnameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
 
function verifynamekan(pigoff)
{
	var pdname=document.form.pigdepeng.value;
	var xmlhttp=newobject();
	if(pigoff==0)
	{
	}
			else if(xmlhttp)
			{ 
				 xmlhttp.open("GET","pigoffnamkanfetch.php?pig="+pigoff+
				 "&pdname="+pdname,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
					
							alert("Pigmy Deposite Name Already Created!");
							document.form.offnamkan.value="";
							document.form.offnamkan.focus();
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
					<font color="white" size="5">OFFERS FOR PIGMY DEPOSIT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	

<form name="form" method="POST" action="<?php $_PHP_SELF ?>" onsubmit="return message();" id="form">
<table style="width:68%">
<tr>
<td>
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Pigmy Deposit In English</font><br>
<?php
$sql="select pigdepeng from masterpigmy";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="pigdepeng" required onfocusout="printpdnamkan(this.value)" style="width:220px;height:27px">';
	echo'<option></option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td ><font color="red">*</font><font color="white">Pigmy Deposit In Kannada</font><br>
<div style="width:220px;height:27px;background-color:#C0C0C0" id="pigdepkan">
&nbsp; </div></td>
<td><br><font color="white">Offers List</font><br>
<select name="offnamlis" id="offnamlis" style="width:220px;height:27px"></select>
<option></option>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Offer Name In English</font><br>
<input type="text" name="offnameng" required autocomplete="off" 
onfocusout="verifyname(this.value)"></td>
<td><font color="red">*</font><font color="white">Offer Name In Kannada</font><br>
<input type="text" name="offnamkan" required autocomplete="off"
onfocusout="verifynamekan(this.value)"></td>
<td ><font color="red">*</font><font color="white">Extra Interest%</font><br>
<input type="text" name="extint" required autocomplete="off" onkeyup="printnumber()"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><br><center><center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file">SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form').reset();
var select1= document.getElementById('offnamlis');
							select1.options.length=0;
							document.form.pigdepeng.focus(); 
							document.getElementById('pigdepkan').innerHTML='&nbsp;';">
<span class="glyphicon glyphicon-refresh">REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="pigdepmas.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" >EXIT</span></a></center>
</td>
</tr>
</table>
</form>
</div>
</div>
</div>
</center>
</body>
</html>