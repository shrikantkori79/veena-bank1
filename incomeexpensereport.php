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
    <link rel="stylesheet" type="text/css" href="css/smoothness/jquery-ui-1.8.17.custom.css">
   <!--<link rel="stylesheet" type="text/css" href="css/main.css">-->

    <script type="text/javascript" src="js/jquery/jquery-1.7.1.min.js"></script>
    <script type="text/javascript" src="js/jquery/jquery-ui-1.8.17.custom.min.js"></script>
    <script type="text/javascript" src="../dist/jspdf.debug.js"></script>
    <script type="text/javascript" src="js/basic.js"></script>

<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="bracodnam.js"></script>
<script src="header.js"></script>
<script src="place.txt"></script>
<script>
var dat1;
var dat2;
window.onload=function(e){
	 window.history.forward(0);
	  var table=document.getElementById("table");
 table.style.visibility="hidden";
 document.form.stadat.focus();  
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===27)  //Escape 
		window.open("empty.php","blankpage");
  };
   $(function() {
            $("#accordion-basic, #accordion-text, #accordion-graphic").accordion({
                autoHeight: false,
                navigation: true
            });
            $( "#tabs" ).tabs();
            $(".button").button();
        }); 
 var xmlhttp=newobject();
 var deptyp;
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
////////////Displaying sub-head////////////////////
var select;
function printsubhead(dep)
{		
	var bracod=document.form.bracod.value;
			var select1=document.getElementById("subheanam");
						select1.options.length=0;
							select1.options[select1.options.length] = new Option("",0);	
document.getElementById('heanam1').innerHTML='&nbsp;';
document.getElementById('subheanam1').innerHTML='&nbsp;';					
			var xmlhttp=newobject();
			  if(xmlhttp && dep!=0)
			 { 
				 xmlhttp.open("GET","incexpsubheafetch.php?dep="+dep+"&bracod="+
				 bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					
					if (xmlhttp.readyState==4) 
					{
						//alert(xmlhttp.responseText)
						
					    if(xmlhttp.responseText)
						{
							 var data2=xmlhttp.responseText.split("||");
							 document.getElementById('heanam1').innerHTML=data2[0];
							
							for(var i=1;i<=(data2.length)-2;i=i+1)
							{
								select1.options[select1.options.length] = new Option(data2[i],data2[i]);
							}
							if(!data2[0])
							{
								//alert("No such Name Exist");
								document.form.heanam.value="";
							}
						} 
					}
				}	
			}
		xmlhttp.send(null);
}
function printsubkan(subheadnam)
{
	//validation
	var bracod=document.form.bracod.value;
	document.getElementById("subheanam1").innerHTML='&nbsp;';
	if(xmlhttp && subheadnam!=0)
			{ 
				 xmlhttp.open("GET","incexpaculis.php?bracod="+bracod+
				 "&subheadnam="+subheadnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						if(xmlhttp.responseText)
						{
							
							var data=xmlhttp.responseText.split("||");
							//alert(data[0])
							document.getElementById("subheanam1").innerHTML=data[0];
							if(!data[0])
							{
								//alert("No such Name Exist");
								document.form.subheanam.value=0;
							}
						}
						}	
					}
					xmlhttp.send(null);
					}

}
////////////////////////Generating DayBook////////////////////////////////////
function headebengtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>SubHead Name";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Expense";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>check No";
}
//Global Declaration 
function headebeng(reptyp)
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var heanam=document.form.heanam.value;
	var heanam1=document.getElementById('heanam1').innerHTML;
	var subheanam=document.form.subheanam.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && heanam!=0 )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","incexpinfofetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod+"&heanam="+heanam+
				 "&subheanam="+subheanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
						{
							mywin.close();
							alert("No Tranasaction");
						}
						else if(xmlhttp.responseText==0)
						{
							mywin.close();
							alert("No Records");
						}
						else 
						{
							  //alert("generated successfully");
							  //alert(xmlhttp.responseText);
							  var tra=JSON.parse(data);
//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	headebengtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var exp=0;
for(var i=0;i<tra.length;i++)
{
  if(tra[i][3]==0)  //income=0 means Debit
  {
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][8]; //Date
	var cell5=row.insertCell(2);
	if(reptyp==1)
		cell5.innerHTML=tra[i][1]; //sub head eng name
	else if(reptyp==2)
		cell5.innerHTML=tra[i][12]; //sub head kan name
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Expense
	exp=exp+Number(tra[i][4]);
	var cell7=row.insertCell(4);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(5);
	cell8.innerHTML=tra[i][6]; //voucher no
	var cell9=row.insertCell(6);
	cell9.innerHTML=tra[i][9]; //Check Number
	cnt1++;	
  }
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+exp.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
if(reptyp==1)
{
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>Head Wise Debit Details</font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>Branch Code: '+bracod +'<br>');
	mywin.document.write('<b>Branch Name: '+branam +'<br>');
	mywin.document.write('<b>Head Name: '+heanam +'<br>');
	mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
}
else if(reptyp==2)
{
	mywin.document.write(text1); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>ಹೆಡ್ ವೈಸ್ ಖರ್ಚ ಮಾಹಿತಿ</font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
	mywin.document.write('<b>ಹೆಡ್ ಹೆಸರು: '+heanam1 +'<br>');
	mywin.document.write('<b>ಇಲ್ಲಿಂದ್: '+dat1+' ಇಲ್ಲಿಯವರಗೆ: '+dat2+'</b><br><br>');
}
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
function heacreengtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>SubHead Name";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Income";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>check No";
}

