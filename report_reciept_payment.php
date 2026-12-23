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
<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="bracodnam.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script src="headnamefetch.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
	  var table=document.getElementById("table");
 table.style.visibility="hidden";
  var table=document.getElementById("table4");
 table.style.visibility="hidden";
 document.form.stadat.focus(); 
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
var dat1;
var dat2;
function printdate()
{
	var stadat=new Date(document.form.stadat.value);
	var staday=stadat.getUTCDate();
	var stamon=stadat.getUTCMonth();
	var stayea=stadat.getUTCFullYear();
	dat1=staday+"/"+(stamon+1)+"/"+stayea;
	var enddat=new Date(document.form.enddat.value);
	var endday=enddat.getUTCDate();
	var endmon=enddat.getUTCMonth();
	var endyea=enddat.getUTCFullYear();
	dat2=endday+"/"+(endmon+1)+"/"+endyea;
}
//Global Declaration 
var cashcre;
var cashdeb;
var opebal=0;
function generate()
{
	var bracod=document.form.bracod.value;
	var stadat1=document.form.stadat.value;
	var enddat1=document.form.enddat.value;
	
	if(xmlhttp && bracod==-1)
	{
		opebal=0;
		//Showing loading image//////////////////
		document.getElementById("loaimg").src="loading_image.gif";
		xmlhttp.open("GET","conreppayrep.php?bracod="+bracod+
				 "&dat="+stadat1+"&enddat="+enddat1,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				document.getElementById("loaimg").src="";
				var data =xmlhttp.responseText.split("||");
				 if(data[0]=="inserted")
				 {
					alert("Genereted Successfully");
					opebal=	data[1];
				 }
				else 
				{
					alert("No Record"); 
					alert(xmlhttp.responseText);
				}
			}	
		}
		xmlhttp.send(null);
	}
	else if(xmlhttp && bracod!=0)
	{
		opebal=0;		
		//Showing loading image//////////////////
		document.getElementById("loaimg").src="loading_image.gif";
		
		 xmlhttp.open("GET","reppayrep.php?bracod="+bracod+
				 "&dat="+stadat1+"&enddat="+enddat1,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				document.getElementById("loaimg").src="";
				
				var data =xmlhttp.responseText.split("||");
				 if(data[0]=="inserted")
				 {
					alert("Genereted Successfully");
					 /* cashcre=data[1]; 
					cashdeb=data[2]; */
					opebal=	data[1];	
						//alert(data[1])
				 }
				else 
				{
					alert("No Record"); 
					alert(xmlhttp.responseText);
				}
			}	
		}
		xmlhttp.send(null);
	}
}
function onesidrecpay(btnval)
{
	var bracod=document.form.bracod.value;
	var stadat1=document.form.stadat.value;
	var enddat1=document.form.enddat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 
		if(btnval=="engpdf")
		var mywin=window.open("");
	
		xmlhttp.open("GET","recpaycrdr.php?bracod="+bracod+
				 "&dat="+stadat1,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data1=xmlhttp.responseText.split("||");
				var data;
				if(data1[0]=="no")
				{
					/* if(btnval=="engpdf")
					mywin.close();
					alert("No Receipt/Payament"); */
					data=0;
				}
			else
			{
				data=JSON.parse(data1[0]);
			}
	var table1=document.getElementById("table3");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
				
	/* var table=document.getElementById("table");
	table.style.visibility="visible"; */
	var ob=0;
	var table=document.getElementById("table3");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		tit1.innerHTML="<center><b>Head Name</b>";
		var tit2=row.insertCell(1);
		tit2.innerHTML="<center><b>Receipt</b>";
		var tit2=row.insertCell(2);
		tit2.innerHTML="<center><b>Payament</b>";
	
	//Opening Balance
		var table=document.getElementById("table3");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		tit1.innerHTML="<b>"+cashinhandname+"</b>";
		var tit2=row.insertCell(1);
		ob=Number(opebal);
		tit2.innerHTML="<p align='right'><b>"+Number(ob).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";	
		var tit2=row.insertCell(2);
		var zero=0;
		tit2.innerHTML="<p align='right'><b>"+Number(zero).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";
		
//Dispaying Head wise CR DR
var recbal=0;
var paybal=0;
for(var a=0;a<data.length;a++)
{
		var table1=document.getElementById("table3");
		var rowcount1=table1.rows.length;
		var row=table1.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		tit1.innerHTML=data[a][0];
		var tit2=row.insertCell(1);
		var cash1=Number(data[a][1]);
		recbal=recbal+cash1;
		tit2.innerHTML="<p align='right'>"+cash1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p>";	
		var tit2=row.insertCell(2);
		var cash2=Number(data[a][2]);
		paybal=paybal+cash2;
		tit2.innerHTML="<p align='right'>"+cash2.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p>";	
}
var cb=0;
var rectot=recbal+ob;
cb=rectot-paybal;

//Total Rec And Pay
var table=document.getElementById("table3");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		tit1.innerHTML="<b>Total</b>";
		var tit2=row.insertCell(1);
		var zero=0;
		tit2.innerHTML="<p align='right'><b>"+recbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";
		var tit2=row.insertCell(2);
		cb=Number(cb);
		tit2.innerHTML="<p align='right'><b>"+paybal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";

//Closing Balance
		var table=document.getElementById("table3");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		tit1.innerHTML="<b>"+closingbalancename+"</b>";
		var tit2=row.insertCell(1);
		var zero=0;
		tit2.innerHTML="<p align='right'><b>"+Number(zero).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";
		var tit2=row.insertCell(2);
		cb=Number(cb);
		tit2.innerHTML="<p align='right'><b>"+cb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";
		
		var paytot=paybal+cb;
	
	var table1=document.getElementById("table3");
	var rowcount1=table1.rows.length;
	var row=table1.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>Total</b>";
	var tit1=row.insertCell(1);
	tit1.innerHTML="<b><p align='right'>"+rectot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	var tit1=row.insertCell(1);
	tit1.innerHTML="<b><p align='right'>"+paytot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	
	//////////////Printing///////////////////////////
//var mywin=window.open("");
		var table=document.getElementById("table3");
		table.style.visibility="visible";
	if(btnval=="engpdf")
	{
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Receipt And Payment</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
	
		mywin.document.write('<center>'+table.outerHTML+'</center>');

		var table=document.getElementById("table3");
		table.style.visibility="hidden";

		/* mywin.print();
		mywin.close(); */
	}
	else if(btnval="engexcel")
	{
		//Excel
		var html=text+"<br><center><font size='4'><b>Receipt And Payment</font></center><br>"+
		"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>From: "+dat1+" To: "+dat2+"</b><br><br>"+table.outerHTML;
		window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));
		var table=document.getElementById("table");
		table.style.visibility="hidden";
	}

	//Clearing the Table Values
	var table1=document.getElementById("table3");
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
function kanonesidrecpay(btnval)
{
	var bracod=document.form.bracod.value;
	var stadat1=document.form.stadat.value;
	var enddat1=document.form.enddat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 
		if(btnval=="engpdf")
		var mywin=window.open("");
	
		xmlhttp.open("GET","recpaycrdr.php?bracod="+bracod+
				 "&dat="+stadat1,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data1=xmlhttp.responseText.split("||");
				var data;
				if(data1[0]=="no")
				{
					/* if(btnval=="engpdf")
					mywin.close();
					alert("No Receipt/Payament"); */
					data=0;
				}
			else
			{
				data=JSON.parse(data1[0]);
			}
			
				
	var table1=document.getElementById("table3");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
				
	/* var table=document.getElementById("table");
	table.style.visibility="visible"; */
	var ob=0;
	var table=document.getElementById("table3");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		tit1.innerHTML="<center><b>ಹೆಡ್ ಹೆಸರು</b>";
		var tit2=row.insertCell(1);
		tit2.innerHTML="<center><b>ಜಮಾ</b>";
		var tit2=row.insertCell(2);
		tit2.innerHTML="<center><b>ಖರ್ಚು</b>";
	
	//Opening Balance
		var table=document.getElementById("table3");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		tit1.innerHTML="<b>"+cashinhandnamekan+"</b>";
		var tit2=row.insertCell(1);
		ob=Number(opebal);
		tit2.innerHTML="<p align='right'><b>"+Number(ob).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";	
		var tit2=row.insertCell(2);
		var zero=0;
		tit2.innerHTML="<p align='right'><b>"+Number(zero).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";
		
//Dispaying Head wise CR DR
var recbal=0;
var paybal=0;
for(var a=0;a<data.length;a++)
{
		var table1=document.getElementById("table3");
		var rowcount1=table1.rows.length;
		var row=table1.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		tit1.innerHTML=data[a][3];
		var tit2=row.insertCell(1);
		var cash1=Number(data[a][1]);
		recbal=recbal+cash1;
		tit2.innerHTML="<p align='right'>"+cash1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p>";	
		var tit2=row.insertCell(2);
		var cash2=Number(data[a][2]);
		paybal=paybal+cash2;
		tit2.innerHTML="<p align='right'>"+cash2.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p>";	
}
var cb=0;
var rectot=recbal+ob;
cb=rectot-paybal;

//Total Rec And Pay
var table=document.getElementById("table3");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		tit1.innerHTML="<b>ಒಟ್ಟು</b>";
		var tit2=row.insertCell(1);
		var zero=0;
		tit2.innerHTML="<p align='right'><b>"+recbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";
		var tit2=row.insertCell(2);
		cb=Number(cb);
		tit2.innerHTML="<p align='right'><b>"+paybal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";

//Closing Balance
		var table=document.getElementById("table3");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		tit1.innerHTML="<b>"+closingbalancenamekan+"</b>";
		var tit2=row.insertCell(1);
		var zero=0;
		tit2.innerHTML="<p align='right'><b>"+Number(zero).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";
		var tit2=row.insertCell(2);
		cb=Number(cb);
		tit2.innerHTML="<p align='right'><b>"+cb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";
		
		var paytot=paybal+cb;
	
	var table1=document.getElementById("table3");
	var rowcount1=table1.rows.length;
	var row=table1.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>ಒಟ್ಟು</b>";
	var tit1=row.insertCell(1);
	tit1.innerHTML="<b><p align='right'>"+rectot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	var tit1=row.insertCell(1);
	tit1.innerHTML="<b><p align='right'>"+paytot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	
	//////////////Printing///////////////////////////
//var mywin=window.open("");
		var table=document.getElementById("table3");
		table.style.visibility="visible";
	if(btnval=="engpdf")
	{
		mywin.document.write(text1); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>ಜಮಾ ಮತ್ತು ಖರ್ಚಿನ  ಮಾಹಿತಿ</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
		mywin.document.write('<b>ಇಲ್ಲಿಂದ: '+dat1+' ಇಲ್ಲಿಯವರಗೆ: '+dat2+'</b><br><br>');
		mywin.document.write('<center>'+table.outerHTML+'</center>');
		var table=document.getElementById("table3");
		table.style.visibility="hidden";
	}
	else if(btnval="engexcel")
	{
		//Excel
		var html=text1+"<br><center><font size='4'><b>ಜಮಾ ಮತ್ತು ಖರ್ಚಿನ  ಮಾಹಿತಿ</font></center><br>"+
		"<b>ಬ್ರಾಂಚ್ ಕೋಡ್: "+bracod +"<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: "+branamkan +"<br><b>ಇಲ್ಲಿಂದ: "+dat1+" ಇಲ್ಲಿಯವರಗೆ: "+dat2+"</b><br><br>"+table.outerHTML;
		window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));
		var table=document.getElementById("table");
		table.style.visibility="hidden";
	}

	//Clearing the Table Values
	var table1=document.getElementById("table3");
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
function engrecpay(reptyp,btnval)
{
	var bracod=document.form.bracod.value;
	var stadat1=document.form.stadat.value;
	var enddat1=document.form.enddat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 
		if(btnval=="engpdf")
		var mywin=window.open("");
	
		xmlhttp.open("GET","recpaycrdr.php?bracod="+bracod+
				 "&dat="+stadat1,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data1=xmlhttp.responseText.split("||");
				var data;
				if(data1[0]=="no")
				{
					//if(btnval=="engpdf")
					//mywin.close();
					//alert("No Receipt/Payament");
					data=0;
				}
			else
			{
				data=JSON.parse(data1[0]);
			}
	var ob=0;
	/* if(opebal>=0)
	{ */
			var table=document.getElementById("table1");
		if(reptyp==2)
			var table=document.getElementById("table5");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		if(reptyp==1)
		tit1.innerHTML="<b>"+cashinhandname+"</b>";
		else if(reptyp==2)
		tit1.innerHTML="<b>"+cashinhandnamekan+"</b>";
		var tit2=row.insertCell(1);
		ob=Number(opebal);
		tit2.innerHTML="<p align='right'><b>"+Number(opebal).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";
	//}	
//Dispaying Head wise CR DR
var recbal=0;
var paybal=0;
for(var a=0;a<data.length;a++)
{
	if(data[a][1]>0)
	{
		var table1=document.getElementById("table1");
		if(reptyp==2)
			var table1=document.getElementById("table5");
		var rowcount1=table1.rows.length;
		var row=table1.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		if(reptyp==1)
			tit1.innerHTML=data[a][0];
		else if(reptyp==2)
			tit1.innerHTML=data[a][3];
		var tit2=row.insertCell(1);
		var cash=Number(data[a][1]);
		recbal=recbal+cash;
		tit2.innerHTML="<p align='right'>"+cash.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p>";
	}
	if(data[a][2]>0)
	{
		var table1=document.getElementById("table2");
		if(reptyp==2)
			var table1=document.getElementById("table6");
		var rowcount1=table1.rows.length;
		var row=table1.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		if(reptyp==1)
			tit1.innerHTML=data[a][0];
		else if(reptyp==2)
			tit1.innerHTML=data[a][3];
		var tit2=row.insertCell(1);
		var cash=Number(data[a][2]);
		paybal=paybal+cash;
		tit2.innerHTML="<p align='right'>"+cash.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p>";
	}
	
}
var cb=0;
var rectot=recbal+ob;
cb=rectot-paybal;
/* if(cb>=0)
	{ */
		var table=document.getElementById("table2");
		if(reptyp==2)
			var table=document.getElementById("table6");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		if(reptyp==1)
		tit1.innerHTML="<b>"+closingbalancename+"</b>";
		else if(reptyp==2)
		tit1.innerHTML="<b>"+closingbalancenamekan+"</b>";
		var tit2=row.insertCell(1);
		cb=Number(cb);
		tit2.innerHTML="<p align='right'><b>"+cb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b></p>";
	//}
	
	var table1=document.getElementById("table");
	if(reptyp==2)
			var table1=document.getElementById("table4");
	var rowcount1=table1.rows.length;
	var row=table1.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	//tit1.setAttribute('colspan',2);
	if(reptyp==1)
	tit1.innerHTML="<b><p align='right'>Total Receipt: "+recbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"<br> "+cashinhandname+": "+ob.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	else if(reptyp==2)
	tit1.innerHTML="<b><p align='right'>ಒಟ್ಟು ಜಮಾ: "+recbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"<br> "+cashinhandnamekan+": "+ob.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
/* 	var table1=document.getElementById("table2");
	var rowcount1=table1.rows.length;
	var row=table1.insertRow(rowcount1); */
	var tit1=row.insertCell(1);
	//tit1.setAttribute('colspan',2);
	var paytot=paybal+cb;
	 if(reptyp==1)
	tit1.innerHTML="<b><p align='right'>Total Payament: "+paybal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"<br> "+closingbalancename+": "+cb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	else if(reptyp==2)
	tit1.innerHTML="<b><p align='right'>ಒಟ್ಟು ಖರ್ಚು: "+paybal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"<br> "+closingbalancenamekan+": "+cb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	
	var table1=document.getElementById("table");
	if(reptyp==2)
			var table1=document.getElementById("table4");
	var rowcount1=table1.rows.length;
	var row=table1.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	//tit1.setAttribute('colspan',2);
	tit1.innerHTML="<b><p align='right'>Total : "+rectot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	if(reptyp==2)
	tit1.innerHTML="<b><p align='right'>ಒಟ್ಟು : "+rectot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	/* var table1=document.getElementById("table2");
	var rowcount1=table1.rows.length;
	var row=table1.insertRow(rowcount1); */
	var tit1=row.insertCell(1);
	//tit1.setAttribute('colspan',2);
	tit1.innerHTML="<b><p align='right'>Total : "+paytot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	if(reptyp==2)
	tit1.innerHTML="<b><p align='right'>ಒಟ್ಟು : "+paytot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	
	//////////////Printing///////////////////////////
//var mywin=window.open("");
		var table=document.getElementById("table");
		if(reptyp==2)
			var table=document.getElementById("table4");
		table.style.visibility="visible";
	if(btnval=="engpdf")
	{
		if(reptyp==1)
		{
			mywin.document.write(text); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>Receipt And Payment</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>Branch Code: '+bracod +'<br>');
			mywin.document.write('<b>Branch Name: '+branam +'<br>');
			mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
			var table=document.getElementById("table");
		}
		else if(reptyp==2)
		{
			mywin.document.write(text1); //Header File
			mywin.document.write('<hr>');
			mywin.document.write('<center><font size="4"><b>ಜಮಾ ಮತ್ತು ಖರ್ಚಿನ  ಮಾಹಿತಿ</font></center><br>');
			mywin.document.write('<hr>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
			mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
			mywin.document.write('<b>ಇಲ್ಲಿಂದ: '+dat1+' ಇಲ್ಲಿಯವರಗೆ: '+dat2+'</b><br><br>');
			var table=document.getElementById("table4");
		}
		mywin.document.write('<center>'+table.outerHTML+'</center>');
		table.style.visibility="hidden";
	}
	else if(btnval="engexcel")
	{//Excel
		var html=text+"<br><center><font size='4'><b>Receipt And Payment</font></center><br>"+
		"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>From: "+dat1+" To: "+dat2+"</b><br><br>"+table.outerHTML;
		if(reptyp==2)
			var html=text1+"<br><center><font size='4'><b>ಜಮಾ ಮತ್ತು ಖರ್ಚಿನ  ಮಾಹಿತಿ</font></center><br>"+
		"<b>ಬ್ರಾಂಚ್ ಕೋಡ್: "+bracod +"<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: "+branam +"<br><b>ಇಲ್ಲಿಂದ: "+dat1+" ಇಲ್ಲಿಯವರಗೆ: "+dat2+"</b><br><br>"+table.outerHTML;
		window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));
		
		var table=document.getElementById("table");
		if(reptyp==2)
			var table1=document.getElementById("table4");
		table.style.visibility="hidden";
	}

	//Clearing the Table Values
	var table1=document.getElementById("table1");
	if(reptyp==2)
			var table1=document.getElementById("table5");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
	var table1=document.getElementById("table2");
	if(reptyp==2)
			var table1=document.getElementById("table6");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
var table1=document.getElementById("table");
if(reptyp==2)
			var table1=document.getElementById("table4");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 	
			//}
			}	
		}
		xmlhttp.send(null);
	}
	
}
function engrec(reptyp)
{
	var bracod=document.form.bracod.value;
	var stadat1=document.form.stadat.value;
	var enddat1=document.form.enddat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 
		var mywin=window.open("");
		xmlhttp.open("GET","recpaycr.php?bracod="+bracod+
				 "&dat="+stadat1,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data1=xmlhttp.responseText.split("||");
				var data;
				if(data1[0]=="no")
				{
					/* mywin.close();
					alert("No Receipt"); */
					data=0;
				}
			else
			{
				data=JSON.parse(data1[0]);
			}
				var cashinhandob=data1[1];
				
	/* var table=document.getElementById("table");
	table.style.visibility="visible"; */
	var ob=0;
	/* if(opebal>=0)
	{ */
		var table=document.getElementById("table1");
		if(reptyp==2)
			var table=document.getElementById("table5");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		if(reptyp==1)
		tit1.innerHTML=cashinhandname;
	else if(reptyp==2)
		tit1.innerHTML=cashinhandnamekan;
		var tit2=row.insertCell(1);
		ob=Number(opebal);
		tit2.innerHTML="<p align='right'>"+Number(opebal).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p>";
	//}	
//Dispaying Head wise CR DR
var recbal=0;
var rectot=0;
for(var a=0;a<data.length;a++)
{
		var table1=document.getElementById("table1");
		if(reptyp==2)
			var table1=document.getElementById("table5");
		var rowcount1=table1.rows.length;
		var row=table1.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		if(reptyp==1)
			tit1.innerHTML=data[a][0];
		else if(reptyp==2)
			tit1.innerHTML=data[a][2];
		var tit2=row.insertCell(1);
		var cash=Number(data[a][1]);
		recbal=recbal+cash;
		tit2.innerHTML="<p align='right'>"+cash.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p>";
}
	var table1=document.getElementById("table1");
	if(reptyp==2)
			var table1=document.getElementById("table5");
	var rowcount1=table1.rows.length;
	var row=table1.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',2);
	if(reptyp==1)
	tit1.innerHTML="<b><p align='right'>Total Receipt: "+recbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"<br> "+cashinhandname+": "+ob.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	else if(reptyp==2)
	tit1.innerHTML="<b><p align='right'>ಒಟ್ಟು ಜಮಾ: "+recbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"<br> "+cashinhandnamekan+": "+ob.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	var table1=document.getElementById("table1");
	if(reptyp==2)
			var table1=document.getElementById("table5");
	var rowcount1=table1.rows.length;
	var row=table1.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',2);
	rectot=recbal+ob;
	tit1.innerHTML="<b><p align='right'>Total : "+rectot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	if(reptyp==2)
	tit1.innerHTML="<b><p align='right'>ಒಟ್ಟು : "+rectot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	
//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	if(reptyp==2)
			var table=document.getElementById("table4");
	table.style.visibility="visible";
	var table1=document.getElementById("table1");
	if(reptyp==2)
			var table1=document.getElementById("table5");
	if(reptyp==1)
	{
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Receipt Details</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
		var table=document.getElementById("table");
	}
	else if(reptyp==2)
	{
		mywin.document.write(text1); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>ಜಮಾ  ಮಾಹಿತಿ</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
		mywin.document.write('<b>ಇಲ್ಲಿಂದ: '+dat1+' ಇಲ್ಲಿಯವರಗೆ: '+dat2+'</b><br><br>');
		var table=document.getElementById("table4");
	}
	mywin.document.write('<center>'+table1.outerHTML+'</center>');
	table.style.visibility="hidden";

	//Clearing the Table Values
	var table1=document.getElementById("table1");
	if(reptyp==2)
			var table1=document.getElementById("table5");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
			}	
		}
		xmlhttp.send(null);
	}
}
function engpay(reptyp)
{
	var bracod=document.form.bracod.value;
	var stadat1=document.form.stadat.value;
	var enddat1=document.form.enddat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0)
	{ 
		var mywin=window.open("");
		xmlhttp.open("GET","recpaydr.php?bracod="+bracod+
				 "&dat="+stadat1,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				var data1=xmlhttp.responseText.split("||");
				var data;
				if(data1[0]=="no")
				{
					/* mywin.close();
					alert("No Payament"); */
					data=0;
				}
			else
			{
				 data=JSON.parse(data1[0]);
			}
				var crsum=Number(data1[1]);
				var clobal=0;
	/* var table=document.getElementById("table");
	table.style.visibility="visible"; */
	//Dispaying Head wise CR DR
	var debsum=0;
	var paytot=0;
for(var a=0;a<data.length;a++)
{
		var table1=document.getElementById("table2");
		if(reptyp==2)
			var table1=document.getElementById("table6");
		var rowcount1=table1.rows.length;
		var row=table1.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		if(reptyp==1)
			tit1.innerHTML=data[a][0];
		else if(reptyp==2)
			tit1.innerHTML=data[a][2];
		var tit2=row.insertCell(1);
		var cash=Number(data[a][1]);
		debsum=debsum+cash;
		tit2.innerHTML="<p align='right'>"+cash.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p>";
}
	/* if(cashdeb>=0)
	{ */
		var table=document.getElementById("table2");
		if(reptyp==2)
			var table=document.getElementById("table6");
		var rowcount1=table.rows.length;
		var row=table.insertRow(rowcount1);
		var tit1=row.insertCell(0);
		if(reptyp==1)
		tit1.innerHTML=closingbalancename;
		else if(reptyp==2)
		tit1.innerHTML=closingbalancenamekan;
		var tit2=row.insertCell(1);
		clobal=(Number(opebal)+crsum)-debsum;
		tit2.innerHTML="<p align='right'>"+clobal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p>";
	//}
	
	var table1=document.getElementById("table2");
	if(reptyp==2)
			var table1=document.getElementById("table6");
	var rowcount1=table1.rows.length;
	var row=table1.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',2);
	if(reptyp==1)
	tit1.innerHTML="<b><p align='right'>Total Payament: "+debsum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"<br> "+closingbalancename+": "+clobal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	else if(reptyp==2)
	tit1.innerHTML="<b><p align='right'>ಒಟ್ಟು ಖರ್ಚು: "+debsum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"<br> "+closingbalancenamekan+": "+clobal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	var table1=document.getElementById("table2");
	if(reptyp==2)
			var table1=document.getElementById("table6");
	var rowcount1=table1.rows.length;
	var row=table1.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',2);
	paytot=debsum+clobal;
	tit1.innerHTML="<b><p align='right'>Total : "+paytot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";
	if(reptyp==2)
	tit1.innerHTML="<b><p align='right'>ಒಟ್ಟು : "+paytot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</p></b>";

	//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table1=document.getElementById("table");
	if(reptyp==2)
			var table1=document.getElementById("table4");
	table1.style.visibility="visible";
	var table2=document.getElementById("table2");
	if(reptyp==2)
			var table2=document.getElementById("table6");
	if(reptyp==1)
	{
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>Receipt Details</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
		var table1=document.getElementById("table");
	}
	else if(reptyp==2)
	{
		mywin.document.write(text1); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4"><b>ಖರ್ಚಿನ  ಮಾಹಿತಿ</font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
		mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
		mywin.document.write('<b>ಇಲ್ಲಿಂದ: '+dat1+' ಇಲ್ಲಿಯವರಗೆ: '+dat2+'</b><br><br>');
		var table1=document.getElementById("table4");
	}
	mywin.document.write('<center>'+table2.outerHTML+'</center>');
	table1.style.visibility="hidden";
	
	//Clearing the Table Values
	var table1=document.getElementById("table2");
	if(reptyp==2)
			var table1=document.getElementById("table6");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
			}	
		}
		xmlhttp.send(null);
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
					<font color="white" size="5">RECEIPT PAYMENT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" >
