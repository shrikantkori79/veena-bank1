<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if(isset($_POST["quaeng"]))
 {
$sql="insert into qualification(quaeng,quakan)
values('".$_POST['quaeng']."','".$_POST['quakan']."')";

$result=mysqli_query($con,$sql);
if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	echo "<script> window.location.href='crenewcus.php';</script>";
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
</head>
<body>
<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>
<div class="main">
     <div class="header_resize">
      <div class="logo">
        <h1><span>Bank Management</span><small>System</small></h1>
      </div>
<div class="clr"></div>    
  </div>
  </div>
        <div class="article" style="width:100%">
<div class="panel panel-primary" >
				  <div class="panel-heading">
					<h3 class="panel-title"><center>Create New Qualification</center></h3>
				  </div>
				  <div class="panel-body" style="height:75%">	
<center><form name="form" method="POST" action="<?php $_PHP_SELF ?>">
<table class="table" style="width:30%">
<tr>
<h4 style="margin:10px">
<td>Qualification In English<br>
<input type="text" size="20" name="quaeng" required autocomplete="off"></td>
<td>Qualification In Kannada<br>
<input type="text" size="20" name="quakan" autocomplete="off"></td>
</tr>

<tr>
<td colspan="2"><br><center><input type="submit" class="btn btn-info" value="Save">&nbsp;  &nbsp; 
<input type="reset" class="btn btn-info" value="Reset">&nbsp; &nbsp; 
<a href="crenewcus.php"><button type="button" class="btn btn-info">Exit</button></a></center></td>
</tr>
</table>
</form></center>
</div>
</div>
</div>
</body>
</html>