<?php
session_start();
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	if((isset($_POST["save"]))  && ($_POST["sta"]==1))
	{
	
	//uploding Photo
	if($_FILES['exampleInputFile11']['name'])
	{
		$image=$_FILES['exampleInputFile11']['name'];
		$iamge1=explode(".",strrev($image));
		$i=$_POST['bracod'].'_'.$_POST['namofuse'];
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
		$i=$_POST['bracod'].'_'.$_POST['namofuse'];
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
	   
		$sql1="update userlogin set joidat='".$_POST['joidat']."',useadd='".$_POST['useadd']."',mobnum='".$_POST['mobnum']."'
		,pas='".$_POST['newpas']."' where lognam='".$_POST["namofuse"]."' and bracod='".$_POST['bracod']."'";

			 $result1=mysqli_query($con,$sql1);
			 if($result1)
			 {
				 echo"<script>alert('User Edited Successfully')</script>";
				echo "<script> window.location.href='changepassword.php';</script>";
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
        <h1><span>Bank Management</span><small>System</small></h1>    
  </div>
  </div>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary" >
				  <div class="panel-heading">
					<h3 class="panel-title">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
					&nbsp; &nbsp;  EDIT USER DETAILS</center></h3>
				  </div>
				  <div class="panel-body" >    
  <form name="form" action="<?php $_PHP_SELF;?>" method="POST" id="form"
  enctype="multipart/form-data"   onsubmit="return message();">
  <table style="width:10%;" >
  <tr>
<td>
<input type="hidden" name="sta" />
<font color="white">Branch Code</font><br>
<input type="text" name="bracod"  required value="<?php echo $_SESSION["branchcode2"];?>" readonly size="20" />
</td>
<td><font color="white">Branch Name</font><br><input type="text" name="branam"   required value="<?php echo $_SESSION["branchname2"];?>" readonly readonly size="20"/></td>
<td rowspan="7"  style="vertical-align:top">
<fieldset style="width:350px;margin:10px;">
<legend align="center" style="font-size:1.2em;font-weight:bold">Uploads</legend>
&nbsp; &nbsp;  <b>Photo</b> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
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

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Name of User</font><br>
<input type="text" name="namofuse" value="<?php echo $_SESSION['username2'];
$sql="select `joidat`,`namofuse`,`lognam`,`pas`,`pashin`,`allvouedi`,`alledi`,`alldatloc`,`allbacdatent`,`allvoutra`,
 `allmasset`,`allacccre`,`useadd`,`mobnum`,`allusecre`,`bracod`,`allpasoffper`,`status`,`idno` from userlogin WHERE
 lognam='".$_SESSION['username2']."' and bracod='".$_SESSION["branchcode2"]."'";
 $result=mysqli_query($con,$sql);
 $res=mysqli_fetch_array($result);
 $addr=$res[12];
 $mobnum=$res[13];
 $psd=$res[3];
?>" readonly size="20"/></td>
<td><font color="red">*</font><font color="white">Joining Date</font><br>
<input type="date" name="joidat" id="joidat"  onfocusout="document.form.exampleInputFile11.focus()" 
style="width:220;height:30" required />
<script>
//----Displaying Today's Date--------
  // var dt=new Date().toLocaleString().split(',')[0];
  var dt=new Date().toISOString().split('T')[0];
   window.onload=function(e){
   document.getElementById("joidat").value=dt;
    document.getElementById("add").value = '<?php echo $addr;?>';
	document.form.joidat.focus();
   window.history.forward(0);};
 
</script>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="white">User Address</font><br>
<textarea id="add" rows="1" cols="22" name="useadd"></textarea>
</td>
<td><font color="red">*</font><font color="white">User Mobile No</font><br>
<input type="text" name="mobnum" required size="20" value="<?php echo $mobnum;?>" onkeyup="if(isNaN(this.value))
{
	alert('Alphabates Are Not Allowed');
	this.value='';
	this.focus();
}" required maxlength="10"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="white">Current Password</font><br>
<input type="text" name="curpas"  size="20" value="<?php echo $psd?>" readonly></td>
<td><font color="red">*</font><font color="white">New Password</font><br>
<input type="password" name="newpas"  size="20" autocomplete="off" required></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><center><button class="btn btn-info btn-lg" type="submit"   name="save" id="save" value="save" onclick="clicked='save'"  style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-save-file">SAVE</span></button>&nbsp; &nbsp; 
<button type="button" name="cancel" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" onclick="
document.getElementById('form').reset();
document.getElementById('pho').src='';
document.getElementById('sig').src='';
document.getElementById('joidat').value=dt;
document.form.joidat.focus();
"><span class="glyphicon glyphicon-refresh">REFRESH</span></button>&nbsp; &nbsp; 
<a href="adminlogin.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-remove">EXIT</span></a>
</td>
</tr>
</table>
</form>
 </div>
</div>
</div>
   </body>
   </html>