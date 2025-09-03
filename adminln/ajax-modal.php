<?
extract($_REQUEST);
include 'dilg/cnt/join.php';

$ID = $_POST['id'];

if($_POST['act']=='menu' || $_POST['act']=='category') 
{ 

if($_POST['act']=='menu') 
{ 

if($ID !='0') {
$select_product_id=mysqli_query($conn,"select * from  category where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_product_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

}

if($_POST['act']=='category') 
{ 

if($ID !='0') {
$select_cat_id=mysqli_query($conn,"select * from  subcategory where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_cat_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

}

?>


<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<? if($_POST['act']=='category') { ?><div class="col-md-6">
<label for="inputMenu" class="form-label">Main Menu</label>
<div class="mb-3">

<select class="form-select" name="rcategory_id" id="rcategory_id"  onChange="getcat_id(this.value);" required>
<option selected="">Select Menu</option>
<? 
$sql=mysqli_query($conn,"select * from  category where status = '1' ORDER BY sorting_order asc"); 
while($row=mysqli_fetch_array($sql))
{
?>
<option value="<?=$row['category_name']?>" <? if($row['category_name'] == $rcategory_id) { ?>selected<? } ?> ><? echo stripslashes($row['category_name']);?></option>
<?
}
?>
</select>
</div>
</div> <? } ?>
<div class="col-md-6">
<label for="inputMenu" class="form-label"><? if($_POST['act']=='menu') {echo "Main Menu"; } else { echo "Category Name"; } ?></label>
<input type="text" class="form-control" id="category_name" name="category_name" value="<?=$category_name; ?>" placeholder="Menu" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>



<div class="col-md-6">
<label for="inputLastName" class="form-label">Image</label>

<input class="form-control" type="file" id="formFile" name="image">
<span style="font-size:14px; color:#FF0000">(Kindly choose image dimension 1400px * 450px)</span>
<? if($image_upath !='') { if(file_exists('uploads/category-images/400-'.$image_upath)) { $thumb_img_src1 = 'uploads/category-images/400-'.$image_upath; } else { $thumb_img_src1 = 'uploads/category-images/'.$image_upath; } ?>
<img src="<?=$thumb_img_src1?>" style="max-height:100px;max-width:100px;">
<? } ?>
</div>

<div class="col-6">
<label for="inputAddress" class="form-label">Meta Title</label>
<textarea class="form-control" id="inputAddress" placeholder="Meta Title..." rows="2" name="meta_title"><?=$meta_title; ?></textarea>
</div>
<div class="col-6">
<label for="inputAddress" class="form-label">Meta Description</label>
<textarea class="form-control" id="inputAddress" placeholder="Meta Description..." rows="2" name="meta_description"><?=$meta_description; ?></textarea>
</div>
<div class="col-6">
<label for="inputAddress" class="form-label">Meta Keywords</label>
<textarea class="form-control" id="inputAddress" placeholder="Meta Keywords..." rows="2" name="meta_keywords"><?=$meta_keywords; ?></textarea>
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
<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>
<? } ?>



<?
if($_POST['act']=='department') 
{ 

if($ID !='0') {
$select_variant=mysqli_query($conn,"select * from department where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_variant);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">


<div class="col-md-6">
<label for="inputMenu" class="form-label">Department Name</label>
<input type="text" class="form-control" id="department_name" name="department_name" value="<?=$department_name; ?>" placeholder="Department Name" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label">Image</label>

<input class="form-control" type="file" id="formFile" name="image">
<span style="font-size:14px; color:#FF0000">(Kindly choose image dimension 1400px * 450px)</span>
<? if($image_upath !='') { if(file_exists('uploads/category-images/400-'.$image_upath)) { $thumb_img_src1 = 'uploads/category-images/400-'.$image_upath; } else { $thumb_img_src1 = 'uploads/category-images/'.$image_upath; } ?>
<img src="<?=$thumb_img_src1?>" style="max-height:100px;max-width:100px;">
<? } ?>
</div>

<div class="col-6">
<label for="inputAddress" class="form-label">Meta Title</label>
<textarea class="form-control" id="inputAddress" placeholder="Meta Title..." rows="2" name="meta_title"><?=$meta_title; ?></textarea>
</div>
<div class="col-6">
<label for="inputAddress" class="form-label">Meta Description</label>
<textarea class="form-control" id="inputAddress" placeholder="Meta Description..." rows="2" name="meta_description"><?=$meta_description; ?></textarea>
</div>
<div class="col-6">
<label for="inputAddress" class="form-label">Meta Keywords</label>
<textarea class="form-control" id="inputAddress" placeholder="Meta Keywords..." rows="2" name="meta_keywords"><?=$meta_keywords; ?></textarea>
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
<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>
<? } ?>

<?
if($_POST['act']=='year') 
{ 

if($ID !='0') {
$select_year=mysqli_query($conn,"select * from year where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_year);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">


<div class="col-md-6">
<label for="inputMenu" class="form-label">Year</label>
<input type="text" class="form-control" id="year" name="year" value="<?=$year; ?>" placeholder="Year(Ex:2010" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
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
<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>
<? } ?>

<?
if($_POST['act']=='banner') 
{ 

if($ID !='0') {
$select_variant=mysqli_query($conn,"select * from banner where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_variant);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">


<div class="col-md-6">
<label for="inputMenu" class="form-label">Url</label>
<input type="text" class="form-control" id="url" name="url" value="<?=$url; ?>" placeholder="Value" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Priority</label>
<input type="text" class="form-control" id="sorting_order" name="sorting_order" value="<?=$sorting_order; ?>" placeholder="Value" required>

</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label">Image</label>

<input class="form-control" type="file" id="formFile" name="image">
<span style="font-size:14px; color:#FF0000">(Kindly choose image dimension 1600px * 300px)</span>
<? if($image_upath !='') { if(file_exists('uploads/banner-images/400-'.$image_upath)) { $thumb_img_src1 = 'uploads/banner-images/400-'.$image_upath; } else { $thumb_img_src1 = 'uploads/banner-images/'.$image_upath; } ?>
<img src="<?=$thumb_img_src1?>" style="max-height:100px;max-width:100px;">
<? } ?>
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
<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } ?>

<?
if($_POST['act']=='shipping') 
{ 


if($ID !='0') {
$select_shipping=mysqli_query($conn,"select * from shipping_cost where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_shipping);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">


<div class="col-md-6">
<label for="inputMenu" class="form-label">Pincode</label>
<input type="text" class="form-control" id="pincode" name="pincode" value="<?=$pincode; ?>" placeholder="Pincode" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>

<div class="col-md-6">
<label for="inputMenu" class="form-label">Area</label>
<input type="text" class="form-control" id="area" name="area" value="<?=$area; ?>" placeholder="Area" required>

</div>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Shipping Amount</label>
<input type="text" class="form-control" id="shipping_amount" name="shipping_amount" value="<?=$shipping_amount; ?>" placeholder="Price" required>

</div>
<div class="col-6">
<label for="inputAddress" class="form-label">Notes</label>
<textarea class="form-control" id="inputAddress" placeholder="Notes..." rows="2" name="notes"><?=$notes; ?></textarea>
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
<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } if($_POST['act']=='pincode') 
{ 



if($ID !='0') {
$select_pincode=mysqli_query($conn,"select * from shipping_cost where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_pincode);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-6">
<label for="inputMenu" class="form-label">State</label>
<input type="text" class="form-control" id="state" name="state" value="<?=$state; ?>" placeholder="State" required>
<input type="hidden" class="form-control" name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Amount</label>
<input type="text" class="form-control" id="amount" name="amount" value="<?=$amount; ?>" placeholder="Amount" required>
</div>

<div class="col-12">

<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } if($_POST['act']=='limit') 
{ 

if($ID !='0') {
$select_shiplimit=mysqli_query($conn,"select * from shipping_limit where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_shiplimit);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-12">
<label for="inputMenu" class="form-label"><b><?=$type; ?></b></label>
<input type="hidden" class="form-control" id="type" name="type" value="<?=$type; ?>" placeholder="Type" required>
</div>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Min Amount</label>
<input type="text" class="form-control" id="min_amount" name="min_amount" value="<?=$min_amount; ?>" placeholder="Min Amount" required>
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Max Amount</label>
<input type="text" class="form-control" id="max_amount" name="max_amount" value="<?=$max_amount; ?>" placeholder="Max Amount" required>
</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>
<? } if($_POST['act']=='color') 
{ 
if($ID !='0') {
$select_color=mysqli_query($conn,"select * from color where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_color);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}else{
	$color_code = '#000000';
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-4">
<label for="inputMenu" class="form-label">Select Color</label>
<input type="color" class="form-control" id="colorChange" name="color_code" value="<?=$color_code; ?>" placeholder="Color Name" required style="height: 40px;" >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Color Code</label>
<input type="readonly" class="form-control" id="color-code" value="<?=$color_code; ?>" required readonly>
</div>
<div class="col-md-4">
<label for="inputMenu" class="form-label">Color Name</label>
<input type="text" class="form-control" id="color" name="color" value="<?=$color; ?>" placeholder="Color Name" required >
</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>
<script>
 $('#colorChange').change(function(){
 	colors = $("#colorChange").val();
     $("#color-code").val(colors);
    });
</script>
<? }  if($_POST['act']=='variant-type') 
{ 
if($ID !='0') {
$select_variant_type=mysqli_query($conn,"select * from variant_type where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_variant_type);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">
<div class="col-md-4">
<label for="inputMenu" class="form-label">Variant Type</label>
<input type="text" class="form-control" id="type" name="type" value="<?=$type; ?>" placeholder="Variant Type" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? } ?>


