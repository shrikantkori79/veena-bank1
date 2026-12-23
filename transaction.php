<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0);
document.getElementById('shatra').focus();	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	   if(e.shiftKey && (e.keyCode===49 || e.keyCode===97))  //shift 1
		window.open("bantra.php","blankpage");
	else if(e.keyCode===49 || e.keyCode===97)  //1
		  window.open("shatra.php","masterpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("sbtra.php","blankpage");
	else if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("terdeptra.php","masterpage");
	else if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("fdtra.php","masterpage");
	else if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("pigdeptra.php","masterpage");
	else if(e.keyCode===54 || e.keyCode===102)  //6
		window.open("recdeptra.php","masterpage");
	else if(e.keyCode===55 || e.keyCode===103)  //7
		window.open("loatra.php","masterpage");
	else if(e.keyCode===56 || e.keyCode===104)  //8
		window.open("othtra.php","blankpage");
	else if(e.keyCode===57 || e.keyCode===105)  //9
		window.open("incexptra.php","blankpage");
	
	  if(e.keyCode===8)  //backspace 
		window.open("masterpage.php","masterpage");
  };
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="shatra.php" class="active" id="shatra">1&nbsp; Share Transaction</a>
  <a href="sbtra.php" class="active" target="blankpage">2&nbsp; SB Transaction</a>
  <a href="terdeptra.php" class="active">3&nbsp; Term Deposit Transaction</a>
  <a href="fdtra.php" class="active">4&nbsp; FD Transaction</a>
  <a href="pigdeptra.php" class="active">5&nbsp; Pigmy Deposit Transaction</a>
  <a href="recdeptra.php" class="active">6&nbsp; Recurring Deposit Transaction</a>
  <a href="loatra.php" class="active">7&nbsp; Loan Transaction</a>
  <a href="othtra.php" class="active" target="blankpage">8&nbsp; Other Transaction</a>
  <a href="incexptra.php" class="active" target="blankpage">9&nbsp; Income And Expenses Transaction</a>
  <a href="bantra.php" class="active" target="blankpage">01&nbsp; Bank Transaction</a>
  <a href="masterpage.php" class="active"><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>