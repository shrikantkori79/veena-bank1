<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else if(!empty($_POST["cusid"]))
{
	 $sql3="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' and cusnameng='".$_POST['cusnameng']."'";
	 $result3=mysqli_query($con,$sql3);
	$row1=mysqli_num_rows($result3);
	if($row1>0)
		 echo "<script> alert('This Customer Name Already Created')</script>";
	if(($_POST["sta"]==1) && $row1==0)
	{
		$sql1="select cusid from customer where bracod='".$_SESSION["branchcode"]."' and cusid='".$_POST['cusid']."'";
		 $result1=mysqli_query($con,$sql1);
		 $row=mysqli_num_rows($result1);
		 if($row>0)
		 {
			$sql2="select max(cusid) from customer where  bracod='".$_SESSION['branchcode']."'";
				$result2=mysqli_query($con,$sql2);
				$rec2=mysqli_fetch_array($result2);
				$cusid=$rec2[0]+1;
				 echo "<script> alert('This Account No is already created so Account No Has Been Changed to $cusid')</script>";
			 $_POST['cusid']=$rec2[0]+1;
		 }

	 $casnameng=0;
	 $casnamkan=0;
	 $joista=1;
	 if(empty($_POST['cusnamkan']))
	  $cusnamkan=0;
     else
	 {
		 $cusnamkan=rtrim($_POST['cusnamkan']); 
		 $cusnamkan=ltrim($cusnamkan); 
		 $cusnamkan = preg_replace('!\s+!', ' ',$cusnamkan);
	 }
	 
	 if(empty($_POST['phonum']))
	  $phonum=0;
     else
		 $phonum=$_POST['phonum'];
	 
	 if(empty($_POST['kanadd1']))
	  $kanaddr1=0;
     else
		 $kanaddr1=$_POST['kanadd1'];
	 
	 if(empty($_POST['kanadd2']))
	  $kanaddr2=0;
     else
		 $kanaddr2=$_POST['kanadd2'];
	 
	 if(empty($_POST['kanadd3']))
	  $kanaddr3=0;
     else
		 $kanaddr3=$_POST['kanadd3'];
	 
	  if(empty($_POST['add1']))
	  $add1=0;
     else
		 $add1=$_POST['add1'];
	 
	 if(empty($_POST['add2']))
	  $add2=0;
     else
		 $add2=$_POST['add2'];
	 
	 if(empty($_POST['add3']))
	  $add3=0;
     else
		 $add3=$_POST['add3'];
	 
	 if(empty($_POST['dirnam']))
	  $dirlist=0;
     else
		 $dirlist=$_POST['dirnam'];
	 
	 //1.uploding Photo
	if($_FILES['exampleInputFile11']['name'])
	{
		$image=$_FILES['exampleInputFile11']['name'];
		$iamge1=explode(".",strrev($image));
		$i=$_SESSION["branchcode"].'_'.$_POST['cusid'];
		$arr=array($i,strrev($iamge1[0]));
		$imp=implode(".",$arr);
		$temp1=$_FILES['exampleInputFile11']['tmp_name'];
		$pathAndName="http://".$ip.":8887/customer_photo/".$imp;
		
	  if(!empty($_FILES)&&file_exists($temp1)&&is_uploaded_file($temp1))
	  {
		  $ch=curl_init();
				$fp=fopen($temp1,'r');
				curl_setopt($ch,CURLOPT_URL,"http://".$ip.":8887/customer_photo/".$imp);
				curl_setopt($ch,CURLOPT_UPLOAD,1);
				curl_setopt($ch,CURLOPT_INFILE,$fp);
				curl_setopt($ch,CURLOPT_INFILESIZE,filesize($temp1));
				curl_exec ($ch);
				$error_no=curl_errno($ch);
				curl_close ($ch);
		 // move_uploaded_file($temp1,$pathAndName);
		  //echo "<script> alert('Uploaded Successfully');</script>";
	  }
	  else
	  {
		  $pathAndName="";
	  }
	}
	  //2.uploding Sign
	 if($_FILES['exampleInputFile22']['name'])
	 {
		$image1=$_FILES['exampleInputFile22']['name'];
		$iamge11=explode(".",strrev($image1));
		$i=$_SESSION["branchcode"].'_'.$_POST['cusid'];
		$arr1=array($i,strrev($iamge11[0]));
		$imp1=implode(".",$arr1);
		$temp11=$_FILES['exampleInputFile22']['tmp_name'];
		$pathAndName1="http://".$ip.":8887/customer_sign/".$imp1;
		
	  if(!empty($_FILES)&&file_exists($temp11)&&is_uploaded_file($temp11))
	  {
		   $ch=curl_init();
				$fp=fopen($temp11,'r');
				curl_setopt($ch,CURLOPT_URL,"http://".$ip.":8887/customer_sign/".$imp1);
				curl_setopt($ch,CURLOPT_UPLOAD,1);
				curl_setopt($ch,CURLOPT_INFILE,$fp);
				curl_setopt($ch,CURLOPT_INFILESIZE,filesize($temp11));
				curl_exec ($ch);
				$error_no=curl_errno($ch);
				curl_close ($ch);
		 // move_uploaded_file($temp11,$pathAndName1);
		  //echo "<script> alert('Uploaded Successfully');</script>";
	  }
	  else
	  {
		  $pathAndName1="";
	  }
	 }
	$_POST['cusnameng']=rtrim($_POST['cusnameng']); 
	$_POST['cusnameng']=ltrim($_POST['cusnameng']); 
	$_POST['cusnameng'] = preg_replace('!\s+!', ' ',$_POST['cusnameng']);
	$sql="insert into customer(cusid,dat,cusnameng,casnameng,casnamkan,dob,addr1,addr2,addr3,pla,occ,cas,qua,pri,gen,
	mobnum,phonum,pancarnum,aadcarnum,votcarnumorratcarnum,nomnameng,relwitcuseng,intnum,dirnam,joista,cusnamkan,kanaddr1,
	kanaddr2,kanaddr3,bracod,ratcarnum,inccerno,inccerdat)
	values('".$_POST['cusid']."','".$_POST['dat']."','".$_POST['cusnameng']."','".$casnameng."',
	'".$casnamkan."','".$_POST['dob']."','".$add1."','".$add2."','".$add3."',
	'".$_POST['plalist']."','".$_POST['occlist']."','".$_POST['caslist']."','".$_POST['qualist']."','".$_POST['prilist']."',
	'".$_POST['gen']."','".$_POST['mobnum']."','".$phonum."','".$_POST['pancarnum']."','".$_POST['aadcarnum']."'
	,'".$_POST['votcarnum']."','".$_POST['nomnam']."','".$_POST['relwitcus']."','".$_POST['intnum']."',
	'".$dirlist."','".$joista."','".$cusnamkan."','".$kanaddr1."','".$kanaddr2."','".$kanaddr3."',
	'".$_SESSION["branchcode"]."','".$_POST['ratcarnum']."','".$_POST['inccerno']."','".$_POST['inccerdat']."')";

	$result=mysqli_query($con,$sql);
	if($result)
	{
		echo"<script>alert('Customer Created Successfully')</script>";
		//echo "<script> window.location.href='crenewcus.php';</script>";
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
   }
}
?>
<html>
<head>
	<script src="w3.js"></script>

	<script src="bootstrap/js/jquery.js"></script>
	<script src="bootstrap/js/bootstrap.min.js"></script>	 
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<script type="text/javascript" src="js/jquery.js"></script>
	<script type="text/javascript" src="js/bootstrap.js"></script>
	<script type="text/javascript" src="js/cufon-yui.js"></script>
	<script type="text/javascript" src="js/cuf_run.js"></script>
	<script type="text/javascript" src="js/radius.js"></script>

	<script src="xmlobject.js"></script>
	<script src="name&idfetch.js"></script> <!----Customer Name & ID Fetch--->

	<script>
		window.onload=function(e){
			window.history.forward(0);
			document.form1.dat.focus();
		};

		document.onkeydown=function(e){
			if(e.ctrlKey && (e.keyCode===85)){return false;}
			if(e.keyCode===27)  //Escape 
				window.open("empty.php","blankpage");
		};

		function readURL1(input)
		{
			if(input.files && input.files[0])
			{
				var reader= new FileReader();
				reader.onload=function(e)
				{
					$('#pho').attr('src',e.target.result);
				};
				reader.readAsDataURL(input.files[0]);
			}
		}

		function readURL2(input)
		{
			if(input.files && input.files[0])
			{
				var reader= new FileReader();
				reader.onload=function(e)
				{
				$('#sig').attr('src',e.target.result);
				};
				reader.readAsDataURL(input.files[0]);
				
			}
		}

		var xmlhttp=newobject();
		function printplace(pla)
		{
			document.form1.plakan1.value="";
			if(xmlhttp && pla)
			{ 
				xmlhttp.open("GET","plakanfetch.php?pla="+pla,true);
				xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						if(xmlhttp.responseText)
						document.form1.plakan1.value=xmlhttp.responseText;
					}
				}
				xmlhttp.send(null);
			}
		}

		function printocc(occ)
		{
			document.form1.occkan1.value="";
			if(xmlhttp && occ)
			{ 
				xmlhttp.open("GET","occkanfetch.php?occ="+occ,true);
				xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						if(xmlhttp.responseText)
							document.form1.occkan1.value=xmlhttp.responseText;
					}
				}
				xmlhttp.send(null);
			}
		}

		function printcas(cas)
		{
			document.form1.caskan1.value="";
					if(xmlhttp && cas)
					{ 
						xmlhttp.open("GET","caskanfetch.php?cas="+cas,true);
						xmlhttp.onreadystatechange=function()
						{
							if (xmlhttp.readyState==4 && xmlhttp.status == 200)
							{	
							if(xmlhttp.responseText)
								document.form1.caskan1.value=xmlhttp.responseText;
							}
						}
						xmlhttp.send(null);
					}
		}

		function printcat(cat)
		{
			document.form1.catkan1.value="";
					if(xmlhttp && cat)
					{ 
						xmlhttp.open("GET","catkanfetch.php?cat="+cat,true);
						xmlhttp.onreadystatechange=function()
						{
							if (xmlhttp.readyState==4 && xmlhttp.status == 200)
							{					
							if(xmlhttp.responseText)
								document.form1.catkan1.value=xmlhttp.responseText;
							}
						}
						xmlhttp.send(null);
					}
		}

		function printqua(qua)
		{
			document.form1.quakan1.value="";
					if(xmlhttp && qua)
					{ 
						xmlhttp.open("GET","quakanfetch.php?qua="+qua,true);
						xmlhttp.onreadystatechange=function()
						{
							if (xmlhttp.readyState==4 && xmlhttp.status == 200)
							{
							if(xmlhttp.responseText)
								document.form1.quakan1.value=xmlhttp.responseText;
							}
						}
						xmlhttp.send(null);
					}
		}

		function checkintnum(intnum)
		{
			document.form1.intnam.value="";
			if(isNaN(intnum))
			{
				alert("Alphabates Are Not Allowed");
				document.form1.intnum.value="";
				document.form1.intnum.focus();
			}
		}

		function printintnam(cusid)
		{
			document.form1.intnam.value="";
					if(xmlhttp && cusid)
					{ 
						xmlhttp.open("GET","intnamfetch.php?cusid="+cusid,true);
						xmlhttp.onreadystatechange=function()
						{
							if (xmlhttp.readyState==4 && xmlhttp.status == 200)
							{	
							if(xmlhttp.responseText)
							{
								var data=xmlhttp.responseText.split("||");
									document.form1.intnam.value=data[0];
							}
								else if((!(document.form1.cusid.value==1)) || 
								(!(document.form1.intnum.value==0)))
								{
									alert("Introdure  Number does not exist");
									document.form1.intnam.value="";
									document.form1.intnum.value="";
									document.form1.intnum.focus();
								}
							}
						}
						xmlhttp.send(null);
					}
		}

		function printintnum(intrnam)
		{
			document.form1.intnum.value="";
					if(xmlhttp && intrnam)
					{ 
						xmlhttp.open("GET","intnumfetch.php?intnam="+intrnam,true);
						xmlhttp.onreadystatechange=function()
						{
							if (xmlhttp.readyState==4 && xmlhttp.status == 200)
							{	
							if(xmlhttp.responseText)
							{
								var data=xmlhttp.responseText.split("||");
									document.form1.intnum.value=data[0];
							}
							else if((!(document.form1.cusid.value==1)) || 
								(!(document.form1.intnam.value==0)))
							{
								alert("Introdure Name does not exist");
								document.form1.intnum.value="";
								document.form1.intnam.value="";
								document.form1.intnum.focus();
							}
							}
						}
						xmlhttp.send(null);
					}
		}

		function checkcusid(cusid)
		{
			if(isNaN(cusid))
			{
				alert("Alphabates Are Not Allowed");
				document.form.cusid.value="";
				document.form.cusnam.value="";
				document.form.cusid.focus();
			}
		}

		function printcusnam(cusid)
		{
			if(cusid)
			printname(cusid);
		}

		function printcusid(cusnam)
		{
			if(cusnam)
			printid(cusnam);
		}

		/* $('document').ready(function(){
		$("#btn").click(function(){
			$("#myModal").model("hide");
			});
			});  */

		function search(butval)
		{
			document.form1.plakan1.value="";
								document.form1.occkan1.value="";
								document.form1.caskan1.value="";
								document.form1.catkan1.value="";
								document.form1.quakan1.value="";
								
			if(butval=="seabut")
			{
				var id=document.form.cusid.value;
				var name=document.form.cusnam.value;
			//Validation
				if(id=="")
				{
					alert("Please Enter Customer ID");
					document.form.cusid.focus();
				}
				/* else if(name=="")
				{
					alert("Please Enter Customer Name");
					document.form.cusnam.focus();
				} */
			}
			else if(butval=="prebut")
			{
				var id=document.form1.cusid.value;
				id=id-1;
			}
			else if(butval=="nexbut")
			{
				var id=Number(document.form1.cusid.value);
				id=id+1;
			}

			
			//Display Serch data
			if(xmlhttp && id )
					{ 
						xmlhttp.open("GET","cussearch.php?id="+id,true);
						xmlhttp.onreadystatechange=function()
						{
							if (xmlhttp.readyState==4 && xmlhttp.status == 200)
							{	
							if(xmlhttp.responseText)
							{
								document.getElementById('save').style.visibility="hidden";
								alert("Search successful");
								//alert(xmlhttp.responseText)
								var data=xmlhttp.responseText.split("||");
								document.form1.cusid.value=id;
								document.form1.cusnameng.value=data[20];
								document.form1.cusnamkan.value=data[23];
								document.getElementById("dob").value=data[0];
								document.form1.add1.value=data[1];
								document.form1.add2.value=data[2];
								document.form1.add3.value=data[3];
								document.form1.plalist.value=data[4];
								document.form1.occlist.value=data[5];
								document.form1.caslist.value=data[6];
								document.form1.prilist.value=data[7];
								document.getElementById(data[8]).checked=true;
								document.form1.qualist.value=data[9];
								document.form1.mobnum.value=data[10];
								document.form1.phonum.value=data[11];
								document.form1.pancarnum.value=data[12];
								document.form1.aadcarnum.value=data[13];
								document.form1.votcarnum.value=data[14];
								document.form1.nomnam.value=data[15];
								document.form1.relwitcus.value=data[16];
								document.form1.intnum.value=data[17];
								document.form1.intnam.value=data[18];
								document.form1.dirnam.value=data[19];
								
								//Displaying Images
								document.getElementById("pho").src=data[21];
								document.getElementById("sig").src=data[22];
							}
							else
							{
								alert("Data not Found");
								document.getElementById('save').style.visibility="visible";
								document.getElementById('form1').reset();
								document.getElementById("pho").src="";
								document.getElementById("sig").src="";
							}
							}
						}
						xmlhttp.send(null);
					}

			//Form Clearing
			document.form.cusid.value="";
			document.form.cusnam.value="";
		}

		function verifycusnam(cusnam)
		{
			var bracod=document.form1.bracod.value;
			var xmlhttp=newobject();
					if(xmlhttp && cusnam)
					{ 
						xmlhttp.open("GET","cusnamverifyfetch.php?cusnam="+cusnam+
						"&bracod="+bracod,true);
						xmlhttp.onreadystatechange=function()
						{
							if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
							{
								if(xmlhttp.responseText=="exist")
								{
									alert("Customer Name Already Created!");
									document.form1.cusnameng.value="";
									document.form1.cusnameng.focus();
								}
							}	
						}
						xmlhttp.send(null);
					}
		}

		function verifycusnamkan(cusnam)
		{
			var bracod=document.form1.bracod.value;
			var xmlhttp=newobject();
					if(xmlhttp && cusnam && (!(cusnam==0)))
					{ 
						xmlhttp.open("GET","cusnamkanverifyfetch.php?cusnam="+cusnam+
						"&bracod="+bracod,true);
						xmlhttp.onreadystatechange=function()
						{
							if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
							{
								if(xmlhttp.responseText=="exist")
								{
									alert("Customer Name Already Created!");
									document.form1.cusnamkan.value="";
									document.form1.cusnamkan.focus();
								}
							}	
						}
						xmlhttp.send(null);
					}
		}

		function verifydirector(dirnam)
		{
					if(xmlhttp && dirnam && (!(dirnam==0)))
					{ 
						xmlhttp.open("GET","directorverify.php?dirnam="+dirnam,true);
						xmlhttp.onreadystatechange=function()
						{
							if (xmlhttp.readyState==4 && xmlhttp.status == 200)
							{	
							if(!(xmlhttp.responseText=="match"))
								{
									alert("No Such Director Exist");
									document.form1.dirnam.value="";
									document.form1.dirnam.focus();
								}
							}
						}
						xmlhttp.send(null);
					}
		}

		function message()
		{
			
				var msg=confirm('Do You Want To Save?');
				if(msg)
					document.form1.sta.value=1;
				else
				{
					alert("You Have Cancled");
					document.form1.sta.value=2;
				}
		}

		///////////////////model///////////////////
		function verifyname(ref,eng)
		{
			var val=eng.value;
			var xmlhttp=newobject();
					if(xmlhttp && (!(val==0)))
					{ 
						xmlhttp.open("GET","modelfetch.php?val="+val+"&ref="+ref,true);
						xmlhttp.onreadystatechange=function()
						{
							if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
							{
								//alert(xmlhttp.responseText)
								if(xmlhttp.responseText=="exist")
								{
									alert("Already Created!");
									var name1=eng.name;
									document.getElementById(name1).value="";
									document.getElementById(name1).focus(); 
								}
							}	
						}
						xmlhttp.send(null);
					}
		}

		function insert(ref,eng,kan,sel1,sel2)
		{
			var engval=eng.value;
			var kanval=kan.value;
			var engnam=eng.name;
			var kannam=kan.name;
			//Validation
			if(engval=="")
			{
				alert("Please Enter English Name");
				document.getElementById(engnam).focus();
			}
			else if(kanval=="")
			{
				alert("Please Enter Kannada Name");
				document.getElementById(kannam).focus();
			}
			else
			{
				var xmlhttp=newobject();
					if(xmlhttp)
					{ 
						xmlhttp.open("GET","modelinsert.php?eng="+engval+"&kan="+kanval+"&ref="+ref,true);
						xmlhttp.onreadystatechange=function()
						{
							if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
							{
								var data=xmlhttp.responseText.split("||");
								if(data[0]=="inserted")
								{
									alert("Created Successfully");
									sel1.options[sel1.options.length] = new Option(engval);
									sel2.options[sel2.options.length] = new Option(engval); 
									document.getElementById(kannam).value="";
									document.getElementById(engnam).value="";
								}
							}	
						}
						xmlhttp.send(null);
					}
			}
		}

		function checkcusid1()
		{
				var xmlhttp=newobject();
				var cusid=document.form1.cusid.value;
				var bracod=document.form1.bracod.value;
				if(isNaN(cusid))
				{
					alert("Alphabates are not allowed");
					document.form1.cusid.value=document.form1.cusid1.value;
					document.form1.cusid.focus();
				}
				else if(xmlhttp)
				{ 
					var ref=6;
					xmlhttp.open("GET","modelinsert.php?cusid="+cusid+"&bracod="+bracod+"&ref="+ref,true);
					xmlhttp.onreadystatechange=function()
					{
						if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
						{
							var data=xmlhttp.responseText.split("||");
							if(data[1]==1)
							{
								alert("Customer Already Created");
								document.form1.cusid.value=document.form1.cusid1.value;
								document.form1.cusid.focus();
							}
						}	
					}
					xmlhttp.send(null);
				}
		}
	</script>

