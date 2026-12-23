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
function checkamount1(framo)
{
	/* if(isNaN(framo))
	{
		alert("Only Alphabates are Allowed");
		document.form.depamolimfro.value=0;
	} */
}
function checkamount2(toamo)
{
	var depamolimfro=Number(document.form.depamolimfro.value);
	if(isNaN(toamo))
	{
		alert("Only Alphabates are Allowed");
		document.form.depamolimto.value="";
	}
	else if(toamo && Number(toamo)<depamolimfro)
	{
		alert("To Amount Must be Greater Than From Amount");
		document.form.depamolimto.value="";
	}
}
function printagenumnam(typofdep)
{
	document.form.agenam.value=0;
	document.form.agenum.value=0;
	var bracod=document.form.bracod.value;
	if(xmlhttp && typofdep!=0 && bracod!=0)
			{ 
		
				 xmlhttp.open("GET","rdagenamnumfetch.php?typofpig="+typofdep
				 +"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						 var select1= document.getElementById("agenum");
						select1.options.length=0;
						select1.options[select1.options.length] = new Option("",0);
						
						 var select2=document.getElementById("agenam");
							select2.options.length=0;
						select2.options[select2.options.length] = new Option("",0);
							 data=xmlhttp.responseText.split("||");
							 
				        if(xmlhttp.responseText)
						{
							for(var i=0;i<=(data.length)-2;i=i+2)
							{
								select1.options[select1.options.length] = new Option(data[i],data[i]);
								select2.options[select2.options.length] = new Option(data[i+1],data[i+1]);
							}
						}
						else if(data=="")
						{
							alert("No Agent");
						} 
					}
				}
				xmlhttp.send(null);
		}
}
function printagenam()
{
	document.form.cusnameng.value="";
	document.form.accnum.value=0;
						document.form.agenam.value=0;
	var agenum=document.form.agenum.value;
	var typofpig=document.form.deptyp.value;
	var bracod=document.form.bracod.value;
	var select11 = document.getElementById("numnam");
							select11.options.length=0;
							//Displaying Account No in datalist
							var  select22=document.getElementById("accnum");
							select22.options.length=0;
						select22.options[select22.options.length] = new Option("",0);
			if(xmlhttp && typofpig!=0 && bracod!=0 && agenum!=0)
			{ 
				 xmlhttp.open("GET","rdrepagenamefetch.php?agenum="+agenum+
				 "&typofpig="+typofpig+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
				       if(xmlhttp.responseText)
					   {
						var data2=xmlhttp.responseText.split("||");
						document.form.agenam.value=data2[0];
						printaccnumnam();
					   }
					else 
					{
						//alert("No Such Agent Number exist");
						document.form.agenum.value=0;
						document.form.agenum.focus();
						document.form.agenam.value=0;
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printagenum()
{
		var agenameng=document.form.agenam.value;
	var typofpig=document.form.deptyp.value;
	var bracod=document.form.bracod.value;
	document.form.agenum.value=0;
	var select11 = document.getElementById("numnam");
							select11.options.length=0;
							//Displaying Account No in datalist
							var select22=document.getElementById("accnum");
							select22.options.length=0;
						select22.options[select22.options.length] = new Option("",0);
			if(xmlhttp && typofpig!=0 && bracod!=0 && agenameng!=0)
			{ 
				 xmlhttp.open("GET","rdrepagenofetch.php?agenameng="+agenameng
				 +"&typofpig="+typofpig+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						document.form.agenum.value=xmlhttp.responseText;
						printaccnumnam();
					   }
					else
					{
						//alert("No Such Agent exist");
						document.form.agenum.value=0;
						document.form.agenam.focus();
						document.form.agenam.value=0;
					}
					}
				}
				xmlhttp.send(null);
			}
}
var select1;
var select2;
var cuskan=new Array();
var cernum=new Array();
function printaccnumnam()
{
	document.form.accnum.value=0;
	document.form.numnam.value="";
	var agenum=document.form.agenum.value;
	var depnam=document.form.deptyp.value;
	var bracod=document.form.bracod.value;
			if(xmlhttp && bracod!=0 && agenum!=0 && depnam!=0 )
			{ 
				 xmlhttp.open("GET","rdcuslis.php?agenum="+agenum+
				 "&depnam="+depnam+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				var data=xmlhttp.responseText.split("||");
							//Displaying FD holders in select box
							  select1 = document.getElementById("numnam");
							select1.options.length=0;
							//Displaying Account No in datalist
							 select2=document.getElementById("accnum");
							select2.options.length=0;
						select2.options[select2.options.length] = new Option("",0);
							var j=0;
				       if(xmlhttp.responseText)
					   {	   
						for(var i=0;i<(data.length)-2;i=i+4)
							{
								//Select
								select1.options[select1.options.length] = 
								new Option(data[i]+"->"+data[i+2],data[i]+"->"+data[i+2]);
								//Datalist1
								select2.options[select2.options.length] = new Option(data[i+2],data[i+2]);
							cernum[j]=data[i+3];
							cuskan[j]=data[i+1];
								j++;
							}
					   }
					else if(data1=="")
					{
						//alert("No Account");
						document.form.agenum.value=0;
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printnumandnam(namnumlis)
{
	if(namnumlis)
	{
		document.form.cernum.value=0;
		var spl=namnumlis.split("->");
		document.form.accnum.value=spl[1];
		document.form.cusnameng.value=spl[0];
	}
}
function printcusnam(terlis)
{
	var datalist=Number(document.form.accnum.value);
//Displaying Certificate No in datalist
							select3=document.getElementById("cernum");
							select3.options.length=0;
						select3.options[select3.options.length] = new Option("",0);
							var t=0;
	for(i=0;i<select1.length;i++)
	{
		var select=select1.options[i].value;
		var spl=select.split("->");
		if(datalist==spl[1])
		{
			document.form.cusnameng.value=spl[0];
			document.form.cusnamkan.value=cuskan[i];
			//Datalist2
			select3.options[select3.options.length] = new Option(cernum[i],cernum[i]);
			t=1;
			break;
		}
	}
	if(t==0 && terlis)
	{
		//alert("No Such Account No Exist");
		document.form.accnum.value=0;
		document.form.cusnameng.value="";
		document.form.cusnamkan.value="";
		document.forn.accnum.focus();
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
function emptytable()
{
	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
}
////////////////////Fecthing Daybook////////////////
function daybook(staday,endday,stadat1,enddat1,sort,endyea,stayea,endmon,stamon,
stadat,enddat)
{
	var agenum=document.form.agenum.value;
	var deptyp=document.form.deptyp.value;
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp && agenum!=0 && deptyp!=0 && bracod!=0 && sort!=0 )
			{ 
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				var mywin=window.open("");
				  xmlhttp.open("GET","rddaybookfetch.php?agenum="+agenum+
				 "&deptyp="+deptyp+"&bracod="+bracod+"&staday="+staday+
				 "&endday="+endday+"&sort="+sort+"&endmon="+endmon+
				 "&stamon="+stamon+"&stayea="+stayea+"&endyea="+endyea+
				 "&stadat="+stadat1+"&enddat="+enddat1,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
						document.getElementById("loaimg").src="";
						//alert(xmlhttp.responseText);
						data=xmlhttp.responseText.split("||");
						var accnum=JSON.parse(data[0]);
						var oldbal=JSON.parse(data[1]);
						var rdtra=JSON.parse(data[2]);
						var cresum=JSON.parse(data[3]);
						var clodat=JSON.parse(data[4]);
						var cloamo=JSON.parse(data[5]);
						var curbal=JSON.parse(data[6]);
						var cusnam=JSON.parse(data[7]);
						
					    var agenam=document.form.agenam.value;
						
						var table=document.getElementById("table");
						table.style.visibility="visible";
						mywin.document.write(text); //Header File
						mywin.document.write('<hr>');
						mywin.document.write('<center><font size="4"><b>Reccuring Deposit DayBook Between Days</font></center><br>');
						mywin.document.write('<hr>');
						mywin.document.write('<b>Branch Code: '+bracod +'<br>');
						mywin.document.write('<b>Branch Name: '+branam +'<br>');
						mywin.document.write('<b>Reccuring Deposit Name: '+deptyp +'<br>');
						mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br>');
						mywin.document.write('Agent No: '+agenum+'&nbsp; &nbsp; &nbsp;'+
						'Agent Name: '+agenam+'<br><br>')
					//Table title
					var table=document.getElementById("table");
					var rowcount1=table.rows.length;
					var row=table.insertRow(rowcount1);
					var tit1=row.insertCell(0);
						tit1.innerHTML="<b>SL.No";
					var tit2=row.insertCell(1);
						tit2.innerHTML="<b>Account No";
						var tit2=row.insertCell(2);
						tit2.innerHTML="<b>Customer Name";
					var tit3=row.insertCell(3);
						tit3.innerHTML="<b>Opening Balance";
						var j=0;
						
				for(var i=staday;i<=endday;i++)
				{
					var tit4=row.insertCell(4+j);
					/* stadat.setUTCDate(i);
						tit4.innerHTML=stadat.toISOString().split('T')[0]; */
						tit4.innerHTML="<b>D"+i+"</b>";
						j++;
				}
					var tit5=row.insertCell(4+j);
						tit5.innerHTML="<b>Credit Sum";
					var tit6=row.insertCell(5+j);
						tit6.innerHTML="<b>Close Date";
					var tit7=row.insertCell(6+j);
						tit7.innerHTML="<b>Close Amount";
					var tit8=row.insertCell(7+j);
						tit8.innerHTML="<b>Current Balance";
					//insert table
					var table=document.getElementById("table");
						var rowcount=table.rows.length;
					var cnt1=1;
					
					var creamo=0;
					var curbal1=0;
					var oldbal1=0;
					var cloamo1=0;
			for(var i=0;i<rdtra.length;i++)
			{
				var row=table.insertRow(rowcount+(cnt1-1));
				var cell1=row.insertCell(0);
				cell1.innerHTML=cnt1;
				var cell2=row.insertCell(1);
				cell2.innerHTML=accnum[i]; //Account Number
				var cell3=row.insertCell(2);
				cell3.innerHTML=cusnam[i]; // Customer Name
				var cell4=row.insertCell(3);cell4.style.textAlign="right";
				cell4.innerHTML=Number(oldbal[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Old Balance
				oldbal1=oldbal1+Number(oldbal[i]);
				
				var j=0;
				var g=0;
				for(var t=staday;t<=endday;t++)
				{
					var tit4=row.insertCell(4+j);
					tit4.innerHTML=rdtra[i][j];
						j++;
						g++;
				}
				
				var cell5=row.insertCell(4+j);cell5.style.textAlign="right";
				cell5.innerHTML=Number(cresum[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Credit sum
					creamo=creamo+Number(cresum[i]);
				var cell6=row.insertCell(5+j);
					cell6.innerHTML=clodat[i];  //Colse Date
					var cell7=row.insertCell(6+j);cell7.style.textAlign="right";
					cell7.innerHTML=Number(cloamo[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //close amount
					cloamo1=cloamo1+Number(cloamo[i]);
				var cell8=row.insertCell(7+j);cell8.style.textAlign="right";
				cell8.innerHTML=Number(curbal[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Current balance
				curbal1=curbal1+Number(curbal[i]);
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
	tit1.innerHTML="<b>"+oldbal1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	for(var y=0;y<g;y++)
	{
		var tit1=row.insertCell(2+y);
	}
	var tit1=row.insertCell(y+2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+creamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(y+3);
	var tit1=row.insertCell(y+4);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+cloamo1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(y+5);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+curbal1.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
			
			mywin.document.write('<center>'+table.outerHTML+'</center>');
				var table=document.getElementById("table");
				table.style.visibility="hidden";

				/* mywin.print();
				mywin.close();  */
				
//excel
var html=text+"<br><center><font size='4'><b>Reccuring Deposit DayBook Between Days</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Reccuring Deposit Name: "+deptyp +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

		//Clearing the Table Values
		emptytable();				
				}
				}
				xmlhttp.send(null);
			} 
}
function gendayboo()
{
	var stadat=new Date(document.form.stadat.value);
	var stadat1=document.form.stadat.value;
	var stayea=stadat.getUTCFullYear();
	var stamon=stadat.getUTCMonth();
	var staday=stadat.getUTCDate();
	var enddat=new Date(document.form.enddat.value);
	var enddat1=document.form.enddat.value;
	var endyea=enddat.getUTCFullYear();
	var endmon=enddat.getUTCMonth();
	var endday=enddat.getUTCDate();
	//alert(staday)
	//alert(endday)
	var sort=document.form.sort.value;
	if((stayea==endyea) && (stamon==endmon) && (staday<endday))
	{
		daybook(staday,endday,stadat1,enddat1,sort,endyea,stayea,endmon,stamon,stadat,
		enddat);
	}
	else
		alert("Set a Same Year And Same Month and Start Day Must be greater than to day");
}
function colboo()
{
	//Clearing the Table Values
		emptytable();
	
	var stadat=new Date(document.form.stadat.value);
	var stadat1=document.form.stadat.value;
	var stayea=stadat.getUTCFullYear();
	var stamon=stadat.getUTCMonth();
	var staday=stadat.getUTCDate();
	var enddat=new Date(document.form.enddat.value);
	var enddat1=document.form.enddat.value;
	var endyea=enddat.getUTCFullYear();
	var endmon=enddat.getUTCMonth();
	var endday=enddat.getUTCDate();
	var sort=document.form.sort.value;
	if((stayea==endyea) && (stamon==endmon) && (staday==endday))
	{
		daybook(staday,endday,stadat1,enddat1,sort,endyea,stayea,endmon,stamon,stadat,
		enddat);
	}
	else
		alert("Set a Same Year And Same Month and Same Day");
}
function gen2dayboo()
{
	//Clearing the Table Values
		emptytable();
	
	var stadat=new Date(document.form.stadat.value);
	var stadat1=document.form.stadat.value;
	var stayea=stadat.getUTCFullYear();
	var stamon=stadat.getUTCMonth();
	var staday=stadat.getUTCDate();
	var enddat=new Date(document.form.enddat.value);
	var enddat1=document.form.enddat.value;
	var endyea=enddat.getUTCFullYear();
	var endmon=enddat.getUTCMonth();
	var endday=enddat.getUTCDate();
	var sort=document.form.sort.value;
	if((stayea==endyea) && (stamon==endmon) && (endday==(staday+1)))
	{
		daybook(staday,endday,stadat1,enddat1,sort,endyea,stayea,endmon,stamon,stadat,
		enddat);
	}
	else
		alert("Set a Same Year And Same Month and one Day Difference");
}
//////////////////Generating Balance Sheet////////////////////////////
// Global Declaration
var tralis;
var credit=0;
var rdkan1; 
function genbal()
{
	var agenum=document.form.agenum.value;
	//var stadat="1986-01-01";
	var stadat=document.form.stadat.value;
	var bracod=document.form.bracod.value;
	var deptyp=document.form.deptyp.value;
	var depamolimfro=Number(document.form.depamolimfro.value);
	var depamolimto=Number(document.form.depamolimto.value);
			if(xmlhttp && bracod!=0 && deptyp!=0 && depamolimto && agenum!=0)
			{
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				 xmlhttp.open("GET","rdbalrepfetch.php?stadat="+stadat+
				 "&bracod="+bracod+"&deptyp="+deptyp+
				 "&depamolimfro="+depamolimfro+"&depamolimto="+depamolimto+
				 "&agenum="+agenum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						document.getElementById("loaimg").src="";
						
						var data=xmlhttp.responseText.split("||");
					//	alert(xmlhttp.responseText);
					    if(data[0]=="no transaction")
							alert("No Transaction");
						else if(data[0]=="No Records")
							alert("No Records");
						else 
						{
							  alert("generated successfully");
							 // alert(xmlhttp.responseText);
							 tralis=JSON.parse(data[0]);  //Tran Bal List wrt acc num
							rdkan1=data[1];  //RD Kannada Name
						}
					}	
				}
					xmlhttp.send(null);
			}
}
function balengtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Account Number";
	var tit4=row.insertCell(2);
	tit4.innerHTML="<b>Customer Name";
	var tit4=row.insertCell(3);
	tit4.innerHTML="<b>Customer ID";
	var tit5=row.insertCell(4);
	tit5.innerHTML="<b>Balance";
	var tit5=row.insertCell(5);
	tit5.innerHTML="<b>Nominee Name";
	var tit5=row.insertCell(6);
	tit5.innerHTML="<b>Relation with Nominee";
	var tit5=row.insertCell(7);
	tit5.innerHTML="<b>Place";
	var tit5=row.insertCell(8);
	tit5.innerHTML="<b>Occupation";
	var tit5=row.insertCell(9);
	tit5.innerHTML="<b>Caste";
	var tit5=row.insertCell(10);
	tit5.innerHTML="<b>Priority";
	var tit5=row.insertCell(11);
	tit5.innerHTML="<b>Gender";
	var tit5=row.insertCell(12);
	tit5.innerHTML="<b>Mobile No";
	var tit5=row.insertCell(13);
	tit5.innerHTML="<b>Aadhar Card No";
	var tit5=row.insertCell(14);
	tit5.innerHTML="<b>Address";
	var tit5=row.insertCell(15);
	tit5.innerHTML="<b>DCC Bank Acc.No";
	var tit5=row.insertCell(16);
	tit5.innerHTML="<b>Qualification";
	var tit5=row.insertCell(17);
	tit5.innerHTML="<b>Pan Card.No";
	var tit5=row.insertCell(18);
	tit5.innerHTML="<b>Voter Card.No";
	var tit5=row.insertCell(19);
	tit5.innerHTML="<b>Ration Card.No";
	var tit5=row.insertCell(20);
	tit5.innerHTML="<b>Income Cer.No";
	var tit5=row.insertCell(21);
	tit5.innerHTML="<b>Income Cer.Date";
	var tit5=row.insertCell(22);
	tit5.innerHTML="<b>Nominee Name";
	var tit5=row.insertCell(23);
	tit5.innerHTML="<b>Relation with Customer";
}
function balwitnam()
{
	var agenum=document.form.agenum.value;
	var bracod=document.form.bracod.value;
	var deptyp=document.form.deptyp.value;
	var depamolimto=Number(document.form.depamolimto.value);
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0 && deptyp!=0 && depamolimto && agenum!=0)
	{
	//Clearing the Table Values
		emptytable();
							 
	balengtitle();
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	//alert(rowcount);
 	var cnt1=1;
	var balamo=0;
for(var i=0;i<tralis.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tralis[i][0]; //Account Number
	var cell4=row.insertCell(2);
	cell4.innerHTML=tralis[i][4]; //Eng customer Name
	var cell4=row.insertCell(3);
	cell4.innerHTML=tralis[i][7]; //customer ID
	var cell5=row.insertCell(4);
	cell5.style.textAlign='right';
	cell5.innerHTML=Number(tralis[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Balance
	balamo=balamo+Number(tralis[i][3]);
	var cell11=row.insertCell(5);
	cell11.innerHTML=tralis[i][8]; //nominee
	var cell11=row.insertCell(6);
	cell11.innerHTML=tralis[i][9]; //rel with nominee
	var cell12=row.insertCell(7);
	cell12.innerHTML=tralis[i][10]; //place
	var cell12=row.insertCell(8);
	cell12.innerHTML=tralis[i][11]; //occ
	var cell12=row.insertCell(9);
	cell12.innerHTML=tralis[i][12]; //cas
	var cell12=row.insertCell(10);
	cell12.innerHTML=tralis[i][13]; //pri
	var cell12=row.insertCell(11);
	if(tralis[i][14]==1)
		cell12.innerHTML="Male"; //gen
	else
		cell12.innerHTML="Female"; //gen
	var cell12=row.insertCell(12);
	cell12.innerHTML=tralis[i][15]; //mob.no
	var cell12=row.insertCell(13);
	cell12.innerHTML=tralis[i][16]; //ad car.no
	var cell12=row.insertCell(14);
	cell12.innerHTML=tralis[i][17]+","+tralis[i][18]+","+tralis[i][19]; //Address
	var cell12=row.insertCell(15);
	cell12.innerHTML=tralis[i][27]; //dcc acc.no
	var cell12=row.insertCell(16);
	cell12.innerHTML=tralis[i][28]; //Qualification
	var cell12=row.insertCell(17);
	cell12.innerHTML=tralis[i][29]; //pancar.no
	var cell12=row.insertCell(18);
	cell12.innerHTML=tralis[i][30]; //vot.car.no
	var cell12=row.insertCell(19);
	cell12.innerHTML=tralis[i][31]; //rat car.no
	var cell12=row.insertCell(20);
	cell12.innerHTML=tralis[i][32]; //inc cer no
	var cell12=row.insertCell(21);
	cell12.innerHTML=tralis[i][33]; //inc cer dat
	var cell12=row.insertCell(22);
	cell12.innerHTML=tralis[i][35]; //Nominee name
	var cell12=row.insertCell(23);
	cell12.innerHTML=tralis[i][36]; //Relation with customer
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
	tit1.innerHTML="<b>"+balamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	

var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Reccuring Deposit Balancing Details </font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Reccuring Deposit Name: '+deptyp +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close();  */
//excel
var html=text+"<br><center><font size='4'><b>Reccuring Deposit Balancing Details</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Reccuring Deposit Name: "+deptyp +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));
//Clearing the Table Values
		emptytable();
	}
}
function balkantitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>ಕ್ರಮ ಸಂಖ್ಯೆ";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>ಖಾತೆ ಸಂಖ್ಯೆ";
	var tit4=row.insertCell(2);
	tit4.innerHTML="<b>ಸದಸ್ಯರ ಹೆಸರು";
	var tit4=row.insertCell(3);
	tit4.innerHTML="<b>ಸದಸ್ಯ ಸಂಖ್ಯೆ";
	var tit5=row.insertCell(4);
	tit5.innerHTML="<b>ಬಾಕಿ";
	var tit5=row.insertCell(5);
	tit5.innerHTML="<b>ನೊಮಿನಿ ಹೆಸರು";
	var tit5=row.insertCell(6);
	tit5.innerHTML="<b>ನೊಮಿನಿ ಸಂಬಂಧ";
	var tit5=row.insertCell(7);
	tit5.innerHTML="<b>ಊರು";
	var tit5=row.insertCell(8);
	tit5.innerHTML="<b>ಊದ್ಯೋಗ";
	var tit5=row.insertCell(9);
	tit5.innerHTML="<b>ಜಾತಿ";
	var tit5=row.insertCell(10);
	tit5.innerHTML="<b>ಪಂಗಡ";
	var tit5=row.insertCell(11);
	tit5.innerHTML="<b>ಲಿಂಗ";
	var tit5=row.insertCell(12);
	tit5.innerHTML="<b>ಮೊಬೈಲ್ ನಂ";
	var tit5=row.insertCell(13);
	tit5.innerHTML="<b>ಆಧಾರ ಕಾರ್ಡ್ ನಂ";
	var tit5=row.insertCell(14);
	tit5.innerHTML="<b>ವಿಳಾಸ";
	var tit5=row.insertCell(15);
	tit5.innerHTML="<b>ಡಿ ಸಿ ಸಿ ಬ್ಯಾಂಕ್ ಖಾತೆ ನಂ";
	var tit5=row.insertCell(16);
	tit5.innerHTML="<b>ವಿದ್ಯಾರ್ಹತ್ತೆ";
	var tit5=row.insertCell(17);
	tit5.innerHTML="<b>ಪಾನ್ ಕಾರ್ಡ್ ನಂ";
	var tit5=row.insertCell(18);
	tit5.innerHTML="<b>ವೋಟರ್ ಕಾರ್ಡ್ ನಂ";
	var tit5=row.insertCell(19);
	tit5.innerHTML="<b>ರೇಶನ್ ಕಾರ್ಡ್ ನಂ";
	var tit5=row.insertCell(20);
	tit5.innerHTML="<b>ಆದಾಯ ಕಾರ್ಡ್ ನಂ";
	var tit5=row.insertCell(21);
	tit5.innerHTML="<b>ಆದಾಯ ಕಾರ್ಡ್ ದಿನಾಂಕ";
	var tit5=row.insertCell(22);
	tit5.innerHTML="<b>ನೊಮಿನಿ ಹೆಸರು";
	var tit5=row.insertCell(23);
	tit5.innerHTML="<b>ಕಸ್ಟಮರ್ ರಿಲೇಶನ್ ";
}
function balwitkannam()
{
	var agenum=document.form.agenum.value;
	var bracod=document.form.bracod.value;
	var deptyp=document.form.deptyp.value;
	var depamolimto=Number(document.form.depamolimto.value);
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0 && deptyp!=0 && depamolimto && agenum!=0)
	{
	//Clearing the Table Values
		emptytable();
							 
							balkantitle();
							var table=document.getElementById("table");
	var rowcount=table.rows.length;
	//alert(rowcount);
 	var cnt1=1;
	var balamo=0;
for(var i=0;i<tralis.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tralis[i][0]; //Account Number
	var cell4=row.insertCell(2);
	cell4.innerHTML=tralis[i][5]; //Eng customer Name
	var cell4=row.insertCell(3);
	cell4.innerHTML=tralis[i][7]; //customer ID
	var cell5=row.insertCell(4);
	cell5.style.textAlign='right';
	cell5.innerHTML=Number(tralis[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Balance
	balamo=balamo+Number(tralis[i][3]);
	var cell11=row.insertCell(5);
	cell11.innerHTML=tralis[i][8]; //nominee
	var cell11=row.insertCell(6);
	cell11.innerHTML=tralis[i][9]; //rel with nominee
	var cell12=row.insertCell(7);
	cell12.innerHTML=tralis[i][23]; //place
	var cell12=row.insertCell(8);
	cell12.innerHTML=tralis[i][26]; //occ
	var cell12=row.insertCell(9);
	cell12.innerHTML=tralis[i][24]; //cas
	var cell12=row.insertCell(10);
	cell12.innerHTML=tralis[i][25]; //pri
	var cell12=row.insertCell(11);
	if(tralis[i][14]==1)
		cell12.innerHTML="ಗಂಡು"; //gen
	else
		cell12.innerHTML="ಹೆಣ್ಣು"; //gen
	var cell12=row.insertCell(12);
	cell12.innerHTML=tralis[i][15]; //mob.no
	var cell12=row.insertCell(13);
	cell12.innerHTML=tralis[i][16]; //ad car.no
	var cell12=row.insertCell(14);
	cell12.innerHTML=tralis[i][20]+","+tralis[i][21]+","+tralis[i][22]; //Address
	var cell12=row.insertCell(15);
	cell12.innerHTML=tralis[i][27]; //dcc acc.no
	var cell12=row.insertCell(16);
	cell12.innerHTML=tralis[i][34]; //Qualification
	var cell12=row.insertCell(17);
	cell12.innerHTML=tralis[i][29]; //pancar.no
	var cell12=row.insertCell(18);
	cell12.innerHTML=tralis[i][30]; //vot.car.no
	var cell12=row.insertCell(19);
	cell12.innerHTML=tralis[i][31]; //rat car.no
	var cell12=row.insertCell(20);
	cell12.innerHTML=tralis[i][32]; //inc cer no
	var cell12=row.insertCell(21);
	cell12.innerHTML=tralis[i][33]; //inc cer dat
	var cell12=row.insertCell(22);
	cell12.innerHTML=tralis[i][35]; //inc cer no
	var cell12=row.insertCell(23);
	cell12.innerHTML=tralis[i][36]; //inc cer dat
	cnt1++;	
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',4);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>ಒಟ್ಟು ಬಾಕಿ </b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+balamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	

var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text1); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>ಆರ.ಡಿ ಬಾಕಿ ಮಾಹಿತಿ</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<div style="margin-left:8%"><b>ಬ್ರಾಂಚ್ ಕೋಡ್: '+bracod +'<br>');
mywin.document.write('<b>ಬ್ರಾಂಚ್ ಹೆಸರು: '+branamkan +'<br>');
mywin.document.write('<b>ಆರ.ಡಿ ಹೆಸರು: '+rdkan1 +'<br>');
mywin.document.write('<b>ಇಲ್ಲಿಯವರಗೆ: '+dat1+'</b><br><br>');
mywin.document.write(table.outerHTML);

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close();  */
//excel
var html=text+"<br><center><font size='4'><b>ಆರ.ಡಿ ಬಾಕಿ ಮಾಹಿತಿ</font></center><br>"+
"<b>ಬ್ರಾಂಚ್ ಕೋಡ್: "+bracod +"<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: "+branamkan +"<br><b>ಆರ.ಡಿ ಹೆಸರು: "+rdkan1 +"<br><b>ಇಲ್ಲಿಯವರಗೆ: "+dat1+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));
//Clearing the Table Values
		emptytable();
	}
}
function balwitoutnamtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Account Number";
	var tit3=row.insertCell(2);
	tit3.innerHTML="<b>Customer ID";
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>Balance";
}
function balwitoutnam()
{
	var agenum=document.form.agenum.value;
	var bracod=document.form.bracod.value;
	var deptyp=document.form.deptyp.value;
	var depamolimto=Number(document.form.depamolimto.value);
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0 && deptyp!=0 && depamolimto && agenum!=0)
	{
	//Clearing the Table Values
		emptytable();
							 
	balwitoutnamtitle();
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	//alert(rowcount);
 	var cnt1=1;
	var balamo=0;
for(var i=0;i<tralis.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tralis[i][0]; //Account Number
	var cell3=row.insertCell(2);
	cell3.innerHTML=tralis[i][7]; //Customer ID
	var cell5=row.insertCell(3);
	cell5.style.textAlign='right';
	cell5.innerHTML=Number(tralis[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Balance
	balamo=balamo+Number(tralis[i][3]);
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
	tit1.innerHTML="<b>"+balamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Reccuring Deposit Balancing Details Without Name</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Reccuring Deposit Name: '+deptyp +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */ 

//excel
var html=text+"<br><center><font size='4'><b>Reccuring Deposit Balancing Details Without Name</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Reccuring Deposit Name: "+deptyp +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));
//Clearing the Table Values
		emptytable();
	}
}
function balwitcrdrtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Account Number";
	var tit4=row.insertCell(2);
	tit4.innerHTML="<b>Customer Name";
	var tit4=row.insertCell(3);
	tit4.innerHTML="<b>Customer ID";
	var tit5=row.insertCell(4);
	tit5.innerHTML="<b>Old Balance";
	var tit6=row.insertCell(5);
	tit6.innerHTML="<b>Credit";
	var tit6=row.insertCell(6);
	tit6.innerHTML="<b>Debit";
	var tit8=row.insertCell(7);
	tit8.innerHTML="<b>Balance";
}
function balwitcrdr()
{
	var agenum=document.form.agenum.value;
	var bracod=document.form.bracod.value;
	var deptyp=document.form.deptyp.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	var depamolimto=Number(document.form.depamolimto.value);
	if(xmlhttp && bracod!=0 && deptyp!=0 && depamolimto && agenum!=0)
	{
	//Clearing the Table Values
		emptytable();
							 
							balwitcrdrtitle();
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var depamolimfro=Number(document.form.depamolimfro.value);
	var depamolimto=Number(document.form.depamolimto.value);
			if(xmlhttp && bracod!=0 && deptyp!=0 && depamolimto && agenum!=0)
			{ 
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				 xmlhttp.open("GET","rdbalrepcrdrfetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod+"&deptyp="+deptyp+
				 "&depamolimfro="+depamolimfro+"&depamolimto="+depamolimto+
				 "&agenum="+agenum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						document.getElementById("loaimg").src="";
						
						var data=xmlhttp.responseText.split("||");
					    if(data[0]=="no transaction")
							alert("No Transaction");
						else if(data[0]=="No Records")
							alert("No Records");
						else 
						{
							 // alert("generated successfully");
							  //alert(xmlhttp.responseText);
							 var tralis1=JSON.parse(data[0]);  //Tran Bal List wrt acc num
							var rdkan11=data[1];  //RD Kannada Name
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	//alert(rowcount);
 	var cnt1=1;
	var oldbal=0;
	var crebal=0;
	var debbal=0;
	var curbal=0;
for(var i=0;i<tralis1.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=tralis1[i][0]; //Account Number
	var cell4=row.insertCell(2);
	cell4.innerHTML=tralis1[i][4]; //Eng customer Name
	var cell4=row.insertCell(3);
	cell4.innerHTML=tralis1[i][7]; //customer ID
	var cell5=row.insertCell(4);cell5.style.textAlign='right';
	cell5.innerHTML=Number(tralis1[i][1]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Old Balance
	oldbal=oldbal+Number(tralis1[i][1]);
	var cell6=row.insertCell(5);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tralis1[i][2]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Credit Balance
	crebal=crebal+Number(tralis1[i][2]);
	var cell6=row.insertCell(6);cell6.style.textAlign='right';
	cell6.innerHTML=Number(tralis1[i][6]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Debit Balance
	debbal=debbal+Number(tralis1[i][6]);
	var cell8=row.insertCell(7);cell8.style.textAlign='right';
	cell8.innerHTML=Number(tralis1[i][3]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Current Balance
	curbal=curbal+Number(tralis1[i][3]);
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
	tit1.innerHTML="<b>"+oldbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+crebal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(3);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+debbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(4);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+curbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Reccuring Deposit Balancing Details With CR/DR</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Reccuring Deposit Name: '+deptyp +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */ 

//excel
var html=text+"<br><center><font size='4'><b>Reccuring Deposit Balancing Details With CR/DR</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Reccuring Deposit Name: "+deptyp +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));
//Clearing the Table Values
		emptytable();
}
					}	
				}
					xmlhttp.send(null);
			}
	}
}
//////////////////////////////Generating Maturity List//////////////////////////////
// Global Declaration
var matlis;
var rdkan3;
var  cusnameng3;
var cusnamkan3;
var ad1;
var ad2;
var ad3;
var kad1;
var kad2;
 var kad3;
function genmat()
{
	var agenum=document.form.agenum.value;
	var bracod=document.form.bracod.value;
	var deptyp=document.form.deptyp.value;
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
			if(xmlhttp && bracod!=0 && deptyp!=0 && agenum!=0)
			{ 
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				 xmlhttp.open("GET","rdmatlisfetch.php?bracod="+bracod+
				 "&deptyp="+deptyp+"&agenum="+agenum+"&stadat="+stadat+"&enddat="+enddat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						document.getElementById("loaimg").src="";
						
						var data=xmlhttp.responseText.split("||");
					    if(data[0]=="no transaction")
							alert("No Transaction");
						else if(data[0]=="no records")
							alert("No Records");
						else 
						{
							  alert("generated successfully");
							  //alert(xmlhttp.responseText);
							 matlis=JSON.parse(data[0]);  //Maturity list
							cusnameng3=JSON.parse(data[1]);
							cusnamkan3=JSON.parse(data[2]);
							  ad1=JSON.parse(data[3]);
							  ad2=JSON.parse(data[4]);
							ad3=JSON.parse(data[5]);
							  kad1=JSON.parse(data[6]);
							  kad2=JSON.parse(data[7]);
							 kad3=JSON.parse(data[8]);
							  rdkan3=data[9];
						}
					}	
				}
					xmlhttp.send(null);
			}
}
function matlistitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit2=row.insertCell(1);
	tit2.innerHTML="<b>Deposit Date";
	var tit2=row.insertCell(2);
	tit2.innerHTML="<b>Ins Amt";
	var tit3=row.insertCell(3);
	tit3.innerHTML="<b>Maturity Date";
	var tit4=row.insertCell(4);
	tit4.innerHTML="<b>Maturity Amount";
	var tit5=row.insertCell(5);
	tit5.innerHTML="<b>Acc No"
	var tit7=row.insertCell(6);
	tit7.innerHTML="<b>Customer Name";
}
function matliseng()
{
	var agenum=document.form.agenum.value;
	var bracod=document.form.bracod.value;
	var deptyp=document.form.deptyp.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(bracod!=0 && deptyp!=0 && agenum!=0)
	{
		//Clearing the Table Values
		emptytable();
	
	matlistitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var matamo=0;
	var insamo=0;
for(var i=0;i<matlis.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell2=row.insertCell(1);
	cell2.innerHTML=matlis[i][1]; //dep date
	var cell2=row.insertCell(2);cell2.style.textAlign='right';
	cell2.innerHTML=Number(matlis[i][26]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Ins Amt
	insamo=insamo+Number(matlis[i][26]);
	var cell3=row.insertCell(3);
	cell3.innerHTML=matlis[i][13]; // Mat Date
	var cell4=row.insertCell(4);cell4.style.textAlign='right';
	cell4.innerHTML=Number(matlis[i][27]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); // mat amt
	matamo=matamo+Number(matlis[i][27]); 
	var cell7=row.insertCell(5);
	cell7.innerHTML=matlis[i][4]; //Account num 
	var cell5=row.insertCell(6);
	cell5.innerHTML=cusnameng3[i]; //cus nam eng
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
	tit1.innerHTML="<b>"+insamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);
	var tit1=row.insertCell(3);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+matamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);

var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Maturity List Details In English</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Reccuring Deposit Name: '+deptyp +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";
//Clearing the Table Values
		emptytable();
/* mywin.print();
mywin.close(); */
	}
}
function matliskan()
{
	var agenum=document.form.agenum.value;
	var bracod=document.form.bracod.value;
	var deptyp=document.form.deptyp.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(bracod!=0 && deptyp!=0 && agenum!=0)
	{
		//Clearing the Table Values
		emptytable();
	
	matlistitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var matamo=0;
	var insamo=0;
for(var i=0;i<matlis.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell2=row.insertCell(1);
	cell2.innerHTML=matlis[i][1]; //dep date
	var cell2=row.insertCell(2);cell2.style.textAlign='right';
	cell2.innerHTML=Number(matlis[i][26]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Ins Amt
	insamo=insamo+Number(matlis[i][26]);
	var cell3=row.insertCell(3);
	cell3.innerHTML=matlis[i][13]; // Mat Date
	var cell4=row.insertCell(4);cell4.style.textAlign='right';
	cell4.innerHTML=Number(matlis[i][27]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); // mat amt
	matamo=matamo+Number(matlis[i][27]); 
	var cell7=row.insertCell(5);
	cell7.innerHTML=matlis[i][4]; //Account num 
	var cell5=row.insertCell(6);
	cell5.innerHTML=cusnamkan3[i]; //cus nam eng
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
	tit1.innerHTML="<b>"+insamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);
	var tit1=row.insertCell(3);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+matamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);
	
var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Maturity List Details In Kannada</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Reccuring Deposit Name: '+deptyp +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";
//Clearing the Table Values
		emptytable();
/* mywin.print();
mywin.close(); */
	}
}
function matnoteng()
{
	var agenum=document.form.agenum.value;
	var bracod=document.form.bracod.value;
	var deptyp=document.form.deptyp.value;
	if(bracod!=0 && deptyp!=0 && agenum!=0)
	{
	var mywin=window.open("");
	for(i=0;i<matlis.length;i++)
	{
		////////////DATE////////////////////////////////
		var stadat1=new Date(matlis[i][13]);
		var staday1=stadat1.getUTCDate();
		var stamon1=stadat1.getUTCMonth();
		var stayea1=stadat1.getUTCFullYear();
		var matdat=staday1+"-"+(stamon1+1)+"-"+stayea1;
		
		mywin.document.write('<br><br><br>');
		mywin.document.write(text); //Header File
		mywin.document.write('<hr>');
		mywin.document.write('<center><<font size="4"><b>Notice</font></center>');
		mywin.document.write('<hr>');
		mywin.document.write('<h4>To,<br>'+ad1[i]+'<br>'+ad2[i]+'<br>'+ad3[i]+'<br><br>');
		mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Subject: Receive Matured RD.<br><br>');
		mywin.document.write('Dear Mr/Ms.'+cusnameng3[i],'<br><br>');
		mywin.document.write('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;');
		mywin.document.write('This Letter is to inform you that your RD with amount '+Number(matlis[i][26]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")
		+' has been <br><br>Matured on '+ matdat+' and your maturity amount is '+Number(matlis[i][27]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+
		'. Please collect your amount.<br><br><br>');
		mywin.document.write('<h3 align="right">Authorised Signature</h3><br>'); 
		mywin.document.write('<h3 >Date: '+new Date().toISOString().split('T')[0]);
		mywin.document.write('<br>Place:'+ place+'</h3>');
		mywin.document.write('<br><br><br><br><br><br><br><br>'+
		'<br><br><br><br><br><br><br><br>'+
		'<br><br><br>');
	}
	/* mywin.print();
	mywin.close(); */
	}
}
function matlisengexc()
{
	var agenum=document.form.agenum.value;
	var bracod=document.form.bracod.value;
	var deptyp=document.form.deptyp.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(bracod!=0 && deptyp!=0 && agenum!=0)
	{
		//Clearing the Table Values
		var table1=document.getElementById("table");
		var rowcount1=table1.rows.length;
		var j=0;
		for (var i=0;i<=rowcount1-1;i++)
		{
			table1.deleteRow(j);
		}
	
	matlistitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var matamo=0;
	var insamo=0;
for(var i=0;i<matlis.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell2=row.insertCell(1);
	cell2.innerHTML=matlis[i][1]; //dep date
	var cell2=row.insertCell(2);cell2.style.textAlign='right';
	cell2.innerHTML=Number(matlis[i][26]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Ins Amt
	insamo=insamo+Number(matlis[i][26]);
	var cell3=row.insertCell(3);
	cell3.innerHTML=matlis[i][13]; // Mat Date
	var cell4=row.insertCell(4);cell4.style.textAlign='right';
	cell4.innerHTML=Number(matlis[i][27]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); // mat amt
	matamo=matamo+Number(matlis[i][27]); 
	var cell7=row.insertCell(5);
	cell7.innerHTML=matlis[i][4]; //Account num 
	var cell5=row.insertCell(6);
	cell5.innerHTML=cusnameng3[i]; //cus nam eng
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
	tit1.innerHTML="<b>"+insamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);
	var tit1=row.insertCell(3);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+matamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);

var table=document.getElementById("table");
table.style.visibility="visible";
var html=text+"<br><center><font size='4'><b>Reccuring Deposit Maturity List Details </font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Reccuring Deposit Name: "+deptyp +"<br><b>From: "+dat1+" To: "+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));
var table=document.getElementById("table");
table.style.visibility="hidden";
	}
}
function matliskanexc()
{
	var agenum=document.form.agenum.value;
	var bracod=document.form.bracod.value;
	var deptyp=document.form.deptyp.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(bracod!=0 && deptyp!=0 && agenum!=0)
	{
		//Clearing the Table Values
		emptytable();
	
	matlistitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var matamo=0;
	var insamo=0;
for(var i=0;i<matlis.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell2=row.insertCell(1);
	cell2.innerHTML=matlis[i][1]; //dep date
	var cell2=row.insertCell(2);cell2.style.textAlign='right';
	cell2.innerHTML=Number(matlis[i][26]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Ins Amt
	insamo=insamo+Number(matlis[i][26]);
	var cell3=row.insertCell(3);
	cell3.innerHTML=matlis[i][13]; // Mat Date
	var cell4=row.insertCell(4);cell4.style.textAlign='right';
	cell4.innerHTML=Number(matlis[i][27]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); // mat amt
	matamo=matamo+Number(matlis[i][27]); 
	var cell7=row.insertCell(5);
	cell7.innerHTML=matlis[i][4]; //Account num 
	var cell5=row.insertCell(6);
	cell5.innerHTML=cusnamkan3[i]; //cus nam eng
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
	tit1.innerHTML="<b>"+insamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);
	var tit1=row.insertCell(3);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+matamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(4);
	var tit1=row.insertCell(5);
	
var table=document.getElementById("table");
table.style.visibility="visible";
//excel
var html=text1+"<br><center><font size='4'><b>ಆರ.ಡಿ  ಡಿಪೋಜಿಟ್  ಮ್ಯಾಚುರಿಟಿ ಮಾಹಿತಿ</font></center><br>"+
"<b>ಬ್ರಾಂಚ್ ಕೋಡ್: "+bracod +"<br><b>ಬ್ರಾಂಚ್ ಹೆಸರು: "+branamkan +"<br><b>ಆರ.ಡಿ ಹೆಸರು: "+rdkan3 +"<br><b>ಇಲ್ಲಿಂದ್: "+dat1+"  ಇಲ್ಲಿಯವರಗೆ:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));
var table=document.getElementById("table");
table.style.visibility="hidden";
//Clearing the Table Values
		emptytable();
	}
}
//////////////////////////Displaying Account Closed List/////////////////////////
function closlistitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Account Number";
	var tit4=row.insertCell(2);
	tit4.innerHTML="<b>Created Date";
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>Agent No";
	var tit6=row.insertCell(4);
	tit6.innerHTML="<b>Customer ID";
	var tit7=row.insertCell(5);
	tit7.innerHTML="<b>Nominee";
	var tit8=row.insertCell(6);
	tit8.innerHTML="<b>Rel With Cus";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>Closed Date";
	var tit8=row.insertCell(8);
	tit8.innerHTML="<b>Closed Amt";
}
function cloacclis()
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var deptyp=document.form.deptyp.value;
	var agenum=document.form.agenum.value;

	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0 && deptyp!=0 && agenum!=0 )
			{ 
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				var mywin=window.open("");
				 xmlhttp.open("GET","rdaccclolisfetch.php?stadat="+stadat+
				 "&enddat="+enddat+"&bracod="+bracod+"&deptyp="+deptyp+
				 "&agenum="+agenum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						document.getElementById("loaimg").src="";
						
						var data=xmlhttp.responseText.split("||");
					    if(data[0]==0)
						{
							mywin.close();
							alert("No Records");
						}
						else 
						{
							 //alert(data[0]);
							 var clolis=JSON.parse(data[0]);
							 
							 //Clearing the Table Values
								emptytable();
							 
							closlistitle();
							var table=document.getElementById("table");
	var rowcount=table.rows.length;
	//alert(rowcount);
 	var cnt1=1;
	var cloamo=0;
for(var i=0;i<clolis.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=clolis[i][4]; //Account Number
	var cell4=row.insertCell(2);
	cell4.innerHTML=clolis[i][1]; // Date
	var cell5=row.insertCell(3);
	cell5.innerHTML=agenum; 	//Agent Number
	var cell6=row.insertCell(4);
	cell6.innerHTML=clolis[i][3];  //Customer Id
	var cell7=row.insertCell(5);
	cell7.innerHTML=clolis[i][9]; //Nominee
	var cell8=row.insertCell(6);
	cell8.innerHTML=clolis[i][10]; //Rel with cus
	var cell9=row.insertCell(7);
	cell9.innerHTML=clolis[i][6]; //Closed Date
	var cell8=row.insertCell(8);cell8.style.textAlign='right';
	cell8.innerHTML=Number(clolis[i][7]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Closed Amt
	cloamo=cloamo+Number(clolis[i][7]);
	cnt1++;	
}
//Adding Total
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.setAttribute('colspan',8);
	tit1.style.textAlign='right';
	tit1.innerHTML='<b>Total</b>';
	var tit1=row.insertCell(1);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+cloamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");

//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Reccuring Deposit Closed Account List</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Reccuring Deposit Name: '+deptyp +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close();  */

//excel
var html=text+"<br><center><font size='4'><b>Reccuring Deposit Closed Account List</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Reccuring Deposit Name: "+deptyp +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

 //Clearing the Table Values
		emptytable();
						}
					}	
				}
					xmlhttp.send(null);
			}
}
function agepostitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Agent No";
	var tit4=row.insertCell(2);
	tit4.innerHTML="<b>Agent Name";
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>Credit";
	var tit6=row.insertCell(4);
	tit6.innerHTML="<b>Debit";
	var tit7=row.insertCell(5);
	tit7.innerHTML="<b>Tranasaction Date";
	var tit7=row.insertCell(6);
	tit7.innerHTML="<b>Close Date";
	var tit8=row.insertCell(7);
	tit8.innerHTML="<b>Narration";
	var tit8=row.insertCell(8);
	tit8.innerHTML="<b>Voucher No";
}
function genaccpos()
{
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var bracod=document.form.bracod.value;
	var depnam=document.form.deptyp.value;
	var agenum=document.form.agenum.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0 && agenum!=0 && depnam!=0 )
	{
			//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
			var mywin=window.open("");
				 xmlhttp.open("GET","rdaccpos.php?bracod="+bracod+
				 "&depnam="+depnam+"&accnum="+accnum+"&agenum="+agenum+
				 "&stadat="+stadat+"&enddat="+enddat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						if(xmlhttp.responseText)
						{
							document.getElementById("loaimg").src="";
							
							var data=xmlhttp.responseText.split("||");
							if((data[0]==0) && (data[1]==0))
							{
								mywin.close();
								alert("No Records");
							}
							else
							{
								var accdet=JSON.parse(data[0]);
								var drdet=JSON.parse(data[1]);
								//alert(data[0]);	
								//Clearing the Table Values
								emptytable();
								
	agepostitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var creamo=0;
	var debamo=0;
for(var i=0;i<accdet.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=accdet[i][10]; //agent no 
	var cell4=row.insertCell(2);
	cell4.innerHTML=document.form.agenam.value; //agent name
	var cell5=row.insertCell(3);cell5.style.textAlign='right';
	cell5.innerHTML=Number(accdet[i][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //credit
	creamo=creamo+Number(accdet[i][5]);
	var cell6=row.insertCell(4);cell6.style.textAlign='right';
	cell6.innerHTML="0.00";  //debit
	var cell7=row.insertCell(5);
	cell7.innerHTML=accdet[i][3]; //tra date
	var cell7=row.insertCell(6);
	cell7.innerHTML="-"; //close date
	var cell10=row.insertCell(7);
	cell10.innerHTML=accdet[i][7];  //Narration
	var cell11=row.insertCell(8);
	cell11.innerHTML=accdet[i][8]; //voucher no
	cnt1++;
}
for(var i=0;i<drdet.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=agenum; //agent no 
	var cell4=row.insertCell(2);
	cell4.innerHTML=document.form.agenam.value; //agent name
	var cell5=row.insertCell(3);cell5.style.textAlign='right';
	cell5.innerHTML="0.00"; //credit
	var cell6=row.insertCell(4);cell6.style.textAlign='right';
	cell6.innerHTML=Number(drdet[i][7]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");  //debit
	debamo=debamo+Number(drdet[i][7]);
	var cell7=row.insertCell(5);
	cell7.innerHTML="-"; //tra date
	var cell7=row.insertCell(6);
	cell7.innerHTML=drdet[i][6]; //close date
	var cell10=row.insertCell(7);
	cell10.innerHTML=drdet[i][20];  //Narration
	var cell11=row.insertCell(8);
	cell11.innerHTML=drdet[i][28]; //voucher no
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
	tit1.innerHTML="<b>"+creamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);tit1.style.textAlign='right';
	tit1.innerHTML="<b>"+debamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	
//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Reccuring Deposit Agent CR/DR From Account Posting</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Reccuring Deposit Name: '+depnam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>Reccuring Deposit Agent CR/DR From Account Posting</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Reccuring Deposit Name: "+depnam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

//Clearing the Table Values
		emptytable();
							}
						}
					}	
				}
		xmlhttp.send(null);
	}
}
////////////////////////Displaying Other deposit Report////////////////////////////
function detailtitle()
{
	var table=document.getElementById("table");
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>SL.No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Agent No";
	var tit4=row.insertCell(2);
	tit4.innerHTML="<b>Account No";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Certificate No";
	var tit5=row.insertCell(4);
	tit5.innerHTML="<b>Credit";
	var tit7=row.insertCell(5);
	tit7.innerHTML="<b>Tranasaction Date";
	var tit8=row.insertCell(6);
	tit8.innerHTML="<b>Voucher No";
}
function pasbokprint()
{
	var bracod=document.form.bracod.value;
	var depnam=document.form.deptyp.value;
	var accnum=document.form.accnum.value;
	var agenum=document.form.agenum.value;
	var cernum=document.form.cernum.value;
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	
	if(xmlhttp && bracod!=0 && agenum!=0 && depnam!=0 && accnum!=0)
	{ 
		var mywin=window.open("");
				 xmlhttp.open("GET","rdaccdet.php?bracod="+bracod+
				 "&depnam="+depnam+"&accnum="+accnum+"&agenum="+
				 agenum+"&cernum="+cernum+"&stadat="+stadat+
				 "&enddat="+enddat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						if(xmlhttp.responseText=="no")
						{
							mywin.close();
							alert("No Transactions");
						}
						else
						{
							var data=xmlhttp.responseText;
							var accdet=JSON.parse(data); 
							//alert(data);	
							
 //Clearing the Table Values
		emptytable();
	detailtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var creamo=0;
for(var i=0;i<accdet.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=accdet[i][10]; //agent no 
	var cell4=row.insertCell(2);
	cell4.innerHTML=accdet[i][1]; //acc no
	var cell6=row.insertCell(3);
	cell6.innerHTML=accdet[i][2]; //Certificate no
	var cell5=row.insertCell(4);cell5.style.textAlign='right';
	cell5.innerHTML=Number(accdet[i][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //credit
	creamo=creamo+Number(accdet[i][5]);
	var cell7=row.insertCell(5);
	cell7.innerHTML=accdet[i][3]; //tra date
	var cell10=row.insertCell(6);
	cell10.innerHTML=accdet[i][8];  //voucher no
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
	tit1.innerHTML="<b>"+creamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);
	var tit1=row.insertCell(3);
	
//var mywin=window.open("");
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Reccuring Deposit Perticular Account Details</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Reccuring Deposit Name: '+depnam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close(); */

//excel
var html=text+"<br><center><font size='4'><b>Reccuring Deposit Perticular Account Details</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Reccuring Deposit Name: "+depnam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

//Clearing the Table Values
		emptytable();						 		
						}
					}	
				}
		xmlhttp.send(null);
	}
}
function allpasbokprint()
{
	var bracod=document.form.bracod.value;
	var depnam=document.form.deptyp.value;
	var agenum=document.form.agenum.value;
	var stadat=document.form.stadat.value;
	var enddat=document.form.enddat.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
	if(xmlhttp && bracod!=0 && depnam!=0 && agenum!=0 )
	{ 
		//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
		var mywin=window.open("");
				 xmlhttp.open("GET","rdallaccdet.php?bracod="+bracod+
				 "&depnam="+depnam+"&stadat="+stadat+"&agenum="+
				 agenum+"&enddat="+enddat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						document.getElementById("loaimg").src="";
						
						if(xmlhttp.responseText=="no")
						{
							mywin.close();
							alert("No Transactions");
						}
						else
						{
							var data=xmlhttp.responseText;
							var accdet=JSON.parse(data);                                                   
								//alert(accdet);
 //Clearing the Table Values
		emptytable();
		
	detailtitle(); //Including Table Title
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var cnt1=1;
	var creamo=0;
for(var i=0;i<accdet.length;i++)
{
	var row=table.insertRow(rowcount+(cnt1-1));
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell3=row.insertCell(1);
	cell3.innerHTML=accdet[i][10]; //agent no 
	var cell4=row.insertCell(2);
	cell4.innerHTML=accdet[i][1]; //acc no
	var cell6=row.insertCell(3);
	cell6.innerHTML=accdet[i][2]; //Certificate no
	var cell5=row.insertCell(4);cell5.style.textAlign='right';
	cell5.innerHTML=Number(accdet[i][5]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //credit
	creamo=creamo+Number(accdet[i][5]);
	var cell7=row.insertCell(5);
	cell7.innerHTML=accdet[i][3]; //tra date
	var cell10=row.insertCell(6);
	cell10.innerHTML=accdet[i][8];  //voucher no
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
	tit1.innerHTML="<b>"+creamo.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
	var tit1=row.insertCell(2);
	var tit1=row.insertCell(3);
	
var table=document.getElementById("table");
table.style.visibility="visible";
mywin.document.write(text); //Header File
mywin.document.write('<hr>');
mywin.document.write('<center><font size="4"><b>Reccuring Deposit All Account Details</font></center><br>');
mywin.document.write('<hr>');
mywin.document.write('<b>Branch Code: '+bracod +'<br>');
mywin.document.write('<b>Branch Name: '+branam +'<br>');
mywin.document.write('<b>Reccuring Deposit Name: '+depnam +'<br>');
mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br><br>');
mywin.document.write('<center>'+table.outerHTML+'</center>');

var table=document.getElementById("table");
table.style.visibility="hidden";

/* mywin.print();
mywin.close();	 */

//excel
var html=text+"<br><center><font size='4'><b>Reccuring Deposit All Account Details</font></center><br>"+
"<b>Branch Code: "+bracod +"<br><b>Branch Name: "+branam +"<br><b>Reccuring Deposit Name: "+depnam +"<br><b>From: "+dat1+"  To:"+dat2+"</b><br><br>"+table.outerHTML;
window.location =URL.createObjectURL(new Blob([html], {type:"application/vnd.ms-excel"}));

//Clearing the Table Values
		emptytable(); 											
						}
					}	
				}
		xmlhttp.send(null);
	}
}
//////////////////////////////////End//////////////////////////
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
					<font color="white" size="5">RECCURING DEPOSIT REPORT</font>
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

<tr>
<td colspan=2>
<font color="red">*</font><font color="white">Deposit Type</font><br>
<?php
$sql1="select rddepeng from masterrd order by rddepeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="deptyp"  id="deptyp" onfocusout="printagenumnam(this.value)" style="height:30;width:350">';
	echo '<option value=0></option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?> 
</td>
<td><br>
<font color="red">*</font><font color="white">Agent No</font><br>
<select name="agenum" id="agenum" required onchange="printagenam()" style="height:30;width:170"/>
<option value=0></option></select><br><br>
</td>
<td ><br>
<font color="red">*</font><font color="white">Agent Name</font><br>
<select name="agenam" id="agenam" required onchange="printagenum()" style="height:30;width:320"/>
<option value=0></option></select><br><br>
</td>
</tr>

<tr>
<td colspan="4" >
<div id="tabs">
    <ul>
        <li><a href="#tabs-basic">Deposit General Report</a></li>
        <li><a href="#tabs-text">Other Deposit Report</a></li>
    </ul>
    <div id="tabs-basic" style="background-color:#C0C0C0;">
<div id="accordion-basic"  style="width:750">
<table style="width:50%;align:left">
<tr style="border-bottom:1px solid #000; border-top:1px solid #000;background-color:#E0E0E0;">
<td style="border-right:1px solid #000;border-left:1px solid #000;" >
&nbsp;  <font color="red">*</font>Select Query   
<font color="red">*</font>Select Query
<font color="red">*</font>Sorted Order By<br>
&nbsp;   <select name="selque1" id="selque1"  onchange="printque2(this.value)"/>
<option value=0></option>
<option >Caste Wise</option>
<option >Priority Wise</option>
<option >Place Wise</option>
<option >Gender Wise</option>
<option>All</option>
</select>  
 <select name="selque2" id="selque2"  style="width:90"/>
<option value=0></option>
</select>
 <select name="sort" id="sort"  />
<option value=0></option>
<option>Deposit Number</option>
<option>Deposit Name</option>
<option>Transaction Amount</option>
<option>Transaction Date</option>
<option>Voucher Number</option>
</select>
<br>
<table>
 <br>
 <tr>
 <td>
<button type="button" onclick="colboo()" class="btn btn-info">One Day <br>Collection Book</button>
</td>
<td></td>
<td>
<button type="button" onclick="gendayboo()" class="btn btn-info">DayBook<br> Between Days</button> 
</td></tr>
<tr>
<td colspan="3">
<br>
<center>
<button type="button" onclick="gen2dayboo()" class="btn btn-info">DayBook Between<br>2 Days</button> 
</center></td></tr>
</table>
</td>

<td style="border-right:1px solid #000;"><br>
<table>
<tr>
<td colspan="5">&nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<u><b>SHOW</td>
</tr>
 <tr>
 <td></td>
 <td>
<button type="button" onclick="matliseng()" class="btn btn-info" style="width:110px">Eng List</button>
</td>
 <td></td>
<td>
<button type="button" onclick="matliskan()" class="btn btn-info" style="width:110px">Kan List</button>
</td>
</tr><tr>
<td>
<button type="button" onclick="genmat()" class="btn btn-info" 
style="background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white"> Generate <br>Maturity</button> 
</td>
<td>
<button type="button"  onclick="matnoteng()"class="btn btn-info"  style="width:110px" >Eng Notice</button>
</td>
 <td></td>
<td>
<button type="button" onclick="matnotkan()" class="btn btn-info"  style="width:110px"> Kan Notice</button>
 </td></tr><tr><td></td><td>
<button type="button" onclick="matlisengexc()" class="btn btn-info"  style="width:110px">Eng List <br>To Excel </button>
<br></td>
 <td> &nbsp; </td>
<td>
<button type="button" onclick="matliskanexc()" class="btn btn-info"  style="width:110px">Kan List <br>To Excel</button>
<br></td></tr></table>
</td>
 </tr>


<tr style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td  style="border-right:1px solid #000;border-left:1px solid #000;">
<center><table>
<tr>
<td colspan="4" >
 <font color="red">*</font>Dep Amt Limit From  &nbsp; &nbsp; &nbsp; &nbsp;
<font color="red">*</font>Dep Amt Limit To<br>
&nbsp; &nbsp;   
<input type="text" size="5" name="depamolimfro"  onkeyup="checkamount1(this.value)">
&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<input type="text" size="10" name="depamolimto" required  
onkeyup="checkamount2(this.value)">
</td>
</tr>
 <tr>
 <td><br>
  <button type="button" onclick="genbal()" class="btn btn-info"
  style="width:100px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Generate <br>Balancing</button>
</td>
 <td><button type="button" onclick="balwitnam()" class="btn btn-info" style="width:150px;">Show Balancing <br>With Eng Name</button></td>
<td> &nbsp; </td>
<td>
<button type="button" onclick="balwitkannam()" class="btn btn-info" style="width:150px;">Show Balancing <br>With Kan Name</button>
</td>
</tr>
<td><br>
<button type="button" onclick="balwitoutnam()" class="btn btn-info">Show Balancing<br>  Without Name</button> 
<br></td>
<td colspan="3"><br><center>
<button onclick="balwitcrdr()" type="button" class="btn btn-info"
style="width:220px;background-color:#172d44" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Gen & Show Balancing <br>  With CR/DR</button>
<br></td></tr></table>
</td>

<td style="border-right:1px solid #000;">
<center> <button type="button" onclick="genaccpos()" class="btn btn-info">Agent CR/DR
<br>Account Posting </button><br><br>
<button type="button" onclick="cloacclis()" class="btn btn-info">
Closed Account<br>List</button>
</center>
</td>
</tr>

</table></center>
</div>
</div>

<div id="tabs-text" style="background-color:#C0C0C0;">
<div id="accordion-text">
<table  style="width:100%;align:left">
<tr style="border-top:1px solid #000;background-color:#E0E0E0;">
<td style="border-left:1px solid #000;">
&nbsp; &nbsp; RD Customer List<br>
&nbsp; &nbsp; <select type="text" name="numnam" id="numnam" multiple
onfocusout="printnumandnam(this.value)" />
</select>
</td>

<td style="border-right:1px solid #000;">
<font color="red">*</font>Account Number<br>
<select name="accnum" id="accnum" style="height:30;width:170" onfocusout="printcusnam(this.value)" />
<option value=0></option></select>
</td>
</tr>

<tr style="background-color:#E0E0E0;">
<td style="border-left:1px solid #000;">
&nbsp; &nbsp; <font color="red">*</font>Customer Eng Name<br>
&nbsp; &nbsp; <input type="text" name="cusnameng" required autocomplete="off">
</td>
<td style="border-right:1px solid #000;">
<font color="red">*</font>Customer Kan Name<br>
<input type="text" name="cusnamkan" required autocomplete="off"/>
</td>
</tr>

<tr style="background-color:#E0E0E0;">
<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;">
<br>&nbsp; &nbsp; <font color="red">*</font>Certificate No<br>
&nbsp; &nbsp; <select name="cernum" id="cernum" style="height:30;width:170" />
<option value=0></option>
</td>
</tr>

<tr style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br><center>
<button type="button" onclick="pasbokprint()" class="btn btn-info">Passbook Print</button><br><br>
</td>
</tr>

<tr style="border-bottom:1px solid #000;background-color:#E0E0E0;">
<td colspan="2" style="border-right:1px solid #000;border-left:1px solid #000;"><br><center>
<button type="button" onclick="allpasbokprint()" class="btn btn-info">All Account
Passbook Print</button><br><br>
</td>
</tr>
</table>
</div>
</div>
</td>
<td>&nbsp; </td>
	<td style="vertical-align:top"><br><br><br><br><br><br>	
<button type="button" class="btn btn-info"  style="width:140px;height:40px;font-size:18px" onclick="
								var select2 = document.getElementById('cernum');
								select2.options.length=0;
							select2.options[select2.options.length] = new Option('',0);
							
								var select2 = document.getElementById('agenum');
								select2.options.length=0;
							select2.options[select2.options.length] = new Option('',0);
							
								var select2 = document.getElementById('agenam');
								select2.options.length=0;
							select2.options[select2.options.length] = new Option('',0);
							var select2 = document.getElementById('accnum');
								select2.options.length=0;
							select2.options[select2.options.length] = new Option('----Choose No-------',0);
							document.getElementById('form').reset();
							 var select2 = document.getElementById('numnam');
							select2.options.length=0;
							 tralis=0;  //Tran Bal List wrt acc num
							rdkan1=0;  //RD Kannada Name
							matlis=0;  //Maturity list
							cusnameng3=0;
							cusnamkan3=0;
							  ad1=0;
							  ad2=0;
							ad3=0;
							  kad1=0;
							  kad2=0;
							 kad3=0;
							  rdkan3=0;
							" >
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button><br><br>
<a href="empty.php" class="btn btn-info btn-lg" style="width:140px;height:40px;font-size:18px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>	</td>
</tr>
</table>

<br>
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table">
</table>

</form></center>
</div>
</div>
</div>
</body>
</html>