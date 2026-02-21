<div class="sidebar-wrapper" data-sticky-sidebar-options='{"offsetTop": 72}'>
<div class="widget widget-categories">
<h4 class="widget-title">Other Pages </h4>

<ul class="list">
<?php
$pages = db_query("select * from tbl_site_pages where 1 and site_pages_status='Active' and site_pages_id!='$page[site_pages_id]' order by site_pages_order_by asc");
while($page=mysqli_fetch_array($pages)){
if($page['site_pages_link']=="our-products"){?>
 <li><a href="<?=$our_prd_url?>"><?=$page['site_pages_name']?></a></li>
<?php }else{?>
 <li><a href="<?=$site_url?>/<?=$page['site_pages_link']?>.html"><?=$page['site_pages_name']?></a></li>
<?php }}?>
</ul>
</div> 

</div> 