function heacreeng(reptyp)
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var heanam=document.form.heanam.value;
	var heanam1=document.getElementById("heanam1").innerHTML;
	var subheanam=document.form.subheanam.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0  && heanam!=0)
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","incexpinfofetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod+"&heanam="+heanam+
				 "&subheanam="+subheanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
						{
							mywin.close();
							alert("No Tranasaction");
						}
						else if(xmlhttp.responseText==0)
						{
							mywin.close();
							alert("No Records");
						}
						else 
						{
							 // alert("generated successfully");
							 // alert(xmlhttp.responseText);
							  var tra=JSON.parse(data);
//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	heacreengtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var inc=0;
for(var i=0;i<tra.length;i++)
{
  if(tra[i][4]==0)  //income=0 means Debit
  {
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][8]; //Date
	var cell5=row.insertCell(2);
	if(reptyp==1)
		cell5.innerHTML=tra[i][1]; //sub head eng name
	else if(reptyp==2)
		cell5.innerHTML=tra[i][12]; //sub head kan name
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Income
	inc=inc+Number(tra[i][3]);
	var cell7=row.insertCell(4);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(5);
	cell8.innerHTML=tra[i][6]; //voucher no
	var cell9=row.insertCell(6);
	cell9.innerHTML=tra[i][9]; //Check Number
	cnt1++;	
  }
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+inc.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
if(reptyp==1)
{
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>Head Wise Credit Details</font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>Branch Code: '+bracod +'<br>');
	mywin.document.write('<b>Branch Name: '+branam +'<br>');
	mywin.document.write('<b>Head Name: '+heanam +'<br>');
	mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
}
else if(reptyp==2)
{
	mywin.document.write(text1); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>ಹೆಡ್ ವೈಸ್ ಜಮಾ ಮಾಹಿತಿ</font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
	mywin.document.write('<b>ಹೆಡ್ ಹೆಸರು: '+heanam1 +'<br>');
	mywin.document.write('<b>ಇಲ್ಲಿಂದ್: '+dat1+' ಇಲ್ಲಿಯವರಗೆ: '+dat2+'</b><br><br>');
}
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
function heacrdrengtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>SubHead Name";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Income";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Expense";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>Narration";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>check No";
}

function heacrdreng(reptyp)
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var heanam=document.form.heanam.value;
	var heanam1=document.getElementById("heanam1").innerHTML;
	var subheanam=document.form.subheanam.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0  && heanam!=0  )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","incexpinfofetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod+"&heanam="+heanam+
				 "&subheanam="+subheanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
						{
							mywin.close();
							alert("No Tranasaction");
						}
						else if(xmlhttp.responseText==0)
						{
							mywin.close();
							alert("No Records");
						}
						else 
						{
							  //alert("generated successfully");
							  //alert(xmlhttp.responseText);
							  var tra=JSON.parse(data);
//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	heacrdrengtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var inc=0;
	var exp=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][8]; //Date
	var cell5=row.insertCell(2);
	if(reptyp==1)
		cell5.innerHTML=tra[i][1]; //sub head eng name
	else if(reptyp==2)
		cell5.innerHTML=tra[i][12]; //sub head kan name
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Income
	inc=inc+Number(tra[i][3]);
	var cell7=row.insertCell(4);cell7.style.textAlign='right';
	cell7.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Expense
	exp=exp+Number(tra[i][4]);
	var cell8=row.insertCell(5);
	cell8.innerHTML=tra[i][5]; //nar
	var cell9=row.insertCell(6);
	cell9.innerHTML=tra[i][6]; //voucher no
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra[i][9]; //Check Number
	cnt1++;	
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+inc.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+exp.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
if(reptyp==1)
{
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>Head Wise Credit & Debit Details</font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>Branch Code: '+bracod +'<br>');
	mywin.document.write('<b>Branch Name: '+branam +'<br>');
	mywin.document.write('<b>Head Name: '+heanam +'<br>');
	mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
}
else if(reptyp==2)
{
	mywin.document.write(text1); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>ಹೆಡ್ ವೈಸ್ ಜಮಾ & ಖರ್ಚ ಮಾಹಿತಿ</font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
	mywin.document.write('<b>ಹೆಡ್ ಹೆಸರು: '+heanam1 +'<br>');
	mywin.document.write('<b>ಇಲ್ಲಿಂದ್: '+dat1+' ಇಲ್ಲಿಯವರಗೆ: '+dat2+'</b><br><br>');
}
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
if(reptyp==1)
var html=text+"<br><center><font size='4'><b>Head Wise DR/CR Details</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Head Name: "+heanam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
else if(reptyp==2)
	var html=text+"<br><center><font size='4'><b>ಹೆಡ್ ವೈಸ್ ಜಮಾ & ಖರ್ಚ ಮಾಹಿತಿ</font></center><br>"+
