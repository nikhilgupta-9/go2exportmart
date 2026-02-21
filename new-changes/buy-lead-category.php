<?php include_once 'header.php';?>

<?php
$category = mysqli_fetch_array(db_query("select * from tbl_category where category_url='$_REQUEST[finalcat_url]' "));
?>
<div class="gray py-3">
<div class="container">
<div class="row">
<div class="colxl-12 col-lg-12 col-md-12">
<nav aria-label="breadcrumb">
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="<?=$site_url?>">Home</a></li>
<li class="breadcrumb-item"><a href="<?=$site_url?>/our-products.html">Industries</a></li>
<li class="breadcrumb-item active" aria-current="page"><?=$category['category_name']?></li>
</ol>
</nav>
</div>
</div>
</div>
</div>




<section class="space gray"  >
<div class="container">
 <div class="row">
<div class="colxl-4 col-lg-4 col-md-12">
 <select name="finalcat_id" id="finalcat_id" class="form-control" onChange="getBuyLeadsByFinal(this.value);">
  <option value="All">-- Show All --</option>   
 <?php
  $finalcats = db_query("select * from tbl_category where category_is_product='Yes'");
 while($row=mysqli_fetch_array($finalcats)){?>
  <option value="<?=$row['category_url']?>" <?php if($row['category_id']==$category['category_id']){?> selected <?php }?> ><?=$row['category_name']?></option>
 <?php }?>
 </select>   
    </div>
     
<div class="colxl-4 col-lg-4 col-md-12 text-center">
<?php 
$start = intval($start);
$pagesize = intval($pagesize)==0?$pagesize=10:$pagesize;
$query = "select * from tbl_offers where status='Active' and finalcat_id='$category[category_id]' limit $start, $pagesize ";
$pager = new midas_pager_sql($query, $pagesize, $start);
if($pager->total_records){
 $offers = db_query($query);
}
if(mysqli_num_rows($offers)>0){?> 

<? if($pager->total_records!=0) {?>    
<? $pager->show_displaying()?>   

     </div>
<div class="colxl-4 col-lg-4 col-md-12 text-end">
Records Per Page:
<?=pagesize_dropdown('pagesize', $pagesize);?>
<?php
}
?>
     </div>
     
</div>
<div class="row justify-content-center">
<div class="col-lg-7 col-md-10 text-center">
<div class="sec-heading center">
<h2 class="text-dark ft-bold">
LATEST BUY LEADS OFFER</h2>
<h3 class="text-dark ft-medium mb-4"> Buy Leads in <?=$category['category_name']?></h3>
 
</div>
</div>
</div> 

<div class="row head">
<div class="col">
Image    
</div>
<div class="col">
Product Name 
    
</div>
<div class="col">
Location
    
</div>
<div class="col">
Quantity Required
    
</div>
<div class="col">
Status
</div>
<div class="col">
    
</div>
</div>
<?php 
while($row=mysqli_fetch_array($offers)){
$img = db_scalar("select category_image_name from tbl_category where category_id='$row[finalcat_id]'");    
$offer_title = wordLimit($row['offer_title'],25);    
?> 
<div class="row body">
<div class="col">
 <img src="<?=$site_url?>/uploaded_files/<?=$img?>" alt="<?=$offer_title?>" width="50px">   
    
</div>
<div class="col">
<?=$offer_title?>
    
</div>
<div class="col">
<?=$row['country']?>
    
</div>
<div class="col">
<?=$row['qty']?>
 <?=$row['unit']?>   
</div>
<div class="col">
<?=$row['status']?>
</div>
<div class="col">
<a hhref="javascript:void(0);" title="Join Deal" onClick="joinDeal('<?=$row[id]?>');" class="btn btn-danger">Join this Deal</a>   
    
</div>
</div>
<?php }?>
    
<div class="row">
 <div class="col-lg-12 mb-3">
<?php $pager->show_pager();?>
</div>
<?php }else{?>
 <h4>No Record Found...!</h4>
<?php }?>       
</div>    
</div>
</section>
	


<?php include_once 'footer.php';?>