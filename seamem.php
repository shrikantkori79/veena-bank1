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
<!--<script src="bracodnam.js"></script>--->
<script src="header.js"></script>
<script src="place.txt"></script>
<script src="name&idfetch1.js"></script> <!--including printing cusnam and cusid------>
<script>
 window.onload = function(e) {
	window.history.forward(0);
	document.form.dat.focus();
};
document.onkeydown = function(e) {
	if(e.ctrlKey && (e.keyCode === 85)) {
		return false;
	}
	if(e.keyCode === 27) //Escape 
		window.open("empty.php", "blankpage");
};
var xmlhttp = newobject();
var cusidkan = new Array();
var cusnamkan;
new Array();

function printbranchname(bracod) {
	var dat = document.form.dat.value;
	document.form.mobnum.value = "";
	document.form.phonum.value = "";
	document.form.pannum.value = "";
	var stadat = "1986-01-01";
	if(xmlhttp) {
		xmlhttp.open("GET", "seabranamfetch.php?bcode=" + bracod, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				//alert(xmlhttp.responseText)
				var select1 = document.getElementById("cusid");
				select1.options.length = 0;
				select1.options[select1.options.length] = new Option("");
				var select2 = document.getElementById("cusnam");
				var list = document.getElementById("myUL");
				var listkan = document.getElementById("myULkan");
				/* select2.options.length=0;
						select2.options[select2.options.length] = new Option(""); */
				var data = xmlhttp.responseText.split("||");
				if(data[0] == "incorrect") {
					//alert("Branch Code not exist");
					document.form.bracod.value = "";
					document.form.branam.value = "";
					document.form.bracod.focus();
				} else {
					//alert(data[3]);
					cusnamkan = new Array();
					document.form.branam.value = data[0];
					var cusid = JSON.parse(data[1]);
					//Displaying Cusis and cusnam in Datalist
					for(var i = 0; i < (cusid.length); i++) {
						select1.options[select1.options.length] = new Option(cusid[i], cusid[i]);
					}
					var cusnam = JSON.parse(data[2]);
					for(var j = 0; j < (cusnam.length); j++) {
						//select2.options[select2.options.length] = new Option(cusnam[j],cusnam[j]);	
						var customername = cusnam[j];
						var entry = document.createElement('li');
						var angtag = document.createElement('a');
						angtag.innerHTML = customername;
						angtag.setAttribute('onclick', "display(this)");
						//angtag.setAttribute('onfocusout',"undis()"); 
						angtag.style.color = "black";
						entry.appendChild(angtag);
						list.appendChild(entry);
					}
					cusnamkan = JSON.parse(data[3]);
					//cusnamkan=0;
					cusidkan = JSON.parse(data[4]);
					for(var k = 0; k < (cusnamkan.length); k++) {
						//select2.options[select2.options.length] = new Option(cusnam[j],cusnam[j]);	
						var customername = cusnamkan[k];
						var entry = document.createElement('li');
						var angtag = document.createElement('a');
						angtag.innerHTML = customername;
						angtag.setAttribute('onclick', "displaykan(this)");
						//angtag.setAttribute('onfocusout',"undis()"); 
						angtag.style.color = "black";
						entry.appendChild(angtag);
						listkan.appendChild(entry);
					}
				}
			}
		}
		xmlhttp.send(null);
	}
}
////////////////////Code for the Searching for customer Name////////////////////////////
function displayname(name) {
	document.getElementById('cusnam').setAttribute('title', name);
}

function myFunction() {
	var input, filter, ul, li, a, i, txtValue;
	input = document.getElementById("cusnam");
	filter = input.value.toUpperCase();
	ul = document.getElementById("myUL");
	li = ul.getElementsByTagName("li");
	for(i = 0; i < li.length; i++) {
		a = li[i].getElementsByTagName("a")[0];
		txtValue = a.textContent || a.innerText;
		if(txtValue.toUpperCase().indexOf(filter) > -1) {
			li[i].style.display = "";
		} else {
			li[i].style.display = "none";
		}
	}
	if(input.value) document.getElementById("myUL").style.display = "block";
	else document.getElementById("myUL").style.display = "none";
}

function displaykan(onclickval) {
	var txtValue = onclickval.textContent || onclickval.innerText;
	document.getElementById('cusnamkan').value = txtValue;
	document.getElementById('cusnamkan').focus();
}

function displaynamekan(name) {
	document.getElementById('cusnamkan').setAttribute('title', name);
}

function myFunctionkan() {
	var input, filter, ul, li, a, i, txtValue;
	input = document.getElementById("cusnamkan");
	filter = input.value.toUpperCase();
	ul = document.getElementById("myULkan");
	li = ul.getElementsByTagName("li");
	for(i = 0; i < li.length; i++) {
		a = li[i].getElementsByTagName("a")[0];
		txtValue = a.textContent || a.innerText;
		if(txtValue.toUpperCase().indexOf(filter) > -1) {
			li[i].style.display = "";
		} else {
			li[i].style.display = "none";
		}
	}
	if(input.value) document.getElementById("myULkan").style.display = "block";
	else document.getElementById("myULkan").style.display = "none";
}

function display(onclickval) {
	var txtValue = onclickval.textContent || onclickval.innerText;
	document.getElementById('cusnam').value = txtValue;
	document.getElementById('cusnam').focus();
}

function undis() {
	if(document.getElementById("cusid").value) document.getElementById("myUL").style.display = "none";
	document.getElementById("myULkan").style.display = "none";
}

/////////////////////////////////////////////////////////////////////////////////////////
function printbracod(branam) {
	var dat = document.form.dat.value;
	var stadat = "1986-01-01";
	var xmlhttp = newobject();
	document.form.mobnum.value = "";
	document.form.phonum.value = "";
	if(xmlhttp) {
		xmlhttp.open("GET", "seabracodefetch.php?branam=" + branam, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				var select1 = document.getElementById("cusid");
				select1.options.length = 0;
				select1.options[select1.options.length] = new Option("");
				var select2 = document.getElementById("cusnam");
				var list = document.getElementById("myUL");
				var listkan = document.getElementById("myULkan");
				//alert(xmlhttp.responseText)
				var data = xmlhttp.responseText.split("||");
				if(data[0] == "incorrect") {
					//alert("Branch Name not exist");
					document.form.bracod.value = "";
					document.form.branam.value = "";
					document.form.bracod.focus();
				} else {
					cusnamkan = new Array();
					document.form.bracod.value = data[0];
					var cusid = JSON.parse(data[1]);
					//Displaying Cusis and cusnam in Datalist
					for(var i = 0; i < (cusid.length); i++) {
						select1.options[select1.options.length] = new Option(cusid[i], cusid[i]);
					}
					var cusnam = JSON.parse(data[2]);
					for(var j = 0; j < (cusnam.length); j++) {
						//select2.options[select2.options.length] = new Option(cusnam[j]);
						var customername = cusnam[j];
						var entry = document.createElement('li');
						var angtag = document.createElement('a');
						angtag.innerHTML = customername;
						angtag.setAttribute('onclick', "display(this)");
						//angtag.setAttribute('onfocusout',"undis()"); 
						angtag.style.color = "black";
						entry.appendChild(angtag);
						list.appendChild(entry);
					}
					cusnamkan = JSON.parse(data[3]);
					//cusnamkan=0;
					cusidkan = JSON.parse(data[4]);
					for(var k = 0; k < (cusnamkan.length); k++) {
						//select2.options[select2.options.length] = new Option(cusnam[j],cusnam[j]);	
						var customername = cusnamkan[k];
						var entry = document.createElement('li');
						var angtag = document.createElement('a');
						angtag.innerHTML = customername;
						angtag.setAttribute('onclick', "display(this)");
						//angtag.setAttribute('onfocusout',"undis()"); 
						angtag.style.color = "black";
						entry.appendChild(angtag);
						listkan.appendChild(entry);
					}
				}
			}
		}
		xmlhttp.send(null);
	}
}

/* function printsearch(searchname)
{
	var bracod=document.form.bracod.value;
	if(xmlhttp && bracod)
			{ 
				 xmlhttp.open("GET","searchname.php?searchname="+searchname+"&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{	
						var select2 = document.getElementById("cusnam");
						select2.options.length=0;
						select2.options[select2.options.length] = new Option("");
					    var data=xmlhttp.responseText;
						var cusnam=JSON.parse(data);
						//Displaying Cusis and cusnam in Datalist
							for(var j=0;j<(cusnam.length);j++)
							{
								select2.options[select2.options.length] = new Option(cusnam[j]);
							}
							//document.getElementById("cusnam").focus();
					}	
				}
				xmlhttp.send(null);
			}
} */
function printidkan(cusnam) {
	for(var k = 0; k < (cusnamkan.length); k++) {
		if(cusnam == cusnamkan[k]) {
			document.form.cusid.value = cusidkan[k];
			break;
		}
	}
}

function printmobno(cusid) {
	var bracod = document.form.bracod.value;
	if(xmlhttp && cusid && bracod) {
		xmlhttp.open("GET", "sermemdet.php?cusid=" + cusid + "&bracod=" + bracod, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				if(xmlhttp.responseText) {
					var data = xmlhttp.responseText.split("||");
					document.form.mobnum.value = data[0];
					document.form.phonum.value = data[1];
					document.form.pannum.value = data[2];
				}
			}
		}
		xmlhttp.send(null);
	}
}

