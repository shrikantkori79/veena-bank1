<?php
$port = $_SERVER['SERVER_PORT'];
$link = "http://127.0.0.1:$port";

include 'connection.php';

if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else{
	$sqlvarun="select branameng from branchmaster";
	$resultvarun=mysqli_query($con,$sqlvarun);
	$rowvarun=mysqli_num_rows($resultvarun);
	if($rowvarun>0)
	{
		$resvarun=mysqli_fetch_array($resultvarun);
		$branchname = $resvarun[0];
	}

	
	
}
?>
<!DOCTYPE html>
<!--[if lt IE 7]><html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]><html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]><html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"><![endif]-->
    <title>Home</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width">
    <!-- 
    Circle Template 
    http://www.templatemo.com/preview/templatemo_410_circle 
    -->
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800" rel="stylesheet">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/normalize.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/templatemo_misc.css">
    <link rel="stylesheet" href="css/templatemo_style.css">

    <script src="js/vendor/modernizr-2.6.2.min.js"></script>
	<script type="text/javascript">
	window.onload=window.history.forward(0);
	</script>
	
	<!-- templatemo 410 circle -->
</head>
<body oncontextmenu="return false">
<!------>
     <div class="bg-overlay">
		<!-- ////////////branch name/////////////// -->
		<?php echo "<center><h1 style='margin-top:15px;color:orange;'>$branchname</h1></center>";?>

		<!-- ////////////Port Link //////////////// -->
		<div class="text-center" style="margin-top:20px;">
			<p style="color:white;">
				<strong >Server Link:</strong> 
				<a href="<?php echo $link; ?>" target="_blank"><?php echo $link; ?></a>
			</p>
		</div>

	 <?php
	 include 'connection.php';
	 $sql="select status from server_login";
	 $result=mysqli_query($con,$sql);
	 $row=mysqli_num_rows($result);
	 if($row>0)
	 {
		 $res=mysqli_fetch_array($result);
		 if($res[0]==1)
			echo '<img src="server_start_img.gif" style="margin-left:40%;margin-top:10%" />';
	 }
	  ?>
	 </div>
      <div class="container-fluid">
       <div class="row">
        <div class="col-md-4 col-sm-12">
         <div class="sidebar-menu">
          <div class="logo-wrapper">
            <h1 class="logo">
            <a href="index.html"><img src="bankimage/2.jpg" class="img-circle" alt="Circle Template">
            <span><b>BANK MANAGEMENT<br>SYSTEM</b></span></a>
            </h1>
           </div> 
          <div class="menu-wrapper">
           <ul class="menu">
            <li><a class="homebutton" href="#">Home</a></li>
            <li><a class="show-1" href="#">About</a></li>
            <li><a class="show-2" href="#">Contact_Us</a></li>
			<li><a class="show-3" href="#">Feedback</a></li>
		   </ul> 
		   <a href="#" class="toggle-menu"><i class="fa fa-bars"></i></a>
         </div> 
