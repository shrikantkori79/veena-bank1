<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e)
{
	window.history.forward(0);
    document.getElementById('crenewcus').focus();	 
};
document.onkeydown=function(e)
{
	if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.shiftKey && (e.keyCode===49 || e.keyCode===97))  //shift 1
		window.open("newnoninsloa.php","blankpage");
	if(e.shiftKey && (e.keyCode===50 || e.keyCode===98))  //shift 1
		window.open("newdeploa.php","blankpage");
		
	else if(e.keyCode===49 || e.keyCode===97)  //1
		  window.open("crenewcus.php","blankpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("crenewjoicus.php","blankpage");
	else if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("cusblock.php","blankpage");
	else if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("newsha.php","blankpage");
	else if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("newsb.php","blankpage");
	else if(e.keyCode===54 || e.keyCode===102)  //6
		window.open("newjoisb.php","blankpage");
	else if(e.keyCode===55 || e.keyCode===103)  //7
		window.open("newrd.php","blankpage");
	else if(e.keyCode===56 || e.keyCode===104)  //8
		window.open("newpigacc.php","blankpage");
	else if(e.keyCode===57 || e.keyCode===105)  //9
		window.open("newinsloa.php","blankpage");
	  if(e.keyCode===8)  //backspace 
		window.open("masterpage.php","masterpage");
};
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="crenewcus.php" class="active" target="blankpage" id="crenewcus">1&nbsp; Create New Customer</a>
  <a href="crenewjoicus.php" class="active" target="blankpage">2&nbsp; Create New Joint Customer</a>
  <a href="cusblock.php" class="active" target="blankpage">3&nbsp; Customer Block</a>
  <a href="newsha.php" class="active" target="blankpage">4&nbsp; New Share</a>
  <a href="newsb.php" class="active" target="blankpage">5&nbsp; New SB</a>
  <a href="newjoisb.php" class="active" target="blankpage">6&nbsp; New Joint SB</a>
  <a href="newrd.php" class="active" target="blankpage">7&nbsp; New RD</a>
  <a href="newpigacc.php" class="active" target="blankpage">8&nbsp; New Pigmy Account</a>
  <a href="newinsloa.php" class="active" target="blankpage">9&nbsp; New Installment Loan</a>
  <a href="newnoninsloa.php" class="active" target="blankpage">01&nbsp; New Non-Installment Loan</a>
  <a href="newdeploa.php" class="active" target="blankpage">02&nbsp; New Deposit Loan</a>
  <a href="masterpage.php" class="active"><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>