function showphoto() {
	var cusid = document.form.cusid.value;
	var bracod = document.form.bracod.value;
	if(xmlhttp && cusid && bracod) {
		xmlhttp.open("GET", "showphoto.php?cusid=" + cusid + "&bracod=" + bracod, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
				if(xmlhttp.responseText) {
					//alert(xmlhttp.responseText)
					var data = xmlhttp.responseText.split("||");
					document.getElementById("pics").src = data[0];
					document.getElementById("sig").src = data[1];
				}
			}
		}
		xmlhttp.send(null);
	}
}
/* function showdetail()
{
	var cusid=document.form.cusid.value;
	var bracod=document.form.bracod.value;
	var dat=document.form.dat.value;
	if(xmlhttp && cusid && bracod)
			{ 
				 xmlhttp.open("GET","showdetail.php?cusid="+cusid+"&bracod="+bracod
				 +"&dat="+dat,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	//alert(xmlhttp.responseText);
				       if(xmlhttp.responseText)
					   {
						   ////Clearing A Both Textbox
						   document.form.cusdepdet.value="";
						    document.form.cusloadet.value="";
							
						   var data=xmlhttp.responseText.split("||");
						   //alert(data[0]);
						   /////////////////////////Share////////////////////////////////
						   var str1="================================"+
						   "SHARE DETAIL=============================.";
							document.getElementById('cusdepdet').style.fontWeight='bold';
							document.form.cusloadet.style.fontWeight='bold';
							 document.form.cusdepdet.value=str1;
							var shabal=0;
						   if(!(data[0]==0))
						   {
							   var share=JSON.parse(data[0]);
							   
							   //alert(share[0][0].length)
							   for(var i=0;i<(share.length);i++)
							   {
								   shabal=shabal+Math.round(Number(share[i][2]));
									document.form.cusdepdet.value=document.form.cusdepdet.value+
									"\n"+(i+1)+"]"+"Share Name: "+share[i][1]+
									",   Share No: "+share[i][0]+",   Bal: "+Math.round(share[i][2])+"   "+share[i][3]+".";
							   }  
						   }
						   document.form.cusdepdet.value=document.form.cusdepdet.value+
						   " \n                                                        "+
						   "                                                             "+
						   "   Share Total Balance: "+shabal+"..";
						   
						   //////////////////////////SB////////////////////////////////
						   var str2="\n\n================================"+
						   "DEPOSIT DETAIL===========================.";
							 document.form.cusdepdet.value=document.form.cusdepdet.value+str2;
							var sbbal=0;
							if(!(data[1]==0))
						   {
							   var sb=JSON.parse(data[1]);
							  
							   for(var i=0;i<sb.length;i++)
							   {
								   sbbal=sbbal+Math.round(Number(sb[i][2]));
									document.form.cusdepdet.value=document.form.cusdepdet.value+
								"\n"+(i+1)+"]"+"SB Name: "+sb[i][0]+
									",   Accont No: "+sb[i][1]+",   Bal: "+Math.round(sb[i][2])+"   "+sb[i][3]+".";
							   }  
						   }
							document.form.cusdepdet.value=document.form.cusdepdet.value+
						   " \n                                                        "+
						   "                                                             "+
						   "   SB Total Balance: "+sbbal+"\n..";	
							////////////////////////TD//////////////////////////////////////
							 
							 var tdbal=0;
							if(!(data[2]==0))
						   {
							   var str3="\n----------------------------------TD-----------------------------------.";
							 document.form.cusdepdet.value=document.form.cusdepdet.value+str3;
							   var td=JSON.parse(data[2]);
							  
							   for(var i=0;i<td.length;i++)
							   {
								   tdbal=tdbal+Number(td[i][2]);
									document.form.cusdepdet.value=document.form.cusdepdet.value+
									"\n"+(i+1)+"]"+"TD Name: "+td[i][0]+
									",   Accont No: "+td[i][1]+",   Certficate No: "+td[i][2]+ 
									",   Deposit Amt: "+Math.round(td[i][3])+
									"  "+td[i][5]+",  "+td[i][6]+"\n.";
							   }  
						   document.form.cusdepdet.value=document.form.cusdepdet.value+
						   " \n                                                        "+
						   "                                                             "+
						   "   TD Total Balance: "+Math.round(data[9])+"\n..";
						   }
						////////////////////////FD//////////////////////////////////////
						
							 var fdbal=0;
							if(!(data[3]==0))
						   {
							   var str3="\n----------------------------------FD-----------------------------------.";
							 document.form.cusdepdet.value=document.form.cusdepdet.value+str3;
							   var fd=JSON.parse(data[3]);
							  
							   for(var i=0;i<fd.length;i++)
							   {
								   tdbal=tdbal+Number(fd[i][2]);
									document.form.cusdepdet.value=document.form.cusdepdet.value+
									"\n"+(i+1)+"]"+"FD Name: "+fd[i][0]+
									",   Accont No: "+fd[i][1]+",   Certficate No: "+fd[i][2]+ 
									",   Provision Amt: "+Math.round(fd[i][7])+
									"  "+fd[i][3]+",  "+fd[i][4]+"\n.";
							   }
								document.form.cusdepdet.value=document.form.cusdepdet.value+
						   " \n                                                        "+
						   "                                                             "+
						   "   FD Total Balance: "+Math.round(data[10])+"\n..";							   
						   } 
						////////////////////////RD//////////////////////////////////////
						
							 var rdbal=0;
							if(!(data[4]==0))
						   {
							   var str3="\n----------------------------------RD-----------------------------------.";
							 document.form.cusdepdet.value=document.form.cusdepdet.value+str3;
							   var rd=JSON.parse(data[4]);
							  
							   for(var i=0;i<rd.length;i++)
							   {
								   rdbal=rdbal+Number(rd[i][2]);
									document.form.cusdepdet.value=document.form.cusdepdet.value+
									"\n"+(i+1)+"]"+"RD Name: "+rd[i][0]+
									",   Accont No: "+rd[i][1]+",   Agent No: "+rd[i][2]+ 
									",   Certficate No: "+rd[i][3]+
									", Installment Type: "+rd[i][8]+", Installment Amt: "+rd[i][9]+
									", Bal: "+Math.round(rd[i][10])+
									"  "+rd[i][4]+",  "+rd[i][5]+"\n.";
							   } 
							document.form.cusdepdet.value=document.form.cusdepdet.value+
						   " \n                                                        "+
						   "                                                             "+
						   "   RD Total Balance: "+Math.round(data[11])+"\n..";							   
						   }
						////////////////////////PIGMY//////////////////////////////////////
						
							 var pigbal=0;
							if(!(data[5]==0))
						   {
							   var str3="\n------------------------------Pigmy-----------------------------------.";
							 document.form.cusdepdet.value=document.form.cusdepdet.value+str3;
							   var pig=JSON.parse(data[5]);
							  
							   for(var i=0;i<pig.length;i++)
							   {
								   pigbal=pigbal+Number(pig[i][2]);
									document.form.cusdepdet.value=document.form.cusdepdet.value+
									"\n"+(i+1)+"]"+"Pigmy Name: "+pig[i][0]+
									",   Accont No: "+pig[i][1]+",   Agent No: "+pig[i][2]+ 
									", "+pig[i][3]+
									"  "+pig[i][4]+",  "+pig[i][5]+"\n.";
							   }
								document.form.cusdepdet.value=document.form.cusdepdet.value+
						   " \n                                                        "+
						   "                                                             "+
						   "   Pigmy Total Balance: "+Math.round(data[12])+"\n..";
						   }
							var str4="\n\n========================"+
						   "DEPOSIT MATURITY DETAIL========================.";
							 document.form.cusdepdet.value=document.form.cusdepdet.value+str4;
							
							 var tdbal=0;
							if(!(data[2]==0) )
						   {

							   var td=JSON.parse(data[2]);
							   if(td[0][7])
							   {
								   var str3="\n----------------------------------TD-----------------------------------.";
							 document.form.cusdepdet.value=document.form.cusdepdet.value+str3;
							   }
							   //alert(td[i][7])
							  var t=0;
							   for(var i=0;i<td.length;i++)
							   {
								   if((td[i][7])&& (td[i][8]))
								{
								   tdbal=tdbal+Number(td[i][2]);
									document.form.cusdepdet.value=document.form.cusdepdet.value+
									"\n"+(t+1)+"]"+"TD Name: "+td[i][0]+
									",   Accont No: "+td[i][1]+",   Certficate No: "+td[i][2]+ 
									",  "+td[i][7]+",  "+td[i][8]+"\n..";
									t++;
								}
							  }							   
						   }
						   
							 var fdbal=0;
							if(!(data[3]==0) )
						   {
							   
							   var fd=JSON.parse(data[3]);
							   if(fd[0][5])
							   {
								   var str3="\n----------------------------------FD-----------------------------------.";
							 document.form.cusdepdet.value=document.form.cusdepdet.value+str3;
							   }
							   //alert(td[i][7])
							  var t=0;
							   for(var i=0;i<fd.length;i++)
							   {
								   if((fd[i][5])&& (fd[i][6]))
								{
								   fdbal=fdbal+Number(fd[i][2]);
									document.form.cusdepdet.value=document.form.cusdepdet.value+
									"\n"+(t+1)+"]"+"FD Name: "+fd[i][0]+
									",   Accont No: "+fd[i][1]+",   Certficate No: "+fd[i][2]+ 
									",  "+fd[i][5]+",  "+fd[i][6]+"\n..";
									t++;
								}
							  }							   
						   }
						 
							 var rdbal=0;
							if(!(data[4]==0) )
						   {
							    
							   var rd=JSON.parse(data[4]);
							   //alert(td[i][7])
							   if(rd[0][6])
							   {
								   var str3="\n----------------------------------RD-----------------------------------.";
							 document.form.cusdepdet.value=document.form.cusdepdet.value+str3;
							   }
							  var t=0;
							   for(var i=0;i<rd.length;i++)
							   {
								   if((rd[i][6])&& (rd[i][7]))
								{
								   rdbal=rdbal+Number(rd[i][2]);
									document.form.cusdepdet.value=document.form.cusdepdet.value+
									"\n"+(t+1)+"]"+"RD Name: "+rd[i][0]+
									",   Accont No: "+rd[i][1]+",   Certficate No: "+rd[i][2]+ 
									",  "+rd[i][6]+",  "+rd[i][7]+"\n..";
									t++;
								}
							  }							   
						   }
						   
							 var pigbal=0;
							if(!(data[5]==0) )
						   {
							   var pig=JSON.parse(data[5]);
							   //alert(td[i][7])
							   if(pig[0][5])
							   {
								   var str3="\n-----------------------------Pigmy-----------------------------------.";
							 document.form.cusdepdet.value=document.form.cusdepdet.value+str3;
							   }
							  var t=0;
							   for(var i=0;i<pig.length;i++)
							   {
								   if((pig[i][5]))
								{
								   pigbal=pigbal+Number(pig[i][2]);
									document.form.cusdepdet.value=document.form.cusdepdet.value+
									"\n"+(t+1)+"]"+"Pigmy Name: "+pig[i][0]+
									",   Accont No: "+pig[i][1]+",   Certficate No: "+pig[i][2]+ 
									",  "+pig[i][6]+"\n..";
									t++;
								}
							  }							   
						   }
						   
						   
//////////////////////////////////LOAN DETAIL//////////////////////////////////////////////
								
								var str1=".============================"+
						   "LOAN DETAIL==================================.";
							document.getElementById('cusloadet').style.fontWeight='bold';
							 document.form.cusloadet.value=str1;
						   if(!(data[6]==0))
						   {
							   var insloa=JSON.parse(data[6]);
							   
							   //alert(share[0][0].length)
							   for(var i=0;i<(insloa.length);i++)
							   {
									document.form.cusloadet.value=document.form.cusloadet.value+
									"\n"+(i+1)+"]"+"Loan Name: "+insloa[i][0]+
									",   Loan No: "+insloa[i][1]+",   Loan Bal: "+Math.round(insloa[i][2])+".";
							   }  
						   }
						   if(!(data[7]==0))
						   {
							   var noninsloa=JSON.parse(data[7]);
							   
							   //alert(share[0][0].length)
							   for(var j=0;j<(noninsloa.length);j++)
							   {
									document.form.cusloadet.value=document.form.cusloadet.value+
									"\n"+(j+1+i)+"]"+"Loan Name: "+noninsloa[j][0]+
									",   Loan No: "+noninsloa[j][1]+",   Loan Bal: "+Math.round(noninsloa[j][7])+".";
							   }  
						   }
						   if(!(data[8]==0))
						   {
							   var deploa=JSON.parse(data[8]);
							   
							   //alert(share[0][0].length)
							   for(var k=0;k<(deploa.length);k++)
							   {
									document.form.cusloadet.value=document.form.cusloadet.value+
									"\n"+(j+2+k)+"]"+"Loan Name: "+deploa[k][0]+
									",   Loan No: "+deploa[k][1]+",   Loan Bal: "+Math.round(deploa[k][11])+",   Acc No: "+deploa[k][7]
									+",   Cert No: "+deploa[k][8]+",   Age No: "+deploa[k][9]+".";
							   }  
						   }
						 
						   var str2="\n\n.==========================="+
						   "LOAN DEFAULTOR DETAIL======================.";
							document.getElementById('cusloadet').style.fontWeight='bold';
							 document.form.cusloadet.value=document.form.cusloadet.value+str2;
		
///////////////////////////////////LOAN DEFAULTER DETAIL//////////////////////////////////////////////
//////////////1.Installment Loan Defaulter////////////////////////////////////
var defamt2=new Array();
if(!(data[6]==0))
{
	var insloa=JSON.parse(data[6]);
	for(var i=0;i<(insloa.length);i++)
	{
		var sanamo=Number(insloa[i][6]);
		var noofins=Number(insloa[i][7]);
		var instyp=Number(insloa[i][8]);
		var insdays=Number(insloa[i][12]);
		var noofgap=Number(insloa[i][13]);
		var insamo=Number(Math.round(sanamo/noofins));
		var panamo=0;
		var bal=Number(insloa[i][2]);
		var intdat2=new Date(insloa[i][10]);
		var totloapaid=Number(insloa[i][11]);
		var defamo1=0;
		 defamt2[i]=0;
						for(var j=1;j<=(noofins+noofgap);j++)
							{
								var mydate=new Date(insloa[i][9]);
								if(instyp==2)
								{
									var date=mydate.getUTCDate();
									var day=insdays;
									mydate.setUTCDate(date+day*j);
								}
								else if(instyp==0.5)
								{
									var date=mydate.getUTCDate();
									mydate.setUTCDate(date+15*j);
								}
								else
								{
									var date=mydate.getUTCDate();
									var month=mydate.getUTCMonth();
									var year=mydate.getUTCFullYear();
									if(instyp==12)
									{
										if(month==1 && (year%4==0))
										{
											var da=mydate.getUTCDate();
											mydate.setUTCMonth(month+(instyp*j));
											var ye=mydate.getUTCFullYear();
											//alert(da)
											if(!(ye%4==0) && da==29)
											{
												mydate.setUTCDate(da-1);
												mydate.setUTCMonth(1);
											}
											else
											mydate.setUTCDate(da);
										}
										else
										{
											mydate.setUTCFullYear(year+j);
										}
									}
									else
									{
										var da1=mydate.getUTCDate();
										if(da1==31)
										{
											mydate.setUTCDate(da1-3);
											mydate.setUTCMonth(month+(instyp*j));
											var mon=mydate.getUTCMonth();
											var yea=mydate.getUTCFullYear();
											if(mon==0)
												mydate.setUTCDate(31);
											else if(mon==1)
											{
												if(yea%4==0)
												mydate.setUTCDate(29);
											    else
												mydate.setUTCDate(28);	
											}
											else if(mon==2)
												mydate.setUTCDate(31);
											else if(mon==3)
												mydate.setUTCDate(30);
											else if(mon==4)
												mydate.setUTCDate(31);
											else if(mon==5)
												mydate.setUTCDate(30);
											else if(mon==6)
												mydate.setUTCDate(31);
											else if(mon==7)
												mydate.setUTCDate(31);
											else if(mon==8)
												mydate.setUTCDate(30);
											else if(mon==9)
												mydate.setUTCDate(31);
											else if(mon==10)
												mydate.setUTCDate(30);
											else if(mon==11)
												mydate.setUTCDate(31);
										   }
									   else if(da1==30 || da1==29)
									   {
										   mydate.setUTCDate(da1-3);
											mydate.setUTCMonth(month+(instyp*j));
											var mon=mydate.getUTCMonth();
										   if(mon==1)
											{
												var yea=mydate.getUTCFullYear();
												if(yea%4==0)
												var date1=mydate.setUTCDate(29);
											    else
												var date1=mydate.setUTCDate(28);	
											}
											else
											mydate.setUTCDate(da1);	
									   }
									   else
										   mydate.setUTCMonth(month+(instyp*j));
												
										}
										
									}
								var insdat=mydate.toISOString().split('T')[0];
								var insdat1=new Date(insdat);
								var insamo1;
								if(j==(noofins+noofgap))
								{
									var lasinsamo=insamo+(sanamo-(insamo*noofins));
									insamo1=lasinsamo;
								}
								else
								{
									insamo1=insamo;
								}
							//Last Int Date
								var day=0;
								var intdat=new Date(document.form.dat.value);
								if(insdat1<=intdat2)
								{
									if(intdat>intdat2)
									day=Math.round((intdat-intdat2)/(1000*60*60*24));	
								}
								else 
								{
									if(insdat1<intdat)
									day=Math.round((intdat-insdat1)/(1000*60*60*24));
								}
								//////////If noofgap///////////
								if(j<=noofgap)
								{
									day=0;
									insamo1=0;
								}
								///////////////////////////
								var newbal;
								if(totloapaid>=insamo1)
								{
									totloapaid=totloapaid-insamo1;
									newbal=0;
								}
								else 
								{
									newbal=insamo1-totloapaid;
									totloapaid=0;
								}
								//////////If noofgap///////////
								if(j<=noofgap)
								{
									newbal=0;
								}
								///////////////////////////
								//if defaulter date equal to defualter list date
								var days=Math.round((intdat-insdat1)/(1000*60*60*24));
								//if(day>0 || days==0 )
								if(intdat>=insdat1 && newbal>0)
									defamo1=defamo1+newbal;
							}
							//alert(i+"="+defamo1)
							defamt2[i]=Math.round(defamo1);
							if(defamo1>0)
							{
								document.form.cusloadet.value=document.form.cusloadet.value+
									"\n"+(i+1)+"]"+"Loan Name: "+insloa[i][0]+
									",   Loan No: "+insloa[i][1]+",  Default Amount: "+defamo1+".\n";
							}
	}
}
//////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////2.Non-Installment Loan Defaulter////////////////////////////////////
var defamt=new Array();
if(!(data[7]==0))
{
	var noninsloa=JSON.parse(data[7]);
	if(!(data[13]==1))
	var data2=JSON.parse(data[13]); ///Withdraw Transactions
	else
	var data2=0;
	for(var k=0;k<(noninsloa.length);k++)
	{
		var stadat=new Date(document.form.dat.value);
				var sanamo=Number(noninsloa[k][2]);  //Total Sanction Amt
				var totwitamt=Number(noninsloa[k][6]);  //Total withdrawal amt
				var loabal=Number(noninsloa[k][7]); //Baltopay or Defaulter Amt
				var bal=Number(noninsloa[k][8]); //Total Loan Paid
				var loanum=noninsloa[k][1];  //loan number
				 var totintamo=0;
				var totpanintamo=0;
				var defamount=0;
				 defamt[k]=0;
				 for(var i=0;i<data2.length;i++)
						{
							if(noninsloa[k][1]==data2[i][1])
							{
								var newbal=0;
								if(bal>=Number(data2[i][5]))
								{
									bal=bal-Number(data2[i][5]);
									newbal=0;
								}
								else 
								{
									newbal=Number(data2[i][5])-bal;
									bal=0;
								}
								var witdat=new Date(data2[i][3]);
								
								var intdat=new Date(document.form.dat.value);
								var norday=0;
								if(intdat>witdat)
								 norday=Math.round((intdat-witdat)/(1000*60*60*24));
							 //alert(norday)
								var intamo=((Number(newbal)*norday*Number(data2[i][17]))/36500).toFixed(2);
								totintamo=totintamo+Number(intamo);
								var duedat=new Date(data2[i][4]);
								var panday;
								
								if(intdat>duedat)
								{
									panday=Math.round((intdat-duedat)/(1000*60*60*24));
									defamount=defamount+newbal;
								}
							    else
									panday=0;
								var panintamo=((Number(newbal)*panday*Number(data2[i][10]))/36500).toFixed(2);
								totpanintamo=totpanintamo+Number(panintamo);
							}
						}//Inner For loop
						 //intamo1[k]=Math.round(totintamo);
						//panamo[k]=Math.round(totpanintamo); 
						defamt[k]=Math.round(defamount);
						if(defamount>0)
							{
								document.form.cusloadet.value=document.form.cusloadet.value+
									"\n"+(k+1)+"]"+"Loan Name: "+noninsloa[k][0]+
									",   Loan No: "+noninsloa[k][1]+",  Default Amount: "+Math.round(defamount)+".\n";
							}
	}
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////3.Deposit Loan Defaulter////////////////////////////////////						   
var defamt1=new Array();
if(!(data[8]==0))
{
	var deploa=JSON.parse(data[8]);
	if(!(data[14]==1))
	var data2=JSON.parse(data[14]); ///Withdraw Transactions
	else
	var data2=0;
	for(var k=0;k<(deploa.length);k++)
	{
		var stadat=new Date(document.form.dat.value);
				var sanamo=Number(deploa[k][2]);  //Total Sanction Amt
				var totwitamt=Number(deploa[k][10]);  //Total withdrawal amt
				var loabal=Number(deploa[k][11]); //Baltopay or Defaulter Amt
				var bal=Number(deploa[k][12]); //Total Loan Paid
				var loanum=deploa[k][1];  //loan number
				 var totintamo=0;
				var totpanintamo=0;
				var defamount=0;
				 defamt1[k]=0;
				 for(var i=0;i<data2.length;i++)
						{
							if(deploa[k][1]==data2[i][1])
							{
								var newbal=0;
								if(bal>=Number(data2[i][5]))
								{
									bal=bal-Number(data2[i][5]);
									newbal=0;
								}
								else 
								{
									newbal=Number(data2[i][5])-bal;
									bal=0;
								}
								var witdat=new Date(data2[i][3]);
								
								var intdat=new Date(document.form.dat.value);
								var norday=0;
								if(intdat>witdat)
								 norday=Math.round((intdat-witdat)/(1000*60*60*24));
							 //alert(norday)
								var intamo=((Number(newbal)*norday*Number(data2[i][17]))/36500).toFixed(2);
								totintamo=totintamo+Number(intamo);
								var duedat=new Date(data2[i][4]);
								var panday;
								
								if(intdat>duedat)
								{
									panday=Math.round((intdat-duedat)/(1000*60*60*24));
									defamount=defamount+newbal;
								}
							    else
									panday=0;
								var panintamo=((Number(newbal)*panday*Number(data2[i][10]))/36500).toFixed(2);
								totpanintamo=totpanintamo+Number(panintamo);
							}
						}//Inner For loop
						 // intamo1[k]=Math.round(totintamo);
						//panamo[k]=Math.round(totpanintamo);
						defamt1[k]=Math.round(defamount);
						if(defamount>0)
							{
								document.form.cusloadet.value=document.form.cusloadet.value+
									"\n"+(k+1)+"]"+"Loan Name: "+deploa[k][0]+
									",   Loan No: "+deploa[k][1]+",  Default Amount: "+Math.round(defamount)+".\n";
							}
	}
}
/////////////////////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////Surety Loan Detail////////////////////////////
// var str3="\n\n============================"+
						  // "SURITY FOR LOANS DETAIL======================";
							//document.getElementById('cusloadet').style.fontWeight='bold';
							// document.form.cusloadet.value=document.form.cusloadet.value+str3;
							// if(!(data[6]==0))
						   //{
							  // var insloa=JSON.parse(data[6]);
							   
							   //alert(share[0][0].length)
							   //for(var i=0;i<(insloa.length);i++)
							  // {
								//	document.form.cusloadet.value=document.form.cusloadet.value+
								//	"\n"+(i+1)+"]"+"Loan Name: "+insloa[i][0]+
								//	",   Surity Loan No: "+insloa[i][1]+", Loner Name: "+document.form.cusnam.value+
								//	",   Loan Bal: "+insloa[i][2];
							 //  }  
						 //  }
						   //alert(data[6])
							// if(!(data[7]==0))
						  // {
							 //  var noninsloa=JSON.parse(data[7]);
							   //alert(share[0][0].length)
							 //  for(var j=0;j<(noninsloa.length);j++)
							 //  {
								//	document.form.cusloadet.value=document.form.cusloadet.value+
								//	"\n"+(j+i+1)+"]"+"Loan Name: "+noninsloa[j][0]+
								//	",   Loan No: "+noninsloa[j][1]+", Loner Name: "+document.form.cusnam.value+
								//	",   Loan Bal: "+noninsloa[j][7];
							   //}  
						   //}
						   //if(!(data[8]==0))
						  // {
							//   var deploa=JSON.parse(data[8]);
							   
							   //alert(share[0][0].length)
							  // for(var k=0;k<(deploa.length);k++)
							  // {
								//	document.form.cusloadet.value=document.form.cusloadet.value+
								//	"\n"+(j+k+2)+"]"+"Loan Name: "+deploa[k][0]+
								//	",   Loan No: "+deploa[k][1]+", Loner Name: "+document.form.cusnam.value+
								//	",   Loan Bal: "+deploa[k][11];
							  // }  
						  // } 
						   
							 var str4="\n\n.============================="+
						   "SURITY NAMES=============================.";
						   document.getElementById('cusloadet').style.fontWeight='bold';
							 document.form.cusloadet.value=document.form.cusloadet.value+str4;
							if(!(data[6]==0))
						   {
							   var insloa=JSON.parse(data[6]);
							   for(var i=0;i<(insloa.length);i++)
							   {
								   //if(defamt2[i]>0)
								 // { 
									document.form.cusloadet.value=document.form.cusloadet.value+
									"\n"+(i+1)+"]"+"Loan Name: "+insloa[i][0]+
									",   Loan No: "+insloa[i][1]+".\n Surity1: "+insloa[i][3]+
									".\n Surity2: "+insloa[i][4]+".\n Surity3: "+insloa[i][5]+".\n";
								  //}
							   }  
						   }
						   if(!(data[7]==0))
						   {
							   var noninsloa=JSON.parse(data[7]);
							   for(var j=0;j<(noninsloa.length);j++)
							   {
								  //if(defamt[j]>0)
								 // {
									document.form.cusloadet.value=document.form.cusloadet.value+
									"\n"+(j+i+1)+"]"+"Loan Name: "+noninsloa[j][0]+
									",   Loan No: "+noninsloa[j][1]+".\n Surity1: "+noninsloa[j][3]+
									".\n Surity2: "+noninsloa[j][4]+".\n Surity3: "+noninsloa[j][5]+".\n";
								  //}
							   }  
						   }
						   if(!(data[8]==0))
						   {
							   var deploa=JSON.parse(data[8]);
							   for(var k=0;k<(deploa.length);k++)
							   {
								  //if(defamt1[k]>0)
								  //{ 
									document.form.cusloadet.value=document.form.cusloadet.value+
									"\n"+(j+k+2)+"]"+"Loan Name: "+deploa[k][0]+
									",   Loan No: "+deploa[k][1]+".\n Surity1: "+deploa[k][3]+
									".\n Surity2: "+deploa[k][4]+".\n Surity3: "+deploa[k][5]+".\n";
								  //}
							   }  
						   }
						 ///////////////////////////////////////////////////////////////////////////  
						    var str3="\n\n.============================"+
						   "SURITY FOR LOANS DETAIL======================.";
							document.getElementById('cusloadet').style.fontWeight='bold';
							 document.form.cusloadet.value=document.form.cusloadet.value+str3;
						   if(!(data[15]==1))
						   {
							   //alert(data[15])
							   var sur=JSON.parse(data[15]);
							   for(var i=0;i<(sur.length);i++)
							   {
									document.form.cusloadet.value=document.form.cusloadet.value+
									"\n"+(i+1)+"]"+"Loan Name: "+sur[i][0]+",   Loan No: "+sur[i][1]+
									",   Customer Id: "+sur[i][2]+",   Loaner Name: "+sur[i][3]+",   Loan Bal: "+Math.round(sur[i][4])+".";
							   }  
						   }
					   }
					}
				}
				xmlhttp.send(null);
			}
} */

