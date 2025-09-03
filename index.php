<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';

extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
$company_date = '2011-07-01';
$current_date = date('Y-m-d');
$company_date = new DateTime($company_date);
$current_date_obj = new DateTime($current_date);
$diff = $current_date_obj->diff($company_date);
$dynamicYear = $diff->y;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content=" width=device-width, initial-scale=1, maximum-scale=2" >
<title>Unilogic</title>
<link rel="shortcut icon" href="unilogic-mist/images-mist/webimages/favicon.png" >
<link rel="stylesheet" type="text/css" href="unilogic-mist/file-mist/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="unilogic-mist/file-mist/css/animate.css">
<link rel="stylesheet" type="text/css" href="unilogic-mist/file-mist/css/flaticon.css">
<link rel="stylesheet" type="text/css" href="unilogic-mist/file-mist/css/font-awesome.css">
<link rel="stylesheet" type="text/css" href="unilogic-mist/file-mist/css/themify-icons.css">
<link rel="stylesheet" type="text/css" href="unilogic-mist/file-mist/css/slick.css">
<link rel="stylesheet" type="text/css" href="unilogic-mist/file-mist/css/shortcodes.css">
<link rel="stylesheet" type="text/css" href="unilogic-mist/file-mist/css/main.css">
<link rel="stylesheet" type="text/css" href="unilogic-mist/file-mist/css/megamenu.css">
<link rel="stylesheet" type="text/css" href="unilogic-mist/file-mist/css/responsive.css">
<link rel='stylesheet' id='rs-plugin-settings-css' href="unilogic-mist/file-mist/css/revolution/css/rs6.css"> 
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-GWKJ2C2MRH"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-GWKJ2C2MRH');
</script>
</head>
<body>
<div class="page ttm-bgcolor-grey">
<?php include "header.php" ?>

<div class="res-991-pt-70"></div>
<?php include "banner.php" ?>
<div class="site-main">
<section class="ttm-service-section home-1">
<div class="container">
<div class="row justify-content-center text-center">
<div class="col-lg-8 col-md-12">
<div class="theme-title section-title">
<!-- <h3>About us</h3> -->
<h2>Unilogic Offerings</h2>
</div>
</div>
</div>
<div class="row gx-lg-5 text-center">
<div class="col-lg-4 col-md-6 res-991-pb-20">
<div class="service-item style-1">
<div class="service-images">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/Services-icon.png" alt="">
</div>
<div class="service-desc">
<div class="service-title">
<h4>Services</h4>
</div>
<p>Unilogic Technologies offers services in the field of Test & Measurement and Machine Vision, with an expert LabVIEW software development team.</p>
<ul class="ttm-list ttm-list-style-icon ttm-list-icon-color-skincolor">
<li><i class="flaticon-work-done ttm-textcolor-skincolor"></i>
<span class="ttm-list-li-content">Automated Test Equipment</span>
</li>
<li><i class="flaticon-work-done ttm-textcolor-skincolor"></i>
<span class="ttm-list-li-content">High-Speed Machine Vision Systems</span>
</li>
<li><i class="flaticon-work-done ttm-textcolor-skincolor"></i>
<span class="ttm-list-li-content">Expert LabVIEW Consultancy</span>
</li>
</ul>
</div>
</div>
</div>
<div class="col-lg-4 col-md-6 mt-6 mt-md-0 res-991-pb-20">
<div class="service-item style-1">
<div class="service-images">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/Product-Icon.png" alt="image">
</div>
<div class="service-desc">
<div class="service-title">
<h4>Products</h4>
</div>
<p>Unilogic Technologies supplies proven Test Benches and Inspection Systems with customization options that are widely accepted by industry leaders.</p>
<ul class="ttm-list ttm-list-style-icon ttm-list-icon-color-skincolor">
<li><i class="flaticon-work-done ttm-textcolor-skincolor"></i>
<span class="ttm-list-li-content">EV Dashboard BON and EOL Tester</span>
</li>
<li><i class="flaticon-work-done ttm-textcolor-skincolor"></i>
<span class="ttm-list-li-content">Automated Pump Test System</span>
</li>
<li><i class="flaticon-work-done ttm-textcolor-skincolor"></i>
<span class="ttm-list-li-content">O-Ring Inspection System</span>
</li>
<!-- <li><a href="fastener-inspection-system.php"><i class="flaticon-work-done ttm-textcolor-skincolor"></i>
<span class="ttm-list-li-content">Fastener Inspection System</span></a>
</li>
<li><a href="stamping-inspection-system.php"><i class="flaticon-work-done ttm-textcolor-skincolor"></i>
<span class="ttm-list-li-content">Stamping Inspection System</span></a>
</li>
<li><a href="lamp-inspection-system.php"><i class="flaticon-work-done ttm-textcolor-skincolor"></i>
<span class="ttm-list-li-content">Lamp Inspection System</span></a>
</li> -->
</ul>
</div>
</div>
</div>
<div class="col-lg-4 col-md-6 mt-6 mt-lg-0">
<div class="service-item style-1">
<div class="service-images">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/Consult-Icon.png" alt="">
</div>
<div class="service-desc">
<div class="service-title">
<h4>Consultancy</h4>
</div>
<p>Unilogic provides expert LabVIEW consultancy through a team of Certified LabVIEW Architects and Developers to accelerate your software development.</p>
<ul class="ttm-list ttm-list-style-icon ttm-list-icon-color-skincolor">
<li><i class="flaticon-work-done ttm-textcolor-skincolor"></i>
<span class="ttm-list-li-content">Onsite / Remote Expert Guidance</span>
</li>
<li><i class="flaticon-work-done ttm-textcolor-skincolor"></i>
<span class="ttm-list-li-content">Optimise System Performance</span>
</li>
<li><i class="flaticon-work-done ttm-textcolor-skincolor"></i>
<span class="ttm-list-li-content">Remote Team Augmentation</span>
</li>
</ul>
</div>
</div>
</div>
</div>
</div>
</section>

