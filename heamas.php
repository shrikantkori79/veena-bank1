<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	if((!empty($_POST['selhedeng'])) && ($_POST["sta"]==1))
	{
	$sql1="select idno from masterhead where heanameng='".$_POST['selhedeng']."'";
	$result1=mysqli_query($con,$sql1);
	$arr=mysqli_fetch_array($result1);
	$row1=mysqli_num_rows($result1);
	if($result1)
	{
		if($row1==1)
		{
			$sql2="UPDATE masterhead SET heanameng='".$_POST['edihedeng']."',heanamkan='".$_POST['edihedkan']."' 
			WHERE idno='".$arr[0]."'";
			$result2=mysqli_query($con,$sql2);
			if($result2)
			{
				echo"<script>alert('Edited Successfully')</script>";
				echo "<script> window.location.href='heamas.php';</script>";
			}
			else
			 {
				 $error=mysqli_error($con);
	             echo "<script> alert(\"$error\");</script>";
			 }
		}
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
  document.form.heanam.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
var data;
var idno;
var xmlhttp=newobject();
 function printheadname(headname)
   {
			if(xmlhttp && headname)
			{ 
				 xmlhttp.open("GET","headnamefetch.php?hname="+headname,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="incorrect")
							alert("Head name does not exist");
						else 
						{
							 data=xmlhttp.responseText.split("||");
							document.form.selhedeng.value=data[0];
							document.getElementById('selhedkan').innerHTML=data[1];
							idno=0;
							idno=data[2];
							document.form.edihedeng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}	
} 
function verify1()
{
	var a=document.form.edihedeng.value.toUpperCase();
	var b=data[0].toUpperCase();
	if(a.localeCompare(b)==0)
	{
		alert("already created");
		document.form.edihedeng.value="";
		document.form.edihedeng.focus();
	}
}
function verify2()
{
	/* var a=document.form.edihedkan.value.toUpperCase();
	var b=data[1].toUpperCase();
	if(a.localeCompare(b)==0)
	{
		alert("already created");
		document.form.edihedkan.value="";
		document.form.edihedkan.focus();
	} */
	var kan=document.form.edihedkan.value
	if(xmlhttp && kan)
			{ 
				 xmlhttp.open("GET","masheadkanverify.php?kan="+kan+"&idno="+idno,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText=="match")
					   {
							alert("Head is Already Created");
							document.form.edihedkan.value="";
							document.form.edihedkan.focus();
					   }
					}
				}
				xmlhttp.send(null);
			}
}
function message()
{
	var msg=confirm('Do You Want To Edit?');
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
					<font color="white" size="5">HEAD MASTER</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" onsubmit="return message();">
<table style="width:45%">
<tr>
<td colspan="2" align="center">
<input type="hidden" name="sta"  />
<font color="red">*</font><font color="white">Select Head </font><br>
<?php
$sql1="select heanameng,heanamkan from masterhead  order by idno";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select  onfocusout="printheadname(this.value)" required name="heanam">';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td ><font color="red">*</font><font color="white">Selected Head In English</font><br>
<input type="text" name="selhedeng" readonly></td>
<td ><font color="red">*</font><font color="white">Selected Head In Kannada</font><br>
<div style="width:220px;height:27px;background-color:#C0C0C0" id="selhedkan">&nbsp; </div>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red" >*</font><font color="white">Edited Head In English</font><br>
<!---<input type="text" name="edihedeng" onchange="verify1()" autocomplete="off" required></td>--->
<input type="text" name="edihedeng" autocomplete="off" required></td>
<td ><font color="red">*</font><font color="white">Edited Head In Kannada</font><br>
<!---<input type="text" name="edihedkan" onchange="verify2()" autocomplete="off" required></td>--->
<input type="text" name="edihedkan" autocomplete="off" required></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2"><button class="btn btn-info btn-lg" style="font-size:20px;width:110px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file">SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh">REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:110px;height:45px" >
<span class="glyphicon glyphicon-remove">EXIT</span></a></center>
</td>
</tr>
</table>
</center>
</form>
</div>
</div>
</div>	
</body>
</html>