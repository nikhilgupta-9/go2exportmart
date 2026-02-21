<?php include_once 'temp_header.php'; ?>

<!-- Breadcromb Area Start -->
<section class="bleezy-breadcromb-area">
    <div class="breadcromb-top section_50">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcromb-top-text">
                        <h2>Contact Page</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="breadcromb-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcromb-bottom-text">
                        <ul>
                            <li><a href="<?= $site_url ?>/<?= $comp_url ?>">home</a></li>
                            <li><a href="#"><i class="fa fa-long-arrow-right"></i></a></li>
                            <li>Contact Page</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcromb Area End -->
<section class="bleezy-contact-page-area section_t_100 section_b_70">
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-sm-4">
                <div class="single-contact-address">
                    <h3>Contact Detail</h3>
                    <ul>
                        <li>
                            <i class="fa fa-comment"></i>
                            <p><?= $comp['comp_name'] ?></p>
                        </li>
                        <li>
                            <i class="fa fa-map-marker"></i>
                            <p>
                                <?= $comp['comp_address'] ?> <?= $comp['comp_city'] ?>,
                                <?= $comp['comp_state_name'] ?>,
                                <?= $comp['comp_zipcode'] ?>.
                            </p>
                        </li>
                        <li>
                            <i class="fa fa-phone"></i>
                            <p>+91 xx xxx xx xxx</p>
                        </li>
                        <li>
                            <i class="fa fa-envelope-o"></i>
                            <p>encoded_email</p>
                        </li>

                        <li>
                            <i class="fa fa-globe"></i>
                            <p><?= $comp['comp_url'] ?></p>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-8 col-sm-8">
                <div class="single-contact-address">
                    <h3>Enquiry Form</h3>

                    <form class="contact-form" method="post"
                        action="<?= htmlspecialchars($site_url . "/enquiry-submit.php") ?>" name="post-enq">
                        <input type="hidden" name="current_url" id="current_url" value="<?= $actual_link ?>">
                        <input type="hidden" name="source" id="source" value="<?= $source ?>">
                        <div class="row" style="padding-top:10px">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Your Name" name="u_name"
                                        style="height:45px !important">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Your Email" name="u_email"
                                        style="height:45px !important">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" name="u_phone" placeholder="Your Phone" class="form-control"
                                        style="height:45px !important">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <input type="text" name="u_message" placeholder="Enquiry Purpose"
                                        class="form-control" style="height:45px !important">
                                </div>
                            </div>
                            <!--<div class='req'>-->
                            <!--<label for='website'>Leave blank</label>-->
                            <!--<input type='text' name='website'>-->
                            <!--</div>-->
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <button type="submit" class="btn full-width theme-bg text-white ft-medium"
                                        name="submit" style="width:100%"> Submit Now </button>
                                </div>
                            </div>
                        </div>
                    </form>


                </div>
            </div>
        </div>
    </div>
</section>
<?= $comp['comp_map'] ?>
<?php include_once 'temp_footer.php'; ?>