<section class="bg-img">
<div class="container-fluid counter-facts py-4">
<div class="container">
<div class="row g-4" id="counter">
<div class="col-lg-6 col-sm-6 col-md-6 col-xl-3 wow fadeInUp width-50" data-wow-delay="0.3s">
<div class="counter">
<div class="counter-icon">
<img src="unilogic-mist/images-mist/webimages/home/icons-2.png">
</div>
<div class="counter-content">
<h3>Projects</h3>
<div class="d-flex align-items-center justify-content-center">
<span class="counter-value" data-count="200">0</span>
<h4 class="text-secondary mb-0" style="font-weight: 600; font-size: 25px;">+</h4>
</div>
</div>
</div>
</div>
<div class="col-lg-6 col-sm-6 col-md-6 col-xl-3 wow fadeInUp width-50" data-wow-delay="0.5s">
<div class="counter">
<div class="counter-icon">
<img src="unilogic-mist/images-mist/webimages/home/icons-3.png">
</div>
<div class="counter-content">
<h3>MAN-YEAR</h3>
<div class="d-flex align-items-center justify-content-center">
<span class="counter-value" data-count="250">0</span>
<h4 class="text-secondary mb-0" style="font-weight: 600; font-size: 25px;">+</h4>
</div>
</div>
</div>
</div>
<div class="col-lg-6 col-sm-6 col-md-6 col-xl-3 wow fadeInUp width-50 mt-tp-20" data-wow-delay="0.7s">
<div class="counter">
<div class="counter-icon">
<img src="unilogic-mist/images-mist/webimages/home/icons-4.png">
</div>
<div class="counter-content">
<h3>Clients</h3>
<div class="d-flex align-items-center justify-content-center">
<span class="counter-value" data-count="156">0</span>
<h4 class="text-secondary mb-0" style="font-weight: 600; font-size: 25px;">+</h4>
</div>
</div>
</div>
</div>
<div class="col-lg-6 col-sm-6 col-md-6 col-xl-3 wow fadeInUp width-50" data-wow-delay="0.1s">
<div class="counter">
<div class="counter-icon">
<img src="unilogic-mist/images-mist/webimages/home/icons-1.png">
</div>
<div class="counter-content">
<h3>Years of Experience</h3>
<div class="d-flex align-items-center justify-content-center">
<span class="counter-value" data-count="<?php echo $dynamicYear?>">0</span>
<h4 class="text-secondary mb-0" style="font-weight: 600; font-size: 25px;">+</h4>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>