</head>

<body  style="height:950px;">
<div w3-include-html="headerfiles.html"></div>
<script> w3.includeHTML();</script>
<?php include "formhead.php"; ?>
  
        <div class="article" style="width:100%;align:left">
			<div class="panel panel-primary">
				  <div class="panel-heading">
					<h3 class="panel-title">
				  <table style="width:100%;margin-left:-1%"><tr><td align="lift">
					<font color="white" size="5">CREATE NEW CUSTOMER</font>
					</td>
					<td align="right">
					<font color="#feb588" size="4">Branch Name : </font>
				  <font color="white" size="4"><?php echo $_SESSION['branchname'];?></font>
				  </td></tr></table></h3>
				  </div>
				  <div class="panel-body">	
<form name="form1" method="POST" action="<?php $_PHP_SELF;?>" id="form1"
 enctype="multipart/form-data" onsubmit="return message();">
<table  style="width:100%">
<tr>
<td style="vertical-align:top">
<input type="hidden" name="sta" />
<h4 style="margin:10px">
<font color="red">*</font><font color="white">Branch Code </font>&nbsp;   
&nbsp; <font color="red">*</font><font color="white">Date</font><br>   
 <input type="text" size="10" name="bracod" value="<?php echo $_SESSION["branchcode"];?>" readonly>&nbsp; 
