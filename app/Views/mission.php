<!-- leaders.php -->
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>College Leaders - Kebbi State College of Health Sciences & Technology</title>
    <meta name="description" content="Meet the leadership team of Kebbi State College of Health Sciences & Technology, Jega.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url() ?>assets/img/favicon.ico">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/animate.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/style.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/responsive.css">
       <style>
        a {
            text-decoration: none !important;
        }
    </style>
</head>
<body>
    <?php echo view('includes/menu.php'); ?>
<div class="offcanvas-menu">
        <span class="menu-close"><i class="fas fa-times"></i></span>
        <form role="search" method="get" id="searchform" class="searchform" action="http://wordpress.zcube.in/xconsulta/">
            <input type="text" name="s" id="search" placeholder="Search" />
            <button><i class="fa fa-search"></i></button>
        </form>
        <div id="cssmenu3" class="menu-one-page-menu-container">
            <ul class="menu">
                <li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="<?php echo site_url('/'); ?>">Home</a></li>
                <li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="<?php echo site_url('/'); ?>">About Us</a></li>
                <li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="<?php echo site_url('/'); ?>">Courses</a></li>
                <li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="<?php echo site_url('/'); ?>">Pricing </a></li>
                <li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="<?php echo site_url('/'); ?>">Teacher</a></li>
                <li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="<?php echo site_url('/'); ?>">Gallery</a></li>
                <li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="<?php echo site_url('/'); ?>">Blog</a></li>
                <li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="<?php echo site_url('/'); ?>">Contact</a></li>
            </ul>
        </div>
        <div id="cssmenu2" class="menu-one-page-menu-container">
            <ul id="menu-one-page-menu-12" class="menu">
                <li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="#home"><span>+8 12 3456897</span></a></li>
                <li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="#howitwork"><span>info@example.com</span></a></li>
            </ul>
        </div>
    </div>
    <div class="offcanvas-overly"></div>
 
    <main>
   <section class="about-area pt-60 pb-60 p-relative fix" style="background: #fff;">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="mb-3">Our Mission &amp; Vision</h2>
                <p>Discover the guiding principles and aspirations of Kebbi State College of Health Sciences &amp; Technology, Jega.</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <!-- Mission -->
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h4 class="card-title mb-3">Our Mission</h4>
                        <p class="card-text">
                            To provide high-quality education and training in health sciences and technology, fostering skilled professionals who will contribute to the advancement of healthcare delivery and community well-being in Kebbi State and beyond.
                        </p>
                    </div>
                </div>
            </div>
            <!-- Vision -->
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h4 class="card-title mb-3">Our Vision</h4>
                        <p class="card-text">
                            To be a leading institution recognized for excellence in health sciences and technology education, research, and innovation, producing graduates who are leaders in their fields and agents of positive change in society.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    </main>

    <?php echo view('includes/footer.php'); ?>

    <script src="<?php echo base_url() ?>assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/bootstrap.min.js"></script>
</body>
</html>