"<b>ಬ್ರಾಂಚ್ ಕೋಡ್: "+bracod +"<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: "+branam +"<br><b>ಹೆಡ್ ಹೆಸರು: "+heanam1 +"<br><b>ಹೆಡ್ ಹೆಸರು:: "+subheanam1 +"<br><b>ಇಲ್ಲಿಂದ್: "+dat1+"  ಇಲ್ಲಿಯವರಗೆ:"+dat2+"</b><br><br>"+table.outerHTML;

window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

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
function heacrdrengtitle1()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>Head Name";
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>SubHead Name";
	var tit6=row.insertCell(4);
	tit6.innerHTML="<b>Income";
	var tit7=row.insertCell(5);
	tit7.innerHTML="<b>Expense";
	var tit8=row.insertCell(6);
	tit8.innerHTML="<b>Narration";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(8);
	tit9.innerHTML="<b>check No";
}
function allheacrdr()
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	var bracod=document.form.bracod.value;
			if(xmlhttp && bracod!=0   )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","incexpallinfofetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
						{
							mywin.close();
							alert("No Tranasaction");
						}
						else if(xmlhttp.responseText==0)
						{
							mywin.close();
							alert("No Records");
						}
						else 
						{
							 // alert("generated successfully");
							  //alert(xmlhttp.responseText);
							 var tra=JSON.parse(data);
//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	heacrdrengtitle1(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var inc=0;
	var exp=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][8]; //Date
	var cell4=row.insertCell(2);
	cell4.innerHTML=tra[i][0]; //head name
	var cell5=row.insertCell(3);
	cell5.innerHTML=tra[i][1]; //sub head name
	var cell6=row.insertCell(4);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Income
	inc=inc+Number(tra[i][3]);
	var cell7=row.insertCell(5);cell7.style.textAlign='right';
	cell7.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Expense
	exp=exp+Number(tra[i][4]);
	var cell8=row.insertCell(6);
	cell8.innerHTML=tra[i][5]; //nar
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra[i][6]; //voucher no
	var cell9=row.insertCell(8);
	cell9.innerHTML=tra[i][9]; //Check Number
	cnt1++;	
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+inc.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+exp.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>All Head Credit/Debit Details </font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>All Head  Credit/Debit Details</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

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
//////////////////////////////SUB HEAD WISE REPORT//////////////////////////////////////
function subdebengtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit6=row.insertCell(2);
	tit6.innerHTML="<b>Expense";
	var tit7=row.insertCell(3);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(4);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(5);
	tit9.innerHTML="<b>check No";
}

