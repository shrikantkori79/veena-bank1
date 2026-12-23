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
<meta http-equiv="Content-Type" content="text/html;charset=utf-8"/>   
    <link rel="stylesheet" type="text/css" href="css/smoothness/jquery-ui-1.8.17.custom.css">
   <!--<link rel="stylesheet" type="text/css" href="css/main.css">-->

    <script type="text/javascript" src="js/jquery/jquery-1.7.1.min.js"></script>
    <script type="text/javascript" src="js/jquery/jquery-ui-1.8.17.custom.min.js"></script>
    <script type="text/javascript" src="js/basic.js"></script>

<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="bracodnam.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script src="headnamefetch.js"></script>
<script>
var dat;
window.onload=function(e){
	 window.history.forward(0);
	  var table=document.getElementById("table");
 table.style.visibility="hidden";  
 document.form.dat.focus(); 
 //////////////Fecting Head names////////////
 gettingheadnames();
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  }; 
 var xmlhttp=newobject();
function printdate()
{
	var dat1=new Date(document.form.dat.value);
	var day=dat1.getUTCDate();
	var mon=dat1.getUTCMonth();
	var yea=dat1.getUTCFullYear();
	datfor=day+"/"+(mon+1)+"/"+yea;
	//alert(dat)
}
var data;
var data1;
var data2;
function generate()
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	 if(xmlhttp && bracod!=0)
	{ 
		xmlhttp.open("GET","maicasboogen.php?bracod="+bracod+
		"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
			//alert(xmlhttp.responseText);
				if(xmlhttp.responseText=="inserted")
					alert("Genereted Successfully");
				else if(xmlhttp.responseText==0)
					alert("No Records");
				else
					alert(xmlhttp.responseText);
			}	
		}
		xmlhttp.send(null);
	}
}
function engdeb(reptyp)
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 	
		var mywin=window.open("");
		xmlhttp.open("GET","maicasengdeb.php?bracod="+bracod+"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				var rec;
				var heanam;
				var heanamkan;
				if(data[0]=="no")
				{
					/* mywin.close();
					alert("No Debit"); */
					 rec=0;
					heanam=0;
					heanamkan=0;
				}
				else
				{
					rec=JSON.parse(data[0]); 
					//alert(data[0])
					heanam=JSON.parse(data[2]);
					heanamkan=JSON.parse(data[3]);
				}
				//alert(Number(data[1]).toFixed(2));
			var obcash=Number(data[1]).toFixed(2);
	/* var table=document.getElementById("table");
	table.style.visibility="visible";	 */
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	 
	 /////////////////////////HEADER///////////////////////////////
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',5);
	tit1.innerHTML="<b><center>Account Name</b>";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Total Balance</b>";
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',5);
	if(reptyp==1)
		tit1.innerHTML="<b>"+cashinhandname+"</b>";
	else if(reptyp==2)
		tit1.innerHTML="<b>"+cashinhandnamekan+"</b>";
	var tit2=row1.insertCell(1);
	tit2.style.textAlign="right";
	tit2.innerHTML=obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
 
	var table=document.getElementById("table");
	var debtot=0;
	var gcastot=0;
	var gcontot=0;
for(var b=0;b<heanam.length;b++)
{	
	/////////////////////////////////TITLE///////////////////////////////////////
		if(b==0)
		{
			var	headtot=0;				
			var	castot=0;				
			var	contot=0;				
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.color='red';
			if(reptyp==1)
				tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			else if(reptyp==2)
				tit1.innerHTML="<b><center>"+heanamkan[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.setAttribute('colspan',3);
			tit3.style.color='red';
			tit3.innerHTML="<b><center>Debit</b>";
			
			var rowcount3=table.rows.length;
			var row3=table.insertRow(rowcount3);
			var tit2=row3.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row3.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row3.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row3.insertCell(3);
			tit1.innerHTML="<b>Cash</b>";
			var tit2=row3.insertCell(4);
			tit2.innerHTML="<b>Contra</b>";
			var tit2=row3.insertCell(5);
			tit2.innerHTML="<b>Total</b>";
		}
		else
		{
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.textAlign='right';
			tit1.style.color='blue';
			tit1.innerHTML='<b>Debit Total</b>';
			var tit3=row.insertCell(1);
			tit3.style.color='blue';
			tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+castot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit3=row.insertCell(2);
			tit3.style.color='blue';
			tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+contot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit3=row.insertCell(3);
			tit3.style.color='blue';
			tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+headtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			debtot=debtot+headtot;
			gcastot=gcastot+castot;
			gcontot=gcontot+contot;
			
			var	headtot=0;	
			var	castot=0;				
			var	contot=0;			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.color='red';
			if(reptyp==1)
				tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			else if(reptyp==2)
				tit1.innerHTML="<b><center>"+heanamkan[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.style.color='red';
			tit3.setAttribute('colspan',3);
			tit3.innerHTML="<b><center>Debit</b>";
			var rowcount3=table.rows.length;
			var row3=table.insertRow(rowcount3);
			var tit1=row3.insertCell(0);
			tit1.innerHTML="<b>Voucher No</b>";
			var tit1=row3.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row3.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit2=row3.insertCell(3);
			tit2.innerHTML="<b>Cash</b>";
			var tit2=row3.insertCell(4);
			tit2.innerHTML="<b>Contra</b>";
			var tit2=row3.insertCell(5);
			tit2.innerHTML="<b>Total</b>";
		}
		////////////Record Inserting////////////////////////
		var s=0;
	for(var a=0;a<rec.length;a++)
	{
		if(heanam[b]==rec[a][0])
		{ 
			s++;
			 if(!(rec[a][7]==0) || rec[a][11]=="Bank Transaction")
			{
				if(s==1)
				{
				 var rowcount3=table.rows.length;
				 table.deleteRow(rowcount3-1);
				 
					var rowcount3=table.rows.length;
					var row3=table.insertRow(rowcount3);
					var tit1=row3.insertCell(0);
					tit1.innerHTML="<b>Voucher No</b>";
					if(rec[a][2]==0)
					{
						var tit1=row3.insertCell(1);
						tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(2);
						tit2.innerHTML="<b>Cash</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Contra</b>";
						var tit2=row3.insertCell(4);
						tit2.innerHTML="<b>Total</b>"; 
					}
					else if(rec[a][11]=="Bank Transaction")
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Account No</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
						var tit2=row3.insertCell(4);
						tit2.innerHTML="<b>Contra</b>";
						var tit2=row3.insertCell(5);
						tit2.innerHTML="<b>Total</b>"; 
					}
					else if((rec[a][3]==0) && !(rec[a][7]==0)) 
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
						var tit2=row3.insertCell(4);
						tit2.innerHTML="<b>Contra</b>";
						var tit2=row3.insertCell(5);
						tit2.innerHTML="<b>Total</b>"; 
					}
										
				}
				var rowcount4=table.rows.length;
				var row4=table.insertRow(rowcount4);
				var tit1=row4.insertCell(0);
				tit1.innerHTML=rec[a][1];
				if(rec[a][2]==0)
				{
					var tit1=row4.insertCell(1);
					tit1.setAttribute('colspan',2);
					if(reptyp==1)
						tit1.innerHTML="<b>"+rec[a][7]+"</b>";
					else if(reptyp==2)
						tit1.innerHTML="<b>"+rec[a][10]+"</b>";
					var tit2=row4.insertCell(2);
					tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(3);
					tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(4);
					tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][6]);
					castot=castot+Number(rec[a][4]);
					contot=contot+Number(rec[a][5]);
					
				}
				else if(rec[a][11]=="Bank Transaction")
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][3];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>"+rec[a][2]+"</b>";
					var tit2=row4.insertCell(3);
					tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(4);
					tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(5);
					tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][6]); 
					castot=castot+Number(rec[a][4]);
					contot=contot+Number(rec[a][5]); 
				}
				else if((rec[a][3]==0) && !(rec[a][7]==0))
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][2];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					if(reptyp==1)
						tit1.innerHTML="<b>"+rec[a][7]+"</b>";
					else if(reptyp==2)
						tit1.innerHTML="<b>"+rec[a][10]+"</b>";
					var tit2=row4.insertCell(3);
					tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(4);
					tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(5);
					tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][6]); 
					castot=castot+Number(rec[a][4]);
					contot=contot+Number(rec[a][5]); 
				}					
				
			} 
			else
			{
				var rowcount4=table.rows.length;
				var row4=table.insertRow(rowcount4);
				var tit1=row4.insertCell(0);
				tit1.innerHTML=rec[a][1];
				var tit1=row4.insertCell(1);
				tit1.innerHTML=rec[a][2];
				var tit2=row4.insertCell(2);
				if(reptyp==1)
					tit2.innerHTML=rec[a][3];
				else if(reptyp==2)
					tit2.innerHTML=rec[a][9];
				var tit2=row4.insertCell(3);
				tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit2=row4.insertCell(4);
				tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit2=row4.insertCell(5);
				tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				headtot=headtot+Number(rec[a][6]);
				castot=castot+Number(rec[a][4]);
				contot=contot+Number(rec[a][5]);
			}
		}
	}
			
			if(b==(heanam.length-1))
			{
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit1=row.insertCell(0);
				tit1.setAttribute('colspan',3);
				tit1.style.textAlign='right';
				tit1.style.color='blue';
				tit1.innerHTML='<b>Debit Total</b>';
				var tit3=row.insertCell(1);
				tit3.style.color='blue';
				tit3.style.textAlign="right";
				tit3.innerHTML="<b>"+castot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit3=row.insertCell(2);
				tit3.style.color='blue';
				tit3.style.textAlign="right";
				tit3.innerHTML="<b>"+contot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit3=row.insertCell(3);
				tit3.style.color='blue';
				tit3.style.textAlign="right";
				tit3.innerHTML="<b>"+headtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				debtot=debtot+headtot;
				gcastot=gcastot+castot;
				gcontot=gcontot+contot;
			}	
}
/////////////////FOOTER//////////////////////
	 var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.style.color='red';
	tit1.innerHTML='<b>Grand Debit Total';
	var tit3=row.insertCell(1);
	tit3.style.color='red';
	tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(gcastot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	var tit3=row.insertCell(2);
	tit3.style.color='red';
	tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(gcontot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	var tit3=row.insertCell(3);
	tit3.style.color='red';
	tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',5);
	tit1.style.textAlign='right';
	tit1.style.color='red';
	if(reptyp==1)
		tit1.innerHTML="<b>"+cashinhandname+"</b>";
	else if(reptyp==2)
		tit1.innerHTML="<b>"+cashinhandnamekan+"</b>";
	var tit2=row1.insertCell(1);
	tit2.style.color='red';
	tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 

	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',5);
	tit1.style.color='red';
	tit1.innerHTML="<b><p align='right'> Debited Balance<br>(Opening Balance-Grand Debit Total)</p></b>";
	var tit3=row.insertCell(1);
	tit3.style.color='red';
	tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+(Number(obcash)-debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	
	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4px"><b>General Cash Book Debit Detail</Font></center><br>');
	mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Date: '+datfor+'</b><br><br>');
	mywin.document.write('<center>'+table.outerHTML+'</center>');

	var table=document.getElementById("table");
	table.style.visibility="hidden";

	/* mywin.print();
	mywin.close(); */

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}	
	}	
		}
		xmlhttp.send(null);
	}
}
function engcre(reptyp)
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 
		var mywin=window.open("");
		xmlhttp.open("GET","maicasengcre.php?bracod="+bracod+"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				var rec;
				var heanam;
				var heanamkan;
				if(data[0]=="no")
				{
					/* mywin.close();
					alert("No Debit"); */
					 rec=0;
					heanam=0;
					heanamkan=0;
				}
				else
				{
					rec=JSON.parse(data[0]); 
					heanam=JSON.parse(data[2]);
					heanamkan=JSON.parse(data[3]);
				}
			var obcash=Number(data[1]).toFixed(2);
			
	/* var table=document.getElementById("table");
	table.style.visibility="visible";	 */
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	 
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',5);
	tit1.innerHTML="<b><center>Account Name</b>";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Total Balance</b>";
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',5);
	if(reptyp==1)
		tit1.innerHTML="<b>"+cashinhandname;
	else if(reptyp==2)
		tit1.innerHTML="<b>"+cashinhandnamekan;
	var tit2=row1.insertCell(1);
	tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
 
	 var table=document.getElementById("table");
	var debtot=0;	
	var gcastot=0;	
	var gcontot=0;	
for(var b=0;b<heanam.length;b++)
{	
		if(b==0)
		{
			var	headtot=0;				
			var	castot=0;				
			var	contot=0;				
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			if(reptyp==1)
				tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			else if(reptyp==2)
				tit1.innerHTML="<b><center>"+heanamkan[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.setAttribute('colspan',3);
			tit3.innerHTML="<b><center>Credit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Cash</b>";
			var tit2=row.insertCell(4);
			tit2.innerHTML="<b>Contra</b>";
			var tit2=row.insertCell(5);
			tit2.innerHTML="<b>Total</b>";
		}
		else
		{
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.textAlign='right';
			tit1.innerHTML='<b> Credit Total</b>';
			var tit3=row.insertCell(1);tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+castot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit3=row.insertCell(2);tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+contot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit3=row.insertCell(3);tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+headtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			debtot=debtot+headtot;
			gcastot=gcastot+castot;
			gcontot=gcontot+contot;
			
			var	headtot=0;			
			var	castot=0;			
			var	contot=0;			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			if(reptyp==1)
				tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			else if(reptyp==2)
				tit1.innerHTML="<b><center>"+heanamkan[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.setAttribute('colspan',3);
			tit3.innerHTML="<b><center>Credit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Cash</b>";
			var tit2=row.insertCell(4);
			tit2.innerHTML="<b>Contra</b>";
			var tit2=row.insertCell(5);
			tit2.innerHTML="<b>Total</b>";
		}
		var s=0;
		for(var a=0;a<rec.length;a++)
		{
			if(heanam[b]==rec[a][0])
			{
				s++;
			 if(!(rec[a][7]==0) || rec[a][11]=="Bank Transaction")
			{
				if(s==1)
				{
				 var rowcount3=table.rows.length;
				 table.deleteRow(rowcount3-1);
				 
					var rowcount3=table.rows.length;
					var row3=table.insertRow(rowcount3);
					var tit1=row3.insertCell(0);
					tit1.innerHTML="<b>Voucher No</b>";
					if(rec[a][2]==0)
					{
						var tit1=row3.insertCell(1);
						tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(2);
						tit2.innerHTML="<b>Cash</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Contra</b>";
						var tit2=row3.insertCell(4);
						tit2.innerHTML="<b>Total</b>"; 
					}
					else if(rec[a][11]=="Bank Transaction")
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Account No</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
						var tit2=row3.insertCell(4);
						tit2.innerHTML="<b>Contra</b>";
						var tit2=row3.insertCell(5);
						tit2.innerHTML="<b>Total</b>"; 
					}
					else if((rec[a][3]==0) && !(rec[a][7]==0))
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
						var tit2=row3.insertCell(4);
						tit2.innerHTML="<b>Contra</b>";
						var tit2=row3.insertCell(5);
						tit2.innerHTML="<b>Total</b>"; 
					}						
				}
				var rowcount4=table.rows.length;
				var row4=table.insertRow(rowcount4);
				var tit1=row4.insertCell(0);
				tit1.innerHTML=rec[a][1];
				if(rec[a][2]==0)
				{
					var tit1=row4.insertCell(1);
					tit1.setAttribute('colspan',2);
					if(reptyp==1)
						tit1.innerHTML="<b>"+rec[a][7]+"</b>";
					else if(reptyp==2)
						tit1.innerHTML="<b>"+rec[a][10]+"</b>";
					var tit2=row4.insertCell(2);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(4);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
					headtot=headtot+Number(rec[a][6]);
					castot=castot+Number(rec[a][4]);
					contot=contot+Number(rec[a][5]);
					
				}
				else if(rec[a][11]=="Bank Transaction")
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][3];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>"+rec[a][2]+"</b>";
					var tit2=row4.insertCell(3);
					tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(4);
					tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(5);
					tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][6]); 
					castot=castot+Number(rec[a][4]);
					contot=contot+Number(rec[a][5]); 
				}
				else if((rec[a][3]==0) && !(rec[a][7]==0))
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][2];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					if(reptyp==1)
						tit1.innerHTML="<b>"+rec[a][7]+"</b>";
					else if(reptyp==2)
						tit1.innerHTML="<b>"+rec[a][10]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
					var tit2=row4.insertCell(4);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
					var tit2=row4.insertCell(5);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
					headtot=headtot+Number(rec[a][6]); 
					castot=castot+Number(rec[a][4]);
					contot=contot+Number(rec[a][5]); 
				}					
				
			} 
			else
			{
				 var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit1=row.insertCell(0);
				tit1.innerHTML=rec[a][1];
				var tit1=row.insertCell(1);
				tit1.innerHTML=rec[a][2];
				var tit2=row.insertCell(2);
				if(reptyp==1)
					tit2.innerHTML=rec[a][3];
				else if(reptyp==2)
					tit2.innerHTML=rec[a][9];
				var tit2=row.insertCell(3);tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit2=row.insertCell(4);tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit2=row.insertCell(5);tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
				headtot=headtot+Number(rec[a][6]);
				castot=castot+Number(rec[a][4]);
				contot=contot+Number(rec[a][5]);
			}
			}
		}
			
			if(b==(heanam.length-1))
			{
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit1=row.insertCell(0);
				tit1.setAttribute('colspan',3);
				tit1.style.textAlign='right';
				tit1.innerHTML='<b> Credit Total</b>';
				var tit3=row.insertCell(1);tit3.style.textAlign="right";
				tit3.innerHTML="<b>"+castot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
				var tit3=row.insertCell(2);tit3.style.textAlign="right";
				tit3.innerHTML="<b>"+contot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
				var tit3=row.insertCell(3);tit3.style.textAlign="right";
				tit3.innerHTML="<b>"+headtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				debtot=debtot+headtot;
				gcastot=gcastot+castot;
				gcontot=gcontot+contot;
			}
	}
	
	//////////////////////////FOOTER//////////////////////////////
	 var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Grand Credit Total</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(gcastot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  
	var tit3=row.insertCell(2);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(gcontot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  
	var tit3=row.insertCell(3);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',5);
	tit1.style.textAlign='right';
	tit1.style.color='red';
	if(reptyp==1)
		tit1.innerHTML="<b>"+cashinhandname;
	else if(reptyp==2)
		tit1.innerHTML="<b>"+cashinhandnamekan;
	var tit2=row1.insertCell(1);
	tit2.style.color='red';
	tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',5);
	tit1.innerHTML="<b><p align='right'> Credited Balance<br>(Opening Balance+Grand Credit Total)</p></b>";
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+(Number(obcash)+debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	
	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>General Cash Book Debit Detail</font></center><br>');
	mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Date: '+datfor+'</b><br><br>');
	mywin.document.write('<center>'+table.outerHTML+'</center>');

	var table=document.getElementById("table");
	table.style.visibility="hidden";

/* 	mywin.print();
	mywin.close(); */

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	}	
		}
		xmlhttp.send(null);
	}
}
function engcrdr(reptyp,btnval)
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 
		if(btnval=="engpdf")
		var mywin=window.open("");
		xmlhttp.open("GET","maicasengcrdr.php?bracod="+bracod+"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				var rec;
				var heanam;
				var heanamkan;
				if(data[0]=="no")
				{
					/* mywin.close();
					alert("No Debit"); */
					 rec=0;
					heanam=0;
					heanamkan=0;
				}
				else
				{
					rec=JSON.parse(data[0]); 
					heanam=JSON.parse(data[2]);
					heanamkan=JSON.parse(data[3]);
				}
			var obcash=Number(data[1]).toFixed(2);
			//alert(rec)
	/* var table=document.getElementById("table");
	table.style.visibility="visible";	 */
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	 
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',8);
	tit1.innerHTML="<b><center>Account Name</b>";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Total Balance</b>";
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',8);
	if(reptyp==1)
		tit1.innerHTML=cashinhandname;
	else if(reptyp==2)
		tit1.innerHTML=cashinhandnamekan;
	var tit2=row1.insertCell(1);
	tit2.style.textAlign="right";
	tit2.innerHTML=obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
 
	 var table=document.getElementById("table");
	var debtot1=0;	
	var debtot=0;
	var crcastot=0;
	var crcontot=0;
	var drcastot=0;
	var drcontot=0;
	var totcascre=0;
	var totcasdeb=0;
	var totconcre=0;
	var totcondeb=0;
for(var b=0;b<heanam.length;b++)
{
	if(b==0)
		{
			var	headtot=0;	
			var	headtot1=0;			
			var	crcas=0;			
			var	crcon=0;			
			var	drcas=0;			
			var	drcon=0;			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			if(reptyp==1)
				tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			else if(reptyp==2)
				tit1.innerHTML="<b><center>"+heanamkan[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.setAttribute('colspan',3);
			tit3.innerHTML="<b><center>Credit</b>";
			var tit3=row.insertCell(2);
			tit3.setAttribute('colspan',3);
			tit3.innerHTML="<b><center>Debit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Cash</b>";
			var tit2=row.insertCell(4);
			tit2.innerHTML="<b>Contra</b>";
			var tit2=row.insertCell(5);
			tit2.innerHTML="<b>Total</b>";
			var tit1=row.insertCell(6);
			tit1.innerHTML="<b>Cash</b>";
			var tit2=row.insertCell(7);
			tit2.innerHTML="<b>Contra</b>";
			var tit2=row.insertCell(8);
			tit2.innerHTML="<b>Total</b>";
		}
		else
		{
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.textAlign='right';
			tit1.innerHTML='<b>Total</b>';
			var tit3=row.insertCell(1);tit3.style.textAlign="right";
			tit3.innerHTML='<b>'+crcas.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit3=row.insertCell(2);tit3.style.textAlign="right";
			tit3.innerHTML='<b>'+crcon.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit3=row.insertCell(3);tit3.style.textAlign="right";
			tit3.innerHTML='<b>'+headtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit3=row.insertCell(4);tit3.style.textAlign="right";
			tit3.innerHTML='<b>'+drcas.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit3=row.insertCell(5);tit3.style.textAlign="right";
			tit3.innerHTML='<b>'+drcon.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit3=row.insertCell(6);tit3.style.textAlign="right";
			tit3.innerHTML='<b>'+headtot1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			debtot=debtot+headtot;
			debtot1=debtot1+headtot1;
			crcastot=crcastot+crcas;
			crcontot=crcontot+crcon;
			drcastot=drcastot+drcas;
			drcontot=drcontot+drcon;
			
			var	headtot=0;	
			var	headtot1=0;	
			var	crcas=0;			
			var	crcon=0;			
			var	drcas=0;			
			var	drcon=0;			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			if(reptyp==1)
				tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			else if(reptyp==2)
				tit1.innerHTML="<b><center>"+heanamkan[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.setAttribute('colspan',3);
			tit3.innerHTML="<b><center>Credit</b>";
			var tit3=row.insertCell(2);
			tit3.setAttribute('colspan',3);
			tit3.innerHTML="<b><center>Debit</b>";
			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Cash</b>";
			var tit2=row.insertCell(4);
			tit2.innerHTML="<b>Contra</b>";
			var tit2=row.insertCell(5);
			tit2.innerHTML="<b>Total</b>";
			var tit1=row.insertCell(6);
			tit1.innerHTML="<b>Cash</b>";
			var tit2=row.insertCell(7);
			tit2.innerHTML="<b>Contra</b>";
			var tit2=row.insertCell(8);
			tit2.innerHTML="<b>Total</b>";
		}
		var s=0;
		for(var a=0;a<rec.length;a++)
		{
			if(heanam[b]==rec[a][0])
			{
				s++;
			 if(!(rec[a][7]==0) || rec[a][14]=="Bank Transaction")
			{
				if(s==1)
				{
				 var rowcount3=table.rows.length;
				 table.deleteRow(rowcount3-1);
				 
					var rowcount3=table.rows.length;
					var row3=table.insertRow(rowcount3);
					var tit1=row3.insertCell(0);
					tit1.innerHTML="<b>Voucher No</b>";
					if(rec[a][2]==0)
					{
						var tit1=row3.insertCell(1);
						tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(2);
						tit2.innerHTML="<b>Cash</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Contra</b>";
						var tit2=row3.insertCell(4);
						tit2.innerHTML="<b>Total</b>"; 
						var tit1=row3.insertCell(5);
						tit1.innerHTML="<b>Cash</b>";
						var tit2=row3.insertCell(6);
						tit2.innerHTML="<b>Contra</b>";
						var tit2=row3.insertCell(7);
						tit2.innerHTML="<b>Total</b>";
					}
					else if(rec[a][14]=="Bank Transaction")
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Account No</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
						var tit2=row3.insertCell(4);
						tit2.innerHTML="<b>Contra</b>";
						var tit2=row3.insertCell(5);
						tit2.innerHTML="<b>Total</b>"; 
						var tit1=row3.insertCell(6);
						tit1.innerHTML="<b>Cash</b>";
						var tit2=row3.insertCell(7);
						tit2.innerHTML="<b>Contra</b>";
						var tit2=row3.insertCell(8);
						tit2.innerHTML="<b>Total</b>";
					}
					else if((rec[a][3]==0) && !(rec[a][7]==0))
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
						var tit2=row3.insertCell(4);
						tit2.innerHTML="<b>Contra</b>";
						var tit2=row3.insertCell(5);
						tit2.innerHTML="<b>Total</b>"; 
						var tit1=row3.insertCell(6);
						tit1.innerHTML="<b>Cash</b>";
						var tit2=row3.insertCell(7);
						tit2.innerHTML="<b>Contra</b>";
						var tit2=row3.insertCell(8);
						tit2.innerHTML="<b>Total</b>";
					}						
				}
				var rowcount4=table.rows.length;
				var row4=table.insertRow(rowcount4);
				var tit1=row4.insertCell(0);
				tit1.innerHTML=rec[a][1];
				if(rec[a][2]==0)
				{
					var tit1=row4.insertCell(1);
					tit1.setAttribute('colspan',2);
					if(reptyp==1)
						tit1.innerHTML="<b>"+rec[a][7]+"</b>";
					else if(reptyp==2)
						tit1.innerHTML="<b>"+rec[a][13]+"</b>";
					var tit2=row4.insertCell(2);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcascre=totcascre+Number(rec[a][4]);
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totconcre=totconcre+Number(rec[a][5]);
					var tit2=row4.insertCell(4);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Cretot
					var tit2=row4.insertCell(5);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][8]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcasdeb=totcasdeb+Number(rec[a][8]);
					var tit2=row4.insertCell(6);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcondeb=totcondeb+Number(rec[a][9]);
					var tit2=row4.insertCell(7);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][10]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //debtot
					headtot=headtot+Number(rec[a][6]);
					headtot1=headtot1+Number(rec[a][10]);
					crcas=crcas+Number(rec[a][4]);
					crcon=crcon+Number(rec[a][5]);
					drcas=drcas+Number(rec[a][8]);
					drcon=drcon+Number(rec[a][9]);
					
				}
				else if(rec[a][14]=="Bank Transaction")
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][3];
					var tit1=row4.insertCell(2);
					tit1.innerHTML="<b>"+rec[a][2]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcascre=totcascre+Number(rec[a][4]);
					var tit2=row4.insertCell(4);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totconcre=totconcre+Number(rec[a][5]);
					var tit2=row4.insertCell(5);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(6);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][8]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcasdeb=totcasdeb+Number(rec[a][8]);
					var tit2=row4.insertCell(7);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcondeb=totcondeb+Number(rec[a][9]);
					var tit2=row4.insertCell(8);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][10]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][6]);
					headtot1=headtot1+Number(rec[a][10]);
					crcas=crcas+Number(rec[a][4]);
					crcon=crcon+Number(rec[a][5]);
					drcas=drcas+Number(rec[a][8]);
					drcon=drcon+Number(rec[a][9]);
				}
				else if((rec[a][3]==0) && !(rec[a][7]==0))
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][2];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					if(reptyp==1)
						tit1.innerHTML="<b>"+rec[a][7]+"</b>";
					else if(reptyp==2)
						tit1.innerHTML="<b>"+rec[a][13]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcascre=totcascre+Number(rec[a][4]);
					var tit2=row4.insertCell(4);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totconcre=totconcre+Number(rec[a][5]);
					var tit2=row4.insertCell(5);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(6);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][8]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcasdeb=totcasdeb+Number(rec[a][8]);
					var tit2=row4.insertCell(7);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcondeb=totcondeb+Number(rec[a][9]);
					var tit2=row4.insertCell(8);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][10]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][6]);
					headtot1=headtot1+Number(rec[a][10]);
					crcas=crcas+Number(rec[a][4]);
					crcon=crcon+Number(rec[a][5]);
					drcas=drcas+Number(rec[a][8]);
					drcon=drcon+Number(rec[a][9]);
				}					
				
			} 
			else
			{
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit1=row.insertCell(0);
				tit1.innerHTML=rec[a][1];
				var tit1=row.insertCell(1);
				tit1.innerHTML=rec[a][2];
				var tit2=row.insertCell(2);
				if(reptyp==1)
					tit2.innerHTML=rec[a][3];
				else if(reptyp==2)
					tit2.innerHTML=rec[a][12];
				var tit2=row.insertCell(3);tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				totcascre=totcascre+Number(rec[a][4]);
				var tit2=row.insertCell(4);tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				totconcre=totconcre+Number(rec[a][5]);
				var tit2=row.insertCell(5);tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit2=row.insertCell(6);tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][8]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				totcasdeb=totcasdeb+Number(rec[a][8]);
				var tit2=row.insertCell(7);tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				totcondeb=totcondeb+Number(rec[a][9]);
				var tit2=row.insertCell(8);tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][10]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				headtot=headtot+Number(rec[a][6]);
				headtot1=headtot1+Number(rec[a][10]);
				crcas=crcas+Number(rec[a][4]);
					crcon=crcon+Number(rec[a][5]);
					drcas=drcas+Number(rec[a][8]);
					drcon=drcon+Number(rec[a][9]);
			}
			}
		}
			
			if(b==(heanam.length-1))
			{
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit1=row.insertCell(0);
				tit1.setAttribute('colspan',3);
				tit1.style.textAlign='right';
				tit1.innerHTML='<b>Total</b>';
				var tit3=row.insertCell(1);tit3.style.textAlign="right";
				tit3.innerHTML='<b>'+crcas.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit3=row.insertCell(2);tit3.style.textAlign="right";
				tit3.innerHTML='<b>'+crcon.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit3=row.insertCell(3);tit3.style.textAlign="right";
				tit3.innerHTML='<b>'+headtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit3=row.insertCell(4);tit3.style.textAlign="right";
				tit3.innerHTML='<b>'+drcas.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit3=row.insertCell(5);tit3.style.textAlign="right";
				tit3.innerHTML='<b>'+drcon.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit3=row.insertCell(6);tit3.style.textAlign="right";
				tit3.innerHTML='<b>'+headtot1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				debtot=debtot+headtot;
				debtot1=debtot1+headtot1;
				crcastot=crcastot+crcas;
				crcontot=crcontot+crcon;
				drcastot=drcastot+drcas;
				drcontot=drcontot+drcon;
			}
	}
	/* alert(totcascre)
	alert(totcondeb)
	alert(totcasdeb)
	alert(totcondeb) */
	 var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b> Grand  Total</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML='<b>'+totcascre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	var tit1=row.insertCell(2);tit3.style.textAlign="right";
	tit1.innerHTML='<b>'+totconcre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	var tit3=row.insertCell(3);tit3.style.textAlign="right";
	tit3.innerHTML='<b>'+debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit3=row.insertCell(4);tit3.style.textAlign="right";
	tit3.innerHTML='<b>'+totcasdeb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit3=row.insertCell(5);tit3.style.textAlign="right";
	tit3.innerHTML='<b>'+totcondeb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit3=row.insertCell(6);tit3.style.textAlign="right";
	tit3.innerHTML='<b>'+debtot1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
	/////////////Checking  A Contra Tally//////////////////
	if(totconcre.toFixed(2)==totcondeb.toFixed(2))
	{
	}
	else
		mywin.alert("Difference Amount In Contra Vouchers.Please Check it.");

	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',8);
	tit1.style.textAlign='right';
	if(reptyp==1)
		tit1.innerHTML=cashinhandname;
	else if(reptyp==2)
		tit1.innerHTML=cashinhandnamekan;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML=obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 	

	 var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',5);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b> Grand Credit Total</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML=debtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	var tit1=row.insertCell(2);
	tit1.setAttribute('colspan',2);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Grand Debit Total</b>';
	var tit3=row.insertCell(3);tit3.style.textAlign="right";
	tit3.innerHTML=debtot1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',8);
	if(reptyp==1)
		tit1.innerHTML='<b><p align="right">'+closingbalancename+'<br>(Opening Balance+Grand Credit Total-Grand Debit Total)</p></b>';
	else if(reptyp==2)
		tit1.innerHTML='<b><p align="right">'+closingbalancenamekan+'<br>(Opening Balance+Grand Credit Total-Grand Debit Total)</p></b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML='<b>'+(Number(obcash)+debtot-debtot1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	 
	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	if(btnval=="engpdf")
	{
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>General Cash Book CR/DR Detail</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Date: '+datfor+'</b><br><br>');
		mywin.document.write('<center>'+table.outerHTML+'</center>');
		var table=document.getElementById("table");
		table.style.visibility="hidden";
		/* mywin.print();
		mywin.close(); */
	}
	else if(btnval=="engexcel")
	{
		//Excel
		var html=text+"<br><center><font size='4'><b>General Cash Book CR/DR Detail</font></center><br>"+
		"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Date: "+datfor+"</b><br><br>"+table.outerHTML;
		window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
		var table=document.getElementById("table");
		table.style.visibility="hidden";
	}

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	}	
		}
		xmlhttp.send(null);
	}
}
///////////////////////////Cash Debit//////////////////////////////
function cashdeb()
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 
		var mywin=window.open("");
		xmlhttp.open("GET","maicascasdeb.php?bracod="+bracod+"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				var rec;
				var heanam;
				if(data[0]=="no")
				{
					/* mywin.close();
					alert("No Debit"); */
					 rec=0;
					heanam=0;
				}
				else
				{
					rec=JSON.parse(data[0]); 
					heanam=JSON.parse(data[2]);
				}
			var obcash=Number(data[1]).toFixed(2);
			
	/* var table=document.getElementById("table");
	table.style.visibility="visible";	 */
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	 
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.innerHTML="<b><center>Account Name</b>";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Total Balance</b>";
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.innerHTML=cashinhandname;
	var tit2=row1.insertCell(1);
	tit2.style.textAlign="right";
	tit2.innerHTML=obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
 
	 var table=document.getElementById("table");
	var debtot=0;

for(var b=0;b<heanam.length;b++)
{	
		if(b==0)
		{
			var	headtot=0;				
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.innerHTML="<b><center>Debit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Cash</b>";
		}
		else
		{
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.textAlign='right';
			tit1.innerHTML='<b>Debit Total</b>';
			var tit3=row.insertCell(1);tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+headtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			debtot=debtot+headtot;

			var	headtot=0;			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.innerHTML="<b><center>Debit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Cash</b>";
		}
		
		var s=0;
	for(var a=0;a<rec.length;a++)
	{
		if(heanam[b]==rec[a][0])
		{ 
			s++;
			 if(!(rec[a][5]==0) || rec[a][6]=="Bank Transaction")
			{
				if(s==1)
				{
				 var rowcount3=table.rows.length;
				 table.deleteRow(rowcount3-1);
				 
					var rowcount3=table.rows.length;
					var row3=table.insertRow(rowcount3);
					var tit1=row3.insertCell(0);
					tit1.innerHTML="<b>Voucher No</b>";
					if(rec[a][2]==0)
					{
						var tit1=row3.insertCell(1);
						tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(2);
						tit2.innerHTML="<b>Cash</b>";
					}
					else if(rec[a][6]=="Bank Transaction")
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Account No</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
					}
					else if((rec[a][3]==0) && !(rec[a][5]==0))
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
					}						
				}
				var rowcount4=table.rows.length;
				var row4=table.insertRow(rowcount4);
				var tit1=row4.insertCell(0);
				tit1.innerHTML=rec[a][1];
				if(rec[a][2]==0)
				{
					var tit1=row4.insertCell(1);
					tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][5]+"</b>";
					var tit2=row4.insertCell(2);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]);
					
				}
				else if(rec[a][6]=="Bank Transaction")
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][3];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][2]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]); 
				}
				else if((rec[a][3]==0) && !(rec[a][5]==0))
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][2];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][5]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]); 
				}					
				
			} 
			else
			{
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit2=row.insertCell(0);
				tit2.innerHTML=rec[a][1];
				var tit1=row.insertCell(1);
				tit1.innerHTML=rec[a][2];
				var tit2=row.insertCell(2);
				tit2.innerHTML=rec[a][3];
				var tit1=row.insertCell(3);tit1.style.textAlign="right";
				tit1.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				headtot=headtot+Number(rec[a][4]);
			}
			}
		}
			
			if(b==(heanam.length-1))
			{
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.textAlign='right';
			tit1.innerHTML='<b>Debit Total</b>';
			var tit3=row.insertCell(1);tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+headtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			debtot=(debtot+headtot).toFixed(2);
			}
	}
	 var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Grand Debit Total</b>';
	var tit3=row.insertCell(1);
	tit3.style.textAlign='right';
	tit3.innerHTML="<b>"+debtot.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML=cashinhandname;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.innerHTML='<b><p align="right"> Cash Debited Balance<br>(Opening Balance-Grand Debit Total)</p></b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+(Number(obcash)-debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>General Cash Book Cash Debit Detail</font></center><br>');
	mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Date: '+datfor+'</b><br><br>');
	mywin.document.write('<center>'+table.outerHTML+'</center>');

	var table=document.getElementById("table");
	table.style.visibility="hidden";

	/* mywin.print();
	mywin.close(); */

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	}	
		}
		xmlhttp.send(null);
	}
}
///////////////////////////Cash Credit//////////////////////////////
function cashcre()
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 
		var mywin=window.open("");
		xmlhttp.open("GET","maicascascre.php?bracod="+bracod+"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				var rec;
				var heanam;
				if(data[0]=="no")
				{
					/* mywin.close();
					alert("No Debit"); */
					 rec=0;
					heanam=0;
				}
				else
				{
					rec=JSON.parse(data[0]); 
					heanam=JSON.parse(data[2]);
				}
			var obcash=Number(data[1]).toFixed(2);
			
	/* var table=document.getElementById("table");
	table.style.visibility="visible";	 */
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	 
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.innerHTML="<b><center>Account Name</b>";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Total Balance</b>";
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.innerHTML=cashinhandname;
	var tit2=row1.insertCell(1);
	tit2.style.textAlign="right";
	tit2.innerHTML=obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
 
	 var table=document.getElementById("table");
	var debtot=0;	
for(var b=0; b<heanam.length;b++)
{
		if(b==0)
		{
			var	headtot=0;				
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.innerHTML="<b><center>Credit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Cash</b>";
		}
		else
		{
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.textAlign='right';
			tit1.innerHTML='<b>Credit Total</b>';
			var tit3=row.insertCell(1);tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+Number(headtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			debtot=debtot+headtot;
		
			var	headtot=0;			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.innerHTML="<b><center>Credit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";		
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Cash</b>";
		}
		
	var s=0;
	for(var a=0;a<rec.length;a++)
	{
		if(heanam[b]==rec[a][0])
		{ 
			s++;
			 if(!(rec[a][5]==0) || rec[a][6]=="Bank Transaction")
			{
				if(s==1)
				{
				 var rowcount3=table.rows.length;
				 table.deleteRow(rowcount3-1);
				 
					var rowcount3=table.rows.length;
					var row3=table.insertRow(rowcount3);
					var tit1=row3.insertCell(0);
					tit1.innerHTML="<b>Voucher No</b>";
					if(rec[a][2]==0)
					{
						var tit1=row3.insertCell(1);
						tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(2);
						tit2.innerHTML="<b>Cash</b>";
					}
					else if(rec[a][6]=="Bank Transaction")
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Account No</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
					}
					else if((rec[a][3]==0) && !(rec[a][5]==0))
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
					}						
				}
				var rowcount4=table.rows.length;
				var row4=table.insertRow(rowcount4);
				var tit1=row4.insertCell(0);
				tit1.innerHTML=rec[a][1];
				if(rec[a][2]==0)
				{
					var tit1=row4.insertCell(1);
					tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][5]+"</b>";
					var tit2=row4.insertCell(2);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]);
					
				}
				else if(rec[a][6]=="Bank Transaction")
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][3];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][2]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]); 
				}
				else if((rec[a][3]==0) && !(rec[a][5]==0))
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][2];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][5]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]); 
				}					
				
			} 
			else
			{
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit2=row.insertCell(0);
				tit2.innerHTML=rec[a][1];
				var tit1=row.insertCell(1);
				tit1.innerHTML=rec[a][2];
				var tit2=row.insertCell(2);
				tit2.innerHTML=rec[a][3];
				var tit1=row.insertCell(3);tit1.style.textAlign="right";
				tit1.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				headtot=headtot+Number(rec[a][4]);
			}
		}
	}
			
		if(b==(heanam.length-1))
		{
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.textAlign='right';
			tit1.innerHTML='<b>Credit Total</b>';
			var tit3=row.insertCell(1);tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+Number(headtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			debtot=debtot+headtot;
		}
	}
	 var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Grand Debit Total</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+cashinhandname;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.innerHTML='<b><p align="right"> Cash Credited Balance<br>(Opening Balance-Grand Debit Total)</p></b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+(Number(obcash)+debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	
	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>General Cash Book Cash Credit Detail</font></center><br>');
	mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Date: '+datfor+'</b><br><br>');
	mywin.document.write('<center>'+table.outerHTML+'</center>');

	var table=document.getElementById("table");
	table.style.visibility="hidden";

	/* mywin.print();
	mywin.close(); */

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	}	
		}
		xmlhttp.send(null);
	}
}
///////////////////////////Cash CR/DR//////////////////////////////
function cashcrdr(btnval)
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{
				if(btnval=="caspdf")
				var mywin=window.open("");
			
		xmlhttp.open("GET","maicascascrdr.php?bracod="+bracod+"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				var rec;
				var heanam;
				if(data[0]=="no")
				{
					/* mywin.close();
					alert("No Debit"); */
					 rec=0;
					heanam=0;
				}
				else
				{
					rec=JSON.parse(data[0]); 
					heanam=JSON.parse(data[2]);
				}
			var obcash=Number(data[1]).toFixed(2);
			
	/* var table=document.getElementById("table");
	table.style.visibility="visible";	 */
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	 
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.innerHTML="<b><center>Account Name</b>";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Total Balance</b>";
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.innerHTML=cashinhandname;
	var tit2=row1.insertCell(1);
	tit2.style.textAlign="right";
	tit2.innerHTML=obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
 
	 var table=document.getElementById("table");
	var debtot1=0;	
	var debtot=0;
	
for(var b=0;b<heanam.length;b++)
{	
		if(b==0)
		{
			var	headtot=0;	
			var	headtot1=0;			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.innerHTML="<b><center>Credit</b>";
			var tit3=row.insertCell(2);
			tit3.innerHTML="<b><center>Debit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Cash</b>";
			var tit1=row.insertCell(4);
			tit1.innerHTML="<b>Cash</b>";
		}
		else
		{
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.textAlign='right';
			tit1.innerHTML='<b>Total</b>';
			var tit3=row.insertCell(1);tit3.style.textAlign="right";
			tit3.innerHTML='<b>'+Number(headtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit1=row.insertCell(2);tit1.style.textAlign="right";
			tit1.innerHTML='<b>'+Number(headtot1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			debtot=debtot+headtot;
			debtot1=debtot1+headtot1;
		
			var	headtot=0;	
			var	headtot1=0;			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.innerHTML="<b><center>Credit</b>";
			var tit3=row.insertCell(2);
			tit3.innerHTML="<b><center>Debit</b>";
			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Cash</b>";
			var tit1=row.insertCell(4);
			tit1.innerHTML="<b>Cash</b>";
		}
		
	var s=0;
	for(var a=0;a<rec.length;a++)
	{
		if(heanam[b]==rec[a][0])
		{ 
			s++;
			 if(!(rec[a][6]==0) || rec[a][7]=="Bank Transaction")
			{
				if(s==1)
				{
				 var rowcount3=table.rows.length;
				 table.deleteRow(rowcount3-1);
				 
					var rowcount3=table.rows.length;
					var row3=table.insertRow(rowcount3);
					var tit1=row3.insertCell(0);
					tit1.innerHTML="<b>Voucher No</b>";
					if(rec[a][2]==0)
					{
						var tit1=row3.insertCell(1);
						tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(2);
						tit2.innerHTML="<b>Cash</b>";
						var tit1=row3.insertCell(3);
						tit1.innerHTML="<b>Cash</b>";
					}
					else if(rec[a][7]=="Bank Transaction")
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Account No</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
						var tit1=row3.insertCell(4);
						tit1.innerHTML="<b>Cash</b>";
					}
					else if((rec[a][3]==0) && !(rec[a][6]==0))
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
						var tit1=row3.insertCell(4);
						tit1.innerHTML="<b>Cash</b>";
					}						
				}
				var rowcount4=table.rows.length;
				var row4=table.insertRow(rowcount4);
				var tit1=row4.insertCell(0);
				tit1.innerHTML=rec[a][1];
				if(rec[a][2]==0)
				{
					var tit1=row4.insertCell(1);
					tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][6]+"</b>";
					var tit2=row4.insertCell(2);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]);
					headtot1=headtot1+Number(rec[a][5]);
					
				}
				else if(rec[a][7]=="Bank Transaction")
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][3];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][2]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(4);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]);
					headtot1=headtot1+Number(rec[a][5]);
				}		
				else if((rec[a][3]==0) && !(rec[a][6]==0))
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][2];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][6]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(4);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]);
					headtot1=headtot1+Number(rec[a][5]);					
				}					
				
			} 
			else
			{
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit2=row.insertCell(0);
				tit2.innerHTML=rec[a][1];
				var tit1=row.insertCell(1);
				tit1.innerHTML=rec[a][2];
				var tit2=row.insertCell(2);
				tit2.innerHTML=rec[a][3];
				var tit1=row.insertCell(3);tit1.style.textAlign="right";
				tit1.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit2=row.insertCell(4);tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				headtot=headtot+Number(rec[a][4]);
				headtot1=headtot1+Number(rec[a][5]);
			}
		}
	}
			
			if(b==(heanam.length-1))
			{
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit1=row.insertCell(0);
				tit1.setAttribute('colspan',3);
				tit1.style.textAlign='right';
				tit1.innerHTML='<b>Total</b>';
				var tit3=row.insertCell(1);tit3.style.textAlign="right";
				tit3.innerHTML='<b>'+Number(headtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit1=row.insertCell(2);tit1.style.textAlign="right";
				tit1.innerHTML='<b>'+Number(headtot1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				debtot=debtot+headtot;
				debtot1=debtot1+headtot1;
			}
	}
	 var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Grand Total</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML='<b>'+Number(debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	var tit1=row.insertCell(2);tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+Number(debtot1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+cashinhandname;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	tit1.innerHTML="<b><p align='right'>Cash Balance: <br>(Opening Balance+Grand Credit Total-Grand Debit Total)</p></b>"; 
	var tit1=row.insertCell(1);tit1.style.textAlign="right";
	tit1.innerHTML="<b>"+(Number(obcash)+debtot-debtot1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	if(btnval=="caspdf")
	{
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>General Cash Book Cash CR/DR Detail</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Date: '+datfor+'</b><br><br>');
		mywin.document.write('<center>'+table.outerHTML+'</center>');

		var table=document.getElementById("table");
		table.style.visibility="hidden";

		/* mywin.print();
		mywin.close(); */
	}
	else if(btnval=="casexcel")
	{
		//Excel
		var html=text+"<br><center><font size='4'><b>General Cash Book Cash CR/DR Detail</font></center><br>"+
		"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Date: "+datfor+"</b><br><br>"+table.outerHTML;
		window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
		var table=document.getElementById("table");
		table.style.visibility="hidden";
	}

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	}	
		}
		xmlhttp.send(null);
	}
}
///////////////////////////Contra Debit//////////////////////////////
function contradeb()
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 
		var mywin=window.open("");
		xmlhttp.open("GET","maicascondeb.php?bracod="+bracod+"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				var rec;
				var heanam;
				if(data[0]=="no")
				{
					/* mywin.close();
					alert("No Debit"); */
					 rec=0;
					heanam=0;
				}
				else
				{
					rec=JSON.parse(data[0]); 
					heanam=JSON.parse(data[2]);
				}
			var obcash=Number(data[1]).toFixed(2);
			
	/* var table=document.getElementById("table");
	table.style.visibility="visible";	 */
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	 
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.innerHTML="<b><center>Account Name</b>";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Total Balance</b>";
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.innerHTML=cashinhandname;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML=obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
 
	 var table=document.getElementById("table");
	var debtot=0;	
	
for(var b=0;b<heanam.length;b++)
{
		if(b==0)
		{
			var	headtot=0;				
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.innerHTML="<b><center>Debit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Contra</b>";
		}
		else
		{
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.textAlign='right';
			tit1.innerHTML='<b>Debit Total</b>';
			var tit3=row.insertCell(1);tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+Number(headtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			debtot=debtot+headtot;
			
			var	headtot=0;			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.innerHTML="<b><center>Debit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Contra</b>";
		}
		
	var s=0;
	for(var a=0;a<rec.length;a++)
	{
		if(heanam[b]==rec[a][0])
		{ 
			s++;
			 if(!(rec[a][5]==0) || rec[a][6]=="Bank Transaction")
			{
				if(s==1)
				{
				 var rowcount3=table.rows.length;
				 table.deleteRow(rowcount3-1);
				 
					var rowcount3=table.rows.length;
					var row3=table.insertRow(rowcount3);
					var tit1=row3.insertCell(0);
					tit1.innerHTML="<b>Voucher No</b>";
					if(rec[a][2]==0)
					{
						var tit1=row3.insertCell(1);
						tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(2);
						tit2.innerHTML="<b>Cash</b>";
					}
					else if(rec[a][6]=="Bank Transaction")
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Account No</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
					}
					else if((rec[a][3]==0) && !(rec[a][5]==0))
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
					}						
				}
				var rowcount4=table.rows.length;
				var row4=table.insertRow(rowcount4);
				var tit1=row4.insertCell(0);
				tit1.innerHTML=rec[a][1];
				if(rec[a][2]==0)
				{
					var tit1=row4.insertCell(1);
					tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][5]+"</b>";
					var tit2=row4.insertCell(2);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]);
					
				}
				else if(rec[a][6]=="Bank Transaction")
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][3];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][2]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]); 
				}
				else if((rec[a][3]==0) && !(rec[a][5]==0))
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][2];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][5]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]); 
				}					
				
			} 
			else
			{
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit2=row.insertCell(0);
				tit2.innerHTML=rec[a][1];
				var tit1=row.insertCell(1);
				tit1.innerHTML=rec[a][2];
				var tit2=row.insertCell(2);
				tit2.innerHTML=rec[a][3];
				var tit1=row.insertCell(3);tit1.style.textAlign="right";
				tit1.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				headtot=headtot+Number(rec[a][4]);
			}
		}
	}
			
		if(b==(heanam.length-1))
		{
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.textAlign='right';
			tit1.innerHTML='<b>Debit Total</b>';
			var tit3=row.insertCell(1);tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+Number(headtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			debtot=debtot+headtot;
		}
	}
	 var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b> Grand Debit Total</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+cashinhandname;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b><p align="right"> Contra Debited Balance<br>(Opening Balance-Grand Debit Total)</p></b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+(Number(obcash)-debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	
	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>General Cash Book Contra Debit Detail</font></center><br>');
	mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Date: '+datfor+'</b><br><br>');
	mywin.document.write('<center>'+table.outerHTML+'</center>');

	var table=document.getElementById("table");
	table.style.visibility="hidden";

	/* mywin.print();
	mywin.close(); */

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	}	
		}
		xmlhttp.send(null);
	}
}
///////////////////////////Contra Credit//////////////////////////////
function contracre()
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 
		var mywin=window.open("");
		xmlhttp.open("GET","maicasconcre.php?bracod="+bracod+"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				var rec;
				var heanam;
				if(data[0]=="no")
				{
					/* mywin.close();
					alert("No Debit"); */
					 rec=0;
					heanam=0;
				}
				else
				{
					rec=JSON.parse(data[0]); 
					heanam=JSON.parse(data[2]);
				}
			var obcash=Number(data[1]).toFixed(2);
			
	/* var table=document.getElementById("table");
	table.style.visibility="visible";	 */
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	 
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.innerHTML="<b><center>Account Name</b>";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Total Balance</b>";
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.innerHTML="<b>"+cashinhandname;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
 
	 var table=document.getElementById("table");
	var debtot=0;	
	
for(var b=0;b<heanam.length;b++)
{
		if(b==0)
		{
			var	headtot=0;				
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.innerHTML="<b><center>Credit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Contra</b>";
		}
		else
		{
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.textAlign='right';
			tit1.innerHTML='<b>Credit Total</b>';
			var tit3=row.insertCell(1);tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+Number(headtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			debtot=debtot+headtot;
			
			var	headtot=0;			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.innerHTML="<b><center>Credit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Contra</b>";
		}
		
	var s=0;
	for(var a=0;a<rec.length;a++)
	{
		if(heanam[b]==rec[a][0])
		{ 
			s++;
			 if(!(rec[a][5]==0) || rec[a][6]=="Bank Transaction")
			{
				if(s==1)
				{
				 var rowcount3=table.rows.length;
				 table.deleteRow(rowcount3-1);
				 
					var rowcount3=table.rows.length;
					var row3=table.insertRow(rowcount3);
					var tit1=row3.insertCell(0);
					tit1.innerHTML="<b>Voucher No</b>";
					if(rec[a][2]==0)
					{
						var tit1=row3.insertCell(1);
						tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(2);
						tit2.innerHTML="<b>Cash</b>";
					}
					else if(rec[a][6]=="Bank Transaction")
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Account No</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
					}
					else if((rec[a][3]==0) && !(rec[a][5]==0))
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
					}						
				}
				var rowcount4=table.rows.length;
				var row4=table.insertRow(rowcount4);
				var tit1=row4.insertCell(0);
				tit1.innerHTML=rec[a][1];
				if(rec[a][2]==0)
				{
					var tit1=row4.insertCell(1);
					tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][5]+"</b>";
					var tit2=row4.insertCell(2);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]);
				}
				else if(rec[a][6]=="Bank Transaction")
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][3];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][2]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]);
				}
				else if((rec[a][3]==0) && !(rec[a][5]==0))
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][2];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][5]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]); 
				}					
				
			} 
			else
			{
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit2=row.insertCell(0);
				tit2.innerHTML=rec[a][1];
				var tit1=row.insertCell(1);
				tit1.innerHTML=rec[a][2];
				var tit2=row.insertCell(2);
				tit2.innerHTML=rec[a][3];
				var tit1=row.insertCell(3);tit1.style.textAlign="right";
				tit1.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				headtot=headtot+Number(rec[a][4]);
			}
		}
	}
			
			if(b==(heanam.length-1))
			{
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit1=row.insertCell(0);
				tit1.setAttribute('colspan',3);
				tit1.style.textAlign='right';
				tit1.innerHTML='<b>Credit Total</b>';
				var tit3=row.insertCell(1);tit3.style.textAlign="right";
				tit3.innerHTML="<b>"+Number(headtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				debtot=debtot+headtot;
			}
	}
	 var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Grand Credit Total</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+cashinhandname;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b><p align="right"> Contra Credited Balance<br>(Opening Balance+Grand Credit Total)</p></b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+(Number(obcash)+debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	
	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>General Cash Book Contra Credit Detail</font></center><br>');
	mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Date: '+datfor+'</b><br><br>');
	mywin.document.write('<center>'+table.outerHTML+'</center>');

	var table=document.getElementById("table");
	table.style.visibility="hidden";

	/* mywin.print();
	mywin.close(); */

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	}	
		}
		xmlhttp.send(null);
	}
}
///////////////////////////Contra CR/DR//////////////////////////////
function contracrdr(btnval)
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{
		if(btnval=="conpdf")
		var mywin=window.open("");
		xmlhttp.open("GET","maicasconcrdr.php?bracod="+bracod+"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				var rec;
				var heanam;
				if(data[0]=="no")
				{
					/* mywin.close();
					alert("No Debit"); */
					 rec=0;
					heanam=0;
				}
				else
				{
					rec=JSON.parse(data[0]); 
					heanam=JSON.parse(data[2]);
				}
			var obcash=Number(data[1]).toFixed(2);
			
	/* var table=document.getElementById("table");
	table.style.visibility="visible";	 */
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	 
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.innerHTML="<b><center>Account Name</b>";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Total Balance</b>";
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.innerHTML=cashinhandname;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML=obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
 
	 var table=document.getElementById("table");
	var debtot1=0;	
	var debtot=0;
	
for(var b=0;b<heanam.length;b++)
{
		if(b==0)
		{
			var	headtot=0;	
			var	headtot1=0;			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.innerHTML="<b><center>Credit</b>";
			var tit3=row.insertCell(2);
			tit3.innerHTML="<b><center>Debit</b>";
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Contra</b>";
			var tit1=row.insertCell(4);
			tit1.innerHTML="<b>Contra</b>";
		}
		else
		{
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.style.textAlign='right';
			tit1.innerHTML='<b>Total</b>';
			var tit3=row.insertCell(1);tit3.style.textAlign="right";
			tit3.innerHTML="<b>"+Number(headtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit1=row.insertCell(2);tit1.style.textAlign="right";
			tit1.innerHTML='<b>'+Number(headtot1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			debtot=debtot+headtot;
			debtot1=debtot1+headtot1;
			
			var	headtot=0;	
			var	headtot1=0;			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>"+heanam[b]+"</b>";
			var tit3=row.insertCell(1);
			tit3.innerHTML="<b><center>Credit</b>";
			var tit3=row.insertCell(2);
			tit3.innerHTML="<b><center>Debit</b>";
			
			var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit2=row.insertCell(0);
			tit2.innerHTML="<b>Voucher No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Account No</b>";
			var tit2=row.insertCell(2);
			tit2.innerHTML="<b>Accounter Name</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Contra</b>";
			var tit1=row.insertCell(4);
			tit1.innerHTML="<b>Contra</b>";
		}
		
	var s=0;
	for(var a=0;a<rec.length;a++)
	{
		if(heanam[b]==rec[a][0])
		{ 
			s++;
			 if(!(rec[a][6]==0) || rec[a][7]=="Bank Transaction")
			{
				if(s==1)
				{
				 var rowcount3=table.rows.length;
				 table.deleteRow(rowcount3-1);
				 
					var rowcount3=table.rows.length;
					var row3=table.insertRow(rowcount3);
					var tit1=row3.insertCell(0);
					tit1.innerHTML="<b>Voucher No</b>";
					if(rec[a][2]==0)
					{
						var tit1=row3.insertCell(1);
						tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(2);
						tit2.innerHTML="<b>Cash</b>";
						var tit1=row3.insertCell(3);
						tit1.innerHTML="<b>Cash</b>";
					}
					else if(rec[a][7]=="Bank Transaction")
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Account No</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
						var tit1=row3.insertCell(4);
						tit1.innerHTML="<b>Cash</b>";
					}
					else if((rec[a][3]==0) && !(rec[a][6]==0))
					{
						var tit1=row3.insertCell(1);
						tit1.innerHTML="<b>Narration</b>";
						var tit1=row3.insertCell(2);
						//tit1.setAttribute('colspan',2);
						tit1.innerHTML="<b>Sub-Head Name</b>";
						var tit2=row3.insertCell(3);
						tit2.innerHTML="<b>Cash</b>";
						var tit1=row3.insertCell(4);
						tit1.innerHTML="<b>Cash</b>";
					}						
				}
				var rowcount4=table.rows.length;
				var row4=table.insertRow(rowcount4);
				var tit1=row4.insertCell(0);
				tit1.innerHTML=rec[a][1];
				if(rec[a][2]==0)
				{
					var tit1=row4.insertCell(1);
					tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][6]+"</b>";
					var tit2=row4.insertCell(2);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]);
					headtot1=headtot1+Number(rec[a][5]);
					
				}
				else if(rec[a][7]=="Bank Transaction")
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][3];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][2]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(4);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]);
					headtot1=headtot1+Number(rec[a][5]);
				}
				else if((rec[a][3]==0) && !(rec[a][6]==0))
				{
					var tit1=row4.insertCell(1);
					tit1.innerHTML=rec[a][2];
					var tit1=row4.insertCell(2);
					//tit1.setAttribute('colspan',2);
					tit1.innerHTML="<b>"+rec[a][6]+"</b>";
					var tit2=row4.insertCell(3);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit2=row4.insertCell(4);tit2.style.textAlign="right";
					tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					headtot=headtot+Number(rec[a][4]);
					headtot1=headtot1+Number(rec[a][5]);					
				}					
				
			} 
			else
			{
				 var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit2=row.insertCell(0);
				tit2.innerHTML=rec[a][1];
				var tit1=row.insertCell(1);
				tit1.innerHTML=rec[a][2];
				var tit2=row.insertCell(2);
				tit2.innerHTML=rec[a][3];
				var tit1=row.insertCell(3);tit1.style.textAlign="right";
				tit1.innerHTML=Number(rec[a][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit2=row.insertCell(4);tit2.style.textAlign="right";
				tit2.innerHTML=Number(rec[a][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				headtot=headtot+Number(rec[a][4]);
				headtot1=headtot1+Number(rec[a][5]);
			}
		}
	}
			
			if(b==(heanam.length-1))
			{
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit1=row.insertCell(0);
				tit1.setAttribute('colspan',3);
				tit1.style.textAlign='right';
				tit1.innerHTML='<b>Total</b>';
				var tit3=row.insertCell(1);tit3.style.textAlign="right";
				tit3.innerHTML="<b>"+Number(headtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				var tit1=row.insertCell(2);tit1.style.textAlign="right";
				tit1.innerHTML='<b>'+Number(headtot1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				debtot=debtot+headtot;
				debtot1=debtot1+headtot1;
			}
	}
	 var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Grand Total</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
	var tit1=row.insertCell(2);tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+Number(debtot1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+cashinhandname;
	var tit2=row1.insertCell(1);
	tit2.style.textAlign='right';tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.style.textAlign='right';
	tit1.setAttribute('colspan',4);
	tit1.innerHTML='<b><p align="right"> Contra Balance<br>(Opening Balance+Grand Credit Total-Grand Debit Total)</p></b>';
	var tit3=row.insertCell(1);
	tit3.style.textAlign='right';tit3.style.textAlign="right";
	tit3.innerHTML='<b>'+(Number(obcash)+debtot-debtot1).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  
	
	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	if(btnval=="conpdf")
	{
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>General Cash Book Contra CR/DR Detail</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Date: '+datfor+'</b><br><br>');
		mywin.document.write('<center>'+table.outerHTML+'</center>');

		var table=document.getElementById("table");
		table.style.visibility="hidden";

		/* mywin.print();
		mywin.close(); */
	}
	else if(btnval=="conexcel")
	{
		//Excel
		var html=text+"<br><center><font size='4'><b>General Cash Book Contra CR/DR Detail</font></center><br>"+
		"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Date: "+datfor+"</b><br><br>"+table.outerHTML;
		window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
		var table=document.getElementById("table");
		table.style.visibility="hidden";
	}

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	}	
		}
		xmlhttp.send(null);
	}
}
////////////////////////////Main CASH BOOK//////////////////////////////////////
//////////1.Debit
 function gendebeng(reptyp)
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{
				var mywin=window.open("");
		xmlhttp.open("GET","gencasengdeb.php?bracod="+bracod+"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				if(data[0]=="no")
				{
					mywin.close();
					alert("No Debit");
				}
				else
				{
				var rec=JSON.parse(data[0]); 
				var obcash=Number(data[1]).toFixed(2);
			
	/* var table=document.getElementById("table");
	table.style.visibility="visible";	 */
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	 
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.innerHTML="<b><center>Account Name</b>";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Total Balance</b>";
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',4);
	if(reptyp==1)
		tit1.innerHTML="<b>"+cashinhandname;
	else if(reptyp==2)
		tit1.innerHTML="<b>"+cashinhandnamekan;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
 
	 var table=document.getElementById("table");
	 var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.innerHTML="<b>Sl.No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b><center>Head Name</b>";
			var tit1=row.insertCell(2);
			tit1.innerHTML="<b>Cash</b>";
			var tit2=row.insertCell(3);
			tit2.innerHTML="<b>Contra</b>";
			var tit2=row.insertCell(4);
			tit2.innerHTML="<b>Total</b>";
	var debtot=0;
	var castot=0;
	var contot=0;
	var slno=1;
	
	for(var a=0;a<rec.length;a++)
	{var t=0;
		if(!(rec[a][3]==0))
		{			
			 var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.innerHTML=slno;
			var tit1=row.insertCell(1);
			if(reptyp==1)
				tit1.innerHTML=rec[a][0];
			else if(reptyp==2)
				tit1.innerHTML=rec[a][4];
			var tit2=row.insertCell(2);tit2.style.textAlign="right";
			var cash=Number(rec[a][1]);
			tit2.innerHTML=cash.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit2=row.insertCell(3);tit2.style.textAlign="right";
			var con=Number(rec[a][2]);
			tit2.innerHTML=con.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit1=row.insertCell(4);tit1.style.textAlign="right";
			var totdeb=Number(rec[a][3]);
			tit1.innerHTML=totdeb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			t=totdeb.toFixed(2);
			debtot=debtot+Number(t);
			castot=castot+cash;
			contot=contot+con;
			//alert(debtot);
			slno++;
		}
	}

	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',2);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Debit Total</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit3=row.insertCell(2);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(castot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit3=row.insertCell(3);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(contot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	if(reptyp==1)
		tit1.innerHTML="<b>"+cashinhandname;
	else if(reptyp==2)
		tit1.innerHTML="<b>"+cashinhandnamekan;
	var tit2=row1.insertCell(1);
	tit2.innerHTML="<b>"+obcash;
	
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b> Debited Balance<br>(Opening Balance-Debit Total)</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+(Number(obcash)-Number(debtot)).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>Main Cash Book Debit Detail</font></center><br>');
	mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Date: '+datfor+'</b><br><br>');
	mywin.document.write('<center>'+table.outerHTML+'</center>');

	var table=document.getElementById("table");
	table.style.visibility="hidden";

	/* mywin.print();
	mywin.close(); */

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
				}
	}	
		}
		xmlhttp.send(null);
	}
} 
//////////2.Credit
 function gencreeng(reptyp)
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 
		var mywin=window.open("");
		xmlhttp.open("GET","gencasengcre.php?bracod="+bracod+"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState == 4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				if(data[0]=="no")
				{
					mywin.close();
					alert("No Credit");
				}
				else
				{
				var rec=JSON.parse(data[0]); 
				var obcash=Number(data[1]).toFixed(2);
			
	/*var table=document.getElementById("table");
	table.style.visibility="visible";*/
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	 
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.innerHTML="<b><center>Account Name</b>";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Total Balance</b>";
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',4);
	if(reptyp==1)
		tit1.innerHTML="<b>"+cashinhandname;
	else if(reptyp==2)
		tit1.innerHTML="<b>"+cashinhandnamekan;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML=obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
 
	 var table=document.getElementById("table");
	 var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.innerHTML="<b>Sl.No</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b><center>Head Name</b>";
			var tit1=row.insertCell(2);
			tit1.innerHTML="<b>Cash</b>";
			var tit2=row.insertCell(3);
			tit2.innerHTML="<b>Contra</b>";
			var tit2=row.insertCell(4);
			tit2.innerHTML="<b>Total</b>";
	var debtot=0;
	var castot=0;
	var contot=0;
	var slno=1;
	
	for(var a=0;a<rec.length;a++)
	{var t=0;
		if(!(rec[a][3]==0))
		{			
			 var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.innerHTML=slno;
			var tit1=row.insertCell(1);
			if(reptyp==1)
				tit1.innerHTML=rec[a][0];
			else if(reptyp==2)
				tit1.innerHTML=rec[a][4];
			var tit2=row.insertCell(2);
			var cash=Number(rec[a][1]);tit2.style.textAlign="right";
			tit2.innerHTML=cash.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit2=row.insertCell(3);tit2.style.textAlign="right";
			var con=Number(rec[a][2]);tit2.style.textAlign="right";
			tit2.innerHTML=con.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit1=row.insertCell(4);tit1.style.textAlign="right";
			var totdeb=Number(rec[a][3]);
			tit1.innerHTML=totdeb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			t=totdeb.toFixed(2);
			debtot=debtot+Number(t);
			castot=castot+cash;
			contot=contot+con;
			//alert(debtot);
			slno++;
		}
	}

	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',2);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b> Credit Total</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit3=row.insertCell(2);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(castot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit3=row.insertCell(3);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(contot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	if(reptyp==1)
		tit1.innerHTML="<b>"+cashinhandname;
	else if(reptyp==2)
		tit1.innerHTML="<b>"+cashinhandnamekan;
	var tit2=row1.insertCell(1);
	tit2.innerHTML="<b>"+obcash;
	
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b> Credited Balance<br>(Opening Balance+Credit Total)</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+(Number(obcash)+Number(debtot)).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>Main Cash Book Credit Detail</font></center><br>');
	mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Date: '+datfor+'</b><br><br>');
	mywin.document.write('<center>'+table.outerHTML+'</center>');

	var table=document.getElementById("table");
	table.style.visibility="hidden";

	/* mywin.print();
	mywin.close(); */

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
				}
	}	
		}
		xmlhttp.send(null);
	}
} 
//////////2.Credit
function gencrdreng(reptyp,btnval)
{
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{
		if(btnval=="engpdf")
		var mywin=window.open("");
		xmlhttp.open("GET","gencasengcrdr.php?bracod="+bracod+"&dat="+dat,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				if(data[0]=="no")
				{
					if(btnval=="engpdf")
					mywin.close();
					alert("No CR/DR");
				}
				else
				{
				var rec=JSON.parse(data[0]); 
				var obcash=Number(data[1]).toFixed(2);
			
	/* var table=document.getElementById("table");
	table.style.visibility="visible";	 */
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	 
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',7);
	tit1.innerHTML="<b><center>Account Name</b>";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Total Balance</b>";
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',7);
	if(reptyp==1)
		tit1.innerHTML="<b>"+cashinhandname;
	else if(reptyp==2)
		tit1.innerHTML="<b>"+cashinhandnamekan;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); 
 
	 var table=document.getElementById("table");
	 var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.setAttribute('rowspan',2);
			tit1.innerHTML="<b>Sl.No</b>";
			var tit1=row.insertCell(1);
			tit1.setAttribute('rowspan',2);
			tit1.innerHTML="<b><center>Head Name</b>";
			var tit1=row.insertCell(2);
			tit1.setAttribute('colspan',3);
			tit1.innerHTML="<b><center>Credit</center></b>";
			var tit2=row.insertCell(3);
			tit2.setAttribute('colspan',3);
			tit2.innerHTML="<b><center>Debit</center></b>";
			 var table=document.getElementById("table");
		var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.innerHTML="<b>Cash</b>";
			var tit1=row.insertCell(1);
			tit1.innerHTML="<b>Contra</b>";
			var tit1=row.insertCell(2);
			tit1.innerHTML="<b>Total</b>";
			var tit1=row.insertCell(3);
			tit1.innerHTML="<b>Cash</b>";
			var tit1=row.insertCell(4);
			tit1.innerHTML="<b>Contra</b>";
			var tit1=row.insertCell(5);
			tit1.innerHTML="<b>Total</b>";
			
		var cretot=0;	
		var debtot=0;
		var crcastot=0;
		var crcontot=0;
		var drcastot=0;
		var drcontot=0;
		
		var slno=1;
	for(var a=0;a<rec.length;a++)
	{
		var t=0;
		var t2=0;
		if((!(rec[a][3]==0))||(!(rec[a][6]==0)))
		{			
			 var rowcount1=table.rows.length;
			var row=table.insertRow(rowcount1);
			var tit1=row.insertCell(0);
			tit1.innerHTML=slno;
			var tit1=row.insertCell(1);
			if(reptyp==1)
				tit1.innerHTML=rec[a][0];
			else if(reptyp==2)
				tit1.innerHTML=rec[a][7];
			var tit2=row.insertCell(2);
			var cash=Number(rec[a][1]);tit2.style.textAlign="right";
			tit2.innerHTML=cash.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit2=row.insertCell(3);tit2.style.textAlign="right";
			var con=Number(rec[a][2]);
			tit2.innerHTML=con.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit1=row.insertCell(4);tit1.style.textAlign="right";
			var totdeb=Number(rec[a][3]);
			tit1.innerHTML=totdeb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit2=row.insertCell(5);tit2.style.textAlign="right";
			var cash1=Number(rec[a][4]);
			tit2.innerHTML=cash1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit2=row.insertCell(6);tit2.style.textAlign="right";
			var con2=Number(rec[a][5]);
			tit2.innerHTML=con2.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			var tit1=row.insertCell(7);tit1.style.textAlign="right";
			var totdeb2=Number(rec[a][6]);
			tit1.innerHTML=totdeb2.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			
			t=totdeb.toFixed(2);
			cretot=cretot+Number(t);
			
			t2=totdeb2.toFixed(2);
			debtot=debtot+Number(t2);
			crcastot=crcastot+cash;
			crcontot=crcontot+con;
			drcastot=drcastot+cash1;
			drcontot=drcontot+con2;
			//alert(debtot);
			slno++;
		}
	}

	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',2)
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(crcastot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit3=row.insertCell(2);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(crcontot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit3=row.insertCell(3);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(cretot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit3=row.insertCell(4);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(drcastot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit3=row.insertCell(5);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(drcontot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit3=row.insertCell(6);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+Number(debtot).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
	/////////////Checking  A Contra Tally//////////////////
	if(Number(crcontot).toFixed(2)==Number(drcontot).toFixed(2))
	{
	}
	else
		mywin.alert("Difference Amount In Contra Vouchers.Please Check it.");
	
	var rowcount=table.rows.length;
	var row1=table.insertRow(rowcount);
	var tit1=row1.insertCell(0);
	tit1.setAttribute('colspan',7);
	tit1.style.textAlign='right';
	if(reptyp==1)
		tit1.innerHTML="<b>"+cashinhandname;
	else if(reptyp==2)
		tit1.innerHTML="<b>"+cashinhandnamekan;
	var tit2=row1.insertCell(1);tit2.style.textAlign="right";
	tit2.innerHTML="<b>"+obcash.toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',7);
	tit1.style.textAlign='right';
	if(reptyp==1)
		tit1.innerHTML='<b>'+closingbalancename+'<br>(Opening Balance+Credit Total-Debit Total)</b>';
	else if(reptyp==2)
		tit1.innerHTML='<b>'+closingbalancenamekan+'<br>(Opening Balance+Credit Total-Debit Total)</b>';
	var tit3=row.insertCell(1);tit3.style.textAlign="right";
	tit3.innerHTML="<b>"+(Number(obcash)+Number(cretot)-Number(debtot)).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	if(btnval=="engpdf")
	{
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Main Cash Book CR/DR Detail</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Date: '+datfor+'</b><br><br>');
		mywin.document.write('<center>'+table.outerHTML+'</center>');

		var table=document.getElementById("table");
		table.style.visibility="hidden";

		/* mywin.print();
		mywin.close(); */
	}
	else if(btnval="engexcel")
	{
		//Excel
		var html=text+"<br><center><font size='4'><b>Main Cash Book CR/DR Detail</font></center><br>"+
		"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Date: "+datfor+"</b><br><br>"+table.outerHTML;
		window.open('data:application/vnd.ms-excel,'+encodeURIComponent(html));
		var table=document.getElementById("table");
		table.style.visibility="hidden";
	}

	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
				}
	}	
		}
		xmlhttp.send(null);
	}
} 
 </script>
</head>
<body  oncontextmenu="return false">

<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>


<?php include "formhead.php"; ?>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary">
				  <div class="panel-heading">
				  <h3 class="panel-title"><font color="#feb588" size="5">Branch Name : </font>
				  <font color="white" size="5"><?php echo $_SESSION['branchname'];?>
					&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
					<b>CASH BOOK</b></center></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" >
<table  style="width:10%">

<tr>
<td ><font color="red">*</font>Date <br>
<input type="date" name="dat" id="dat"  value="<?php echo $_SESSION["logdate"];?>" 
required style="width:163px"></td>
<td>
<?php
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
echo '<br><font color="red">*</font>Branch Code<br>
<select name="bracod"  id="bracod" onchange="printbranam(this.value)" style="width:170;height:30"/>';
echo '<option value=0></option>';
$status=1; //Exist Branch Select
$sql1="select bracod from branchmaster where sta='".$status."' order by bracod";
$sql2="select branameng from branchmaster where sta='".$status."' order by branameng";

$res1=mysqli_query($con,$sql1);
$res2=mysqli_query($con,$sql2);

if($res1)
{
	while($rec1=mysqli_fetch_array($res1))
	{
		echo '<option>'.$rec1[0].'</option>';	
	}
	echo '</select>';
}

echo '<br><br></td>
<td><br>
<font color="red">*</font>Branch Name<br>
<select name="branam" id="branam" onchange="printbracod(this.value)"  style="width:170;height:30"/>';
echo '<option value=0></option>';
if($res2)
{
	while($rec2=mysqli_fetch_array($res2))
	{
		echo '<option>'.$rec2[0].'</option>';	
	}
	echo '</select>';
}
?>
<br><br></td>
</tr>


<tr>
<td colspan="3">
<center><table  style="width:50%;align:left;background-color:white" style="width:100%">
<tr style="border-bottom:1px solid #000; border-top:1px solid #000;">
<td colspan="18" style="border-right:1px solid #000;border-left:1px solid #000;" ><br><center>
<button type="button" onclick="generate()" class="btn btn-info" style="width:170px;background-color:#b44c76;height:45px;font-size:20px">Generate </button>
<br><br>
</td>
</tr>

<tr style=" border-top:1px solid #000;">
<td colspan="9" align="center" style="border-right:1px solid #000;border-left:1px solid #000;" >
<br>
<b><u> SHOW GENERAL CASH BOOK</b></td>
<td colspan="9" align="center" style="border-right:1px solid #000;border-left:1px solid #000;" >
<br>
<b> <u>SHOW MAIN CASH BOOK</b></td>
</tr>

<tr  style=" border-bottom:1px solid #000;">
<td style="border-left:1px solid #000;"> &nbsp; &nbsp; </td>
<td  ><br>
<button type="button" onclick="engdeb(1)" class="btn btn-info" style="width:90px;">Eng DR</button><br><br>
<button type="button" onclick="engdeb(2)" class="btn btn-info" style="width:90px;">Kan DR</button><br><br>
<button type="button" onclick="cashdeb()" class="btn btn-info" style="width:90px;">Cash DR</button><br><br>
<button type="button" onclick="contradeb()" class="btn btn-info" style="width:90px;">Contra DR</button><br><br>
</td>
<td> &nbsp; </td>

<td><br>
<button type="button" onclick="engcre(1)" class="btn btn-info" style="width:90px;">Eng CR </button><br><br>
<button type="button" onclick="engcre(2)" class="btn btn-info" style="width:90px;">Kan CR</button><br><br>
<button type="button" onclick="cashcre()" class="btn btn-info" style="width:90px;">Cash CR</button><br><br>
<button type="button" onclick="contracre()" class="btn btn-info" style="width:90px;">Contra CR</button><br><br>
</td>
<td> &nbsp; </td>

<td>
<button type="button" value="engpdf" onclick="engcrdr(1,this.value)" class="btn btn-info" style="width:110px;">Eng DR/CR</button><br><br>
<button type="button" value="engpdf" onclick="engcrdr(2,this.value)" class="btn btn-info" style="width:110px;">Kan DR/CR</button><br><br>
<button type="button" value="caspdf" onclick="cashcrdr(this.value)" class="btn btn-info" style="width:110px;">Cash DR/CR</button><br><br>
<button type="button" value="conpdf" onclick="contracrdr(this.value)" class="btn btn-info" style="width:110px;">Contra DR/CR</button>
</td>
<td> &nbsp; </td>

<td>
<button type="button" value="engexcel" onclick="engcrdr(1,this.value)" class="btn btn-info" style="width:160;">Eng DR/CR to Excel</button><br><br>
<button type="button" value="engexcel" onclick="engcrdr(2,this.value)" class="btn btn-info" style="width:160;">Kan DR/CR to Excel</button><br><br>
<button type="button" value="casexcel" onclick="cashcrdr(this.value)" class="btn btn-info" style="width:160;">Cash DR/CR to Excel</button><br><br>
<button type="button" value="conexcel" onclick="contracrdr(this.value)" class="btn btn-info" style="width:160;">Contra DR/CR to Excel</button>
</td>
<td style="border-right:1px solid #000;"> &nbsp; </td>

<td > &nbsp; &nbsp; </td>
<td rowspan="2"  ><button type="button" onclick="gendebeng(1)" class="btn btn-info" style="width:90px;">Eng DR</button><br><br>
<button type="button" onclick="gendebeng(2)" class="btn btn-info" style="width:90px;">Kan DR </button><br><br></td>
<td> &nbsp; </td>
<td rowspan="2"><button type="button" onclick="gencreeng(1)" class="btn btn-info" style="width:90px;">Eng CR</button><br><br>
<button type="button" onclick="gencreeng(2)" class="btn btn-info" style="width:90px;">Kan CR</button><br><br></td>
<td> &nbsp; </td>
<td rowspan="2" ><button type="button" value="engpdf" onclick="gencrdreng(1,this.value)" class="btn btn-info" style="width:90px;">Eng DR/CR</button><br><br>
<button type="button" value="engpdf" onclick="gencrdreng(2,this.value)" class="btn btn-info" style="width:90px;">Kan DR/CR</button><br><br>
</td>
<td> &nbsp; </td>
<td rowspan="2" ><button type="button" value="engexcel" onclick="gencrdreng(1,this.value)" class="btn btn-info" style="width:150px;">Eng DR/CR to Excel</button><br><br>
<button type="button" value="engexcel" onclick="gencrdreng(2,this.value)" class="btn btn-info" style="width:150px;">Kan DR/CR to Excel</button><br><br>
</td>
<td style="border-right:1px solid #000;"> &nbsp; </td>
</tr>

</table>
</td>
</tr>

<tr><td colspan="5"><center><br>
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></td>
</tr>


<tr>
<td colspan="5">
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table" style="font-size:12;">
</table>
</td>
</tr>

</table></center>

</form></center>
</div>
</div>
</div>
</body>
</html>