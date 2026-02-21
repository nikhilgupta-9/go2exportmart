<?php include_once 'header.php'; ?>
<?php
$page_data = db_query("select * from tbl_site_pages where site_pages_id='11'");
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
            <div class="col-xl-6 col-lg-6">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d19818.329053859958!2d77.07073523593898!3d28.587212927991885!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d1b3e85ca919b%3A0x9566fb3bb55ad772!2sSector%207%20Dwarka%2C%20Dwarka%2C%20Delhi!5e0!3m2!1sen!2sin!4v1769168131296!5m2!1sen!2sin"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="col-xl-6 col-lg-6">
                <img src="<?= $site_url ?>/static_files/<?= $page['site_pages_image_name'] ?>"
                    alt="<?= $compDATA['admin_company_name'] ?>" title="<?= $compDATA['admin_company_name'] ?>">
                <?= $page['site_pages_description'] ?>
            </div>
            <!-- <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                
            </div> -->
        </div>
    </div>
</section>


<?php include_once 'footer.php'; ?>