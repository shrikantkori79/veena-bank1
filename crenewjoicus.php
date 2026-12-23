<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
?>
<html>
<head>
<script src="w3.js"></script>

<script src="bootstrap/js/jquery.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>	 
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript" src="js/bootstrap.js"></script>
<script type="text/javascript" src="js/cufon-yui.js"></script>
<script type="text/javascript" src="js/cuf_run.js"></script>
<script type="text/javascript" src="js/radius.js"></script>

<script src="xmlobject.js"></script>
<!----<script src="name&idfetch.js"></script>----->
<script>
window.onload=function(e){
	 window.history.forward(0); 
document.form.dat.focus();	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function validate()
{
	if(document.form.gronameng.value=="")
	{
		alert("Provide Group Name");
		document.form.gronameng.focus();
		return false;
	}
	else if(document.form.gronamkan.value=="")
	{
		alert("Provide Group Name");
		document.form.gronamkan.focus();
		return false;
	}
	else if(document.form.plalis.value==0)
	{
		alert("Provide Place Name");
		document.form.plalis.focus();
		return false;
	}
	else if(document.form.mobnum.value=="")
	{
		alert("Provide Mobile Number");
		document.form.mobnum.focus();
		return false;
	}
	else if(document.form.dirnamlist.value==0)
	{
		alert("Provide Director Name");
		document.form.dirnamlist.focus();
		return false;
	}
	else if(document.form.addr1.value=="")
	{
		alert("Provide Address");
		document.form.addr1.focus();
	}
	else if(document.form.cusid.value==0)
	{
		alert("Provide Indroducer ID");
		document.form.cusid.focus();
		return false;
	}
	else if(document.form.cusnam.value==0)
	{
		alert("Provide Indroducer Name");
		document.form.cusnam.focus();
		return false;
	}
	else if(document.form.gromemnam.value=="")
	{
		alert("Provide Group Member Name");
		document.form.gromemnam.focus();
		return false;
	}
	else if(document.form.mob.value=="")
	{
		alert("Provide Mobile No");
		document.form.mob.focus();
		return false;
	}
	else if(document.form.nomnam.value=="")
	{
		alert("Provide Nominee Name");
		document.form.nomnam.focus();
		return false;
	}
	else if(document.form.gen.value=="")
	{
		alert("Provide Gender");
		document.form.gen.focus();
		return false;
	}
		else if(document.form.relwitcus.value=="")
	{
		alert("Provide Relation With Customer");
		document.form.relwitcus.focus();
		return false;
	}
	else if(document.form.des.value=="")
	{
		alert("Provide Designation");
		document.form.des.focus();
		return false;
	}
		else if(document.form.traaut.value=="")
	{
		alert("Provide Authority");
		document.form.traaut.focus();
		return false;
	}
	else
	{
		return true;
	}
}
function printtable()
{
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var colcount=table.rows[0].cells.length;
	
	//var res=validate();
	var a=document.form.gronameng.value;
	var b=document.form.gronamkan.value;
	var c=document.form.plalis.value;
	var d=document.form.mobnum.value;
	var e=document.form.dirnamlist.value;
	var f=document.form.addr1.value;
	var g=document.form.cusid.value;
	var h=document.form.cusnam.value;
	var i=document.form.gromemnam.value;
	var j=document.form.mob.value;
	var k=document.form.nomnam.value;
	var l=document.form.relwitcus.value;
	var m=document.form.des.value;
	var n=document.form.traaut.value;
	/* alert(a)
	alert(b)
	alert(c)
	alert(d)
	alert(e)
	alert(f)
	alert(g)
	alert(h)
	alert(i)
	alert(j)
	alert(k)
	alert(l)
	alert(m)
	alert(n) */
if(a && b && (!(c==0)) && d && (!(e==0)) && f && g && h && i && j && k && l && m && n)
{
	var msg=confirm("Do You Want To Add?");
	if(msg)
	{
		var gnam=document.form.gromemnam.value;
		if(gnam=="")
			gnam=0;
	
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var cnt=rowcount;
	var row=table.insertRow(rowcount);
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt;
	var cell2=row.insertCell(1);
	cell2.innerHTML=gnam;
	var cell3=row.insertCell(2);
	cell3.innerHTML=document.form.mob.value;
	var cell4=row.insertCell(3);
	cell4.innerHTML=document.form.gen.value;
	var cell5=row.insertCell(4);
	cell5.innerHTML=document.form.nomnam.value;
	var cell6=row.insertCell(5);
	cell6.innerHTML=document.form.relwitcus.value;
	var cell7=row.insertCell(6); 
	cell7.innerHTML=document.form.traaut.value;
	var cell8=row.insertCell(7); 
	cell8.innerHTML=document.form.des.value;
	cnt++;
	//Clearing The Fields in the form
	document.form.gromemnam.value="";
	document.form.mob.value="";
	document.form.gen.value="";
	document.form.nomnam.value="";
	document.form.relwitcus.value="";
	document.form.traaut.value="";
	document.form.des.value="";
	document.form.gromemnam.focus();
 }
 else
	alert("You have Cancled");
}
}
function insert()
{
	var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var colcount=table.rows[0].cells.length;
	var xmlhttp=newobject();
	
if(rowcount==1)
	var res=validate();
else if(rowcount>1)
{
	var array=new Array(rowcount-2);
	for (var t=0;t<=rowcount-2;t++)
		array[t]=new Array(colcount-1);
	for (var i=1;i<=rowcount-1;i++)
	{
		for(var x=1;x<=colcount-1;x++)
		{
		    array[i-1][x-1]=table.rows[i].cells[x].innerHTML;
		}
	}   

	var msg=confirm("Do You Want TO Create?");
	if(msg)
	{
		if(xmlhttp)
		{
			 var arr=JSON.stringify(array);
			 var cusid1=document.form.cusid1.value;
			 var dat=document.form.dat.value;
			 var gronameng=document.form.gronameng.value;
			 var gronamkan=document.form.gronamkan.value;
			 var addr1=document.form.addr1.value;
			 var addr2=document.form.addr2.value;
			 var addr3=document.form.addr3.value;
			 var plalis=document.form.plalis.value;
			 var mobnum=document.form.mobnum.value;
			 var cusid=document.form.cusid.value;
			 var dirnamlist=document.form.dirnamlist.value;
			//alert(arr);
			xmlhttp.open("GET","joicusfetch.php?array="+arr+"&cusid1="+cusid1+
			"&dat="+dat+"&gronameng="+gronameng+"&gronamkan="+gronamkan+"&addr1="+addr1+"&addr2="+
			addr2+"&addr3="+addr3+"&plalis="+plalis+"&mobnum="+
			mobnum+"&cusid="+cusid+"&dirnamlist="+dirnamlist,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					 var data=xmlhttp.responseText.split("||");
					if(data[0]==1)
						alert("Group name Aleready creaed by other user, Try again");
					else if(data[0]==2)
						alert("This Customer ID is already created so Customer ID Has Been Changed");
					if(data[0]!=1 && data[1]=="inserted")
					 {
						alert("Joint Customer Created Successfully!");
						window.location.href='crenewjoicus.php';
						document.form.dat.focus();	 
					 }					
				}
			}  
			xmlhttp.send(null); 
		} 
	}
	else
	{
		alert("You Have Cancled");
		document.getElementById("form").reset();
						//Clearing the Table Values
					var j=1;
					for (var i=1;i<=rowcount-1;i++)
					{
						table.deleteRow(j);
					}
	}
  	
}
}
var xmlhttp=newobject();
function printcusnam(cusid)
{
	document.form.cusnam.value=0;
	if(!(isNaN(cusid)) && cusid ) 
	{
		//printname(cusid);
		if(xmlhttp)
			{ 
				 xmlhttp.open("GET","intnamfetch.php?cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
						document.form.cusnam.value=data[0];
					   }
					/* else if((!(document.form.cusid1.value==1)) || 
					(!(document.form.cusid.value==0)))
					{
						alert("No Such Id exist");
						document.form.cusid.value="";
						document.form.cusid.focus();
						document.form.cusnam.value="";
					} */
					}
				}
				xmlhttp.send(null);
			}
	}
		
}
function check(cusid)
{
	if(isNaN(cusid))
	{
		alert("Alphabates Are Not Allowed");
		document.form.cusid.value="";
		document.form.cusid.focus();
		document.form.cusnam.value="";
	}
}
function printcusid(cusnam)
{
	//printid(cusnam);
	document.form.cusid.value=0;
	if(xmlhttp && cusnam)
			{ 
				 xmlhttp.open("GET","intnumfetch.php?intnam="+cusnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						    var data=xmlhttp.responseText.split("||");
							document.form.cusid.value=data[0];
					   }
					/* else if((!(document.form.cusid1.value==1)) || 
					(!(document.form.cusnam.value==0)))
					{
						alert("No Such Customer exist");
						document.form.cusid.value="";
						document.form.cusnam.focus();
						document.form.cusnam.value="";
					} */
					}
				}
				xmlhttp.send(null);
			}
}
function verifycusnam(cusnam)
{
	var bracod=document.form.bracod.value;
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","cusnamverifyfetch.php?cusnam="+cusnam+
				 "&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Group Name Already Created!");
							document.form.gronameng.value="";
							document.form.gronameng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifycusnamkan(cusnam)
{
	var bracod=document.form.bracod.value;
	var xmlhttp=newobject();
			if(xmlhttp && (!(cusnam==0)))
			{ 
				 xmlhttp.open("GET","cusnamkanverifyfetch.php?cusnam="+cusnam+
				 "&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Customer Name Already Created!");
							document.form1.gronamkan.value="";
							document.form1.gronamkan.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifyname(des)
{
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","desnamfetch.php?des="+des,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Designation Name Already Created!");
							document.form.deseng.value="";
							document.form.deseng.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function verifynamekan(des)
{
	var xmlhttp=newobject();
			if(xmlhttp && (!(des==0)))
			{ 
				 xmlhttp.open("GET","desnamkanfetch.php?des="+des,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="exist")
						{
							alert("Designation Name Already Created!");
							document.form.deskan.value="";
							document.form.deskan.focus();
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function insertdes()
{
	var deseng=document.form.deseng.value;
	var deskan=document.form.deskan.value;
	//Validation
	 if(deseng=="")
	{
		alert("Please Enter Designation Name");
		document.form.deseng.focus();
	}
	else if(deskan=="")
	{
		alert("Please Enter Designation Name");
		document.form.deskan.focus();
	}
	else
	{
		var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","inserdes.php?deseng="+deseng+"&deskan="+deskan,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="inserted")
						{
							alert("New Designation Created Successfully");
							var select1=document.getElementById('des');
							select1.options[select1.options.length] = new Option(deseng);
								var select2=document.getElementById('deslis');
							select2.options[select2.options.length] = new Option(deseng);
							document.form.deseng.value="";
							document.form.deskan.value="";
							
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
					<font color="white" size="5">CREATE NEW JOINT CUSTOMER</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
<form name="form" method="POST" id="form">
<table style="width:10%;margin-top:-1%">
<tr>
<td>
<h4 style="margin:10px">
<font color="red">*</font><font color="white">Branch Code </font>&nbsp; &nbsp; &nbsp; &nbsp;  
<font color="red">*</font><font color="white">Customer Id No  </font> &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp;    
<font color="red">*</font><font color="white">Date  </font><br>   
<input type="text" size="10" name="bracod" readonly value="<?php echo $_SESSION["branchcode"];?>">&nbsp; &nbsp; &nbsp;  
<input type="text" size="10" name="cusid1" readonly value="<?php
if(!mysqli_connect_error())
{
	$sql="select max(cusid) from customer where bracod='".$_SESSION["branchcode"]."'";
	$result=mysqli_query($con,$sql);
	$row=mysqli_fetch_array($result);
	if($row[0]==null)
	echo 1;
	else
	{
	echo $row[0]+1;	
	}
}
else
{
   echo "error";
}?>">&nbsp; &nbsp; &nbsp;  
<input type="date" name="dat" value="<?php echo $_SESSION["logdate"];?>" readonly ><h4>
<fieldset style="width:600px;margin:10px">
<legend align="center" style="font-size:1em;font-weight:bold">Group Personal Detail</legend>
<table class="table" style="width:50%">
<tr>
<td><font color="red">*</font>Group Name In Eng<br>
<input type="text" name="gronameng" onchange="verifycusnam(this.value)" required autocomplete="off" size="15"></td>
<td><font color="red">*</font>Group Name In Kan<br>
<input type="text" name="gronamkan"  onchange="verifycusnamkan(this.value)" required autocomplete="off" size="15"></td>
<td colspan="2">Place<br>
<?php
$sql1="select plaeng from place order by plaeng ";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="plalis"  required style="height:30;width:160">';
	echo'<option ></option>';
	while($res1=mysqli_fetch_array($result1))
	{
	echo'<option value="'.$res1[0].'">'.$res1[0].'</option>';
	}
	echo'</select>';
}
?></td>
</tr>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
<tr>
<td>Mobile.No<br>
<input type="text" name="mobnum" size="15"  autocomplete="off"></td>
<td><font color="red">*</font>Director Name<br>
<?php
$enddat="1980-01-01";
$sql2="select dirnameng from masterdirector where bracod='".$_SESSION['branchcode']."'
and enddat='".$enddat."' order by dirnameng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	echo'<select name="dirnamlist" required style="height:30;width:160">';
	echo'<option ></option>';
	while($res2=mysqli_fetch_array($result2))
	{
	echo'<option value="'.$res2[0].'">'.$res2[0].'</option>';
	}
	echo'</select>';
}
?></td>
<td rowspan="2">Address<br>
<input type="text" name="addr1" size="10" placeholder="Line1"><br>
<input type="text" name="addr2" size="10" placeholder="Line2"><br>
<input type="text" name="addr3" size="10" placeholder="Line3"><br></td>
</tr>

<tr>
<td ><font color="red">*</font>Introdure No<br>
<?php
$sql11="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result11=mysqli_query($con,$sql11);
$row=mysqli_num_rows($result11);
if($result11)
{	
	if ($row==0)
	{
		echo'<select name="cusid" id="cusid" style="height:30;width:160">';
		echo'<option value=1>0</option>';
		echo'</select>';
	}
	else
   {
	   echo'<select name="cusid" id="cusid" onchange="printcusnam(this.value)" style="height:30;width:160" required >';
	   echo'<option ></option>';
		while($res11=mysqli_fetch_array($result11))
		{
			echo'<option>'.$res11[0].'</option>';
		}
		echo'</select>';
   }
}
?>
</td>
<td ><font color="red">*</font>Introdure Name<br>
<?php
$sql11="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result11=mysqli_query($con,$sql11);
$row=mysqli_num_rows($result11);
if($result11)
{
	if ($row==0)
	{
		echo'<select name="cusnam" id="cusnam" style="height:30;width:160">';
		echo'<option value=1>0</option>';
		echo'</select>';
	}
	else
   {
	echo'<select name="cusnam" id="cusnam" onchange="printcusid(this.value)" required style="height:30;width:160">';
	echo'<option></option>';
		while($res11=mysqli_fetch_array($result11))
		{
			echo'<option>'.$res11[0].'</option>';
		}
		echo'</select>';
   }
}
?>
</td>
</tr>

<tr>
</tr>
<tr>
<td colspan="4" bgcolor="#303030">
</td>
</tr>

<tr style="vertical-align:top">
<td ><font color="red">*</font>Group Member Name<br>
<input type="text" name="gromemnam" size="17"  autocomplete="off"/></td>
<td><font color="red">*</font>Mobile No<br>
<input type="text" name="mob" size="15"  autocomplete="off"/></td>
<td><fieldset style="width:200" >
<legend align="center">Gender</legend>
<input type="radio" name="gen" value="1" checked> Male&nbsp;
<input type="radio" name="gen" value="2"> Female</fieldset></td>
</tr>

<tr>
<td><font color="red">*</font>Nominee Name<br>
<input type="text" name="nomnam" size="15"  autocomplete="off"></td>
<td><font color="red">*</font>Rel With Customer<br>
<input type="text" name="relwitcus"   size="15" autocomplete="off"></td>
<td><fieldset style="width:200px"><legend align="center">Transactional Authority</legend>
<input type="radio" name="traaut" value="1" checked> Yes&nbsp; &nbsp; &nbsp; 
<input type="radio" name="traaut" value="2"> No</fieldset></td>
</tr>

<tr>
<td> 
<!-------------&nbsp;  <a href="designation.php"><button type="button" class="btn btn-info">...</button></a>--->

<!---------------Model------------------>

<button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal" style="height:30;width:40">
  <b>...
</button>
<font color="red">*</font>Designation<br>
<?php
$sql5="select deseng from designation order by deseng";
$result5=mysqli_query($con,$sql5);
if($result5)
{
	 echo'&nbsp; &nbsp; <select name="des" id="des"   onfocusout="printtable()" style="height:30;width:160">';
	 echo'<option ></option>';
	while($res5=mysqli_fetch_array($result5))
	{
	echo'<option>'.$res5[0].'</option>';
	}
	echo'</select>';
}
?>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog1">
		<div class="modal-content">

			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				<center><h4 class="modal-title" id="myModalLabel"><b>Create New Designation</b></h4>
			</div> <!-- /.modal-header -->

			<div class="modal-body">
				<form role="form" name="form1" id="form">
				<table >
				<tr>
				<td>
					<div class="form-group">
					<h4>Designation In English</h4>
							<input type="text" size="20" name="deseng" required autocomplete="off" 
							onchange="verifyname(this.value)">
					 <!-- /.form-group -->
				</td>
				<td></td>
				<td rowspan="2" style="vertical-align:top">
				<h4>Designation List</h4>
				<?php
$sql="select deseng from designation order by deseng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="deslis" multiple id="deslis">';
	while($res=mysqli_fetch_array($result))
	{
	echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
				</div></td>
</tr>
<tr>
<td>
					<div class="form-group">
						<h4>Designation In Kannada</h4>
							<input type="text" size="20" name="deskan" autocomplete="off"
							onchange="verifynamekan(this.value)">
					</div> <!-- /.form-group -->
</td>
</tr>
</table>
				</form>
			</div> <!-- /.modal-body -->

			<div class="modal-footer">
				<button type="button" id="btn" class="form-control btn btn-primary" 
				onclick="insertdes()">Create</button>
			</div> <!-- /.modal-footer -->

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
<!----------------MODEL END------------------------------->
</td>
<td colspan="2">
<center><!---<input type="button"  class="btn btn-info" name="add" value="Add" 
onclick="printtable()"><br><br>--->
<b>Members List<b>
</center>
<table  border="2" class="blanktable1" id="table1" name="table1">
<tr bgcolor="#C0C0C0">
<td><b>Sl.No</td>
<td><b>Mem Name</td>
<td><b>Mob.No</td>
<td><b>Gen</td>
<td><b>Nom</td>
<td><b>Rel wit cus</td>
<td><b>Auth</td>
<td><b>Desig</td>
</tr>
</table></td>
</tr>

</table></center>
</fieldset>
</td>
</tr>

<tr>
<td colspan="3">
<center><button  type="button" id="save" onclick="insert()" class="btn btn-info btn-lg" 
style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form').reset()
var table=document.getElementById('table1');
	var rowcount=table.rows.length;
	var j=1;
					for (var i=1;i<=rowcount-1;i++)
					{
						table.deleteRow(j);
					}
	document.form.dat.focus();"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>&nbsp; </center>
</td>
</tr>
</table>
</form></center>
</div>
</div>
</div>	
</body>
</html>