<table  style="width:10%">
<?php
//Including Start Date ,End date,Branch Code and Branch Name 
include 'bracodnam.php';
?>

<tr>
<td colspan="3"><br></td>
</tr>

<tr style="background-color:gray;border-bottom:1px solid #000; border-top:1px solid #000;">
<td colspan="3" style="border-right:1px solid #000;border-left:1px solid #000;"><br>
<center>
<button type="button" onclick="generate()" class="btn btn-info"
 style="background-color:#172d44;width:170px;height:45px;font-size:20px" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Generate </button>
<br><br>

&nbsp; <button type="button" onclick="engrec(1)" class="btn btn-info" style="width:143px;" >Show English  <br> Receipt</button>
&nbsp; &nbsp;   
<button type="button" onclick="engrec(2)" class="btn btn-info" style="width:143px;">Show Kannada  <br>Receipt</button><br><br>

&nbsp;  <button type="button" onclick="engpay(1)" class="btn btn-info" style="width:143px;">Show English  <br>Payment </button>
 &nbsp; &nbsp;   
<button type="button" onclick="engpay(2)" class="btn btn-info"  style="width:143px;">Show Kannada  <br>Payment</button><br><br>

&nbsp; <button type="button" value="engpdf" onclick="engrecpay(1,this.value)" class="btn btn-info" style="width:143px;">Show English <br> Receipt/Payment</button>
 &nbsp; &nbsp;  