function showdetail(type) {
	var cusid = document.form.cusid.value;
	var bracod = document.form.bracod.value;
	var dat = document.form.dat.value;
	if(xmlhttp && cusid && bracod) {
		xmlhttp.open("GET", "showdetail.php?cusid=" + cusid + "&bracod=" + bracod + "&dat=" + dat, true);
		xmlhttp.onreadystatechange = function() {
			if(xmlhttp.readyState == 4 && xmlhttp.status == 200) { //alert(xmlhttp.responseText);
				if(xmlhttp.responseText) {
					////Clearing A Both Textbox
					document.form.cusdepdet.value = "";
					document.form.cusloadet.value = "";
					var data = xmlhttp.responseText.split("||");
					//alert(data[0]);
					/////////////////////////Share////////////////////////////////
					var str1 = "================================" + "SHARE DETAIL=============================.";
					document.getElementById('cusdepdet').style.fontWeight = 'bold';
					document.form.cusloadet.style.fontWeight = 'bold';
					document.form.cusdepdet.value = str1;
					var shabal = 0;
					if(!(data[0] == 0)) {
						var share = JSON.parse(data[0]);
						//alert(share[0][0].length)
						for(var i = 0; i < (share.length); i++) {
							shabal = shabal + Math.round(Number(share[i][2]));
							document.form.cusdepdet.value = document.form.cusdepdet.value + "\n" + (i + 1) + "]" + "Share Name: " + share[i][1] + ",   Share No: " + share[i][0] + ",   Bal: " + Math.round(share[i][2]) + "   " + share[i][3] + ".";
						}
					}
					document.form.cusdepdet.value = document.form.cusdepdet.value + " \n                                                        " + "                                                             " + "   Share Total Balance: " + shabal + "..";
					//////////////////////////SB////////////////////////////////
					var str2 = "\n\n================================" + "DEPOSIT DETAIL===========================.";
					document.form.cusdepdet.value = document.form.cusdepdet.value + str2;
					var sbbal = 0;
					if(!(data[1] == 0)) {
						var sb = JSON.parse(data[1]);
						for(var i = 0; i < sb.length; i++) {
							sbbal = sbbal + Math.round(Number(sb[i][2]));
							document.form.cusdepdet.value = document.form.cusdepdet.value + "\n" + (i + 1) + "]" + "SB Name: " + sb[i][0] + ",   Accont No: " + sb[i][1] + ",   Bal: " + Math.round(sb[i][2]) + "   " + sb[i][3] + ".";
						}
					}
					document.form.cusdepdet.value = document.form.cusdepdet.value + " \n                                                        " + "                                                             " + "   SB Total Balance: " + sbbal + "\n..";
					////////////////////////TD//////////////////////////////////////
					var tdbal = 0;
					if(!(data[2] == 0)) {
						var str3 = "\n----------------------------------TD-----------------------------------.";
						document.form.cusdepdet.value = document.form.cusdepdet.value + str3;
						var td = JSON.parse(data[2]);
						for(var i = 0; i < td.length; i++) {
							tdbal = tdbal + Number(td[i][2]);
							document.form.cusdepdet.value = document.form.cusdepdet.value + "\n" + (i + 1) + "]" + "TD Name: " + td[i][0] + ",   Accont No: " + td[i][1] + ",   Certficate No: " + td[i][2] + ",   Deposit Amt: " + Math.round(td[i][3]) + "  " + td[i][5] + ",  " + td[i][6] + "\n.";
						}
						document.form.cusdepdet.value = document.form.cusdepdet.value + " \n                                                        " + "                                                             " + "   TD Total Balance: " + Math.round(data[9]) + "\n..";
					}
					////////////////////////FD//////////////////////////////////////
					var fdbal = 0;
					if(!(data[3] == 0)) {
						var str3 = "\n----------------------------------FD-----------------------------------.";
						document.form.cusdepdet.value = document.form.cusdepdet.value + str3;
						var fd = JSON.parse(data[3]);
						for(var i = 0; i < fd.length; i++) {
							tdbal = tdbal + Number(fd[i][2]);
							document.form.cusdepdet.value = document.form.cusdepdet.value + "\n" + (i + 1) + "]" + "FD Name: " + fd[i][0] + ",   Accont No: " + fd[i][1] + ",   Certficate No: " + fd[i][2] + ",   Provision Amt: " + Math.round(fd[i][7]) + "  " + fd[i][3] + ",  " + fd[i][4] + "\n.";
						}
						document.form.cusdepdet.value = document.form.cusdepdet.value + " \n                                                        " + "                                                             " + "   FD Total Balance: " + Math.round(data[10]) + "\n..";
					}
					////////////////////////RD//////////////////////////////////////
					var rdbal = 0;
					if(!(data[4] == 0)) {
						var str3 = "\n----------------------------------RD-----------------------------------.";
						document.form.cusdepdet.value = document.form.cusdepdet.value + str3;
						var rd = JSON.parse(data[4]);
						for(var i = 0; i < rd.length; i++) {
							rdbal = rdbal + Number(rd[i][2]);
							document.form.cusdepdet.value = document.form.cusdepdet.value + "\n" + (i + 1) + "]" + "RD Name: " + rd[i][0] + ",   Accont No: " + rd[i][1] + ",   Agent No: " + rd[i][2] + ",   Certficate No: " + rd[i][3] + ", Installment Type: " + rd[i][8] + ", Installment Amt: " + rd[i][9] + ", Bal: " + Math.round(rd[i][10]) + "  " + rd[i][4] + ",  " + rd[i][5] + "\n.";
						}
						document.form.cusdepdet.value = document.form.cusdepdet.value + " \n                                                        " + "                                                             " + "   RD Total Balance: " + Math.round(data[11]) + "\n..";
					}
					////////////////////////PIGMY//////////////////////////////////////
					var pigbal = 0;
					if(!(data[5] == 0)) {
						var str3 = "\n------------------------------Pigmy-----------------------------------.";
						document.form.cusdepdet.value = document.form.cusdepdet.value + str3;
						var pig = JSON.parse(data[5]);
						for(var i = 0; i < pig.length; i++) {
							pigbal = pigbal + Number(pig[i][2]);
							document.form.cusdepdet.value = document.form.cusdepdet.value + "\n" + (i + 1) + "]" + "Pigmy Name: " + pig[i][0] + ",   Accont No: " + pig[i][1] + ",   Agent No: " + pig[i][2] + ", " + pig[i][3] + "  " + pig[i][4] + ",  " + pig[i][5] + "\n.";
						}
						document.form.cusdepdet.value = document.form.cusdepdet.value + " \n                                                        " + "                                                             " + "   Pigmy Total Balance: " + Math.round(data[12]) + "\n..";
					}
					var str4 = "\n\n========================" + "DEPOSIT MATURITY DETAIL========================.";
					document.form.cusdepdet.value = document.form.cusdepdet.value + str4;
					var tdbal = 0;
					if(!(data[2] == 0)) {
						var td = JSON.parse(data[2]);
						if(td[0][7]) {
							var str3 = "\n----------------------------------TD-----------------------------------.";
							document.form.cusdepdet.value = document.form.cusdepdet.value + str3;
						}
						//alert(td[i][7])
						var t = 0;
						for(var i = 0; i < td.length; i++) {
							if((td[i][7]) && (td[i][8])) {
								tdbal = tdbal + Number(td[i][2]);
								document.form.cusdepdet.value = document.form.cusdepdet.value + "\n" + (t + 1) + "]" + "TD Name: " + td[i][0] + ",   Accont No: " + td[i][1] + ",   Certficate No: " + td[i][2] + ",  " + td[i][7] + ",  " + td[i][8] + "\n..";
								t++;
							}
						}
					}
					var fdbal = 0;
					if(!(data[3] == 0)) {
						var fd = JSON.parse(data[3]);
						if(fd[0][5]) {
							var str3 = "\n----------------------------------FD-----------------------------------.";
							document.form.cusdepdet.value = document.form.cusdepdet.value + str3;
						}
						//alert(td[i][7])
						var t = 0;
						for(var i = 0; i < fd.length; i++) {
							if((fd[i][5]) && (fd[i][6])) {
								fdbal = fdbal + Number(fd[i][2]);
								document.form.cusdepdet.value = document.form.cusdepdet.value + "\n" + (t + 1) + "]" + "FD Name: " + fd[i][0] + ",   Accont No: " + fd[i][1] + ",   Certficate No: " + fd[i][2] + ",  " + fd[i][5] + ",  " + fd[i][6] + "\n..";
								t++;
							}
						}
					}
					var rdbal = 0;
					if(!(data[4] == 0)) {
						var rd = JSON.parse(data[4]);
						//alert(td[i][7])
						if(rd[0][6]) {
							var str3 = "\n----------------------------------RD-----------------------------------.";
							document.form.cusdepdet.value = document.form.cusdepdet.value + str3;
						}
						var t = 0;
						for(var i = 0; i < rd.length; i++) {
							if((rd[i][6]) && (rd[i][7])) {
								rdbal = rdbal + Number(rd[i][2]);
								document.form.cusdepdet.value = document.form.cusdepdet.value + "\n" + (t + 1) + "]" + "RD Name: " + rd[i][0] + ",   Accont No: " + rd[i][1] + ",   Certficate No: " + rd[i][2] + ",  " + rd[i][6] + ",  " + rd[i][7] + "\n..";
								t++;
							}
						}
					}
					var pigbal = 0;
					if(!(data[5] == 0)) {
						var pig = JSON.parse(data[5]);
						//alert(td[i][7])
						if(pig[0][5]) {
							var str3 = "\n-----------------------------Pigmy-----------------------------------.";
							document.form.cusdepdet.value = document.form.cusdepdet.value + str3;
						}
						var t = 0;
						for(var i = 0; i < pig.length; i++) {
							if((pig[i][5])) {
								pigbal = pigbal + Number(pig[i][2]);
								document.form.cusdepdet.value = document.form.cusdepdet.value + "\n" + (t + 1) + "]" + "Pigmy Name: " + pig[i][0] + ",   Accont No: " + pig[i][1] + ",   Certficate No: " + pig[i][2] + ",  " + pig[i][6] + "\n..";
								t++;
							}
						}
					}
					//////////////////////////////////LOAN DETAIL//////////////////////////////////////////////
					var cond = 0;
					if(type == 1) var cond = (1 - 2);
					var str1 = ".============================" + "LOAN DETAIL==================================.";
					document.getElementById('cusloadet').style.fontWeight = 'bold';
					document.form.cusloadet.value = str1;
					if(!(data[6] == 0)) {
						var insloa = JSON.parse(data[6]);
						//alert(share[0][0].length)
						for(var i = 0; i < (insloa.length); i++) {
							if(Number(insloa[i][2]) > Number(cond)) {
								document.form.cusloadet.value = document.form.cusloadet.value + "\n" + (i + 1) + "]" + "Loan Name: " + insloa[i][0] + ",   Loan No: " + 
								insloa[i][1] + ",   Loan Bal: " + Math.round(insloa[i][2]) + ".";
							}
						}
					}
					if(!(data[7] == 0)) {
						var noninsloa = JSON.parse(data[7]);
						//alert(share[0][0].length)
						for(var j = 0; j < (noninsloa.length); j++) {
							if(Number(noninsloa[j][7]) > Number(cond)) {
								document.form.cusloadet.value = document.form.cusloadet.value + "\n" + (j + 1 + i) + "]" + "Loan Name: " + noninsloa[j][0] + ",   Loan No: " + noninsloa[j][1] + ",   Loan Bal: " + Math.round(noninsloa[j][7]) + ".";
							}
						}
					}
					if(!(data[8] == 0)) {
						var deploa = JSON.parse(data[8]);
						//alert(share[0][0].length)
						for(var k = 0; k < (deploa.length); k++) {
							if(Number(deploa[k][11]) > Number(cond)) {
								document.form.cusloadet.value = document.form.cusloadet.value + "\n" + (j + 2 + k) + "]" + "Loan Name: " + deploa[k][0] + ",   Loan No: " + deploa[k][1] + ",   Loan Bal: " + Math.round(deploa[k][11]) + ",   Acc No: " + deploa[k][7] + ",   Cert No: " + deploa[k][8] + ",   Age No: " + deploa[k][9] + ".";
							}
						}
					}
					var str2 = "\n\n.===========================" + "LOAN DEFAULTOR DETAIL======================.";
					document.getElementById('cusloadet').style.fontWeight = 'bold';
					document.form.cusloadet.value = document.form.cusloadet.value + str2;
					///////////////////////////////////LOAN DEFAULTER DETAIL//////////////////////////////////////////////
					//////////////1.Installment Loan Defaulter////////////////////////////////////
					var defamt2 = new Array();
					if(!(data[6] == 0)) {
						var insloa = JSON.parse(data[6]);
						for(var i = 0; i < (insloa.length); i++) {
							if(Number(insloa[i][2]) > Number(cond)) {
								var sanamo = Number(insloa[i][6]);
								var noofins = Number(insloa[i][7]);
								var instyp = Number(insloa[i][8]);
								var insdays = Number(insloa[i][12]);
								var noofgap = Number(insloa[i][13]);
								var insamo = Number(Math.round(sanamo / noofins));
								var panamo = 0;
								var bal = Number(insloa[i][2]);
								var intdat2 = new Date(insloa[i][10]);
								var totloapaid = Number(insloa[i][11]);
								var defamo1 = 0;
								defamt2[i] = 0;
								for(var j = 1; j <= (noofins + noofgap); j++) {
									var mydate = new Date(insloa[i][9]);
									if(instyp == 2) {
										var date = mydate.getUTCDate();
										var day = insdays;
										mydate.setUTCDate(date + day * j);
									} else if(instyp == 0.5) {
										var date = mydate.getUTCDate();
										mydate.setUTCDate(date + 15 * j);
									} else {
										var date = mydate.getUTCDate();
										var month = mydate.getUTCMonth();
										var year = mydate.getUTCFullYear();
										if(instyp == 12) {
											if(month == 1 && (year % 4 == 0)) {
												var da = mydate.getUTCDate();
												mydate.setUTCMonth(month + (instyp * j));
												var ye = mydate.getUTCFullYear();
												//alert(da)
												if(!(ye % 4 == 0) && da == 29) {
													mydate.setUTCDate(da - 1);
													mydate.setUTCMonth(1);
												} else mydate.setUTCDate(da);
											} else {
												mydate.setUTCFullYear(year + j);
											}
										} else {
											var da1 = mydate.getUTCDate();
											if(da1 == 31) {
												mydate.setUTCDate(da1 - 3);
												mydate.setUTCMonth(month + (instyp * j));
												var mon = mydate.getUTCMonth();
												var yea = mydate.getUTCFullYear();
												if(mon == 0) mydate.setUTCDate(31);
												else if(mon == 1) {
													if(yea % 4 == 0) mydate.setUTCDate(29);
													else mydate.setUTCDate(28);
												} else if(mon == 2) mydate.setUTCDate(31);
												else if(mon == 3) mydate.setUTCDate(30);
												else if(mon == 4) mydate.setUTCDate(31);
												else if(mon == 5) mydate.setUTCDate(30);
												else if(mon == 6) mydate.setUTCDate(31);
												else if(mon == 7) mydate.setUTCDate(31);
												else if(mon == 8) mydate.setUTCDate(30);
												else if(mon == 9) mydate.setUTCDate(31);
												else if(mon == 10) mydate.setUTCDate(30);
												else if(mon == 11) mydate.setUTCDate(31);
											} else if(da1 == 30 || da1 == 29) {
												mydate.setUTCDate(da1 - 3);
												mydate.setUTCMonth(month + (instyp * j));
												var mon = mydate.getUTCMonth();
												if(mon == 1) {
													var yea = mydate.getUTCFullYear();
													if(yea % 4 == 0) var date1 = mydate.setUTCDate(29);
													else var date1 = mydate.setUTCDate(28);
												} else mydate.setUTCDate(da1);
											} else mydate.setUTCMonth(month + (instyp * j));
										}
									}
									var insdat = mydate.toISOString().split('T')[0];
									var insdat1 = new Date(insdat);
									var insamo1;
									if(j == (noofins + noofgap)) {
										var lasinsamo = insamo + (sanamo - (insamo * noofins));
										insamo1 = lasinsamo;
									} else {
										insamo1 = insamo;
									}
									//Last Int Date
									var day = 0;
									var intdat = new Date(document.form.dat.value);
									if(insdat1 <= intdat2) {
										if(intdat > intdat2) day = Math.round((intdat - intdat2) / (1000 * 60 * 60 * 24));
									} else {
										if(insdat1 < intdat) day = Math.round((intdat - insdat1) / (1000 * 60 * 60 * 24));
									}
									//////////If noofgap///////////
									if(j <= noofgap) {
										day = 0;
										insamo1 = 0;
									}
									///////////////////////////
									var newbal;
									if(totloapaid >= insamo1) {
										totloapaid = totloapaid - insamo1;
										newbal = 0;
									} else {
										newbal = insamo1 - totloapaid;
										totloapaid = 0;
									}
									//////////If noofgap///////////
									if(j <= noofgap) {
										newbal = 0;
									}
									///////////////////////////
									//if defaulter date equal to defualter list date
									var days = Math.round((intdat - insdat1) / (1000 * 60 * 60 * 24));
									//if(day>0 || days==0 )
									if(intdat >= insdat1 && newbal > 0) defamo1 = defamo1 + newbal;
								}
								//alert(i+"="+defamo1)
								defamt2[i] = Math.round(defamo1);
								if(defamo1 > 0) {
									document.form.cusloadet.value = document.form.cusloadet.value + "\n" + (i + 1) + "]" + "Loan Name: " + insloa[i][0] + ",   Loan No: " + insloa[i][1] + ",  Default Amount: " + defamo1 + ".\n";
								}
							}
						}
					}
					//////////////////////////////////////////////////////////////////////////////////////////////////////////
					//////////////2.Non-Installment Loan Defaulter////////////////////////////////////
					var defamt = new Array();
					if(!(data[7] == 0)) {
						var noninsloa = JSON.parse(data[7]);
						if(!(data[13] == 1)) var data2 = JSON.parse(data[13]); ///Withdraw Transactions
						else var data2 = 0;
						for(var k = 0; k < (noninsloa.length); k++) {
							if(Number(noninsloa[k][7]) > Number(cond)) {
								var stadat = new Date(document.form.dat.value);
								var sanamo = Number(noninsloa[k][2]); //Total Sanction Amt
								var totwitamt = Number(noninsloa[k][6]); //Total withdrawal amt
								var loabal = Number(noninsloa[k][7]); //Baltopay or Defaulter Amt
								var bal = Number(noninsloa[k][8]); //Total Loan Paid
								var loanum = noninsloa[k][1]; //loan number
								var totintamo = 0;
								var totpanintamo = 0;
								var defamount = 0;
								defamt[k] = 0;
								for(var i = 0; i < data2.length; i++) {
									if(noninsloa[k][1] == data2[i][1]) {
										var newbal = 0;
										if(bal >= Number(data2[i][5])) {
											bal = bal - Number(data2[i][5]);
											newbal = 0;
										} else {
											newbal = Number(data2[i][5]) - bal;
											bal = 0;
										}
										var witdat = new Date(data2[i][3]);
										var intdat = new Date(document.form.dat.value);
										var norday = 0;
										if(intdat > witdat) norday = Math.round((intdat - witdat) / (1000 * 60 * 60 * 24));
										//alert(norday)
										var intamo = ((Number(newbal) * norday * Number(data2[i][17])) / 36500).toFixed(2);
										totintamo = totintamo + Number(intamo);
										var duedat = new Date(data2[i][4]);
										var panday;
										if(intdat > duedat) {
											panday = Math.round((intdat - duedat) / (1000 * 60 * 60 * 24));
											defamount = defamount + newbal;
										} else panday = 0;
										var panintamo = ((Number(newbal) * panday * Number(data2[i][10])) / 36500).toFixed(2);
										totpanintamo = totpanintamo + Number(panintamo);
									}
								} //Inner For loop
								/* intamo1[k]=Math.round(totintamo);
						panamo[k]=Math.round(totpanintamo); */
								defamt[k] = Math.round(defamount);
								if(defamount > 0) {
									document.form.cusloadet.value = document.form.cusloadet.value + "\n" + (k + 1) + "]" + "Loan Name: " + noninsloa[k][0] + ",   Loan No: " + noninsloa[k][1] + ",  Default Amount: " + Math.round(defamount) + ".\n";
								}
							}
						}
					}
					////////////////////////////////////////////////////////////////////////////////////////////////////////////
					//////////////3.Deposit Loan Defaulter////////////////////////////////////						   
					var defamt1 = new Array();
					if(!(data[8] == 0)) {
						var deploa = JSON.parse(data[8]);
						if(!(data[14] == 1)) var data2 = JSON.parse(data[14]); ///Withdraw Transactions
						else var data2 = 0;
						for(var k = 0; k < (deploa.length); k++) {
							if(Number(deploa[k][11]) > Number(cond)) {
								var stadat = new Date(document.form.dat.value);
								var sanamo = Number(deploa[k][2]); //Total Sanction Amt
								var totwitamt = Number(deploa[k][10]); //Total withdrawal amt
								var loabal = Number(deploa[k][11]); //Baltopay or Defaulter Amt
								var bal = Number(deploa[k][12]); //Total Loan Paid
								var loanum = deploa[k][1]; //loan number
								var totintamo = 0;
								var totpanintamo = 0;
								var defamount = 0;
								defamt1[k] = 0;
								for(var i = 0; i < data2.length; i++) {
									if(deploa[k][1] == data2[i][1]) {
										var newbal = 0;
										if(bal >= Number(data2[i][5])) {
											bal = bal - Number(data2[i][5]);
											newbal = 0;
										} else {
											newbal = Number(data2[i][5]) - bal;
											bal = 0;
										}
										var witdat = new Date(data2[i][3]);
										var intdat = new Date(document.form.dat.value);
										var norday = 0;
										if(intdat > witdat) norday = Math.round((intdat - witdat) / (1000 * 60 * 60 * 24));
										//alert(norday)
										var intamo = ((Number(newbal) * norday * Number(data2[i][17])) / 36500).toFixed(2);
										totintamo = totintamo + Number(intamo);
										var duedat = new Date(data2[i][4]);
										var panday;
										if(intdat > duedat) {
											panday = Math.round((intdat - duedat) / (1000 * 60 * 60 * 24));
											defamount = defamount + newbal;
										} else panday = 0;
										var panintamo = ((Number(newbal) * panday * Number(data2[i][10])) / 36500).toFixed(2);
										totpanintamo = totpanintamo + Number(panintamo);
									}
								} //Inner For loop
								/* intamo1[k]=Math.round(totintamo);
						panamo[k]=Math.round(totpanintamo); */
								defamt1[k] = Math.round(defamount);
								if(defamount > 0) {
									document.form.cusloadet.value = document.form.cusloadet.value + "\n" + (k + 1) + "]" + "Loan Name: " + deploa[k][0] + ",   Loan No: " + deploa[k][1] + ",  Default Amount: " + Math.round(defamount) + ".\n";
								}
							}
						}
					}
					/////////////////////////////////////////////////////////////////////////////////////////////////////////////
					///////////////////////////////////////Surety Loan Detail////////////////////////////
					/* var str3="\n\n============================"+ "SURITY FOR LOANS DETAIL======================";
					document.getElementById('cusloadet').style.fontWeight='bold';
					document.form.cusloadet.value=document.form.cusloadet.value+str3;
					if(!(data[6]==0))
					{
						var insloa=JSON.parse(data[6]);
						
						//alert(share[0][0].length)
						for(var i=0;i<(insloa.length);i++)
						{
								document.form.cusloadet.value=document.form.cusloadet.value+
								"\n"+(i+1)+"]"+"Loan Name: "+insloa[i][0]+
								",   Surity Loan No: "+insloa[i][1]+", Loner Name: "+document.form.cusnam.value+
								",   Loan Bal: "+insloa[i][2];
						}  
					}
					//alert(data[6])
					if(!(data[7]==0))
					{
						var noninsloa=JSON.parse(data[7]);
						//alert(share[0][0].length)
						for(var j=0;j<(noninsloa.length);j++)
						{
								document.form.cusloadet.value=document.form.cusloadet.value+
								"\n"+(j+i+1)+"]"+"Loan Name: "+noninsloa[j][0]+
								",   Loan No: "+noninsloa[j][1]+", Loner Name: "+document.form.cusnam.value+
								",   Loan Bal: "+noninsloa[j][7];
						}  
					}
					if(!(data[8]==0))
					{
						var deploa=JSON.parse(data[8]);
						
						//alert(share[0][0].length)
						for(var k=0;k<(deploa.length);k++)
						{
								document.form.cusloadet.value=document.form.cusloadet.value+
								"\n"+(j+k+2)+"]"+"Loan Name: "+deploa[k][0]+
								",   Loan No: "+deploa[k][1]+", Loner Name: "+document.form.cusnam.value+
								",   Loan Bal: "+deploa[k][11];
						}  
					} */
					var str4 = "\n\n.=============================" + "SURITY NAMES=============================.";
					document.getElementById('cusloadet').style.fontWeight = 'bold';
					document.form.cusloadet.value = document.form.cusloadet.value + str4;
					if(!(data[6] == 0)) {
						var insloa = JSON.parse(data[6]);
						for(var i = 0; i < (insloa.length); i++) {
							/* if(defamt2[i]>0)
								  { */
							if(Number(insloa[i][2]) > 0) {
								document.form.cusloadet.value = document.form.cusloadet.value + "\n" + (i + 1) + "]" + "Loan Name: " + insloa[i][0] + ",   Loan No: " + insloa[i][1] + ".\n Surity1: " + insloa[i][3] + ".\n Surity2: " + insloa[i][4] + ".\n Surity3: " + insloa[i][5] + ".\n";
							}
							//}
						}
					}
					if(!(data[7] == 0)) {
						var noninsloa = JSON.parse(data[7]);
						for(var j = 0; j < (noninsloa.length); j++) {
							/* if(defamt[j]>0)
							{ */
							if(Number(noninsloa[j][7]) > 0) {
								document.form.cusloadet.value = document.form.cusloadet.value + "\n" + (j + i + 1) + "]" + "Loan Name: " + noninsloa[j][0] + ",   Loan No: " + noninsloa[j][1] + ".\n Surity1: " + noninsloa[j][3] + ".\n Surity2: " + noninsloa[j][4] + ".\n Surity3: " + noninsloa[j][5] + ".\n";
							}
							//}
						}
					}
					if(!(data[8] == 0)) {
						var deploa = JSON.parse(data[8]);
						for(var k = 0; k < (deploa.length); k++) {
							/*  if(defamt1[k]>0)
							{ */
							if(Number(deploa[k][11]) > 0) {
								document.form.cusloadet.value = document.form.cusloadet.value + "\n" + (j + k + 2) + "]" + "Loan Name: " + deploa[k][0] + ",   Loan No: " + deploa[k][1] + ".\n Surity1: " + deploa[k][3] + ".\n Surity2: " + deploa[k][4] + ".\n Surity3: " + deploa[k][5] + ".\n";
							}
							//}
						}
					}
					///////////////////////////////////////////////////////////////////////////  
					var str3 = "\n\n.============================" + "SURITY FOR LOANS DETAIL======================.";
					document.getElementById('cusloadet').style.fontWeight = 'bold';
					document.form.cusloadet.value = document.form.cusloadet.value + str3;
					if(!(data[15] == 1)) {
						//alert(data[15])
						var sur = JSON.parse(data[15]);
						for(var i = 0; i < (sur.length); i++) {
							document.form.cusloadet.value = document.form.cusloadet.value + "\n" + (i + 1) + "]" + "Loan Name: " + sur[i][0] + ",   Loan No: " + sur[i][1] + ",   Customer Id: " + sur[i][2] + ",   Loaner Name: " + sur[i][3] + ",   Loan Bal: " + Math.round(sur[i][4]) + ".";
						}
					}
				}
			}
		}
		xmlhttp.send(null);
	}
}

