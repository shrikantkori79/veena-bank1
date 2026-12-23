<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0);
document.getElementById('shadiv').focus();	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
		if(e.keyCode===49 || e.keyCode===97)  //1
			window.open("sharedividend.php","blankpage");
		else if(e.keyCode===50 || e.keyCode===98)  //2
			window.open("sbinterest.php","blankpage");
		else if(e.keyCode===51 || e.keyCode===99)  //3
			window.open("tdinterest.php","blankpage");
		else if(e.keyCode===52 || e.keyCode===100)  //4
			window.open("fdinterest.php","blankpage");
		else if(e.keyCode===53 || e.keyCode===101)  //5
			window.open("pigmyinterest.php","blankpage");
		else if(e.keyCode===54 || e.keyCode===102)  //6
			window.open("rdinterest.php","blankpage");
	  
	  if(e.keyCode===8)  //backspace 
		window.open("mastersetting.php","masterpage");
  };
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="sharedividend.php" class="active" target="blankpage" id="shadiv">1&nbsp; Share Divident</a>
  <a href="sbinterest.php" class="active" target="blankpage" >2&nbsp; SB Interest</a>
  <a href="tdinterest.php" class="active" target="blankpage" >3&nbsp; Term Deposit Interest</a>
  <a href="fdinterest.php" class="active" target="blankpage" >4&nbsp; Fixed Deposit Interest</a>
  <a href="pigmyinterest.php" class="active" target="blankpage" >5&nbsp; Pigmy Deposit Interest</a>
  <a href="rdinterest.php" class="active" target="blankpage" >6&nbsp; RD Interest</a>
  <a href="mastersetting.php" class="active"><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>