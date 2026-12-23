<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0);
document.getElementById('crenewfd').focus();	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===49 || e.keyCode===97)  //1
		  window.open("crenewfd.php","blankpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("crenewjoifd.php","blankpage");
	else if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("witfd.php","blankpage");
	  
	  if(e.keyCode===8)  //backspace 
		window.open("transaction.php","masterpage");
  };
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="crenewfd.php" class="active" target="blankpage" id="crenewfd">1&nbsp; Create New FD</a>
  <a href="crenewjoifd.php" class="active" target="blankpage">2&nbsp; Create New Joint FD</a>
  <a href="witfd.php" class="active" target="blankpage">3&nbsp; Withdrawal FD</a>
  <a href="transaction.php" class="active"><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>