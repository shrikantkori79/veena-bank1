<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
if(isset($_POST['upload']) )
{
	 //1.uploding Photo
	if($_FILES['exampleInputFile11']['name'])
	{
		$image=$_FILES['exampleInputFile11']['name'];
		$iamge1=explode(".",strrev($image));
		$_POST['golitelis'] = str_replace(" ", "_", $_POST['golitelis']);
		$i=$_SESSION["branchcode"].'_'.$_POST['loanum'].'_'.$_POST['golitelis'];
		$arr=array($i,strrev($iamge1[0]));
		$imp=implode(".",$arr);
		$temp1=$_FILES['exampleInputFile11']['tmp_name'];
		$pathAndName="http://".$ip.":8887/gold_loan/".$imp;
		
	  if(!empty($_FILES)&&file_exists($temp1)&&is_uploaded_file($temp1))
	  {
		  $ch=curl_init();
				$fp=fopen($temp1,'r');
				curl_setopt($ch,CURLOPT_URL,"http://".$ip.":8887/gold_loan/".$imp);
				curl_setopt($ch,CURLOPT_UPLOAD,1);
				curl_setopt($ch,CURLOPT_INFILE,$fp);
				curl_setopt($ch,CURLOPT_INFILESIZE,filesize($temp1));
				curl_exec ($ch);
				$error_no=curl_errno($ch);
				curl_close ($ch);
		 // move_uploaded_file($temp1,$pathAndName);
		echo "<script> alert('Uploaded Successfully');</script>";
	  }
	  else
	  {
		  $pathAndName="";
	  }
	}
}
?>
<html>
<head>
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="insdetfun.js"></script>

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
	 document.form.loanamlis.focus();
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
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
function validate()
{
	if(document.form.loanamlis.value=="")
	{
		alert("Provide Type Of Loan");
		document.form.loanamlis.focus();
		return false;
	}
	else if(document.form.loanum.value=="")
	{
		alert("Provide Loan Number");
		document.form.loanum.focus();
		return false;
	}
	else if(document.form.ownnam.value=="")
	{
		alert("Provide Owner Name");
		document.form.ownnam.focus();
		return false;
	}
	else if(document.form.golitelis.value==0)
	{
		alert("Provide Item Name");
		document.form.golitelis.focus();
		return false;
	}
	else if(document.form.noofite.value=="")
	{
		alert("Provide Number Of Item");
		document.form.noofite.focus();
		return false;
	}
	else if(document.form.golwei.value=="")
	{
		alert("Provide Gold Weight");
		document.form.golwei.focus();
		return false;
	}
	else if(document.form.kacwei.value=="")
	{
		alert("Provide Kaccha Weight");
		document.form.kacwei.focus();
		return false;
	}
	 else if(document.form.totwei.value=="")
	{
		alert("Provide Total Weight");
		document.form.totwei.focus();
		return false;
	} 
	else
	{
		return true;
	}
}
var totwt=0;
function addrow()
{
/* var res=validate();
if(!res==false) */

var a=document.form.loanamlis.value;
var b=document.form.loanum.value;
var c=document.form.ownnam.value;
var d=document.form.golitelis.value;
var e=document.form.noofite.value;
var f=document.form.golwei.value;
var g=document.form.kacwei.value;
var h=document.form.totwei.value;
if(a && b && c && (!(d==0)) && e && f && g && h)
{
	var  msg=confirm('Do You Want To Add To The List?');
	if(msg)
	{
	var ownnam=document.form.ownnam.value;
	if(ownnam=="")
		ownnam=0;
	
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var cnt=rowcount;
	var row=table.insertRow(rowcount);
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt;
	var cell3=row.insertCell(1);
	cell3.innerHTML=document.form.golitelis.value;
	var cell4=row.insertCell(2);
	cell4.innerHTML=document.form.noofite.value;
	var cell5=row.insertCell(3);
	cell5.innerHTML=document.form.golwei.value;
	var cell6=row.insertCell(4);
	cell6.innerHTML=document.form.kacwei.value;
	var cell6=row.insertCell(5);
	cell6.innerHTML=document.form.totwei.value;
	cnt++;
	totwt=totwt+Number(document.form.totwei.value);
	document.form.totwei1.value=totwt;
	//Clearing The Fields in the form
	//document.form.ownnam.value="";
	document.form.golitelis.value=0;
	document.form.noofite.value="";
	document.form.golwei.value="";
	document.form.kacwei.value="";
	document.form.totwei.value="";
	//document.form.loanamlis.value="";
	//document.form.loanum.value="";
	//document.form.loanam.value="";
	/* select1=document.getElementById("loanamnum");
	select1.options.length=0; */
	document.form.golitelis.focus();
	}
	else
	{
		alert("You Have Cancled");
		document.form.save.focus();
	}
 }
}
function insert()
{
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var colcount=table.rows[0].cells.length;
if(rowcount>1)
{
	if(document.form.totvalpergra.value=="")
	{
		alert("Provide Total Valuation Per Gram");
		document.form.totvalpergra.focus();
	}
	else if(document.form.totval.value=="")
	{
		alert("Provide Total Valuation");
		document.form.totval.focus();
	}
	else if(document.form.valnam.value=="")
	{
		alert("Provide Valuator Name");
		document.form.valnam.focus();
	}
	else if(document.form.pacnum.value=="")
	{
		alert("Provide Packet Number");
		document.form.pacnum.focus();
	}
	else
 {
	var xmlhttp=newobject();
	var array=new Array(rowcount-2);
	var array1=new Array(1);
	
	for (var t=0;t<=rowcount-2;t++)
		array[t]=new Array(colcount-1);
	
	for (var i=1;i<=rowcount-1;i++)
	{
		for(var x=1;x<=colcount-1;x++)
		{
		    array[i-1][x-1]=table.rows[i].cells[x].innerHTML;
		}
	} 
	
	var msg=confirm("Dou You Want To Save?");
	if(msg)
	{
		if(xmlhttp)
		{
			 var arr=JSON.stringify(array);
			var loanamlis=document.form.loanamlis.value;
			var loanum=document.form.loanum.value;
			var totvalpergra=document.form.totvalpergra.value;
			 var totval=document.form.totval.value;
			var pacnum=document.form.pacnum.value;
			var ownnam=document.form.ownnam.value;
			var valnam=document.form.valnam.value;
			
			xmlhttp.open("GET","goldinsert.php?array="+arr+"&loanamlis="+loanamlis+
			"&loanum="+loanum+"&totvalpergra="+totvalpergra+"&totval="+totval
			+"&pacnum="+pacnum+"&ownnam="+ownnam+"&valnam="+valnam,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					
					 if(xmlhttp.responseText=="inserted")
					 {
						alert("Inserted Successfully!");
						document.form.totvalpergra.value="";
						document.form.totval.value="";
						document.form.valnam.value="";
						document.form.pacnum.value="";
						document.form.totwei.value="";
					 }					
					else 
					{
						alert(xmlhttp.responseText);
					}					
				}
			}  
			xmlhttp.send(null); 
		} 
		}
	else
		alert("You Have Cancled");
	document.form.loanamlis.focus();
	
	document.getElementById("form").reset();
/* select1=document.getElementById("loanamnum");
	select1.options.length=0;	 */
var table1=document.getElementById("table1");
	var rowcount1=table1.rows.length;
	//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var select2=document.getElementById('loanum');
		select2.options.length=0;
		select2.options[select2.options.length] = new Option('');	
							
 }
} 
}
var xmlhttp=newobject();
function printitem(ite)
{
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","golitefetch.php?",true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
						document.form.golitelis.value=xmlhttp.responseText;
					}
				}
				xmlhttp.send(null);
			}
}
function calculategoldwt()
{
		var golwei=Number(document.form.golwei.value);
		var kacwei=Number(document.form.kacwei.value);
		if(kacwei>golwei)
		{
			alert("Kaccha Weight Should Not Be Greter than Gold weight");
			document.form.kacwei.value="";
		}
		else
		document.form.totwei.value=golwei-kacwei;
}
function calculategoldval()
{
    if(!document.form.totvalpergra.value=="")
	{
		if(isNaN(document.form.totvalpergra.value))
		{
			alert("Please provide Total Valuation in Numbers only");
			document.form.totvalpergra.value="";
			document.form.totvalpergra.focus();
		}
		else
		{
			var totwei=Number(document.form.totwei1.value);
			var totvalpergra=Number(document.form.totvalpergra.value);
			document.form.totval.value=totwei*totvalpergra;
		}
	}
}
function verify1(gwt)
{
		if(isNaN(gwt))
		{
		alert("Please provide weight in Numbers only");
		document.form.golwei.value="";
		document.form.golwei.focus();
		}
}
function verify2(noofite)
{
		if(isNaN(noofite))
		{
		alert("Please No.of items in Numbers only");
		document.form.noofite.value="";
		document.form.noofite.focus();
		}
}
function verify3(kacwei)
{
	if(!kacwei=="")
	{
		if(isNaN(document.form.kacwei.value))
		{
		alert("Please provide Kaccha Weight in Numbers only");
		document.form.kacwei.value="";
		document.form.kacwei.focus();
		}
	}
}
function insertitem()
{
	var item=document.form1.itenam.value;
	//Validation
	 if(item=="")
	{
		alert("Please Enter Item Name");
		document.form1.itenam.focus();
	}
	else
	{
		var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","insertitem.php?item="+item,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="inserted")
						{
							alert("New Item Created Successfully");
							var select1=document.getElementById('item');
							select1.options[select1.options.length] = new Option(item);
								var select2=document.getElementById('golitelis');
							select2.options[select2.options.length] = new Option(item);
							document.form1.itenam.value="";
							
						}
						else if(xmlhttp.responseText=="exist")
						{
							alert("This Item is Already Created");
							document.form1.itenam.value="";
						}
					}	
				}
				xmlhttp.send(null);
			}
	}
}
</script>
</head>
<body oncontextmenu="return false" style="height:950px;">
<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>
<?php include "formhead.php"; ?>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary">
				  <div class="panel-heading">
					<h3 class="panel-title">
				  <table style="width:100%;margin-left:-1%"><tr><td align="lift">
					<font color="white" size="5">GOLD DETAIL</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	

