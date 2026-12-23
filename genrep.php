<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0); 
  document.getElementById('maicas').focus(); 	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===49 || e.keyCode===97)  //1
		  window.open("maincashreport.php","blankpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("generalledger.php","blankpage");
	else if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("trailbalancesheet.php","blankpage");
	else if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("report_reciept_payment.php","blankpage");
	else if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("profitorloss.php","blankpage");
	else if(e.keyCode===54 || e.keyCode===102)  //6
		window.open("balancesheet.php","blankpage");
		else if(e.keyCode===55 || e.keyCode===103)  //7
		window.open("goshware.php","blankpage");
	  
	  if(e.keyCode===8)  //backspace 
		window.open("reporting.php","masterpage");
  };
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="maincashreport.php" class="active" target="blankpage" id="maicas">1&nbsp; Main CashBook</a>
  <a href="generalledger.php" class="active" target="blankpage">2&nbsp; General Ledger</a>
   <a href="trailbalancesheet.php" class="active" target="blankpage">3&nbsp; Trail Balance-sheet</a>
  <a href="report_reciept_payment.php" class="active" target="blankpage">4&nbsp; Receipt Payment</a>
    <a href="profitorloss.php" class="active" target="blankpage">5&nbsp; Profit Loss</a>
	<a href="balancesheet.php" class="active" target="blankpage">6&nbsp; Balancesheet</a>
	<a href="goshware.php" class="active" target="blankpage">7&nbsp; Goshware</a>
  <a href="reporting.php" class="active"><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>