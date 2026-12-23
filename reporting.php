<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('brarep').focus(); 	 
 };
document.onkeydown=function(e)
  {
	  if(e.ctrlKey && (e.keyCode===85)){return false;}
	  
	  if(e.shiftKey && (e.keyCode===49 || e.keyCode===97))  //shift 1
		window.open("noninstallmentloanreport.php","blankpage");
	else if(e.shiftKey && (e.keyCode===50 || e.keyCode===98))  //shift 2
		window.open("depositeloanreport.php","blankpage");
		else if(e.shiftKey && (e.keyCode===51 || e.keyCode===99))  //shift 3
		window.open("loanfledgereport.php","blankpage");
	else if(e.shiftKey && (e.keyCode===52 || e.keyCode===100)) //shift 4
		window.open("incomeexpensereport.php","blankpage");
		else if(e.shiftKey && (e.keyCode===53 || e.keyCode===101))  //shift 5
		window.open("otherreport.php","blankpage");
	else if(e.shiftKey && (e.keyCode===54 || e.keyCode===102)) //shift 6
		window.open("othreports.php","masterpage");
		else if(e.shiftKey && (e.keyCode===55 || e.keyCode===103)) //shift 7
		window.open("genrep.php","masterpage");
	else if(e.keyCode===49 || e.keyCode===97)  //1
		  window.open("branchreport.php","blankpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("customerreport.php","blankpage");
	else if(e.keyCode===51 || e.keyCode===99)  //3 
		window.open("sharereport.php","blankpage");
	else if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("sbreport.php","blankpage");
	else if(e.keyCode===53 || e.keyCode===101)  //5  
		window.open("termdepositereport.php","blankpage");
	else if(e.keyCode===54 || e.keyCode===102)  //6
		window.open("fdreport.php","blankpage");
	else if(e.keyCode===55 || e.keyCode===103)  //7
		window.open("pigmydepositereport.php","blankpage");
	else if(e.keyCode===56 || e.keyCode===104)  //8
		window.open("reccuringdepositereport.php","blankpage");
	else if(e.keyCode===57 || e.keyCode===105)  //9
		window.open("installmentloanreport.php","blankpage");
	  
	  if(e.keyCode===8)  //backspace 
		window.open("masterpage.php","masterpage");
  };
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
<a href="branchreport.php" class="active" target="blankpage" id="brarep">1&nbsp; Branch Report</a>
<a href="customerreport.php" class="active" target="blankpage">2&nbsp; Customer Report</a>
<a href="sharereport.php" class="active" target="blankpage">3&nbsp; Share Report</a>
<a href="sbreport.php" class="active" target="blankpage">4&nbsp; SB Report</a>
<a href="termdepositereport.php" class="active" target="blankpage">5&nbsp; Term Deposit Report</a>
<a href="fdreport.php" class="active" target="blankpage">6&nbsp; Fixed Deposit Report</a>
<a href="pigmydepositereport.php" class="active" target="blankpage">7&nbsp; Pigmy Deposit Report</a>
<a href="reccuringdepositereport.php" class="active" target="blankpage">8&nbsp; Recurring Deposit Report</a>
<a href="installmentloanreport.php" class="active" target="blankpage">9&nbsp; Installment Loan Report</a>
<a href="noninstallmentloanreport.php" class="active" target="blankpage">01&nbsp; Non-Installment Loan Report</a>


<a href="depositeloanreport.php" class="active" target="blankpage">02&nbsp; Deposit Loan Report</a>

<!-- --------------------Updating Bank Tranasaction Report ---------------------- -->
<a href="banktransctionreport.php" class="active" target="blankpage">03&nbsp; Bank Tranasaction Report</a>
<!-- --------------------Updated Bank Tranasaction Report ---------------------- -->
<a href="loanfledgereport.php" class="active" target="blankpage">04&nbsp; Loan Fledge Report</a>
<a href="incomeexpensereport.php" class="active" target="blankpage">05&nbsp; Income Expenses Report</a>
<a href="otherreport.php" class="active" target="blankpage">06&nbsp; Nidhi Report</a>
<a href="othreports.php" class="active" >07&nbsp; Other Reports</a>
<a href="genrep.php" class="active">08&nbsp; General Report</a>
<a href="masterpage.php" class="active"><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>
