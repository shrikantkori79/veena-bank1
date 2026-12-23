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
	// document.form.dat.focus(); 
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
	var witstadat=document.form.witstadat.value;
	var witenddat=document.form.witenddat.value;
	var depstadat=document.form.depstadat.value;
	var dependdat=document.form.dependdat.value;
	var cutoffdat=document.form.cutoffdat.value;
	var mindepamt=document.form.mindepamt.value;
	var typofloa=document.form.typofloa.value;
	var loanamlis=document.form.loanamlis.value;
	if(xmlhttp && bracod!=0)
	{
			//Showing loading image//////////////////
		document.getElementById("loaimg").src="loading_image.gif";

		xmlhttp.open("GET","baddibillrep.php?bracod="+bracod+"&wsdat="+witstadat+"&wedat="+witenddat+
		"&dsdat="+depstadat+"&dedat="+dependdat+"&codat="+cutoffdat+"&mindepamt="+mindepamt+"&typofloa="+typofloa+
		"&loanamlis="+loanamlis,true);

		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				// alert(xmlhttp.responseText);
				alert("Genereted Successfully");
				document.getElementById("loaimg").src="";
				var data =xmlhttp.responseText;
				// if(xmlhttp.responseText==1)
				// 	alert("Genereted Successfully");
				// else if(xmlhttp.responseText==0)
				// 	alert("No Records");
				// else 
				// 	alert(xmlhttp.responseText);
			}	
		}
		xmlhttp.send(null);
	} 
}

