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
var select1;
function printsubhead(dep)
{		
	var bracod=document.form.bracod.value;
						document.getElementById('heanam1').innerHTML='&nbsp;';
document.getElementById('subheanam1').innerHTML='&nbsp;';
document.getElementById('accnam1').innerHTML='&nbsp;';
select1=document.getElementById("subheanam");
						select1.options.length=0;
							select1.options[select1.options.length] = new Option("",0);
			var xmlhttp=newobject();
			  if(xmlhttp && dep!=0)
			 { 
				 xmlhttp.open("GET","othsubheafetch.php?dep="+dep+"&bracod="+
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
							if(data2[1])
							{
								for(var i=1;i<=(data2.length)-2;i=i+1)
								{
									select1.options[select1.options.length] = new Option(data2[i],data2[i]);
								}
							}
							if(!data2[0])
							{
								//alert("No such Name Exist");
								document.form.heanam.value=0;
								document.form.heanam.focus();
							}
						} 
					}
				}	
			}
		xmlhttp.send(null);
} 
function printaccnam(dep)
{		
	var bracod=document.form.bracod.value;
	var heanam=document.form.heanam.value;	
	document.form.accnam.value="";
	document.getElementById("subheanam1").innerHTML='&nbsp;';			
	document.getElementById("accnam1").innerHTML='&nbsp;';	
	var select=document.getElementById("accnam");
		select.options.length=0;
		select.options[select.options.length] = new Option("",0);			
			var xmlhttp=newobject();
			  if(xmlhttp && dep!=0 && heanam!=0)
			 { 
				 xmlhttp.open("GET","othaccnamfetch.php?dep="+dep+"&bracod="+
				 bracod+"&heanam="+heanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4) 
					{
					    if(xmlhttp.responseText)
						{
							 var data2=xmlhttp.responseText.split("||");
							 document.getElementById("subheanam1").innerHTML=data2[0];
							if(data2[1])
							{
								for(var i=1;i<=(data2.length)-2;i=i+1)
								{
									select.options[select.options.length] = new Option(data2[i],data2[i]);
									
								}
							}
							if(!data2[0])
							{
								//alert("No such Name Exist");
								document.form.subheanam.value=0;
								document.form.subheanam.focus();
							}
						} 
					}
				}	
			}
		xmlhttp.send(null);
} 
function printaccnamkan(accnameng)
{
	//validation
	var bracod=document.form.bracod.value;
	var heanam=document.form.heanam.value;
	var subheanam=document.form.subheanam.value;
	document.getElementById("accnam1").innerHTML='&nbsp;';
	if(xmlhttp && bracod!=0 && accnameng!=0)
			{ 
				 xmlhttp.open("GET","othacckannamfetch.php?bracod="+bracod+
				 "&accnameng="+accnameng+"&heanam="+heanam+
				 "&subheanam="+subheanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText.split("||");
							document.getElementById("accnam1").innerHTML=data[0];
							if(!data[0])
							{
								//alert("No such Name Exist");
								document.form.accnam.value=0;
								document.form.accnam.focus();
							}
						}
					}	
				}
					xmlhttp.send(null);
			}

}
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
////////////////////Generating Day Book////////////////////////////////
function gendayboo()
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
			if(xmlhttp && bracod!=0 )
			{ 
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				 xmlhttp.open("GET","othgedayboo.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						document.getElementById("loaimg").src="";
						
						var data=xmlhttp.responseText.split("||");
					    if(xmlhttp.responseText=="incorrect")
							alert("No Records ");
						else if(xmlhttp.responseText="inserted") 
						{
							  alert("generated successfully");
						}
					}	
				}
					xmlhttp.send(null);
			}
}
/////////////////////////////////Head///////////////////////////////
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
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>Account Name";
	var tit6=row.insertCell(4);
	tit6.innerHTML="<b>Debit";
	var tit7=row.insertCell(5);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(6);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>check No";
}
//Global Declaration 
function headebeng(reptyp)
{
	var heanam=document.form.heanam.value;
	var bracod=document.form.bracod.value;	
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && heanam!=0 )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","othheadeb.php?heanam="+heanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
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
	
	headebengtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var deb=0;
for(var i=0;i<tra.length;i++)
{
  if(tra[i][4]==0)  //income=0 means Debit
  {
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][6]; //Date
	if(reptyp==1)
	{
		var cell5=row.insertCell(2);
		cell5.innerHTML=tra[i][1]; //sub head name
		var cell5=row.insertCell(3);
		cell5.innerHTML=tra[i][2]; //Acc name
	}
	else if(reptyp==2)
	{
		var cell5=row.insertCell(2);
		cell5.innerHTML=tra[i][14]; //sub head name
		var cell5=row.insertCell(3);
		cell5.innerHTML=tra[i][15]; //Acc name
	}
	var cell6=row.insertCell(4);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Debit
	deb=deb+Number(tra[i][3]);
	var cell7=row.insertCell(5);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(6);
	cell8.innerHTML=tra[i][7]; //voucher no
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra[i][8]; //Check Number
	cnt1++;	
  }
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
	tit1.innerHTML="<b>"+deb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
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
	mywin.document.write('<b>ಹೆಡ್ ಹೆಸರು: '+document.getElementById('heanam1').innerHTML +'<br>');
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
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>Account Name";
	var tit6=row.insertCell(4);
	tit6.innerHTML="<b>Credit";
	var tit7=row.insertCell(5);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(6);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>check No";
}
//Global Declaration 
function heacreeng(reptyp)
{
	var heanam=document.form.heanam.value;
	var bracod=document.form.bracod.value;	
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && heanam!=0 )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","othheadeb.php?heanam="+heanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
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
	
	heacreengtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var cre=0;
