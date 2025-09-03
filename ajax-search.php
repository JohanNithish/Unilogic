<?
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
include 'adminln/dilg/cnt/join.php';
include "global-values.php";
include "global-functions.php"; 
$search = $_POST['search'];

if($search!=''){
$subqry = "and  small_title like '%$search%'";


$select_casestudies = mysqli_query($conn,"select * from casestudies where status=1 $subqry order by sorting_order asc");
if(mysqli_num_rows($select_casestudies) >> 0){
?><div class="px-3 pb-3">
<div class="search-area">
<? while($rows_casestudies = mysqli_fetch_array($select_casestudies)){
$casestudies_id=$rows_casestudies['id'];
$small_title=$rows_casestudies['small_title'];
// $title=$rows_casestudies['title'];
$url=$rows_casestudies['url'];
$published_by=$rows_casestudies['published_by'];
$short_description=$rows_casestudies['short_description'];
$image1=$rows_casestudies['image1'];
$created_datetime=$rows_casestudies['created_datetime'];
$ProductSlog = str_replace(' ','-',$url);
?>


<a class="search-item" href="<?=get_absolute_url('casestudies', $ProductSlog, '')?>" >
<div class="d-flex gap-2 pt-3">
<div class="align-self-center">
<img src="adminln/uploads/<?=$image1; ?>" class="me-3" width="80px">
</div>
<div class="pl-2">
<h6 class="me-2 mb-0"><?=$small_title; ?></h6>
<p class="me-2 mb-0 blogwordswrp2"><?=$short_description; ?></p>
</div>
</div>

</a>
<?}?></div></div><?} }?>