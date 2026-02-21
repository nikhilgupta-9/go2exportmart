<?php include_once 'temp_header.php'; ?>

<!-- Breadcromb Area Start -->
<section class="bleezy-breadcromb-area">
    <div class="breadcromb-top section_50">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcromb-top-text">
                        <h2>Company Products</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="breadcromb-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcromb-bottom-text">
                        <ul>
                            <li><a href="<?= $site_url ?>/<?= $comp_url ?>">home</a></li>
                            <li><a href="#"><i class="fa fa-long-arrow-right"></i></a></li>
                            <li>Company Products</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcromb Area End -->


<section class="bleezy-about-page section_t_70 section_b_70">
    <div class="container">
        <div class="row">
            <?php
            $products = db_query("select * from tbl_products where status='Active' and comp_id='$comp[id]' ");
            while ($data = mysqli_fetch_array($products)) {
                $pro_url = $site_url . "/" . $comp_url . "/" . $data['url'] . ".htm";
                if (!empty($_REQUEST['state_name'])) {
                    $pro_url = $site_url . "/" . $_REQUEST['state_name'] . "/" . $data['url'] . ".htm";
                } ?>
            <div class="col-md-3 col-sm-3" style="margin-bottom:20px">
                <div class="single-promo">
                    <div class="promo-image">
                        <a href="<?= $pro_url ?>">
                            <img src="<?= $site_url ?>/uploaded_files/<?= $data['image_name'] ?>" alt="promo" />
                        </a>
                    </div>
                    <div class="promo-text">
                        <h2><a href="<?= $pro_url ?>"><?= $data['name'] ?></a></h2>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>


<?php include_once 'temp_footer.php'; ?>