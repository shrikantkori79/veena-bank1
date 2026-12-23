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
<script src="voucherdesign.js?v=20260623"></script>
<script src="place.txt"></script>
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
 //document.getElementById("hidtab").style.display="none";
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
		xmlhttp.open("GET","contrapassbook.php?dat="+dat+"&share="+share+"&deposit="+deposit+"&loan="+loan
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
							var cell6=row.insertCell(20);//tra by
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][25];
							var cell6=row.insertCell(21);//tra by
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][22];
							var cell6=row.insertCell(22);//tra by
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][23];
							var cell6=row.insertCell(23);//identity for Head
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=data1[i][1];  
							/* var cell6=row.insertCell(21);
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							 */var cell6=row.insertCell(24);
							 cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="'+rowcount+'" value="'+rowcount+'" style="height:25;background-color:navy;color:white" >PRINT</button>';
							var cell6=row.insertCell(25);//identity for Head
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=data1[i][24];  
							cnt1++;
						}
					}
				////////////////////End /////////////////////////////////////////////
				onclickfun();		
			}
		}
		xmlhttp.send(null);
	}  
}
var delid;
var heanam; var totjam; var totjam1; var mis; var entfee; var sercha; var accnum;var agenum; var cusnam; var vounum; var nar; 
var tratyp; var entfeecas=''; var serchacas=''; var miscas=''; var totjamcas=''; var totvoucas=''; var wordsname; var dat;
var entfeecon; var serchacon; var miscon; var totjamcon; var totvoucon; var chenum;var sbaccnam; var sbaccno;
 var totkhacas=''; var totkhacon;var totkha;var miscas='';var miscon;var vouamo;
 var witcas='';var witcon;var sbintcas='';var sbintcon;var reccomamtcas='';var reccomamtcon;var subnam;
