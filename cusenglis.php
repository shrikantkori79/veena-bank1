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
<script src="cusinfo.js"></script>
<script>
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
  };
 window.onload=function(e){
	 window.history.forward(0);
	var table1=document.getElementById("table1");
	var rowcount1=table1.rows.length;
	//Clearing the Table Values
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}

var table=document.getElementById("table1");
	var rowcount=table.rows.length;
	var cnt1=1;
	alert(cusdata);
	//var cusdata=generate();
for(var i=0;i<cusdata.length;i++)
{
	var row=table.insertRow(rowcount+i);
	var cell1=row.insertCell(0);
	cell1.innerHTML=cnt1;
	var cell2=row.insertCell(1);
	cell2.innerHTML=cusdata[i][3];
	var cell3=row.insertCell(2);
	cell3.innerHTML=cusdata[i][4];
	
	cnt1++;	
}	
 };	 
</script>
</head>
<body oncontextmenu="return false">
<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>

<div class="scrollit">
<table border="2" class="Blanktable" id="table1">
<tr><center>Directors List</center>
<td>Sl.No</td>
<td>Cusid</td>
<td>Date </td>
</tr>
</table></div>
</body>
</html>