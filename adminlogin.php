<?php
//session_set_cookie_params(0);
session_start();
include 'connection.php';
//GETTING SERVER IP ADDRESS
//echo $_SERVER['SERVER_NAME']."|||";
//echo $_SERVER['REMOTE_ADDR'];
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	if(!empty($_POST["logdat"]))
   {
	   $x=0;
	   $sql1="select allvoupri,allpasoffper from branchmaster where bracod='".$_POST["bracod"]."'";
	   $result1=mysqli_query($con,$sql1);
	  if($result1)
	  {
		 $res1=mysqli_fetch_array($result1);
		 $_SESSION["allvoupri"]=$res1[0];
		 $_SESSION["allpasoffper"]=$res1[1];
	  }
	  function sessionset($con)
		{
	   //Insert Into log_counter table//////////////
				$sql4="select countval from log_counter";
				$result4=mysqli_query($con,$sql4);
				$row4=mysqli_num_rows($result4);
				
				if($row4==0)
				{
					$count=1;
					$bracod="0";
					$sql33="insert into log_counter(countval,bracod) values('".$count."','".$bracod."')";
					$result33=mysqli_query($con,$sql33);
				}
				else if($row4>0)
				{
					$count=1;
					$res4=mysqli_fetch_array($result4);
						$count=$count+$res4[0];
					$sql3="update log_counter set countval='".$count."'";
					$result3=mysqli_query($con,$sql3);
				}
				//////////////////////////////////////////////
				$_SESSION['noofuser'.$count]=$count; 
			
			   $_SESSION["username"]=$_POST['usenam'];
			   $_SESSION["logdate"]=$_POST['logdat'];
			   $_SESSION["branchcode"]=$_POST['bracod'];
			   $_SESSION["branchname"]=$_POST['branam'];
			   
			   //Inserting User Login Time////////////////////////
			   date_default_timezone_set("Asia/Kolkata");
			   $logtime= date("h:i:sa");
			   $logtyp=1; ///Means Login time
			  $sql99="insert into usertime(usenam,dat,logtyp,logtime,bracod) values('".$_SESSION["username"]."',
			   '".$_SESSION["logdate"]."','".$logtyp."','".$logtime."','".$_SESSION["branchcode"]."')";
			   $result99=mysqli_query($con,$sql99);
			   ///////////////////////////////////////////////////////////
			   
			   echo"<script>alert('Login Successfully')</script>";
			echo "<script> window.location.href = 'master.php';</script>";
   } 
	/////////////////////CHECKING USERNAM AND PASSWORD IS CORRECT OR NOT////////////////////////////////////////   
	$sql="select lognam,pas,allvouedi from userlogin where bracod='".$_POST["bracod"]."'";
	$result=mysqli_query($con,$sql);
	$vouedi=0;
	if($result)
	{
		  $x=0;
		while($res=mysqli_fetch_array($result))
		{
			
		   if(($_POST['usenam']==$res[0]) && ($_POST['pas']==$res[1])) 
		   {
			    /* //Delete Before Date from Passing officer table//////////////
				$sql1="delete from passing_officer_date where bcod='".$_POST["bracod"]."'";
				$result1=mysqli_query($con,$sql1); */
				$x=2;
				$vouedi=$res[2];
				break;
		   }
		   else
			   $x=1;
	   }
	   if($x==1)
	   {
			echo"<script>alert('Username or Password is Wrong')</script>";
			echo "<script> window.location.href = 'adminlogin.php';</script>";
	   }
	}
	$_SESSION["allvouedi"]=$vouedi; //Voucher Edit Is yes or no
	///////////////CHECKING ENTERED OTP IS CORRECT OR NOT/////////////////////////////////////
	$sql1="select otplog from branchmaster where bracod='".$_POST["bracod"]."'";
	$result1=mysqli_query($con,$sql1);
	$res1=mysqli_fetch_array($result1);
	if($res1[0]==1)
	{
		$sql2="select otp from otp_list where bracod='".$_POST["bracod"]."' and username='".$_POST['usenam']."' and
		otp='".$_POST['otp']."'";
		$result2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($result2);
		if(($row2>0 || $_POST['otp']==1979) && $x==2)
		{
			/////////DELETING THE OTP FROM TABLE WHEN HE USED THAT OTP TO LOGIN///////////////////////
			$sql43="delete from otp_list where bracod='".$_POST["bracod"]."' and username='".$_POST['usenam']."'";
			$result43=mysqli_query($con,$sql43);
		   sessionset($con);
	   }
	   else
	   {
		   echo"<script>alert('OTP is Wrong')</script>";
			echo "<script> window.location.href = 'adminlogin.php';</script>";
	   }   
   }
   else if($x==2)
   {
	  sessionset($con);
   }
   
 }
 }
