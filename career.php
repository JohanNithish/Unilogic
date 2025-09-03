<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
$Date=date('Y-m-d h:m:s',time());
// include 'global-functions.php';
// include "global-values.php";
if(isset($_POST['Submit']))
{
// $insert_register=mysqli_query($conn,"insert into career_registration set name = '$name', email = '$email', phone_number = '$phone_number', role = '$role', uploads = '$file1',status = '$status', created_datetime = '$Date' $img_subqry");

$filename4 = $_FILES['file1']['name'];
$filesize4 = $_FILES['file1']['size'];

$ext2 = strtolower(substr(strrchr($filename4, "."), 1));
$image_size4 = ($filesize4 / 1024);

if($filename4 != '')
{
if($ext2 == 'pdf')
{

$path4 = time().'_'.str_replace(" ","_",$filename4);
$image_path4 = "adminln/uploads/resume/".$path4;
$up_path4 = "resume/".$path4;
copy($_FILES['file1']['tmp_name'],$image_path4);
chmod($image_path4,0777);
$img_subqry .= ", uploads = '$up_path4'";


$insert_register=mysqli_query($conn,"insert into career_registration set name = '$name', email = '$email', phone_number = '$phone_number', role = '$role', status = '$status', created_datetime = '$Date' $img_subqry");


$fname=$_POST['name'];
$email=$_POST['email'];
$place=$_POST['place'];
$phone_number=$_POST['phone_number'];

$to=$email;
// Reply to client
$messages= "<table width='500'  border='0' align='left' cellpadding='0' cellspacing='0'>".

"<tr>".
"<td>".
"Respected <strong>$fname</strong>,<br> ".
"Thanks for applying with us.".
"Our management will review your resume and if it matches with your requirements we will let you know.<br><br>".
"Warm regards, <br>".
"www.unilogic.in <br>".

"</td>".
"</tr>".
"</table>";
$subjectto="UniLogic - Job Application Acknowledgement";

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'Sender: <noreply@unilogic.in>' . "\r\n";
$headers .= 'From: UniLogic <noreply@unilogic.in>' . "\r\n";
$headers .= 'Reply-To: UniLogic <info@unilogic.in>' . "\r\n";
$res1=mail($to, $subjectto, $messages, $headers, '-fnoreply@unilogic.in');

//appication of job
$toemail="charu.praba@gmail.com";
$subject="Career Enquiry from Website";
$from = stripslashes($fname)." <noreply@unilogic.in>";
$mime_boundary="==Multipart_Boundary_x".md5(mt_rand())."x";


$headers1 = "From: $from\r\n" .
"MIME-Version: 1.0\r\n" .
"Content-Type: multipart/mixed;\r\n" .
" boundary=\"{$mime_boundary}\"";

//$message= stripslashes($_POST['msg']);

$message = "This is a multi-part message in MIME format.\n\n" .
"--{$mime_boundary}\n" .
"Content-Type: text/html; charset=\"iso-8859-1\"\n" .
"Content-Transfer-Encoding: 7bit\n\n" .
$message . "\n";


foreach($_FILES as $userfile){
$tmp_name = $userfile['tmp_name'];
$type = $userfile['type'];
$name = $userfile['name'];
$size = $userfile['size'];

if (file_exists($tmp_name)){

if(is_uploaded_file($tmp_name)){ 

$file = fopen($tmp_name,'rb');

$data = fread($file,filesize($tmp_name));

fclose($file);

$data = chunk_split(base64_encode($data));
}

$message .= nl2br("<b>DESIGNATION</b>    : $role,\r\n ".

"<b>Dear Team,</b>,\r\n ".
"<b>NAME</b>    : $fname,\r\n ".

"<b>Mobile Number</b>    : $phone_number,\r\n ".

"<b>EMAIL</b>   : $email,\r\n ".
// "<b>City</b>    : $place,\r\n ".
"\r\n ".

" Warm regards,\r\n ").

"<a href='https://unilogic.in//'>UniLogic</a>\n". 
"--{$mime_boundary}\n" .
"Content-Type: {$type};\n" .
" name=\"{$name}\"\n" .
"Content-Disposition: attachment;\n" .
" filename=\"{$fileatt_name}\"\n" .
"Content-Transfer-Encoding: base64\n\n" .
$data . "\n\n";
}
}


$message.="--{$mime_boundary}--\n";

$res2= mail($toemail, $subject, $message, $headers1, '-fnoreply@unilogic.in');

if($res1 && $res2)
{
$msg="Thanks for Applying with us. We will reply to you soon.!!!";
header('location:career.php?msg='.$msg);
}
else
{
$errors = "Error Occured.Try Once Again";

// echo "<script>window.top.location.href ='career.php'; window.close();</script>";
}

}else{
$errors = "Kindly upload resume only in PDF format";
}
}
//document upload ends


}
// echo $email_message;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content=" width=device-width, initial-scale=1, maximum-scale=2" >
<title>Career</title>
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
<style type="text/css">
input[type=text], input[type=email], input[type=url], input[type=password], input[type=search], input[type=tel], input[type=number], textarea, select, .form-control {
background-color: #fff;
border: 1px solid rgba(119,119,119,.2);
border-radius: 1px!important;
color: #000;
font-size: 16px;
font-weight: 400;
height: 52px;
outline: none;
padding-left: 22px;
padding-right: 22px;
width: 100%;
}
label {
font-family: work sans, sans-serif;
font-size: 17px;
margin-bottom: 10px;
display: block!important;
}

