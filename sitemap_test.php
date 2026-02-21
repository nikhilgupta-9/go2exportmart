<?php include_once 'header.php';?>

<main class="main"> 

<div class="container pt-5">
<div class="row">
<div class="col-lg-9">
<div class="row">
<div class="col-lg-12 col-12">

<div class="row">
 <div class="col-lg-12">
  <div class="market-area">
<ul>
<?php 
$pages = db_query("select * from tbl_site_pages where site_pages_status='Active' order by site_pages_order_by");
while($row=mysqli_fetch_array($pages)){
if($row['site_pages_link']=="latest-updates"){?> 
<li><a href="<?=$site_url?>/<?=$row['site_pages_link']?>1.html"><?=$row['site_pages_name']?></a></li>
<?php }else{?>
<li><a href="<?=$site_url?>/<?=$row['site_pages_link']?>.html"><?=$row['site_pages_name']?></a></li>
<?php }}?>

<?php
$categories = db_query("select * from tbl_category where category_status='Active' and category_parent_id='0'");
while($cat=mysqli_fetch_array($categories)){?>

<li><a href="<?=$site_url?>/<?=$cat['category_url']?>.html"><?=$cat['category_name']?></a></li>    

<?php 
$subcategories = db_query("select * from tbl_category where category_status='Active' and category_parent_id='$cat[category_id]'");
while($subcat=mysqli_fetch_array($subcategories)){?>
<li><a href="<?=$site_url?>/<?=$subcat['category_url']?>.html"><?=$subcat['category_name']?></a></li> 
<?php }}?>

</ul>  
    
  </div>     
 </div>    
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