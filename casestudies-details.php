<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
$Test = $_GET['slug_url'];
$url = str_replace('-',' ',$Test);

$select_product_id=mysqli_query($conn,"select * from casestudies where url='$url'"); 

if(mysqli_num_rows($select_product_id) == 0){
header('location:'.get_absolute_url('page', '404.php', ''));
    
}

$rows_Blog=mysqli_fetch_array($select_product_id);
$published_by = $rows_Blog['published_by'];
$created_datetime = $rows_Blog['created_datetime'];
$maintitle = $rows_Blog['title'];

$content = $rows_Blog['content'];

$image2=$rows_Blog['image2'];
$image3=$rows_Blog['image3'];
$image4=$rows_Blog['image4'];
$image5=$rows_Blog['image5'];
$image6=$rows_Blog['image6'];
$image7=$rows_Blog['image7'];
$image8=$rows_Blog['image8'];
$image9=$rows_Blog['image9'];
$image10=$rows_Blog['image10'];
$image11=$rows_Blog['image11'];
$youtube_url=$rows_Blog['youtube_url'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="keywords" content="" >
<meta name="description" content="" >

<meta name="author" content="" >
<meta name="viewport" content=" width=device-width, initial-scale=1, maximum-scale=2" >
<title>Case Studies</title>

<link rel="shortcut icon" href="<?=get_absolute_directory_path()?>unilogic-mist/images-mist/webimages/favicon.png" >
<link rel="stylesheet" type="text/css" href="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/css/animate.css">
<link rel="stylesheet" type="text/css" href="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/css/flaticon.css">
<link rel="stylesheet" type="text/css" href="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/css/magnific-popup.css">
<link rel="stylesheet" type="text/css" href="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/css/font-awesome.css">
<link rel="stylesheet" type="text/css" href="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/css/themify-icons.css">
<link rel="stylesheet" type="text/css" href="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/css/slick.css">
<link rel="stylesheet" type="text/css" href="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/css/shortcodes.css">
<link rel="stylesheet" type="text/css" href="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/css/main.css">
<link rel="stylesheet" type="text/css" href="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/css/megamenu.css">
<link rel="stylesheet" type="text/css" href="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/css/responsive.css">
<link rel='stylesheet' id='rs-plugin-settings-css' href="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/css/revolution/css/rs6.css"> 

</head>

<body>
<div class="page ttm-bgcolor-grey">
<?php include "header.php" ?>

<div class="sidebar ttm-sidebar-right ttm-bgcolor-white overflow-hidden clearfix blog-detail blog-padding" id="counter">
<div class="container">

<div class="row">


<div class="col-lg-7">

<article class="post ttm-blog-single clearfix">

<div class="ttm-blog-single-content">
<div class="ttm-post-entry-header">
</div>

<h2 class="entry-title"><?=$maintitle; ?></h2>

<div class="col-lg-12 disp-b">




<div class="slick_slider"  data-slick='{"slidesToShow": 1, "slidesToScroll": 1, "arrows":true, "autoplay":true, "infinite":true,"dots":true,  "responsive": [{"breakpoint":992,"settings":{"slidesToShow": 1}}, {"breakpoint":540,"settings":{"slidesToShow": 1}}]}'>


<? if($image2 !=''){ ?>


<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image2; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image2; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? }if($image3 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image3; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image3; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? }if($image4 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image4; ?>" class="popup_link">
<img class="img-fluid" src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image4; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image5 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image5; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image5; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image6 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image6; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image6; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image7 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image7; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image7; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image8 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image8; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image8; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image9 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image9; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image9; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image10 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image10; ?>" class="popup_link">
<img class="img-fluid" src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image10; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image11 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image11; ?>" class="popup_link">
<img class="img-fluid" src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image11; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? }?>
</div>
</div>

<div class="entry-content">
<div class="ttm-box-desc-text">

<p>
<?=$content; ?>
</p>

</div>
</div>
</div>                              
</article>
</div>
<div class="col-lg-5 sidebar-right widget_border">

<div class="row">
<div class="col-lg-12 disp-n">




<div class="slick_slider"  data-slick='{"slidesToShow": 1, "slidesToScroll": 1, "arrows":true, "autoplay":true, "infinite":true,"dots":true,  "responsive": [{"breakpoint":992,"settings":{"slidesToShow": 1}}, {"breakpoint":540,"settings":{"slidesToShow": 1}}]}'>


<? if($image2 !=''){ ?>


<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image2; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image2; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? }if($image3 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image3; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image3; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? }if($image4 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image4; ?>" class="popup_link">
<img class="img-fluid" src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image4; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image5 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image5; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image5; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image6 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image6; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image6; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image7 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image7; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image7; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image8 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image8; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image8; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image9 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image9; ?>" class="popup_link">
<img class="img-fluid"  src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image9; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image10 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image10; ?>" class="popup_link">
<img class="img-fluid" src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image10; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? } if($image11 !=''){ ?>

<div class="ttm_single_image-wrapper ttm-box-col-wrapper col-lg-12">
<div class="featured-imagebox featured-imagebox-post style1">
<div class="featured-thumbnail"> 
<a href="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image11; ?>" class="popup_link">
<img class="img-fluid" src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image11; ?>" alt="image"> </a>
</div>
</div>
</div> 
<? }?>
</div>
</div>
</div>

<section class="video-section">

<div class="col-lg-12 mb-3">
<?php if (!empty($youtube_url)) { ?>
<iframe width="100%" height="350px" src="https://www.youtube.com/embed/<?=$youtube_url?>">
</iframe>
<?php } else { ?>
<?php } ?>
</div>
</section>


<aside class="widget widget-recent-post with-title">
<h3 class="widget-title">Recent Posts</h3>
<ul class="widget-post ttm-recent-post-list">
<? 
$select_blog = mysqli_query($conn,"select * from casestudies where status=1 and url !='$url' order by id desc limit 4");
if(mysqli_num_rows($select_blog) >> 0){
while($rows_blog = mysqli_fetch_array($select_blog)){
$blog_id=$rows_blog['id'];
$title=$rows_blog['title'];
$url=$rows_blog['url'];
$published_by=$rows_blog['published_by'];
$short_description=$rows_blog['short_description'];
$image1=$rows_blog['image1'];
$created_datetime=$rows_blog['created_datetime'];
$ProductSlog = str_replace(' ','-',$url);
?>  
<li>
<a href="<?=get_absolute_url('blog', $ProductSlog, '')?>"><img width="150" height="150" src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image1; ?>" class="img-fluid" alt="post-img"></a>
<div class="post-detail">

<a href="<?=get_absolute_url('blog', $ProductSlog, '')?>"><?=$title; ?></a>
</div>
</li>
<? } } ?>
</ul>
</aside>
</div>
</div><!-- row end -->
</div>
</div>
</div>
<?php include "model.php" ?>
<?php include "footer.php" ?>

<a id="totop" href="#top">
<i class="fa fa-angle-up"></i>
</a>


</div>

<script src="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/js/jquery.min.js"></script>
<script src="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/js/jquery-migrate-1.4.1.min.js"></script>
<script src="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/js/bootstrap.min.js"></script>     
<script src="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/js/slick.min.js"></script>

<script src="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/js/main.js"></script>
<script src="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/js/revolution/js/slider.js"></script>
<script  src="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/js/revolution/js/revolution.tools.min.js"></script>
<script  src="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/js/revolution/js/rs6.min.js"></script>
<script  src="<?=get_absolute_directory_path()?>unilogic-mist/file-mist/js/magnific-popup.js"></script>

<script type="text/javascript">
// Magnific-popup for ZOOM after click current image
$(".popup_link").magnificPopup({
type: "image",
width: 800, 
height: 800, 
gallery: {
enabled: true,
tCounter: "%curr% of %total%"
},
removalDelay: 300,
mainClass: "mfp-fade"
});

// Modify checked preview
$(".popup_link").on("click", function() {
$(".popup_link").removeClass("checked");
$(this).addClass("checked");
});

</script>
<script type="text/javascript">

</script>
</body>
</html>
