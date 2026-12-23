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
<script src="header.js"></script>
<script src="place.txt"></script>
<script src="voucherdesign.js?v=20260623"></script>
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
 document.form.dat.focus();
document.getElementById("hidtab").style.display="none";
 /* window.resizeTo(50,50);
 window.focus(); */
 };	
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
   var xmlhttp=newobject();
////////////////////////////////////Show Passing Transactions////////////////
var idno=new Array();
function show()
{
	var dat=document.form.dat.value;
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var share=0;
	var deposit=0;
	var loan=0;
	var incexp=0;
	var other=0;
	////////////////////Calling Share Record//////////////////////
	if(document.form.share.checked)
		share=1;
	if(document.form.deposit.checked)
		deposit=1;
	if(document.form.loan.checked)
		loan=1;
	if(document.form.other.checked)
		other=1;
	
	if(xmlhttp)
	{ 
		xmlhttp.open("GET","cashpassbook.php?dat="+dat+"&share="+share+"&deposit="+deposit+"&loan="+loan
		+"&other="+other,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200)
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText;
				/////////////////////////////////////////////Share/////////////////////////////////////////
					var data1=0;
					if(data==1)
						alert("No Records");
					else
					{
						data1=JSON.parse(data);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][21];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][16];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][2];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][3];
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][4];
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][5];
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							if(data1[i][6]==1)
							{
								var cr="CREDIT";
								cell6.style.color="blue";
							}
							else if(data1[i][6]==2)
							{
								var cr="DEBIT";
								cell6.style.color="red";
							}
							
							
							cell6.innerHTML=cr;
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][10];
							var cell6=row.insertCell(8);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][7];
							var cell6=row.insertCell(9);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][8];
							var cell6=row.insertCell(10);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][9];
							var cell6=row.insertCell(11);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][11];
							var cell6=row.insertCell(12);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][12];
							var cell6=row.insertCell(13);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][13];
							var cell6=row.insertCell(14);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][14];
							var cell6=row.insertCell(15);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][15];
							//////voutyp/////////
							if(data1[i][1]==10)
								var totvou=Number(data1[i][7])+Number(data1[i][8])+Number(data1[i][9])+Number(data1[i][10])+
									Number(data1[i][11])+Number(data1[i][12])+Number(data1[i][13])+Number(data1[i][14])-
									Number(data1[i][15]);
							else			
								var totvou=Number(data1[i][7])+Number(data1[i][8])+Number(data1[i][9])+Number(data1[i][10])+
									Number(data1[i][11])+Number(data1[i][12])+Number(data1[i][13])+Number(data1[i][14])+
									Number(data1[i][15]);
								totvou=Math.round(totvou);
							var cell6=row.insertCell(16);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=totvou.toFixed(2);
							var cell6=row.insertCell(17);//tra by
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][18];
							var cell6=row.insertCell(18);//tra by
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][19];
							var cell6=row.insertCell(19);//tra by
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][20];
							var cell6=row.insertCell(20);//identity for Head
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=data1[i][1];  
							/* var cell6=row.insertCell(21);
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							 */var cell6=row.insertCell(21);
							 cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="'+rowcount+'" value="'+rowcount+'" style="height:25;background-color:navy;color:white" data-toggle="modal" data-target="#Modal" >PRINT</button>';
							cnt1++;
						}
					}
				onclickfun();		
			}
		}
		xmlhttp.send(null);
	}  
}
var delid;
var heanam; var totjam; var totkha; var mis; var entfee; var sercha; var accnum;var agenum; var cusnam; var vounum; var nar; 
var tratyp="CASH"; var tratyp1; var entfeecas; var serchacas; var miscas; var totvoucas;var totvoucon=''; var wordsname; var dat;
var entfeecon=''; var serchacon=''; var miscon=''; var totjamcon='';var totjamcas;  var totkhacas; var totkhacon=''; var vouamo;
var cascon=1;///////means cash
var fornam;var paityp;var jamkha;var priamtcas;var priamtcon='';var intamtcas;var intamtcon='';var panintcas;var panintcon='';
var witcas;var witcon='';var sbintcas;var sbintcon='';var reccomamtcas;var reccomamtcon='';var subnam;var accnam;
function onclickfun()
{
	var rows1=document.getElementById("table").rows;
	for(var k=1;k<rows1.length;k++)
	{
		document.getElementById(k).k=k;
		document.getElementById(k).onclick=function()
		{
			delid=0;
				var butval=document.getElementById(this.k).value;
				delid=idno[butval-1];
				vounum=table.rows[butval].cells[1].innerHTML;
				document.getElementById("head").innerHTML=table.rows[butval].cells[20].innerHTML;
				heanam=table.rows[butval].cells[2].innerHTML;
				accnum=table.rows[butval].cells[4].innerHTML;
				subnam=table.rows[butval].cells[5].innerHTML;
				agenum=table.rows[butval].cells[3].innerHTML;
				cusnam=table.rows[butval].cells[18].innerHTML;
				tratyp1=table.rows[butval].cells[6].innerHTML;
				vouamo=table.rows[butval].cells[16].innerHTML;
				reccomamtcas=table.rows[butval].cells[15].innerHTML;
				nar=table.rows[butval].cells[19].innerHTML;
				entfeecas=table.rows[butval].cells[8].innerHTML;
				serchacas=table.rows[butval].cells[9].innerHTML;
				miscas=table.rows[butval].cells[10].innerHTML;
				jamkha=table.rows[butval].cells[6].innerHTML;
				priamtcas=table.rows[butval].cells[7].innerHTML;
				intamtcas=table.rows[butval].cells[11].innerHTML;
				panintcas=table.rows[butval].cells[12].innerHTML;
				if(table.rows[butval].cells[6].innerHTML=="CREDIT")
					totjam=table.rows[butval].cells[7].innerHTML;
				else
					totkha=table.rows[butval].cells[7].innerHTML;
				witcas=table.rows[butval].cells[7].innerHTML;
				sbintcas=table.rows[butval].cells[13].innerHTML;
				document.getElementById("vouamt").innerHTML="<b>Voucher Amount: "+table.rows[butval].cells[16].innerHTML;
		}
	}
}
var voutyp;
function modelsave()
{
	voutyp=document.getElementById("head").innerHTML;
	var vouamo1=vouamo;
	vouamo=Number(vouamo).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
	if(Number(vouamo1)>Number(document.getElementById("castot").innerHTML))
		alert("Entered Cash does not tally total voucher amount");
	else 
	{
		var mas=confirm("Do You want voucher Printing?");
		if(mas && document.form.voupri.value==1)
		{
			var ref=1;
			xmlhttp.open("GET","deletecashentry.php?delid="+delid+"&ref="+ref,true);
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4 && xmlhttp.status == 200)
				{
					var data=xmlhttp.responseText;
					if(data==1)
						alert("This Transaction Is Not Yet Passed BY Passing Officer");
					else if(data==2)
					{
						alert("This Transaction is cancled by Passing officer, so can't Print Voucher");
						show();
					}
					else if(data==3)
					{
						//alert("Saved Successfully");
						var dat1=new Date(document.form.dat.value);
						var day=dat1.getUTCDate();
						var mon=dat1.getUTCMonth();
						var yea=dat1.getUTCFullYear();
						 dat=day+'/'+(mon+1)+'/'+yea;
						
					show();
				//var msg=confirm("Do You want voucher Printing?");
				if(voutyp==1)////////////SHARE CREDIT//////////////////////////
				{
					/////////////Voucher Printing/////////////////////
					watermarkText = "Cash Received";
					entfeecas=Number(entfeecas).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
					serchacas=Number(serchacas).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
					miscas=Number(miscas).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
					totvoucas=Number(vouamo1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						totjamcas=Number(totjam).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						var traamo1=Number(vouamo1).toFixed(2);
						 wordsname=numbertoword(traamo1);
					///Calling Voucher Printing function
					shacrevou();
				}
				else if(voutyp==2)////////////SHARE DEBIT//////////////////////////
				{
					watermarkText = "Cash Paid";
					totkhacas=Number(totkha).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						var traamo1=Number(totkha).toFixed(2);
						 wordsname=numbertoword(traamo1);
						 accnum="Share.No: "+accnum;
					///Calling Voucher Printing function
					shadebvou();
				}
				else if(voutyp==3)////////////SB//////////////////////////
				{
					watermarkText = (jamkha=="CREDIT") ? "Cash Received" : "Cash Paid";
					if(jamkha=="CREDIT")
					{
						fornam="Form-43(PIS)";
						paityp="Received";
					}
					else
					{
						fornam="Form-42(CWF)";
						paityp="Paid";
					}
					totvoucas=Number(vouamo1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
					var traamo1=Number(vouamo1).toFixed(2);
						 wordsname=numbertoword(traamo1);
					///Calling Voucher Printing function
					sbtra();
				}
				else if(voutyp==4)////////////Pigmy Agent Comm//////////////////////////
				{
					watermarkText = "Cash Paid";
					totkhacas=Number(vouamo1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
					var traamo1=Number(vouamo1).toFixed(2);
						 wordsname=numbertoword(traamo1);
						 accnum="Agent.No: "+agenum;
					///Calling Voucher Printing function
					shadebvou();
				}
				else if(voutyp==5)////////////MIS tran//////////////////////////
				{
					watermarkText = "Cash Paid";
					totkhacas=Number(vouamo1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
					var traamo1=Number(vouamo1).toFixed(2);
						 wordsname=numbertoword(traamo1);
						 accnum="Account.No: "+accnum;
					///Calling Voucher Printing function
					shadebvou();
				}
				else if(voutyp==6)////////////Loan Debits//////////////////////////
				{
					watermarkText = "Cash Paid";
					totkhacas=Number(vouamo1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
					var traamo1=Number(vouamo1).toFixed(2);
						 wordsname=numbertoword(traamo1);
						 accnum="Loan.No: "+accnum;
					///Calling Voucher Printing function
					shadebvou();
				}
				else if(voutyp==7)////////////Loan Credit//////////////////////////
				{
					watermarkText = "Cash Received";
					totvoucas=Number(vouamo1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
					var traamo1=Number(vouamo1).toFixed(2);
						 wordsname=numbertoword(traamo1);
					///Calling Voucher Printing function
					installmentloancre();
				}
				else if(voutyp==8 || voutyp==10)////////////CLOSE TD DEPOSITS//////////////////////////
				{
					watermarkText = "Cash Paid";
					totkhacas=Number(vouamo1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
					var traamo1=Number(vouamo1).toFixed(2);
						 wordsname=numbertoword(traamo1);
					///Calling Voucher Printing function
					closetd();
				}
				else if(voutyp==9)////////////CLOSE FD DEPOSITS//////////////////////////
				{
					watermarkText = "Cash Paid";
					totkhacas=Number(vouamo1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
					var traamo1=Number(vouamo1).toFixed(2);
						 wordsname=numbertoword(traamo1);
					///Calling Voucher Printing function
					closefd();
				}
				else if(voutyp==11 || voutyp==12)////////////other transaction//////////////////////////
				{
					watermarkText = (jamkha=="CREDIT") ? "Cash Received" : "Cash Paid";
					if(jamkha=="CREDIT")
					{
						fornam="Form-35(RV)";
						paityp="Received";
						totjamcas=Number(vouamo1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						totkhacas='';
					}
					else
					{
						fornam="Form-36(PV)";
						paityp="Paid";
						totkhacas=Number(vouamo1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						totjamcas='';
					}
					var traamo1=Number(vouamo1).toFixed(2);
						 wordsname=numbertoword(traamo1);
					///Calling Voucher Printing function
					if(voutyp==11)
						othertransaction();
					else
						incomeexpanses();
				}
			}
				document.getElementById("vouamt").innerHTML='';
				document.getElementById("quatot").innerHTML='';
				document.getElementById("castot").innerHTML='';
					document.getElementById("exi").click();
					//document.location.href='casherform.php';
						onclickfun();	
				///////////////////Clearing a denomination table/////////////////////
				var table1=document.getElementById("table1");
				var rowcount1=table1.rows.length;
				for(var i=0;i<rowcount1-2;i++)
				{	
					document.form.qua[i].value='';
					document.form.cas[i].value='';
				}			
			}
		}
		xmlhttp.send(null);
		}
		
		else
			alert("You have cancled");
	}
}
</script>
<style>
.modal-salebill{
    width: 400px;
	margin-top:10px;
	margin-left:60px;
}
td{
	font-size:5px;
}
</style>
</head>

<body>
<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>

<?php include "formhead.php"; ?>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary">
				  <div class="panel-heading">
					<h3 class="panel-title">
				  <table style="width:100%;margin-left:-1%"><tr><td align="lift">
					<font color="white" size="5">DENOMINATION ENTRIES</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">
<form name="form" id="form">
<table  style="width:50%;align:left;margin-top:-1%">

<tr>
<td style="vertical-align:top">
<input type="hidden" name="voupri" value="<?php echo $_SESSION["allvoupri"];?>">
<font color="red">*</font><font color="white">Date</font><br>
<input type="date" name="dat" id="dat"  value="<?php echo $_SESSION["logdate"];?>" 
required></td>

<td style="vertical-align:top">
<fieldset style="width:450px;margin:15px;margin-left:-5%">
<legend align="center" style="font-size:20px;font-weight:bold;cursor:hand">
<a href="#"  style="color:black" onmouseover="this.style.color='blue'" onmouseout="this.style.color='black'"
onclick="document.form.share.checked=true;
document.form.deposit.checked=true;
document.form.loan.checked=true;
/* document.form.incexp.checked=true;*/
document.form.other.checked=true; "
>Check All </a> / 
<a href="#" style="color:black"  onmouseover="this.style.color='blue'" onmouseout="this.style.color='black'"
onclick="document.form.share.checked=false;
document.form.deposit.checked=false;
document.form.loan.checked=false;
/* document.form.incexp.checked=false;*/
document.form.other.checked=false;">
 Uncheck All</a></legend>
<table  style="width:80%;align:left;margin-left:5%">
<tr>
<td>
<input type="checkbox" name="share"  value=1 style="transform:scale(1.5);"/><font style="font-size:20px;font-weight:bold"> Share
</td>
<td>
<input type="checkbox" name="deposit" value=2 style="transform:scale(1.5);"/> <font style="font-size:20px;font-weight:bold"> Deposit</b>
</td>
</tr>
<tr>
<td>
<input type="checkbox" name="loan" value=3 style="transform:scale(1.5);"/> <font style="font-size:20px;font-weight:bold"> Loan</b>
</td>
<td>
<input type="checkbox" name="other" value=4 style="transform:scale(1.5);"/> <font style="font-size:20px;font-weight:bold"> Other</b>
</td>
</tr>
</table>
</fieldset>
</td>
<td>

</td>
</tr>

<tr  bgcolor="gray">
<td colspan="2" >
</td>
</tr>

<tr bgcolor="gray">
<td colspan="2"><br>
&nbsp; &nbsp; <button class="btn btn-info btn-lg" style="font-size:20px;width:130px;height:45px" type="button" onclick="show()">
<span class="glyphicon glyphicon-file"><b>SHOW</span></button><br><br>

<table border="2" cellspacing="2" cellpadding="2" class="Blanktable" 
style="width:10%;cursor:hand;" 
id="table">
<tr bgcolor="#C0C0C0">
<td><b><font size="2px">SL.No</font></td>
<td><b><font size="2px">Vou.No</font></td>
<td style="width:20%"><b><font size="2px">Head Name</font></td>
<td><b><font size="2px">Agent No</font></td>
<td><b><font size="2px">Acc No</font></td>
<td><b><font size="2px">Cer No</font></td>
<td><b><font size="2px">Tra Type</font></td>
<td><b><font size="2px">Amount</font></td>
<td><b><font size="2px">Entfee</font></td>
<td><b><font size="2px">Sercha</font></td>
<td><b><font size="2px">Misc</font></td>
<td><b><font size="2px">Int amt</font></td>
<td><b><font size="2px">Pan amt</font></td>
<td><b><font size="2px">SBint amt</font></td>
<td><b><font size="2px">MIS amt</font></td>
<td><b><font size="2px">Comm amt</font></td>
<td><b><font size="2px">Totvou amt</font></td>
<td><b><font size="2px">Created User Name</font></td>
<td><b><font size="2px">Customer Name</font></td>
<td><b><font size="2px">Narration</font></td>
<td style="visibility:hidden;"></td>

<td><font color="red"><b><font size="2px">ENTER</font></td>
</tr>
</table><br>
</td>
</tr>

<tr>
<td colspan="2"><br>

<button type="button" class="btn btn-info btn-lg"  style="font-size:20px;width:150px;height:45px"
onclick="document.getElementById('form').reset();
							var table1=document.getElementById('table');
							var rowcount1=table1.rows.length;
							//Clearing the Table Values
							var j=1;
							for (var i=1;i<=rowcount1-1;i++)
							{
								table1.deleteRow(j);
							}
							document.form.dat.focus();"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;  &nbsp; &nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></center><br></td>
</tr>

</table>
</center>
<!-----------------------Sales BILL detail------------------------------------>
<div class="modal fade" id="Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-salebill">
		<div class="modal-content">

			<div class="form-control btn btn-primary">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				<center><h4 class="modal-title" id="myModalLabel"><b>DENOMINATION ENTRIES</b></h4>
			</div> <!-- /.modal-header -->

			<div class="modal-body">
				<table class="table" style="width:100%" id="hidtab"><tr><td>
				<div id='vouno'> </div></td>
				
				<td>
				<div id='heanam'> </div></td>
				</tr>
				<tr>
				<td>
				<div id='accno'> </div></td>
				<td>
				<div id='cusnam'> </div>
				<div id='head'> </div></td>
				</tr>
				<tr>
				<td>
				<div id='tratyp'> </div></td>
				
				<td>
				<div id='vouamo'> </div></td>
				</tr>
				<tr>
				<td>
				<div id='nar'> </div></td>
				<td>
				<div id='casnam'> </div></td></tr>
				<tr>
				<td>
				<div id='entfee'> </div></td>
				<td>
				<div id='sercha'> </div></td></tr>
				<tr>
				<td>
				<div id='mis'> </div></td>
				<div id='shaamo'> </div></td>
				</tr></table>
				<table style="width:100%"><tr><td><center><div id="vouamt"></div> <br></td></tr></table>
				<center><table id="table1" style="width:10%" >
				<?php 
				$sql="select * from denomination_heads";
				$res=mysqli_query($con,$sql);
				echo "<tr style='text-align:center'>";
					echo "<td><b>Denomination</td>";
					echo "<td>&nbsp;</td>";
					echo "<td><b>Quantity</td>";
					echo "<td>&nbsp;</td>";
					echo "<td><b>Cash</td>";
					echo "</tr>";
					$x=1;
					$y=1;
				while($rec=mysqli_fetch_array($res))
				{
					echo "<tr style='text-align:right'>";
					echo "<td><input type='text' name='din".$x."' id='din' value=".$rec[0]." size=3 style='text-align:right' readonly></td>
					<td>&nbsp; </td>
					<td><input type='text' size=5 name='qua".$x."' id='qua' onkeyup='checkno(this)' style='text-align:right' ></td>
					<td>&nbsp; </td>
					<td><input type='text' name='cas".$x."' id='cas' size=5 style='text-align:right' readonly></td>
					</tr>";
					$x++;
					$y++;
				}
					echo "<tr >";
					echo "<td style='text-align:right'><u><b>Total</td>";
					echo "<td>&nbsp; </td>";
					echo "<td style='text-align:right'><b><div id='quatot'></div></td>";
					echo "<td>&nbsp; </td>";
					echo "<td style='text-align:right'><b><div id='castot'></div></td>";
					echo "</tr>";
				?>
				<script>
				function checkno(qua1)
				{
					if(qua1.value && isNaN(qua1.value))
					{
						alert("Alphabates Are Not Allowed");
						qua1.value="";
						qua1.focus();
					}
					
						var table=document.getElementById("table1");
						var rowcount=table.rows.length;
						///////////////////////////////////////////////////
						var totcas=0;
						var totqua=0;
						var vouamo1=vouamo;
						for (var t=1;t<=rowcount-2;t++)
						{
							if(document.form.qua[t-1].value)
							{
								document.form.cas[t-1].value=Number(document.form.din[t-1].value)*Number(document.form.qua[t-1].value);
								totcas=totcas+Number(document.form.cas[t-1].value);
								totqua=totqua+Number(document.form.qua[t-1].value);
								if((Number(totcas)>Number(vouamo1)))
								{
									alert('Cash does not tally Voucher Amount');
									totcas=totcas-document.form.cas[t-1].value;
									totqua=totqua-document.form.qua[t-1].value;
									document.form.qua[t-1].value='';
									document.form.cas[t-1].value='';
								}
							}
						}
						document.getElementById('quatot').innerHTML=totqua;
						document.getElementById('castot').innerHTML=totcas;		 
				}
				</script>
				</table>
				</form>
			</div> <!-- /.modal-body -->
				<div class="modal-footer"><center>
				<button type="button" class="form-control btn btn-primary" style="font-size:20px;width:140px;height:45px" onclick="modelsave()" >
				<span class="glyphicon glyphicon-print" ><b>VOUCHER</span></button>
				<button type="button" class="form-control btn btn-primary" style="font-size:20px;width:140px;height:45px" 
				data-dismiss="modal" aria-hidden="true" id="exi"><span class="glyphicon glyphicon-remove" ><b>EXIT</span></button>
			</div> <!-- /.modal-footer -->

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
<!----------------MODEL END------------------------------->
</form>
</div>
<div class="col-md-3"></div>
</div>
</div>
</div>	
</body>
</html>