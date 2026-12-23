<?php
include 'session.php';
?>
<html>
<head>
<title>Master Page</title>
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="autobackup.js"></script>
<script>
/////////////Decrementing a counter_value When Users are close the window//////////////////
 window.onbeforeunload=function()
{
	  //	window.open("empty.php","blankpage");
	var xmlhttp=newobject();
	if(xmlhttp)
	{ 
		xmlhttp.open("GET","logout.php?",false);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
			{	
			}	
		}
		xmlhttp.send(null);
	}				
  };
window.onload=function(e){
	 window.history.forward(0);
  //Auto-Backup
  window.setInterval(function(){
	  var date=new Date();
	 // alert(date);
  autobackup();},1800000);
 };
 document.onkeydown=function(e)
  {
	   if(e.keyCode===116){return false;}  //F5 key Press (Refresh)
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
  };

</script>
</head>
<frameset cols="20%,90%">
	<frame src="masterpage.php" name="masterpage" style="background-color:#303030" 
	class="bakcol"/>
	<frame src="empty.php" name="blankpage" style="background-color:#505050"/>
</frameset>
</html>