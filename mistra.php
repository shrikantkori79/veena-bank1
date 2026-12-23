<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
else
{
	if((!empty($_POST['vounum'])) && ($_POST["sta"]==1))
	{
		if(!empty($_POST['nar']))
			$nar=$_POST['nar'];
		else
			$nar=0;
		
		if (empty($_POST['chenum']))
			$opechenum=0;
		else
			$opechenum=$_POST['chenum'];
		$opevounum=$_POST["vounum"];
		
		$traaccnum=0;
		$trato1=0;
		if($_POST['traby']==1)
		$trato1="Cash";
		else if($_POST['traby']==2)
		$trato1=$_POST['chenum'];
		else if($_POST['traby']==3)
		{
			$trato1=$_POST['trato'];
			$traaccnum=$_POST['traaccnum'];
			$chenum=0;
			$debit=0;
			$traby=3;
		////////////////////////////////////Passing Officer///////////////////////////////////////
		if($_SESSION["allpasoffper"]==1)
		{
			/* $sql="insert into temp_sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
			values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debit."',
			'".$_POST['totvouamo']."','".$traby."','".$nar."','".$_POST['tradat']."',
			'".$_POST['vounum']."','".$chenum."','".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
			$result=mysqli_query($con,$sql); */
		}
		else
		{
			$sql="insert into sbtra(typofsb,accnum,debit,credit,traby,nar,dat,vounum,chenum,creusenam,bracod)
			values('".$_POST['trato']."','".$_POST['traaccnum']."','".$debit."',
			'".$_POST['totvouamo']."','".$traby."','".$nar."','".$_POST['tradat']."',
			'".$_POST['vounum']."','".$chenum."','".$_SESSION["username"]."','".$_SESSION["branchcode"]."')";
			$result=mysqli_query($con,$sql);
			if($result)
			echo "<script> alert('Transfered Successfully');</script>";
			else
			{
				$error=mysqli_error($con);
				echo "<script> alert(\"$error\");</script>";
			}
		}
		
	}
	
	$traamo=$_POST['totvouamo'];
	
	
	$sql11="select heanameng,heanamkan from masterhead where idno='2'";
$result11=mysqli_query($con,$sql11);
$res11=mysqli_fetch_array($result11);

////////////////////////////////////Passing Officer///////////////////////////////////////
$ide=0;
$passta=1;
	if($_SESSION["allpasoffper"]==1)
	{
		$sql1="insert into temp_mistransaction(typofterm,casdat,accnum,cernum,stadat,enddat,traby,trato,
		traamo,traaccnum,nar,bracod,chenum,vounum,creusenam,cusnam) values('".$_POST['typofterdep']."','".$_POST['tradat']."',
		'".$_POST['accnum']."','".$_POST['cernum']."','".$_POST['insstadat']."','".$_POST['inslasdat']."',
		'".$_POST['traby']."','".$trato1."','".$traamo."','".$traaccnum."','".$nar."',
		'".$_SESSION['branchcode']."','".$opechenum."','".$opevounum."','".$_SESSION['username']."','".$_POST['cusnam']."')";
		$result1=mysqli_query($con,$sql1);
		///////////////////Selecting a max idno of passing officer table//////////////////////////
		$sql2="select max(idno) from temp_mistransaction where bracod='".$_SESSION['branchcode']."'";
		$result2=mysqli_query($con,$sql2);
		$rec=mysqli_fetch_array($result2);
		if($rec[0]!=null)
			$ide=$rec[0];
		////////////////////////////////////////////////////////////////////////////////////////////
		if($result1)
			echo "<script>alert('Transaction Is Passed to Passing Officer');</script>";
	}
	else
	{
		$passta=3;		
		$sql1="insert into mistransaction(typofterm,casdat,accnum,cernum,stadat,enddat,traby,trato,
		traamo,traaccnum,nar,bracod,chenum,vounum) values('".$_POST['typofterdep']."','".$_POST['tradat']."',
		'".$_POST['accnum']."','".$_POST['cernum']."','".$_POST['insstadat']."','".$_POST['inslasdat']."',
		'".$_POST['traby']."','".$trato1."','".$traamo."','".$traaccnum."','".$nar."',
		'".$_SESSION['branchcode']."','".$opechenum."','".$opevounum."')";
		$result1=mysqli_query($con,$sql1);
		if($result1)
			echo "<script> alert('MIS Withdrawal is Successfully');</script>";
	}

	
	if($result1)
	{
		//echo "<script> alert('MIS Withdrawal is Successfully');</script>";
		///////////Inserting into Casher Table//////////////////////////////////
		$amo=0;
		$_POST['typofterdep']=$_POST['typofterdep']." MIS ";
		if($_POST['traby']==1)	//Cash
		{
			$sql1="INSERT INTO `casher_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
			`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
			`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`voutyp`) VALUES
			('".$_POST['tradat']."',2,'".$_POST['typofterdep']."',0,'".$_POST['accnum']."','".$_POST['cernum']."',2,
			0,0,0,'".$amo."',0,0,0,'".$traamo."',0,'".$opevounum."',
			'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
			,'".$ide."','".$passta."',5)";
			$result1=mysqli_query($con,$sql1);
		}
		else	///////////Inserting into Contra Table//////////////////////////////////
		{
				$sql1="INSERT INTO `contra_tran`(`dat`, `heanam`, `hedtyp`, `agenum`, `accnum`, `cernum`, `tratyp`,
				`entfee`, `sercha`, `misc`, `amo`, `intamo`, `panamo`, `sbamo`, `misamo`, `comamo`, `vounum`, `bracod`,
				`creusenam`, `cusnam`, `nar`,`ide`,`sta`,`sbtyp`, `sbaccnum`,`traby`,`chenum`,`voutyp`) VALUES
				('".$_POST['tradat']."',2,'".$_POST['typofterdep']."',0,'".$_POST['accnum']."','".$_POST['cernum']."',2,
					0,0,0,'".$amo."',0,0,0,'".$traamo."',0,'".$opevounum."',
					'".$_SESSION["branchcode"]."','".$_SESSION["username"]."','".$_POST['cusnam']."','".$nar."'
					,'".$ide."','".$passta."'
				,'".$trato1."','".$traaccnum."','".$_POST['traby']."','".$opechenum."',5)";
				$result1=mysqli_query($con,$sql1);
		}
	///////////////////////////////////////////////////////////////////////////////////////////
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
<script src="termcernofun.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script>
var xmlhttp=newobject();
 //OnWindow Load Check Num Box hidden
 window.onload=function(e){
	 var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden"; 
/* var table=document.getElementById("table");
	table.style.visibility="hidden"; */	
	window.history.forward(0);
	document.form.tradat.focus();
	////Date lock Check
	if(sessionStorage.getItem("datelockstatus")==1)
		document.getElementById("dat").readOnly=true;
	else if(sessionStorage.getItem("datelockstatus")==0)
		document.getElementById("dat").readOnly=false;
   };
   document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
   var select1;
   var select2;
   var select3;
   var cusid;