<input type="date" name="dat" value="<?php echo $_SESSION["logdate"];?>" readonly>
<br><br>
<fieldset style="width:490px;margin:2px;">
<legend align="center" style="font-size:1em;font-weight:bold">Customer Personal Detail In English</legend>
<table class="table" style="width:50%;height:50%">
<tr>
<td colspan="2"><font color="red">*</font>Customer Id  &nbsp; &nbsp; &nbsp; <font color="red">*</font>Customer Name<br>
<input type="text" size="10" name="cusid" onfocusout="checkcusid1()" value="
<?php 
if(!mysqli_connect_error())
{
	$sql="select max(cusid) from customer where bracod='".$_SESSION["branchcode"]."'";
	$result=mysqli_query($con,$sql);
	$row=mysqli_fetch_array($result);
	if($row[0]==null)
	{
		echo 1;
		$cusid=1;
	}
	else
	{
		echo $row[0]+1;	
		$cusid=$row[0]+1;
	}
}
?>"> &nbsp;
<input type="hidden" name="cusid1" value="<?php echo $cusid;?>" >
<input type="text" name="cusnameng" id="engnam" size="28" autocomplete="off" onchange="verifycusnam(this.value)"
required /></td>
</tr>

<tr>
<td>Date of Birth<br>
<input type="date" id="dob" name="dob" required></td>
<td><font color="red">*</font>Address<br>
<input type="text" name="add1" placeholder="Line1" required /><br>
<input type="text" name="add2" placeholder="Line2" /><br>
<input type="text" name="add3" placeholder="Line3"><br></td>
</tr>