<section class="ttm-service-section home-4">
<div class="container">
<div class="row justify-content-center text-center">
<div class="col-lg-8 col-md-12">
<div class="theme-title section-title">
<!-- <h3>Services</h3> -->
<h2>What Makes Us Unique?</h2>
</div>
</div>
</div>
<div class="row">
<div class="col-lg-4 col-md-6 col-sm-12 single-column">
<div class="single-item wow flipInY" data-wow-delay="00ms" data-wow-duration="1500ms">

<div class="inner-box">
<div class="img-outerbox">
<div class="img-box">
<img src="unilogic-mist/images-mist/webimages/home/expert-3-blk.png">
</div>
</div>
<h3>Technical Excellence</h3>
<div class="text">We ensure that all projects are optimised to achieve maximum performance, efficiency, and ROI. Each project is architected and developed by CLAs and CLDs.</div>
</div>
</div>
</div>
<div class="col-lg-4 col-md-6 col-sm-12 single-column">
<div class="single-item wow flipInY" data-wow-delay="300ms" data-wow-duration="1500ms">
<div class="inner-box">
<div class="img-outerbox">
<div class="img-box">
<img src="unilogic-mist/images-mist/webimages/home/expert-1-blk.png">
</div>
</div>
<h3>High Quality</h3>
<div class="text">Robust quality processes are essential for successful delivery and long-term maintenance. Therefore, all our projects adhere to high coding standards.</div>
</div>
</div>
</div>
<div class="col-lg-4 col-md-6 col-sm-12 single-column">
<div class="single-item wow flipInY" data-wow-delay="00ms" data-wow-duration="1500ms">

<div class="inner-box">
<div class="img-outerbox">
<div class="img-box">
<img src="unilogic-mist/images-mist/webimages/about/icon-4-blk.png">
</div>
</div>
<h3>Timely Support</h3>
<div class="text">Many of our test systems are deployed in production lines that run 24/7. We provide comprehensive maintenance plans and immediate online support.</div>
</div>
</div>
</div>
</div>
</div>
</section>

<section class="ttm-row bottom_zero_padding-section mt_10 res-991-mt-0 bg-layer-equal-height clearfix mobile-view">
<div class="container">

<div class="row">
<div class="col-lg-10 col-md-8">

<div class="section-title style2">
<div class="title-header">
<!-- <h3>What's new</h3> -->
<h2 class="title">How It Helps You?</h2>
</div>
<div class="title-desc">
<p class="clr-000">Our services and products automate your tests, ensure accurate measurements, enhance efficiency and help deliver reliable products to end customers.
</p>
</div>
</div>
</div>
<div class="col-lg-2 col-md-4">
<a class="ttm-btn mb-pad ttm-btn-size-md ttm-btn-shape-square ttm-btn-style-border ttm-btn-color-darkgrey mt-10 mb-10 float-md-right res-991-mb-30 res-991-mt-0" href="contact-us.php">Contact us</a>
</div>
</div>
</div>
<div class="container-fluid">

