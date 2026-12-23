<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	if((!empty($_POST['cusid'])) && ($_POST["sta"]==1))
	{
		if(empty($_POST["sha"]))  //1
			$_POST["sha"]=0;
		
	    if(empty($_POST["sb"]))  //2
			$_POST["sb"]=0;
		
		if(empty($_POST["rd"])) //3
		    $_POST["rd"]=0;
		
		if(empty($_POST["pig"])) //4
			$_POST["pig"]=0; 
		
		if(empty($_POST["fd"]))    //5
			$_POST["fd"]=0;
			
	    if(empty($_POST["td"]))   //6
		    $_POST["td"]=0;
		  
		$sql1="select * from customerblocklist where cusid='".$_POST['cusid']."' and 
		bracod='".$_SESSION['branchcode']."'";
		$result1=mysqli_query($con,$sql1);
		$row=mysqli_num_rows($result1);
		if($row>0)
		{
			$sql2="delete from customerblocklist where cusid='".$_POST['cusid']."' and 
			bracod='".$_SESSION['branchcode']."'";
			$result2=mysqli_query($con,$sql2);
		}
		$sql3="insert into customerblocklist(cusid,share,sb,rd,pigmy,fd,td,bracod) 
			values('".$_POST['cusid']."','".$_POST['sha']."','".$_POST['sb']."',
			'".$_POST['rd']."','".$_POST['pig']."','".$_POST['fd']."',
			'".$_POST['td']."','".$_SESSION['branchcode']."')"; 
		$result3=mysqli_query($con,$sql3);
		if($result3)
		{
			echo"<script>alert('Customer Blocked Successfully')</script>";
				//echo "<script> window.location.href='createuser.php';</script>";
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
<script src="name&idfetch.js"></script> <!--including printing cusnam and cusid------>
<script>
window.onload=function(e)
{
	window.history.forward(0);
    document.form.cusid.focus(); 
	document.getElementById("cusnam").size = "40";
	document.getElementById("cusid").style.width= "110";
	document.getElementById("cusnam").style.height = "35";
};
document.onkeydown=function(e)
{
	if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===27)  //Escape 
	 window.open("empty.php","blankpage");
};
var xmlhttp=newobject();
function printcusnam(cusid)
{
	printname(cusid);
}
function printcusid(cusnam)
{
	printid(cusnam);
}
function fetchinfo()
{
	var xmlhttp=newobject();
	var cusid=document.form.cusid.value;
	document.form.sha.checked=false;
	document.form.sb.checked=false;
	document.form.rd.checked=false;
	document.form.pig.checked=false;
	document.form.fd.checked=false;
	document.form.td.checked=false;
	if(xmlhttp && cusid)
	{ 
		xmlhttp.open("GET","cusbloinofetch.php?cusid="+cusid,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
			{
				if(xmlhttp.responseText)
				{
					var data=JSON.parse(xmlhttp.responseText);
						if(data[0]==1)
								document.form.sha.checked=true;
							if(data[1]==1)
								document.form.sb.checked=true;
							if(data[2]==1)
								document.form.rd.checked=true;
							if(data[3]==1)
								document.form.pig.checked=true;
							if(data[4]==1)
								document.form.fd.checked=true;
							if(data[5]==1)
								document.form.td.checked=true;
					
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
					<font color="white" size="5">CUSTOMER BLOCK</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" onsubmit="return message();">
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Customer Id/Name</font><br>
<font color="black">
<?php
include 'cusid.php';
?>
<?php
include 'cusnam.php';
?>
</font>
<br><br>

<fieldset style="width:50%;margin:20px">
<legend align="center" style="font-size:20px;font-weight:bold"><font color="red">*</font>
<input type="text" value="Heads For Transaction Block" readonly onfocus="fetchinfo()" size="21"/></legend>
<center><table style="width:150%;margin-left:7%">
<tr>
<td style="width:20%"><br><input type="checkbox" name="sha" value=1> Share</td>
<td style="width:20%"><br><input type="checkbox" name="sb" value=1> SB</td>
<td><br><input type="checkbox" name="rd" value=1> RD</td>
</tr>

<tr>
<td style="width:10%"><br><input type="checkbox" name="pig" value=1> Pigmy Deposit</td>
<td><br><input type="checkbox" name="fd" value=1> Fixed Deposit</td>
<td><br><input type="checkbox" name="td" value=1> Term Deposit</td>
</tr>

</table>
</center>
</fieldset>

<br><br>
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<button class="btn btn-info btn-lg" style="font-size:20px;width:110px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file">SAVE</span></button>&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh">REFRESH</span></button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:110px;height:45px" >
<span class="glyphicon glyphicon-remove">EXIT</span></a>

</center>
</form>
</div>
</div>
</div>	
</body>
</html>