<tr>
<td><font color="red">*</font>Place<br>
<?php
$sql1="select plaeng from place order by plaeng";
$result1=mysqli_query($con,$sql1);
if($result1)
{
	echo'<select name="plalist" id="plalist" onfocusout="printplace(this.value)" style="height:30;width:160" required >';
	echo'<option ></option>';
	while($res1=mysqli_fetch_array($result1))
	{
		echo'<option>'.$res1[0].'</option>';
	}
	echo'</select>';
}
?>&nbsp;
<button type="button" class="btn btn-info btn-lg" style="height:30;width:40" data-toggle="modal" data-target="#placeModal">
  <b>...
</button>
<!-----------------------PLACE MODEL------------------------------------>
<div class="modal fade" id="placeModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog1">
		<div class="modal-content">

			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				<center><h4 class="modal-title" id="myModalLabel"><b>Create New Place</b></h4>
			</div> <!-- /.modal-header -->

			<div class="modal-body">
				<form role="form" name="plaform" id="plaform">
				<table >
				<tr>
				<td>
					<div class="form-group">
					<h4>English Name</h4>
							<input type="text" size="20" name="plaeng" id="plaeng" autocomplete="off" 
							onchange="verifyname(1,this)">
					 <!-- /.form-group -->
				</td>
				<td></td>
				<td rowspan="2" style="vertical-align:top">
				<h4>Place List</h4>
				<?php
