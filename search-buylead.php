<?php include_once 'header.php';?>
<?php $search_keyword = $_REQUEST['search_keyword']; ?>

<main class="main">

<div class="container">
<nav aria-label="breadcrumb" class="breadcrumb-nav">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="<?=$site_url?>"><i class="icon-home"></i></a></li>
<li class="breadcrumb-item active" aria-current="page"><?=$search_keyword?></li>
</ol>
</nav>
<div class="wishlist-title">
<h2 class="p-2">"<?=$search_keyword?>" Buy Leads</h2>
</div>
<div class="wishlist-table-container">
<?php 
$key = '%'.$search_keyword.'%';
$query = "select * from tbl_offers where status='Active' and offer_title like ?";
$resStatement = mysqli_prepare($GLOBALS['dbcon'],$query);
mysqli_stmt_bind_param($resStatement,'s',$key);
mysqli_stmt_execute($resStatement);
$offers = mysqli_stmt_get_result($resStatement);
if(mysqli_num_rows($offers)>0){?> 
<table class="table table-wishlist mb-0">
<thead>
<tr>
<th class="thumbnail-col"></th>
<th class="product-col">Title</th>
<th class="price-col">Quantity</th>
<th class="status-col">Location</th>
<th class="status-col">Status</th>
<th class="action-col">Actions</th>
</tr>
</thead>
<tbody>
<?php 
while($row=mysqli_fetch_array($offers)){
$img = db_scalar("select category_image_name from tbl_category where category_id='$row[finalcat_id]'");    
$offer_title = wordLimit($row['offer_title'],25);    
?> 
<tr class="product-row">
<td>
<figure class="product-image-container">
<a class="product-image">
<img src="<?=$site_url?>/uploaded_files/<?=$img?>" alt="<?=$row['offer_title']?>" width="100">
</a>
</figure>
</td>
<td>
<h5 class="product-title">
<a href="<?=$site_url?>/offer/<?=$row['url']?>.html"> <?=$offer_title?> </a>
</h5>
</td>
<td class="price-box"><?=$row['qty']?>/<?=$row['unit']?></td>
<td>
<span class="stock-status">India</span>
</td>
<td>
<span class="stock-status"><?=$row['status']?></span>
</td>
<td class="action"><a href="javascript:void(0);" class="btn mt-1 mt-md-0" title="Join Deal" onClick="joinDeal('<?=$row[id]?>');"> Join Deal</a>
</td>
</tr>
<?php }?>
</tbody>
</table>
<?php }else{?>
 <h4>No Record Found...!</h4>
<?php }?>    
</div> 
</div> 
</main> 

<?php include_once 'footer.php';?>