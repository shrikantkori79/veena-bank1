<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0);  
	 document.getElementById('crenewterdep').focus();
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===49 || e.keyCode===97)  //1
		  window.open("crenewterdep.php","blankpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("crenewjoiterdep.php","blankpage");
	else if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("crenewmis.php","blankpage");
	else if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("cloterdep.php","blankpage");
	else if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("mistra.php","blankpage");
	  
	  if(e.keyCode===8)  //backspace 
		window.open("transaction.php","masterpage");
  };
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="crenewterdep.php" class="active" target="blankpage" id="crenewterdep">1&nbsp; Create New Term Deposit</a>
  <a href="crenewjoiterdep.php" class="active" target="blankpage">2&nbsp; Create New Joint Term Deposit</a>
    <a href="crenewmis.php" class="active" target="blankpage">3&nbsp; Create New Mis</a>
	<a href="cloterdep.php" class="active" target="blankpage">4&nbsp; Close Term Deposit</a>
	<a href="mistra.php" class="active" target="blankpage">5&nbsp; Mis Transaction</a>
  <a href="transaction.php" class="active"><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>