<div class="row">
<div class="tm_coverimgbox_wrapper">
<div class="tm_coverbox_contents">
<div class="featured-content">
<div class="featured-title">
<h3>Services</h3>
</div>
<div class="featured-desc">
<p>Advanced solutions in Test & Measurement, Machine Vision and LabVIEW Software.
</p>
</div>
<div class="ttm-footer">
<a class="ttm-btn ttm-btn-size-md ttm-btn-shape-square ttm-btn-style-border ttm-btn-color-darkgrey" href="test-measurement.php" tabindex="0">Read More</a>
</div>
</div>
<div class="coverbox-img-reposive">
<img width="1920" height="720" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/img-1.jpg" alt="images">
</div>
</div>
<div class="tm_coverbox_img active">
<div class="tm_box_overlay"></div>
<div class="tm-stepbox-imagebox">
<div class="tm-ptable-icon-type-image">
<img width="1920" height="720" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/img-1.jpg" alt="images">
</div>
</div>
</div>
<div class="tm_coverbox_contents">
<div class="featured-content">
<div class="featured-title">
<h3>Test & Measurement</h3>
</div>
<div class="featured-desc">
<p>Reliable and accurate data acquisition systems for comprehensive testing needs.</p>
</div>
<div class="ttm-footer">
<a class="ttm-btn ttm-btn-size-md ttm-btn-shape-square ttm-btn-style-border ttm-btn-color-darkgrey" href="test-measurement.php" tabindex="0">Read More</a>
</div>
</div>
<div class="coverbox-img-reposive">
<img width="1920" height="600" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/img-3.jpg" alt="images">
</div>
</div>
<div class="tm_coverbox_img">
<div class="tm_box_overlay"></div>
<div class="tm-stepbox-imagebox">
<div class="tm-ptable-icon-type-image">
<img width="1920" height="600" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/img-3.jpg" alt="images">
</div>
</div>
</div>
<div class="tm_coverbox_contents">
<div class="featured-content">
<div class="featured-title">
<h3>Machine Vision</h3>
</div>
<div class="featured-desc">
<p>High-speed inspection systems for demanding production and quality control.</p>
</div>
<div class="ttm-footer">
<a class="ttm-btn ttm-btn-size-md ttm-btn-shape-square ttm-btn-style-border ttm-btn-color-darkgrey" href="machine-vision.php" tabindex="0">Read More</a>
</div>
</div>
<div class="coverbox-img-reposive">
<img width="1920" height="720" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/img-2.jpg" alt="images">
</div>
</div>
<div class="tm_coverbox_img">
<div class="tm_box_overlay"></div>
<div class="tm-stepbox-imagebox">
<div class="tm-ptable-icon-type-image">
<img width="1920" height="720" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/img-2.jpg" alt="images">
</div>
</div>
</div>
<div class="tm_coverbox_contents">
<div class="featured-content">
<div class="featured-title">
<h3>LabVIEW Consultancy</h3>
</div>
<div class="featured-desc">
<p>Certified Architects and Developers to accelerate your software development.</p>
</div>
<div class="ttm-footer">
<a class="ttm-btn ttm-btn-size-md ttm-btn-shape-square ttm-btn-style-border ttm-btn-color-darkgrey" href="labviewconsultancy.php" tabindex="0">Read More</a>
</div>
</div>
<div class="coverbox-img-reposive">
<img width="1920" height="720" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/img-4.jpg" alt="images">
</div>
</div>
<div class="tm_coverbox_img">
<div class="tm_box_overlay"></div>
<div class="tm-stepbox-imagebox">
<div class="tm-ptable-icon-type-image">
<img width="1920" height="720" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/img-4.jpg" alt="images">
</div>
</div>
</div> 
</div>
</div>
</div>
</section>

<!-- Mobile view -->
<section class="ttm-row bottom_zero_padding-section res-991-pt-30 bg-layer-equal-height clearfix mobile-views">
<div class="container">
<div class="row">
<div class="col-lg-10 col-md-8 col-sm-6">
<div class="section-title style2 text-center">
<div class="title-header">
<h2 class="title text-center">How It Helps You</h2>
</div>
<div class="title-desc item">
<p class="clr-000">These services and products improve your efficiency, ensure precise quality control, and provide reliable data for better decision-making.
</p>
</div>
</div>
</div>
<div class="col-lg-2 col-md-4 col-sm-6 text-center">
<a class="ttm-btn ttm-btn-size-md ttm-btn-shape-square ttm-btn-style-border ttm-btn-color-darkgrey mt-10 mb-10 float-md-right res-991-mb-30 res-991-mt-0" href="contact-us.php">Contact us</a>
</div>
</div>
</div>
<div class="container">
<div class="row">
<div class="col-lg-6 col-sm-6">
<div class="featured-content mb-30">
<a href="test-measurement.php">
<img width="1920" height="720" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/img-5.jpg" alt="images">
</a>
</div>
</div>
<div class="col-lg-6 col-sm-6">
<div class="featured-content mb-30">
<a href="test-measurement.php">
<img width="1920" height="720" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/img-6.jpg" alt="images">
</a>
</div>
</div>
<div class="col-lg-6 col-sm-6">
<div class="featured-content mb-30">
<a href="machine-vision.php">
<img width="1920" height="720" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/img-7.jpg" alt="images">
</a>
</div>
</div>
<div class="col-lg-6 col-sm-6">
<div class="featured-content">
<a href="labviewconsultancy.php">
<img width="1920" height="720" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/img-8.jpg" alt="images">
</a>
</div>
</div>
</div>
</div>
</div>
</section>

<!-- Mobile view end-->



<section class="ttm-row bottom_zero_padding-section clearfix clients-section clients">
<div class="container">
<div class="row">
<div class="col-lg-8 col-md-10 col-sm-12 m-auto">
<div class="section-title title-style-center_text">
<div class="title-header">
<h2 class="title">Our Clients</h2>
</div>
</div>
</div>
</div>
<div class="row text-center mb-600-h">
<?
$select_clients = mysqli_query($conn,"select * from clients where status='1' order by sorting_order asc");
?>

