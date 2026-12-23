<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
if((!empty($_POST["engnam1"])) && ($_POST["sta"]==1))
 {
	//Clearing report_heads table
	$sql1="delete from report_heads";
	$result1=mysqli_query($con,$sql1); 
	$g=0;
	for($t=1;$t<$_POST['len'];$t++)
	{
		if($_POST['ediengnam'.$t.'']=="")
			$_POST['ediengnam'.$t.'']=$_POST['engnam'.$t.''];
		if($_POST['edikannam'.$t.'']=="")
			$_POST['edikannam'.$t.'']=$_POST['kannam'.$t.''];
		
		$sql="insert into report_heads(idno,engnam,kannam) values('".$t."','".$_POST['ediengnam'.$t.'']."',
		'".$_POST['edikannam'.$t.'']."')";
		$result=mysqli_query($con,$sql);
		if($result)
			$g=1; 
	}
	if($g==1)
		echo"<script>alert('Edited Successfully')</script>";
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
<script>
 var xmlhttp=newobject();
window.onload=function(e){
	 window.history.forward(0);
  //document.form.datloc.focus();  	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function message()
{
	var len=Number(document.form.len.value);
	//var g=document.getElementById("lia"+1).value;
	//alert(document.getElementById("heanam2").value);
	var che=0;
	for(var j=1;j<len;j++)
	{
		var val1=document.getElementById("ediengnam"+j).value;
		var val11=document.getElementById("edikannam"+j).value;
		if((val1!="") || (val11!=""))
		{
			che=1;
			break;
		}
	}
	if(che==1)
	{
		var msg=confirm('Do You Want To Edit?');
		if(msg)
				document.form.sta.value=1;
			else
			{
				alert("You Have Cancled");
				document.form.sta.value=0;
			}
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
					<font color="white" size="5">REPORT HEAD TITLES</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" method="POST" id="form1"
 onsubmit="return message();">
<table  border="3" style="width:40%;margin-left:1%">
<tr bgcolor="#303030">
<td style="width:45%"><center><font color="white">English Name</td>
<td><center><font color="white">Edit English Name</td>

<td style="width:45%;border-left:3px solid #000;"><center><font color="white">Kannada Name</td>
<td><center><font color="white">Edit Kannada Name</td>
</tr>
<?php
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
$sql="select engnam,kannam from report_heads";
$res=mysqli_query($con,$sql);
$row=mysqli_num_rows($res);
if($row>0)
{
	$i=1;
	while($rec=mysqli_fetch_array($res))
	{
		echo '<tr><td><input style="border-radius: 0px;height:30px" type="text" name="engnam'.$i.'" id="engnam'.$i.'" size="20" value="'.$rec[0].'" readonly/></td>
		<td><input style="border-radius: 0px;height:30px" type="text" name="ediengnam'.$i.'" id="ediengnam'.$i.'" size="20" /></td>
		
		<td style="border-left:3px solid #000"><input style="border-radius: 0px;height:30px" type="text" name="kannam'.$i.'" id="kannam'.$i.'" size="20" value="'.$rec[1].'" readonly/></td>
		<td><input style="border-radius: 0px;height:30px;" type="text" name="edikannam'.$i.'" id="edikannam'.$i.'" size="20" /></td>
		</tr>';
		$i++;
	}
	echo '<input type="hidden" value="'.$i.'" name="len">';
}
?>
</table>

<input type="hidden" name="sta" />
<br>
<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>EDIT</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="width:150px;height:45px;font-size:18px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="width:150px;height:45px;font-size:18px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center>

</form>
</div>
</div>
</div>
</center>
</body>
</html>