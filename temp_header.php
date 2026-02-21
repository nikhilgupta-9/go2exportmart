<?php include_once 'includes/dbsmain.inc.php'; ?>
<?php include_once 'site-main-query.php'; ?>
<?php
redirectTohttps();
date_default_timezone_set("asia/kolkata");
$currDate = date('Y-m-d');
$site_url = $compDATA['admin_website_url'];
// $page_name=basename($_SERVER['PHP_SELF'],'.php');
// $redirect = $site_url."/".$page_name.".html";
// $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

if (!empty($_REQUEST['state_name'])) {
    $check = db_scalar("select count(*) from tbl_marketplace where category_url='$_REQUEST[state_name]'");
    if ($check == 0) {
        header('location:' . $site_url);
    }
}

if (!empty($_REQUEST['cat_name'])) {
    $cat_id = db_scalar("select category_id from tbl_category where category_url='$_REQUEST[cat_name]'");
}
if (!empty($_REQUEST['subcat_name'])) {
    $subcat_id = db_scalar("select category_id from tbl_category where category_url='$_REQUEST[subcat_name]'");
}
if (!empty($_REQUEST['blog_name'])) {
    $blog_id = db_scalar("select blog_id from tbl_blogs where blog_url='$_REQUEST[blog_name]'");
}
if (!empty($_REQUEST['product_name'])) {
    $product_id = db_scalar("select id from tbl_products where url='$_REQUEST[product_name]'");
}

if (!empty($subcat_id)) {
    $source = db_scalar("select category_name from tbl_category where category_id='$subcat_id'");
} else if (!empty($cat_id)) {
    $source = db_scalar("select category_name from tbl_category where category_id='$cat_id'");
} else if (!empty($product_id)) {
    $source = db_scalar("select name from tbl_products where id='$product_id'");
} else {
    $source = $page_name;
}
$products = db_query("select * from tbl_category where category_parent_id='0'");
$pro = mysqli_fetch_all($products, MYSQLI_ASSOC);

