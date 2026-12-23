<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if((!empty($_POST["incexpheanameng"])) && ($_POST["sta"]==1))
 {
	 if(empty($_POST["incexpheanamkan"]))
		$_POST["incexpheanamkan"]=0;
$sql="insert into incomeexpensehead(incexpheanameng,incexpheanamkan,bracod)
values('".$_POST['incexpheanameng']."','".$_POST['incexpheanamkan']."',
'".$_SESSION['branchcode']."')";
$result=mysqli_query($con,$sql);
if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	echo "<script> window.location.href='crenewincexphea.php';</script>";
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
	  document.form.incexpheanameng.focus(); 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function verifyname(incexpnam)
{
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","incexpheanamfetch.php?incexp="+incexpnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Income Expense Head Name Already Created!");
							document.form.incexpheanameng.value="";
							document.form.incexpheanameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifynamekan(incexpnamkan)
{
	var xmlhttp=newobject();
			if(xmlhttp && (!(incexpnamkan==0)))
			{ 
				 xmlhttp.open("GET","incexpheanamkanfetch.php?incexp="+incexpnamkan,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Income Expense Head Name Already Created!");
							document.form.incexpheanamkan.value="";
							document.form.incexpheanamkan.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
			document.geElementById("save").focus();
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
					<h4><font color="white" >CREATE NEW INCOME EXPENSE HEAD</font></h4>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
					<br>

<form name="form" method="POST" action="<?php $_PHP_SELF ?>" onsubmit="return message();">
<table style="width:70%">
<tr>
<td style="width:3%">
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Head Name In English</font><br>
<input type="text" name="incexpheanameng" required autocomplete="off" 
onchange="verifyname(this.value)"/></td>
<td style="width:3%"><font color="red">*</font><font color="white">Head Name In Kannada</font><br>
<input type="text" name="incexpheanamkan" required class="kannada" autocomplete="off" 
onchange="verifynamekan(this.value)"/></td>
<td rowspan="2" bgcolor="#C0C0C0" style="width:15%">
<font style="font-weight:bold"><u>LIST OF HEAD</u></font>
<div class="scrolldisplay1">
<?php
$sql="select incexpheanameng from incomeexpensehead order by incexpheanameng";
$result=mysqli_query($con,$sql);
$i=1;
if($result)
{
	while($res=mysqli_fetch_array($result))
	{
		echo '<font style="font-weight:bold">';
		echo $i;
		echo '] &nbsp;';
		echo '</font>';
		echo $res[0];
		echo"<br>";
		$i++;
	}
	echo "</div>";
echo "</td>";
}
?>
</td>
</tr>

<tr>
<td colspan="2"><br><center><button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;<br><br>
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center>
</tr>
</table>
</form>
</div>
</div>
</div>
</center>
</body>
</html>