$sql="select plaeng from place order by plaeng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="lis1" multiple id="lis1">';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
				</div></td>
</tr>
<tr>
<td>
					<div class="form-group">
						<h4>Kannada Name</h4>
							<input type="text" size="20" name="plakan" id="plakan" autocomplete="off"
							onchange="verifyname(11,this)">
					</div> <!-- /.form-group -->
</td>
</tr>
</table>
				</form>
			</div> <!-- /.modal-body -->

			<div class="modal-footer">
				<button type="button" id="btn" class="form-control btn btn-primary" 
				onclick="insert(1,document.getElementById('plaeng'),document.getElementById('plakan'),document.getElementById('plalist'),
				document.getElementById('lis1'))">Create</button>
			</div> <!-- /.modal-footer -->

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
<!----------------MODEL END------------------------------->
</td>
<td><font color="red">*</font>Occupation<br>
<?php
$sql2="select occeng from occupation order by occeng";
$result2=mysqli_query($con,$sql2);
if($result2)
{
	echo'<select name="occlist" id="occlist" onfocusout="printocc(this.value)"  style="height:30;width:160"  required >';
	echo'<option></option>';
	while($res2=mysqli_fetch_array($result2))
	{
		echo'<option>'.$res2[0].'</option>';
	}
	echo'</select>';
}
?>&nbsp;
<button type="button" class="btn btn-info btn-lg"  style="height:30;width:40" data-toggle="modal" data-target="#occModal">
  <b>...
</button>
<!-----------------------Occupation MODEL------------------------------------>
<div class="modal fade" id="occModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog1">
		<div class="modal-content">

			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				<center><h4 class="modal-title" id="myModalLabel"><b>Create New Occupation</b></h4>
			</div> <!-- /.modal-header -->

			<div class="modal-body">
				<form role="form" name="occform" id="occform">
				<table >
				<tr>
				<td>
					<div class="form-group">
					<h4>English Name</h4>
							<input type="text" size="20" name="occeng" id="occeng" autocomplete="off" 
							onchange="verifyname(2,this)">
					 <!-- /.form-group -->
				</td>
				<td></td>
				<td rowspan="2" style="vertical-align:top">
				<h4>Occupation List</h4>
				<?php
$sql="select occeng from occupation order by occeng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="lis2" multiple id="lis2" >';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
				</div></td>
</tr>
<tr>
<td>
					<div class="form-group">
						<h4>Kannada Name</h4>
							<input type="text" size="20" name="occkan" id="occkan" autocomplete="off"
							onchange="verifyname(22,this)">
					</div> <!-- /.form-group -->
</td>
</tr>
</table>
				</form>
			</div> <!-- /.modal-body -->

			<div class="modal-footer">
				<button type="button" id="btn" class="form-control btn btn-primary" 
				onclick="insert(2,document.getElementById('occeng'),document.getElementById('occkan'),document.getElementById('occlist'),
				document.getElementById('lis2'))">Create</button>
			</div> <!-- /.modal-footer -->

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
<!----------------MODEL END------------------------------->
</td>
</tr>