function subdebeng(reptyp)
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var heanam=document.form.heanam.value;
	var heanam1=document.getElementById("heanam1").innerHTML;
	var subheanam1=document.getElementById("subheanam1").innerHTML;
	var subheanam=document.form.subheanam.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0  && heanam!=0  && subheanam!=0  )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","incexpsubinfofetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod+"&heanam="+heanam+
				 "&subheanam="+subheanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
						{
							mywin.close();
							alert("No Tranasaction");
						}
						else if(xmlhttp.responseText==0)
						{
							mywin.close();
							alert("No Records");
						}
						else 
						{
							  //alert("generated successfully");
							  //alert(xmlhttp.responseText);
							 var tra=JSON.parse(data);
//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	subdebengtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var exp=0;
for(var i=0;i<tra.length;i++)
{
  if(tra[i][3]==0)  //income=0 means Debit
  {
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][8]; //Date
	var cell6=row.insertCell(2);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Expanse
	exp=exp+Number(tra[i][4]);
	var cell7=row.insertCell(3);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(4);
	cell8.innerHTML=tra[i][6]; //voucher no
	var cell9=row.insertCell(5);
	cell9.innerHTML=tra[i][9]; //Check Number
	cnt1++;	
  }
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',2);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+exp.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
if(reptyp==1)
{
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>Sub-Head Wise Debit Details </font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>Branch Code: '+bracod +'<br>');
	mywin.document.write('<b>Branch Name: '+branam +'<br>');
	mywin.document.write('<b>Head Name: '+heanam +'<br>');
	mywin.document.write('<b>Sub-Head Name: '+subheanam +'<br>');
	mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
}
else if(reptyp==2)
{
	mywin.document.write(text1); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>ಸಬಹೆಡ್ ವೈಸ್ ಖರ್ಚ ಮಾಹಿತಿ</font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
	mywin.document.write('<b>ಹೆಡ್ ಹೆಸರು: '+heanam1 +'<br>');
	mywin.document.write('<b>ಸಬಹೆಡ್ ಹೆಸರು: '+subheanam1 +'<br>');
	mywin.document.write('<b>ಇಲ್ಲಿಂದ್: '+dat1+' ಇಲ್ಲಿಯವರಗೆ: '+dat2+'</b><br><br>');
}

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
function subcreengtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit6=row.insertCell(2);
	tit6.innerHTML="<b>Income";
	var tit7=row.insertCell(3);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(4);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(5);
	tit9.innerHTML="<b>check No";
}

function subcreeng(reptyp)
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var heanam=document.form.heanam.value;
	var subheanam=document.form.subheanam.value;
	var heanam1=document.getElementById("heanam1").innerHTML;
	var subheanam1=document.getElementById("subheanam1").innerHTML;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0  && heanam!=0  && subheanam!=0  )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","incexpsubinfofetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod+"&heanam="+heanam+
				 "&subheanam="+subheanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
						{
							mywin.close();
							alert("No Tranasaction");
						}
						else if(xmlhttp.responseText==0)
						{
							mywin.close();
							alert("No Records");
						}
						else 
						{
							  //alert("generated successfully");
							 // alert(xmlhttp.responseText);
							  var tra=JSON.parse(data);
//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	subcreengtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var inc=0;
	
for(var i=0;i<tra.length;i++)
{
  if(tra[i][4]==0)  //Expense=0 means credit
  {
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][8]; //Date
	var cell6=row.insertCell(2);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Income
	inc=inc+Number(tra[i][3]);
	var cell7=row.insertCell(3);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(4);
	cell8.innerHTML=tra[i][6]; //voucher no
	var cell9=row.insertCell(5);
	cell9.innerHTML=tra[i][9]; //Check Number
	cnt1++;	
  }
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',2);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+inc.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
if(reptyp==1)
{
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>Sub-Head Wise Credit Details </font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>Branch Code: '+bracod +'<br>');
	mywin.document.write('<b>Branch Name: '+branam +'<br>');
	mywin.document.write('<b>Head Name: '+heanam +'<br>');
	mywin.document.write('<b>Sub-Head Name: '+subheanam +'<br>');
	mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
}
else if(reptyp==2)
{
	mywin.document.write(text1); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>ಸಬಹೆಡ್ ವೈಸ್ ಜಮಾ ಮಾಹಿತಿ</font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
	mywin.document.write('<b>ಹೆಡ್ ಹೆಸರು: '+heanam1 +'<br>');
	mywin.document.write('<b>ಸಬಹೆಡ್ ಹೆಸರು: '+subheanam1 +'<br>');
	mywin.document.write('<b>ಇಲ್ಲಿಂದ್: '+dat1+' ಇಲ್ಲಿಯವರಗೆ: '+dat2+'</b><br><br>');
}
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
function subcrdrengtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit6=row.insertCell(2);
	tit6.innerHTML="<b>Income";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Expense";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>check No";
}
function subcrdreng(reptyp)
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var heanam=document.form.heanam.value;
	var subheanam=document.form.subheanam.value;
	var heanam1=document.getElementById("heanam1").innerHTML;
	var subheanam1=document.getElementById("subheanam1").innerHTML;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0  && heanam!=0  && subheanam!=0  )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","incexpsubinfofetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod+"&heanam="+heanam+
				 "&subheanam="+subheanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
						{
							mywin.close();
							alert("No Tranasaction");
						}
						else if(xmlhttp.responseText==0)
						{
							mywin.close();
							alert("No Records");
						}
						else 
						{
							 // alert("generated successfully");
							 // alert(xmlhttp.responseText);
							 var tra=JSON.parse(data);
//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	subcrdrengtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var inc=0;
	var exp=0;
	
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][8]; //Date
	var cell6=row.insertCell(2);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Income
	inc=inc+Number(tra[i][3]);
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Expanse
	exp=exp+Number(tra[i][4]);
	var cell7=row.insertCell(4);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(5);
	cell8.innerHTML=tra[i][6]; //voucher no
	var cell9=row.insertCell(6);
	cell9.innerHTML=tra[i][9]; //Check Number
	cnt1++;	
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',2);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+inc.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+exp.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
if(reptyp==1)
{
	mywin.document.write(text); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>Sub-Head Wise Credit/Debit Details </font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>Branch Code: '+bracod +'<br>');
	mywin.document.write('<b>Branch Name: '+branam +'<br>');
	mywin.document.write('<b>Head Name: '+heanam +'<br>');
	mywin.document.write('<b>Sub-Head Name: '+subheanam +'<br>');
	mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
}
else if(reptyp==2)
{
	mywin.document.write(text1); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>ಸಬಹೆಡ್ ವೈಸ್ ಜಮಾ & ಖರ್ಚ ಮಾಹಿತಿ</font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
	mywin.document.write('<b>ಹೆಡ್ ಹೆಸರು: '+heanam1 +'<br>');
	mywin.document.write('<b>ಸಬಹೆಡ್ ಹೆಸರು: '+subheanam1 +'<br>');
	mywin.document.write('<b>ಇಲ್ಲಿಂದ್: '+dat1+' ಇಲ್ಲಿಯವರಗೆ: '+dat2+'</b><br><br>');
}
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
if(reptyp==1)
var html=text+"<br><center><font size='4'><b>Sub-Head Wise Credit/Debit Details</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Head Name: "+heanam +"<br><b>Sub-Head Name: "+subheanam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
else if(reptyp==2)
	var html=text+"<br><center><font size='4'><b>ಸಬಹೆಡ್ ವೈಸ್ ಜಮಾ & ಖರ್ಚ ಮಾಹಿತಿ</font></center><br>"+
