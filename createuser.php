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
	if((!empty($_POST["namofuse"]))  && ($_POST["sta"]==1))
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
	   {
		 $usecre=0;
		 if($_SESSION["creuseper"]==1)
			$usecre=$_SESSION["creuseper"]; 
	   }		 
		else
			$usecre=$_POST["allusecre"];
		if(empty($_POST["allpasoffper"]))  //9
		 $pasoffper=0;
		else
		$pasoffper=$_POST["allpasoffper"];	

		if(empty($_POST["allcashentry"]))  //10
		 $allcashentry=0;
		else
		$allcashentry=$_POST["allcashentry"];	
	
	//uploding Photo
	if($_FILES['exampleInputFile11']['name'])
	{
		$image=$_FILES['exampleInputFile11']['name'];
		$iamge1=explode(".",strrev($image));
		$i=$_POST['bracod'].'_'.$_POST['lognam'];
		$arr=array($i,strrev($iamge1[0]));
		$imp=implode(".",$arr);
		$temp1=$_FILES['exampleInputFile11']['tmp_name'];
		$pathAndName="http://".$ip.":8887/user_photo/".$imp;
		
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
		 // move_uploaded_file($temp1,$pathAndName);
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
		$i=$_POST['bracod'].'_'.$_POST['lognam'];
		$arr1=array($i,strrev($iamge11[0]));
		$imp1=implode(".",$arr1);
		$temp11=$_FILES['exampleInputFile22']['tmp_name'];
		$pathAndName1="http://".$ip.":8887/user_sign/".$imp1;
		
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
	   $status=1;//means Preset Exist(Active)
///////Encrypting a PASSWORD///////////////////
$pas = $_POST['pas'];
	/* $encpat = array("a"=>"d","b"=>"z","c"=>"w","d"=>"e","e"=>"k","f"=>"b","g"=>"j","h"=>"n"
	,"i"=>"p","j"=>"a","k"=>"u","l"=>"c","m"=>"s","n"=>"q","o"=>"l","p"=>"g","q"=>"v","r"=>"t"
	,"s"=>"f","t"=>"i","u"=>"y","v"=>"h","w"=>"r","x"=>"m","y"=>"o","z"=>"x",
	"A"=>"D","B"=>"Z","C"=>"W","D"=>"E","E"=>"K","F"=>"B","G"=>"J","H"=>"N"
	,"I"=>"P","J"=>"A","K"=>"U","L"=>"C","M"=>"S","N"=>"Q","O"=>"L","P"=>"G","Q"=>"V","R"=>"T"
	,"S"=>"F","T"=>"I","U"=>"Y","V"=>"H","W"=>"R","X"=>"M","Y"=>"O","Z"=>"X",
	"0"=>"7","1"=>"4","2"=>"3","3"=>"8","4"=>"1","5"=>"9","6"=>"0","7"=>"5"
	,"8"=>"6","9"=>"2");
	$pas = $_POST['pas'];
	$len=strlen($pas);
	for($i=0; $i<$len; $i++)
	{ 
		$pas[$i]=$encpat[strval($pas[$i])]; 
	} */

	 $sql1="insert into userlogin(joidat,namofuse,lognam,pas,pashin,allvouedi,alledi,
	alldatloc,allbacdatent,allvoutra,allmasset,allacccre,useadd,mobnum,allusecre,
	bracod,allpasoffper,status,allcasent) 
	 values('".$_POST['joidat']."','".$_POST['namofuse']."','".$_POST['lognam']."',
	 '".$pas."','".$_POST['pashin']."','".$vouedi."','".$edi."',
	 '".$datloc."','".$bacdatent."','".$voutra."',
	 '".$masset."','".$acccre."','".$_POST['useadd']."',
	 '".$_POST['mobnum']."','".$usecre."','".$_POST['bracod']."',
	 '".$pasoffper."','".$status."','".$allcashentry."')"; 

			 $result1=mysqli_query($con,$sql1);
			 if($result1)
			 {
				 echo"<script>alert('User Created Successfully')</script>";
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
function match(cnfpas)
{
	if(cnfpas!==document.form.pas.value)
	{
		document.form.conpas.value="";
		alert("Password does not match");
		document.form.conpas.focus();
	}
}
function verifynameofuser(namofuse)
{
	var bcode=document.form.bracod.value;
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","nameofuserfetch.php?namofuse="+namofuse+"&bcode="+bcode,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Name of User Already Exist!");
							document.form.namofuse.value="";
							document.form.namofuse.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}	
}
function verifyloginname(usenam)
{
	var bcode=document.form.bracod.value;
	var xmlhttp=newobject();
	var ref=1;
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","loginnamefetch.php?lname="+usenam+"&bcode="+bcode+
				 "&ref="+ref,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Login Name Already Exist!");
							document.form.lognam.value="";
							document.form.lognam.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function message()
{
	var msg=confirm('Do You Want To Create New User?');
	if(msg)
		document.form.sta.value=1;
	else
	{
		alert("You Have Cancled");
		document.form.sta.value=2;
	}
}
  </script>
  <style>
.scrolldisplay3
{
	overflow:auto;
	width:250px;
	height:160px;
}
</style>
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
					<h3 class="panel-title" style="margin-left:350px">CREATE NEW USER</h3>
				  </div>
				  <div class="panel-body" >    
  <form name="form" action="<?php $_PHP_SELF;?>" method="POST" id="form"
  enctype="multipart/form-data"   onsubmit="return message();">
  <table style="margin-top:-2%">
  <tr>
<td style="vertical-align:top">
<input type="hidden" name="sta" />
<font color="white">Branch Code</font><br>
<input type="text" name="bracod"  required value="<?php echo $_SESSION["branchcode1"];?>" readonly />
</td>
<td style="vertical-align:top"><font color="white">Branch Name</font><br>
<input type="text" name="branam"   required value="<?php echo $_SESSION["branchname1"];?>" readonly /></td>
<td rowspan="5" colspan="2" style="vertical-align:top">
<fieldset style="width:200px;margin:10px;height:290px">
<legend align="center" style="font-size:1.2em;font-weight:bold">Uploads</legend>
&nbsp; &nbsp; <b>Photo</b><br>
<img src="" id="pho" style="width:80px; height:60px; float:left;margin-left:20px">
									<br>
<input type="file" id="exampleInputFile11" name="exampleInputFile11" style="margin-left:10px;width:210" class="btn btn-info"
			accept="images/*" onchange="readURL1(this);"   />
&nbsp; &nbsp; <b>Signature</b><br>
<img src="" id="sig" style="width:80px; height:60px; float:left;margin-left:20px">
									<br>
<input type="file" id="exampleInputFile22" name="exampleInputFile22" style="margin-left:10px;width:210"
			accept="images/*" onchange="readURL2(this);"  onfocusout="document.form.useadd.focus()" class="btn btn-info"/>
</fieldset>
</td>
<td>&nbsp; </td>
<td>&nbsp; </td>
<?php
$i=1;
$sql1="select lognam from userlogin where bracod='".$_SESSION["branchcode1"]."' order by lognam";
$result1=mysqli_query($con,$sql1);
echo '<td rowspan="5" style="vertical-align:top" >';
echo '<font style="color:white"><u>LIST OF USERS</u></font>';
echo '<div class="scrolldisplay3">';
while($res1=mysqli_fetch_array($result1))
{
	echo '<font style="color:white">';
	echo $i;
	echo '] &nbsp;';
	echo $res1[0];
	echo"<br>";
	$i++;
}
echo "</div>";
echo "</td>";
?>
</tr>

<tr>
<td><font color="red">*</font><font color="white">Name of User</font><br>
<input type="text" name="namofuse" autocomplete="off" onchange="verifynameofuser(this.value)" required /></td>
<td><font color="white">Joining Date</font><br>
<input type="date" name="joidat" id="joidat" readonly style="width:220px" onfocusout="document.form.exampleInputFile11.focus()" />
<script>
//----Displaying Today's Date--------
  // var dt=new Date().toLocaleString().split(',')[0];
  var dt=new Date().toISOString().split('T')[0];
   window.onload=function(e){
   document.getElementById("joidat").value=dt;
   document.form.namofuse.focus();
   var uselis=document.getElementById('uselis');
	uselis.style.display='none';
   window.history.forward(0);};
</script>
</td>
</tr>

<tr>
<td><font color="white">User Address</font><br>
<textarea rows="1" cols=22 name="useadd" required ></textarea></td>
<td><font color="white">User Mobile No</font><br>
<input type="text" name="mobnum" onkeyup="if(isNaN(this.value))
{
	alert('Alphabates Are Not Allowed');
	this.value='';
	this.focus();
}" required maxlength="10"></td>
</tr>

<tr>
<td><font color="red">*</font><font color="white">Login Name</font><br>
<input type="text" name="lognam" autocomplete="off" onchange="verifyloginname(this.value)" required></td>
<td><font color="red">*</font><font color="white">Password</font><br>
<input type="password" name="pas" autocomplete="off" required ></td>
</tr>

<tr>
<td><font color="red">*</font><font color="white">Confirm Password</font><br>
<input type="password" name="conpas"  autocomplete="off" onchange="match(this.value)" required ></td>
<td><font color="red">*</font><font color="white">Password Hint</font><br>
<input type="text" name="pashin" autocomplete="off" required ></td>
</tr>

<tr bgcolor="navy">
<td colspan="4">
</td>
</tr>

<tr>
<td colspan="3">
<fieldset style="width:640px;margin:20px">
<legend align="center" style="font-size:20px;font-weight:bold">Permission and Grants</legend>
<input type="checkbox" name="allvouedi" value="1"/><b> Allow Voucher Edit&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
<input type="checkbox" name="alledi" value="1" align="left"/><b> Allow Edit<br>
<input type="checkbox" name="alldatloc" value="1" align="left"/><b> Allow Date Lock  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  
<input type="checkbox" name="allbacdatent" value="1" align="left"/><b> Allow Back Date Entry<br>
<input type="checkbox" name="allpasoffper" value="1" align="left"/><b> Allow Passing officer Permission &nbsp; &nbsp; &nbsp; &nbsp;
<input type="checkbox" name="allvoutra" value="1" align="left"/><b> Allow Voucher Transaction<br>
<input type="checkbox" name="allacccre" value="1" align="left"/><b> Allow Account Creation&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<input type="checkbox" name="allmasset" value="1" align="left"/><b> Allow Master Settings<br>
<input type="checkbox" name="allusecre" value="1" align="left"/><b> Allow User Creation&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
<input type="checkbox" name="allcashentry" value="1" align="left"/><b> Allow Cashier 
</fieldset>
</td>
</tr>

<tr>
<td colspan="4"><center><button class="btn btn-info btn-lg" type="submit" name="save"  style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-save-file">SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button type="button" name="cancel" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" onclick="
document.getElementById('form').reset();
document.getElementById('pho').src='';
document.getElementById('sig').src='';
document.getElementById('joidat').value=dt;
"><span class="glyphicon glyphicon-refresh">REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="adminlogin.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-log-out">LOGOUT</span></a></td>
</tr><br>
</table>
 </form>
  </div>
</div>
</div>
   </body>
   </html>