<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
$Test = $_GET['slug_url'];
$url = str_replace('-',' ',$Test);
$Pagename=basename($_SERVER['PHP_SELF']);
if($Pagename == 'blog-details.php' || $Pagename == 'casestudies-details.php'){
$pg_name= get_absolute_directory_path();
}else{
$pg_name='';
} ?>
<header id="masthead" class="header ttm-header-style-01">
           
<div id="site-header-menu" class="site-header-menu">
<div class="site-header-menu-inner ttm-stickable-header fixed-header<? if($Pagename=='casestudies-details.php') { ?> bg-pink <? } ?>">
<div class="container">
<div class="row">
<div class="col-lg-12">                             
<div class="site-navigation d-flex flex-row align-items-center justify-content-between">
<div class="site-branding ">
<a class="home-link" href="<?=$pg_name?>index.php" title="" rel="home">
<img id="logo-img" width="167" height="53" class="img-fluid" src="<?=$pg_name;?>unilogic-mist/images-mist/webimages/Unilogic-Logo.png" alt="logo-img">
</a>

</div>
<div class="d-flex flex-row">
<div class="btn-show-menu-mobile menubar menubar--squeeze">
<span class="menubar-box">
<span class="menubar-inner"></span>
</span>
</div>                                      
<nav class="main-menu menu-mobile" id="menu">
<ul class="menu">
<li class="mega-menu-item <? if($Pagename=='index.php') { ?>active<? } ?>">
<a href="<?=$pg_name?>index.php">Home</a>
</li>
<li class="mega-menu-item <? if($Pagename=='test-measurement.php' || $Pagename=='machine-vision.php') { ?>active<? } ?>">
<a href="javascript:void(0)" class="mega-menu-link">Services</a>
<ul class="mega-submenu">
<li><a href="<?=$pg_name?>test-measurement.php">Test & Measurement</a></li>
<li><a href="<?=$pg_name?>machine-vision.php">Machine Vision</a></li>
<!-- <li><a href="<?=$pg_name?>labviewconsultancy.php">LabVIEW Consultancy</a></li> -->
</ul>
</li>
<li class="mega-menu-item <? if($Pagename=='o-ring-inspection-system.php' || $Pagename=='pump-test-system.php' || $Pagename=='ev-dashboard.php' || $Pagename=='fastener-inspection-system.php' || $Pagename=='stamping-inspection-system.php' || $Pagename=='lamp-inspection-system.php' ) { ?>active<? } ?>">
<a href="javascript:void(0)" class="mega-menu-link">Products</a>
<ul class="mega-submenu">
	<? 
$select_product = mysqli_query($conn,"select * from product where status=1 order by sorting_order asc");
if(mysqli_num_rows($select_product) >> 0){
?>
<? while($rows_product = mysqli_fetch_array($select_product)){
$blog_id=$rows_product['id'];
$url=$rows_product['url'];
$title=$rows_product['title'];
$ProductSlog = str_replace(' ','-',$url);
?>  
<li><a href=<?=$url; ?> ><?=$title; ?></a></li>
<? } } ?>
</ul>
</li>
<li class="mega-menu-item <? if($Pagename=='labviewconsultancy.php') { ?>active<? } ?>">
<a href="<?=$pg_name?>labviewconsultancy.php">LabVIEW Consultancy</a>
</li>

<li class="mega-menu-item <? if($Pagename=='casestudies.php' || $Pagename=='casestudies-details.php' || $Pagename=='blog.php' || $Pagename=='blog-details.php') { ?>active<? } ?>">
<a href="<?=$pg_name?>casestudies.php" class="mega-menu-link">Knowlege Base</a>
<ul class="mega-submenu">
<li><a href="<?=$pg_name?>casestudies.php">Case Studies</a></li>
<li><a href="<?=$pg_name?>blog.php">Blogs</a></li>
</ul>
</li>
<li class="mega-menu-item <? if($Pagename=='about-us.php' || $Pagename=='career.php') { ?>active<? } ?>">
<a href="javascript:void(0)" class="mega-menu-link">Company</a>
<ul class="mega-submenu">
<li><a href="<?=$pg_name?>about-us.php">About Us</a></li>
<li><a href="<?=$pg_name?>career.php">Career</a></li>
</ul>
</li>
<li class="mega-menu-item <? if($Pagename=='contact-us.php') { ?>active<? } ?>">
<a href="<?=$pg_name?>contact-us.php">Contact Us</a>
</li>
<!-- <li class="mega-menu-item" >
	<form action="casestudies.php" method="post"><div class="search-box"> <input class="search-input-1" name="Search" type="text" placeholder="Search Products.." value=""> <i class="fa fa-search search-btn-1"></i>
</div>
</form>
</li> -->
</ul>
</nav><!-- menu end -->
</div>
</div><!-- site-navigation end-->
</div>
</div>
</div>
</div>
</div>
</header>