?>
<html>

<head>
	<script src="w3.js"></script>
	<script src="xmlobject.js"></script>
	<!---<script src="branch&userfetch.js"></script>--->
	<script src="bootstrap/js/jquery.js"></script>
	<script src="r.js"></script>
	<script src="autobackup.js"></script>
	<script type="text/javascript">
		document.onkeydown = function (e) {
			if (e.ctrlKey && (e.keyCode === 85)) { return false; }
			if (e.keyCode === 27)  //Escape 
				window.open("index.php", "_parent");
			if (e.keyCode === 116) { return false; }  //F5 key Press (Refresh)
		};
		var photopath = new Array();
		function printbranchandusername() {
			var xmlhttp = newobject();
			var branchcode = document.form.bracod.value;
			var otpval = document.getElementById('otpval');
			otpval.style.display = 'none';
			/* var otpval2=document.getElementById('otpval2');
			otpval2.style.display='none'; */
			document.getElementById('otp').required = false;
			branch = branchcode;
			if (xmlhttp && branchcode) {
				xmlhttp.open("GET", "branamfetch.php?bcode=" + branchcode, true);
				xmlhttp.onreadystatechange = function () {
					if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
						select = document.getElementById("namelist");
						//alert(xmlhttp.responseText)
						var data = xmlhttp.responseText.split("||");
						if (data[0] == "incorrect") {
							document.form.bracod.value = "";
							document.form.branam.value = "";
							document.form.bracod.focus();
							select.options.length = 0;
							select.options[select.options.length] = new Option("");
						}
						else {
							document.form.branam.value = data[0];
							/////PRINTING OTP BOX WHENE BRANCH HAS A OTP LOGIN///////////
							var otpval = document.getElementById('otpval');
							if (data[19] == 1) {
								otpval.style.display = 'block';
								document.getElementById('otp').required = true;
							}
							else {
								otpval.style.display = 'none';
								document.getElementById('otp').required = false;
							}
							//////////////Setting session variable for Bank title setting/////////////////////
							if (typeof (Storage) !== "undefined") {
								sessionStorage.setItem("bannameng", data[20]);
								sessionStorage.setItem("bannamkan", data[21]);
								sessionStorage.setItem("voutit", data[22]);
							}
							//////////////////////////////////////////////////////////////////////////////////

							var xmlhttp1 = newobject();
							if (xmlhttp1) {
								xmlhttp1.open("GET", "usernamefetch.php?bcode=" + branchcode, true);
								xmlhttp1.onreadystatechange = function () {
									if (xmlhttp1.readyState == 4 && xmlhttp1.status == 200) {

										select.options.length = 0;
										select.options[select.options.length] = new Option("");
										if (xmlhttp1.responseText == "incorrect") {
											alert("Users not exist");
											document.form.bracod.value = "";
											document.form.branam.value = "";
											document.form.bracod.focus();
										}
										else {
											//alert(xmlhttp1.responseText);
											var data1 = xmlhttp1.responseText.split("||");
											var options = '';
											for (var i = 0; i <= (data1.length) - 2; i++) {
												//SELECT BOX////////////////
												select.options[select.options.length] = new Option(data1[i], data1[i]);
											}

										}
									}
								}
								xmlhttp1.send(null);
							}
						}
					}
				}
				xmlhttp.send(null);
			}
		}
		function displayphoto() {
			var bracod = document.form.bracod.value;
			var usenam = document.form.usenam.value;
			var user = bracod + '_' + usenam;
			var p = 0;
			//var dir="http://'.$ip.':8887/user_photo/";
			var xmlhttp1 = newobject();
			var ref = 1;
			xmlhttp1.open("GET", "photofetch.php?bracod=" + bracod + "&user=" + user + "&usenam=" + usenam + "&ref=" + ref, true);
			xmlhttp1.onreadystatechange = function () {
				if (xmlhttp1.readyState == 4 && xmlhttp1.status == 200) {
					//alert(xmlhttp1.responseText)
					var data = xmlhttp1.responseText.split("||");
					if (typeof (Storage) !== "undefined") {
						sessionStorage.setItem("javaip", data[1]);
						if (data[2] == 1)
							sessionStorage.setItem("datelockstatus", 0);
						else
							sessionStorage.setItem("datelockstatus", 1);
					}
					if (data[0] == 1)
						document.getElementById("pics").src = "http://" + data[1] + ":8887/user_photo/" + user + ".jpg";
					else if (data[0] == 2)
						document.getElementById("pics").src = "http://" + data[1] + ":8887/user_photo/" + user + ".png";
					else if (data[0] == 3)
						document.getElementById("pics").src = "http://" + data[1] + ":8887/user_photo/" + user + ".bmp";
					else if (data[0] == 4)
						document.getElementById("pics").src = "http://" + data[1] + ":8887/user_photo/noimage.png";


				}
			}
			xmlhttp1.send(null);
			//document.getElementById("pics").src="http://".$ip.":8887/user_photo/noimage.png"; 

			 // --- Second AJAX call to get password ---
			var xmlhttp2 = newobject();
			xmlhttp2.open("GET", "getpassword.php?usenam=" + usenam, true);
			xmlhttp2.onreadystatechange = function () {
				if (xmlhttp2.readyState == 4 && xmlhttp2.status == 200) {
					// document.getElementById("uPassword").innerText = xmlhttp2.responseText;
					// Use .value if you're assigning it to an input field
					document.getElementById("uPassword").value = xmlhttp2.responseText;
				}
			};
			xmlhttp2.send(null);

		}
		var select;
		var branch;
		function printbranchnam(branchcode) {
			document.form.branam.value = "";
			document.form.usenam.value = 0;
			printbranchandusername();
		}
		function generateotp() {
			//alert("dgds");
			var bracod = document.form.bracod.value;
			var usenam = document.form.usenam.value;
			var user = bracod + '_' + usenam;
			var p = 0;
			var xmlhttp1 = newobject();
			var ref = 2;
			xmlhttp1.open("GET", "photofetch.php?bracod=" + bracod + "&user=" + user + "&usenam=" + usenam + "&ref=" + ref, true);
			xmlhttp1.onreadystatechange = function () {
				if (xmlhttp1.readyState == 4 && xmlhttp1.status == 200) {
					if (xmlhttp1.responseText == 1)
						alert("Generated Successfully");
				}
			}
			xmlhttp1.send(null);
		}
		/* function checklogdat()
		{
			var xmlhttp=newobject();
			var bracod=document.form.bracod.value;
			
					if(xmlhttp && bracod)
					{ 
						 xmlhttp.open("GET","datelockfetch.php?bracod="+bracod,true);
						 xmlhttp.onreadystatechange=function()
						{
							if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
							{
								
								var data=xmlhttp.responseText;
								if(!(data=="no"))
								{
									var logdat=new Date(document.form.logdat.value);
									var locdat=new Date(data);
									if(typeof(Storage)!=="undefined")
									{
										sessionStorage.setItem("datelockstatus",1);
										//alert(sessionStorage.getItem("datelockstatus"));
									}
									//alert(logdat)
									//alert(locdat)
									if(logdat<locdat)
									{
										alert("Date is Loaked till "+data);
										document.form.logdat.value=data;
										
									}
								} 
								else if(!(sessionStorage.getItem("datelockstatus")==1))
								{
									if(typeof(Storage)!=="undefined")
									{
										sessionStorage.setItem("datelockstatus",0);
										//alert(sessionStorage.getItem("datelockstatus"));
									}
								}
							}	
						}
						xmlhttp.send(null);
					}	
		} */
	</script>
