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
  document.form.datloc.focus();  	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function message()
{
	var xmlhttp=newobject();
	if(xmlhttp)
	{ 
		 xmlhttp.open("GET","checkdayclose1.php?",false);
		 xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4  && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText)
				var data=xmlhttp.responseText.split("||");
				if(data[0]==1)
					alert("Some Vouchers are remaining to pass.\n Pass the Vouchers and Try again");
				else
				{
					var msg=confirm('Do You Want To Save?');
					if(msg)
					{
						//alert("Day Closed Successeful");
						insert();
					}
					else
						alert("You Have Cancled");
				}
				//alert(document.form.sta.value)
			}
		}
		xmlhttp.send(null);
	}
}
function insert()
{	
	var bracod=document.form.bracod.value;
	var perm=document.form.perm.value;
	var xmlhttp1=newobject();
	if(xmlhttp1)
	{ 
		xmlhttp1.open("GET","updatepasoffper.php?bracod="+bracod+"&perm="+perm,false);
		 xmlhttp1.onreadystatechange=function()
		{
			if (xmlhttp1.readyState==4  && xmlhttp1.status == 200)
			{
				//alert(xmlhttp1.responseText)
				if(xmlhttp1.responseText==1)
				{
					alert("Saved Successeful.");
					alert("You Need to Login again.");
					 window.open("adminlogin.php","_parent");
					
				}
			}
		}
		xmlhttp1.send(null);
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
				  <h3 class="panel-title"><font color="#feb588" size="5">Branch Name : </font>
				  <font color="white" size="5"><?php echo $_SESSION['branchname'];?>
					&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
					<b>SET / UNSET &nbsp; PASSING OFFICER PERMISSION</b></center></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" method="POST" id="form1"
 onsubmit="return message();">

 
<table  class="table" style="width:60%">
<tr>
<td style="width:30%"><fieldset style="width:100%">
<legend ><b>Set / Unset </b></legend>
<input type="radio" name="perm" value="1"  <?php if($_SESSION["allpasoffper"]==1){echo "checked=checked";}?>  />Set &nbsp; &nbsp;
<input type="radio" name="perm" value="0"  <?php if($_SESSION["allpasoffper"]==0){echo "checked=checked";}?> />Unset
</fieldset></td>

<td>
<?php
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
echo '<font color="red">*</font>Branch Code<br>';
echo '<input type="text" value="'.$_SESSION['branchcode'].'" readonly size="10" name="bracod">';
echo '</td><td>
<font color="red">*</font>Branch Name<br>';
echo '<input type="text" value="'.$_SESSION['branchname'].'" readonly size="15" name="branam">';
?>
</td>
<td>
</td>
<td>
</td>
</tr>


<tr>
<td colspan="5"><br>
<button class="btn btn-info btn-lg" style="font-size:20px;width:140px;height:45px" type="submit" name="submit" value="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="width:140px;height:45px;font-size:18px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="width:140px;height:45px;font-size:18px" >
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