<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
$currentTime = date('Y-m-d H:i:s');

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="keywords" content="HTML5 Template" >
<meta name="description" content="" >
<meta name="keywords" content="">
<meta name="author" content="" >
<meta name="viewport" content=" width=device-width, initial-scale=1, maximum-scale=2" >
<title>Case Studies</title>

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

<?php include"header.php" ?>
<!--Page Title-->
<div class="ttm-page-title-row"  id="counter" style="background-image: url(unilogic-mist/images-mist/webimages/about/sub-banner.jpg);background-attachment: fixed;">
<div class="ttm-page-title-row-inner">
<div class="container">
<div class="row align-items-center jus-center">
<div class="typewriter">Case Studies</div>

</div>
</div>
</div>                    
</div>

<section class="new sidebar pt-4">
    <div class="container">
        <div class="row justify-content-end">
            <div class="col-lg-4 widget-area sidebar-right widget_border">
                <aside class="widget widget-search with-title">
                    <div class="search-form search-wrapper  search-height">
                            <span class="screen-reader-text">Search for:</span>
                            <input type="search" class="input-text" onkeyup="getsearch(this.value);" placeholder="Search …" autocomplete="off" name="search">
                        <div class="btn ttm-btn ttm-btn-size-md ttm-btn-shape-square ttm-btn-style-fill ttm-btn-color-skincolor search-icon" ><i class="fa fa-search text-white" aria-hidden="true"></i></div>

                        <div id="result" class="search-dropdown w-100">


                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>

<? 
$select_casestudies = mysqli_query($conn,"select * from casestudies where status=1 $subQry order by sorting_order asc");
if(mysqli_num_rows($select_casestudies) >> 0){
?>
<section class=" grid-section clearfix">
<div class="container">
<div class="row">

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
<div class="ttm-box-col-wrapper col-lg-4 col-md-6">
<!--featured-imagebox-blog-->
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
    <a href="<?=get_absolute_url('casestudies', $ProductSlog,'')?>">
    <img class="img-fluid" src="adminln/uploads/<?=$image1; ?>" alt="image"> 
    </a>
</div>
<div class="featured-content">
<div class="ttm-box-post-date">

</div>
<div class="post-meta">
</div>
<div class="featured-title">
<h3><a href="<?=get_absolute_url('casestudies', $ProductSlog, '')?>" tabindex="0" class="blogwordswrp"> <?=$small_title; ?></a>
</h3>
</div>

<div class="entry-content">
<p class="blogwordswrp1"><?=$short_description; ?></p>
</div>
<!-- <div class="ttm-postbox-desc-footer">
<a class="ttm-btn ttm-btn-size-md ttm-btn-shape-squar ttm-btn-style-border ttm-icon-btn-right ttm-btn-color-darkgrey" href="<?=get_absolute_url('casestudies', $ProductSlog, '')?>" tabindex="0">Read More</a>
</div> -->
<div class="ttm-postbox-desc-footer text-center padd">
<a class="ttm-btn ttm-btn-size-md ttm-btn-shape-squar ttm-btn-style-border ttm-icon-btn-right ttm-btn-color-darkgrey" href="<?=get_absolute_url('casestudies', $ProductSlog, '')?>" tabindex="0">Read More</a>
</div>
</div>
</div><!--featured-imagebox-post end-->
</div>

<? } ?>

</div>
</div>
</section><? }else { echo "<h1 class='norecord-title'></h1>"; } ?>
<?php include "model.php" ?>
<? include "footer.php" ?>

<a id="totop" href="#top">
<i class="fa fa-angle-up"></i>
</a>

</div>

<script src="unilogic-mist/file-mist/js/jquery.min.js"></script>
<script src="unilogic-mist/file-mist/js/jquery-migrate-1.4.1.min.js"></script>
<script src="unilogic-mist/file-mist/js/bootstrap.min.js"></script>     
<script src="unilogic-mist/file-mist/js/slick.min.js"></script>
<script src="unilogic-mist/file-mist/js/main.js"></script>
<script src="unilogic-mist/file-mist/js/revolution/js/slider.js"></script>
<script  src='unilogic-mist/file-mist/js/revolution/js/revolution.tools.min.js'></script>
<script  src='unilogic-mist/file-mist/js/revolution/js/rs6.min.js'></script>
<script>
function getsearch(val){
ValLength = val.length;
if(ValLength >=2){
$.ajax({
url: "ajax-search.php", 
type: "POST",
data: { search: val},
success: function(result){
$("#result").html(result);
}});
}else{
$("#result").html('');
}
}

</script>
</body>
</html>
