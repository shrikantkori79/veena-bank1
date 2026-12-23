<?php
session_start();
//include 'session1.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	if((isset($_POST["save"]))  && ($_POST["sta"]==1))
	{
	 //$sql="select nameof";
	 if(empty($_POST["allvouedi"]))  //1
		 $vouedi=0;
		else
		$vouedi=$_POST["allvouedi"];	
	   if(empty($_POST["alledi"]))  //2
		 $edi=0; 
		else
			$edi=$_POST["alledi"];
		if(empty($_POST["alldatloc"])) //3
		 $datloc=0;
		else
		$datloc=$_POST["alldatloc"];	
	   if(empty($_POST["allbacdatent"])) //4
		 $bacdatent=0; 
		else
			$bacdatent=$_POST["allbacdatent"];
		if(empty($_POST["allvoutra"]))    //5
		 $voutra=0;
		else
		$voutra=$_POST["allvoutra"];	
	   if(empty($_POST["allmasset"]))   //6
		 $masset=0; 
		else
			$masset=$_POST["allmasset"];  
		if(empty($_POST["allacccre"]))  //7
		 $acccre=0;
		else
		$acccre=$_POST["allacccre"];	
	   if(empty($_POST["allusecre"]))  //8
		 $usecre=0; 
		else
			$usecre=$_POST["allusecre"];
		if(empty($_POST["allpasoffper"]))  //9
		 $pasoffper=0;
		else
		$pasoffper=$_POST["allpasoffper"];	
		if(empty($_POST["allcashentry"]))  //9
		 $allcashentry=0;
		else
		 $allcashentry=$_POST["allcashentry"]; 
	
	//uploding Photo
	if($_FILES['exampleInputFile11']['name'])
	{
		$image=$_FILES['exampleInputFile11']['name'];
		$iamge1=explode(".",strrev($image));
		$i=$_POST['bracod'].'_'.$_POST['userlist'];
		$arr=array($i,strrev($iamge1[0]));
		$imp=implode(".",$arr);
		$temp1=$_FILES['exampleInputFile11']['tmp_name'];
		//$pathAndName="http://'.$ip.':8887/user_photo/".$imp;
		
	  if(!empty($_FILES)&&file_exists($temp1)&&is_uploaded_file($temp1))
	  {
		   $ch=curl_init();
				$fp=fopen($temp1,'r');
				curl_setopt($ch,CURLOPT_URL,"http://".$ip.":8887/user_photo/".$imp);
				curl_setopt($ch,CURLOPT_UPLOAD,1);
				curl_setopt($ch,CURLOPT_INFILE,$fp);
				curl_setopt($ch,CURLOPT_INFILESIZE,filesize($temp1));
				curl_exec ($ch);
				$error_no=curl_errno($ch);
				curl_close ($ch);
		  //move_uploaded_file($temp1,$pathAndName);
		  //echo "<script> alert('Uploaded Successfully');</script>";
	  }
	  else
	  {
		  $pathAndName="";
	  }
	}
	  //uploding Sign
	  if($_FILES['exampleInputFile22']['name'])
	  {
		$image1=$_FILES['exampleInputFile22']['name'];
		$iamge11=explode(".",strrev($image1));
		$i=$_POST['bracod'].'_'.$_POST['userlist'];
		$arr1=array($i,strrev($iamge11[0]));
		$imp1=implode(".",$arr1);
		$temp11=$_FILES['exampleInputFile22']['tmp_name'];
		//$pathAndName1="http://'.$ip.':8887/user_sign/".$imp1;
		
		  if(!empty($_FILES)&&file_exists($temp11)&&is_uploaded_file($temp11))
		  {
			  $ch=curl_init();
				$fp=fopen($temp11,'r');
				curl_setopt($ch,CURLOPT_URL,"http://".$ip.":8887/user_sign/".$imp1);
				curl_setopt($ch,CURLOPT_UPLOAD,1);
				curl_setopt($ch,CURLOPT_INFILE,$fp);
				curl_setopt($ch,CURLOPT_INFILESIZE,filesize($temp11));
				curl_exec ($ch);
				$error_no=curl_errno($ch);
				curl_close ($ch);
			  //move_uploaded_file($temp11,$pathAndName1);
			  //echo "<script> alert('Uploaded Successfully');</script>";
		  }
		  else
		  {
			  $pathAndName1="";
		  }
	  }
	   
		$sql1="update userlogin set joidat='".$_POST['joidat']."',allvouedi='".$vouedi."',alledi='".$edi."',alldatloc='".$datloc."',
		allbacdatent='".$bacdatent."',allvoutra='".$voutra."',allmasset='".$masset."',allacccre='".$acccre."',
		useadd='".$_POST['useadd']."',mobnum='".$_POST['mobnum']."',allusecre='".$usecre."',allpasoffper='".$pasoffper."',
		allcasent='".$allcashentry."'
		where lognam='".$_POST["userlist"]."' and bracod='".$_POST['bracod']."'";

			 $result1=mysqli_query($con,$sql1);
			 if($result1)
			 {
				 echo"<script>alert('User Edited Successfully')</script>";
				echo "<script> window.location.href='edituser.php';</script>";
			 }
			 else
			 {
				 $error=mysqli_error($con);
	             echo "<script> alert(\"$error\");</script>";
			 } 
	}
	else if((isset($_POST["deactivate"]))  && ($_POST["sta"]==1))
	{
		$status=2;//means not present(Deactive)
		$sql1="update userlogin set status='".$status."'
		where lognam='".$_POST["userlist"]."' and bracod='".$_POST['bracod']."'";
			 $result1=mysqli_query($con,$sql1);
			 if($result1)
			 {
				 echo"<script>alert('User Deactivated Successfully')</script>";
				echo "<script> window.location.href='edituser.php';</script>";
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
<script src="bootstrap/js/jquery.js"></script>
<script type="text/javascript">
document.onkeydown=function(e)
{
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("adminlogin.php","_parent");
};
function readURL1(input)
{
	 if(input.files && input.files[0])
	 {
		var reader= new FileReader();
		 reader.onload=function(e)
		 {
		   $('#pho').attr('src',e.target.result);
		 };
		 reader.readAsDataURL(input.files[0]);
	}
}
function readURL2(input)
{
	if(input.files && input.files[0])
	{
		var reader= new FileReader();
		 reader.onload=function(e)
		 {
		   $('#sig').attr('src',e.target.result);
		 };
		 reader.readAsDataURL(input.files[0]);
		 
	}
}
function permuncheck()
{
	document.form.allvouedi.checked=false;
	document.form.alledi.checked=false;
	document.form.alldatloc.checked=false;
	document.form.allbacdatent.checked=false;
	document.form.allvoutra.checked=false;
	document.form.allmasset.checked=false;
	document.form.allacccre.checked=false;
	document.form.allusecre.checked=false;
	document.form.allpasoffper.checked=false; 
	document.form.joidat.value=dt;
							document.form.useadd.value="";
							document.form.mobnum.value="";
							//document.form.curpas.value="";
							//Displaying Images
						document.getElementById("pho").src="";
						document.getElementById("sig").src="";
}
function printper(usenam)
{
	var bcode=document.form.bracod.value;
	var xmlhttp=newobject();
			var ref=2;
				permuncheck();
			if(xmlhttp && usenam)
			{
				 xmlhttp.open("GET","loginnamefetch.php?lname="+usenam+"&bcode="+bcode+
				 "&ref="+ref,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText.split("||");
							if(data[0]==1)
								document.form.allvouedi.checked=true;
							if(data[1]==1)
								document.form.alledi.checked=true;
							if(data[2]==1)
								document.form.alldatloc.checked=true;
							if(data[3]==1)
								document.form.allbacdatent.checked=true;
							if(data[4]==1)
								document.form.allvoutra.checked=true;
							if(data[5]==1)
								document.form.allmasset.checked=true;
							if(data[6]==1)
								document.form.allacccre.checked=true;
							if(data[7]==1)
								document.form.allusecre.checked=true;
							if(data[8]==1)
								document.form.allpasoffper.checked=true;
							if(data[15]==1)
								document.form.allcashentry.checked=true;
							document.form.joidat.value=data[9];
							document.form.useadd.value=data[10];
							document.form.mobnum.value=data[11];
							//document.form.curpas.value=data[14];
							
							//Displaying Images
						document.getElementById("pho").src=data[12];
						document.getElementById("sig").src=data[13];
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function activateuser()
{
	var usenam=document.form.deuserlist.value;
	var bcode=document.form.bracod.value;
	var xmlhttp=newobject();
			var ref=3;
			
			if(xmlhttp && usenam)
			{
				var msg=confirm("Do You Want to Activate User");
				if(msg)
				{
					 xmlhttp.open("GET","loginnamefetch.php?lname="+usenam+"&bcode="+bcode+
					 "&ref="+ref,true);
					 xmlhttp.onreadystatechange=function()
					{
						if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
						{
							if(xmlhttp.responseText==1)
							{
								alert("User Activated Successfully");
							}
						}	
					}
					xmlhttp.send(null);
				}
				else
				alert("You Have Cancled");
			/* document.getElementById('form').reset();
			document.getElementById('pho').src='';
			document.getElementById('sig').src='';
			document.getElementById('joidat').value=dt;
			document.form.userlist.focus(); */
			window.location.href='edituser.php';
			}		
}
var clicked;
function message()
{
	if(clicked=="save")
		var msg=confirm('Do You Want To Save?');
	else if(clicked=="deactivate")
		var msg=confirm('Do You Want To Deativate a User?');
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
        <h1>&nbsp; &nbsp; &nbsp; <span>Bank Management</span><small>System</small></h1>
   
      <div class="clr"></div>     
  </div>
  </div>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary" >
				  <div class="panel-heading">
					<h3 class="panel-title">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
					&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; EDIT OLD USER</center></h3>
				  </div>
				  <div class="panel-body" >    
  <form name="form" action="<?php $_PHP_SELF;?>" method="POST" id="form"
  enctype="multipart/form-data"   onsubmit="return message();">
  <table style="margin-top:-3%;">
  <tr>
<td>
<input type="hidden" name="sta" />
<font color="white">Branch Code</font><br>
<input type="text" name="bracod"  required value="<?php echo $_SESSION["branchcode1"];?>" readonly  />
</td>
<td><font color="white">Branch Name</font><br>
<input type="text" name="branam"   required value="<?php echo $_SESSION["branchname1"];?>" readonly readonly /></td>
<td rowspan="3"  style="vertical-align:top">
<fieldset style="width:350px;margin:10px;">
<legend align="center" style="font-size:1.2em;font-weight:bold">Uploads</legend>
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <b>Photo</b> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  
<b>Signature</b><br>
<img src="" id="pho" style="width:120px; height:80px; float:left;margin-left:10px">
<img src="" id="sig" style="width:120px; height:80px; float:left;margin-left:50px">
									<br><br><br><br>
									<table>
									<tr >
									<td >
 <input type="file" id="exampleInputFile11" name="exampleInputFile11" style="margin-left:10px;width:110" class="btn btn-info"
			accept="images/*" onchange="readURL1(this);" /></td><td></td>
			<td>
<input type="file" id="exampleInputFile22" name="exampleInputFile22" style="margin-left:10px;width:110"
			accept="images/*" onchange="readURL2(this);"  onfocusout="document.form.useadd.focus()" class="btn btn-info"/>
			</td></tr></table>
</fieldset>
</td>
</tr>

<tr>
<td><font color="red">*</font><font color="white">User List</font><br>
<select name="userlist" id="userlist" style="width:220;height:30" onfocusout="printper(this.value)" required>
<option></option>
<?php 
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$status=1;//Present	
$sql1="select lognam from userlogin where bracod='".$_SESSION['branchcode1']."' and status='".$status."' order by lognam";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{	
	if($row1>0)
	{	
		while($array1 = mysqli_fetch_array($result1))
		{
			echo '<option>'.$array1[0].'</option>';
		}
	}
}
?>
</select></td>
<td><font color="white">Joining Date</font><br>
<input type="date" name="joidat" id="joidat"  onfocusout="document.form.exampleInputFile11.focus()" 
style="width:220px;height:30" required />
<script>
//----Displaying Today's Date--------
  // var dt=new Date().toLocaleString().split(',')[0];
  var dt=new Date().toISOString().split('T')[0];
   window.onload=function(e){
   document.getElementById("joidat").value=dt;
   document.form.userlist.focus();
   window.history.forward(0);};
</script>
</td>
</tr>

<tr>
<td><font color="white">User Address</font><br>
<textarea rows="1" cols="22" name="useadd" required ></textarea></td>
<td><font color="white">User Mobile No</font><br>
<input type="text" name="mobnum" required onkeyup="if(isNaN(this.value))
{
	alert('Alphabates Are Not Allowed');
	this.value='';
	this.focus();
}" required maxlength="10"></td>
</tr>

<!---<tr>
<td>Current Password<br>
<input type="text" name="curpas"  size="10" readonly></td>
<td>New Password<br>
<input type="password" name="newpas"  size="10" autocomplete="off"></td>
</tr>--->

<tr>
<td colspan="3">
<fieldset style="width:630px;margin:20px">
<legend align="center" style="font-size:20px;font-weight:bold">Permission and Grants</legend>
<input type="checkbox" name="allvouedi" value="1" align="left"/><b> Allow Voucher Edit&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
<input type="checkbox" name="alledi" value="1" align="left"/><b> Allow Edit<br>
<input type="checkbox" name="alldatloc" value="1" align="left"/><b> Allow Date Lock  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
<input type="checkbox" name="allbacdatent" value="1" align="left"/><b> Allow Back Date Entry<br>
<input type="checkbox" name="allpasoffper" value="1" align="left"/><b> Allow Passing officer Permission &nbsp; &nbsp; &nbsp; &nbsp;
<input type="checkbox" name="allvoutra" value="1" align="left"/><b> Allow Voucher Transaction<br>
<input type="checkbox" name="allacccre" value="1" align="left"/><b> Allow Account Creation&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<input type="checkbox" name="allmasset" value="1" align="left"/><b> Allow Master Settings<br>
<input type="checkbox" name="allusecre" value="1" align="left"/><b> Allow User Creation &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
<input type="checkbox" name="allcashentry" value="1" align="left"/><b> Allow Cashier 
</fieldset>
</td>
</tr>

<tr>
<td colspan="3"><button class="btn btn-info btn-lg" type="submit"   name="save" id="save" value="save" onclick="clicked='save'"  style="font-size:20px;width:110px;height:45px">
<span class="glyphicon glyphicon-save-file">SAVE</span></button>&nbsp; &nbsp; 
<button type="button" name="cancel" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" onclick="
document.getElementById('form').reset();
document.getElementById('pho').src='';
document.getElementById('sig').src='';
document.getElementById('joidat').value=dt;
document.form.userlist.focus();
 document.getElementById('save').style.visibility='visible';
 document.getElementById('userlist').style.visibility='visible';
"><span class="glyphicon glyphicon-refresh">REFRESH</span></button>&nbsp; &nbsp; 
<a href="adminlogin.php" class="btn btn-info btn-lg" style="font-size:20px;width:110px;height:45px">
<span class="glyphicon glyphicon-remove">EXIT</span></a>&nbsp; &nbsp; 
<button class="btn btn-info btn-lg" type="submit"   name="deactivate"   value="deactivate" onclick="clicked='deactivate'" style="font-size:20px;width:250px;height:45px">
<span class="glyphicon glyphicon-remove">DEACTIVATE USER</span></button>

<div id="closeduserlist">
</div>
</td>
</tr>

<tr>
<td>&nbsp; &nbsp; </td>
</tr>

<tr>
<td colspan="3" bgcolor="#E0E0E0">
 &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font color="red">*</font>Deactivate User List<br>
 &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  <select name="deuserlist" id="deuserlist" style="width:150;height:30" onfocusout="
 if(this.value)
 {
	 document.getElementById('save').style.visibility='hidden';
	 document.getElementById('userlist').style.visibility='hidden';
 }
 else
 {
	 document.getElementById('save').style.visibility='visible';
	 document.getElementById('userlist').style.visibility='visible';
 }
 printper(this.value);" >
<option></option>
<?php 
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$status=2;//Not Present	
$sql1="select lognam from userlogin where bracod='".$_SESSION['branchcode1']."' and status='".$status."' order by lognam";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{	
	if($row1>0)
	{	
		while($array1 = mysqli_fetch_array($result1))
		{
			echo '<option>'.$array1[0].'</option>';
		}
	}
}
?>
</select> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
<button class="btn btn-info btn-lg" type="button"   onclick="activateuser()" style="font-size:20px;width:250px;height:45px">
<span class="glyphicon glyphicon-user"> ACTIVATE USER</span></button>
<br><br></td></tr>

<br>
</table>
 </form>
  </div>
</div>
</div>
   </body>
   </html>