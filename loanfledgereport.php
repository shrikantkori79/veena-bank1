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
    <script type="text/javascript" src="js/basic.js"></script>

<script src="w3.js"></script>
<script src="xmlobject.js"></script>
<script src="name&idfetch.js"></script> <!--including printing cusnam and cusid------>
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
 var xmlhttp=newobject();
 function printbranchname(bracod)
{
			  if(xmlhttp)
			  { 
				 xmlhttp.open("GET","seabranamfetch.php?bcode="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						//alert(xmlhttp.responseText)
						var select1 = document.getElementById("cusidlist");
							select1.options.length=0;
							select1.options[select1.options.length] = new Option("",0);
							
							var select2 = document.getElementById("cusnamlist");
							select2.options.length=0;
						select2.options[select2.options.length] = new Option("",0);
						
						var data=xmlhttp.responseText.split("||");
					    if(data[0]=="incorrect")
						{
							//alert("Branch Code not exist");
							document.form.bracod.value=0;
							document.form.branam.value=0;
							document.form.bracod.focus(); 
						} 
						else 
						{
							
							//alert(data);
							document.form.branam.value=data[0];
							 var cusid=JSON.parse(data[1]);
							  var cusnam=JSON.parse(data[2]);
							//Displaying Cusis and cusnam in Datalist
							for(var i=0;i<(cusid.length);i++)
							{
								select1.options[select1.options.length] =  new Option(cusid[i],cusid[i]);
							}
							for(var j=0;j<(cusnam.length);j++)
							{
								select2.options[select2.options.length] = new Option(cusnam[j],cusnam[j]);
							}							
						}
						}	
					}
					xmlhttp.send(null);
					}
}
 function printbracod(branam)
{
	var xmlhttp=newobject();
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","seabracodefetch.php?branam="+branam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						var select1 = document.getElementById("cusidlist");
							select1.options.length=0;
							select1.options[select1.options.length] = new Option("",0);
							
							var select2 = document.getElementById("cusnamlist");
							select2.options.length=0;
						select2.options[select2.options.length] = new Option("",0); 
						//alert(xmlhttp.responseText)
					    var data=xmlhttp.responseText.split("||");
					    if(data[0]=="incorrect")
						{
							//alert("Branch Name not exist");
							document.form.bracod.value=0;
							document.form.branam.value=0;
							document.form.bracod.focus(); 
						} 
						else 
						{
							document.form.bracod.value=data[0];	
							var cusid=JSON.parse(data[1]);
							  var cusnam=JSON.parse(data[2]);
							//Displaying Cusis and cusnam in Datalist
							 
							for(var i=0;i<(cusid.length);i++)
							{
								select1.options[select1.options.length] =  new Option(cusid[i],cusid[i]);
							}
							for(var j=0;j<(cusnam.length);j++)
							{
							select2.options[select2.options.length] = new Option(cusnam[j],cusnam[j]);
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
}
////////////////////////Generating Customer fledge report////////////////////////////////////
function landtitle(tabnam)
{
	var table=document.getElementById(tabnam);
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>Loan No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Loaner Name";
	var tit4=row.insertCell(2);
	tit4.innerHTML="<b>Type of Loan";
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>Owner Name";
	var tit6=row.insertCell(4);
	tit6.innerHTML="<b>Place";
	var tit7=row.insertCell(5);
	tit7.innerHTML="<b>Uttar No";
	var tit8=row.insertCell(6);
	tit8.innerHTML="<b>Acer";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>Gunta";
	var tit9=row.insertCell(8);
	tit9.innerHTML="<b>Land Type";
	var tit9=row.insertCell(9);
	tit9.innerHTML="<b>Crop";
	var tit9=row.insertCell(10);
	tit9.innerHTML="<b>Valuation";
	var tit9=row.insertCell(11);
	tit9.innerHTML="<b>Survey No";
	var tit9=row.insertCell(12);
	tit9.innerHTML="<b>Valuator";
	var tit9=row.insertCell(13);
	tit9.innerHTML="<b>Loan Balance";
}
 function generate()
{
	var stadat=document.form.stadat.value;
	var bracod=document.form.bracod.value;
	var cusid=document.form.cusid.value;
	var cusnam=document.form.cusnam.value;
	var branam=document.form.branam.value;
	//Clearing the Table Values
	var table1=document.getElementById("table1");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var table1=document.getElementById("table2");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var table1=document.getElementById("table3");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var table1=document.getElementById("table4");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	//Print Date
	printdate();
			if(xmlhttp && bracod!=0 && cusid!=0 )
			{
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				 xmlhttp.open("GET","loanfledgedetailgen.php?stadat="+stadat+"&bracod="+bracod+"&cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						document.getElementById("loaimg").src="";
						//alert(xmlhttp.responseText);
						 var data=xmlhttp.responseText.split("||");
					    if(xmlhttp.responseText=="null")
							alert("No Loan");
						else if((data[0]==0) && (data[1]==0) && (data[2]==0) && data[3]==0)
							  alert("Loaner Has No Fledge Deatil");
						 else
						 {
							 //alert("Generated Successfully");
							  var mywin=window.open("");
							  mywin.document.write(text); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<b>Branch Code: '+bracod +'<br>');
							mywin.document.write('<b>Branch Name: '+branam +'<br>');
							mywin.document.write('<b>Customer ID: '+cusid +'<br>');
							mywin.document.write('<b>Customer Name: '+cusnam +'<br>');
							mywin.document.write('<b>As on: '+dat1+'</b><br><br>');
							mywin.document.write('<hr>');
							 if(!(data[0]==0))
							 {
								  var data1=JSON.parse(data[0]);
								  landtitle("table1");
								 for(var i=0;i<data1.length;i++)
								 {
									/* mywin.document.write('<b>Owner Name:</b>'+data1[i][2]+' <b>Place:</b>'+data1[i][3]+
									' <b>Uttar No:</b>'+data1[i][4]+' <br><b>Acer:</b>'+data1[i][5]+' <b>Gunta:</b>'+data1[i][6]+
									' <b>Land Type:</b>'+lantyp+'<br><b>Crop:</b>'+data1[i][8]+' <b>Valuation:</b>'+data1[i][9]+
									' <b>Survey No:</b>'+data1[i][10]+' <br><b>Valuator:</b>'+data1[i][11]+'<br><br>');   */
									var table=document.getElementById("table1");
									var rowcount=table.rows.length;
									var row=table.insertRow(rowcount);
									var cell1=row.insertCell(0);
										cell1.innerHTML=data1[i][0];
									var cell3=row.insertCell(1);
										cell3.innerHTML=cusnam;
									var cell4=row.insertCell(2);
										cell4.innerHTML=data1[i][1];
									var cell5=row.insertCell(3);
									cell5.innerHTML=data1[i][2]; //Account Number
									var cell6=row.insertCell(4);
									cell6.innerHTML=data1[i][3];  //Customer Name
									var cell7=row.insertCell(5);
									cell7.innerHTML=data1[i][4]; //Debit
									var cell8=row.insertCell(6);
									cell8.innerHTML=data1[i][5]; //Check Number
									var cell9=row.insertCell(7);
									cell9.innerHTML=data1[i][6]; //Narration
									var cell9=row.insertCell(8);
									if(data1[i][7]==1)
									cell9.innerHTML="Irrigation"; //Narration
									if(data1[i][7]==2)
									cell9.innerHTML="Non-Irrigation"; //Narration
									var cell9=row.insertCell(9);
									cell9.innerHTML=data1[i][8]; //Narration
									var cell9=row.insertCell(10);
									cell9.innerHTML=data1[i][9]; //Narration
									var cell9=row.insertCell(11);
									cell9.innerHTML=data1[i][10]; //Narration
									var cell9=row.insertCell(12);
									cell9.innerHTML=data1[i][11]; //Narration
									var cell9=row.insertCell(13);cell9.style.textAlign="right";
									cell9.innerHTML=Number(data1[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Narration
								 }
								 var table1=document.getElementById("table1");
								table1.style.visibility="visible";
								mywin.document.write('<center><font size="4"><b>Fledge Land Details</font></center><br>');
								mywin.document.write(table1.outerHTML);
								mywin.document.write('<hr>');
								table1.style.visibility="hidden";
							 }
							 if(!(data[1]==0))
							 {
								  var data1=JSON.parse(data[1]);
								  housetitle("table2");
								  for(var i=0;i<data1.length;i++)
								 {
									var table=document.getElementById("table2");
									var rowcount=table.rows.length;
									var row=table.insertRow(rowcount);
									var cell1=row.insertCell(0);
										cell1.innerHTML=data1[i][0];
									var cell3=row.insertCell(1);
										cell3.innerHTML=cusnam;
									var cell4=row.insertCell(2);
										cell4.innerHTML=data1[i][1];
									var cell5=row.insertCell(3);
									cell5.innerHTML=data1[i][2]; //Account Number
									var cell6=row.insertCell(4);
									cell6.innerHTML=data1[i][3];  //Customer Name
									var cell7=row.insertCell(5);
									cell7.innerHTML=data1[i][4]; //Debit
									var cell8=row.insertCell(6);
									cell8.innerHTML=data1[i][5]; //Check Number
									var cell9=row.insertCell(7);
									cell9.innerHTML=data1[i][6]; //Narration
									var cell9=row.insertCell(8);
									cell9.innerHTML=data1[i][7]; //Narration
									var cell9=row.insertCell(9);
									cell9.innerHTML=data1[i][8]; //Narration
									var cell9=row.insertCell(10);cell9.style.textAlign="right";
									cell9.innerHTML=Number(data1[i][9]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Narration 
								 }
								var table2=document.getElementById("table2");
								table2.style.visibility="visible";
								mywin.document.write('<center><font size="4"><b>Fledge House Details</font></center><br>');
								mywin.document.write(table2.outerHTML);
								mywin.document.write('<hr>');
								table2.style.visibility="hidden";
							 }
							 if(!(data[2]==0))
							 {
								  var data1=JSON.parse(data[2]);
								  goldtitle("table3");
								  for(var i=0;i<data1.length;i++)
								 {
									var table=document.getElementById("table3");
									var rowcount=table.rows.length;
									var row=table.insertRow(rowcount);
									var cell1=row.insertCell(0);
										cell1.innerHTML=data1[i][0];
									var cell3=row.insertCell(1);
										cell3.innerHTML=cusnam;
									var cell4=row.insertCell(2);
										cell4.innerHTML=data1[i][1];
									var cell5=row.insertCell(3);
									cell5.innerHTML=data1[i][2]; //Account Number
									var cell6=row.insertCell(4);
									cell6.innerHTML=data1[i][3];  //Customer Name
									var cell7=row.insertCell(5);
									cell7.innerHTML=data1[i][4]; //Debit
									var cell8=row.insertCell(6);
									cell8.innerHTML=Number(data1[i][5]).toFixed(2); //Check Number
									var cell9=row.insertCell(7);
									cell9.innerHTML=Number(data1[i][6]).toFixed(2); //Narration
									var cell9=row.insertCell(8);
									cell9.innerHTML=Number(data1[i][7]).toFixed(2); //Narration
									var cell9=row.insertCell(9);
									cell9.innerHTML=data1[i][8]; //Narration
									var cell9=row.insertCell(10);
									cell9.innerHTML=data1[i][9]; //Narration
									var cell9=row.insertCell(11);
									cell9.innerHTML=data1[i][10]; //Narration
									var cell9=row.insertCell(12);cell9.style.textAlign="right";
									cell9.innerHTML=Number(data1[i][11]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Narration									
								 }
								var table3=document.getElementById("table3");
								table3.style.visibility="visible";
								mywin.document.write('<center><font size="4"><b>Fledge Gold Details</font></center><br>');
								mywin.document.write(table3.outerHTML);
								mywin.document.write('<hr>');
								table3.style.visibility="hidden";
							 }
							 if(!(data[3]==0))
							 {
								  var data1=JSON.parse(data[3]);
								  vehicletitle("table4");
								  for(var i=0;i<data1.length;i++)
								 {
									var table=document.getElementById("table4");
									var rowcount=table.rows.length;
									var row=table.insertRow(rowcount);
									var cell1=row.insertCell(0);
										cell1.innerHTML=data1[i][0];
									var cell3=row.insertCell(1);
										cell3.innerHTML=cusnam;
									var cell4=row.insertCell(2);
										cell4.innerHTML=data1[i][1];
									var cell5=row.insertCell(3);
									cell5.innerHTML=data1[i][2]; //Account Number
									var cell6=row.insertCell(4);
									cell6.innerHTML=data1[i][3];  //Customer Name
									var cell7=row.insertCell(5);
									cell7.innerHTML=data1[i][4]; //Debit
									var cell8=row.insertCell(6);
									cell8.innerHTML=data1[i][5]; //Check Number
									var cell9=row.insertCell(7);
									cell9.innerHTML=data1[i][6]; //Narration
									var cell9=row.insertCell(8);
									cell9.innerHTML=data1[i][7]; //Narration
									var cell9=row.insertCell(9);
									cell9.innerHTML=data1[i][8]; //Narration
									var cell9=row.insertCell(10);
									cell9.innerHTML=data1[i][9]; //Narration
									var cell9=row.insertCell(11);
									cell9.innerHTML=data1[i][10]; //Narration
									var cell9=row.insertCell(12);
									cell9.innerHTML=data1[i][11]; //Narration
									var cell9=row.insertCell(13);
									cell9.innerHTML=data1[i][12]; //Narration
									var cell9=row.insertCell(14);cell9.style.textAlign="right";
									cell9.innerHTML=Number(data1[i][13]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Narration									
								 }
								var table4=document.getElementById("table4");
								table4.style.visibility="visible";
								mywin.document.write('<center><font size="4"><b>Fledge Vehicle Details</font></center><br>');
								mywin.document.write(table4.outerHTML);
								mywin.document.write('<hr>');
									table4.style.visibility="hidden";
							 }
							/* mywin.print();
							mywin.close(); */
						 }
					}	
				}
					xmlhttp.send(null);
			}
}
function land()
{
	var stadat=document.form.stadat.value;
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	//Print Date
	printdate();
	///////////Including Title
	landtitle("table");
			if(xmlhttp && bracod!=0)
			{ 
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				 xmlhttp.open("GET","loanfledgelandgen.php?stadat="+stadat+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						//alert(xmlhttp.responseText);
						document.getElementById("loaimg").src="";
						
						 var data=xmlhttp.responseText.split("||");
					    if(xmlhttp.responseText=="null")
							alert("No Loaners");
						 else
						 {
							 var data1=JSON.parse(data[0]);
							 var loanum=JSON.parse(data[1]);
							 var g=0;
							for(var j=0;j<loanum.length;j++)
							{							
								for(var i=0;i<data1.length;i++)
								{
									if((i==g) && (loanum[j]==data1[i][0]))
									{
										var t=0;						
											for(var b=0;b<data1.length;b++)
											{
												if(loanum[j]==data1[b][0])
													t++;
											}
											g=g+t;
										var table=document.getElementById("table");
										var rowcount=table.rows.length;
										var row=table.insertRow(rowcount);
										var cell1=row.insertCell(0);
										cell1.setAttribute('rowspan',t);
											cell1.innerHTML=data1[i][0];
										var cell3=row.insertCell(1);
										cell3.setAttribute('rowspan',t);
											cell3.innerHTML=data1[i][1];
										var cell4=row.insertCell(2);
										cell4.setAttribute('rowspan',t);
											cell4.innerHTML=data1[i][2];
										var cell5=row.insertCell(3);
										cell5.innerHTML=data1[i][3]; //Account Number
										var cell6=row.insertCell(4);
										cell6.innerHTML=data1[i][4];  //Customer Name
										var cell7=row.insertCell(5);
										cell7.innerHTML=data1[i][5]; //Debit
										var cell8=row.insertCell(6);
										cell8.innerHTML=data1[i][6]; //Check Number
										var cell9=row.insertCell(7);
										cell9.innerHTML=data1[i][7]; //Narration
										var cell9=row.insertCell(8);
										if(data1[i][8]==1)
										cell9.innerHTML="Irrigation"; //Narration
										if(data1[i][8]==2)
										cell9.innerHTML="Non-Irrigation"; //Narration
										var cell9=row.insertCell(9);
										cell9.innerHTML=data1[i][9]; //Narration
										var cell9=row.insertCell(10);
										cell9.innerHTML=data1[i][10]; //Narration
										var cell9=row.insertCell(11);
										cell9.innerHTML=data1[i][11]; //Narration
										var cell9=row.insertCell(12);
										cell9.innerHTML=data1[i][12]; //Narration
										var cell9=row.insertCell(13);
										cell9.setAttribute('rowspan',t);
										cell9.style.textAlign="right";
										cell9.innerHTML=Number(data1[i][13]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Narration
									}
									else if(loanum[j]==data1[i][0])
									{
										var table=document.getElementById("table");
										var rowcount=table.rows.length;
										var row=table.insertRow(rowcount);
										var cell5=row.insertCell(0);
										cell5.innerHTML=data1[i][3]; //Account Number
										var cell6=row.insertCell(1);
										cell6.innerHTML=data1[i][4];  //Customer Name
										var cell7=row.insertCell(2);
										cell7.innerHTML=data1[i][5]; //Debit
										var cell8=row.insertCell(3);
										cell8.innerHTML=data1[i][6]; //Check Number
										var cell9=row.insertCell(4);
										cell9.innerHTML=data1[i][7]; //Narration
										var cell9=row.insertCell(5);
										if(data1[i][8]==1)
										cell9.innerHTML="Irrigation"; //Narration
										if(data1[i][8]==2)
										cell9.innerHTML="Non-Irrigation"; //Narration
										var cell9=row.insertCell(6);
										cell9.innerHTML=data1[i][9]; //Narration
										var cell9=row.insertCell(7);
										cell9.innerHTML=data1[i][10]; //Narration
										var cell9=row.insertCell(8);
										cell9.innerHTML=data1[i][11]; //Narration
										var cell9=row.insertCell(9);
										cell9.innerHTML=data1[i][12]; //Narration
									}
								}
							}
							var mywin=window.open("");
							var table=document.getElementById("table");
							table.style.visibility="visible";
							mywin.document.write(text); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4"><b>Fledge Land Details</font></center><br>');
							mywin.document.write('<hr>');
							mywin.document.write('<b>Branch Code: '+bracod +'<br>');
							mywin.document.write('<b>Branch Name: '+branam +'<br>');
							mywin.document.write('<b>As on: '+dat1+'</b><br><br>');
							mywin.document.write('<center>'+table.outerHTML+'</center>');

							var table=document.getElementById("table");
							table.style.visibility="hidden";

							/* mywin.print();
							mywin.close(); */
						 }
					}	
				}
				xmlhttp.send(null);
			}
}
function housetitle(tabnam)
{
	var table=document.getElementById(tabnam);
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>Loan No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Loaner Name";
	var tit4=row.insertCell(2);
	tit4.innerHTML="<b>Type of Loan";
	var tit5=row.insertCell(3);
	tit5.innerHTML="<b>Uttar No";
	var tit6=row.insertCell(4);
	tit6.innerHTML="<b>Owner Name";
	var tit7=row.insertCell(5);
	tit7.innerHTML="<b>House No";
	var tit8=row.insertCell(6);
	tit8.innerHTML="<b>Place";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>Const Type";
	var tit9=row.insertCell(8);
	tit9.innerHTML="<b>Valuation";
	var tit9=row.insertCell(9);
	tit9.innerHTML="<b>Valuator";
	var tit9=row.insertCell(10);
	tit9.innerHTML="<b>Loan Balance";
}
function house()
{
	var stadat=document.form.stadat.value;
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	//Print Date
	printdate();
	///////////Including Title
	housetitle("table");
			if(xmlhttp && bracod!=0)
			{ 
				 //Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				 xmlhttp.open("GET","loanfledgehousegen.php?stadat="+stadat+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						document.getElementById("loaimg").src="";
						//alert(xmlhttp.responseText);
						 var data=xmlhttp.responseText.split("||");
					    if(xmlhttp.responseText=="null")
							alert("No Loaners");
						  else
						 {
							 var data1=JSON.parse(data[0]);
							 var loanum=JSON.parse(data[1]);
							 var g=0;
							for(var j=0;j<loanum.length;j++)
							{							
								for(var i=0;i<data1.length;i++)
								{
									if((i==g) && (loanum[j]==data1[i][0]))
									{
										var t=0;						
											for(var b=0;b<data1.length;b++)
											{
												if(loanum[j]==data1[b][0])
													t++;
											}
											g=g+t;
										var table=document.getElementById("table");
										var rowcount=table.rows.length;
										var row=table.insertRow(rowcount);
										var cell1=row.insertCell(0);
										cell1.setAttribute('rowspan',t);
											cell1.innerHTML=data1[i][0];
										var cell3=row.insertCell(1);
										cell3.setAttribute('rowspan',t);
											cell3.innerHTML=data1[i][1];
										var cell4=row.insertCell(2);
										cell4.setAttribute('rowspan',t);
											cell4.innerHTML=data1[i][2];
										var cell5=row.insertCell(3);
										cell5.innerHTML=data1[i][3]; //Account Number
										var cell6=row.insertCell(4);
										cell6.innerHTML=data1[i][4];  //Customer Name
										var cell7=row.insertCell(5);
										cell7.innerHTML=data1[i][5]; //Debit
										var cell8=row.insertCell(6);
										cell8.innerHTML=data1[i][6]; //Check Number
										var cell9=row.insertCell(7);
										cell9.innerHTML=data1[i][7]; //Narration
										var cell9=row.insertCell(8);
										cell9.innerHTML=data1[i][8]; //Narration
										var cell9=row.insertCell(9);
										cell9.innerHTML=data1[i][9]; //Narration
										var cell9=row.insertCell(10);
										cell9.setAttribute('rowspan',t);
										cell9.style.textAlign="right";
										cell9.innerHTML=Number(data1[i][10]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Narration
									}
									else if(loanum[j]==data1[i][0])
									{
										var table=document.getElementById("table");
										var rowcount=table.rows.length;
										var row=table.insertRow(rowcount);
										var cell5=row.insertCell(0);
										cell5.innerHTML=data1[i][3]; //Account Number
										var cell6=row.insertCell(1);
										cell6.innerHTML=data1[i][4];  //Customer Name
										var cell7=row.insertCell(2);
										cell7.innerHTML=data1[i][5]; //Debit
										var cell8=row.insertCell(3);
										cell8.innerHTML=data1[i][6]; //Check Number
										var cell9=row.insertCell(4);
										cell9.innerHTML=data1[i][7]; //Narration
										var cell9=row.insertCell(5);
										cell9.innerHTML=data1[i][8]; //Narration
										var cell9=row.insertCell(6);
										cell9.innerHTML=data1[i][9]; //Narration
									}
								}
							}
							var mywin=window.open("");
							var table=document.getElementById("table");
							table.style.visibility="visible";
							mywin.document.write(text); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4"><b>Fledge House Details</font></center><br>');
							mywin.document.write('<hr>');
							mywin.document.write('<b>Branch Code: '+bracod +'<br>');
							mywin.document.write('<b>Branch Name: '+branam +'<br>');
							mywin.document.write('<b>As on: '+dat1+'</b><br><br>');
							mywin.document.write('<center>'+table.outerHTML+'</center>');

							var table=document.getElementById("table");
							table.style.visibility="hidden";

							/* mywin.print();
							mywin.close(); */
						 } 
					}	
				}
				xmlhttp.send(null);
			}
}
function goldtitle(tabnam)
{
	var table=document.getElementById(tabnam);
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>Loan No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Loaner Name";
	var tit4=row.insertCell(2);
	tit4.innerHTML="<b>Type of Loan";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Owner Name";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Item Name";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>No.of.Item";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>Gold wt";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>Kaccha wt";
	var tit9=row.insertCell(8);
	tit9.innerHTML="<b>Net wt";
	var tit9=row.insertCell(9);
	tit9.innerHTML="<b>Per Gram Value";
	var tit9=row.insertCell(10);
	tit9.innerHTML="<b>Packet No";
	var tit9=row.insertCell(11);
	tit9.innerHTML="<b>Valuator";
	var tit9=row.insertCell(12);
	tit9.innerHTML="<b>Loan Balance";
}
function gold()
{
	var stadat=document.form.stadat.value;
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	//Print Date
	printdate();
	///////////Including Title
	goldtitle("table");
			if(xmlhttp && bracod!=0)
			{ 
				 //Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				 xmlhttp.open("GET","loanfledgegoldgen.php?stadat="+stadat+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						document.getElementById("loaimg").src="";
						//alert(xmlhttp.responseText);
						 var data=xmlhttp.responseText.split("||");
					    if(xmlhttp.responseText=="null")
							alert("No Loaners");
						  else
						 {
							 var data1=JSON.parse(data[0]);
							 var loanum=JSON.parse(data[1]);
							 var g=0;
							for(var j=0;j<loanum.length;j++)
							{							
								for(var i=0;i<data1.length;i++)
								{
									if((i==g) && (loanum[j]==data1[i][0]))
									{
										var t=0;						
											for(var b=0;b<data1.length;b++)
											{
												if(loanum[j]==data1[b][0])
													t++;
											}
											g=g+t;
										var table=document.getElementById("table");
										var rowcount=table.rows.length;
										var row=table.insertRow(rowcount);
										var cell1=row.insertCell(0);
										cell1.setAttribute('rowspan',t);
											cell1.innerHTML=data1[i][0];
										var cell3=row.insertCell(1);
										cell3.setAttribute('rowspan',t);
											cell3.innerHTML=data1[i][1];
										var cell4=row.insertCell(2);
										cell4.setAttribute('rowspan',t);
											cell4.innerHTML=data1[i][2];
										var cell5=row.insertCell(3);
										cell5.innerHTML=data1[i][3]; //Account Number
										var cell6=row.insertCell(4);
										cell6.innerHTML=data1[i][4];  //Customer Name
										var cell7=row.insertCell(5);
										cell7.innerHTML=data1[i][5]; //Debit
										var cell8=row.insertCell(6);
										cell8.innerHTML=data1[i][6]; //Check Number
										var cell9=row.insertCell(7);
										cell9.innerHTML=data1[i][7]; //Narration
										var cell9=row.insertCell(8);cell9.style.textAlign="right";
										cell9.innerHTML=Number(data1[i][8]).toFixed(2); //Narration
										var cell9=row.insertCell(9);
										cell9.innerHTML=data1[i][9]; //Narration
										var cell9=row.insertCell(10);
										cell9.innerHTML=data1[i][10]; //Narration
										var cell9=row.insertCell(11);
										cell9.innerHTML=data1[i][11]; //Narration
										var cell9=row.insertCell(12);
										cell9.setAttribute('rowspan',t);
										cell9.style.textAlign="right";
										cell9.innerHTML=Number(data1[i][12]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Narration
									}
									else if(loanum[j]==data1[i][0])
									{
										var table=document.getElementById("table");
										var rowcount=table.rows.length;
										var row=table.insertRow(rowcount);
										var cell5=row.insertCell(0);
										cell5.innerHTML=data1[i][3]; //Account Number
										var cell6=row.insertCell(1);
										cell6.innerHTML=data1[i][4];  //Customer Name
										var cell7=row.insertCell(2);
										cell7.innerHTML=data1[i][5]; //Debit
										var cell8=row.insertCell(3);
										cell8.innerHTML=data1[i][6]; //Check Number
										var cell9=row.insertCell(4);
										cell9.innerHTML=data1[i][7]; //Narration
										var cell9=row.insertCell(5);
										cell9.innerHTML=data1[i][8]; //Narration
										var cell9=row.insertCell(6);
										cell9.innerHTML=data1[i][9]; //Narration
										var cell9=row.insertCell(7);
										cell9.innerHTML=data1[i][10]; //Narration
										var cell9=row.insertCell(8);
										cell9.innerHTML=data1[i][11]; //Narration
									}
								}
							}
							var mywin=window.open("");
							var table=document.getElementById("table");
							table.style.visibility="visible";
							mywin.document.write(text); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4"><b>Fledge Gold Details</font></center><br>');
							mywin.document.write('<hr>');
							mywin.document.write('<b>Branch Code: '+bracod +'<br>');
							mywin.document.write('<b>Branch Name: '+branam +'<br>');
							mywin.document.write('<b>As on: '+dat1+'</b><br><br>');
							mywin.document.write('<center>'+table.outerHTML+'</center>');

							var table=document.getElementById("table");
							table.style.visibility="hidden";

							/* mywin.print();
							mywin.close(); */
						 } 
					}	
				}
				xmlhttp.send(null);
			}
}
function vehicletitle(tabnam)
{
	var table=document.getElementById(tabnam);
	var rowcount1=table.rows.length;
	var row=table.insertRow(rowcount1);
	var tit1=row.insertCell(0);
	tit1.innerHTML="<b>Loan No";
	var tit3=row.insertCell(1);
	tit3.innerHTML="<b>Loaner Name";
	var tit4=row.insertCell(2);
	tit4.innerHTML="<b>Type of Loan";
	var tit6=row.insertCell(3);
	tit6.innerHTML="<b>Owner Name";
	var tit7=row.insertCell(4);
	tit7.innerHTML="<b>Place";
	var tit8=row.insertCell(5);
	tit8.innerHTML="<b>Vehicle Name";
	var tit9=row.insertCell(6);
	tit9.innerHTML="<b>Model Year";
	var tit9=row.insertCell(7);
	tit9.innerHTML="<b>Chessi No";
	var tit9=row.insertCell(8);
	tit9.innerHTML="<b>Showroom Name";
	var tit9=row.insertCell(9);
	tit9.innerHTML="<b>User Type";
	var tit9=row.insertCell(10);
	tit9.innerHTML="<b>Inst Name";
	var tit9=row.insertCell(11);
	tit9.innerHTML="<b>Inst Amt";
	var tit9=row.insertCell(12);
	tit9.innerHTML="<b>Inst Date";
	var tit9=row.insertCell(13);
	tit9.innerHTML="<b>Inst Duedate";
	var tit9=row.insertCell(14);
	tit9.innerHTML="<b>Balance";
}
function vehicle()
{
	var stadat=document.form.stadat.value;
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	//Print Date
	printdate();
	///////////Including Title
	vehicletitle("table");
			if(xmlhttp && bracod!=0)
			{ 
				 //Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				
				 xmlhttp.open("GET","loanfledgevehiclegen.php?stadat="+stadat+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{ 
						//alert(xmlhttp.responseText);
						document.getElementById("loaimg").src="";
						
						 var data=xmlhttp.responseText.split("||");
					    if(xmlhttp.responseText=="null")
							alert("No Loaners");
						  else
						 {
							 var data1=JSON.parse(data[0]);
							 var loanum=JSON.parse(data[1]);
							 var g=0;
							for(var j=0;j<loanum.length;j++)
							{							
								for(var i=0;i<data1.length;i++)
								{
									if((i==g) && (loanum[j]==data1[i][0]))
									{
										var t=0;						
											for(var b=0;b<data1.length;b++)
											{
												if(loanum[j]==data1[b][0])
													t++;
											}
											g=g+t;
										var table=document.getElementById("table");
										var rowcount=table.rows.length;
										var row=table.insertRow(rowcount);
										var cell1=row.insertCell(0);
										cell1.setAttribute('rowspan',t);
											cell1.innerHTML=data1[i][0];
										var cell3=row.insertCell(1);
										cell3.setAttribute('rowspan',t);
											cell3.innerHTML=data1[i][1];
										var cell4=row.insertCell(2);
										cell4.setAttribute('rowspan',t);
											cell4.innerHTML=data1[i][2];
											var cell5=row.insertCell(3);
											cell5.innerHTML=data1[i][3]; //Account Number
											var cell6=row.insertCell(4);
											cell6.innerHTML=data1[i][4];  //Customer Name
											var cell7=row.insertCell(5);
											cell7.innerHTML=data1[i][5]; //Debit
											var cell8=row.insertCell(6);
											cell8.innerHTML=data1[i][6]; //Check Number
											var cell9=row.insertCell(7);
											cell9.innerHTML=data1[i][7]; //Narration
											var cell9=row.insertCell(8);
											cell9.innerHTML=data1[i][8]; //Narration
											var cell9=row.insertCell(9);
											cell9.innerHTML=data1[i][9]; //Narration
											var cell9=row.insertCell(10);
											cell9.innerHTML=data1[i][10]; //Narration
											var cell9=row.insertCell(11);
											cell9.innerHTML=data1[i][11]; //Narration
											var cell9=row.insertCell(12);
											cell9.innerHTML=data1[i][12]; //Narration
											var cell9=row.insertCell(13);
											cell9.innerHTML=data1[i][13]; //Narration
											var cell9=row.insertCell(14);
											cell9.setAttribute('rowspan',t);
										cell9.style.textAlign="right";
										cell9.innerHTML=Number(data1[i][14]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,","); //Narration
									}
									else if(loanum[j]==data1[i][0])
									{
										var table=document.getElementById("table");
										var rowcount=table.rows.length;
										var row=table.insertRow(rowcount);
										var cell5=row.insertCell(0);
											cell5.innerHTML=data1[i][3]; //Account Number
											var cell6=row.insertCell(1);
											cell6.innerHTML=data1[i][4];  //Customer Name
											var cell7=row.insertCell(2);
											cell7.innerHTML=data1[i][5]; //Debit
											var cell8=row.insertCell(3);
											cell8.innerHTML=data1[i][6]; //Check Number
											var cell9=row.insertCell(4);
											cell9.innerHTML=data1[i][7]; //Narration
											var cell9=row.insertCell(5);
											cell9.innerHTML=data1[i][8]; //Narration
											var cell9=row.insertCell(6);
											cell9.innerHTML=data1[i][9]; //Narration
											var cell9=row.insertCell(7);
											cell9.innerHTML=data1[i][10]; //Narration
											var cell9=row.insertCell(8);
											cell9.innerHTML=data1[i][11]; //Narration
											var cell9=row.insertCell(9);
											cell9.innerHTML=data1[i][12]; //Narration
											var cell9=row.insertCell(10);
											cell9.innerHTML=data1[i][13]; //Narration
									}
								}
							}
							var mywin=window.open("");
							var table=document.getElementById("table");
							table.style.visibility="visible";
							mywin.document.write(text); //Header File
							mywin.document.write('<hr>');
							mywin.document.write('<center><font size="4"><b>Fledge Vehicle Details</font></center><br>');
							mywin.document.write('<hr>');
							mywin.document.write('<b>Branch Code: '+bracod +'<br>');
							mywin.document.write('<b>Branch Name: '+branam +'<br>');
							mywin.document.write('<b>As on: '+dat1+'</b><br><br>');
							mywin.document.write('<center>'+table.outerHTML+'</center>');

							var table=document.getElementById("table");
							table.style.visibility="hidden";

							/* mywin.print();
							mywin.close(); */
						 } 
					}	
				}
				xmlhttp.send(null);
			}
}
//////////////////////////////////////////////////////////////////////////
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
					<font color="white" size="5">LOAN FLEDGE REPORT</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" id="form">
<table style="width:70%;background-color:gray;text-align:center"  >
<tr>
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>
<tr>
<td><font color="red">*</font>Select Date <br>
&nbsp; &nbsp; <input type="date" name="stadat"  value="<?php echo date("Y-m-d"); ?>"  style="width:180px" required></td>

<td>
<?php
echo '<font color="red">*</font>Branch Code<br>
<select name="bracod"  id="bracod" onchange="printbranchname(this.value)" style="height:30;width:180" />';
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
<td>
<font color="red">*</font>Branch Name<br>
<select name="branam" list="branam" onchange="printbracod(this.value)" style="height:30;width:180" />';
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
<img id="loaimg" />
</td>
</tr>
<tr>
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>

<!---------<tr>
<td>
<input type="radio" name="bal" value="1" checked style="transform:scale(2.5);">  &nbsp; <b>With Balance 
</td>
<td colspan="2">
<input type="radio" name="bal" value="2" style="transform:scale(2.5);" >  &nbsp; <b>Without Balance 
</td>
</tr>-------------->
<tr>
<td colspan="4" bgcolor="gray">
</td>
</tr>

<tr>
<td colspan=4><center>
<button class="btn btn-info btn-lg" style="font-size:18px;width:115px;height:45px" type="button" onclick="land()">
Land Detail</button>&nbsp;&nbsp;&nbsp;
<button class="btn btn-info btn-lg" style="font-size:18px;width:135px;height:45px" type="button" onclick="house()">
House Detail</button>&nbsp;&nbsp;&nbsp;

<button class="btn btn-info btn-lg" style="font-size:18px;width:115px;height:45px" type="button" onclick="gold()">
Gold Detail</button>&nbsp;&nbsp;&nbsp;

<button class="btn btn-info btn-lg" style="font-size:18px;width:135px;height:45px" type="button" onclick="vehicle()">
Vehicle Detail</button>
</td>
</tr>

<tr>
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>
</table>
<br>

<table  style="width:70%;background-color:gray;text-align:center"  >
<tr>
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>
<tr>
<td colspan="4" bgcolor="gray"><center><font color="black" size="5"><u>CUSTOMER  &nbsp; FLEDGE  &nbsp; DETAIL<br><br>
</td>
</tr>
<tr>
<td><font color="red">*</font> Customer ID<br>
<select  name="cusid" id="cusidlist" onchange="printname(this.value);"  style="height:30;width:180" />';
<option value=0></option></select>
</td>

<td><font color="red">*</font>Customer Name<br>
<select  name="cusnam" id="cusnamlist" onchange="printid(this.value);" style="height:30;width:360" />';
<option value=0></option></select>
</td>
</tr>
<tr>
<td colspan="4" bgcolor="gray"><br>
</td>
</tr>
<tr>
<td colspan="4" bgcolor="gray"><center><button class="btn btn-info btn-lg" style="font-size:18px;width:200px;height:45px" type="button" onclick="generate()">
Generate And Show</button><br><br>
</td>
</tr>
</table>

<table  style="width:70%;"  >
<tr>
<td colspan="4">
<br>
<center>
<button type="button" class="btn btn-info"  style="width:140px;height:45px;font-size:18px" onclick="
								var select1 = document.getElementById('cusidlist');
							select1.options.length=0;
							select1.options[select1.options.length] = new Option('',0);
							
							var select2 = document.getElementById('cusnamlist');
							select2.options.length=0;
						select2.options[select2.options.length] = new Option('',0);
							">
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;&nbsp;&nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="width:140px;height:45px;font-size:18px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
</td>
</tr>
</table>


<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table">
</table>
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table1">
</table>
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table2">
</table>
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table3">
</table>
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table4">
</table>
</form></center>
</div>
</div>
</div>
</body>
</html>