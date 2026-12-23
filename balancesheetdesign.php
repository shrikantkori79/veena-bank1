<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
if((!empty($_POST["lia1"])) && ($_POST["sta"]==1))
 {
	 //Clearing balancesheetdesign table
	$sql1="delete from balancesheetdesign";
	$result1=mysqli_query($con,$sql1);
	$g=0;
	for($t=1;$t<$_POST['len'];$t++)
	{
		$sql="insert into balancesheetdesign(head,liaord,assord) values('".$_POST['heanam'.$t.'']."',
		'".$_POST['lia'.$t.'']."','".$_POST['ass'.$t.'']."')";
		$result=mysqli_query($con,$sql);
		if($result)
			$g=1;
	}
	if($g==1)
		echo"<script>alert('Order Successfully')</script>";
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
<script>
 var xmlhttp=newobject();
window.onload=function(e){
	 window.history.forward(0);
  //document.form.datloc.focus();  	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
function checkno(val)
{
	var name=val.name;
	var len=Number(document.form.len.value);
	if(val.value)
	{
		if(isNaN(val.value))
		{
			alert("Alphabates Are Not Allowed");
			document.getElementById(name).value="";
		}
		else if(val.value==0)
		{
			alert("Values Must be greater than 0");
			document.getElementById(name).value="";
		}
		else if(val.value>(len-1))
		{
			alert("Values Must be less than "+(len));
			document.getElementById(name).value="";
		}
	}
}
function message()
{
	var len=Number(document.form.len.value);
	//var g=document.getElementById("lia"+1).value;
	//alert(document.getElementById("heanam2").value);
	var che=0;
	for(var j=1;j<len;j++)
	{
		var val1=document.getElementById("lia"+j).value;
		var val11=document.getElementById("ass"+j).value;
		if((val1=="") || (val11==""))
		{
			alert("Some Field is Empty");
			che=1;
			break;
		}
	}
	
	if(che==0)
	{
		var stat1=0;
		var stat2=0;
		for(var j=1;j<len;j++)
		{
			var val1=j;
			var sta1=0;
			var sta2=0;
			//var val2=document.getElementById("lia"+(j-1)).value;
			//var val22=document.getElementById("ass"+(j-1)).value;
			for(var k=1;k<len;k++)
			{
				var val2=Number(document.getElementById("lia"+(k)).value);
				var val22=Number(document.getElementById("ass"+(k)).value);
					if(val1==val2)
					{
						sta1++;
						if(sta1==2)
						{
							alert("Order is Reapting");
							stat1=1;
							break;
						}	
					}
					if(val1==val22)
					{
						sta2++;
						if(sta2==2)
						{
							alert("Order is Reapting");
							stat2=1;
							break;
						}	
					}
			}	
		}
		if(stat1==1 || stat2==1)
			document.form.sta.value=0;
		else
		{
			var msg=confirm('Do You Want To Save?');
			if(msg)
				document.form.sta.value=1;
			else
			{
				alert("You Have Cancled");
				document.form.sta.value=0;
			}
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
					<font color="white" size="5">BALANCESHEET DESIGN</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" method="POST" action="<?php $_PHP_SELF ?>" method="POST" id="form1"
 onsubmit="return message();">
<table  border="3" style="width:40%;margin-left:5%;">
<tr bgcolor="#303030">
<td style="width:45%"><center><font color="white">Head List</td>
<td><center><font color="white">Liabilities order</td>
<td style="width:45%;border-left:3px solid #000;"><center><font color="white">Head List</td>
<td><center><font color="white">Assets order</td>
</tr>
<?php
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
$sql="select head,liaord,assord from balancesheetdesign";
$res=mysqli_query($con,$sql);
$row=mysqli_num_rows($res);
if($row>0)
{
	$i=1;
	while($rec=mysqli_fetch_array($res))
	{
		echo '<tr><td><input style="border-radius: 0px;" type="text" name="heanam'.$i.'" id="heanam'.$i.'" size="20" value="'.$rec[0].'" readonly/></td>
		<td><center><input style="border-radius: 0px;" type="text" name="lia'.$i.'" id="lia'.$i.'" size="5" value="'.$rec[1].'"
		autocomplete="off" onkeyup="checkno(this)"/></td>
		
		<td style="border-left:3px solid #000;"><input style="border-radius: 0px;" type="text"  size="20" value="'.$rec[0].'" readonly/></td>
		<td><center><input style="border-radius: 0px;" type="text" name="ass'.$i.'" id="ass'.$i.'" size="5" value="'.$rec[2].'"
		autocomplete="off" onkeyup="checkno(this)"/></td>
		</tr>';
		$i++;
	}
	////////////ADDING OTHER HEADS//////////////////////
	$sql2="select heanameng from createotherhead where bracod='".$_SESSION['branchcode']."' order by heanameng";
	$res2=mysqli_query($con,$sql2);
	while($rec2=mysqli_fetch_array($res2))
	{
		$res=mysqli_query($con,$sql);
		$comsta=0;
		while($rec=mysqli_fetch_array($res))
		{
			if(strcasecmp($rec2[0],$rec[0])==0)
			{
				$comsta=1;
				break;
			}	
		}
		if($comsta==0)
		{
			echo '<tr><td><input style="border-radius: 0px;" type="text" name="heanam'.$i.'" id="heanam'.$i.'" size="20" value="'.$rec2[0].'" readonly/></td>
			<td><center><input style="border-radius: 0px;" type="text" name="lia'.$i.'" id="lia'.$i.'" size="5" value="'.$i.'"
			autocomplete="off" onkeyup="checkno(this)"/></td>
			
			<td style="border-left:3px solid #000;"><input style="border-radius: 0px;" type="text"  size="20" value="'.$rec2[0].'" readonly/></td>
			<td><center><input style="border-radius: 0px;" type="text" name="ass'.$i.'" id="ass'.$i.'" size="5" value="'.$i.'"
			autocomplete="off" onkeyup="checkno(this)"/></td>
			</tr>';
			$i++;
		}
	}
	echo '<input type="hidden" value="'.$i.'" name="len">';
}
else
{
	//Fetching a Heads from masterheads//////////////////////////////
	$sql1="select heanameng from masterhead order by idno";
	$res1=mysqli_query($con,$sql1);
	if($res1)
	{
		$i=1;
		while($rec1=mysqli_fetch_array($res1))
		{
			echo '<tr><td><input style="border-radius: 0px;" type="text" name="heanam'.$i.'" id="heanam'.$i.'" size="20" value="'.$rec1[0].'" readonly/></td>
			<td><center><input style="border-radius: 0px;" type="text" name="lia'.$i.'" id="lia'.$i.'" size="5" autocomplete="off" onkeyup="checkno(this)"/></td>
			
			<td style="border-left:3px solid #000;"><input style="border-radius: 0px;" type="text"  size="20" value="'.$rec1[0].'" readonly/></td>
			<td><center><input style="border-radius: 0px;" type="text" name="ass'.$i.'" id="ass'.$i.'" size="5" autocomplete="off" onkeyup="checkno(this)"/></td>
			</tr>';	
			$i++;
		}
	}
	////////////Fetching a Heads From Other Tran///////////////
	$sql2="select heanameng from createotherhead where bracod='".$_SESSION['branchcode']."' order by heanameng";
	$res2=mysqli_query($con,$sql2);
	if($res2)
	{
		while($rec2=mysqli_fetch_array($res2))
		{
			echo '<tr><td><input style="border-radius: 0px;" type="text" name="heanam'.$i.'" id="heanam'.$i.'" size="20" value="'.$rec2[0].'" readonly/></td>
			<td><center><input style="border-radius: 0px;" type="text" name="lia'.$i.'" id="lia'.$i.'" size="5" autocomplete="off" onkeyup="checkno(this)"/></td>
		
			<td style="border-left:3px solid #000;"><input style="border-radius: 0px;" type="text"  size="20" value="'.$rec2[0].'" readonly/></td>
			<td><center><input style="border-radius: 0px;" type="text" name="ass'.$i.'" id="ass'.$i.'" size="5" autocomplete="off" onkeyup="checkno(this)"/></td>
			</tr>';
			$i++;			
		}
		echo '<input type="hidden" value="'.$i.'" name="len">';
	}
}
?>
</table>

<input type="hidden" name="sta" />
<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button type="reset" class="btn btn-info btn-lg" style="width:150px;height:45px;font-size:18px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="width:150px;height:45px;font-size:18px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center>

</form>
</div>
</div>
</div>
</center>
</body>
</html>