<tr>
<td><font color="red">*</font>Caste<br>
<?php
$sql5="select caseng from caste order by caseng";
$result5=mysqli_query($con,$sql5);
if($result5)
{
	echo'<select name="caslist" id="caslist" onfocusout="printcas(this.value)" style="height:30;width:160"   required>';
	echo'<option ></option>';
	while($res5=mysqli_fetch_array($result5))
	{
		echo'<option>'.$res5[0].'</option>';
	}
	echo'</select>';
}
?>&nbsp;
<button type="button" class="btn btn-info btn-lg"  style="height:30;width:40" data-toggle="modal" data-target="#casModal">
  <b>...
</button>
<!-----------------------Caste MODEL------------------------------------>
<div class="modal fade" id="casModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog1">
		<div class="modal-content">

			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				<center><h4 class="modal-title" id="myModalLabel"><b>Create New Caste</b></h4>
			</div> <!-- /.modal-header -->

			<div class="modal-body">
				<form role="form" name="casform" id="casform">
				<table >
				<tr>
				<td>
					<div class="form-group">
					<h4>English Name</h4>
							<input type="text" size="20" name="caseng" id="caseng" autocomplete="off" 
							onchange="verifyname(3,this)">
					 <!-- /.form-group -->
				</td>
				<td></td>
				<td rowspan="2" style="vertical-align:top">
				<h4>Caste List</h4>
				<?php
$sql="select caseng from caste order by caseng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="lis3" multiple id="lis3">';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
				</div></td>
</tr>
<tr>
<td>
					<div class="form-group">
						<h4>Kannada Name</h4>
							<input type="text" size="20" name="caskan" id="caskan" autocomplete="off"
							onchange="verifyname(33,this)">
					</div> <!-- /.form-group -->
</td>
</tr>
</table>
				</form>
			</div> <!-- /.modal-body -->

			<div class="modal-footer">
				<button type="button" id="btn" class="form-control btn btn-primary" 
				onclick="insert(3,document.getElementById('caseng'),document.getElementById('caskan'),document.getElementById('caslist'),
				document.getElementById('lis3'))">Create</button>
			</div> <!-- /.modal-footer -->

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
<!----------------MODEL END------------------------------->

</td>
<td><font color="red">*</font>Category/Priority<br>
<?php
$sql6="select prieng from priority order by prieng";
$result6=mysqli_query($con,$sql6);
if($result6)
{
	echo'<select name="prilist" id="prilist" onfocusout="printcat(this.value)" style="height:30;width:160"  required/>';
	echo'<option ></option>';
	while($res6=mysqli_fetch_array($result6))
	{
		echo'<option>'.$res6[0].'</option>';
	}
	echo'</select>';
}
?>&nbsp;
<button type="button" class="btn btn-info btn-lg"  style="height:30;width:40" data-toggle="modal" data-target="#catModal">
  <b>...
</button>
<!-----------------------Category MODEL------------------------------------>
<div id="catModal" class="modal fade" role="dialog" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">>
<!--- <div class="modal fade" id="catModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">-->
	<div class="modal-dialog1">
		<div class="modal-content">

			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>

				<center><h4 class="modal-title" id="myModalLabel"><b>Create New Category</b></h4>
			</div> <!-- /.modal-header -->

			<div class="modal-body">
				<form role="form" name="catform" id="catform">
				<table >
				<tr>
				<td>
					<div class="form-group">
					<h4>English Name</h4>
							<input type="text" size="20" name="cateng" id="cateng" autocomplete="off" 
							onchange="verifyname(4,this)">
					 <!-- /.form-group -->
				</td>
				<td></td>
				<td rowspan="2" style="vertical-align:top">
				<h4>Category List</h4>
				<?php
$sql="select prieng from priority order by prieng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="lis4" multiple id="lis4">';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
				</div></td>
</tr>
<tr>
<td>
					<div class="form-group">
						<h4>Kannada Name</h4>
							<input type="text" size="20" name="catkan" id="catkan" autocomplete="off"
							onchange="verifyname(44,this)">
					</div> <!-- /.form-group -->
</td>
</tr>
</table>
				</form>
			</div> <!-- /.modal-body -->

			<div class="modal-footer">
				<button type="button" id="btn" class="form-control btn btn-primary" 
				onclick="insert(4,document.getElementById('cateng'),document.getElementById('catkan'),document.getElementById('prilist'),
				document.getElementById('lis4'))">Create</button>
			</div> <!-- /.modal-footer -->

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
<!----------------MODEL END------------------------------->
</td>
</tr>

<tr>
<td><fieldset style="width:210"><legend align="center">Gender</legend>
<input type="radio" id="1" name="gen" value="1" checked> Male&nbsp; &nbsp; 
<input type="radio" id="2" name="gen" value="2"> Female</fieldset></td>
<td><font color="red">*</font>Qualification<br>
<?php
$sql3="select quaeng from qualification order by quaeng";
$result3=mysqli_query($con,$sql3);
if($result3)
{
	echo'<select name="qualist" id="qualist" onfocusout="printqua(this.value)" required style="height:30;width:160"/>';
	echo'<option ></option>';
	while($res3=mysqli_fetch_array($result3))
	{
		echo'<option>'.$res3[0].'</option>';
	}
	echo'</select>';
}
?>&nbsp;
<button type="button" class="btn btn-info btn-lg"  style="height:30;width:40" data-toggle="modal" data-target="#quaModal">
  <b>...