var cascon;///////means contra
var voutyp;
var fornam;var paityp;var jamkha;var priamtcas='';var priamtcon;var intamtcas='';var intamtcon;var panintcas='';var panintcon;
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
				var ref=2;
				//document.getElementById("vouno").innerHTML=table.rows[butval].cells[1].innerHTML;
				/* if(document.form.voupri.value==1)
				{ */
					xmlhttp.open("GET","deletecashentry.php?delid="+delid+"&ref="+ref,true);
					xmlhttp.onreadystatechange=function()
					{
						if (xmlhttp.readyState==4 && xmlhttp.status == 200)
						{
							//alert("Contra voucher deleted Successfully");
							//window.location.href='contraform.php';
							
						//alert(xmlhttp.responseText);
					var data=xmlhttp.responseText;
				if(data==1)
					alert("This Transaction Is Not Yet Passed BY Passing Officer");
				else if(data==2)
					alert("This Transaction is cancled by Passing officer");
				else if(document.form.voupri.value==1 && data==3)
				{
					voutyp=table.rows[butval].cells[23].innerHTML;
					heanam=table.rows[butval].cells[2].innerHTML;
					subnam=table.rows[butval].cells[5].innerHTML;
					totjam=table.rows[butval].cells[7].innerHTML;
					totjam1=table.rows[butval].cells[16].innerHTML;
					
					mis=table.rows[butval].cells[10].innerHTML;
					miscon=mis;
					entfee=table.rows[butval].cells[8].innerHTML;
					sercha=table.rows[butval].cells[9].innerHTML;
					accnum=table.rows[butval].cells[4].innerHTML;
					agenum=table.rows[butval].cells[3].innerHTML;
					cusnam=table.rows[butval].cells[18].innerHTML;
					reccomamtcon=table.rows[butval].cells[15].innerHTML;
					vounum=table.rows[butval].cells[1].innerHTML;
					nar=table.rows[butval].cells[19].innerHTML;
					chenum=table.rows[butval].cells[20].innerHTML;
					sbaccnam=table.rows[butval].cells[21].innerHTML;
					sbaccno=table.rows[butval].cells[22].innerHTML;
					cascon=table.rows[butval].cells[25].innerHTML;
					jamkha=table.rows[butval].cells[6].innerHTML;
					priamtcon=table.rows[butval].cells[7].innerHTML;
					intamtcon=table.rows[butval].cells[11].innerHTML;
					panintcon=table.rows[butval].cells[12].innerHTML;
					witcon=table.rows[butval].cells[7].innerHTML;
					sbintcon=table.rows[butval].cells[13].innerHTML;
					var traamo2=Number(totjam1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
					vouamo=traamo2;
					var traamo1=Number(totjam1).toFixed(2);
					wordsname=numbertoword(traamo1);
					var dat1=new Date(document.form.dat.value);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth();
					var yea=dat1.getUTCFullYear();
					dat=day+'/'+(mon+1)+'/'+yea;
					tratyp='CONTRA';
					if(table.rows[butval].cells[6].innerHTML=="CREDIT")
					{
						entfeecon=Number(entfee).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						serchacon=Number(sercha).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						miscon=Number(mis).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						totjamcon=Number(totjam).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						totvoucon=Number(totjam1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
					}
					else
						totkha=table.rows[butval].cells[7].innerHTML;
					var msg=confirm("Do You want voucher Printing?");
					
					if(msg && table.rows[butval].cells[23].innerHTML==1)////////////Share Credit//////////////////////////
					{
						shacrevou();	
					}
					else if(msg && table.rows[butval].cells[23].innerHTML==2)////////////Share Debit//////////////////////////
					{
						totkhacon='';
						totkhacon=Number(totkha).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						var traamo1=Number(totkha).toFixed(2);
						 wordsname=numbertoword(traamo1);
						  accnum="Share.No: "+accnum;
						shadebvou();	
					}
					else if(msg && table.rows[butval].cells[23].innerHTML==3)////////////SB//////////////////////////
					{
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
						totvoucas='';
						totvoucas=Number(table.rows[butval].cells[7].innerHTML).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						var traamo1=Number(table.rows[butval].cells[7].innerHTML).toFixed(2);
							 wordsname=numbertoword(traamo1);
						///Calling Voucher Printing function
						if(!(table.rows[butval].cells[21].innerHTML==0))
						{
							totkha=table.rows[butval].cells[7].innerHTML;
							totkhacon='';
							totkhacon=Number(totkha).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
							var traamo1=Number(totkha).toFixed(2);
							 wordsname=numbertoword(traamo1);
							  accnum="Acc.No: "+accnum;
							shadebvou();
						}
						else
							sbtra();
					}
					else if(msg && table.rows[butval].cells[23].innerHTML==4)////////////Pigmy Agent Comm//////////////////////////
					{
						totkhacon='';
						totkhacon=Number(totjam1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						var traamo1=Number(totjam1).toFixed(2);
							 wordsname=numbertoword(traamo1);
							 accnum="Agent.No: "+agenum;
						///Calling Voucher Printing function
						shadebvou();
					}
					else if(msg && table.rows[butval].cells[23].innerHTML==5)////////////MIS tran//////////////////////////
					{
						totkhacon='';
						totkhacon=Number(totjam1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						var traamo1=Number(totjam1).toFixed(2);
							 wordsname=numbertoword(traamo1);
							 accnum="Account.No: "+accnum;
						///Calling Voucher Printing function
						shadebvou();
					}
					else if(msg && table.rows[butval].cells[23].innerHTML==6)////////////Loan Debits//////////////////////////
					{
						totkhacon='';
						totkhacon=Number(totjam1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						var traamo1=Number(totjam1).toFixed(2);
							 wordsname=numbertoword(traamo1);
							 accnum="Loan.No: "+accnum;
						///Calling Voucher Printing function
						shadebvou();
					}
					else if(msg && table.rows[butval].cells[23].innerHTML==7)////////////Loan credit//////////////////////////
					{
						totkhacon='';
						totvoucon=Number(totjam1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						var traamo1=Number(totjam1).toFixed(2);
							 wordsname=numbertoword(traamo1);
						///Calling Voucher Printing function
						installmentloancre();
					}
					else if(msg && table.rows[butval].cells[23].innerHTML==8 || voutyp==10)////////////CLOSE TD DEPOSITS//////////////////////////
					{
						totkhacon='';
						totkhacon=Number(totjam1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						var traamo1=Number(totjam1).toFixed(2);
							 wordsname=numbertoword(traamo1);
						///Calling Voucher Printing function
						closetd();
					}
					else if(msg && table.rows[butval].cells[23].innerHTML==9)////////////CLOSE FD DEPOSITS//////////////////////////
					{
						totkhacon='';
						totkhacon=Number(totjam1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
						var traamo1=Number(totjam1).toFixed(2);
							 wordsname=numbertoword(traamo1);
						///Calling Voucher Printing function
						closefd();
					}
					else if(msg && (voutyp==11 || voutyp==12))////////////other transaction//////////////////////////
					{
						if(jamkha=="CREDIT")
						{
							fornam="Form-35(RV)";
							paityp="Received";
							totjamcon=Number(totjam1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
							totkhacon='';
						}
						else
						{
							fornam="Form-36(PV)";
							paityp="Paid";
							totkhacon=Number(totjam1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
							totjamcon='';
						}
						var traamo1=Number(totjam1).toFixed(2);
							 wordsname=numbertoword(traamo1);
						///Calling Voucher Printing function
						if(voutyp==11)
						othertransaction();
					else
						incomeexpanses();
					}
					else
						alert("You have cancled");
					show();
				}//////////END OF VOUCHER PRINTING FUNCTION//////////////////////////
			}
		}
		xmlhttp.send(null);
		}
	}
}
</script>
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
					<font color="white" size="5">CONTRA VOUCHER PRINTING</font>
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
<td colspan="2">
<br> &nbsp; &nbsp; <button class="btn btn-info btn-lg" style="font-size:20px;width:130px;height:45px" type="button" onclick="show()">
<span class="glyphicon glyphicon-file"><b>SHOW</span></button><br><br>
<table border="2" cellspacing="2" cellpadding="2" class="Blanktable" style="width:10%;max-width:10%;cursor:hand" 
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
<td><b><font size="2px">Cheque.No</font></td>
<td><b><font size="2px">SB Type</font></td>
<td><b><font size="2px">SB Acc.No</font></td>
<td style="visibility:hidden;"></td>

<td><font color="red"><b><font size="2px">VOUCHER</font></td>
<td style="visibility:hidden;"></td>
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
</form>
</div>
</div>
</div>
</div>	
</body>
</html>