<div class="col-md-12">
<!-- slick_slider -->
<div class="row slick_slider" data-slick='{
"slidesToShow": 1,      
"slidesToScroll": 1,   
"arrows": true,
"autoplay": true,      
"infinite": true,  
"responsive": [
{"breakpoint":1200, "settings": {"slidesToShow": 1}}, 
{"breakpoint":1024, "settings": {"slidesToShow": 1}}, 
{"breakpoint": 777, "settings": {"slidesToShow": 1}}, 
{"breakpoint": 575, "settings": {"slidesToShow": 1}}
]}'>

<?php
if (mysqli_num_rows($select_clients) > 0) {
$count = 0; 


while ($rows_clients = mysqli_fetch_array($select_clients)) {
$id = $rows_clients['id']; 
$image1 = $rows_clients['image1'];


if ($count % 4 == 0) {
if ($count != 0) { 
echo '</div>'; 
}

echo '<div class="image-set d-flex">'; 
}

echo '
<div class="col-lg-3 col-md-3 col-sm-3 mb-screen">
<div class="client-box">
<div class="client-thumbnail">
<img class="img-fluid" src="' . get_absolute_directory_path() . 'adminln/uploads/' . $image1 . '" alt="image">
</div>
</div>
</div>';

$count++;
}

if ($count % 4 != 0) {
echo '</div>'; 
}
}
?>
</div>


</div>



</div>

<div class="row text-center pc-600-h">
<?
$select_clients = mysqli_query($conn,"select * from clients where status='1' order by id asc");
?>

<div class="col-md-12">
<!-- slick_slider -->
<div class="row slick_slider" data-slick='{
"slidesToShow": 1,      
"slidesToScroll": 1,   
"arrows": true,
"autoplay": true,      
"infinite": true,  
"responsive": [
{"breakpoint":1200, "settings": {"slidesToShow": 1}}, 
{"breakpoint":1024, "settings": {"slidesToShow": 1}}, 
{"breakpoint": 777, "settings": {"slidesToShow": 1}}, 
{"breakpoint": 575, "settings": {"slidesToShow": 1}}
]}'>

<?php
if (mysqli_num_rows($select_clients) > 0) {
$count = 0; 
while ($rows_clients = mysqli_fetch_array($select_clients)) {
$id = $rows_clients['id']; 
$image1 = $rows_clients['image1'];


if ($count % 2 == 0) {
if ($count != 0) { 
echo '</div>'; 
}

echo '<div class="image-set d-flex">'; 
}

echo '
<div class="col-lg-3 mb-screen">
<div class="client-box">
<div class="client-thumbnail">
<img class="img-fluid" src="' . get_absolute_directory_path() . 'adminln/uploads/' . $image1 . '" alt="image">
</div>
</div>
</div>';

$count++;
}

if ($count % 2 != 0) {
echo '</div>'; 
}
}
?>
</div>


</div>



</div>



</div>
</section>





<!-- <section class="ttm-row bottom_zero_padding-section clearfix testimonial-section">
<div class="container">
<div class="row">
<div class="col-lg-8 col-md-10 col-sm-12 m-auto">
<div class="section-title title-style-center_text">
<div class="title-header">
<h3>What People Say</h3> 
<h2 class="title">Words of Our Clients</h2>
</div>
</div>
</div>
</div>
<div class="row slick_slider" data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "arrows":true, "autoplay":true, "infinite":true, "responsive": [{"breakpoint":992,"settings":{"slidesToShow": 2}}, {"breakpoint":540,"settings":{"slidesToShow": 1}}]}'>
<div class="col-lg-6">
<div class="testimonials style1 reviews"> 
<div class="testimonials-inner-item">
<div class="testimonial-content">

<blockquote>Unilogic Technologies has transformed our quality control process. Their systems are incredibly precise and reliable.</blockquote>
<div class="testimonial-avatar">
<div class="testimonial-img">
<img width="150" height="150" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/testimonials-male.png" alt="testimonial-img">
</div>
<div class="testimonial-caption">
<h3>Suthagar</h3>
<label>Mist Solutions</label>
</div>
</div>
</div>
</div> 
</div>
</div>
<div class="col-lg-6">
<div class="testimonials style1 reviews"> 
<div class="testimonials-inner-item">
<div class="testimonial-content">

