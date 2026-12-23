<?php
session_start();
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else if(!empty($_POST["usenam"]))
{  
	$sql="select username,password from server_user";
	$result=mysqli_query($con,$sql);
	if($result)
	{
		$res=mysqli_fetch_array($result);
		if(($_POST['usenam']==$res[0]) && ($_POST['pas']==$res[1]))
		{
			////Before Inserting delete a record
			$sql2="delete from server_login where bracod='".$_POST['bracod']."'";
			$result2=mysqli_query($con,$sql2);
			if(!$result2)
			{
				$error=mysqli_error($con);
				echo "<script> alert(\"$error\");</script>";
			} 
			////Insert into it
			$sql1="insert into server_login(stadat,bracod) values('".$_POST['logdat']."','".$_POST['bracod']."')";
			$result1=mysqli_query($con,$sql1);
			if($result1)
				echo"<script>alert('Server Started Successfully')</script>";
			else
			{
				$error=mysqli_error($con);
				echo "<script> alert(\"$error\");</script>";
			}
		}
		else 
			echo"<script>alert('Username or Password is Wrong')</script>";
	}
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
<script src="bracodnam.js"></script>
  <script type="text/javascript">
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("index.php","_parent");
  };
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
					<h3 class="panel-title"><center>LOGIN TO START SERVER</center></h3>
				  </div>
				  <div class="panel-body" >
						
					<br>     
<center>
  <form name="form" action="<?php $_PHP_SELF ?>" method="POST" id="form"><center>
  <table class="table" style="width:30%">
  <tr>
  <td colspan="2"><font color="red">*</font>Date<br>
  <input type="date" name="logdat" id="logdat" style="width:163px" required onfocusout="printbranchandusername()"/>
  <script>
//----Displaying Today's Date--------
  // var dt=new Date().toLocaleString().split(',')[0];
  var dt=new Date().toISOString().split('T')[0];
   window.onload=function(e){
	document.getElementById("logdat").value=dt;
   window.history.forward(0);
   document.form.logdat.focus();
   };
function printbranchandusername()
{
	var xmlhttp=newobject();
	var branchcode=document.form.bracod.value;
	if(document.form.bracod.value==0)
		document.form.branam.value=0;
	else if(xmlhttp && branchcode)
	{ 
		xmlhttp.open("GET","branamfetch.php?bcode="+branchcode,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				var data=xmlhttp.responseText.split("||");
				if(data[0]=="incorrect")
				{
					document.form.bracod.value=0;
					document.form.branam.value="";
					document.form.bracod.focus();
				} 
				else 
					document.form.branam.value=data[0];
 				//checkpassoffdat(branchcode);
				/////////Passing Officer check//////////////////
				 var xmlhttp1=newobject();
							if(xmlhttp1)
							{ 
								 //xmlhttp.open("GET","checkpassoffdate.php?bracod="+branchcode,true);
								 xmlhttp1.open("GET","checkdayclose.php?bracod="+branchcode,true);
								 xmlhttp1.onreadystatechange=function()
								{
									if (xmlhttp1.readyState==4 && xmlhttp1.status == 200) 
									{
										//alert(xmlhttp1.responseText)
										var data=xmlhttp1.responseText.split("||");
										 if(data[0]==1)
										 {
											/*  var todaydate=new Date();
											var dat=todaydate.getUTCDate();
											todaydate.setUTCDate(dat-1); 
											document.getElementById("logdat").value=todaydate.toISOString().split('T')[0];*/
											var stadat=new Date(data[1]);
											var staday=stadat.getUTCDate();
											var stamon=stadat.getUTCMonth();
											var stayea=stadat.getUTCFullYear();
											var dat=staday+"/"+(stamon+1)+"/"+stayea;
											//alert("This Branch Has Closed the day on date: "+dat);
											alert("This Branch Has Remaining vouchers to pass on date: "+dat);
												document.getElementById("logdat").value=data[1];
												document.getElementById("logdat").readOnly=true;
												
											if(typeof(Storage)!=="undefined")
											{
												sessionStorage.setItem("datelockstatus",1);
												//alert(sessionStorage.getItem("datelo \ckstatus"));
											}
										 }
										else if(data[2]==0)  //No Day Close
										{
											// var todaydate=new Date().toISOString().split('T')[0];
											//document.getElementById("logdat").value=todaydate; 
											document.getElementById("logdat").readOnly=false;
											if(typeof(Storage)!=="undefined")
												sessionStorage.setItem("datelockstatus",1);
										}
										else if(new Date(document.form.logdat.value).toISOString().split('T')[0]<=
										new Date(data[2]).toISOString().split('T')[0])	
										{
											var stadat=new Date(data[2]);
											var staday=stadat.getUTCDate();
											var stamon=stadat.getUTCMonth();
											var stayea=stadat.getUTCFullYear();
											var dat=staday+"/"+(stamon+1)+"/"+stayea;
											stadat.setUTCDate(staday+1);
											alert("This Branch Has Closed the day on date: "+dat);
												document.getElementById("logdat").value=stadat.toISOString().split('T')[0];
												document.getElementById("logdat").readOnly=false;
										}
									}
								}
								xmlhttp1.send(null);
							}
				////////////////end/////////////////////////////
			}
		}
		xmlhttp.send(null);				
	}
			
}
</script>
  </td>
  </tr>