<!--          <a id="prevslide" class="load-item"><i class="fa fa-angle-left"></i></a>
         <a id="nextslide" class="load-item"><i class="fa fa-angle-right"></i></a> -->
        </div> <!-- /.sidebar-menu -->
	   </div> <!-- /.col-md-4 -->
	   <div class="col-md-8 col-sm-12">
        <div id="menu-container">
	     <div id="menu-1" class="about content">
          <div class="row">
			<ul class="tabs">
			<li class="col-md-4 col-sm-4"></li>
			<li class="col-md-4 col-sm-4"></li>
			<li class="col-md-4 col-sm-4"></li>
			</ul> 
			 <div class="col-md-12 col-sm-12">
			  <div class="toggle-content text-center" id="tab1">
				<h3>Our History</h3>
				<p> <span class="blue"></span><span class="green"></span>   
				<br><br>
				</p>
				</div>
			   </div> 
              </div> 
				<div class="row">
					<div class="col-md-4 col-sm-4">
						<div class="member-item">
							<div class="thumb">
								<img src="bankimage/10.jpg" >
							</div>
						</div> 
					</div> 
					<div class="col-md-4 col-sm-4">
						<div class="member-item">
							<div class="thumb">
								<img src="bankimage/6.jpg">
							</div>
						</div> 
					</div> 
						<div class="col-md-4 col-sm-4">
							<div class="member-item">
								<div class="thumb">
									<img src="bankimage/8.jpg">
								</div>
							</div> 
						</div> 
				</div> 
			</div> 
				<div id="menu-2" class="services content">
					<div class="row">
						<div class="col-md-12 col-sm-12">
							<div class="toggle-content text-center" id="tab5">
                                    <h3>Contact</h3>
                                    <p>....</p>
							</div>
						</div> 
					</div> 
				</div> 
					<div id="menu-3" class="gallery content">
                        <div class="row">
                            <div class="col-md-4 col-ms-6">
								<div class="col-md-4 col-ms-6">
                                </div> 
								<div class="col-md-4 col-ms-6">
                                </div> 
								<div class="col-md-4 col-ms-6">
                                </div> 
								<div class="col-md-4 col-ms-6">
                                </div> 
								<div class="col-md-4 col-ms-6">
                                </div> 
								<div class="col-md-4 col-ms-6">
                                </div> 
								<div class="col-md-4 col-ms-6">
								</div> 
								<div class="col-md-4 col-ms-6">
								</div> 
							</div> 
						</div> 
							<div class="col-md-12">
								<div class="contact-form">
									<div class="row">
										<form action="#" method="post">
                                            <fieldset class="col-md-12">
												<textarea name="message" id="message" placeholder="Message"></textarea>
											</fieldset>
											<fieldset class="col-md-12">
												<input type="submit" name="send" value="Submit" id="submit" class="button">
											</fieldset>
										</form>
									</div> 
								</div> 
							</div> 
						</div> 
					</div> 
				</div> 
			</div><br>
			<div class="row">
				<div class="col-md-3">
					<div class="toggle-content text-center" >
						<center><!---<a href="startserver.php" class="btn btn-warning btn-block" ><font size="5" color="black"><b>Start the Server</a><br>--->
						<a href="adminlogin.php" class="btn btn-warning btn-block"><font size="5" color="black"><b>Admin Login</a>
						</center>
					</div>
					<div class="col-md-8">
					</div>
				</div>
			</div>
     </div><!-- /.container-fluid -->
     <div class="container-fluid">   
        <div class="row">
            <div class="col-md-12 footer">
                <p id="footer-text">
					<a href="#">SOOKTH SOLUTIONS</a>
                 </p>
			</div>
		</div>
	 </div> 
	
				<script src="js/vendor/jquery-1.10.1.min.js"></script>
				<script>window.jQuery || document.write('<script src="js/vendor/jquery-1.10.1.min.js"><\/script>')</script>
				<script src="js/jquery.easing-1.3.js"></script>
				<script src="js/bootstrap.js"></script>
				<script src="js/plugins.js"></script>
				<script src="js/main.js"></script>
				<script type="text/javascript">
            
			jQuery(function ($) {

                $.supersized({

                    // Functionality
                    slide_interval: 3000, // Length between transitions
                    transition: 1, // 0-None, 1-Fade, 2-Slide Top, 3-Slide Right, 4-Slide Bottom, 5-Slide Left, 6-Carousel Right, 7-Carousel Left
                    transition_speed: 700, // Speed of transition

                    // Components                           
                    slide_links: 'blank', // Individual links for each slide (Options: false, 'num', 'name', 'blank')
                    slides: [ // Slideshow Images
                        {
                            image: 'bankimage/1.jpg'
                        }, {
                            image: 'bankimage/3.jpg'
                        }, {
                            image: 'bankimage/9.jpg'
                        }, {
                            image: 'bankimage/11.jpg'
                        }, {
                            image: 'bankimage/13.jpg'
                        }
                    ]

                });
            });
            
    </script>
    <script src="http://maps.google.com/maps/api/js?sensor=true"></script>
		<script src="js/vendor/jquery.gmap3.min.js"></script>
			<script type="text/javascript">
           function templatemo_map() {
                $('.google-map').gmap3({
                    marker:{
                        address: '16.8496189,96.1288854' 
                    },
                        map:{
                        options:{
                        zoom: 15,
                        scrollwheel: false,
                        streetViewControl : true
                        }
                    }
                });
            }
			</script>
	</body>
</html>