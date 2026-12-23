<?php
session_start();
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else if(!empty($_POST["newusenam"]) && ($_POST["sta"]==1))
{ 
	$sql="update server_user set username='".$_POST['newusenam']."',password='".$_POST['newpas']."'";
	$result=mysqli_query($con,$sql);
	if($result)
		echo"<script>alert('Saved Successfully')</script>";
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}
?>
<html>
  <head>
  <script src="w3.js"></script>
   <script src="xmlobject.js"></script>
<script src="bootstrap/js/jquery.js"></script>
  <script type="text/javascript">
  
  window.onload=function(e){
	 window.history.forward(0);
	 document.form.newusenam.focus();
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("index.php","_parent");
  };
function message()
{
	var msg=confirm('Do You Want To Credit?');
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
<div class="main">
     <div class="header_resize">
      <br>
        <h1>&nbsp; &nbsp; &nbsp; <span>Bank Management</span><small>System</small></h1>
   
      <div class="clr"></div>     
  </div>
  </div>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary" >
				  <div class="panel-heading">
					<h3 class="panel-title"><center>EDIT SERVER USERNAME AND PASSWORD</center></h3>
				  </div>
				  <div class="panel-body" >
						
					<br>     
<center>
<form name="form" action="<?php $_PHP_SELF ?>" method="POST" id="form" onsubmit="return message();" ><center>
<table class="table" style="width:30%">

<tr>
<td colspan="2">
<input type="hidden" name="sta" />
<b><font color="red">*</font> New &nbsp; Username:
<div class="input-group">
<label for="newusenam" class="input-group-addon glyphicon glyphicon-user"></label>
<input type="text" name="newusenam" id="namelist2" size="16" required />
</div></td>
</tr>

<tr>
<td ><b><font color="red">*</font>  New &nbsp; Password:
<div class="input-group">
<label for="newpas" class="input-group-addon glyphicon glyphicon-lock"></label>
<input type="text" name="newpas" id="pas2" size="16" required /></div>
</td>
<td ><b><font color="red">*</font>  Confirm &nbsp; Password:
<div class="input-group">
<label for="newpas" class="input-group-addon glyphicon glyphicon-lock"></label>
<input type="text" name="conpas" id="pas2" size="16" required onfocusout="if(this.value!=newpas.value && this.value)
{
	alert('Password does not Match');
	this.value='';
	this.focus();
}" /></div>
</td>
</tr>

<tr>
<td colspan="2"><br>
<button type="submit" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:6 5px" name="login">
<span class="glyphicon glyphicon-save-file">SAVE</span></button>&nbsp; &nbsp; 
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" > 
<span class="glyphicon glyphicon-refresh">REFRESH</span></button>&nbsp; &nbsp;
<a href="startserver.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" >EXIT</span></a>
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
   