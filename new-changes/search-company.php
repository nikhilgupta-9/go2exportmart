<?php include_once 'header.php';?>
<?php $search_keyword = $_REQUEST['search_keyword']; ?>

<main class="main">

<div class="container">
<nav aria-label="breadcrumb" class="breadcrumb-nav">
<ol class="breadcrumb">
<li class="breadcrumb-item">
<a href="<?=$site_url?>">
<i class="icon-home"></i>
</a>
</li>
<li class="breadcrumb-item active" aria-current="page"><?=$search_keyword?></li>
</ol>
</nav>

<?php 

$key = '%'.$search_keyword.'%';
$query = "select * from tbl_companies where comp_status='Active' and comp_name like ?";
$resStatement = mysqli_prepare($GLOBALS['dbcon'],$query);
mysqli_stmt_bind_param($resStatement,'s',$key);
mysqli_stmt_execute($resStatement);
$companies = mysqli_stmt_get_result($resStatement);
if(mysqli_num_rows($companies)>0){?>
<div class="row">
<?php 
while($row=mysqli_fetch_array($companies)){?>
<div class="col-lg-6 order-lg-1">
<div class="row pb-4">
<div class="col-sm-12 col-12 product-default left-details product-list mb-2" style="box-shadow: inset -4px 0px 16px -10px;
    padding: 10px">
<figure style="max-width: 150px;">
<a href="#">
<img src="<?=$site_url?>/company_logo/<?=$row['comp_logo']?>" width="250" height="250" alt="<?=$row['comp_name']?>" />
</a>
</figure>
<div class="product-details">
<div class="category-list">
<a href="#" class="product-category">category</a>
</div>
<h3 class="product-title">
<a href="#"><?=$row['comp_name']   ?></a>
</h3>
<p><?=wordLimit(strip_tags($row['comp_profile']),120)?></p>
<div class="product-action">

<a href="#" class="btn-quickview" title="Visit Website">
<i class="fas fa-external-link-alt"></i>
</a>
<a href="#" class="btn-quickview" title="Show Products">
<i class="fas fa-external-link-alt"></i>
</a>
<a href="#" class="btn-quickview" title="whatsapp">
<i class="fas fa-external-link-alt"></i>
</a>
<a href="#" class="btn-quickview" title="Email">
<i class="fas fa-external-link-alt"></i>
</a>
<a href="#" class="btn-icon btn-add-cart product-type-simple">
<i class="icon-shopping-cart"></i>
<span>Enquiry Now</span>
</a>
</div>
</div>
<!-- End .product-details -->
</div>
</div>
</div>
<?php }?>
    
</div>
<?php }else{?>
  <h4>No Record Found...!</h4>
<?php }?>    
</div>

<div class="mb-4"></div>
</main>

<?php include_once 'footer.php';?>