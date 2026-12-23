<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	if((!empty($_POST["selsha"]))  && ($_POST["sta"]==1))
	{
		//////////Checking Share No already Created or not//////////////////////////////
		$sql1="select shanum from newshare where bracod='".$_SESSION["branchcode"]."' and selsha='".$_POST['selsha']."'
		and shanum='".$_POST['shanum']."'";
		 $result1=mysqli_query($con,$sql1);
		 $row=mysqli_num_rows($result1);
		 if($row>0)
		 {
			 $sql2="select max(shanum) from newshare where selsha='".$_POST['selsha']."'
				and bracod='".$_SESSION['branchcode']."'";
				$result2=mysqli_query($con,$sql2);
				$rec2=mysqli_fetch_array($result2);
				$shanum=$rec2[0]+1;
				 echo "<script> alert('This Share No is already created so Share No Has Been Changed to $shanum')</script>";
			 $_POST['shanum']=$rec2[0]+1;
		 }
		///////////////////////////////////////////////////////////////////////////////////////////
		$clodat="1986-01-01";
		$sql="insert into newshare(selsha,shanum,shadat,cusid,nomnam,relwitcus,bracod,clodat)
		values('".$_POST['selsha']."','".$_POST['shanum']."','".$_POST['shadat']."','".$_POST['cusid']."',
		'".$_POST['nomnam']."','".$_POST['relwitcus']."','".$_SESSION["branchcode"]."',
		'".$clodat."')";
		$result=mysqli_query($con,$sql);
		if($result)
		{
			echo"<script>alert('Created Successfully')</script>";
			//echo "<script> window.location.href='newsha.php';</script>";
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
<script src="bootstrap/js/bootstrap.min.js"></script>	 
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript" src="js/bootstrap.js"></script>
<script type="text/javascript" src="js/cufon-yui.js"></script>
<script type="text/javascript" src="js/cuf_run.js"></script>
<script type="text/javascript" src="js/radius.js"></script>

<script>
window.onload=function(e){
	 window.history.forward(0); 
document.form1.shadat.focus();	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
var shaendnum;
var shanum1;
function printcusnam(cusid)
{
	printname(cusid);
}
function printcusid(cusnam)
{
	printid(cusnam);
}
function printshanamkan(sha)
{
	var xmlhttp=newobject();
	document.getElementById("shanamkan").innerHTML="&nbsp;";
	shaendnum="";
	shanum1="";
	document.form1.shanum.value="";
			if(xmlhttp && sha)
			{ 
				 xmlhttp.open("GET","sharenamkanfetch.php?shaname="+sha,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="incorrect")
						{
							alert("Share name does not exist");
						}
						else 
						{
							var data = xmlhttp.responseText.split("||");
							//document.form1.shanamkan.value=data[0];
							document.getElementById("shanamkan").innerHTML=data[0];
							shaendnum=data[1];
							shanum1=data[2];
							document.form1.shanum.value=data[2];
							
						}
					}	
				}
				xmlhttp.send(null);
			}
		document.form1.shanum.focus();
}
function checkshanum(shanum)
{
	if(isNaN(shanum))
	{
		alert("Alphabates are not allowed");
		if(shanum1)
		document.form1.shanum.value=shanum1;
		else
		document.form1.shanum.value="";	
		document.form1.shanum.focus();
	}
}
function verifyshanum(shanum)
{
	if(Number(shanum)>Number(shaendnum))
	{
		alert("Maximum Share Reached");
		if(shanum1)
		document.form1.shanum.value=shanum1;
		else
		document.form1.shanum.value="";
		var sel=document.getElementById("selsha");
		for(var i=0;i<sel.length;i++)
		{
			if(sel[i].Selected==true)
				sel[i].Selected=false;
		}
		//document.form1.selsha.focus();
	}
	else
	{
		var selsha=document.form1.selsha.value;
		if(xmlhttp && shanum && selsha)
			{ 
				 xmlhttp.open("GET","sharenoverify.php?shanum="+shanum+"&selsha="+
				 selsha,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText=="match")
					   {
							alert("Share Number Already Created");
							document.form1.shanum.value=shanum1;
							document.form1.shanum.focus();
					   }
					}
				}
				xmlhttp.send(null);
			}
	}	
}
function emptydetail()
{
	document.getElementById("dob").innerHTML="";
	document.getElementById("qua").innerHTML="";
	document.getElementById("pla").innerHTML="";
	document.getElementById("occ").innerHTML="";
	document.getElementById("cas").innerHTML=""
	document.getElementById("cat").innerHTML=""; 
	document.getElementById("mobnum").innerHTML="";
	document.getElementById("phonum").innerHTML="";
	document.getElementById("gen").innerHTML="";
	document.getElementById("pancarnum").innerHTML="";
	document.getElementById("aadcarnum").innerHTML="";
	document.getElementById("votcarnum").innerHTML="";
	document.getElementById("intnam").innerHTML="";
	document.getElementById("dirnam").innerHTML="";
	//Kannada fields					
	document.getElementById("dobkan").innerHTML="";
	document.getElementById("quakan").innerHTML="";
	document.getElementById("plakan").innerHTML="";
	document.getElementById("occkan").innerHTML="";
	document.getElementById("caskan").innerHTML=""
	document.getElementById("catkan").innerHTML=""; 
	document.getElementById("mobnumkan").innerHTML="";
	document.getElementById("phonumkan").innerHTML="";
	document.getElementById("genkan").innerHTML="";
	document.getElementById("pancarnumkan").innerHTML="";
	document.getElementById("aadcarnumkan").innerHTML="";
	document.getElementById("votcarnumkan").innerHTML="";
	document.getElementById("intnamkan").innerHTML="";
	document.getElementById("dirnamkan").innerHTML="";
}
var xmlhttp=newobject();
function printcusnam(id)
{
	emptydetail();
	document.form1.cusnam.value="";
	if(id=="prebut")
	{
		if(document.form1.cusid.value)
		{
		var id=document.form1.cusid.value;
		id=id-1;
		document.form1.cusid.value=id;
		}
	}
	else if(id=="nexbut")
	{
		if(document.form1.cusid.value)
		{
		var id=Number(document.form1.cusid.value);
		id=id+1;
		document.form1.cusid.value=id;
		}
	}
	
		if(xmlhttp && id)
			{ 
				 xmlhttp.open("GET","customernamefetch.php?cusid="+id,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4) 
					{
					    if(xmlhttp.responseText=="incorrect")
						{
				           //alert("Customer ID is Not Exist");
						   document.form1.cusid.value=0;
						   document.form1.cusnam.value=0;
						   document.form1.cusid.focus();
						   emptydetail();
							document.getElementById("pho").src="";
							document.getElementById("sig").src="";
						} 
						else 
						{
						var data = xmlhttp.responseText.split("||");
						//alert(data[0])
						document.form1.cusnam.value=data[0];
						document.getElementById("dob").innerHTML=data[1];
						document.getElementById("qua").innerHTML=data[2];
						document.getElementById("pla").innerHTML=data[3];
						document.getElementById("occ").innerHTML=data[4];
						document.getElementById("cas").innerHTML=data[5];
						document.getElementById("cat").innerHTML=data[6]; 
						document.getElementById("mobnum").innerHTML=data[7];
						document.getElementById("phonum").innerHTML=data[8];
						if (data[9]==1)
						{
							document.getElementById("gen").innerHTML="Male";
							document.getElementById("genkan").innerHTML="ಗಂಡು";
						}
						else if(data[9]==2)
						{
							document.getElementById("gen").innerHTML="Female";
							document.getElementById("genkan").innerHTML="ಹೆಣ್ಣು";
						}
						else
						{
							document.getElementById("gen").innerHTML=0;
							document.getElementById("genkan").innerHTML=0;
						}
						document.getElementById("pancarnum").innerHTML=data[11];
						document.getElementById("aadcarnum").innerHTML=data[10];
						document.getElementById("votcarnum").innerHTML=data[12];
						document.getElementById("intnam").innerHTML=data[13];
						document.getElementById("dirnam").innerHTML=data[14];
						
						document.getElementById("dobkan").innerHTML=data[1];
						document.getElementById("quakan").innerHTML=data[15];
						document.getElementById("plakan").innerHTML=data[16];
						document.getElementById("occkan").innerHTML=data[17];
						document.getElementById("caskan").innerHTML=data[18];
						document.getElementById("catkan").innerHTML=data[19]; 
						document.getElementById("mobnumkan").innerHTML=data[7];
						document.getElementById("phonumkan").innerHTML=data[8];
						document.getElementById("pancarnumkan").innerHTML=data[11];
						document.getElementById("aadcarnumkan").innerHTML=data[10];
						document.getElementById("votcarnumkan").innerHTML=data[12];
						document.getElementById("intnamkan").innerHTML=data[20];
						document.getElementById("dirnamkan").innerHTML=data[21];
						//Displaying Images
						/* document.getElementById("pho").src=data[22];
						document.getElementById("sig").src=data[23]; */
							}
						}	
					}
					xmlhttp.send(null);
					}
	
}
function printcusid(cus)
{
			if(xmlhttp && cus)
			{ 
				 xmlhttp.open("GET","cusidfetch.php?cusnum="+cus,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4) 
					{
						//alert(xmlhttp.responseText);
					    if(xmlhttp.responseText=="incorrect")
						{
							//alert("There Is No Such Name Present");
							document.form1.cusid.value=0;
						     emptydetail();
						document.getElementById("pho").src="";
						document.getElementById("sig").src="";
						} 
						else 
						{
						var data = xmlhttp.responseText.split("||");
						//alert(data);
						document.form1.cusid.value=data[0];
						document.getElementById("dob").innerHTML=data[1];
						document.getElementById("qua").innerHTML=data[2];
						document.getElementById("pla").innerHTML=data[3];
						document.getElementById("occ").innerHTML=data[4];
						document.getElementById("cas").innerHTML=data[5];
						document.getElementById("cat").innerHTML=data[6]; 
						document.getElementById("mobnum").innerHTML=data[7];
						document.getElementById("phonum").innerHTML=data[8];
						if (data[9]==1)
						{
							document.getElementById("gen").innerHTML="Male";
							document.getElementById("genkan").innerHTML="ಗಂಡು";
						}
						else if(data[9]==2)
						{
							document.getElementById("gen").innerHTML="Female";
							document.getElementById("genkan").innerHTML="ಹೆಣ್ಣು";
						}
						else
						{
							document.getElementById("gen").innerHTML=0;
							document.getElementById("genkan").innerHTML=0;
						}
						document.getElementById("pancarnum").innerHTML=data[11];
						document.getElementById("aadcarnum").innerHTML=data[10];
						document.getElementById("votcarnum").innerHTML=data[12];
						document.getElementById("intnam").innerHTML=data[13];
						document.getElementById("dirnam").innerHTML=data[14];
						
						document.getElementById("dobkan").innerHTML=data[1];
						document.getElementById("quakan").innerHTML=data[15];
						document.getElementById("plakan").innerHTML=data[16];
						document.getElementById("occkan").innerHTML=data[17];
						document.getElementById("caskan").innerHTML=data[18];
						document.getElementById("catkan").innerHTML=data[19]; 
						document.getElementById("mobnumkan").innerHTML=data[7];
						document.getElementById("phonumkan").innerHTML=data[8];
						document.getElementById("pancarnumkan").innerHTML=data[10];
						document.getElementById("aadcarnumkan").innerHTML=data[11];
						document.getElementById("votcarnumkan").innerHTML=data[12];
						document.getElementById("intnamkan").innerHTML=data[20];
						document.getElementById("dirnamkan").innerHTML=data[21];
						//Displaying Images
						
						/* document.getElementById("pho").src=data[22];
						document.getElementById("sig").src=data[23]; */
							}
						}	
					}
					xmlhttp.send(null);
			}
}
function showphoto()
{
	var cusid=document.form1.cusid.value;
	if(xmlhttp && cusid)
			{ 
				 xmlhttp.open("GET","showimages.php?cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						  //alert(xmlhttp.responseText)
						   var data=xmlhttp.responseText.split("||");
						document.getElementById("pho").src=data[0];
						document.getElementById("sig").src=data[1];
					   }
					}
				}
				xmlhttp.send(null);
			}
}
function checkcusid(cusid)
{
	if(isNaN(cusid))
	{
		alert("Alphabates Are Not Allowed");
		document.form1.cusid.value="";
		document.form1.cusnam.value="";
		document.form1.cusid.focus();
	}
}
function message()
{
	 var val=0;
	var list=document.getElementsByTagName("select");
	for(var i=0;i<list.length;i=i+2)
	{
		//alert(list[i].value)
		if(list[i].value==0)
		{
			alert("Some fields Are empty");
			var name1=list[i].name;
			document.getElementById(name1).focus(); 
			val=1;
			break;
		}
	}
	if(val==0)
	{ 
		var msg=confirm('Do You Want To Save?');
		if(msg)
			document.form1.sta.value=1;
		else
		{
			alert("You Have Cancled");
			document.form1.sta.value=2;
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
					<font color="white" size="5">NEW SHARE</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	
<form name="form1" method="POST" action="<?php $_PHP_SELF;?>" enctype="multipart/form-data"  
onsubmit="return message();" id="form">
<table  style="width:89%">
<tr>
<td ><font color="red">*</font><font color="white">Share Date</font><br>
<input type="date" name="shadat" value="<?php echo $_SESSION["logdate"];?>" style="width:220px" readonly ></td>
<td >
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Type of Share</font><br>
 <?php
 $sql1="select shanameng from mastershare order by shanameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="selsha" id="selsha" required onfocusout="printshanamkan(this.value)" 
	 style="width:250;height:30">';
	 echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
} 
?> </td>
<td ><font color="white">Kannada Name</font>
<div style="width:280px;height:30;background-color:#C0C0C0" id="shanamkan">
&nbsp; </div></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td>
<font color="red">*</font><font color="white">Share No</font><br>
<input type="text" name="shanum" onchange="verifyshanum(this.value)" autocomplete="off" 
onkeyup="checkshanum(this.value)" required   >
</td>
<td><font color="red">*</font><font color="white">Customer Id/Name</font><br>
<?php
include 'cusid.php';
?>
<?php
include 'cusnam.php';
?>
</td>
<td style="vertical-align:top" rowspan="3">
<fieldset style="width:300px;margin:3px">
<legend align="center" style="font-size:20px;font-weight:bold">
<button type="button" class="btn btn-info  btn-lg" onclick="showphoto()" style="font-weight:bold;height:40">Show Images</button>
</legend>
<table>
<tr>
<td>
<table>
<tr>
<td>
 &nbsp; &nbsp; Photo<br>
<img src="" id="pho" style="width:120px; height:80px;margin-left:10px ">
</td><td>&nbsp; &nbsp; Signature  <br>
<img src="" id="sig" style="width:120px; height:80px;margin-left:10px"></td>
</tr>
	</table>						
</td>
</tr></table>
</fieldset>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Nominee Name </font><br>
<input type="text" name="nomnam" autocomplete="off" required ></td>
<td><font color="red">*</font><font color="white">Relation With Customer</font><br>
<input type="text" name="relwitcus" autocomplete="off" required style="width:250px;"></td>
</tr>


<tr>
<td colspan="2">
<fieldset style="width:380px;margin:5px">
<legend align="center" style="font-size:15px;font-weight:bold">Customer Detail In English</legend>
<table id="ta1" class="table" style="width:50%;background-color:#E0E0E0" >

<tr>
<td>Date of Birth<br>
<div class="border" name="dob" id="dob" > &nbsp; </div></td>
<td>Qualification<br>
<div class="border" name="qua" id="qua" > &nbsp; </div></td>
</tr>
  
<tr>
<td>Place<br>
<div class="border" name="pla" id="pla" > &nbsp; </div></td>
<td>Occupation<br>
<div class="border" name="occ" id="occ" > &nbsp; </div></td>
</tr>

<tr>
<td>Cast<br>
<div class="border" name="cas" id="cas"> &nbsp; </div></td>
<td>Category/Priority<br>
<div class="border" name="cat" id="cat"> &nbsp; </div></td>
</tr>
  
<tr>
<td>Mobile.No
<div class="border" name="mobnum" id="mobnum" > &nbsp; </div></td>
<td>Phone.No<br>
<div class="border" name="phonum" id="phonum" > &nbsp; </div></td>
</tr>

<tr>
<td>Gender<br>
<div class="border" name="gen" id="gen"> &nbsp; </div></td>
<td>Adhar Card Number<br>
<div class="border" name="aadcarnum" id="aadcarnum" > &nbsp; </div></td>
</tr>

<tr>
<td>Pan Card Number<br>
<div class="border" name="pancarnum" id="pancarnum" > &nbsp; </div></td>
<td>ration Card Number<br>
<div class="border" name="votcarnum" id="votcarnum" > &nbsp; </div></td>
</tr>

<tr>
<td>Introdure Name<br>
<div class="border" name="intnam" id="intnam" > &nbsp; </div></td>
<td>Director Name<br>
<div class="border" name="dirnam" id="dirnam" > &nbsp; </div></td>
</tr>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             </tr>

</table>
</fieldset>
</td>


<td rowspan="5" style="vertical-align:top">
<fieldset style="width:400px;margin-left:-20%">
<legend align="center" style="font-size:15px;font-weight:bold">ಕನ್ನಡದಲ್ಲಿ  ಸದಸ್ಯರ  ಮಾಹಿತಿ</legend>
<table class="table" id="ta2" style="width:50%;background-color:#E0E0E0">

<tr>
<td>ಜನ್ಮ ದಿನಾಂಕ<br>
<div class="border" name="dobkan" id="dobkan" > &nbsp; </div></td>
<td>ವಿದ್ಯಾಹ೯ತೆ<br>
<div class="border" name="quakan" id="quakan" > &nbsp; </div></td>
</tr>
  
<tr>
<td>ಊರು<br>
<div class="border" name="plakan" id="plakan" > &nbsp; </div></td>
<td>ಕೆಲಸ<br>
<div class="border" name="occkan" id="occkan" > &nbsp; </div></td>
</tr>

<tr>
<td>ಜಾತಿ<br>
<div class="border" name="caskan" id="caskan" > &nbsp; </div></td>
<td>ಪಂಗಡ<br>
<div class="border" name="catkan" id="catkan"> &nbsp; </div></td>
</tr>
  
<tr>
<td>ಮೊಬೈಲ್ ನಂಬರ
<div class="border" name="mobnumkan" id="mobnumkan"> &nbsp; </div></td>
<td>ಫೋನ್ ನಂಬರ<br>
<div class="border" name="phonumkan" id="phonumkan"> &nbsp; </div></td>
</tr>

<tr>
<td>ಲಿಂಗ<br>
<div class="border" name="genkan" id="genkan" > &nbsp; </div></td>
<td>ಆಧಾರ  ಕಾರ್ಡ  ನಂಬರ<br>
<div class="border" name="aadcarnumkan" id="aadcarnumkan" > &nbsp; </div></td>
</tr>

<tr>
<td>ಪ್ಯಾನ್  ಕಾರ್ಡ  ನಂಬರ<br>
<div class="border" name="pancarnumkan" id="pancarnumkan" > &nbsp; </div></td>
<td>ರೆಶನ  ಕಾರ್ಡ  ನಂಬರ<br>
<div class="border" name="votcarnumkan" id="votcarnumkan"> &nbsp; </div></td>
</tr>

<tr>
<td>ಇನ್ಟ್ರೋಡರ  ಹೆಸರು<br>
<div class="border" name="intnamkan" id="intnamkan" > &nbsp; </div></td>
<td>ಡೈರೆಕ್ಟರ್  ಹೆಸರು<br>
<div class="border" name="dirnamkan" id="dirnamkan" > &nbsp; </div></td>
</tr> 
</table>
</fieldset>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><center><button class="btn btn-info btn-lg" id="save" style="font-size:20px;width:150px;height:45px" type="submit" >
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  &nbsp; 
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px"
 onclick="document.getElementById('form').reset();
document.getElementById('pho').src='';
document.getElementById('sig').src=''
document.getElementById('shanamkan').innerHTML='&nbsp;';
document.form1.shadat.focus();
emptydetail();
">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center>&nbsp; &nbsp;
<!-----<a href="#" class="previous"><button type="button" class="btn btn-info" value="prebut" 
 onclick="printcusnam(this.value)">&laquo; Previous</button></a>&nbsp; &nbsp; 
<a href="#" class="next"><button type="button" style="width:100px" class="btn btn-info" 
value="nexbut"  onclick="printcusnam(this.value)">Next &raquo;</button></a>--->
</tr> 

</table>
</form></center>

</div>
</div>
</div>	
</body>
</html>