<?
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
$Date=date('Y-m-d h:m:s',time());
if(isset($_POST['submit']))
{    


$messages= '<table width="683" border="0" align="left" style="font-family:Verdana,Arial,Helvetica,sans-serif;font-size:12px">
<tbody>
<tr>
<td width="677"><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
<tbody>
<tr>
<td height="40">&nbsp;</td>
<td colspan="2" align="left" style="font-size:22px; font-weight:bold; color:#009541;"><strong>Unilogic</strong></td>
</tr>
<tr>
<td height="40">&nbsp;</td>
<td colspan="2" align="left" style="color:#f57900;font-size:16px;font-weight:bold"><strong> Enquiry from Unilogic Website</strong></td>
</tr>

<tr>
<td height="30">&nbsp;</td>
<td colspan="2" align="left" style="color:#000;font-size:14px;font-weight:bold"><strong>Dear Team,</strong></td>
</tr>
<tr>
<td height="30">&nbsp;</td>
<td colspan="2" align="left" style="color:#000;font-size:14px;font-weight:bold"><strong>We have an enquiry</strong></td>
</tr>

<tr>
<td width="5%" height="25">&nbsp;</td>
<td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Name </strong></td>
<td width="70%">'.$name.'</td>
</tr>
<tr>
<td width="5%" height="25">&nbsp;</td>
<td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Work Email</strong></td>
<td width="70%">'.$email.'</td>
</tr>
<tr>
<td width="5%" height="25">&nbsp;</td>
<td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Company Name</strong></td>
<td width="70%">'.$service.'</td>
</tr>
<tr>
<td width="5%" height="25">&nbsp;</td>
<td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Phone Number</strong></td>
<td width="70%">'.$phone.'</td>
</tr>

<tr>
<td width="5%" height="25">&nbsp;</td>
<td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Message</strong></td>
<td width="70%">'.$message.'</td>
</tr>


</tbody>
</table></td>
</tr>
<tr>
<td><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
<tbody>
<tr>
<td height="40">&nbsp;</td>
<td>Regards, </td>
<td>&nbsp;</td>
</tr>
<tr>
<td height="40">&nbsp;&nbsp;</td>
<td><a href="https://unilogic.in/" target="_blank" style="color: #f57900;"><strong> Unilogic </strong></a></td>
<td>&nbsp;</td>
</tr>
</tbody>
</table></td>
</tr>
</tbody>
</table>';
$subject="Website Enquiry Details From ".$name;
$to="unilogic.website@gmail.com";

// Additional headers
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'Sender: <noreply@unilogic.in>' . "\r\n";
$headers .= 'From: '.$name.' <noreply@unilogic.in>' . "\r\n";
$headers .= 'Reply-To: '.$name.' <'.$email.'>' . "\r\n";

$res1=mail($to , $subject, $messages, $headers, '-fnoreply@unilogic.in');
if($res1)
{
$msg="Thank you for contacting Unilogic, we will get back to you shortly.";
header('location:contact-us.php?msg='.$msg);


}
else
{
$errors = "Error Occured.Try Once Again";
// echo $messages;
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content=" width=device-width, initial-scale=1, maximum-scale=2" >
<title>Contact Us</title>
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
</head>
<body>
<div class="page ttm-bgcolor-grey">
<?php include "header.php" ?>

<div class="ttm-page-title-row"  id="counter" style="background-image: url(unilogic-mist/images-mist/webimages/about/sub-banner.jpg);background-attachment: fixed;">
<div class="ttm-page-title-row-inner">
<div class="container">
<div class="row align-items-center jus-center">
<div class="typewriter">Contact Us</div>

</div>
</div>
</div>                    
</div>

<section class="pt-60 pb-50 res-991-pt-45 res-991-pb-0 clearfix contact-page-section cnt-sec">
<div class="container">
<div class="row just-center">
<!-- <div class="block-title">
<p class="small-title">Get in touch with us</p>
<h2 class="title-block">Ask for your query</h2>
</div>  -->
<div class="info-column col-lg-4 col-md-12 col-sm-12">
<div class="inner-column wow fadeInLeft animated" data-wow-delay="0ms" style="visibility: visible; animation-delay: 0ms; animation-name: fadeInLeft;">
<!-- Title Box -->
<div class="title-box">
<h3 class="text-center">Contact Details</h3>
<!-- <div class="title-text">Get in touch with us for any questions about our industries or Products.</div>
</div> -->
<ul class="contact-info-list">
<li><span class="icon flaticon flaticon-navigation"></span><strong>Coimbatore:</strong>
24/1, 6th Cross, Thaneerpandal Road,
Peelamedu, Coimbatore – 641004,<br>
Tamil Nadu, India.<br>
Phone: 
<a class="clr-fff" href="tel:+919659880524"> +91 96598 80524</a><br>
<a class="clr-fff" href="tel:+919994424123"> +91 99944 24123</a><br>
</li>

<li><span class="icon flaticon flaticon-navigation"></span><strong>Coimbatore (Export Unit):</strong>GF 35, SBU Ground Floor,<br>
Tidel Park, ELCOT-SEZ,<br>
Vilankurichi Road,<br>
Coimbatore - 641014,<br>
Tamil Nadu, India.<br>
Phone: 
<a class="clr-fff" href="tel:+919543318067"> +91 95433 18067</a><br>
</li>

<li><span class="icon flaticon flaticon-navigation"></span><strong>Virginia, USA:</strong>
10432, Balls Ford Rd, Ste 300,<br>
Manassas, VA - 20109<br>
Phone: 
<a class="clr-fff" href="tel:+1 3015149468"> +1 301-514-9468</a><br>
</li>

<!-- 
<li><span class="icon flaticon flaticon-call-1"></span> 
<a class="clr-fff" href="tel:+91 96598 80524"> +91 96598 80524</a><br>
<a class="clr-fff" href="tel:+91 99944 24123"> +91 99944 24123</a><br>

<a class="clr-fff" href="tel:+91 95433 18067"> +91 95433 18067</a><br>
<a class="clr-fff" href="tel:+1 301-514-9468">+1 301-514-9468</a><br>
</li> -->
<li><span class="icon flaticon flaticon-email"></span><strong>Email Us</strong>
<a class="clr-fff" href="mailto:info@unilogic.in">info@unilogic.in</a></li>

</ul>

<!-- Social Links -->
<ul class="social-icon-one text-center">
<li><a target="_blank" href="https://www.facebook.com/people/Unilogic-Technologies-Pvt-Ltd/100069892790936/" class="clr-fff"><i class="fa fa-facebook"></i></a></li>
<li><a target="_blank" href="https://www.youtube.com/@unilogictech" class="clr-fff"><i class="fa fa-youtube"></i></a></li>
<li><a target="_blank" href="https://twitter.com/UnilogicTech">
	<img src="<?=$pg_name?>unilogic-mist/images-mist/webimages/icon-1.png"></a></li>
<li><a target="_blank" href="https://www.linkedin.com/company/unilogic-technologies-pvt-ltd/" class="clr-fff"><i class="fa fa-linkedin"></i></a></li>
</ul>

</div>
</div>
</div>

<div class="col-lg-8 col-sm-12 centers">
<div class="ttm-bg ttm-col-bgcolor-yes ttm-right-span spacing-12">
<div class="ttm-col-wrapper-bg-layer ttm-bg-layer"></div>
<div class="layer-content">
<!-- section title -->
<div class="new">
<div class="title-header text-center">
<h2 class="title">How can we help you?</h2>
</div>

                     <? if($msg !=''){ ?>
                    <div class="text-center">
										<div class="alert alert-success mt-3" role="alert"><?=$msg; ?></div>
										</div>

										<? } ?>
										<? if($errors !=''){ ?><div class="text-center">
										<div class="alert alert-danger mt-3" role="alert"><?=$errors; ?></div>
										</div>
										<? } ?>

</div><!-- section title end -->
<div class="padding_top30 ">
<form class="contact-form c-mb-20 c-gutter-20" method="post" action="#">

<div class="row mt-5 role-row">
<div class="col-12 col-sm-6">
<div class="form-group has-placeholder">
<label for="name">Full Name <span class="required">*</span></label>
<input type="text" aria-required="true" size="30" value="" name="name" id="name" class="form-control" placeholder="Name*" required>
</div>
</div>
<div class="col-12 col-sm-6">

<div class="form-group has-placeholder" id="email_des" >
<label for="Number">Work Email<span class="required">*</span></label>
<input type="email" id="email" aria-required="true"  value="" name="email" id="number"  class="form-control" placeholder="Work Email*" required>
</div>


</div>

</div>

<div class="row">

<div class="col-12 col-sm-6">
<div class="form-group has-placeholder" id="email_des" >
<label for="Number">Company Name<span class="required">*</span></label>
<input type="text" aria-required="true" size="30" value="" name="service" id="service" class="form-control" placeholder="Company Name*" required>
</div>
</div>

<div class="col-12 col-sm-6">
<div class="form-group has-placeholder">
<label for="Number">Phone Number<span class="required">*</span></label>
<input type="text" aria-required="true"  value="" name="phone" id="phone" class="form-control" placeholder="Phone No">
</div>
</div>


</div>

<div class="row">
<div class="col-sm-12">
<div class="form-group has-placeholder">
<label for="message">Message</label>
<textarea aria-required="true" rows="5" cols="45" name="message" id="message" class="form-control" placeholder="Enter Your Message"	></textarea>
</div>
</div>
</div>

<div class="row">
<div class="col-lg-12 col-md-12 col-sm-6 message-btn text-center padd">
<input type="submit" class="ttm-btn ttm-btn-size-md ttm-btn-shape-squar ttm-btn-style-border ttm-icon-btn-right ttm-btn-color-darkgrey mt-15"  name="submit" />
</div>
</div>
</div >
</form></div>
<div id="google_map" class="google_map">
<div class="map_container">
<div id="map">
<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15664.793182805792!2d77.004278!3d11.023744!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba858292f36418f%3A0x36f781ed1dfd1af1!2sUnilogic%20Technologies%20Private%20Limited!5e0!3m2!1sen!2sin!4v1724047624100!5m2!1sen!2sin" height="400"></iframe>
</div>
</div>
</div> 
</div>

</div>

</div><!-- col-img-bg-img-two end-->


</div>
</div>
</section>



<?php include "model.php" ?> 
<?php include "footer.php" ?>


<a id="totop" href="#top">
<i class="fa fa-angle-up"></i>
</a>
</div>

<script type="text/javascript">
function testInput(event) {
var value = String.fromCharCode(event.which);
var pattern = new RegExp(/[a-zåäö ]/i);
return pattern.test(value);
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
var form = document.querySelector('.contact-form');

form.addEventListener('submit', function (event) {
var valid = true;

// Validate Full Name
var nameInput = form.querySelector('#name');
if (!nameInput.value.trim()) {
valid = false;
nameInput.placeholder = 'Please enter your full name';
}

// Validate Email
var emailInput = form.querySelector('#email');
if (!emailInput.value.trim() || !isValidEmail(emailInput.value.trim())) {
valid = false;
emailInput.placeholder = 'Please enter a valid email address';
}

// Validate Service
var serviceInput = form.querySelector('#input-form');
if (serviceInput.value === '') {
valid = false;
}

// Validate Message
var messageInput = form.querySelector('#message');
i f (!messageInput.value.trim()) {
valid = false;
messageInput.placeholder = 'Please enter your message';
}

if (!valid) {
event.preventDefault(); // Prevent form submission if validation fails
}
});

function isValidEmail(email) {

});// You can implement a more sophisticated email validation if needed
var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
return emailRegex.test(email);
}
</script>

<script src="unilogic-mist/file-mist/js/jquery.min.js"></script>
<script src="unilogic-mist/file-mist/js/jquery-migrate-1.4.1.min.js"></script>
<script src="unilogic-mist/file-mist/js/bootstrap.min.js"></script>     
<script src="unilogic-mist/file-mist/js/slick.min.js"></script>
<script src="unilogic-mist/file-mist/js/main.js"></script>
<script src="unilogic-mist/file-mist/js/revolution/js/slider.js"></script>
<script  src='unilogic-mist/file-mist/js/revolution/js/revolution.tools.min.js'></script>
<script  src='unilogic-mist/file-mist/js/revolution/js/rs6.min.js'></script>
</body>
</html>