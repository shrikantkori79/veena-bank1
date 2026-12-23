<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0);
document.getElementById('shacre').focus();	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===49 || e.keyCode===97)  //1
		  window.open("shacre.php","blankpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("shadeb.php","blankpage");
	  
	  if(e.keyCode===8)  //backspace 
		window.open("transaction.php","masterpage");
  };
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="shacre.php" class="active" target="blankpage" id="shacre">1&nbsp; Share Credit</a>
  <a href="shadeb.php" class="active" target="blankpage">2&nbsp; Share Debit</a>
  <a href="transaction.php" class="active"><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>