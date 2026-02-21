<?php 
$finalcats = db_query("select * from tbl_category where category_status='Active' and category_is_product='Yes' and category_is_featured='Yes' ");
if(mysqli_num_rows($finalcats)>0){
while($finalcat=mysqli_fetch_array($finalcats)){
$finalcat_url=$site_url."/".$finalcat['category_url'].".html";
if(!empty($_REQUEST['state_name'])){
$finalcat_url = $site_url.$finalcat['category_url'].".html";
}?>
<div class="container mb-2">
    <h2 class="section-title ls-n-10 m-b-4 appear-animate" data-animation-name="fadeInUpShorter">
        <?=$finalcat['category_name']?></h2>
    <div class="row">

        <?php
$offers = db_query("select * from tbl_offers where finalcat_id='$finalcat[category_id]' and status='Active' order by id desc ");
if(mysqli_num_rows($offers)>0){?>
        <div class="col-lg-3">
            <h6><i class="fa fa-history"></i> Posted Requirement</h6>
            <div class="panel_winning-content">
                <div class="list-group marquee">
                    <?php while($row=mysqli_fetch_array($offers)){?>
                    <a href="<?=$site_url?>/offer/<?=$row['url']?>.html" class="list-group-item list-group-item-action">
                        <i class="fa fa-caret-right"></i>
                        <span class="desh"><?=$row['offer_title']?> </span> FROM <span
                            class="desh"><?=$row['country']?></span>
                    </a>
                    <?php }?>
                </div>
                <style>
                .panel_winning-content .desh {
                    font-family: sans-serif;
                    text-transform: uppercase;
                }

                .panel_winning-content {
                    width: 100%;
                    height: 230px;
                    line-height: 20px;
                    font-size: 13px;
                    background: white;
                    overflow: hidden;
                }

                .marquee {
                    top: 0;
                    position: relative;
                    animation: marquee 20s linear infinite;
                }

                @keyframes marquee {
                    0% {
                        top: 0
                    }

                    100% {
                        top: -200px
                    }
                }
                </style>
            </div>
        </div>
        <?php }?>

        <?php
$products = db_query("select * from tbl_products where status='Active' and finalcat_id='$finalcat[category_id]' and product_order_by!=0 order by product_order_by");
if(mysqli_num_rows($products)>0){?>
        <div class="col-lg-9">
            <div class="products-slider owl-carousel owl-theme dots-top dots-small m-b-1 pb-1 appear-animate"
                data-animation-name="fadeInUpShorter">
                <?php while($row=mysqli_fetch_array($products)){
$comp = mysqli_fetch_array(db_query("select * from tbl_companies where id='$row[comp_id]'"));    
$name = wordLimit($row['name'],30);    
$prd_url=$site_url."/".$row['url'].".html";
if(!empty($_REQUEST['state_name'])){
$prd_url = $site_url."/".$_REQUEST['state_name']."/".$row['url'].".html";
}?>
                <div class="product-default inner-quickview inner-icon">
                    <figure class="img-effect">
                        <a href="<?=$site_url?>/<?=$comp['comp_url']?>">
                            <img src="<?=$site_url?>/uploaded_files/<?=$row['image_name']?>" width="205" height="205"
                                alt="<?=$row['name']?>">
                        </a>
                        <div class="btn-icon-group">
                            <a href="<?=$site_url?>/<?=$comp['comp_url']?>" class="btn-icon btn-add-cart"><i
                                    class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                        <a href="<?=$site_url?>/<?=$comp['comp_url']?>" class="btn-quickview" title="Quick View">View
                            Detail</a>
                    </figure>
                    <div class="product-details">
                        <div class="category-wrap">
                            <div class="category-list">
                                <a href="#" class="product-category"><?=$comp['comp_name']?></a>
                            </div>
                        </div>
                        <h3 class="product-title"> <a href="<?=$site_url?>/<?=$comp['comp_url']?>"><?=$name?></a> </h3>
                    </div>
                </div>
                <?php }?>
            </div>


            <hr class="mt-1 mb-3 pb-2">
        </div>
        <?php }?>
    </div>
</div>
<?php }}?>