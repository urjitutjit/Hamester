
<link rel="stylesheet" type="text/css" href="assets/vanilla-navbar/vanilla-navbar.css">
<!-- <link rel="stylesheet" type="text/css" href="assets/css/simple-popup.css"> -->

<link rel="stylesheet" href="http://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
<link rel="stylesheet" type="text/css" href="assets/floating-buttom/floating-buttom.css">
<link href="assets/floating-buttom/mfb.css" rel="stylesheet">



<header id="header" class="hdr">
  <div class="wrapper container">
    <div class="row">
      <div class="col-md-3">
        <a href="index.php" class="brand">
          <img src="assets/images/logo.png" alt="">
        </a>
        <div class="inquiry">
          <!-- <a href="">Enquiry</a> -->
          <a data-modal-id="popup1" class="menu-link" href="javascript:;">Enquiry</a>
        </div>
        <div class="burger" id="burger">
          <span class="burger-line"></span>
          <span class="burger-line"></span>
          <span class="burger-line"></span>
        </div>
      </div>
      <div class="col-md-9 rightMenu">
        <span class="overlay"></span>
        <nav class="navbar" id="navbar">
          <!-- <button type="button" class="closed-menu">
          <img src="assets/images/icons/close3.png" class="closed-icon" alt="closed">
        </button> -->
          <ul class="menu" id="menu">
            <li class="menu-item"><a href="index.php" <?php if($active=='Home') echo "class='active'"; ?> class="menu-link">Home</a></li>
            <li class="menu-item"><a href="about-us.php" <?php if($active=='AboutUs') echo "class='active'"; ?> class="menu-link">About Us</a></li>
            <li class="menu-item"><a href="hamster.php" <?php if($active=='Hamster') echo "class='active'"; ?> class="menu-link">Hamster</a></li>
            <li class="menu-item"><a href="white-leaf.php" <?php if($active=='WhiteLeaf') echo "class='active'"; ?> class="menu-link">White Leaf</a></li>
           <!--<li class="menu-item"><a href="la-amante.php" <?php if($active=='LaAmante') echo "class='active'"; ?> class="menu-link">La Amante</a></li>-->
           <li class="menu-item"><a href="la-amante-coming-soon.php" <?php if($active=='LaAmante') echo "class='active'"; ?> class="menu-link">La Amante</a></li>
            <li class="menu-item"><a href="contact-us.php" <?php if($active=='ContactUs') echo "class='active'"; ?> class="menu-link">Contact Us</a></li>
            <li class="menu-item"><a class="menu-link" href="https://www.linkedin.com/company/hamster-spirits-pvt-ltd/jobs/" target="_blank">Career</a></li>
          </ul>
          <!-- <ul class="menu" id="menu">
          <li class="menu-item"><a href="#" class="menu-link">Home</a></li>
          <li class="menu-item menu-dropdown">
            <span class="menu-link" data-toggle="submenu">Features<i class="bx bx-chevron-down"></i></span>
            <ul class="submenu">
              <li class="submenu-item"><a href="#" class="submenu-link">Todo List</a></li>
              <li class="submenu-item"><a href="#" class="submenu-link">Calendar</a></li>
              <li class="submenu-item"><a href="#" class="submenu-link">Planning</a></li>
              <li class="submenu-item"><a href="#" class="submenu-link">Remainders</a></li>
            </ul>
          </li>
          <li class="menu-item menu-dropdown">
            <span class="menu-link" data-toggle="submenu">Discover<i class="bx bx-chevron-down"></i></span>
            <ul class="submenu">
              <li class="submenu-item"><a href="#" class="submenu-link">Design & Creative</a></li>
              <li class="submenu-item"><a href="#" class="submenu-link">Development & Tech</a></li>
              <li class="submenu-item"><a href="#" class="submenu-link">Sales & Marketing</a></li>
              <li class="submenu-item"><a href="#" class="submenu-link">Writing & Translation</a></li>
            </ul>
          </li>
          <li class="menu-item menu-dropdown">
            <span class="menu-link" data-toggle="submenu">Company<i class="bx bx-chevron-down"></i></span>
            <ul class="submenu">
              <li class="submenu-item"><a href="#" class="submenu-link">History</a></li>
              <li class="submenu-item"><a href="#" class="submenu-link">Our Team</a></li>
              <li class="submenu-item"><a href="#" class="submenu-link">Articles</a></li>
              <li class="submenu-item"><a href="#" class="submenu-link">Career</a></li>
            </ul>
          </li>
          <li class="menu-item"><a href="#" class="menu-link">Support</a></li>
        </ul> -->
        </nav>
      </div>
    </div>
  </div>