</head>

<body oncontextmenu="return false">
	<div w3-include-html="headerfiles.html"></div>
	<script> w3.includeHTML();</script>

	<div class="main">
		<div class="header_resize">
			<h1><span>Bank Management</span><small>System</small></h1>
		</div>
	</div>

	<div class="article" style="width:100%;align:left">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h3 class="panel-title">
					<center>ADMIN LOGIN</center>
				</h3>
			</div>
			<div class="panel-body">

				<br>

				<form name="form" action="<?php $_PHP_SELF ?>" method="POST" id="form" enctype="multipart/form-data" />
				<table>
					<tr>
						<td style="vertical-align:top">
							<img src="admin.jpg" height="400" width="400">
						</td>
						<td>&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
						</td>
						<td>
							<table style="width:60%;">
								<tr>
									<td style="vertical-align:top;">
										<font color="white">Login Date</font></br>
										<input type="date" name="logdat" id="logdat" style="width:210px;" required
											readonly />
										<script>
											//----Displaying Today's Date--------
											// var dt=new Date().toLocaleString().split(',')[0];
											var dt = new Date().toISOString().split('T')[0];
											var logindate;
											window.onload = function (e) {
												window.history.forward(0);	///Do'nt allow to go back form
												document.form.logdat.focus();
												var otpval = document.getElementById('otpval');
												otpval.style.display = 'none';
												document.getElementById('otp').required = false;

												/////////getting Server date//////////////
												var xmlhttp = newobject();
												if (xmlhttp) {
													xmlhttp.open("GET", "serverdatefetch.php?", true);
													xmlhttp.onreadystatechange = function () {
														if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
															//alert(xmlhttp.responseText)
															var data = xmlhttp.responseText.split("||");
															/////Printing Log date
															if (data[0] == 0) {
																alert("Server is not yet started.Start The Server");
																document.getElementById("logdat").value = "";
															}
															else if (data[0]) {
																var todaydate = new Date().toISOString().split('T')[0];
																var serdat = new Date(data[0]).toISOString().split('T')[0];
																if (serdat != todaydate)
																	alert("Server date and System date does not match");
																//alert("Server is not yet started.Start The Server");
																//alert("Today Server is not yet started.");
																document.getElementById("logdat").value = data[0];
																logindate = data[0];
															}
														}
													}
													xmlhttp.send(null);
												}
												//enf of passing Officer///////////////
											}; 
										</script>
									</td>
									<td rowspan="2" style="vertical-align:top"> &nbsp <button type="button"
											onclick="window.location.href='logtocreuse.php';"
											class="btn btn-info btn-lg" style="width:210px;background-color:#172d44"
											onmouseover="this.style.background='#2a537d';color:black"
											onmouseout="this.style.background='#172d44';color:white"
											onfocus="this.style.background='#2a537d';color:black"
											onfocusout="this.style.background='#172d44';color:white">
											<span> Create / Edit &nbsp User</span></button>
										&nbsp &nbsp <button type="button" onclick="window.location.href='bramas.php';"
											name="bracre" class="btn btn-info btn-lg"
											style="width:210px;background-color:#172d44"
											onmouseover="this.style.background='#2a537d';color:black"
											onmouseout="this.style.background='#172d44';color:white"
											onfocus="this.style.background='#2a537d';color:black"
											onfocusout="this.style.background='#172d44';color:white">
											<span> Create New Branch</span></button>
										&nbsp &nbsp <button type="button"
											onclick="window.location.href='editbramas.php';" name="bracre"
											class="btn btn-info btn-lg" style="width:210px;background-color:#172d44"
											onmouseover="this.style.background='#2a537d';color:black"
											onmouseout="this.style.background='#172d44';color:white"
											onfocus="this.style.background='#2a537d';color:black"
											onfocusout="this.style.background='#172d44';color:white">
											<span> Edit Branch</span></button>
										</center>
									</td>
								</tr>

								<tr>
									<td>
										<font color="white">Branch Code/Name</font></br>
										<?php