for(var i=0;i<tra.length;i++)
{
  if(tra[i][3]==0)  //income=0 means Debit
  {
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][6]; //Date
	if(reptyp==1)
	{
		var cell5=row.insertCell(2);
		cell5.innerHTML=tra[i][1]; //sub head name
		var cell5=row.insertCell(3);
		cell5.innerHTML=tra[i][2]; //Acc name
	}
	else if(reptyp==2)
	{
		var cell5=row.insertCell(2);
		cell5.innerHTML=tra[i][14]; //sub head name
		var cell5=row.insertCell(3);
		cell5.innerHTML=tra[i][15]; //Acc name
	}
	var cell6=row.insertCell(4);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Credit
	cre=cre+Number(tra[i][4]);
	var cell7=row.insertCell(5);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(6);
	cell8.innerHTML=tra[i][7]; //voucher no
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra[i][8]; //Check Number
	cnt1++;	
  }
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
	tit1.innerHTML="<b>"+cre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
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
	mywin.document.write('<b>ಹೆಡ್ ಹೆಸರು: '+document.getElementById('heanam1').innerHTML +'<br>');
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
function heacrdrtitle()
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
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>Account Name";
	var tit6=row.insertCell(4);
	tit6.innerHTML="<b>Credit";
	var tit6=row.insertCell(5);
	tit6.innerHTML="<b>Debit";
	var tit7=row.insertCell(6);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(7);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(8);
	tit9.innerHTML="<b>check No";
}
//Global Declaration 
function heacrdr()
{
	var heanam=document.form.heanam.value;
	var bracod=document.form.bracod.value;	
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && heanam!=0 )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","othheadeb.php?heanam="+heanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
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
	
	heacrdrtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var cre=0;
	var deb=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][6]; //Date
	var cell5=row.insertCell(2);
	cell5.innerHTML=tra[i][1]; //sub head name
	var cell5=row.insertCell(3);
	cell5.innerHTML=tra[i][2]; //Acc name
	var cell6=row.insertCell(4);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Credit
	cre=cre+Number(tra[i][4]);
	var cell6=row.insertCell(5);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Debit
	deb=deb+Number(tra[i][3]);
	var cell7=row.insertCell(6);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(7);
	cell8.innerHTML=tra[i][7]; //voucher no
	var cell9=row.insertCell(8);
	cell9.innerHTML=tra[i][8]; //Check Number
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
	tit1.innerHTML="<b>"+cre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+deb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);
	
//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Head Wise CR/DR Details</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Head Name: '+heanam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>Head Wise DR/CR Details</font></center><br>"+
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
				}
					xmlhttp.send(null);
			}
}
//////////////////////////////Sub-Head//////////////////////////////////
function subdebengtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>Account Name";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Debit";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>check No";
}
//Global Declaration 
function subdebeng(reptyp)
{
	var subheanam=document.form.subheanam.value;
	var heanam=document.form.heanam.value;
	var bracod=document.form.bracod.value;	
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && heanam!=0 && subheanam!=0)
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","othsubhea.php?heanam="+heanam+
				 "&subheanam="+subheanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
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
	
	subdebengtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var deb=0;
