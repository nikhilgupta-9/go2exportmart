<?php include_once 'header.php'; ?>
<style>
    a {
        text-decoration: none;
    }
</style>
<?php
$cat_data = db_query("select * from tbl_category where category_url='$_REQUEST[cat_name]'");
$cat = mysqli_fetch_array($cat_data);
?>
<?php if ($cat['category_is_product'] == "No") { ?>
    <div class="gray py-3">
        <div class="container">
            <div class="row">
                <div class="colxl-12 col-lg-12 col-md-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= $site_url ?>">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?= $site_url ?>/manufacturers.html">Industries</a></li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <?= $cat['category_name'] ?>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <section class="space min pt-0">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <div class="sec_title position-relative text-center mt-5 mb-5">
                        <?php if ($cat['category_name'] == "Manufacturers") { ?>
                            <h1 class="ft-bold" style="font-size: 1.5rem;">Find Best Manufacturers and Suppliers </h1>
                        <?php } else { ?>
                            <h1 class="ft-bold" style="font-size: 1.5rem;">Best Manufacturers and Suppliers of
                                <?= $cat['category_name'] ?>
                            </h1>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <?php
                $products = db_query("select * from tbl_category where category_status='Active' and category_parent_id='$cat[category_id]' order by category_order_by");
                while ($pro = mysqli_fetch_array($products)) {
                    $name = wordLimit($pro['category_name'], 30);
                    $desc = wordLimit(strip_tags($pro['category_description']), 100);
                    $pro_url = $site_url . "/" . $pro['category_url'] . ".html";
                    if (!empty($_REQUEST['state_name'])) {
                        $pro_url = $site_url . "/" . $_REQUEST['state_name'] . "/" . $pro['category_url'] . ".html";
                    } ?>
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                        <a href="<?= $pro_url ?>">
                            <div class="_jb_list72">
                                <div class="jobs-like bookmark">
                                    <label class="toggler toggler-danger"><i class="fa fa-bookmark"></i></label>
                                </div>
                                <div class="_jb_list72_flex">
                                    <div class="_jb_list72_first">
                                        <div class="_jb_list72_yhumb">
                                            <img src="<?= $site_url ?>/uploaded_files/<?= $pro['category_image_name'] ?>"
                                                alt="<?= $pro['category_name'] ?>" title="<?= $pro['category_name'] ?>"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="_jb_list72_last">
                                        <div class="_jb_title"><?= $name ?></div>
                                        <div class="_times_jb"><?= $cat['category_name'] ?></div>
                                        <div class="_jb_types fulltime_lite">View Detail</div>
                                    </div>
                                </div>
                                <div class="_jb_list72_foot">
                                    <div class="_times_jb">Browse this</div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php } ?>
            </div>
            <div class="row justify-content-center">
                <?= $cat['category_description'] ?>
            </div>

        </div>
    </section>

<?php } else { ?>


    <div class="gray py-2">
        <div class="container">
            <div class="row">
                <div class="colxl-12 col-lg-12 col-md-12">
                    <!-- <nav aria-label="breadcrumb"> -->
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= $site_url ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= $site_url ?>/manufacturers.html">Industries</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?= $cat['category_name'] ?>
                        </li>
                    </ol>
                    <!-- </nav> -->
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
                            <?= $cat['category_name'] ?>
                        </h1>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <?php
                $products = db_query("select * from tbl_products where status='Active' and finalcat_id='$cat[category_id]' order by rand()");
                if (mysqli_num_rows($products) > 0) { ?>
                    <div class="row g-4">
                        <?php while ($row = mysqli_fetch_array($products)) {
                            $comp = mysqli_fetch_array(db_query("select * from tbl_companies where id='$row[comp_id]'"));
                            $name = wordLimit($row['name'], 35);
                            $desc = wordLimit(strip_tags($row['description']), 100);
                            $pro_url = $site_url . "/" . $row['url'] . ".html";
                            if (!empty($_REQUEST['state_name'])) {
                                $pro_url = $site_url . "/" . $_REQUEST['state_name'] . "/" . $row['url'] . ".html";
                            } ?>

                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
                                <div class="card shadow-sm">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <!-- Badge -->
                                            <div class="position-absolute top-0 start-0 m-2">
                                                <span class="badge bg-primary">test</span>
                                            </div>

                                            <!-- Image -->
                                            <img src="<?= $site_url ?>/uploaded_files/<?= $row['image_name'] ?>"
                                                class="card-img-top" alt="<?= $name ?>" title="<?= $name ?>"
                                                style="height: 200px; object-fit: cover;">

                                        </div>
                                        <div class="col-md-8">
                                            <!-- Rating -->
                                            <div class="d-flex align-items-center p-3 pb-0">
                                                <div class="bg-opacity-10 rounded-circle p-2 me-2">
                                                    <i class="fas fa-user-lock text-success"></i>
                                                </div>
                                                <div>
                                                    <div class="text-warning">
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                    </div>
                                                    <small class="text-muted">Reviews</small>
                                                </div>
                                            </div>

                                            <!-- Card Body -->
                                            <div class="card-body">
                                                <!-- Company Name -->
                                                <h6 class="card-subtitle mb-2 text-muted">
                                                    <i class="fas fa-check-circle text-success"></i>
                                                    <?= $comp['comp_name'] ?>
                                                </h6>

                                                <!-- Product Name -->
                                                <h5 class="card-title">
                                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#enquiry"
                                                        class="text-dark text-decoration-none">
                                                        <?= $name ?>
                                                    </a>
                                                </h5>

                                                <!-- Hidden Details (t1, t2, b1, b2) -->
                                                <div class="d-none">
                                                    <?php if (!empty($row['t1']))
                                                        echo $row['t1']; ?>
                                                    <?php if (!empty($row['t2']))
                                                        echo $row['t2']; ?>
                                                    <?php if (!empty($row['b1']))
                                                        echo $row['b1']; ?>
                                                    <?php if (!empty($row['b2']))
                                                        echo $row['b2']; ?>
                                                </div>

                                                <!-- Price -->
                                                <?php if (!empty($row['price'])): ?>
                                                    <div class="border-top border-bottom py-2 mt-3">
                                                        <span class="text-muted">Price:</span>
                                                        <span class="fw-bold text-primary ms-2">
                                                            <?= $row['price'] ?>
                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <!-- Card Footer with Action Buttons -->
                                            <div class="card-footer bg-white border-0 pt-0 pb-3">
                                                <div class="d-flex gap-2">
                                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#enquiry"
                                                        class="btn btn-outline-success btn-sm flex-fill" title="Call Now">
                                                        <i class="lni lni-phone"></i>
                                                    </a>

                                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#enquiry"
                                                        class="btn btn-outline-success btn-sm flex-fill" title="Whatsapp Chat">
                                                        <i class="lni lni-whatsapp"></i>
                                                    </a>

                                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#enquiry"
                                                        class="btn btn-outline-danger btn-sm flex-fill" title="Email Now">
                                                        <i class="lni lni-envelope"></i>
                                                    </a>

                                                    <a href="<?= $site_url ?>/<?= $comp['comp_url'] ?>" target="_blank"
                                                        class="btn btn-outline-primary btn-sm flex-fill" title="Catalogue">
                                                        <i class="lni lni-website"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <!-- No Records Found -->
                    <div class="col-12">
                        <div class="alert alert-info text-center py-5" role="alert">
                            <i class="fas fa-info-circle fa-3x mb-3"></i>
                            <h4 class="alert-heading">No Record Found...!</h4>
                            <p class="mb-0">There are no products available in this category.</p>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="row justify-content-center mt-5">
                <?= $cat['category_description'] ?>
            </div>

        </div>
    </section>
<?php } ?>

<?php include_once 'footer.php'; ?>