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


$select_blog = mysqli_query($conn,"select * from blogs where status=1 $subqry order by sorting_order asc");
if(mysqli_num_rows($select_blog) >> 0){
?><div class="px-3 pb-3">
<div class="search-area">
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


<a class="search-item" href="<?=get_absolute_url('blog', $ProductSlog, '')?>" >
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