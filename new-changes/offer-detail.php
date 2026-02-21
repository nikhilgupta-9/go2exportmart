<?php include_once 'header.php';?>

<?php 
$offer_data = db_query("select * from tbl_offers where url='$_REQUEST[offer_url]'");
$offer = mysqli_fetch_array($offer_data);
$img = db_scalar("select category_image_name from tbl_category where category_id='$offer[finalcat_id]'");
?>

<main class="main">
<nav aria-label="breadcrumb" class="breadcrumb-nav">
<div class="container">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="<?=$site_url?>"><i class="icon-home"></i></a></li>
<li class="breadcrumb-item active" aria-current="page"><?=$offer['offer_title']?></li>
</ol>
</div><!-- End .container -->
</nav>

<div class="container">
<div class="row">
<div class="col-lg-9">
<article class="post single">
<div class="post-media">
<img src="<?=$site_url?>/uploaded_files/<?=$img?>" alt="<?=$offer['offer_title']?>" title="<?=$offer['offer_title']?>">
</div><!-- End .post-media -->

<div class="post-body">
<h2 class="post-title"><?=$offer['offer_title']?></h2> 
<hr class="mt-2 mb-1">

<div class="post-content">
<?=$offer['description']?>
</div> 

</div> 
</article> 


    </div> 

<div class="sidebar-toggle custom-sidebar-toggle">
<i class="fas fa-sliders-h"></i>
</div>
<div class="sidebar-overlay"></div>
<aside class="sidebar mobile-sidebar col-lg-3">
<?php include_once 'sidebar.php';?>
</aside> 
</div> 
</div> 
</main> 

<?php include_once 'footer.php';?>