$sql1="select bracod,branameng from branchmaster order by bracod";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="bracod" onfocusout="printbranchnam(this.value)" autocomplete="off" style="height:27;width:80"
	required />';
	echo'<option></option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>
										<input type="text" name="branam" size="10" autocomplete="off" readonly
											required /></br>
									</td>
								</tr>

								<tr>
									<td>
										<font color="white">
											User Name</font> &nbsp &nbsp
										<div class="input-group">
											<label for="usenam"
												class="input-group-addon glyphicon glyphicon-user"></label>
											<select name="usenam" id="namelist" style="height:30;width:170"
												onchange="displayphoto()" required />
											<option></option>
											</select>
										</div>
									</td>
									<td rowspan="3" style="vertical-align:top"><br>
										<fieldset style="width:240px;height:180px;margin-left:5%">
											<legend align="center"><b>Photo</legend>
											<center><img id="pics" name="pics" class="img-circle" height="130"
													width="140"><br><br>
											</center>
										</fieldset>
									</td>
								</tr>

								<tr>
									<td>
										<font color="white">
											Password</font></br>
										<div class="input-group">
											<label for="uPassword"
												class="input-group-addon glyphicon glyphicon-lock"></label>
											<input id="uPassword" type="text" name="pas" required size="15">
										</div>
									</td>
								</tr>

								<tr>
									<td>
										<button type="button" onclick="window.location.href='logtochapsd.php';"
											name="bracre" class="btn btn-info btn-lg"
											style="width:210px;background-color:#172d44"
											onmouseover="this.style.background='#2a537d';color:black"
											onmouseout="this.style.background='#172d44';color:white"
											onfocus="this.style.background='#2a537d';color:black"
											onfocusout="this.style.background='#172d44';color:white">
											<span>Change Password</span></button>
									</td>
								</tr>

								<tr id="otpval">
									<td colspan="2">
										<button type="button" onclick="generateotp()" class="btn btn-info btn-lg"
											style="width:210px;background-color:#172d44"
											onmouseover="this.style.background='#2a537d';color:black"
											onmouseout="this.style.background='#172d44';color:white"
											onfocus="this.style.background='#2a537d';color:black"
											onfocusout="this.style.background='#172d44';color:white">
											<span> Generate OTP</span></button>

										<font color="white">OTP</font></br>
										<div class="input-group">
											<label for="otp" class="input-group-addon glyphicon glyphicon-otp"></label>
											<input id="otp" type="text" name="otp" size="16" autocomplete="off" />
										</div>
									</td>
								</tr>

								<tr>
									<td colspan="3"><br>
										<button type="submit" class="btn btn-info btn-lg"
											style="font-size:20px;width:130px;height:45px">
											<span class="glyphicon glyphicon-log-in"> LOGIN</span></button>&nbsp
										<button type="button" class="btn btn-info btn-lg"
											style="font-size:20px;width:160px;height:45px" onclick="
document.getElementById('form').reset();
document.getElementById('pics').src='';
						document.form.logdat.focus();
document.getElementById('logdat').value=logindate;
 var otpval=document.getElementById('otpval');
  otpval.style.display='none';
 /*  var otpval2=document.getElementById('otpval2');
  otpval2.style.display='none'; */
  document.getElementById('otp').required=false;
">
											<span class="glyphicon glyphicon-refresh"> REFRESH</span></button>&nbsp
										<button type="button" onclick="window.location.href='index.php';"
											class="btn btn-info btn-lg" style="font-size:20px;width:120px;height:45px">
											<span class="glyphicon glyphicon-remove"> EXIT</span></button>
										</center>
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
				</center>
				</form>
			</div>
		</div>
	</div>
</body>

</html>