<td>
<?php
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
echo '<font color="red">*</font>Branch Code<br>
<select name="bracod"  id="bracod" onchange="printbranchandusername()" style="height:30;width:210"/>';
echo '<option value=0>---Choose Code-------</option>';
$status=1; //Exist Branch Select
$sql1="select bracod from branchmaster where sta='".$status."' order by bracod";
$sql2="select branameng from branchmaster where sta='".$status."' order by branameng";

$res1=mysqli_query($con,$sql1);
$res2=mysqli_query($con,$sql2);

if($res1)
{
	while($rec1=mysqli_fetch_array($res1))
	{
		echo '<option>'.$rec1[0].'</option>';	
	}
	echo '</select';
}

echo '</td>
<td>
<font color="red">*</font>Branch Name<br>
<select name="branam" id="branam" onchange="printbracod(this.value)" style="height:30;width:210"/>';
echo '<option value=0>-------Choose Name-------</option>'; 
if($res2)
{
	while($rec2=mysqli_fetch_array($res2))
	{
		echo '<option>'.$rec2[0].'</option>';	
	}
	echo '</select>';
}
?>
</td>
</tr>

<tr>
<td ><b>Username:
<div class="input-group">
<label for="usenam" class="input-group-addon glyphicon glyphicon-user"></label>
<input type="text" name="usenam" id="namelist" size="16" required />
</div></td>
<td ><b>Password:
<div class="input-group">
<label for="uPassword" class="input-group-addon glyphicon glyphicon-lock"></label>
<input type="password" name="pas" id="pas" size="16" required /></div>
</td>
</tr>

<tr>
<td colspan="2">
<button type="submit" class="btn btn-info btn-lg" style="font-size:15px;width:120px;height:55px" name="login">
<span class="glyphicon glyphicon-log-in"> START <br> &nbsp; SERVER</span></button>&nbsp; &nbsp; &nbsp; &nbsp; 
<button onclick="if(usenam.value && pas.value)window.location.href='editserverusername.php';" type="button" class="btn btn-info btn-lg" style="font-size:15px;width:200px;height:55px" >
<span class="glyphicon glyphicon-edit"> EDIT USERNAME <br> &nbsp; & PASSWORD</span></button></center>
&nbsp; 
<a href="datelock.php" class="btn btn-info btn-lg" style="font-size:15px;width:120px;height:55px" >
<span class="glyphicon glyphicon-remove"> STOP <br> &nbsp; SERVER</span></a><br><br>
<center>
<button type="button" class="btn btn-info btn-lg" style="font-size:15px;width:130px;height:40px" onclick="
document.getElementById('form').reset();
var todaydate=new Date().toISOString().split('T')[0];
									document.getElementById('logdat').value=todaydate; 
											document.getElementById('logdat').readOnly=false;
											 document.form.logdat.focus();
											
document.getElementById('logdat').value=dt;">
<span class="glyphicon glyphicon-refresh"> REFRESH</span></button>&nbsp; &nbsp;  
<a href="index.php" class="btn btn-info btn-lg" style="font-size:15px;width:100px;height:40px" >
<span class="glyphicon glyphicon-remove" >EXIT</span></a>
</center>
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
   