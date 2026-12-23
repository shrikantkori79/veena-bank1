<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0); 
document.getElementById('pigagepos').focus();	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===49 || e.keyCode===97)  //1
		  window.open("pigagepos.php","blankpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("pigaccpos.php","blankpage");
	else if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("pigparpay.php","blankpage");
	else if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("clopig.php","blankpage");
	else if(e.keyCode===53 || e.keyCode===102)  //5
		window.open("pigagecom.php","blankpage");
	  
	  if(e.keyCode===8)  //backspace 
		window.open("transaction.php","masterpage");
  };
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="pigagepos.php" class="active" target="blankpage" id="pigagepos" >1&nbsp; Pigmy Agent Posting</a>
  <a href="pigaccpos.php" class="active" target="blankpage">2&nbsp; Pigmy Account Posting</a>
    <a href="pigparpay.php" class="active" target="blankpage">3&nbsp; Pigmy Part Payment</a>
	<a href="clopig.php" class="active" target="blankpage">4&nbsp; Close Pigmy</a>
	<a href="pigagecom.php" class="active" target="blankpage">5&nbsp; Pigmy Agent Commission</a>
  <a href="transaction.php" class="active"><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>