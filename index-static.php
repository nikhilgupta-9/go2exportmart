<section class="trending-products-section pb-0 pt-1">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 p-4"
                style="background: linear-gradient(145deg, #ffffff 0%, #fff9e8 100%); max-width:90%; border-radius:24px; box-shadow: 0 10px 30px rgba(33,81,160,0.08); border:1px solid rgba(33,81,160,0.1);">

                <!-- Heading with Dial4Trade style -->
                <div class="row mb-4">
                    <div class="col-12 trending-products">
                        <div class="section-header text-center position-relative">
                            <span class="badge mb-2"
                                style="background: rgba(202,132,9,0.1); color: #CA8409; font-weight: 600; padding: 8px 20px; border-radius: 50px; font-size: 14px;">
                                <i class="lni lni-fire" style="color: #CA8409; margin-right: 5px;"></i>
                                HOT DEALS
                            </span>
                            <h3 class="display-6 fw-bold mb-0"
                                style="color: #2151A0; font-size: 32px; letter-spacing: -0.5px;">
                                Trending Products in Your Location
                            </h3>
                            <p class="mt-2 text-muted">Discover what's popular near you</p>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="row g-3">
                    <?php
                    $products = db_query("
                        SELECT *
                        FROM tbl_products
                        WHERE status = 'Active'
                        GROUP BY comp_id
                        LIMIT 24;
                    ");

                    while ($pro = mysqli_fetch_array($products)) {
                        $product_url = $site_url . "/product/" . $pro['url'] . ".html";
                        $product_img = $site_url . "/uploaded_files/" . $pro['image_name'];
                        ?>
                        <!-- 8 items per row on large screens -->
                        <div class="col-xl-1-5 col-lg-3 col-md-4 col-sm-4 col-4 mb-4">
                            <div class="product-card">
                                <div class="product-inner">

                                    <!-- Product Image with overlay effect -->
                                    <div class="product-image-wrapper">
                                        <a href="<?= $product_url ?>" class="product-link">
                                            <div class="image-container">
                                                <img src="<?= $product_img ?>" alt="<?= htmlspecialchars($pro['name']) ?>"
                                                    title="<?= htmlspecialchars($pro['name']) ?>" class="product-img">
                                                <div class="image-overlay"></div>
                                            </div>
                                        </a>

                                        <?php if ($pro['price'] > 1000): // Example condition for discount ?>
                                            <span class="discount-badge"
                                                style="background: #CA8409; color: white; position: absolute; top: 10px; left: 10px; padding: 4px 12px; border-radius: 25px; font-size: 12px; font-weight: 600;">
                                                -15%
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Product Info -->
                                    <div class="product-info text-center">
                                        <h4 class="product-title">
                                            <a href="<?= $product_url ?>" style="color: #2151A0; text-decoration: none;">
                                                <?= htmlspecialchars($pro['name']) ?>
                                            </a>
                                        </h4>


                                        <?php if ($pro['price'] > 0) { ?>
                                            <div class="product-price">
                                                <span class="current-price fw-bold" style="color: #2151A0; font-size: 20px;">
                                                    ₹<?= number_format($pro['price'], 0) ?>
                                                </span>
                                                <?php if ($pro['old_price'] > 0): ?>
                                                    <span class="old-price text-muted text-decoration-line-through ms-2"
                                                        style="font-size: 14px;">
                                                        ₹<?= number_format($pro['old_price'], 0) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        <?php } ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <!-- View All Button -->
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <a href="<?= $site_url ?>/products"
                            style="display: inline-block; background: transparent; color: #2151A0; border: 2px solid #2151A0; padding: 12px 35px; border-radius: 50px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;"
                            onmouseover="this.style.background='#2151A0'; this.style.color='white'; this.style.borderColor='#2151A0';"
                            onmouseout="this.style.background='transparent'; this.style.color='#2151A0'; this.style.borderColor='#2151A0';">
                            View All Products <i class="lni lni-arrow-right" style="margin-left: 8px;"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<style>
    /* Modern product card styling */
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 16px;
        background: white;
        box-shadow: rgba(50, 50, 93, 0.25) 0px 2px 5px -1px, rgba(0, 0, 0, 0.3) 0px 1px 3px -1px;
        height: 100%;
        position: relative;
    }

    .product-inner {
        padding: 15px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover .product-inner {
        box-shadow: 0 15px 35px rgba(33, 81, 160, 0.12);
        transform: translateY(-5px);
    }

    .product-image-wrapper {
        position: relative;
        margin-bottom: 15px;
        overflow: hidden;
        border-radius: 12px;
        aspect-ratio: 1 / 1;
    }

    .image-container {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        border-radius: 12px;
    }

    .product-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card:hover .product-img {
        transform: scale(1.08);
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, rgba(33, 81, 160, 0) 0%, rgba(33, 81, 160, 0.05) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .product-card:hover .image-overlay {
        opacity: 1;
    }

    .product-actions {
        position: absolute;
        top: 10px;
        right: 10px;
        opacity: 0;
        transform: translateX(10px);
        transition: all 0.3s ease;
    }

    .product-card:hover .product-actions {
        opacity: 1;
        transform: translateX(0);
    }

    .action-btn {
        background: white;
        border: none;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .action-btn:hover {
        background: #CA8409;
    }

    .action-btn:hover i {
        color: white !important;
    }

    .product-title {
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 6px;
        height: 35px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        line-height: 1.4;
    }

    .product-title a:hover {
        color: #CA8409 !important;
    }

    .product-price {
        margin: 10px 0 5px;
    }

    .current-price {
        font-size: 20px;
        font-weight: 700;
        color: #2151A0;
    }

    .btn-add-to-cart {
        background: linear-gradient(45deg, #2151A0, #1a3e7c);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-add-to-cart:hover {
        background: linear-gradient(45deg, #1a3e7c, #0e2a4f);
        transform: scale(0.98);
        box-shadow: 0 5px 15px rgba(33, 81, 160, 0.3);
    }

    /* 8 items per row on large screens */
    @media (min-width: 1200px) {
        .col-xl-1-5 {
            flex: 0 0 12.5%;
            max-width: 12.5%;
        }
    }

    /* Responsive adjustments */
    @media (max-width: 1199px) {
        .product-title {
            font-size: 14px;
        }

        .current-price {
            font-size: 18px;
        }
    }

    @media (max-width: 767px) {
        .display-6 {
            font-size: 24px !important;
        }

        .product-inner {
            padding: 10px;
        }
    }

    /* Custom animation for new badge */
    @keyframes pulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }

        100% {
            transform: scale(1);
        }
    }

    .discount-badge {
        animation: pulse 2s infinite;
    }
</style>


<section class="gray middle min">
    <div class="container">
        <?php
        $categories = db_query("select * from tbl_category where category_status='Active' and category_for_home='Yes'");
        while ($cat = mysqli_fetch_array($categories)) {
            $cat_url = $site_url . "/" . $cat['category_url'] . ".html";
            if (!empty($_REQUEST['state_name'])) {
                $cat_url = $site_url . "/" . $cat['category_url'] . ".html";
            } ?>

            <div class="row align-items-center board">
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12 p-0">
                    <img src="<?= $site_url ?>/uploaded_files/<?= $cat['category_inner_banner'] ?>" class="main-img"
                        alt="<?= $cat['category_name'] ?>" title="<?= $cat['category_name'] ?>">
                </div>

                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                    <div class="icon-area">
                        <div class="row align-items-center">
                            <?php
                            $products = db_query("select * from tbl_category where category_status='Active' and category_parent_id='$cat[category_id]' limit 12");
                            while ($pro = mysqli_fetch_array($products)) {
                                $pro_url = $site_url . "/" . $pro['category_url'] . ".html";
                                if (!empty($_REQUEST['state_name'])) {
                                    $pro_url = $site_url . "/" . $_REQUEST['state_name'] . "/" . $pro['category_url'] . ".html";
                                } ?>
                                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-4 col-4">
                                    <a href="<?= $pro_url ?>" title="<?= $pro['category_name'] ?>">
                                        <div class="icon">
                                            <div class="icon-img">
                                                <img src="<?= $site_url ?>/uploaded_files/<?= $pro['category_image_name'] ?>"
                                                    alt="<?= $pro['category_name'] ?>" title="<?= $pro['category_name'] ?>">
                                            </div>
                                            <div class="icon-title">
                                                <?= $pro['category_name'] ?>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

<?php
include_once "index-leads.php";
?>

<section class="space min gray">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <div class="sec_title position-relative text-center mb-5">
                    <h6 class="theme-cl mb-0">Find By Location</h6>
                    <h2 class="ft-bold">Explore By <span class="theme-cl">Top Locations</span></h2>
                </div>
            </div>
        </div>

        <!-- row -->
        <div class="row justify-content-center">

            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="visionworldmart-img-location-wrap">
                    <div class="visionworldmart-img-location-thumb">
                        <a href="<?= $site_url ?>/new-delhi/">
                            <img src="<?= $site_url ?>/assets/img/delhi.jpg" class="img-fluid" alt=""></a>
                    </div>
                    <div class="visionworldmart-img-location-caption">
                        <h4 class="fs-md mb-0 ft-medium m-catrio">New Delhi</h4>
                        <a href="<?= $site_url ?>/new-delhi/" class="visionworldmart-cat-arrow">
                            <i class="lni lni-arrow-right-circle"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="visionworldmart-img-location-wrap">
                    <div class="visionworldmart-img-location-thumb">
                        <a href="<?= $site_url ?>/maharastra/">
                            <img src="<?= $site_url ?>/assets/img/maharastra.jpg" class="img-fluid" alt=""></a>
                    </div>
                    <div class="visionworldmart-img-location-caption">
                        <h4 class="fs-md mb-0 ft-medium m-catrio">Maharastra</h4>
                        <a href="<?= $site_url ?>/maharastra/" class="visionworldmart-cat-arrow">
                            <i class="lni lni-arrow-right-circle"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="visionworldmart-img-location-wrap">
                    <div class="visionworldmart-img-location-thumb">
                        <a href="<?= $site_url ?>/uttar-pradesh/">
                            <img src="<?= $site_url ?>/assets/img/uttar-pradesh.jpg" class="img-fluid" alt=""></a>
                    </div>
                    <div class="visionworldmart-img-location-caption">
                        <h4 class="fs-md mb-0 ft-medium m-catrio">Uttar Pradesh</h4>
                        <a href="<?= $site_url ?>/uttar-pradesh/" class="visionworldmart-cat-arrow">
                            <i class="lni lni-arrow-right-circle"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="visionworldmart-img-location-wrap">
                    <div class="visionworldmart-img-location-thumb">
                        <a href="<?= $site_url ?>/gujarat/">
                            <img src="<?= $site_url ?>/assets/img/gujarat.jpg" class="img-fluid" alt=""></a>
                    </div>
                    <div class="visionworldmart-img-location-caption">
                        <h4 class="fs-md mb-0 ft-medium m-catrio">Gujarat</h4>
                        <a href="<?= $site_url ?>/gujarat/" class="visionworldmart-cat-arrow">
                            <i class="lni lni-arrow-right-circle"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="visionworldmart-img-location-wrap">
                    <div class="visionworldmart-img-location-thumb">
                        <a href="<?= $site_url ?>/haryana/">
                            <img src="<?= $site_url ?>/assets/img/haryana.jpg" class="img-fluid" alt=""></a>
                    </div>
                    <div class="visionworldmart-img-location-caption">
                        <h4 class="fs-md mb-0 ft-medium m-catrio">Haryana</h4>
                        <a href="<?= $site_url ?>/haryana/" class="visionworldmart-cat-arrow">
                            <i class="lni lni-arrow-right-circle"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="visionworldmart-img-location-wrap">
                    <div class="visionworldmart-img-location-thumb">
                        <a href="<?= $site_url ?>/madhya-pradesh/">
                            <img src="<?= $site_url ?>/assets/img/madhya-pradesh.jpg" class="img-fluid" alt=""></a>
                    </div>
                    <div class="visionworldmart-img-location-caption">
                        <h4 class="fs-md mb-0 ft-medium m-catrio">Madhya Pradesh</h4>
                        <a href="<?= $site_url ?>/madhya-pradesh/" class="visionworldmart-cat-arrow">
                            <i class="lni lni-arrow-right-circle"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="visionworldmart-img-location-wrap">
                    <div class="visionworldmart-img-location-thumb">
                        <a href="<?= $site_url ?>/punjab/">
                            <img src="<?= $site_url ?>/assets/img/punjab.jpg" class="img-fluid" alt=""></a>
                    </div>
                    <div class="visionworldmart-img-location-caption">
                        <h4 class="fs-md mb-0 ft-medium m-catrio">Punjab</h4>
                        <a href="<?= $site_url ?>/punjab/" class="visionworldmart-cat-arrow">
                            <i class="lni lni-arrow-right-circle"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="visionworldmart-img-location-wrap">
                    <div class="visionworldmart-img-location-thumb">
                        <a href="<?= $site_url ?>/west-bengal/">
                            <img src="<?= $site_url ?>/assets/img/west-bengal.jpg" class="img-fluid" alt=""></a>
                    </div>
                    <div class="visionworldmart-img-location-caption">
                        <h4 class="fs-md mb-0 ft-medium m-catrio">West Bengal</h4>
                        <a href="<?= $site_url ?>/west-bengal/" class="visionworldmart-cat-arrow">
                            <i class="lni lni-arrow-right-circle"></i></a>
                    </div>
                </div>
            </div>


        </div>
        <!-- /row -->

    </div>
</section>

<?php
$index_test = db_query("select * from tbl_testimonial where test_status='Active'");
if (mysqli_num_rows($index_test) > 0) { ?>
    <section class="space">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <div class="sec_title position-relative text-center mb-5">
                        <h6 class="text-muted mb-0">Our Reviews</h6>
                        <h2 class="ft-bold">What Our Customer <span class="theme-cl">Saying</span></h2>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <div class="reviews-slide">
                        <!-- single review -->
                        <?php while ($row = mysqli_fetch_array($index_test)) { ?>
                            <div class="single-list">
                                <div class="single_review">
                                    <div class="sng_rev_thumb">
                                        <figure><img src="test_images/<?= $row['test_image_name'] ?>" class="img-fluid circle"
                                                alt="" />
                                        </figure>
                                    </div>
                                    <div class="rev_author">
                                        <h4 class="mb-0 fs-md ft-medium"><?= $row['test_given_by'] ?></h4>
                                        <span class="fs-sm theme-cl"><?= $row['test_comp_name'] ?></span>
                                    </div>
                                    <div class="sng_rev_caption text-center">
                                        <div class="rev_desc mb-4">
                                            <p><?= $row['test_description'] ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
<?php } ?>