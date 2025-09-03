<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
$Test = $_GET['slug_url'];
$url = str_replace('-',' ',$Test);

$select_product_id=mysqli_query($conn,"select * from blogs where url='$url'"); 

if(mysqli_num_rows($select_product_id) == 0){
header('location:'.get_absolute_url('page', '404.php', ''));
    
}

$rows_Blog=mysqli_fetch_array($select_product_id);
$published_by = $rows_Blog['published_by'];
$created_datetime = $rows_Blog['created_datetime'];
$maintitle = $rows_Blog['title'];

$content = $rows_Blog['content'];

$image2=$rows_Blog['image2'];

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
<title>Blog Details</title>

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

<div class="ttm-page-title-row"  id="counter" style="background-image: url(<?=get_absolute_directory_path()?>unilogic-mist/images-mist/webimages/about/sub-banner.jpg);background-attachment: fixed;">
<div class="ttm-page-title-row-inner">
<div class="container">
<div class="row align-items-center jus-center">
<div class="typewriter"><?=$maintitle; ?></div>

</div>
</div>
</div>                    
</div>

<div class="sidebar ttm-sidebar-right ttm-bgcolor-white overflow-hidden clearfix blog-detail pt-5" id="counter">
<div class="container">
<div class="row">
<div class="col-lg-12">
<article class="post ttm-blog-single clearfix">
<div class="ttm-blog-single-content">
<h2 class="entry-title"><?=$maintitle; ?></h2>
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
