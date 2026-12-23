<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0); 
	 document.getElementById('crenewinc').focus();
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===49 || e.keyCode===97)  //1
		  window.open("crenewincexphea.php","blankpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("crenewincexpsubhea.php","blankpage");
	  if(e.keyCode===8)  //backspace 
		window.open("mastersetting.php","masterpage");
  };
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="crenewincexphea.php" class="active" target="blankpage" id="crenewinc">1&nbsp; Create New Income <br>Expense Head</a>
  <a href="crenewincexpsubhea.php" class="active" target="blankpage" >2&nbsp; Create New Income<br> Expense Sub-Head</a>
  <a href="mastersetting.php" class="active"><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>