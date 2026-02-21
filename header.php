<?php
include_once 'includes/dbsmain.inc.php';
include_once 'site-main-query.php';
redirectTohttps();
date_default_timezone_set("asia/kolkata");
$currDate = date('Y-m-d');
$site_url = $compDATA['admin_website_url'];
$page_name = basename($_SERVER['PHP_SELF'], '.php');
$redirect = $site_url . "/" . $page_name . ".html";
$actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php if (!empty($subcat_id)) { ?>
        <title><?= db_scalar("select category_meta_title from tbl_category where category_id='$subcat_id'") ?></title>
        <meta name="description"
            content="<?= db_scalar("select category_meta_description from tbl_category where category_id='$subcat_id'") ?>">
        <meta name="keywords"
            content="<?= db_scalar("select category_meta_keywords from tbl_category where category_id='$subcat_id'") ?>">
    <?php } else if (!empty($cat_id)) { ?>
            <title><?= db_scalar("select category_meta_title from tbl_category where category_id='$cat_id'") ?></title>
            <meta name="description"
                content="<?= db_scalar("select category_meta_description from tbl_category where category_id='$cat_id'") ?>">
            <meta name="keywords"
                content="<?= db_scalar("select category_meta_keywords from tbl_category where category_id='$cat_id'") ?>">
    <?php } else if (!empty($product_id)) { ?>
                <title><?= db_scalar("select meta_title from tbl_products where id='$product_id'") ?></title>
                <meta name="description"
                    content="<?= db_scalar("select meta_description from tbl_products where id='$product_id'") ?>">
                <meta name="keywords" content="<?= db_scalar("select meta_keywords from tbl_products where id='$product_id'") ?>">
    <?php } else if (!empty($blog_id)) { ?>
                    <title><?= db_scalar("select blog_meta_title from tbl_blogs where blog_id='$blog_id'") ?></title>
                    <meta name="description"
                        content="<?= db_scalar("select blog_meta_description from tbl_blogs where blog_id='$blog_id'") ?>">
                    <meta name="keywords"
                        content="<?= db_scalar("select blog_meta_keywords from tbl_blogs where blog_id='$blog_id'") ?>">
    <?php } else { ?>
                    <title><?= db_scalar("select site_pages_meta_title from tbl_site_pages where site_pages_link='$page_name'") ?>
                    </title>
                    <meta name="description"
                        content="<?= db_scalar("select site_pages_meta_description from tbl_site_pages where site_pages_link='$page_name'") ?>">
                    <meta name="keywords"
                        content="<?= db_scalar("select site_pages_meta_keyword from tbl_site_pages where site_pages_link='$page_name'") ?>">
    <?php } ?>
    <meta name="google-site-verification" content="kD6KmtCeCm2R-6pcun625t14OKXYAqnbeK7St3zgplw" />
    <link rel="canonical" href="https://<?= $_SERVER['HTTP_HOST'] ?><?= $_SERVER['REQUEST_URI'] ?>" />
    <link rel="shortcut icon" type="image/x-icon" href="<?= $site_url ?>/<?= $compDATA['admin_favicon'] ?>">
    <link href="assets/css/styles.css" rel="stylesheet">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <meta name="author" content="Go 2 Export Mart">

    <!-- Add jQuery FIRST -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Then Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Then Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    </head>

<style>
    .hamburger {
        font-size: 22px;
        margin-left: 30px;
    }

    .second-nav {
        font-size: 14px;
        font-weight: 600;
        margin: 4px;
        cursor: pointer;
    }

    .dropbtn {
        /* background-color: #04AA6D; */
        color: black;
        font-weight: 600;
        margin: 4px;
        cursor: pointer;
        font-size: 14px;
        border: none;
    }

    .dropdown {
        position: relative;
        display: inline-block;
        width: 10%;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        top: 75%;
        background-color: #f1f1f1;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
    }

    .dropdown-content a {
        color: black;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
    }

    .dropdown-content a:hover {
        background-color: #ddd;
    }

    .dropdown:hover .dropdown-content {
        display: block;
    }

    .dropdown:hover .dropbtn {
        background-color: #3e8e41;
    }
</style>
<style>
    a {
        text-decoration: none;
    }