for(var i=0;i<tra.length;i++)
{
  if(tra[i][4]==0)  //income=0 means Debit
  {
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][6]; //Date
	var cell5=row.insertCell(2);
	if(reptyp==1)
		cell5.innerHTML=tra[i][2]; //Acc name
	else if(reptyp==2)
		cell5.innerHTML=tra[i][15]; //Acc name
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Debit
	deb=deb+Number(tra[i][3]);
	var cell7=row.insertCell(4);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(5);
	cell8.innerHTML=tra[i][7]; //voucher no
	var cell9=row.insertCell(6);
	cell9.innerHTML=tra[i][8]; //Check Number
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
	tit1.innerHTML="<b>"+deb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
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
	mywin.document.write('<b>ಹೆಡ್ ಹೆಸರು: '+document.getElementById('heanam1').innerHTML +'<br>');
	mywin.document.write('<b>ಸಬಹೆಡ್ ಹೆಸರು: '+document.getElementById('subheanam1').innerHTML +'<br>');
	mywin.document.write('<b>ಇಲ್ಲಿಂದ್: '+dat1+' ಇಲ್ಲಿಯವರಗೆ: '+dat2+'</b><br><br>');
}
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close();
 */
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
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>Account Name";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Credit";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>check No";
}
//Global Declaration 
function subcreeng(reptyp)
{
	var subheanam=document.form.subheanam.value;
	var heanam=document.form.heanam.value;
	var bracod=document.form.bracod.value;	
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && heanam!=0 &&  subheanam!=0)
			{ 	
				var mywin=window.open("");
				 xmlhttp.open("GET","othsubhea.php?heanam="+heanam+
				 "&subheanam="+subheanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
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
	var cre=0;
for(var i=0;i<tra.length;i++)
{
  if(tra[i][3]==0)  //income=0 means Debit
  {
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][6]; //Date
	var cell5=row.insertCell(2);
	if(reptyp==1)
		cell5.innerHTML=tra[i][2]; //Acc name
	else if(reptyp==2)
		cell5.innerHTML=tra[i][15]; //Acc name
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Credit
	cre=cre+Number(tra[i][4]);
	var cell7=row.insertCell(4);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(5);
	cell8.innerHTML=tra[i][7]; //voucher no
	var cell9=row.insertCell(6);
	cell9.innerHTML=tra[i][8]; //Check Number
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
	tit1.innerHTML="<b>"+cre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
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
	mywin.document.write('<b>ಹೆಡ್ ಹೆಸರು: '+document.getElementById('heanam1').innerHTML +'<br>');
	mywin.document.write('<b>ಸಬಹೆಡ್ ಹೆಸರು: '+document.getElementById('subheanam1').innerHTML +'<br>');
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
function subcrdrtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>Account Name";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Credit";
	var tit6=row.insertCell(4);
	tit6.innerHTML="<b>Debit";
	var tit7=row.insertCell(5);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(6);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>check No";
}
//Global Declaration 
function subcrdr()
{
	var subheanam=document.form.subheanam.value;
	var heanam=document.form.heanam.value;
	var bracod=document.form.bracod.value;	
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && heanam!=0 && subheanam!=0)
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","othsubhea.php?heanam="+heanam+
				 "&subheanam="+subheanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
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
	
	subcrdrtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var cre=0;
	var deb=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][6]; //Date
	var cell5=row.insertCell(2);
	cell5.innerHTML=tra[i][2]; //Acc name
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Credit
	cre=cre+Number(tra[i][4]);
	var cell6=row.insertCell(4);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Debit
	deb=deb+Number(tra[i][3]);
	var cell7=row.insertCell(5);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(6);
	cell8.innerHTML=tra[i][7]; //voucher no
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra[i][8]; //Check Number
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
	tit1.innerHTML="<b>"+cre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+deb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Sub-Head Wise CR/DR Details</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Head Name: '+heanam +'<br>');
mywin.document.write('<b>Sub-Head Name: '+subheanam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>Sub-Head Wise Credit/Debit Details</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Head Name: "+heanam +"<br><b>Sub-Head Name: "+subheanam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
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
////////////////////////////////////Account Wise/////////////////////////
function accdebengtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit6=row.insertCell(2);
	tit6.innerHTML="<b>Debit";
	var tit7=row.insertCell(3);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(4);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(5);
	tit9.innerHTML="<b>check No";
}
//Global Declaration 
function accdebeng(reptyp)
{
	var subheanam=document.form.subheanam.value;
	var heanam=document.form.heanam.value;
	var accnam=document.form.accnam.value;
	var bracod=document.form.bracod.value;	
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && heanam!=0 && subheanam!=0 && accnam!=0)
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","othacc.php?heanam="+heanam+
				 "&subheanam="+subheanam+"&accnam="+accnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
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
	
	accdebengtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var deb=0;
for(var i=0;i<tra.length;i++)
{
  if(tra[i][4]==0)  //income=0 means Debit
  {
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][6]; //Date
	var cell6=row.insertCell(2);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Debit
	deb=deb+Number(tra[i][3]);
	var cell7=row.insertCell(3);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(4);
	cell8.innerHTML=tra[i][7]; //voucher no
	var cell9=row.insertCell(5);
	cell9.innerHTML=tra[i][8]; //Check Number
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
	tit1.innerHTML="<b>"+deb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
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
	mywin.document.write('<center><font size="4"><b>Account Wise Debit Details </font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>Branch Code: '+bracod +'<br>');
	mywin.document.write('<b>Branch Name: '+branam +'<br>');
	mywin.document.write('<b>Head Name: '+heanam +'<br>');
	mywin.document.write('<b>Sub-Head Name: '+subheanam +'<br>');
	mywin.document.write('<b>Account Name: '+accnam +'<br>');
	mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
}
else if(reptyp==2)
{
	mywin.document.write(text1); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>ಅಕೊಂಟ್ ವೈಸ್ ಖರ್ಚ ಮಾಹಿತಿ</font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
	mywin.document.write('<b>ಹೆಡ್ ಹೆಸರು: '+document.getElementById('heanam1').innerHTML +'<br>');
	mywin.document.write('<b>ಸಬಹೆಡ್ ಹೆಸರು: '+document.getElementById('subheanam1').innerHTML +'<br>');
	mywin.document.write('<b>ಅಕೊಂಟ್ ಹೆಸರು: '+document.getElementById('accnam1').innerHTML +'<br>');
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
function acccreengtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit6=row.insertCell(2);
	tit6.innerHTML="<b>Credit";
	var tit7=row.insertCell(3);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(4);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(5);
	tit9.innerHTML="<b>check No";
}
//Global Declaration 
function acccreeng(reptyp)
{
	var subheanam=document.form.subheanam.value;
	var heanam=document.form.heanam.value;
	var accnam=document.form.accnam.value;
	var bracod=document.form.bracod.value;	
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && heanam!=0 && subheanam!=0 && accnam!=0)
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","othacc.php?heanam="+heanam+
				 "&subheanam="+subheanam+"&accnam="+accnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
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
	
	acccreengtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var cre=0;
for(var i=0;i<tra.length;i++)
{
  if(tra[i][3]==0)  //income=0 means Debit
  {
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][6]; //Date
	var cell6=row.insertCell(2);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Credit
	cre=cre+Number(tra[i][4]);
	var cell7=row.insertCell(3);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(4);
	cell8.innerHTML=tra[i][7]; //voucher no
	var cell9=row.insertCell(5);
	cell9.innerHTML=tra[i][8]; //Check Number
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
	tit1.innerHTML="<b>"+cre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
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
	mywin.document.write('<center><font size="4"><b>Account Wise Credit Details </font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>Branch Code: '+bracod +'<br>');
	mywin.document.write('<b>Branch Name: '+branam +'<br>');
	mywin.document.write('<b>Head Name: '+heanam +'<br>');
	mywin.document.write('<b>Sub-Head Name: '+subheanam +'<br>');
	mywin.document.write('<b>Account Name: '+accnam +'<br>');
	mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
}
else if(reptyp==2)
{
	mywin.document.write(text1); //Header File
	mywin.document.write('<hr>');
	mywin.document.write('<center><font size="4"><b>ಅಕೊಂಟ್ ವೈಸ್ ಜಮಾ ಮಾಹಿತಿ</font></center><br>');
	mywin.document.write('<hr>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
	mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
	mywin.document.write('<b>ಹೆಡ್ ಹೆಸರು: '+document.getElementById('heanam1').innerHTML +'<br>');
	mywin.document.write('<b>ಸಬಹೆಡ್ ಹೆಸರು: '+document.getElementById('subheanam1').innerHTML +'<br>');
	mywin.document.write('<b>ಅಕೊಂಟ್ ಹೆಸರು: '+document.getElementById('accnam1').innerHTML +'<br>');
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
function acccrdrtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit6=row.insertCell(2);
	tit6.innerHTML="<b>Credit";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Debit";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Narration";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>check No";
}
//Global Declaration 
function acccrdr()
{
	var subheanam=document.form.subheanam.value;
	var heanam=document.form.heanam.value;
	var accnam=document.form.accnam.value;
	var bracod=document.form.bracod.value;	
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && heanam!=0 && subheanam!=0 && accnam!=0)
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","othacc.php?heanam="+heanam+
				 "&subheanam="+subheanam+"&accnam="+accnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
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
	
	acccrdrtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var cre=0;
	var deb=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][6]; //Date
	var cell6=row.insertCell(2);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Debit
	cre=cre+Number(tra[i][4]);
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Debit
	deb=deb+Number(tra[i][3]);
	var cell7=row.insertCell(4);
	cell7.innerHTML=tra[i][5]; //nar
	var cell8=row.insertCell(5);
	cell8.innerHTML=tra[i][7]; //voucher no
	var cell9=row.insertCell(6);
	cell9.innerHTML=tra[i][8]; //Check Number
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
	tit1.innerHTML="<b>"+cre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+deb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Account Wise CR/DR Details </font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Head Name: '+heanam +'<br>');
mywin.document.write('<b>Sub-Head Name: '+subheanam +'<br>');
mywin.document.write('<b>Account Name: '+accnam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>Account Wise Credit/Debit Details</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Head Name: "+heanam +"<br><b>Sub-Head Name: "+subheanam +"<br><b>Account Name: "+accnam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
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
//////////////////Generating Balance Sheet////////////////////////////
// Global Declaration
var tralis;
var credit=0;
var rdkan1; 
function genbal()
{
	var stadat=document.form.stadat.value;
	var bracod=document.form.bracod.value;
	var heanam=document.form.heanam.value;
			if(xmlhttp && bracod!=0 && heanam!=0)
			{ 
				 //Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				 xmlhttp.open("GET","othbalreofetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod+"&heanam="+heanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						document.getElementById("loaimg").src="";
						//alert(xmlhttp.responseText)
						var data=xmlhttp.responseText;
					    if(data=="no transaction")
							alert("No Balance");
						else if(data=="inserted") 
						{
							  alert("generated successfully");
						}
					}	
				}
					xmlhttp.send(null);
			}
}
function heabaltitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Head Name";
	var tit8=row.insertCell(2);
	tit8.innerHTML="<b>Balance";
}
function heabal()
{
	var heanam=document.form.heanam.value;
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","othheabal.php?heanam="+heanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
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
	
	heabaltitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var oldbal=0;
	var cre=0;
	var deb=0;
	var bal=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][4]; //Head name
	var cell6=row.insertCell(2);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Bal
	bal=bal+Number(tra[i][3]);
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
	tit1.innerHTML="<b>"+bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Head Wise Balancing</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Head Name: '+heanam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>Head Wise Balancing</font></center><br>"+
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
				}
					xmlhttp.send(null);
			}
} 
function subbaltitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Sub-Head Name";
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>Balance";
}
function subbal()
{
	var heanam=document.form.heanam.value;
	var subheanam=document.form.subheanam.value;
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && heanam!=0 )
			{
				var mywin=window.open("");				
				 xmlhttp.open("GET","othsubbal.php?heanam="+heanam+
				 "&subheanam="+subheanam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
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
	
	subbaltitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var oldbal=0;
	var cre=0;
	var deb=0;
	var bal=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][4]; //Head name
	var cell6=row.insertCell(2);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Bal
	bal=bal+Number(tra[i][3]);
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
	tit1.innerHTML="<b>"+bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Sub-Head Wise Balancing</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Head Name: '+heanam +'<br>');
mywin.document.write('<b>Sub-Head Name: '+subheanam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>Sub-Head Wise Balancing</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Head Name: "+heanam +"<br><b>Sub-Head Name: "+subheanam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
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
function accbaltitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Account Name";
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>Balance";
}
function accbal()
{
	var heanam=document.form.heanam.value;
	var subheanam=document.form.subheanam.value;
	var accnam=document.form.accnam.value;
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && heanam!=0 &&subheanam!=0 )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","othaccbal.php?heanam="+heanam+
				 "&subheanam="+subheanam+"&accnam="+accnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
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
	
	accbaltitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var oldbal=0;
	var cre=0;
	var deb=0;
	var bal=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][4]; //Head name
	var cell6=row.insertCell(2);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Bal
	bal=bal+Number(tra[i][3]);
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
	tit1.innerHTML="<b>"+bal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Account Wise Balancing</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Head Name: '+heanam +'<br>');