.accordion .toggle.ttm-toggle_style_classic .toggle-content {
padding: 18px 20px;
margin-top: 0;
margin-bottom: 1px;
border: 1px solid rgba(0,0,0,.1)!important;
}
.accordion .toggle .toggle-title a.active:after {
content: "\f107"!important;
}
.accordion .toggle .toggle-title a:after {
position: absolute;
font-family: FontAwesome;
right: 20px;
top: 20px;
display: inline-block;
content: "\f107"!important;
border-radius: 50%;
font-size: 12px;
line-height: 10px
}

</style>   
</head>

<body>

<?php include"header.php" ?>                 
<div class="ttm-page-title-row" id="counter" style="background-image: url(unilogic-mist/images-mist/webimages/about/sub-banner.jpg);background-attachment: fixed !important;">
<div class="ttm-page-title-row-inner">
<div class="container">
<div class="row align-items-center jus-center">
<div class="typewriter">Career</div>

</div>
</div>
</div>                    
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

<? $select_career = mysqli_query($conn,"select * from career_desgination where status=1 order by id desc");
if(mysqli_num_rows($select_career) >> 0){
?> 

<!--faq-section-->
<section class="faq-section faq-section2 bg-layer-equal-height clearfix">
<div class="container">
<!--row-->
<!-- <div class="row">
<div class="col-lg-6 col-md-7 col-sm-10 m-auto disp-n">
<div class="section-title title-style-center_text">
<div class="title-header">
<h2 class="title">Career</h2>
</div>
</div>
</div>
</div> -->
<!--row end-->
<!--row-->
<div class="cls">
<div class="row">
<?
$SNO=0;
while($row_career=mysqli_fetch_array($select_career))
{ 
$SNO=$SNO+1;
$career_id=$row_career['id'];
$role=$row_career['role'];
$eligibility=$row_career['eligibility'];
$vacancy=$row_career['vacancy'];
$status=$row_career['status'];
$description=$row_career['description'];


$created_datetime=$row_career['created_datetime'];

?>
<div class="col-lg-12 col-md-12">
<div class="ttm-bg ttm-col-bgcolor-yes spacing-10 z-index-2">
<div class="ttm-col-wrapper-bg-layer ttm-bg-layer"></div>
<div class="layer-content">
<div class="accordion">
<!-- toggle -->
<div class="toggle ttm-toggle_style_classic ttm-toggle-title-bgcolor-grey">
<div class="toggle-title"><a href="#"> <?=$role; ?> : <?=$vacancy; ?> vacancies</a></div>
<div class="toggle-content">
<?=$description; ?>

<a href="" class="ttm-btn ttm-btn-size-md ttm-btn-shape-squar ttm-btn-style-border ttm-icon-btn-right ttm-btn-color-darkgrey"   data-toggle="modal"    data-target="#modalContactForm" onClick="getcareer('<?=$role; ?>')"> Apply Now</a>
</div>
</div>


</div>
</div>
</div>
</div>
<? } ?>
</div><!-- row end -->
</div>
</div>
</section><!--faq-section end-->
<? } ?>