$state_name = "India";
if (!empty($_REQUEST['state_name'])) {
    $state_name = str_replace("-", " ", $_REQUEST['state_name']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php if (!empty($_REQUEST['state_name'])) {
        if (!empty($subcat_id)) { ?>
            <title>
                <?php
                $business_type = explode(',', $compDATA['admin_business_type']);
                $counter = 1;
                $total_count = COUNT($business_type);
                for ($i = 0; $i < COUNT($business_type); $i++) { ?>
                    <?= db_scalar("select category_name from tbl_category where category_id='$subcat_id'") ?> <?= $business_type[$i] ?>
                    in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?> <?php if ($counter < $total_count) { ?>,<?php } ?>
                <?php $counter++;
                } ?>
            </title>

            <meta name="description" content="Looking for High quality <?= db_scalar("select category_name from tbl_category where category_id='$subcat_id'") ?> Manufacturers in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>? Save Huge Amount, Buy from <?= $compDATA['admin_company_name'] ?>, <?= $compDATA['admin_state'] ?> - <?= db_scalar("select category_name from tbl_category where category_id='$subcat_id'") ?> Wholesaler, Supplying to <?= str_replace('-', ' ', $_REQUEST['state_name']) ?> at reasonable price. Call <?= $compDATA['admin_mobile'] ?>">

            <meta name="keywords" content="<?= db_scalar("select category_name from tbl_category where category_id='$subcat_id'") ?> Manufacturers in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>, <?= db_scalar("select category_name from tbl_category where category_id='$subcat_id'") ?> Suppliers in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>, <?= db_scalar("select category_name from tbl_category where category_id='$subcat_id'") ?> Exporter in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>, <?= db_scalar("select category_name from tbl_category where category_id='$subcat_id'") ?> Traders in <?= $compDATA['admin_state'] ?>, <?= db_scalar("select category_name from tbl_category where category_id='$subcat_id'") ?> <?= $compDATA['admin_company_name'] ?>">

        <?php } else if (!empty($cat_id)) { ?>

            <title>
                <?php
                $business_type = explode(',', $compDATA['admin_business_type']);
                $counter = 1;
                $total_count = COUNT($business_type);
                for ($i = 0; $i < COUNT($business_type); $i++) { ?>
                    <?= db_scalar("select category_name from tbl_category where category_id='$cat_id'") ?> <?= $business_type[$i] ?> in
                    <?= str_replace('-', ' ', $_REQUEST['state_name']) ?> <?php if ($counter < $total_count) { ?>,<?php } ?>
                <?php $counter++;
                } ?>
            </title>

            <meta name="description" content="Looking for High quality <?= db_scalar("select category_name from tbl_category where category_id='$cat_id'") ?> Manufacturers in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>? Save Huge Amount, Buy from <?= $compDATA['admin_company_name'] ?>, <?= $compDATA['admin_state'] ?> - <?= db_scalar("select category_name from tbl_category where category_id='$cat_id'") ?> Wholesaler, Supplying to <?= str_replace('-', ' ', $_REQUEST['state_name']) ?> at reasonable price. Call <?= $compDATA['admin_mobile'] ?>">

            <meta name="keywords" content="<?= db_scalar("select category_name from tbl_category where category_id='$cat_id'") ?> Manufacturers in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>, <?= db_scalar("select category_name from tbl_category where category_id='$cat_id'") ?> Suppliers in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>, <?= db_scalar("select category_name from tbl_category where category_id='$cat_id'") ?> Exporter in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>, <?= db_scalar("select category_name from tbl_category where category_id='$cat_id'") ?> Traders in <?= $compDATA['admin_state'] ?>, <?= db_scalar("select category_name from tbl_category where category_id='$cat_id'") ?> <?= $compDATA['admin_company_name'] ?>">

        <?php } else if (!empty($product_id)) { ?>

            <title>
                <?php
                $business_type = explode(',', $compDATA['admin_business_type']);
                $counter = 1;
                $total_count = COUNT($business_type);
                for ($i = 0; $i < COUNT($business_type); $i++) { ?>
                    <?= db_scalar("select name from tbl_products where id='$product_id'") ?> <?= $business_type[$i] ?> in
                    <?= str_replace('-', ' ', $_REQUEST['state_name']) ?> <?php if ($counter < $total_count) { ?>,<?php } ?>
                <?php $counter++;
                } ?>
            </title>

            <meta name="description" content="Looking for High quality <?= db_scalar("select name from tbl_products where id='$product_id'") ?> Manufacturers in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>? Save Huge Amount, Buy from <?= $compDATA['admin_company_name'] ?>, <?= $compDATA['admin_state'] ?> - <?= db_scalar("select name from tbl_products where id='$product_id'") ?> Wholesaler, Supplying to <?= str_replace('-', ' ', $_REQUEST['state_name']) ?> at reasonable price. Call <?= $compDATA['admin_mobile'] ?>">

            <meta name="keywords" content="<?= db_scalar("select name from tbl_products where id='$product_id'") ?> Manufacturers in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>, <?= db_scalar("select name from tbl_products where id='$product_id'") ?> Suppliers in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>, <?= db_scalar("select name from tbl_products where id='$product_id'") ?> Exporter in <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>, <?= db_scalar("select name from tbl_products where id='$product_id'") ?> Traders in <?= $compDATA['admin_state'] ?>, <?= db_scalar("select name from tbl_products where id='$product_id'") ?> <?= $compDATA['admin_company_name'] ?>">

        <?php } else { ?>
            <title><?= $pro[0]['category_name'] ?> Manufacturer
                <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>,<?= $pro[1]['category_name'] ?>, <?= $pro[2]['category_name'] ?>
                Suppliers <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>, <?= $pro[3]['category_name'] ?>
                <?= str_replace('-', ' ', $_REQUEST['state_name']) ?></title>

            <meta name="description" content="Looking for High quality <?= $pro[2]['category_name'] ?> Manufacturer <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>? Save Huge Amount, Buy from <?= $compDATA['admin_company_name'] ?>, <?= $compDATA['admin_state'] ?> - <?= $pro[1]['category_name'] ?> Wholesaler, <?= $pro[2]['category_name'] ?> Supplying to <?= str_replace('-', ' ', $_REQUEST['state_name']) ?> at reasonable price. Call <?= $compDATA['admin_mobile'] ?>">

            <meta name="keywords" content="<?= $pro[2]['category_name'] ?> Manufacturers <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>,<?= $pro[1]['category_name'] ?> <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>, <?= $pro[2]['category_name'] ?> Suppliers <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>,<?= $pro[3]['category_name'] ?> Manufacturer <?= str_replace('-', ' ', $_REQUEST['state_name']) ?>">

        <?php }
    } else {

        if (!empty($subcat_id)) { ?>

            <title><?= db_scalar("select category_meta_title from tbl_category where category_id='$subcat_id'") ?></title>
            <meta name="description" content="<?= db_scalar("select category_meta_description from tbl_category where category_id='$subcat_id'") ?>">
            <meta name="keywords" content="<?= db_scalar("select category_meta_keywords from tbl_category where category_id='$subcat_id'") ?>">

        <?php } else if (!empty($cat_id)) { ?>

            <title><?= db_scalar("select category_meta_title from tbl_category where category_id='$cat_id'") ?></title>
            <meta name="description" content="<?= db_scalar("select category_meta_description from tbl_category where category_id='$cat_id'") ?>">
            <meta name="keywords" content="<?= db_scalar("select category_meta_keywords from tbl_category where category_id='$cat_id'") ?>">

        <?php } else if (!empty($product_id)) { ?>

            <title><?= db_scalar("select meta_title from tbl_products where id='$product_id'") ?></title>
            <meta name="description" content="<?= db_scalar("select meta_description from tbl_products where id='$product_id'") ?>">
            <meta name="keywords" content="<?= db_scalar("select meta_keywords from tbl_products where id='$product_id'") ?>">

        <?php } else if (!empty($blog_id)) { ?>

            <title><?= db_scalar("select blog_meta_title from tbl_blogs where blog_id='$blog_id'") ?></title>
            <meta name="description" content="<?= db_scalar("select blog_meta_description from tbl_blogs where blog_id='$blog_id'") ?>">
            <meta name="keywords" content="<?= db_scalar("select blog_meta_keywords from tbl_blogs where blog_id='$blog_id'") ?>">

        <?php } else { ?>

            <title><?= db_scalar("select site_pages_meta_title from tbl_site_pages where site_pages_link='$page_name'") ?></title>
            <meta name="description" content="<?= db_scalar("select site_pages_meta_description from tbl_site_pages where site_pages_link='$page_name'") ?>">
            <meta name="keywords" content="<?= db_scalar("select site_pages_meta_keyword from tbl_site_pages where site_pages_link='$page_name'") ?>">

    <?php }
    } ?>
    <link rel="canonical" href="https://<?= $_SERVER['HTTP_HOST'] ?><?= $_SERVER['REQUEST_URI'] ?>" />
    <link rel="shortcut icon" type="image/x-icon" href="<?= $site_url ?>/<?= $compDATA['admin_favicon'] ?>">
    <link href="<?= $site_url ?>/template/css/styles.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= $site_url ?>/template/css/bootstrap.min.css">

    <!-- Font awesome CSS -->
    <link rel="stylesheet" href="<?= $site_url ?>/template/css/font-awesome.min.css">

    <!-- Animate CSS -->
    <link rel="stylesheet" href="<?= $site_url ?>/template/css/animate.min.css">

    <!-- OwlCarousel CSS -->
    <link rel="stylesheet" href="<?= $site_url ?>/template/css/owl.carousel.css">

    <!-- Flaticon CSS -->
    <link rel="stylesheet" href="<?= $site_url ?>/template/flaticon/flaticon.css">

    <!-- SlickNav CSS -->
    <link rel="stylesheet" href="<?= $site_url ?>/template/css/slicknav.min.css">

    <!-- Featherlight  CSS -->
    <link rel="stylesheet" href="<?= $site_url ?>/template/css/featherlight.css">

    <!-- Featherlight Gallery CSS -->
    <link rel="stylesheet" href="<?= $site_url ?>/template/css/featherlight.gallery.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= $site_url ?>/template/css/style.css">

    <!-- Responsive CSS -->
    <link rel="stylesheet" href="<?= $site_url ?>/template/css/responsive.css">

</head>

<body>
    <?php
    $comp_data = db_query("select * from tbl_companies where comp_url='$_REQUEST[comp_url]'");
    $comp = mysqli_fetch_array($comp_data);
    $pro_data = db_query("select * from tbl_companies where comp_url='$_REQUEST[p_id]'");
    $prod = mysqli_fetch_array($pro_data);
    ?>
    <style>
        :root {
            --theme-color: <?= $comp['company_color'] ?> !important;
        }
    </style>
    <header class="bleezy-header-area">
        <div class="header-right-overlay"></div>
        <div class="mobile-top-menu">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-sm-6 col-xs-6">
                        <?php if (!empty($comp['comp_gst'])) { ?>
                            <p>GST No. <?= $comp['comp_gst'] ?>
                            </p><?php } ?>
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-6">
                        <p><i class="fa fa-envelope"></i> &nbsp;
                            <a href="mailto:"> <?= $comp['comp_email'] ?> </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="site-logo">
                        <a href="<?= $site_url ?>">
                            <img src="<?= $site_url ?>/company_logo/<?= $comp['comp_logo'] ?>" alt="<?= $comp['comp_name'] ?>" title="<?= $comp['comp_name'] ?>"> </a>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="header-right">
                        <div class="header-right-top" style="display:none">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="single-top-right">
                                        <?php if (!empty($comp['comp_gst'])) { ?>
                                            <p>GST No. <?= $comp['comp_gst'] ?>
                                            </p><?php } ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="single-top-right">
                                        <p><i class="fa fa-envelope"></i> &nbsp;
                                            <a href="mailto:"> <?= $comp['comp_email'] ?> </a>
                                        </p>

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="single-top-right">
                                        <ul>
                                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                            <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                                            <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                                            <li><a href="#"><i class="fa fa-youtube"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="menu-container">
                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <!-- Responsive Menu -->
                                    <div class="bleezy-responsive-menu"></div>
                                    <!-- Responsive Menu -->
                                    <div class="mainmenu">
                                        <nav>
                                            <ul id="bleezy_navigation">
                                                <li><a href="<?= $site_url ?>/<?= $comp_url ?>">Home</a></li>
                                                <li><a href="<?= $site_url ?>/<?= $comp_url ?>/company-profile.html">Company
                                                        Profile</a></li>
                                                <li>
                                                    <a href="<?= $site_url ?>/<?= $comp_url ?>/company-products.html">Our
                                                        Products</a>
                                                    <ul>
                                                        <?php
                                                        $products = db_query("select * from tbl_products where status='Active' and comp_id='$comp[id]' ");
                                                        while ($data = mysqli_fetch_array($products)) {
                                                            $pro_url = $site_url . "/" . $comp_url . "/" . $data['id'] . ".htm";
                                                            if (!empty($_REQUEST['state_name'])) {
                                                                $pro_url = $site_url . "/" . $_REQUEST['state_name'] . "/" . $data['id'] . ".htm";
                                                            } ?>
                                                            <li><a href="<?= $pro_url ?>"><?= $data['name'] ?></a></li>
                                                        <?php } ?>
                                                    </ul>
                                                </li>

                                                <li><a href="<?= $site_url ?>/<?= $comp_url ?>/company-gallery.html">Our
                                                        Gallery</a></li>
                                                <li><a href="<?= $site_url ?>/<?= $comp_url ?>/contact-page.html">Contact
                                                        Page</a></li>
                                                <li class="current-page-item"><a href="<?= $site_url ?>/<?= $comp_url ?>/contact-page.html">Get Free
                                                        Quotation</a></li>
                                            </ul>
                                        </nav>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>