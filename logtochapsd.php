<?php
session_start();
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{   
	if(!empty($_POST["branam"]))
    {
	   $_SESSION["branchcode2"]=$_POST['bracod'];
	   $_SESSION["branchname2"]=$_POST['branam'];
	  
	    $x=0;
	  $sql="select lognam,pas from userlogin where bracod='".$_POST["bracod"]."'";
	  $result=mysqli_query($con,$sql);
	  if($result)
	  {
	  while($res=mysqli_fetch_array($result))
	  { 
		   if(($_POST['usenam']==$res[0]) && ($_POST['pas']==$res[1])) 
		   {
			   $_SESSION["username2"]=$_POST['usenam'];
			   //$_SESSION["logdate1"]=$_POST['logdat'];
			   
				echo"<script>alert('Login Successfully')</script>";
					echo "<script> window.location.href='changepassword.php';</script>";
				break;
			}
			 else
			   $x=1;
	  }
		  if($x==1)
	   {
			   echo"<script>alert('Username or Password is Wrong')</script>";
				echo "<script> window.location.href='logtochapsd.php';</script>";
		   }
	  }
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
	 document.form.bracod.focus();
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("adminlogin.php","_parent");
  };
   function printbranchnam(branchcode)
{
   document.form.branam.value="";
	   document.form.usenam.value=0;
	   
	   branch=branchcode;
	var xmlhttp=newobject();
			  if(xmlhttp)
			  { 
				 xmlhttp.open("GET","branamfetch.php?bcode="+branchcode,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						var select = document.getElementById("namelist");
						var data=xmlhttp.responseText.split("||");
					    if(data[0]=="incorrect")
						{
							document.form.bracod.value="";
							document.form.branam.value="";
							select.options.length=0;
							select.options[select.options.length] = new Option("");
							document.form.bracod.focus();
						} 
						else 
						{
							
							//alert(data);
							document.form.branam.value=data[0];
		//2nd PHP
 				var xmlhttp1=newobject();
			  if(xmlhttp1)
			  { 
				 xmlhttp1.open("GET","usernamefetch.php?bcode="+branchcode,true);
				 xmlhttp1.onreadystatechange=function()
				{
					if (xmlhttp1.readyState ==4 && xmlhttp1.status == 200) 
					{
						//alert(xmlhttp1.responseText)
							select.value=0;
							//document.getElementById("usenam").readOnly=false;
							document.getElementById("pas").readOnly=false;
					    if(xmlhttp1.responseText=="incorrect")
						{
							alert("No Users exist....Pleaze Click Login button to To create user");
							/* document.form.bracod.value="";
							document.form.branam.value="";
							document.form.bracod.focus(); */
							//window.location.href='createuser.php'
							//document.getElementById("usenam").readOnly=true;
							select.options.length=0;
							select.options[select.options.length] = new Option("");
							document.getElementById("pas").readOnly=true;
							document.form.create.focus();
							document.getElementById("namelist").required=false;
							document.getElementById("pas").required=false;
						} 
						else 
						{
							var data1=xmlhttp1.responseText.split("||");
							var options='';
							//alert(data1);
							for(var i=0;i<=(data1.length)-2;i++)
							{
								//SELECT BOX////////////////
								select.options[select.options.length] = new Option(data1[i],data1[i]);
								
								/* DATALIST/////////
								options+='<option value="'+data1[i]+'"/>';
							select.innerHTML=options; */
							}
							document.getElementById("namelist").required=true;
							document.getElementById("pas").required=true;
		
						}
						}	
					}
					xmlhttp1.send(null);
					} 
}
						}	
					}
					xmlhttp.send(null);
					}						
}

  </script>
  </head>
  <body oncontextmenu="return false">
  <div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>
<div class="main">
     <div class="header_resize">
        <h1><span>Bank Management</span><small>System</small></h1>
    </div>
  </div>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary" >
				  <div class="panel-heading">
					<h3 class="panel-title">&nbsp; &nbsp; &nbsp; &nbsp; 
					LOGIN TO CHANGE PASSWORD</center></h3>
				  </div>
				  <div class="panel-body" >  
  <form name="form" action="<?php $_PHP_SELF ?>" method="POST" id="form">
  <table style="width:40%;">
  <tr>
<td><b><font color="white">Branch Code</font></td>
<td>
<select name="bracod" onchange="printbranchnam(this.value)" autocomplete="off" style="height:30;width:80"
	required />
<option ></option>	
<?php
$sql1="select bracod,branameng from branchmaster order by bracod";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
<input type="text" name="branam"  placeholder="Branch Name"  autocomplete="off" readonly required  SIZE="20"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><b><font color="white">User Name</font></td>
<td>
<div class="input-group">
<label for="usenam" class="input-group-addon glyphicon glyphicon-user"></label>
<select name="usenam" id="namelist"  style="height:30;width:260"  />
	<option></option>
</select>
</div></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><b><font color="white">Password</font></td>
<td>
<div class="input-group">
<label for="uPassword" class="input-group-addon glyphicon glyphicon-lock"></label>
<input type="password" name="pas" id="pas" size="24"/></div>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td>
<button type="button" onclick="generateotp()"  class="btn btn-info btn-lg" 
style="width:150px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">
<span> Generate OTP</span></button></td>

<td>
<font color="white">OTP</font><br>
<div class="input-group">
<label for="otp" class="input-group-addon glyphicon glyphicon-otp"></label>
<input id="otp" type="text" name="otp" size="26" autocomplete="off" />
</div></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><center>
<button type="submit" class="btn btn-info btn-lg" style="font-size:15px;width:150px;height:45px" >
<span class="glyphicon glyphicon-log-in"> LOGIN</span></button>&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:15px;width:150px;height:45px" ><span class="glyphicon glyphicon-refresh">REFRESH</span></button>&nbsp; &nbsp;
<a href="adminlogin.php" class="btn btn-info btn-lg" style="font-size:20px;width:100px;height:45px" >
<span class="glyphicon glyphicon-remove"  onfocusout="document.form.usenam.focus()">EXIT</span></a>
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
   