<?php include_once 'temp_header.php'; ?>

<!-- Slider Area Start -->
<section class="bleezy-slider-area">
    <div class="bleezy-slide">
        <?php if (!empty($comp['banner'])) { ?>
            <div class="bleezy-main-slide slide-item-1" style="background-image:url(<?= $site_url ?>/company_logo/<?= $comp['banner'] ?>)">
                <div class="bleezy-main-caption">
                    <div class="bleezy-caption-cell">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12">
                                    <?php if (!empty($comp['slider_caption'])) { ?>
                                        <div class="slider-text">
                                            <h2><?= $comp['slider_caption'] ?></h2>
                                            <p><?= $comp['slider_desc'] ?></p>
                                            <a href="<?= $site_url ?>/company-profile.html" class="bleezy-btn">Browse Products</a>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>

        <?php if (!empty($comp['banner_sec'])) { ?>
            <div class="bleezy-main-slide slide-item-2" style="background-image:url(<?= $site_url ?>/company_logo/<?= $comp['banner_sec'] ?>)">
                <div class="bleezy-main-caption">
                    <div class="bleezy-caption-cell">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12">
                                    <?php if (!empty($comp['slider_sec_caption'])) { ?>
                                        <div class="slider-text">
                                            <h2><?= $comp['slider_sec_caption'] ?></h2>
                                            <p><?= $comp['slider_desc'] ?></p>
                                            <a href="#" class="bleezy-btn">Read About Profile</a>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
        <?php if (!empty($comp['banner_sec'])) { ?>
            <div class="bleezy-main-slide slide-item-3" style="background-image:url(<?= $site_url ?>/company_logo/<?= $comp['banner_third'] ?>)">
                <div class="bleezy-main-caption">
                    <div class="bleezy-caption-cell">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12">
                                    <?php if (!empty($comp['slider_third_caption'])) { ?>
                                        <div class="slider-text">
                                            <h2><?= $comp['slider_third_caption'] ?></h2>
                                            <p><?= $comp['slider_desc'] ?></p>
                                            <a href="#" class="bleezy-btn">Contact With Us</a>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

<section class="bleezy-service-area section_t_70 section_b_70">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="about-left">
                    <h2>Welcome to <?= $comp['comp_name'] ?></h2>
                    <?= $comp['comp_profile'] ?>
                </div>
            </div>
            <div class="row">
                <?php if (!empty($comp['business_type'])) { ?>
                    <div class="col-md-4 col-sm-4">
                        <div class="single-service">
                            <div class="service-icon">
                                <i class="fa fa-industry"></i>
                            </div>
                            <h3>Business Type</h3>
                            <p><?= $comp['business_type'] ?></p>
                        </div>
                    </div>
                <?php } ?>
                <?php if (!empty($comp['year_of_establish'])) { ?>
                    <div class="col-md-4 col-sm-4">
                        <div class="single-service">
                            <div class="service-icon">
                                <i class="fa fa-calendar-minus-o"></i>
                            </div>
                            <h3><?= $comp['year_of_establish'] ?> Since</h3>
                            <p>Year of Establishment Of Company</p>
                        </div>
                    </div>
                <?php } ?>
                <?php if (!empty($comp['comp_gst'])) { ?>
                    <div class="col-md-4 col-sm-4">
                        <div class="single-service">
                            <div class="service-icon">
                                <i class="fa fa-address-card-o"></i>
                            </div>
                            <h3>GST NO.</h3>
                            <p><?= $comp['comp_gst'] ?></p>
                        </div>
                    </div>
                <?php } ?>
                <?php if (!empty($comp['no_of_employee'])) { ?>
                    <div class="col-md-4 col-sm-4">
                        <div class="single-service">
                            <div class="service-icon">
                                <i class="fa fa-users"></i>
                            </div>
                            <h3> employee No.</h3>
                            <p><?= $comp['no_of_employee'] ?> employees have company</p>
                        </div>
                    </div>
                <?php } ?>
                <?php if (!empty($comp['turnover'])) { ?>
                    <div class="col-md-4 col-sm-4">
                        <div class="single-service">
                            <div class="service-icon">
                                <i class="fa fa-cc-discover"></i>
                            </div>
                            <h3> Annual Turnover</h3>
                            <p><?= $comp['turnover'] ?></p>
                        </div>
                    </div>
                <?php } ?>
                <?php if (!empty($comp['dealing'])) { ?>
                    <div class="col-md-4 col-sm-4">
                        <div class="single-service">
                            <div class="service-icon">
                                <i class="fa fa-globe"></i>
                            </div>
                            <h3> Market Covered</h3>
                            <p><?= $comp['dealing'] ?></p>
                        </div>
                    </div>
                <?php } ?>




            </div>
        </div>
    </div>
</section>
<section class="bleezy-promo-area">
    <div class=" section_t_70 section_b_70">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="promo-heading">
                        <h2>Our Products</h2>
                    </div>
                </div>
            </div>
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
    </div>
</section>


<section class="bleezy-gallery-area section_100">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="site-heading">
                    <h3>See Our Experience</h3>
                    <h2>Photo Gallery</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <?php
            $products = db_query("select * from tbl_products where status='Active' and comp_id='$comp[id]' limit 4");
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