<div class="modal fade" id="modalContactForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header text-center pad-10">
<h4 class="modal-title w-100 font-weight-bold fnt-16">Position : <span id="role"></span></h4>
<button type="button" class="close btn-round" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
</div>
<div class="modal-body pad-0">


<form action="#" class="contact-form" method="post" enctype="multipart/form-data">
<div class="row just-center">
<div class="col-lg-6">
<div class="form-group marg-btm-10">
<label class="marg-btm-10 fnt-we-600 clr-000">Your Name <span class="clr-000">*</span></label>
<input type="text" name="name" class="form-control form-control-1" required data-error="Please Enter Your Name" placeholder="Enter Full Name" required>
<input type="hidden" name="role" id="Roles" required>
</div></div>
<div class="col-lg-6">
<div class="form-group marg-btm-10">
<label class="marg-btm-10 fnt-we-600 clr-000">Mobile Number<span class="clr-000">*</span></label>
<input type="text" name="phone_number" class="form-control form-control-1" required placeholder="Enter Mobile Number" required>
</div></div>
<div class="col-lg-6">
<div class="form-group marg-btm-10">
<label class="marg-btm-10 fnt-we-600 clr-000">Enter Email ID <span class="clr-000">*</span></label>
<input type="email" name="email" class="form-control form-control-1" required placeholder="Enter Email ID" required>
</div></div>
<div class="col-lg-6">
<div class="form-group marg-btm-10">
<label class="marg-btm-10 fnt-we-600 clr-000">Enter City <span class="clr-000">*</span></label>
<input type="text" name="place"  class="form-control form-control-1" required placeholder=" City / Area" required>
</div></div>
<div class="col-lg-12">
<label class="marg-btm-10 fnt-we-600 clr-000">Resume (PDF Only)<span class="clr-000">*</span></label>
<div class="form-group marg-btm-10">
<input  type="file" accept=".pdf" id="file1"  name="file1" required></div></div>
<div class="form-btn text-center">
<button name="Submit" class="ttm-btn ttm-btn-size-md ttm-btn-shape-squar ttm-btn-style-border ttm-icon-btn-right ttm-btn-color-darkgrey">Submit</button></div>
</div>
</form>


</div>
</div>
</div>
</div>
<?php include "model.php" ?>
<?php include"footer.php" ?>

<script src="unilogic-mist/file-mist/js/jquery.min.js"></script>
<script src="unilogic-mist/file-mist/js/jquery-migrate-1.4.1.min.js"></script>
<script src="unilogic-mist/file-mist/js/bootstrap.min.js"></script>     
<script src="unilogic-mist/file-mist/js/slick.min.js"></script>
<script src="unilogic-mist/file-mist/js/main.js"></script>
<script src="unilogic-mist/file-mist/js/revolution/js/slider.js"></script>
<script  src='unilogic-mist/file-mist/js/revolution/js/revolution.tools.min.js'></script>
<script  src='unilogic-mist/file-mist/js/revolution/js/rs6.min.js'></script>
<script type="text/javascript">
function getcareer(role) 
{

$('#Roles').val(role);
$('#role').html(role);
}
</script>

</body>


</html>