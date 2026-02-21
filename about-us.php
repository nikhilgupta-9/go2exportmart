<?php include_once 'header.php'; ?>
<?php
$page_data = db_query("select * from tbl_site_pages where site_pages_id='2'");
$page = mysqli_fetch_array($page_data);
?>

<section class="about-bg bg-cover" style="background:url(assets/img/about.jpg) no-repeat;">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-8 col-md-11 col-sm-12">
                <div class="abt-caption">
                    <div class="abt-caption-head">
                        <h1>Smart team alwasy create better thing and best Business to Business solutions.</h1>
                        <div class="abt-bt-info"><a href="<?= $site_url ?>/membership.html"
                                class="btn ft-medium theme-cl bg-white rounded">Get Started<i
                                    class="fas fa-arrow-right ms-2"></i></a></div>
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
                <img src="<?= $site_url ?>/static_files/<?= $page['site_pages_image_name'] ?>"
                    alt="<?= $compDATA['admin_company_name'] ?>" title="<?= $compDATA['admin_company_name'] ?>">
                <?= $page['site_pages_description'] ?>
            </div>
        </div>
    </div>
</section>


<?php include_once 'footer.php'; ?>