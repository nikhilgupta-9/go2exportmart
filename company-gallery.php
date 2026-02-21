<?php include_once 'temp_header.php'; ?>

<!-- Breadcromb Area Start -->
<section class="bleezy-breadcromb-area">
    <div class="breadcromb-top section_50">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcromb-top-text">
                        <h2>Company Gallery</h2>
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
                            <li>Company Gallery</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcromb Area End -->


<section class="bleezy-gallery-area section_100">
    <div class="container">
        <div class="row">
            <?php
            $products = db_query("select * from tbl_products where status='Active' and comp_id='$comp[id]' ");
            while ($data = mysqli_fetch_array($products)) {
                $pro_url = $site_url . "/" . $data['url'] . ".htm";
                if (!empty($_REQUEST['state_name'])) {
                    $pro_url = $site_url . "/" . $_REQUEST['state_name'] . "/" . $data['url'] . ".htm";
                } ?>
                <div class="col-md-3 col-sm-3">
                    <div class="single-gallery-img">
                        <img src="<?= $site_url ?>/uploaded_files/<?= $data['image_name'] ?>" alt="<?= $data['name'] ?>" />
                        <div class="gallery-caption">
                            <p>
                                <a href="<?= $site_url ?>/uploaded_files/<?= $data['image_name'] ?>" class="more gallery2">
                                    <i class="fa fa-fw fa-search-plus"></i>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php include_once 'temp_footer.php'; ?>