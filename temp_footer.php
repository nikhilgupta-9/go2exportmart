<a href="<?= $site_url ?>/<?= $comp_url ?>/contact-page.html"><button type="button" class="btn fixed-btn">
        <i class="fa fa-envelope"></i> Enquiry Now</button> </a>
<!-- Footer Area Start -->
<footer class="bleezy-footer-area">
    <div class="footer-top-area section_50">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-3">
                    <div class="single-footer-widget footer-logo-widget">
                        <div class="footer-logo">
                            <img src="<?= $site_url ?>/company_logo/<?= $comp['comp_logo'] ?>" alt="<?= $comp['comp_name'] ?>"
                                title="<?= $comp['comp_name'] ?>">
                        </div>
                        <div class="footer-widget-text">
                            <p><?= $comp['slider_desc'] ?></p>

                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-3">
                    <div class="single-footer-widget">
                        <h3>Our Links</h3>
                        <ul>

                            <li><a href="<?= $site_url ?>/<?= $comp_url ?>">Home</a></li>
                            <li><a href="<?= $site_url ?>/<?= $comp_url ?>/company-profile.html">Company Profile</a></li>
                            <li><a href="<?= $site_url ?>/<?= $comp_url ?>/company-products.html">Our Products</a></li>
                            <li><a href="<?= $site_url ?>/<?= $comp_url ?>/company-gallery.html">Our Gallery</a></li>
                            <li><a href="<?= $site_url ?>/<?= $comp_url ?>/contact-page.html">Contact Page</a></li>

                        </ul>
                    </div>
                </div>
                <div class="col-md-3 col-sm-3">
                    <div class="single-footer-widget">
                        <h3>Our Products</h3>
                        <ul>
                            <?php
                            $products = db_query("select * from tbl_products where status='Active' and comp_id='$comp[id]' limit 4 ");
                            while ($data = mysqli_fetch_array($products)) {
                                $pro_url = $site_url . "/" . $comp_url . "/" . $data['url'] . ".htm";
                                if (!empty($_REQUEST['state_name'])) {
                                    $pro_url = $site_url . "/" . $_REQUEST['state_name'] . "/" . $data['url'] . ".htm";
                                } ?>
                                <li><a href="<?= $pro_url ?>"><?= $data['name'] ?></a></li>
                            <?php } ?>
                            <li><a href="<?= $site_url ?>/<?= $comp_url ?>/company-products.html">View All Products</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3 col-sm-3">
                    <div class="single-footer-widget">
                        <h3>Contact Detail</h3>
                        <div class="latest-post-footer clearfix">
                            <div class="latest-post-footer-left">
                                <i class="fa fa-phone"></i>
                            </div>
                            <div class="latest-post-footer-right">
                                <h4><a href="#"> Make a Call</a></h4>
                                <p>+91 xx xxx xx xxx</p>
                            </div>
                        </div>
                        <div class="latest-post-footer clearfix">
                            <div class="latest-post-footer-left">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div class="latest-post-footer-right">
                                <h4><a href="#">Email Us On</a></h4>
                                <p>incoded_email</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="copyright-right">
                        <p> &copy; 2023 Copyright go2exportmart.com . All rights reserved</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- Footer Area End -->



<!-- jQuery -->
<script src="<?= $site_url ?>/template/js/jquery.min.js"></script>

<!-- Bootstrap JS -->
<script src="<?= $site_url ?>/template/js/bootstrap.min.js"></script>

<!-- Featherlight JS -->
<script src="<?= $site_url ?>/template/js/featherlight.js"></script>

<!-- Featherlight Gallery JS -->
<script src="<?= $site_url ?>/template/js/featherlight.gallery.js"></script>

<!-- OwlCarousel JS -->
<script src="<?= $site_url ?>/template/js/owl.carousel.min.js"></script>

<!-- SlickNav JS -->
<script src="<?= $site_url ?>/template/js/jquery.slicknav.min.js"></script>

<!-- Gmap JS -->
<script src="<?= $site_url ?>/template/js/gmap.js"></script>

<!-- Progressbar js -->
<script src="<?= $site_url ?>/template/js/progressbar.min.js"></script>

<!-- Counter JS -->
<script src="<?= $site_url ?>/template/js/jquery.counterup.min.js"></script>

<!-- Counter JS -->
<script src="<?= $site_url ?>/template/js/waypoints-min.js"></script>

<!-- Custom JS -->
<script src="<?= $site_url ?>/template/js/custom.js"></script>


</body>