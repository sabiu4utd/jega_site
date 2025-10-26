<!doctype html>
<html class="no-js" lang="zxx">


<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Kebbi State College of Health Sciences & Technology</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon.ico">
    <!-- Place favicon.ico in the root directory -->

    <!-- CSS here -->
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/animate.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/magnific-popup.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/dripicons.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/slick.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/meanmenu.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/default.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/style.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/responsive.css">
</head>

<body>
    <!-- header -->
    <?php echo view('includes/menu.php'); ?>
    <!-- header-end -->
    <!-- offcanvas-area -->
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
    <!-- offcanvas-end -->
    <!-- main-area -->
    <main>
        <!-- slider-area -->
        <section id="home" class="slider-area fix p-relative">

            <div class="slider-active" style="background: #141b22;">
                <div class="single-slider slider-bg" style="background-image: url(img/slider/slider_bg.png); background-size: cover;">
                    <div class="container">
                        <div class="row">

                            <div class="col-lg-7 col-md-7">
                                <div class="slider-content s-slider-content mt-130">
                                    <h5 data-animation="fadeInUp" data-delay=".4s">welcome To CHST, Jega</h5>
                                    <h2 data-animation="fadeInUp" data-delay=".4s">Healthy citizens are the greatest asset any country can have</h2>
                                    <!-- <p data-animation="fadeInUp" data-delay=".6s">Donec vitae libero non enim placerat eleifend aliquam erat volutpat. Curabitur diam ex, dapibus purus sapien, cursus sed nisl tristique, commodo gravida lectus non.</p> -->

                                    <div class="slider-btn mt-30">
                                        <a href="<?php echo site_url('/'); ?>" class="btn ss-btn mr-15" data-animation="fadeInLeft" data-delay=".4s">Discover More <i class="fal fa-long-arrow-right"></i></a>
                                        <a href="<?php echo site_url('/'); ?>" class="btn ss-btn active" data-animation="fadeInLeft" data-delay=".4s">Contact Us <i class="fal fa-long-arrow-right"></i></a>
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-5 col-md-5 p-relative">
                            </div>

                        </div>
                    </div>
                </div>
                <div class="single-slider slider-bg" style="background-image: url(<?php echo base_url() ?>assets/img/slider/slider_bg_01.jpg); background-size: cover;">
                    <div class="container">
                        <div class="row">

                            <div class="col-lg-7 col-md-7">
                                <div class="slider-content s-slider-content mt-130">
                                    <h5 data-animation="fadeInUp" data-delay=".4s">welcome To CHST, Jega</h5>
                                    <h2 data-animation="fadeInUp" data-delay=".4s">Health is wealth</h2>
                                    <!-- <p data-animation="fadeInUp" data-delay=".6s">Donec vitae libero non enim placerat eleifend aliquam erat volutpat. Curabitur diam ex, dapibus purus sapien, cursus sed nisl tristique, commodo gravida lectus non.</p> -->

                                    <div class="slider-btn mt-30">
                                        <a href="about.html" class="btn ss-btn mr-15" data-animation="fadeInLeft" data-delay=".4s">Discover More <i class="fal fa-long-arrow-right"></i></a>
                                        <a href="contact.html" class="btn ss-btn active" data-animation="fadeInLeft" data-delay=".4s">Contact Us <i class="fal fa-long-arrow-right"></i></a>
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-5 col-md-5 p-relative">
                            </div>

                        </div>
                    </div>
                </div>
            </div>


        </section>
        <!-- slider-area-end -->
        <!-- service-area -->
        <section class="service-details-two p-relative">
            <div class="container">
                <div class="row">

                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                        <div class="services-box07 text-center">
                            <div class="sr-contner">
                                <img src="<?php echo base_url() ?>assets/img/about/student1.jpg" alt="Student 1" style="width:100%; max-width:200px; border-radius:8px; margin-bottom:10px;">
                                <!-- <h6 class="mt-2">Student 1</h6> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                        <div class="services-box07 text-center">
                            <div class="sr-contner">
                                <img src="<?php echo base_url() ?>assets/img/about/student2.jpg" alt="Student 2" style="width:100%; max-width:200px; border-radius:8px; margin-bottom:10px;">
                                <!-- <h6 class="mt-2">Student 2</h6> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                        <div class="services-box07 text-center">
                            <div class="sr-contner">
                                <img src="<?php echo base_url() ?>assets/img/about/student3.jpg" alt="Student 3" style="width:100%; max-width:200px; border-radius:8px; margin-bottom:10px;">
                                <!-- <h6 class="mt-2">Student 3</h6> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                        <div class="services-box07 text-center">
                            <div class="sr-contner">
                                <img src="<?php echo base_url() ?>assets/img/about/student4.jpg" alt="Student 4" style="width:100%; max-width:200px; border-radius:8px; margin-bottom:10px;">
                                <!-- <h6 class="mt-2">Student 4</h6> -->
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- service-details2-area-end -->

        <!-- about-area -->
        <section class="about-area about-p pt-120 pb-120 p-relative fix" style="background: #eff7ff;">
            <div class="animations-02"><img src="<?php echo base_url() ?>assets/img/bg/an-img-02.png" alt="contact-bg-an-01"></div>
            <div class="container">
                <div class="row justify-content-center align-items-center">
                    <!-- <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="s-about-img p-relative  wow fadeInLeft animated" data-animation="fadeInLeft" data-delay=".4s">
                            <img src="<?php echo base_url() ?>assets/img/features/about_img_02.png" alt="img">
                            <div class="about-text second-about">
                                <span>25 <sub>+</sub></span>
                                <p>Years of Experience</p>
                            </div>
                        </div>

                    </div> -->

                    <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="s-about-img p-relative wow fadeInLeft animated" data-animation="fadeInLeft" data-delay=".4s">
                            <img src="<?php echo base_url() ?>assets/img/about/provost.jpg" alt="Provost Picture" style="max-width:100%; border-radius:8px;">
                            <div class="about-text second-about">
                                <span>Provost</span>
                                <p>Dr. Hussaini Aliyu</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="about-content s-about-content pl-15 wow fadeInRight animated" data-animation="fadeInRight" data-delay=".4s">
                            <div class="about-title second-title pb-25">
                                <h5><i class="fal fa-graduation-cap"></i> About CHST, JEGA</h5>
                                <h4>Provost Welcome Message</h4>
                            </div>
                            <p style='text-align:justify'>On behalf of the Governing Council, College Management, Staff and Students, it is my pleasure and privilege to welcome you to Kebbi State College of health sciences and Technology, Jega.</p>
                            <p style='text-align:justify'>Kebbi State College of health sciences and Technology, Jega as it is fondly referred to, attained autonomous and independent status in 2020 by virtue of Edict KBS. Law No. 005 of 2020 which granted it the exclusive mandate to provide full-time and part-time courses of instruction and training in Health sciences and Technology needs of Nigeria.</p>

                            <p style='text-align:justify'>The College took off with academic programmes in middle cadre health sciences in leaps and bounds. It presently has 9 Departments with over 14 Academic Programmes which cut across College Certificates, Professional Diplomas and Higher National Diploma (HND). The College has a population of 5,000 students and 200 staff.</p>

                            <p style='text-align:justify'>The College is well acknowledged both within and outside the State as a unique Centre of Teaching and Learning. It has forged ahead and repositioned itself as an institution of class and excellence.
                                Our Registry as the nerve centre is up to date with all information required about the college. Feel free to navigate therein and keep abreast with all data concerning the college. This includes requirement for admission, procedure for applying for transcripts and examination statement of results, collection of certificates etc.</p>

                            <p style='text-align:justify'>The Bursary unit is saddled with the responsibility for all financial transactions of the college.
                                The college lays claim to a modern library equipped with current titles and an e-library to service all programmes in the college. It has internet facilities to assist users to access the internet for their academic searches. It also has well qualified and trained personnel to provide services to users.</p>

                            <p style='text-align:justify'>The College’s human resources are its areas of strength as it provides a well qualified and experienced lecturers who are committed to maintaining its high standard and will not cease until all its lofty goals are achieved. I therefore heartily welcome you to the college website and portal.</p>

                            <!-- <div class="slider-btn mt-20">
                                <a href="about.html" class="btn ss-btn smoth-scroll">Read More <i class="fal fa-long-arrow-right"></i></a>
                            </div> -->
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="steps-area p-relative" style="background-color: #032e3f;">
            <div class="animations-10"><img src="<?php echo base_url() ?>assets/img/bg/an-img-10.png" alt="an-img-01"></div>
            <div class="container">

                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-12">
                        <div class="section-title mb-35 wow fadeInDown animated" data-animation="fadeInDown" data-delay=".4s">
                            <h2>Our Best Features</h2>
                            <p style="color:#fff;max-width:600px;">
                                Kebbi State College of Health Sciences and Technology, Jega, is dedicated to producing skilled health professionals through quality education and practical training.
                            </p>
                        </div>
                        <ul class="pr-20">
                            <li>
                                <div class="step-box wow fadeInUp animated" data-animation="fadeInUp" data-delay=".4s">
                                    <div class="dnumber">
                                        <div class="date-box"><img src="img/icon/fea-icon01.png" alt="icon"></div>
                                    </div>
                                    <div class="text">
                                        <h3>Skilled Teachers</h3>
                                        <p>
                                            Our skilled teachers are dedicated professionals with years of experience in health sciences and technology.
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="step-box wow fadeInUp animated" data-animation="fadeInUp" data-delay=".4s">
                                    <div class="dnumber">
                                        <div class="date-box"><img src="<?php echo base_url() ?>assets/img/icon/fea-icon02.png" alt="icon"></div>
                                    </div>
                                    <div class="text">
                                        <h3>Affordable Courses</h3>
                                        <p>
                                            We offer a wide range of affordable courses designed to make quality health sciences education accessible to everyone. </p>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="step-box wow fadeInUp animated" data-animation="fadeInUp" data-delay=".4s">
                                    <div class="dnumber">
                                        <div class="date-box"><img src="<?php echo base_url() ?>assets/img/icon/fea-icon03.png" alt="icon"></div>
                                    </div>
                                    <div class="text">
                                        <h3>Efficient & Flexible</h3>
                                        <p>
                                            Our professionalism is reflected in every aspect of our institution. We maintain high standards in teaching, administration, and student support, ensuring that all staff and faculty adhere to ethical practices and continuous professional development. </p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="step-img wow fadeInLeft animated" data-animation="fadeInLeft" data-delay=".4s">
                            <img src="<?php echo base_url() ?>assets/img/about/student3.jpg" alt="class image">
                        </div>

                    </div>



                </div>

            </div>
        </section>


    </main>
    <!-- main-area-end -->

    <!-- footer -->
    <?php echo view('includes/footer.php'); ?>
    <!-- footer-end -->

    <!-- JS here -->
    <script src="<?php echo base_url() ?>assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/popper.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/slick.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/ajax-form.js"></script>
    <script src="<?php echo base_url() ?>assets/js/paroller.js"></script>
    <script src="<?php echo base_url() ?>assets/js/wow.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/js_isotope.pkgd.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/imagesloaded.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/parallax.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/jquery.waypoints.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/jquery.counterup.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/jquery.scrollUp.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/jquery.meanmenu.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/parallax-scroll.js"></script>
    <script src="<?php echo base_url() ?>assets/js/jquery.magnific-popup.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/element-in-view.js"></script>
    <script src="<?php echo base_url() ?>assets/js/main.js"></script>
</body>



</html>
