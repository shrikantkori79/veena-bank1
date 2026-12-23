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
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<script src="xmlobject.js"></script>
<script src="bracodnam.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script src="headnamefetch.js"></script>
<script>
window.onload=function(e)
{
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
var select;
function printloatyp()
{
	var xmlhttp=newobject();
	if(xmlhttp)
	{ 
		var loan=document.getElementsByName('typofloa');
		select = document.getElementById("loanamlis");
							select.options.length=0;
		if(loan[0].checked)
		{
			xmlhttp.open("GET","installmentloan.php?",true);
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					if(xmlhttp.responseText)
					{
						select = document.getElementById("loanamlis");
						select.options.length=0;
						select.options[select.options.length] = new Option();
						var data1;
						data1 = xmlhttp.responseText.split("||");
						for(var i=0;i<=(data1.length)-2;i=i+1)
						{
							select.options[select.options.length] = new Option(data1[i],data1[i]);
						}
					} 
				}
			} 
			xmlhttp.send(null); 
		} 
		else if(loan[1].checked)
		{
			xmlhttp.open("GET","noninstallmentloan.php?",true);
			xmlhttp.onreadystatechange=function()
			{
				if (xmlhttp.readyState==4) 
				{
					if(xmlhttp.responseText)
					{
						select = document.getElementById("loanamlis");
						select.options.length=0;
						select.options[select.options.length] = new Option();
						var data2;
						data2 = xmlhttp.responseText.split("||");
						for(var i=0;i<=(data2.length)-2;i=i+1)
						{
							select.options[select.options.length] = new Option(data2[i],data2[i]);
						}
							//document.form.loanameng.focus();
					} 
				}
			} 
			xmlhttp.send(null); 
		} 		
	}
}
function generate()
{
	var bracod=document.form.bracod.value;
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var typofloa=document.form.typofloa.value;
	var loanamlis=document.form.loanamlis.value;
	if(xmlhttp && bracod!=0)
	{ 
		//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
		 xmlhttp.open("GET","dcbrep.php?bracod="+bracod+"&sdat="+stadat+"&edat="+enddat+"&typofloa="+typofloa+
		 "&loanamlis="+loanamlis,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				document.getElementById("loaimg").src="";
				
				//alert(xmlhttp.responseText);
				var data =xmlhttp.responseText;
				 if(xmlhttp.responseText==1)
					alert("Genereted Successfully");
				else 
				{
					alert("No Records");
					alert(xmlhttp.responseText); 
				}
			}	
		}
		xmlhttp.send(null);
	} 
}
function showengrep()
{
	var bracod=document.form.bracod.value;
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var typofloa=document.form.typofloa.value;
	var loanamlis=document.form.loanamlis.value;
	var branam=document.form.branam.value;
	if(xmlhttp && bracod!=0)
	{ 
		var mywin=window.open("");
		 xmlhttp.open("GET","bcbreportsho.php?bracod="+bracod,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				if(xmlhttp.responseText==0)
					alert("No Records");
				else
				{
					var data=JSON.parse(xmlhttp.responseText);
					var table=document.getElementById("table");
					var rowcount1=table.rows.length;
					var row=table.insertRow(rowcount1);
					row.style.textAlign="center";
					var tit1=row.insertCell(0);
					tit1.innerHTML="<b>Sl.No</b>";
					var tit1=row.insertCell(1);
					tit1.innerHTML="<b>Loaner Name</b>";
					var tit1=row.insertCell(2);
					tit1.innerHTML="<b>Loan.No</b>";
					var tit1=row.insertCell(3);
					tit1.innerHTML="<b>Customer ID</b>";
					var tit1=row.insertCell(4);
					tit1.innerHTML="<b>Demand Susti</b>";
					var tit1=row.insertCell(5);
					tit1.innerHTML="<b>Demand Chalti</b>";
					var tit1=row.insertCell(6);
					tit1.innerHTML="<b>Demand Total</b>";
					var tit1=row.insertCell(7);
					tit1.innerHTML="<b>Collection Susti</b>";
					var tit1=row.insertCell(8);
					tit1.innerHTML="<b>Collection Chalti</b>";
					var tit1=row.insertCell(9);
					tit1.innerHTML="<b>Collection Total</b>";
					var tit1=row.insertCell(10);
					tit1.innerHTML="<b>Balance Susti</b>";
					var tit1=row.insertCell(11);
					tit1.innerHTML="<b>Balance Chalti</b>";
					var tit1=row.insertCell(12);
					tit1.innerHTML="<b>Balance Total</b>";
					var tit1=row.insertCell(13);
					tit1.innerHTML="<b>Place</b>";
					var tit1=row.insertCell(14);
					tit1.innerHTML="<b>Occupation</b>";
					var tit1=row.insertCell(15);
					tit1.innerHTML="<b>Caste</b>";
					var tit1=row.insertCell(16);
					tit1.innerHTML="<b>Category</b>";
					var tit1=row.insertCell(17);
					tit1.innerHTML="<b>Mobile No</b>";
					var tit1=row.insertCell(18);
					tit1.innerHTML="<b>DCC Account No</b>";
					var tit1=row.insertCell(19);
					tit1.innerHTML="<b>Pan Card No</b>";
					var tit1=row.insertCell(20);
					tit1.innerHTML="<b>Aadhar Card No</b>";
					var tit1=row.insertCell(21);
					tit1.innerHTML="<b>Ration Card No</b>";
					var tit1=row.insertCell(22);
					tit1.innerHTML="<b>Nominee</b>";
					var tit1=row.insertCell(23);
					tit1.innerHTML="<b>Relation With Customer</b>";
					var tit1=row.insertCell(24);
					tit1.innerHTML="<b>Introducer</b>";
					var tit1=row.insertCell(25);
					tit1.innerHTML="<b>Director</b>";
					var tit1=row.insertCell(26);
					tit1.innerHTML="<b>Address</b>";
					
					var slno=1;
					totdemsusti=0;
					totdemcha=0;
					totdemtot=0;
					totcolsusti=0;
					totcolcha=0;
					totcoltot=0;
					totbalsusti=0;
					totbalcha=0;
					totbaltot=0;
					for(var i=0;i<data.length;i++)
					{
						var rowcount1=table.rows.length;
						var row=table.insertRow(rowcount1);
						var tit1=row.insertCell(0);
						tit1.innerHTML=slno;
						var tit1=row.insertCell(1);
						tit1.innerHTML=data[i][11];
						var tit1=row.insertCell(2);
						tit1.innerHTML=data[i][0];
						var tit1=row.insertCell(3);
						tit1.innerHTML=data[i][10];
						var tit1=row.insertCell(4);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][1]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totdemsusti=totdemsusti+Number(data[i][1]);
						var tit1=row.insertCell(5);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totdemcha=totdemcha+Number(data[i][2]);
						var tit1=row.insertCell(6);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totdemtot=totdemtot+Number(data[i][3]);
						var tit1=row.insertCell(7);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcolsusti=totcolsusti+Number(data[i][4]);
						var tit1=row.insertCell(8);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcolcha=totcolcha+Number(data[i][5]);
						var tit1=row.insertCell(9);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcoltot=totcoltot+Number(data[i][6]);	
						var tit1=row.insertCell(10);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][7]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totbalsusti=totbalsusti+Number(data[i][7]);	
						var tit1=row.insertCell(11);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][8]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totbalcha=totbalcha+Number(data[i][8]);	
						var tit1=row.insertCell(12);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totbaltot=totbaltot+Number(data[i][9]);	
						var tit1=row.insertCell(13);
						tit1.innerHTML=data[i][13];
						var tit1=row.insertCell(14);
						tit1.innerHTML=data[i][26];
						var tit1=row.insertCell(15);
						tit1.innerHTML=data[i][14];
						var tit1=row.insertCell(16);
						tit1.innerHTML=data[i][15];
						var tit1=row.insertCell(17);
						tit1.innerHTML=data[i][16];
						var tit1=row.insertCell(18);
						tit1.innerHTML=data[i][30];
						var tit1=row.insertCell(19);
						tit1.innerHTML=data[i][31];
						var tit1=row.insertCell(20);
						tit1.innerHTML=data[i][32];
						var tit1=row.insertCell(21);
						tit1.innerHTML=data[i][33];
						var tit1=row.insertCell(22);
						tit1.innerHTML=data[i][34];
						var tit1=row.insertCell(23);
						tit1.innerHTML=data[i][35];
						var tit1=row.insertCell(24);
						tit1.innerHTML=data[i][36];
						var tit1=row.insertCell(25);
						tit1.innerHTML=data[i][38];
						var tit1=row.insertCell(26);
						tit1.innerHTML=data[i][17]+","+data[i][18]+","+data[i][19];
						slno++;
					}
					//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Grand Total</b>';
	var tit1=row.insertCell(1);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totdemsusti.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totdemcha.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totdemtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(4);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totcolsusti.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(5);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totcolcha.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(6);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totcoltot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(7);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totbalsusti.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(8);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totbalcha.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(9);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totbaltot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
					//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4px"><b>Demand Collection And Balance Detail</Font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>Loan Name: '+loanamlis+'<br>');
			var dat1=new Date(stadat);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat3=day+'/'+(mon)+'/'+yea;
					var dat1=new Date(enddat);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat2=day+'/'+(mon)+'/'+yea;
					
	mywin.document.write('<b>From Date: '+dat3+'</b> &nbsp; &nbsp; &nbsp; &nbsp; To Date: '+dat2+'<br>');
	mywin.document.write('<center>'+table.outerHTML+'</center>');
	/////////////Export to Excel Sheet////////////////////////////////
	var html=text+"<br><center><font size='4'><b>Demand Collection And Balance Detail</font></center><br>"+
		"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam+"<br><b>Loan Name: "+loanamlis +"<br><b>From Date: "+dat3
		+"</b> &nbsp; &nbsp; &nbsp; &nbsp; To Date: "+dat2+"<br><br>"+table.outerHTML;
	var blob = new Blob([html], {type:"application/vnd.ms-excel"});
		var blobUrl = URL.createObjectURL(blob);
		window.location = blobUrl;
		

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
function showkanrep()
{
	var bracod=document.form.bracod.value;
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var typofloa=document.form.typofloa.value;
	var loanamlis=document.form.loanamlis.value;
	var branam=document.form.branam.value;
	if(xmlhttp && bracod!=0)
	{ 
		var mywin=window.open("");
		 xmlhttp.open("GET","bcbreportsho.php?bracod="+bracod,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				//alert(xmlhttp.responseText);
				if(xmlhttp.responseText==0)
					alert("No Records");
				else
				{
					var data=JSON.parse(xmlhttp.responseText);
					var table=document.getElementById("table");
					var rowcount1=table.rows.length;
					var row=table.insertRow(rowcount1);
					row.style.textAlign="center";
					var tit1=row.insertCell(0);
					tit1.innerHTML="<b>ಕ್ರಮ.ಸಂಖ್ಯೆ</b>";
					var tit1=row.insertCell(1);
					tit1.innerHTML="<b>ಸಾಲಗಾರರ ಹೆಸರು</b>";
					var tit1=row.insertCell(2);
					tit1.innerHTML="<b>ಖಾತೆ.ಸಂಖ್ಯೆ</b>";
					var tit1=row.insertCell(3);
					tit1.innerHTML="<b>ಸದಸ್ಯ ಸಂಖ್ಯೆ</b>";
					var tit1=row.insertCell(4);
					tit1.innerHTML="<b>ಡಿಮ್ಯಾಂಡ್  ಸುಸ್ತಿ</b>";
					var tit1=row.insertCell(5);
					tit1.innerHTML="<b>ಡಿಮ್ಯಾಂಡ್  ಚಾಲ್ತಿ</b>";
					var tit1=row.insertCell(6);
					tit1.innerHTML="<b>ಒಟ್ಟು ಡಿಮ್ಯಾಂಡ್ </b>";
					var tit1=row.insertCell(7);
					tit1.innerHTML="<b>ಕಲೆಕ್ಷನ್  ಸುಸ್ತಿ</b>";
					var tit1=row.insertCell(8);
					tit1.innerHTML="<b>ಕಲೆಕ್ಷನ್  ಚಾಲ್ತಿ</b>";
					var tit1=row.insertCell(9);
					tit1.innerHTML="<b>ಒಟ್ಟು ಕಲೆಕ್ಷನ್ </b>";
					var tit1=row.insertCell(10);
					tit1.innerHTML="<b>ಬ್ಯಾಲೆನ್ಸ್  ಸುಸ್ತಿ</b>";
					var tit1=row.insertCell(11);
					tit1.innerHTML="<b>ಬ್ಯಾಲೆನ್ಸ್ ಚಾಲ್ತಿ</b>";
					var tit1=row.insertCell(12);
					tit1.innerHTML="<b>ಒಟ್ಟು ಬ್ಯಾಲೆನ್ಸ್</b>";
					var tit1=row.insertCell(13);
					tit1.innerHTML="<b>ಊರು</b>";
					var tit1=row.insertCell(14);
					tit1.innerHTML="<b>ಕೆಲಸ</b>";
					var tit1=row.insertCell(15);
					tit1.innerHTML="<b>ಜಾತಿ</b>";
					var tit1=row.insertCell(16);
					tit1.innerHTML="<b>ಪಂಗಡ</b>";
					var tit1=row.insertCell(17);
					tit1.innerHTML="<b>ಮೊಬೈಲ್ ನಂಬರ</b>";
					var tit1=row.insertCell(18);
					tit1.innerHTML="<b>ಡಿ.ಸಿ.ಸಿ ಬ್ಯಾಂಕ್ ಖಾತೆ ನಂಬರ</b>";
					var tit1=row.insertCell(19);
					tit1.innerHTML="<b>ಪ್ಯಾನ್ ಕಾರ್ಡ್ ನಂಬರ</b>";
					var tit1=row.insertCell(20);
					tit1.innerHTML="<b>ಆಧಾರ ಕಾರ್ಡ್ ನಂಬರ</b>";
					var tit1=row.insertCell(21);
					tit1.innerHTML="<b>ರೇಶನ ಕಾರ್ಡ್ ನಂಬರ</b>";
					var tit1=row.insertCell(22);
					tit1.innerHTML="<b>ನಾಮನೀ</b>";
					var tit1=row.insertCell(23);
					tit1.innerHTML="<b>ಸಂಭಂದ</b>";
					var tit1=row.insertCell(24);
					tit1.innerHTML="<b>ಪರಿಚಯಕಾರ</b>";
					var tit1=row.insertCell(25);
					tit1.innerHTML="<b>ನಿರ್ದೇಶಕ</b>";
					var tit1=row.insertCell(26);
					tit1.innerHTML="<b>ವಿಳಾಸ</b>";
					
					var slno=1;
					totdemsusti=0;
					totdemcha=0;
					totdemtot=0;
					totcolsusti=0;
					totcolcha=0;
					totcoltot=0;
					totbalsusti=0;
					totbalcha=0;
					totbaltot=0;
					for(var i=0;i<data.length;i++)
					{
						var rowcount1=table.rows.length;
						var row=table.insertRow(rowcount1);
						var tit1=row.insertCell(0);
						tit1.innerHTML=slno;
						var tit1=row.insertCell(1);
						tit1.innerHTML=data[i][12];
						var tit1=row.insertCell(2);
						tit1.innerHTML=data[i][0];
						var tit1=row.insertCell(3);
						tit1.innerHTML=data[i][10];
						var tit1=row.insertCell(4);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][1]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totdemsusti=totdemsusti+Number(data[i][1]);
						var tit1=row.insertCell(5);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totdemcha=totdemcha+Number(data[i][2]);
						var tit1=row.insertCell(6);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totdemtot=totdemtot+Number(data[i][3]);
						var tit1=row.insertCell(7);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcolsusti=totcolsusti+Number(data[i][4]);
						var tit1=row.insertCell(8);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcolcha=totcolcha+Number(data[i][5]);
						var tit1=row.insertCell(9);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totcoltot=totcoltot+Number(data[i][6]);	
						var tit1=row.insertCell(10);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][7]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totbalsusti=totbalsusti+Number(data[i][7]);	
						var tit1=row.insertCell(11);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][8]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totbalcha=totbalcha+Number(data[i][8]);	
						var tit1=row.insertCell(12);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					totbaltot=totbaltot+Number(data[i][9]);	
						var tit1=row.insertCell(13);
						tit1.innerHTML=data[i][23];
						var tit1=row.insertCell(14);
						tit1.innerHTML=data[i][27];
						var tit1=row.insertCell(15);
						tit1.innerHTML=data[i][24];
						var tit1=row.insertCell(16);
						tit1.innerHTML=data[i][25];
						var tit1=row.insertCell(17);
						tit1.innerHTML=data[i][16];
						var tit1=row.insertCell(18);
						tit1.innerHTML=data[i][30];
						var tit1=row.insertCell(19);
						tit1.innerHTML=data[i][31];
						var tit1=row.insertCell(20);
						tit1.innerHTML=data[i][32];
						var tit1=row.insertCell(21);
						tit1.innerHTML=data[i][33];
						var tit1=row.insertCell(22);
						tit1.innerHTML=data[i][34];
						var tit1=row.insertCell(23);
						tit1.innerHTML=data[i][35];
						var tit1=row.insertCell(24);
						tit1.innerHTML=data[i][37];
						var tit1=row.insertCell(25);
						tit1.innerHTML=data[i][39];
						var tit1=row.insertCell(26);
						tit1.innerHTML=data[i][20]+","+data[i][21]+","+data[i][22];
						slno++;
					}
					//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>ಒಟ್ಟು </b>';
	var tit1=row.insertCell(1);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totdemsusti.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totdemcha.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totdemtot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(4);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totcolsusti.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(5);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totcolcha.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(6);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totcoltot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(7);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totbalsusti.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(8);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totbalcha.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(9);
	tit1.style.textAlign="right";
	tit1.innerHTML='<b>'+totbaltot.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					//////////////Printing///////////////////////////
	//var mywin=window.open("");
	var table=document.getElementById("table");
	table.style.visibility="visible";
	mywin.document.write(text1); //Header File
	mywin.document.write('<hr>');
		mywin.document.write('<center><font size="4px"><b>ಡಿಮ್ಯಾಂಡ್, ಕಲೆಕ್ಷನ್ ಮತ್ತು ಬ್ಯಾಲೆನ್ಸ್  ಮಾಹಿತಿ</Font></center><br>');
		mywin.document.write('<hr>');
		mywin.document.write('<b>Branch Code: '+bracod +'<br>');
		mywin.document.write('<b>Branch Name: '+branam +'<br>');
		mywin.document.write('<b>loan Name: '+loanamlis+'<br>');
			var dat1=new Date(stadat);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat3=day+'/'+(mon)+'/'+yea;
					var dat1=new Date(enddat);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat2=day+'/'+(mon)+'/'+yea;
					
	mywin.document.write('<b>From Date: '+dat3+'</b> &nbsp; &nbsp; &nbsp; &nbsp; To Date: '+dat2+'<br>');
	mywin.document.write('<center>'+table.outerHTML+'</center>');
	/////////////Export to Excel Sheet////////////////////////////////
	var html=text+"<br><center><font size='4'><b>ಡಿಮ್ಯಾಂಡ್, ಕಲೆಕ್ಷನ್ ಮತ್ತು ಬ್ಯಾಲೆನ್ಸ್  ಮಾಹಿತಿ</font></center><br>"+
		"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Loan Name: "+loanamlis +"<br><b>From Date: "+dat3
		+"</b> &nbsp; &nbsp; &nbsp; &nbsp; To Date: "+dat2+"<br><br>"+table.outerHTML;
	var blob = new Blob([html], {type:"application/vnd.ms-excel"});
		var blobUrl = URL.createObjectURL(blob);
		window.location = blobUrl;
		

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
					<font color="white" size="5">DCB REPORT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
			</div>
	 <div class="panel-body">	
		
<form name="form" >
<table  style="width:10%" >
<tr>
<td>
<?php
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
echo '<font color="red">*</font><font color="white">Branch Code</font><br>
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

echo '</td>
<td colspan=2>
<font color="red">*</font><font color="white">Branch Name</font><br>
<select name="branam" id="branam" onchange="printbracod(this.value)"  style="width:350;height:30"/>';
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
</td>
<td><center>
<img id="loaimg" style="margin-left:40%;" />
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td ><font color="red">*</font><font color="white">Start Date </font><br>
<input type="date" name="stadat" id="stadat"  value="<?php echo $_SESSION["logdate"];?>" 
required style="width:180px"></td>
<td ><font color="red">*</font><font color="white">End Date</font> <br>
<input type="date" name="enddat" id="enddat"  value="<?php echo $_SESSION["logdate"];?>" 
required style="width:180px"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="2">
<fieldset style="width:100%">
<legend align="center" style="font-size:15px">Type Of Loan</legend>
<input type="radio" name="typofloa" id="typofloa" checked value="1" 
onclick="printloatyp();" onfocusout="printloatyp();"/> Installment Loans
<br> <input type="radio" name="typofloa"  id="typofloa" value="2" 
 onclick="printloatyp();" onfocusout="printloatyp()" /> Non-Installment Loans
</fieldset>
</td>
<td style="vertical-align:top"><font color="white">List of Loans</font><br>
<select name="loanamlis" id="loanamlis" required style="width:250px;height:30px">
<option></option>
</select></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="3"><center>
<button type="button" onclick="generate()" class="btn btn-info"  
style="width:110px;background-color:#172d44;height:45px;font-size:16px" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">
GENERATE </button>&nbsp; &nbsp; 
<button type="button" onclick="showengrep()" class="btn btn-info" 
style="width:180px;background-color:#172d44;height:45px;font-size:16px" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">
SHOW ENG REPORT</button>&nbsp; &nbsp; 
<button type="button" onclick="showkanrep()" class="btn btn-info"  
style="width:180px;background-color:#172d44;height:45px;font-size:16px" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">
SHOW KAN REPORT</button><br><br>
<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
<span class="glyphicon glyphicon-refresh">REFRESH</span></button>&nbsp; &nbsp; 
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" >EXIT</span></a></td>
</tr>

<tr>
<td colspan="3">
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table" style="font-size:12;">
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