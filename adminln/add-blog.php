<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$small_title = addslashes($small_title);
$title = addslashes($title);
$url = addslashes($url);
$published_by = addslashes($published_by);
$content = addslashes($content);
$meta_title = addslashes($meta_title);
$meta_keywords = addslashes($meta_keywords);
$meta_description = addslashes($meta_description);
$short_description = addslashes($short_description);
// $youtube_url = addslashes($youtube_url);
if($ID !=''){
$subqry = "and id !='$ID'";
}
$home_blog_count_query = mysqli_query($conn, "SELECT * FROM blogs WHERE show_on_home = 1 $subqry");
$home_blog_count = mysqli_num_rows($home_blog_count_query);

if($youtube_url !='')
{
$video_urlvalue=explode("v=", $youtube_url);
$videoid=$video_urlvalue[1];
}


if(isset($_POST['Submit']))
{
if($Submit=='Add')
{
if($filetext1 !=''){
$img_subqry .= ", image1 = '$filetext1'";
$img_subqry .= ", thumb_image1 = '$filetext1'";
}
if($filetext2 !=''){
$img_subqry .= ", image2 = '$filetext2'";
$img_subqry .= ", thumb_image2 = '$filetext2'";
}
if($filetext3 !=''){
$img_subqry .= ", image3 = '$filetext3'";
$img_subqry .= ", thumb_image3 = '$filetext3'";
}
if($filetext4 !=''){
$img_subqry .= ", image4 = '$filetext4'";
$img_subqry .= ", thumb_image4 = '$filetext4'";
}
if($filetext5 !=''){
$img_subqry .= ", image5 = '$filetext5'";
$img_subqry .= ", thumb_image5 = '$filetext5'";
}
if($filetext6 !=''){
$img_subqry .= ", image6 = '$filetext6'";
$img_subqry .= ", thumb_image6 = '$filetext6'";
}
if($filetext7 !=''){
$img_subqry .= ", image7 = '$filetext7'";
$img_subqry .= ", thumb_image7 = '$filetext7'";
}
if($filetext8 !=''){
$img_subqry .= ", image8 = '$filetext8'";
$img_subqry .= ", thumb_image8 = '$filetext8'";
}
if($filetext9 !=''){
$img_subqry .= ", image9 = '$filetext9'";
$img_subqry .= ", thumb_image9 = '$filetext9'";
}
if($filetext10 !=''){
$img_subqry .= ", image10 = '$filetext10'";
$img_subqry .= ", thumb_image10 = '$filetext10'";
}
if($filetext11 !=''){
$img_subqry .= ", image11 = '$filetext11'";
$img_subqry .= ", thumb_image11 = '$filetext11'";
}

if ($home_blog_count >= 3 && $show_on_home!='') {
    $alert_msg = "Only 3 blogs can be shown on the homepage.";

}
else {

$insert_blog=mysqli_query($conn,"insert into blogs set small_title = '$small_title', title = '$title', url = '$url', published_by = '$published_by', content = '$content', youtube_url = '$videoid',short_description = '$short_description', status = '$status', meta_title = '$meta_title', meta_description = '$meta_description', meta_keywords = '$meta_keywords', show_on_home='$show_on_home', created_by = '".$_SESSION['UID']."', created_datetime = '$currentTime' $img_subqry ");
if($insert_blog)
{

$msg = 'Blogs Added Successfully';
header('Location:list-blog.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}

}
}

if($Submit=='Update')
{

$select_blogs_image=mysqli_query($conn,"select * from  blogs where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_blogs_image);

if($filetext1 !='')
{ 
if($img_rows['image1'] !='')
{

unlink('uploads/'.$img_rows['image1']);
}}

if($filetext1 !=''){
$img_subqry .= ", image1 = '$filetext1'";
$img_subqry .= ", thumb_image1 = '$filetext1'";
}

if($filetext2 !='')
{ 
if($img_rows['image2'] !='')
{

unlink('uploads/'.$img_rows['image2']);
}}

if($filetext2 !=''){
$img_subqry .= ", image2 = '$filetext2'";
$img_subqry .= ", thumb_image2 = '$filetext2'";
}
if($filetext3 !='')
{ 
if($img_rows['image3'] !='')
{

unlink('uploads/'.$img_rows['image3']);
}}

if($filetext3 !=''){
$img_subqry .= ", image3 = '$filetext3'";
$img_subqry .= ", thumb_image3 = '$filetext3'";
}

if($filetext4 !='')
{ 
if($img_rows['image4'] !='')
{

unlink('uploads/'.$img_rows['image4']);
}}

if($filetext4 !=''){
$img_subqry .= ", image4 = '$filetext4'";
$img_subqry .= ", thumb_image4 = '$filetext4'";
}

if($filetext5 !='')
{ 
if($img_rows['image5'] !='')
{

unlink('uploads/'.$img_rows['image5']);
}}

if($filetext5 !=''){
$img_subqry .= ", image5 = '$filetext5'";
$img_subqry .= ", thumb_image5 = '$filetext5'";
}


if($filetext6 !='')
{ 
if($img_rows['image6'] !='')
{

unlink('uploads/'.$img_rows['image6']);
}}

if($filetext6 !=''){
$img_subqry .= ", image6 = '$filetext6'";
$img_subqry .= ", thumb_image6 = '$filetext6'";
}

if($filetext7 !='')
{ 
if($img_rows['image7'] !='')
{

unlink('uploads/'.$img_rows['image7']);
}}

if($filetext7 !=''){
$img_subqry .= ", image7 = '$filetext7'";
$img_subqry .= ", thumb_image7 = '$filetext7'";
}

if($filetext8 !='')
{ 
if($img_rows['image8'] !='')
{

unlink('uploads/'.$img_rows['image8']);
}}

if($filetext8 !=''){
$img_subqry .= ", image8 = '$filetext8'";
$img_subqry .= ", thumb_image8 = '$filetext8'";
}

if($filetext9 !='')
{ 
if($img_rows['image9'] !='')
{

unlink('uploads/'.$img_rows['image9']);
}}

if($filetext9 !=''){
$img_subqry .= ", image9 = '$filetext9'";
$img_subqry .= ", thumb_image9 = '$filetext9'";
}

if($filetext10 !='')
{ 
if($img_rows['image10'] !='')
{

unlink('uploads/'.$img_rows['image10']);
}}

if($filetext10 !=''){
$img_subqry .= ", image10 = '$filetext10'";
$img_subqry .= ", thumb_image10 = '$filetext10'";
}

if($filetext11 !='')
{ 
if($img_rows['image11'] !='')
{

unlink('uploads/'.$img_rows['image11']);
}}

if($filetext11 !=''){
$img_subqry .= ", image11 = '$filetext11'";
$img_subqry .= ", thumb_image11 = '$filetext11'";
}

if ($home_blog_count >= 3 && $show_on_home!='') {
    $alert_msg = "Only 3 blogs can be shown on the homepage.";
}
else
{
$update_blog=mysqli_query($conn,"update blogs set small_title = '$small_title', title = '$title', url = '$url', published_by = '$published_by', content = '$content',youtube_url = '$videoid', short_description = '$short_description', status = '$status',show_on_home='$show_on_home', meta_title = '$meta_title', meta_description = '$meta_description', meta_keywords = '$meta_keywords', modified_datetime='$currentTime' $img_subqry where id='$ID' ");

if($update_blog)
{
$msg = 'Blogs Updated Successfully';
header('Location:list-blog.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}
}

}

}

if($ID !='') {
$select_product_id=mysqli_query($conn,"select * from  blogs where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_product_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

?>

<?

if($act=='delete' && $id>0) 
{
$select_blogs_image=mysqli_query($conn,"select * from blogs where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_blogs_image);

    
if($img_rows['image1'] !='')
{
unlink('uploads/'.$img_rows['image1']);
unlink('uploads/'.$img_rows['thumb_image1']);

}
if($img_rows['image2'] !='')
{
unlink('uploads/'.$img_rows['image2']);
unlink('uploads/'.$img_rows['thumb_image2']);

}
if($img_rows['image3'] !='')
{
unlink('uploads/'.$img_rows['image3']);
unlink('uploads/'.$img_rows['thumb_image3']);

}
if($img_rows['image4'] !='')
{
unlink('uploads/'.$img_rows['image4']);
unlink('uploads/'.$img_rows['thumb_image4']);

}
if($img_rows['image5'] !='')
{
unlink('uploads/'.$img_rows['image5']);
unlink('uploads/'.$img_rows['thumb_image5']);

}
if($img_rows['image6'] !='')
{
unlink('uploads/'.$img_rows['image6']);
unlink('uploads/'.$img_rows['thumb_image6']);

}
if($img_rows['image7'] !='')
{
unlink('uploads/'.$img_rows['image7']);
unlink('uploads/'.$img_rows['thumb_image7']);

}
if($img_rows['image8'] !='')
{
unlink('uploads/'.$img_rows['image8']);
unlink('uploads/'.$img_rows['thumb_image8']);

}
if($img_rows['image9'] !='')
{
unlink('uploads/'.$img_rows['image9']);
unlink('uploads/'.$img_rows['thumb_image9']);

}
if($img_rows['image10'] !='')
{
unlink('uploads/'.$img_rows['image10']);
unlink('uploads/'.$img_rows['thumb_image10']);

}

if($img_rows['image11'] !='')
{
unlink('uploads/'.$img_rows['image11']);
unlink('uploads/'.$img_rows['thumb_image11']);

}

    
    $blog_deleteValues = mysqli_query($conn,"delete from blogs where id = '$ID' ");
   if($blog_deleteValues)
   {
      $alert_msg = 'Blog Details Deleted Successfully';
      header('Location:add-blog.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:add-blog.php?alert_msg='.$alert_msg);
   }

}

if($_POST['act']=='ust')
{
   ob_clean();
   //echo $Status;
   if($id != '' && $status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update blogs set status = '$status' where id = '$id'");
   }
   ?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from blogs where id = '$id'");
   if(mysqli_num_rows($rs_SelReg)>0)
   {
      $rows_Reg = mysqli_fetch_array($rs_SelReg);
   }        
   ?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
<?
   exit();
}

?>

<style>
.cke_contents{
height: 300px !important;
}
input:required:focus {
border: 2px solid red;
outline: none;
}

input:required:focus {
border: 2px solid red;
outline: none;
}
</style>

<script language="javascript">

function chStatus(id,st){
//alert(id);
$.ajax({
url:'add-blog.php',
data:'act=ust&id='+id+"&status="+st,      
type:'POST',
success:function(data){
//alert(data)  
drwStatus(id, st)
}        
});
}//alert(act);


</script>
<script>
function drwStatus(id, St){

if(St=='1'){

document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success padx-5 radius-30">Active</span>';
}  
else{
document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger padx-5 radius-30">Inactive</span>';

}
}
</script>


<script src="crop/jquery.min.js"></script>  
<script src="crop/bootstrap.min.js"></script>
<script src="crop/croppie.js"></script>
<link href="assets/css/tooltip.css" rel="stylesheet" />
<link rel="stylesheet" href="crop/croppie.css"/>


<body >

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Blogs</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Add Blog</li>
</ol>
</nav>
</div>

</div>

<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label">
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="col-xl-12 ">

<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">Blog Info</h5>
<hr/>
</div>
<hr>
<div class="row g-3">

<div class="col-md-6">
<label for="inputtext" class="form-label">Small Title <span class="thumb-text">(30 Characters Only)</span></label>
<input type="text" class="form-control" id="small_title" name="small_title" placeholder="Blog Title" maxlength="30" value="<?=$small_title; ?>" required>
</div>
<div class="col-md-6">
<label for="inputtext" class="form-label">Blog Title</label>
<input type="text" class="form-control" id="title" name="title" placeholder="Blog Title" value="<?=$title; ?>" required>
</div>
<div class="col-md-6">
<label for="inputtext" class="form-label">Blog url <span class="thumb-text"> (Don't include Special Characters and Numbers)</span></label> 
<input type="text" class="form-control" id="url" name="url" placeholder="Blog url" value="<?=$url; ?>" required>
</div>


<div class="col-md-6">
<label for="inputLastName" class="form-label">Thumbnail Image <span class="thumb-text"> (1920px * 1080px)</span></label>

<input class="form-control" accept="image/*" type="file" id="file1" name="image1" onchange="preview(1)" <? if($image1 =='') { echo "required"; } ?>>
<input type="hidden" name="filetext1" value="<?=$profile_picture; ?>" class="form-control" id="profile_images1" placeholder="profile_images" >
<br>
<div id="output1">
<? if($image1 !='') { if(file_exists('uploads/'.$thumb_image1)) { $thumb_img_src1 = 'uploads/'.$thumb_image1; } else { $thumb_img_src1 = 'uploads/'.$image1; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,1)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br>
<img src="<?=$thumb_img_src1?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image1"></div>
</div>

<!-- <div class="col-6">
<label for="showTextboxCheckbox" class="form-label width-100">Show on Products</label>
<input type="checkbox" id="showTextboxCheckbox" name="show_on_product" value="1" onclick="toggleTextbox()" <?php if ($show_on_product == 1) echo 'checked'; ?>>
</div>


<div class="col-md-6" id="productTextbox" style="display: none;">
<label for="inputtext" class="form-label">Product Title</label>
<input type="text" class="form-control" id="title" name="product_title" placeholder="Blog Title" value="<?=$product_title; ?>" required>
</div> -->

<div class="col-md-6">
<label for="inputLastName" class="form-label">Image 1 <span class="thumb-text"> (1920px * 1080px)</span></label>

<input class="form-control" accept="image/*" type="file" id="file2" name="image2" onchange="getCopy(2)" <? if($image2 =='')  { echo "required"; }?>>
<input type="hidden" name="filetext2" value="<?=$profile_picture; ?>" class="form-control" id="profile_images2" placeholder="profile_images" >
<br>
<div id="output2">
<? if($image2 !='') { if(file_exists('uploads/'.$thumb_image2)) { $thumb_img_src2 = 'uploads/'.$thumb_image2; } else { $thumb_img_src2 = 'uploads/'.$image2; } ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,2)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br>
<img src="<?=$thumb_img_src2?>" style="max-height:100px;" >
<div class="btn new mt-2" id="copy-main2">
<button type="button" class="btn btn-copy" onclick="getcopy('<?=$thumb_image2;?>', this);">Copy</button>
</div>
<? } ?>

</div>
<div id="uploaded_image2" ></div> 

</div>
<div class="col-md-6">
<label for="inputLastName" class="form-label"> Image 2</label>

<input class="form-control" accept="image/*" type="file" id="file3" name="image3" onchange="getCopy(3)" <? if($image3 =='')  ?>>
<input type="hidden" name="filetext3" value="<?=$profile_picture; ?>" class="form-control" id="profile_images3" placeholder="profile_images" >
<br>
<div id="output3">
<? if($image3 !='') { if(file_exists('uploads/'.$thumb_image3)) { $thumb_img_src3 = 'uploads/'.$thumb_image3; } else { $thumb_img_src3 = 'uploads/'.$image3; } ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,3)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br>
<img src="<?=$thumb_img_src3?>" style=" max-height:100px;" >
<div class="btn new mt-2" id="copy-main2">
<button type="button" class="btn btn-copy" onclick="getcopy('<?=$thumb_image3;?>', this);">Copy</button>
</div>
<? } ?>
</div>
<div id="uploaded_image3"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"> Image 3</label>

<input class="form-control" accept="image/*" type="file" id="file4" name="image4" onchange="getCopy(4)" <? if($image4 =='')  ?>>
<input type="hidden" name="filetext4" value="<?=$profile_picture; ?>" class="form-control" id="profile_images4" placeholder="profile_images" >
<br>
<div id="output4">
<? if($image4 !='') { if(file_exists('uploads/'.$thumb_image4)) { $thumb_img_src4 = 'uploads/'.$thumb_image4; } else { $thumb_img_src4 = 'uploads/'.$image4; } ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,4)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br>
<img src="<?=$thumb_img_src4?>" style=" max-height:100px;" >
<div class="btn new mt-2" id="copy-main2">
<button type="button" class="btn btn-copy" onclick="getcopy('<?=$thumb_image4;?>', this);">Copy</button>
</div>
<? } ?>
</div>
<div id="uploaded_image4"></div>
</div>


<div class="col-md-6">
<label for="inputLastName" class="form-label"> Image 4</label>

<input class="form-control" accept="image/*" type="file" id="file5" name="image5" onchange="getCopy(5)" <? if($image5 =='') ?>>
<input type="hidden" name="filetext5" value="<?=$profile_picture; ?>" class="form-control" id="profile_images5" placeholder="profile_images" >
<br>
<div id="output5">
<? if($image5 !='') { if(file_exists('uploads/'.$thumb_image5)) { $thumb_img_src5 = 'uploads/'.$thumb_image5; } else { $thumb_img_src5 = 'uploads/'.$image5; } ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,5)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br>
<img src="<?=$thumb_img_src5?>" style=" max-height:100px;" >
<div class="btn new mt-2" id="copy-main2">
<button type="button" class="btn btn-copy" onclick="getcopy('<?=$thumb_image5;?>', this);">Copy</button>
</div>
<? } ?>
</div>
<div id="uploaded_image5"></div>
</div>


<div class="col-md-6">
<label for="inputLastName" class="form-label"> Image 5</label>

<input class="form-control" accept="image/*" type="file" id="file6" name="image6" onchange="getCopy(6)" <? if($image6 =='') ?>>
<input type="hidden" name="filetext6" value="<?=$profile_picture; ?>" class="form-control" id="profile_images6" placeholder="profile_images" >
<br>
<div id="output6">
<? if($image6 !='') { if(file_exists('uploads/'.$thumb_image6)) { $thumb_img_src6 = 'uploads/'.$thumb_image6; } else { $thumb_img_src6 = 'uploads/'.$image6; } ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,6)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br>
<img src="<?=$thumb_img_src6?>" style=" max-height:100px;" >
<div class="btn new mt-2" id="copy-main2">
<button type="button" class="btn btn-copy" onclick="getcopy('<?=$thumb_image6;?>', this);">Copy</button>
</div>
<? } ?>
</div>
<div id="uploaded_image6"></div>
</div>


<div class="col-md-6">
<label for="inputLastName" class="form-label"> Image 6</label>

<input class="form-control" accept="image/*" type="file" id="file7" name="image7" onchange="getCopy(7)" <? if($image7 =='') ?>>
<input type="hidden" name="filetext7" value="<?=$profile_picture; ?>" class="form-control" id="profile_images7" placeholder="profile_images" >
<br>
<div id="output7">
<? if($image7 !='') { if(file_exists('uploads/'.$thumb_image7)) { $thumb_img_src7 = 'uploads/'.$thumb_image7; } else { $thumb_img_src7 = 'uploads/'.$image7; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,7)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br>
<img src="<?=$thumb_img_src7?>" style=" max-height:100px;" >
<div class="btn new mt-2" id="copy-main2">
<button type="button" class="btn btn-copy" onclick="getcopy('<?=$thumb_image7;?>', this);">Copy</button>
</div>
<? } ?>
</div>
<div id="uploaded_image7"></div>
</div>


<div class="col-md-6">
<label for="inputLastName" class="form-label"> Image 7 </label>

<input class="form-control" accept="image/*" type="file" id="file8" name="image8" onchange="getCopy(8)" <? if($image8 =='')?>>
<input type="hidden" name="filetext8" value="<?=$profile_picture; ?>" class="form-control" id="profile_images8" placeholder="profile_images" >
<br>
<div id="output8">
<? if($image8 !='') { if(file_exists('uploads/'.$thumb_image8)) { $thumb_img_src8 = 'uploads/'.$thumb_image8; } else { $thumb_img_src8 = 'uploads/'.$image8; } ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,8)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br>
<img src="<?=$thumb_img_src8?>" style=" max-height:100px;" >
<div class="btn new mt-2" id="copy-main2">
<button type="button" class="btn btn-copy" onclick="getcopy('<?=$thumb_image8;?>', this);">Copy</button>
</div>
<? } ?>
</div>
<div id="uploaded_image8"></div>
</div>


<div class="col-md-6">
<label for="inputLastName" class="form-label"> Image 8</label>

<input class="form-control" accept="image/*" type="file" id="file9" name="image9" onchange="getCopy(9)" <? if($image9 =='')  ?>>
<input type="hidden" name="filetext9" value="<?=$profile_picture; ?>" class="form-control" id="profile_images9" placeholder="profile_images" >
<br>
<div id="output9">
<? if($image9 !='') { if(file_exists('uploads/'.$thumb_image9)) { $thumb_img_src9 = 'uploads/'.$thumb_image9; } else { $thumb_img_src9 = 'uploads/'.$image9; } ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,9)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br>
<img src="<?=$thumb_img_src9?>" style=" max-height:100px;" >
<div class="btn new mt-2" id="copy-main2">
<button type="button" class="btn btn-copy" onclick="getcopy('<?=$thumb_image9;?>', this);">Copy</button>
</div>
<? } ?>
</div>
<div id="uploaded_image9"></div>
</div>


<div class="col-md-6">
<label for="inputLastName" class="form-label"> Image 9 </label>

<input class="form-control" accept="image/*" type="file" id="file10" name="image10" onchange="getCopy(10)" <? if($image10 =='')  ?>>
<input type="hidden" name="filetext10" value="<?=$profile_picture; ?>" class="form-control" id="profile_images10" placeholder="profile_images" >
<br>
<div id="output10">
<? if($image9 !='') { if(file_exists('uploads/'.$thumb_image10)) { $thumb_img_src10 = 'uploads/'.$thumb_image10; } else { $thumb_img_src10 = 'uploads/'.$image10; } ?><a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,10)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br>
<img src="<?=$thumb_img_src10?>" style=" max-height:100px;" >
<div class="btn new mt-2" id="copy-main2">
<button type="button" class="btn btn-copy" onclick="getcopy('<?=$thumb_image10;?>', this);">Copy</button>
</div>
<? } ?>
</div>
<div id="uploaded_image10"></div>
</div>




<div class="col-md-6">
<label for="inputLastName" class="form-label"> Image 10 </label>

<input class="form-control" accept="image/*" type="file" id="file11" name="image11" onchange="getCopy(11)" <? if($image11 =='') ?>>
<input type="hidden" name="filetext11" value="<?=$profile_picture; ?>" class="form-control" id="profile_images11" placeholder="profile_images" >
<br>
<div id="output11">
<? if($image11 !='') { if(file_exists('uploads/'.$thumb_image11)) { $thumb_img_src11 = 'uploads/'.$thumb_image11; } else { $thumb_img_src11 = 'uploads/'.$image11; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,11)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br>
<img src="<?=$thumb_img_src11?>" style="max-height:100px;" >
<div class="btn new mt-2" id="copy-main2">
<button type="button" class="btn btn-copy" onclick="getcopy('<?=$thumb_image11;?>', this);">Copy</button>
</div>
<? } ?>
</div>
<div id="uploaded_image11"></div>
</div>

<div class="col-12">
<label for="inputAddress" class="form-label">Short Description</label>
<textarea class="form-control" id="inputAddress" placeholder="Short Description..." rows="3" name="short_description" required><?=stripslashes($short_description)?></textarea>
</div>

<div class="col-12">
<label for="inputAddress" class="form-label">Blog Content</label>
<textarea id="editor" name="content" required><?=stripslashes($content)?></textarea>

</div>

<hr/>


<!--<div class="card-title d-flex align-items-center">-->

<!--<h5 class="mb-0 text-uppercase">SEO Info </h5>-->

<!--</div>-->
<!--<hr>-->



<!--<div class="col-12">-->
<!--<label for="inputAddress" class="form-label">Meta Title</label>-->
<!--<textarea class="form-control" id="inputAddress" placeholder="Meta Title..." rows="3" name="meta_title" ><?=stripslashes($meta_title)?></textarea>-->
<!--</div>-->
<!--<div class="col-12">-->
<!--<label for="inputAddress2" class="form-label">Meta Description</label>-->
<!--<textarea class="form-control" id="inputAddress2" placeholder="Meta Description..." rows="3" name="meta_description" ><?=stripslashes($meta_description)?></textarea>-->
<!--</div>-->
<!--<div class="col-12">-->
<!--<label for="inputAddress2" class="form-label">Meta Keywords</label>-->
<!--<textarea class="form-control" id="inputAddress2" placeholder="Meta Keywords..." rows="3" name="meta_keywords" ><?=stripslashes($meta_keywords)?></textarea>-->
<!--</div>-->

<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>

</div>

</div>


</div>
</div>
</div>

</div>  

<div class="row g-3">

<div class="col-12 ">

<input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
</div>

</div>

</div>
</form>

<div id="uploadimageModal" class="modal" role="dialog">
<div class="modal-dialog cropimg">
<div class="modal-content">
<div class="modal-body">
<a href="Javascript:void" class="btn-cropclose" onclick="modalclose();"><img src="https://icones.pro/wp-content/uploads/2022/05/icone-fermer-et-x-rouge.png" width="25px"></a>

<div class="row">
<div class="col-md-12 text-center">
<div id="image_demo" style="width:100%;"></div>
</div>
<input type="hidden" id="idval">
<div class="col-md-12 text-center mb-1">
<button type="button" class="btn btn-success crop_image">Upload</button>
</div>
</div>
</div>
</div>
</div>
</div>




<script src="assets/plugins/ckeditor/ckeditor.js"></script>  
<script>

CKEDITOR.replace( 'editor');
</script>

<script>

CKEDITOR.replace( 'editor1');

</script>
<script>

CKEDITOR.replace( 'editor2');

</script>

<script type="text/javascript">
function toggleTextbox() {
    var checkbox = document.getElementById('showTextboxCheckbox');
    var textbox = document.getElementById('productTextbox');

    if (checkbox.checked) {
        textbox.style.display = 'block'; // Show the textbox
    } else {
        textbox.style.display = 'none'; // Hide the textbox
    }
}

</script>
<script>  

function getCopy(row, e) {
const input = $('#file' + row)[0];
const file = input.files[0];
if (!file) return;

const reader = new FileReader();
reader.onload = function (e) {
const base64Image = e.target.result;

$.ajax({
url: 'upload-blog.php',
type: 'POST',
data: {
image: base64Image,
ID: row
},
success: function (data) {
$('#uploadimageModal').modal('hide');
$('#uploaded_image' + row).html(data);
}
});
};
reader.readAsDataURL(file);
}




$(document).ready(function(){

$image_crop = $('#image_demo').croppie({
enableExif: true,
viewport: {
width:520,
height:281,
type:'square' //circle
},
boundary:{
width:520,
height:281
}
});

// $('#upload_image').on('change', function(){

// });
$('.crop_image').click(function(event){

$image_crop.croppie('result', {
type: 'canvas',
quality :0.8,
format:'webp',
size: 'viewport',size: { width: 1920, height: 1080 }
}).then(function(response){

var ID =$("#idval").val();
$.ajax({
url:"upload-blog.php",
type: "POST",
data:{"image": response,"ID": ID},
success:function(data)
{
$('#uploadimageModal').modal('hide');
$('#uploaded_image'+ID).html(data);
}
});
})
});

});  



function preview(id)
{
var dc = document.getElementById("file"+id).files;
$("#idval").val(id);
var reader = new FileReader();
reader.onload = function (event) {
$image_crop.croppie('bind', {
url: event.target.result
}).then(function(){
console.log('jQuery bind complete');
});
}
reader.readAsDataURL(dc[0]);
$('#uploadimageModal').modal('show');
}
function modalclose(){
$('#uploadimageModal').modal('hide');

}

function imagedelete(id,value) {

if(confirm('Are you sure want to delete this image?')) {
$.ajax({
url: "ajax-image-delete.php", 
type: "POST",
data: "product_id="+id+"&imagetype="+value,
success: function(result){
$("#output"+value).html(result);
}}); 
}
}
function getcopy(val, el) {
const btn = $(el); 
const textToCopy = 'https://unilogic.mistcareer.com/adminln/uploads/' + val;

navigator.clipboard.writeText(textToCopy).then(function () {
btn.addClass('show-tooltip');
setTimeout(function () {
btn.removeClass('show-tooltip');
}, 2000);
});
}
</script>
<script src="assets/js/app.js"></script>
<?php

}
include 'template.php';
?>