</button>
<!-----------------------Caste MODEL------------------------------------>
<div class="modal fade" id="quaModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog1">
		<div class="modal-content">

			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				<center><h4 class="modal-title" id="myModalLabel"><b>Create New Qualification</b></h4>
			</div> <!-- /.modal-header -->

			<div class="modal-body">
				<form role="form" name="catform" id="catform">
				<table >
				<tr>
				<td>
					<div class="form-group">
					<h4>English Name</h4>
							<input type="text" size="20" name="quaeng" id="quaeng" autocomplete="off" 
							onchange="verifyname(5,this)">
					 <!-- /.form-group -->
				</td>
				<td></td>
				<td rowspan="2" style="vertical-align:top">
				<h4>Qualification List</h4>
				<?php
$sql="select quaeng from qualification order by quaeng";
$result=mysqli_query($con,$sql);
if($result)
{
	echo'<select name="lis5" multiple id="lis5">';
	while($res=mysqli_fetch_array($result))
	{
		echo'<option>'.$res[0].'</option>';
	}
	echo'</select>';
}
?>
				</div></td>
</tr>
<tr>
<td>
					<div class="form-group">
						<h4>Kannada Name</h4>
							<input type="text" size="20" name="quakan" id="quakan" autocomplete="off"
							onchange="verifyname(55,this)">
					</div> <!-- /.form-group -->
</td>
</tr>
</table>
				</form>
			</div> <!-- /.modal-body -->

			<div class="modal-footer">
				<button type="button" id="btn" class="form-control btn btn-primary" 
				onclick="insert(5,document.getElementById('quaeng'),document.getElementById('quakan'),document.getElementById('qualist'),
				document.getElementById('lis5'))">Create</button>
			</div> <!-- /.modal-footer -->

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
<!----------------MODEL END------------------------------->
</td>
</tr>

<tr>
<td><font color="red">*</font>Mobile No<br>
<input type="text" name="mobnum" required autocomplete="off"></td>
<td><font color="red">*</font>DCC Bank Acc.No<br>
<input type="text" name="phonum"></td>
</tr>

<tr>
<td><font color="red">*</font>Pan Card Number<br>
<input type="text" name="pancarnum" required autocomplete="off"></td>
<td><font color="red">*</font>AAdhar Card Number<br>
<input type="text" name="aadcarnum" required autocomplete="off"></td>
</tr>

<tr>
<td><font color="red">*</font>Voting Card Number<br>
<input type="text" name="votcarnum" required autocomplete="off"></td>
<td><font color="red">*</font>Ration Card Number<br>
<input type="text" name="ratcarnum" required autocomplete="off"></td>
</tr>

<tr>
<td><font color="red">*</font>Nominee Name<br>
<input type="text" name="nomnam" required autocomplete="off"></td>
<td><font color="red">*</font>Relation With Customer<br>
<input type="text" name="relwitcus" required autocomplete="off"></td>
</tr>

<tr>
<td><font color="red">*</font>Introducer Number<br>
<?php
$sql11="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result11=mysqli_query($con,$sql11);
$row=mysqli_num_rows($result11);
if($result11)
{
	if ($row==0)
	{
		echo'<select name="intnum" id="intnum" style="height:30;width:220" >';
		echo'<option value=1>0</option>';
		echo'</select>';
	}
	else
   {
	   echo'<select name="intnum" id="intnum" onchange="printintnam(this.value)" style="height:30;width:220" required >';
	   echo'<option ></option>';
		while($res11=mysqli_fetch_array($result11))
		{
			echo'<option>'.$res11[0].'</option>';
		}
		echo'</select>';
   }
}
?>
</td>
<td><font color="red">*</font>Introdure Name<br>
<?php
$sql11="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result11=mysqli_query($con,$sql11);
$row=mysqli_num_rows($result11);
if($result11)
{
	if ($row==0)
	{
		echo'<select name="intnam" id="intnam" style="height:30;width:160" >';
		echo'<option value=1>0</option>';
		echo'</select>';
	}
	else
   {
	echo'<select name="intnam" id="intnam" onchange="printintnum(this.value)" required style="height:30;width:210">';
	echo'<option ></option>';
		while($res11=mysqli_fetch_array($result11))
		{
			echo'<option>'.$res11[0].'</option>';
		}
		echo'</select>';
   }
}
?>
</td>
</tr>

<tr>
<td colspan=2>Director Name<br>
<?php
$enddat="1980-01-01";
$sql2="select dirnameng from masterdirector where bracod='".$_SESSION["branchcode"]."'
and enddat='".$enddat."' order by dirnameng";
$result2=mysqli_query($con,$sql2);
$row=mysqli_num_rows($result2);
if($result2)
{
	echo'<select name="dirnam" id="dirnam" required style="height:30;width:210">';
	echo'<option ></option>';
		while($res2=mysqli_fetch_array($result2))
		{
			echo'<option>'.$res2[0].'</option>';
		}
		echo'</select>';
}
?></td></tr>
<tr>
<td><font color="red">*</font>Income Certificate No<br>
<input type="text" name="inccerno" required autocomplete="off"></td>
<td><font color="red">*</font>Inc.Cer Date<br>
<input type="date" id="inccerdat" name="inccerdat" required></td>
</tr>

</table>
</fieldset>
</td>

<td style="vertical-align:top">
<fieldset  id="photo" style="width:50px;margin:10px">
<legend align="center" style="font-size:1em;font-weight:bold">Uploads</legend>
&nbsp; &nbsp; Upload Photo<br>
<img  src="" id="pho" name="pho"  style="width:175px; height:80px; float:left;margin-left:20px">
									<br><br><br><br>
<input type="file" id="exampleInputFile11" name="exampleInputFile11" style="margin-left:10px;"
			accept="image/*" onchange="readURL1(this);"  class="btn btn-info " /><br><br>
&nbsp; &nbsp; Upload signature<br>
<img src="" id="sig" name="sig" style="width:150px; height:80px; float:left;margin-left:20px">
									<br><br><br><br>
