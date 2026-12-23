<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if(isset($_POST["deseng"]))
 {
$sql="insert into designation(deseng,deskan)
values('".$_POST['deseng']."','".$_POST['deskan']."')";

$result=mysqli_query($con,$sql);
if($result)
{
	echo"<script>alert('Created Successfully')</script>";
	echo "<script> window.location.href='designation.php';</script>";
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
function verifyname(pla)
{
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","planamfetch.php?place="+pla,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Place Name Already Created!");
							document.form.plaeng.value="";
							document.form.plaeng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
</script>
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
					<h3 class="panel-title"><center>Create New Designation</center></h3>
				  </div>
				  <div class="panel-body" style="height:75%">	
<center><form name="form" method="POST" action="<?php $_PHP_SELF ?>">
<table class="table" style="width:30%">
<tr>
<h4 style="margin:10px">
<td>Designation In English<br>
<input type="text" size="20" name="deseng" required autocomplete="off" onchange="verifyname(this.value)"></td>
<td>Designation In Kannada<br>
<input type="text" size="20" name="deskan" autocomplete="off"></td>
<td>Designation List<br>
<?php
$sql="select deseng from designation";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="deslis" multiple >';
	while($res=mysqli_fetch_array($result))
	{
	echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
</tr>

<tr>
<td colspan="2"><br><center><input type="submit" class="btn btn-info" value="Save">&nbsp;  &nbsp; 
<input type="reset" class="btn btn-info" value="Reset">&nbsp; &nbsp; 
<a href="crenewjoicus.php"><button type="button" class="btn btn-info">Exit</button></a></center></td>
</tr>
</table>
</form></center>
</div>
</div>
</div>
</body>
</html>