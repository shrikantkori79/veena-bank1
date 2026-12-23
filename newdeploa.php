<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
 else
{
	
	if((!empty($_POST["loanum"]))  && ($_POST["sta"]==1))
  {
	 //echo "<script> alert(\"$_POST['sta']\");</script>"; 
	
	  $clodat="1986-01-01";
	/* if($_POST['typofdep']==1)
		$_POST['typofdep']="Term Deposite";
	else if($_POST['typofdep']==2)
		$_POST['typofdep']="Fixed Deposite";
	else if($_POST['typofdep']==3)
		$_POST['typofdep']="SB Deposite";
	else if($_POST['typofdep']==4)
		$_POST['typofdep']="pigmy Deposite";
	else if($_POST['typofdep']==5)
		$_POST['typofdep']="Recurring Deposite"; */
	
	//////////Checking Loan No already Created or not//////////////////////////////
		$sql1="select loanum from depositeloannew where bracod='".$_SESSION["branchcode"]."' and typofloa='".$_POST['typofloa']."'
		and loanum='".$_POST['loanum']."' and loahea='".$_POST['typofdep']."'";
		 $result1=mysqli_query($con,$sql1);
		 $row=mysqli_num_rows($result1);
		 if($row>0)
		 {
			 $sql2="select max(loanum) from depositeloannew where typofloa='".$_POST['typofloa']."'
				and bracod='".$_SESSION['branchcode']."' and loahea='".$_POST['typofdep']."'";
				$result2=mysqli_query($con,$sql2);
				$rec2=mysqli_fetch_array($result2);
				$loanum=$rec2[0]+1;
				 echo "<script> alert('This Loan No is already created so Loan No Has Been Changed to $loanum')</script>";
			 $_POST['loanum']=$rec2[0]+1;
		 }
		///////////////////////////////////////////////////////////////////////////////////////////
		
	$sql="insert into depositeloannew(loahea,typofloa,loanum,loadat,cusid,
	sur1,sur2,sur3,dirnam,posloa,sanloa,loaper,intper,panintper,clodat,bracod)
	values('".$_POST['typofdep']."','".$_POST['typofloa']."',
	'".$_POST['loanum']."','".$_POST['loadat']."','".$_POST['cusid']."',
	'".$_POST['sur1']."','".$_POST['sur2']."','".$_POST['sur3']."'
	,'".$_POST['dirnam']."','".$_POST['posloa']."','".$_POST['sanloa']."',
	'".$_POST['loaper']."','".$_POST['intper']."','".$_POST['panint']."',
	'".$clodat."','".$_SESSION['branchcode']."')";
	//echo $sql;

	$result=mysqli_query($con,$sql);
	if($result)
	{
		echo "<script> alert('Deposit Loan Created Successfully');</script>";
		//echo "<script> window.location.href='newdeploa.php';</script>";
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
<!----<script src="name&idfetch.js"></script>--->
<!---<script src="directorverify.js"></script>-->
<script>
window.onload=function(e){
	 window.history.forward(0);
	 document.form.loadat.focus();
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
var data;
var select;
function printdep(dep)
{
	var xmlhttp=newobject();
	var table1=document.getElementById("table1");
	var rowcount1=table1.rows.length;
	//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var table1=document.getElementById("table2");
	var rowcount1=table1.rows.length;
	//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	document.form.cusnam.value=0;
	document.form.loanum.value="";
	document.form.cusid.value=0;	
	document.form.totdep.value="";
	document.form.posloa.value="";	
	select=document.getElementById("typofloa");
	select.options.length=0
	select.options[select.options.length] = new Option("");	
			  if(xmlhttp && dep)
			 { 
				 xmlhttp.open("GET","depfetch.php?dep="+dep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4) 
					{
					    if(xmlhttp.responseText)
						{
							 data=xmlhttp.responseText.split("||");
							var options="";
							document.form.typofloa.value="";
							for(var i=0;i<=(data.length)-2;i=i+1)
							{
								select.options[select.options.length] = 
								new Option(data[i],data[i]);
								//document.form.loanum.value=data[i];	
							}	
						} 
					}
				}	
			}
					xmlhttp.send(null);
}
var xmlhttp=newobject();
var loanum;
function printdepnum(loano)
{
	document.form.loanum.value="";
			if(xmlhttp && loano)
			{ 
				 xmlhttp.open("GET","depnumfetch.php?loano="+loano,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							document.form.loanum.value=xmlhttp.responseText;
							loanum=xmlhttp.responseText;
						}
						else
						{
							alert("Loan Number not exist");
							document.form.loanum.value="";
						} 
					}
				}
				xmlhttp.send(null);
		}
}
var loaint=0;
var intper=0;
var panint=0;
function printcusnam(cusid)
{
	var typofdep=document.form.typofdep.value;
	var typofloa=document.form.typofloa.value;
	//alert(typofloa)
	//document.form.cusnam.value="";
	document.form.posloa.value="";
	
		var table2=document.getElementById("table2");
							var rowcount2=table2.rows.length;
							//Clearing the Table Values
							var i=1;
							for (var k=1;k<=rowcount2-1;k++)
							{
								table2.deleteRow(k);
							}
							document.form.totdep.value="";
	if(xmlhttp && cusid && typofdep && typofloa)
	{ 
				 xmlhttp.open("GET","depositfetch.php?cusid="+cusid+"&typofdep="+
				 typofdep+"&typofloa="+typofloa,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						//alert(xmlhttp.responseText);
						var data1=xmlhttp.responseText.split("||");	
						//alert(data1[5])					
									
				       if(xmlhttp.responseText)
					   {
						   var table1=document.getElementById("table1");
							var rowcount1=table1.rows.length;
							//Clearing the Table Values
							var j=1;
							for (var i=1;i<=rowcount1-1;i++)
							{
								table1.deleteRow(j);
							}
							document.form.cusnam.value=data1[0];
							if(data1[4]=="null")
							{
								alert("No deposites for this Account");
							}
							
							else
							{
								//Displaying loan%,Loan_int%,Pan_int%
								loaint=data1[1];
								document.form.loaper.value=data1[1];
								//alert(data1[5])
								if(data1[2] && data1[4])
								{
									intper=Number(data1[2])+Number(data1[4]);;
									/*  alert(data1[2]);
									alert(data1[4]);  */
									document.form.intper.value=intper;
								}
								if(data1[3])
								{
									panint=data1[3];
									document.form.panint.value=data1[3];
								}
								//alert(data1[6]);
								var data=new Array();
								data=JSON.parse(data1[5]);
								
								var color=new Array();
								color=JSON.parse(data1[6]);
					     
								var table=document.getElementById("table1");
								var rowcount=table.rows.length;
								var cnt1=1;
								for(var i=0;i<data.length;i++)
								{
									if(!data[i][6])
										data[i][6]=0;
									if(!data[i][1])
										data[i][1]=0;
									if(!data[i][4])
										data[i][4]=0;
									var row=table.insertRow(i+1);
									//coloring whole row if is already taken loan this deposit
									if(color[i]==1)
									row.style.backgroundColor="red";
									var cell11=row.insertCell(0);
									cell11.innerHTML=cnt1;
									var cell22=row.insertCell(1);
									cell22.innerHTML=data[i][0];
									var cell33=row.insertCell(2);
									cell33.innerHTML=data[i][1];
									var cell44=row.insertCell(3);
									cell44.innerHTML=data[i][2];
									var cell55=row.insertCell(4);
									cell55.innerHTML=data[i][3];
									var cell66=row.insertCell(5);
									cell66.innerHTML=data[i][4];
									var cell77=row.insertCell(6);
									cell77.innerHTML=data[i][5];
									var cell88=row.insertCell(7);
									cell88.innerHTML=data[i][6];
									cnt1++;
								}
	//coping Row from Table1 to Table2
	var rows=document.getElementById("table1").rows;
	var table2=document.getElementById("table2");
	var rows1;
	var totdep=0;
for(var i=1;i<rows.length;i++)
{
		var slno=1;
		rows[i].i=i;
	if(color[i-1]==0)
	{
		rows[i].onclick=function()
		{
			var msg=confirm('Do You Want To Select This Account For Loan?');
			if(msg)
			{	
				//NOT TO DUPLICATE RECORD IN 2ND Table
				var table22=document.getElementById("table2");
				var rowcount22=table22.rows.length;
				//alert(rowcount22)
				var t=0; 
				 if((rowcount22>1))
				{
					for(var k=1;k<=rowcount22-1;k++)
					{
						//alert("k="+k)
						//var t2=table22.rows[k].cells[1].innerHTML;
						
						if(table22.rows[k].cells[1])
						{
							//alert("t2="+t2)
							//alert(table1.rows[this.i].cells[1].innerHTML)
						//alert(table22.rows[this.k].cells[1].innerHTML)
							if((table1.rows[this.i].cells[1].innerHTML==table22.rows[k].cells[1].innerHTML) && 
							(table1.rows[this.i].cells[2].innerHTML==table22.rows[k].cells[2].innerHTML) )
							{
								t=1;
								break;
							}
						}
					}
				} 
			//checking the cernum aleready exist in depositloanfledgedetail
			 if(t==1)
				alert("This Deposit Already Added To The List");
			else
			{ 
				var newrow=table2.insertRow(table2.rows.length);
				var newcell1=newrow.insertCell(0);
				newcell1.innerHTML=slno;
		
				for(var j=1;j<table1.rows[0].cells.length;j++)
				{
					var newcell=newrow.insertCell(j);
					var newtext=document.createTextNode(table1.rows[this.i].cells[j].innerHTML);
					newcell.appendChild(newtext);
					//coloring whole row
					//newcell.style.backgroundColor="red";
					if(j==3)
						totdep=totdep+Number(table1.rows[this.i].cells[j].innerHTML);
					//table2.append(rows[i]);
				}
				slno++;
			}
				
				//Remove Row from Table2
	rows1=document.getElementById("table2").rows;	
	//alert(rows1.length);
	for(var k=1;k<rows1.length;k++)
	{
		rows1[k].k=k;
		rows1[k].onclick=function(e)
		{
			//alert(rows1[0].cells.length);
			var msg=confirm('Do You Want Remove?');
			if(msg)
			{
				totdep=totdep-Number(rows1[this.k].cells[3].innerHTML);
				for(var j=0;j<rows1[0].cells.length;j++)
				{
				//alert(rows1[this.k].rowIndex);
				//table2.deleteRow(this.k);
					//Deleting Cells
					rows1[this.k].deleteCell(this.j);
				}
				//slno--;
				document.form.totdep.value=totdep;
			}
			else
				alert("You have cancled");
		}
	}
	document.form.totdep.value=totdep;
			}
			else
				alert("You have cancled");
		}
	}
	}
	
							}
					}
				}
			  }
		xmlhttp.send(null);
	}
}
function printcusid(cusnam)
{
	document.form.cusid.value="";
	if(xmlhttp && cusnam)
			{ 
				 xmlhttp.open("GET","intnumfetch.php?intnam="+cusnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						//alert(xmlhttp.responseText)
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.cusid.value=data[0];
					   }
						else
						{
							//alert("No Such Customer exist");
							document.form.cusid.value="";
						}
						var cusid=document.form.cusid.value;
							printcusnam(cusid);
					}
				}
				xmlhttp.send(null);
			}

}
function printsur1(cusnam)
{
	document.form.sur1.value="";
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
						document.form.sur1.value=data[0];
					   }
					else
					{
						//alert("No Such Surity Name Found");
						document.form.sur1.value="";
						document.form.surnam1.focus();
						document.form.surnam1.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printsurnam1(cusid)
{
	document.form.surnam1.value="";
			if(xmlhttp && cusid)
			{ 
				 xmlhttp.open("GET","intnamfetch.php?cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.surnam1.value=data[0];
					   }
					else
					{
						//alert("No Such Surity Id Found");
						document.form.sur1.value="";
						document.form.sur1.focus();
						document.form.surnam1.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printsur2(cusnam)
{
	document.form.sur2.value="";
			if(xmlhttp&& cusnam)
			{ 
				 xmlhttp.open("GET","intnumfetch.php?intnam="+cusnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.sur2.value=data[0];
					   }
					else
					{
						//alert("No Such Surity Name Found");
						document.form.sur2.value="";
						document.form.surnam2.focus();
						document.form.surnam2.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printsurnam2(cusid)
{
	document.form.surnam2.value="";
			if(xmlhttp && cusid)
			{ 
				 xmlhttp.open("GET","intnamfetch.php?cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.surnam2.value=data[0];
					   }
					else
					{
						//alert("No Such Surity Id Found");
						document.form.sur2.value="";
						document.form.sur2.focus();
						document.form.surnam2.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printsur3(cusnam)
{
	document.form.sur3.value="";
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
						document.form.sur3.value=data[0];
					   }
					else
					{
						//alert("No Such Surity Name Found");
						document.form.sur3.value="";
						document.form.surnam3.focus();
						document.form.surnam3.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printsurnam3(cusid)
{
	document.form.surnam3.value="";
			if(xmlhttp && cusid)
			{ 
				 xmlhttp.open("GET","intnamfetch.php?cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.surnam3.value=data[0];
					   }
						else
						{
							//alert("No Such Surity Id Found");
							document.form.sur3.value="";
							document.form.sur3.focus();
							document.form.surnam3.value="";
						}
					}
				}
				xmlhttp.send(null);
			}
}
function fledgeinsert()
{
	var table=document.getElementById("table2");
	var rowcount=table.rows.length;
	//var colcount=table.rows[0].cells.length;
	
	/* if(rowcount<=1)
	{
		document.form.hidden.value=0;
		document.form.loanum.value="";
		document.form.loanum.focus();
	} */
 if(rowcount>1)
{
	// document.form.hidden.value=1;
	var array=new Array(rowcount-2);
	for (var t=0;t<=rowcount-2;t++)
		array[t]=new Array(3);
	for (var i=1;i<=rowcount-1;i++)
	{
		var t=1;
		for(var x=1;x<=3;x++)
		{
		    array[i-1][x-1]=table.rows[i].cells[t].innerHTML;
			if(x==2)
				t=t+5;
			else
				t=t+1;
		}
	}
	var st;
 var msg=confirm("Do You Want To Save?");
if(msg)	
{
	if(xmlhttp)
		{
			var loahea=document.form.typofdep.value;
			var typofloa=document.form.typofloa.value;
			var loanum=document.form.loanum.value;
			 var arr=JSON.stringify(array);
			xmlhttp.open("GET","fledgeinsert.php?array="+arr+"&loahea="+loahea+
			"&typofloa="+typofloa+"&loanum="+loanum,true);									
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					 if(xmlhttp.responseText=="inserted")
					 {
						alert("Fledge Successfully!");
						
							//document.form.sta.value=1;
							//alert(document.form.sta.value);
					 }					
					else 
					{
						alert(xmlhttp.responseText);
					}					
				}
			}  
			xmlhttp.send(null); 
		}
		document.form.sta.value=1;
}
else
{
	alert("You Have Cancled");
	document.form.sta.value=2;
}

}
}
function loafun(val)
{
	var loahea=document.form.typofdep.value;
	var typofloa=document.form.typofloa.value;
	if(isNaN(val))
	{
		alert('Alphabates are not Allloowed');
		if(loaint && loahea && typofloa)
		document.form.loaper.value=loaint;
		else
		document.form.loaper.value="";
		document.form.loaper.focus();
	}
	document.form.posloa.value=
	Math.round((document.form.loaper.value*document.form.totdep.value)/100);
}
function intfun(val)
{
	if(isNaN(val))
	{
		alert('Alphabates are not Allloowed');
		if(intper && loahea && typofloa)
		document.form.intper.value=intper;
		else
		document.form.intper.value="";
		document.form.intper.focus();
	}
}
function panfun(val)
{
	if(isNaN(val))
	{
		alert('Alphabates are not Allloowed');
		if(panint && loahea && typofloa)
		document.form.panint.value=panint;
		else
		document.form.panint.value="";	
		document.form.panint.focus();
	}
}
function checkloanum(lno)
{
	var typofloa=document.form.typofloa.value;
	if(isNaN(document.form.loanum.value))
	{
		alert("Alphabates are not allowed");
		if(loanum && typofloa)
		document.form.loanum.value=loanum;
		else
		document.form.loanum.value="";	
		document.form.loanum.focus();
	}
}
function verify(lnum)
{
	var typofloa=document.form.typofloa.value;
		
		if(xmlhttp && typofloa)
			{ 
				 xmlhttp.open("GET","deploanumverify.php?lnum="+lnum+
				 "&typofloa="+typofloa,true);
				 
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				//alert(xmlhttp.responseText);
				       if(xmlhttp.responseText=="match")
					   {
							alert("Loan Number Already Created");
							document.form.loanum.value=loanum;
							document.form.loanum.focus();
					   }
					}
				}
				xmlhttp.send(null);
			}
}
function checksanloa(sanamo)
{
	if(isNaN(sanamo))
	{
		alert("Alphabates Are Not Allowed");
		document.form.sanloa.value=0;
		document.form.sanloa.focus();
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
					<font color="white" size="5">NEW DEPOSIT LOAN</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	

<form name="form" id="form" action="<?php $_PHP_SELF ?>"  method="POST" 
onsubmit="return fledgeinsert();"> 
<table style="width:83%;">
<tr>
<td style="vertical-align:top">
<font color="red">*</font><font color="white">Loan Date</font><br>
<input type="date" name="loadat" value="<?php echo $_SESSION['logdate'];?>" style="width:175px" readonly /> 
</td>
<td >
<input type="hidden" name="sta" />
<font color="white">Type of Deposit</font><br>
<select name="typofdep"  onfocusout="printdep(this.value)" required style="width:250px;height:30px" >
<option></option>
<option value="1">TERM DEPOSITE</option>
<option value="2">FIXED DEPOSITE</option>
<option value="3">PIGMY DEPOSITE</option>
<option value="4">RECCURING DEPOSITE</option>
</select></td>

<td ><font color="red">*</font><font color="white">Type of Loans</font><br>
<select name="typofloa" id="typofloa" required autocomplete="off" style="width:180px;height:30px" 
onfocusout="printdepnum(this.value)">
<option></option>
</select>
</td>
<td><font color="red">*</font><font color="white">Loan Number</font><br>
<input type="text" name="loanum" onchange="verify(this.value)" required autocomplete="off"
onkeyup="checkloanum(this.value)" size="15px"/>
<!--- <input type="hidden" name="hidden" /> -->
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td ><font color="red">*</font><font color="white">Director Name</font><br>
<?php
$enddat="1980-01-01";
$sql2="select dirnameng from masterdirector where bracod='".$_SESSION["branchcode"]."'
and enddat='".$enddat."' order by dirnameng";
$result2=mysqli_query($con,$sql2);
$row=mysqli_num_rows($result2);
if($result2)
{
	echo'<select name="dirnam" id="dirnam" required style="height:30;width:150">';
	echo '<option></option>';
		while($res2=mysqli_fetch_array($result2))
		{
			echo'<option>'.$res2[0].'</option>';
		}
		echo'</select>';
}
?>
</td>
<td>
<font color="red">*</font><font color="white">Customer Id/Name</font><br>
<?php
include 'cusid.php';
include 'cusnam.php';
?>
</td>

<td><font color="red">*</font><font color="white">1st Surity ID</font><br>
<?php
$sql12="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result12=mysqli_query($con,$sql12);
$row=mysqli_num_rows($result12);
if($result12)
{
	echo '<select  name="sur1" id="cusidlist" onchange="printsurnam1(this.value)" required style="height:30;width:170">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res12=mysqli_fetch_array($result12))
		{
			echo'<option>'.$res12[0].'</option>';
		}
		echo'</select>';
   }
}
?></td>
<td><font color="red">*</font><font color="white">1st Surity Name</font><br>
<?php
$sql13="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result13=mysqli_query($con,$sql13);
$row=mysqli_num_rows($result13);
if($result13)
{
	echo '<select  name="surnam1" id="cusnamlist" onchange="printsur1(this.value)" required style="height:30;width:170">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res13=mysqli_fetch_array($result13))
		{
			echo'<option>'.$res13[0].'</option>';
		}
		echo'</select>';
   }
}
?></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font><font color="white">2nd Surity ID</font><br>
<?php
$sql12="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result12=mysqli_query($con,$sql12);
$row=mysqli_num_rows($result12);
if($result12)
{
	echo '<select  name="sur2" id="cusidlist" onchange="printsurnam2(this.value)" required style="height:30;width:160">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res12=mysqli_fetch_array($result12))
		{
			echo'<option>'.$res12[0].'</option>';
		}
		echo'</select>';
   }
}
?></td>
<td><font color="red">*</font><font color="white">2nd Surity Name</font><br>
<?php
$sql13="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result13=mysqli_query($con,$sql13);
$row=mysqli_num_rows($result13);
if($result13)
{
	echo '<select  name="surnam2" id="cusnamlist" onchange="printsur2(this.value)" required style="height:30;width:240">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res13=mysqli_fetch_array($result13))
		{
			echo'<option>'.$res13[0].'</option>';
		}
		echo'</select>';
   }
}
?></td>

<td><font color="red">*</font><font color="white">3rd Surity ID</font><br>
<?php
$sql12="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result12=mysqli_query($con,$sql12);
$row=mysqli_num_rows($result12);
if($result12)
{
	echo '<select name="sur3" id="cusidlist" onchange="printsurnam3(this.value)" required style="height:30;width:170">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res12=mysqli_fetch_array($result12))
		{
			echo'<option>'.$res12[0].'</option>';
		}
		echo'</select>';
   }
}
?></td>
<td><font color="red">*</font><font color="white">3rd Surity Name</font><br>
<?php
$sql13="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result13=mysqli_query($con,$sql13);
$row=mysqli_num_rows($result13);
if($result13)
{
	echo '<select name="surnam3" id="cusnamlist" onchange="printsur3(this.value)" required style="height:30;width:170">';
	echo'<option></option>';
	if ($row>0)
   {
		while($res13=mysqli_fetch_array($result13))
		{
			echo'<option>'.$res13[0].'</option>';
		}
		echo'</datalist>';
   }
}
?></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>

<tr bgcolor="gray">
<td colspan="2" style="vertical-align:top">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <b style="font-size:20px">List of Deposits
</b><table id="table1"  name="table1" border="2" cellspacing="2" cellpadding="2" class="blanktable" width="400px" 
style="cursor:hand">
<tr bgcolor="#C0C0C0">
<td><b>SL.No </td>
<td><b>Acc No </td>
<td><b>Cer No</td>
<td><b>Dep Amt</td>
<td><b>Dep Date</td>
<td><b>Mat Amt</td>
<td><b>Mat Date</td>
<td><b>Agent No</td>
</tr>
</table>
<br>
<font color="white"><b >Click On Deposit Above to Fledge For Loan</font>
</td>

<td colspan="2" style="vertical-align:top">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <b style="font-size:20px">Selected Deposit for Loan
</b><table id="table2" border="2" cellspacing="2" cellpadding="2" class="blanktable" width="400px" 
style="cursor:hand">
<tr bgcolor="#C0C0C0">
<td><b>SL.No </td>
<td><b>Acc No </td>
<td><b>Cer No</td>
<td><b>Dep Amt</td>
<td><b>Dep Date</td>
<td><b>Mat Amt</td>
<td><b>Mat Date</td>
<td><b>Agent No</td>
</tr>
</table>
<br>
<font color="white"><b>Cancel Selected Deposits</font>
</td>
</tr>

<tr>
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>

<tr>
<td colspan="3">
<fieldset style="width:80%">
<legend align="center" style="font-size:20px">Loan Details</legend>
<font color="red">*</font>Total Deposit &nbsp; &nbsp; &nbsp; &nbsp; 
<font color="red">*</font>Possible Loan &nbsp; &nbsp; &nbsp; &nbsp;
<font color="red">*</font>Sanction Loan<br>
<input type="text" name="totdep" size="10" readonly required />&nbsp;&nbsp;
<input type="text" name="posloa" size="10" 
onfocus="this.value=Math.round((document.form.loaper.value*document.form.totdep.value)/100)"readonly required />&nbsp;&nbsp;
<input type="text" name="sanloa" size="10"  required onkeyup="checksanloa(this.value)"
onfocusout="if(Number(document.form.sanloa.value)>Number(document.form.posloa.value))
{
	alert('Sanction Amount Should Not Be Greater Than Possible Loan');
	document.form.sanloa.value='';
}
"/><br><br>

 <font color="red">*</font>Loan% &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<font color="red">*</font>Interest% &nbsp; &nbsp; 
<font color="red">*</font>Panel Interest%<br>
<input type="text" name="loaper" size="5" onkeyup="loafun(this.value)" required />&nbsp; &nbsp;
<input type="text" name="intper" size="5" onkeyup="intfun(this.value)" required />&nbsp; &nbsp;
<input type="text" name="panint" size="5" onkeyup="panfun(this.value)" required />
</fieldset>
</td>
<td ><center><br>
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button><br><br>
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick="document.getElementById('form').reset();
var table1=document.getElementById('table1');
	var rowcount1=table1.rows.length;
	
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var table1=document.getElementById('table2');
	var rowcount1=table1.rows.length;
	
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	select1=document.getElementById('typofloa');
	select1.options.length=0;
	document.form.loadat.focus();	 
">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button><br><br>
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</center><br>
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