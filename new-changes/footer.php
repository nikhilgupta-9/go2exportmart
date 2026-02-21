<div class="visionworldmart_footer">
    <footer class="dark-footer skin-dark-footer style-2 ">
        <div class="footer-middle">
            <div class="container">
                <div class="row">

                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 d-flex">
                        <img src="<?= $site_url ?>/assets/img/footer.png" class="img-fluid m-auto" alt="">
                    </div>

                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12">
                        <div class="footer_widget">

                            <div class="widget_title">
                                Contact Detail</div>
                            <div class="address mt-3">
                                Email Us On <br>
                                <?= $compDATA['admin_email'] ?> <br>
                                Call Us On <br>
                                <?= $compDATA['admin_mobile'] ?>
                            </div>
                            <div class="address mt-2">
                                <ul class="list-inline">
                                    <?php if (!empty($compDATA['admin_facebook_link'])) { ?>
                                        <li class="list-inline-item">
                                            <a href="<?= $compDATA['admin_facebook_link'] ?>" class="theme-cl"
                                                title="Facebook">
                                                <i class="lni lni-facebook-filled"></i>
                                            </a>
                                        </li><?php } ?>

                                    <?php if (!empty($compDATA['admin_twitter_link'])) { ?>
                                        <li class="list-inline-item"><a href="<?= $compDATA['admin_twitter_link'] ?>"
                                                class="theme-cl" title="Twitter"><i class="lni lni-twitter-filled"></i></a>
                                        </li>
                                    <?php } ?>

                                    <?php if (!empty($compDATA['admin_linkedin_link'])) { ?>
                                        <li class="list-inline-item"><a href="<?= $compDATA['admin_linkedin_link'] ?>"
                                                class="theme-cl" title="linkedin"><i
                                                    class="lni lni-linkedin-original"></i></a></li>
                                    <?php } ?>
                                    <?php if (!empty($compDATA['admin_youtube_link'])) { ?>
                                        <li class="list-inline-item"><a href="#" class="theme-cl" title="Youtube"><i
                                                    class="lni lni-youtube"></i></a></li>
                                    <?php } ?>
                                    <?php if (!empty($compDATA['admin_instagram_link'])) { ?>
                                        <li class="list-inline-item"><a href="#" class="theme-cl" title="Instagram"><i
                                                    class="lni lni-instagram-filled"></i></a></li>
                                    <?php } ?>

                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 col-6">
                        <div class="footer_widget">
                            <div class="widget_title">Main Navigation</div>
                            <ul class="footer-menu">
                                <li><a href="<?= $site_url ?>">B2B Portal</a></li>
                                <li><a href="<?= $site_url ?>/about-us.html">Who We Are</a></li>
                                <li><a href="<?= $site_url ?>/refund-policy.html">Refund Policy</a> </li>
                                <li> <a href="<?= $site_url ?>/terms-conditions.html">Terms & Conditions</a> </li>
                                <li><a href="<?= $site_url ?>/privacy-policy.html">Privacy Policy</a></li>
                                <li><a href="<?= $site_url ?>/shipping-policy.html">Shipping Policy</a> </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 col-6">
                        <div class="footer_widget">
                            <div class="widget_title">Business Directory</div>
                            <ul class="footer-menu">
                                <li><a href="<?= $site_url ?>/industries.html">Browse Categories</a></li>
                                <li><a href="make-payments.php">Make Payments</a></li>
                                <li><a href="<?= $site_url ?>/membership.html">Membership</a></li>
                                <li><a href="<?= $site_url ?>/buy-leads.html">Find Buy Leads</a>
                                <li><a href="<?= $site_url ?>/sitemap.html">Sitemap</a></li>
                                <li><a href="<?= $site_url ?>/manufacturers.html">Find Supplier</a></li>
                            </ul>
                        </div>
                    </div>
                    <?php
                    $categories = db_query("select * from tbl_category where category_status='Active' and category_parent_id='0' limit 3");
                    while ($cat = mysqli_fetch_array($categories)) {
                        $cat_url = $site_url . "/" . $cat['category_url'] . ".html";
                        if (!empty($_REQUEST['state_name'])) {
                            $cat_url = $site_url . "/" . $_REQUEST['state_name'] . "/" . $cat['category_url'] . ".html";
                        } ?>
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12">
                            <div class="footer_widget">
                                <div class="widget_title"><?= $cat['category_name'] ?></div>
                                <ul class="footer-menu">
                                    <?php
                                    $products = db_query("select * from tbl_category where category_status='Active' and category_parent_id='$cat[category_id]' and category_for_home='Yes' limit 6");
                                    while ($pro = mysqli_fetch_array($products)) {
                                        $pro_url = $site_url . "/" . $pro['category_url'] . ".html";
                                        if (!empty($_REQUEST['state_name'])) {
                                            $pro_url = $site_url . "/" . $_REQUEST['state_name'] . "/" . $pro['category_url'] . ".html";
                                        } ?>
                                        <li><a href="<?= $pro_url ?>"><?= $pro['category_name'] ?></a></li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12">
                        <div class="footer_widget">
                            <div class="widget_title"> Pan India Serve</div>
                            <ul class="footer-menu">
                                <li><a href="<?= $site_url ?>/new-delhi/">
                                        New Delhi</a></li>
                                <li><a href="<?= $site_url ?>/maharastra/">
                                        Maharastra</a></li>
                                <li><a href="<?= $site_url ?>/uttar-pradesh/">
                                        Uttar Pradesh</a></li>
                                <li><a href="<?= $site_url ?>/gujarat/">
                                        Gujrat</a></li>
                                <li><a href="<?= $site_url ?>/haryana/">
                                        Haryana</a></li>
                                <li><a href="<?= $site_url ?>/madhya-pradesh/">
                                        Madhya Pradesh</a></li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="footer-bottom bg-dark py-3">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Copyright -->
                    <div class="col-lg-4 col-md-4 mb-2 mb-md-0">
                        <p class="mb-0 text-light small">
                            ©
 <?php echo date('Y'); ?> <strong>Go 2 Export Mart</strong>
                        </p>
                    </div>

                    <!-- Trust Seals -->
                    <div class="col-lg-4 col-md-4 mb-2 mb-md-0">
                        <div class="d-flex justify-content-center gap-2">
                            <span class="badge bg-success">
                                <i class="lni lni-shield-check me-1"></i> Verified
                            </span>
                            <span class="badge bg-info">
                                <i class="lni lni-lock me-1"></i> Secure
                            </span>
                            <span class="badge bg-warning text-dark">
                                <i class="lni lni-bolt me-1"></i> 24/7 Support
                            </span>
                        </div>
                    </div>

                    <!-- Back to Top -->
                    <div class="col-lg-4 col-md-4 text-lg-end">
                        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
                            class="btn btn-link text-light text-decoration-none p-0">
                            <i class="lni lni-arrow-up-circle me-1"></i> Back to Top
                        </button>
                    </div>
                </div>

                <!-- Simple Links -->
                <div class="row mt-2">
                    <div class="col-12">
                        <div class="text-center">
                            <span class="text-muted small me-3">Part of <strong>Global Trade Network</strong></span>
                            <span class="text-muted small me-3">•</span>
                            <span class="text-muted small">Member since 2020</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>




<!-- <div class="modal fade" id="enquiry" tabindex="-1" role="dialog" aria-labelledby="loginmodal" aria-hidden="true">
    <div class="modal-dialog login-pop-form" role="document">
        <div class="modal-content" id="loginmodal">
            <div class="modal-headers">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span class="ti-close"></span>
                </button>
            </div>

            <div style="border: inset 3px solid #000;" class="modal-body p-5">
                <div class="text-center mb-4">
                    <h4 class="m-0 ft-medium">Submit Your Detail</h4>
                </div>

                <form class="submit-form" method="post"
                    action="<?= htmlspecialchars($site_url . "/enquiry-submit.php") ?>">
                    <input type="hidden" name="current_url" id="current_url" value="<?= $actual_link ?>">
                    <input type="hidden" name="source" id="source" value="<?= $source ?>">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Your Name" name="u_name"
                                    style="height:45px !important">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Your Email" name="u_email"
                                    style="height:45px !important">
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group">
                                <input type="text" name="u_phone" placeholder="Your Phone" class="form-control"
                                    style="height:45px !important">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <input type="text" name="u_message" placeholder="Enquiry Purpose" class="form-control"
                                    style="height:45px !important">
                            </div>
                        </div>
                        <div class='req'>
                            <label for='website'>Leave blank</label>
                            <input type='text' name='website'>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-sm full-width theme-bg text-light rounded ft-medium"
                            name="submit"> Submit Now </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> -->
<!-- End Modal -->


<div class="modal fade" id="login" tabindex="-1" role="dialog" aria-labelledby="loginmodal" aria-hidden="true">
    <div class="modal-dialog login-pop-form" role="document">
        <div class="modal-content" id="loginmodals">
            <div class="modal-headers">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span class="ti-close"></span>
                </button>
            </div>


            <div class="modal-body p-5">
                <div class="text-center mb-4">
                    <h4 class="m-0 ft-medium">Free Post Your Requirment</h4>
                </div>

                <form class="submit-form" method="post"
                    action="<?= htmlspecialchars($site_url . "/post-enquiry-submit.php") ?>">
                    <input type="hidden" name="current_url" id="current_url" value="<?= $actual_link ?>">
                    <input type="hidden" name="source" id="source" value="<?= $source ?>">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <select name="cat_id" id="cat_id" class="form-control" onChange="getSubcat(this.value)">
                                    <option value="">Choose Main Category</option>
                                    <?php
                                    $cats = db_query("select * from tbl_category where category_status='Active' and category_parent_id=0");
                                    while ($row = mysqli_fetch_array($cats)) { ?>
                                        <option value="<?= $row['category_id'] ?>" <?php if ($row['category_id'] == $cat_id) { ?> selected <?php } ?>><?= $row['category_name'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <select name="subcat_id" id="subcat_id" class="form-control"
                                    onChange="getFinalcat(this.value)">
                                    <option value="">Choose Sub Category</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <select name="finalcat_id" id="finalcat_id" class="form-control">
                                    <option value="">Choose Final Category</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Write Offer Title"
                                    name="offer_title">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <input type="number" class="form-control" placeholder="Write Offer Qty" name="qty">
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
                        <div class="col-lg-12">
                            <div class="form-group"><textarea name="u_message" rows="3"
                                    placeholder="Your requirement detail" class="form-control"
                                    style="height:50px !important"></textarea>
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
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-md full-width theme-bg text-light rounded ft-medium"
                            name="submit"> Submit Post Free </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->

<a id="tops-button" class="top-scroll" title="Back to top" href="#"><i class="ti-arrow-up"></i></a>


</div>

<link rel='stylesheet' id='engitech-flaticon-font-css'
    href='https://digiglobalsolutions.com/wp-content/themes/engitech/css/flaticon.css' type='text/css' media='all' />
<script src="<?= $site_url ?>/assets/js/jquery.min.js"></script>
<script>
    var site_url = "<?= $site_url ?>";
</script>
<script src="<?= $site_url ?>/assets/js/popper.min.js"></script>
<script src="<?= $site_url ?>/assets/js/bootstrap.min.js"></script>
<script src="<?= $site_url ?>/assets/js/slick.js"></script>
<script src="<?= $site_url ?>/assets/js/jquery.magnific-popup.min.js"></script>
<script src="<?= $site_url ?>/assets/js/dropzone.js"></script>
<script src="<?= $site_url ?>/assets/js/counterup.js"></script>
<!--<script src="<?= $site_url ?>/assets/js/lightbox.js"></script>-->
<script src="<?= $site_url ?>/assets/js/moment.min.js"></script>
<script src="<?= $site_url ?>/assets/js/daterangepicker.js"></script>
<script src="<?= $site_url ?>/assets/js/jQuery.style.switcher.js"></script>
<script src="<?= $site_url ?>/assets/js/custom.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.1/jquery.validate.min.js"></script>
<script src=https://cdnjs.cloudflare.com/ajax/libs/jquery-autocomplete/1.0.7/jquery.auto-complete.min.js
    integrity="sha512-TToQDr91fBeG4RE5RjMl/tqNAo35hSRR4cbIFasiV2AAMQ6yKXXYhdSdEpUcRE6bqsTiB+FPLPls4ZAFMoK5WA=="
    crossorigin=anonymous></script>
<script>
    var url = site_url + "/autocomplete.php";
    var xhr;
    $('input[name="search_keyword"]').autoComplete({
        menuClass: 'autocomplete-class',
        source: function (term, response) {
            try {
                xhr.abort();
            } catch (e) { }
            xhr = $.getJSON(url, {
                q: term
            }, function (data) {
                response(data);
            });
        },
        onSelect(event, term, item) {
            $('input[name="search_keyword"]').val(term);
            $('.search-form').submit();
        }
    });
</script>
</body>

</html>