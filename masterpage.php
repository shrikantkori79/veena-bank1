<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	$sql="select joidat,namofuse,lognam,pas,pashin,allvouedi,alledi,alldatloc,allbacdatent,allvoutra,allmasset,allacccre,useadd,mobnum,allusecre,bracod,allpasoffper,allcasent
	from userlogin where lognam='".$_SESSION['username']."' and bracod='".$_SESSION['branchcode']."'";
	$result=mysqli_query($con,$sql);
	if($result)
	  {
		  $res=mysqli_fetch_array($result);
		  $allvouedi=$res[5];
		  $alledi=$res[6];
		  $alldatloc=$res[7];
		  $allbacdatent=$res[8];
		  $allvoutra=$res[9];
		  $allmasset=$res[10];
		  $allacccre=$res[11];
		  $allusecre=$res[14];
		  $allpasoffper=$res[16];
		  $allcasent=$res[17];
		  if($allmasset==1 && $allacccre==1 && $allvoutra==1 && $alldatloc==1)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("mastersetting.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("createaccount.php","masterpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("transaction.php","masterpage");
	if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("seamem.php","blankpage");
	/* if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("carrieprofitorloss.php","blankpage"); */
		if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("reporting.php","masterpage");
	if(e.keyCode===54 || e.keyCode===102)  //6
		window.open("datelock.php","blankpage");
		
	if(e.keyCode===57)  //9
		window.open("","blankpage");  
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}		
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="mastersetting.php" class="active" id="masset">1&nbsp; Master Settings</a>
  <a href="createaccount.php" class="active">2&nbsp; Create Account</a>
  <a href="transaction.php" class="active">3&nbsp; Transactions</a>
  <a href="seamem.php" class="active" target="blankpage">4&nbsp; Search Member</a>
  <!----<a href="carrieprofitorloss.php" class="active" target="blankpage">5&nbsp; Close Accounting Year</a>--->
  <a href="reporting.php" class="active">5&nbsp; Reporting</a>
   <a href="datelock.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Day Close</a>
		  <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{
					if(e.keyCode===55 || e.keyCode===103)  //7.Passing Officer
						window.open("passingofficer.php","blankpage"); 
					if(e.keyCode===56 || e.keyCode===104)  //8.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===57 || e.keyCode===105)  //9.Contra voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">8&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
				<script>
				window.onkeydown=function(e)
				{
					if(e.keyCode===55 || e.keyCode===103)  //7.Passing Officer
						window.open("casherform.php","blankpage"); 
					if(e.keyCode===56 || e.keyCode===104)  //8.Cashier
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">8&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{
					if(e.keyCode===55 || e.keyCode===103)  //7.Passing Officer
						window.open("passingofficer.php","blankpage"); 
					if(e.keyCode===56 || e.keyCode===104)  //8.Cashier
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">8&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 
	 
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" 
 onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==0 && $allacccre==1 && $allvoutra==1 && $alldatloc==1)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("createaccount.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("transaction.php","masterpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("seamem.php","blankpage");
	if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("reporting.php","masterpage");
	if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("datelock.php","blankpage");
		 /*if(e.keyCode===56)  //8
		window.open("","blankpage"); */
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="createaccount.php" class="active">1&nbsp; Create Account</a>
  <a href="transaction.php" class="active">2&nbsp; Transactions</a>
  <a href="seamem.php" class="active" target="blankpage">3&nbsp; Search Member</a>
  <a href="reporting.php" class="active">4&nbsp; Reporting</a>
   <a href="datelock.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Day Close</a>
   <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{
					if(e.keyCode===54 || e.keyCode===102)  //6.Passing Officer
						window.open("passingofficer.php","blankpage"); 
					if(e.keyCode===55 || e.keyCode===103)  //7.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===56 || e.keyCode===104)  //8.Contra voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">8&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
				<script>
				window.onkeydown=function(e)
				{
					if(e.keyCode===54 || e.keyCode===102)  //6.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{
					if(e.keyCode===54 || e.keyCode===102)  //6.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==1 && $allacccre==0 && $allvoutra==1 && $alldatloc==1)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("mastersetting.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("transaction.php","masterpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("seamem.php","blankpage");
	if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("reporting.php","masterpage");
	if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("datelock.php","blankpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="mastersetting.php" class="active" id="masset">1&nbsp; Master Settings</a>
  <a href="transaction.php" class="active">2&nbsp; Transactions</a>
  <a href="seamem.php" class="active" target="blankpage">3&nbsp; Search Member</a>
  <a href="reporting.php" class="active">4&nbsp; Reporting</a>
   <a href="datelock.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Day Close</a>
    <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{
					if(e.keyCode===54 || e.keyCode===102)  //6.Passing Officer
						window.open("passingofficer.php","blankpage"); 
					if(e.keyCode===55 || e.keyCode===103)  //7.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===56 || e.keyCode===104)  //8.Contra voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">8&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
				<script>
				window.onkeydown=function(e)
				{
					if(e.keyCode===54 || e.keyCode===102)  //6.Cashier
						window.open("casherform.php","blankpage"); 
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{
					if(e.keyCode===54 || e.keyCode===102)  //6.Passing Officer
						window.open("passingofficer.php","blankpage"); 
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==1 && $allacccre==1 && $allvoutra==0 && $alldatloc==1)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("mastersetting.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("createaccount.php","masterpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("seamem.php","blankpage");
	if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("reporting.php","masterpage");
	if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("datelock.php","blankpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="mastersetting.php" class="active" id="masset">1&nbsp; Master Settings</a>
  <a href="createaccount.php" class="active">2&nbsp; Create Account</a>
  <a href="seamem.php" class="active" target="blankpage">3&nbsp; Search Member</a>
  <a href="reporting.php" class="active">4&nbsp; Reporting</a>
   <a href="datelock.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Day Close</a>
   <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{
					if(e.keyCode===54 || e.keyCode===102)  //6.Passing Officer
						window.open("passingofficer.php","blankpage"); 
					if(e.keyCode===55 || e.keyCode===103)  //7.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===56 || e.keyCode===104)  //8.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">8&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===54 || e.keyCode===102)  //6.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===54 || e.keyCode===102)  //6.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==1 && $allacccre==1 && $allvoutra==1 && $alldatloc==0)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("mastersetting.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("createaccount.php","masterpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("transaction.php","masterpage");
	if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("seamem.php","blankpage");
	if(e.keyCode===53 || e.keyCode===101)  //5
		window.open("reporting.php","masterpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="mastersetting.php" class="active" id="masset">1&nbsp; Master Settings</a>
  <a href="createaccount.php" class="active">2&nbsp; Create Account</a>
  <a href="transaction.php" class="active">3&nbsp; Transactions</a>
  <a href="seamem.php" class="active" target="blankpage">4&nbsp; Search Member</a>
  <a href="reporting.php" class="active">5&nbsp; Reporting</a>
   <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===54 || e.keyCode===102)  //6.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===56 || e.keyCode===104)  //8.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">8&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===54 || e.keyCode===102)  //6.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===54 || e.keyCode===102)  //6.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==1 && $allacccre==1 && $allvoutra==0 && $alldatloc==0)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("mastersetting.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("createaccount.php","masterpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("seamem.php","blankpage");
	if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("reporting.php","masterpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="mastersetting.php" class="active" id="masset">1&nbsp; Master Settings</a>
  <a href="createaccount.php" class="active">2&nbsp; Create Account</a>
  <a href="seamem.php" class="active" target="blankpage">3&nbsp; Search Member</a>
  <a href="reporting.php" class="active">4&nbsp; Reporting</a>
  <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==1 && $allacccre==0 && $allvoutra==1 && $alldatloc==0)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("mastersetting.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("transaction.php","masterpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("seamem.php","blankpage");
	if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("reporting.php","masterpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="mastersetting.php" class="active" id="masset">1&nbsp; Master Settings</a>
  <a href="transaction.php" class="active">2&nbsp; Transactions</a>
  <a href="seamem.php" class="active" target="blankpage">3&nbsp; Search Member</a>
  <a href="reporting.php" class="active">4&nbsp; Reporting</a>
   <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==1 && $allacccre==0 && $allvoutra==0 && $alldatloc==1)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("mastersetting.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("seamem.php","blankpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("reporting.php","masterpage");
	if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("datelock.php","blankpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="mastersetting.php" class="active" id="masset">1&nbsp; Master Settings</a>
  <a href="seamem.php" class="active" target="blankpage">2&nbsp; Search Member</a>
  <a href="reporting.php" class="active">3&nbsp; Reporting</a>
   <a href="datelock.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Day Close</a>
   <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
			<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==1 && $allacccre==0 && $allvoutra==0 && $alldatloc==0)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("mastersetting.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("seamem.php","blankpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("reporting.php","masterpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="mastersetting.php" class="active" id="masset">1&nbsp; Master Settings</a>
  <a href="seamem.php" class="active" target="blankpage">2&nbsp; Search Member</a>
  <a href="reporting.php" class="active">3&nbsp; Reporting</a>
 <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===52 || e.keyCode===100)  //4.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===52 || e.keyCode===100)  //4.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===52 || e.keyCode===100)  //4.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==0 && $allacccre==1 && $allvoutra==1 && $alldatloc==0)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("createaccount.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("transaction.php","masterpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("seamem.php","blankpage");
	if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("reporting.php","masterpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="createaccount.php" class="active">1&nbsp; Create Account</a>
  <a href="transaction.php" class="active">2&nbsp; Transactions</a>
  <a href="seamem.php" class="active" target="blankpage">3&nbsp; Search Member</a>
  <a href="reporting.php" class="active">4&nbsp; Reporting</a>
   <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==0 && $allacccre==1 && $allvoutra==0 && $alldatloc==1)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("createaccount.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("seamem.php","blankpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("reporting.php","masterpage");
	if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("datelock.php","blankpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="createaccount.php" class="active">1&nbsp; Create Account</a>
  <a href="seamem.php" class="active" target="blankpage">2&nbsp; Search Member</a>
  <a href="reporting.php" class="active">3&nbsp; Reporting</a>
   <a href="datelock.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Day Close</a>
   <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
			<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==0 && $allacccre==1 && $allvoutra==0 && $alldatloc==0)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("createaccount.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("seamem.php","blankpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("reporting.php","masterpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="createaccount.php" class="active">1&nbsp; Create Account</a>
  <a href="seamem.php" class="active" target="blankpage">2&nbsp; Search Member</a>
  <a href="reporting.php" class="active">3&nbsp; Reporting</a>
   <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===52 || e.keyCode===100)  //4.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===52 || e.keyCode===100)  //4.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===52 || e.keyCode===100)  //4.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==0 && $allacccre==0 && $allvoutra==1 && $alldatloc==1)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("transaction.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("seamem.php","blankpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("reporting.php","masterpage");
	if(e.keyCode===52 || e.keyCode===100)  //4
		window.open("datelock.php","blankpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="transaction.php" class="active">1&nbsp; Transactions</a>
  <a href="seamem.php" class="active" target="blankpage">2&nbsp; Search Member</a>
  <a href="carrieprofitorloss.php" class="active" target="blankpage">3&nbsp; Close Accounting Year</a>
  <a href="reporting.php" class="active">4&nbsp; Reporting</a>
    <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===55 || e.keyCode===103)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">7&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
		<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //6.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //7.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
			<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===53 || e.keyCode===101)  //5.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==0 && $allacccre==0 && $allvoutra==1 && $alldatloc==0)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("transaction.php","masterpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("seamem.php","blankpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("reporting.php","masterpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="transaction.php" class="active">1&nbsp; Transactions</a>
  <a href="seamem.php" class="active" target="blankpage">2&nbsp; Search Member</a>
  <a href="reporting.php" class="active">3&nbsp; Reporting</a>
  <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===52 || e.keyCode===100)  //4.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
			<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===52 || e.keyCode===100)  //4.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
			<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===52 || e.keyCode===100)  //4.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Cashier
						window.open("casherform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==0 && $allacccre==0 && $allvoutra==0 && $alldatloc==1)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("seamem.php","blankpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("reporting.php","masterpage");
	if(e.keyCode===51 || e.keyCode===99)  //3
		window.open("datelock.php","blankpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}			
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="seamem.php" class="active" target="blankpage">1&nbsp; Search Member</a>
  <a href="carrieprofitorloss.php" class="active" target="blankpage">2&nbsp; Close Accounting Year</a>
  <a href="reporting.php" class="active">3&nbsp; Reporting</a>
    <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===52 || e.keyCode===100)  //4.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===54 || e.keyCode===102)  //6.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">6&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===52 || e.keyCode===100)  //4.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Cashier</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===52 || e.keyCode===100)  //4.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  else if($allmasset==0 && $allacccre==0 && $allvoutra==0 && $alldatloc==0)
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script src="xmlobject.js"></script>
<script src="backup.js"></script>
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('masset').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49 || e.keyCode===97)  //1
		window.open("seamem.php","blankpage");
	if(e.keyCode===50 || e.keyCode===98)  //2
		window.open("reporting.php","masterpage");
	if(e.keyCode===27)  //escape
	{
		backup();
		window.open("index.php","_parent");
	}		
}
</script>
</head>
<body oncontextmenu="return false" bgcolor="#303030">
<div class="vertical-menu">
  <a href="seamem.php" class="active" target="blankpage">1&nbsp; Search Member</a>
  <a href="reporting.php" class="active">2&nbsp; Reporting</a>
   <?php 
		  if($allpasoffper==1 && $allcasent==1)
		  {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===51 || e.keyCode===99)  //3.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===52 || e.keyCode===100)  //4.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===53 || e.keyCode===101)  //5.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
				<a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">3&nbsp; Passing Officer</a>
				<a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Cashier</a>
				<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">5&nbsp; Contra Voucher</a>
				<!---<a href="pasoffenaordes.php" class="active" target="blankpage" style="color:#ffff99">9&nbsp; Set / Unset Passing <br> &nbsp; &nbsp; Officer Permission</a>-->
	 <?php }
	 else if($allpasoffper==0 && $allcasent==1)
	 {?>
			<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===51 || e.keyCode===99)  //3.Cashier
						window.open("casherform.php","blankpage");
					if(e.keyCode===52 || e.keyCode===100)  //4.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="casherform.php" class="active" target="blankpage" style="color:#ffff99">3&nbsp; Cashier</a>
		<a href="" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Contra Voucher</a>	
	 <?php }
	 else if($allpasoffper==1 && $allcasent==0)
	 {?>
				<script>
				window.onkeydown=function(e)
				{ 
					if(e.keyCode===51 || e.keyCode===99)  //3.Passing Officer
						window.open("passingofficer.php","blankpage");
					if(e.keyCode===52 || e.keyCode===100)  //4.Contra Voucher
						window.open("contraform.php","blankpage");
				}
				</script>
		 <a href="passingofficer.php" class="active" target="blankpage" style="color:#ffff99">3&nbsp; Passing Officer</a>
		<a href="contraform.php" class="active" target="blankpage" style="color:#ffff99">4&nbsp; Contra Voucher</a>	
	 <?php } ?>
	 <br>
 <button type="button"  style="background-color:#172d44;width:170px;height:35px;cursor:hand;color:white;border-radius:6px" onmouseout="this.style.background='#172d44';color:white" 
  onmouseover="this.style.background='#2a537d';color:black" onclick="backup()">
<font size="4"><b>BACKUP</font></button>
  <br><br><button type="button"  style="background-color:#371a14;width:170px;height:35px;cursor:hand;border-radius:6px;color:white" onmouseout="this.style.background='#371a14';" 
  onmouseover="this.style.background='#853427';" onclick="
  var msg=confirm('Do you Want to Logout?');
  if(msg)
	  window.open('index.php','_parent');
  else
	  alert('You Have Canceled');">
<font size="4"><b>LOGOUT</font></button>
</div>
</body>
</html>
 <?php
		  }
		  /* else
		  {
			  ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="master.css">
<script>
window.onload=function(e){
	 window.history.forward(0);
  document.getElementById('tra').focus(); 
 };
window.onkeydown=function(e)
{
	 if(e.ctrlKey && (e.keyCode===85)){return false;}
	if(e.keyCode===49)  //1
		window.open("transaction.php","masterpage");
	if(e.keyCode===50)  //2
		window.open("seamem.php","blankpage");
	if(e.keyCode===51)  //3
		window.open("");
	if(e.keyCode===52)  //4
		window.open("reporting.php","masterpage");
			if(e.keyCode===53)  //5
		window.open("datelock.php","blankpage");
	if(e.keyCode===27)  //escape
		window.open("index.php","_parent");		
}
</script>
</head>
<body oncontextmenu="return false">
<div class="vertical-menu">
  <a href="transaction.php" class="active" id="tra">1.Transactions</a>
  <a href="seamem.php" class="active" target="blankpage">2.Search Member</a>
  <a href="" class="active">3.Close Accounting Year</a>
  <a href="reporting.php" class="active">4.Reporting</a>
     <a href="datelock.php" class="active" target="blankpage" style="color:#ffff99">5.Day Close</a>
<a href="index.php" class="active" target="_parent"><h2>
<font color="#feb588" >LOGOUT</font></a>
</div>
</body>
</html>
			  <?php
		  } */
	  }
 }
 if(isset($_POST['conbacup']) && ($_POST["sta"]==1))
{
	date_default_timezone_set("Asia/Kolkata");
	$sql="select plaeng from place";
   $result=mysqli_query($con,$sql);
   $row=mysqli_num_rows($result);
   if($row>0)
   {
		$res1=mysqli_fetch_array($result);
		 $date=$res1[0]."_".date("Y_m_d")."_Time_".date("h_i_sa");
   }
   else
	$date=date("Y_m_d")."_Time_".date("h_i_sa");
  exec('E:\wamp\bin\mysql\mysql5.6.12\bin\mysqldump.exe -uroot bankdb --no-create-info --complete-insert > E:\ImportDatabaseFiles\Console_Bank_'.$date.'.sql',$output, $return);
  if(!$return)
	  echo"<script>alert('Backup is Successeful')</script>";
  else
	  echo"<script>alert('Backup is failed')</script>";
}
?>
<html>
<head>
<script>
function message()
{
	
	var msg=confirm('Do You Want To Backup for Consolidation?');
	if(msg)
		document.form.sta.value=1;
	else
	{
		alert("You Have Cancled");
		document.form.sta.value=2;
	}
	//alert(document.form.sta.value);
}
</script>
</head>
<body>
<form method="POST" action="<?php $_PHP_SELF;?>" onsubmit="return message();" name="form">
<input type="hidden" name="sta" />
 <button type="submit"  style="background-color:#172d44;width:170px;height:55px;cursor:hand;color:white;border-radius:6px;margin-top:-25%" onmouseout="this.style.background='#172d44';color:white" 
  name="conbacup" onmouseover="this.style.background='#2a537d';color:black">
<font size="3"><b>BACKUP FOR<br>CONSOLIDATION</font></button>
</form>
</body>
</html>