<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0);
document.getElementById('dirmas').focus(); 	 
 };
document.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	 if(e.shiftKey && (e.keyCode===49 || e.keyCode===97))  //shift 1
		window.open("incexpmas.php","masterpage");
	else if(e.shiftKey && (e.keyCode===50 || e.keyCode===98))  //shift 2
		window.open("bankmas.php","masterpage");
	else if(e.shiftKey && (e.keyCode===51 || e.keyCode===99))  //shift 3
		window.open("othhedmas.php","masterpage");
	else if(e.shiftKey && (e.keyCode===52 || e.keyCode===100))  //shift 4
		window.open("intupdation.php","masterpage");
	else if(e.shiftKey && (e.keyCode===53 || e.keyCode===101))  //shift 5
		window.open("balancesheetdesign.php","blankpage");
	else if(e.shiftKey && (e.keyCode===54 || e.keyCode===102))  //shift 6
		window.open("reportheads.php","blankpage");
		else if(e.shiftKey && (e.keyCode===55 || e.keyCode===103))  //shift 7
		window.open("reportfontsize.php","blankpage");
	else if(e.shiftKey && (e.keyCode===56 || e.keyCode===104))  //shift 8
		window.open("carrieprofitorloss.php","blankpage");
	
	/* else if(e.keyCode===49)  //1
		  window.open("bramas.php","blankpage"); */
	else if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("dirmas.php","blankpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("heamas.php","blankpage");
	else if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("shamas.php","blankpage");
	else if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("sbmas.php","blankpage");
	else if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("terdepmas.php","blankpage");
	else if(e.keyCode===54 || e.keyCode===102)  //6
		window.open("fixdepmas.php","blankpage");
	else if(e.keyCode===55 || e.keyCode===103)  //7
		window.open("pigdepmas.php","blankpage");
	else if(e.keyCode===56 || e.keyCode===104)  //8
		window.open("recdepmas.php","blankpage");
		else if(e.keyCode===57 || e.keyCode===105)  //9
		window.open("loamas.php","blankpage");
	
	else if(e.keyCode===8)  //backspace 
		window.open("masterpage.php","masterpage");
};
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <!---<a href="bramas.php" class="active" target="blankpage" id="bramas">1.Branch Master</a>--->
  <a href="dirmas.php" class="active" target="blankpage" id="dirmas" >1&nbsp; Director Master</a>
  <a href="heamas.php" class="active" target="blankpage">2&nbsp; Head Master</a>
  <a href="shamas.php" class="active" target="blankpage">3&nbsp; Share Master</a>
  <a href="sbmas.php" class="active" target="blankpage">4&nbsp; SB Master</a>
  <a href="terdepmas.php" class="active" target="blankpage">5&nbsp; Term Deposit Master</a>
  <a href="fixdepmas.php" class="active" target="blankpage">6&nbsp; Fixed Deposit Master</a>
  <a href="pigdepmas.php" class="active" target="blankpage">7&nbsp; Pigmy Deposit Master</a>
  <a href="recdepmas.php" class="active" target="blankpage">8&nbsp; Recurring Deposit Master</a>
  <a href="loamas.php" class="active" target="blankpage" >9&nbsp; Loan Master</a>
  <a href="incexpmas.php" class="active" >01&nbsp; Income Expense Master</a>
  <a href="bankmas.php" class="active" >02&nbsp; Bank Master</a>
  <a href="othhedmas.php" class="active" >03&nbsp; Other Head Master</a>
  <a href="intupdation.php" class="active" >04&nbsp; Interest Updation</a>
  <a href="balancesheetdesign.php" class="active" target="blankpage" >05&nbsp; Balancesheet Design</a>
  <a href="reportheads.php" class="active" target="blankpage" >06&nbsp; Report Head Titles</a>
  <a href="reportfontsize.php" class="active" target="blankpage" >07&nbsp; Report Setting</a>
  <a href="carrieprofitorloss.php" class="active" target="blankpage" >08&nbsp; Carry old Profit/Loss</a>
  <a href="masterpage.php" class="active" ><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>