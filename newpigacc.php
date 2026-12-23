<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$clodat="1986-01-01";
$cloamo=0;
/* $gurnam=0;
$relwitgur=0; */

$typofoff=0;
$comper=0;
$witusenam=0;
$comamo=0;
$nar=0;
$misc=0;
$traby=0;
$vounum=0;
$intamo=0;
$chenum=0;
$trato=0;
$traaccnum=0;

if((!empty($_POST["typofpigdep"])) && ($_POST["sta"]==1))
   {
	   if(empty($_POST["typofoff"]))
		   $typofoff=0;
	   else
		  $typofoff=$_POST["typofoff"]; 
	  if(empty($_POST["extint"]))
		   $extint=0;
	   else
		  $extint=$_POST["extint"]; 
	  
		if(empty($_POST["guanam"]))
		   $_POST["guanam"]=0; 
	  if(empty($_POST["relwitgua"]))
		   $_POST['relwitgua']=0;
	  
	  //////////Checking Account No already Created or not//////////////////////////////
	   $sql1="select accnum from depositpigmynew where bracod='".$_SESSION["branchcode"]."' and typofpig='".$_POST['typofpigdep']."'
		and accnum='".$_POST['accnum']."' and agenum='".$_POST['agenum']."'";
		 $result1=mysqli_query($con,$sql1);
		 $row=mysqli_num_rows($result1);
		 if($row>0)
		 {
			 $sql2="select max(accnum) from depositpigmynew where typofpig='".$_POST['typofpigdep']."' and agenum='".$_POST['agenum']."'
				and bracod='".$_SESSION['branchcode']."'";
				$result2=mysqli_query($con,$sql2);
				$rec2=mysqli_fetch_array($result2);
				$accnum=$rec2[0]+1;
				 echo "<script> alert('This Account No is already created so Account No Has Been Changed to $accnum')</script>";
			 $_POST['accnum']=$rec2[0]+1;
		 }
///////////////////////////////////////////////////////////////////////////////////////////

		$sql="insert into depositpigmynew(typofpig,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,
		gurnam,nomnam,relwitcus,relwitgur,offer,matdat,intamo,intper,extintper,comper,
		witusenam,comamo,nar,misc,traby,bracod,vounum,creusenam,chenum,trato,traaccnum)
		values('".$_POST['typofpigdep']."','".$_POST['pigdepdat']."','".$_POST['agenum']."',
		'".$_POST['cusid']."','".$_POST['accnum']."','".$_POST['macnam']."','".$clodat."'
		,'".$cloamo."','".$_POST['guanam']."','".$_POST['nomnam']."','".$_POST['relwitcus']."',
		'".$_POST['relwitgua']."','".$typofoff."','".$_POST['matdat']."','".$intamo."',
		'".$_POST['intper']."','".$extint."','".$comper."','".$witusenam."',
		'".$comamo."','".$nar."','".$misc."','".$traby."','".$_SESSION['branchcode']."',
		'".$vounum."','".$_SESSION['username']."','".$chenum."','".$trato."','".$traaccnum."')";
		$result=mysqli_query($con,$sql);
		if($result)
			echo "<script> alert('pigmy Created Successfully');</script>";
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
<script src="name&idfetch.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
	 document.form.pigdepdat.focus();
	 document.getElementById('gua').style.display="none";
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
var xmlhttp=newobject();
function printaccnumandoff()
{
	var pigdeptyp=document.form.typofpigdep.value;
	var select1=document.getElementById("agenum");
	select1.options.length=0
	select1.options[select1.options.length] = new Option("");
	var select2=document.getElementById("agenam");
	select2.options.length=0
	select2.options[select2.options.length] = new Option("");
	var select=document.getElementById("typofoff");
	select.options.length=0
	select.options[select.options.length] = new Option("");
	document.form.accnum.value="";
	document.form.matdat.value=document.form.pigdepdat.value;
	document.form.intper.value="";
	if(pigdeptyp)
	{
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","agenaccnumfetch.php?pigdeptyp="+pigdeptyp,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText.split("||");
							var len=Number(data[0]);
							for(var i=1;i<=len;i++)
							{
								select1.options[select1.options.length] = new Option(data[i],data[i]);
							}
							for(var j=i;j<i+len;j++)
							{
								select2.options[select2.options.length] = new Option(data[j],data[j]);
							}
							
							//document.form.accnum.value=data[j];
							var matdays=Number(data[j]);
							var pigdepdat=new Date(document.form.pigdepdat.value);
							var dat=pigdepdat.getUTCDate();
							pigdepdat.setUTCDate(dat+matdays);
							document.form.matdat.value=pigdepdat.toISOString().split('T')[0];
							document.form.intper.value=data[j+1];
							for(var k=j+2;k<=(data.length)-2;k++)
							{
								select.options[select.options.length] = new Option(data[k],data[k]);
							}
						}
					}
				}
				xmlhttp.send(null);
			}
	}
}
var accnum;
function printagentname(agenum)
{
	document.form.accnum.value="";
	document.form.cusid.value="";
	document.form.cusnam.value="";
 document.form.agenam.value="";
		var typofpigdep=document.form.typofpigdep.value;
			if(xmlhttp && typofpigdep && agenum)
			{ 
				 xmlhttp.open("GET","pigmyagentnamefetch.php?agenum="+agenum
				 +"&typofpigdep="+typofpigdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						    var data=xmlhttp.responseText.split("||");
							document.form.agenam.value=data[0];
							accnum=data[1];
							document.form.accnum.value=data[1];
					   }
					   else
						   document.form.agenam.value="";
					}
				}
				xmlhttp.send(null);
			}
} 
function printagentnumber(agenam)
{
	document.form.accnum.value="";
	document.form.cusid.value="";
	document.form.cusnam.value="";
 document.form.agenum.value="";
 var typofpigdep=document.form.typofpigdep.value;		
		if(xmlhttp && typofpigdep && agenam)
			{ 
				 xmlhttp.open("GET","pigmyagentnumfetch.php?agenam="+agenam
				  +"&typofpigdep="+typofpigdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.agenum.value=data[0];
							document.form.accnum.value=data[1];
							accnum=data[1];
					   }
					else
					{
						//alert("Agent number does not exist");
						document.form.agenam.value="";
						document.form.agenum.value="";
						document.form.agenam.focus();
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printcusnam(cusid)
{
	document.form.cusnam.value="";
	if(cusid)
	printname(cusid);
}
function printcusid(cusnam)
{
	document.form.cusid.value="";
	if(cusnam)
	printid(cusnam);
}
function printextraint(offnam)
{
	var typofpigdep=document.form.typofpigdep.value;
	document.form.extint.value=0;	
	if(xmlhttp && offnam && typofpigdep && offnam)
			{ 
				 xmlhttp.open("GET","pigoffintfetch.php?offnam="+offnam+
				 "&typofpigdep="+typofpigdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							document.form.extint.value=xmlhttp.responseText;
							printmatday();
						}
						else
						{
							//alert("No Such Offer");
							document.form.typofoff.value="";
							document.form.extint.value=0;
							document.form.typofoff.focus();
						}
					}
				}
				xmlhttp.send(null);
			}
			
}
function checkaccnum()
{
	var typofpigdep=document.form.typofpigdep.value;
	if(isNaN(document.form.accnum.value))
	{
		alert("Alphabates are not allowed");
		if(accnum && typofpigdep)
		document.form.accnum.value=accnum;
		else
		document.form.accnum.value="";
		document.form.accnum.focus();
	}
}
function verify(anum)
{
	var typofpigdep=document.form.typofpigdep.value;
	var agenum=document.form.agenum.value;
	if(xmlhttp && typofpigdep && agenum && anum)
	{ 
		
				 xmlhttp.open("GET","pigaccnumverify.php?anum="+anum+
				 "&typofpigdep="+typofpigdep+"&agenum="+agenum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText=="match")
					   {
							alert("Account Number Already Exist");
							document.form.accnum.value=accnum;
							document.form.accnum.focus();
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
					<font color="white" size="5">NEW PIGMY ACCOUNT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	

<form name="form" action="<?php $_PHP_SELF ?>" method="POST" onsubmit="return message();" id="form"> 
<table style="width:66%">
<tr>
<td>
<input type="hidden" name="sta" />
<font color="red">*</font><font color="white">Pigmy Deposit Date</font><br>
<input type="date" name="pigdepdat" onfocusout="printaccnumandoff()"
value="<?php echo $_SESSION['logdate'];?>" readonly style="width:220" /></td>
<td ><font color="red">*</font><font color="white">Pigmy Deposit Type</font><br>
<?php
$sql1="select pigdepeng from masterpigmy order by pigdepeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofpigdep" onfocusout="printaccnumandoff()" required style="height:30;width:220">';
	echo'<option> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td><font color="red">*</font><font color="white">Maturity Date</font><br>
<input type="date" name="matdat"  value="<?php echo $_SESSION['logdate'];?>"
 required readonly style="width:220"/></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Agent Number</font><br>
 <select name="agenum" id="agenum" onchange="printagentname(this.value)"  required style="height:30;width:220"/>
  <option></option>
  </select>
</td>
<td ><font color="red">*</font><font color="white">Agent Name</font><br>
 <select name="agenam" id="agenam" onchange="printagentnumber(this.value)" required style="height:30;width:220"/>
  <option></option>
  </select>
</td>
<td><font color="red">*</font><font color="white">Account No</font><br>
<input type="text" name="accnum" onchange="verify(this.value)" autocomplete="off" required
onkeyup="checkaccnum(this.value)" /></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2"><font color="red">*</font><font color="white">Customer Id/Name</font> <br> 
<?php
include 'cusid.php';
?>
<?php
include 'cusnam.php';
?>
</td>
<td>
<font color="red">*</font><font color="white">Machine Name</font><br>
<input type="text" name="macnam" autocomplete="off" required /></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr  bgcolor="gray">
<td  colspan=3>
<center><b><u><div id="gua1">Guardian Details For Minor Customer</div></u></b><center>
<!---<div id="gua"><font color="red">*</font>Gaurdian Name  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <font color="red">*</font>Relation With Cus<br>
<input type="text" name="guanam" autocomplete="off"  size="15px"/>
&nbsp; &nbsp;
<input type="text" name="relwitgua"   size="15px"/></div>--->
<?php include 'guadesign.php';?></td>
</tr>

<tr><td colspan=3 bgcolor="gray">&nbsp; &nbsp; </td></tr>
<tr><td >&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Nominee Name</font><br>
<input type="text" name="nomnam"  autocomplete="off" required /></td>
<td colspan="2"><font color="red">*</font><font color="white">Relation With Customer</font><br>
<input type="text" name="relwitcus" autocomplete="off" required /></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Interest%</font><br>
<input type="text" name="intper" autocomplete="off" required readonly /></td>
<td><font color="red">*</font><font color="white">Type of offers</font><br>
<select  name="typofoff" id="typofoff" onchange="printextraint(this.value)" style="height:28;width:220">
 <option></option>
  </select>
</td>
<td><font color="red">*</font><font color="white">Extra Interest%</font><br>
<input type="text" name="extint" autocomplete="off"  readonly /></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><center>
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" onclick="
document.getElementById('form').reset();
document.form.pigdepdat.focus();
var select1=document.getElementById('agenum');
							select1.options.length=0
							select1.options[select1.options.length] = new Option('');
							var select2=document.getElementById('agenam');
							select2.options.length=0
							select2.options[select2.options.length] = new Option('');
							var select=document.getElementById('typofoff');
							select.options.length=0
							select.options[select.options.length] = new Option(''>
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a><br>
</center></td>
</tr>

</table>
</fieldset>
</table>
</form>
</div>
</div>
</div>	
</center>
</body>
</html>