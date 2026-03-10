
<!DOCTYPE html>
<html>
<head>
<title>Home Page</title>
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<!-- jQuery (Bootstrap's JavaScript plugins) -->
<script src="js/jquery.min.js"></script>
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- Custom Theme files -->
<link href="css/style.css" rel="stylesheet" type="text/css"/>

<link href='http://fonts.googleapis.com/css?family=Monoton' rel='stylesheet' type='text/css'>
<link href='http://fonts.googleapis.com/css?family=Raleway' rel='stylesheet' type='text/css'>
<style>
	.imo{
		width:90px;
		height:60px;
	}
	.imo img{
		width: 100%;
		height:100%;
	}
	.imbig{
		width:430px;
		height:430px;
	}
	.imbig img{
		width: 100%;
		height:100%;
	}
</style>
</head>
<body > 
<!---->
<?php include_once('includes/header.php');?>
<!---->
<script src="js/responsiveslides.min.js"></script>
  <script>
    // You can also use "$(window).load(function() {"
    $(function () {
      $("#slider").responsiveSlides({
      	auto: true,
        manualControls: '#slider3-pager',
      });
    });
  </script> 
<div class="content" >
	 <div class="container" >  
		  <div class="slider">
			<!-- Slideshow 3 -->
			<ul class="rslides" id="slider">
			  <li class="imbig"><img src="images/7.jpg" alt="">
				<div class="caption">
					<h1>JAYPUR</h1>
					<p>Singing Concert , 40000+ people , 90+ DB sound</p>
				</div>
			  </li>
			  <li class="imbig"><img src="images/ahemdabad.jpg" alt="">
				<div class="caption">
					<h1>AHEMDABAD</h1>	  
					<p>Music Concert , 20000+ people , 110+ DB sound</p>
				</div>
			  </li>	      
			  <li class="imbig"><img src="images/mum.jpg" alt="">
				<div class="caption">
					<h1>MUMBAI</h1>	  
					<p>DJ Party Show , 2000+ people , 80+ DB sound</p>
				</div>
			  </li>
			  <li class="imbig"><img src="images/gurgav.jpg" alt="" >
				<div class="caption">
					<h1> GURGAON</h1>
					<p> Music Band Concert , 18000+ people , 100+ DB sound</p>
				</div>
			  </li>
			  <li class="imbig"><img src="images/op.jpg" alt="">
				<div class="caption">
					<h1>AMRITSAR</h1>	  
					<p>Music + Singing show , 10000+ people , 60+ DB sound</p>
				</div>
			  </li>	      
			  <li class="imbig"><img src="images/BANNER.png" alt="">
				<div class="caption">
					<h1>BENGALURU</h1>	  
					<p>Panjabi Dance + Singing Concert , 120000+ people  , 90+ DB sound</p>
				</div>
			  </li>
			  <li class="imbig"><img src="images/marr.jpg" alt="">
				<div class="caption">
					<h1>RISHIKESH</h1>	  
					<p>Wedding , 666+ people , 40+ DB sound</p>
				</div>
			  </li>	      
			  <li class="imbig"><img src="images/party.jpeg" alt="">
				<div class="caption">
					<h1>KOLKATA</h1>	  
					<p>Night Club Party , 4000+ people , 110+ DB sound</p>
				</div>
			  </li>
			</ul>
			<!-- Slideshow 3 Pager --></br></br>
			<ul id="slider3-pager">
			  <li><a href="#" class="imo"><img src="images/7.jpg" alt=""></a></li>
			  <li><a href="#" class="imo"><img src="images/ahemdabad.jpg" alt=""></a></li>
			  <li><a href="#" class="imo"><img src="images/mum.jpg" alt=""></a></li>
			   <li><a href="#" class="imo"><img src="images/gurgav.jpg" alt=""></a></li>
			  <li><a href="#" class="imo"><img src="images/op.jpg" alt=""></a></li>
			  <li><a href="#" class="imo"><img src="images/BANNER.png" alt=""></a></li>
			  <li><a href="#" class="imo"><img src="images/marr.jpg" alt=""></a></li>
			  <li><a href="#"  class="imo"><img src="images/party.jpeg" alt=""></a></li>
			</ul>   
				<div class="clearfix"></div>
		  </div>
	 </div>
	<?php include_once('includes/footer.php');?>
</div>
<!---->

<!---->
</body>
</html>