<blockquote>“The efficiency improvements we've seen since using Unilogic’s solutions are remarkable. Our team is more productive than ever. ”</blockquote>
<div class="testimonial-avatar">
<div class="testimonial-img">
<img width="150" height="150" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/testimonials-female.png" alt="testimonial-img">
</div>
<div class="testimonial-caption">
<h3>Devi</h3>
<label>Mist Solutions</label>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="col-lg-6">
<div class="testimonials style1 reviews"> 
<div class="testimonials-inner-item">
<div class="testimonial-content">

<blockquote>“ We rely on Unilogic for accurate data, and they never disappoint. Their systems provide the insights we need to make informed decisions”</blockquote>
<div class="testimonial-avatar">
<div class="testimonial-img">
<img width="150" height="150" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/testimonials-male.png" alt="testimonial-img">
</div>
<div class="testimonial-caption">
<h3>Peter</h3>
<label>Mist Solutions</label>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="col-lg-6">
<div class="testimonials style1 reviews"> 
<div class="testimonials-inner-item">
<div class="testimonial-content">

<blockquote>“ Their machine vision systems are top-notch. We’ve significantly reduced errors and improved product quality thanks to their technology.”</blockquote>
<div class="testimonial-avatar">
<div class="testimonial-img">
<img width="150" height="150" class="img-fluid" src="unilogic-mist/images-mist/webimages/home/testimonials-female.png" alt="testimonial-img">
</div>
<div class="testimonial-caption">
<h3>Sofia</h3>
<label>Mist Solutions</label>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section> -->

<!--blog-section-->


<div class="ttm-rows  col-lg-12 text-center padding  wow fadeInUp animated blog-pad-tp" data-wow-delay="300ms" data-wow-duration="1500ms">
<div class="container">
<div class="section-title title-style-center_text">
<div class="title-header">
<!-- <h3>Quality Construction by Sky Infra</h3> -->
<h2>Case Studies</h2>
</div>
</div>
</div><!-- row end-->
</div>


<? 
$select_blog = mysqli_query($conn,"select * from casestudies where status=1 AND  show_on_home = 1 order by sorting_order asc limit 3");
if(mysqli_num_rows($select_blog) >> 0){
?>
<section class="clearfix  wow fadeInUp animated" data-wow-delay="300ms" data-wow-duration="1500ms">
<div class="container">
<div class="row">

<? while($rows_blog = mysqli_fetch_array($select_blog)){
$blog_id=$rows_blog['id'];
$small_title=$rows_blog['small_title'];
// $title=$rows_blog['title'];
$url=$rows_blog['url'];
$published_by=$rows_blog['published_by'];
$short_description=$rows_blog['short_description'];
$image1=$rows_blog['image1'];
$created_datetime=$rows_blog['created_datetime'];
$ProductSlog = str_replace(' ','-',$url);
?>                      
<div class="ttm-box-col-wrapper col-lg-4 col-md-6">
<!--featured-imagebox-blog-->
<div class="featured-imagebox featured-imagebox-post style1 home">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_url('casestudies', $ProductSlog,'')?>">
<img width="650" height="510" class="img-fluid" src="adminln/uploads/<?=$image1; ?>" alt="image"> 
</a>
</div>
<div class="featured-content">
<div class="ttm-box-post-date">

</div>
<div class="featured-title">
<h3><a href="<?=get_absolute_url('casestudies', $ProductSlog, '')?>" tabindex="0" class="blogwordswrp"> <?=$small_title; ?></a>
</h3>
</div>
<div class="entry-content">
<p class="blogwordswrp1"><?=$short_description; ?></p>
</div>

</div>
</div>
</div>

<? } ?>

</div>
</div>
<div class="ttm-postbox-desc-footer text-center padd">
<a class="ttm-btn ttm-btn-size-md ttm-btn-shape-squar ttm-btn-style-border ttm-icon-btn-right ttm-btn-color-darkgrey" href="casestudies.php" tabindex="0">Read More</a>
</div>
</section><? }else { echo "<h1 class='norecord-title'></h1>"; } ?>
<!--blog-section end-->

</div>



