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
<script src="xmlobject.js"></script>
<script src="bracodnam.js"></script>
<script src="backup.js"></script>
<script>
 var xmlhttp=newobject();
window.onload=function(e){
	 window.history.forward(0);
  document.form.datloc.focus();  	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function message()
{
	var xmlhttp=newobject();
	if(xmlhttp)
	{ 
		 xmlhttp.open("GET","checkdayclose1.php?",false);
		 xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4  && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText)
				var data=xmlhttp.responseText.split("||");
				if(data[0]==1)
					alert("Some Vouchers are remaining to pass.\n Pass the Vouchers and Try again");
				else
				{
					if(data[1]==1)
						alert("This Server in Use");
					else 
					{
						var msg=confirm('Do You Want To Close a Day?');
						if(msg)
						{
							//alert("Day Closed Successful");
							insert();
						}
						else
							alert("You Have Cancled");
					}
				}
				//alert(document.form.sta.value)
			}
		}
		xmlhttp.send(null);
	}
}
function insert()
{	
	var bracod=document.form.bracod.value;
	var datloc=document.form.datloc.value;
	
	var xmlhttp1=newobject();
	if(xmlhttp1)
	{ 
		xmlhttp1.open("GET","insertdatelock.php?bracod="+bracod+"&datloc="+datloc,false);
		 xmlhttp1.onreadystatechange=function()
		{
			if (xmlhttp1.readyState==4  && xmlhttp1.status == 200)
			{
				//alert(xmlhttp1.responseText)
				if(xmlhttp1.responseText==1)
				{
					alert("Day Closed Successeful");
					takebackup();
				}
			}
		}
		xmlhttp1.send(null);
	}
}
function logout()
{
	if(xmlhttp)
	{ 
		xmlhttp.open("GET","logout.php?",false);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
			{
				 if(xmlhttp.responseText==1)
				 {
				 }
			}	
		}
		xmlhttp.send(null);
	}
	window.open("index.php","_parent");		
}
/*  function enabledate()
{
		var branam=document.form.branam.value;
		var bracod=document.form.bracod.value;
		if(bracod && branam!=0)
		{
		var msg=confirm('Do You Want To Enable The Date?');
			if(msg)
			{
			  if(xmlhttp )
			  { 
				 xmlhttp.open("GET","enabledate.php?bracod="+bracod+"&branam="+branam,true);
				 xmlhttp.onreadystatechange=function()
				{
					
						if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
						{
							var data=xmlhttp.responseText;
							if(data=="enable")
							{
								alert("Date Enable Successfully");
								document.getElementById('form1').reset();
								 document.form.datloc.focus();
							}
							else 
								alert(xmlhttp.responseText);
						}
				}
				xmlhttp.send(null);		
			 }	 
			}
			else("You Have cancleds")	
		}
} */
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
					<font color="white" size="5">DAY CLOSE</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" method="POST" id="form1"
 onsubmit="return message();">
<table style="width:60%">
<tr>
<td><font color="red">*</font><font color="white">Date Lock</font><br>
<input type="date" name="datloc" id="datloc" style="width:180px" value="<?php echo $_SESSION["logdate"];?>" readonly>
</td>

<td>
<?php
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
echo '<font color="red">*</font><font color="white">Branch Code</font><br>';
echo '<input type="text" value="'.$_SESSION['branchcode'].'" readonly size="10" name="bracod">';
echo '</td><td>
<font color="red">*</font><font color="white">Branch Name</font><br>';
echo '<input type="text" value="'.$_SESSION['branchname'].'" readonly size="15" name="branam">';
?>
</td>
<td>
</td>
<td>
</td>
</tr>

<tr>
<td colspan="5"><br><br>
<button class="btn btn-info btn-lg" style="font-size:20px;width:140px;height:45px" type="submit" name="submit" value="CLOSE">
<span class="glyphicon glyphicon-remove"><b>CLOSE</span></button>&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="width:140px;height:45px;font-size:18px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="width:140px;height:45px;font-size:18px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center><br><br>
</td>
</tr>

</table>
</form>
</div>
</div>
</div>
</center>
</body>
</html>