<head>
<script src="bootstrap/js/jquery.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>	
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript" src="js/bootstrap.js"></script>
<script type="text/javascript" src="js/cufon-yui.js"></script>
<script type="text/javascript" src="js/cuf_run.js"></script>
<script type="text/javascript" src="js/radius.js"></script>
<meta http-equiv="Content-Type" content="text/html;charset=utf-8"/>   
    <link rel="stylesheet" type="text/css" href="css/smoothness/jquery-ui-1.8.17.custom.css">
   <!--<link rel="stylesheet" type="text/css" href="css/main.css">-->

    <script type="text/javascript" src="js/jquery/jquery-1.7.1.min.js"></script>
    <script type="text/javascript" src="js/jquery/jquery-ui-1.8.17.custom.min.js"></script>
    <script type="text/javascript" src="js/basic.js"></script>
<!--<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>-->
<script type="text/javascript">
/* function printloadetail()
{
	var cusloadet=document.getElementById("cusloadet").value;
	//window.open('data:application/msword,'+encodeURIComponent(cusloadet));
	var source = 'data:application/vnd.ms-word;charset=utf-8,' + encodeURIComponent(cusloadet);
       var fileDownload = document.createElement("a");
       document.body.appendChild(fileDownload);
       fileDownload.href = source;
       fileDownload.download = 'Defaulter_List.doc';
       fileDownload.click();
       document.body.removeChild(fileDownload);
}
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
} */
</script>
</head>
<div class="main col-sm-8">
        <h1><span>Bank Management</span><small>System</small> 
		  
		 <font color="#feb588" size="4" ><b> Username:</b> </font><font color="white" size="4">
		<?php 
		include 'connection.php';
		echo $_SESSION['username'];?></font>
<font color="#feb588" size="4"> <b>Login Date:</b></font><font color="white" size="4">
  <?php
	$logdat=date_create($_SESSION['logdate']);
	echo $logdat->format("d-m-Y") ;?></font>
	<button type="button" class="btn btn-info btn-lg"  style="height:40;width:195px" data-toggle="modal" data-target="#deflist"><b>SHOW DEFAULTERS
</button>
   <!---<div id="google_translate_element"></div>--->

  <!----<br> 
   <div align="right"> <img   height="70" width="70" title="Image" src="<?php 
		/* $dir1='http://'.$ip.':8887/user_photo/'.$_SESSION["branchcode"].'_'.$_SESSION['username'].'.jpg';
		$dir2='http://'.$ip.':8887/user_photo/'.$_SESSION["branchcode"].'_'.$_SESSION['username'].'.png';
		$dir3='http://'.$ip.':8887/user_photo/'.$_SESSION["branchcode"].'_'.$_SESSION['username'].'.bmp';
		$dir4='http://'.$ip.':8887/user_photo/noimage.png'; //default image
		if(@file_get_contents($dir1)==true)  
			echo "http://".$ip.":8887/user_photo/".$_SESSION["branchcode"].'_'.$_SESSION['username'].'.jpg';
		else if(@file_get_contents($dir2)==true) 
			echo "http://".$ip.":8887/user_photo/".$_SESSION["branchcode"].'_'.$_SESSION['username'].'.png';
		else if(@file_get_contents($dir3)==true) 
			echo "http://".$ip.":8887/user_photo/".$_SESSION["branchcode"].'_'.$_SESSION['username'].'.bmp';
		else
			echo "http://".$ip.":8887/user_photo/noimage.png"; */?>" />
		&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; 
		&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; -->
	 

		</div></h1>
 </div>
 <!-----------------------Sales BILL detail------------------------------------>
<div class="modal fade" id="deflist" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-deflist">
		<div class="modal-content">

			<div class="form-control btn btn-primary">
			<!--	<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>--->
				<center><h4 class="modal-title" id="myModalLabel"><b>LOAN DEFAULTERS DETAIL</b></h4>
			</div> <!-- /.modal-header -->

			<div class="modal-body">
				<form role="form" name="plaform" id="plaform">
				<!---document.form.cusloadet.value=document.form.cusloadet.value+
									"\n"+a+"]"+"Loan Name: "+insloa[i][3]+
									",   Loan No: "+insloa[i][4]+",   Loaner Name: "+insloa[i][1]+",   Cust.ID: "+insloa[i][0]+",  Default Amount: "+defamo1+",   Mob.No: "+insloa[i][2]+"\n";
									----------->
		<textarea cols="135" rows="21" style="text-align:justify;text-justify:inter-word" name="cusloadet" id="cusloadet" readonly><?php
		$sql="select * from defaulter_list where bracod='".$_SESSION['branchcode']."' order by cusid";
		$res=mysqli_query($con,$sql);
		$x=1;
		while($rec=mysqli_fetch_array($res))
		{
			echo $x."]"."Customer.ID: ".$rec['cusid'].",  Name: ".$rec['cusnam'].",  Loan Name: ".$rec['loanam'].
			",  Loan No: ".$rec['loanum'].",  Default Amount: ".$rec['defamo']."\n";
			echo "Surity1: ".$rec['sur1'].",  Mob.No: ".$rec['sur1mob']."\n";
			echo "Surity2: ".$rec['sur2'].",  Mob.No: ".$rec['sur2mob']."\n";
			echo "Surity3: ".$rec['sur3'].",  Mob.No: ".$rec['sur3mob']."\n\n";
			$x++;
		}
		?></textarea>
			<br><center><button type="button" class="btn btn-info lg" style="font-size:20px;" onclick="printloadetail()">
		<span class="glyphicon glyphicon-print" ><b> Print <br>Loan Defaulter</span></button><br> 
				</form>
			</div> <!-- /.modal-body -->
				<div class="modal-footer"><center>
				<button type="button" class="form-control btn btn-primary" style="font-size:20px;width:140px;height:45px" 
				data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" ><b>Exit</span></button>
			</div> <!-- /.modal-footer -->

		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal --> 
<!----------------MODEL END------------------------------->