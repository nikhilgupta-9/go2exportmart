<?php include_once 'temp_header.php'; ?>
<!-- Breadcromb Area Start -->
<?php
$id = $_REQUEST['p_id'];
$product_data = db_query("select * from tbl_products where status='Active' and id='$_REQUEST[p_id]'");
$product = mysqli_fetch_array($product_data);
$comp = mysqli_fetch_array(db_query("select * from tbl_companies where id='$product[comp_id]' "));
?>
<section class="bleezy-breadcromb-area">
    <div class="breadcromb-top section_50">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcromb-top-text">
                        <h2><?= $product['name'] ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php print_r($comp)?>
    <div class="breadcromb-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcromb-bottom-text">
                        <ul>
                            <li><a href="<?= $site_url ?>/<?= $comp_url ?>">home</a></li>
                            <li><a href="#"><i class="fa fa-long-arrow-right"></i></a></li>
                            <li><?= $product['name'] ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcromb Area End -->



<!-- About Page Start -->
<section class="bleezy-about-page section_100">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="about-left">
                    <h2><?= $product['name'] ?></h2>
                    <p><?= $product['description'] ?> </p>
                    <div class="contact-form">
                        <a href="<?= $site_url ?>/<?= $comp_url ?>/contact-page.html">
                            <button type="button" style="margin:0"> Enquiry Now </button>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="about-right" style="overflow: hidden;">
                    <img src="<?= $site_url ?>/uploaded_files/<?= $product['image_name'] ?>" alt="<?= $product['name'] ?>" title="<?= $product['name'] ?>" style="height: 320px; width: fit-content;  max-width: fit-content;">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Page End -->


<?php include_once 'temp_footer.php'; ?>