mywin.document.write('<b>Sub-Head Name: '+subheanam +'<br>');
mywin.document.write('<b>Account Name: '+accnam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>Account Wise Balancing</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Head Name: "+heanam +"<br><b>Sub-Head Name: "+subheanam +"<br><b>Account Name: "+accnam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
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
	
			if(xmlhttp && bracod!=0 )
			{ 
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				 xmlhttp.open("GET","othpasboogen.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						document.getElementById("loaimg").src="";
						
						var data=xmlhttp.responseText;
					    if(xmlhttp.responseText=="incorrect")
							alert("No Tranasaction");
						else 
						{
							  alert("generated successfully");
							 // alert(xmlhttp.responseText);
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
	var tit4=row.insertCell(2);
	tit4.innerHTML="<b>Head Name";
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>SubHead Name";
	var tit5=row.insertCell(4);
	tit5.innerHTML="<b>Account Name";
	var tit6=row.insertCell(5);
	tit6.innerHTML="<b>Credit";
	var tit7=row.insertCell(6);
	tit7.innerHTML="<b>Debit";
	var tit8=row.insertCell(7);
	tit8.innerHTML="<b>Narration";
	var tit9=row.insertCell(8);
	tit9.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(9);
	tit9.innerHTML="<b>check No";
}
function heawispasbok()
{
	var heanam=document.form.heanam.value;
	var branam=document.form.branam.value;
	var bracod=document.form.bracod.value;	
	//Print Date
	printdate();
	if(tra1 && heanam!=0)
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
	var cre=0;
	var deb=0;
for(var i=0;i<tra1.length;i++)
{
	if(heanam==tra1[i][0])
	{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra1[i][7]; //Date
	var cell4=row.insertCell(2);
	cell4.innerHTML=tra1[i][0]; //head name
	var cell5=row.insertCell(3);
	cell5.innerHTML=tra1[i][1]; //sub head name
	var cell5=row.insertCell(4);
	cell5.innerHTML=tra1[i][2]; //Acc name
	var cell6=row.insertCell(5);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra1[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Credit
	cre=cre+Number(tra1[i][4]);
	var cell7=row.insertCell(6);cell7.style.textAlign='right';
	cell7.innerHTML=Number(tra1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Debit
	deb=deb+Number(tra1[i][3]);
	var cell8=row.insertCell(7);
	cell8.innerHTML=tra1[i][6]; //nar
	var cell9=row.insertCell(8);
	cell9.innerHTML=tra1[i][9]; //voucher no
	var cell9=row.insertCell(9);
	cell9.innerHTML=tra1[i][10]; //Check Number
	cnt1++;
	}	
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',5);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+cre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+deb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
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
mywin.close(); */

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
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>SubHead Name";
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>Account Name";
	var tit6=row.insertCell(4);
	tit6.innerHTML="<b>Credit";
	var tit7=row.insertCell(5);
	tit7.innerHTML="<b>Debit";
	var tit8=row.insertCell(6);
	tit8.innerHTML="<b>Narration";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(8);
	tit9.innerHTML="<b>check No";
}
function subhedwispasbok()
{
	var heanam=document.form.heanam.value;
	var subnam=document.form.subheanam.value;
	var bracod=document.form.bracod.value;	
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(tra1 && subnam!=0)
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
	var cre=0;
	var deb=0;
for(var i=0;i<tra1.length;i++)
{
	if(subnam==tra1[i][1])
	{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra1[i][7]; //Date
	var cell4=row.insertCell(2);
	cell4.innerHTML=tra1[i][1]; //sub head name
	var cell5=row.insertCell(3);
	cell5.innerHTML=tra1[i][2]; //Acc name
	var cell6=row.insertCell(4);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra1[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Credit
	cre=cre+Number(tra1[i][4]);
	var cell7=row.insertCell(5);cell7.style.textAlign='right';
	cell7.innerHTML=Number(tra1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Debit
	deb=deb+Number(tra1[i][3]);
	var cell8=row.insertCell(6);
	cell8.innerHTML=tra1[i][6]; //nar
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra1[i][9]; //voucher no
	var cell9=row.insertCell(8);
	cell9.innerHTML=tra1[i][10]; //Check Number
	cnt1++;	
	}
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
	tit1.innerHTML="<b>"+cre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+deb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);
	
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
function accwispasboktitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>Account Name";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Credit";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Debit";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>Narration";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>check No";
}
function accwispasbok()
{
	var heanam=document.form.heanam.value;
	var subnam=document.form.subheanam.value;
	var accnam=document.form.accnam.value;
	var branam=document.form.branam.value;
	var bracod=document.form.bracod.value;	
	//Print Date
	printdate();
	if(tra1 && accnam!=0)
	{
	
	//Clearing the Table Values
var table1=document.getElementById("table");
var rowcount1=table1.rows.length;
var j=0;
for (var i=0;i<=rowcount1-1;i++)
{
	table1.deleteRow(j);
}
	
	accwispasboktitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var cre=0;
	var deb=0;
for(var i=0;i<tra1.length;i++)
{
	if(accnam==tra1[i][2])
	{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra1[i][7]; //Date
	var cell5=row.insertCell(2);
	cell5.innerHTML=tra1[i][2]; //Acc name
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tra1[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Credit
	cre=cre+Number(tra1[i][4]);
	var cell7=row.insertCell(4);cell7.style.textAlign='right';
	cell7.innerHTML=Number(tra1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //Debit
	deb=deb+Number(tra1[i][3]);
	var cell8=row.insertCell(5);
	cell8.innerHTML=tra1[i][6]; //nar
	var cell9=row.insertCell(6);
	cell9.innerHTML=tra1[i][9]; //voucher no
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra1[i][10]; //Check Number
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
	tit1.innerHTML="<b>"+cre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+deb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);

var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Account Wise Passbook</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Head Name: '+heanam +'<br>');
mywin.document.write('<b>Sub-Head Name: '+subnam +'<br>');
mywin.document.write('<b>Account Name: '+accnam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>Account Wise Passbook</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Head Name: "+heanam +"<br><b>Sub-Head Name: "+subnam +"<br><b>Account Name: "+accnam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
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
	var tit5=row.insertCell(4);
	tit5.innerHTML="<b>Account Name";
	var tit6=row.insertCell(5);
	tit6.innerHTML="<b>Credit";
	var tit7=row.insertCell(6);
	tit7.innerHTML="<b>Debit";
	var tit8=row.insertCell(7);
	tit8.innerHTML="<b>Narration";
	var tit9=row.insertCell(8);
	tit9.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(9);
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
			if(xmlhttp && bracod!=0  )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","othpasboogen.php?stadat="+stadat+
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
	
	allpasbootitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var cre=0;
	var deb=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][7]; //Date
	var cell4=row.insertCell(2);
	cell4.innerHTML=tra[i][0]; //head name
	var cell5=row.insertCell(3);
	cell5.innerHTML=tra[i][1]; //sub head name
	var cell5=row.insertCell(4);
	cell5.innerHTML=tra[i][2]; //Account name
	var cell6=row.insertCell(5);cell6.style.textAlign='right';
	var cell7=row.insertCell(6);cell7.style.textAlign='right';
		cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //cr
		cre=cre+Number(tra[i][4]);
		cell7.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //dr
		deb=deb+Number(tra[i][3]);
	var cell8=row.insertCell(7);
	cell8.innerHTML=tra[i][6]; //nar
	var cell9=row.insertCell(8);
	cell9.innerHTML=tra[i][9]; //voucher no
	var cell9=row.insertCell(9);
	cell9.innerHTML=tra[i][10]; //Check Number
	cnt1++;	
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',5);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+cre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+deb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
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
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>Account Name";
	var tit6=row.insertCell(4);
	tit6.innerHTML="<b>Credit";
	var tit7=row.insertCell(5);
	tit7.innerHTML="<b>Debit";
	var tit8=row.insertCell(6);
	tit8.innerHTML="<b>Narration";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(8);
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
	
			if(xmlhttp && bracod!=0 )
			{ 
				var mywin=window.open("");
				 xmlhttp.open("GET","othpasboogen.php?stadat="+stadat+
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
	var cre=0;
	var deb=0;
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][7]; //Date
	var cell5=row.insertCell(2);
	cell5.innerHTML=tra[i][1]; //sub head name
	var cell5=row.insertCell(3);
	cell5.innerHTML=tra[i][2]; //Account name
	var cell6=row.insertCell(4);cell6.style.textAlign='right';
	var cell7=row.insertCell(5);cell7.style.textAlign='right';
		cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Income
		cre=cre+Number(tra[i][4]);
		cell7.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Expense
		deb=deb+Number(tra[i][3]);
	var cell8=row.insertCell(6);
	cell8.innerHTML=tra[i][6]; //nar
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra[i][9]; //voucher no
	var cell9=row.insertCell(8);
	cell9.innerHTML=tra[i][10]; //Check Number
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
	tit1.innerHTML="<b>"+cre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+deb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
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
function allaccpasbootitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Cash Date";
	var tit5=row.insertCell(2);
	tit5.innerHTML="<b>Account Name";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Credit";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Debit";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>Narration";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>Voucher No";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>check No";
}
function allaccwispasbok()
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	
			if(xmlhttp && bracod!=0 )
			{ 
					var mywin=window.open("");
				 xmlhttp.open("GET","othpasboogen.php?stadat="+stadat+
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
	
	allaccpasbootitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var cre=0;
	var deb=0;
	
for(var i=0;i<tra.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tra[i][7]; //Date
	var cell5=row.insertCell(2);
	cell5.innerHTML=tra[i][2]; //Account name
	var cell6=row.insertCell(3);cell6.style.textAlign='right';
	var cell7=row.insertCell(4);cell7.style.textAlign='right';
		cell6.innerHTML=Number(tra[i][4]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Income
		cre=cre+Number(tra[i][4]);
		cell7.innerHTML=Number(tra[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Expense
		deb=deb+Number(tra[i][3]);
	var cell8=row.insertCell(5);
	cell8.innerHTML=tra[i][6]; //nar
	var cell9=row.insertCell(6);
	cell9.innerHTML=tra[i][9]; //voucher no
	var cell9=row.insertCell(7);
	cell9.innerHTML=tra[i][10]; //Check Number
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
	tit1.innerHTML="<b>"+cre.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+deb.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);

/* var mywin=window.open(""); */
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>All Account Wise Passbook</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";
/* 
mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>All Account Wise Passbook</font></center><br>"+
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
					<font color="white" size="5">NIDHI REPORT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" id="form"> 
<table  style="width:10%">

<?php
//Including Start Date ,End date,Branch Code and Branch Name 
include 'bracodnam.php';
?>

<tr><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr>
<td>
<font color="red">*</font><font color="white">Head Name</font><br>
<?php
$sql="select heanameng from createotherhead order by heanameng";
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
?>
</td>
<td><font color="white">Kannada Name</font><br>
<div style="width:180px;background-color:#C0C0C0;height:30" id="heanam1" name="heanam1">
&nbsp; </div>
</td>
<td>
<font color="red">*</font><font color="white">Sub Head Name</font><br>
<select name="subheanam" id="subheanam" required onchange="printaccnam(this.value)" style="height:30;width:170"/>
<option value=0></option></select>
</td>
<td><font color="white">Kannada Name</font><br>
<div style="width:300px;background-color:#C0C0C0;height:30" id="subheanam1" name="subheanam1">&nbsp; </div>
</td>
</tr>

<tr><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan=2 style="vertical-align:top">
<font color="red">*</font><font color="white">Account Name</font><br>
<select name="accnam" id="accnam" required onchange="printaccnamkan(this.value)" style="height:30;width:350"/>
<option value=0></option>
</td>
<td colspan=2><font color="white">Kannada Name</font><br>
<div style="width:470px;background-color:#C0C0C0;height:30" id="accnam1" name="accnam1">
&nbsp; </div>
</td>
</tr>

<tr><td colspan=4>&nbsp; &nbsp; </td></tr>

<tr>
<td colspan="4">
<div id="tabs">
    <ul>
        <li><a href="#tabs-basic">General Report</a></li>
        <li><a href="#tabs-text">Individual Report</a></li>
    </ul>
    <div id="tabs-basic" style="background-color:#C0C0C0;">
<div id="accordion-basic" style="width:750">
<table style="width:50%;align:left">
<tr style="border-top:1px solid #000;background-color:#E0E0E0;">
<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;" ><center>
<button type="button" onclick="gendayboo()" class="btn btn-info" 
style="background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Generate <br>DayBook</button>
</td>
</tr>

<tr style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td style="border-left:1px solid #000;vertical-align:top" >
<table>
<tr >
<td colspan="6"> <center style="font-weight:bold">Show Head Wise Report</center></td>
</tr>
 <tr>
 <td></td>
<td><br>
<button type="button" onclick="headebeng(1)" class="btn btn-info">Debit English</button> 
</td>
<td><br>
<button type="button" onclick="headebeng(2)" class="btn btn-info"  >Debit Kannada</button>
</td> 
<td rowspan="2">
<button type="button" onclick="heacrdr()" class="btn btn-info">CR/DR</button>
</td>
</tr>



<tr ><br>
<td></td>

<td><br>
<button type="button" onclick="heacreeng(1)" class="btn btn-info" >Credit English</button> 
<br><br>
</td>

<td ><br>
<button type="button" onclick="heacreeng(2)" class="btn btn-info" >Credit Kannada</button> 
<br><br>
</td>
</tr>


<tr >
<td colspan="6"> <center style="font-weight:bold">Show Sub-Head Wise Report</center></td>
</tr>

<tr >
 <td></td>
 
<td><br>
<button type="button" onclick="subdebeng(1)" class="btn btn-info "  >Debit English</button> 
</td>
 
<td><br>
<button type="button" onclick="subdebeng(2)" class="btn btn-info"  >Debit Kannada</button> 
</td>
<td rowspan="2" >
<button type="button" onclick="subcrdr()" class="btn btn-info" >CR/DR</button>
</td>
</tr>

<tr >
 <td></td>
<td><br>
<button type="button" onclick="subcreeng(1)" class="btn btn-info "  >Credit English</button> 
</td>
<td ><br>
<button type="button" onclick="subcreeng(2)" class="btn btn-info"  >Credit Kannada</button> 
</td>
</tr>

</table>
<br>
</td>

<td style="border-right:1px solid #000;border-left:1px solid #000;" >
<table>

<tr >
<td colspan="6"> <center style="font-weight:bold">Show Account Wise Report</center></td>
</tr>

<tr>
 <td></td>
<td><br>
<button type="button" onclick="accdebeng(1)" class="btn btn-info "  >Debit  English</button> 
</td>
<td><br>
<button type="button" onclick="accdebeng(2)" class="btn btn-info"  >Debit Kannada</button> 
</td>
<td rowspan="2" >
<button type="button" onclick="acccrdr()" class="btn btn-info" >CR/DR</button>
</td>
</tr>

<tr style="border-bottom:3px solid #000;">
 <td></td>
 
<td><br>
<button type="button" onclick="acccreeng(1)" class="btn btn-info "  >Credit  English</button> 
<br><br></td>
<td colspan="2"><br>
<button type="button" onclick="acccreeng(2)" class="btn btn-info"  >Credit Kannada</button> 
<br><br></td>
</tr>

<tr>
<td colspan="6" style="border-left:3px solid #000;"><center><br>
<button type="button" onclick="genbal()" class="btn btn-info"  
style="background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Generate <br>Balancing</button>
</td>
</tr>

<tr>
<td colspan="6" style="border-left:3px solid #000;"><center><br>
<button type="button" onclick="heabal()" class="btn btn-info">Show Head <br>Wise Balance</button> 
<button type="button" onclick="subbal()" class="btn btn-info"  style="width:143px;">Show SubHead <br>Wise Balance</button><br> <br> 
<button type="button" onclick="accbal()" class="btn btn-info"  style="width:143px;">Show Account<br>Wise Balance</button>
</td>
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
<td colspan="4" style="border-left:1px solid #000;border-right:1px solid #000;"><br><center>
<button type="button" onclick="genpasboo()" class="btn btn-info"  
style="background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Generate Passbook</button>
</center><br></td>
</tr>
<tr style="background-color:#E0E0E0;">
<td style="border-left:1px solid #000;"></td>
<td>
<button type="button" onclick="heawispasbok()" class="btn btn-info" style="width:140px;">Head Wise <br>Passbook</button><br><br></td>  
<td >
<button type="button" onclick="subhedwispasbok()" class="btn btn-info" style="width:143px;">Sub-Head <br>Wise Passbook</button><br><br></td>
<td style="border-right:1px solid #000;">
<button type="button" onclick="accwispasbok()" class="btn btn-info" style="width:145px;">Account<br>Wise Passbook</button><br><br></td>
</tr>
<tr style="border-bottom:1px solid #000; border-top:1px solid #000;background-color:#E0E0E0;">
<td style="border-left:1px solid #000;"></td>
<td>
<button type="button" onclick="allheawispasbok()" class="btn btn-info" style="width:142px;">All Head <br>Passbook</button><br></td>
<td ><br>  
<button type="button" onclick="allsubhedwispasbok()" class="btn btn-info" style="width:144px;">All Sub-Head <br>Passbook</button><br><br></td>
<td style="border-right:1px solid #000;"><br>  
<button type="button" onclick="allaccwispasbok()" class="btn btn-info" style="width:146px;">All Account<br>Passbook</button><br><br></td>
</tr>
</table>
</div>
</div>
</td>
<td>&nbsp;
</td>
<td style="vertical-align:top"><br><br><br><br><br><br>
<button type="button" class="btn btn-info"  style="width:140px;height:40px;font-size:18px" onclick="
								document.getElementById('heanam1').innerHTML='&nbsp;';
			document.getElementById('subheanam1').innerHTML='&nbsp;';
			document.getElementById('accnam1').innerHTML='&nbsp;';
								var select = document.getElementById('subheanam');
								select.options.length=0;
							select.options[select.options.length] = new Option('',0);
								var select1 = document.getElementById('accnam');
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
</form>
</div>
</div>
</div>
</body>
</html>