<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
?>
<html>
<head> 
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="bracodnam.js"></script>
<script>
 var xmlhttp=newobject();
window.onload=function(e){
	 window.history.forward(0);
  document.form.stadat.focus();  	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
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
					<font color="white" size="5">BRANCH REPORT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" method="POST">
<table  style="width:85%">
<!---<td><font color="red">*</font>Date<br>
<input type="date" name="dat" id="dat" value="<?php echo $_SESSION['logdate'];?>" required></td>-->

<?php
include 'bracodnam.php';
?>

<tr>
<td colspan="4"><br><br><center>
<button type="button" onclick="genarate()" class="btn btn-info" 
style="width:140px;height:40px;font-size:18px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Generate </button> &nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="width:140px;height:40px;font-size:18px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="width:140px;height:40px;font-size:18px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center><br><br></td>
</tr>

</table>
</form>
</div>
</div>
</div>
</center>
</body>
</html>