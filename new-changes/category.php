<?php include_once 'header.php';?>
<?php 
$cat_data = db_query("select * from tbl_category where category_url='$_REQUEST[cat_name]'");
$cat = mysqli_fetch_array($cat_data);
?>
<?php if($cat['category_is_product']=="No"){?>
<div class="gray py-3">
    <div class="container">
        <div class="row">
            <div class="colxl-12 col-lg-12 col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?=$site_url?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?=$site_url?>/manufacturers.html">Industries</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?=$cat['category_name']?> </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<section class="space min pt-0">
    <div class="container">
        <p>testing</p>
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <div class="sec_title position-relative text-center mt-5 mb-5">
                    <?php if($cat['category_name']=="Manufacturers"){?>
                    <h1 class="ft-bold" style="font-size: 1.5rem;">Find Best Manufacturers and Suppliers </h1>
                    <?php }else{?>
                    <h1 class="ft-bold" style="font-size: 1.5rem;">Best Manufacturers and Suppliers of
                        <?=$cat['category_name']?></h1>
                    <?php }?>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <?php 
$products = db_query("select * from tbl_category where category_status='Active' and category_parent_id='$cat[category_id]' order by category_order_by");
while($pro=mysqli_fetch_array($products)){
$name = wordLimit($pro['category_name'],30);
$desc = wordLimit(strip_tags($pro['category_description']),100);
$pro_url=$site_url."/".$pro['category_url'].".html";
if(!empty($_REQUEST['state_name'])){
$pro_url = $site_url."/".$_REQUEST['state_name']."/".$pro['category_url'].".html";
}?>
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                <a href="<?=$pro_url?>">
                    <div class="_jb_list72">
                        <div class="jobs-like bookmark">
                            <label class="toggler toggler-danger"><i class="fa fa-bookmark"></i></label>
                        </div>
                        <div class="_jb_list72_flex">
                            <div class="_jb_list72_first">
                                <div class="_jb_list72_yhumb">
                                    <img src="<?=$site_url?>/uploaded_files/<?=$pro['category_image_name']?>"
                                        alt="<?=$pro['category_name']?>" title="<?=$pro['category_name']?>"
                                        class="img-fluid">
                                </div>
                            </div>
                            <div class="_jb_list72_last">
                                <div class="_jb_title"><?=$name?></div>
                                <div class="_times_jb"><?=$cat['category_name']?></div>
                                <div class="_jb_types fulltime_lite">View Detail</div>
                            </div>
                        </div>
                        <div class="_jb_list72_foot">
                            <div class="_times_jb">Browse this</div>
                        </div>
                    </div>
                </a>
            </div>
            <?php }?>
        </div>
        <div class="row justify-content-center">
            <?=$cat['category_description']?>
        </div>

    </div>
</section>

<?php }else{?>


<div class="gray py-3">
    <div class="container">
        <div class="row">
            <div class="colxl-12 col-lg-12 col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?=$site_url?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?=$site_url?>/manufacturers.html.html">Industries</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?=$cat['category_name']?> </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>


<section class="space min">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <div class="sec_title position-relative text-center mb-5">
                    <h1 class="ft-bold" style="font-size: 1.5rem;">Best Manufacturers and Suppliers of
                        <?=$cat['category_name']?> </h1>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <?php
                $products = db_query("select * from tbl_products where status='Active' and finalcat_id='$cat[category_id]' ");
                if(mysqli_num_rows($products)>0){?>
                            <div class="row row-sm">
                                <?php while($row=mysqli_fetch_array($products)){
                $comp = mysqli_fetch_array(db_query("select * from tbl_companies where id='$row[comp_id]'"));    
                $name = wordLimit($row['name'],35);
                $desc = wordLimit(strip_tags($row['category_description']),100);
                $pro_url=$site_url."/".$row['url'].".html";
                if(!empty($_REQUEST['state_name'])){
                $pro_url = $site_url."/".$_REQUEST['state_name']."/".$row['url'].".html";
                }?>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                    <div class="visionworldmart-grid-wrap">
                        <div class="visionworldmart-grid-upper">
                            <div class="visionworldmart-grid-thumb">
                                <a class="d-block text-center m-auto">
                                    <img src="<?=$site_url?>/uploaded_files/<?=$row['image_name']?>" alt="<?=$name?>"
                                        title="<?=$name?>" class="img-fluid"></a>
                            </div>
                            <div class="visionworldmart-rating overlay">
                                <div class="visionworldmart-pr-average high">
                                    <i class="fas fa-user-lock"></i>
                                </div>
                                <div class="visionworldmart-aldeio">
                                    <div class="visionworldmart-rates">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div class="visionworldmart-all-review"><span>Reviews</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="visionworldmart-grid-fl-wrap">
                            <div class="visionworldmart-caption px-3 py-2">

                                <h4 class="mb-0 ft-medium medium">
                                    <span class="verified-badge"><i class="fas fa-check-circle"></i></span>
                                    <?=$comp['comp_name']?> <br>
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#enquiry"
                                        class="text-dark fs-md"> <?=$name?>
                                    </a>
                                </h4>
                                <div class="visionworldmart-middle-caption mt-3 d-none">
                                    <div class="visionworldmart-location">
                                        <i class="fas fa-check-square"></i>
                                        <?php if(!empty($row['t1'])){?>
                                        <?=$row['t1']?>
                                        <?php }?>
                                        <?php if(!empty($row['t2'])){?>
                                        <?=$row['t2']?>
                                        <?php }?>
                                        <?php if(!empty($row['b1'])){?>
                                        <?=$row['b1']?>
                                        <?php }?>
                                        <?php if(!empty($row['b2'])){?>
                                        <?=$row['b2']?>
                                        <?php }?>
                                    </div>
                                </div>
                            </div>
                            <div class="visionworldmart-grid-footer py-2 px-3">
                                <div class="visionworldmart-ft-first">
                                    <div class="visionworldmart-price-range">
                                        <?=$row['price']?>
                                    </div>
                                </div>
                                <div class="visionworldmart-ft-last">
                                    <div class="visionworldmart-inline">
                                        <div class="visionworldmart-bookmark-btn">
                                            <a href="javascript:void(0);" data-bs-toggle="modal"
                                                data-bs-target="#enquiry" title="Call Now">
                                                <button type="button"><i
                                                        class="lni lni-phone position-absolute"></i></button></a>
                                        </div>
                                        <div class="visionworldmart-bookmark-btn">
                                            <a href="javascript:void(0);" data-bs-toggle="modal"
                                                data-bs-target="#enquiry" title="Whatsapp Chat">
                                                <button type="button"><i
                                                        class="lni lni-whatsapp position-absolute"></i></button></a>
                                        </div>
                                        <div class="visionworldmart-bookmark-btn">
                                            <a href="javascript:void(0);" data-bs-toggle="modal"
                                                data-bs-target="#enquiry" title="Email Now">
                                                <button type="button"><i
                                                        class="lni lni-envelope position-absolute"></i></button></a>
                                        </div>
                                        <div class="visionworldmart-bookmark-btn">
                                            <a href="<?=$site_url?>/<?=$comp['comp_url']?>" target="_blank"
                                                title="Catalogue">
                                                <button type="button"><i
                                                        class="lni lni-website position-absolute"></i></button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php }?>
            </div>
            <?php }else{?>
            <h4>No Record Found...!</h4>
            <?php }?>
        </div>
        <div class="row justify-content-center mt-5">
            <?=$cat['category_description']?> </div>

        <!--<nav class="toolbox toolbox-pagination">-->
        <!--<div class="toolbox-item toolbox-show">-->
        <!--<label>Show:</label>-->

        <!--<div class="select-custom" style="width:200px;">-->
        <!--<select name="count" class="form-control">-->
        <!--<option value="12">12</option>-->
        <!--<option value="24">24</option>-->
        <!--<option value="36">36</option>-->
        <!--</select>-->
        <!--</div>-->
        <!-- End .select-custom -->
        <!--</div>-->
        <!-- End .toolbox-item -->

        <!--<ul class="pagination toolbox-item">-->
        <!--<li class="page-item disabled">-->
        <!--<a class="page-link page-link-btn" href="#"><i class="icon-angle-left"></i></a>-->
        <!--</li>-->
        <!--<li class="page-item active">-->
        <!--<a class="page-link" href="#">1 <span class="sr-only">(current)</span></a>-->
        <!--</li>-->
        <!--<li class="page-item"><a class="page-link" href="#">2</a></li>-->
        <!--<li class="page-item"><a class="page-link" href="#">3</a></li>-->
        <!--<li class="page-item"><span class="page-link">...</span></li>-->
        <!--<li class="page-item">-->
        <!--<a class="page-link page-link-btn" href="#"><i class="icon-angle-right"></i></a>-->
        <!--</li>-->
        <!--</ul>-->
        <!--</nav>  -->
    </div>
</section>
<?php }?>

<?php include_once 'footer.php';?>