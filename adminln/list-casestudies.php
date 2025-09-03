<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$StatusBlog=$_GET['status'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if($StatusBlog != ''){
$subqry = "and status='$StatusBlog'";
} 
if($act=='delete' && $id>0) 
{

$select_blog_image=mysqli_query($conn,"select * from casestudies where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_blog_image);

if($img_rows['image1'] !='')
{
unlink('uploads/'.$img_rows['image1']);
unlink('uploads/'.$img_rows['thumb_image1']);

}

$blog_DeleteValues = mysqli_query($conn,"delete from casestudies where id = '$ID' ");
if($blog_DeleteValues)
{
$alert_msg = 'Blog Details Deleted Successfully';
header('Location:list-casestudies.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:list-casestudies.php?alert_msg='.$alert_msg);
}

}

if($_POST['act']=='ust')
{
ob_clean();
//echo $Status;
if($id != '' && $status != '')
{
$rs_UpdReg = mysqli_query($conn,"update casestudies set status = '$status' where id = '$id'");
}
?>
<?
$rs_SelReg = mysqli_query($conn,"select * from casestudies where id = '$id'");
if(mysqli_num_rows($rs_SelReg)>0)
{
$rows_Reg = mysqli_fetch_array($rs_SelReg);
}        
?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
<?
exit();
}

//ajax status activation ends
?>

<!-- ajax admin status activation and inactivation start !-->
<script language="javascript">

function chStatus(id,st){
//alert(id);
$.ajax({
url:'list-casestudies.php',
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

<script src="assets/js/jquery-3.6.0.min.js"></script>
<script src="assets/js/jquery-ui.min.js"></script>
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Case Study</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">List Case Study</li>
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<a href="add-casestudies.php" class="btn btn-primary">Create Case Study</a>

</div>
</div>
</div>

<h6 class="mb-0 text-uppercase">List Case Study</h6>
<hr/>
<?  $select_blog=mysqli_query($conn,"select * from casestudies where 1=1 $subqry order by sorting_order asc "); 

if(mysqli_num_rows($select_blog)>>0){ 

?>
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
<th >Small_Title</th>
<th >Title</th>
<th >Url</th>

<th >Video</th>

<th >Home</th>
<th >Status</th>                                 
<th>Action</th>

</tr>
</thead>
<tbody class="row_position" style="cursor: move;">
<?   
$SNo = 0;
while($row_blog=mysqli_fetch_array($select_blog))

{ 
$SNo = $SNo + 1; 
$blog_id=$row_blog['id'];
$small_title=$row_blog['small_title'];
$title=$row_blog['title'];
$url=$row_blog['url'];
$youtube_url=$row_blog['youtube_url'];
$show_on_home=$row_blog['show_on_home'];
$image1=$row_blog['image1'];
$status=$row_blog['status'];

$created_datetime=$row_blog['created_datetime'];

?>
<tr  id="<?php echo $blog_id; ?>">
<td style="display: none;"><?=$SNo ;?></td>
<td class="dot-btn"><img src="assets/images/Our/dots.png" class="dot-img"></td>

<td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>  
<td><? if($image1 !='') { ?><img src="uploads/<?=$image1; ?>" class="aling-cent" width="60px;;"><? } ?></td>
<td><? echo wordwrap($small_title, 15, "<br />\n"); ?></td>
<td><? echo wordwrap($title, 18, "<br />\n"); ?></td>
<td><? echo wordwrap($url, 18, "<br />\n"); ?></td>
<td>
<?php
if($youtube_url != '') {
    echo "Yes";
} else {
    echo "No";
}
?>

</td>
<td><?
?>
<?php
if($show_on_home == '1') {
    echo "Yes";
} else {
    echo "No";
}
?>

</td>

<td><div id="spSt<?=$blog_id?>"></div>
<script>drwStatus('<?=$blog_id?>', '<?=$status?>')</script></td>

<td>
<div class="d-flex order-actions">

<a href="add-casestudies.php?id=<?=$blog_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a>

<a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-casestudies.php?act=delete&id=<?=$blog_id ?> ' }"><i class="bx bxs-trash"></i></a>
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
url: 'ajax-casestudy.php',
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