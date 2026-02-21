<section class="pb-0 pt-1">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 p-4"
                style="background-color:#fff9e8; max-width:90%; border-radius:20px; border:1px solid #d6d6d6;">

                <!-- Heading -->
                <div class="row mb-3">
                    <div class="col-12 trending-products">
                        <h3 class="mb-0 my-3 text-center">Trending Products in Your Location</h3>
                    </div>
                </div>

                <!-- Products -->
                <div class="row">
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
                        <!-- 8 items per row -->
                        <div class="col-xl-1-5 col-lg-3 col-md-4 col-sm-6 col-6 mb-4">
                            <div class="single-list">

                                <div class="visionworldmart-img-catg-wrap">

                                    <div class="visionworldmart-img-catg-thumb text-center">
                                        <a href="<?= $product_url ?>">
                                            <img src="<?= $product_img ?>" alt="<?= htmlspecialchars($pro['name']) ?>"
                                                title="<?= htmlspecialchars($pro['name']) ?>" class="img-fluid">
                                        </a>
                                    </div>

                                    <div class="visionworldmart-img-catg-caption text-center">
                                        <h4 class="fs-md mb-1 ft-medium" style="height:39px;overflow:hidden">
                                            <?= $pro['name'] ?>
                                        </h4>

                                        <?php if ($pro['price'] > 0) { ?>
                                            <div class="text-success fw-bold">
                                                ₹<?= number_format($pro['price'], 2) ?>
                                            </div>
                                        <?php } ?>

                                        <!-- <a href="<?= $product_url ?>" class="visionworldmart-cat-arrow">
                                            <i class="lni lni-arrow-right-circle"></i>
                                        </a> -->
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
<style>
    /* 8 items per row on large screens */
    @media (min-width: 1200px) {
        .col-xl-1-5 {
            flex: 0 0 12.5%;
            max-width: 12.5%;
        }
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

<section class="p-0 gray">
    <div class="container connect-form">
        <div class="row align-items-center justify-content-between">
            <div class="col-lg-5 col-md-12 col-sm-12 image-column py-5 px-4">
                <div class="jb-apply-form bg-instagram py-4 px-4">
                    <h4 class="ft-bold mb-1 text-white">POST YOUR REQUIREMENT FOR FREE</h4>

                    <p>test</p>
                    <form method="post" action="<?= htmlspecialchars($site_url . "/lead.php") ?>" name="post-enq">
                        <input type="hidden" name="current_url" id="current_url" value="<?= $actual_link ?>">

                        <div class="vwm-boo-space mt-3">
                            <div class="row">

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Write Offer Title"
                                            name="offer_title">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="number" class="form-control" placeholder="Write Offer Qty"
                                            name="qty">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <select class="form-control" name=unit id="unit">
                                        <option value="" selected>Select Quantity Unit</option>
                                        <option value="Kilogram">Kilogram</option>
                                        <option value="Nos">Nos</option>
                                        <option value="Tons">Tons</option>
                                        <option value="Units">Units</option>
                                        <optgroup label="--Others--"></optgroup>
                                        <option value="20' Container">20' Container</option>
                                        <option value="40' Container">40' Container</option>
                                        <option value="Bag">Bag</option>
                                        <option value="Barrel">Barrel</option>
                                        <option value="Bottles">Bottles</option>
                                        <option value="Boxes">Boxes</option>
                                        <option value="Bushel">Bushel</option>
                                        <option value="Cartons">Cartons</option>
                                        <option value="Dozens">Dozens</option>
                                        <option value="Foot">Foot</option>
                                        <option value="Gallon">Gallon</option>
                                        <option value="Grams">Grams</option>
                                        <option value="Hectare">Hectare</option>
                                        <option value="Kilometer">Kilometer</option>
                                        <option value="Litre">Litre</option>
                                        <option value="Long Ton">Long Ton</option>
                                        <option value="Meter">Meter</option>
                                        <option value="Metric Ton">Metric Ton</option>
                                        <option value="Ounce">Ounce</option>
                                        <option value="Packets">Packets</option>
                                        <option value="Packs">Packs</option>
                                        <option value="Pair">Pair</option>
                                        <option value="Piece">Piece</option>
                                        <option value="Pound">Pound</option>
                                        <option value="Reams">Reams</option>
                                        <option value="Rolls">Rolls</option>
                                        <option value="Sets">Sets</option>
                                        <option value="Sheets">Sheets</option>
                                        <option value="Short Ton">Short Ton</option>
                                        <option value="Square Feet">Square Feet</option>
                                        <option value="Square Meters">Square Meters</option>
                                    </select>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group"><textarea name="u_message" rows="3"
                                            placeholder="Your requirement detail" class="form-control"
                                            style="height:30px !important"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Your Name" name="u_name">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" placeholder="Your Email" name="u_email">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" name="u_phone" placeholder="Your Phone" class="form-control">
                                    </div>
                                </div>
                                <div class='req'>
                                    <label for='website'>Leave blank</label>
                                    <input type='text' name='website'>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <button type="submit" class="btn full-width bttl" name="submit">Submit Post
                                            Free</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>

            </div>

            <div class="col-lg-7 col-md-12 col-sm-12 content-column">
            </div>

        </div>
    </div>
</section>


<section class="space gray">
    <div class="container lead-bg pt-5">
        <?php
        $offers = db_query("select * from tbl_offers where status='Active' order by id desc ");
        if (mysqli_num_rows($offers) > 0) { ?>
            <div class="row justify-content-center">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <div class="sec_title position-relative text-center mb-5">
                        <h6 class="theme-cl mb-0 text-white">All Updates & Advance Offers</h6>
                        <h2 class="ft-bold text-white">Latest Buy Leads Offer</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-1"></div>
                <div class="col-lg-10">

                    <div class="" style="overflow:hidden;padding:0 0 0 20px;">
                        <div class="row head">

                            <div class="col">
                                Product Name

                            </div>
                            <div class="col">
                                Location

                            </div>
                            <div class="col">
                                Quantity

                            </div>
                            <div class="col">
                                Status
                            </div>
                            <div class="col">
                                Join Link
                            </div>
                        </div>
                    </div>
                    <div class="lead-area">
                        <?php while ($row = mysqli_fetch_array($offers)) { ?>
                            <div class="row body">
                                <div class="col">
                                    <?= $row['offer_title'] ?>

                                </div>
                                <div class="col">
                                    <?= $row['country'] ?>

                                </div>
                                <div class="col">
                                    <?= $row['qty'] ?>
                                    <?= $row['unit'] ?>
                                </div>
                                <div class="col">
                                    <?= $row['status'] ?>
                                </div>
                                <div class="col">
                                    <a href="#" title="Click Here" data-bs-toggle="modal" data-bs-target="#enquiry"
                                        class="text-danger">Join
                                        this Deal</a>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <div><a href="<?= $site_url ?>/buy-leads.html">
                            <img src="<?= $site_url ?>/assets/img/star-supplier.png" alt="star-supplier"
                                class="img-fluid pt-3"></a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</section>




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