"<b>ಬ್ರಾಂಚ್ ಕೋಡ್: "+bracod +"<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: "+branam +"<br><b>ಹೆಡ್ ಹೆಸರು: "+heanam1 +"<br><b>ಸಬಹೆಡ್ ಹೆಸರು:: "+subheanam1 +"<br><b>ಇಲ್ಲಿಂದ್: "+dat1+"  ಇಲ್ಲಿಯವರಗೆ:"+dat2+"</b><br><br>"+table.outerHTML;

window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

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

function allsubcrdr()
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	
			if(xmlhttp && bracod!=0  )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","incexpallsubinfofetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
						{
							mywin.close();
							alert("No Tranasaction");
						}
						else if(xmlhttp.responseText==0)
						{
							mywin.close();
							alert("No Records");
						}
						else 
						{
							  //alert("generated successfully");
							 // alert(xmlhttp.responseText);
							  var tra=JSON.parse(data);
//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	heacrdrengtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var inc=0;
	var exp=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][8]; //Date
	var cell5=row.insertCell(2);
	cell5.innerHTML=tra[i][1]; //sub head name
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Income
	inc=inc+Number(tra[i][3]);
	var cell6=row.insertCell(4);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Expanse
	exp=exp+Number(tra[i][4]);
	var cell7=row.insertCell(5);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(6);
	cell8.innerHTML=tra[i][6]; //voucher no
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra[i][9]; //Check Number
	cnt1++;	
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+inc.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+exp.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);
	
