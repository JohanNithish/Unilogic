<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$title = addslashes($title);
$url = addslashes($url);

if(isset($_POST['Submit']))
{

if($Submit=='Add')
{

$insert_product=mysqli_query($conn,"insert into product set title = '$title', url = '$url', status = '$status',created_by = '".$_SESSION['UID']."', created_datetime = '$currentTime'");
if($insert_product)
{

$msg = $norows;
header('Location:add-product.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}
}

if($Submit=='Update')
{

$select_product=mysqli_query($conn,"select * from  product where id='$ID' "); 


$update_product=mysqli_query($conn,"update product set title = '$title', url = '$url', status = '$status',modified_datetime='$currentTime' where id='$ID' ");

if($update_product)
{
$msg = 'Product Updated Successfully';
header('Location:add-product.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}

}

if($ID !='') {
$select_product_id=mysqli_query($conn,"select * from  product where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_product_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

if($act=='delete' && $id>0) 
{

$product_DeleteValues = mysqli_query($conn,"delete from product where id = '$ID' ");
   if($product_DeleteValues)
   {
      $alert_msg = 'Product Details Deleted Successfully';
      header('Location:add-product.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:add-product.php?alert_msg='.$alert_msg);
   }

}
 

//ajax status activation ends
?>

<!-- ajax admin status activation and inactivation start !-->
<script language="javascript">

function chStatus(id,st){
      //alert(id);
             $.ajax({
            url:'add-product.php',
            data:'act=ust&id='+id+"&status="+st,      
            type:'POST',
            success:function(data){
            //alert(data)  
            drwStatus(id, st)
            }        
         });
}//alert(act);


</script>



<?

if($_POST['act']=='ust')
{
ob_clean();
//echo $Status;
if($id != '' && $status != '')
{
$rs_UpdReg = mysqli_query($conn,"update product set status = '$status' where id = '$id'");
}
?>
<?
$rs_SelReg = mysqli_query($conn,"select * from product where id = '$id'");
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
url:'add-product.php',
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

<script src="assets/js/jquery-3.6.0.min.js"></script>
<script src="assets/js/jquery-ui.min.js"></script>

<body >

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Products</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Add Product</li>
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

<h5 class="mb-0 text-uppercase">Product Info</h5>
<hr/>
</div>
<hr>
<div class="row g-3">
<div class="col-md-6">
<label for="inputtext" class="form-label">Product Title</label>
<input type="text" class="form-control" id="title" name="title" placeholder="Product Title" value="<?=$title; ?>" required>
</div>
<div class="col-md-6">
<label for="inputtext" class="form-label">Case Study url</label>
<input type="text" class="form-control" id="url" name="url" placeholder="Product url" value="<?=$url; ?>" required>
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


<h6 class="mb-0 text-uppercase">List Product</h6>
<hr/>
<?  $select_product=mysqli_query($conn,"select * from  product  where 1=1 $subqry order by sorting_order asc "); 

if(mysqli_num_rows($select_product)>>0){ 

?>


<div class="card">

<div class="card-body">

<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th style="display: none;">SNo</th>
<th></th>

<th >Date & Time</th>

<th >Title</th>
<th >Url</th>


<th >Status</th>                                 
<th>Action</th>

</tr>
</thead>
<tbody class="row_position" style="cursor: move;">
<?   
$SNo = 0;
while($row_product=mysqli_fetch_array($select_product))

{ 
$SNo = $SNo + 1; 
$blog_id=$row_product['id'];
$title=$row_product['title'];
$url=$row_product['url'];

$status=$row_product['status'];

$created_datetime=$row_product['created_datetime'];

?>
<tr id="<?php echo $blog_id; ?>">
<td style="display: none;"><?=$SNo ;?></td>
<td class="dot-btn"><img src="assets/images/Our/dots.png" class="dot-img"></td>

<td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>  


<td><? echo wordwrap($title, 20, "<br />\n"); ?></td>
<td><? echo wordwrap($url, 20, "<br />\n"); ?></td>

<td><div id="spSt<?=$blog_id?>"></div>
<script>drwStatus('<?=$blog_id?>', '<?=$status?>')</script></td>

<td>
<div class="d-flex order-actions">

<a href="add-product.php?id=<?=$blog_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a>

<a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='add-product.php?act=delete&id=<?=$blog_id ?> ' }"><i class="bx bxs-trash"></i></a>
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
url: 'ajax-product.php',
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