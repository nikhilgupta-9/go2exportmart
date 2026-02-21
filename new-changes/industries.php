<?php include_once 'header.php'; ?>

<?php
$page_data = db_query("select * from tbl_site_pages where site_pages_id='55'");
$page = mysqli_fetch_array($page_data);
?>

<section class="about-bg bg-cover" style="background:url(assets/img/industries.jpg) no-repeat;">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-8 col-md-11 col-sm-12">
                <div class="abt-caption">
                    <div class="abt-caption-head">
                        <h1>Find Best Manufacturers and Suppliers of Your Industries.</h1>

                        <div class="abt-bt-info"><a href="<?= $site_url ?>/manufacturers.html" class="btn ft-medium theme-cl bg-white rounded">Get Started<i class="fas fa-arrow-right ms-2"></i></a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="space min">
    <div class="container">

        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">

                <?= $page['site_pages_description'] ?>
            </div>
        </div>
    </div>
</section>
<section class="space min pt-0 d-none">
    <div class="container">
        <div class="row justify-content-center">
            <?php
            $categories = db_query("select * from tbl_category where category_status='Active' and category_parent_id='0' order by category_order_by");
            while ($cat = mysqli_fetch_array($categories)) {
                $name = wordLimit($cat['category_name'], 25);
                $desc = wordLimit(strip_tags($cat['category_description']), 100);
                $cat_url = $site_url . "/" . $cat['category_url'] . ".html";
                if (!empty($_REQUEST['state_name'])) {
                    $cat_url = $site_url . "/" . $_REQUEST['state_name'] . "/" . $cat['category_url'] . ".html";
                } ?>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                    <a href="<?= $cat_url ?>">
                        <div class="_jb_list72">
                            <div class="jobs-like bookmark">
                                <label class="toggler toggler-danger"><input type="checkbox"><i class="fa fa-bookmark"></i></label>
                            </div>
                            <div class="_jb_list72_flex">
                                <div class="_jb_list72_first">
                                    <div class="_jb_list72_yhumb">
                                        <img src="<?= $site_url ?>/uploaded_files/<?= $cat['category_image_name'] ?>" alt="<?= $cat['category_name'] ?>" title="<?= $cat['category_name'] ?>" class="img-fluid">
                                    </div>
                                </div>
                                <div class="_jb_list72_last">
                                    <h4 class="_jb_title"><?= $name ?></h4>
                                    <div class="_times_jb">Industry</div>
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

    </div>
</section>

<?php include_once 'footer.php'; ?>