function printbox()
{
	var chenum=document.getElementById("chenum");
	chenum.style.visibility="visible";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden"; 
}
function hidebox()
{
	var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden";
		//document.form.nar.focus();
}
function hidebox1()
{
	var chenum=document.getElementById("chenum");
	chenum.style.visibility="hidden";
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="visible";
	  var accno=document.getElementById("accno");
	accno.style.visibility="visible"; 
	
}
function printaccnumandoff(typofterdep)
{	
	var deptyp=2;
	document.form.cusnam.value="";
	document.form.cusid.value="";
	empty();
	if(xmlhttp && deptyp && typofterdep)
			{ 
				 xmlhttp.open("GET","miscuslisfetch.php?typofterdep="+typofterdep+
				 "&deptyp="+deptyp,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						select3= document.getElementById("cernum");
						select3.options.length=0;
						
						  select2=document.getElementById("accnum");
							select2.options.length=0
							select2.options[select2.options.length] = new Option("");
							//alert(xmlhttp.responseText);
							var  data=xmlhttp.responseText.split("||");
				        if(xmlhttp.responseText)
						{
							//var t=0;
							//var selarr=new Array();
							for(var i=0;i<=(data.length)-2;i++)
							{
								//selarr[t]=data[i]+"->"+data[i+1];
								//t++;
								select2.options[select2.options.length] = new Option(data[i],data[i]);
								//data[i+2];
							}
							/* selarr.sort((a,b)=>a.localeCompare(b));
							 for(var k=0;k<(selarr.length);k++)
							{
								select1.options[select1.options.length] = new Option(selarr[k],selarr[k]);
							} */
						}
					}
				}
				xmlhttp.send(null);
		}
}
/* function printaccnumandnam(cuslis)
{
	if(cuslis)
	{
	var spl=cuslis.split("->");
	empty();
	document.form.cusnam.value="";
	document.form.accnum.value="";
	document.form.accnum.value=spl[1];
	document.form.cusnam.value=spl[0];
	//Displaying Certificate Number
	if(document.form.accnum.value)
	printcernum();
	var cusnam=document.form.cusnam.value;
	document.getElementById("cash").checked=true;
	var tratypdep=document.getElementById("tratypdep");
	tratypdep.style.visibility="hidden";
	  var accno=document.getElementById("accno");
	accno.style.visibility="hidden"; 
	}
} */
function printaccno()
{
	document.form.accnum.value="";
	var typofterdep=document.form.typofterdep.value;
	var cusnam=document.form.cusnam.value;
	var xmlhttp=newobject();
			if(xmlhttp  && typofterdep && cusnam)
			{ 
				var ref=4;
				 xmlhttp.open("GET","sbbalfetch1.php?cusnam="+cusnam+"&typofterdep="+typofterdep+"&ref="+ref,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText)
						{
							//alert(xmlhttp.responseText);
							var data1=xmlhttp.responseText.split("||");
							document.form.accnum.value=data1[0];
						}
						else 
						{
							/* alert("No Account");
							document.form.cusnam.value="";
							document.form.cusnam.focus(); */
						}
					}	
				}
				xmlhttp.send(null);
			}	
}
function printcusnam(accnum)
{
	var cusnam=document.form.cusnam.value;
	document.form.cusnam.value="";
	document.form.cusid.value="";
	var select3= document.getElementById("cernum");
						select3.options.length=0;
						empty();
	printcernum();
}
function printcusid(cusnam)
{	
	if(document.form.accnum.value)
	{
		var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","sbaccnumfetch.php?cusnam="+cusnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						//alert(xmlhttp.responseText);
						if(xmlhttp.responseText)
						{
							
							var data=xmlhttp.responseText;						
								cusid=data;
								//alert(data);
							//printcernum();
						}
					}
				}
				xmlhttp.send(null);
		}
							
	}
}
function printcernum()
{
	printcertificateno();
}
function printaccnum()
{
	var select3;
	var trato=document.form.trato.value;
	var accnum=document.form.accnum.value;
	var xmlhttp=newobject();
			if(xmlhttp && trato && cusid && accnum)
			{  
				 xmlhttp.open("GET","traaccnumfetch.php?trato="+trato+
				 "&cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						select3= document.getElementById("traaccnum");
						select3.options.length=0;
						select3.innerHTML="";
						//alert(xmlhttp.responseText);
					    if(xmlhttp.responseText)
						{
							var t=0;
							var data=xmlhttp.responseText.split("||");
							if(data==0)
							{
							}
							else
							{
								for(var i=0;i<=(data.length)-2;i=i+1)
								{
									select3.options[select3.options.length] = new Option(data[i]);
								}
							}
						} 
					}	
				}
				xmlhttp.send(null);
			} 
} 
var stadat;
function printdepdetandtradet()
{
	var cernum=document.form.cernum.value;
	empty();
if(cernum)
{
	var typofterdep=document.form.typofterdep.value;
	var accnum=document.form.accnum.value;
	var totvouamo=document.form.totvouamo.value;
	if(xmlhttp && typofterdep && accnum)
			{ 
				 xmlhttp.open("GET","termperandtrafetch.php?typofterdep="+typofterdep+
				 "&accnum="+accnum+"&cernum="+cernum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
							var  data=xmlhttp.responseText.split("||");
							//alert(data[12]);
				        if(xmlhttp.responseText)
						{
							//var matdat=new Date(document.getElementById('matdat').innerHTML);
							
							var mon=0;
							document.form.totvouamo.value=0;
							var depdat=new Date(data[0]);
								var staday=depdat.getUTCDate();
									var stamon=depdat.getUTCMonth()+1;
									var stayea=depdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var depdat1=staday+"/"+stamon+"/"+stayea;
							document.getElementById('depdat').innerHTML=depdat1;
							var matdat=new Date(data[1]);
								var staday=matdat.getUTCDate();
									var stamon=matdat.getUTCMonth()+1;
									var stayea=matdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var matdat2=staday+"/"+stamon+"/"+stayea;
							document.getElementById('matdat').innerHTML=matdat2;
							document.getElementById('depamo').innerHTML=data[3];
							document.getElementById('depint').innerHTML=data[4];
							document.getElementById('extint').innerHTML=data[5];
							document.getElementById('nom').innerHTML=data[6];
							document.getElementById('rel').innerHTML=data[7];
							
							var tradat=new Date(document.form.tradat.value);
							var matdat1=new Date(data[1]);
							/* if(tradat>matdat1)
							{
								alert("It is Matured");
								document.form.tradat.value=data[1];
							} */
							//Displaying Installment Start Date
							var insstadat=new Date(data[12]);
							 stadat=new Date(data[12]);
							var staday=insstadat.getUTCDate();
									var stamon=insstadat.getUTCMonth()+1;
									var stayea=insstadat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var intdat1=staday+"/"+stamon+"/"+stayea;
						   // document.form.insstadat.value=intdat1;
						    document.form.insstadat.value=data[12];
							var tradat=new Date(document.form.tradat.value);
							document.form.inslasdat.value=tradat.toISOString().split('T')[0];
							var inslasdat1=new Date(document.form.inslasdat.value);
							
								var totday=Math.round((inslasdat1-insstadat)/(1000*60*60*24));
								//Displaying No.of Installment
								var mon=Math.trunc(totday/30);
								document.form.noofins.value=mon;
								
							//Displaying Installment Last Date
							var dayofmonth=insstadat.getUTCDate();
							insstadat.setUTCDate(dayofmonth+(30*mon));
							//alert(insstadat.toISOString().split('T')[0]);
							//alert(matdat1)
							//if(insstadat<matdat1)
							//else 
							//document.form.inslasdat.value=data[1];//maturity date
							//Displaying no.of installment Amount
						    document.form.insamo.value=data[8];
							//Displaying Total Voucher Amount
							document.form.totvouamo.value=mon*Number(data[8]);
						} 
					}
				}
				xmlhttp.send(null);
		}
}		
}
function passbook()
{
	var typofterdep=document.form.typofterdep.value;
	var accnum=document.form.accnum.value;
	var cernum=document.form.cernum.value;
	
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	if(xmlhttp && typofterdep && accnum )
	{ 
		xmlhttp.open("GET","mispassbookfetch.php?accnum="+accnum
		+"&typofterdep="+typofterdep+"&cernum="+cernum,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200)
			{
				//alert(xmlhttp.responseText);
				if(xmlhttp.responseText=="no row")
					alert("No Transactions");
				else
				{
					data1=JSON.parse(xmlhttp.responseText);
							 var table=document.getElementById("table");
							var rowcount=table.rows.length;
							var cnt1=1;
							var mistot=0;
							for(var i=0;i<data1.length;i++)
							{
								var row=table.insertRow(cnt1);
								var cell1=row.insertCell(0);
								cell1.innerHTML=cnt1;
								var cell1=row.insertCell(1);
								var casdat=new Date(data1[i][0]);
								var staday=casdat.getUTCDate();
									var stamon=casdat.getUTCMonth()+1;
									var stayea=casdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var dat2=staday+"/"+stamon+"/"+stayea;
								cell1.innerHTML=dat2;
								var cell2=row.insertCell(2);
								var intdat=new Date(data1[i][5]);
								var staday=intdat.getUTCDate();
									var stamon=intdat.getUTCMonth()+1;
									var stayea=intdat.getUTCFullYear();
									if(staday<10)
										staday="0"+staday;
									if(stamon<10)
										stamon="0"+stamon;
									var dat2=staday+"/"+stamon+"/"+stayea;
								cell2.innerHTML=dat2;
								var cell4=row.insertCell(3);
								cell4.innerHTML=data1[i][1];
								var cell5=row.insertCell(4);cell5.style.textAlign="right";//debit
								cell5.innerHTML=Number(data1[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cell6=row.insertCell(5);
								cell6.innerHTML=data1[i][3];
								mistot=mistot+Number(data1[i][2]);
								cnt1++;
							}
							var rowcount=table.rows.length;
							var row=table.insertRow(rowcount);
								var cell1=row.insertCell(0);
								cell1.setAttribute('colspan',4);
								cell1.style.textAlign='right';
								cell1.innerHTML='<b>Total</b>';
								var tit1=row.insertCell(1);
								tit1.style.textAlign="right";
								tit1.innerHTML='<b>'+mistot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
								var cell1=row.insertCell(2);
//////////////Printing///////////////////////////
	/* var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>MIS Passbook</font></center><br>');
	mywin.document.write('<center><font size="2"><b>Branch Name: '+document.form.branam.value+'</font></center>');
	mywin.document.write('<hr>');
	mywin.document.write('<p style="margin-left:80px;"><b>Account No:</b>'+document.form.accnum.value+'<br>');
	mywin.document.write('<b>Accounter Name:</b>'+document.form.cusnam.value+'<br>');
		mywin.document.write('<b>Branch Code:</b>'+data1[0][4]);
		mywin.document.write('<b>Deposit Name:</b>'+typofterdep+'</p>');
	mywin.document.write('<p style="margin-left:80px;">'+table.outerHTML+'</p');

	var table=document.getElementById("table");
	table.style.visibility="hidden"; */

	/* mywin.print();
	mywin.close(); */

	//Clearing the Table Values
	/* var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} */  							
				}				
			}
		}
		xmlhttp.send(null);
	}
}
function empty()
{
	document.form.trato.value="";
	var acc= document.getElementById("traaccnum");
						acc.options.length=0;
	var list=document.getElementsByClassName("border");
	for(var i=0;i<list.length;i++)
	{
		list[i].innerHTML="";
	}
	var list1=document.getElementsByClassName("tradet");
	for(var i=0;i<list1.length;i++)
	{
		list1[i].value="";
	}
}
function message()
{
	var sta=0;
	if(document.form.traby.value==3)
	{
		if(!(document.form.trato.value))
		{
			alert('Choose Transfer Deposit Type');
			sta=1;
		}
		else if(!document.form.traaccnum.value)
		{
			alert('Choose Accout.No');
			sta=1;
		}
	}
	if(sta==0)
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
					<font color="white" size="5">MIS TRANSACTION</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">      
<form name="form" id="form" action="<?php $_PHP_SELF ?>" method="POST" onsubmit="return message();" >
<table style="width:10%;align:left">

<tr>
<td><font color="red">*</font><font color="white">Transaction Date</font><br>
<input type="date" name="tradat"  value="<?php echo $_SESSION['logdate'];?>" id="dat"
onfocusout="printdepdetandtradet()" required style="width:180px"></td>
<td><font color="red">*</font><font color="white">Voucher Number</font><br>
<input type="text" name="vounum" required autocomplete="off" size="15">
<input type="hidden" name="sta" />
</td>
<td colspan="2"><font color="red">*</font><font color="white">TD Type</font><br>
<?php
$sql1="select terdepnameng from mastertermdeposite order by terdepnameng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="typofterdep" onfocusout="printaccnumandoff(this.value)" required style="width:200px;height:28">';
	echo'<option value=0> </option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
</td>
<!---<td>Customer List<br>
<select name="cuslis" id="cuslis" multiple onfocusout="printaccnumandnam(this.value)"
size="3" Style="width:130px">
</select ></td>-->
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2">
<font color="red">*</font><font color="white">Customer Name / Customer ID</font><br>
<?php
include 'cusnam1.php';
?>
</td>
<td colspan="2" style="vertical-align:top"><font color="red">*</font><font color="white">Account Number</font><br>
<select name="accnum" id="accnum" required onfocusout="printcusnam(this.value)" style="height:28;width:190"/>
<option></option></select></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td style="vertical-align:top"><font color="red">*</font><font color="white">Certificate Number</font><br>
<select name="cernum" id="cernum" onfocusout="printdepdetandtradet()" required Style="width:190px;height:28">
</select></td>
<td><fieldset style="width:180px"><legend align="center">Transaction By</legend>
<input type="radio" name="traby" value="1" checked id="cash" onclick="hidebox()" > Cash 
 <input type="radio" name="traby" value="2" onclick="printbox()" > Contra <br>
 <input type="radio" name="traby" value="3" onclick="hidebox1()" > Transfer 
 </fieldset>
 </td>
 <td>
<font id="chenum" color="black"><font color="white">Check.No</font><br>
<input type="text" name="chenum"  size="10" /><br>
<font id="tratypdep" color="black"><font color="red">*</font><font color="white">Deposit Type</font><br>
<?php
$sql2="select deptypeng from mastersb order by deptypeng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	echo '<select name="trato" id="trato" onfocusout="printaccnum()" style="width:200px;height:28">';
	echo'<option value=0> </option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
	?>
</font></td>
<td ><br><br><font id="accno" color="black"><font color="red">*</font><font color="white">Acc.No</font><br>
<select name="traaccnum" id="traaccnum"  style="width:200px;height:28" onfocusout="
if( !(document.form.trato.value))
{
	alert('Choose Transfer Deposit Type');
	document.form.trato.focus();
}
else if(!document.form.traaccnum.value)
{
	alert('Choose Accout.No');
	document.form.trato.focus();
}"/></select>
</font></td>
 </tr>
 
<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2">
<fieldset style="width:300px;margin:5px;">
<legend align="center" style="font-size:1em;font-weight:bold">Transaction Detail</legend>
<table  style="width:50%;align:left">
<tr>
<td><font color="red">*</font>Ins Start Date <br>
<input class="tradet" type="date" name="insstadat" required readonly style="width:170px;"></td>
<td><font color="red">*</font>Ins Last Date <br>
<input class="tradet" type="date" name="inslasdat" required  style="width:170px;" onfocusout=
"
var inslasdat1=new Date(document.form.inslasdat.value);
var totday=Math.round((inslasdat1-stadat)/(1000*60*60*24));
document.form.noofins.value=Math.trunc(totday/30);
"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td ><font color="red">*</font>No.of Ins<br>
<input class="tradet" type="text" name="noofins" required  size="10"></td>
<td><font color="red">*</font>Ins Amt<br>
<input class="tradet" type="text" name="insamo" size="10" required <?php if($_SESSION['allvouedi']==0) echo "readonly"; ?> 
onkeyup="if(isNaN(this.value)){alert('Alphabates are not allowed');this.value='';this.focus();}
document.form.totvouamo.value=this.value*Number(document.form.noofins.value);	 
 "></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font>Tot Vou Amt<br>
<input class="tradet" type="text" name="totvouamo" size="10" readonly></td>
<td><font color="red">*</font>Narration<br>
<textarea class="tradet"  cols="10" rows="1" name="nar" ></textarea></td>
</tr>
</table>
</fieldset>
</td>

<td  colspan="2" style="vertical-align:top">
<fieldset style="width:350px;margin:0px;">
<legend align="center" style="font-size:1em;font-weight:bold">Deposit Detail</legend>
<table style="width:100%;align:left">
<tr>
<td><font color="red">*</font>Dep Date <br>
<div class="border" name="depdat" id="depdat" style="width:100px;background-color:#C0C0C0;"> &nbsp; </div></td>
<td><font color="red">*</font>Mat Date <br>
<div class="border" name="matdat" id="matdat" style="width:100px;background-color:#C0C0C0;"> &nbsp; </div></td>
<td><font color="red">*</font>Dep Amt<br>
<div class="border" name="depamo" id="depamo" style="width:100px;background-color:#C0C0C0;"> &nbsp; </div></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font>Dep Int%<br>
<div class="border" name="depint" id="depint" style="width:100px;background-color:#C0C0C0;"> &nbsp; </div></td>
<td colspan="2"><font color="red">*</font>Extra Int%<br>
<div class="border" name="extint" id="extint" style="width:100px;background-color:#C0C0C0;"> &nbsp; </div></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td><font color="red">*</font>Nominee<br>
<div class="border" name="nom" id="nom" style="width:100px;background-color:#C0C0C0;"> &nbsp; </div></td>
<td><font color="red">*</font>Relation<br>
<div class="border" name="rel" id="rel" style="width:100px;background-color:#C0C0C0;"> &nbsp; </div></td>
<input type="hidden" name="branam" value="<?php echo $_SESSION['branchname'];?>">
</td>
</tr>
</table>
</fieldset>
</td>
</tr>

<tr>
<td colspan="4"><br>
<center>
<!---<font color="pink">If Account Closing Is PreMatured Then<br> Highlight The Information Here</font>--->
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="submit">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" 
onclick=" document.getElementById('form').reset();
empty();
	document.form.tradat.focus();
	var chenum=document.getElementById('chenum');
	chenum.style.visibility='hidden';
						var select2=document.getElementById('accnum');
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
	var tratypdep=document.getElementById('tratypdep');
	tratypdep.style.visibility='hidden';
	  var accno=document.getElementById('accno');
	accno.style.visibility='hidden'; 
	select3= document.getElementById('cernum');
						select3.options.length=0;
						//Clearing the Table Values
	 var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	"/> <span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; 
<button type="button" onclick="passbook()" class="btn btn-info btn-lg" style="font-size:20px;width:180px;height:45px">
<span class="glyphicon glyphicon-book"><b> PASSBOOK</span></button>&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center>
<br>
<center><table border="1" cellspacing="0" cellpadding="0" class="Blanktable" width="700px" 
id="table">
<tr bgcolor="#C0C0C0">
<td><b>Sl.No</b></td>
<td><b>Cash Date</b></td>
<td><b>Last Interest Date</b></td>
<td><b>Certificate No</b></td>
<td><b>MIS Amount<//b></td>
<td><b>Narration</b></td>
</tr>
</table>
</td>
</tr>

</table>
</form>
</div>
</div>
</div>
</body>
</html>