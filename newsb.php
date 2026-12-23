<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	if((!empty($_POST["deptypeng"])) && ($_POST["sta"]==1))
	{
		$clodat="1986-01-01";
		$joi=1;
		$sql="insert into depositsbnew(typofsb,accnum,depdat,cusid,nomnam,relwitcus,pasfee,
		entfee,mis,bracod,clodat,joi)
		values('".$_POST['deptypeng']."','".$_POST['accnum']."','".$_POST['depdat']."',
		'".$_POST['cusid']."','".$_POST['nomnam']."','".$_POST['relwitcus']."',
		'".$_POST['pasfee']."','".$_POST['entfee']."','".$_POST['mis']."',
		'".$_SESSION["branchcode"]."','".$clodat."','".$joi."')";
		$result=mysqli_query($con,$sql);
		
		///////////Inserting Guardian details//////////////////////////////////////////////
		if($_POST["guanam"])
		{
			$sql1="insert into guardiandetail(deptyp,agenum,accnum,guaid,relwitcus)
			values('".$_POST['deptypeng']."',0,'".$_POST['accnum']."','".$_POST['guaid']."',
			'".$_POST['relwitgau']."')";
			$result1=mysqli_query($con,$sql1);
		}
		//////////////////////////////////////////////
		if($result)
		{
			echo"<script>alert('SB Created Successfully')</script>";
			//echo "<script> window.location.href='newsb.php';</script>";
			//echo "<script> document.getElementById('form1').reset();</script>";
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
<script src="bootstrap/js/jquery.js"></script>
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
	document.form1.depdat.focus();
	document.getElementById('gua').style.display="none";
	//document.getElementById('gua1').style.display="none";
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
 var xmlhttp=newobject();
 var accnum;
 var pasfee;
 var entfee;
 var mis;
function printdepnamkan(deptypeng)
{
	document.getElementById("deptypkan").innerHTML="&nbsp;";
							document.form1.pasfee.value="";
							document.form1.entfee.value="";
							document.form1.mis.value="";
							document.form1.accnum.value="";
							pasfee="";
							entfee="";
							mis="";
							accnum="";
			if(xmlhttp && deptypeng)
			{ 
				 xmlhttp.open("GET","deptypkanfetch.php?deptypeng="+deptypeng,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText.split("||");
							document.getElementById("deptypkan").innerHTML=data[0];
							document.form1.pasfee.value=data[1];
							document.form1.entfee.value=data[2];
							document.form1.mis.value=data[3];
							pasfee=data[1];
							entfee=data[2];
							mis=data[3];
							accnum=data[4];
							document.form1.accnum.value=data[4];
						} 
					}
				}
				xmlhttp.send(null);
		}
	
}
function empty()
{
	document.getElementById("datofbir").innerHTML="";
	document.getElementById("qua").innerHTML="";
	document.getElementById("pla").innerHTML="";
	document.getElementById("occ").innerHTML="";
	document.getElementById("cas").innerHTML="";
	document.getElementById("cat").innerHTML="";
	document.getElementById("mobnum").innerHTML="";
	document.getElementById("phonum").innerHTML="";
	document.getElementById("gen").innerHTML="";
	document.getElementById("aadcarnum").innerHTML="";
	document.getElementById("pancarnum").innerHTML="";
	document.getElementById("votcarnum").innerHTML="";
	document.getElementById("intnam").innerHTML="";
	document.getElementById("dirnam").innerHTML="";
}
function checkcusnum(id)
{
	if(isNaN(id))
	{
		alert("Alphabates Are Not Allowed");
		document.form1.cusid.value="";
		document.form1.cusnam.value="";
		document.form1.cusid.focus();
	}
}
function printcusnam(id)
{
	empty();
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
				 xmlhttp.open("GET","sballfetchnam.php?cusid="+id,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
						document.form1.cusnam.value=data[0];
						document.getElementById("datofbir").innerHTML=data[1];
						document.getElementById("qua").innerHTML=data[2];
						document.getElementById("pla").innerHTML=data[3];
						document.getElementById("occ").innerHTML=data[4];
						document.getElementById("cas").innerHTML=data[5];
						document.getElementById("cat").innerHTML=data[6];
						document.getElementById("mobnum").innerHTML=data[7];
						document.getElementById("phonum").innerHTML=data[8];
						if (data[9]=="1")
						document.getElementById("gen").innerHTML="Male";
						else if(data[9]=="2")
						document.getElementById("gen").innerHTML="Female";
						else
						document.getElementById("gen").innerHTML=0;
						document.getElementById("aadcarnum").innerHTML=data[10];
						document.getElementById("pancarnum").innerHTML=data[11];
						document.getElementById("votcarnum").innerHTML=data[12];
						document.getElementById("intnam").innerHTML=data[13];
						document.getElementById("dirnam").innerHTML=data[14];
						
						/////////////Calculating Age of Customer//////////////
						  var today = new Date();
							var birthDate = new Date(data[1]);
							var age = today.getUTCFullYear() - birthDate.getUTCFullYear();
							var m = today.getUTCMonth() - birthDate.getUTCMonth();
							if (m < 0 || (m === 0 && today.getUTCDate() < birthDate.getUTCDate())) {
								age--;
							}
							//alert(age)
							if(Number(age)<18)
							{
								document.getElementById('gua').style.display="block";
								//document.getElementById('gua1').style.display="block";
							}
							else
							{
								document.getElementById('gua').style.display="none";
								//document.getElementById('gua1').style.display="none";
							}
						//alert(age)
						//////////////////////////////////////////////////////
						//Displaying Images
						/* document.getElementById("pho").src=data[15];
						document.getElementById("sig").src=data[16]; */
					   }
					else
					{
						//alert("No Such ID Exist");
						document.form1.cusid.value="";
						document.form1.cusid.focus();
						empty(); //empty the fields
						document.getElementById("pho").src="";
						document.getElementById("sig").src="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printcusid(cusnam1)
{
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","sballfetchid.php?cusnam1="+cusnam1,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
						document.form1.cusid.value=data[0];
						document.getElementById("datofbir").innerHTML=data[1];
						document.getElementById("qua").innerHTML=data[2];
						document.getElementById("pla").innerHTML=data[3];
						document.getElementById("occ").innerHTML=data[4];
						document.getElementById("cas").innerHTML=data[5];
						document.getElementById("cat").innerHTML=data[6];
						document.getElementById("mobnum").innerHTML=data[7];
						document.getElementById("phonum").innerHTML=data[8];
						if (data[9]=="1")
						document.getElementById("gen").innerHTML="Male";
						else if(data[9]=="2")
						document.getElementById("gen").innerHTML="Female";
						else
						document.getElementById("gen").innerHTML=0;
						document.getElementById("aadcarnum").innerHTML=data[10];
						document.getElementById("pancarnum").innerHTML=data[11];
						document.getElementById("votcarnum").innerHTML=data[12];
						document.getElementById("intnam").innerHTML=data[13];
						document.getElementById("dirnam").innerHTML=data[14];
						/////////////Calculating Age of Customer//////////////
						  var today = new Date();
							var birthDate = new Date(data[1]);
							var age = today.getUTCFullYear() - birthDate.getUTCFullYear();
							var m = today.getUTCMonth() - birthDate.getUTCMonth();
							if (m < 0 || (m === 0 && today.getUTCDate() < birthDate.getUTCDate())) {
								age--;
							}
							if(Number(age)<18)
							{
								document.getElementById('gua').style.display="block";
								//document.getElementById('gua1').style.display="block";
							}
							else
							{
								document.getElementById('gua').style.display="none";
								//document.getElementById('gua1').style.display="none";
							}
						//alert(age)
						//////////////////////////////////////////////////////
						//Displaying Images
						/* document.getElementById("pho").src=data[15];
						document.getElementById("sig").src=data[16]; */
					   }
					else
					{
						//alert("No such data exist");
						document.form1.cusid.value="";
						empty(); //empty the fields
						document.getElementById("pho").src="";
						document.getElementById("sig").src="";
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
function checkaccnum(accnum1)
{
	if(isNaN(accnum1))
	{
		alert("Alphabates are not allowed");
		if(accnum)
		document.form1.accnum.value=accnum;
		else
		document.form1.accnum.value="";
		document.form1.accnum.focus();
	}
}
function verify(anum)
{
	var typofsb=document.form1.deptypeng.value;
	if(xmlhttp && typofsb && anum)
			{ 
				 xmlhttp.open("GET","sbaccnumverify.php?anum="+anum+"&sbtyp="+
				 typofsb,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{						
				       if(xmlhttp.responseText=="match")
					   {
							alert("Account Number Already Created");
							document.form1.accnum.value=accnum;
							document.form1.accnum.focus();
					   }
					}
				}
				xmlhttp.send(null);
			}
}
function number1(val)
{
	var deptypeng=document.form1.deptypeng.value;
	if(isNaN(val))
	{
		alert("Alpahbates are not allowed");
		if(pasfee && deptypeng)
		document.form1.pasfee.value=pasfee;
		else
		document.form1.pasfee.value="";
		document.form1.pasfee.focus();
	}
}
function number2(val)
{
	var deptypeng=document.form1.deptypeng.value;
	if(isNaN(val))
	{
		alert("Alpahbates are not allowed");
		if(entfee && deptypeng)
		document.form1.entfee.value=entfee;
		else
		document.form1.entfee.value="";
		document.form1.entfee.focus();
	}
}
function number3(val)
{
	var deptypeng=document.form1.deptypeng.value;
	if(isNaN(val))
	{
		alert("Alpahbates are not allowed");
		if(mis && deptypeng)
		document.form1.mis.value=mis;
		else
		document.form1.mis.value="";
		document.form1.mis.focus();
	}
}
function message()
{
		var msg=confirm('Do You Want To Save?');
		if(msg)
			document.form1.sta.value=1;
		else
		{
			alert("You Have Cancled");
			document.form1.sta.value=2;
		}
		//alert(document.form1.sta.value);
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
					<font color="white" size="5">NEW SB</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
<form name="form1" method="POST" action="<?php $_PHP_SELF;?>" id="form1"
enctype="multipart/form-data" onsubmit="return message();">
<table style="width:90%">
<tr>
<td><font color="red">*</font><font color="white">Deposit Date</font><br>
<input type="date" name="depdat" value="<?php echo $_SESSION["logdate"];?>" readonly style="width:220px"/>
</td>
<td >
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Type of Deposit</font><br>
<?php
$sql11="select deptypeng from mastersb order by deptypeng";
$result11=mysqli_query($con,$sql11);
$row=mysqli_num_rows($result11);
if($result11)
{
	echo'<select name="deptypeng" onfocusout="printdepnamkan(this.value)" required style="width:220px;height:30px">';
	echo'<option ></option>';
		while($res11=mysqli_fetch_array($result11))
		{
			echo'<option>'.$res11[0].'</option>';
		}
		echo'</select>';
}
?></td>
<td><font color="white">&nbsp; Deposit Kan Name</font><center><div style="width:220px;height:30px;background-color:#C0C0C0" id="deptypkan">
&nbsp; </div>
</td>

<td style="vertical-align:top" rowspan="7">
<fieldset style="width:220px;margin:15px">
<legend align="center" style="font-size:1.6em;font-weight:bold"><button type="button" class="btn btn-info  btn-lg" onclick="showphoto()" style="font-weight:bold;width:140">Show Images</button></legend>
 <center>Photo<br>
<img src="" id="pho" style="width:150px; height:80px; float:left;margin-left:20px">
									<br><br><br><br>
Signature<br>
<img src="" id="sig" style="width:150px; height:80px; float:left;margin-left:20px"></center>
</fieldset>
</td>
</tr>

<tr>
<td>
<font color="red">*</font><font color="white">Account No</font><br>
<input type="text" name="accnum" required onchange="verify(this.value)" autocomplete="off"
onkeyup="checkaccnum(this.value)" >
</td>
<td colspan="2"><font color="red">*</font><font color="white">Customer Id/Name</font><br>
<?php
include 'cusid.php';
?>
<?php
include 'cusnam.php';
?>
</td>
</tr>

<tr>
<td><font color="red">*</font><font color="white">Nominee Name</font><br>
<input type="text" name="nomnam" autocomplete="off" /></td>
<td><font color="red">*</font><font color="white">Relation With Cus</font><br>
<input type="text" name="relwitcus" required /></td>
<td></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr  bgcolor="gray">
<td  colspan=3>
<center><b><u><div id="gua1">Guardian Details For Minor Customer</div></u></b></center>
<!---<div id="gua"><font color="red">*</font>Gaurdian Name  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font color="red">*</font>Relation With Cus<br>
<input type="text" name="guanam" autocomplete="off"  size="15px"/>
&nbsp; &nbsp;
<input type="text" name="relwitgua"   size="15px"/></div>--->
<?php include 'guadesign.php';?>
</td>
</tr>

<tr bgcolor="gray"><td colspan=3>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Passbook Fees</font><br>
<input type="text" name="pasfee" required onkeyup="number1(this.value)"></td>
<td><font color="red">*</font><font color="white">Entrance Fees</font><br>
<input type="text" name="entfee" required onkeyup="number2(this.value)" ></td>
<td><font color="red">*</font><font color="white">Miscellaneous</font><br>
<input type="text" name="mis" required onkeyup="number3(this.value)" ></td>
</tr>

<tr>
<td colspan="3">
<fieldset style="width:380px;margin:5px">
<legend align="center" style="font-size:1em;font-weight:bold">Customer Detail</legend>
<table class="table" style="width:50%;background-color:#E0E0E0">

<tr>
<td>Date of Birth<br>
<div class="border" name="datofbir" id="datofbir" size="15px"> &nbsp; </div></td>
<td>Qualification<br>
<div class="border" name="qua" id="qua" size="15px"> &nbsp; </div></td>
<td>Place<br>
<div class="border" name="pla" id="pla" size="15px"> &nbsp; </div></td>
</tr>
  
<tr>
<td>Occupation<br>
<div class="border" name="occ" id="occ" size="15px"> &nbsp; </div></td>
<td>Cast<br>
<div class="border" name="cas" id="cas" size="15px"> &nbsp; </div></td>
<td>Category/Priority<br>
<div class="border" name="cat" id="cat" size="15px"> &nbsp; </div></td>
</tr>
  
<tr>
<td>Mobile.No
<div class="border" name="mobnum" id="mobnum" size="15px"> &nbsp; </div></td>
<td>Phone.No<br>
<div class="border" name="phonum" id="phonum" size="15px"> &nbsp; </div></td>
<td>Gender<br>
<div class="border" name="gen" id="gen" size="15px"> &nbsp; </div></td>
</tr>

<tr>
<td>AAdhar Card No<br>
<div class="border" name="aadcarnum" id="aadcarnum" size="15px"> &nbsp; </div></td>
<td>Pan Card No<br>
<div class="border" name="pancarnum" id="pancarnum" size="15px"> &nbsp; </div></td>
<td>Voter/Ration Card No<br>
<div class="border" name="votcarnum" id="votcarnum" size="15px" style="width:180px"> &nbsp; </div></td>
</tr>

<tr>
<td>Introducer Name<br>
<div class="border" name="intnam" id="intnam" size="15px"> &nbsp; </div></td>
<td>Director Name<br>
<div class="border" name="dirnam" id="dirnam" size="15px"> &nbsp; </div></td>
</tr> 
</table>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </tr>

</fieldset>
</td>
</tr>

<tr>
<td colspan="4"><br> &nbsp; &nbsp; &nbsp;
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit" id="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form1').reset();
document.getElementById('pho').src='';
document.getElementById('sig').src='';
document.getElementById('deptypkan').innerHTML='&nbsp;';
document.form1.depdat.focus();
empty();
"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a><br><br>
<!---<a href="#" class="previous"><button type="button" class="btn btn-info" value="prebut" 
 onclick="printcusnam(this.value)">&laquo; Previous</button></a>&nbsp; &nbsp; 
<a href="#" class="next"><button type="button" style="width:100px" class="btn btn-info" 
value="nexbut"  onclick="printcusnam(this.value)">Next &raquo;</button></a></center>--->
</td>
</tr>

</table>
</form></center>
</div>
</div>
</div>	
</body>
</html>