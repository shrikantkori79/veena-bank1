<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0);
	 document.getElementById('insloadeb').focus();
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  if(e.keyCode===49 || e.keyCode===97)  //1
		  window.open("insloadeb.php","blankpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("insloacre.php","blankpage");
	else if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("noninsloadeb.php","blankpage");
	else if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("noninsloacre.php","blankpage");
	else if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("deploadeb.php","blankpage");
	else if(e.keyCode===54 || e.keyCode===102)  //6
		window.open("deploacre.php","blankpage");
	  
	  if(e.keyCode===8)  //backspace 
		window.open("transaction.php","masterpage");
  };
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="insloadeb.php" class="active" target="blankpage" id="insloadeb">1&nbsp; Installment Loan Debit</a>
  <a href="insloacre.php" class="active" target="blankpage">2&nbsp; Installment Loan Credit</a>
   <a href="noninsloadeb.php" class="active" target="blankpage">3&nbsp; Non-Installment Loan Debit</a>
  <a href="noninsloacre.php" class="active" target="blankpage">4&nbsp; Non-Installment Loan Credit</a>
    <a href="deploadeb.php" class="active" target="blankpage">5&nbsp; Deposit Loan Debit</a>
	<a href="deploacre.php" class="active" target="blankpage">6&nbsp; Deposit Loan Credit</a>
  <a href="transaction.php" class="active" ><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>