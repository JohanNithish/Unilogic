<?
ob_start();
ob_clean();
extract($_REQUEST);
$currentTime = date('Y-m-d H:i:s');
?>
<?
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
header('location:model.php?msg='.$msg);


}
else
{
$errors = "Error Occured.Try Once Again";
// echo $messages;
}
}
?>

<section class="cta-section-two border-bottom border-dark mb-4">
    <div class="container">
      <div class="inner-container">
        <div class="align-items-center d-lg-flex justify-content-center">
          <div class="sample text-center">
            <h3 class="text-dark">Looking for Expert Solutions? Connect with Unilogic Now.</h3>
          </div>
          <div>
            <a href="" class="ml-lg-5 ttm-btn ttm-btn-size-md ttm-btn-shape-squar ttm-btn-style-border ttm-icon-btn-right ttm-btn-color-darkgrey" data-toggle="modal" data-target="#modalContactForm" onClick="">Contact Us</a>
          </div>
        </div>
      </div>
    </div>
  </section>

<div class="modal fade" id="modalContactForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header text-center pad-10">
<h4 class="modal-title w-100 font-weight-bold fnt-16">Send Enquiry<span id="role"></span></h4>
<button type="button" class="close btn-round" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
</div>
<div class="modal-body pad-0">


<form class="contact-form c-mb-20 c-gutter-20" method="post" action="#">

<div class="row mt-2 role-row">
<div class="col-lg-6">
<div class="form-group has-placeholder">
<label for="name">Full Name <span class="required">*</span></label>
<input type="text" aria-required="true" size="30" value="" name="name" id="name" class="form-control" placeholder="Name*" required>
</div>
</div>

<div class="col-lg-6">
<div class="form-group has-placeholder" id="email_des" >
<label for="Number">Work Email<span class="required">*</span></label>
<input type="email" id="email" aria-required="true"  value="" name="email" id="number"  class="form-control" placeholder="Work Email*" required>
</div>
</div>

</div>

<div class="row">

<div class="col-lg-6">
<div class="form-group has-placeholder" id="email_des" >
<label for="Number">Company Name<span class="required">*</span></label>
<input type="text" aria-required="true" size="30" value="" name="service" id="service" class="form-control" placeholder="Company Name*" required>
</div>
</div>

<div class="col-lg-6">
<div class="form-group has-placeholder">
<label for="Number">Phone Number<span class="required">*</span></label>
<input type="text" aria-required="true"  value="" name="phone" id="phone" class="form-control" placeholder="Phone No">
</div>
</div>

</div>

<div class="row">
<div class="col-lg-12">
<div class="form-group has-placeholder">
<label for="message">Message</label>
<textarea aria-required="true" rows="5" cols="45" name="message" id="message" class="form-control" placeholder="Enter Your Message"></textarea>
</div>
</div>
</div>

<div class="row">
<div class="col-lg-12 message-btn text-center padd">
<input type="submit" class="ttm-btn ttm-btn-size-md ttm-btn-shape-squar ttm-btn-style-border ttm-icon-btn-right ttm-btn-color-darkgrey mt-15"  name="submit" />
</div>
</div>
</div >
</form>


</div>
</div>
</div>
</div>