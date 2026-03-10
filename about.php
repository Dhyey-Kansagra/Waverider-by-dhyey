<?php
session_start();
error_reporting(0);

include('includes/dbconnection.php');
?>
<!DOCTYPE html>
<html>
<head>
<title>About Us</title>
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<!-- Custom Theme files -->
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<link rel="stylesheet" href="css/touchTouch.css" type="text/css" media="all" />
<!-- Custom Theme files -->
<script src="js/jquery.min.js"></script>
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!--webfont-->
<link href='http://fonts.googleapis.com/css?family=Monoton' rel='stylesheet' type='text/css'>
<link href='http://fonts.googleapis.com/css?family=Raleway' rel='stylesheet' type='text/css'>
<!---//End-css-style-switecher----->
<script type="text/javascript" src="js/jquery.fancybox.js"></script>
		<link rel="stylesheet" type="text/css" href="css/jquery.fancybox.css" media="screen" />
	   <script type="text/javascript">
			$(document).ready(function() {
				/*
				 *  Simple image gallery. Uses default settings
				 */

				$('.fancybox').fancybox();

			});
		</script>

</head>
<body>
<!---->
<?php include_once('includes/header.php');?>
<div class="about content">
	 <div class="container"> 		 
		 <ol class="breadcrumb">
		  <li><a href="index.php">Home</a></li>
		  <li class="active">About</li>	  
		 </ol>
		 <?php
$sql="SELECT * from tblpage where PageType='aboutus'";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
		 <h2><?php  echo htmlentities($row->PageTitle);?></h2>
		 <div class="about-main">
			 <div class="col-md-6 abt-pic">
				 <img src="images/about.webp" class="img-responsive" alt=""/>
			 </div>
			 <div class="col-md-6 abt-pic-info">
				 
				 <p style="color:#fff"><?php  echo $row->PageDescription;?>.</p>
				
			 </div>
			 <?php $cnt=$cnt+1;}} ?>
			 <div class="clearfix"></div>
		 </div>
	
		 <div class="latest">
			 <h3>LATEST PHOTOS</h3>		
			 <div class="pic start">
				 <a class="fancybox" href="images/about1.jpg" data-fancybox-group="gallery" title=" LUCKNOW"><img src="images/about1.jpg" class="img-style row6" alt=""><span> </span></a>	
				 <h4><a>DJ Music show </a></h4>
				 <p><b>Bharat Nagar sitapurroad Lucknow , Utter Predesh 226021</b></p>
			 </div>
			 <div class="pic">
				 <a class="fancybox" href="images/about2.jpg" data-fancybox-group="gallery" title="DELHI"><img src="images/about2.jpg" class="img-style row6" alt=""><span> </span></a>	
				 <h4><a >Singing + Dance Show </a></h4>
				 <p>Vikaspuri , New delhi , Delhi 110018</p>
			 </div>
			 <div class="pic">
				 <a class="fancybox" href="images/abt3.jpg" data-fancybox-group="gallery" title="BHOPAL"><img src="images/abt3.jpg" class="img-style row6" alt=""><span> </span></a>	
				 <h4><a>Music Concert </a></h4>
				 <p> Bagh Umrao Dulha, Bhopal, Madhya Pradesh 462010 </p>
			 </div>
			 <div class="pic">
				 <a class="fancybox" href="images/heeriye.jpg" data-fancybox-group="gallery" title="JAIPUR"><img src="images/heeriye.jpg" class="img-style row6" alt="" ><span> </span></a>	
				 <h4><a>Religous Singing </a></h4>
				 <p>Vaishali Nagar , Jaipur , Rajashthan 302021</p>
			 </div>
			 <div class="pic">
				 <a class="fancybox" href="images/part.jpg" data-fancybox-group="gallery" title="CHANDIGARH"><img src="images/part.jpg" class="img-style row6" alt=""><span> </span></a>	
				 <h4><a>Night Party </a></h4>
				 <p>Mohali Chandigarh , Chadigarh 160036</p>
			 </div>
			 <div class="clearfix"></div>
		 </div>
		<?php include_once('includes/footer.php');?>
	 </div>
</div>
<!---->

<!---->
</body>
</html>