<button type="button" value="engpdf" onclick="engrecpay(2,this.value)" class="btn btn-info" style="width:143px;">Show Kannada <br> Receipt/Payment</button><br><br>
&nbsp; <button type="button" value="engexcel" onclick="engrecpay(1,this.value)" class="btn btn-info" style="width:143px;">Show English <br>Rec/Pay to Excel</button>
&nbsp; &nbsp; 
<button type="button" value="engexcel" onclick="engrecpay(2,this.value)" class="btn btn-info" style="width:143px;">Show Kannada <br>Rec/Pay to Excel</button><br><br>

&nbsp; <button type="button" value="engpdf" onclick="onesidrecpay(this.value)" class="btn btn-info" style="width:143px;">Show English one <br> Side Rec/Pay </button>
&nbsp; &nbsp; 
<button type="button" value="engexcel" onclick="onesidrecpay(this.value)" class="btn btn-info" style="width:155px;">Show English  one <br> Side Rec/Pay to Excel</button>
<br><br>

&nbsp; <button type="button" value="engpdf" onclick="kanonesidrecpay(this.value)" class="btn btn-info" style="width:143px;">Show Kannada one <br> Side Rec/Pay </button>
&nbsp; &nbsp; 
<button type="button" value="engexcel" onclick="kanonesidrecpay(this.value)" class="btn btn-info" style="width:155px;">Show Kannada one <br> Side Rec/Pay to Excel</button>
<br><br>
</td><td colspan="3"  style="border-right:1px solid #000;"><center><br>
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button><br>
<br>
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
<table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table">
<tr>
<td  style="vertical-align:top">
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table1">
<tr>
<td><b><center>Receipt Head</center></b></td>
<td><b><center>Amount</center></b></td>
</tr>
</table>
</td>

<td style="vertical-align:top" >
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table2">
<tr>
<td><b><center>Payment Head</center></b></td>
<td><b><center>Amount</center></b></td>
</tr>
</table>
</td>
</tr>
</table>
<table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table3">
</table>
<!----------------Kannada Title-------------------------------------------->
<table  border="1" cellspacing="0" cellpadding="0" class="Blanktable" id="table4">
<tr>
<td  style="vertical-align:top">
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table5">
<tr>
<td><b><center>ಜಮಾ ಹೆಡ್</center></b></td>
<td><b><center>ಮೊಗಲಗು</center></b></td>
</tr>
</table>
</td>

<td style="vertical-align:top" >
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table6">
<tr>
<td><b><center>ಖರ್ಚ ಹೆಡ್</center></b></td>
<td><b><center>ಮೊಗಲಗು</center></b></td>
</tr>
</table>
</td>
</tr>
</table>
</td>
</tr>


</form></center>
</div>
</div>
</div>
</body>
</html>