<input type="file" id="exampleInputFile22" name="exampleInputFile22" style="margin-left:10px;"
			accept="image/*" onchange="readURL2(this);"  class="btn btn-info " />
</fieldset>
<br>

<fieldset style="width:400px">
<legend align="center" style="font-size:1em;font-weight:bold">ಕನ್ನಡದಲ್ಲಿ  ಸದಸ್ಯರ  ಮಾಹಿತಿ</legend>
<table class="table" style="width:50%">
<tr>
<td colspan="2"><font color="red">*</font>ಸದಸ್ಯರ  ಹೆಸರು<br>

<input type="text" name="cusnamkan" id="kannam" size="30" onchange="verifycusnamkan(this.value)" 
required autocomplete="off" ></td>
</tr>

<tr>
<td>ವಿಳಾಸ<br>
<input type="text" name="kanadd1" size="10" placeholder="Line1"><br>
<input type="text" name="kanadd2" size="10" placeholder="Line2"><br>
<input type="text" name="kanadd3" size="10" placeholder="Line3"><br></td>
</tr>

<tr>
<td><font color="red">*</font>ಊರು<br>
<input type="text" name="plakan1"  id="plakan1" readonly 
autocomplete="off" size="10"  required />
</td>
<td><font color="red">*</font>ಕೆಲಸ<br>
<input type="text" name="occkan1" id="occkan1" readonly autocomplete="off" size="10" required />
</td>
</tr>

<tr>
<td><font color="red">*</font>ಜಾತಿ<br>
<input type="text" name="caskan1" id="caskan1" readonly autocomplete="off" size="10"  required />
</td>
<td><font color="red">*</font>ಪಂಗಡ<br>
<input type="text" name="catkan1" id="catkan1"  readonly autocomplete="off" size="10"  required />
</td>
</tr>

<tr>
<td><font color="red">*</font>ವಿದ್ಯಾಹ೯ತೆ<br>
<input type="text" name="quakan1" id="quakan1" readonly autocomplete="off" size="10"  required />
</td>
</tr>
</table>
</fieldset><br>
<button class="btn btn-info btn-lg" style="font-size:20px;width:90px;height:45px" type="submit" id="save">
<span class="glyphicon glyphicon-save-file"><b>SAVE</span></button>&nbsp;  
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:140px;height:45px" onclick="document.getElementById('form1').reset();
document.getElementById('pho').src='';
document.getElementById('sig').src='';
	 document.form1.dat.focus();
	  document.getElementById('save').style.visibility='visible';
"><span class="glyphicon glyphicon-refresh"><b>REFRESH</span></button>&nbsp;  
<a href="empty.php" class="btn btn-info btn-lg" style="font-size:20px;width:90px;height:45px" >
<span class="glyphicon glyphicon-remove" ><b>EXIT</span></a><br><br>
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:180px;height:45px" data-toggle="modal" data-target="#myModal">
  <span class="glyphicon glyphicon-search" ><b>SEARCH NO</span>  
</button>
<button type="button" class="btn btn-info btn-lg" style="font-size:20px;width:210px;height:45px" 
onclick="document.getElementById('form1').reset();
document.getElementById('pho').src='';
document.getElementById('sig').src='';
	 document.form1.dat.focus();
	  document.getElementById('save').style.visibility='visible';">
  <span class="glyphicon glyphicon-remove" ><b>CLOSE SEARCH</span>  
</button><br><br>
<button type="button" class="btn btn-info btn-lg" value="prebut" class="previous"
onclick="search(this.value)">&laquo; Previous</button>&nbsp; &nbsp; 
<button type="button" style="width:100px" class="btn btn-info btn-lg" class="next" 
value="nexbut" onclick="search(this.value)">Next &raquo;</button>
</td>
</tr>
</table>



<tr>
<td colspan="3"><center>
</tr>
</table>
</form> 
<!---------------Model----------------->
<center><br>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">

			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				<center><h4 class="modal-title" id="myModalLabel"><font color="black"><b>Search</b></h4>
				
			</div> <!-- /.modal-header -->

			<div class="modal-body">
				<form role="form" name="form">
					<div class="form-group">
					<h4>Customer ID</h4>
							<?php
$sql12="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result12=mysqli_query($con,$sql12);
$row=mysqli_num_rows($result12);
if($result12)
{
	echo '<select class="form-control" name="cusid" id="cusidlist" 
	onchange="printcusnam(this.value)"  required>';
	echo'<option></option>';
	if ($row>0)
   {
		while($res12=mysqli_fetch_array($result12))
		{
			echo'<option>'.$res12[0].'</option>';
		}
		echo'</select>';
   }
}
?>
					<br>
						<h4>Customer Name</h4>
							<?php
$sql13="select cusnameng from customer where bracod='".$_SESSION["branchcode"]."' order by cusnameng";
$result13=mysqli_query($con,$sql13);
$row=mysqli_num_rows($result13);
if($result13)
{
	echo '<select class="form-control" name="cusnam" id="cusnamlist" 
	onchange="printcusid(this.value)" required >';
	echo'<option></option>';
	if ($row>0)
   {
		while($res13=mysqli_fetch_array($result13))
		{
			echo'<option>'.$res13[0].'</option>';
		}
		echo'</select>';
   }
}
?>
					</div> <!-- /.form-group -->
				</form>
			</div> <!-- /.modal-body -->

			<div class="modal-footer">
				<button type="button" id="btn" class="form-control btn btn-primary" value="seabut" 
				onclick="search(this.value)">Ok</button>
			</div> <!-- /.modal-footer -->

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</center></td>

</div>
</div>
</div>
</body>
</html>