//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>All Sub-Head  Credit/Debit Details</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>All Sub-Head  Credit/Debit Details</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam+"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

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
/////////////////////////Displaying individual Report//////////////////////////////
var tra1;
function genpasboo()
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var heanam=document.form.heanam.value;
	var subheanam=document.form.subheanam.value;
	
			if(xmlhttp && bracod!=0  )
			{ 
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				 xmlhttp.open("GET","incexppasboogen.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod+"&heanam="+heanam+
				 "&subheanam="+subheanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						document.getElementById("loaimg").src="";
						
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
							alert("No Tranasaction");
						else if(xmlhttp.responseText==0)
							alert("No Records");
						else 
						{
							  alert("generated successfully");
							  //alert(xmlhttp.responseText);
							  tra1=JSON.parse(data);	  
						}
					}	
				}
					xmlhttp.send(null);
			}
}
function heawispasboktitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>SubHead Name";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Income";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Expense";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>Narration";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>check No";
}
function heawispasbok()
{
	var heanam=document.form.heanam.value;
	var branam=document.form.branam.value;
	var bracod=document.form.bracod.value;
	//Print Date
	printdate();
	if(tra1 && heanam!=0 )
	{
		
	//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	heawispasboktitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var inc=0;
	var exp=0;
for(var i=0;i<tra1.length;i++)
{
	if(heanam==tra1[i][0])
	{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra1[i][8]; //Date
	var cell5=row.insertCell(2);
	cell5.innerHTML=tra1[i][1]; //sub head name
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Income
	inc=inc+Number(tra1[i][3]);
	var cell7=row.insertCell(4);cell7.style.textAlign='right';
	cell7.innerHTML=Number(tra1[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Expense
	exp=exp+Number(tra1[i][4]);
	var cell8=row.insertCell(5);
	cell8.innerHTML=tra1[i][5]; //nar
	var cell9=row.insertCell(6);
	cell9.innerHTML=tra1[i][6]; //voucher no
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra1[i][9]; //Check Number
	cnt1++;	
	}
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+inc.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+exp.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);

var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Head Wise Passbook</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Head Name: '+heanam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close();
 */
//excel
var html=text+"<br><center><font size='4'><b>Head Wise Passbook</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Head Name: "+heanam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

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
function subhedwispasboktitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit6=row.insertCell(2);
	tit6.innerHTML="<b>Income";
	var tit7=row.insertCell(3);
	tit7.innerHTML="<b>Expense";
	var tit8=row.insertCell(4);
	tit8.innerHTML="<b>Narration";
	var tit9=row.insertCell(5);
	tit9.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>check No";
}
function subhedwispasbok()
{
	var subnam=document.form.subheanam.value;
	var heanam=document.form.heanam.value;
	var branam=document.form.branam.value;
	var bracod=document.form.bracod.value;
	//Print Date
	printdate();
	if(tra1 && subnam!=0 )
	{
	
	//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	subhedwispasboktitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var inc=0;
	var exp=0;
for(var i=0;i<tra1.length;i++)
{
	if(subnam==tra1[i][1])
	{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra1[i][8]; //Date
	var cell6=row.insertCell(2);	cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Income
	inc=inc+Number(tra1[i][3]);
	var cell7=row.insertCell(3);	cell7.style.textAlign='right';
	cell7.innerHTML=Number(tra1[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Expense
	exp=exp+Number(tra1[i][4]);
	var cell8=row.insertCell(4);
	cell8.innerHTML=tra1[i][5]; //nar
	var cell9=row.insertCell(5);
	cell9.innerHTML=tra1[i][6]; //voucher no
	var cell9=row.insertCell(6);
	cell9.innerHTML=tra1[i][9]; //Check Number
	cnt1++;	
	}
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);	tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+inc.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);	tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+exp.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);

var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Sub-Head Wise Passbook</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Head Name: '+heanam +'<br>');
mywin.document.write('<b>Sub-Head Name: '+subnam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>Sub-Head Wise Passbook</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Head Name: "+heanam +"<br><b>Sub-Head Name: "+subnam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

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
function allpasbootitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit4=row.insertCell(2);
	tit4.innerHTML="<b>Head Name";
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>SubHead Name";
	var tit6=row.insertCell(4);
	tit6.innerHTML="<b>Income";
	var tit7=row.insertCell(5);
	tit7.innerHTML="<b>Expense";
	var tit8=row.insertCell(6);
	tit8.innerHTML="<b>Narration";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(8);
	tit9.innerHTML="<b>check No";
}
function allheawispasbok()
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0   )
			{
					var mywin=window.open("");
				 xmlhttp.open("GET","incexpallinfofetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
						{
							mywin.close();
							alert("No Tranasaction");
						}
						else if(xmlhttp.responseText==0)
						{
							mywin.close();
							alert("No Records");
						}
						else 
						{
							 // alert("generated successfully");
							  //alert(xmlhttp.responseText);
							 var tra=JSON.parse(data);
//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	allpasbootitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var inc=0;
	var exp=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][8]; //Date
	var cell4=row.insertCell(2);
	cell4.innerHTML=tra[i][0]; //head name
	var cell5=row.insertCell(3);
	cell5.innerHTML=tra[i][1]; //sub head name
	var cell6=row.insertCell(4);cell6.style.textAlign='right';
		cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");//Income
		inc=inc+Number(tra[i][3]);
	var cell7=row.insertCell(5);cell7.style.textAlign='right'; //Tra Type
		cell7.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Expense
		exp=exp+Number(tra[i][4]);
	var cell8=row.insertCell(6);
	cell8.innerHTML=tra[i][5]; //nar
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra[i][6]; //voucher no
	var cell9=row.insertCell(8);
	cell9.innerHTML=tra[i][9]; //Check Number
	cnt1++;	
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+inc.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+exp.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>All Head Wise Passbook</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>All Head Wise Passbook</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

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
function allsubpasbootitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>SubHead Name";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Income";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Expense";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>Narration";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>check No";
}

function allsubhedwispasbok()
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	
			if(xmlhttp && bracod!=0  )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","incexpallsubinfofetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
						{
							mywin.close();
							alert("No Tranasaction");
						}
						else if(xmlhttp.responseText==0)
						{
							mywin.close();
							alert("No Records");
						}
						else 
						{
							  //alert("generated successfully");
							  //alert(xmlhttp.responseText);
							  var tra=JSON.parse(data);
//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	allsubpasbootitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var inc=0;
	var exp=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][8]; //Date
	var cell5=row.insertCell(2);
	cell5.innerHTML=tra[i][1]; //sub head name
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");//Income
	inc=inc+Number(tra[i][3]);
	
	var cell7=row.insertCell(4);cell7.style.textAlign='right'; //Tra Type
		cell7.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Expense
		exp=exp+Number(tra[i][4]);
	var cell7=row.insertCell(5);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(6);
	cell8.innerHTML=tra[i][6]; //voucher no
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra[i][9]; //Check Number
	cnt1++;	
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',3);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+inc.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+exp.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);
	
//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>All Sub-Head Wise Passbook</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>All Sub-Head Wise Passbook</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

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
<body oncontextmenu="return false">

<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>


<?php include "reportformhead.php"; ?>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary">
				  <div class="panel-heading">
					<h3 class="panel-title">
				  <table style="width:100%;margin-left:-1%"><tr><td align="lift">
					<font color="white" size="5">INCOME EXPENSE REPORT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	
		
<form name="form" id="form">
<table  style="width:50%">

<?php
//Including Start Date ,End date,Branch Code and Branch Name 
include 'bracodnam.php';
?>

<tr>
<td><br>
<font color="red">*</font><font color="white">Head Name</font><br>
<?php
$sql="select incexpheanameng from incomeexpensehead order by incexpheanameng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="heanam" id="heanam" required onchange="printsubhead(this.value)"
	style="height:30;width:180">';
	echo '<option value=0></option>';
	while($res=mysqli_fetch_array($result))
	{
	echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?><br><br>
</td>
<td ><br><br><font color="white">Kannada Name</font><br>
<div style="width:180px;background-color:#C0C0C0;height:30" id="heanam1" name="heanam1">
&nbsp; </div><br><br>
</td>
<td><br>
<font color="red">*</font><font color="white">Sub Head Name</font><br>
<select name="subheanam" id="subheanam" required onchange="printsubkan(this.value)" style="height:30;width:170"/>
<option value=0></option></select><br><br>
</td>
<td ><br><br><font color="white">Kannada Name</font><br>
<div style="width:300px;background-color:#C0C0C0;height:30" id="subheanam1" name="subheanam1">
&nbsp; </div><br><br>
</td>
</tr>

<tr>
<td colspan="4">
<div id="tabs">
    <ul>
        <li><a href="#tabs-basic">General Report</a></li>
        <li><a href="#tabs-text">Individual Report</a></li>
    </ul>
    <div id="tabs-basic" style="background-color:#C0C0C0;">
<div id="accordion-basic">
<table style="width:100%;align:left">
<tr style="border-bottom:1px solid #000; border-top:1px solid #000;background-color:#E0E0E0;">
<td colspan="2"style="border-right:1px solid #000;border-left:1px solid #000;" >
<table>
<tr>
<td colspan="6"> <center style="font-weight:bold">Head Wise Report (Gen/Show)</center></td>
</tr>
 <tr>
 <td></td>
 <td>
<button type="button" onclick="headebeng(1)" class="btn btn-info" style="width:110px;">Debit Eng</button>
</td>
<td> &nbsp; </td>
<td><br>
<button type="button" onclick="heacreeng(1)" class="btn btn-info" style="width:110px;">Credit Eng</button> 
<br><br></td>
<td> &nbsp; </td>
<td><br>
<button type="button" onclick="heacrdreng(1)" class="btn btn-info" style="width:110px;">DR/CR Eng</button> 
<br><br></td>
</tr>
<tr><br>
<td></td>
<td>
<button type="button" onclick="headebeng(2)" class="btn btn-info" style="width:110px;">Debit Kan</button>
</td>
<td> &nbsp; </td>
<td><br>
<button type="button" onclick="heacreeng(2)" class="btn btn-info" style="width:110px;">Credit Kan</button> 
<br><br></td>
<td> &nbsp; </td>
<td><br>
<button type="button" onclick="heacrdreng(2)" class="btn btn-info" style="width:110px;">DR/CR Kan</button> 
<br><br></td>
</tr>
<tr>
<td colspan="6">
 <center >
 <button type="button" onclick="allheacrdr()" class="btn btn-info" style="width:135px;">All DR/CR</button>
 </center></td>
</tr>
</table>
<br>
</td>

<td colspan="2"style="border-right:1px solid #000;border-left:1px solid #000;" >
<table>
<tr>
<td colspan="6"> <center style="font-weight:bold">Sub-Head Wise Report (Gen/Show)</center></td>
</tr>
 <tr>
 <td></td>
 <td>
<button type="button" onclick="subdebeng(1)" class="btn btn-info" style="width:110px;">Debit Eng</button>
</td><td> &nbsp; </td>
<td><br>
<button type="button" onclick="subcreeng(1)" class="btn btn-info" style="width:110px;">Credit Eng</button> 
<br><br></td><td> &nbsp; </td>
<td><br>
<button type="button" onclick="subcrdreng(1)" class="btn btn-info" style="width:110px;">DR/CR Eng</button> 
<br><br></td>
</tr>
<tr><br>
<td></td>
<td>
<button type="button" onclick="subdebeng(2)" class="btn btn-info" style="width:110px;">Debit Kan</button>
</td><td> &nbsp; </td>
<td><br>
<button type="button" onclick="subcreeng(2)" class="btn btn-info" style="width:110px;">Credit Kan</button> 
<br><br></td><td> &nbsp; </td>
<td><br>
<button type="button" onclick="subcrdreng(2)" class="btn btn-info" style="width:110px;">DR/CR Kan</button> 
<br><br></td>
</tr>

<tr>
<td colspan="6">
<center >
<button type="button" onclick="allsubcrdr()" class="btn btn-info" style="width:135px;">All  DR/CR</button>
</center></td>
</tr>

</table>
<br>
</td>
</tr>

</table></center>
</div>
</div>

<div id="tabs-text" style="background-color:#C0C0C0;">
<div id="accordion-text">
<table  style="width:100%;align:center">
<tr style="border-top:1px solid #000;background-color:#E0E0E0;">
<td colspan="3" style="border-left:1px solid #000;border-right:1px solid #000;"><br><center>
<button type="button" onclick="genpasboo()" class="btn btn-info" 
style="background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Generate Passbook</button>
</center><br></td>
</tr>
<tr style="background-color:#E0E0E0;">
<td style="border-left:1px solid #000;"></td>
<td>
<button type="button" onclick="heawispasbok()" class="btn btn-info" style="width:147px;">Head Wise <br>Passbook</button><br><br></td>  
<td style="border-right:1px solid #000;">
<button type="button" onclick="subhedwispasbok()" class="btn btn-info" style="width:147px;">Sub-Head <br>Wise Passbook</button><br><br></td>

</tr>
<tr style="border-bottom:1px solid #000; border-top:1px solid #000;background-color:#E0E0E0;">
<td style="border-left:1px solid #000;"></td>
<td>
<button type="button" onclick="allheawispasbok()" class="btn btn-info" style="width:147px;">All Head <br>Passbook</button><br></td>
<td style="border-right:1px solid #000;"><br>  
<button type="button" onclick="allsubhedwispasbok()" class="btn btn-info" style="width:147px;">All Sub-Head <br>Passbook</button><br><br></td>
</tr>
</table>
</div>
</div>
</td>

<td>&nbsp; </td>
<td ><br>
<center><button type="button" class="btn btn-info"   style="width:140px;height:40px;font-size:18px" onclick="
			document.getElementById('heanam1').innerHTML='&nbsp;';
			document.getElementById('subheanam1').innerHTML='&nbsp;';
								var select1 = document.getElementById('subheanam');
								select1.options.length=0;
							select1.options[select1.options.length] = new Option('',0);
							
							document.getElementById('form').reset();
							" >
 <span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button><br><br>
<a href="empty.php" class="btn btn-info btn-lg" style="width:140px;height:40px;font-size:18px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></td>
</tr>

<tr>
<td colspan="5">
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table">
</table>
</td>
</tr>

</table>
</form></center>
</div>
</div>
</div>
</body>
</html>