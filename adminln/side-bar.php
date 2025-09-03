<?
$Pagename=basename($_SERVER['PHP_SELF']); 
?>

<div class="sidebar-wrapper" data-simplebar="true">
<div class="sidebar-header">
<div style="margin: 0 auto;">
<a href="#">	<img src="assets/images/Our/logo-1.png" style="width: 100px;"></a>
</div>

<!-- <div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
</div> -->
</div>
<!--navigation-->
<ul class="metismenu" id="menu">
<!-- <li class="<? if($Pagename=='home.php') { ?>mm-active<? } ?>">
<a href="home.php">
<div class="parent-icon"><i class='bx bx-home-circle'></i>
</div>
<div class="menu-title">Dashboard</div>
</a>
</li> -->







<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-layout"></i>
</div>
<div class="menu-title">Case Study</div>
</a>
<ul>
<li class="<? if($Pagename=='add-casestudies.php') { ?>mm-active<? } ?>"> <a href="add-casestudies.php"><i class="bx bx-right-arrow-alt"></i>Add Case Study</a>
</li>
<li class="<? if($Pagename=='list-casestudies.php') { ?>mm-active<? } ?>"> <a href="list-casestudies.php"><i class="bx bx-right-arrow-alt"></i>List Case Study</a>
</li> 
</ul>
</li>
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-layout"></i>
</div>
<div class="menu-title">Blogs</div>
</a>
<ul>
<li class="<? if($Pagename=='add-blog.php') { ?>mm-active<? } ?>"> <a href="add-blog.php"><i class="bx bx-right-arrow-alt"></i>Add Blog</a>
</li>
<li class="<? if($Pagename=='list-blog.php') { ?>mm-active<? } ?>"> <a href="list-blog.php"><i class="bx bx-right-arrow-alt"></i>List Blog</a>
</li> 
</ul>
</li>	

<li class="<? if($Pagename=='add-product.php') { ?>mm-active<? } ?>">
<a href="add-product.php">
<div class="parent-icon"><i class="lni lni-inbox"></i>
</div>
<div class="menu-title">Products</div>
</a>
</li>		

<li class="<? if($Pagename=='add-clients.php') { ?>mm-active<? } ?>">
<a href="add-clients.php">
<div class="parent-icon"><i class="lni lni-user"></i>
</div>
<div class="menu-title">Clients</div>
</a>
</li>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-user"></i>
</div>
<div class="menu-title">Career</div>
</a>
<ul>
<li class="<? if($Pagename=='add-role.php') { ?>mm-active<? } ?>"> <a href="add-role.php"><i class="bx bx-right-arrow-alt"></i>Add Role</a>
</li>
<li class="<? if($Pagename=='list-role.php') { ?>mm-active<? } ?>"> <a href="list-role.php"><i class="bx bx-right-arrow-alt"></i>List Role</a>
</li>
<li class="<? if($Pagename=='list-register.php') { ?>mm-active<? } ?>"> <a href="list-register.php"><i class="bx bx-right-arrow-alt"></i>Enquiries</a>
</li> 
</ul>
</li>	

<li class="<? if($Pagename=='change-password.php') { ?>mm-active<? } ?>">
<a href="change-password.php">
<div class="parent-icon"><i class="lni lni-keyword-research"></i>
</div>
<div class="menu-title">Change Password</div>
</a>
</li>

<li>
<a href="logout.php">
<div class="parent-icon"><i class="fadeIn animated bx bx-log-out"></i>
</div>
<div class="menu-title">Logout</div>
</a>
</li>
</ul>
<!--end navigation-->
</div>