<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<link rel="icon" href="assets/images/favicon.png">
	<title>Contact Us | Hamster</title>
	<!-- Bootstrap core CSS -->
	<link href="assets/vendor/bootstrap/css/bootstrap.css" rel="stylesheet">
	<script src="assets/js/ie-emulation-modes-warning.js"></script>
	<!--<link href="assets/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">-->
	<link href="css/all.min.css" rel="stylesheet">
	<link href="css/brands.min.css" rel="stylesheet">
	<link href="css/fontawesome.min.css" rel="stylesheet">
	<link href="assets/css/style.css" rel="stylesheet">
	<link href="assets/css/custom.css" rel="stylesheet">


<!-- Enquiry Popup open -->
<link rel="stylesheet" type="text/css" href="assets/css/popup-model.css">
	<!-- Enquiry Popup close -->

</head>

<body id="home" style="background: #0a0c0b;">

<?php $active ='ContactUs'; ?>
<?php include("include/header.php") ?>





<div id="breadcrumbBanner" class="hero-section section overlay" style="background-image: url('assets/images/topBanner/contactBanner.jpg')">
		<div class="container">
			<div class="row">
				<div class="hero-content text-center col-12">
					<h1>Contact Us</h1>
				</div>
			</div>
		</div>
	</div>

	<div class="page_title_ctn">
		<div class="container">
			<div class="row">
				<div class="col-sm-12">
					<div class="page-title clearfix">
						<!-- <h3>About Us</h3> -->
						<ol class="breadcrumb">
							<li><a href="index.php">Home</a></li>
							<li class="active"><span>Contact Us</span></li>
						</ol>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Contact Section -->

	<section class="contactus-one" id="contactus">
		<!-- Section id-->
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-sm-6">
					<div class="map">
					<iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3500.347981393443!2d77.42142581508362!3d28.679235482399353!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjjCsDQwJzQ1LjMiTiA3N8KwMjUnMjUuMCJF!5e0!3m2!1sen!2sin!4v1676983581120!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
					</div>
				</div>
				<div class=" col-md-6 col-sm-6">
					<div class="contact-block">
						<div class="dart-headingstyle-one dart-mb-20">
							<!--Style 1-->
							<h2 class="dart-heading" style="color: #fff;">Contact US</h2>
						</div>
						

						<div class="contact-form">
						   <!-- Google recaptcha API library -->
                            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                            
                            <!-- Status message -->
                            <?php if(!empty($statusMsg)){ ?>
                            <div class="status-msg <?php echo $status; ?>"><?php echo $statusMsg; ?></div>
                            <?php } ?>
					
                                
                            <?php include_once 'contact-submit.php'; ?>
                                
							<!-- contact form -->
							<form class="row" action="" id="contact" name="contact" method="post">
								<div class="form-group col-md-6">
									<input type="text" class="form-control" name="name" id="InputName" placeholder="Your Name" value="<?php echo !empty($postData['name'])?$postData['name']:''; ?>" required="">
								</div>
								<div class="form-group col-md-6">
									<input type="email" class="form-control" name="email" id="InputEmail" placeholder="Your Email" value="<?php echo !empty($postData['email'])?$postData['email']:''; ?>" required="">
								</div>
								<div class="form-group col-md-12">
									<input type="text" class="form-control" name="subject" id="InpuSubject" placeholder="Subject" value="<?php echo !empty($postData['subject'])?$postData['subject']:''; ?>" required="">
								</div>
								<div class="form-group col-md-12">
									<textarea class="form-control" name="message" id="InputMessage" rows="4" placeholder="Message" required><?php echo !empty($postData['message'])?$postData['message']:''; ?></textarea>
								</div>
                            	<!--<div class="form-group col-md-12">
                                    <div class="form-control g-recaptcha" data-sitekey="<?php echo $siteKey; ?>"></div>
                                </div>-->
								<div class="col-md-12">
								     <input type="submit" name="submit" class="btn normal-btn dart-btn-xs" value="Submit">
									<!--<button name="submit" type="submit" class="btn normal-btn dart-btn-xs">SEND MESSAGE</button>-->
								</div>
							</form>
						</div>
<!--@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@-->

						<hr>

						<div class=" row contact-info">
							<div class="col-md-12 col-sm-12">
								<p class="addre" style="color:#fff;"><i class="fa fa-map-marker"></i>Building No.11,New Arya Nagar, Meerut Road, Ghaziabad-201001 UP</p>
							</div>
							<div class="col-md-12 col-sm-12">
								<p class="phone-call"><i class="fa fa-phone"></i> <a href="tel:01204573025">0120-4573025</a></p>
							</div>
							<div class="col-md-12 col-sm-12">
								<p class="mail-id"><i class="fa fa-envelope"></i><a href="mailto:info@hamsterspirits.com">info@hamsterspirits.com</a></p>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- open footer -->
	<?php include("include/footer.php") ?>
	<!-- close footer -->


	<script src="assets/js/ie10-viewport-bug-workaround.js"></script>
	<script src="assets/vendor/jquery/jquery.min.js"></script>
	<script src="assets/vendor/bootstrap/js/bootstrap.min.js"></script>
	<script src="assets/js/awesomenav.js"></script>
	<script src="assets/js/custom.js"></script>
	<script src="assets/js/template.js"></script>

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