<form name="form" method="POST" action="<?php $_PHP_SELF;?>" id="form" 
 enctype="multipart/form-data"> 
<table style="width:10%">
<tr>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Type Of Loans</font><br>
<?php
$sql="select loanameng from loanmaster order by loanameng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="loanamlis" id="loanamlis" onfocusout="printloanamnum(this.value)" style="width:220;height:30">';
	echo'<option> </option>';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?></td>
<!---<td>List Of Loner<br>
<select  name="loanamnum" id="loanamnum" required multiple
onfocusout="printnamnum()" autocomplete="off"/>
</select>
</td>--->
<td colspan="2">
<font color="red">*</font><font color="white">Customer Name</font><br>
<?php
include 'cusnam2.php';
?>
</td>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Loan Number</font><br>
<select name="loanum" id="loanum" onfocusout="printcusnam(this.value)"  style="height:30;width:180"/>
<option></option>
</select>
</td>
<!---<td><font color="red">*</font>Loaner Name<br>
<input type="text" name="loanam" readonly size="15"/></td>--->
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="5" bgcolor="gray"><br>
</td>
</tr>

<tr bgcolor="gray">
<td><font color="red">*</font>Owner Name<br>
<input type="text" name="ownnam" autocomplete="off" /></td>
<td ><font color="red">*</font>Item Name<br>
<?php
$sql1="select itenam from golditem order by itenam";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="golitelis" id="item" style="height:30;width:200">';
	echo'<option></option>';
	while($res1=mysqli_fetch_array($result1))
	{
	echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<td>
<button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal">
    <b>Create New Item
</button></td>
<td ><font color="red">*</font>No.of Item<br>
<input type="text" name="noofite" autocomplete="off" onkeyup="verify2(this.value)" size="18"/></td>
<td rowspan=3>
<img  src="" id="pho" name="pho"  style="width:130px; height:80px; float:left;margin-left:20px">
									<br><br><br><br>
<input type="file" id="exampleInputFile11" name="exampleInputFile11" style="margin-left:19px;width:170px;
background-color:gray;cursor:pointer" accept="image/*" onchange="readURL1(this);" /><br>
<center><button type="submit" class="btn btn-info btn-lg" name="upload" style="font-size:20px;width:150px;height:45px" />
<span class="glyphicon glyphicon-save-file"><b>UPLOAD</span></button>			
</td>
</tr>

<tr>
<td colspan="6" bgcolor="gray"><br>
</td>
</tr>

<tr  bgcolor="gray">
<td><font color="red">*</font>Gold Weight<br>
<input type="text" name="golwei" onkeyup="verify1(this.value)" autocomplete="off"/></td>
<td><font color="red">*</font>Kaccha Weight<br>
<input type="text" name="kacwei" onfocusout="calculategoldwt()" " autocomplete="off"
onkeyup="verify3(this.value)"/></td>
<td colspan="2"><font color="red">*</font>Net Weight<br>
<input type="text" name="totwei" value="0" readonly  onfocusout="addrow()"/></td>
<!----<td><br><center><input class="btn btn-info" type="button" value="Add" onclick="addrow()" align="center">
</div><br>
</td>-->
</tr>

<tr>
<td colspan="5" bgcolor="gray"><br>
</td>
</tr>

<tr  bgcolor="gray">
<td colspan="3"><br>
<center><table border="2" class="blanktable" id="table1" style="width:90%">
<tr bgcolor="#C0C0C0">
<td><b>Sl.No</td>
<td style="width:20%"><b>Item Name</td>
<td><b>No.of item</td>
<td><b>Gold Wt</td>
<td><b>Kaccha Wt</td>
<td><b>Net Wt</td>
</tr>
</table>
</td>
<td>
Total Weight<br>
<input type="text" name="totwei1" value="0" readonly size="18"/>
</td>
<td></td>
</tr>

<tr>
<td colspan="5" bgcolor="gray"><br>
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">Tot Valu Per Gram</font><br>
<input type="text" name="totvalpergra" onkeyup="calculategoldval()" autocomplete="off" 
size="15"/></td>
<td><font color="red">*</font><font color="white">Total Valuation</font><br>
<input type="text" name="totval" readonly size="15"/></td>
<td><font color="red">*</font><font color="white">Valuator Name</font><br>
<input type="text" name="valnam" autocomplete="off" size="15" /></td>
<td ><font color="red">*</font><font color="white">Packet Number</font><br>
<input type="text" name="pacnum" autocomplete="off" size="15" /></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4"><center><br>
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" onclick="insert()"/>
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form').reset();
var table1=document.getElementById('table1');
	var rowcount1=table1.rows.length;
	
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	/* select1=document.getElementById('loanamnum');
	select1.options.length=0; */
	document.form.loanamlis.focus();
var select2=document.getElementById('loanum');
		select2.options.length=0;
		select2.options[select2.options.length] = new Option('');		
"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a><br>
</center><br></td>
</tr>

</table>
</fieldset>
</table>
</form>
</div>
</div>
</div>	
</center>

<!---------------------------Model--------------------------------------------------->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">

			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				<center><h4 class="modal-title" id="myModalLabel"><font color="black"><b>Create New Item</b>
				</font></h4>
			</div> <!-- /.modal-header -->

			<div class="modal-body">
				<form role="form" name="form1" id="form">
				<table >
				<tr >
				<td>
					<div class="form-group">
					<h4>Item Name</h4>
							<input type="text" size="10" name="itenam" required autocomplete="off" 
							>
					 <!-- /.form-group -->
				</td>
				<td></td>
				<td rowspan="2" style="align:top">
				&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <h4>Item List</h4>
				<?php
$sql1="select itenam from golditem";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="golitelis" id="golitelis" multiple onchange="printitem(this.value)">';
	//echo'<option value="0">---choose---</option>';
	while($res1=mysqli_fetch_array($result1))
	{
	echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
				</div></td>
</tr>
</table>
				</form>
			</div> <!-- /.modal-body -->

			<div class="modal-footer">
				<button type="button" id="btn" class="form-control btn btn-primary" 
				onclick="insertitem()">Create</button>
			</div> <!-- /.modal-footer -->

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

</body>
</html>