</header>

<!-- simple enquiry form open -->
<div class="queryModel">
  <div class="controller">
    <div class="row">
      <div id="popup1" class="modal-box">
        <div class="head">
          <a href="#" class="js-modal-close close">×</a>
          <h4>Quick Enquiry Form</h4>
        </div>
        <div class="modal-body">
          <form class="row" action="" id="contact" name="contact" method="post">
            <div class="form-group col-md-12">
              <input type="text" class="form-control" name="name" id="InputName" placeholder="Your Name" required="">
            </div>
            <div class="form-group col-md-12">
              <input type="email" class="form-control" name="email" id="InputEmail" placeholder="Your Email" required="">
            </div>
            <div class="form-group col-md-12">
              <input type="text" class="form-control" name="subject" id="InpuSubject" placeholder="Subject">
            </div>
            <div class="form-group col-md-12">
              <input type="text" class="form-control" name="message" id="InputMessage" placeholder="Message">
              <!-- <textarea class="form-control" name="message" id="InputMessage" rows="4" placeholder="Message" required=""></textarea> -->
            </div>
            <!-- <div class="form-group col-md-12">
              <div class="g-recaptcha" data-sitekey="6LeVTn0gAAAAAPWXa9Sf0JO9hzxxSg7pNJKHiHEI">
                <div style="width: 304px; height: 78px;">
                  <div><iframe title="reCAPTCHA" src="https://www.google.com/recaptcha/api2/anchor?ar=1&amp;k=6LeVTn0gAAAAAPWXa9Sf0JO9hzxxSg7pNJKHiHEI&amp;co=aHR0cDovL2xvY2FsaG9zdDo4MA..&amp;hl=en&amp;v=gWN_U6xTIPevg0vuq7g1hct0&amp;size=normal&amp;cb=5te08yvnk23a" role="presentation" name="a-kssnoh2ihdps" scrolling="no" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-top-navigation allow-modals allow-popups-to-escape-sandbox allow-storage-access-by-user-activation" width="304" height="78" frameborder="0"></iframe></div><textarea id="g-recaptcha-response" name="g-recaptcha-response" class="g-recaptcha-response" style="width: 250px; height: 40px; border: 1px solid rgb(193, 193, 193); margin: 10px 25px; padding: 0px; resize: none; display: none;"></textarea>
                </div><iframe style="display: none;"></iframe>
              </div>
            </div> -->
            <div class="col-md-12">
              <button name="submit" type="submit" class="btn normal-btn dart-btn-xs">SEND MESSAGE</button>
            </div>
          </form>

        </div>
        <!-- <footer>
          <a href="#" class="btn btn-small js-modal-close">Close</a>
        </footer> -->
      </div>
    </div>
  </div>
</div>



<!-- Sticky Menubar open -->
<script type="text/javascript">
  window.addEventListener("scroll", function() {
    var header = document.querySelector("header");
    header.classList.toggle("sticky", window.scrollY > 200);
  })
</script>
<script defer src="assets/vanilla-navbar/vanilla-navbar.js"></script>

<style>
  header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: 0.6s;
    z-index: 1000000;
    
    background: -moz-linear-gradient(to bottom, rgba(57, 57, 57, 0.74) 0%,rgba(147, 147, 147, 0) 100%);
	background: -webkit-linear-gradient(to bottom, rgba(57, 57, 57, 0.74) 0%,rgba(147, 147, 147, 0) 100%);
	background: linear-gradient(to bottom, rgba(57, 57, 57, 0.74) 0%,rgba(147, 147, 147, 0) 100%);
	filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#b3000000', endColorstr='#00ffffff',GradientType=0 );
	
	width: 100%;
  }

  header.sticky {
    background: #d10f0f !important;
    height: 60px;
    padding: 20px 0px;
  }

  .banner {
    position: relative;
    width: 100%;
    height: 500vh;
    background: url(bg1.jpg);
    background-size: cover;
    background-size: 100% 100%;
  }
</style>
<!-- Sticky Menubar close -->