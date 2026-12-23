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
window.onload=function(e){
	 window.history.forward(0);
	  var table=document.getElementById("table");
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
var headname;
var ob;
var datecrdr;
var cb;
function generate()
{
	var bracod=document.form.bracod.value;
	var stadat1="";
	var enddat1="";
	var stadat=new Date(document.form.stadat.value);
	stadat1=document.form.stadat.value;
	var enddat=new Date(document.form.enddat.value);
	enddat1=document.form.enddat.value;
	var diffday=Math.round((enddat-stadat)/(1000*60*60*24));
	if(diffday>31)
		alert("Only 31 days are limited");
	else if(xmlhttp && bracod!=0)
	{ 
		//Showing loading image//////////////////
		document.getElementById("loaimg").src="loading_image.gif";
		xmlhttp.open("GET","goshwarerep.php?bracod="+bracod+"&dat="+stadat1+"&enddat="+enddat1,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
			{
			//alert(xmlhttp.responseText);
				document.getElementById("loaimg").src="";
				var data =xmlhttp.responseText.split("||");
				 if(data[0]==1)
				 {
					alert("Genereted Successfully");
					headname=JSON.parse(data[1]);
					ob=JSON.parse(data[2]);
					datecrdr=JSON.parse(data[3]);
					//alert(datecrdr);
					cb=JSON.parse(data[4]);
				 }
				else 
				{
					alert("Failed"); 
					alert(xmlhttp.responseText);
				}
			}	
		}
		xmlhttp.send(null);
	}
}
function show()
{
	var bracod=document.form.bracod.value;
	var branam=document.form.branam.value;
	//Print Date
	printdate();
			if(xmlhttp  && bracod!=0 )
			{ 
				var mywin=window.open("");
				var table=document.getElementById("table");
				table.style.visibility="visible";
				mywin.document.write(text); //Header File
				mywin.document.write('<hr>');
				mywin.document.write('<center><font size="4"><b>GOSHWARE REPORT</font></center><br>');
				mywin.document.write('<hr>');
				mywin.document.write('<b>Branch Code: '+bracod +'<br>');
				mywin.document.write('<b>Branch Name: '+branam +'<br>');
				mywin.document.write('<b>From: '+dat1+' To: '+dat2+'</b><br>');
				//Table title
				var table=document.getElementById("table");
				var rowcount1=table.rows.length;
				//////////First Row////////////////
				var row=table.insertRow(rowcount1);
				var tit1=row.insertCell(0);
				tit1.setAttribute('rowspan',2);
				tit1.innerHTML="<b>SL.No";
				var tit2=row.insertCell(1);
				tit2.setAttribute('rowspan',2);
				tit2.innerHTML="<b>Head Name";
				var tit3=row.insertCell(2);
				tit3.setAttribute('rowspan',2);
				tit3.innerHTML="<b>Old Balance";
				var stadat=new Date(document.form.stadat.value);
				var enddat=new Date(document.form.enddat.value);
				var diffday=Math.round((enddat-stadat)/(1000*60*60*24));
				for(var i=0;i<=diffday;i++)
				{
					var tit4=row.insertCell(3+i);
					tit4.setAttribute('colspan',2);
					var stadat=new Date(document.form.stadat.value);
					var dat=stadat.getUTCDate();
					stadat.setUTCDate(dat+i);
					var staday=stadat.getUTCDate();
					var stamon=stadat.getUTCMonth();
					var stayea=stadat.getUTCFullYear();
					var mon=stadat.toUTCString().split(' ')[2];
					tit4.style.textAlign="center";
					tit4.innerHTML="<b>"+staday+"<br>"+(mon)+"<br>"+stayea+"</b>";
				}
				var tit8=row.insertCell(3+i);
				tit8.setAttribute('rowspan',2);
				tit8.innerHTML="<b>Current Balance";
				///////////Second Row////////////////
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				for(var i=0;i<=(diffday*2);i=i+2)
				{
					var tit1=row.insertCell(i);
					tit1.innerHTML="<b>CR";
					var tit2=row.insertCell(i+1);
					tit2.innerHTML="<b>DR";
				}
				//////////Inserting Records in table///////
				var oldbal=0;
				var curbal=0;
				for(var i=0;i<headname.length;i++)
				{
					var rowcount1=table.rows.length;
					//var sta=1;
					for(var j=0;j<=(diffday*2);j=j+2)
					{
						if(Number(datecrdr[i][j])==0 && Number(datecrdr[i][j+1])==0)
							var sta=0;
						else
						{
							var sta=1;
							break;
						}
					}
					if(Number(ob[i])==0 && sta==0 && Number(cb[i])==0)
					{
					}
					else	
					{
						var row=table.insertRow(rowcount1);
						var tit1=row.insertCell(0);
						tit1.innerHTML="<b>"+(rowcount1-1)+"</b>";
						var tit2=row.insertCell(1);
						tit2.innerHTML="<b>"+headname[i]+"</b>";
						var tit3=row.insertCell(2);
						tit3.style.textAlign="right";
						if(Number(ob[i])==0)
							tit3.innerHTML="<b>"+Number(ob[i]);
						else
							tit3.innerHTML="<b>"+Number(ob[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b>";
						oldbal=oldbal+Number(ob[i]);
						for(var j=0;j<=(diffday*2);j=j+2)
						{
							var tit4=row.insertCell(3+j);
							tit4.style.textAlign="right";
							if(Number(datecrdr[i][j])==0)
								tit4.innerHTML=datecrdr[i][j];
							else
								tit4.innerHTML=Number(datecrdr[i][j]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b>";
							var tit4=row.insertCell(4+j);
							tit4.style.textAlign="right";
							if(Number(datecrdr[i][j+1])==0)
								tit4.innerHTML=datecrdr[i][j+1];
							else
								tit4.innerHTML=Number(datecrdr[i][j+1]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b>";
						}
						var tit4=row.insertCell(3+j);
						tit4.style.textAlign="right";
						if(Number(cb[i])==0)
							tit4.innerHTML="<b>"+Number(cb[i]);
						else
							tit4.innerHTML="<b>"+Number(cb[i]).toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",")+"</b>";
							curbal=curbal+Number(cb[i]);
					}
				}
				/////////////Adding Grand Total row////////////////////
				var table=document.getElementById("table");
				var rowcount1=table.rows.length;
				var row=table.insertRow(rowcount1);
				var tit1=row.insertCell(0);
				tit1.setAttribute('colspan',2);
				tit1.style.textAlign='right';
				tit1.innerHTML='<b>Total</b>';
				var tit1=row.insertCell(1);tit1.style.textAlign='right';
				tit1.innerHTML="<b>"+oldbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				for(var j=0;j<=(diffday*2);j=j+2)
				{
					var tit1=row.insertCell(2+j);
					tit1.style.textAlign='right';
					var daycrsum=0;
					var daydrsum=0;
					for (var i=2;i<=rowcount1-1;i++)
					{
						daycrsum=daycrsum+Number((table.rows[i].cells[3+j].innerHTML).replace(/\,/g,''));
						daydrsum=daydrsum+Number((table.rows[i].cells[4+j].innerHTML).replace(/\,/g,''));
					}
					if(daycrsum==0)
						tit1.innerHTML="<b>"+daycrsum;
					else
						tit1.innerHTML="<b>"+daycrsum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
					var tit1=row.insertCell(3+j);
					tit1.style.textAlign='right';
					if(daydrsum==0)
						tit1.innerHTML="<b>"+daydrsum;
					else
						tit1.innerHTML="<b>"+daydrsum.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				}
				var tit1=row.insertCell((diffday*2)+4);tit1.style.textAlign='right';
				if(curbal==0)
					tit1.innerHTML="<b>"+curbal;
				else
					tit1.innerHTML="<b>"+curbal.toFixed(2).toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");
				/////////////////////////////////////////////	
				
				mywin.document.write('<br><center>'+table.outerHTML+'</center>');
				var table=document.getElementById("table");
				table.style.visibility="hidden";
				
				//excel
				var html=text+"<br><center><font size='4'><b>GOSHWARE REPORT</font></center><br>"+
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
					<font color="white" size="5">GOSHWARE</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body" >	
		
<form name="form" id="form" >
<table  style="width:10%">
<?php
//Including Start Date ,End date,Branch Code and Branch Name 
include 'bracodnam.php';
?>

<tr >
<td colspan="4"><br></td>
</tr>

<tr style="background-color:gray;border-bottom:1px solid #000; border-top:1px solid #000;">
<td colspan="4" style="border-right:1px solid #000;border-left:1px solid #000;"><br>
<center>
<button type="button" onclick="generate()" class="btn btn-info" 
style="background-color:#172d44;width:170px;;height:45px;font-size:20px" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Generate </button>
<br><br>
<button type="button" onclick="show()" class="btn btn-info" 
style="background-color:#172d44;width:170px;;height:45px;font-size:20px" onmouseover="this.style.background='#2a537d';color:black" onmouseout="this.style.background='#172d44';color:white"
onfocus="this.style.background='#2a537d';color:black" onfocusout="this.style.background='#172d44';color:white">Show Report </button>
<br><br></td>
</tr>

<tr>
<td   colspan="4"><center><br>
<button type="button" class="btn btn-info"  style="width:140px;height:40px;font-size:18px" onclick="
								//Clearing the Table Values
	var table1=document.getElementById('table');
	var rowcount1=table1.rows.length;
	var j=0;
	for (var i=0;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	} 
							document.getElementById('form').reset();
							" >
<span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp; &nbsp;
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:150px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a>
<table border="1" cellspacing="0" cellpadding="2" class="Blanktable" id="table">
</table>
</td>
</tr>

</form></center>
</div>
</div>
</div>
</body>
</html>

