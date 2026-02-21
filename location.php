<?php include_once 'header.php';?>

<main class="main">
<nav aria-label="breadcrumb" class="breadcrumb-nav">
<div class="container">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="<?=$site_url?>"><i class="icon-home"></i></a></li>
<li class="breadcrumb-item active" aria-current="page">Locations</li>
</ol>
</div><!-- End .container -->
</nav>

<div class="container">
<div class="row">
<div class="col-lg-9">
<div class="row">
<div class="col-lg-12">
<div class="market-area-heading">
  <h1>Locations</h1>
  
</div>
<div class="market-area">
<?php 
$marketplace_state_data=db_query("select * from tbl_marketplace where category_status='Active' and category_parent_id='0' order by category_order_by");
while($marketplace_state=mysqli_fetch_array($marketplace_state_data)){
$check_subcat=db_scalar("select COUNT(category_id) from tbl_marketplace where category_parent_id='$marketplace_state[category_id]'");
?>  
<h4><a href="<?=$site_url?>/<?=$marketplace_state['category_url']?>/"><?=$marketplace_state['category_name']?></a></h4>
<?php 
if($check_subcat>0){
$marketplace_district_data=db_query("select * from tbl_marketplace where category_status='Active' and category_parent_id='$marketplace_state[category_id]'"); 
 ?>
       <ul>
<?php 
while($marketplace_district=mysqli_fetch_array($marketplace_district_data)){

 ?>         
    <li><a href="<?=$site_url?>/<?=$marketplace_district['category_url']?>/"><?=$marketplace_district['category_name']?></a></li>

<?php } ?>      
       </ul>

<?php }} ?>

   </div>  


         </div>
</div>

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