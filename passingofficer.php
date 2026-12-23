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
<script src="place.txt"></script>
<script>
 window.onload=function(e){
	 window.history.forward(0);
 document.form.dat.focus();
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
	{
		//displayshare(dat);
		share=1;
	}
	if(document.form.deposit.checked)
		deposit=1;
	if(document.form.loan.checked)
		loan=1;
	
	if(xmlhttp)
	{ 
		xmlhttp.open("GET","passoffpassbook.php?dat="+dat+"&share="+share+"&deposit="+deposit+"&loan="+loan,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200)
			{
				//alert(xmlhttp.responseText);
				var data=xmlhttp.responseText.split("||");
				/////////////////////////////////////////////Share/////////////////////////////////////////
				if(data[0]!="no share")
				{
					var data1=0;
					if(data[0]!="no")
					{
						data1=JSON.parse(data[0]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][14];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][15];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][1];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][2];
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cr=0;
							var dr=0;
							if(data1[i][3]==1)
								cr=Number(data1[i][8])*Number(data1[i][9]);
							else if(data1[i][3]==2)
								dr=Number(data1[i][8])*Number(data1[i][9]);
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							cell6.innerHTML=cr;
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=dr;
							var cell6=row.insertCell(8);//tra by
							cell6.style.fontSize="10px";
							cell6.style.color='red';
							if(data1[i][4]==1)
								var traby="CASH";
							else if(data1[i][4]==2)
								var traby="CONTRA";
							else if(data1[i][4]==3)
								var traby="TRANSFER";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(9);//check no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][5];
							var cell6=row.insertCell(10);//enterence fee
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][10];
							var cell6=row.insertCell(11);//service charge
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][11];
							var cell6=row.insertCell(12);//miscellaneous
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][12];
							var cell6=row.insertCell(13);//interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(14);//panel interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(15);//sb interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(16);//MIS amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(17);//commission amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(18);//tot vou amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=(cr+dr+Number(data1[i][10])+Number(data1[i][11])+Number(data1[i][12])).toFixed(2);
							var cell6=row.insertCell(19);//User Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][16];
							var cell6=row.insertCell(20);//cus nam
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][20];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][6];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][7];
							var cell6=row.insertCell(23);//identity for share
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=1;
							var cell6=row.insertCell(24);
							cell6.style.fontSize="10px";
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							var cell6=row.insertCell(25);
							cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							cnt1++;
						}
					}
				}
				if(data[1]!="no deposit")
				{
					//////////////////////////////////////SB////////////////////////////////////////////
					var data1=0;
					if(data[1]!="no")
					{
						data1=JSON.parse(data[1]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][7];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][8];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][0];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][1];
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							cell6.style.textAlign="center";
							cell6.innerHTML=data1[i][3];
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.style.textAlign="center";
							cell6.innerHTML=data1[i][2];
							var cell6=row.insertCell(8);//tra by
							cell6.style.fontSize="10px";
							cell6.style.color="red";
							if(data1[i][4]==1)
								var traby="CASH";
							else if(data1[i][4]==2)
								var traby="CONTRA";
							else if(data1[i][4]==3)
								var traby="TRANSFER";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(9);//check no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][9];
							var cell6=row.insertCell(10);//enterence fee
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(11);//service charge
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(12);//miscellaneous
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(13);//interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(14);//panel interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(15);//sb interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(16);//MIS amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(17);//commission amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(18);//totvou amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=(Number(data1[i][3])+Number(data1[i][2])).toFixed(2);
							var cell6=row.insertCell(19);//User Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][10];
							var cell6=row.insertCell(20);//cus nam
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][14];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][13];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][12];
							var cell6=row.insertCell(23);//2.identity for SB
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=2;
							var cell6=row.insertCell(24);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							var cell6=row.insertCell(25);
							cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							cnt1++;
						}
					}
					//////////////////////////////////////TD/////////////////////////////////////////////////
					var data1=0;
					if(data[2]!="no")
					{
						data1=JSON.parse(data[2]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var witdat=new Date(data1[i][18]);
							var actwitdat=new Date("1986-01-01");
							if(witdat>actwitdat)
							{
								var rowcount=table.rows.length;
								idno[rowcount-1]=data1[i][35];
								var row=table.insertRow(rowcount);
								row.style.textAlign="center";
								var cell1=row.insertCell(0);
								cell1.style.fontSize="10px";
								cell1.innerHTML=rowcount;
								var cell2=row.insertCell(1);//vounum
								cell2.style.fontSize="10px";
								cell2.innerHTML=data1[i][31];
								var cell6=row.insertCell(2);//Head Name
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][17];
								var cell6=row.insertCell(3);//Agent No
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(4);//Account no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][2];
								var cell6=row.insertCell(5);//certificate no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][3];
								var cell6=row.insertCell(6);//credit
								cell6.style.fontSize="10px";
								cell6.style.textAlign="center";
								cell6.innerHTML=0;
								var cell6=row.insertCell(7);//debit
								cell6.style.fontSize="10px";
								cell6.style.textAlign="center";
								cell6.innerHTML=data1[i][19];
								var cell6=row.insertCell(8);//tra by
								cell6.style.fontSize="10px";
								cell6.style.color="red";
								if(data1[i][20]==1)
									var traby="CASH";
								else if(data1[i][20]==2)
									var traby="CONTRA";
								else if(data1[i][20]==3)
									var traby="TRANSFER";
								cell6.innerHTML=traby;
								var cell6=row.insertCell(9);//check no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][30];
								var cell6=row.insertCell(10);//enterence fee
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(11);//service charge
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(12);//miscellaneous
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(13);//interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][22];
								var cell6=row.insertCell(14);//panel interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(15);//sb interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][26];
								var cell6=row.insertCell(16);//MIS amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(17);//commission amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(18);//totvou amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=(Number(data1[i][19])+Number(data1[i][22])+Number(data1[i][26])).toFixed(2);
								var cell6=row.insertCell(19);//User Name
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][23];
								var cell6=row.insertCell(20);//cus nam
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][36];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][37];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][38];
								var cell6=row.insertCell(23);//identity for term deposit
								cell6.style.fontSize="10px";
								cell6.style.visibility="hidden";
								cell6.innerHTML=3;
								var cell6=row.insertCell(24);//debit
								cell6.style.fontSize="10px";
								cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
								var cell6=row.insertCell(25);
								cell6.style.fontSize="10px";
								cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							}
							else 
							{
								var rowcount=table.rows.length;
								idno[rowcount-1]=data1[i][35];
								var row=table.insertRow(rowcount);
								row.style.textAlign="center";
								var cell1=row.insertCell(0);
								cell1.style.fontSize="10px";
								cell1.innerHTML=rowcount;
								var cell2=row.insertCell(1);//vounum
								cell2.style.fontSize="10px";
								cell2.innerHTML=data1[i][32];
								var cell6=row.insertCell(2);//Head Name
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][17];
								var cell6=row.insertCell(3);//Agent No
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(4);//Account no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][2];
								var cell6=row.insertCell(5);//certificate no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][3];
								var cell6=row.insertCell(6);//credit
								cell6.style.fontSize="10px";
								cell6.style.textAlign="center";
								cell6.innerHTML=data1[i][12];
								var cell6=row.insertCell(7);//debit
								cell6.style.fontSize="10px";
								cell6.style.textAlign="center";
								cell6.innerHTML=data1[i][19];
								var cell6=row.insertCell(8);//tra by
								cell6.style.fontSize="10px";
								cell6.style.color="red";
								if(data1[i][9]==1)
									var traby="CASH";
								else if(data1[i][9]==2)
									var traby="CONTRA";
								else if(data1[i][9]==3)
									var traby="TRANSFER";
								cell6.innerHTML=traby;
								var cell6=row.insertCell(9);//check no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][29];
								var cell6=row.insertCell(10);//enterence fee
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(11);//service charge
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(12);//miscellaneous
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(13);//interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][22];
								var cell6=row.insertCell(14);//panel interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(15);//sb interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][26];
								var cell6=row.insertCell(16);//MIS amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(17);//commission amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(18);//totvou amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=Number(data1[i][12]).toFixed(2);
								var cell6=row.insertCell(19);//User Name
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][24];
								var cell6=row.insertCell(20);//cus nam
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][36];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][37];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][38];
								var cell6=row.insertCell(23);//identity for term deposit
								cell6.style.fontSize="10px";
								cell6.style.visibility="hidden";
								cell6.innerHTML=3;
								var cell6=row.insertCell(24);//debit
								cell6.style.fontSize="10px";
								cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
								var cell6=row.insertCell(25);
								cell6.style.fontSize="10px";
								cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							}
							
							cnt1++;
						}
					}//////////////////End of Term/////////////////////////////////////////////////
					////////////////////////////////MIS///////////////////////////////////////////////
					var data1=0;
					if(data[3]!="no")
					{
						data1=JSON.parse(data[3]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][9];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][14];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][0];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][2];
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][3];
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(8);//tra by
							cell6.style.fontSize="10px";
							cell6.style.color="red";
							if(data1[i][6]==1)
								var traby="CASH";
							else if(data1[i][6]==2)
								var traby="CONTRA";
							else if(data1[i][6]==3)
								var traby="TRANSFER";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(9);//check no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][13];
							var cell6=row.insertCell(10);//enterence fee
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(11);//service charge
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(12);//miscellaneous
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(13);//interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(14);//panel interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(15);//sb interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(16);//MIS amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][8];
							var cell6=row.insertCell(17);//commission amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(18);//totvou amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=Number(data1[i][8]).toFixed(2);
							var cell6=row.insertCell(19);//User Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][16];
							var cell6=row.insertCell(20);//cus nam
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][17];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][7];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][10];
							var cell6=row.insertCell(23);//4.identity for MIS
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=4;
							var cell6=row.insertCell(24);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							var cell6=row.insertCell(25);
							cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							cnt1++;
						}
					}
					////////////////////////////////End of MIS Transaction/////////////////////////////////
					//////////////////////////////////////FD/////////////////////////////////////////////////
					var data1=0;
					if(data[4]!="no")
					{
						data1=JSON.parse(data[4]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var witdat=new Date(data1[i][21]);
							var actwitdat=new Date("1986-01-01");
							if(witdat>actwitdat)
							{
								var rowcount=table.rows.length;
								idno[rowcount-1]=data1[i][35];
								var row=table.insertRow(rowcount);
								row.style.textAlign="center";
								var cell1=row.insertCell(0);
								cell1.style.fontSize="10px";
								cell1.innerHTML=rowcount;
								var cell2=row.insertCell(1);//vounum
								cell2.style.fontSize="10px";
								cell2.innerHTML=data1[i][18];
								var cell6=row.insertCell(2);//Head Name
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][16];
								var cell6=row.insertCell(3);//Agent No
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(4);//Account no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][2];
								var cell6=row.insertCell(5);//certificate no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][3];
								var cell6=row.insertCell(6);//credit
								cell6.style.fontSize="10px";
								cell6.style.textAlign="center";
								cell6.innerHTML=0;
								var cell6=row.insertCell(7);//debit
								cell6.style.fontSize="10px";
								cell6.style.textAlign="center";
								cell6.innerHTML=data1[i][22];
								var cell6=row.insertCell(8);//tra by
								cell6.style.fontSize="10px";
								cell6.style.color="red";
								if(data1[i][23]==1)
									var traby="CASH";
								else if(data1[i][23]==2)
									var traby="CONTRA";
								else if(data1[i][23]==3)
									var traby="TRANSFER";
								cell6.innerHTML=traby;
								var cell6=row.insertCell(9);//check no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][20];
								var cell6=row.insertCell(10);//enterence fee
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(11);//service charge
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(12);//miscellaneous
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(13);//interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][25];
								var cell6=row.insertCell(14);//panel interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(15);//sb interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][28];
								var cell6=row.insertCell(16);//MIS amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(17);//commission amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(18);//totvou amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=(Number(data1[i][22])+Number(data1[i][25])+Number(data1[i][28])).toFixed(2);
								var cell6=row.insertCell(19);//User Name
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][26];
								var cell6=row.insertCell(20);//cus nam
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][36];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][37];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][38];
								var cell6=row.insertCell(23);//5.identity for FD
								cell6.style.fontSize="10px";
								cell6.style.visibility="hidden";
								cell6.innerHTML=5;
								var cell6=row.insertCell(24);//debit
								cell6.style.fontSize="10px";
								cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
								var cell6=row.insertCell(25);
								cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							}
							else 
							{
								var rowcount=table.rows.length;
								idno[rowcount-1]=data1[i][35];
								var row=table.insertRow(rowcount);
								row.style.textAlign="center";
								var cell1=row.insertCell(0);
								cell1.style.fontSize="10px";
								cell1.innerHTML=rowcount;
								var cell2=row.insertCell(1);//vounum
								cell2.style.fontSize="10px";
								cell2.innerHTML=data1[i][17];
								var cell6=row.insertCell(2);//Head Name
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][16];
								var cell6=row.insertCell(3);//Agent No
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(4);//Account no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][2];
								var cell6=row.insertCell(5);//certificate no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][3];
								var cell6=row.insertCell(6);//credit
								cell6.style.fontSize="10px";
								cell6.style.textAlign="center";
								cell6.innerHTML=data1[i][12];
								var cell6=row.insertCell(7);//debit
								cell6.style.fontSize="10px";
								cell6.style.textAlign="center";
								cell6.innerHTML=0;
								var cell6=row.insertCell(8);//tra by
								cell6.style.fontSize="10px";
								cell6.style.color="red";
								if(data1[i][9]==1)
									var traby="CASH";
								else if(data1[i][9]==2)
									var traby="CONTRA";
								else if(data1[i][9]==3)
									var traby="TRANSFER";
								cell6.innerHTML=traby;
								var cell6=row.insertCell(9);//check no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][19];
								var cell6=row.insertCell(10);//enterence fee
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(11);//service charge
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(12);//miscellaneous
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(13);//interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][22];
								var cell6=row.insertCell(14);//panel interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(15);//sb interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][26];
								var cell6=row.insertCell(16);//MIS amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(17);//commission amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(18);//totvou amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=Number(data1[i][12]).toFixed(2);
								var cell6=row.insertCell(19);//User Name
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][27];
								var cell6=row.insertCell(20);//cus nam
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][36];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][37];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][38];
								var cell6=row.insertCell(23);//5 is identity for FD
								cell6.style.fontSize="10px";
								cell6.style.visibility="hidden";
								cell6.innerHTML=5;
								var cell6=row.insertCell(24);//debit
								cell6.style.fontSize="10px";
								cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
								var cell6=row.insertCell(25);
								cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							}
							
							cnt1++;
						}
					}//////////////////End of FD/////////////////////////////////////////////////
					////////////////////////////////Pigmyagentposting///////////////////////////////////////////////
					var data1=0;
					if(data[5]!="no")
					{
						data1=JSON.parse(data[5]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][11];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][7];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][9];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][0];
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][3];
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][2];
							var cell6=row.insertCell(8);//tra by
							cell6.style.fontSize="10px";
							cell6.style.color="red";
							if(data1[i][5]==1)
								var traby="CASH";
							else if(data1[i][5]==2)
								var traby="CONTRA";
							else if(data1[i][5]==3)
								var traby="TRANSFER";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(9);//check no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][6];
							var cell6=row.insertCell(10);//enterence fee
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(11);//service charge
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(12);//miscellaneous
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(13);//interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(14);//panel interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(15);//sb interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(16);//MIS amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(17);//commission amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(18);//totvou amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=(Number(data1[i][3])+Number(data1[i][2])).toFixed(2);
							var cell6=row.insertCell(19);//User Name
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][8];
								var cell6=row.insertCell(20);//cus nam
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][12];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
							var cell6=row.insertCell(23);//6.identity for Pigmyagentposting
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=6;
							var cell6=row.insertCell(24);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							var cell6=row.insertCell(25);
							cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							cnt1++;
						}
					}
					////////////////////////////////End of Pigmyagentposting/////////////////////////////////
					////////////////////////////////Pigmyaccountposting///////////////////////////////////////////////
					var data1=0;
					if(data[6]!="no")
					{
						data1=JSON.parse(data[6]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][9];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][4];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][2];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][0];
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][1];
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][3];
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][8];
							var cell6=row.insertCell(8);//tra by
							cell6.style.fontSize="10px";
							cell6.style.color="red";
							if(data1[i][5]==1)
								var traby="CASH";
							else if(data1[i][5]==2)
								var traby="CONTRA";
							else if(data1[i][5]==3)
								var traby="TRANSFER";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(9);//check no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][11];
							var cell6=row.insertCell(10);//enterence fee
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(11);//service charge
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(12);//miscellaneous
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(13);//interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(14);//panel interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(15);//sb interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(16);//MIS amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(17);//commission amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(18);//totvou amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=(Number(data1[i][3])+Number(data1[i][8])).toFixed(2);
							var cell6=row.insertCell(19);//User Name
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][6];
							var cell6=row.insertCell(20);//cus nam
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][12];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;	
							var cell6=row.insertCell(23);//7.identity for Pigmyaccposting
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=7;
							var cell6=row.insertCell(24);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							var cell6=row.insertCell(25);
							cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							cnt1++;
						}
					}
					////////////////////////////////End of pigmyaccountposting/////////////////////////////////
					////////////////////////////////depositpigmynew///////////////////////////////////////////////
					var data1=0;
					if(data[7]!="no")
					{
						data1=JSON.parse(data[7]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][30];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][21];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][0];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][2];
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][4];
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][7];
							var cell6=row.insertCell(8);//tra by
							cell6.style.fontSize="10px";
							cell6.style.color="red";
							if(data1[i][23]==1)
								var traby="CASH";
							else if(data1[i][23]==2)
								var traby="CONTRA";
							else if(data1[i][23]==3)
								var traby="TRANSFER";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(9);//check no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][26];
							var cell6=row.insertCell(10);//enterence fee
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(11);//service charge
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(12);//miscellaneous
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][17];
							var cell6=row.insertCell(13);//interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][14];
							var cell6=row.insertCell(14);//panel interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(15);//sb interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(16);//MIS amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(17);//commission amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][16];
							var cell6=row.insertCell(18);//totvou amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=(Number(data1[i][7])-Number(data1[i][16])+Number(data1[i][14])+Number(data1[i][17])).toFixed(2);
							var cell6=row.insertCell(19);//User Name
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][20];
							var cell6=row.insertCell(20);//cus nam
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][29];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][27];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][28];
							var cell6=row.insertCell(23);//8.identity for close pigmy
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=8;
							var cell6=row.insertCell(24);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							var cell6=row.insertCell(25);
							cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							cnt1++;
						}
					}
					////////////////////////////////End of depositpigmynew/////////////////////////////////
					////////////////////////////////pigmyagentcommision///////////////////////////////////////////////
					var data1=0;
					if(data[8]!="no")
					{
						data1=JSON.parse(data[8]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][13];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][4];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][11];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][0];
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(8);//tra by
							cell6.style.fontSize="10px";
							cell6.style.color="red";
							if(data1[i][3]==1)
								var traby="CASH";
							else if(data1[i][3]==2)
								var traby="CONTRA";
							else if(data1[i][3]==3)
								var traby="TRANSFER";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(9);//check no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][14];
							var cell6=row.insertCell(10);//enterence fee
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(11);//service charge
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(12);//miscellaneous
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(13);//interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(14);//panel interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(15);//sb interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(16);//MIS amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(17);//commission amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][9];
							var cell6=row.insertCell(18);//totvou amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=Number(data1[i][9]).toFixed(2);
							var cell6=row.insertCell(19);//User Name
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][5];
								var cell6=row.insertCell(20);//cus nam
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][17];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][15];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][16];
							var cell6=row.insertCell(23);//9.identity for pigmyagentcommision
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=9;
							var cell6=row.insertCell(24);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							var cell6=row.insertCell(25);
							cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							cnt1++;
						}
					}
					////////////////////////////////End of pigmyagentcommision/////////////////////////////////
					////////////////////////////////depositrdnew///////////////////////////////////////////////
					var data1=0;
					if(data[9]!="no")
					{
						data1=JSON.parse(data[9]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var witdat=new Date(data1[i][6]);
							var actwitdat=new Date("1986-01-01");
							if(witdat>actwitdat)
							{
								var rowcount=table.rows.length;
								idno[rowcount-1]=data1[i][35];
								var row=table.insertRow(rowcount);
								row.style.textAlign="center";
								var cell1=row.insertCell(0);
								cell1.style.fontSize="10px";
								cell1.innerHTML=rowcount;
								var cell2=row.insertCell(1);//vounum
								cell2.style.fontSize="10px";
								cell2.innerHTML=data1[i][28];
								var cell6=row.insertCell(2);//Head Name
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][0];
								var cell6=row.insertCell(3);//Agent No
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][2];
								var cell6=row.insertCell(4);//Account no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][4];
								var cell6=row.insertCell(5);//certificate no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][24];
								var cell6=row.insertCell(6);//credit
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(7);//debit
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][7];
								var cell6=row.insertCell(8);//tra by
								cell6.style.fontSize="10px";
								cell6.style.color="red";
								if(data1[i][31]==1)
									var traby="CASH";
								else if(data1[i][31]==2)
									var traby="CONTRA";
								else if(data1[i][31]==3)
									var traby="TRANSFER";
								cell6.innerHTML=traby;
								var cell6=row.insertCell(9);//check no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][33];
								var cell6=row.insertCell(10);//enterence fee
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(11);//service charge
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(12);//miscellaneous
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(13);//interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][14];
								var cell6=row.insertCell(14);//panel interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(15);//sb interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(16);//MIS amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(17);//commission amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(18);//totvou amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=(Number(data1[i][7])+Number(data1[i][14])).toFixed(2);
								var cell6=row.insertCell(19);//User Name
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][18];
								var cell6=row.insertCell(20);//cus nam
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][36];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][37];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][38];
								var cell6=row.insertCell(23);//10.identity for depositrdnew
								cell6.style.fontSize="10px";
								cell6.style.visibility="hidden";
								cell6.innerHTML=10;
								var cell6=row.insertCell(24);//debit
								cell6.style.fontSize="10px";
								cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
								var cell6=row.insertCell(25);
								cell6.style.fontSize="10px";
								cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
								cnt1++;
							}
							else
							{
								var rowcount=table.rows.length;
								idno[rowcount-1]=data1[i][35];
								var row=table.insertRow(rowcount);
								row.style.textAlign="center";
								var cell1=row.insertCell(0);
								cell1.style.fontSize="10px";
								cell1.innerHTML=rowcount;
								var cell2=row.insertCell(1);//vounum
								cell2.style.fontSize="10px";
								cell2.innerHTML=data1[i][28];
								var cell6=row.insertCell(2);//Head Name
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][0];
								var cell6=row.insertCell(3);//Agent No
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][2];
								var cell6=row.insertCell(4);//Account no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][4];
								var cell6=row.insertCell(5);//certificate no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][24];
								var cell6=row.insertCell(6);//credit
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][26];
								var cell6=row.insertCell(7);//debit
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(8);//tra by
								cell6.style.fontSize="10px";
								cell6.style.color="red";
								if(data1[i][22]==1)
									var traby="CASH";
								else if(data1[i][22]==2)
									var traby="CONTRA";
								else if(data1[i][22]==3)
									var traby="TRANSFER";
								cell6.innerHTML=traby;
								var cell6=row.insertCell(9);//check no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][33];
								var cell6=row.insertCell(10);//enterence fee
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(11);//service charge
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(12);//miscellaneous
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(13);//interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(14);//panel interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(15);//sb interest amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(16);//MIS amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(17);//commission amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(18);//totvou amt
								cell6.style.fontSize="10px";
								cell6.innerHTML=Number(data1[i][26]).toFixed(2);
								var cell6=row.insertCell(19);//User Name
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][29];
								var cell6=row.insertCell(20);//cus nam
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][36];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][37];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][38];
								var cell6=row.insertCell(23);//10.identity for depositrdnew
								cell6.style.fontSize="10px";
								cell6.style.visibility="hidden";
								cell6.innerHTML=10;
								var cell6=row.insertCell(24);//debit
								cell6.style.fontSize="10px";
								cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
								var cell6=row.insertCell(25);
								cell6.style.fontSize="10px";
								cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
								cnt1++;
							}
						}
					}
					////////////////////////////////End of depositrdnew/////////////////////////////////
					////////////////////////////////RD deposit///////////////////////////////////////////////
					var data1=0;
					if(data[10]!="no")
					{
						data1=JSON.parse(data[10]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][4];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][8];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][0];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][10];
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][1];
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][2];
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][5];
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(8);//tra by
							cell6.style.fontSize="10px";
							cell6.style.color="red";
							if(data1[i][12]==1)
								var traby="CASH";
							else if(data1[i][12]==2)
								var traby="CONTRA";
							else if(data1[i][12]==3)
								var traby="TRANSFER";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(9);//check no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][13];
							var cell6=row.insertCell(10);//enterence fee
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(11);//service charge
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(12);//miscellaneous
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(13);//interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(14);//panel interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(15);//sb interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(16);//MIS amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(17);//commission amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(18);//totvou amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=Number(data1[i][5]).toFixed(2);
							var cell6=row.insertCell(19);//User Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][9];
							var cell6=row.insertCell(20);//cus nam
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][15];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=0;
							var cell6=row.insertCell(23);//11.identity for RD deposit
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=11;
							var cell6=row.insertCell(24);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							var cell6=row.insertCell(25);
							cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							cnt1++;
						}
					}
					////////////////////////////////End of RD deposit/////////////////////////////////
					////////////////////////////////rdagentcommision///////////////////////////////////////////////
					var data1=0;
					if(data[11]!="no")
					{
						data1=JSON.parse(data[11]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][13];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][4];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][11];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][0];
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(8);//tra by
							cell6.style.fontSize="10px";
							cell6.style.color="red";
							if(data1[i][3]==1)
								var traby="CASH";
							else if(data1[i][3]==2)
								var traby="CONTRA";
							else if(data1[i][3]==3)
								var traby="TRANSFER";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(9);//check no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][14];
							var cell6=row.insertCell(10);//enterence fee
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(11);//service charge
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(12);//miscellaneous
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(13);//interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(14);//panel interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(15);//sb interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(16);//MIS amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(17);//commission amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][9];
							var cell6=row.insertCell(18);//totvou amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=Number(data1[i][9]).toFixed(2);
							var cell6=row.insertCell(19);//User Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][5];
								var cell6=row.insertCell(20);//cus nam
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][17];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][15];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][16];
							var cell6=row.insertCell(23);//12.identity for rdagentcommision
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=12;
							var cell6=row.insertCell(24);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							var cell6=row.insertCell(25);
							cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							cnt1++;
						}
					}
					////////////////////////////////End of rdagentcommision/////////////////////////////////
				}//////////////End OF Deposit////////////////////////
				if(data[12]!="no loan")
				{
					///////////////////////////////Installment Loan//////////////////////////////////////////////
					var data1=0;
					if(data[12]!="no")
					{
						data1=JSON.parse(data[12]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][16];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][18];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][0];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][1];
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][6];
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][5];
							var cell6=row.insertCell(8);//tra by
							cell6.style.fontSize="10px";
							cell6.style.color="red";
							if(data1[i][15]==1)
								var traby="CASH";
							else if(data1[i][15]==2)
								var traby="CONTRA";
							else if(data1[i][15]==3)
								var traby="TRANSFER";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(9);//check no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][14];
							var cell6=row.insertCell(10);//enterence fee
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(11);//service charge
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(12);//miscellaneous
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][9];
							var cell6=row.insertCell(13);//interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][7];
							var cell6=row.insertCell(14);//panel interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][8];
							var cell6=row.insertCell(15);//sb interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(16);//MIS amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(17);//commission amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(18);//totvou amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=(Number(data1[i][6])+Number(data1[i][5])+Number(data1[i][7])
											+Number(data1[i][8])+Number(data1[i][9])).toFixed(2);
							var cell6=row.insertCell(19);//User Name
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][13];
							var cell6=row.insertCell(20);//cus nam
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][21];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][19];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][20];	
							var cell6=row.insertCell(23);//13.identity for Installment Loan
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=13;
							var cell6=row.insertCell(24);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							var cell6=row.insertCell(25);
							cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							cnt1++;
						}
					}
					////////////////////////////////End of Installment Loan/////////////////////////////////
					///////////////////////////////non-Installment Loan//////////////////////////////////////////////
					var data1=0;
					if(data[13]!="no")
					{
						data1=JSON.parse(data[13]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][15];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][18];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][0];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][1];
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][6];
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][5];
							var cell6=row.insertCell(8);//tra by
							cell6.style.fontSize="10px";
							cell6.style.color="red";
							if(data1[i][14]==1)
								var traby="CASH";
							else if(data1[i][14]==2)
								var traby="CONTRA";
							else if(data1[i][14]==3)
								var traby="TRANSFER";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(9);//check no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][13];
							var cell6=row.insertCell(10);//enterence fee
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(11);//service charge
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(12);//miscellaneous
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][9];
							var cell6=row.insertCell(13);//interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][7];
							var cell6=row.insertCell(14);//panel interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][8];
							var cell6=row.insertCell(15);//sb interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(16);//MIS amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(17);//commission amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(18);//totvou amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=(Number(data1[i][6])+Number(data1[i][5])+Number(data1[i][7])
											+Number(data1[i][8])+Number(data1[i][9])).toFixed(2);
							var cell6=row.insertCell(19);//User Name
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][12];
								var cell6=row.insertCell(20);//cus nam
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][21];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][19];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][20];
							var cell6=row.insertCell(23);//14.identity for non-Installment Loan
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=14;
							var cell6=row.insertCell(24);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							var cell6=row.insertCell(25);
							cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							cnt1++;
						}
					}
					////////////////////////////////End of non-Installment Loan/////////////////////////////////
					///////////////////////////////Deposit Loan//////////////////////////////////////////////
					var data1=0;
					if(data[14]!="no")
					{
						data1=JSON.parse(data[14]);
						var table=document.getElementById("table");
						var cnt1=1;
						for(var i=0;i<data1.length;i++)
						{
							var rowcount=table.rows.length;
							idno[rowcount-1]=data1[i][16];
							var row=table.insertRow(rowcount);
							row.style.textAlign="center";
							var cell1=row.insertCell(0);
							cell1.style.fontSize="10px";
							cell1.innerHTML=rowcount;
							var cell2=row.insertCell(1);//vounum
							cell2.style.fontSize="10px";
							cell2.innerHTML=data1[i][18];
							var cell6=row.insertCell(2);//Head Name
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][0];
							var cell6=row.insertCell(3);//Agent No
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(4);//Account no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][1];
							var cell6=row.insertCell(5);//certificate no
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(6);//credit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][6];
							var cell6=row.insertCell(7);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][5];
							var cell6=row.insertCell(8);//tra by
							cell6.style.fontSize="10px";
							cell6.style.color="red";
							if(data1[i][15]==1)
								var traby="CASH";
							else if(data1[i][15]==2)
								var traby="CONTRA";
							else if(data1[i][15]==3)
								var traby="TRANSFER";
							cell6.innerHTML=traby;
							var cell6=row.insertCell(9);//check no
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][14];
							var cell6=row.insertCell(10);//enterence fee
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(11);//service charge
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(12);//miscellaneous
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][9];
							var cell6=row.insertCell(13);//interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][7];
							var cell6=row.insertCell(14);//panel interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=data1[i][8];
							var cell6=row.insertCell(15);//sb interest amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(16);//MIS amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(17);//commission amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=0;
							var cell6=row.insertCell(18);//totvou amt
							cell6.style.fontSize="10px";
							cell6.innerHTML=(Number(data1[i][6])+Number(data1[i][5])+Number(data1[i][7])
											+Number(data1[i][8])+Number(data1[i][9])).toFixed(2);
							var cell6=row.insertCell(19);//User Name
							cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][13];
								var cell6=row.insertCell(20);//cus nam
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][21];
								var cell6=row.insertCell(21);//sb type
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][19];
								var cell6=row.insertCell(22);//sb acc.no
								cell6.style.fontSize="10px";
								cell6.innerHTML=data1[i][20];
							var cell6=row.insertCell(23);//15.identity for Installment Loan
							cell6.style.fontSize="10px";
							cell6.style.visibility="hidden";
							cell6.innerHTML=15;
							var cell6=row.insertCell(24);//debit
							cell6.style.fontSize="10px";
							cell6.innerHTML="<center><input type='checkbox' id='"+rowcount+"' style='transform:scale(1.5);'/>";
							var cell6=row.insertCell(25);
							cell6.style.fontSize="10px";
							cell6.innerHTML='<button type="button" id="del'+rowcount+'" value="del'+rowcount+'" style="height:25;background-color:navy;color:white">Cancel</button>';
							cnt1++;
						}
					}
					////////////////////////////////End of Deposit Loan/////////////////////////////////
				} /////////////end of Loan/////////////////////
				//cancel Voucher
				onclickfun();		
			}
		}
		xmlhttp.send(null);
	}  
}
function onclickfun()
{
	 //Remove Row from Table2
	var rows1=document.getElementById("table").rows;	
	//alert(rows1.length);
	for(var k=1;k<rows1.length;k++)
	{
		//alert(k)
		document.getElementById("del"+k).k=k;
		document.getElementById("del"+k).onclick=function()
		{
			var msg=confirm('Do You Want Cancel This Vocher?');				 
			if(msg==true)
			{
				//alert(rows1[this.k].cells[20].innerHTML)  //means identity of database tables
				var tableide=(rows1[this.k].cells[23].innerHTML);
				var heanam=(rows1[this.k].cells[2].innerHTML);
				var rowno=this.k;
				var rowide=idno[rowno-1];
				//alert(rowno)
				//alert(idno[rowno-1]);   //means Identity of each row of particular row 
				for(var j=0;j<rows1[0].cells.length;j++)
				{
					//Deleting Cells
					rows1[this.k].deleteCell(this.j);
				}
				xmlhttp.open("GET","passingofficercancel.php?tableide="+tableide+"&rowide="+rowide+"&heanam="+heanam,true);									
				xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4) 
					{	
					//alert(xmlhttp.responseText);
						 if(xmlhttp.responseText==1)
						 {
							alert("Voucher Cancled Successfully!");
						 }					
						else 
							alert(xmlhttp.responseText);				
					}
				}  
				xmlhttp.send(null); 
			}
		}
	}
}
function insert()
{
	var table=document.getElementById("table");
	var rowcount=table.rows.length;
	var colcount=table.rows[0].cells.length;
	var xmlhttp=newobject();
	
	//var array=new Array(rowcount-2);
	var selidno1=new Array();
	
	/* for (var t=0;t<=rowcount-2;t++)
		array[t]=new Array(colcount-1); */
	
	
	var noofchecked=0;
	for (var i=1;i<=rowcount-1;i++)
	{
		if(document.getElementById(i) && document.getElementById(i).checked)
		{
			noofchecked++;
		}
	}
	var array=new Array(noofchecked);
	var selidno1=new Array();
	
	for (var t=0;t<=noofchecked-1;t++)
		array[t]=new Array(colcount-1);
	
	
	var a=0;
	for (var i=1;i<=rowcount-1;i++)
	{
		if(document.getElementById(i) && document.getElementById(i).checked)
		{
			selidno1[a]=idno[i-1];
			//alert(selidno1[a]);
			for(var x=1;x<=colcount-2;x++)
			{
				array[a][x-1]=table.rows[i].cells[x].innerHTML;
				//alert(array[a][x-1]);
			}
			a++;
		}
	} 
  //alert(array);
  
		if(xmlhttp && (rowcount>1) && a>0)
		{
			var msg=confirm("Do You Want To Pass?");
			if(msg)
			{
				//Showing loading image//////////////////
				document.getElementById("loaimg").src="loading_image.gif";
				var arr=JSON.stringify(array);
				var selidno=JSON.stringify(selidno1);
				///SENDING DATA TO PHP FILE USING POST METHOD INSTADE OF GET METHOD BECAUSE IT IS GIVING URL IS TOO LARGE//////////////
				$.ajax
				({
					type : "POST",  //type of method
					url  : "passingofficerinsert.php",  //your page
					data : { array : arr, selidno : selidno},// passing the values
					success: function(res)
					{  
						//do what you want here...
						document.getElementById("loaimg").src="";
						if(res==1)
						{
							var alt=alert("Passed Successfully!");
							//Clearing form
							document.getElementById("form").reset();
							var table1=document.getElementById("table");
							var rowcount1=table1.rows.length;
							//Clearing the Table Values
							var j=1;
							for (var i=1;i<=rowcount1-1;i++)
							{
								table1.deleteRow(j);
							}
							document.form.dat.focus();
						}
						else
							alert(res);
					}
				});
				//////////////////////////////////////////////////////////////////////////////////////////////////
			} 
			else 
				alert("You Have Cancled");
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
					<font color="white" size="5">PASSING OFFICER</font>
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
<td style="vertical-align:top"><font color="red">*</font><font color="white">Date</font><br>
<input type="date" name="dat" id="dat"  value="<?php echo $_SESSION["logdate"];?>" 
required></td>

<td style="vertical-align:top">
<fieldset style="width:450px;margin:15px;margin-left:-5%">
<legend align="center" style="font-size:20px;font-weight:bold;cursor:hand">
<a href="#"  style="color:black" onmouseover="this.style.color='blue'" onmouseout="this.style.color='black'"
onclick="document.form.share.checked=true;
document.form.deposit.checked=true;
document.form.loan.checked=true;
/* document.form.incexp.checked=true;
document.form.other.checked=true; */"
>CHECK ALL </a> / 
<a href="#" style="color:black"  onmouseover="this.style.color='blue'" onmouseout="this.style.color='black'"
onclick="document.form.share.checked=false;
document.form.deposit.checked=false;
document.form.loan.checked=false;
/* document.form.incexp.checked=false;
document.form.other.checked=false; */">
 UNCHECK ALL</a></legend>
<table  style="width:80%;align:left;margin-left:5%">
<tr>
<td>
<input type="checkbox" name="share"  style="transform:scale(1.8);"/><font style="font-size:20px;font-weight:bold"> Share
</td>
<td>
<input type="checkbox" name="deposit"  style="transform:scale(1.8);"/> <font style="font-size:20px;font-weight:bold"> Deposit</b>
</td>

<td>
<input type="checkbox" name="loan"  style="transform:scale(1.8);"/> <font style="font-size:20px;font-weight:bold"> Loan</b>
</td>
</tr>
</table>
</fieldset>
</td>
<td>

</td>
</tr>

<tr  bgcolor="gray">
<td colspan="2">
</td>
</tr>

<tr bgcolor="gray">
<td colspan="2">
<br>&nbsp; &nbsp; <button class="btn btn-info btn-lg" style="font-size:20px;width:130px;height:45px" type="button" onclick="show()">
<span class="glyphicon glyphicon-file"><b>SHOW</span></button><br><br>
<table border="2" cellspacing="2" cellpadding="2" class="Blanktable" style="width:10%;max-width:10%;cursor:hand" 
id="table">
<tr bgcolor="#C0C0C0">
<td><b><font size="2px">SL.No</font></td>
<td><b><font size="2px">Vou.No</font></td>
<td><b><font size="2px">Head Name</font></td>
<td><b><font size="2px">Agent No</font></td>
<td><b><font size="2px">Acc No</font></td>
<td><b><font size="2px">Cer No</font></td>
<td><b><font size="2px">CR</font></td>
<td><b><font size="2px">DR</font></td>
<td><b><font size="2px">Tra By</font></td>
<td><b><font size="2px">Che No</font></td>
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
<td><b><font size="2px">SB Type</font></td>
<td><b><font size="2px">SB Acc.No</font></td>
<td style="visibility:hidden;"></td>
<td><center><a href="#"  style="color:blue" onmouseover="this.style.color='red'" onmouseout="this.style.color='blue'"
onclick="var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	for (var i=1;i<=rowcount1-1;i++)
	{
		document.getElementById(i).checked=true;
	}"
><b><font size="2px">CHECK</font> </a> / 
<a href="#" style="color:blue"  onmouseover="this.style.color='red'" onmouseout="this.style.color='blue'"
onclick="var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	for (var i=1;i<=rowcount1-1;i++)
	{
		document.getElementById(i).checked=false;
	}">
<b><font size="2px"> UNCHECK ALL</font></a></td>
<td><font color="red"><b><font size="2px">DELETE VOUCHER</font></td>
</tr>
</table><br>
</td>
</tr>

<tr>
<td colspan="2"><br><br>
<img id="loaimg" />
&nbsp;  &nbsp; &nbsp;
<button class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" type="button" onclick="insert()">
<span class="glyphicon glyphicon-save-file"><b>PASS</span></button>&nbsp;  &nbsp; &nbsp;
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
</form></center>
</div>
<div class="col-md-3"></div>
</div>
</div>
</div>	
</body>
</html>