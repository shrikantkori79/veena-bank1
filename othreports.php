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
		  window.open("baddibill.php","blankpage");
	else if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("ncl.php","blankpage");
	else if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("NPA.php","blankpage");
	else if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("dcb.php","blankpage");
	else if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("dap.php","blankpage");
	else if(e.keyCode===54 || e.keyCode===102)  //6
		window.open("","blankpage");
	  
	  if(e.keyCode===8)  //backspace 
		window.open("reporting.php","masterpage");
  };
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="baddibill.php" class="active" target="blankpage" id="maicas">1&nbsp; Baddi Bill</a>
 <!--- <a href="kulavaryadi.php" class="active" target="blankpage">2&nbsp; Kulavar Yadi</a>---->
   <a href="ncl.php" class="active" target="blankpage">2&nbsp; NCL</a>
  <a href="NPA.php" class="active" target="blankpage">3&nbsp; NPA</a>
    <a href="dcb.php" class="active" target="blankpage">4&nbsp; DCB</a>
	<a href="dap.php" class="active" target="blankpage">5&nbsp; DAP</a>
	<a href="rcspacs.php" class="active" target="blankpage">6&nbsp; RCS-PACS</a>
  <a href="reporting.php" class="active"><font color="yellow" size="6"><b><= BACK</a>
</div>
</body>
</html>