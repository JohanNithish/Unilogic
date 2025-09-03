<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');


$title = addslashes($title);
$short_description = addslashes($short_description);


if(isset($_POST['Submit']))
{
if($Submit=='Add')
{
if($filetext1 !=''){
$img_subqry .= ", image1 = '$filetext1'";
$img_subqry .= ", thumb_image1 = '$filetext1'";
}
$insert_client=mysqli_query($conn,"insert into clients set short_description = '$short_description', status = '$status', created_by = '".$_SESSION['UID']."', created_datetime = '$currentTime' $img_subqry ");
if($insert_client)
{

$msg = 'Client Added Successfully';
header('Location:add-clients.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}

}

if($Submit=='Update')
{

$select_client_image=mysqli_query($conn,"select * from  clients where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_client_image);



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


$update_clients=mysqli_query($conn,"update clients set short_description = '$short_description', status = '$status', modified_datetime='$currentTime' $img_subqry where id='$ID' ");

if($update_clients)
{
$msg = 'Clients Updated Successfully';
header('Location:add-clients.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}

}

if($ID !='') {
$select_product_id=mysqli_query($conn,"select * from  clients where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_product_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

?>

<?

if($act=='delete' && $id>0) 
{
$select_client_image=mysqli_query($conn,"select * from clients where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_client_image);


if($img_rows['image1'] !='')
{
unlink('uploads/'.$img_rows['image1']);
unlink('uploads/'.$img_rows['thumb_image1']);

}

$client_deleteValues = mysqli_query($conn,"delete from clients where id = '$ID' ");
if($client_deleteValues)
{
$alert_msg = 'Clients Details Deleted Successfully';
header('Location:add-clients.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:add-clients.php?alert_msg='.$alert_msg);
}

}

if($_POST['act']=='ust')
{
ob_clean();
//echo $Status;
if($id != '' && $status != '')
{
$rs_UpdReg = mysqli_query($conn,"update clients set status = '$status' where id = '$id'");
}
?>
<?
$rs_SelReg = mysqli_query($conn,"select * from clients where id = '$id'");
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
url:'add-clients.php',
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
<link rel="stylesheet" href="crop/croppie.css"/>
<script src="assets/js/jquery-ui.min.js"></script>


<body >

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Clients</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Add Clients</li>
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

<h5 class="mb-0 text-uppercase">Client Info</h5>
<hr/>
</div>
<hr>
<div class="row g-3">

<div class="col-md-6">
<label for="inputLastName" class="form-label">Image (250px * 100px)</label>

<input class="form-control" type="file" id="file1" name="image1" accept="image/*" onchange="preview(1)" <? if($image1 =='') { echo "required"; } ?>>
<input type="hidden" name="filetext1" value="<?=$profile_picture; ?>" class="form-control" id="profile_images1" placeholder="profile_images" >
<br>
<div id="output1">
<? if($image1 !='') { if(file_exists('uploads/'.$thumb_image1)) { $thumb_img_src1 = 'uploads/'.$thumb_image1; } else { $thumb_img_src1 = 'uploads/'.$image1; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,1)"> </a> <br>
<img src="<?=$thumb_img_src1?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image1"></div>
</div>


<div class="col-12">
<label for="inputAddress" class="form-label">Description</label>
<textarea class="form-control" id="inputAddress" placeholder="Description..." rows="1" name="short_description" required><?=stripslashes($short_description)?></textarea>
</div>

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

<h6 class="mb-0 text-uppercase">List Clients</h6>
<hr/>
<?  $select_clients=mysqli_query($conn,"select * from  clients  where 1=1 $subqry order by sorting_order asc "); 

if(mysqli_num_rows($select_clients)>>0){ 

?>

<div class="card">

<div class="card-body">

<div class="table-responsive">
<table id="example2" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th style="display: none;">SNo</th>
<th></th>
<th >Date & Time</th>
<th >Image</th>
<th >Description</th>
<th >Status</th>                                 
<th>Action</th>

</tr>
</thead>
<tbody class="row_position" style="cursor: move;">
<?   
$SNo = 0;
while($row_clients=mysqli_fetch_array($select_clients))

{ 
$SNo = $SNo + 1; 
$blog_id=$row_clients['id'];
$short_description=$row_clients['short_description'];
$image1=$row_clients['image1'];
$status=$row_clients['status'];

$created_datetime=$row_clients['created_datetime'];

?>
<tr id="<?php echo $blog_id; ?>">
<td style="display: none;"><?=$SNo ;?></td>
<td class="dot-btn"><img src="assets/images/Our/dots.png" class="dot-img"></td>

<td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>  
<td><? if($image1 !='') { ?><img src="uploads/<?=$image1; ?>" class="aling-cent" width="60px;;"><? } ?></td>

<td><? echo wordwrap($short_description, 20, "<br />\n"); ?></td>

<td><div id="spSt<?=$blog_id?>"></div>
<script>drwStatus('<?=$blog_id?>', '<?=$status?>')</script></td>

<td>
<div class="d-flex order-actions">

<a href="add-clients.php?id=<?=$blog_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a>

<a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='add-clients.php?act=delete&id=<?=$blog_id ?> ' }"><i class="bx bxs-trash"></i></a>
</div>
</td>
</tr>
<? } ?>

</tbody>

</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>




<script src="assets/plugins/ckeditor/ckeditor.js"></script>  
<script>

CKEDITOR.replace( 'editor');
minHeight: '800px'
</script>

<script>

CKEDITOR.replace( 'editor1');

</script>
<script>

CKEDITOR.replace( 'editor2');

</script>

<script>  
$(document).ready(function(){

$image_crop = $('#image_demo').croppie({
enableExif: true,
viewport: {
width:250,
height:100,
type:'square' //circle
},
boundary:{
width:300,
height:250
}
});

// $('#upload_image').on('change', function(){

// });
$('.crop_image').click(function(event){

$image_crop.croppie('result', {
type: 'canvas',
quality :0.8,
format:'webp',
size: 'viewport',size: { width: 250, height: 100 }
}).then(function(response){

var ID =$("#idval").val();
$.ajax({
url:"upload-1.php",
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

// function imagedelete(id,value) {

// if(confirm('Are you sure want to delete this image?')) {
// $.ajax({
// url: "ajax-image-delete.php", 
// type: "POST",
// data: "product_id="+id+"&imagetype="+value,
// success: function(result){
// $("#output"+value).html(result);
// }}); 
// }
// }
</script>
<script src="assets/js/app.js"></script>


<script type="text/javascript">
$(".row_position").sortable({
delay: 150,
stop: function() {

var selectedData = new Array();
$(".row_position>tr").each(function() {
selectedData.push($(this).attr("id"));
});
updateOrder(selectedData);
}
});

function updateOrder(aData) {

$.ajax({
url: 'ajax-clients.php',
type: 'POST',
data: {
allData : aData
},
success: function(result) {

$("#outss").html(result);
}
});
}

</script>

<?php

}
include 'template.php';
?>