<section class="clearfix industries-we-serve res-991-pt-20">
<div class="container">
<div class="row">
<div class="col-lg-8 col-md-10 col-sm-12 m-auto">
<div class="section-title title-style-center_text">
<div class="title-header">
<h2 class="title">Industries we serve</h2>
</div>
</div>
</div>
</div>
<div class="row text-center">
<div class="col-md-12">
<div class="row slick_slider" data-slick='{"slidesToShow": 4, "slidesToScroll": 4, "arrows":true, "autoplay":true, "infinite":true, "responsive": [{"breakpoint":1200,"settings":{"slidesToShow": 4,"slidesToScroll": 4}}, {"breakpoint":1024,"settings":{"slidesToShow": 4, "slidesToScroll": 4}}, {"breakpoint":777,"settings":{"slidesToShow": 3, "slidesToScroll": 3}}, {"breakpoint":575,"settings":{"slidesToShow": 2, "slidesToScroll": 2}}]}'>
<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<a href="ev-automobile.php">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/Ev.png" alt="img">
</a>
</div>
<a href="ev-automobile.php">
<h3>EV</h3>
</a>
</div>
</div>

<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/semiconductors.png" alt="image">
</div>
<h3>Semiconductor</h3>
</div>
</div>

<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/electronics.png" alt="image">
</div>
<h3>Electronics</h3>
</div>
</div>


<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/Aerospace.png" alt="image">
</div>
<h3>Aerospace
</h3>
</div>
</div>

<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/locomative.png" alt="image">
</div>
<h3>Locomotive
</h3>
</div>
</div>

<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<a href="ev-automobile.php#automobile">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/automative.png" alt="image">
</a>
</div>
<a href="ev-automobile.php#automobile">
<h3>Automobile</h3>
</a>
</div>
</div>

<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<a href="pump.php">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/compressor.png" alt="image">
</a>
</div>
<a href="pump.php">
<h3>Pump, Compressor and Motor Manufacturing</h3>
</a>
</div>
</div>

<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<a href="image-acquisition.php#connector">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/fasters.png" alt="image">
</a>
</div>
<a href="image-acquisition.php#connector">
<h3>Fasteners, Connectors, <br>O-Rings, Seals </h3>
</a>
</div>
</div>

<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/software.png" alt="image">
</div>
<h3>Software Development</h3>
</div>
</div>

<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/testing.png" alt="image">
</div>
<h3>Testing
</h3>
</div>
</div>

<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<a href="next-gen-industrial.php">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/industrial.png" alt="image">
</a>
</div>
<a href="next-gen-industrial.php">
<h3>Next-Gen Industrial Platforms</h3>
</a>
</div>
</div>

<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<a href="image-acquisition.php">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/image-acquisition.png" alt="image">
</a>
</div>
<a href="image-acquisition.php">
<h3>Image Acquisition</h3>
</a>
</div>
</div>

<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/Data-Acquistic.png" alt="image">
</div>
<h3>Data Acquisition and Analysis</h3>
</div>
</div>


<div class="col-lg-12 jus-center">
<div class="client-box">
<div class="client-thumbnail">
<img class="img-fluid" src="unilogic-mist/images-mist/webimages/home/Visual-Inspection.png" alt="image">
</div>
<h3>Visual Inspection or Image Processing</h3>

</div>
</div>



</div>    
</div>
</div>
</div>
</section>
<?php include "model.php" ?>
<?php include "footer.php" ?>
<a id="totop" href="#top">
<i class="fa fa-angle-up"></i>
</a>

</div>
<script src="unilogic-mist/file-mist/js/jquery.min.js"></script>
<script src="unilogic-mist/file-mist/js/jquery-migrate-1.4.1.min.js"></script>
<script src="unilogic-mist/file-mist/js/bootstrap.min.js"></script>  
<script src="unilogic-mist/file-mist/js/numinate.min.js"></script>
<script src="unilogic-mist/file-mist/js/imagesloaded.min.js"></script>
<script src="unilogic-mist/file-mist/js/jquery-isotope.js"></script>   
<script src="unilogic-mist/file-mist/js/slick.min.js"></script>
<script src="unilogic-mist/file-mist/js/main.js"></script>
<script src="unilogic-mist/file-mist/js/revolution/js/slider.js"></script>
<script  src='unilogic-mist/file-mist/js/revolution/js/revolution.tools.min.js'></script>
<script  src='unilogic-mist/file-mist/js/revolution/js/rs6.min.js'></script>
</body>
</html>
