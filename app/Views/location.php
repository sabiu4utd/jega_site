<!-- leaders.php -->
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>College Location - Kebbi State College of Health Sciences & Technology</title>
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
        <section class="location-map-section py-5">
            <div class="container">
                <h2 class="mb-4 text-center">Our Location</h2>
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="embed-responsive embed-responsive-16by9" style="min-height:400px;">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3015.7437316065552!2d4.38101057371973!3d12.238567488013494!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x11c97743b9b1bba3%3A0x4a4cdd100d2b7440!2sKebbi%20state%20College%20of%20Health%20Science%20and%20Technology%20Jega!5e1!3m2!1sen!2sng!4v1751487013907!5m2!1sen!2sng&amp;zoom=15&amp;maptype=roadmap&amp;controls=1"
                                width="100%"
                                height="450"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                            ></iframe>
                            <div class="mt-3 text-center">
                                <a href="https://www.google.com/maps/place/Kebbi+state+College+of+Health+Science+and+Technology+Jega/@12.2385675,4.3810106,15z" target="_blank" class="btn btn-primary btn-sm mx-1">View Larger Map</a>
                                <a href="https://www.google.com/maps/dir/?api=1&destination=Kebbi+state+College+of+Health+Science+and+Technology+Jega" target="_blank" class="btn btn-secondary btn-sm mx-1">Get Directions</a>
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
<!-- Mission and Vision Section -->
