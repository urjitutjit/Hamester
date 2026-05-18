<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<!-- <link rel="icon" href="assets/images/favicon.ico"> -->
	<link rel="icon" href="assets/images/logo.png">
	<title>Our Process | Hamster</title>
	<!-- Bootstrap core CSS -->
	<link href="assets/vendor/bootstrap/css/bootstrap.css" rel="stylesheet">
	<script src="assets/js/ie-emulation-modes-warning.js"></script>
	<!--<link href="assets/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">-->
	<link href="css/all.min.css" rel="stylesheet">
	<link href="css/brands.min.css" rel="stylesheet">
	<link href="css/fontawesome.min.css" rel="stylesheet">
	<!-- template CSS -->
	<link href="assets/css/style.css" rel="stylesheet">
	<!-- Custom CSS -->
	<link href="assets/css/custom.css" rel="stylesheet">
	<!-- Base MasterSlider style sheet -->
	<link rel="stylesheet" href="assets/vendor/masterslider/style/masterslider.css" />
	<!-- Master Slider Skin -->
	<link href="assets/vendor/masterslider/skins/default/style.css" rel="stylesheet" type="text/css" />
	<!-- masterSlider Template Style -->
	<link href="assets/vendor/masterslider/style/ms-layers-style.css" rel="stylesheet" type="text/css">
	<!-- owl Slider Style -->
	<link rel="stylesheet" href="assets/vendor/owlcarousel/dist/assets/owl.carousel.min.css">
	<link rel="stylesheet" href="assets/vendor/owlcarousel/dist/assets/owl.theme.default.min.css">

	<!-- Enquiry Popup open -->
	<link rel="stylesheet" type="text/css" href="assets/css/popup-model.css">
	<!-- Enquiry Popup close -->

</head>

<body id="home" style="background: #0a0c0b;">

	<?php include("include/header.php") ?>

	<!-- <div id="topBannerCommon">
	<img src="assets/images/top-banner/hamster-strong.png" alt="">
</div> -->

	<div class="page_title_ctn">
		<div class="container">
			<div class="row">
				<div class="col-sm-12">
					<div class="page-title clearfix">
						<h3>Our Process</h3>
						<ol class="breadcrumb">
							<li><a href="index.php">Home</a></li>
							<li class="active"><span>Our Process</span></li>
						</ol>
					</div>
				</div>
			</div>
		</div>
	</div>

	<section class="whoWeAre">
		<div class="container">
			<div class="row">
				<!-- <div class="col-md-6 col-sm-8 col-md-push-6 col-sm-push-4"> -->
				<div class="col-md-12 col-sm-12">
					<div class="super-deal">
						<h1 class="dart-fs-48">OUR  <span class="dart-fw-100">Process</span></h1>
						<!-- <h2>Style for you</h2> -->
						<p>At our Winery, while you raise your glass, we hope to raise the bar through our sustainable and transparent process. We believe you should understand the craft and hard work that goes into creating a bottle of our heart-winning product.</p>
						<h3>SOURCING THE BEST GRAPES</h3>
						<p>Our Wine’s journey starts with the work of skilled hardworking, farmer’s local to the Maharashtra region. They identify grapes located in the Vinchur region of Nashik, finding optimal conditions for White Leaf by waiting for at least six months for the grapes to reach peak maturity.</p>
						<h3>CRUSHING AND BLENDING</h3>
						<p>Next, we make a blend of our carefully-selected grapes for up to 6-9 months. Italian technologies are then used to extract and collect the juice by crushing the harvested grapes, a technique that has been around for centuries.</p>
						<h3>FERMENTATION</h3>
						<p>Next, we ferment our carefully-selected grape juice for up to minimum of 9-11months in the bulk storage, without the presence of oxygen to make the natural alcohol, a technique that has been around for centuries.</p>
						<h3>BOTTLING</h3>
						<p>Finally, we package our bottles for the world to share. We’re proud that our suppliers, like us, prioritize sustainability and transparency in the production of their materials every step of the way.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	

    <!--newsletter form open -->
	<?php include("newsletter-form.php") ?>
	<!--newsletter form close -->

	<?php include("include/footer.php") ?>

	<!-- IE10 viewport hack for Surface/desktop Windows 8 bug -->
	<script src="assets/js/ie10-viewport-bug-workaround.js"></script>
	<!-- jQuery -->
	<script src="assets/vendor/jquery/jquery.min.js"></script>
	<!-- Bootstrap Core JavaScript -->
	<script src="assets/vendor/bootstrap/js/bootstrap.min.js"></script>
	<!-- Nav JavaScript -->
	<script src="assets/js/awesomenav.js"></script>
	<!-- jQuery -->
	<!--<script src="assets/vendor/masterslider/jquery.min.js"></script>-->
	<script src="assets/vendor/masterslider/jquery.easing.min.js"></script>
	<!-- Master Slider -->
	<script src="assets/vendor/masterslider/masterslider.min.js"></script>
	<!-- custom JavaScript -->
	<script src="assets/js/custom.js"></script>
	<!-- owl Slider JavaScript -->
	<script src="assets/vendor/owlcarousel/dist/owl.carousel.min.js"></script>
	<!-- template JavaScript -->
	<script src="assets/js/template.js"></script>
	<!-- home-slider JavaScript -->
	<script src="assets/js/home-slider.js"></script>

	<!-- enquiry form open -->
	<script>
      $(function () {
        var appendthis = "<div class='modal-overlay js-modal-close'></div>";

        $("a[data-modal-id]").click(function (e) {
          e.preventDefault();
          $("body").append(appendthis);
          $(".modal-overlay").fadeTo(500, 9);
          //$(".js-modalbox").fadeIn(500);
          var modalBox = $(this).attr("data-modal-id");
          $("#" + modalBox).fadeIn($(this).data());
        });

        $(".js-modal-close, .modal-overlay").click(function () {
          $(".modal-box, .modal-overlay").fadeOut(500, function () {
            $(".modal-overlay").remove();
          });
        });

        $(window).resize(function () {
          $(".modal-box").css({
            top: ($(window).height() - $(".modal-box").outerHeight()) / 2,
            left: ($(window).width() - $(".modal-box").outerWidth()) / 2,
          });
        });

        $(window).resize();
      });
    </script>
<!-- enquiry form close -->

</body>

</html>