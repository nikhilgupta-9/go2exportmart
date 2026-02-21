<?php include_once 'header.php'; ?>
<?php
$page_data = db_query("select * from tbl_site_pages where site_pages_id='80'");
$page = mysqli_fetch_array($page_data);
?>
<div class="py-3">
    <div class="container">
        <div class="row">
            <div class="colxl-12 col-lg-12 col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= $site_url ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= $site_url ?>/buy-leads.html">Buy Leads</a></li>
                        <li class="breadcrumb-item active" aria-current="page"> Membership Plan </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<section class="space min gray">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9 col-sm-12">
                <div class="sec_title position-relative text-center mb-5">
                    <h2 class="ft-bold"><i class="fas fa-star" style="color: gold;"></i> Choose Your Preferred Plan <i
                            class="fas fa-star" style="color: gold;"></i> </h2>
                </div>
            </div>
        </div>

        <div class="row">

            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="visionworldmart-price-wrap">
                    <div class="visionworldmart-author-header">
                        <div class="visionworldmart-price-currency">
                            <h3><span class="visionworldmart-new-price theme-cl">&#8377;<del>18000</del></span>
                                <span class="visionworldmart-old-price">+<del>18% GST</del></span>
                            </h3>
                        </div>
                        <div class="visionworldmart-price-title">
                            <div class="visionworldmart-price-tlt">
                                <h4>GOLD SUPPLIER</h4>
                            </div>
                            <div class="visionworldmart-price-ribbon"><span class="visionworldmart-ribbon-offer"> Per
                                    Year</span></div>
                        </div>
                        <div class="visionworldmart-price-subtitle">Best Choice for Individuals </div>
                    </div>
                    <div class="visionworldmart-price-body">
                        <ul class="price__features">
                            <li><i class="fa fa-check"></i> Go 2 Export Mart Listing</li>
                            <li><i class="fa fa-check"></i> 25 Product Showcase on G2EM Portal </li>
                            <li><i class="fa fa-check"></i> 25 Product Showcase on Website </li>
                            <li><i class="fa fa-check"></i> Website www.yourcompanyname.com/net/in </li>
                            <li><i class="fa fa-check"></i> 1 Yr Domain + Hosting + Maintenance </li>
                            <li><i class="fa fa-times"></i> SSL CERTIFIED Secure Website</li>
                            <li><i class="fa fa-times"></i> Website Admin Panel</li>
                            <li><i class="fa fa-check"></i> 04 Access Business Inquiry contact</li>
                            <li><i class="fa fa-times"></i> Regd. Old Buyer Database Access </li>
                            <li><i class="fa fa-times"></i> Verified Supplier ( Trust Seal ) </li>
                            <li><i class="fa fa-times"></i> Corporate video of your company </li>
                            <li><i class="fa fa-times"></i> Company E-Broucher Design </li>
                            <li><i class="fa fa-check"></i> Buyer enquiry alerts through Email</li>
                            <li><i class="fa fa-times"></i> SEO &amp; Website Promotion </li>
                            <li><i class="fa fa-times"></i> Language Convertor on Website </li>
                            <li><i class="fa fa-times"></i> Live Chat on Website </li>
                            <li><i class="fa fa-times"></i> Social Media Profile Management </li>
                            <li><i class="fa fa-check"></i> 12 Months Support &amp; Updates </li>
                        </ul>
                    </div>
                    <div class="visionworldmart-price-bottom">
                        <!--<a class="visionworldmart-price-btn active" href="#" data-bs-toggle="modal" data-bs-target="#payment"><i class="fas fa-shopping-basket"></i> Purchase Now</a>-->
                        <a class="visionworldmart-price-btn active" href="<?= $site_url ?>/comming-soon.php"
                            target="_blank"><i class="fas fa-shopping-basket"></i> Purchase Now</a>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="visionworldmart-price-wrap">
                    <div class="visionworldmart-author-header">
                        <div class="visionworldmart-price-currency">
                            <h3><span class="visionworldmart-new-price theme-cl">&#8377;<del>30000</del></span>
                                <span class="visionworldmart-old-price">+<del>18% GST</del></span>
                            </h3>
                        </div>
                        <div class="visionworldmart-price-title">
                            <div class="visionworldmart-price-tlt">
                                <h4>PLATINUM SUPPLIER</h4>
                            </div>
                            <div class="visionworldmart-price-ribbon"><span class="visionworldmart-ribbon-offer"> Per
                                    Year</span></div>
                        </div>
                        <div class="visionworldmart-price-subtitle">Best Choice for Small Business </div>
                    </div>
                    <div class="visionworldmart-price-body">
                        <ul class="price__features">
                            <li><i class="fa fa-check"></i> Go 2 Export Mart Listing</li>
                            <li><i class="fa fa-check"></i> 50 Product Showcase on G2EM Portal </li>
                            <li><i class="fa fa-check"></i> 50 Product Showcase on Website </li>
                            <li><i class="fa fa-check"></i> Website www.yourcompanyname.com/net/in </li>
                            <li><i class="fa fa-check"></i> 1 Yr Domain + Hosting + Maintenance </li>
                            <li><i class="fa fa-times"></i> SSL CERTIFIED Secure Website</li>
                            <li><i class="fa fa-times"></i> Website Admin Panel</li>
                            <li><i class="fa fa-check"></i> 06 Access Business Inquiry contact</li>
                            <li><i class="fa fa-check"></i> Regd. Old Buyer Database Access</li>
                            <li><i class="fa fa-times"></i> Google Adwords </li>
                            <li><i class="fa fa-times"></i> Verified Supplier ( Trust Seal ) </li>
                            <li><i class="fa fa-times"></i> Corporate video &amp; E-Broucher of your company </li>
                            <li><i class="fa fa-check"></i> Buyer enquiry alerts through Email</li>
                            <li><i class="fa fa-check"></i> SEO &amp; Website Promotion </li>
                            <li><i class="fa fa-times"></i> Language Covertor &amp; Live Chat on Website </li>
                            <li><i class="fa fa-times"></i> Live Chat on Website </li>
                            <li><i class="fa fa-check"></i> Social Media Profile Management </li>
                            <li><i class="fa fa-check"></i> 12 Months Support &amp; Updates </li>
                        </ul>
                    </div>
                    <div class="visionworldmart-price-bottom">
                        <!--<a class="visionworldmart-price-btn active" href="#" data-bs-toggle="modal" data-bs-target="#payment"><i class="fas fa-shopping-basket"></i> Purchase Now</a>-->
                        <a class="visionworldmart-price-btn active" href="<?= $site_url ?>/comming-soon.php"
                            target="_blank"><i class="fas fa-shopping-basket"></i> Purchase Now</a>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="visionworldmart-price-wrap">
                    <div class="visionworldmart-author-header">
                        <div class="visionworldmart-price-currency">
                            <h3><span class="visionworldmart-new-price theme-cl">&#8377;<del>50000</del></span>
                                <span class="visionworldmart-old-price">+<del>18% GST</del></span>
                            </h3>
                        </div>
                        <div class="visionworldmart-price-title">
                            <div class="visionworldmart-price-tlt">
                                <h4>PLATINUM PRO SUPPLIER</h4>
                            </div>
                            <div class="visionworldmart-price-ribbon"><span class="visionworldmart-ribbon-offer"> Per
                                    Year</span></div>
                        </div>
                        <div class="visionworldmart-price-subtitle">Best Choice for Corporate Business </div>
                    </div>
                    <div class="visionworldmart-price-body">
                        <ul class="price__features">
                            <li><i class="fa fa-check"></i> Go 2 Export Mart Listing</li>
                            <li><i class="fa fa-check"></i> 100 Product Showcase on G2EM Portal </li>
                            <li><i class="fa fa-check"></i> 100 Product Showcase on Website </li>
                            <li><i class="fa fa-check"></i> Website www.yourcompanyname.com/net/in </li>
                            <li><i class="fa fa-check"></i> 1 Yr Domain + Hosting + Maintenance </li>
                            <li><i class="fa fa-check"></i> SSL CERTIFIED Secure Website</li>
                            <li><i class="fa fa-check"></i> Website Admin Panel</li>
                            <li><i class="fa fa-check"></i> 10 Access Business Inquiry contact</li>
                            <li><i class="fa fa-check"></i> Regd. Old Buyer Database Access</li>
                            <li><i class="fa fa-times"></i> Google Adwords </li>
                            <li><i class="fa fa-times"></i> Verified Supplier ( Trust Seal ) </li>
                            <li><i class="fa fa-times"></i> Corporate video &amp; E-Broucher of your company </li>
                            <li><i class="fa fa-check"></i> Buyer enquiry alerts through Email</li>
                            <li><i class="fa fa-check"></i> SEO &amp; Website Promotion </li>
                            <li style="font-size: 13px;"><i class="fa fa-check"></i> Language Covertor &amp; Live Chat
                                on Website </li>
                            <li><i class="fa fa-times"></i> Live Chat on Website </li>
                            <li><i class="fa fa-check"></i> Social Media Profile Management </li>
                            <li><i class="fa fa-check"></i> 12 Months Support &amp; Updates </li>
                        </ul>
                    </div>
                    <div class="visionworldmart-price-bottom">
                        <!--<a class="visionworldmart-price-btn active" href="#" data-bs-toggle="modal" data-bs-target="#payment"><i class="fas fa-shopping-basket"></i> Purchase Now</a>-->
                        <a class="visionworldmart-price-btn active" href="<?= $site_url ?>/comming-soon.php"
                            target="_blank"><i class="fas fa-shopping-basket"></i> Purchase Now</a>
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
<div class="modal fade" id="payment" tabindex="-1" role="dialog" aria-labelledby="loginmodal" aria-hidden="true">
    <div class="modal-dialog login-pop-form" role="document">
        <div class="modal-content" id="loginmodal">
            <div class="modal-headers">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span class="ti-close"></span>
                </button>
            </div>
            <div class="modal-body p-2">
                <img src="<?= $site_url ?>/assets/img/payment.jpeg" class="img-thumbnail">
            </div>
        </div>
    </div>
</div>

<?php include_once 'footer.php'; ?>