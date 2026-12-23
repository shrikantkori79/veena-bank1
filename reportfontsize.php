<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
} 
else
{
	if((!empty($_POST['fonsiz'])) && ($_POST["sta"]==1))
	{  
		$sqldel="delete from tablefontsize";
		$resultdel=mysqli_query($con,$sqldel);
		
		$sql1="insert into tablefontsize(fontsize,bannameng,bannamkan,voutit) values('".$_POST['fonsiz']."',
		'".$_POST['bannameng']."','".$_POST['bannamkan']."','".$_POST['voutit']."')";
		$result1=mysqli_query($con,$sql1);
		if($result1)
		{
			echo "<script>alert('Upadated Successfully');</script>";
			echo "<script>window.location.href='reportfontsize.php';</script>";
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
<script src="backup.js"></script>
<script>
 var xmlhttp=newobject();
window.onload=function(e){
	 window.history.forward(0);
  document.form.fonsiz.focus();  	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function message()
{
	var msg=confirm('Do You Want To Upadate?');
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
					<font color="white" size="5">REPORT SETTING</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" method="POST" id="form1"
 onsubmit="return message();">
 
<?php
	$sql4="SELECT `fontsize`,`bannameng`,`bannamkan`,`voutit` FROM `tablefontsize`";
	$result4=mysqli_query($con,$sql4);
	$array4 = mysqli_fetch_array($result4);
?>
 
<table style="width:50%">
<tr>
<td>
<font color="red">*</font><font color="white">Font Size (Limited to 15 Pixel)</font><br>
<input type="text" name="fonsiz" id="fonsiz" size="10px" onkeyup="if(this.value && isNaN(this.value))
		{
			alert('Alphabets Are not allowed');
			this.value='';
			this.focus();
		}
		else if(Number(this.value)>15)
		{
			alert('Font Size is Limited to 15px');
			this.value='';
			this.focus();
		}
" required value="<?php echo $array4[0];?>">
<input type="hidden" name="sta"/>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td>
<font color="red">*</font><font color="white">Bank Name in English</font><br>
<textarea type="text" name="bannameng"  rows="3" cols="45" required ><?php echo $array4[1];?></textarea>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td>
<font color="red">*</font><font color="white">Bank Name in Kannada</font><br>
<textarea type="text" name="bannamkan"  rows="3" cols="45" required><?php echo $array4[2];?></textarea>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td>
<font color="red">*</font><font color="white">Vourcher Title</font><br>
<textarea type="text" name="voutit"  rows="3" cols="45" required><?php echo $array4[3];?></textarea>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td >
<button class="btn btn-info btn-lg" style="font-size:20px;width:140px;height:45px" type="submit" name="submit" value="CLOSE">
<span class="glyphicon glyphicon-Save-file"><b>UPADATE</span></button>&nbsp; &nbsp; 
<button type="reset" class="btn btn-info btn-lg" style="width:145px;height:45px;font-size:18px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; &nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="width:100px;height:45px;font-size:18px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center><br><br>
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