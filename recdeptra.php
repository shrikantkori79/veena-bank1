<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0);
document.getElementById('rddep').focus();	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===49 || e.keyCode===97)  //1
		  window.open("rddep.php","blankpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("clord.php","blankpage");
	else if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("rdagecom.php","blankpage");
	  
	  if(e.keyCode===8)  //backspace 
		window.open("transaction.php","masterpage");
  };
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="rddep.php" class="active" target="blankpage" id="rddep">1&nbsp; RD Deposit</a>
  <a href="clord.php" class="active" target="blankpage">2&nbsp; Close RD</a>
  <a href="rdagecom.php" class="active" target="blankpage">3&nbsp; RD Agent Commission</a>
  <a href="transaction.php" class="active"><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>