function printdepdetail() {
	var cusdepdet = text + "\n \n" + "Date: " + document.form.dat.value + "<br>" + "Customer ID: " + document.form.cusid.value + "<br>" + "Customer Name: " + document.form.cusnam.value + "<br><br>";
	cusdepdet = cusdepdet + (document.getElementById("cusdepdet").value).replace(/\./g, "<br>");
	window.open('data:application/msword,' + encodeURIComponent(cusdepdet));
}

function printloadetail() {
	var cusloadet = text + "\n \n" + "Date: " + document.form.dat.value + "<br>" + "Customer ID: " + document.form.cusid.value + "<br>" + "Customer Name: " + document.form.cusnam.value + "<br><br>";
	cusloadet = cusloadet + (document.form.cusloadet.value).replace(/\./g, "<br>");
	window.open('data:application/msword,' + encodeURIComponent(cusloadet));
}
</script>
<style>
#myUL
{
	display:none;
}
#myULkan
{
	display:none;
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
					<font color="white" size="5">SEARCH MEMBER</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">
				 
<form name="form" id="form">
<table style="width:63%;align:left;margin-top:-2%">

<tr>
<td colspan="2"><center><font color="red">*</font><font color="white">Date</font><br>
<input type="date" name="dat" id="dat"  value="<?php echo $_SESSION["logdate"];?>" 
required></td>
<td rowspan="5" colspan="2"><fieldset style="width:300px">
<legend align="center" style="font-size:15px;">Display</legend>
 &nbsp &nbsp &nbsp Photo &nbsp &nbsp &nbsp &nbsp  &nbsp    Signature</br>
 &nbsp &nbsp <img  id="pics" name="pics" height="100" width="100">&nbsp &nbsp 
<img  id="sig" name="sig" height="100" width="100">
</fieldset>	
</td>
</tr>

<tr><td>&nbsp &nbsp </td></tr>

<tr>
<td>
<?php
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
echo '<font color="red">*</font><font color="white">Branch Code</font></br>
<select name="bracod"  id="bracod" onchange="printbranchname(this.value)" style="height:30;width:210"/>';
echo '<option></option>';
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
<font color="red">*</font><font color="white">Branch Name</font></br>
<select name="branam" id="branam" onchange="printbracod(this.value)" style="height:30;width:210"/>';
 echo '<option></option>';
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
</tr>

<tr><td>&nbsp &nbsp </td></tr>

<tr>
<td><font color="red">*</font><font color="white"> Customer ID</font></br>
<select  name="cusid" id="cusid" onchange="document.form.cusnam.value='';
printname(this.value);
if(document.form.cusid.value)
	undis();" style="height:30;width:210">
<option></option></select>
</td>

<td>
<font color="red">*</font><font color="white">Customer Eng Name</font></br>
<input type="text" name="cusnam" id="cusnam" onmouseover="displayname(this.value)" onfocusout="printid(this.value);
if(document.form.cusid.value)
	undis();" required 
onkeyup="myFunction()" placeholder="Search for Eng names.." title="Type in a name" autocomplete="off" />
<ol id="myUL" name="myUL1" style="background:#ffffb3">
</ol>
<!---<input type="text"  name="search" onkeyup="printsearch(this.value)">
<select  name="cusnam"  id="cusnam" onmouseover="displayname(this.value)"  onchange="document.form.cusid.value='';
printid(this.value);" style="height:30;width:215">
<option></option></select>------>
</td>
</tr>

<tr><td>&nbsp &nbsp </td></tr>

<tr>
<td>
<font color="red">*</font><font color="white">Customer Kan Name</font></br>
<input type="text" name="cusnamkan" id="cusnamkan" onmouseover="displaynamekan(this.value)" onfocusout="printidkan(this.value)
if(document.form.cusid.value)
	undis();
" required 
onkeyup="myFunctionkan()" placeholder="Search for Kan names.." title="Type in a name" autocomplete="off" />
<ol id="myULkan"  style="background:#ffffb3"></ol>
</td>
<td ><font color="red">*</font><font color="white">Mobile No</font></br>
<input type="text" name="mobnum" readonly></td>
<td><font color="red">*</font><font color="white">Aadhar Card No</font></br>
<input type="text"  name="phonum" readonly></td>
<td ><font color="red">*</font><font color="white">PAN Card No</font></br>
<input type="text" name="pannum" readonly></td>
</tr>

<tr><td>&nbsp &nbsp </td></tr>

<tr>
<td colspan="3">
<button type="button" class="btn btn-info btn-lg" style="width:140px;font-weight:bold" 
onclick="showdetail(1)">Show Detail 1</button>
<button type="button" class="btn btn-info btn-lg" style="width:140px;font-weight:bold" 
onclick="showdetail(2)">Show Detail 2</button> 
<button type="button" class="btn btn-info  btn-lg" onclick="showphoto()" 
style="width:190px;font-weight:bold">Show photo & Sign</button>
<button type="button" class="btn btn-info btn-lg"  
style="font-size:20px;width:150px;height:45px"
onclick="
document.getElementById('form').reset();
document.getElementById('pics').src='';
document.getElementById('sig').src='';
var select2 = document.getElementById('cusid');
							 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');
							var select2 = document.getElementById('cusnam');
							 select2.options.length=0;
							select2.options[select2.options.length] = new Option('');

"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>
<a href="empty.php" class="btn btn-info btn-lg" style="width:90px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a></td>
</tr>

<tr><td>&nbsp &nbsp </td></tr>

<tr>
<td colspan="3"><center>
&nbsp &nbsp <font size="5px;" color="white">Customer Deposit Detail</font></br>
<textarea style="text-align:justify;text-justify:inter-word" cols="80" rows="10" name="cusdepdet"  id="cusdepdet" readonly></textarea>
</br><button type="button" class="btn btn-info lg" style="font-size:20px;" onclick="printdepdetail()">
<span class="glyphicon glyphicon-print" ><b> Print </br>Deposit Detail</span></button></br> </center>
</td>
</tr>

<tr><td>&nbsp &nbsp </td></tr>

<tr>
<td colspan="3"><center>
&nbsp &nbsp <font size="5px" color="white"> Customer Loan Detail</font></br>
<textarea style="text-align:justify;text-justify:inter-word" cols="80" rows="10" name="cusloadet" id="cusloadet" readonly></textarea>
</br><button type="button" class="btn btn-info lg" style="font-size:20px;" onclick="printloadetail()">
<span class="glyphicon glyphicon-print" ><b> Print </br>Loan Detail</span></button></br> 
</center>
</td>
</tr>

</table>
</form></center>
</div>
<div class="col-md-3"></div>
</div>
</div>
</div>	
</body>
</html>