</style>
<body>
    <div id="main-wrapper">
        <div class="visionworlmart_head">
            <div class="header header-dark dark-text">
                <div class="container">
                    <nav id="navigation" class="navigation navigation-landscape">
                        <div class="nav-header"><a href="<?= $site_url ?>" class="nav-brand" title="Menu" name="menu"></a>
                            <div class="nav-toggle"></div>
                            <div class="mobile_nav">
                                <ul>
                                    <li>
                                        <a href="#" title="Login-Account" data-bs-toggle="modal" data-bs-target="#login"
                                            class="crs_yuo12 w-auto text-white theme-bg"><span class="embos_45"><i
                                                    class="fas fa-plus me-2"></i>Add Listing</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="nav-menus-wrapper" style="transition-property: none;">
                            <ul class="nav-menu">
                                <?php
                                $our_prd_url = $site_url . "/our-products.html";
                                if (!empty($_REQUEST['state_name'])) {
                                    $our_prd_url = $site_url . "/our-products/" . $_REQUEST['state_name'];
                                }
                                $link_sql = db_query("select * from tbl_site_pages where 1 and site_pages_status='Active' and site_pages_show_in_header='Yes' order by site_pages_order_by asc");
                                if (mysqli_num_rows($link_sql) > 0) {
                                    while ($link_data = mysqli_fetch_array($link_sql)) {
                                        $pgName = $link_data['site_pages_link'];
                                        if ($pgName == "our-products") { ?><li><a
                                                                href="<?= $site_url ?>/manufacturers.html"
                                                                title="<?= $link_data['site_pages_name'] ?>"><?= $link_data['site_pages_name'] ?></a>
                                                        </li><?php } else { ?><li><a href="<?= $site_url ?>/<?= $pgName ?>.html"
                                                                title="<?= $link_data['site_pages_name'] ?>"><?= $link_data['site_pages_name'] ?></a>
                                                        </li><?php }
                                    }
                                } ?></ul>
                            <ul class="nav-menu nav-menu-social align-to-right">
                                <li><a href="<?= $site_url ?>/post-your-requirement.html" title="Post Here"> <i
                                            class="fas fa-rss me-2"></i> Post Your Requirement (For Buyers)</a></li>
                                <li class="add-listing">
                                    <div class="lis-div"><i class="fas fa-plus me-2"></i>For Sellers
                                        <div class="join-box">
                                            <!-- <?= $site_url ?> -->
                                            <!-- add this code while pushing in production and change file extension from php to html  -->
                                            <a href="edit-catalogue.php" class="join-btn1">Sign In</a>
                                            <a href="new-member.php" class="join-btn2">Join Free</a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
            <div class="top-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-4">
                            <a href="<?= $site_url ?>" class="navs" title="company Logo">
                                <img src="<?= $site_url ?>/header_files/<?= db_scalar("select header_logo from tbl_header where header_status='Active'") ?>" alt="<?= $compDATA['admin_company_name'] ?>" title="<?= $compDATA['admin_company_name'] ?>"
                                    style="max-height:70px;"> 
                            </a>
                        </div>
                        <div class="col-lg-5">

                            <form class="main-search-wrap fl-wrap one-column" action="search-result.php" method="get">
                                <div class="search-bar">
                                    <div class="main-search-item">
                                        <div class="input-group">
                                            <select class="head-select" name="search_type" id="search_type">
                                                <option value="prod&ser">Products & Services</option>
                                                <option value="comp">Companies</option>
                                                <option value="leads">Buy Leads</option>
                                            </select>
                                            <input type="search" id="search_keyword" name="search_keyword" class="form-control radius"
                                                <?php if (isset($_REQUEST['search_keyword'])) { ?> value="<?= $_REQUEST['search_keyword'] ?>"
                                                <?php } ?> required>
                                            <p>testing</p>
                                        </div>
                                    </div>
                                    <div class="main-search-button">
                                        <button class="btn full-width theme-bg text-white" type="submit" name="search_submit">
                                            <i class="fas fa-search"></i>&nbsp;<span>Search</span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-3">
                            <div class="call-now">
                                <a href="tel:+91<?= $compDATA['admin_mobile'] ?>">
                                    <i class="fas fa-phone-alt me-2 blinker"></i>Support +91 <?= $compDATA['admin_mobile'] ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="news">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 area">
                            <?php
                            $categories = db_query("select * from tbl_category where category_status='Active' and category_for_home='Yes' limit 10");
                            while ($cat = mysqli_fetch_array($categories)) {
                                $cat_url = $site_url . "/" . $cat['category_url'] . ".html";
                                if (!empty($_REQUEST['state_name'])) {
                                    $cat_url = $site_url . "/" . $cat['category_url'] . ".html";
                                } ?> <a href="<?= $cat_url ?>"><?= $cat['category_name'] ?></a><?php } ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- <div class="container-fluid">
        <div class="row">
            <div class=" area">

                <div class="row">
                    <div class="dropdown">

                        <div class="col-1 second-nav d-block text-center my-4"><i
                                class="fa-solid fa-bars hamburger"></i>
                            <button class="dropbtn"> All Category</button>
                        </div>
                        <div class="dropdown-content">
                            <a href="#">Link 1</a>
                            <a href="#">Link 2</a>
                            <a href="#">Link 3</a>
                        </div>
                    </div>

                    <div class="col-1 second-nav d-block text-center"><img src="imgk/1.jpg" width="95%">Mobile & TV
                    </div>
                    <div class="col-1 second-nav d-block text-center"><img src="imgk/2.jpg" width="95%">Electronics
                    </div>
                    <div class="col-1 second-nav d-block text-center"><img src="imgk/3.jpg" width="95%">Fashion</div>
                    <div class="col-1 second-nav d-block text-center"><img src="imgk/4.jpg" width="95%">Home & Kitchen
                    </div>
                    <div class="col-1 second-nav d-block text-center"><img src="imgk/5.jpg" width="95%">Furniture</div>
                    <div class="col-1 second-nav d-block text-center"><img src="imgk/6.jpg" width="95%">Grocery & Garmet
                    </div>
                    <div class="col-1 second-nav d-block text-center"><img src="imgk/7.jpg" width="95%">Health and
                        Beauty</div>
                    <div class="col-1 second-nav d-block text-center"><img src="imgk/8.jpg" width="95%">Industrial
                        Machinaries</div>
                    <div class="col-1 second-nav d-block text-center"><img
                            src="imgk/Brown Beige Cute Bakery Logo (1).jpg" width="95%">Agriculture& Commodities</div>
                    <div class="col-1 second-nav d-block text-center"><img src="imgk/9.jpg" width="95%">Sports & Games
                    </div> -->
        <!-- <div class="col-1 second-nav">2sdfsdfsfsfsf  dgdfsfssdfsd</div> -->
        <!-- </div>
    </div>
    </div> -->
    </div>