function showengrep(){
	var bracod=document.form.bracod.value;
	var witstadat=document.form.witstadat.value;
	var witenddat=document.form.witenddat.value;
	var depstadat=document.form.depstadat.value;
	var dependdat=document.form.dependdat.value;
	var cutoffdat=document.form.cutoffdat.value;
	var mindepamt=document.form.mindepamt.value;
	var typofloa=document.form.typofloa.value;
	var loanamlis=document.form.loanamlis.value;
	var intper=document.form.intper.value;
	var branam=document.form.branam.value;
	if(xmlhttp && bracod!=0)
	{ 

		xmlhttp.open("GET","baddibillsho.php?bracod="+bracod+"&wsdat="+witstadat+"&wedat="+witenddat+
		"&dsdat="+depstadat+"&dedat="+dependdat+"&codat="+cutoffdat+"&mindepamt="+mindepamt+
		"&typofloa=" + typofloa + "&loanamlis="+loanamlis,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				// alert(xmlhttp.responseText);
				// document.getElementById("text").value = xmlhttp.responseText
				if(xmlhttp.responseText==0){
					alert("No Records");
				}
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
					tit1.innerHTML="<b>Withdraw Date</b>";
					var tit1=row.insertCell(5);
					tit1.innerHTML="<b>Withdraw Amt</b>";
					var tit1=row.insertCell(6);
					tit1.innerHTML="<b>Deposited Date</b>";
					var tit1=row.insertCell(7);
					tit1.innerHTML="<b>Deposited Amt</b>";
					var tit1=row.insertCell(8);
					tit1.innerHTML="<b>Days</b>";
					var tit1=row.insertCell(9);
					tit1.innerHTML="<b>Balance Amt</b>";
					var tit1=row.insertCell(10);
					tit1.innerHTML="<b>Interest%</b>";
					var tit1=row.insertCell(11);
					tit1.innerHTML="<b>Interest Amt</b>";
					var tit1=row.insertCell(12);
					tit1.innerHTML="<b>Place</b>";
					var tit1=row.insertCell(13);
					tit1.innerHTML="<b>Occupation</b>";
					var tit1=row.insertCell(14);
					tit1.innerHTML="<b>Caste</b>";
					var tit1=row.insertCell(15);
					tit1.innerHTML="<b>Category</b>";
					var tit1=row.insertCell(16);
					tit1.innerHTML="<b>Qualification</b>";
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
					var tit1=row.insertCell(27);
					tit1.innerHTML="<b>Land Detail(Acre,Gunta)</b>";
					var tit1=row.insertCell(28);
					tit1.innerHTML="<b>Survey.No</b>";
					var tit1=row.insertCell(29);
					tit1.innerHTML="<b>Land Place</b>";
					var tit1=row.insertCell(30);
					tit1.innerHTML="<b>Loan Sanction Limit</b>";
					var tit1=row.insertCell(31);
					tit1.innerHTML="<b>Share No</b>";
					
					var slno=1;
					var mywin=window.open("");
					for(var i=0;i<data.length;i++)
					{
						var rowcount1=table.rows.length;
						var row=table.insertRow(rowcount1);
						var tit1=row.insertCell(0);
						tit1.innerHTML=slno;
						var tit1=row.insertCell(1);
						tit1.innerHTML=data[i][5];
						var tit1=row.insertCell(2);
						tit1.innerHTML=data[i][0];
						var tit1=row.insertCell(3);
						tit1.innerHTML=data[i][7];
						var tit1=row.insertCell(4);
						var dat1=new Date(data[i][1]);
						var day=dat1.getUTCDate();
						var mon=dat1.getUTCMonth()+1;
						var yea=dat1.getUTCFullYear();
						if(day<10)
							day="0"+day;
						if((mon)<10)
							mon="0"+(mon);
						var dat3=day+'/'+(mon)+'/'+yea;
						tit1.innerHTML=dat3;
						var tit1=row.insertCell(5);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
						var tit1=row.insertCell(6);
						var dat1=new Date(data[i][3]);
						var day=dat1.getUTCDate();
						var mon=dat1.getUTCMonth()+1;
						var yea=dat1.getUTCFullYear();
						if(day<10)
							day="0"+day;
						if((mon)<10)
							mon="0"+(mon);
						var dat3=day+'/'+(mon)+'/'+yea;
						tit1.innerHTML=dat3;
						var tit1=row.insertCell(7);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
						var tit1=row.insertCell(8);
						var witdat=new Date(data[i][1]);
						var depdat=new Date(data[i][3]);
						var days=0;
						if(witdat<depdat)
						days=Math.round((depdat-witdat)/(1000*60*60*24));
						tit1.innerHTML=days;
						var tit1=row.insertCell(9);
						tit1.style.textAlign="right";
						var bal=Number(data[i][2])-Number(data[i][4]);
						tit1.innerHTML=bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
						var tit1=row.insertCell(10);
						tit1.innerHTML=intper;
						var tit1=row.insertCell(11);
						tit1.style.textAlign="right";
						//var intamt=(days*bal*intper)/36500;
						var intamt=(days*Number(data[i][2])*intper)/36500;
						tit1.innerHTML=intamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
						var tit1=row.insertCell(12);
						tit1.innerHTML=data[i][9];
						var tit1=row.insertCell(13);
						tit1.innerHTML=data[i][10];
						var tit1=row.insertCell(14);
						tit1.innerHTML=data[i][11];
						var tit1=row.insertCell(15);
						tit1.innerHTML=data[i][12];
						var tit1=row.insertCell(16);
						tit1.innerHTML=data[i][14];
						var tit1=row.insertCell(17);
						tit1.innerHTML=data[i][15];
						var tit1=row.insertCell(18);
						tit1.innerHTML=data[i][16];
						var tit1=row.insertCell(19);
						tit1.innerHTML=data[i][17];
						var tit1=row.insertCell(20);
						tit1.innerHTML=data[i][18];
						var tit1=row.insertCell(21);
						tit1.innerHTML=data[i][19];
						var tit1=row.insertCell(22);
						tit1.innerHTML=data[i][20];
						var tit1=row.insertCell(23);
						tit1.innerHTML=data[i][21];
						var tit1=row.insertCell(24);
						tit1.innerHTML=data[i][22];
						var tit1=row.insertCell(25);
						tit1.innerHTML=data[i][23];
						var tit1=row.insertCell(26);
						tit1.innerHTML=data[i][24]+","+data[i][25]+","+data[i][26];
						var tit1=row.insertCell(27);
						tit1.innerHTML=data[i][38]+","+data[i][39];
						var tit1=row.insertCell(28);
						tit1.innerHTML=data[i][40];
						var tit1=row.insertCell(29);
						tit1.innerHTML=data[i][41];
						var tit1=row.insertCell(30);
						tit1.innerHTML=data[i][8];
						var tit1=row.insertCell(31);
						tit1.innerHTML=data[i][42];
						slno++;
					}
					//////////////Printing///////////////////////////

					// var mywin=window.open("");
					var table=document.getElementById("table");
					table.style.visibility="visible";
					mywin.document.write(text); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4px"><b>Baddi Bill Detail</Font></center><br>');
					mywin.document.write('<hr>');
					mywin.document.write('<b>Branch Code: '+bracod +'<br>');
					mywin.document.write('<b>Branch Name: '+branam +'<br>');
					mywin.document.write('<b>Loan Name: '+loanamlis+'<br>');
					var dat1=new Date(witstadat);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat3=day+'/'+(mon)+'/'+yea;
					var dat1=new Date(witenddat);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat2=day+'/'+(mon)+'/'+yea;
					var dat1=new Date(depstadat);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat4=day+'/'+(mon)+'/'+yea;
					var dat1=new Date(dependdat);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat5=day+'/'+(mon)+'/'+yea;
					mywin.document.write('<b>Withdraw Start Date: '+dat3+'</b> &nbsp; &nbsp; &nbsp; &nbsp; Withdraw End Date: '+dat2+'<br>');
					mywin.document.write('<b>Deposite Start Date: '+dat4+'</b> &nbsp; &nbsp; &nbsp; &nbsp; Deposit End Date: '+dat5+'<br><br>');
					mywin.document.write('<center>'+table.outerHTML+'</center>');
					/////////////Export to Excel Sheet////////////////////////////////
					var html=text+"<br><center><font size='4'><b>Baddi Bill Detail</font></center><br>" +
					"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Withdraw Start Date: "+dat3+
					"</b> &nbsp; &nbsp; &nbsp; &nbsp; Withdraw End Date: "+dat2+"<br><b>Deposite Start Date: "+dat4+
					"</b> &nbsp; &nbsp; &nbsp; &nbsp; Deposit End Date: "+dat5+"<br><br>"+table.outerHTML;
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

function showkanrep(){
	var bracod=document.form.bracod.value;
	var witstadat=document.form.witstadat.value;
	var witenddat=document.form.witenddat.value;
	var depstadat=document.form.depstadat.value;
	var dependdat=document.form.dependdat.value;
	var cutoffdat=document.form.cutoffdat.value;
	var mindepamt=document.form.mindepamt.value;
	var typofloa=document.form.typofloa.value;
	var loanamlis=document.form.loanamlis.value;
	var intper=document.form.intper.value;
	var branam=document.form.branam.value;
	if(xmlhttp && bracod!=0)
	{ 
		var mywin=window.open("");
		xmlhttp.open("GET","baddibillsho.php?bracod="+bracod+"&wsdat="+witstadat+"&wedat="+witenddat+
		"&dsdat="+depstadat+"&dedat="+dependdat+"&codat="+cutoffdat+"&mindepamt="+mindepamt+"&typofloa="+typofloa+"&loanamlis="+loanamlis,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
				alert(xmlhttp.responseText);
				if(xmlhttp.responseText== 0)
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
					tit1.innerHTML="<b>ಸಾಲ ಪಡೆದ ದಿನಾಂಕ</b>";
					var tit1=row.insertCell(5);
					tit1.innerHTML="<b>ಸಾಲದ ಹಣ</b>";
					var tit1=row.insertCell(6);
					tit1.innerHTML="<b>ಮರುಪಾವತಿ ಮಾಡಿದ ದಿನಾಂಕ</b>";
					var tit1=row.insertCell(7);
					tit1.innerHTML="<b>ತುಂಬಿದ ಹಣ</b>";
					var tit1=row.insertCell(8);
					tit1.innerHTML="<b>ಒಟ್ಟು ದಿನ</b>";
					var tit1=row.insertCell(9);
					tit1.innerHTML="<b>ಬಾಕಿ ಹಣ</b>";
					var tit1=row.insertCell(10);
					tit1.innerHTML="<b>ಬಡ್ಡಿ</b>";
					var tit1=row.insertCell(11);
					tit1.innerHTML="<b>ಬಡ್ಡಿ ಹಣ</b>";
					var tit1=row.insertCell(12);
					tit1.innerHTML="<b>ಊರು</b>";
					var tit1=row.insertCell(13);
					tit1.innerHTML="<b>ಕೆಲಸ</b>";
					var tit1=row.insertCell(14);
					tit1.innerHTML="<b>ಜಾತಿ</b>";
					var tit1=row.insertCell(15);
					tit1.innerHTML="<b>ಪಂಗಡ</b>";
					var tit1=row.insertCell(16);
					tit1.innerHTML="<b>ವಿದ್ಯಾಹ೯ತೆ</b>";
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
					var tit1=row.insertCell(27);
					tit1.innerHTML="<b>ಬೆಳೆಯ ಜಮೀನಿನ ವಿಸ್ತೀರ್ಣ </b>";
					var tit1=row.insertCell(28);
					tit1.innerHTML="<b>ಸರ್ವೇ ನಂಬರ್</b>";
					var tit1=row.insertCell(29);
					tit1.innerHTML="<b>ಜಮೀನಿನ ಜಾಗ</b>";
					var tit1=row.insertCell(30);
					tit1.innerHTML="<b>ಶೇರ್ ನಂಬರ್</b>";
					
					var slno=1;
					for(var i=0;i<data.length;i++)
					{
						var rowcount1=table.rows.length;
						var row=table.insertRow(rowcount1);
						var tit1=row.insertCell(0);
						tit1.innerHTML=slno;
						var tit1=row.insertCell(1);
						tit1.innerHTML=data[i][6];
						var tit1=row.insertCell(2);
						tit1.innerHTML=data[i][0];
						var tit1=row.insertCell(3);
						tit1.innerHTML=data[i][7];
						var tit1=row.insertCell(4);
						var dat1=new Date(data[i][1]);
						var day=dat1.getUTCDate();
						var mon=dat1.getUTCMonth()+1;
						var yea=dat1.getUTCFullYear();
						if(day<10)
							day="0"+day;
						if((mon)<10)
							mon="0"+(mon);
						var dat3=day+'/'+(mon)+'/'+yea;
						tit1.innerHTML=dat3;
						var tit1=row.insertCell(5);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
						var tit1=row.insertCell(6);
						var dat1=new Date(data[i][3]);
						var day=dat1.getUTCDate();
						var mon=dat1.getUTCMonth()+1;
						var yea=dat1.getUTCFullYear();
						if(day<10)
							day="0"+day;
						if((mon)<10)
							mon="0"+(mon);
						var dat3=day+'/'+(mon)+'/'+yea;
						tit1.innerHTML=dat3;
						var tit1=row.insertCell(7);
						tit1.style.textAlign="right";
						tit1.innerHTML=Number(data[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
						var tit1=row.insertCell(8);
						var witdat=new Date(data[i][1]);
						var depdat=new Date(data[i][3]);
						var days=0;
						if(witdat<depdat)
							days=Math.round((depdat-witdat)/(1000*60*60*24));
						tit1.innerHTML=days;
						var tit1=row.insertCell(9);
						tit1.style.textAlign="right";
						var bal=Number(data[i][2])-Number(data[i][4]);
						tit1.innerHTML=bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
						var tit1=row.insertCell(10);
						tit1.innerHTML=intper;
						var tit1=row.insertCell(11);
						tit1.style.textAlign="right";
						//var intamt=(days*bal*intper)/36500;
						var intamt=(days*Number(data[i][2])*intper)/36500;
						tit1.innerHTML=intamt.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
						var tit1=row.insertCell(12);
						tit1.innerHTML=data[i][30];
						var tit1=row.insertCell(13);
						tit1.innerHTML=data[i][31];
						var tit1=row.insertCell(14);
						tit1.innerHTML=data[i][32];
						var tit1=row.insertCell(15);
						tit1.innerHTML=data[i][33];
						var tit1=row.insertCell(16);
						tit1.innerHTML=data[i][34];
						var tit1=row.insertCell(17);
						tit1.innerHTML=data[i][15];
						var tit1=row.insertCell(18);
						tit1.innerHTML=data[i][16];
						var tit1=row.insertCell(19);
						tit1.innerHTML=data[i][17];
						var tit1=row.insertCell(20);
						tit1.innerHTML=data[i][18];
						var tit1=row.insertCell(21);
						tit1.innerHTML=data[i][19];
						var tit1=row.insertCell(22);
						tit1.innerHTML=data[i][20];
						var tit1=row.insertCell(23);
						tit1.innerHTML=data[i][21];
						var tit1=row.insertCell(24);
						tit1.innerHTML=data[i][35];
						var tit1=row.insertCell(25);
						tit1.innerHTML=data[i][36];
						var tit1=row.insertCell(26);
						tit1.innerHTML=data[i][27]+","+data[i][28]+","+data[i][29];
						var tit1=row.insertCell(27);
						tit1.innerHTML=data[i][38]+","+data[i][39];
						var tit1=row.insertCell(28);
						tit1.innerHTML=data[i][40];
						var tit1=row.insertCell(29);
						tit1.innerHTML=data[i][41];
						var tit1=row.insertCell(30);
						tit1.innerHTML=data[i][42];
						slno++;
					}
					//////////////Printing///////////////////////////
					//var mywin=window.open("");
					var table=document.getElementById("table");
					table.style.visibility="visible";
					mywin.document.write(text1); //Header File
					mywin.document.write('<hr>');
					mywin.document.write('<center><font size="4px"><b>ಬಡ್ಡಿ ಬಿಲ್  ಮಾಹಿತಿ</Font></center><br>');
					mywin.document.write('<hr>');
					mywin.document.write('<b>Branch Code: '+bracod +'<br>');
					mywin.document.write('<b>Branch Name: '+branam +'<br>');
					mywin.document.write('<b>Loan Name: '+loanamlis+'<br>');
					var dat1=new Date(witstadat);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat3=day+'/'+(mon)+'/'+yea;
					var dat1=new Date(witenddat);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat2=day+'/'+(mon)+'/'+yea;
					var dat1=new Date(depstadat);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat4=day+'/'+(mon)+'/'+yea;
					var dat1=new Date(dependdat);
					var day=dat1.getUTCDate();
					var mon=dat1.getUTCMonth()+1;
					var yea=dat1.getUTCFullYear();
					if(day<10)
						day="0"+day;
					if((mon)<10)
						mon="0"+(mon);
					var dat5=day+'/'+(mon)+'/'+yea;
					mywin.document.write('<b>Withdraw Start Date: '+dat3+'</b> &nbsp; &nbsp; &nbsp; &nbsp; Withdraw End Date: '+dat2+'<br>');
					mywin.document.write('<b>Deposite Start Date: '+dat4+'</b> &nbsp; &nbsp; &nbsp; &nbsp; Deposit End Date: '+dat5+'<br><br>');
					mywin.document.write('<center>'+table.outerHTML+'</center>');
					/////////////Export to Excel Sheet////////////////////////////////
					var html=text1+"<br><center><font size='4'><b>ಬಡ್ಡಿ ಬಿಲ್  ಮಾಹಿತಿ</font></center><br>"+
					"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Withdraw Start Date: "+dat3+
					"</b> &nbsp; &nbsp; &nbsp; &nbsp; Withdraw End Date: "+dat2+"<br><b>Deposite Start Date: "+dat4+"</b> &nbsp; &nbsp; &nbsp; &nbsp; Deposit End Date: "+dat5+"<br><br>"+table.outerHTML;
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

// var tablefontsize = 12;
// function tablefontsizefun() {
// 	var xmlhttp = newobject();
// 	if (xmlhttp) {
// 		xmlhttp.open("GET", "tablefontsize.php?", true);
// 		xmlhttp.onreadystatechange = function () {
// 			if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
// 				// alert(xmlhttp.responseText);
// 				if (!(xmlhttp.responseText == 1)) tablefontsize = xmlhttp.responseText;
// 				// alert(tablefontsize)
// 				//////////////Fetching table font size////////////
// 				var table = document.getElementById("table");
// 				table.style.fontSize = tablefontsize;

// 				// var table1 = document.getElementById("table1");
// 				// table1.style.fontSize = tablefontsize;

// 				// var table2 = document.getElementById("table2");
// 				// table2.style.fontSize = tablefontsize;

// 				// var table1 = document.getElementById("table3");
// 				// table1.style.fontSize = tablefontsize;

// 				// var table1 = document.getElementById("table4");
// 				// table1.style.fontSize = tablefontsize;

// 				// var table2 = document.getElementById("table5");
// 				// table2.style.fontSize = tablefontsize;

// 				// var table2 = document.getElementById("table6");
// 				// table2.style.fontSize = tablefontsize;
// 			}
// 		};
// 		xmlhttp.send(null);
// 	}
// }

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
					<font color="white" size="5">BADDI BILL REPORT</font>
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
<td colspan=3>
<font color="red">*</font><font color="white">Branch Name</font><br>
<select name="branam" id="branam" onchange="printbracod(this.value)"  style="width:330;height:30"/>';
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
<td rowspan=2><center>
<img id="loaimg" style="margin-left:40%;" />
</td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

<tr>
<td ><font color="red">*</font><font color="white">Withdraw Start Date </font><br>
<input type="date" name="witstadat" id="witstadat"  value="<?php echo $_SESSION["logdate"];?>" 
required style="width:180px"></td>
<td ><font color="red">*</font><font color="white">Withdraw End Date</font> <br>
<input type="date" name="witenddat" id="witenddat"  value="<?php echo $_SESSION["logdate"];?>" 
required style="width:180px"></td>

<td ><font color="red">*</font><font color="white">Deposit Start Date</font> <br>
<input type="date" name="depstadat" id="depstadat"  value="<?php echo $_SESSION["logdate"];?>" 
required style="width:180px"></td>
<td ><font color="red">*</font><font color="white">Deposit End Date </font><br>
<input type="date" name="dependdat" id="dependdat"  value="<?php echo $_SESSION["logdate"];?>" 
required style="width:180px"></td>
</tr>

<tr><td>&nbsp; &nbsp; </td></tr>

	<tr>
		<td >
			<font color="red">*</font><font color="white">Cut off Date</font> <br>
			<input type="date" name="cutoffdat" id="cutoffdat"  value="<?php echo $_SESSION["logdate"];?>" 
			required style="width:180px">
		</td>

		<td>
			<font color="red">*</font><font color="white">Min Deposit Amt</font><br>
			<input type="text" name="mindepamt" id="mindepamt"  required size="14" onkeyup="
			if((this.value) && (isNaN(this.value)))
			{
				alert('Alphabets are not allowed');
				document.form.mindepamt.value='';
				document.form.mindepamt.focus();
			}">
		</td>

		<td>
			<font color="red">*</font><font color="white">Int%</font><br>
			<input type="text" name="intper" id="intper" required size="14" onkeyup="
			if((this.value) && (isNaN(this.value)))
			{
				alert('Alphabets are not allowed');
				document.form.intper.value='';
				document.form.intper.focus();
			}">
		</td>
	</tr>

	<tr><td>&nbsp; &nbsp; </td></tr>

	<tr>
		<td colspan="2">
			<fieldset style="width:98%">
				<legend align="center" style="font-size:15px">Type Of Loan</legend>
				<input type="radio" name="typofloa" id="typofloa" checked value="1" 
				onclick="printloatyp();" onfocusout="printloatyp();"/> Installment Loans
				<br> <input type="radio" name="typofloa"  id="typofloa" value="2" 
				onclick="printloatyp();" onfocusout="printloatyp()" /> Non-Installment Loans
			</fieldset>
		</td>
		<td colspan=2>
			<font color="white">List of Loans</font><br>
			<select name="loanamlis" id="loanamlis" required style="width:320px;height:30px">
			<option></option>
			</select>
		</td>
	</tr>

	<tr><td>&nbsp; &nbsp; </td></tr>

	<tr>
		<td colspan="4"><center>
			<button type="button" onclick="generate()" class="btn btn-info" 
				style="width:110px;background-color:#172d44;height:45px;font-size:16px" 
				onmouseover="this.style.background='#2a537d';color:'black'"
				onmouseout="this.style.background='#172d44';color:'white'"
				onfocus="this.style.background='#2a537d';color:'black'" 
				onfocusout="this.style.background='#172d44';color:'white'">
				GENERATE 
			</button>&nbsp; &nbsp; 
			<button type="button" onclick="showengrep()" class="btn btn-info" 
				style="width:180px;background-color:#172d44;height:45px;font-size:16px" 
				onmouseover="this.style.background='#2a537d';color:'black'" 
				onmouseout="this.style.background='#172d44';color:'white'"
				onfocus="this.style.background='#2a537d';color:'black'" 
				onfocusout="this.style.background='#172d44';color:'white'">
				SHOW ENG REPORT
			</button>&nbsp; &nbsp; 

			<button type="button" onclick="showkanrep()" class="btn btn-info" 
				style="width:180px;background-color:#172d44;height:45px;font-size:16px"
				onmouseover="this.style.background='#2a537d';color:'black'" 
				onmouseout="this.style.background='#172d44';color:'white'"
				onfocus="this.style.background='#2a537d';color:'black'" 
				onfocusout="this.style.background='#172d44';color:'white'">
				SHOW KAN REPORT
			</button><br><br>

			<button type="reset" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px">
			<span class="glyphicon glyphicon-refresh">REFRESH</span></button>&nbsp; &nbsp; 
			<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
			<span class="glyphicon glyphicon-remove" >EXIT</span></a>
			<!-- <input type="text" id="text"> -->
		</td>
	</tr>

	<tr>
		<td colspan="4">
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

